<?php

/** @var yii\web\View $this */
/** @var string $tipo */
/** @var string $titulo */
/** @var array $contenido */
/** @var string $destino */
/** @var string $comentarios */

use app\models\Usuario;
use yii\helpers\Html;

$esPublicacion = $tipo === 'publicaciones';
$clave = $esPublicacion ? 'Publicacion_ID' : 'Receta_ID';
$volver = $esPublicacion ? ['index', 'tipo' => 'publicaciones'] : ['index', 'tipo' => 'recetas'];
$autor = (string) ($contenido['Autor'] ?? '');
$autorVisible = Usuario::nombreVisible($autor);
$inicial = mb_strtoupper(mb_substr(trim($autor), 0, 1));
$fecha = !empty($contenido['Fecha']) ? strtotime((string) $contenido['Fecha']) : false;

$this->title = $contenido['Titulo'];
$this->params['meta_description'] = $esPublicacion
    ? 'Publicación de la comunidad: ' . $contenido['Titulo']
    : 'Receta saludable: ' . $contenido['Titulo'];
$this->params['breadcrumbs'][] = ['label' => 'Comunidad', 'url' => ['/comunidad/index']];
$this->params['breadcrumbs'][] = ['label' => $esPublicacion ? 'Publicaciones' : 'Recetas', 'url' => $volver];
$this->params['breadcrumbs'][] = ['label' => $contenido['Titulo']];
?>
<div class="site-comunidad">

    <article class="article-card">
        <div class="article-top">
            <span class="chip <?= $esPublicacion ? 'chip--blue' : 'chip--peach' ?>">
                <?= $esPublicacion ? 'Publicación' : 'Receta' ?>
            </span>
            <?php if (!$esPublicacion && !empty($contenido['Categoria'])): ?>
                <span class="chip chip--neutral"><?= Html::encode($contenido['Categoria']) ?></span>
            <?php endif; ?>
        </div>

        <h1 class="article-title"><?= Html::encode($contenido['Titulo']) ?></h1>

        <div class="article-meta">
            <span class="avatar avatar-sm" aria-hidden="true"><?= Html::encode($inicial) ?></span>
            <span>
                <?= $esPublicacion ? 'Publicado por' : 'Receta de' ?>
                <strong><?= Html::encode($autorVisible) ?></strong>
            </span>
            <?php if ($esPublicacion && $fecha): ?>
                <span aria-hidden="true">·</span>
                <span><?= Html::encode(date('d/m/Y H:i', $fecha)) ?></span>
            <?php endif; ?>
        </div>

        <div class="article-body"><?= Html::encode($esPublicacion ? $contenido['Contenido'] : $contenido['Instrucciones']) ?></div>

        <div class="article-actions">
            <?= Html::a('Comentar', [
                '/comentario/crear',
                'destino' => $destino,
                'id' => $contenido[$clave],
            ], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Volver a la comunidad', $volver, ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </article>

    <?= $comentarios ?>

</div>
