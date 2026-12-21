<?php

use app\models\Usuario;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = $id === null ? 'Añadir receta' : 'Editar receta';
$autores = $autores === null ? null : array_map([Usuario::class, 'nombreVisible'], $autores);

// Filas de ingredientes que se pintan inicialmente: las que ya trae la receta
// (o las que llegan del formulario tras un error de validación). Si no hay
// ninguna, se muestra una fila vacía para empezar a añadir.
$filasIngredientes = [];
if (is_array($formulario->cantidades)) {
    foreach ($formulario->cantidades as $alimentoId => $cantidad) {
        if (array_key_exists($alimentoId, $alimentos) && is_scalar($cantidad) && (string) $cantidad !== '') {
            $filasIngredientes[] = [(string) $alimentoId, (string) $cantidad];
        }
    }
}
if (!$filasIngredientes) {
    $filasIngredientes[] = ['', ''];
}
?>
<div class="site-catalogo receta-form">

    <header class="page-head">
        <div class="page-head-main">
            <p class="page-eyebrow">Catálogo · Recetas</p>
            <h1><?= Html::encode($this->title) ?></h1>
            <p class="page-sub">
                <?= $id === null
                    ? 'Completa los datos de la receta, marca sus preferencias y añade sus ingredientes con las cantidades.'
                    : 'Actualiza los datos de la receta, sus preferencias o los ingredientes que la componen.' ?>
            </p>
        </div>
        <div class="page-actions">
            <?= Html::a('Volver a recetas', ['index', 'tipo' => 'recetas'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </header>

    <?php $form = ActiveForm::begin(['enableClientValidation' => false, 'options' => ['class' => 'row g-4']]); ?>

    <div class="col-lg-8">
        <section class="form-card">
            <div class="form-card-head">
                <h2 class="form-card-title">Datos de la receta</h2>
            </div>

            <?= $form->field($formulario, 'Titulo', [
                'inputOptions' => [
                    'class' => 'form-control',
                    'maxlength' => 200,
                    'placeholder' => 'Ej.: Tostada integral con aguacate y huevo',
                ],
            ])->textInput()->label('Título', ['class' => 'form-label']) ?>

            <div class="row g-3">
                <div class="col-md-<?= $autores !== null ? '6' : '12' ?>">
                    <?= $form->field($formulario, 'Categoria', [
                        'inputOptions' => [
                            'class' => 'form-control',
                            'maxlength' => 100,
                            'placeholder' => 'Ej.: Desayuno, Ensalada, Postre…',
                        ],
                    ])->textInput()->label('Categoría', ['class' => 'form-label']) ?>
                </div>
                <?php if ($autores !== null): ?>
                    <div class="col-md-6">
                        <?= $form->field($formulario, 'autor')->dropDownList($autores, [
                            'prompt' => 'Selecciona un nutricionista',
                        ])->label('Nutricionista', ['class' => 'form-label']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <?= $form->field($formulario, 'Instrucciones', [
                'inputOptions' => [
                    'class' => 'form-control',
                    'rows' => 7,
                    'placeholder' => "1. Tuesta el pan integral.\n2. Machaca el aguacate y extiéndelo por encima.\n3. Añade el huevo cocido y aliña con aceite de oliva.",
                ],
            ])->textarea()->label('Instrucciones', ['class' => 'form-label'])->hint('Escribe un paso por línea; se mostrarán respetando los saltos de línea.') ?>
        </section>

        <section class="form-card">
            <div class="form-card-head">
                <h2 class="form-card-title">Ingredientes</h2>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="chip chip--blue" id="ingredientes-seleccionados">0 ingredientes añadidos</span>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="btn-anadir-ingrediente">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                        Añadir ingrediente
                    </button>
                </div>
            </div>

            <p class="form-hint">
                Añade solo los alimentos que lleva la receta e indica su cantidad en gramos. Puedes añadir tantos como necesites.
            </p>

            <?php if ($formulario->hasErrors('cantidades')): ?>
                <div class="alert alert-danger py-2 px-3 mt-3 mb-0" role="alert">
                    <?= Html::error($formulario, 'cantidades', ['tag' => false]) ?>
                </div>
            <?php endif; ?>

            <div class="ingredientes-lista mt-3" id="ingredientes-lista">
                <?php foreach ($filasIngredientes as [$alimentoId, $cantidad]): ?>
                    <div class="ingrediente-fila<?= $alimentoId !== '' && $cantidad !== '' ? ' is-filled' : '' ?>">
                        <select class="form-select ingrediente-select" aria-label="Alimento">
                            <option value="">Selecciona un alimento…</option>
                            <?php foreach ($alimentos as $id => $nombre): ?>
                                <option value="<?= (int) $id ?>"<?= (string) $id === $alimentoId ? ' selected' : '' ?>><?= Html::encode($nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="input-group ingrediente-cantidad">
                            <input
                                type="text"
                                inputmode="decimal"
                                class="form-control"
                                placeholder="0"
                                autocomplete="off"
                                aria-label="Cantidad en gramos"
                                value="<?= Html::encode($cantidad) ?>"
                                <?= $alimentoId !== '' ? 'name="DynamicModel[cantidades][' . (int) $alimentoId . ']"' : 'disabled' ?>
                            >
                            <span class="input-group-text">g</span>
                        </div>
                        <button type="button" class="ingrediente-quitar" aria-label="Quitar ingrediente" title="Quitar ingrediente">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12"/><path d="M18 6 6 18"/></svg>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="form-card receta-side">
            <div class="form-card-head">
                <h2 class="form-card-title">Preferencias</h2>
            </div>

            <p class="form-hint">
                Marca las preferencias que cumple la receta. Puedes seleccionar varias.
            </p>

            <?= $form->field($formulario, 'preferencias', [
                'options' => ['class' => 'mb-0 preferencias-chips'],
            ])->checkboxList($preferencias)->label('Preferencias que cumple', ['class' => 'visually-hidden']) ?>

            <hr class="my-4">

            <div class="d-grid gap-2">
                <?= Html::submitButton(
                    $id === null ? 'Guardar receta' : 'Guardar cambios',
                    ['class' => 'btn btn-primary btn-lg'],
                ) ?>
                <?= Html::a('Cancelar', ['index', 'tipo' => 'recetas'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        </section>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$this->registerJs(<<<'JS'
(() => {
    const lista = document.getElementById('ingredientes-lista');
    const btnAnadir = document.getElementById('btn-anadir-ingrediente');
    const resumen = document.getElementById('ingredientes-seleccionados');
    if (!lista || !btnAnadir) {
        return;
    }

    const filas = () => Array.from(lista.querySelectorAll('.ingrediente-fila'));

    const sincronizar = () => {
        const todas = filas();
        const usados = new Set();

        // Nombre del campo (DynamicModel[cantidades][ID]), estado y resaltado de cada fila.
        todas.forEach((fila) => {
            const select = fila.querySelector('.ingrediente-select');
            const input = fila.querySelector('.ingrediente-cantidad .form-control');
            const alimento = select.value;

            if (alimento !== '') {
                usados.add(alimento);
                input.disabled = false;
                input.name = `DynamicModel[cantidades][${alimento}]`;
            } else {
                input.disabled = true;
                input.removeAttribute('name');
            }
            fila.classList.toggle('is-filled', alimento !== '' && input.value.trim() !== '');
        });

        // Un alimento ya elegido en una fila no se puede volver a elegir en otra.
        todas.forEach((fila) => {
            const select = fila.querySelector('.ingrediente-select');
            Array.from(select.options).forEach((opcion) => {
                if (opcion.value === '') {
                    return;
                }
                opcion.disabled = opcion.value !== select.value && usados.has(opcion.value);
            });
        });

        // La última fila que queda no se puede quitar: siempre hay al menos una.
        const soloUna = todas.length <= 1;
        todas.forEach((fila) => {
            const quitar = fila.querySelector('.ingrediente-quitar');
            if (quitar) {
                quitar.hidden = soloUna;
            }
        });

        const conCantidad = todas.filter((fila) => {
            const select = fila.querySelector('.ingrediente-select');
            const input = fila.querySelector('.ingrediente-cantidad .form-control');
            return select.value !== '' && input.value.trim() !== '';
        }).length;

        if (resumen) {
            resumen.textContent = conCantidad === 1 ? '1 ingrediente añadido' : `${conCantidad} ingredientes añadidos`;
        }
    };

    const preparar = (fila) => {
        const select = fila.querySelector('.ingrediente-select');
        const input = fila.querySelector('.ingrediente-cantidad .form-control');
        const quitar = fila.querySelector('.ingrediente-quitar');

        select.addEventListener('change', () => {
            sincronizar();
            if (select.value !== '') {
                input.focus();
            }
        });

        input.addEventListener('input', sincronizar);
        input.addEventListener('keydown', (evento) => {
            // Evita enviar el formulario sin querer al pulsar Intro dentro de una cantidad.
            if (evento.key === 'Enter') {
                evento.preventDefault();
            }
        });

        quitar.addEventListener('click', () => {
            fila.remove();
            sincronizar();
        });
    };

    const crearFila = () => {
        const base = filas()[0];
        if (!base) {
            return null;
        }
        const fila = base.cloneNode(true);
        const select = fila.querySelector('.ingrediente-select');
        const input = fila.querySelector('.ingrediente-cantidad .form-control');
        const quitar = fila.querySelector('.ingrediente-quitar');

        Array.from(select.options).forEach((opcion) => {
            opcion.disabled = false;
            opcion.selected = opcion.value === '';
        });
        select.value = '';
        input.value = '';
        input.disabled = true;
        input.removeAttribute('name');
        fila.classList.remove('is-filled');
        if (quitar) {
            quitar.hidden = false;
        }
        preparar(fila);
        return fila;
    };

    btnAnadir.addEventListener('click', () => {
        // Si ya hay una fila vacía, se reutiliza en lugar de crear otra.
        const vacia = filas().find((fila) => fila.querySelector('.ingrediente-select').value === '');
        if (vacia) {
            vacia.querySelector('.ingrediente-select').focus();
            return;
        }

        const nueva = crearFila();
        if (!nueva) {
            return;
        }
        lista.appendChild(nueva);
        sincronizar();
        nueva.querySelector('.ingrediente-select').focus();
    });

    filas().forEach(preparar);
    sincronizar();
})();
JS);
