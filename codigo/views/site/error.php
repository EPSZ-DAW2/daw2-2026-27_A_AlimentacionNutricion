<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\web\HttpException;

$statusCode = $exception instanceof HttpException ? $exception->statusCode : 500;
$titulos = [
    400 => 'Solicitud incorrecta',
    401 => 'Necesitas iniciar sesión',
    403 => 'Acceso no permitido',
    404 => 'Página no encontrada',
    405 => 'Método no permitido',
    500 => 'Error interno del servidor',
];
$nombre = trim((string) $name);
$titulo = $titulos[$statusCode] ?? ($nombre !== '' ? $nombre : 'Ha ocurrido un error');

$detalle = trim((string) $message);
$mostrarDetalle = $detalle !== ''
    && mb_strtolower($detalle) !== mb_strtolower($titulo)
    && mb_strtolower($detalle) !== mb_strtolower($nombre)
    && !str_contains(mb_strtolower($detalle), 'not found');

$this->title = $titulo;
?>
<div class="site-error">
    <div class="error-wrap">
        <p class="error-code" aria-hidden="true"><?= Html::encode((string) $statusCode) ?></p>

        <h1><?= Html::encode($titulo) ?></h1>

        <?php if ($mostrarDetalle): ?>
            <p class="error-code-detalle"><?= Html::encode($detalle) ?></p>
        <?php endif; ?>

        <p>
            No hemos podido mostrar esta página. Comprueba que la dirección es correcta o vuelve al inicio
            para seguir navegando. Si crees que se trata de un error del servidor, escríbenos y lo revisamos.
        </p>

        <div class="error-acciones">
            <?= Html::a('Volver al inicio', Yii::$app->homeUrl, ['class' => 'btn btn-primary btn-lg']) ?>
            <?= Html::a('Contacto', ['/site/contact'], ['class' => 'btn btn-outline-secondary btn-lg']) ?>
        </div>
    </div>
</div>
