<?php
// Iniciar la sesión para poder manipularla
session_start();

// Eliminar todas las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// Eliminar la cookie de recordar usuario si existe
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/'); // Expirar la cookie
}

// Redirigir al login
header('Location: /public/login.php');
exit;
?>
