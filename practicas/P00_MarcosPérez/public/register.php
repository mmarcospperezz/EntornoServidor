<?php
// Página de registro
// Maneja el registro de nuevos usuarios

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
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validaciones
    if (empty($username)) {
        $errors[] = 'El nombre de usuario es obligatorio.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El email es obligatorio y debe ser válido.';
    }
    if (empty($password) || strlen($password) < 6) {
        $errors[] = 'La contraseña es obligatoria y debe tener al menos 6 caracteres.';
    }
    if ($password !== $password_confirm) {
        $errors[] = 'Las contraseñas no coinciden.';
    }

    if (empty($errors)) {
        require_once '../app/repositories/user-DAO.php';
        $dao = new UserDAO();
        // Verificar si username o email ya existe
        if ($dao->findByUsername($username) || $dao->findByEmail($email)) {
            $errors[] = 'El usuario o email ya existe.';
        } else {
            $user = new User(0, $username, $email, $password);
            if ($dao->save($user)) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_name'] = $user->getUsername();
                header('Location: /public/index-new.php');
                exit;
            } else {
                $errors[] = 'Error al registrar el usuario.';
            }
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
    <title>Registrarse</title>
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
    <?php require '../resources/views/layouts/header.php'; ?>

    <main>
        <div class="container">
            <?php require '../resources/views/components/form-register.php'; ?>
        </div>
    </main>

    <?php require '../resources/views/layouts/footer.php'; ?>
</body>
</html>
