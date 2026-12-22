<?php
require_once __DIR__ . '/../models/ContactoModel.php';

class ContactoController
{
    private ContactoModel $model;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->model = new ContactoModel();
    }

    public function index(): void
    {
        require __DIR__ . '/../views/contacto.php';
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?ruta=contacto');
            exit;
        }

        $nombre  = trim($_POST['nombre']  ?? '');
        $email   = trim($_POST['email']   ?? '');
        $asunto  = trim($_POST['asunto']  ?? '');
        $mensaje = trim($_POST['mensaje'] ?? '');

        if ($nombre === '' || $email === '' || $asunto === '' || $mensaje === '') {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'Todos los campos son obligatorios.'];
            header('Location: index.php?ruta=contacto');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['tipo' => 'error', 'mensaje' => 'El correo electrónico no es válido.'];
            header('Location: index.php?ruta=contacto');
            exit;
        }

        $this->model->crear($nombre, $email, $asunto, $mensaje);

        $_SESSION['flash'] = ['tipo' => 'success', 'mensaje' => '¡Mensaje enviado! Te responderemos en menos de 24 horas.'];
        header('Location: index.php?ruta=contacto');
        exit;
    }
}