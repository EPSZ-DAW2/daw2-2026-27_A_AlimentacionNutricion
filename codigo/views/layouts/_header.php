<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$usuario = Yii::$app->user->identity;
$esAdministrador = $usuario?->esSuperAdministrador() ?? false;
$puedeAccederA4 = $esAdministrador || ($usuario?->esRegistrado() ?? false);
$perfilActivo = $esAdministrador ? Yii::$app->session->get('perfilA4:' . $usuario->id) : null;

$items = [
    [
        'label' => 'Home',
        'url' => ['/site/index'],
    ],
    [
        'label' => 'About',
        'url' => ['/site/about'],
    ],
    [
        'label' => 'Contact',
        'url' => ['/site/contact'],
    ],
    [
        'label' => 'Login',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Actividad física',
        'url' => ['/actividad-fisica/index'],
        'visible' => $puedeAccederA4,
    ],
    [
        'label' => 'Moderación',
        'url' => ['/moderacion/index'],
        'visible' => $usuario?->puedeModerar() ?? false,
    ],
    [
        'label' => 'Catálogo',
        'url' => ['/catalogo/index'],
        'visible' => $usuario?->puedeGestionarCatalogo() ?? false,
    ],
    [
        'label' => 'Mi diario',
        'url' => ['/diario/index'],
        'visible' => $puedeAccederA4,
    ],
    [
        'label' => $perfilActivo === null ? 'Elegir perfil' : 'Perfil activo: #' . (int) $perfilActivo,
        'url' => ['/diario/perfil'],
        'visible' => $esAdministrador,
    ],
    [
        'label' => 'Test JUI & BS5',
        'url' => ['/test'],
    ],
    [
        'label' => 'Logout (' . Html::encode(Yii::$app->user->identity?->Username ?? '') . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-link nav-link fs-5',
            'aria-label' => 'Switch to dark mode',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
