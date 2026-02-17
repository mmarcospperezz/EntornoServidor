<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <?php
    if(!isset($_SESSION["origin"])){
        header("Location: login.php");
    }
    var_dump($_SESSION);
    echo "<h1>Bienvenido a la página provisional de login</h1>".
    $_SESSION['name'] . "</p>";
    ?>
</body>
</html>