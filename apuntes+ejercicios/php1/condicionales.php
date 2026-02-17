<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $age = 25;
        if($age > 30){
            echo "<p>No tienes abono joven</p>";
        } else {
            echo "<p>Tienes abono joven</p>";
        }

        if($age < 3){
            echo "<p>Bebe</p>";
        } elseif($age < 10){
            echo "<p>Infantil</p>";
        } else {
            echo "<p>Mayor de diez años</p>";
        }

        $dia = 2;
        switch($dia){
            case 1:
                echo "<p>Lunes</p>";
                break;
            case 2:
                echo "<p>Martes</p>";
                break;
            case 3:
                echo "<p>Miercoles</p>";
                break;
            default:
                echo "<p>No es un dia valido</p>";
        }

        $age1 = 6;
        if($age >= 5 and $age <= 12){
            echo "<p>Estas en el colegio</p>";
        }

        $number = 5;
        if ($number > 3 && $number < 5 || $number == 5){
            echo "<p>A</p>";
        } else {
            echo "<p>B</p>";
        }

        $age2 = 4;
        $underage = false;
        $underage = ($age >= 18) ? false : true;


        for($i = 0; $i < 10; $i++){
            echo "<p>$i</p>";
        }
        echo "<p>";
        for ($i = 0; $i < 10; $i++) {
            if ($i % 2 == 0) {
            echo "$i";
            }
        }
        echo "</p>";

        $i = 0;
        echo "<p>";
        while ($i < 10) {
            echo "<p>$i</p>";
            $i++;
        }
        echo "</p>";

        echo "<ul>";
        for ($i = 1; $i < 6; $i++){
            echo "<li>$i</li>";
        }
        echo "</ul>";

        //Imprime e una tabla los valores de:

        $course1 = "DWES";
        $course2 = "DWEC";
        $course3 = "DIW";
        $teacher1 = "Sete";
        $teacher2 = "Diego";
        $teacher3 = "Marco";
    ?>

    <?php
    $course1 = "DWES";
    $course2 = "DWEC";
    $course3 = "DIW";

    $teacher1 = "Sete";
    $teacher2 = "Diego";
    $teacher3 = "Marco";
    ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body>

    <table border="4">
        <tr>
            <th>Curso</th>
            <th>Profesor</th>
        </tr>
        <tr>
            <td><?php echo $course1; ?></td>
            <td><?php echo $teacher1; ?></td>
        </tr>
        <tr>
            <td><?php echo $course2; ?></td>
            <td><?php echo $teacher2; ?></td>
        </tr>
        <tr>
            <td><?php echo $course3; ?></td>
            <td><?php echo $teacher3; ?></td>
        </tr>
    </table>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h2>Tabla del Doble</h2>
    <table border="5">
        <tr>
            <th>Número</th>
            <th>Doble</th>
        </tr>
        <?php
        for( $i = 1; $i <= 20; $i++ ){
            echo "<tr>
            <td>$i</td>";
            $result= $i * 2;
            echo "<td>$result</td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>