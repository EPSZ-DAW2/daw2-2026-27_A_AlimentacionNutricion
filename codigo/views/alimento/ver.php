<?php

use yii\helpers\Html;

$this->title = $alimento['Nombre'] . ' · Ficha nutricional';
$volver = ['index'];
if ($q !== '') {
    $volver['q'] = $q;
}
if ($page > 1) {
    $volver['page'] = $page;
}
$macros = [
    'Proteina_100g' => 'Proteínas',
    'Carbohidratos_100g' => 'Carbohidratos',
    'Grasas_100g' => 'Grasas',
];
?>
<div class="page-head">
    <div class="page-head-main">
        <span class="page-eyebrow">Ficha nutricional</span>
        <h1 class="text-break"><?= Html::encode($alimento['Nombre']) ?></h1>
        <p class="page-sub">Código de barras <?= (int) $alimento['Alimento_ID'] ?></p>
    </div>
    <?= Html::a('Volver a alimentos', $volver, ['class' => 'btn btn-outline-secondary']) ?>
</div>

<div class="row g-4 align-items-stretch">
    <div class="col-12 col-md-4">
        <section class="modulo modulo-principal h-100 justify-content-center">
            <h2>Energía por 100 g</h2>
            <strong class="fs-2"><?= number_format($alimento['Kcal_100g'], 2, ',', '.') ?> kcal</strong>
        </section>
    </div>
    <div class="col-12 col-md-8">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr><th scope="col">Macronutriente</th><th scope="col" class="text-end">Por 100 g</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($macros as $campo => $nombre): ?>
                        <tr>
                            <th scope="row"><?= $nombre ?></th>
                            <td class="text-end"><?= number_format($alimento[$campo], 2, ',', '.') ?> g</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
