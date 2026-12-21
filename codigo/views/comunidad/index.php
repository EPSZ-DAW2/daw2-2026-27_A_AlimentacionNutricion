<?php

/** @var yii\web\View $this */
/** @var string $tipo */
/** @var string $titulo */
/** @var yii\data\ActiveDataProvider $contenidos */
/** @var array $comentariosPorPublicacion */

use app\models\Usuario;
use yii\bootstrap5\LinkPager;
use yii\bootstrap5\Nav;
use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$this->title = 'Comunidad y soporte';
$this->params['meta_description'] = 'Publicaciones, comentarios y recetas compartidas por la comunidad.';

$modelos = $contenidos->getModels();
$esAdministrador = Yii::$app->user->identity?->esSuperAdministrador() ?? false;
// La pestaña de comentarios generales es solo para el Super-Administrador.
$puedeEscribir = $tipo === 'publicaciones' || ($tipo === 'comentarios' && $esAdministrador);
$esComentario = $tipo === 'comentarios';
$esReceta = $tipo === 'recetas';
$textoCrear = $esComentario ? 'Escribir comentario' : 'Escribir publicación';

$pestanas = [
    [
        'label' => 'Publicaciones',
        'url' => ['index', 'tipo' => 'publicaciones'],
        'active' => $tipo === 'publicaciones',
    ],
    [
        'label' => 'Comentarios',
        'url' => ['index', 'tipo' => 'comentarios'],
        'active' => $tipo === 'comentarios',
        'visible' => $esAdministrador,
    ],
    [
        'label' => 'Recetas',
        'url' => ['index', 'tipo' => 'recetas'],
        'active' => $tipo === 'recetas',
    ],
];

$vacias = [
    'publicaciones' => ['Aún no hay publicaciones', 'Cuando el equipo de moderación apruebe una publicación aparecerá aquí.'],
    'comentarios' => ['Aún no hay comentarios', 'Los comentarios aprobados por moderación se mostrarán en esta sección.'],
    'recetas' => ['Aún no hay recetas', 'Las recetas que publiquen los nutricionistas aparecerán en este espacio.'],
];
[$vacioTitulo, $vacioTexto] = $vacias[$tipo];

$resumen = static function (?string $texto, int $limite = 220): string {
    $limpio = trim(preg_replace('/\s+/u', ' ', (string) $texto));
    return StringHelper::truncate($limpio, $limite, '…', null, false);
};
$fechaCorta = static function (?string $valor): string {
    $ts = $valor ? strtotime($valor) : false;
    return $ts ? date('d/m/Y', $ts) : '';
};
$fechaHora = static function (?string $valor): string {
    $ts = $valor ? strtotime($valor) : false;
    return $ts ? date('d/m/Y H:i', $ts) : '';
};
$inicial = static fn (?string $nombre): string => mb_strtoupper(mb_substr(trim((string) $nombre), 0, 1));
$claseRol = static function (string $rol): string {
    return match ($rol) {
        'Administrador' => 'chip--peach',
        'Moderador' => 'chip--blue',
        'Nutricionista' => 'chip--success',
        default => 'chip--neutral',
    };
};

$flecha = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>';
?>
<div class="site-comunidad">

    <header class="page-head">
        <div class="page-head-main">
            <p class="page-eyebrow">Comunidad</p>
            <h1>Comunidad</h1>
            <p class="page-sub">
                Consejos, experiencias e ideas para comer mejor, compartidas por la comunidad.
                Todo el contenido se revisa antes de publicarse.
            </p>
        </div>
        <?php if ($puedeEscribir): ?>
            <div class="page-actions">
                <?= Html::a($textoCrear, ['crear', 'tipo' => $tipo], ['class' => 'btn btn-primary']) ?>
            </div>
        <?php endif; ?>
    </header>

    <?= Nav::widget([
        'options' => ['class' => 'nav nav-pills app-tabs', 'role' => 'tablist'],
        'items' => $pestanas,
    ]) ?>

    <?php if (!$modelos): ?>
        <div class="empty-state">
            <span class="empty-state-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8.5 8.5 0 0 1-12.3 7.6L3 21l1.5-5.4A8.5 8.5 0 1 1 21 12z"/></svg>
            </span>
            <h2><?= Html::encode($vacioTitulo) ?></h2>
            <p><?= Html::encode($vacioTexto) ?></p>
            <?php if ($puedeEscribir): ?>
                <?= Html::a($textoCrear, ['crear', 'tipo' => $tipo], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>

    <?php elseif ($esReceta): ?>
        <div class="feed-grid">
            <?php foreach ($modelos as $fila): ?>
                <?php $urlReceta = Url::to(['ver-receta', 'id' => $fila['Receta_ID']]); ?>
                <article class="feed-card">
                    <div class="feed-card-top">
                        <span class="chip chip--peach"><?= Html::encode($fila['Categoria']) ?></span>
                        <span class="chip chip--blue">Receta</span>
                    </div>
                    <h2 class="feed-card-title">
                        <a href="<?= Html::encode($urlReceta) ?>"><?= Html::encode($fila['Titulo']) ?></a>
                    </h2>
                    <p class="feed-card-text"><?= Html::encode($resumen($fila['Instrucciones'])) ?></p>
                    <div class="feed-card-footer">
                        <div class="feed-meta">
                            <span class="avatar" aria-hidden="true"><?= Html::encode($inicial($fila['Autor'])) ?></span>
                            <span class="feed-meta-text">
                                <span class="feed-author"><?= Html::encode(Usuario::nombreVisible($fila['Autor'])) ?></span>
                                <span class="feed-date">Receta de nutrición</span>
                            </span>
                        </div>
                        <a class="feed-more" href="<?= Html::encode($urlReceta) ?>">Ver receta <?= $flecha ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    <?php elseif ($esComentario): ?>
        <div class="feed-list">
            <?php foreach ($modelos as $fila): ?>
                <article class="feed-card feed-card--comentario">
                    <div class="feed-card-top">
                        <span class="chip chip--peach">Comentario</span>
                        <?php if (!empty($fila['Fecha'])): ?>
                            <span class="feed-date"><?= Html::encode($fechaHora($fila['Fecha'])) ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="feed-card-text"><?= Html::encode(trim((string) $fila['Contenido'])) ?></p>
                    <div class="feed-card-footer">
                        <div class="feed-meta">
                            <span class="avatar avatar-sm" aria-hidden="true"><?= Html::encode($inicial($fila['Autor'])) ?></span>
                            <span class="feed-meta-text">
                                <span class="feed-author"><?= Html::encode(Usuario::nombreVisible($fila['Autor'])) ?></span>
                            </span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <div class="feed-grid">
            <?php foreach ($modelos as $fila): ?>
                <?php
                $urlPublicacion = Url::to(['ver-publicacion', 'id' => $fila['Publicacion_ID']]);
                $comentariosPub = $comentariosPorPublicacion[(int) $fila['Publicacion_ID']] ?? [];
                ?>
                <article class="feed-card">
                    <div class="feed-card-top">
                        <span class="chip chip--blue">Publicación</span>
                    </div>
                    <h2 class="feed-card-title">
                        <a href="<?= Html::encode($urlPublicacion) ?>"><?= Html::encode($fila['Titulo']) ?></a>
                    </h2>
                    <p class="feed-card-text"><?= Html::encode($resumen($fila['Contenido'])) ?></p>

                    <div class="feed-card-comments">
                        <div class="feed-card-comments-head">
                            <span class="feed-card-comments-title">Comentarios</span>
                            <span class="comments-count"><?= count($comentariosPub) ?></span>
                            <a class="feed-card-comment-link" href="<?= Html::encode(Url::to(['/comentario/crear', 'destino' => 'publicacion', 'id' => $fila['Publicacion_ID']])) ?>">
                                Comentar
                            </a>
                        </div>
                        <?php if (!$comentariosPub): ?>
                            <p class="feed-card-no-comments">Todavía no hay comentarios aprobados en esta publicación.</p>
                        <?php else: ?>
                            <div class="feed-comment-list">
                                <?php foreach ($comentariosPub as $comentario): ?>
                                    <div class="feed-comment">
                                        <span class="avatar avatar-sm" aria-hidden="true"><?= Html::encode($inicial($comentario['Autor'])) ?></span>
                                        <div class="feed-comment-body">
                                            <div class="feed-comment-head">
                                                <span class="feed-comment-author"><?= Html::encode(Usuario::nombreVisible($comentario['Autor'])) ?></span>
                                                <span class="chip <?= $claseRol((string) $comentario['Rol']) ?>"><?= Html::encode($comentario['Rol']) ?></span>
                                                <span class="comment-date"><?= Html::encode($fechaHora($comentario['Fecha'])) ?></span>
                                            </div>
                                            <p class="feed-comment-text"><?= Html::encode(trim((string) $comentario['Contenido'])) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="feed-card-footer">
                        <div class="feed-meta">
                            <span class="avatar" aria-hidden="true"><?= Html::encode($inicial($fila['Autor'])) ?></span>
                            <span class="feed-meta-text">
                                <span class="feed-author"><?= Html::encode(Usuario::nombreVisible($fila['Autor'])) ?></span>
                                <span class="feed-date"><?= Html::encode($fechaCorta($fila['Fecha'])) ?></span>
                            </span>
                        </div>
                        <a class="feed-more" href="<?= Html::encode($urlPublicacion) ?>">Ver publicación <?= $flecha ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($contenidos->getPagination()->getPageCount() > 1): ?>
        <div class="feed-pagination">
            <?= LinkPager::widget([
                'pagination' => $contenidos->getPagination(),
                'maxButtonCount' => 5,
            ]) ?>
        </div>
    <?php endif; ?>

</div>
