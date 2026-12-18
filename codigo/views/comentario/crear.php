<?php

/** @var yii\web\View $this */
/** @var string $destino */
/** @var string $tituloObjetivo */
/** @var string $ruta */
/** @var int $id */
/** @var yii\base\DynamicModel $formulario */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Comentar ' . $tituloObjetivo;
$this->params['breadcrumbs'][] = ['label' => 'Comunidad', 'url' => ['/comunidad/index']];
$this->params['breadcrumbs'][] = ['label' => $tituloObjetivo, 'url' => [$ruta, 'id' => $id]];
$this->params['breadcrumbs'][] = ['label' => 'Nuevo comentario'];
?>
<div class="site-comentario compose-wrap">
    <div class="compose-card">
        <p class="page-eyebrow">Comunidad · Comentario</p>
        <h1>Escribe tu comentario</h1>

        <p class="compose-context">
            <span aria-hidden="true">💬</span>
            <span>Comentando en: <strong><?= Html::encode($tituloObjetivo) ?></strong></span>
        </p>

        <p class="compose-aviso">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 8v4.5"/><path d="M12 16h.01"/></svg>
            <span>El comentario se enviará a moderación antes de publicarse.</span>
        </p>

        <?php $form = ActiveForm::begin(['enableClientValidation' => false]); ?>

        <?= $form->field($formulario, 'Contenido', [
            'inputOptions' => [
                'class' => 'form-control',
                'rows' => 8,
                'maxlength' => true,
                'placeholder' => 'Comparte tu opinión o tu experiencia…',
            ],
        ])->textarea()->label('Comentario', ['class' => 'form-label']) ?>

        <div class="compose-actions">
            <?= Html::submitButton('Enviar comentario', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancelar', [$ruta, 'id' => $id], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
