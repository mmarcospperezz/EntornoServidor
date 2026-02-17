<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<?php
echo "<h3>Ejercicio 1</h3>";

$filas = 5;
$columnas = 4;
$posiciones = [];

for ($i = 0; $i < $filas; $i++) {
    for ($j = 0; $j < $columnas; $j++) {
        $producto = $i * $j;
        $posiciones[$i][$j] = ($producto % 3 == 0) ? "múltiplo" : "no";
    }
}

foreach ($posiciones as $fila) {
    echo implode(", ", $fila) . "<br>";
}


echo "<h3>Ejercicio 2</h3>";

include "functions/functionsMP.php";

$resultado = numberAnalysis(-2, 0, 6, -5, 1, 3);

echo "<ul>";
foreach ($resultado as $clave => $valor) {
    if (is_array($valor)) {
        echo "<li>$clave: " . implode(", ", $valor) . "</li>";
    } else {
        echo "<li>$clave: $valor</li>";
    }
}
echo "</ul>";


echo "<h3>Ejercicio 3</h3>";

$nums = [1, 6, 8.3, 9];

echo "calculate(sum): " . calculate($nums) . "<br>";            
echo "calculate(product): " . calculate($nums, "product") . "<br>"; 
echo "calculate(product, true): " . calculate($nums, "product", true) . "<br>"; 
echo "calculate(order): " . implode(", ", calculate($nums, "order")) . "<br>";
?>