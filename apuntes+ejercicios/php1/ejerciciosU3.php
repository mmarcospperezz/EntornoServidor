<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios unidad 3</title>
</head>

<body>
    <?php
    echo "<h2>1. Array aleatorio</h2>";
    $aleatorios1 = [];
    for ($i = 0; $i < 20; $i++) {
        $aleatorios1[] = rand(10, 50);
    }
    echo "<p>" . implode(", ", $aleatorios1) . "</p>";

    echo "<h2>2. Array aleatorio con funcion de suma, media, max y min</h2>";
    $aleatorios2 = [];
    for ($i = 0; $i < 20; $i++) {
        $aleatorios2[] = rand(10, 50);
    }
    ;
    echo "<p>" . implode(", ", $aleatorios2) . "</p>";
    $suma = array_sum($aleatorios2);
    $media = $suma / count($aleatorios2);
    $maximo = max($aleatorios2);
    $minimo = min($aleatorios2);
    echo "<p>Suma:$suma</p>";
    echo "<p>Media:$media</p>";
    echo "<p>Máximo:$maximo</p>";
    echo "<p>Mínimo:$minimo</p>";

    echo "<h2>3. Array asociativo mas impresion de sus datos en tabla</h2>";
    $personas = [
        "Ana" => 165,
        "Luis" => 172,
        "María" => 158,
        "Carlos" => 180,
        "Elena" => 170
    ];
    $alturaTotal = array_sum($personas);
    $cantidad = count($personas);
    $media = $alturaTotal / $cantidad;
    ?>

    <table border="5">
        <tr>
            <th>Nombre</th>
            <th>Altura (cm)</th>
            <th>Media</th>
        </tr>
        <?php foreach ($personas as $nombre => $altura): ?>
            <tr>
                <td><?= $nombre ?></td>
                <td><?= $altura ?></td>
                <td><?= number_format($media, 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php
    echo "<h2>4. Arrays valor/cuadrado/cubo</h2>";
    $numeros = [];
    $cuadrados = [];
    $cubos = [];
    for ($i = 0; $i < 10; $i++) {
        $num = rand(0, 100);
        $numeros[$i] = $num;
        $cuadrados[$i] = $num ** 2;
        $cubos[$i] = $num ** 3;
    }
    ?>
    <table border="5">
        <tr>
            <th>Número</th>
            <th>Cuadrado</th>
            <th>Cubo</th>
        </tr>
        <?php for ($i = 0; $i < 10; $i++): ?>
            <tr>
                <td><?= $numeros[$i] ?></td>
                <td><?= $cuadrados[$i] ?></td>
                <td><?= $cubos[$i] ?></td>
            </tr>
        <?php endfor; ?>
    </table>
    <?php
    echo "<h2>5. Array alumnos/nota/resultado</h2>";
    echo "<ul>";
    $alumnado = ["Fatima", "Alberto", "Amir", "Lucia"];
    $notas = [7.8, 4.1, 6.8, 9.2];
    $matriculas = [true, true, false, true];
    for ($i = 0; $i < count($alumnado); $i++) {
        $matriculaTexto = $matriculas[$i] ? "sí está matriculade" : "no está matriculade";
        echo "<li>{$alumnado[$i]} tiene un {$notas[$i]} y {$matriculaTexto}.</li>";
    }
    echo "</ul>";
    echo "<h2>6. Array y tablas meteorologica</h2>";
    $temperaturas = [
        "Enero" => 14.8,
        "Febrero" => 19.0,
        "Marzo" => 25.2,
        "Abril" => 30.9,
        "Mayo" => 29.1,
        "Junio" => 37.0,
        "Julio" => 38.7,
        "Agosto" => 40.0,
        "Septiembre" => 31.6,
        "Octubre" => 30.1,
        "Noviembre" => 18.6,
        "Diciembre" => 13.1
    ];
    echo "<table border='1'>";
    echo "<tr>";
    foreach ($temperaturas as $mes => $valor) {
        echo "<th>$mes</th>";
    }
    echo "</tr><tr>";
    foreach ($temperaturas as $valor) {
        echo "<td>$valor</td>";
    }
    echo "</tr>";
    echo "</table>";

    echo "<h2>7. Array y tablas meteorologica representacion grafica</h2>";
    echo "<table border='1'>";
    foreach ($temperaturas as $mes => $temp) {
        $barra = str_repeat("-", round($temp));
        echo "<tr><td>$mes</td><td>$barra</td></tr>";
    }
    echo "</table>";

    echo "<h2>8. Array y tablas meteorologica max y min</h2>";
    $temperaturas = [
        "Enero" => [14.8, 2.3],
        "Febrero" => [19.0, 3.5],
        "Marzo" => [25.2, 6.1],
        "Abril" => [30.9, 10.0],
        "Mayo" => [29.1, 12.2],
        "Junio" => [37.0, 15.5],
        "Julio" => [38.7, 17.4],
        "Agosto" => [40.0, 15.1],
        "Septiembre" => [31.6, 11.8],
        "Octubre" => [30.1, 9.5],
        "Noviembre" => [18.6, 4.2],
        "Diciembre" => [13.1, 0.5]
    ];

    echo "<table border='1'>";
    echo "<tr><th>Mes</th><th>Máxima (°C)</th><th>Mínima (°C)</th></tr>";
    foreach ($temperaturas as $mes => $vals) {
        $max = $vals[0];
        $min = $vals[1];
        echo "<tr><td>$mes</td><td>$max</td><td>$min</td></tr>";
    }
    echo "</table>";

    echo "<h2>9. Juego cartas</h2>";
    $palos = ["oros", "copas", "espadas", "bastos"];
    $figuras = ["As", "Dos", "Tres", "Cuatro", "Cinco", "Seis", "Siete", "Sota", "Caballo", "Rey"];
    $puntos = [
        "As" => 11,
        "Tres" => 10,
        "Sota" => 2,
        "Caballo" => 3,
        "Rey" => 4,
        "Dos" => 0,
        "Cuatro" => 0,
        "Cinco" => 0,
        "Seis" => 0,
        "Siete" => 0
    ];
    $cartasSacadas = [];
    $totalPuntos = 0;
    echo "=== Cartas sacadas ===\n";
    while (count($cartasSacadas) < 10) {
        $figura = $figuras[array_rand($figuras)];
        $palo = $palos[array_rand($palos)];
        echo "<br>";
        $carta = "$figura de $palo";
        if (!in_array($carta, $cartasSacadas)) {
            $cartasSacadas[] = $carta;
            $valor = $puntos[$figura];
            $totalPuntos += $valor;
            echo "$carta → $valor puntos\n";
        }
    }
    echo "<br>";
    echo "Total de puntos: $totalPuntos\n";

    echo "<h2>10. Juego cartas 2</h2>";
    $baraja = [];
    foreach ($palos as $palo) {
        foreach ($figuras as $figura) {
            $baraja[] = ["carta" => "$figura de $palo", "figura" => $figura];
        }
    }
    shuffle($baraja);
    $cartasSeleccionadas = array_slice($baraja, 0, 10);
    $totalPuntos = 0;
    echo "=== Cartas sacadas ===\n";
    foreach ($cartasSeleccionadas as $carta) {
        $nombre = $carta["carta"];
        $figura = $carta["figura"];
        $valor = $puntos[$figura];
        echo "<br>";
        $totalPuntos += $valor;
        echo "$nombre → $valor puntos\n";
    }
    echo "<br>";
    echo "Total de puntos: $totalPuntos\n";

    echo "<h2>11. Diccionario</h2>";
    $diccionario = [
        "perro" => "dog",
        "gato" => "cat",
        "casa" => "house",
        "libro" => "book",
        "mesa" => "table",
        "silla" => "chair",
        "agua" => "water",
        "sol" => "sun",
        "luna" => "moon",
        "árbol" => "tree"
    ];
    $palabrasCastellano = array_keys($diccionario);
    $indiceAleatorio = rand(0, count($palabrasCastellano) - 1);
    $palabra = $palabrasCastellano[$indiceAleatorio];
    echo "Palabra en castellano: $palabra\n";
    echo "<br>";
    echo "Traducción al inglés: " . $diccionario[$palabra] . "\n";

    echo "<h2>12. Tabla numeros 0-500 sin repetir</h2>";
    $numeros = range(0, 500);
    shuffle($numeros);
    $numeros = array_slice($numeros, 0, 100);
    $matriz = [];
    $indice = 0;
    for ($i = 0; $i < 10; $i++) {
        for ($j = 0; $j < 10; $j++) {
            $matriz[$i][$j] = $numeros[$indice];
            $indice++;
        }
    }
    echo "<table border='1'>";
    for ($i = 0; $i < 10; $i++) {
        echo "<tr>";
        for ($j = 0; $j < 10; $j++) {
            echo "<td>" . $matriz[$i][$j] . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";


    echo "<h2>13. Operaciones con array</h2>";
    $estudiantes = [
        ["nombre" => "Ana García", "matematicas" => 8.5, "historia" => 7.0, "programacion" => 9.0],
        ["nombre" => "Luis Martínez", "matematicas" => 6.0, "historia" => 8.5, "programacion" => 7.5],
        ["nombre" => "Marta Rodríguez", "matematicas" => 9.0, "historia" => 6.5, "programacion" => 8.0],
        ["nombre" => "Carlos López", "matematicas" => 7.5, "historia" => 9.0, "programacion" => 6.5],
        ["nombre" => "Elena Torres", "matematicas" => 8.0, "historia" => 7.5, "programacion" => 9.5]
    ];

    foreach ($estudiantes as &$estudiante) {
        $promedio = ($estudiante['matematicas'] + $estudiante['historia'] + $estudiante['programacion']) / 3;
        $estudiante['promedio'] = round($promedio, 2);
    }
    unset($estudiante);
    echo "Estudiantes con promedio:";
    foreach ($estudiantes as $e) {
        echo $e['nombre'] . " -> Matemáticas: " . $e['matematicas'] . ", Historia: " . $e['historia'] . ", Programación: " . $e['programacion'] . ", Promedio: " . $e['promedio'] . "\n";
    }
    echo "<br>";

    $maxPromedio = max(array_column($estudiantes, 'promedio'));
    $mejorEstudiante = array_values(array_filter($estudiantes, fn($e) => $e['promedio'] == $maxPromedio))[0];
    echo "Estudiante con el promedio más alto:";
    echo $mejorEstudiante['nombre'] . " -> Promedio: " . $mejorEstudiante['promedio'];
    echo '<br>';

    $aprobados = ['matematicas' => 0, 'historia' => 0, 'programacion' => 0];
    foreach ($estudiantes as $est) {
        foreach (['matematicas', 'historia', 'programacion'] as $materia) {
            if ($est[$materia] >= 7)
                $aprobados[$materia]++;
        }
    }
    echo "Estudiantes aprobados por materia:";
    foreach ($aprobados as $materia => $cantidad) {
        echo ucfirst($materia) . ": " . $cantidad . "\n";
    }
    echo "<br>";

    $maximas = [
        'matematicas' => max(array_column($estudiantes, 'matematicas')),
        'historia' => max(array_column($estudiantes, 'historia')),
        'programacion' => max(array_column($estudiantes, 'programacion'))
    ];
    echo "Nota máxima por materia:";
    foreach ($maximas as $materia => $nota) {
        echo ucfirst($materia) . ": " . $nota;
    }
    echo "<br>";

    usort($estudiantes, fn($a, $b) => $b['promedio'] <=> $a['promedio']);
    echo "Estudiantes ordenados por promedio descendente:";
    foreach ($estudiantes as $e) {
        echo $e['nombre'] . " -> Promedio: " . $e['promedio'];
    }
    ?>
</body>

</html>