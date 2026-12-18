<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$esInvitado = Yii::$app->user->isGuest;
?>
<footer id="footer" class="app-footer">
    <div class="container">
        <div class="app-footer-grid">
            <div>
                <a class="app-brand text-decoration-none" href="<?= Url::to(['/site/index']) ?>">
                    <?= Html::img(Url::to('@web/logo_2.png'), [
                        'class' => 'app-brand-logo',
                        'alt' => '',
                        'width' => 42,
                        'height' => 42,
                    ]) ?>
                    <span class="app-brand-text">
                        <span class="app-brand-title">Control de Alimentación</span>
                        <span class="app-brand-sub">y Nutrición</span>
                    </span>
                </a>
                <p class="app-footer-tagline">
                    Tu diario de comidas, agua y actividad física, con recetas e ideas para comer cada día un poco mejor.
                </p>
            </div>

            <div>
                <h2 class="app-footer-heading">Explora</h2>
                <ul class="app-footer-links">
                    <li><?= Html::a('Inicio', ['/site/index']) ?></li>
                    <li><?= Html::a('Cómo funciona', ['/site/about']) ?></li>
                    <li><?= Html::a('Comunidad', ['/comunidad/index']) ?></li>
                    <li><?= Html::a('Contacto', ['/site/contact']) ?></li>
                </ul>
            </div>

            <div>
                <h2 class="app-footer-heading">Tu cuenta</h2>
                <ul class="app-footer-links">
                    <?php if ($esInvitado): ?>
                        <li><?= Html::a('Iniciar sesión', ['/site/login']) ?></li>
                    <?php endif; ?>
                    <li><?= Html::a('Mi diario', ['/diario/index']) ?></li>
                    <li><?= Html::a('Actividad física', ['/actividad-fisica/index']) ?></li>
                </ul>
            </div>
        </div>

        <div class="app-footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= Html::encode(Yii::$app->name) ?> · Proyecto DAW2 (EPSZ)</span>
            <span>Hecho con Yii2 Framework y Bootstrap 5</span>
        </div>
    </div>
</footer>
