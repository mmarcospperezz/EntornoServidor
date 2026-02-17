<?php
session_start();
require_once 'funciones_validacion.php';

$errores = $_SESSION['errores'] ?? [];
$valores = $_SESSION['valores'] ?? [
    'email' => '', 'nombre' => '', 'titulo' => '', 'tiempo' => '', 
    'dieta' => '', 'gluten' => '', 'color' => '#ffffff' 
];
$mensaje_error = $_SESSION['mensaje_error'] ?? '';

unset($_SESSION['errores']);
unset($_SESSION['valores']);
unset($_SESSION['mensaje_error']);

// Esta función debe existir en funciones_validacion.php o se define aquí si no
// function obtenerClaseError($campo, $errores) {
//     return isset($errores[$campo]) ? 'error-field' : '';
// }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Receta DAW</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
            border-bottom: 2px solid #5cb85c;
            padding-bottom: 10px;
        }

        .error-field {
            border: 2px solid red !important;
            background-color: #ffebeb !important;
        }
        .error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid red;
            background-color: #fdd;
            border-radius: 5px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
            font-size: 1em;
        }

        input:not([type="radio"]):not([type="color"]), select {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 6px;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 1em;
        }

        input:not([type="radio"]):not([type="color"]):focus, select:focus {
            border-color: #5cb85c;
            box-shadow: 0 0 5px rgba(92, 184, 92, 0.5);
            outline: none;
        }

        .radio-group-error {
             border: 2px solid red;
             padding: 15px;
             border-radius: 6px;
        }
        
        .radio-group-error span {
            display: block;
            margin-top: 5px;
        }

        input[type="color"] {
            width: 60px;
            height: 35px;
            padding: 0;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            vertical-align: middle;
            margin-left: 10px;
        }
        
        button[type="submit"] {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
            margin-top: 20px;
        }

        button[type="submit"]:hover {
            background-color: #4cae4c;
        }

        button[type="submit"]:active {
            transform: translateY(1px);
        }

        .form-group > div {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .form-group > div > div {
            display: flex;
            align-items: center;
        }
        .form-group > div > div label {
            margin-bottom: 0;
            margin-left: 5px;
            font-weight: 400;
            cursor: pointer;
        }

    </style>
</head>
<body>

    <div class="container">
        <h1>Formulario de Receta</h1>

        <?php 
            if (!empty($mensaje_error)) {
                echo '<div class="error-message">' . $mensaje_error . '</div>'; 
            }
        ?>

        <form action="procesar_receta.php" method="POST">
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="<?= htmlspecialchars($valores['email']) ?>" 
                    class="<?= obtenerClaseError('email', $errores) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="nombre">Tu Nombre:</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    value="<?= htmlspecialchars($valores['nombre']) ?>" 
                    class="<?= obtenerClaseError('nombre', $errores) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="titulo">Título de la Receta:</label>
                <input 
                    type="text" 
                    id="titulo" 
                    name="titulo" 
                    value="<?= htmlspecialchars($valores['titulo']) ?>" 
                    class="<?= obtenerClaseError('titulo', $errores) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tiempo">Tiempo de preparación (minutos):</label>
                <input 
                    type="number" 
                    id="tiempo" 
                    name="tiempo" 
                    value="<?= htmlspecialchars($valores['tiempo']) ?>" 
                    class="<?= obtenerClaseError('tiempo', $errores) ?>"
                    required
                    min="1"
                >
            </div>

            <div class="form-group">
                <label for="dieta">Tipo de Dieta:</label>
                <select 
                    id="dieta" 
                    name="dieta" 
                    class="<?= obtenerClaseError('dieta', $errores) ?>"
                >
                    <option value="" disabled <?= empty($valores['dieta']) ? 'selected' : '' ?>>-- Selecciona una opción --</option>
                    <option value="vegana" <?= $valores['dieta'] == 'vegana' ? 'selected' : '' ?>>Vegana</option>
                    <option value="vegetariana" <?= $valores['dieta'] == 'vegetariana' ? 'selected' : '' ?>>Vegetariana</option>
                    <option value="carnivora" <?= $valores['dieta'] == 'carnivora' ? 'selected' : '' ?>>Carnívora</option>
                </select>
                 <?php if (isset($errores['dieta'])): ?>
                    <span style="color: red; font-size: 0.9em;">*Campo obligatorio.</span>
                <?php endif; ?>
            </div>

            <div class="form-group <?= obtenerClaseError('gluten', $errores) ? 'radio-group-error' : '' ?>">
                <label>Contenido de Gluten:</label>
                <div>
                    <div>
                        <input 
                            type="radio" 
                            id="con_gluten" 
                            name="gluten" 
                            value="con_gluten" 
                            <?= $valores['gluten'] == 'con_gluten' ? 'checked' : '' ?>
                        >
                        <label for="con_gluten">Con Gluten</label>
                    </div>
                    <div>
                        <input 
                            type="radio" 
                            id="sin_gluten" 
                            name="gluten" 
                            value="sin_gluten" 
                            <?= $valores['gluten'] == 'sin_gluten' ? 'checked' : '' ?>
                        >
                        <label for="sin_gluten">Sin Gluten</label>
                    </div>
                </div>
                <?php if (isset($errores['gluten'])): ?>
                    <span style="color: red; font-size: 0.9em;">*Debes elegir una opción.</span>
                <?php endif; ?>
            </div>
            
            <div class="form-group" style="display: flex; align-items: center;">
                <label for="color" style="margin-bottom: 0;">Color Representativo:</label>
                <input 
                    type="color" 
                    id="color" 
                    name="color" 
                    value="<?= htmlspecialchars($valores['color']) ?>"
                >
            </div>

            <button type="submit">Enviar Receta</button>

        </form>
    </div>

</body>
</html>