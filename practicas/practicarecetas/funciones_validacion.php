<?php
function validarFormularioReceta($datos) {
    $errores = [];
    $valores = [
        'email' => trim($datos['email'] ?? ''),
        'nombre' => trim($datos['nombre'] ?? ''),
        'titulo' => trim($datos['titulo'] ?? ''),
        'tiempo' => trim($datos['tiempo'] ?? ''),
        'dieta' => $datos['dieta'] ?? '',
        'gluten' => $datos['gluten'] ?? '',
        'color' => $datos['color'] ?? '#ffffff'
    ];

    if (empty($valores['email']) || !filter_var($valores['email'], FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = true;
    }

    if (empty($valores['nombre'])) {
        $errores['nombre'] = true;
    }

    if (empty($valores['titulo'])) {
        $errores['titulo'] = true;
    }

    if (empty($valores['tiempo']) || !is_numeric($valores['tiempo']) || $valores['tiempo'] <= 0) {
        $errores['tiempo'] = true;
    }

    $opciones_dieta_validas = ['vegana', 'vegetariana', 'carnivora'];
    if (empty($valores['dieta']) || !in_array($valores['dieta'], $opciones_dieta_validas)) {
        $errores['dieta'] = true;
    }

    $opciones_gluten_validas = ['con_gluten', 'sin_gluten'];
    if (empty($valores['gluten']) || !in_array($valores['gluten'], $opciones_gluten_validas)) {
        $errores['gluten'] = true;
    }

    return [
        'valores' => $valores,
        'errores' => $errores
    ];
}

function obtenerClaseError($campo, $errores) {
    return isset($errores[$campo]) ? 'error-field' : '';
}