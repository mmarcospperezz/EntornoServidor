<?php
require_once 'funciones_validacion.php';

$errores = [];
$valores = [];
$mensaje_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $resultado = validarFormularioReceta($_POST);
    
    $valores = $resultado['valores'];
    $errores = $resultado['errores'];

    if (empty($errores)) {
        
        header('Location: index_receta.php');
        exit;
    } else {
        $mensaje_error = '<p class="error-message">¡Error! Por favor, revisa los campos marcados en rojo.</p>';
        
        session_start();
        $_SESSION['errores'] = $errores;
        $_SESSION['valores'] = $valores;
        $_SESSION['mensaje_error'] = $mensaje_error;
        
        header('Location: formulario_receta.php'); 
        exit;
    }
} else {
    header('Location: formulario_receta.php');
    exit;
}