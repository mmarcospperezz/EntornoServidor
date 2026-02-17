<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    include "./modeloB.php";
    echo "<h2>Ejercicio 1</h2>";
    foreach ($menuItems as $producto) {
        if (isset($producto["name"]) && isset($producto["spicy_level"])) {
            $nombre = $producto["name"];
            $nivelpicante = $producto["spicy_level"];
        }
    }
    echo "<ul>";
    echo "$nombre tiene un nivel de picante $nivelpicante";
    ;
    echo "</ul>";

    echo "<h2>Ejercicio 1</h2>";
    $sumaDessert = 0;
    $contadorDessert = 0;
    $sumaMainCourse = 0;
    $contadorMainCourse = 0;

    foreach ($menuItems as $producto) {
        if ($producto["category"] == "Dessert") {
            $sumaDessert += $producto["price"];
            $contadorDessert++;
        } elseif ($producto["category"] == "Main Course") {
            $sumaMainCourse += $producto["price"];
            $contadorMainCourse++;
        }
    }

    $precioMedioDessert = $sumaDessert / $contadorDessert;
    $precioMedioMainCourse = $sumaMainCourse / $contadorMainCourse;

    echo "<p>El precio medio de los postres es: " . number_format($precioMedioDessert, 2) . "€</p>";
    echo "<p>El precio medio de los platos principales es: " . number_format($precioMedioMainCourse, 2) . "€</p>";
    ?>
</body>

</html>