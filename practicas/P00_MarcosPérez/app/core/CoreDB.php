<?php
class CoreDB
{
    /**
     * Devuelve una conexión a la bd friking
     * @return mysqli Conexión mysqli con la BD
     * @throws Exception Excepción si no se ha podido realizar la conexión
     */
    public static function getConnection(): mysqli {
        $conn = new mysqli("127.0.0.1", "root", "Sandia4you", "friking");
        if ($conn->connect_error) {
            throw new Exception("Error de conexión: " . $conn->connect_error);
        }
        return $conn;
    }
}