<?php

use app\models\Usuario;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Moderación de comunidad';
?>
<h1><?= Html::encode($this->title) ?></h1>
<p>
    <?= Html::a('Publicaciones', ['index', 'tipo' => 'publicaciones'], ['class' => 'btn ' . ($tipo === 'publicaciones' ? 'btn-primary' : 'btn-outline-primary')]) ?>
    <?= Html::a('Comentarios', ['index', 'tipo' => 'comentarios'], ['class' => 'btn ' . ($tipo === 'comentarios' ? 'btn-primary' : 'btn-outline-primary')]) ?>
</p>
<h2><?= $tipo === 'publicaciones' ? 'Publicaciones' : 'Comentarios' ?></h2>
<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $contenidos,
        'emptyText' => 'No hay contenidos para revisar.',
        'columns' => [
            'Titulo:text:Título', 'Contenido:ntext',
            [
                'attribute' => 'Autor',
                'value' => static fn ($fila) => Usuario::nombreVisible($fila['Autor']),
            ],
            'Fecha', 'Estado',
            [
                'header' => 'Acciones',
                'format' => 'raw',
                'value' => static function ($fila) use ($tipo, $id) {
                    return Html::beginForm(['resolver', 'tipo' => $tipo, 'id' => $fila[$id]], 'post', ['class' => 'd-flex gap-2'])
                        . Html::submitButton('Aprobar', ['name' => 'estado', 'value' => 'aprobado', 'class' => 'btn btn-sm btn-outline-success', 'disabled' => $fila['Estado'] === 'aprobado'])
                        . Html::submitButton('Rechazar', ['name' => 'estado', 'value' => 'rechazado', 'class' => 'btn btn-sm btn-outline-danger', 'disabled' => $fila['Estado'] === 'rechazado'])
                        . Html::endForm();
                },
            ],
        ],
    ]) ?>
</div>
