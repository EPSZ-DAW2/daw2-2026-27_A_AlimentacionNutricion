<?php

use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Mi diario';
?>
<h1><?= Html::encode($this->title) ?></h1>

<h2>Resumen diario</h2>
<?= Html::beginForm(['index'], 'get', ['class' => 'd-flex flex-wrap gap-2 align-items-center mb-3']) ?>
<?= Html::label('Fecha del resumen', 'fecha-resumen') ?>
<?= Html::input('date', 'fecha', $fecha, ['id' => 'fecha-resumen', 'class' => 'form-control w-auto', 'required' => true]) ?>
<?= Html::submitButton('Ver día', ['class' => 'btn btn-outline-primary']) ?>
<?= Html::endForm() ?>

<table class="table table-bordered mb-4">
    <thead>
        <tr><th>Calorías</th><th>Proteínas</th><th>Carbohidratos</th><th>Grasas</th><th>Agua</th></tr>
    </thead>
    <tbody>
        <tr>
            <td><?= number_format((float) $resumen['kcal'], 2, ',', '.') ?> kcal</td>
            <td><?= number_format((float) $resumen['proteina'], 2, ',', '.') ?> g</td>
            <td><?= number_format((float) $resumen['carbohidratos'], 2, ',', '.') ?> g</td>
            <td><?= number_format((float) $resumen['grasas'], 2, ',', '.') ?> g</td>
            <td><?= $resumen['agua'] ?> ml</td>
        </tr>
    </tbody>
</table>

<h2>Comidas</h2>
<?php if (!$recetas): ?>
    <p>El catálogo todavía no tiene recetas disponibles.</p>
<?php else: ?>
    <?php $form = ActiveForm::begin(['id' => 'form-comida', 'enableClientValidation' => false]); ?>
    <?= $form->field($comida, 'fecha')->input('date', ['name' => 'Comida[fecha]', 'id' => 'comida-fecha']) ?>
    <?= $form->field($comida, 'momento')->dropDownList($momentos, ['name' => 'Comida[momento]', 'id' => 'comida-momento']) ?>
    <?= $form->field($comida, 'receta')->dropDownList($recetas, ['name' => 'Comida[receta]', 'id' => 'comida-receta', 'prompt' => 'Selecciona una receta']) ?>
    <?= Html::submitButton('Guardar comida', ['class' => 'btn btn-primary']) ?>
    <?php ActiveForm::end(); ?>
<?php endif; ?>

<?= GridView::widget([
    'dataProvider' => $comidas,
    'columns' => ['Fecha:date', 'Momento', 'Titulo:text:Receta', 'kcal:decimal:kcal',
        'proteina:decimal:Proteína (g)', 'carbohidratos:decimal:Carbohidratos (g)', 'grasas:decimal:Grasas (g)',
        [
            'header' => 'Acciones',
            'format' => 'raw',
            'value' => static function ($fila) use ($fecha) {
                $id = $fila['Comida_ID'];

                return Html::a('Editar', ['editar-comida', 'id' => $id], ['class' => 'btn btn-sm btn-outline-primary me-2'])
                    . Html::beginForm(['eliminar-comida', 'id' => $id, 'fecha' => $fecha], 'post', ['class' => 'd-inline'])
                    . Html::submitButton('Eliminar', [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'onclick' => "return confirm('¿Eliminar esta comida y todas sus recetas?');",
                    ])
                    . Html::endForm();
            },
        ],
    ],
]) ?>

<h2>Agua</h2>
<p>Al registrar una toma, se añade al consumo de hoy.</p>
<?php $form = ActiveForm::begin(['id' => 'form-agua', 'enableClientValidation' => false]); ?>
<?= $form->field($agua, 'cantidad')->input('number', ['name' => 'Agua[cantidad]', 'id' => 'agua-cantidad', 'min' => 1])->label('Cantidad (ml)') ?>
<?= Html::submitButton('Registrar agua', ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>
<ul>
    <?php foreach ($tomas as $toma): ?>
        <li><?= Html::encode($toma['Fecha'] . ' · ' . $toma['Cantidad'] . ' ml') ?></li>
    <?php endforeach; ?>
</ul>

<h2>Recordatorios diarios</h2>
<?php $form = ActiveForm::begin(['id' => 'form-recordatorio', 'enableClientValidation' => false]); ?>
<?= $form->field($recordatorio, 'tipo')->dropDownList(['Comida' => 'Comida', 'Agua' => 'Agua'], ['name' => 'Recordatorio[tipo]', 'id' => 'recordatorio-tipo']) ?>
<?= $form->field($recordatorio, 'hora')->input('time', ['name' => 'Recordatorio[hora]', 'id' => 'recordatorio-hora']) ?>
<?= Html::submitButton('Crear recordatorio', ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>
<ul>
    <?php foreach ($avisos as $aviso): ?>
        <li>
            <?= Html::encode($aviso['Tipo'] . ' · ' . substr($aviso['Hora'], 0, 5)) ?>
            <?= Html::beginForm(['cambiar-recordatorio', 'id' => $aviso['Recordatorio_ID'], 'fecha' => $fecha], 'post', ['class' => 'd-inline']) ?>
            <?= Html::submitButton($aviso['Activo'] ? 'Desactivar' : 'Activar', ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            <?= Html::endForm() ?>
        </li>
    <?php endforeach; ?>
</ul>
