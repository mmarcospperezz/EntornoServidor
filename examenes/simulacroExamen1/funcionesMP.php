<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    function promedio(...$numeros)
    {
        $suma = array_sum($numeros);
        $numbers = count($numeros);
        if ($numbers >= 1) {
            $result = $suma / $numbers;
            return $result;
        } else{
            return false;
        }
    }  
function potencia($base, $exponente = 2) {
    $resultado = 1;
    for ($i = 0; $i < $exponente; $i++) {
        $resultado *= $base;
    }
    return $resultado;
}
?>
</body>

</html>