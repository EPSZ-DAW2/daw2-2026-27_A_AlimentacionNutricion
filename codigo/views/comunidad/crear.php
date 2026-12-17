<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Nuevo ' . strtolower($titulo);
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-muted">El contenido se enviará a moderación antes de aparecer en la comunidad.</p>

        <?php $form = ActiveForm::begin() ?>
        <?php if ($tipo !== 'comentarios'): ?>
            <?= $form->field($formulario, 'Titulo')->textInput(['maxlength' => true]) ?>
        <?php endif; ?>
        <?= $form->field($formulario, 'Contenido')->textarea(['rows' => 8, 'maxlength' => true])->label($tipo === 'comentarios' ? 'Comentario' : 'Contenido') ?>

        <div class="d-flex gap-2">
            <?= Html::submitButton('Enviar a moderación', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Volver', ['index', 'tipo' => $tipo], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
        <?php ActiveForm::end() ?>
    </div>
</div>
