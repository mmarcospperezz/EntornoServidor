<?php
session_start(); //abro sesión: voy a usar $_SESSION


$name = $pass = $terms = "";
$termsError = "";
$errores = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    include $_SERVER["DOCUMENT_ROOT"] . "/utils.php";
    $name = secure($_POST["name"]);
    $pass = secure($_POST["pass"]);

    //var_dump($_POST);
    if (isset($_POST["terms"])) {
        $terms = $_POST["terms"];
    } else {
        $errores = true;
        $termsError = "Es obligatorio aceptar los términos";
    }
    if (strlen($name) < 3 || strlen($name) > 15) {
        $errores = true;
    }

    //Si está todo bien: a index,
    //si no, me quedo.
    if (!$errores) {
       $_SESSION["name"] = $name;
       $_SESSION["pass"] = $pass;
       $_SESSION["origin"] = "login"; //Indico el origen de la llegada a index.php
       $_SESSION["terms"] = $terms;
       $_SESSION["test"] = 45.6; //este no vale para nada
        //header("Location: ../indexprovisional.php"); //redirijo a indexprovisional
        header("Location: ../indexv2.php");
        //terminar el script
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="../formularios.css" rel="stylesheet">
</head>

<body>
    <form action="<?= $_SERVER["PHP_SELF"] ?>" method="post">
        <label for="name">Nombre:</label>
        <input type="text" placeholder="Nombre..." name="name" id="name" minlength="3" maxlength="15"
            value="<?= $name ?>">
        <br>
        <label for="pass">Contraseña:</label>
        <input type="password" name="pass" id="pass">
        <br>
        <input type="checkbox" name="terms" id="terms" value="t" class="<?= empty($termsError) ? "" : "checkError" ?>">
        <label for="terms" class="<?= empty($termsError) ? "" : "checkError" ?>">
            Acepto los términos</label>
        <?= "<p class='error'> " . $termsError . "</p>" ?>

        <br>
        <input type="submit" value="Entrar">
    </form>
</body>

</html>