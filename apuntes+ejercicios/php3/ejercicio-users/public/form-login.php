<?php
session_start();
$mail = $name = $pass = $type = "";
$mailError = $passError = $typeError = "";
$errors = false;

//Verifico si esta la cookie de "stay-connected"
//Si esta le llevo al index.php
//Si no, no hago nada
if (isset($_COOKIE["stay-connected"])) {
    $_SESSION["email"] = $_COOKIE["stay-connected"];
    $_SESSION["origin"] = "login";
    header("Location: index.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include $_SERVER["DOCUMENT_ROOT"] . "/utils/functions.php";
    $mail = secure($_POST["email"]);
    $pass = secure($_POST["password"]);
    if (!isset($_POST["login-type"])) {
        $errors = true;
        $typeError = "Por favor, selecciona un tipo de login";
    } else {
        $type = secure($_POST["login-type"]);
    }

    if (strlen($mail) < 3){
        $errors = true;
        $mailError = "ERROR";
    }

    if (strlen($pass) < 3){
        $errors = true;
        $passError = "ERROR";
    }

   

    if(!$errors){
        //cookies
        if (isset ($_POST["stay-connected"])){
            setcookie("stay-connected", $mail, time() + 60 * 60, "/");
        }

        unset($_SESSION["error"]);

        $_SESSION["email"] = $mail;
        $_SESSION["origin"] = "login";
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
    <!-- Incluir css -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/layouts/header.php"; ?>
    <main>
        <?php
        if(isset($_SESSION["error"])){
            $err = $_SESSION["error"];
            echo "<p class='error'>$err</p>";
        }
        ?>

        <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/components/login.php"; ?>
        <?php include $_SERVER["DOCUMENT_ROOT"] . "/app/models/User.php"; ?>

    </main>
    <?php include $_SERVER["DOCUMENT_ROOT"] . "/resources/views/layouts/footer.php"; ?>

</body>

</html>