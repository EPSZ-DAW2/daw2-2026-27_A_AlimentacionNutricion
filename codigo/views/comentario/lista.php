<?php

use yii\grid\GridView;
use yii\helpers\Html;

?>
<div class="mt-4">
    <h3>Comentarios</h3>
    <?= GridView::widget([
        'dataProvider' => $comentarios,
        'emptyText' => 'Todavía no hay comentarios aprobados.',
        'summary' => false,
        'columns' => [
            [
                'attribute' => 'Autor',
                'format' => 'raw',
                'value' => static fn ($fila) => Html::encode($fila['Autor'])
                    . ' <span class="badge bg-secondary">' . Html::encode($fila['Rol']) . '</span>',
            ],
            'Contenido:ntext',
            'Fecha',
        ],
    ]) ?>
</div>
