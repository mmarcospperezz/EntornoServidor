<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Multiplicar (0-9)</title>
    <link rel="stylesheet" href="estiloMultiplicar.css">
</head>
<body>
        <table>
            <tbody>
                <?php
                $max_val = 9;
                for ($i = 0; $i <= $max_val; $i++) {
                    echo "<tr>";
                    for ($j = 0; $j <= $max_val; $j++) {
                        $resultado = $i * $j;
                        if ($i === 0 && $j === 0) {
                            $clase = 'celda-cruz';
                            $contenido = 'X';
                        }
                        else if ($i === 0) {
                            $clase = 'encabezado-columna';
                            $contenido = $j;
                        }
                        else if ($j === 0) {
                            $clase = 'encabezado-fila';
                            $contenido = $i;
                        }
                        else {
                            $clase = 'celda-resultado';
                            $contenido = $resultado;
                        }
                        echo "<td class=\"$clase\">$contenido</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>