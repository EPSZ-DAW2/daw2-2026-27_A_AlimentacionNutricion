<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;
use yii\helpers\Url;

$this->title = 'Contacto';
$this->params['meta_description'] = '¿Tienes alguna duda o sugerencia? Escríbenos y te responderemos lo antes posible.';

$enviado = Yii::$app->session->getFlash('success') !== null;
?>
<?php if ($enviado): ?>

<section class="site-contact-success">
    <div class="auth-success">
        <div class="auth-success-icon" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
        </div>
        <h1>Mensaje enviado</h1>
        <p>Gracias por escribirnos. Te responderemos lo antes posible.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <?= Html::a('Enviar otro mensaje', ['contact'], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Volver al inicio', ['/site/index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>
</section>

<?php else: ?>

<div class="site-contact auth-wrap">
    <div class="auth-card auth-card--wide">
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
                <p class="auth-visual-eyebrow">Contacto</p>
                <h2>Hablemos</h2>
                <p>¿Una duda sobre tu diario, una receta o tu cuenta? Cuéntanoslo y te ayudamos.</p>
            </div>
            <ul class="auth-visual-puntos">
                <li><span class="auth-check" aria-hidden="true">&#10003;</span> Dudas sobre el funcionamiento de la aplicación</li>
                <li><span class="auth-check" aria-hidden="true">&#10003;</span> Sugerencias de recetas o contenidos</li>
                <li><span class="auth-check" aria-hidden="true">&#10003;</span> Incidencias con tu cuenta o tus publicaciones</li>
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

            <h1 class="auth-title">Escríbenos</h1>
            <p class="auth-subtitle">Rellena el formulario y te responderemos lo antes posible.</p>

            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <?= $form->field($model, 'name', [
                        'options' => ['class' => 'mb-0'],
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => '¿Cómo te llamas?',
                            'autofocus' => true,
                            'autocomplete' => 'name',
                        ],
                    ])->textInput()->label('Nombre', ['class' => 'form-label']) ?>
                </div>

                <div class="col-sm-6 mb-3">
                    <?= $form->field($model, 'email', [
                        'options' => ['class' => 'mb-0'],
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'tucorreo@ejemplo.com',
                            'autocomplete' => 'email',
                        ],
                    ])->textInput()->label('Correo electrónico', ['class' => 'form-label']) ?>
                </div>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'subject', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => '¿Sobre qué nos escribes?',
                    ],
                ])->textInput()->label('Asunto', ['class' => 'form-label']) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'body', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Cuéntanos con detalle...',
                        'rows' => 5,
                    ],
                ])->textarea()->label('Mensaje', ['class' => 'form-label']) ?>
            </div>

            <div class="mb-1">
                <label class="form-label" for="contactform-verifycode">Código de verificación</label>
                <?= $form->field($model, 'verifyCode', [
                    'enableLabel' => false,
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Escribe el código de la imagen',
                        'aria-label' => 'Código de verificación',
                        'autocomplete' => 'off',
                    ],
                ])->widget(Captcha::class, [
                    'template' => '<div class="auth-captcha">{image}{input}</div>',
                    'imageOptions' => [
                        'alt' => 'Código de verificación',
                        'title' => 'Pulsa para cambiar la imagen',
                    ],
                ]) ?>
            </div>

            <div class="d-grid mt-4">
                <?= Html::submitButton('Enviar mensaje', [
                    'class' => 'btn btn-primary btn-lg rounded-3',
                    'name' => 'contact-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php endif; ?>
