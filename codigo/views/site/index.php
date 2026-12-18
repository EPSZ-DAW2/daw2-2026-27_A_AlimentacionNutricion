<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = Yii::$app->name;
$this->params['meta_description'] = 'Registra tus comidas, sigue tus metas y encuentra ideas para cada día.';

$usuario = Yii::$app->user->identity;
$esInvitado = Yii::$app->user->isGuest;
$puedeAccederA4 = $usuario !== null && $usuario->puedeAccederA4();

// Acción principal según quién visita la página.
if ($esInvitado) {
    $accion = ['Entrar', ['/site/login']];
} elseif ($puedeAccederA4) {
    $accion = ['Abrir mi diario', ['/diario/index']];
} else {
    $accion = null;
}

$check = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="m8.3 12.3 2.5 2.5 4.9-5.2"/></svg>';
?>
<div class="site-index">

    <section class="portada-hero">
        <div class="portada-texto">
            <p class="portada-eyebrow">
                <span class="portada-eyebrow-dot" aria-hidden="true"></span>
                Tu bienestar empieza en el plato
            </p>
            <h1 class="portada-titulo">
                Come bien,<br>
                <span class="portada-destaque">sin complicarte</span>
            </h1>
            <p class="portada-lead">
                Registra tus comidas, sigue tus metas y encuentra ideas para cada día, a tu ritmo.
            </p>
            <div class="portada-acciones">
                <?php if ($accion !== null): ?>
                    <?= Html::a($accion[0], $accion[1], ['class' => 'btn btn-primary btn-lg']) ?>
                <?php endif; ?>
                <?= Html::a('Conocer más', ['/site/about'], ['class' => 'btn btn-outline-secondary btn-lg']) ?>
            </div>
            <ul class="portada-prueba" aria-label="Qué puedes hacer">
                <li><?= $check ?> Diario de comidas y agua</li>
                <li><?= $check ?> Metas y progreso</li>
                <li><?= $check ?> Recetas y comunidad</li>
            </ul>
        </div>

        <div class="portada-visual">
            <?= Html::img('@web/logo_2.png', [
                'class' => 'portada-plato',
                'alt' => 'Ilustración de un plato saludable',
                'width' => 420,
                'height' => 394,
            ]) ?>
            <span class="portada-chip portada-chip--1" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.7s6 6.1 6 10.3a6 6 0 0 1-12 0c0-4.2 6-10.3 6-10.3z"/></svg>
                Hidratación
            </span>
            <span class="portada-chip portada-chip--2" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2.5-7 4 14 2.5-7H21"/></svg>
                Actividad
            </span>
        </div>
    </section>

    <section class="portada-modulos" aria-label="Módulos principales">
        <article class="modulo modulo-principal">
            <span class="modulo-icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2.5"/><path d="M9 3v18"/><path d="M13 8h3"/><path d="M13 12h3"/><path d="M13 16h2"/></svg>
            </span>
            <h2>Tu diario</h2>
            <p>Anota comidas, agua y actividad física, y consulta tu resumen del día, la semana o el mes.</p>
            <?php if ($puedeAccederA4): ?>
                <?= Html::a('Abrir mi diario', ['/diario/index'], ['class' => 'btn btn-light']) ?>
            <?php elseif ($esInvitado): ?>
                <?= Html::a('Entrar para empezar', ['/site/login'], ['class' => 'btn btn-light']) ?>
            <?php endif; ?>
        </article>

        <article class="modulo">
            <span class="modulo-icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11h18a9 9 0 0 1-18 0z"/><path d="M12 11a4 4 0 0 1 7.4-2"/><path d="M12 11a4.2 4.2 0 0 0-7-2.6"/><path d="M8 21h8"/></svg>
            </span>
            <h2>Ideas de comidas</h2>
            <p>Sugerencias según tus gustos y las calorías que te quedan.</p>
            <?php if (!$esInvitado): ?>
                <?= Html::a('Ver recetas', ['/comunidad/index', 'tipo' => 'recetas'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            <?php else: ?>
                <?= Html::a('Entrar para ver recetas', ['/site/login'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            <?php endif; ?>
        </article>

        <article class="modulo">
            <span class="modulo-icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8.5 8.5 0 0 1-12.3 7.6L3 21l1.5-5.4A8.5 8.5 0 1 1 21 12z"/><path d="M8.5 12h.01"/><path d="M12 12h.01"/><path d="M15.5 12h.01"/></svg>
            </span>
            <h2>Comunidad</h2>
            <p>Consejos y experiencias de otras personas que cuidan su alimentación.</p>
            <?php if (!$esInvitado): ?>
                <?= Html::a('Entrar en la comunidad', ['/comunidad/index'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            <?php else: ?>
                <?= Html::a('Entrar para participar', ['/site/login'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            <?php endif; ?>
        </article>
    </section>

</div>
