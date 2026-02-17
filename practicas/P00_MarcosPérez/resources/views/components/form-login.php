<?php
// Componente: Formulario de login
// Uso: incluir este archivo en la página de login: require 'resources/views/components/form-login.php'

$old = $_POST ?? [];
$errors = $errors ?? [];
?>

<!-- Cargar estilos compartidos de formularios -->
<link rel="stylesheet" href="/public/css/forms.css">

<form id="login-form" class="form-login" action="<?= $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
	<h2>Iniciar sesión</h2>

	<?php if (!empty($errors) && is_array($errors)): ?>
		<div class="form-errors" role="alert">
			<ul>
				<?php foreach ($errors as $err): ?>
					<li><?= htmlspecialchars($err) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<label for="login_identifier">Usuario o correo</label>
	<input id="login_identifier" name="identifier" type="text" required value="<?= htmlspecialchars($old['identifier'] ?? '') ?>">

	<label for="login_password">Contraseña</label>
	<input id="login_password" name="password" type="password" required>

	<label class="checkbox"><input type="checkbox" name="remember" value="1"> Recuérdame</label>

	<div class="form-actions">
		<button type="submit">Entrar</button>
	</div>

	<p class="form-note">¿No tienes cuenta? <a href="/public/register.php">Regístrate</a></p>
	<p class="form-note"><a href="#">¿Olvidaste la contraseña?</a></p>
</form>

<script>
// Pequeña mejora UX: enfocamos el primer input
document.addEventListener('DOMContentLoaded', function () {
	var first = document.getElementById('login_identifier');
	if (first) first.focus();
});
</script>

