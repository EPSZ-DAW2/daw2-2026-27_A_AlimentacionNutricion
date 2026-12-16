<?php

namespace app\controllers;

use app\models\ActividadFisica;
use Yii;
use yii\base\DynamicModel;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class ActividadFisicaController extends SeguimientoController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => static fn () => Yii::$app->user->identity->puedeAccederA4(),
                ]],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['index' => ['GET', 'POST'], 'importar' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $actividad = new ActividadFisica($this->registradoId);
        $formulario = (new DynamicModel(['fecha' => date('Y-m-d'), 'duracion', 'kcal']))
            ->addRule(['fecha', 'duracion', 'kcal'], 'required')
            ->addRule('fecha', 'date', ['format' => 'php:Y-m-d', 'strictDateFormat' => true])
            ->addRule('duracion', 'integer', ['min' => 1, 'max' => 2147483647])
            ->addRule('kcal', 'match', [
                'pattern' => '/^[0-9]{1,6}(?:[.,][0-9]{1,2})?$/',
                'message' => 'Introduce hasta seis cifras enteras y dos decimales.',
            ]);

        if ($formulario->load(Yii::$app->request->post()) && $formulario->validate()) {
            $actividad->guardar($formulario->fecha, (int) $formulario->duracion, str_replace(',', '.', $formulario->kcal));
            Yii::$app->session->setFlash('success', 'Actividad guardada.');
            return $this->redirect(['index']);
        }

        return $this->render('index', [
            'formulario' => $formulario,
            'historial' => new ActiveDataProvider([
                'query' => $actividad->historial(),
                'key' => 'Actividad_ID',
                'sort' => false,
                'pagination' => ['pageSize' => 20],
            ]),
        ]);
    }

    public function actionImportar()
    {
        $actividad = new ActividadFisica($this->registradoId);
        $actividad->guardar(date('Y-m-d H:i:s'), 30, '150');
        Yii::$app->session->setFlash('success', 'Actividad de prueba importada.');
        return $this->redirect(['index']);
    }
}
