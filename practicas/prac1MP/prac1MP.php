<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/styleMP.css">
    <link rel="stylesheet" href="style/studentsMP.css">
    <title>Práctica 1</title>
</head>

<body>
    <?php
    echo "<h2>1. Bucles anidados</h2>";
    $rows = 13;
    $columns = 17;
    $filas = $rows % 8 + 4;
    $columnas = $columns % 6 + 5;

    echo "<h3>1.1. Bucles anidados(rectangulo)</h3>";
    echo "<table>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas; $j++) {
            echo "<td>*</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    echo "<h3>1.2. Bucles anidados(triangulo)</h3>";
    echo "<table>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j <= $i; $j++) {
            echo "<td>*</td>";
        }
    }
    echo "</tr>";
    echo "</table>";

    echo "<h3>1.3. Bucles anidados(marco)</h3>";
    echo "<table>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas; $j++) {
            if ($i === 0 || $i === $filas - 1 || $j === 0 || $j === $columnas - 1) {
                echo "<td>*</td>";
            } else {
                echo "<td>&nbsp</td>";
            }
        }
        echo "<tr>";
    }
    echo "</table>";

    echo "<h3>1.4. Bucles anidados(ajedrez)</h3>";
    echo "<table>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas; $j++) {
            if (($i + $j) % 2 === 0) {
                echo "<td>*</td>";
            } else {
                echo "<td>&nbsp</td>";
            }
        }
        echo "</tr>";
    }

    echo "</table>";

    echo "<h2>2. Array bidimensional</h2>";
    echo "<h3>2.1. Array bidimensional</h3>";
    $min = 0;
    $max = 0;
    $temperaturas = [];
    for ($cuidad = 0; $cuidad < 6; $cuidad++) {
        for ($dia = 0; $dia < 6; $dia++) {
            $temperaturas[$cuidad][$dia] = rand(-10, 45);
        }
    }

    foreach ($temperaturas as $ciudad => $dia) {
        foreach ($dia as $temperatura) {
            if ($temperatura < $min) {
                $min = $temperatura;
            }
            if ($temperatura > $max) {
                $max = $temperatura;
            }
        }
    }

    $mayor_variacion = 0;
    $dia_variacion = 0;
    for ($dia = 0; $dia < 6; $dia++) {
        $max_temp = 45;
        $min_temp = -10;
        for ($ciudad = 0; $ciudad < 6; $ciudad++) {
            $temp = $temperaturas[$ciudad][$dia];
            if ($temp >= $min_temp) {
                $min_temp = $temp;
            }
            if ($temp <= $max_temp) {
                $max_temp = $temp;
            }
        }
    }
    $variacion[] = $max_temp - $min_temp;
    foreach ($variacion as $dia => $variacion) {
        if ($variacion < $min_temp) {
            $min_temp = $variacion;
        }
        if ($variacion > $max_temp) {
            $max_temp = $variacion;
        }
    }
    $variacion = $max_temp - $min_temp;
    if ($variacion > $mayor_variacion) {
        $mayor_variacion = $variacion;

    }
    echo "La minima temperatura es:$min";
    echo "<br>";
    echo "La maxima temperatura es:$max";
    echo "<br>";
    echo "El dia con mayor variacion de temperatura es de $mayor_variacion grados.";

    echo "<h3>2.2. Array bidimensional(tabla)</h3>";
    ?>
    <table id="tablaTemperaturas" border="1">
        <tr>
            <th>Ciudad/Día</th>
            <?php for ($dia = 1; $dia <= 6; $dia++): ?>
                <th>Día <?php echo $dia; ?></th>
            <?php endfor; ?>
        </tr>
        <?php foreach ($temperaturas as $ciudad => $dias): ?>
            <tr class="<?php echo ($ciudad == $ciudadMaxMedia) ? 'ciudadMax' : ''; ?>">
                <th>Ciudad <?php echo $ciudad + 1; ?></th>
                <?php foreach ($dias as $dia => $temp):
                    $clases = [];
                    if ($temp < 0)
                        $clases[] = 'frio';
                    if ($temp > 35)
                        $clases[] = 'caliente';
                    if ($temp == $min)
                        $clases[] = 'min';
                    if ($temp == $max)
                        $clases[] = 'max';
                    if ($dia == 5)
                        $clases[] = 'finde';
                    ?>
                    <td class="<?php echo implode(' ', $clases); ?>">
                        <?php echo $temp; ?>º
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php
    echo "<h2>3. Funciones</h2>";
    include("./functions/functionsMP.php");
    echo "<h3>3.1. filterByType</h3>";
    $numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, -3, -2, -1];
    echo "Filtrar números pares:";
    print_r(filterByType($numeros, "par"));
    echo "<br>";
    echo "Filtrar números impares:";
    print_r(filterByType($numeros, "impar"));
    echo "<br>";
    echo "Filtrar números primos:";
    print_r(filterByType($numeros, "primo"));
    echo "<br>";
    echo "Filtrar números positivos:";
    print_r(filterByType($numeros, "positivo"));
    echo "<br>";
    echo "Filtrar números negativos:";
    print_r(filterByType($numeros, "negativo"));
    echo "<br>";

    echo "<h3>3.2. calculateStatistics</h3>";
    $valores = [1, 2, 2, 3, 4, 5, 5, 5];
    $estadisticas = calculateStatistics($valores);
    echo "Estadísticas:";
    print_r($estadisticas);

    echo "<h3>3.3. analizarPalabras</h3>";
    $texto = "Hola mundo, esta es una frase de prueba";
    $analisis = analizarPalabras($texto);
    echo "Análisis de palabras:";
    print_r($analisis);
    echo "<br>";

    echo "<h3>3.4. convertTemperature</h3>";
    $tempC = 25;
    echo "25°C a Fahrenheit: " . convertTemperature($tempC, "celsius", "fahrenheit") . "°F";
    echo "<br>";
    echo "77°F a Celsius: " . convertTemperature(77, "fahrenheit", "celsius") . "°C";
    echo "<br>";
    echo "300K a Celsius: " . convertTemperature(300, "kelvin", "celsius") . "°C";
    echo "<br>";

    echo "<h3>3.5. exampleFunction</h3>";
    $datos = ["a" => 2, "b" => 5, "c" => 10];
    $multiplicador = 3;
    $resultado = exampleFunction($multiplicador, $datos);
    echo "Array multiplicado por $multiplicador:\n";
    print_r($resultado);

    echo "<h2>4. Arrays asociativos</h2>";
    echo "<h3>4.1. Tabla productos</h3>";
    include("./functions/shopMP.php");
    echo "<h4>Productos disponibles</h4>";
    echo "<table border='1'>";
    echo "<tr><th>Nombre</th><th>Precio (IVA incluido)</th><th>Stock</th></tr>";

    foreach ($productos as $producto) {
        $nombre = ucfirst($producto['nombre']);
        $precioConIVA = formatPrice(calculateIVA($producto['precio']));
        $getStock = $producto['stock'] > 0 ? $producto['stock'] : 'Agotado';
        echo "<tr>";
        echo "<td>$nombre</td>";
        echo "<td>$precioConIVA</td>";
        echo "<td>$getStock</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<h3>4.2. Tabla productos(con descuento)</h3>";
    echo "<h4>Productos con descuento</h4>";
    echo "<table border='1'>";
    echo "<tr><th>Nombre</th><th>Precio (IVA incluido)</th><th>Stock</th></tr>";

    foreach ($productosConDescuento as $producto) {
        $nombre = ucfirst($producto['nombre']);
        $precio = calculateIVA($producto['precio']);

        if (isset($producto['descuento'])) {
            $precioConDescuento = $precio * (1 - $producto['descuento'] / 100);
            $precioOriginal = formatPrice($precio);
            $precio = formatPrice($precioConDescuento);
            $precioFinal = "<s>$precioOriginal</s> $precio";
        } else {
            $precioFinal = formatPrice($precio);
        }

        echo "<tr>";
        echo "<td>$nombre</td>";
        echo "<td>$precioFinal</td>";
        echo "<td>$getStock</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<h2>5. Cumplir requisitos</h2>";
    include("./functions/estudentsMP.php");
    echo "<p>Este ejercicio gestiona las notas de un conjunto de estudiantes. Se almacenan sus nombres y calificaciones en un array asociativo. 
    Se muestran los resultados en una tabla, aplicando estilos diferentes según la nota: aprobado, destacado o insuficiente. 
    El ejercicio incluye funciones en PHP para calcular el promedio de las notas, determinar el estado de cada estudiante, 
    y formatear los nombres correctamente. Se usan al menos tres funciones de PHP para manipulación de cadenas, 
    matemáticas y comprobación de errores.</p>";
    ?>
    <h4>Notas de Estudiantes</h4>
    <table id="notas-estudiantes" border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nombre</th>
            <th>Nota</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($estudiantes as $est):
            $nombre = formatNombre($est['nombre']);
            $nota = $est['nota'];
            $estado = estadoEstudiante($nota);
            ?>
            <tr class="<?php echo $estado; ?>">
                <td><?php echo $nombre; ?></td>
                <td><?php echo number_format($nota, 1, ',', '.'); ?></td>
                <td><?php echo $estado; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php
    $promedio = calcularPromedio($estudiantes);
    echo "<p>Promedio general: <strong>$promedio</strong></p>";

    ?>
</body>

</html>