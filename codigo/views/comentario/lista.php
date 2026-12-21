<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $comentarios */

use app\models\Usuario;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

$modelos = $comentarios->getModels();
$total = (int) $comentarios->getTotalCount();

$claseRol = static function (string $rol): string {
    return match ($rol) {
        'Administrador' => 'chip--peach',
        'Moderador' => 'chip--blue',
        'Nutricionista' => 'chip--success',
        default => 'chip--neutral',
    };
};
$fechaHora = static function (?string $valor): string {
    $ts = $valor ? strtotime($valor) : false;
    return $ts ? date('d/m/Y H:i', $ts) : (string) $valor;
};
?>
<section class="comments-section" aria-label="Comentarios">
    <div class="comments-head">
        <h2>
            Comentarios
            <?php if ($total > 0): ?>
                <span class="comments-count"><?= $total ?></span>
            <?php endif; ?>
        </h2>
    </div>

    <?php if (!$modelos): ?>
        <p class="comment-empty">Todavía no hay comentarios aprobados. ¡Sé la primera persona en comentar!</p>
    <?php else: ?>
        <div class="comment-list">
            <?php foreach ($modelos as $fila): ?>
                <article class="comment-card">
                    <span class="avatar" aria-hidden="true"><?= Html::encode(mb_strtoupper(mb_substr(trim((string) $fila['Autor']), 0, 1))) ?></span>
                    <div class="comment-body">
                        <div class="comment-head">
                            <span class="comment-author"><?= Html::encode(Usuario::nombreVisible($fila['Autor'])) ?></span>
                            <span class="chip <?= $claseRol((string) $fila['Rol']) ?>"><?= Html::encode($fila['Rol']) ?></span>
                            <span class="comment-date"><?= Html::encode($fechaHora($fila['Fecha'])) ?></span>
                        </div>
                        <p class="comment-text"><?= Html::encode(trim((string) $fila['Contenido'])) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($comentarios->getPagination()->getPageCount() > 1): ?>
            <div class="feed-pagination">
                <?= LinkPager::widget([
                    'pagination' => $comentarios->getPagination(),
                    'maxButtonCount' => 5,
                ]) ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
