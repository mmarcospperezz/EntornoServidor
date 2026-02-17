<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports</title>
</head>
<body>
    <?php
    //include './sports/Sport.php';
    //$s1 = new Sport("Fútbol", true, 11); // No se puede instanciar una clase abstracta
   include $_SERVER['DOCUMENT_ROOT'] . '/sports/Rugby.php';
   include $_SERVER['DOCUMENT_ROOT'] . '/sports/Tennis.php';
    $r1 = new Rugby("Tigers", "Rugby", true, 15);
    $r1->addPlayers(6);
    echo "<p>$r1</p>";


    ?>
</body>
</html>