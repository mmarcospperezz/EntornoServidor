<?php
//Cierra sesión y redirige a signup.
session_start();
session_destroy();
header("Location: form-login.php");

//Borro las cookies si existen: le pongo un tiempo pasado
setcookie("stay-connected", "", time() - 3600, "/");