<?php

class Database {

    private static string $host = "localhost";
    private static string $user = "root";
    private static string $pass = "";
    private static string $db   = "urbanfit";

    public static function getConnection(): mysqli 
    {
        $conexion = new mysqli(self::$host, self::$user, self::$pass, self::$db);

        if ($conexion->connect_error) {
            die("Error de conexión: " . $conexion->connect_error);
        }

        return $conexion;
    }
}
