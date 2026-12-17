<?php

namespace app\controllers;

use Yii;
use yii\base\DynamicModel;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ComentarioController extends Controller
{
    private const DESTINOS = [
        'publicacion' => ['tabla' => 'Publicacion', 'columna' => 'Publicacion_ID', 'titulo' => 'publicación', 'ruta' => '/comunidad/ver-publicacion'],
        'receta' => ['tabla' => 'Receta', 'columna' => 'Receta_ID', 'titulo' => 'receta', 'ruta' => '/comunidad/ver-receta'],
    ];

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                ]],
            ],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['crear' => ['GET', 'POST']]],
        ];
    }

    public function actionCrear(string $destino, int $id)
    {
        $config = $this->destino($destino);
        $objetivo = $this->objetivo($config, $id);

        $formulario = (new DynamicModel(['Titulo' => 'Comentario', 'Contenido' => '']))
            ->addRule(['Titulo', 'Contenido'], 'trim')
            ->addRule(['Titulo', 'Contenido'], 'required')
            ->addRule('Titulo', 'string', ['max' => 200])
            ->addRule('Contenido', 'string', ['max' => 16000]);

        if ($formulario->load(Yii::$app->request->post()) && $formulario->validate()) {
            $usuario = Yii::$app->user->identity;
            $transaccion = Yii::$app->db->beginTransaction();
            try {
                $registradoId = $this->registradoId($usuario);
                $moderadorId = $this->moderadorAsignado();

                Yii::$app->db->createCommand()->insert('Comentario1', [
                    'Registrado_ID' => $registradoId,
                    'Moderador_ID' => $moderadorId,
                    $config['columna'] => $id,
                    'Autor_Usuario_ID' => $usuario->id,
                ])->execute();

                $comentarioId = (int) Yii::$app->db->getLastInsertID();
                Yii::$app->db->createCommand()->insert('Comentario2', [
                    'Comentario_ID' => $comentarioId,
                    'Fecha' => date('Y-m-d H:i:s'),
                    'Titulo' => 'Comentario',
                    'Contenido' => $formulario->Contenido,
                    'Estado' => 'pendiente',
                ])->execute();

                $transaccion->commit();
                Yii::$app->session->setFlash('success', 'Comentario enviado. Queda pendiente de moderación.');
                return $this->redirect([$config['ruta'], 'id' => $id]);
            } catch (\Throwable $e) {
                $transaccion->rollBack();
                throw $e;
            }
        }

        return $this->render('crear', [
            'destino' => $destino,
            'tituloObjetivo' => $objetivo['Titulo'],
            'ruta' => $config['ruta'],
            'id' => $id,
            'formulario' => $formulario,
        ]);
    }

    public function actionListar(string $destino, int $id): string
    {
        $config = $this->destino($destino);
        $objetivo = $this->objetivo($config, $id);

        $comentarios = (new Query())
            ->from(['d' => 'Comentario2'])
            ->innerJoin(['c' => 'Comentario1'], 'c.Comentario_ID = d.Comentario_ID')
            ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = c.Autor_Usuario_ID')
            ->where(['d.Estado' => 'aprobado', 'c.' . $config['columna'] => $id])
            ->select([
                'd.Comentario_ID', 'd.Contenido', 'd.Fecha',
                'Autor' => 'u.Username',
                'Rol' => new \yii\db\Expression("CASE
                    WHEN EXISTS (SELECT 1 FROM Super_Administrador sa WHERE sa.Usuario_ID = u.Usuario_ID) THEN 'Administrador'
                    WHEN EXISTS (SELECT 1 FROM Moderador m WHERE m.Usuario_ID = u.Usuario_ID) THEN 'Moderador'
                    WHEN EXISTS (SELECT 1 FROM Nutricionista n WHERE n.Usuario_ID = u.Usuario_ID) THEN 'Nutricionista'
                    WHEN EXISTS (SELECT 1 FROM Registrado r WHERE r.Usuario_ID = u.Usuario_ID) THEN 'Registrado'
                    ELSE 'Usuario' END"),
            ])
            ->orderBy(['d.Fecha' => SORT_DESC, 'd.Comentario_ID' => SORT_DESC]);

        return $this->renderPartial('lista', [
            'comentarios' => new ActiveDataProvider([
                'query' => $comentarios, 'key' => 'Comentario_ID', 'sort' => false,
            ]),
        ]);
    }

    private function destino(string $destino): array
    {
        return self::DESTINOS[$destino] ?? throw new NotFoundHttpException('Destino de comentario desconocido.');
    }

    private function objetivo(array $config, int $id): array
    {
        $objetivo = (new Query())->select('Titulo')->from($config['tabla'] . '2')
            ->where([$config['columna'] => $id])->one();
        if ($objetivo === false) {
            throw new NotFoundHttpException('No se ha encontrado el contenido.');
        }

        return $objetivo;
    }

    private function registradoId(\app\models\Usuario $usuario): int
    {
        if ($usuario->esRegistrado()) {
            return (int) $usuario->id;
        }
        $cualquiera = (new Query())->from('Registrado')->orderBy(['Usuario_ID' => SORT_ASC])->scalar();
        if ($cualquiera === false || $cualquiera === null) {
            throw new \yii\web\ServerErrorHttpException('No hay un registrado disponible para el comentario.');
        }
        return (int) $cualquiera;
    }

    private function moderadorAsignado(): int
    {
        $moderador = (new Query())->select('m.Usuario_ID')->from(['m' => 'Moderador'])
            ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = m.Usuario_ID')
            ->where(['u.Activo' => 1])->orderBy(['m.Usuario_ID' => SORT_ASC])->scalar();
        if ($moderador === false || $moderador === null) {
            throw new \yii\web\ServerErrorHttpException('No hay moderadores disponibles.');
        }
        return (int) $moderador;
    }
}
