<?php
session_start();

// Verificar si el usuario está logueado o tiene cookie
if (!isset($_SESSION['user_id'])) {
    if (isset($_COOKIE['remember_user'])) {
        // Intentar login automático
        require_once '../app/repositories/user-DAO.php';
        $dao = new UserDAO();
        $user = $dao->findByIdentifier($_COOKIE['remember_user']);
        if ($user) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_name'] = $user->getUsername();
        } else {
            header('Location: /public/login.php');
            exit;
        }
    } else {
        header('Location: /public/login.php');
        exit;
    }
}

require_once '../app/repositories/figurine-DAO.php';
$dao = new FigurineDAO();
$figurines = $dao->findAll();

$errors_create = [];
$errors_delete = [];

// Manejar creación de figurine
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $material = trim($_POST['material'] ?? '');
    $dimensions = trim($_POST['dimensions'] ?? '');
    $series = trim($_POST['series'] ?? '');

    if (empty($name)) $errors_create[] = 'El nombre es obligatorio.';
    if (empty($description)) $errors_create[] = 'La descripción es obligatoria.';
    if ($price <= 0) $errors_create[] = 'El precio debe ser mayor a 0.';
    if ($stock < 0) $errors_create[] = 'El stock no puede ser negativo.';
    if (empty($material)) $errors_create[] = 'El material es obligatorio.';
    if (empty($dimensions)) $errors_create[] = 'Las dimensiones son obligatorias.';
    if (empty($series)) $errors_create[] = 'La serie es obligatoria.';

    if (empty($errors_create)) {
        $figurine = new Figurine($name, $price, $stock, $description, $material, $dimensions, $series);
        if ($dao->save($figurine)) {
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $errors_create[] = 'Error al guardar la figurina.';
        }
    }
}

// Manejar eliminación de figurine
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id'] ?? 0);
    if ($id > 0) {
        if ($dao->delete($id)) {
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $errors_delete[] = 'Error al eliminar la figurina.';
        }
    } else {
        $errors_delete[] = 'ID inválido.';
    }
}

// Incluir header
require_once '../resources/views/layouts/header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Figurines Store - Inicio</title>
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
    <main class="container">
        <h1>Bienvenido a Figurines Store</h1>

        <section class="forms-section">
            <div class="form-container">
                <?php $errors = $errors_create; require_once '../resources/views/components/form-figurine.php'; ?>
            </div>
            <div class="form-container">
                <?php $errors = $errors_delete; require_once '../resources/views/components/form-delfigurine.php'; ?>
            </div>
        </section>

        <section class="figurines-list">
            <h2>Figurines Disponibles</h2>
            <?php if (!empty($figurines)): ?>
                <table class="figurines-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Precio (€)</th>
                            <th>Stock</th>
                            <th>Descripción</th>
                            <th>Material</th>
                            <th>Dimensiones</th>
                            <th>Serie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($figurines as $figurine): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($figurine->getId()); ?></td>
                                <td><?php echo htmlspecialchars($figurine->getName()); ?></td>
                                <td><?php echo htmlspecialchars($figurine->getPrice()); ?></td>
                                <td><?php echo htmlspecialchars($figurine->getStock()); ?></td>
                                <td><?php echo htmlspecialchars($figurine->getDescription()); ?></td>
                                <td><?php echo htmlspecialchars($figurine->getMaterial()); ?></td>
                                <td><?php echo htmlspecialchars($figurine->getDimensions()); ?></td>
                                <td><?php echo htmlspecialchars($figurine->getSeries()); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hay figurines disponibles en la base de datos.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php require_once '../resources/views/layouts/footer.php'; ?>

</body>
</html>
