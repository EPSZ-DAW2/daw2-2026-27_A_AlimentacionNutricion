<?php

use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Actividad física';
?>

<h1><?= Html::encode($this->title) ?></h1>

<h2>Registrar actividad</h2>
<?php $form = ActiveForm::begin(['action' => ['index']]); ?>
<div class="row g-3">
    <div class="col-md-4"><?= $form->field($formulario, 'fecha')->input('date') ?></div>
    <div class="col-md-4">
        <?= $form->field($formulario, 'duracion')->input('number', ['min' => 1])->label('Duración (min)') ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($formulario, 'kcal')->textInput(['inputmode' => 'decimal'])->label('Calorías gastadas (kcal)') ?>
    </div>
</div>
<?= Html::submitButton('Guardar actividad', ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>

<?= Html::beginForm(['importar'], 'post', ['class' => 'my-3']) ?>
<?= Html::submitButton('Simular importación desde dispositivo', ['class' => 'btn btn-outline-secondary']) ?>
<p class="text-body-secondary mt-2">Añade una actividad de prueba de 30 minutos y 150 kcal.</p>
<?= Html::endForm() ?>

<h2>Historial</h2>
<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $historial,
        'layout' => "{items}\n{pager}",
        'emptyText' => 'Todavía no tienes actividades registradas.',
        'columns' => [
            ['attribute' => 'Fecha', 'value' => static fn ($fila) => substr($fila['Fecha'], 0, 10), 'format' => ['date', 'php:d/m/Y']],
            ['attribute' => 'Duracion', 'label' => 'Duración (min)'],
            ['attribute' => 'Kcal', 'label' => 'Calorías gastadas (kcal)'],
        ],
    ]) ?>
</div>
