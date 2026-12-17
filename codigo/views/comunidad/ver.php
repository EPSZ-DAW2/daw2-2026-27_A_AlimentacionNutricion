<?php

use yii\helpers\Html;

$this->title = $contenido['Titulo'];
$clave = $tipo === 'publicaciones' ? 'Publicacion_ID' : 'Receta_ID';
$destinoController = $destino === 'publicacion' ? 'publicacion' : 'receta';
?>
<h1><?= Html::encode($contenido['Titulo']) ?></h1>
<p class="text-muted">
    <?= $tipo === 'publicaciones' ? Html::encode($contenido['Contenido']) : Html::encode($contenido['Instrucciones']) ?>
</p>
<p>
    <span class="badge bg-secondary"><?= Html::encode($titulo) ?></span>
    <?= Html::encode($contenido['Autor']) ?>
</p>

<p>
    <?= Html::a('Comentar', ['/comentario/crear', 'destino' => $destinoController, 'id' => $contenido[$clave]], ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Volver a la comunidad', ['index', 'tipo' => $tipo], ['class' => 'btn btn-outline-secondary']) ?>
</p>

<?= $comentarios ?>
