<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Editar comida';
?>
<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(['enableClientValidation' => false]); ?>
<?= $form->field($formulario, 'fecha')->input('date') ?>
<?= $form->field($formulario, 'momento')->dropDownList($momentos) ?>
<?= $form->field($formulario, 'recetas')->checkboxList($recetas) ?>
<?= Html::submitButton('Guardar cambios', ['class' => 'btn btn-primary']) ?>
<?= Html::a('Cancelar', ['index', 'fecha' => $fechaOriginal], ['class' => 'btn btn-outline-secondary']) ?>
<?php ActiveForm::end(); ?>
