<?php

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

$this->title = 'Alimentos';
$resultados = $alimentos->getModels();
$paginas = $alimentos->getPagination();
?>
<div class="page-head">
    <div class="page-head-main">
        <h1>Alimentos</h1>
        <p class="page-sub">Consulta la energía y los macronutrientes por cada 100 g de alimento.</p>
    </div>
</div>

<?= Html::beginForm(['index'], 'get', ['role' => 'search', 'class' => 'mb-4']) ?>
    <?= Html::label('Nombre o código de barras', 'buscar-alimento', ['class' => 'form-label']) ?>
    <div class="row g-2">
        <div class="col-12 col-sm">
            <?= Html::input('search', 'q', $q, [
                'id' => 'buscar-alimento', 'class' => 'form-control',
                'maxlength' => 150, 'placeholder' => 'Por ejemplo, tomate',
            ]) ?>
        </div>
        <div class="col-auto">
            <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
            <?php if ($q !== ''): ?>
                <?= Html::a('Ver todos', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?php endif; ?>
        </div>
    </div>
<?= Html::endForm() ?>

<?php if (!$resultados): ?>
    <div class="empty-state">
        <h2><?= $q === '' ? 'Todavía no hay alimentos' : 'No se han encontrado alimentos' ?></h2>
        <?php if ($q !== ''): ?>
            <p>Prueba con parte del nombre o comprueba el código.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <p class="page-sub mb-3">
        <?= $alimentos->getTotalCount() === 1 ? '1 alimento' : $alimentos->getTotalCount() . ' alimentos' ?>
    </p>
    <div class="row g-3 mb-4">
        <?php foreach ($resultados as $alimento): ?>
            <?php
            $ruta = ['ver', 'id' => $alimento['Alimento_ID']];
            if ($q !== '') {
                $ruta['q'] = $q;
            }
            if ($paginas->page > 0) {
                $ruta['page'] = $paginas->page + 1;
            }
            ?>
            <div class="col-12 col-md-6 col-lg-4">
                <article class="modulo h-100">
                    <span class="page-eyebrow">Código <?= (int) $alimento['Alimento_ID'] ?></span>
                    <h2 class="text-break"><?= Html::encode($alimento['Nombre']) ?></h2>
                    <p><?= number_format($alimento['Kcal_100g'], 2, ',', '.') ?> kcal / 100 g</p>
                    <?= Html::a('Ver ficha', $ruta, [
                        'class' => 'btn btn-outline-primary btn-sm mt-auto',
                        'aria-label' => 'Ver ficha de ' . $alimento['Nombre'],
                    ]) ?>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <?= LinkPager::widget(['pagination' => $paginas, 'maxButtonCount' => 5]) ?>
<?php endif; ?>
