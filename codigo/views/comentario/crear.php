<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Comentar ' . $tituloObjetivo;
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-muted">El comentario se enviará a moderación antes de publicarse.</p>

        <?php $form = ActiveForm::begin(['enableClientValidation' => false]) ?>
        <?= $form->field($formulario, 'Contenido')->textarea(['rows' => 8, 'maxlength' => true])->label('Comentario') ?>

        <div class="d-flex gap-2">
            <?= Html::submitButton('Enviar comentario', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancelar', [$ruta, 'id' => $id], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
        <?php ActiveForm::end() ?>
    </div>
</div>
