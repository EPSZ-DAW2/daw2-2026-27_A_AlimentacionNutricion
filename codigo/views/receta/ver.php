<?php

/** @var yii\web\View $this */
/** @var array $receta */
/** @var array $ingredientes */
/** @var array $totales Suma de kcal y macros de toda la receta */
/** @var float $gramos Peso total de los ingredientes */
/** @var array $por100 Kcal y macros por cada 100 g de receta */

use yii\helpers\Html;

$this->title = $receta['Titulo'];
// Función corta para escribir los números a la española: 172,20
$numero = static fn ($valor): string => number_format((float) $valor, 2, ',', '.');
?>
<div class="page-head">
    <div class="page-head-main">
        <span class="page-eyebrow"><?= Html::encode($receta['Categoria']) ?></span>
        <h1 class="text-break"><?= Html::encode($receta['Titulo']) ?></h1>
        <p class="page-sub"><?= $numero($totales['kcal']) ?> kcal en total · <?= $numero($por100['kcal']) ?> kcal por 100 g</p>
    </div>
    <?= Html::a('Volver a recetas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
</div>

<h2>Ingredientes</h2>
<div class="table-responsive mb-4">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Ingrediente</th>
                <th scope="col" class="text-end">Cantidad</th>
                <th scope="col" class="text-end">Energía</th>
                <th scope="col" class="text-end">Proteínas</th>
                <th scope="col" class="text-end">Carbohidratos</th>
                <th scope="col" class="text-end">Grasas</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ingredientes as $ingrediente): ?>
                <tr>
                    <th scope="row"><?= Html::encode($ingrediente['Nombre']) ?></th>
                    <td class="text-end"><?= $numero($ingrediente['Cantidad_g']) ?> g</td>
                    <td class="text-end"><?= $numero($ingrediente['kcal']) ?> kcal</td>
                    <td class="text-end"><?= $numero($ingrediente['proteina']) ?> g</td>
                    <td class="text-end"><?= $numero($ingrediente['carbohidratos']) ?> g</td>
                    <td class="text-end"><?= $numero($ingrediente['grasas']) ?> g</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th scope="row">Total de la receta</th>
                <td class="text-end"><?= $numero($gramos) ?> g</td>
                <td class="text-end"><?= $numero($totales['kcal']) ?> kcal</td>
                <td class="text-end"><?= $numero($totales['proteina']) ?> g</td>
                <td class="text-end"><?= $numero($totales['carbohidratos']) ?> g</td>
                <td class="text-end"><?= $numero($totales['grasas']) ?> g</td>
            </tr>
            <tr>
                <th scope="row">Por cada 100 g</th>
                <td class="text-end">100,00 g</td>
                <td class="text-end"><?= $numero($por100['kcal']) ?> kcal</td>
                <td class="text-end"><?= $numero($por100['proteina']) ?> g</td>
                <td class="text-end"><?= $numero($por100['carbohidratos']) ?> g</td>
                <td class="text-end"><?= $numero($por100['grasas']) ?> g</td>
            </tr>
        </tfoot>
    </table>
</div>

<h2>Preparación</h2>
<?php // nl2br respeta los saltos de línea que escribió el nutricionista. ?>
<p><?= nl2br(Html::encode($receta['Instrucciones'])) ?></p>