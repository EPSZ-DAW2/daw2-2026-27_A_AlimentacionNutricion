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
        $fin = (new \DateTimeImmutable($fecha))->modify('+1 day')->format('Y-m-d');
        return $this->resumenDelPeriodo($fecha, $fin);
    }

    public function resumenDelPeriodo(string $inicio, string $fin): array
    {
        $rango = ['and', ['>=', 'd.Fecha', $inicio], ['<', 'd.Fecha', $fin]];
        $comidas = $this->comidas()->andWhere($rango)->orderBy([]);
        $totales = (new Query())->from(['comidas' => $comidas])->select([
            'kcal' => new Expression('COALESCE(SUM(kcal), 0)'),
            'proteina' => new Expression('COALESCE(SUM(proteina), 0)'),
            'carbohidratos' => new Expression('COALESCE(SUM(carbohidratos), 0)'),
            'grasas' => new Expression('COALESCE(SUM(grasas), 0)'),
        ])->one();

        $totales['agua'] = (int) $this->agua()->andWhere($rango)->orderBy([])->sum('d.Cantidad');

        return $totales;
    }

    public function metaDelDia(string $fecha): ?array
    {
        $meta = $this->metas()->andWhere(['d.Fecha' => $fecha])->one();
        return $meta === false ? null : $meta;
    }

    public function metasDelPeriodo(string $inicio, string $fin): array
    {
        $filas = $this->metas()->addSelect(['fecha' => 'd.Fecha'])
            ->andWhere(['>=', 'd.Fecha', $inicio])
            ->andWhere(['<', 'd.Fecha', $fin])->all();

        $dias = [];
        $totales = array_fill_keys(['kcal', 'proteina', 'carbohidratos', 'grasas', 'agua'], 0);
        foreach ($filas as $fila) {
            if (isset($dias[$fila['fecha']])) {
                continue;
            }
            $dias[$fila['fecha']] = true;
            foreach ($totales as $medida => $total) {
                $totales[$medida] = $total + $fila[$medida];
            }
        }

        return ['dias' => count($dias), 'totales' => $totales];
    }

    private function metas(): Query
    {
        return (new Query())->select([
            'kcal' => 'd.Kcal',
            'proteina' => 'd.Proteina_g',
            'carbohidratos' => 'd.Carbohidratos_g',
            'grasas' => 'd.Grasas_g',
            'agua' => 'd.Ml',
        ])->from(['c' => 'Meta_Diaria1'])
            ->innerJoin(['d' => 'Meta_Diaria2'], 'd.Meta_ID = c.Meta_ID')
            ->where(['c.Registrado_ID' => $this->usuarioId])
            ->orderBy(['d.Meta_ID' => SORT_DESC]);
    }

    public function avisosPendientes(): array
    {
        return $this->recordatorios()
            ->leftJoin(['v' => 'Recordatorio_Visto'], 'v.Recordatorio_ID = d.Recordatorio_ID AND v.Fecha = CURRENT_DATE()')
            ->andWhere(['d.Activo' => 1, 'v.Recordatorio_ID' => null])
            ->andWhere(['<=', 'd.Hora', new Expression('CURRENT_TIME()')])
            ->all();
    }

    public function marcarAvisoVisto(int $id): void
    {
        Yii::$app->db->createCommand(
            'INSERT INTO Recordatorio_Visto (Recordatorio_ID, Fecha)
             SELECT d.Recordatorio_ID, CURRENT_DATE()
             FROM Recordatorio2 d
             INNER JOIN Recordatorio c ON c.Recordatorio_ID = d.Recordatorio_ID
             WHERE d.Recordatorio_ID = :id AND c.Registrado_ID = :usuario
               AND d.Activo = 1 AND d.Hora <= CURRENT_TIME()
             ON DUPLICATE KEY UPDATE Fecha = CURRENT_DATE()',
            [':id' => $id, ':usuario' => $this->usuarioId]
        )->execute();
    }

    public function buscarComida(int $id): ?array
    {
        $comida = (new Query())->select(['d.Fecha', 'd.Momento'])
            ->from(['c' => 'Comida1'])
            ->innerJoin(['d' => 'Comida2'], 'c.Comida_ID = d.Comida_ID')
            ->where(['c.Comida_ID' => $id, 'c.Registrado_ID' => $this->usuarioId])->one();

        if ($comida === false) {
            return null;
        }

        $comida['recetas'] = (new Query())->select('Receta_ID')->from('Se_Hace')
            ->where(['Comida_ID' => $id])->column();
        return $comida;
    }

    public function actualizarComida(int $id, string $fecha, string $momento, array $recetas): bool
    {
        return Yii::$app->db->transaction(function (Connection $bd) use ($id, $fecha, $momento, $recetas) {
            $propia = $bd->createCommand(
                'SELECT Comida_ID FROM Comida1 WHERE Comida_ID = :id AND Registrado_ID = :usuario FOR UPDATE',
                [':id' => $id, ':usuario' => $this->usuarioId]
            )->queryScalar();
            if ($propia === false) {
                return false;
            }

            $bd->createCommand()->update('Comida2', [
                'Fecha' => $fecha, 'Momento' => $momento,
            ], ['Comida_ID' => $id])->execute();
            $bd->createCommand()->delete('Se_Hace', ['Comida_ID' => $id])->execute();
            $filas = array_map(static fn ($receta) => [$id, $receta], array_values(array_unique(array_map('intval', $recetas))));
            $bd->createCommand()->batchInsert('Se_Hace', ['Comida_ID', 'Receta_ID'], $filas)->execute();

            return true;
        });
    }

    public function eliminarComida(int $id): bool
    {
        return Yii::$app->db->createCommand()->delete('Comida1', [
            'Comida_ID' => $id, 'Registrado_ID' => $this->usuarioId,
        ])->execute() === 1;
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
