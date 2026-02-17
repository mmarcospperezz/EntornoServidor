<?php
// Componente: Formulario de creación de figurine
// Uso: incluir este archivo en la página de creación de figurine: require 'resources/views/components/form-figurine.php'

$old = $_POST ?? [];
$errors = $errors ?? [];
?>

<!-- Cargar estilos compartidos de formularios -->
<link rel="stylesheet" href="/public/css/forms.css">

<form id="figurine-form" class="form-figurine" action="<?= $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
	<h2>Crear Figurina</h2>

	<?php if (!empty($errors) && is_array($errors)): ?>
		<div class="form-errors" role="alert">
			<ul>
				<?php foreach ($errors as $err): ?>
					<li><?= htmlspecialchars($err) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<label for="figurine_name">Nombre de la Figurina</label>
	<input id="figurine_name" name="name" type="text" required value="<?= htmlspecialchars($old['name'] ?? '') ?>">

	<label for="figurine_description">Descripción</label>
	<textarea id="figurine_description" name="description" rows="4" required><?= htmlspecialchars($old['description'] ?? '') ?></textarea>

	<label for="figurine_price">Precio (€)</label>
	<input id="figurine_price" name="price" type="number" step="0.01" min="0" required value="<?= htmlspecialchars($old['price'] ?? '') ?>">

	<label for="figurine_stock">Stock</label>
	<input id="figurine_stock" name="stock" type="number" min="0" required value="<?= htmlspecialchars($old['stock'] ?? '') ?>">

	<label for="figurine_material">Material</label>
	<input id="figurine_material" name="material" type="text" required value="<?= htmlspecialchars($old['material'] ?? '') ?>">

	<label for="figurine_dimensions">Dimensiones</label>
	<input id="figurine_dimensions" name="dimensions" type="text" required value="<?= htmlspecialchars($old['dimensions'] ?? '') ?>">

	<label for="figurine_series">Serie</label>
	<input id="figurine_series" name="series" type="text" required value="<?= htmlspecialchars($old['series'] ?? '') ?>">

	<div class="form-actions">
		<button type="submit">Crear Figurina</button>
	</div>
</form>

<script>
// Pequeña mejora UX: enfocamos el primer input
document.addEventListener('DOMContentLoaded', function () {
	var first = document.getElementById('figurine_name');
	if (first) first.focus();
});
</script>
