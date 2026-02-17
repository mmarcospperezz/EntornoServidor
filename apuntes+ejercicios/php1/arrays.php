<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays</title>
</head>
<body>
   <h3>Arrays Indexados</h3>
   <?php
   $ages = array(25, 19, 42);
   echo "<p>En la posición 0 está el valor $ages[0]</p>";
    echo "<p>En la posición 1 está el valor $ages[1]</p>";
    echo "<p>En la posición 2 está el valor $ages[2]</p>";

    echo "<p>El array tiene ".count($ages)." elementos</p>";

    $names[0] = "Juan";
    $names[1] = "Ana";
    $names[] = "Luis";

    for ($i = 0; $i < count($ages); $i++){
        echo "<p>$i. $names[$i]</p>";
    }

    foreach ($names as $name){
        echo "<p>$name</p>";
    }

    $ages[5] = 50; //Cuidado al recorres ya que se qudedan posiciones vacías
    $size = count($ages);
    var_dump($size);
    for ($i = 0; $i < count($ages); $i++){
        echo "<p>$ages[$i]</p>";
    }
    ?>
    <h3>Arrays Asociativos</h3>
    <?php
    $students =[
        "123W" => "Ana",
        "456R" => "Luis",
        "789T" => "Marta"
        ];
        var_dump($students['456R']);
        $students['456Y'] = 'Maria';
        var_dump($students);
        $students['123W'] = 'Ana Maria';
        var_dump($students);

         $school = array(
        "DWES" => "Sete",
        "DWEC" => "Diego",
        "DIW" => "MArco",
        "IPE"=> "Santi",
         );

        echo "<p>Profes:</p>";
        //No se puede recorrer así un array asociativo
        //for ($i=0; $i < count($school) ; $i++) { 
           // echo $school[$i];
        //}
         //solo muestra profes(valores)
        foreach ($school as $teacher) {
            echo "<p>$teacher</p>";
        }

        //Muestra claves y valores
        foreach ($school as $subject => $teacher) {
            echo "<p>$teacher imparte $subject<p>";
        }

        //Array asociativo  de 4 claves y 4 valores 
        $topProfes = array(
            "T1" => "Mikel",
            "T2" => "Marco",
            "T3" => "Sete",
            "T4" => "Diego",
            "T5" => "Santi",
            "T100000"=> "Laura"
        );
        echo "<p>Top Profes<p>";
        foreach ($topProfes as $top => $teacher) {
            echo "<p>$top : $teacher</p>";
        }

         //Array asociativo  de 4 claves y 4 valores ordenado albabeticamente de menor a mayor
        sort($topProfes);
        var_dump($topProfes);
        echo "<br>";

        //Array asociativo  de 4 claves y 4 valores ordenado albabeticamente de mayor a menor
        rsort($topProfes);
        var_dump($topProfes);
        echo "<br>";
        //Array asociativo  de 4 claves y 4 valores ordenado por clave de menor a mayor
        ksort($topProfes);
        var_dump($topProfes);
        echo "<br>";
        //Array asociativo  de 4 claves y 4 valores ordenado por clave de mayor a menor
        krsort($topProfes);
        var_dump($topProfes);
        echo "<br>";
        //Buscar si existe un valor en el array
        if (in_array("Mikel", $topProfes)){
            echo "Mikel está en el array";
        } else {
            echo "Mikel no está en el array";
        }
        //Buscar si existe una clave en el array
        if ( in_array("T3", array_keys($topProfes))) {
            echo "T3 está en el array";
        } else {
            echo "T3 no está en el array";
        }
        //isset para comprobar si existe esa variable en el array
        if (isset($computer)){
            echo "SI";
        }else{
            echo "NO"; //nO SALE PORQ NO EXISTE
        }
        ?>
        <h3>Arrays Multidimensionales</h3>
        <?php
        //array bidimensional
        $bid = [
            [5, 10, 15],
            [20, 25, 30],
            [35, 40, 45]
        ];
        //acceder a valores
        var_dump($bid[1][2]); //30
        echo "<br>";
        //recorrer array bidimensional(bucle for)
        for ($i=0; $i < count($bid); $i++) {
            for ($j=0; $j < count($bid[$i]); $j++) { 
                echo $bid[$i][$j]." ";
            }
            echo "<br>";
        }
        //recorrer array bidimensional(bucle for-each)
        foreach ($bid as $subArray) {
            foreach ($subArray as $value) {
                echo $value." ";
            }
            echo "<br>";
        }
        //Array tridimensional
    ?>
</body>
</html>