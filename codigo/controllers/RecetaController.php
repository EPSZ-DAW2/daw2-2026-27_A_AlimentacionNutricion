<?php

namespace app\controllers;

use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Catálogo público de recetas. No tiene AccessControl: puede entrar cualquiera.
 */
class RecetaController extends Controller
{
    /**
     * Listado de recetas, con filtro opcional por categoría.
     * $categoria llega por la URL: ?r=receta/index&categoria=Arroz
     */
    public function actionIndex(string $categoria = ''): string
    {
        // Categorías que existen, sin repetir, para rellenar el desplegable.
        $categorias = (new Query())->select('Categoria')->distinct()
            ->from('Receta2')->orderBy('Categoria')->column();

        // andFilterWhere ignora el filtro si $categoria está vacía.
        $consulta = (new Query())->from('Receta2')
            ->andFilterWhere(['Categoria' => $categoria])
            ->orderBy(['Titulo' => SORT_ASC, 'Receta_ID' => SORT_ASC]);

        // Cada clave del array será una variable en views/receta/index.php.
        return $this->render('index', [
            'categoria' => $categoria,
            // Pares 'Arroz' => 'Arroz': valor que se envía y texto que se ve.
            'categorias' => array_combine($categorias, $categorias),
            // Ejecuta la consulta y reparte los resultados en páginas de 12.
            'recetas' => new ActiveDataProvider([
                'query' => $consulta,
                'key' => 'Receta_ID',
                'sort' => false,
                'pagination' => ['pageSize' => 12],
            ]),
        ]);
    }

    /**
     * Ficha de una receta: ?r=receta/ver&id=1
     */
    public function actionVer(int $id): string
    {
        $receta = (new Query())->from('Receta2')->where(['Receta_ID' => $id])->one();
        // one() devuelve false si no hay ninguna fila con ese id.
        if ($receta === false) {
            throw new NotFoundHttpException('Receta no encontrada.');
        }

        // Los valores de Alimento son por 100 g: valor * gramos / 100.
        $ingredientes = (new Query())
            ->select([
                'a.Nombre',
                's.Cantidad_g',
                'kcal' => new Expression('a.Kcal_100g * s.Cantidad_g / 100'),
                'proteina' => new Expression('a.Proteina_100g * s.Cantidad_g / 100'),
                'carbohidratos' => new Expression('a.Carbohidratos_100g * s.Cantidad_g / 100'),
                'grasas' => new Expression('a.Grasas_100g * s.Cantidad_g / 100'),
            ])
            ->from(['s' => 'Se_Cocina'])
            ->innerJoin(['a' => 'Alimento'], 'a.Alimento_ID = s.Alimento_ID')
            ->where(['s.Receta_ID' => $id])
            ->orderBy('a.Nombre')
            ->all();

        // Suma cada columna para obtener el total de la receta.
        $totales = [];
        foreach (['kcal', 'proteina', 'carbohidratos', 'grasas'] as $medida) {
            $totales[$medida] = array_sum(array_column($ingredientes, $medida));
        }

        return $this->render('ver', [
            'receta' => $receta,
            'ingredientes' => $ingredientes,
            'totales' => $totales,
        ]);
    }
}