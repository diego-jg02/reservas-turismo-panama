<?php

require_once __DIR__ . '/../config/database.php';

class RespuestaModel
{
    private PDO $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function crear(int $idContacto, string $respuesta): bool
    {
        $stmt = $this->conn->prepare('CALL sp_crear_respuesta(:id_contacto, :respuesta)');
        return $stmt->execute([
            ':id_contacto' => $idContacto,
            ':respuesta'   => $respuesta,
        ]);
    }

    public function obtenerPorContacto(int $idContacto): ?array
    {
        $stmt = $this->conn->prepare('CALL sp_obtener_respuesta_por_contacto(:id)');
        $stmt->execute([':id' => $idContacto]);
        $respuesta = $stmt->fetch();
        return $respuesta ?: null;
    }
}