<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . "/Tree.php";
    //Conexion con la Base de datos
    try {
        $connection = new mysqli("127.0.0.1", "root", "Sandia4you", "shop");//puerto default 3306
    } catch (Exception $e) {
        echo "<p>Error en la conexion:{$e->getMessage()}</p>";
        echo "<p>No puedo continuar</p>";
        exit();
    }
    $tree = new Tree(39, 39, "wood");
    $id = Tree::insert($tree, $connection);
    echo "<p>Se ha insertado el arbol $tree con id $id</p>";

    $tree = Tree::select(27, $connection);
    echo "<p>Arbol con select: $tree";

    $trees = Tree::selectAll($connection);
    foreach($trees as $tree){
        echo "<p>$tree</p>";
    }
    ?>
</body>

</html>