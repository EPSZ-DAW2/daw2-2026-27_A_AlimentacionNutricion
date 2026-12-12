<?php

namespace app\models;

use Yii;
use yii\db\Connection;
use yii\db\Query;

class ActividadFisica
{
    public function __construct(private int $usuarioId)
    {
    }

    public function historial(): Query
    {
        return (new Query())
            ->select(['d.Actividad_ID', 'd.Fecha', 'd.Duracion', 'd.Kcal'])
            ->from(['c' => 'Actividad_Fisica1'])
            ->innerJoin(['d' => 'Actividad_Fisica2'], 'd.Actividad_ID = c.Actividad_ID')
            ->where(['c.Registrado_ID' => $this->usuarioId])
            ->orderBy(['d.Fecha' => SORT_DESC, 'd.Actividad_ID' => SORT_DESC]);
    }

    public function guardar(string $fecha, int $duracion, string $kcal): void
    {
        Yii::$app->db->transaction(function (Connection $bd) use ($fecha, $duracion, $kcal) {
            $bd->createCommand()->insert('Actividad_Fisica1', [
                'Registrado_ID' => $this->usuarioId,
            ])->execute();
            $bd->createCommand()->insert('Actividad_Fisica2', [
                'Actividad_ID' => $bd->getLastInsertID(),
                'Fecha' => $fecha,
                'Duracion' => $duracion,
                'Kcal' => $kcal,
            ])->execute();
        });
    }
}
