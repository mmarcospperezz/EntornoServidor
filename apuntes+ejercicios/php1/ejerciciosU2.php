<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicios unidad 2</title>
</head>
<body>
<?php
echo "<h2>1. Variables de distintos tipos</h2>";
$entero = 5;
$decimal = 3.14;
$cadena = "Hola Mundo";
$booleano = true;

echo "La variable es de tipo ".gettype($entero)." y tiene valor $entero";
echo "La variable es de tipo ".gettype($decimal)." y tiene valor $decimal";
echo "La variable es de tipo ".gettype($cadena)." y tiene valor $cadena";
echo "La variable es de tipo ".gettype($booleano)." y tiene valor ".($booleano ? "true" : "false");

echo "<h2>2. Módulo y potencia</h2>";
$a = 10;
$b = 3;
echo "El módulo ($a mod $b) es: ".($a % $b);
echo "<br>";
echo "La potencia ($a^$b) es: ".($a ** $b);

echo "<h2>3. Tabla con datos personales</h2>";
$nombre = "Marcos";
$apellidos = "Pérez";
$nacimiento = "2004-04-22";
?>

<table border='1'>
<tr>
    <th>Nombre</th>
    <th>Apellidos</th>
    <th>Nacimiento</th>
</tr>
<?php
 echo"<tr>";
    echo "<td>$nombre</td>";
    echo "<td>$apellidos</td>";
    echo "<td>$nacimiento</td>";
echo "</tr>";
?>
</table>
<?php
echo "<h2>4. Cálculos con la edad</h2>";
$edad = 21;
echo "Actualmente tienes $edad años, dentro de 10 tendrás ".($edad+10).". Te quedan ".(60-$edad)." para jubilarte.";

echo "<h2>5. Clasificación de precio</h2>";
$precio = 250;
if($precio < 0){
    echo "precio negativo";
}elseif($precio <= 100){
    echo "barato";
}elseif($precio < 1000){
    echo "medio";
}else{
    echo "caro";
}

echo "<h2>6. Reloj (+1 segundo)</h2>";
$hora = 8; 
$minuto = 30; 
$segundo = 45;
echo "Hora actual: $hora:$minuto:$segundo<br>";
$segundo++;
if($segundo == 60){ 
    $segundo = 0; 
    $minuto++;
    if($minuto == 60){ 
        $minuto = 0; 
        $hora++;
        if($hora == 24){ 
            $hora = 0; 
        }
    }
}
echo "Hora dentro de un segundo: $hora:$minuto:$segundo<br>";

echo "<h2>7. Imprimir hasta un máximo</h2>";
$maximo = 10;
for($i=1;$i<=$maximo;$i++){ 
    echo "$i "; 
}

echo "<h2>8. Numeros del 9 al 15</h2>";
echo "<ul>";

$max = 15;
for($i= 9;$i<=$max;$i++){
    echo "<li>$i</li>";
}
echo "</ul>";

echo "<h2>Tabla contador 1</h2>";
for($i=0;$i<2;$i++){
    for($j= 0;$j<=6;$j++){
    echo "$j";
    }
    echo "<br>";
}
echo "<br>";

echo "<h2>Tabla contador 2</h2>";
$n = 0;
for($i= 0;$i<= 4;$i++){
    for($j= 0;$j<= 4;$j++){
        echo "$n ";
        $n++;
    }
    echo "<br>";
}
echo "<br>";


echo "<h2>Tabla contador 3</h2>";
?>
<table>
    <?php
    $n = 0;
    for ($i = 0; $i < 5; $i++) {
        echo "<tr>";
        
        for ($j = 0; $j <4 ; $j++) {
            echo "<td>$n</td>";
            $n++;
        }
        $n -= 1;
        echo "</tr>";
    }
?>
</table>

<?php
echo "<h2>9. Numeros pares del 0 al 10</h2>";
for ($i = 0; $i <= 10; $i += 2) {
    if ($i < 10) {
        echo $i . ", ";
    } else {
        echo $i;
    }
}

echo "<h2>10. Numeros del 50 al 20 excepto multiplos de 3 y 7</h2>";
echo "<ol>";
for ($i = 50; $i >= 20; $i--) {
    if ($i % 3 != 0 && $i % 7 != 0) {
            echo "<li>$i</li>";
    }
}
echo "</ol>";

echo "<h2>11. Suma de los numeros del 1 al 10</h2>";
$suma = 0;
for ($i=1; $i < 11; $i++) { 
     $result = $suma + $i;
     $suma = $suma + $i;
}
echo "La suma es: $result";

echo "<h2>12. Factorial de un numero X</h2>";
$num = 5;
$factorial = 1;
for ($i = 1; $i <= $num; $i++){
    $factorial *= $i;
}
echo "El factorial de $num(1x2x3x4x5) es: $factorial";

echo "<h2>13. Potencia de un  numero X sobre otro numero Y(bucle for)</h2>";
$base = 15;
$exponente = 3;
$resultado = 1;
for ($i = 0; $i < $exponente; $i++) {
    $resultado *= $base;
}
echo "$base ^ $exponente = $resultado";

echo "<h2>14. Potencia de un  numero X sobre otro numero Y(bucle while)</h2>";
$base = 15;
$exponente = 3;
$resultado = 1;
$i = 0;
while ($i < $exponente) {
    $resultado *= $base;
    $i++;
}

echo "$base ^ $exponente = $resultado";

echo "<h2>15. Tabla de multiplicar de un numero X</h2>";
$numero = 7;
?>
<table border="1">
    <tr>
        <th>A</th>
        <th>B</th>
        <th>Resultado</th>
    </tr>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "<tr>";
        echo "<td>$numero</td>";
        echo "<td>$i</td>";
        echo "<td>$resultado</td>";
        echo "</tr>";
    }
?>
</table>

<?php
echo "<h2>16. Secuencia Fibonacci</h2>";
$n1 = 0;
$n2 = 1;
$contador = 0;
$limite = 20;
for ($i = 0; $i < $limite; $i++) {
    echo "$n1 ";
    $suma = $n1 + $n2;
    $n1 = $n2;
    $n2 = $suma;
    $contador++;
}

echo "<h2>17. Tabla matriz con simbolo *</h2>";
$filas = 5;
$columnas = 5;
for ($i = 0; $i < $filas; $i++) {
    for ($j = 0; $j < $columnas; $j++) {
        echo "* ";
    }
    echo "<br>";
}

echo "<h2>18. Piramide matriz con simbolo *</h2>";
$filas = 5;
for ($i = 1; $i <= $filas; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
    echo "<br>";
}

echo "<h2>19. Piramide matriz con numero X</h2>";
$filas = 0;
for ($i = 0; $i <= 5; $i++) {
    for ($j = 1; $j <= $filas; $j++) {
        echo "$j ";
    }
    echo "<br>";
    $filas++;
}
?>
</body>
</html>