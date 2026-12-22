<?php

require_once __DIR__ . '/../models/UsuarioModel.php';

class AdminController
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->usuarioModel = new UsuarioModel();
    }
   //Premite que el amin se pueda redirigir a otra página
    private function redirigir(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
    // Guardad los mensajes de confirmacion dentro de este apartado
    private function flash(string $tipo, string $mensaje): void
    {
        $_SESSION['flash'] = [
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        ];
    }

    // Bloquea pantallas administrativas si no hay sesión activa.
    private function proteger(): void
    {
        if (empty($_SESSION['admin_id'])) {
            $this->flash('danger', 'Debes iniciar sesión para acceder al panel administrativo.');
            $this->redirigir('index.php?controller=admin&action=login');
        }
    }

    public function login(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            $this->redirigir('index.php?controller=admin&action=dashboard');
        }

        require __DIR__ . '/../views/login.php';
    }

    public function autenticar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php?controller=admin&action=login');
        }

        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($usuario === '' || $password === '') {
            $this->flash('danger', 'Usuario y contraseña son obligatorios.');
            $this->redirigir('index.php?controller=admin&action=login');
        }

        $admin = $this->usuarioModel->autenticar($usuario, $password);

        if (!$admin) {
            $this->flash('danger', 'Credenciales incorrectas.');
            $this->redirigir('index.php?controller=admin&action=login');
        }

        $_SESSION['admin_id'] = $admin['id_admin'];
        $_SESSION['admin_usuario'] = $admin['usuario'];

        $this->flash('success', 'Sesión iniciada correctamente.');
        $this->redirigir('index.php?controller=admin&action=dashboard');
    }

    public function logout(): void
    {
        session_destroy();
        session_start();
        $this->flash('success', 'Sesión cerrada correctamente.');
        $this->redirigir('index.php?controller=admin&action=login');
    }
    //Flujo principal para el panel del admin
    public function dashboard()
    {
        $this->proteger();

        require_once __DIR__ . '/../models/ReservaModel.php';
        require_once __DIR__ . '/../models/PaqueteModel.php';

        $reservaModel = new ReservaModel();
        $paqueteModel = new PaqueteModel();

        // Datos siempre visibles (tarjetas del inicio)
        $totalReservas = $reservaModel->contarReservas();
        $totalIngresos = $reservaModel->calcularTotalReservas();
        $totalPaquetes = $paqueteModel->contarPaquetes();

        // ── NUEVO: sección activa ──────────────────────────────
        $seccionesValidas = ['inicio', 'reservas', 'paquetes', 'administradores', 'contactos', 'respuestas'];
        $seccion = in_array($_GET['seccion'] ?? '', $seccionesValidas)
            ? $_GET['seccion']
            : 'inicio';

        // Datos específicos solo cuando se necesitan
        $datos = [];

        switch ($seccion) {

            case 'inicio':
                require_once __DIR__ . '/../models/ContactoModel.php';
                $contactoModel = new ContactoModel();

                $datos['mensajesPendientes'] = $contactoModel->contarPendientes();
                $datos['reservasPorMes']     = $reservaModel->reservasPorMes();
                $datos['reservasPorProv']    = $reservaModel->reservasPorProvincia();
                $datos['ultimasReservas']    = $reservaModel->ultimasReservas(5);
                $datos['ultimosMensajes']    = $contactoModel->obtenerUltimos(5);
                break;

            case 'reservas':
                $busqueda   = trim($_GET['busqueda']    ?? '');
                $provincia  = trim($_GET['provincia']   ?? '');
                $fechaDesde = trim($_GET['fecha_desde'] ?? '');
                $fechaHasta = trim($_GET['fecha_hasta'] ?? '');

                $hayFiltros = $busqueda || $provincia || $fechaDesde || $fechaHasta;

                if ($hayFiltros) {
                    $datos['reservas'] = $reservaModel->filtrarReservas(
                        $busqueda   ?: null,
                        $provincia  ?: null,
                        $fechaDesde ?: null,
                        $fechaHasta ?: null,
                    );
                } else {
                    $datos['reservas'] = $reservaModel->listarReservas();
                }

                // Conservar valores del filtro para repoblar el formulario
                $datos['filtros'] = [
                    'busqueda'    => $busqueda,
                    'provincia'   => $provincia,
                    'fecha_desde' => $fechaDesde,
                    'fecha_hasta' => $fechaHasta,
                ];
                break;

            case 'paquetes':
                $datos['paquetes'] = $paqueteModel->getAll();
                if (!empty($_GET['editar'])) {
                    $datos['paqueteEditar'] = $paqueteModel->getById((int) $_GET['editar']);
                }
                break;

            case 'administradores':
                $datos['admins'] = $this->usuarioModel->obtenerTodos();
                if (!empty($_GET['editar'])) {
                    $datos['usuarioEditar'] = $this->usuarioModel->obtenerPorId((int) $_GET['editar']);
                }
                break;

            case 'respuestas':
                require_once __DIR__ . '/../models/ContactoModel.php';
                require_once __DIR__ . '/../models/RespuestaModel.php';
                $contactoModel  = new ContactoModel();
                $respuestaModel = new RespuestaModel();
                $datos['mensajes'] = $contactoModel->obtenerTodos();
                if (!empty($_GET['ver'])) {
                    $datos['contactoVer']        = $contactoModel->obtenerPorId((int) $_GET['ver']);
                    $datos['respuestaExistente'] = $respuestaModel->obtenerPorContacto((int) $_GET['ver']);
                }
                break;

            case 'contactos':
                require_once __DIR__ . '/../models/ContactoModel.php';
                $contactoModel = new ContactoModel();
                $datos['mensajes'] = $contactoModel->obtenerTodos();
                break;

        }
        // ──────────────────────────────────────────────────────

        require __DIR__ . '/../views/dashboard.php';
    }
    //Para el panel del Admin
    public function reservas(): void
    {
        $this->proteger();

        require_once __DIR__ . '/../models/ReservaModel.php';

        $reservaModel = new ReservaModel();

        $reservas = $reservaModel->listarReservas();

        require __DIR__ . '/../views/reservas.php';
    }

    public function usuarios(): void
    {
        $this->proteger();

        $usuarios = $this->usuarioModel->obtenerTodos();
        $usuarioEditar = null;

        require __DIR__ . '/../views/usuarios.php';
    }

    public function editarUsuario(): void
    {
        $this->proteger();

        $id = (int) ($_GET['id'] ?? 0);
        $usuarioEditar = $this->usuarioModel->obtenerPorId($id);

        if (!$usuarioEditar) {
            $this->flash('danger', 'El administrador seleccionado no existe.');
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        $usuarios = $this->usuarioModel->obtenerTodos();
        require __DIR__ . '/../views/usuarios.php';
    }

    public function guardarUsuario(): void
    {
        $this->proteger();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($usuario === '' || strlen($usuario) < 3) {
            $this->flash('danger', 'El usuario es obligatorio y debe tener mínimo 3 caracteres.');
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        if ($password === '' || strlen($password) < 6) {
            $this->flash('danger', 'La contraseña es obligatoria y debe tener mínimo 6 caracteres.');
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        if ($this->usuarioModel->existeUsuario($usuario)) {
            $this->flash('danger', 'Ya existe un administrador con ese usuario.');
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        $this->usuarioModel->crear($usuario, $password);
        $this->flash('success', 'Administrador creado correctamente.');
        $this->redirigir('index.php?controller=admin&action=dashboard&seccion=administradores');

    }

    public function actualizarUsuario(): void
    {
        $this->proteger();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        $id = (int) ($_POST['id_admin'] ?? 0);
        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($id <= 0 || !$this->usuarioModel->obtenerPorId($id)) {
            $this->flash('danger', 'Administrador inválido.');
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        if ($usuario === '' || strlen($usuario) < 3) {
            $this->flash('danger', 'El usuario es obligatorio y debe tener mínimo 3 caracteres.');
            $this->redirigir('index.php?controller=admin&action=editarUsuario&id=' . $id);
        }

        if ($password !== '' && strlen($password) < 6) {
            $this->flash('danger', 'La nueva contraseña debe tener mínimo 6 caracteres.');
            $this->redirigir('index.php?controller=admin&action=editarUsuario&id=' . $id);
        }

        if ($this->usuarioModel->existeUsuario($usuario, $id)) {
            $this->flash('danger', 'Ya existe otro administrador con ese usuario.');
            $this->redirigir('index.php?controller=admin&action=editarUsuario&id=' . $id);
        }

        $passwordParaGuardar = $password === '' ? null : $password;
        $this->usuarioModel->actualizar($id, $usuario, $passwordParaGuardar);

        $this->flash('success', 'Administrador actualizado correctamente.');

        // Éxito al final:
        $this->redirigir('index.php?controller=admin&action=dashboard&seccion=administradores');
    }

    public function eliminarUsuario(): void
    {
        $this->proteger();

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0 || !$this->usuarioModel->obtenerPorId($id)) {
            $this->flash('danger', 'Administrador inválido.');
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        if ($this->usuarioModel->contarAdministradores() <= 1) {
            $this->flash('danger', 'No se puede eliminar el último administrador del sistema.');
            $this->redirigir('index.php?controller=admin&action=usuarios');
        }

        $this->usuarioModel->eliminar($id);
        // eliminarUsuario() — todas las redirecciones
        $this->redirigir('index.php?controller=admin&action=dashboard&seccion=administradores');
    }
    //Paquetes controll
    public function crearPaquete(): void
    {
        $this->proteger();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        require_once __DIR__ . '/../models/PaqueteModel.php';
        $paqueteModel = new PaqueteModel();

        $nombre      = trim($_POST['nombre']      ?? '');
        $provincia   = trim($_POST['provincia']   ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio      = (float) ($_POST['precio']  ?? 0);
        $dias        = (int)   ($_POST['dias']    ?? 0);
        $transporte  = trim($_POST['transporte']  ?? '');

        if ($nombre === '' || $provincia === '' || $precio <= 0 || $dias <= 0) {
            $this->flash('danger', 'Completa todos los campos obligatorios.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        // Manejo de imagen
        if (empty($_FILES['imagen']['name'])) {
            $this->flash('danger', 'La imagen es obligatoria.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            $this->flash('danger', 'Solo se permiten imágenes JPG, PNG o WEBP.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        $nombreArchivo = uniqid('paq_') . '.' . $extension;
        $destino = __DIR__ . '/../assets/img/' . $nombreArchivo;

        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            $this->flash('danger', 'Error al subir la imagen.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        $paqueteModel->crear($nombre, $provincia, $descripcion, $precio, $dias, $transporte, $nombreArchivo);
        $this->flash('success', 'Paquete creado correctamente.');
        $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
    }

    public function editarPaquete(): void
    {
        $this->proteger();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        require_once __DIR__ . '/../models/PaqueteModel.php';
        $paqueteModel = new PaqueteModel();

        $id          = (int)   ($_POST['id_paquete'] ?? 0);
        $nombre      = trim($_POST['nombre']         ?? '');
        $provincia   = trim($_POST['provincia']      ?? '');
        $descripcion = trim($_POST['descripcion']    ?? '');
        $precio      = (float) ($_POST['precio']     ?? 0);
        $dias        = (int)   ($_POST['dias']       ?? 0);
        $transporte  = trim($_POST['transporte']     ?? '');

        if ($id <= 0 || $nombre === '' || $precio <= 0) {
            $this->flash('danger', 'Datos inválidos.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        // Conservar imagen actual por defecto
        $paqueteActual = $paqueteModel->getById($id);
        $imagen = $paqueteActual['imagen'] ?? '';

        // Si sube imagen nueva
        if (!empty($_FILES['imagen']['name'])) {

            $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                $this->flash('danger', 'Solo se permiten imágenes JPG, PNG o WEBP.');
                $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes&editar=' . $id);
            }

            // Borrar imagen anterior
            $rutaAnterior = __DIR__ . '/../assets/img/' . $imagen;
            if ($imagen !== '' && file_exists($rutaAnterior)) {
                unlink($rutaAnterior);
            }

            $nombreArchivo = uniqid('paq_') . '.' . $extension;
            move_uploaded_file($_FILES['imagen']['tmp_name'], __DIR__ . '/../assets/img/' . $nombreArchivo);
            $imagen = $nombreArchivo;
        }

        $paqueteModel->actualizar($id, $nombre, $provincia, $descripcion, $precio, $dias, $transporte, $imagen);
        $this->flash('success', 'Paquete actualizado correctamente.');
        $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
    }

    public function eliminarPaquete(): void
    {
        $this->proteger();

        require_once __DIR__ . '/../models/PaqueteModel.php';
        $paqueteModel = new PaqueteModel();

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            $this->flash('danger', 'ID inválido.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
        }

        // Borrar imagen del servidor
        $paquete = $paqueteModel->getById($id);
        if ($paquete && !empty($paquete['imagen'])) {
            $ruta = __DIR__ . '/../assets/img/' . $paquete['imagen'];
            if (file_exists($ruta)) {
                unlink($ruta);
            }
        }

        $paqueteModel->eliminar($id);
        $this->flash('success', 'Paquete eliminado correctamente.');
        $this->redirigir('index.php?controller=admin&action=dashboard&seccion=paquetes');
    }
    public function responderContacto(): void
    {
        $this->proteger();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=respuestas');
        }

        require_once __DIR__ . '/../models/ContactoModel.php';
        require_once __DIR__ . '/../models/RespuestaModel.php';
        require_once __DIR__ . '/../assets/servicio/CorreoServicio.php';

        $contactoModel  = new ContactoModel();
        $respuestaModel = new RespuestaModel();
        $correoService  = new CorreoService();

        $idContacto = (int)   ($_POST['id_contacto'] ?? 0);
        $respuesta  = trim($_POST['respuesta'] ?? '');

        if ($idContacto <= 0 || $respuesta === '') {
            $this->flash('danger', 'Datos inválidos.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=respuestas');
        }

        // Obtener datos del contacto para el correo
        $contacto = $contactoModel->obtenerPorId($idContacto);

        if (!$contacto) {
            $this->flash('danger', 'El mensaje no existe.');
            $this->redirigir('index.php?controller=admin&action=dashboard&seccion=respuestas');
        }

        // Guardar en BD
        $respuestaModel->crear($idContacto, $respuesta);
        $contactoModel->marcarRespondido($idContacto);

        // Enviar correo al cliente
        $enviado = $correoService->enviarRespuestaContacto(
            $contacto['email'],
            $contacto['nombre'],
            $contacto['asunto'],
            $respuesta
        );

        if ($enviado) {
            $this->flash('success', 'Respuesta enviada correctamente al cliente por correo.');
        } else {
            $this->flash('warning', 'Respuesta guardada pero el correo no pudo enviarse.');
        }

        $this->redirigir('index.php?controller=admin&action=dashboard&seccion=respuestas');
    }
}