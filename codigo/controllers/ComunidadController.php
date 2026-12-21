<?php

namespace app\controllers;

use Yii;
use yii\base\DynamicModel;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class ComunidadController extends Controller
{
    private const TIPOS = [
        'publicaciones' => ['tabla' => 'Publicacion', 'titulo' => 'Publicación'],
        'comentarios' => ['tabla' => 'Comentario', 'titulo' => 'Comentario'],
        'recetas' => ['tabla' => 'Receta', 'titulo' => 'Receta'],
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
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['index' => ['GET'], 'crear' => ['GET', 'POST']],
            ],
        ];
    }

    public function actionIndex(string $tipo = 'publicaciones'): string
    {
        $config = $this->tipo($tipo);
        $usuario = Yii::$app->user->identity;
        if ($tipo === 'comentarios' && !$usuario->esSuperAdministrador()) {
            throw new ForbiddenHttpException('Solo el administrador puede ver el listado de comentarios.');
        }

        $contenidos = new ActiveDataProvider([
            'query' => $this->contenidosAprobados($config),
            'key' => $config['tabla'] . '_ID',
            'sort' => false,
        ]);

        // En la pestaña de publicaciones se muestran también sus comentarios aprobados.
        $comentariosPorPublicacion = [];
        if ($tipo === 'publicaciones') {
            $ids = array_map(
                static fn (array $fila): int => (int) $fila['Publicacion_ID'],
                $contenidos->getModels(),
            );
            $comentariosPorPublicacion = $this->comentariosDePublicaciones($ids);
        }

        return $this->render('index', [
            'tipo' => $tipo,
            'titulo' => $config['titulo'],
            'contenidos' => $contenidos,
            'comentariosPorPublicacion' => $comentariosPorPublicacion,
        ]);
    }

    /**
     * Comentarios aprobados de las publicaciones indicadas, agrupados por Publicacion_ID.
     *
     * @param int[] $ids
     * @return array<int, array<int, array<string, mixed>>>
     */
    private function comentariosDePublicaciones(array $ids): array
    {
        if (!$ids) {
            return [];
        }

        $filas = (new Query())
            ->from(['d' => 'Comentario2'])
            ->innerJoin(['c' => 'Comentario1'], 'c.Comentario_ID = d.Comentario_ID')
            ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = c.Autor_Usuario_ID')
            ->where(['d.Estado' => 'aprobado', 'c.Publicacion_ID' => $ids])
            ->select([
                'd.Comentario_ID', 'c.Publicacion_ID', 'd.Contenido', 'd.Fecha',
                'Autor' => 'u.Username',
                'Rol' => new Expression("CASE
                    WHEN EXISTS (SELECT 1 FROM Super_Administrador sa WHERE sa.Usuario_ID = u.Usuario_ID) THEN 'Administrador'
                    WHEN EXISTS (SELECT 1 FROM Moderador m WHERE m.Usuario_ID = u.Usuario_ID) THEN 'Moderador'
                    WHEN EXISTS (SELECT 1 FROM Nutricionista n WHERE n.Usuario_ID = u.Usuario_ID) THEN 'Nutricionista'
                    WHEN EXISTS (SELECT 1 FROM Registrado r WHERE r.Usuario_ID = u.Usuario_ID) THEN 'Registrado'
                    ELSE 'Usuario' END"),
            ])
            ->orderBy(['d.Fecha' => SORT_ASC, 'd.Comentario_ID' => SORT_ASC])
            ->all();

        $agrupados = [];
        foreach ($filas as $fila) {
            $agrupados[(int) $fila['Publicacion_ID']][] = $fila;
        }

        return $agrupados;
    }

    public function actionVerPublicacion(int $id): string
    {
        return $this->ver('publicaciones', $id);
    }

    public function actionVerReceta(int $id): string
    {
        return $this->ver('recetas', $id);
    }

    private function ver(string $tipo, int $id): string
    {
        $config = $this->tipo($tipo);
        if (!in_array($tipo, ['publicaciones', 'recetas'], true)) {
            throw new NotFoundHttpException('Este contenido no tiene ficha de comentarios.');
        }

        $clave = $config['tabla'] . '_ID';
        $contenido = $this->contenidosAprobados($config)->andWhere(["d.$clave" => $id])->one();
        if ($contenido === false) {
            throw new NotFoundHttpException('El contenido no está disponible.');
        }

        return $this->render('ver', [
            'tipo' => $tipo,
            'titulo' => $config['titulo'],
            'contenido' => $contenido,
            'destino' => $tipo === 'publicaciones' ? 'publicacion' : 'receta',
            'comentarios' => Yii::$app->runAction('comentario/listar', [
                'destino' => $tipo === 'publicaciones' ? 'publicacion' : 'receta',
                'id' => $id,
            ]),
        ]);
    }

    private function contenidosAprobados(array $config): Query
    {
        $tabla = $config['tabla'];
        $clave = $tabla . '_ID';
        $consulta = (new Query())
            ->from(['d' => $tabla . '2'])
            ->innerJoin(['c' => $tabla . '1'], "c.$clave = d.$clave");

        if ($tabla === 'Receta') {
            return $consulta
                ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = c.Nutricionista_ID')
                ->select(['d.*', 'Autor' => 'u.Username'])
                ->orderBy(['d.Titulo' => SORT_ASC, "d.$clave" => SORT_ASC]);
        }

        return $consulta
            ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = c.Registrado_ID')
            ->where(['d.Estado' => 'aprobado'])
            ->select(['d.*', 'Autor' => 'u.Username'])
            ->orderBy(['d.Fecha' => SORT_DESC, "d.$clave" => SORT_DESC]);
    }

    public function actionCrear(string $tipo = 'publicaciones')
    {
        if (!in_array($tipo, ['publicaciones', 'comentarios'], true)) {
            throw new NotFoundHttpException('Tipo de contenido no creable desde la comunidad.');
        }

        $usuario = Yii::$app->user->identity;
        if (!$usuario->esRegistrado() && !$usuario->esSuperAdministrador()) {
            throw new ForbiddenHttpException('Tu cuenta no puede publicar en la comunidad.');
        }
        if ($tipo === 'comentarios' && !$usuario->esSuperAdministrador()) {
            throw new ForbiddenHttpException('Solo el administrador puede crear comentarios generales.');
        }

        $config = $this->tipo($tipo);
        $registradoId = $this->registradoId($usuario);
        $moderadorId = $this->moderadorAsignado();

        $esComentario = $tipo === 'comentarios';
        $formulario = (new DynamicModel(['Titulo' => $esComentario ? 'Comentario' : '', 'Contenido' => '']))
            ->addRule(['Titulo', 'Contenido'], 'trim')
            ->addRule(['Titulo', 'Contenido'], 'required')
            ->addRule('Titulo', 'string', ['max' => 200])
            ->addRule('Contenido', 'string', ['max' => 16000]);

        if ($formulario->load(Yii::$app->request->post()) && $formulario->validate()) {
            $transaccion = Yii::$app->db->beginTransaction();
            try {
                $cabecera = $config['tabla'] . '1';
                $detalle = $config['tabla'] . '2';
                $clave = $config['tabla'] . '_ID';

                Yii::$app->db->createCommand()->insert($cabecera, [
                    'Registrado_ID' => $registradoId,
                    'Moderador_ID' => $moderadorId,
                ])->execute();

                $id = (int) Yii::$app->db->getLastInsertID();
                Yii::$app->db->createCommand()->insert($detalle, [
                    $clave => $id,
                    'Fecha' => date('Y-m-d H:i:s'),
                    'Titulo' => $esComentario ? 'Comentario' : $formulario->Titulo,
                    'Contenido' => $formulario->Contenido,
                    'Estado' => 'pendiente',
                ])->execute();

                $transaccion->commit();
                Yii::$app->session->setFlash('success', 'Enviado. Queda pendiente de moderación.');
                return $this->redirect(['index', 'tipo' => $tipo]);
            } catch (\Throwable $e) {
                $transaccion->rollBack();
                throw $e;
            }
        }

        return $this->render('crear', [
            'tipo' => $tipo,
            'titulo' => $config['titulo'],
            'formulario' => $formulario,
        ]);
    }

    private function registradoId(\app\models\Usuario $usuario): int
    {
        if ($usuario->esSuperAdministrador()) {
            $seleccionado = Yii::$app->session->get('perfilA4:' . $usuario->id);
            if ($seleccionado !== null && (new Query())->from('Registrado')
                ->where(['Usuario_ID' => $seleccionado])->exists()) {
                return (int) $seleccionado;
            }
        }

        if ($usuario->esRegistrado()) {
            return (int) $usuario->id;
        }

        throw new ForbiddenHttpException('Selecciona un perfil registrado antes de publicar.');
    }

    private function moderadorAsignado(): int
    {
        $moderador = (new Query())
            ->select(['m.Usuario_ID'])
            ->from(['m' => 'Moderador'])
            ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = m.Usuario_ID')
            ->where(['u.Activo' => 1])
            ->orderBy(['m.Usuario_ID' => SORT_ASC])
            ->scalar();

        if ($moderador === false || $moderador === null) {
            throw new \yii\web\ServerErrorHttpException('No hay moderadores disponibles para asignar el contenido.');
        }

        return (int) $moderador;
    }

    private function tipo(string $tipo): array
    {
        return self::TIPOS[$tipo] ?? throw new NotFoundHttpException('Tipo de contenido desconocido.');
    }
}
