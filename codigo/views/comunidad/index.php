<?php

use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Comunidad y soporte';
$clave = match ($tipo) {
    'publicaciones' => 'Publicacion_ID',
    'comentarios' => 'Comentario_ID',
    'recetas' => 'Receta_ID',
};
$rutaVer = match ($tipo) {
    'publicaciones' => 'ver-publicacion',
    'recetas' => 'ver-receta',
    default => null,
};
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>
    <?= Html::a('Publicaciones', ['index', 'tipo' => 'publicaciones'], ['class' => 'btn ' . ($tipo === 'publicaciones' ? 'btn-primary' : 'btn-outline-primary')]) ?>
    <?= Html::a('Comentarios', ['index', 'tipo' => 'comentarios'], ['class' => 'btn ' . ($tipo === 'comentarios' ? 'btn-primary' : 'btn-outline-primary')]) ?>
    <?= Html::a('Recetas', ['index', 'tipo' => 'recetas'], ['class' => 'btn ' . ($tipo === 'recetas' ? 'btn-primary' : 'btn-outline-primary')]) ?>
    <?php if (in_array($tipo, ['publicaciones', 'comentarios'], true)): ?>
        <?= Html::a('Escribir ' . strtolower($titulo), ['crear', 'tipo' => $tipo], ['class' => 'btn btn-success']) ?>
    <?php endif; ?>
</p>

<p class="text-muted">
    <?php if ($tipo === 'recetas'): ?>
        Recetas del catálogo. Pulsa una receta para leer o escribir comentarios; los comentarios se moderan antes de publicarse.
    <?php else: ?>
        Solo se muestran los contenidos aprobados por el equipo de moderación.
    <?php endif; ?>
</p>

<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $contenidos,
        'emptyText' => 'Todavía no hay contenidos disponibles.',
        'columns' => $tipo === 'recetas' ? [
            [
                'attribute' => 'Titulo',
                'format' => 'raw',
                'value' => static fn ($fila) => Html::a(Html::encode($fila['Titulo']), [$rutaVer, 'id' => $fila[$clave]]),
            ],
            'Categoria:text:Categoría',
            'Instrucciones:ntext',
            'Autor',
        ] : [
            [
                'attribute' => 'Titulo',
                'format' => 'raw',
                'value' => static fn ($fila) => $rutaVer !== null
                    ? Html::a(Html::encode($fila['Titulo']), [$rutaVer, 'id' => $fila[$clave]])
                    : Html::encode($fila['Titulo']),
            ],
            'Contenido:ntext',
            'Autor',
            'Fecha',
        ],
    ]) ?>
</div>
