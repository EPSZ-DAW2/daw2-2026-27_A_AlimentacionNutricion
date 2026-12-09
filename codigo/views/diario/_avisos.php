<?php

use yii\helpers\Html;

?>
<?php foreach ($pendientes as $aviso): ?>
    <div class="alert alert-warning d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <span>
            <?= Html::encode(substr($aviso['Hora'], 0, 5) . ' · ' . (strtolower($aviso['Tipo']) === 'agua'
                ? 'Recuerda beber agua.' : 'Recuerda registrar tu comida.')) ?>
        </span>
        <?= Html::beginForm(['marcar-aviso-visto', 'id' => $aviso['Recordatorio_ID'], 'fecha' => $fecha], 'post') ?>
        <?= Html::submitButton('Marcar como visto', ['class' => 'btn btn-sm btn-outline-dark']) ?>
        <?= Html::endForm() ?>
    </div>
<?php endforeach; ?>
