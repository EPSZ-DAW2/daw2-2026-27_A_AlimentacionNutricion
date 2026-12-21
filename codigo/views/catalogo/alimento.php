<?php

use app\models\Usuario;
use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = $id === null ? 'Añadir alimento' : 'Editar alimento';
$nutricionistas = $nutricionistas === null ? null : array_map([Usuario::class, 'nombreVisible'], $nutricionistas);
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php if ($id !== null): ?>
    <p>Código de barras <?= (int) $id ?></p>
<?php endif; ?>
<?php $form = ActiveForm::begin(['enableClientValidation' => false]); ?>
<?php if ($pideCodigo): ?>
    <?= $form->field($formulario, 'Alimento_ID')->textInput([
        'inputmode' => 'numeric', 'maxlength' => 10,
    ])->label('Código de barras') ?>
<?php endif; ?>
<?php if ($nutricionistas !== null): ?>
    <?= $form->field($formulario, 'responsable')->dropDownList($nutricionistas, [
        'prompt' => 'Selecciona un nutricionista',
    ])->label('Actuar como nutricionista')->hint('El historial guardará el perfil seleccionado.') ?>
    <?php if (!$nutricionistas): ?>
        <p class="text-danger">No hay nutricionistas activos con los que registrar el cambio.</p>
    <?php endif; ?>
<?php endif; ?>
<?= $form->field($formulario, 'Nombre')->textInput(['maxlength' => 150]) ?>
<?= $form->field($formulario, 'Kcal_100g')->textInput(['inputmode' => 'decimal'])->label('Kilocalorías por 100 g') ?>
<?= $form->field($formulario, 'Proteina_100g')->textInput(['inputmode' => 'decimal'])->label('Proteínas por 100 g') ?>
<?= $form->field($formulario, 'Carbohidratos_100g')->textInput(['inputmode' => 'decimal'])->label('Carbohidratos por 100 g') ?>
<?= $form->field($formulario, 'Grasas_100g')->textInput(['inputmode' => 'decimal'])->label('Grasas por 100 g') ?>
<?= Html::submitButton('Guardar alimento', ['class' => 'btn btn-primary']) ?>
<?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
<?php ActiveForm::end(); ?>

<?php if ($historial !== null): ?>
    <h2 class="mt-4">Historial de ediciones</h2>
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $historial,
            'layout' => "{items}\n{pager}",
            'emptyText' => 'Este alimento todavía no tiene ediciones.',
            'columns' => [
                [
                    'attribute' => 'Fecha',
                    'label' => 'Fecha y hora',
                    'value' => static fn ($fila) => (new DateTimeImmutable($fila['Fecha']))->format('d/m/Y H:i:s'),
                ],
                [
                    'attribute' => 'Username',
                    'label' => 'Nutricionista',
                    'value' => static fn ($fila) => Usuario::nombreVisible($fila['Username']),
                ],
            ],
        ]) ?>
    </div>
<?php endif; ?>
