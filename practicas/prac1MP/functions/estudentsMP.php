<?php
// Array de estudiantes con sus notas
$estudiantes = [
    ['nombre' => 'Ana', 'nota' => 9.5],
    ['nombre' => 'Juan', 'nota' => 6.7],
    ['nombre' => 'Luis', 'nota' => 4.2],
    ['nombre' => 'Maria', 'nota' => 7.8],
];

/**
 * Summary of formatNombre
 * @param mixed $nombre
 * @return string
 */
function formatNombre($nombre) {
    return ucfirst(strtolower($nombre)); 
}

/**
 * Summary of calcularPromedio
 * @param mixed $estudiantes
 * @return float|int
 */
function calcularPromedio($estudiantes) {
    $total = 0;
    $count = count($estudiantes);
    if ($count === 0) return 0; // Evitar división por cero
    foreach ($estudiantes as $est) {
        if (isset($est['nota']) && is_numeric($est['nota'])) {
            $total += $est['nota'];
        }
    }
    return round($total / $count, 2); // redondear a 2 decimales
}

/**
 * Summary of estadoEstudiante
 * @param mixed $nota
 * @return string
 */
function estadoEstudiante($nota) {
    if ($nota >= 9) return 'mencion honorifica';
    elseif ($nota >= 5) return 'aprobado';
    else return 'insuficiente';
}
