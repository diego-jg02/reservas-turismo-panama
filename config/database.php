<?php

class Database {


    public function conectar() {

        $host     = getenv("DB_HOST") ?: "127.0.0.1";
        $puerto   = getenv("DB_PORT") ?: "3306";
        $base     = getenv("DB_NAME") ?: "panama_turismo";
        $usuario  = getenv("DB_USER") ?: "root";
        $clave    = getenv("DB_PASSWORD") ?: "";

        try {

            $conexion = new PDO(
                "mysql:host={$host};port={$puerto};dbname={$base};charset=utf8mb4",
                $usuario,
                $clave
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conexion;

        } catch(PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }
    }
}