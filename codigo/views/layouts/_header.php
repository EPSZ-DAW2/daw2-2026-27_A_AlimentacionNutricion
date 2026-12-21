<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;
use yii\helpers\Url;

$usuario = Yii::$app->user->identity;
$esInvitado = Yii::$app->user->isGuest;
$esAdministrador = $usuario?->esSuperAdministrador() ?? false;
$puedeAccederA4 = $esAdministrador || ($usuario?->esRegistrado() ?? false);
$puedeGestionarCatalogo = $usuario?->puedeGestionarCatalogo() ?? false;
$puedeModerar = $usuario?->puedeModerar() ?? false;
$perfilActivo = $esAdministrador ? Yii::$app->session->get('perfilA4:' . $usuario->id) : null;

$controlador = Yii::$app->controller?->id;
$ruta = Yii::$app->controller?->getRoute();

$items = [
    [
        'label' => 'Inicio',
        'url' => ['/site/index'],
        'active' => $ruta === 'site/index',
    ],
    [
        'label' => 'Alimentos',
        'url' => ['/alimento/index'],
        'active' => $controlador === 'alimento',
    ],
    [
        'label' => 'Recetas',
        'url' => ['/receta/index'],
        'active' => $controlador === 'receta',
    ],
    [
        'label' => 'Comunidad',
        'url' => ['/comunidad/index'],
        'visible' => !$esInvitado,
        'active' => in_array($controlador, ['comunidad', 'comentario'], true),
    ],
    [
        'label' => 'Mi diario',
        'url' => ['/diario/index'],
        'visible' => $puedeAccederA4,
        'active' => $controlador === 'diario' && $ruta !== 'diario/perfil',
    ],
    [
        'label' => 'Actividad física',
        'url' => ['/actividad-fisica/index'],
        'visible' => $puedeAccederA4,
        'active' => $controlador === 'actividad-fisica',
    ],
    [
        'label' => 'Catálogo',
        'url' => ['/catalogo/index'],
        'visible' => $puedeGestionarCatalogo,
        'active' => $controlador === 'catalogo',
    ],
    [
        'label' => 'Moderación',
        'url' => ['/moderacion/index'],
        'visible' => $puedeModerar,
        'active' => $controlador === 'moderacion',
    ],
    [
        'label' => $perfilActivo === null ? 'Elegir perfil' : 'Perfil activo: #' . (int) $perfilActivo,
        'url' => ['/diario/perfil'],
        'visible' => $esAdministrador,
        'active' => $ruta === 'diario/perfil',
    ],
    [
        'label' => 'Cómo funciona',
        'url' => ['/site/about'],
        'visible' => $esInvitado,
        'active' => $ruta === 'site/about',
    ],
    [
        'label' => 'Contacto',
        'url' => ['/site/contact'],
        'visible' => $esInvitado,
        'active' => $ruta === 'site/contact',
    ],
];

$nombreBrand = '<span class="app-brand-text">'
    . '<span class="app-brand-title">Control de Alimentación</span>'
    . '<span class="app-brand-sub">y Nutrición</span>'
    . '</span>';
$brandLabel = Html::img(Url::to('@web/logo_2.png'), [
    'class' => 'app-brand-logo',
    'alt' => '',
    'width' => 42,
    'height' => 42,
]) . $nombreBrand;

if (!$esInvitado) {
    $nombreUsuario = (string) $usuario->Username;
    $nombreVisible = \app\models\Usuario::nombreVisible($nombreUsuario);
    $inicial = mb_strtoupper(mb_substr($nombreUsuario, 0, 1));
    $rol = 'Usuario';
    if ($esAdministrador) {
        $rol = 'Super-Administrador';
    } elseif ($usuario->esModerador()) {
        $rol = 'Moderador';
    } elseif ($usuario->esNutricionista()) {
        $rol = 'Nutricionista';
    } elseif ($usuario->esRegistrado()) {
        $rol = 'Registrado';
    }

    $menuUsuario = Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'encodeLabels' => false,
        'items' => [
            [
                'label' => '<span class="user-chip">'
                    . '<span class="avatar avatar-sm">' . Html::encode($inicial) . '</span>'
                    . '<span class="user-chip-name">' . Html::encode($nombreVisible) . '</span>'
                    . '</span>',
                'encode' => false,
                'linkOptions' => ['aria-label' => 'Menú de usuario'],
                'dropdownOptions' => ['class' => 'dropdown-menu dropdown-menu-end'],
                'items' => [
                    [
                        'label' => 'Sesión iniciada como'
                            . '<strong>' . Html::encode($nombreVisible) . '</strong>'
                            . '<span>' . Html::encode($rol) . '</span>',
                        'url' => null,
                        'encode' => false,
                    ],
                    '-',
                    ['label' => 'Contacto', 'url' => ['/site/contact']],
                    [
                        'label' => 'Cerrar sesión',
                        'url' => ['/site/logout'],
                        'linkOptions' => ['data-method' => 'post'],
                    ],
                ],
            ],
        ],
    ]);
}
?>
<header id="header">
    <?php NavBar::begin([
        'brandLabel' => $brandLabel,
        'brandUrl' => ['/site/index'],
        'brandOptions' => [
            'class' => 'app-brand',
            'aria-label' => Yii::$app->name . ' — Inicio',
        ],
        'options' => ['class' => 'navbar navbar-expand-xl app-navbar fixed-top'],
        'screenReaderToggleText' => 'Mostrar navegación',
    ]) ?>

    <?= Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto align-items-lg-center'],
        'items' => $items,
    ]) ?>

    <div class="app-nav-right">
        <button
            id="theme-toggle"
            class="theme-toggle"
            type="button"
            aria-label="Cambiar entre modo claro y oscuro"
            title="Cambiar de tema"
        >&#127769;</button>

        <?php if ($esInvitado): ?>
            <?= Html::a('Entrar', ['/site/login'], ['class' => 'btn btn-primary app-login-link']) ?>
        <?php else: ?>
            <?= $menuUsuario ?>
        <?php endif; ?>
    </div>

    <?php NavBar::end() ?>
</header>
