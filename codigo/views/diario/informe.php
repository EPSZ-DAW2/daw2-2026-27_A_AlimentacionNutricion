<?php

use yii\grid\GridView;
use yii\helpers\Html;

$this->title = $periodo === 'semana' ? 'Informe semanal' : 'Informe mensual';
$medidas = [
    'kcal' => ['Calorías', 'kcal'],
    'proteina' => ['Proteínas', 'g'],
    'carbohidratos' => ['Carbohidratos', 'g'],
    'grasas' => ['Grasas', 'g'],
    'agua' => ['Agua', 'ml'],
];
$dias = $inicio->diff($fin)->days;
?>

<h1><?= Html::encode($this->title) ?></h1>
<p>Del <?= $inicio->format('d/m/Y') ?> al <?= $fin->modify('-1 day')->format('d/m/Y') ?></p>
<p><?= Html::a('Volver al resumen diario', ['index', 'fecha' => $fecha]) ?></p>

<?= Html::beginForm(['informe'], 'get', ['class' => 'd-flex flex-wrap gap-2 align-items-center mb-3']) ?>
<?= Html::label('Periodo', 'periodo') ?>
<?= Html::dropDownList('periodo', $periodo, ['semana' => 'Semana', 'mes' => 'Mes'], ['id' => 'periodo', 'class' => 'form-select w-auto']) ?>
<?= Html::label('Fecha dentro del periodo', 'fecha-informe') ?>
<?= Html::input('date', 'fecha', $fecha, ['id' => 'fecha-informe', 'class' => 'form-control w-auto', 'required' => true]) ?>
<?= Html::submitButton('Ver informe', ['class' => 'btn btn-primary']) ?>
<?= Html::endForm() ?>

<h2>Consumo y metas</h2>
<p>Metas configuradas en <?= $metas['dias'] ?> de <?= $dias ?> días.</p>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr><th>Consumo</th><th>Registrado</th><th>Metas acumuladas</th><th>Progreso</th></tr>
        </thead>
        <tbody>
            <?php foreach ($medidas as $clave => [$etiqueta, $unidad]): ?>
                <?php
                $decimales = $clave === 'agua' ? 0 : 2;
                $objetivo = $metas['totales'][$clave];
                ?>
                <tr>
                    <th scope="row"><?= $etiqueta ?></th>
                    <td><?= number_format($consumo[$clave], $decimales, ',', '.') ?> <?= $unidad ?></td>
                    <td><?= $metas['dias'] ? number_format($objetivo, $decimales, ',', '.') . ' ' . $unidad : '—' ?></td>
                    <td><?= $metas['dias'] === $dias && $objetivo > 0 ? number_format($consumo[$clave] / $objetivo * 100, 1, ',', '.') . ' %' : '—' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if ($metas['dias'] < $dias): ?>
    <p>El porcentaje se muestra cuando todos los días del periodo tienen meta.</p>
<?php endif; ?>

<h2>Actividad física</h2>
<p><?= (int) $totalesActividad['minutos'] ?> min · <?= number_format($totalesActividad['kcal'], 2, ',', '.') ?> kcal gastadas</p>
<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $actividades,
        'layout' => "{items}\n{pager}",
        'emptyText' => 'No hay actividades registradas en este periodo.',
        'columns' => [
            ['attribute' => 'Fecha', 'value' => static fn ($fila) => substr($fila['Fecha'], 0, 10), 'format' => ['date', 'php:d/m/Y']],
            ['attribute' => 'Duracion', 'label' => 'Duración (min)'],
            ['attribute' => 'Kcal', 'label' => 'Calorías gastadas (kcal)'],
        ],
    ]) ?>
</div>
