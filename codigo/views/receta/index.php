<?php

/** @var yii\web\View $this */
/** @var string $q Texto buscado en el título, o '' si no se busca */
/** @var string $categoria Categoría elegida, o '' si no hay filtro */
/** @var array $categorias Opciones del desplegable */
/** @var int|null $preferencia Preferencia elegida, o null si no hay filtro */
/** @var array $preferencias Opciones del desplegable (id => nombre) */
/** @var yii\data\ActiveDataProvider $recetas */

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

$this->title = 'Recetas saludables';
// Recetas de la página actual.
$resultados = $recetas->getModels();
?>
<div class="page-head">
    <div class="page-head-main">
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="page-sub">Ideas de nuestros nutricionistas para comer mejor.</p>
    </div>
</div>

<?php // Filtro. Usa GET porque solo consulta: la categoría queda en la URL. ?>
<?= Html::beginForm(['index'], 'get', ['class' => 'mb-4']) ?>
    <div class="row g-2 align-items-end">
        <div class="col-12">
            <?= Html::label('Nombre', 'buscar-receta', ['class' => 'form-label']) ?>
            <?= Html::input('search', 'q', $q, [
                'id' => 'buscar-receta',
                'class' => 'form-control',
                'maxlength' => 200,
                'placeholder' => 'Por ejemplo, ensalada',
            ]) ?>
        </div>
        <div class="col-12 col-sm">
            <?= Html::label('Categoría', 'filtro-categoria', ['class' => 'form-label']) ?>
            <?= Html::dropDownList('categoria', $categoria, $categorias, [
                'id' => 'filtro-categoria',
                'class' => 'form-select',
                'prompt' => 'Todas las categorías',
            ]) ?>
        </div>
        <div class="col-12 col-sm">
            <?= Html::label('Preferencia', 'filtro-preferencia', ['class' => 'form-label']) ?>
            <?= Html::dropDownList('preferencia', $preferencia, $preferencias, [
                'id' => 'filtro-preferencia',
                'class' => 'form-select',
                'prompt' => 'Todas las preferencias',
            ]) ?>
        </div>
        <div class="col-auto">
            <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
            <?php // Solo hace falta "Ver todas" cuando hay algún filtro aplicado. ?>
            <?php if ($q !== '' || $categoria !== '' || $preferencia !== null): ?>
                <?= Html::a('Ver todas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?php endif; ?>
        </div>
    </div>
<?= Html::endForm() ?>

<?php if (!$resultados): ?>
    <div class="empty-state">
        <h2>No se han encontrado recetas</h2>
    </div>
<?php else: ?>
    <div class="row g-3 mb-4">
        <?php // Una tarjeta por receta. Html::encode evita que se ejecute HTML guardado en la base de datos. ?>
        <?php foreach ($resultados as $receta): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <article class="modulo h-100">
                    <span class="page-eyebrow"><?= Html::encode($receta['Categoria']) ?></span>
                    <h2 class="text-break"><?= Html::encode($receta['Titulo']) ?></h2>
                    <?php // mt-auto empuja el botón al final de la tarjeta. ?>
                    <?= Html::a('Ver receta', ['ver', 'id' => $receta['Receta_ID']], [
                        'class' => 'btn btn-outline-primary btn-sm mt-auto',
                    ]) ?>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <?php // Botones de página: solo aparecen si hay más de una. ?>
    <?= LinkPager::widget(['pagination' => $recetas->getPagination()]) ?>
<?php endif; ?>