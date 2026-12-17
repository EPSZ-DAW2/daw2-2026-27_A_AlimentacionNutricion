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
?>
<div class="site-index">

    <section class="portada-hero">
        <div>
            <h1 class="portada-titulo">Come bien, sin complicarte</h1>
            <p class="portada-lead">
                Registra tus comidas, sigue tus metas y encuentra ideas para cada día, a tu ritmo.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($accion !== null): ?>
                    <?= Html::a($accion[0], $accion[1], ['class' => 'btn btn-primary btn-lg']) ?>
                <?php endif; ?>
                <?= Html::a('Conocer más', ['/site/about'], ['class' => 'btn btn-outline-secondary btn-lg']) ?>
            </div>
        </div>

        <?= Html::img('img_logo.png', [
            'class' => 'portada-plato',
            'alt' => 'Ilustración de un bowl',
            'width' => 420,
            'height' => 394,
        ]) ?>
    </section>

    <section class="portada-modulos">
        <article class="modulo modulo-principal">
            <div>
                <h2>Tu diario</h2>
                <p>Anota comidas, agua y actividad física, y consulta tu resumen del día, la semana o el mes.</p>
            </div>
            <div>
                <?php if ($puedeAccederA4): ?>
                    <?= Html::a('Abrir mi diario', ['/diario/index'], ['class' => 'btn btn-light']) ?>
                <?php elseif ($esInvitado): ?>
                    <?= Html::a('Entrar para empezar', ['/site/login'], ['class' => 'btn btn-light']) ?>
                <?php endif; ?>
            </div>
        </article>

        <article class="modulo">
            <h2>Ideas de comidas</h2>
            <p>Sugerencias según tus gustos y las calorías que te quedan.</p>
        </article>

        <article class="modulo">
            <h2>Comunidad</h2>
            <p>Consejos y experiencias de otras personas que cuidan su alimentación.</p>
            <?php if (!$esInvitado): ?>
                <?= Html::a('Entrar en la comunidad', ['/comunidad/index'], ['class' => 'btn btn-light mt-3']) ?>
            <?php endif; ?>
        </article>
    </section>

</div>