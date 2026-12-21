<?php

use app\models\Usuario;
use yii\helpers\Html;

$this->title = 'Perfil de seguimiento';
$perfiles = array_map([Usuario::class, 'nombreVisible'], $perfiles);
?>

<h1><?= Html::encode($this->title) ?></h1>
<?php if ($perfiles): ?>
    <?= Html::beginForm(['perfil'], 'post', ['class' => 'd-flex flex-wrap gap-2 align-items-center']) ?>
    <?= Html::label('Usuario registrado', 'perfil-a4') ?>
    <?= Html::dropDownList('perfil', $seleccionado, $perfiles, [
        'id' => 'perfil-a4', 'class' => 'form-select w-auto', 'prompt' => 'Elige un usuario', 'required' => true,
    ]) ?>
    <?= Html::submitButton('Abrir diario', ['class' => 'btn btn-primary']) ?>
    <?= Html::endForm() ?>
<?php else: ?>
    <p>Todavía no hay perfiles registrados.</p>
<?php endif; ?>
