<?php
session_start();
$fullname = $email = $pass = $pass2 = $comunidad = $conectado = "";
$passError = $nameError = $emailError = "" ;
$errors = false;

if($_SERVER["REQUEST_METHOD"] === "POST"){
    include $_SERVER["DOCUMENT_ROOT"] . "/utils/functions.php";
    $fullname = secure($_POST["fullname"]);
    $email = secure($_POST["signup-email"]);
    $pass = secure($_POST["signup-password"]);
    $pass2 = secure($_POST["confirm-password"]);
    $comunidad = secure($_POST["region"]);
    if(isset($_POST["stay-connected"]))
        $conectado = isset($_POST["stay-connected"]);

    if(empty($fullname)){
        $errors = true;
        $nameError = "Este campo es obligatorio";
    }

    if(empty($email)){
        $errors = true;
        $emailError = "Este campo es obligatorio";
    }

    if(empty($pass) or $pass !== $pass2){
        $errors = true;
        $passError = "Rellena las contraseñas iguales";
    }

    if (!$errors){
        $_SESSION["fullname"] = $fullname;
        $_SESSION["signupemail"] = $email;
        $_SESSION["region"] = $comunidad;
        $_SESSION["origin"] = "signup";
        header("Location: index.php");
    }


}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/layouts/header.php"; ?>
    <main>
        <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/components/signup.php"; ?>
    </main>
    <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/layouts/footer.php"; ?>
</body>

</html>