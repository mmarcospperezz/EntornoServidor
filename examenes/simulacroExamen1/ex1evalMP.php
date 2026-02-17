<?php
include("./funcionesMP.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo "<h3>1. Tabla con array bidimensional</h3>";
    $filas1 = 5;
    $columnas1 = 3;
    $tabla1 = [];
    for ($i = 1; $i <= $filas1; $i++) {
        for ($j = 1; $j <= $columnas1; $j++) {
            $tabla1[$i][$j] = $i * $j;
        }
    }
    echo "<table border = 1>";
    echo "<tr>";
    for ($i = 1; $i <= $filas1; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $columnas1; $j++) {
            echo "<td>" . $tabla1[$i][$j] . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
    echo "<br>";
    echo var_dump($tabla1);

    echo "<h3>2. Tabla con array bidimensional(SI/NO)</h3>";
    $filas2 = 4;
    $columnas2 = 4;
    $tabla2 = [];
    for ($i = 0; $i < $filas2; $i++) {
        for ($j = 0; $j < $columnas2; $j++) {
            if ($i == $j) {
                $tabla2[$i][$j] = "sí";
            } else {
                $tabla2[$i][$j] = "no";
            }
        }
    }
    echo "<table border = 1>";
    echo "<tr>";
    for ($i = 0; $i < $filas2; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas2; $j++) {
            echo "<td>" . $tabla2[$i][$j] . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    echo "<br>";
    echo var_dump($tabla2);

    echo "<h3>3. Funcion promedio</h3>";
    echo promedio(1, 2, 4, 3);
    echo "<br>";
    var_dump(promedio());
    echo "<br>";
    echo promedio(-2, 3, -7);

    echo "<h3>4. Funcion potencia</h3>";
    echo potencia(4, 3);
    echo "<br>";
    echo potencia(4);
    echo "<br>";
    echo potencia(2, 8);

    echo "<h3>5. Array ordenado alfabeticamente</h3>";
    $personas = [
        21 => "Blanca",
        14 => "Ahmed",
        41 => "Juan"
    ];
    krsort($personas);
    echo "<ul>";
    foreach ($personas as $id => $nombre) {
        echo "<li>$nombre tiene el id $id</li>";
    }
    echo "</ul>";

    echo "<h3>6. Alumnado</h3>";
    $alumnado = [
        "1234W" => [
            "name" => "Amir",
            "edad" => 21,
            "matricula" => true
        ],
        "2345X" => [
            "name" => "Laura",
            "edad" => 17,
            "matricula" => false
        ],
        "3456Y" => [
            "name" => "Juan",
            "edad" => 23,
            "matricula" => true
        ],
        "4567Z" => [
            "name" => "Martin",
            "edad" => 12,
            "matricula" => false
        ]
    ];

    echo "<h4>6.1. Alumnado</h4>";
    echo "<p>" . $alumnado['2345X']['edad'] . "</p>";

    echo "<h4>6.2. Alumnado</h4>";
    echo "<ol>";
    foreach ($alumnado as $dni => $alumno) {
        echo "<li>" . $alumno['name'];
        if ($alumno['matricula']) {
            echo "sí tiene matrícula";
        } else {
            echo "no tiene matrícula";
        }
        echo "</li>";
    }
    echo "</ol>";

    echo "<h4>6.3. Alumnado</h4>";
    echo "<ul>";
    foreach ($alumnado as $dni => $alumno) {
        if ($alumno['edad'] >= 18) {
            echo "<li>" . $alumno['name'] . 
            " tiene " . $alumno['edad'] . " años 
            y su DNI es " . $dni . "</li>";
        }
    }
    echo "</ul>";


    ?>
</body>

</html>