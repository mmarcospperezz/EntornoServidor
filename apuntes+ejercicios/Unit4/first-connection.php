<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $host = "127.0.0.1";
    $user = "root";
    $password = "Sandia4you";
    $database = "shop";
    $port = 3306;
    $connection = new mysqli($host, $user, $password, $database, $port);
    echo "Connection successful!";

    $sql = "CREATE TABLE if not exists trees ( 
    id int AUTO_INCREMENT  primary key,
    price float not null,
    height float,
    material varchar(255));";

    try {
        $connection->query($sql);
        echo "<p>tabla creada</p>";
    } catch (Exception $e) {
        echo "Excepcion: {$e->getMessage()}";
    }

    // if ($connection->query($sql)) {
    //     echo "<p>tabla creada</p>";
    // } else {
    //     echo "Error en  la consulta : CREATE TABLE";
    // }

    //Insert
    $sql = "INSERT INTO trees(price, height, material) 
    VALUES (1, 2.5, 'Plastic');";
    $connection->query($sql);

    //Recupero el id con el que se ha insertado
    $id = $connection->insert_id;
    echo "<p>El arbol se ha insertado con el id: $id</p>";

    //Delete
    $sql = "DELETE FROM trees 
    WHERE material = 'Plastic';";
    //$connection->query($sql);
    $filasAfectadas = $connection->affected_rows;
    echo "<p>Se han borrado $filasAfectadas filas</p>";

    //Update
    $sql = "UPDATE trees 
    SET material = 'iron' 
    WHERE id = 25;";
    $connection->query($sql);
    $filasAfectadas = $connection->affected_rows;
    echo "<p>Se han actualizado $filasAfectadas filas</p>";

    //Select
    $sql = "SELECT * FROM trees WHERE material = 'iron';";
    $result = $connection->query($sql);
    $fila = $result->fetch_assoc(); //$fila contiene un array asociativo con los datos de la primer fila
    //fectch_assoc devuelve  null si no hay mas filas
    $cant = $result->num_rows;
    echo "<p>Cantidad de filas devueltas: $cant</p>";
    while ($fila != null) {
        //Imprimo resultados
        echo "<p>Id: {$fila['id']} - Price: {$fila['price']} - Height: {$fila['height']} - Material: {$fila['material']}</p>";
        $fila = $result->fetch_assoc();
    }

    echo "<hr>";

    //Select con bucle abreviado
    $sql = "SELECT * FROM trees WHERE material = 'iron';";
    $result = $connection->query($sql);
    while (($fila = $result->fetch_assoc()) != null) {
        echo "<p>Id: {$fila['id']} - Price: {$fila['price']} - Height: {$fila['height']} - Material: {$fila['material']}</p>";
    }

    //Creo objeto arbol y lo inserto en la base de datos
    include $_SERVER['DOCUMENT_ROOT'] . '/Tree.php';
    $tree = new Tree(10.5, 3.2, "Wood");
    $treeId = Tree::insert($tree, $connection);
    echo "<p>Arbol insertado con id: $treeId</p>";
    ?>
</body>

</html>