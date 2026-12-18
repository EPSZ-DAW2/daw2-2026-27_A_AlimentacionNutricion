<?php

namespace app\controllers;

use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class AlimentoController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['index' => ['GET'], 'ver' => ['GET']],
            ],
        ];
    }

    public function actionIndex(string $q = ''): string
    {
        $q = trim($q);
        $consulta = (new Query())
            ->select(['Alimento_ID', 'Nombre', 'Kcal_100g'])
            ->from('Alimento')
            ->orderBy(['Nombre' => SORT_ASC, 'Alimento_ID' => SORT_ASC]);

        if ($q !== '') {
            $consulta->where(['like', 'Nombre', $q]);
            if (preg_match('/\A[0-9]{1,10}\z/', $q)) {
                $consulta->orWhere(['Alimento_ID' => $q]);
            }
        }

        return $this->render('index', [
            'q' => $q,
            'alimentos' => new ActiveDataProvider([
                'query' => $consulta,
                'key' => 'Alimento_ID',
                'sort' => false,
                'pagination' => ['pageSize' => 12],
            ]),
        ]);
    }

    public function actionVer(int $id, string $q = '', int $page = 1): string
    {
        $alimento = (new Query())
            ->select(['Alimento_ID', 'Nombre', 'Kcal_100g', 'Proteina_100g', 'Carbohidratos_100g', 'Grasas_100g'])
            ->from('Alimento')
            ->where(['Alimento_ID' => $id])
            ->one();

        if ($alimento === false) {
            throw new NotFoundHttpException('Alimento no encontrado.');
        }

        return $this->render('ver', [
            'alimento' => $alimento,
            'q' => $q,
            'page' => $page,
        ]);
    }
}
