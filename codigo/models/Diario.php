<?php

namespace app\models;

use Yii;
use yii\db\Connection;
use yii\db\Expression;
use yii\db\Query;

class Diario
{
    public function __construct(private int $usuarioId)
    {
    }

    public static function recetas()
    {
        return (new Query())->select('Titulo')->from('Receta2')
            ->indexBy('Receta_ID')->orderBy('Titulo')->column();
    }

    public function comidas()
    {
        return (new Query())
            ->select([
                'c.Comida_ID', 'd.Fecha', 'd.Momento', 'r.Titulo',
                'kcal' => new Expression('COALESCE(SUM(a.Kcal_100g * i.Cantidad_g / 100), 0)'),
                'proteina' => new Expression('COALESCE(SUM(a.Proteina_100g * i.Cantidad_g / 100), 0)'),
                'carbohidratos' => new Expression('COALESCE(SUM(a.Carbohidratos_100g * i.Cantidad_g / 100), 0)'),
                'grasas' => new Expression('COALESCE(SUM(a.Grasas_100g * i.Cantidad_g / 100), 0)'),
            ])->from(['c' => 'Comida1'])
            ->innerJoin(['d' => 'Comida2'], 'd.Comida_ID = c.Comida_ID')
            ->innerJoin(['s' => 'Se_Hace'], 's.Comida_ID = c.Comida_ID')
            ->innerJoin(['r' => 'Receta2'], 'r.Receta_ID = s.Receta_ID')
            ->leftJoin(['i' => 'Se_Cocina'], 'i.Receta_ID = r.Receta_ID')
            ->leftJoin(['a' => 'Alimento'], 'a.Alimento_ID = i.Alimento_ID')
            ->where(['c.Registrado_ID' => $this->usuarioId])
            ->groupBy(['c.Comida_ID', 'd.Fecha', 'd.Momento', 'r.Receta_ID', 'r.Titulo'])
            ->orderBy(['d.Fecha' => SORT_DESC, 'c.Comida_ID' => SORT_DESC, 'r.Titulo' => SORT_ASC]);
    }

    public function comidasDelDia(string $fecha): Query
    {
        return $this->comidas()->andWhere(['d.Fecha' => $fecha]);
    }

    public function aguaDelDia(string $fecha): Query
    {
        $fin = (new \DateTimeImmutable($fecha))->modify('+1 day')->format('Y-m-d');

        return $this->agua()
            ->andWhere(['>=', 'd.Fecha', $fecha])
            ->andWhere(['<', 'd.Fecha', $fin]);
    }

    public function resumenDelDia(string $fecha): array
    {
        // Suma todas las comidas del día, incluidas las de otras páginas.
        $comidas = $this->comidasDelDia($fecha)->orderBy([]);
        $totales = (new Query())->from(['comidas' => $comidas])->select([
            'kcal' => new Expression('COALESCE(SUM(kcal), 0)'),
            'proteina' => new Expression('COALESCE(SUM(proteina), 0)'),
            'carbohidratos' => new Expression('COALESCE(SUM(carbohidratos), 0)'),
            'grasas' => new Expression('COALESCE(SUM(grasas), 0)'),
        ])->one();

        $totales['agua'] = (int) $this->aguaDelDia($fecha)->orderBy([])->sum('d.Cantidad');

        return $totales;
    }

    public function guardarComida($formulario)
    {
        Yii::$app->db->transaction(function (Connection $bd) use ($formulario) {
            $id = $this->crearCabecera($bd, 'Comida1');
            $bd->createCommand()->insert('Comida2', [
                'Comida_ID' => $id, 'Fecha' => $formulario->fecha, 'Momento' => $formulario->momento,
            ])->execute();
            $bd->createCommand()->insert('Se_Hace', [
                'Comida_ID' => $id, 'Receta_ID' => $formulario->receta,
            ])->execute();
        });
    }

    public function agua()
    {
        return (new Query())->select(['d.Fecha', 'd.Cantidad'])
            ->from(['c' => 'Consumo_Agua1'])
            ->innerJoin(['d' => 'Consumo_Agua2'], 'd.Consumo_ID = c.Consumo_ID')
            ->where(['c.Registrado_ID' => $this->usuarioId])
            ->orderBy(['d.Fecha' => SORT_DESC]);
    }

    public function guardarAgua(int $cantidad)
    {
        Yii::$app->db->transaction(function (Connection $bd) use ($cantidad) {
            $id = $this->crearCabecera($bd, 'Consumo_Agua1');
            $bd->createCommand()->insert('Consumo_Agua2', [
                'Consumo_ID' => $id, 'Fecha' => new Expression('NOW()'), 'Cantidad' => $cantidad,
            ])->execute();
        });
    }

    public function recordatorios()
    {
        return (new Query())->select(['d.Recordatorio_ID', 'd.Tipo', 'd.Hora', 'd.Activo'])
            ->from(['c' => 'Recordatorio'])
            ->innerJoin(['d' => 'Recordatorio2'], 'd.Recordatorio_ID = c.Recordatorio_ID')
            ->where(['c.Registrado_ID' => $this->usuarioId])
            ->orderBy(['d.Hora' => SORT_ASC]);
    }

    public function guardarRecordatorio(string $tipo, string $hora)
    {
        Yii::$app->db->transaction(function (Connection $bd) use ($tipo, $hora) {
            $id = $this->crearCabecera($bd, 'Recordatorio');
            $bd->createCommand()->insert('Recordatorio2', [
                'Recordatorio_ID' => $id, 'Tipo' => $tipo, 'Hora' => $hora . ':00', 'Activo' => 1,
            ])->execute();
        });
    }

    public function cambiarRecordatorio(int $id)
    {
        Yii::$app->db->createCommand()->update('Recordatorio2', ['Activo' => new Expression('1 - Activo')], [
            'and', ['Recordatorio_ID' => $id],
            ['in', 'Recordatorio_ID', (new Query())->select('Recordatorio_ID')->from('Recordatorio')
                ->where(['Registrado_ID' => $this->usuarioId])],
        ])->execute();
    }

    private function crearCabecera(Connection $bd, string $tabla)
    {
        $bd->createCommand()->insert($tabla, ['Registrado_ID' => $this->usuarioId])->execute();
        return $bd->getLastInsertID();
    }
}
