<?php

use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Gestión del catálogo';
$alimentos = $tipo === 'alimentos';
$accion = $alimentos ? 'alimento' : 'receta';
$clave = $alimentos ? 'Alimento_ID' : 'Receta_ID';
$columnas = $alimentos ? [
    'Nombre', 'Kcal_100g:text:kcal / 100 g', 'Proteina_100g:text:Proteínas / 100 g',
    'Carbohidratos_100g:text:Carbohidratos / 100 g', 'Grasas_100g:text:Grasas / 100 g',
] : ['Titulo:text:Título', 'Categoria:text:Categoría'];
$columnas[] = [
    'header' => 'Acciones',
    'format' => 'raw',
    'value' => static function ($fila) use ($accion, $clave) {
        return Html::a('Editar', [$accion, 'id' => $fila[$clave]], ['class' => 'btn btn-sm btn-outline-primary me-2'])
            . Html::beginForm(['eliminar-' . $accion, 'id' => $fila[$clave]], 'post', ['class' => 'd-inline'])
            . Html::submitButton('Eliminar', ['class' => 'btn btn-sm btn-outline-danger', 'onclick' => "return confirm('¿Eliminar este registro?');"])
            . Html::endForm();
    },
];
?>
<h1><?= Html::encode($this->title) ?></h1>
<p>
    <?= Html::a('Alimentos', ['index', 'tipo' => 'alimentos'], ['class' => 'btn ' . ($alimentos ? 'btn-primary' : 'btn-outline-primary')]) ?>
    <?= Html::a('Recetas', ['index', 'tipo' => 'recetas'], ['class' => 'btn ' . ($alimentos ? 'btn-outline-primary' : 'btn-primary')]) ?>
</p>
<p><?= Html::a($alimentos ? 'Añadir alimento' : 'Añadir receta', [$accion], ['class' => 'btn btn-success']) ?></p>
<div class="table-responsive">
    <?= GridView::widget(['dataProvider' => $registros, 'columns' => $columnas]) ?>
</div>
