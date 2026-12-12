<?php

namespace app\controllers;

use Yii;
use yii\db\Query;
use yii\web\Controller;

abstract class SeguimientoController extends Controller
{
    protected int $registradoId;

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if ($action->id === 'perfil') {
            return true;
        }

        $usuario = Yii::$app->user->identity;
        if ($usuario->esSuperAdministrador()) {
            $seleccionado = Yii::$app->session->get('perfilA4:' . $usuario->id);
            if ($seleccionado !== null && (new Query())->from('Registrado')->where(['Usuario_ID' => $seleccionado])->exists()) {
                $this->registradoId = (int) $seleccionado;
                return true;
            }
        }

        if ($usuario->esRegistrado()) {
            $this->registradoId = (int) $usuario->id;
            return true;
        }

        $this->redirect(['/diario/perfil']);
        return false;
    }
}
