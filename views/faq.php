<?php
// views/faq.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas Frecuentes — Panamá Turismo</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
/* ════════════════════════════════
   HERO FAQ
════════════════════════════════ */
    .faq-hero {
    background: linear-gradient(135deg, #001e30 0%, var(--oceano) 55%, #0a5c4a 100%);
    color: white;
    text-align: center;
    padding: 90px 20px 70px;
    position: relative;
    overflow: hidden;
}
 
.faq-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle at 70% 40%, rgba(78, 200, 192, 0.25) 0%, transparent 55%),
        radial-gradient(circle at 20% 70%, rgba(0, 61, 92, 0.4) 0%, transparent 50%);
    pointer-events: none;
}
 
.faq-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 900;
    margin-bottom: 14px;
    position: relative;
    z-index: 1;
    letter-spacing: -0.5px;
}
 
.faq-hero p {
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
   CATEGORÍAS
════════════════════════════════ */
.faq-categorias {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    max-width: 900px;
    margin: 44px auto 0;
    padding: 0 20px;
}
 
.faq-cat-btn {
    padding: 9px 22px;
    border: 2px solid var(--turquesa);
    border-radius: 50px;
    background: white;
    color: var(--turquesa);
    font-weight: 600;
    font-size: 0.88rem;
    font-family: 'DM Sans', Arial, sans-serif;
    cursor: pointer;
    transition: all 0.25s;
}
 
.faq-cat-btn:hover,
.faq-cat-btn.activo {
    background: var(--turquesa);
    color: white;
    box-shadow: 0 4px 14px rgba(0, 144, 168, 0.3);
    transform: translateY(-1px);
}
 
/* ════════════════════════════════
   LISTA FAQ
════════════════════════════════ */
.faq-seccion {
    max-width: 900px;
    margin: 44px auto 70px;
    padding: 0 20px;
}
 
.faq-grupo { display: none; }
.faq-grupo.visible { display: block; }
 
.faq-grupo h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--negro);
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 2px solid #daeef0;
}
 
.faq-item {
    background: white;
    border-radius: 14px;
    padding: 20px 24px;
    margin-bottom: 14px;
    box-shadow: 0 4px 14px rgba(0, 61, 92, 0.07);
    border: 1.5px solid #daeef0;
    cursor: pointer;
    transition: box-shadow 0.25s, border-color 0.25s, transform 0.25s;
}
 
.faq-item:hover {
    box-shadow: 0 8px 24px rgba(0, 61, 92, 0.12);
    border-color: var(--turquesa-claro);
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
    gap: 16px;
}
 
.faq-respuesta {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #daeef0;
    font-size: 0.9rem;
    color: var(--gris);
    line-height: 1.7;
    display: none;
}
 
.faq-item.abierto .faq-respuesta { display: block; }
.faq-item.abierto .faq-icono { transform: rotate(45deg); }
 
.faq-icono {
    transition: transform 0.25s;
    font-size: 1.4rem;
    color: var(--turquesa);
    flex-shrink: 0;
}
 
/* ════════════════════════════════
   CTA CONTACTO
════════════════════════════════ */
.faq-cta {
    background: linear-gradient(135deg, rgba(78, 200, 192, 0.1), rgba(0, 144, 168, 0.08));
    border: 1px solid rgba(78, 200, 192, 0.3);
    border-radius: 18px;
    padding: 44px 36px;
    text-align: center;
    max-width: 900px;
    margin: 0 auto 70px;
}
 
.faq-cta h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--negro);
    margin-bottom: 10px;
}
 
.faq-cta p {
    color: var(--gris);
    margin-bottom: 24px;
    font-size: 0.95rem;
    line-height: 1.6;
}
 
.faq-cta a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 36px;
    background: linear-gradient(135deg, var(--turquesa), var(--turquesa-claro));
    color: white;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.95rem;
    box-shadow: 0 6px 20px rgba(0, 144, 168, 0.35);
    transition: transform 0.25s, box-shadow 0.25s;
}
 
.faq-cta a:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(0, 144, 168, 0.48);
}
 
/* ════════════════════════════════
   RESPONSIVE
════════════════════════════════ */
@media (max-width: 768px) {
    .faq-hero    { padding: 70px 20px 50px; }
    .faq-seccion { margin: 32px auto 50px; }
    .faq-cta     { padding: 30px 22px; margin: 0 20px 50px; }
}
    </style>
</head>
<body>

<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- ── HÉROE ─────────────────────────────────────────── -->
<section class="faq-hero">
    <h1><i class="ti ti-help-circle"></i> Preguntas Frecuentes</h1>
    <p>Encuentra respuestas rápidas a las dudas más comunes sobre nuestros paquetes y servicios.</p>
</section>

<!-- ── CATEGORÍAS ────────────────────────────────────── -->
<div class="faq-categorias">
    <button class="faq-cat-btn activo" onclick="mostrarCategoria('reservas', this)">
        <i class="ti ti-calendar"></i> Reservas
    </button>
    <button class="faq-cat-btn" onclick="mostrarCategoria('paquetes', this)">
        <i class="ti ti-package"></i> Paquetes
    </button>
    <button class="faq-cat-btn" onclick="mostrarCategoria('pagos', this)">
        <i class="ti ti-credit-card"></i> Pagos
    </button>
    <button class="faq-cat-btn" onclick="mostrarCategoria('viaje', this)">
        <i class="ti ti-plane"></i> Durante el viaje
    </button>
</div>

<!-- ── PREGUNTAS ──────────────────────────────────────── -->
<section class="faq-seccion">

    <!-- RESERVAS -->
    <div class="faq-grupo visible" id="faq-reservas">
        <h3><i class="ti ti-calendar"></i> Reservas</h3>

        <?php
        $faqReservas = [
            [
                'p' => '¿Con cuánta anticipación debo reservar?',
                'r' => 'Recomendamos reservar con al menos 7 días de anticipación para garantizar disponibilidad, especialmente en temporada alta (diciembre–enero y julio–agosto).'
            ],
            [
                'p' => '¿Puedo modificar mi reserva después de confirmarla?',
                'r' => 'Sí, puedes modificar fecha o número de personas hasta 48 horas antes del viaje sin costo adicional. Cambios de paquete están sujetos a disponibilidad.'
            ],
            [
                'p' => '¿Cuál es la política de cancelación?',
                'r' => 'Cancelaciones con más de 72 horas de anticipación reciben reembolso completo. Cancelaciones con menos de 72 horas tienen un cargo del 30% del total.'
            ],
            [
                'p' => '¿Cómo recibo la confirmación de mi reserva?',
                'r' => 'Una vez procesado el pago recibirás un correo de confirmación con los detalles completos del itinerario en un plazo máximo de 2 horas.'
            ],
        ];
        foreach ($faqReservas as $f): ?>
            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-pregunta">
                    <span><?= htmlspecialchars($f['p']) ?></span>
                    <span class="faq-icono">+</span>
                </div>
                <div class="faq-respuesta"><?= htmlspecialchars($f['r']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- PAQUETES -->
    <div class="faq-grupo" id="faq-paquetes">
        <h3><i class="ti ti-package"></i> Paquetes</h3>

        <?php
        $faqPaquetes = [
            [
                'p' => '¿Qué incluyen los paquetes turísticos?',
                'r' => 'Nuestros paquetes incluyen transporte, alojamiento, guía bilingüe y las actividades descritas en cada paquete. Algunos incluyen alimentación — revisa los detalles de cada uno.'
            ],
            [
                'p' => '¿Puedo personalizar un paquete según mis preferencias?',
                'r' => 'Sí. Contáctanos indicando tus fechas, número de personas y preferencias y te diseñamos un itinerario a medida sin costo adicional por la consulta.'
            ],
            [
                'p' => '¿Aceptan grupos o viajes corporativos?',
                'r' => 'Sí, ofrecemos tarifas especiales para grupos de 10 o más personas y paquetes corporativos para incentivos y team building. Contáctanos para una cotización.'
            ],
            [
                'p' => '¿Los paquetes incluyen seguro de viaje?',
                'r' => 'Actualmente no incluimos seguro de viaje, pero podemos recomendarte opciones. Te sugerimos contratar uno antes de tu viaje para mayor tranquilidad.'
            ],
        ];
        foreach ($faqPaquetes as $f): ?>
            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-pregunta">
                    <span><?= htmlspecialchars($f['p']) ?></span>
                    <span class="faq-icono">+</span>
                </div>
                <div class="faq-respuesta"><?= htmlspecialchars($f['r']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- PAGOS -->
    <div class="faq-grupo" id="faq-pagos">
        <h3><i class="ti ti-credit-card"></i> Pagos</h3>

        <?php
        $faqPagos = [
            [
                'p' => '¿Qué métodos de pago aceptan?',
                'r' => 'Aceptamos tarjetas de crédito y débito Visa, Mastercard y American Express, así como transferencias bancarias y pagos en efectivo en nuestras oficinas.'
            ],
            [
                'p' => '¿Puedo pagar en cuotas?',
                'r' => 'Sí, para paquetes mayores a $500 ofrecemos la opción de pagar el 50% al confirmar y el resto 48 horas antes del viaje.'
            ],
            [
                'p' => '¿Es seguro pagar en línea?',
                'r' => 'Totalmente. Nuestro sistema de pagos usa encriptación SSL y no almacenamos datos de tarjetas en nuestros servidores.'
            ],
        ];
        foreach ($faqPagos as $f): ?>
            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-pregunta">
                    <span><?= htmlspecialchars($f['p']) ?></span>
                    <span class="faq-icono">+</span>
                </div>
                <div class="faq-respuesta"><?= htmlspecialchars($f['r']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- DURANTE EL VIAJE -->
    <div class="faq-grupo" id="faq-viaje">
        <h3><i class="ti ti-plane"></i> Durante el viaje</h3>

        <?php
        $faqViaje = [
            [
                'p' => '¿Qué debo llevar en mis paquetes de aventura?',
                'r' => 'Ropa cómoda, protector solar, repelente de insectos, zapatos cerrados para senderismo y una botella de agua reutilizable. Cada paquete incluye una lista detallada.'
            ],
            [
                'p' => '¿Los guías hablan inglés?',
                'r' => 'Sí, todos nuestros guías son bilingües (español e inglés). Para otros idiomas consulta disponibilidad con anticipación.'
            ],
            [
                'p' => '¿Qué pasa si llueve durante el tour?',
                'r' => 'Panamá tiene clima tropical. La mayoría de nuestros tours operan con lluvia ligera. En caso de condiciones extremas reprogramamos sin costo adicional.'
            ],
            [
                'p' => '¿Hay restricciones de edad en los paquetes?',
                'r' => 'Depende del paquete. Los tours de aventura extrema requieren mínimo 12 años. Los paquetes familiares están diseñados para todas las edades.'
            ],
        ];
        foreach ($faqViaje as $f): ?>
            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-pregunta">
                    <span><?= htmlspecialchars($f['p']) ?></span>
                    <span class="faq-icono">+</span>
                </div>
                <div class="faq-respuesta"><?= htmlspecialchars($f['r']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

</section>

<!-- ── CTA ───────────────────────────────────────────── -->
<div class="faq-cta" style="padding: 0 20px; box-sizing: border-box;">
    <div class="faq-cta">
        <h3>¿No encontraste tu respuesta?</h3>
        <p>Nuestro equipo está disponible para ayudarte con cualquier consulta personalizada.</p>
        <a href="index.php?ruta=contacto">
            <i class="ti ti-message-circle"></i> Contáctanos
        </a>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>

<script>
    function toggleFaq(el) {
        el.classList.toggle('abierto');
    }

    function mostrarCategoria(categoria, btn) {
        // Ocultar todos los grupos
        document.querySelectorAll('.faq-grupo').forEach(g => g.classList.remove('visible'));
        // Desactivar todos los botones
        document.querySelectorAll('.faq-cat-btn').forEach(b => b.classList.remove('activo'));
        // Mostrar el seleccionado
        document.getElementById('faq-' + categoria).classList.add('visible');
        btn.classList.add('activo');
    }
</script>
<script src="assets/js/animacion.js" defer></script>

</body>
</html>