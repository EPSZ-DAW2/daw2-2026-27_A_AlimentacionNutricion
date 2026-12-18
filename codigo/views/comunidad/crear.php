<?php

/** @var yii\web\View $this */
/** @var string $tipo */
/** @var string $titulo */
/** @var yii\base\DynamicModel $formulario */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$esComentario = $tipo === 'comentarios';
$seccion = $esComentario ? 'Comentarios' : 'Publicaciones';

$this->title = $esComentario ? 'Nuevo comentario' : 'Nueva publicación';
$this->params['breadcrumbs'][] = ['label' => 'Comunidad', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $seccion, 'url' => ['index', 'tipo' => $tipo]];
$this->params['breadcrumbs'][] = ['label' => $this->title];
?>
<div class="site-comunidad compose-wrap">
    <div class="compose-card">
        <p class="page-eyebrow">Comunidad · <?= Html::encode($seccion) ?></p>
        <h1><?= Html::encode($this->title) ?></h1>

        <p class="compose-aviso">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 8v4.5"/><path d="M12 16h.01"/></svg>
            <span>Tu <?= Html::encode(strtolower($titulo)) ?> se enviará al equipo de moderación y aparecerá en la comunidad cuando sea aprobado.</span>
        </p>

        <?php $form = ActiveForm::begin(); ?>

        <?php if (!$esComentario): ?>
            <?= $form->field($formulario, 'Titulo', [
                'inputOptions' => [
                    'class' => 'form-control',
                    'maxlength' => true,
                    'placeholder' => 'Resume tu publicación en una frase',
                ],
            ])->textInput()->label('Título', ['class' => 'form-label']) ?>
        <?php endif; ?>

        <?= $form->field($formulario, 'Contenido', [
            'inputOptions' => [
                'class' => 'form-control',
                'rows' => 8,
                'maxlength' => true,
                'placeholder' => $esComentario ? 'Escribe tu comentario…' : 'Cuenta tu experiencia, tu duda o tu consejo…',
            ],
        ])->textarea()->label($esComentario ? 'Comentario' : 'Contenido', ['class' => 'form-label']) ?>

        <div class="compose-actions">
            <?= Html::submitButton('Enviar a moderación', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancelar', ['index', 'tipo' => $tipo], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
