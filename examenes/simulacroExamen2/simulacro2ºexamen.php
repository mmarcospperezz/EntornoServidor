<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
require_once 'clases/Flor.php';
require_once 'clases/Arbol.php';



echo "<h2>Ejercicio 2</h2>";

$flor = new Flor("Orquídea", 21.5, "marzo");
$arbol1 = new Arbol("Pino", 120, true);
$arbol2 = new Arbol("Roble", 250, false);

$flor->crecer(10.3);


echo "<ul>";
echo "<li>{$flor}</li>";
echo "<li>{$arbol1}</li>";
echo "<li>{$arbol2}</li>";
echo "</ul>";
?>
</body>
</html>
