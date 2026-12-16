<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = $id === null ? 'Añadir alimento' : 'Editar alimento';
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php $form = ActiveForm::begin(['enableClientValidation' => false]); ?>
<?= $form->field($formulario, 'Nombre')->textInput(['maxlength' => 150]) ?>
<?= $form->field($formulario, 'Kcal_100g')->textInput(['inputmode' => 'decimal'])->label('Kilocalorías por 100 g') ?>
<?= $form->field($formulario, 'Proteina_100g')->textInput(['inputmode' => 'decimal'])->label('Proteínas por 100 g') ?>
<?= $form->field($formulario, 'Carbohidratos_100g')->textInput(['inputmode' => 'decimal'])->label('Carbohidratos por 100 g') ?>
<?= $form->field($formulario, 'Grasas_100g')->textInput(['inputmode' => 'decimal'])->label('Grasas por 100 g') ?>
<?= Html::submitButton('Guardar alimento', ['class' => 'btn btn-primary']) ?>
<?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
<?php ActiveForm::end(); ?>
