<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Iniciar sesión';
$this->params['meta_description'] = 'Accede a tu cuenta para registrar tus comidas, seguir tus metas y participar en la comunidad.';
?>
<div class="site-login auth-wrap">
    <div class="auth-card">
        <aside class="auth-visual">
            <div>
                <?= Html::img(Url::to('@web/logo_2.png'), [
                    'class' => 'auth-visual-logo',
                    'alt' => '',
                    'width' => 78,
                    'height' => 78,
                ]) ?>
            </div>
            <div>
                <p class="auth-visual-eyebrow">Control de Alimentación y Nutrición</p>
                <h2>Hola de nuevo</h2>
                <p>Entra para registrar tus comidas, seguir tus metas y compartir en la comunidad.</p>
            </div>
            <ul class="auth-visual-puntos">
                <li><span class="auth-check" aria-hidden="true">&#10003;</span> Tu diario de comidas, agua y actividad</li>
                <li><span class="auth-check" aria-hidden="true">&#10003;</span> Resúmenes semanales y mensuales</li>
                <li><span class="auth-check" aria-hidden="true">&#10003;</span> Recetas y comunidad moderada</li>
            </ul>
        </aside>

        <div class="auth-form">
            <div class="auth-mobile-brand">
                <?= Html::img(Url::to('@web/logo_2.png'), [
                    'class' => 'app-brand-logo',
                    'alt' => '',
                    'width' => 38,
                    'height' => 38,
                ]) ?>
                <span class="app-brand-text">
                    <span class="app-brand-title">Control de Alimentación</span>
                    <span class="app-brand-sub">y Nutrición</span>
                </span>
            </div>

            <h1 class="auth-title">Inicia sesión</h1>
            <p class="auth-subtitle">Accede con tu cuenta para continuar.</p>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

            <div class="mb-3">
                <?= $form->field($model, 'username', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Tu nombre de usuario',
                        'autofocus' => true,
                        'autocomplete' => 'username',
                    ],
                ])->textInput()->label('Usuario', ['class' => 'form-label']) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'password', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Tu contraseña',
                        'autocomplete' => 'current-password',
                    ],
                ])->passwordInput()->label('Contraseña', ['class' => 'form-label']) ?>
            </div>

            <div class="mb-4">
                <?= $form->field($model, 'rememberMe')->checkbox()->label('Mantener la sesión iniciada') ?>
            </div>

            <div class="d-grid">
                <?= Html::submitButton('Entrar', [
                    'class' => 'btn btn-primary btn-lg rounded-3',
                    'name' => 'login-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="auth-help">
                ¿No puedes acceder a tu cuenta?
                <?= Html::a('Escríbenos', ['/site/contact']) ?>.
            </p>
            <p class="auth-help">
                ¿No tienes cuenta?
                <?= Html::a('Regístrate aquí', ['/site/signup']) ?>.
            </p>
        </div>
    </div>
</div>
