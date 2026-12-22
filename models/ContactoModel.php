<?php

require_once __DIR__ . '/../config/database.php';

class ContactoModel
{
    private PDO $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function obtenerTodos(): array
    {
        $stmt = $this->conn->prepare('CALL sp_obtener_contactos()');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->conn->prepare('CALL sp_obtener_contacto_por_id(:id)');
        $stmt->execute([':id' => $id]);
        $contacto = $stmt->fetch();
        return $contacto ?: null;
    }

    public function crear(string $nombre, string $email, string $asunto, string $mensaje): bool
    {
        $stmt = $this->conn->prepare('CALL sp_crear_contacto(:nombre, :email, :asunto, :mensaje)');
        return $stmt->execute([
            ':nombre'  => $nombre,
            ':email'   => $email,
            ':asunto'  => $asunto,
            ':mensaje' => $mensaje,
        ]);
    }

    public function marcarRespondido(int $id): bool
    {
        $stmt = $this->conn->prepare('CALL sp_marcar_respondido(:id)');
        return $stmt->execute([':id' => $id]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->conn->prepare('CALL sp_eliminar_contacto(:id)');
        return $stmt->execute([':id' => $id]);
    }

    public function contarPendientes(): int
    {
        $stmt = $this->conn->prepare('CALL sp_obtener_contactos()');
        $stmt->execute();
        $todos = $stmt->fetchAll();
        return count(array_filter($todos, fn($c) => $c['estado'] === 'Pendiente'));
    }
    public function obtenerUltimos(int $limite = 5): array
    {
        $stmt = $this->conn->prepare(
            'SELECT id_contacto, nombre, asunto, estado, fecha_envio 
         FROM contactos 
         ORDER BY fecha_envio DESC 
         LIMIT ' . (int)$limite
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}