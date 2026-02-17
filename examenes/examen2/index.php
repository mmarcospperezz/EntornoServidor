<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen Unidad 2</title>
</head>

<body>
    <?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/classes/ClaseGrupales.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/classes/EntrenamientoPersonal.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/classes/Clase.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/classes/Cliente.php';

    $cliente1 = new Cliente(01, "Marcos", []);
    $cliente2 = new Cliente(02, "Sete", []);

    $ep1 = new EntrenamientoPersonal(01, "Clase de Aerobic", 50, "Jesus");
    $ep2 = new EntrenamientoPersonal(02, "Clase de Bachata", 60, "Lily");
    $ep3 = new EntrenamientoPersonal(03, "Natacion", 120, "Pablo");

    $cg1 = new ClaseGrupal(04, "Crossfit", 120, true);
    $cg2 = new ClaseGrupal(05, "Pesas", 120, false);
    $cg3 = new ClaseGrupal(06, "Natacion", 120, true);

    $cliente1->addActividad([$ep1]);
    $cliente1->addActividad([$ep2]);
    $cliente1->addActividad([$ep3]);
    $cliente1->addActividad([$cg2]);
    $cliente2->addActividad([$cg1]);
    $cliente2->addActividad([$cg3]);

    echo "<p>" . $cliente1->__toString() . "</p>";
    echo "<p>" . $cliente2->__toString() . "</p>";


    $codigoBuscar1 = 01;
    echo "<p>¿Cliente 1 inscrito en $codigoBuscar1? " . ($cliente1->estaInscrito($codigoBuscar) ? "Sí" : "No") . "</p>";

    $codigoBuscar2 = 06;
    echo "<p>¿Cliente 1 inscrito en $codigoBuscar2? " . ($cliente1->estaInscrito($codigoBuscar) ? "Sí" : "No") . "</p>";
    ?>
</body>

</html>