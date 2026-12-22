<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       /* ════════════════════════════════
   VARIABLES
════════════════════════════════ */
:root {
    --turquesa:        #0090A8;
    --turquesa-claro:  #4EC8C0;
    --turquesa-suave:  #A8DEDC;
    --turquesa-bg:     #EBF8F8;
    --palma:           #3D6B35;
    --arena:           #F2EDE4;
    --arena-clara:     #FAF7F2;
    --oceano:          #003D5C;
    --oceano-claro:    #0A5272;
    --blanco:          #FFFFFF;
    --gris:            #6B7280;
    --gris-claro:      #F0F2F5;
    --negro:           #0F1E2A;
    --sidebar-w:       260px;
}

/* ════════════════════════════════
   BASE
════════════════════════════════ */
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    background: var(--gris-claro);
    font-family: 'DM Sans', Arial, sans-serif;
    color: var(--negro);
}

/* ════════════════════════════════
   SIDEBAR
════════════════════════════════ */
.sidebar {
    width: var(--sidebar-w);
    min-height: 100vh;
    background: var(--oceano);
    position: fixed;
    left: 0; top: 0;
    padding: 28px 16px 24px;
    box-shadow: 4px 0 20px rgba(0, 20, 40, 0.18);
    display: flex;
    flex-direction: column;
    z-index: 100;
}

/* Logo / título sidebar */
.sidebar h4 {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 700;
    color: white;
    padding: 0 12px;
    margin-bottom: 32px;
    letter-spacing: -0.3px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar h4::before {
    content: '';
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--turquesa-claro);
    box-shadow: 0 0 8px var(--turquesa-claro);
    flex-shrink: 0;
}

/* Links del menú */
.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    margin-bottom: 4px;
    text-decoration: none;
    color: rgba(210, 240, 242, 0.7);
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.2s, color 0.2s, transform 0.2s;
}

.sidebar a:hover {
    background: rgba(78, 200, 192, 0.12);
    color: white;
    transform: translateX(3px);
}

.sidebar a.activo {
    background: linear-gradient(135deg, rgba(0,144,168,0.35), rgba(78,200,192,0.2));
    color: white;
    font-weight: 600;
    border-left: 3px solid var(--turquesa-claro);
}

.sidebar hr {
    border-color: rgba(255,255,255,0.1);
    margin: 16px 0;
}

.sidebar a.text-danger {
    color: #f87171 !important;
    margin-top: auto;
}

.sidebar a.text-danger:hover {
    background: rgba(248, 113, 113, 0.12);
    color: #fca5a5 !important;
    transform: translateX(3px);
}

/* ════════════════════════════════
   MAIN CONTENT
════════════════════════════════ */
.main {
    margin-left: calc(var(--sidebar-w) + 20px);
    padding: 36px 30px;
    min-height: 100vh;
}

.main h2,
.main h3 {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 40px;
    color: var(--negro);
}

/* ════════════════════════════════
   TARJETAS ESTADÍSTICAS
════════════════════════════════ */
.card-stat {
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0, 61, 92, 0.08);
    background: white;
    transition: transform 0.25s, box-shadow 0.25s;
    overflow: hidden;
    position: relative;
}

.card-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 28px rgba(0, 61, 92, 0.14);
}

.card-stat::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--turquesa), var(--turquesa-claro));
}

.card-stat .card-body h6 {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--gris);
    margin-bottom: 6px;
}

.card-stat .card-body h2 {
    font-family: 'DM Sans', Arial, sans-serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--oceano);
    margin-bottom: 0;
}

/* ════════════════════════════════
   CARDS GENERALES
════════════════════════════════ */
.card {
    border: none !important;
    border-radius: 16px !important;
    box-shadow: 0 4px 16px rgba(0, 61, 92, 0.07) !important;
    overflow: hidden;
}

.card-header {
    background: white !important;
    border-bottom: 1px solid #e8f4f5 !important;
    padding: 16px 20px !important;
    font-size: 14px;
}

.card-header strong {
    color: var(--negro);
    font-size: 14px;
    font-weight: 700;
}

.card-header.bg-warning {
    background: linear-gradient(135deg, #f59e0b, #fbbf24) !important;
    border-bottom: none !important;
}

.card-header.bg-warning strong { color: white; }

.card-header.bg-success {
    background: linear-gradient(135deg, var(--palma), #4ade80) !important;
    border-bottom: none !important;
}

/* ════════════════════════════════
   TABLAS
════════════════════════════════ */
.table {
    font-size: 13.5px;
}

.table thead.table-dark th {
    background: var(--oceano) !important;
    color: rgba(210, 240, 242, 0.9) !important;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border: none;
    padding: 13px 16px;
}

.table thead.table-light th {
    background: var(--turquesa-bg) !important;
    color: var(--oceano) !important;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border: none;
    padding: 12px 16px;
}

.table tbody tr td {
    padding: 12px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f0f5f6;
    color: var(--negro);
}

.table-hover tbody tr:hover {
    background: var(--turquesa-bg) !important;
}

.table-striped tbody tr:nth-of-type(odd) {
    background: var(--arena-clara);
}

/* Fila seleccionada */
tr.table-success {
    background: rgba(78, 200, 192, 0.12) !important;
}

/* ════════════════════════════════
   BADGES
════════════════════════════════ */
.badge.bg-warning {
    background: #f59e0b !important;
    color: white !important;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
}

.badge.bg-success {
    background: var(--turquesa) !important;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
}

/* ════════════════════════════════
   BOTONES
════════════════════════════════ */
.btn-primary {
    background: linear-gradient(135deg, var(--turquesa), var(--turquesa-claro)) !important;
    border: none !important;
    color: white !important;
    font-weight: 600;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0, 144, 168, 0.3);
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(0, 144, 168, 0.42) !important;
}

.btn-outline-primary {
    border: 1.5px solid var(--turquesa) !important;
    color: var(--turquesa) !important;
    font-weight: 600;
    border-radius: 8px;
    background: transparent !important;
}

.btn-outline-primary:hover {
    background: var(--turquesa) !important;
    color: white !important;
}

.btn-outline-secondary {
    border: 1.5px solid #c8e8ec !important;
    color: var(--gris) !important;
    border-radius: 8px;
    background: transparent !important;
}

.btn-outline-secondary:hover {
    background: var(--arena) !important;
    color: var(--oceano) !important;
    border-color: var(--turquesa) !important;
}

.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #fbbf24) !important;
    border: none !important;
    color: white !important;
    font-weight: 600;
    border-radius: 8px;
}

.btn-warning:hover {
    filter: brightness(1.08);
    transform: translateY(-1px);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #f87171) !important;
    border: none !important;
    color: white !important;
    font-weight: 600;
    border-radius: 8px;
}

.btn-success {
    background: linear-gradient(135deg, var(--palma), #4ade80) !important;
    border: none !important;
    color: white !important;
    font-weight: 600;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(61, 107, 53, 0.3);
}

.btn-success:hover {
    filter: brightness(1.08);
    transform: translateY(-1px);
}

/* ════════════════════════════════
   FORMULARIOS
════════════════════════════════ */
.form-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--oceano);
    letter-spacing: 0.03em;
    text-transform: uppercase;
    margin-bottom: 5px;
}

.form-control,
.form-select {
    border: 1.5px solid #c8e8ec !important;
    border-radius: 9px !important;
    background: var(--arena-clara) !important;
    color: var(--negro) !important;
    font-size: 13.5px;
    padding: 9px 13px;
    font-family: 'DM Sans', Arial, sans-serif;
    transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
}

.form-control::placeholder { color: #aab8bf; }

.form-control:focus,
.form-select:focus {
    border-color: var(--turquesa) !important;
    background: white !important;
    box-shadow: 0 0 0 3px rgba(0, 144, 168, 0.12) !important;
    outline: none;
}

.form-text {
    font-size: 11.5px;
    color: var(--gris);
}

/* ════════════════════════════════
   FILTROS (sección reservas)
════════════════════════════════ */
.card .card-body .row.g-3 .form-label {
    font-size: 12px;
}

/* ════════════════════════════════
   ALERTAS
════════════════════════════════ */
.alert {
    border-radius: 12px !important;
    border: none !important;
    font-size: 14px;
    font-weight: 500;
    padding: 14px 18px;
}

.alert-success {
    background: rgba(78, 200, 192, 0.12) !important;
    color: var(--oceano) !important;
    border-left: 4px solid var(--turquesa) !important;
}

.alert-danger {
    background: #fee2e2 !important;
    color: #7f1d1d !important;
    border-left: 4px solid #ef4444 !important;
}

.alert-warning {
    background: rgba(245, 158, 11, 0.1) !important;
    color: #78350f !important;
    border-left: 4px solid #f59e0b !important;
}

/* ════════════════════════════════
   BARRAS DE PROVINCIA (dashboard)
════════════════════════════════ */
.provincia-barra-bg {
    background: #e8f4f5;
    border-radius: 6px;
    height: 6px;
}

/* ════════════════════════════════
   ESTADO VACÍO DE TABLAS
════════════════════════════════ */
.card-body.d-flex.flex-column.align-items-center {
    background: var(--arena-clara);
}

.card-body.d-flex h5 {
    color: var(--oceano);
    font-family: 'Playfair Display', serif;
}
/* ════════════════════════════════
   RESPONSIVE — TABLET (≤ 1024px)
════════════════════════════════ */
@media (max-width: 1024px) {
    :root { --sidebar-w: 220px; }

    .main { padding: 28px 20px; }

    /* Tarjetas stat en 2 columnas */
    .row .col-md-3 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

/* ════════════════════════════════
   RESPONSIVE — MÓVIL (≤ 768px)
════════════════════════════════ */
@media (max-width: 768px) {

    /* Mostrar topbar y ocultar sidebar por defecto */
    .admin-topbar { display: flex; }

    .sidebar {
        transform: translateX(-100%);
        top: 0;
        padding-top: 80px; /* espacio bajo topbar */
        width: 280px;
    }

    /* Sidebar abierto via JS */
    .sidebar.open { transform: translateX(0); }

    /* Main ocupa todo el ancho, con padding top para topbar */
    .main {
        margin-left: 0;
        padding: 80px 16px 24px;
    }

    /* Ocultar el h4 del sidebar en mobile ya que está en topbar */
    .sidebar > h4 { display: none; }

    /* Tarjetas stat apiladas */
    .row .col-md-3 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    /* Gráficas: columna completa */
    .col-lg-8,
    .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    /* Tablas inferiores: columna completa */
    .col-lg-7,
    .col-lg-5,
    .col-lg-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    /* Tablas con scroll horizontal */
    .table-responsive-always {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table {
        min-width: 520px;
        font-size: 13px;
    }

    /* Formularios de filtros apilados */
    .col-md-4,
    .col-md-2 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    /* Cabeceras de card con flex-wrap */
    .card-header.d-flex { flex-wrap: wrap; gap: 8px; }

    /* Títulos más pequeños */
    .main h2 { font-size: 24px; }
    .main h3 { font-size: 22px; }

    /* Botones de acción más compactos */
    .btn-sm { padding: 5px 10px; font-size: 12px; }

    /* Panel de respuestas apilado */
    .col-lg-6 { flex: 0 0 100%; max-width: 100%; }

    /* Formularios de paquetes y admins */
    .col-lg-7,
    .col-lg-5 { flex: 0 0 100%; max-width: 100%; }

    /* Imagen miniatura en tabla */
    .table img { width: 40px; height: 32px; }
}

/* ════════════════════════════════
   RESPONSIVE — MÓVIL PEQUEÑO (≤ 480px)
════════════════════════════════ */
@media (max-width: 480px) {
    .main { padding: 72px 12px 20px; }

    .card-stat .card-body h2 { font-size: 1.6rem; }

    /* Botones de acción en tabla: solo icono */
    .btn-sm .btn-text { display: none; }

    /* Ocultar columnas menos importantes en tablas de reservas */
    .table .col-hide-mobile { display: none; }

    /* Badges más pequeños */
    .badge { font-size: 10px; padding: 4px 8px; }
}
    </style>
</head>

<body>
<!-- ═══════════════════════════════════════
 SIDEBAR
════════════════════════════════════════ -->
<div class="sidebar">
    <h4 class="mb-4">Panamá Turismo</h4>

    <?php
    // ── Helpers ──────────────────────────────
    if (!function_exists('e')) {
        function e(string $valor): string {
            return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
        }
    }

    // ── Flash message ─────────────────────────
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    // ── Sección activa ────────────────────────
    // (aquí ya tienes tu $seccion y $datos del controlador)
    $menu = [
            'inicio'          => ['icon' => '', 'label' => 'Resumen'],
            'reservas'        => ['icon' => '', 'label' => 'Reservas'],
            'paquetes'        => ['icon' => '', 'label' => 'Paquetes'],
            'administradores' => ['icon' => '', 'label' => 'Administradores'],
            'contactos'       => ['icon' => '', 'label' => 'Contactos'],
            'respuestas'      => ['icon' => '', 'label' => 'Respuestas'],
    ];

    foreach ($menu as $key => $item):
        $clase = ($seccion === $key) ? 'activo' : '';
        ?>
        <a href="index.php?controller=admin&action=dashboard&seccion=<?= $key ?>"
           class="<?= $clase ?>">
            <?= $item['icon'] ?> <?= $item['label'] ?>
        </a>
    <?php endforeach; ?>

    <hr>
    <a href="index.php?controller=admin&action=logout" class="text-danger">
         Cerrar sesión
    </a>
</div>

<div class="main">

    <?php switch ($seccion):
            case 'inicio': ?>

            <h3 class="mb-4"> Dashboard</h3>

            <!-- ── TARJETAS ──────────────────────────────── -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card card-stat">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Reservas-Totales</h6>
                                    <h2 class="mb-0"><?= $totalReservas ?></h2>
                                </div>
                                <span style="font-size:2rem;"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stat">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Paquetes</h6>
                                    <h2 class="mb-0"><?= $totalPaquetes ?></h2>
                                </div>
                                <span style="font-size:2rem;"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stat">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Ingresos</h6>
                                    <h2 class="mb-0">$<?= number_format($totalIngresos, 2) ?></h2>
                                </div>
                                <span style="font-size:2rem;"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stat">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Mensajes Pendientes</h6>
                                    <h2 class="mb-0"><?= $datos['mensajesPendientes'] ?></h2>
                                </div>
                                <span style="font-size:2rem;"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── GRÁFICAS ───────────────────────────────── -->
            <div class="row g-4 mb-4">

                <!-- RESERVAS POR MES -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <strong> Reservas por Mes</strong>
                        </div>
                        <div class="card-body">
                            <canvas id="graficaMeses" height="100"></canvas>
                        </div>
                    </div>
                </div>

            <!-- RESERVAS POR PROVINCIA -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <strong> Reservas por Provincia</strong>
                        <small class="text-muted d-block">Distribución geográfica</small>
                    </div>
                    <div class="card-body" style="height: 232px; overflow-y: auto;">
                    <?php
                        $coloresProv = ['#1a9e80','#2ecc71','#3498db','#9b59b6','#e67e22','#e74c3c','#f39c12'];
                        $maxProv = !empty($datos['reservasPorProv'])
                                ? max(array_column($datos['reservasPorProv'], 'total'))
                                : 1;
                        ?>

                        <?php if (empty($datos['reservasPorProv'])): ?>
                            <p class="text-muted text-center">Sin datos</p>
                        <?php else: ?>
                            <?php foreach ($datos['reservasPorProv'] as $i => $prov): ?>
                                <?php $color = $coloresProv[$i % count($coloresProv)]; ?>
                                <?php $porcentaje = ($prov['total'] / $maxProv) * 100; ?>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <!-- Punto de color -->
                                            <span style="width:10px; height:10px; border-radius:50%;
                                                    background:<?= $color ?>; display:inline-block; flex-shrink:0;"></span>
                                            <span style="font-size:.9rem; color:#333;">
                                <?= htmlspecialchars($prov['provincia']) ?>
                            </span>
                                        </div>
                                        <strong style="font-size:.9rem; color:#333;"><?= $prov['total'] ?></strong>
                                    </div>

                                    <!-- Barra -->
                                    <div style="background:#f0f0f0; border-radius:6px; height:6px;">
                                        <div style="width:<?= $porcentaje ?>%;
                                                background:<?= $color ?>;
                                                height:6px;
                                                border-radius:6px;
                                                transition: width .6s ease;">
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            </div>

            <!-- ── TABLAS INFERIORES ──────────────────────── -->
            <div class="row g-4">

                <!-- ÚLTIMAS RESERVAS -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between">
                            <strong> Últimas Reservas</strong>
                            <a href="index.php?controller=admin&action=dashboard&seccion=reservas"
                               class="btn btn-sm btn-outline-primary">Ver todas</a>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Cliente</th>
                                    <th>Paquete</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($datos['ultimasReservas'])): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-3">Sin reservas</td></tr>
                                <?php else: ?>
                                    <?php foreach ($datos['ultimasReservas'] as $ur): ?>
                                        <tr>
                                            <td><?= $ur['id_reserva'] ?></td>
                                            <td><?= e($ur['nombre_cliente']) ?></td>
                                            <td><?= e($ur['paquete']) ?></td>
                                            <td><?= $ur['fecha_reserva'] ?></td>
                                            <td>$<?= number_format($ur['total'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ÚLTIMOS MENSAJES -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between">
                            <strong> Últimos Mensajes</strong>
                            <a href="index.php?controller=admin&action=dashboard&seccion=respuestas"
                               class="btn btn-sm btn-outline-primary">Ver todos</a>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Asunto</th>
                                    <th>Estado</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($datos['ultimosMensajes'])): ?>
                                    <tr><td colspan="3" class="text-center text-muted py-3">Sin mensajes</td></tr>
                                <?php else: ?>
                                    <?php foreach ($datos['ultimosMensajes'] as $um): ?>
                                        <tr>
                                            <td><?= e($um['nombre']) ?></td>
                                            <td><small><?= e(substr($um['asunto'], 0, 30)) ?>...</small></td>
                                            <td>
                                                <?php if ($um['estado'] === 'Pendiente'): ?>
                                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Respondido</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ── CHART.JS ───────────────────────────────── -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                // ── Preparar datos PHP → JS ──────────────────
                <?php
                // Todos los meses del año con 0 por defecto
                $meses = [
                        1=>'Ene', 2=>'Feb', 3=>'Mar', 4=>'Abr',
                        5=>'May', 6=>'Jun', 7=>'Jul', 8=>'Ago',
                        9=>'Sep', 10=>'Oct', 11=>'Nov', 12=>'Dic'
                ];
                $totalesMes = array_fill(1, 12, 0);
                foreach ($datos['reservasPorMes'] as $row) {
                    $totalesMes[(int)$row['mes_num']] = (int)$row['total'];
                }
                $maxMes = max($totalesMes); // mes con más reservas
                ?>

                const labelsMeses  = <?= json_encode(array_values($meses)) ?>;
                const datosMeses   = <?= json_encode(array_values($totalesMes)) ?>;
                const maxValor     = <?= $maxMes ?>;

                // Color: azul normal, verde destacado para el mes más alto
                const coloresMeses = datosMeses.map(v =>
                    v === maxValor && v > 0 ? '#1a9e80' : '#0F3460'
                );

                // ── Gráfica barras por mes ───────────────────
                new Chart(document.getElementById('graficaMeses'), {
                    type: 'bar',
                    data: {
                        labels: labelsMeses,
                        datasets: [{
                            label: 'Reservas',
                            data: datosMeses,
                            backgroundColor: coloresMeses,
                            borderRadius: 8,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: ctx => ` ${ctx.parsed.y} reservas`
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 },
                                grid: { color: '#f0f0f0' }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // ── Gráfica dona por provincia ───────────────
                <?php
                $labelsProvs  = array_column($datos['reservasPorProv'], 'provincia');
                $datosProvs   = array_column($datos['reservasPorProv'], 'total');
                $coloresProvs = ['#081C32','#0F3460','#1a9e80','#e8f7f4','#a8c4e0','#6a8aab','#2c5f8a'];
                ?>

                new Chart(document.getElementById('graficaProvincias'), {
                    type: 'doughnut',
                    data: {
                        labels: <?= json_encode($labelsProvs) ?>,
                        datasets: [{
                            data: <?= json_encode($datosProvs) ?>,
                            backgroundColor: <?= json_encode(array_slice($coloresProvs, 0, count($labelsProvs))) ?>,
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { font: { size: 11 } }
                            }
                        }
                    }
                });
            </script>

            <?php break; ?>

            <?php case 'reservas': ?>

        <h2 class="mb-4"> Reservas</h2>

        <!-- FILTROS -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="index.php" class="row g-3 align-items-end">
                    <input type="hidden" name="controller" value="admin">
                    <input type="hidden" name="action"     value="dashboard">
                    <input type="hidden" name="seccion"    value="reservas">

                    <!-- Buscador por paquete -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold"> Nombre del paquete</label>
                        <input type="text" name="busqueda" class="form-control"
                               placeholder="Ej. Canal de Panamá"
                               value="<?= e($datos['filtros']['busqueda']) ?>">
                    </div>

                    <!-- Filtro provincia -->
                    <div class="col-md-2">
                        <label class="form-label fw-semibold"> Provincia</label>
                        <select name="provincia" class="form-select">
                            <option value="">Todas</option>
                            <?php
                            $provincias = [
                                    'Bocas del Toro','Chiriquí','Coclé','Colón',
                                    'Darién','Herrera','Los Santos','Panamá',
                                    'Panamá Oeste','Veraguas'
                            ];
                            foreach ($provincias as $prov):
                                $sel = ($datos['filtros']['provincia'] === $prov) ? 'selected' : '';
                                ?>
                                <option value="<?= $prov ?>" <?= $sel ?>><?= $prov ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Fecha desde -->
                    <div class="col-md-2">
                        <label class="form-label fw-semibold"> Desde</label>
                        <input type="date" name="fecha_desde" class="form-control"
                               value="<?= e($datos['filtros']['fecha_desde']) ?>">
                    </div>

                    <!-- Fecha hasta -->
                    <div class="col-md-2">
                        <label class="form-label fw-semibold"> Hasta</label>
                        <input type="date" name="fecha_hasta" class="form-control"
                               value="<?= e($datos['filtros']['fecha_hasta']) ?>">
                    </div>

                    <!-- Botones -->
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Buscar
                        </button>
                    </div>

                    <!-- Limpiar filtros (solo si hay alguno activo) -->
                    <?php if ($datos['filtros']['busqueda'] || $datos['filtros']['provincia'] || $datos['filtros']['fecha_desde'] || $datos['filtros']['fecha_hasta']): ?>
                        <div class="col-12">
                            <a href="index.php?controller=admin&action=dashboard&seccion=reservas"
                               class="btn btn-outline-secondary btn-sm">
                                ✕ Limpiar filtros
                            </a>
                            <span class="text-muted small ms-2">
                    <?= count($datos['reservas']) ?> resultado(s) encontrado(s)
                </span>
                        </div>
                    <?php endif; ?>

                </form>
            </div>
        </div>

        <!-- TABLA -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Paquete</th>
                        <th>Provincia</th>
                        <th>Personas</th>
                        <th>Fecha</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($datos['reservas'])): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No se encontraron reservas.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($datos['reservas'] as $r): ?>
                            <tr>
                                <td><?= $r['id_reserva'] ?></td>
                                <td><?= e($r['nombre_cliente']) ?></td>
                                <td><?= e($r['email']) ?></td>
                                <td><?= e($r['telefono']) ?></td>
                                <td><?= e($r['nombre']) ?></td>
                                <td><?= e($r['provincia']) ?></td>
                                <td><?= $r['personas'] ?></td>
                                <td><?= $r['fecha_reserva'] ?></td>
                                <td>$<?= number_format($r['total'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php break;?>
        <?php case 'paquetes': ?>

            <h2 class="mb-4"> Paquetes</h2>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['tipo']) ?>">
                    <?= e($flash['mensaje']) ?>
                </div>
            <?php endif; ?>

            <div class="row g-4">

                <!-- TABLA -->
                <div class="col-lg-7">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <strong>Paquetes registrados</strong>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-dark">
                                    <tr>
                                        <th>Img</th>
                                        <th>Nombre</th>
                                        <th>Provincia</th>
                                        <th>Precio</th>
                                        <th>Días</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (empty($datos['paquetes'])): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                No hay paquetes registrados.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($datos['paquetes'] as $p): ?>
                                            <tr>
                                                <td>
                                                    <img src="assets/img/<?= e($p['imagen']) ?>"
                                                         alt="<?= e($p['nombre']) ?>"
                                                         style="width:50px; height:40px; object-fit:cover; border-radius:6px;">
                                                </td>
                                                <td><?= e($p['nombre']) ?></td>
                                                <td><?= e($p['provincia']) ?></td>
                                                <td>$<?= number_format($p['precio'], 2) ?></td>
                                                <td><?= (int) $p['dias'] ?> </td>
                                                <td class="text-end">
                                                    <a class="btn btn-warning btn-sm"
                                                       href="index.php?controller=admin&action=dashboard&seccion=paquetes&editar=<?= (int) $p['id_paquete'] ?>">
                                                        Editar
                                                    </a>
                                                    <a class="btn btn-danger btn-sm"
                                                       href="index.php?controller=admin&action=eliminarPaquete&id=<?= (int) $p['id_paquete'] ?>"
                                                       onclick="return confirm('¿Eliminar este paquete?');">
                                                        Eliminar
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FORMULARIOS -->
                <div class="col-lg-5">

                    <!-- FORM EDITAR -->
                    <?php if (isset($datos['paqueteEditar']) && $datos['paqueteEditar']): ?>
                        <?php $pe = $datos['paqueteEditar']; ?>
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning">
                                <strong>Editar paquete</strong>
                            </div>
                            <div class="card-body">
                                <!-- enctype obligatorio para subir archivos -->
                                <form action="index.php?controller=admin&action=editarPaquete"
                                      method="POST" enctype="multipart/form-data">

                                    <input type="hidden" name="id_paquete" value="<?= (int) $pe['id_paquete'] ?>">

                                    <div class="mb-2">
                                        <label class="form-label">Nombre</label>
                                        <input type="text" name="nombre" class="form-control"
                                               required value="<?= e($pe['nombre']) ?>">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Provincia</label>
                                        <input type="text" name="provincia" class="form-control"
                                               required value="<?= e($pe['provincia']) ?>">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Descripción</label>
                                        <textarea name="descripcion" class="form-control"
                                                  rows="2"><?= e($pe['descripcion']) ?></textarea>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col">
                                            <label class="form-label">Precio</label>
                                            <input type="number" name="precio" class="form-control"
                                                   step="0.01" required value="<?= $pe['precio'] ?>">
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Días</label>
                                            <input type="number" name="dias" class="form-control"
                                                   required value="<?= (int) $pe['dias'] ?>">
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Transporte</label>
                                        <input type="text" name="transporte" class="form-control"
                                               value="<?= e($pe['transporte']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Imagen actual</label><br>
                                        <img src="assets/img/<?= e($pe['imagen']) ?>"
                                             style="width:80px; height:60px; object-fit:cover; border-radius:6px;">
                                        <label class="form-label mt-2">Cambiar imagen (opcional)</label>
                                        <input type="file" name="imagen" class="form-control" accept="image/*">
                                    </div>

                                    <button type="submit" class="btn btn-warning">Actualizar</button>
                                    <a href="index.php?controller=admin&action=dashboard&seccion=paquetes"
                                       class="btn btn-secondary">Cancelar</a>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- FORM CREAR -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <strong>Crear paquete</strong>
                        </div>
                        <div class="card-body">
                            <form action="index.php?controller=admin&action=crearPaquete"
                                  method="POST" enctype="multipart/form-data">

                                <div class="mb-2">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Provincia</label>
                                    <input type="text" name="provincia" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="row mb-2">
                                    <div class="col">
                                        <label class="form-label">Precio</label>
                                        <input type="number" name="precio" class="form-control"
                                               step="0.01" required>
                                    </div>
                                    <div class="col">
                                        <label class="form-label">Días</label>
                                        <input type="number" name="dias" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Transporte</label>
                                    <input type="text" name="transporte" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Imagen</label>
                                    <input type="file" name="imagen" class="form-control"
                                           accept="image/*" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Crear paquete</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

            <?php break; ?>

        <?php case 'administradores': ?>


            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="mb-0"> Administradores</h2>
                    <p class="text-muted mb-0">Crear, editar y eliminar usuarios administradores.</p>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['tipo']) ?>">
                    <?= e($flash['mensaje']) ?>
                </div>
            <?php endif; ?>

            <div class="row g-4">

                <!-- TABLA DE ADMINS -->
                <div class="col-lg-7">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <strong>Administradores registrados</strong>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (empty($datos['admins'])): ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">
                                                No hay administradores registrados.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($datos['admins'] as $admin): ?>
                                            <tr>
                                                <td><?= (int) $admin['id_admin'] ?></td>
                                                <td><?= e($admin['usuario']) ?></td>
                                                <td class="text-end">
                                                    <a class="btn btn-warning btn-sm"
                                                       href="index.php?controller=admin&action=dashboard&seccion=administradores&editar=<?= (int) $admin['id_admin'] ?>">
                                                        Editar
                                                    </a>
                                                    <a class="btn btn-danger btn-sm"
                                                       href="index.php?controller=admin&action=eliminarUsuario&id=<?= (int) $admin['id_admin'] ?>&seccion=administradores"
                                                       onclick="return confirm('¿Seguro que deseas eliminar este administrador?');">
                                                        Eliminar
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FORMULARIOS -->
                <div class="col-lg-5">

                    <!-- FORM EDITAR (solo aparece si viene ?editar=ID) -->
                    <?php if (isset($datos['usuarioEditar']) && $datos['usuarioEditar']): ?>
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning">
                                <strong>Editar administrador</strong>
                            </div>
                            <div class="card-body">
                                <form action="index.php?controller=admin&action=actualizarUsuario" method="POST">
                                    <input type="hidden" name="id_admin" value="<?= (int) $datos['usuarioEditar']['id_admin'] ?>">
                                    <input type="hidden" name="redirect_seccion" value="administradores">

                                    <div class="mb-3">
                                        <label class="form-label">Usuario</label>
                                        <input type="text" name="usuario" class="form-control"
                                               required minlength="3"
                                               value="<?= e($datos['usuarioEditar']['usuario']) ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nueva contraseña</label>
                                        <input type="password" name="password" class="form-control" minlength="6">
                                        <div class="form-text">Déjala vacía para conservar la actual.</div>
                                    </div>

                                    <button type="submit" class="btn btn-warning">Actualizar</button>
                                    <a href="index.php?controller=admin&action=dashboard&seccion=administradores"
                                       class="btn btn-secondary">Cancelar</a>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- FORM CREAR -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <strong>Crear administrador</strong>
                        </div>
                        <div class="card-body">
                            <form action="index.php?controller=admin&action=guardarUsuario" method="POST">
                                <input type="hidden" name="redirect_seccion" value="administradores">

                                <div class="mb-3">
                                    <label class="form-label">Usuario</label>
                                    <input type="text" name="usuario" class="form-control" required minlength="3">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" name="password" class="form-control" required minlength="6">
                                </div>

                                <button type="submit" class="btn btn-primary">Crear administrador</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

            <?php break; ?>

        <?php case 'contactos': ?>

            <h2 class="mb-4"> Mensajes de Contacto</h2>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($datos['mensajes'])): ?>
                            <tr><td colspan="5" class="text-center text-muted">No hay mensajes</td></tr>
                        <?php else: ?>
                            <?php foreach ($datos['mensajes'] as $m): ?>
                                <tr>
                                    <td><?= $m['id_contacto'] ?></td>
                                    <td><?= htmlspecialchars($m['nombre']) ?></td>
                                    <td><?= htmlspecialchars($m['email']) ?></td>
                                    <td><?= htmlspecialchars(substr($m['mensaje'], 0, 60)) ?>...</td>
                                    <td><?= $m['fecha_envio'] ?></td>
                                    <td><?= $m['estado'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php break; ?>
        <?php case 'respuestas': ?>

            <h2 class="mb-4">Respuestas a Contactos</h2>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show">
                    <?= e($flash['mensaje']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">

                <!-- ── TABLA DE MENSAJES ───────────────────── -->
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <strong>Mensajes recibidos</strong>
                            <span class="badge bg-warning text-dark">
                        <?= count(array_filter($datos['mensajes'], fn($m) => $m['estado'] === 'Pendiente')) ?>
                        pendientes
                    </span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-dark">
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Asunto</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acción</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (empty($datos['mensajes'])): ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                No hay mensajes.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($datos['mensajes'] as $m): ?>
                                            <?php
                                            // Resaltar fila si está seleccionada
                                            $seleccionado = isset($datos['contactoVer']) &&
                                                    $datos['contactoVer']['id_contacto'] == $m['id_contacto'];
                                            ?>
                                            <tr <?= $seleccionado ? 'class="table-success"' : '' ?>>
                                                <td>
                                                    <strong><?= e($m['nombre']) ?></strong><br>
                                                    <small class="text-muted"><?= e($m['email']) ?></small>
                                                </td>
                                                <td>
                                                    <small><?= e(substr($m['asunto'], 0, 35)) ?>...</small><br>
                                                    <small class="text-muted"><?= $m['fecha_envio'] ?></small>
                                                </td>
                                                <td>
                                                    <?php if ($m['estado'] === 'Pendiente'): ?>
                                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success">Respondido</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <a class="btn btn-sm btn-primary"
                                                       href="index.php?controller=admin&action=dashboard&seccion=respuestas&ver=<?= (int) $m['id_contacto'] ?>">
                                                        <i class="ti ti-eye"></i> Ver
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── PANEL DERECHO ──────────────────────── -->
                <div class="col-lg-6">

                    <?php if (isset($datos['contactoVer']) && $datos['contactoVer']): ?>
                        <?php $cv = $datos['contactoVer']; ?>

                        <!-- DETALLE DEL MENSAJE -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <strong>Mensaje de <?= e($cv['nombre']) ?></strong>
                                <?php if ($cv['estado'] === 'Pendiente'): ?>
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Respondido</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted" style="width:90px;">Nombre</td>
                                        <td><strong><?= e($cv['nombre']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Email</td>
                                        <td><?= e($cv['email']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Asunto</td>
                                        <td><?= e($cv['asunto']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Fecha</td>
                                        <td><?= $cv['fecha_envio'] ?></td>
                                    </tr>
                                </table>
                                <hr>
                                <p class="mb-0" style="line-height:1.7; color:#444;">
                                    <?= nl2br(e($cv['mensaje'])) ?>
                                </p>
                            </div>
                        </div>

                        <!-- SI YA FUE RESPONDIDO → mostrar respuesta enviada -->
                        <?php if (isset($datos['respuestaExistente']) && $datos['respuestaExistente']): ?>
                            <div class="card shadow-sm border-success">
                                <div class="card-header bg-success text-white">
                                    <i class="ti ti-circle-check"></i>
                                    <strong> Respuesta enviada</strong>
                                </div>
                                <div class="card-body">
                                    <p style="line-height:1.7; color:#444;">
                                        <?= nl2br(e($datos['respuestaExistente']['respuesta'])) ?>
                                    </p>
                                    <small class="text-muted">
                                        Enviada el <?= $datos['respuestaExistente']['fecha_respuesta'] ?>
                                    </small>
                                </div>
                            </div>

                            <!-- SI ESTÁ PENDIENTE → mostrar formulario -->
                        <?php else: ?>
                            <div class="card shadow-sm">
                                <div class="card-header bg-white">
                                    <strong> Escribir respuesta</strong>
                                    <small class="text-muted d-block">
                                        Se enviará al correo: <strong><?= e($cv['email']) ?></strong>
                                    </small>
                                </div>
                                <div class="card-body">
                                    <form action="index.php?controller=admin&action=responderContacto" method="POST">
                                        <input type="hidden" name="id_contacto" value="<?= (int) $cv['id_contacto'] ?>">

                                        <div class="mb-3">
                                            <label class="form-label">Tu respuesta</label>
                                            <textarea name="respuesta" class="form-control"
                                                      rows="5" required
                                                      placeholder="Escribe aquí la respuesta para <?= e($cv['nombre']) ?>..."></textarea>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-success">
                                                <i class="ti ti-send"></i> Enviar por Gmail
                                            </button>
                                            <a href="index.php?controller=admin&action=dashboard&seccion=respuestas"
                                               class="btn btn-outline-secondary">
                                                Cancelar
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>

                        <!-- ESTADO VACÍO — ningún mensaje seleccionado -->
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5">
                                <div style="font-size:3rem; margin-bottom:16px;"></div>
                                <h5 class="text-muted">Selecciona un mensaje</h5>
                                <p class="text-muted small">
                                    Haz clic en <strong>Ver</strong> en cualquier mensaje<br>
                                    para leerlo y enviar una respuesta.
                                </p>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

            <?php break; ?>


        <?php endswitch; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>