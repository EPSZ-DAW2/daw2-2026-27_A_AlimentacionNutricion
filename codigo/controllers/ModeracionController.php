<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ModeracionController extends Controller
{
    private const TIPOS = ['publicaciones' => 'Publicacion', 'comentarios' => 'Comentario'];

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => static fn () => Yii::$app->user->identity->puedeModerar(),
                ]],
            ],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['index' => ['GET'], 'resolver' => ['POST']]],
        ];
    }

    public function actionIndex(string $tipo = 'publicaciones'): string
    {
        $tabla = $this->tabla($tipo);
        $id = $tabla . '_ID';
        $contenidos = $this->asignados($tabla)
            ->innerJoin(['d' => $tabla . '2'], "d.$id = c.$id")
            ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = c.Registrado_ID')
            ->select(['d.*', 'Autor' => 'u.Username'])
            ->orderBy(['d.Fecha' => SORT_DESC, 'd.' . $id => SORT_DESC]);

        return $this->render('index', [
            'tipo' => $tipo,
            'id' => $id,
            'contenidos' => new ActiveDataProvider(['query' => $contenidos, 'key' => $id, 'sort' => false]),
        ]);
    }

    public function actionResolver(string $tipo, int $id)
    {
        $tabla = $this->tabla($tipo);
        $estado = Yii::$app->request->post('estado');
        if (!in_array($estado, ['aprobado', 'rechazado'], true)) {
            throw new BadRequestHttpException('Selecciona un estado válido.');
        }

        $clave = $tabla . '_ID';
        $asignado = $this->asignados($tabla)->select('c.' . $clave)->andWhere(['c.' . $clave => $id]);
        $cambiado = Yii::$app->db->createCommand()->update($tabla . '2', ['Estado' => $estado], [
            'and', [$clave => $id], ['in', $clave, $asignado],
        ])->execute();
        if (!$cambiado && !$asignado->exists()) {
            throw new NotFoundHttpException('El contenido no está disponible.');
        }

        Yii::$app->session->setFlash('success', 'Estado de moderación guardado.');
        return $this->redirect(['index', 'tipo' => $tipo]);
    }

    private function asignados(string $tabla): Query
    {
        $consulta = (new Query())->from(['c' => $tabla . '1']);
        $usuario = Yii::$app->user->identity;
        return $usuario->esSuperAdministrador() ? $consulta : $consulta->where(['c.Moderador_ID' => $usuario->id]);
    }

    private function tabla(string $tipo): string
    {
        return self::TIPOS[$tipo] ?? throw new NotFoundHttpException('Tipo de contenido desconocido.');
    }
}
