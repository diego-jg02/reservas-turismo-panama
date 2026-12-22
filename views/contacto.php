<?php
// views/contacto.php
// $flash viene del controlador si hay mensaje de éxito/error
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto — Panamá Turismo</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        .contacto-hero {
    background: linear-gradient(135deg, #001e30 0%, var(--oceano) 55%, #0a5c4a 100%);
    color: white;
    text-align: center;
    padding: 90px 20px 70px;
    position: relative;
    overflow: hidden;
}
 
.contacto-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle at 70% 40%, rgba(78, 200, 192, 0.25) 0%, transparent 55%),
        radial-gradient(circle at 20% 70%, rgba(0, 61, 92, 0.4) 0%, transparent 50%);
    pointer-events: none;
}
 
.contacto-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 900;
    margin-bottom: 14px;
    position: relative;
    z-index: 1;
    letter-spacing: -0.5px;
}
 
.contacto-hero p {
    font-size: 1.1rem;
    opacity: 0.82;
    max-width: 550px;
    margin: 0 auto;
    line-height: 1.65;
    font-weight: 300;
    position: relative;
    z-index: 1;
}
 
/* ════════════════════════════════
   LAYOUT DOS COLUMNAS
════════════════════════════════ */
.contacto-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    max-width: 1100px;
    margin: 60px auto;
    padding: 0 20px;
}
 
/* ════════════════════════════════
   TARJETA FORMULARIO
════════════════════════════════ */
.contacto-card {
    background: white;
    border-radius: 18px;
    padding: 38px;
    box-shadow: 0 6px 24px rgba(0, 61, 92, 0.09);
    border-top: 4px solid var(--turquesa);
}
 
.contacto-card h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 24px;
    color: var(--negro);
}
 
.form-grupo {
    margin-bottom: 18px;
}
 
.form-grupo label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--oceano);
    letter-spacing: 0.02em;
    text-transform: uppercase;
}
 
.form-grupo input,
.form-grupo textarea,
.form-grupo select {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid #c8e8ec;
    border-radius: 10px;
    font-size: 0.95rem;
    font-family: 'DM Sans', Arial, sans-serif;
    background: var(--arena-clara);
    color: var(--negro);
    transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
    box-sizing: border-box;
    outline: none;
}
 
.form-grupo input::placeholder,
.form-grupo textarea::placeholder {
    color: #aab8bf;
}
 
.form-grupo input:focus,
.form-grupo textarea:focus,
.form-grupo select:focus {
    border-color: var(--turquesa);
    background: white;
    box-shadow: 0 0 0 3px rgba(0, 144, 168, 0.12);
}
 
.form-grupo textarea {
    resize: vertical;
    min-height: 130px;
}
 
.btn-enviar {
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, var(--turquesa), var(--turquesa-claro));
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 700;
    font-family: 'DM Sans', Arial, sans-serif;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(0, 144, 168, 0.3);
    transition: transform 0.25s, box-shadow 0.25s;
}
 
.btn-enviar:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 144, 168, 0.45);
}
 
/* ════════════════════════════════
   INFO LATERAL
════════════════════════════════ */
.info-bloque {
    display: flex;
    gap: 14px;
    margin-bottom: 28px;
}
 
.info-icono {
    width: 48px;
    height: 48px;
    background: rgba(78, 200, 192, 0.12);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.3rem;
    color: var(--turquesa);
    border: 1px solid rgba(78, 200, 192, 0.25);
    transition: background 0.25s, transform 0.25s;
}
 
.info-bloque:hover .info-icono {
    background: var(--turquesa);
    color: white;
    transform: scale(1.08);
}
 
.info-texto h4 {
    margin: 0 0 4px;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--negro);
}
 
.info-texto p {
    margin: 0;
    font-size: 0.875rem;
    color: var(--gris);
    line-height: 1.5;
}
 
/* ════════════════════════════════
   FAQ
════════════════════════════════ */
.faq-seccion {
    max-width: 1100px;
    margin: 0 auto 70px;
    padding: 0 20px;
}
 
.faq-seccion h2 {
    text-align: center;
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 3vw, 2rem);
    font-weight: 700;
    color: var(--negro);
    margin-bottom: 10px;
}
 
.faq-seccion .section-eyebrow {
    text-align: center;
    margin-bottom: 30px;
}
 
.faq-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
 
.faq-item {
    background: white;
    border-radius: 14px;
    padding: 22px 24px;
    box-shadow: 0 4px 14px rgba(0, 61, 92, 0.07);
    cursor: pointer;
    border: 1.5px solid #daeef0;
    transition: border-color 0.25s, box-shadow 0.25s, transform 0.25s;
}
 
.faq-item:hover {
    border-color: var(--turquesa-claro);
    box-shadow: 0 8px 24px rgba(0, 61, 92, 0.12);
    transform: translateY(-2px);
}
 
.faq-item.abierto {
    border-color: var(--turquesa);
    box-shadow: 0 8px 28px rgba(0, 144, 168, 0.14);
}
 
.faq-pregunta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    color: var(--negro);
    font-size: 0.95rem;
    gap: 12px;
}
 
.faq-respuesta {
    margin-top: 12px;
    font-size: 0.875rem;
    color: var(--gris);
    line-height: 1.65;
    display: none;
    padding-top: 10px;
    border-top: 1px solid #daeef0;
}
 
.faq-item.abierto .faq-respuesta { display: block; }
.faq-item.abierto .faq-icono { transform: rotate(45deg); }
 
.faq-icono {
    transition: transform 0.25s;
    font-size: 1.2rem;
    color: var(--turquesa);
    flex-shrink: 0;
}
 
/* ════════════════════════════════
   ALERTAS FLASH
════════════════════════════════ */
.alerta {
    max-width: 1100px;
    margin: 24px auto 0;
    padding: 0 20px;
}
 
.alerta-exito {
    background: rgba(78, 200, 192, 0.1);
    border-left: 4px solid var(--turquesa);
    padding: 14px 18px;
    border-radius: 10px;
    color: var(--oceano);
    font-weight: 500;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
 
.alerta-error {
    background: #fee2e2;
    border-left: 4px solid #dc2626;
    padding: 14px 18px;
    border-radius: 10px;
    color: #7f1d1d;
    font-weight: 500;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
 
/* ════════════════════════════════
   RESPONSIVE
════════════════════════════════ */
@media (max-width: 768px) {
    .contacto-grid  { grid-template-columns: 1fr; }
    .faq-grid       { grid-template-columns: 1fr; }
    .contacto-card  { padding: 26px 20px; }
    .contacto-hero  { padding: 70px 20px 50px; }
}
    </style>
</head>
<body>

<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- ── HÉROE ─────────────────────────────────────────── -->
<section class="contacto-hero">
    <h1><i class="ti ti-message-circle"></i> Contáctanos</h1>
    <p>¿Tienes dudas sobre nuestros paquetes o quieres planificar tu viaje ideal? Escríbenos y te respondemos en menos de 24 horas.</p>
</section>

<!-- ── FLASH ─────────────────────────────────────────── -->
<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<?php if ($flash): ?>
    <div class="alerta">
        <div class="alerta-<?= $flash['tipo'] === 'success' ? 'exito' : 'error' ?>">
            <i class="ti ti-<?= $flash['tipo'] === 'success' ? 'circle-check' : 'alert-circle' ?>"></i>
            <?= htmlspecialchars($flash['mensaje']) ?>
        </div>
    </div>
<?php endif; ?>

<!-- ── GRID: FORMULARIO + INFO ───────────────────────── -->
<div class="contacto-grid">

    <!-- FORMULARIO -->
    <div class="contacto-card">
        <h2><i class="ti ti-send"></i> Envíanos un mensaje</h2>

        <form action="index.php?ruta=contacto&accion=guardar" method="POST">

            <div class="form-grupo">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre"
                       placeholder="Ej. Juan Pérez" required maxlength="100">
            </div>

            <div class="form-grupo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email"
                       placeholder="tucorreo@email.com" required maxlength="100">
            </div>

            <div class="form-grupo">
                <label for="asunto">Asunto</label>
                <input type="text" id="asunto" name="asunto"
                       placeholder="Ej. Consulta sobre paquete al Canal" required maxlength="150">
            </div>

            <div class="form-grupo">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje"
                          placeholder="Escribe tu consulta aquí..." required></textarea>
            </div>

            <button type="submit" class="btn-enviar">
                <i class="ti ti-send"></i> Enviar mensaje
            </button>

        </form>
    </div>

    <!-- INFO DE CONTACTO -->
    <div>
        <div class="contacto-card" style="margin-bottom: 24px;">
            <h2><i class="ti ti-info-circle"></i> Información de contacto</h2>

            <div class="info-bloque">
                <div class="info-icono"><i class="ti ti-map-pin"></i></div>
                <div class="info-texto">
                    <h4>Dirección</h4>
                    <p>Ciudad de Panamá, Panamá<br>Calle 50, Torre Global Bank</p>
                </div>
            </div>

            <div class="info-bloque">
                <div class="info-icono"><i class="ti ti-phone"></i></div>
                <div class="info-texto">
                    <h4>Teléfono</h4>
                    <p>+507 123-4567<br>Lunes a Viernes · 8am – 6pm</p>
                </div>
            </div>

            <div class="info-bloque">
                <div class="info-icono"><i class="ti ti-mail"></i></div>
                <div class="info-texto">
                    <h4>Email</h4>
                    <p>info@panamasturismo.com</p>
                </div>
            </div>

            <div class="info-bloque">
                <div class="info-icono"><i class="ti ti-brand-whatsapp"></i></div>
                <div class="info-texto">
                    <h4>WhatsApp</h4>
                    <p>+507 6123-4567</p>
                </div>
            </div>
        </div>

        <!-- HORARIO -->
        <div class="contacto-card">
            <h2><i class="ti ti-clock"></i> Horario de atención</h2>
            <table style="width:100%; font-size:.9rem; color:#555;">
                <tr><td>Lunes – Viernes</td><td style="text-align:right; font-weight:600;">8:00am – 6:00pm</td></tr>
                <tr><td style="padding-top:8px;">Sábado</td><td style="text-align:right; font-weight:600; padding-top:8px;">9:00am – 1:00pm</td></tr>
                <tr><td style="padding-top:8px;">Domingo</td><td style="text-align:right; color:#dc2626; padding-top:8px;">Cerrado</td></tr>
            </table>
        </div>
    </div>

</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>

<script>
    function toggleFaq(el) {
        el.classList.toggle('abierto');
    }
</script>
<script src="assets/js/animacion.js" defer></script>

</body>
</html>