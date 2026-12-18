<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Cómo funciona';
$this->params['meta_description'] = 'Descubre cómo funciona Control de Alimentación y Nutrición: diario de comidas, metas, recetas, actividad física y comunidad.';

$esInvitado = Yii::$app->user->isGuest;
$puedeAccederA4 = !$esInvitado && Yii::$app->user->identity->puedeAccederA4();
?>
<div class="site-about">

    <header class="about-hero">
        <p class="page-eyebrow">Cómo funciona</p>
        <h1>Todo lo que necesitas para comer mejor, en un solo lugar</h1>
        <p>
            Control de Alimentación y Nutrición reúne en una misma aplicación tu diario personal,
            el catálogo de recetas y alimentos, el seguimiento de tu actividad física y una comunidad
            moderada para compartir ideas y consejos.
        </p>
    </header>

    <section class="about-grid" aria-label="Qué ofrece la aplicación">
        <article class="about-card">
            <span class="modulo-icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2.5"/><path d="M9 3v18"/><path d="M13 8h3"/><path d="M13 12h3"/><path d="M13 16h2"/></svg>
            </span>
            <h2>Diario de comidas y agua</h2>
            <p>
                Anota desayunos, comidas, cenas y snacks, registra el agua que bebes y consulta tu resumen
                diario con las calorías y los macronutrientes frente a tus metas.
            </p>
        </article>

        <article class="about-card">
            <span class="modulo-icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5"/><path d="M4 19h16"/><path d="m7.5 15 3.5-4 3 2.5 4.5-5.5"/></svg>
            </span>
            <h2>Metas y progreso</h2>
            <p>
                Configura tus objetivos diarios y revisa tu evolución en informes semanales y mensuales,
                con recordatorios para mantener el ritmo.
            </p>
        </article>

        <article class="about-card">
            <span class="modulo-icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11h18a9 9 0 0 1-18 0z"/><path d="M12 11a4 4 0 0 1 7.4-2"/><path d="M12 11a4.2 4.2 0 0 0-7-2.6"/><path d="M8 21h8"/></svg>
            </span>
            <h2>Recetas y alimentos</h2>
            <p>
                Explora recetas saludables elaboradas por nutricionistas, consulta sus ingredientes y
                conoce la información nutricional de cada alimento.
            </p>
        </article>

        <article class="about-card">
            <span class="modulo-icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8.5 8.5 0 0 1-12.3 7.6L3 21l1.5-5.4A8.5 8.5 0 1 1 21 12z"/><path d="M8.5 12h.01"/><path d="M12 12h.01"/><path d="M15.5 12h.01"/></svg>
            </span>
            <h2>Comunidad moderada</h2>
            <p>
                Comparte publicaciones y comentarios con otras personas. Todo el contenido pasa por
                moderación antes de publicarse, para cuidar un espacio respetuoso y útil.
            </p>
        </article>
    </section>

    <h2>En tres pasos</h2>
    <ol class="about-pasos">
        <li>
            <h3>Entra con tu cuenta</h3>
            <p>Inicia sesión con tus credenciales para acceder a tu espacio personal y a las secciones que te correspondan.</p>
        </li>
        <li>
            <h3>Anota tu día a día</h3>
            <p>Registra tus comidas, el agua y la actividad física. Los cálculos se hacen por ti.</p>
        </li>
        <li>
            <h3>Revisa y comparte</h3>
            <p>Consulta tus informes de progreso, descubre recetas y participa en la comunidad.</p>
        </li>
    </ol>

    <section class="about-cta" aria-label="Empieza ahora">
        <div>
            <h2>Empieza por tu día de hoy</h2>
            <p>Da el primer paso hacia una alimentación más consciente. Tu progreso se construye un registro cada vez.</p>
        </div>
        <div class="about-cta-acciones">
            <?php if ($esInvitado): ?>
                <?= Html::a('Entrar', ['/site/login'], ['class' => 'btn btn-light btn-lg']) ?>
            <?php elseif ($puedeAccederA4): ?>
                <?= Html::a('Ir a mi diario', ['/diario/index'], ['class' => 'btn btn-light btn-lg']) ?>
            <?php endif; ?>
            <?= Html::a('Contacto', ['/site/contact'], ['class' => 'btn btn-outline-light btn-lg']) ?>
        </div>
    </section>

</div>
