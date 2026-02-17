<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geometry</title>
</head>
<body>
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/geometry/Square.php';
    $s1 = new Square(5);
    echo $s1->area();
    $s2 = new Square(4.6);
    echo "<br>";
    $s1->noStaticAtr = 10;
    echo "$s1";
    $s2->noStaticAtr = 20;
    echo "$s2";
    Square::$staticAtr = 100;
    echo "$s1";
    echo "$s2";

    echo Square::areaCuadrado(3);

    ?>
</body>
</html>