<?php
// Página de login
// Maneja la autenticación de usuarios

session_start();

// Si ya está logueado, redirigir
if (isset($_SESSION['user_id'])) {
    header('Location: /public/index-new.php');
    exit;
}

$errors = [];
$old = [];

// Manejar el POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    // Validaciones básicas
    if (empty($identifier)) {
        $errors[] = 'El usuario o correo es obligatorio.';
    }
    if (empty($password)) {
        $errors[] = 'La contraseña es obligatoria.';
    }

    if (empty($errors)) {
        require_once '../app/repositories/user-DAO.php';
        $dao = new UserDAO();
        $user = $dao->findByIdentifier($identifier);
        if ($user && password_verify($password, $user->getPassword())) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_name'] = $user->getUsername();

            if ($remember) {
                // Establecer cookie para recordar (1 semana)
                setcookie('remember_user', $identifier, time() + (7 * 24 * 60 * 60));
            }

            header('Location: /public/index-new.php');
            exit;
        } else {
            $errors[] = 'Credenciales incorrectas.';
        }
    }

    $old = $_POST;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
    <?php require '../resources/views/layouts/header.php'; ?>

    <main>
        <div class="container">
            <?php require '../resources/views/components/form-login.php'; ?>
        </div>
    </main>

    <?php require '../resources/views/layouts/footer.php'; ?>
</body>
</html>
