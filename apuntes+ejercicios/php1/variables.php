<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        $number = 25;
        echo gettype($number);

        $b = true;
        $decimal = -45.3;

        $mod = $number % 3;
        $number++;
        echo "<p>El numero es : $number</p>";
        $number += 4;
        echo "<p>El numero es : $number</p>";
        $number /= 5;
        echo "<p>El numero es : $number</p>"; 

        var_dump($number);
        $text = "Hola Mundo";
        
    ?>
</body>
</html>