<?php
// Componente: Formulario de eliminación de figurine
// Uso: incluir este archivo en la página de eliminación de figurine: require 'resources/views/components/form-delfigurine.php'
// Requiere: $figurines (array de figurines disponibles para seleccionar)

$figurines = $figurines ?? [];
$old = $_POST ?? [];
$errors = $errors ?? [];
?>

<!-- Cargar estilos compartidos de formularios -->
<link rel="stylesheet" href="/public/css/forms.css">
<form id="delete-figurine-form" class="form-delete-figurine" action="<?= $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
	<h2>Eliminar Figurina</h2>

	<?php if (!empty($errors) && is_array($errors)): ?>
		<div class="form-errors" role="alert">
			<ul>
				<?php foreach ($errors as $err): ?>
					<li><?= htmlspecialchars($err) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<label for="delete_figurine_id">Selecciona la Figurina a Eliminar</label>
	<select id="delete_figurine_id" name="id" required>
		<option value="">Selecciona una figurina</option>
		<?php foreach ($figurines as $figurine): ?>
			<option value="<?= htmlspecialchars($figurine->getId()) ?>" <?= ($old['id'] ?? '') === $figurine->getId() ? 'selected' : '' ?>>
				<?= htmlspecialchars($figurine->getName()) ?> (ID: <?= htmlspecialchars($figurine->getId()) ?>)
			</option>
		<?php endforeach; ?>
	</select>

	<div class="form-actions">
		<button type="submit" class="btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar esta figurina? Esta acción no se puede deshacer.')">Eliminar Figurina</button>
		<a href="/figurines" class="btn-secondary">Cancelar</a>
	</div>
</form>

<script>
// Pequeña mejora UX: enfocamos el select
document.addEventListener('DOMContentLoaded', function () {
	var select = document.getElementById('delete_figurine_id');
	if (select) select.focus();
});
</script>
