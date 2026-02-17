<?php
session_start();
//Voy a  verififcar que ha llegado
//1.tiene cookie de stay-connected
//2. formulario de login
//3. formulario de signup
// if(isset($_COOKIE["stay-connected"])){
//     //Me quedo
// } else if(isset($_SESSION["origin"])){
//     //Me quedo
// } else {
//     //No tengo nada, a signup
//     header("Location: form-login.php");
//     exit();
// }

if(!(isset($_COOKIE["stay-connected"]) or isset($_SESSION["origin"]))){
    $_SESSION["error"] = "Igual te has intentado colar...";
    header("Location: form-login.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Incluir css -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- Incluir cabecera -->
    <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/layouts/header.php"; ?>
    <main>

        <?php
        if(isset($_SESSION["origin"]) and $_SESSION["origin"] == "signup" ){ 
            require_once $_SERVER["DOCUMENT_ROOT"] . "/app/models/User.php";
            $region = $_SESSION["region"];
            $u = new User($_SESSION["fullname"], 
            $_SESSION["signupemail"], 
            "", // No mostramos la contraseña, contraseña vacia.
            constant("Region::" . $region));
            echo "<p>$u</p>";
        }
        if(isset($_SESSION["origin"]) and $_SESSION["origin"] == "login" ){
            echo "<p>Has iniciado sesión como: " . $_SESSION["email"] . "</p>";
        }

        
        // Ver si tiene cookies de permanecer registrado. Coger su nombre
        // Si no tiene cookie pero tiene sesión, recuperar su nombre
        // Si no, a signup.

        ?>

    </main>
    <!-- Incluir footer -->
    <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/layouts/footer.php"; ?>
</body>

</html>