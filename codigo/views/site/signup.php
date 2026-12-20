<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Crear cuenta';
$this->params['meta_description'] = 'Crea tu cuenta para registrar tus comidas, seguir tus metas y participar en la comunidad.';
?>
<div class="site-signup auth-wrap">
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
                <h2>Únete a nosotros</h2>
                <p>Crea tu cuenta para registrar tus comidas, seguir tus metas y compartir en la comunidad.</p>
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

            <h1 class="auth-title">Crear cuenta</h1>
            <p class="auth-subtitle">Rellena los datos para empezar.</p>

            <?php $form = ActiveForm::begin(['id' => 'signup-form']); ?>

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
                <?= $form->field($model, 'email', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'tu@correo.com',
                        'autocomplete' => 'email',
                    ],
                ])->input('email')->label('Correo electrónico', ['class' => 'form-label']) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'password', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Mínimo 6 caracteres',
                        'autocomplete' => 'new-password',
                    ],
                ])->passwordInput()->label('Contraseña', ['class' => 'form-label']) ?>
            </div>

            <div class="mb-4">
                <?= $form->field($model, 'passwordRepeat', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Repite la contraseña',
                        'autocomplete' => 'new-password',
                    ],
                ])->passwordInput()->label('Repetir contraseña', ['class' => 'form-label']) ?>
            </div>

            <div class="d-grid">
                <?= Html::submitButton('Registrarse', [
                    'class' => 'btn btn-primary btn-lg rounded-3',
                    'name' => 'signup-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="auth-help">
                ¿Ya tienes cuenta?
                <?= Html::a('Inicia sesión', ['/site/login']) ?>.
            </p>
        </div>
    </div>
</div>