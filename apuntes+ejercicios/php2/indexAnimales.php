<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animales</title>
</head>
<body>
    <?php
    include "./animales/Cat.php";
    $cat = new Cat("Mario", "naranja", 9);
    echo $cat->meow();

    include "./animales/Minotauro.php";
    $minotauro = new Minotauro("Min");
    $minotauro2 = new Minotauro("Taurus", 200);
    echo "<br>El minotauro se llama " . $minotauro->getName() . " y tiene " . $minotauro->getAge() . " años.";
    echo "<br>El minotauro 2 se llama " . $minotauro2->getName() . " y tiene " . $minotauro2->getAge() . " años.";
    ?>

</body>
</html>