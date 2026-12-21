<?php

use app\models\Usuario;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = $id === null ? 'Añadir receta' : 'Editar receta';
$autores = $autores === null ? null : array_map([Usuario::class, 'nombreVisible'], $autores);
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php $form = ActiveForm::begin(['enableClientValidation' => false]); ?>
<?= $form->field($formulario, 'Titulo')->textInput(['maxlength' => 200])->label('Título') ?>
<?= $form->field($formulario, 'Categoria')->textInput(['maxlength' => 100])->label('Categoría') ?>
<?= $form->field($formulario, 'Instrucciones')->textarea(['rows' => 5]) ?>
<?php if ($autores !== null): ?>
    <?= $form->field($formulario, 'autor')->dropDownList($autores, ['prompt' => 'Selecciona un nutricionista'])->label('Nutricionista') ?>
<?php endif; ?>

<?php // Una casilla por preferencia. Las que ya tiene la receta salen marcadas. ?>
<?= $form->field($formulario, 'preferencias')->checkboxList($preferencias)->label('Preferencias que cumple') ?>
<fieldset class="mb-3">
    <legend>Ingredientes</legend>
    <?= Html::error($formulario, 'cantidades', ['class' => 'text-danger']) ?>
    <?php foreach ($alimentos as $alimento => $nombre): ?>
        <div class="row align-items-center mb-2">
            <?= Html::label(Html::encode($nombre) . ' (g)', 'cantidad-' . $alimento, ['class' => 'col-sm-5 col-form-label']) ?>
            <div class="col-sm-4">
                <?= Html::textInput('DynamicModel[cantidades][' . $alimento . ']',
                    is_array($formulario->cantidades) && is_scalar($formulario->cantidades[$alimento] ?? null) ? $formulario->cantidades[$alimento] : '',
                    ['id' => 'cantidad-' . $alimento, 'inputmode' => 'decimal', 'class' => 'form-control']) ?>
            </div>
        </div>
    <?php endforeach; ?>
</fieldset>
<?= Html::submitButton('Guardar receta', ['class' => 'btn btn-primary']) ?>
<?= Html::a('Cancelar', ['index', 'tipo' => 'recetas'], ['class' => 'btn btn-outline-secondary']) ?>
<?php ActiveForm::end(); ?>
