<?php

// =========================
// CARGAR CONTROLADORES
// =========================
require_once "controllers/PaqueteController.php";
require_once "controllers/ReservaController.php";
require_once "controllers/AdminController.php";

// =========================
// RUTAS DE ADMINISTRACIÓN
// =========================
if (isset($_GET['controller']) && $_GET['controller'] === 'admin') {

    $admin  = new AdminController();
    $action = $_GET['action'] ?? 'login';

    if (method_exists($admin, $action)) {
        $admin->$action();
    } else {
        http_response_code(404);
        echo "Acción no encontrada";
    }

    exit;
}

// =========================
// RUTAS PRINCIPALES DEL SITIO
// =========================
$ruta = $_GET['ruta'] ?? 'inicio';

switch ($ruta) {

    // ── INICIO ────────────────────────────────
    case 'inicio':
    default:
        require_once 'views/home.php';
        break;

    // ── PAQUETES ──────────────────────────────
    case 'paquetes':
        $controller = new PaqueteController();

        if (isset($_GET['accion']) && $_GET['accion'] === 'detalle' && isset($_GET['id'])) {
            $controller->detalle((int) $_GET['id']);
        } else {
            $controller->index();
        }
        break;

    // ── RESERVAS ──────────────────────────────
    case 'reservas':
        $controller = new ReservaController();

        if (isset($_GET['accion']) && $_GET['accion'] === 'guardar') {
            echo $controller->guardar($_POST);
        }
        break;

    // ── CONTACTO ──────────────────────────────
    case 'contacto':
        require_once 'controllers/ContactoController.php';
        $ctrl = new ContactoController();

        if (isset($_GET['accion']) && $_GET['accion'] === 'guardar') {
            $ctrl->guardar();
        } else {
            $ctrl->index();
        }
        break;

    // ── FAQ ───────────────────────────────────
    case 'faq':
        require_once 'views/faq.php';
        break;
}