<?php
include("./funciones.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Funciones</h1>
    <?php
    showName();
    echo "<br>";
    var_dump($varibale);
    echo "<br>";
    printaddition(5, 10);
    echo "<br>";
    $num1 = 3;
    $num2 = 3;
    printAddition($num1, $num2);
    echo "<br>";
     $resultado = addition(33, 50);
     echo $resultado;
     echo "<br>";
     echo addition(2.5, 4.5);
     echo "<br>";
     echo "La suma de 6 y 9 es: " . addition(6, 9);
     echo "<br>";
     echo saludo("Perez");
     echo "<br>";
     echo saludo ("Pérez", "Vete a la mierda señor");
     echo "<br>";
     echo intoHtml("Me llamo Marcos");
     echo "<br>";
     echo intoHtml("Me llamo Marcos", "h1");
     $a = 1;
     $b = 2;
     $c = 3;
     $d = 4;
     testRV($a, $b, $c, $d);
     var_dump($a, $b, $c, $d);
     $edad = 30;
     $edad = increment($edad);
     echo "<br>";
     var_dump($edad);
     echo "<br>";
     $resta = substract(10, 2, 3, 4);
     var_dump($resta);
     echo "<br>";
     
    ?>
</body>
</html>