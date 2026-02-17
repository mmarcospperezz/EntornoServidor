<?php
function showName() {
    echo "Mi nombre es Marcos";
}
echo "<br>";
$varibale = "hola";
function printAddition($a, $b) {
    echo $a + $b;
}
/**
 * realiza la suma de dos numeros y devuelve el resultado
 * @param int|double $a primer operando
 * @param int|double $b segundo operando
 * @return int|float resultado de la suma
 */
function addition($a, $b): int|float {
    return $a + $b;
}

function saludo ($nombre, $saludo = "Hola, buenos dias señor") {
    return $saludo. " " .$nombre;
}

function intoHtml($element,$tag = "p"){
    return "<$tag>$element</$tag>";
}

function matricula($student, $school, $course = "DAW", $year = "2025"){
    return "$student se ha matriculado en $course del año $year en IES $school";
}

function testRV(&$a, $b, &$c, $d = 8) {
    $a++;
    $b++;
    $c++;
    $d++;
}
$a = 1;
$b = 2;
$c = 3;
$d = 4;

function increment($num){
    $num++;
    $incr = $num;
    return $incr;
}

function substract($firsnumber,...$numbers){
    $result = $firsnumber;
    foreach($numbers as $num){
        $result -= $num;
    }
    return $result;
}

function concatStrings(...$strings){
    if(count($strings) < 2){
        return false;
    }
    $result = "";
    foreach($strings as $str){
        $result .= $str;
    }
    return $result;
}
?>