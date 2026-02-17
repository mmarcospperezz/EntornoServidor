<?php
// Componente: Formulario de registro
// Uso: incluir este archivo en la página de registro: require 'resources/views/components/form-register.php'
$old = $_POST ?? [];
$errors = $errors ?? [];
?>
<!-- Cargar estilos compartidos de formularios -->
<link rel="stylesheet" href="/public/css/forms.css">

<form id="register-form" class="form-register" action="<?= $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
	<h2>Crear cuenta</h2>

	<?php if (!empty($errors) && is_array($errors)): ?>
		<div class="form-errors" role="alert">
			<ul>
				<?php foreach ($errors as $err): ?>
					<li><?= htmlspecialchars($err) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<label for="username">Usuario</label>
	<input id="username" name="username" type="text" required minlength="3" maxlength="30" value="<?= htmlspecialchars($old['username'] ?? '') ?>">

	<label for="email">Correo electrónico</label>
	<input id="email" name="email" type="email" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">

	<label for="password">Contraseña</label>
	<input id="password" name="password" type="password" required minlength="6">

	<label for="password_confirm">Confirmar contraseña</label>
	<input id="password_confirm" name="password_confirm" type="password" required minlength="6">

	<div class="form-actions">
		<button type="submit">Crear cuenta</button>
	</div>
	<p class="form-note">¿Ya tienes cuenta? <a href="/public/login.php">Inicia sesión</a></p>
</form>

<script>
// Validación simple: verificar que las contraseñas coincidan antes de enviar
document.addEventListener('DOMContentLoaded', function () {
	var form = document.getElementById('register-form');
	var pass = document.getElementById('password');
	var pass2 = document.getElementById('password_confirm');

	if (!form) return;

	form.addEventListener('submit', function (e) {
		var errors = [];
		if (pass && pass2 && pass.value !== pass2.value) {
			errors.push('Las contraseñas no coinciden');
		}
		if (errors.length) {
			e.preventDefault();
			var container = form.querySelector('.form-errors');
			if (!container) {
				container = document.createElement('div');
				container.className = 'form-errors';
				container.setAttribute('role', 'alert');
				form.insertBefore(container, form.firstChild);
			}
			container.innerHTML = '<ul>' + errors.map(function (x) { return '<li>' + x + '</li>'; }).join('') + '</ul>';
			container.scrollIntoView({behavior: 'smooth'});
		}
	});
});
</script>

