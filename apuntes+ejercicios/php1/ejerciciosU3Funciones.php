<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios unidad 3 funciones</title>
</head>

<body>
    <?php
    echo "<h2>1. Imprime mayor</h2>";
    function imprimeMayor($num1, $num2)
    {
        if ($num1 > $num2) {
            echo $num1;
        } else {
            echo $num2;
        }
    }
    imprimeMayor(10, 20);

    echo "<h2>2. Mayor</h2>";
    function mayor($num1, $num2)
    {
        return ($num1 > $num2) ? $num1 : $num2;
    }
    $resultado = mayor(30, 200);
    echo $resultado;

    echo "<h2>3. Es mayor</h2>";
    function esMayor($a, $b)
    {
        if ($a > $b) {
            return true;
        } else {
            return false;
        }
    }
    var_dump(esMayor(10, 5));
    echo "<br>";
    var_dump(esMayor(3, 7));

    echo "<h2>4. Cuenta caracteres</h2>";
    function cuentaCaracteres($texto)
    {
        return strlen($texto);
    }
    $resultado = cuentaCaracteres("Hola mundo, mi nombre es Marcos Pérez");
    echo $resultado;

    echo "<h2>5. Cuenta vocales</h2>";
    function cuentaVocales($texto)
    {
        $texto = strtolower($texto);
        $vocales = ['a', 'e', 'i', 'o', 'u'];
        $contador = 0;
        for ($i = 0; $i < strlen($texto); $i++) {
            if (in_array($texto[$i], $vocales)) {
                $contador++;
            }
        }
        return $contador;
    }
    echo cuentaVocales("Hola Mundo, mi nombre es Marcos Perez");

    echo "<h2>6. Aumenta o disminuye</h2>";
    function aumentaODisminuye($numero, $incrementar)
    {
        if ($incrementar == true) {
            return $numero + 1;
        } else {
            return $numero - 1;
        }
    }
    echo aumentaODisminuye(10, true);
    echo "<br>";
    echo aumentaODisminuye(10, false);

    echo "<h2>7. Es par</h2>";
    function esPar($numero)
    {
        return $numero % 2 === 0;
    }
    var_dump(esPar(4));
    echo "<br>";
    var_dump(esPar(7));

    echo "<h2>8. Array aleatorio</h2>";
    function arrayAletatorio($tamanio, $min, $max)
    {
        $resultado = [];
        for ($i = 0; $i < $tamanio; $i++) {
            $resultado[] = rand($min, $max);
        }
        return $resultado;
    }
    var_dump(arrayAletatorio(5, 1, 10));

    echo "<h2>9. Array pares</h2>";
    function arrayPares($numeros)
    {
        $pares = [];
        foreach ($numeros as $num) {
            if ($num % 2 === 0) {
                $pares[] = $num;
            }
        }
        return $pares;
    }
    $original = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    var_dump(arrayPares($original));

    echo "<h2>10. Digitos</h2>";
    function digitos($numero)
    {
        return strlen((string) abs($numero));
    }
    echo digitos(12345);
    echo "<br>";
    echo digitos(-9876);

    echo "<h2>11. Conversion monedas</h2>";
    function coronasAEuros($coronas)
    {
        $cambio = 7.45;
        return $coronas / $cambio;
    }
    function eurosACoronas($euros)
    {
        $cambio = 7.45;
        return $euros * $cambio;
    }
    echo coronasAEuros(100);
    echo "<br>";
    echo eurosACoronas(50);

    echo "<h2>12. Modifica</h2>";
    function modifica(&$numero, $cantidad)
    {
        $numero += $cantidad;
    }
    $a = 5;
    modifica($a, 3);
    echo "Valor de a después de la función: $a";
    ?>
</body>

</html>