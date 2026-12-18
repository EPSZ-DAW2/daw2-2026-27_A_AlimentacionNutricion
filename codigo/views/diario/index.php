<?php

use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

$this->title = 'Mi diario';
$medidas = [
    'kcal' => ['Calorías', 'kcal'],
    'proteina' => ['Proteínas', 'g'],
    'carbohidratos' => ['Carbohidratos', 'g'],
    'grasas' => ['Grasas', 'g'],
    'agua' => ['Agua', 'ml'],
];
$urlAvisos = Json::htmlEncode(Url::to(['avisos', 'fecha' => $fecha]));
$this->registerJs(<<<JS
const contenedorAvisos = document.getElementById('avisos-del-diario');
window.setInterval(async () => {
    if (document.hidden || contenedorAvisos.contains(document.activeElement)) {
        return;
    }

    const respuesta = await fetch($urlAvisos).catch(() => null);
    if (!respuesta || !respuesta.ok || respuesta.redirected) {
        return;
    }

    const contenido = document.createElement('template');
    contenido.innerHTML = await respuesta.text();
    if (contenido.content.textContent.trim() !== contenedorAvisos.textContent.trim()
        && !contenedorAvisos.contains(document.activeElement)) {
        contenedorAvisos.replaceChildren(contenido.content);
    }
}, 30000);
JS);
?>
<h1><?= Html::encode($this->title) ?></h1>

<section id="avisos-del-diario" aria-live="polite">
    <?= $this->render('_avisos', ['pendientes' => $pendientes, 'fecha' => $fecha]) ?>
</section>

<h2>Resumen diario</h2>
<p>
    <?= Html::a('Ver semana', ['informe', 'periodo' => 'semana', 'fecha' => $fecha], ['class' => 'btn btn-outline-secondary']) ?>
    <?= Html::a('Ver mes', ['informe', 'periodo' => 'mes', 'fecha' => $fecha], ['class' => 'btn btn-outline-secondary']) ?>
</p>
<?= Html::beginForm(['index'], 'get', ['class' => 'd-flex flex-wrap gap-2 align-items-center mb-3']) ?>
<?= Html::label('Fecha del resumen', 'fecha-resumen') ?>
<?= Html::input('date', 'fecha', $fecha, ['id' => 'fecha-resumen', 'class' => 'form-control w-auto', 'required' => true]) ?>
<?= Html::submitButton('Ver día', ['class' => 'btn btn-outline-primary']) ?>
<?= Html::endForm() ?>

<div class="table-responsive mb-3">
<table class="table table-bordered">
    <thead>
        <tr><th>Consumo</th><th>Registrado</th><th>Meta</th><th>Progreso</th></tr>
    </thead>
    <tbody>
        <?php foreach ($medidas as $clave => [$etiqueta, $unidad]): ?>
            <?php
            $decimales = $clave === 'agua' ? 0 : 2;
            $consumo = (float) $resumen[$clave];
            $objetivo = $meta === null ? null : (float) $meta[$clave];
            ?>
            <tr>
                <th scope="row"><?= Html::encode($etiqueta) ?></th>
                <td><?= number_format($consumo, $decimales, ',', '.') ?> <?= $unidad ?></td>
                <td><?= $objetivo === null ? '—' : number_format($objetivo, $decimales, ',', '.') . ' ' . $unidad ?></td>
                <td><?= $objetivo > 0 ? number_format($consumo / $objetivo * 100, 1, ',', '.') . ' %' : '—' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php if ($meta === null): ?>
    <p>No tienes una meta configurada para este día.</p>
<?php endif; ?>

<h2>Comidas</h2>
<?php if (!$recetas): ?>
    <p>El catálogo todavía no tiene recetas disponibles.</p>
<?php else: ?>
    <?php $form = ActiveForm::begin(['id' => 'form-comida', 'enableClientValidation' => false]); ?>
    <?= $form->field($comida, 'fecha')->input('date', ['name' => 'Comida[fecha]', 'id' => 'comida-fecha']) ?>
    <?= $form->field($comida, 'momento')->dropDownList($momentos, ['name' => 'Comida[momento]', 'id' => 'comida-momento']) ?>
    <?= $form->field($comida, 'receta')->dropDownList($recetas, ['name' => 'Comida[receta]', 'id' => 'comida-receta', 'prompt' => 'Selecciona una receta']) ?>
    <?= Html::submitButton('Guardar comida', ['class' => 'btn btn-primary']) ?>
    <?php ActiveForm::end(); ?>
<?php endif; ?>

<?= GridView::widget([
    'dataProvider' => $comidas,
    'columns' => ['Fecha:date', 'Momento', 'Titulo:text:Receta', 'kcal:decimal:kcal',
        'proteina:decimal:Proteína (g)', 'carbohidratos:decimal:Carbohidratos (g)', 'grasas:decimal:Grasas (g)',
        [
            'header' => 'Acciones',
            'format' => 'raw',
            'value' => static function ($fila) use ($fecha) {
                $id = $fila['Comida_ID'];

                return Html::a('Editar', ['editar-comida', 'id' => $id], ['class' => 'btn btn-sm btn-outline-primary me-2'])
                    . Html::beginForm(['eliminar-comida', 'id' => $id, 'fecha' => $fecha], 'post', ['class' => 'd-inline'])
                    . Html::submitButton('Eliminar', [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'onclick' => "return confirm('¿Eliminar esta comida y todas sus recetas?');",
                    ])
                    . Html::endForm();
            },
        ],
    ],
]) ?>

<h2>Agua</h2>
<p>Al registrar una toma, se añade al consumo de hoy.</p>
<?php $form = ActiveForm::begin(['id' => 'form-agua', 'enableClientValidation' => false]); ?>
<?= $form->field($agua, 'cantidad')->input('number', ['name' => 'Agua[cantidad]', 'id' => 'agua-cantidad', 'min' => 1])->label('Cantidad (ml)') ?>
<?= Html::submitButton('Registrar agua', ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>
<ul class="lista-registros">
    <?php foreach ($tomas as $toma): ?>
        <li><?= Html::encode($toma['Fecha'] . ' · ' . $toma['Cantidad'] . ' ml') ?></li>
    <?php endforeach; ?>
</ul>

<h2>Recordatorios diarios</h2>
<?php $form = ActiveForm::begin(['id' => 'form-recordatorio', 'enableClientValidation' => false]); ?>
<?= $form->field($recordatorio, 'tipo')->dropDownList(['Comida' => 'Comida', 'Agua' => 'Agua'], ['name' => 'Recordatorio[tipo]', 'id' => 'recordatorio-tipo']) ?>
<?= $form->field($recordatorio, 'hora')->input('time', ['name' => 'Recordatorio[hora]', 'id' => 'recordatorio-hora']) ?>
<?= Html::submitButton('Crear recordatorio', ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>
<ul class="lista-registros">
    <?php foreach ($avisos as $aviso): ?>
        <li>
            <?= Html::encode($aviso['Tipo'] . ' · ' . substr($aviso['Hora'], 0, 5)) ?>
            <?= Html::beginForm(['cambiar-recordatorio', 'id' => $aviso['Recordatorio_ID'], 'fecha' => $fecha], 'post', ['class' => 'd-inline']) ?>
            <?= Html::submitButton($aviso['Activo'] ? 'Desactivar' : 'Activar', ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            <?= Html::endForm() ?>
        </li>
    <?php endforeach; ?>
</ul>
