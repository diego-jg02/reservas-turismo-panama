<?php
// views/inicio.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panamá Turismo – Desde el corazón del mundo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/inicio.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>

<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- ══════════════ HERO ══════════════ -->
<section id="inicio" class="hero-section">
    <div class="hero-bg"></div>
    <div class="hero-img-wrap">
        <img src="https://www.civitatis.com/blog/wp-content/uploads/2025/08/que-ver-panama.jpg"
             alt="Panamá paisaje">
    </div>
    <div class="hero-content">
        <p class="hero-eyebrow">✦ Agencia de viajes panameña</p>
        <h1 class="hero-title">PANAMÁ</h1>
        <p class="hero-subtitle">Desde el corazón del mundo</p>
        <div class="hero-btns">
            <a href="index.php?ruta=paquetes" class="btn-primary">🌴 Ver Paquetes</a>
            <a href="index.php?ruta=contacto" class="btn-outline">Contáctanos</a>
        </div>
        <div class="hero-tags">
            <span class="hero-tag active">Destacados</span>
            <span class="hero-tag">Nuevos</span>
            <span class="hero-tag">Más Vendidos</span>
        </div>
    </div>
</section>

<!-- ══════════════ DESTINOS DESTACADOS ══════════════ -->
<section id="destinos">
    <div class="section-header">
        <div>
            <p class="section-eyebrow">Destinos Destacados</p>
            <h2 class="section-title">Lugares que no se explican,<br>se viven</h2>
            <p class="section-sub">Descubre nuestra selección exclusiva</p>
        </div>
        <a href="index.php?ruta=paquetes" class="btn-ver-todos">Ver todos los destinos</a>
    </div>
    <div class="destinos-grid">
        <a href="index.php?ruta=paquetes" class="destino-card">
            <div class="destino-img">
                <img src="https://puertoviejo.com/wp-content/uploads/Bocas-del-Toro-Panama.jpg"
                     alt="Bocas del Toro">
                <span class="destino-badge nuevo">Nuevo</span>
            </div>
            <div class="destino-info">
                <h3>Bocas del Toro</h3>
                <p class="destino-precio">Desde $299 <span>/ persona</span></p>
            </div>
        </a>
        <a href="index.php?ruta=paquetes" class="destino-card">
            <div class="destino-img">
                <img src="https://image-tc.galaxy.tf/wijpeg-9ytjb87kukrpw7n3dhgx3b8v2/casco-antiguo-panama-2_standard.jpg?crop=92%2C0%2C1417%2C1063"
                     alt="Casco Antiguo">
                <span class="destino-badge vendido">Más Vendido</span>
            </div>
            <div class="destino-info">
                <h3>Casco Antiguo</h3>
                <p class="destino-precio">Desde $199 <span>/ persona</span></p>
            </div>
        </a>
        <a href="index.php?ruta=paquetes" class="destino-card">
            <div class="destino-img">
                <img src="https://www.nadaincluido.com/wp-content/uploads/1d-Portobelo-Fuerte-de-San-Jeronimo-muralla-S1.jpg"
                     alt="Portobelo">
                <span class="destino-badge popular">Popular</span>
            </div>
            <div class="destino-info">
                <h3>Portobelo</h3>
                <p class="destino-precio">Desde $149 <span>/ persona</span></p>
            </div>
        </a>
    </div>
</section>

<!-- ══════════════ PAQUETES ══════════════ -->
<section id="paquetes">
    <div class="section-header">
        <div>
            <p class="section-eyebrow">Paquetes / Ofertas</p>
            <h2 class="section-title">Nuestros Paquetes</h2>
            <p class="section-sub">Compara planes y precios</p>
        </div>
        <a href="index.php?ruta=paquetes" class="btn-ver-todos">Ver todos</a>
    </div>
    <div class="paquetes-grid">
        <div class="paquete-card">
            <div class="paquete-foto">
                <img src="https://www.thepanamatoursite.com/es/all_tours/images/tours/Recorrido-Turistico-en-Autobus-por-la-Ciudad-de-Panama/slide5.jpg"
                     alt="Básico">
            </div>
            <div class="paquete-body">
                <p class="paquete-tipo">Plan Básico</p>
                <h3 class="paquete-nombre">Hospedaje + Traslados</h3>
                <p class="paquete-desc">Incluye hospedaje en hotel seleccionado y traslados desde/hacia el aeropuerto.</p>
                <p class="paquete-precio">$499</p>
                <p class="paquete-precio-sub">por persona · 3 días</p>
                <a href="index.php?ruta=paquetes" class="btn-paquete">Explorar</a>
            </div>
        </div>
        <div class="paquete-card destacado">
            <span class="paquete-label">⭐ Estándar</span>
            <div class="paquete-foto">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3sEO95wTH28rX8zLzdyVo62S5CFZRJyz_mJer94ISF94LsGJXGVYPNWE&s=10"
                     alt="Estándar">
            </div>
            <div class="paquete-body">
                <p class="paquete-tipo">Plan Estándar</p>
                <h3 class="paquete-nombre">+ Guía + Tours</h3>
                <p class="paquete-desc">Además del hospedaje y traslados, incluye guía local y tours a los principales atractivos.</p>
                <p class="paquete-precio">$799</p>
                <p class="paquete-precio-sub">por persona · 5 días</p>
                <a href="index.php?ruta=paquetes" class="btn-paquete">Explorar</a>
            </div>
        </div>
        <div class="paquete-card">
            <div class="paquete-foto">
                <img src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/441423264.jpg?k=c82b1f923253bb31224cb18ad0f64b8a3930907fb207380d594bfdd4c2533eba&o="
                     alt="Premium">
            </div>
            <div class="paquete-body">
                <p class="paquete-tipo">Plan Premium</p>
                <h3 class="paquete-nombre">Todo Incluido</h3>
                <p class="paquete-desc">La experiencia completa: hospedaje 5 estrellas, gastronomía, tours exclusivos y más.</p>
                <p class="paquete-precio">$1,299</p>
                <p class="paquete-precio-sub">por persona · 7 días</p>
                <a href="index.php?ruta=paquetes" class="btn-paquete">Explorar</a>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ BLOG ══════════════ -->
<section id="blog">
    <div class="section-header">
        <div>
            <p class="section-eyebrow">Noticias / Blog</p>
            <h2 class="section-title">Lo Último de Panamá</h2>
            <p class="section-sub">Mantente al tanto de nuestros artículos</p>
        </div>
        <a href="#" class="btn-ver-todos">Leer más</a>
    </div>
    <div class="blog-grid">
        <a href="#" class="blog-card">
            <div class="blog-img">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRy_khf6FB01sRZmI7ugkpDGhtdtd46tf5lK-noJF36SLwjtnL49hO6fSUn&s=10"
                     alt="Turismo Panamá">
            </div>
            <div class="blog-body">
                <p class="blog-fecha">Ene • 2026</p>
                <h3 class="blog-titulo">El futuro del turismo en Panamá</h3>
                <p class="blog-extracto">Explora lo que depara el turismo sostenible para nuestro país en los próximos años...</p>
            </div>
        </a>
        <a href="#" class="blog-card">
            <div class="blog-img">
                <img src="https://res.cloudinary.com/simpleview/image/upload/v1718047617/clients/panama-update/tastes_of_panama_92768b26-f6af-4f9f-810e-428b34b537a2.jpg"
                     alt="Gastronomía Panameña">
            </div>
            <div class="blog-body">
                <p class="blog-fecha">May • 2026</p>
                <h3 class="blog-titulo">La gastronomía panameña</h3>
                <p class="blog-extracto">Restaurantes y festivales culinarios destacan sabores tradicionales como el sancocho, ceviche y arroz con coco, atrayendo a visitantes de todo el mundo...
            </p>
            </div>
        </a>
        <a href="#" class="blog-card">
            <div class="blog-img">
                <img src="https://i0.wp.com/venaoguide.com/wp-content/uploads/2023/01/Venao-Guide-Casey-Experience-1014x1024.jpg?resize=1014%2C1024&ssl=1"
                     alt="Playas de Panamá">
            </div>
            <div class="blog-body">
                <p class="blog-fecha">Feb • 2026</p>
                <h3 class="blog-titulo">Las playas escondidas de Panamá se convierten en tendencia turística</h3>
                <p class="blog-extracto">Destinos menos conocidos como Isla Iguana y Playa Venao están ganando popularidad por su belleza natural y tranquilidad...</p>
            </div>
        </a>
        <a href="#" class="blog-card">
            <div class="blog-img">
                <img src="https://media.telemetro.com/p/dbe01a050feeaef6c3a971bcdb78dba1/adjuntos/311/imagenes/018/703/0018703874/855x0/smart/canal-de-panama-telemetrojpg.jpg"
                     alt="El Canal de Panamá">
            </div>
            <div class="blog-body">
                <p class="blog-fecha">Mar • 2026</p>
                <h3 class="blog-titulo">El Canal de Panamá sigue siendo el principal atractivo histórico del país</h3>
                <p class="blog-extracto">Miles de turistas visitan cada año las esclusas para conocer de cerca una de las obras de ingeniería más importantes del mundo...
            </p>
            </div>
        </a>
    </div>
</section>

<!-- ══════════════ TESTIMONIOS ══════════════ -->
<section id="testimonios">
    <div class="section-header">
        <div>
            <p class="section-eyebrow">Testimonios</p>
            <h2 class="section-title">Lo que dicen nuestros viajeros</h2>
            <p class="section-sub">¡Que ellos mismos te lo cuenten!</p>
        </div>
    </div>
    <div class="testi-grid">
        <div class="testi-card">
            <span class="testi-quote">"</span>
            <p class="testi-stars">★★★★★</p>
            <p class="testi-texto">Me encantó el nuevo paquete a Bocas, ¡increíble! La organización fue perfecta y el guía era muy conocedor del lugar.</p>
            <div class="testi-autor">
                <div class="testi-avatar">A</div>
                <div>
                    <p class="testi-nombre">Alice M.</p>
                    <p class="testi-pais">🇵🇦 Panamá</p>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <span class="testi-quote">"</span>
            <p class="testi-stars">★★★★★</p>
            <p class="testi-texto">La mejor compra que he hecho, sin duda vuelvo. El paquete premium superó todas mis expectativas, totalmente recomendado.</p>
            <div class="testi-autor">
                <div class="testi-avatar">B</div>
                <div>
                    <p class="testi-nombre">Bob R.</p>
                    <p class="testi-pais">🇨🇴 Colombia</p>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <span class="testi-quote">"</span>
            <p class="testi-stars">★★★★★</p>
            <p class="testi-texto">Excelente servicio y atención. El tour por las playas y el Canal de Panamá fue una experiencia inolvidable para toda mi familia.</p>
            <div class="testi-autor">
                <div class="testi-avatar">K</div>
                <div>
                    <p class="testi-nombre">Kevin R.</p>
                    <p class="testi-pais"> 🇵🇪 Perú</p>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <span class="testi-quote">"</span>
            <p class="testi-stars">★★★★★</p>
            <p class="testi-texto">Una experiencia increíble de principio a fin. Todo estuvo perfectamente organizado y pude conocer lugares maravillosos de Panamá.</p>
            <div class="testi-autor">
                <div class="testi-avatar">P</div>
                <div>
                    <p class="testi-nombre">Paola P.</p>
                    <p class="testi-pais"> 🇯🇵 Japón</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>

<script src="assets/js/animacion.js" defer></script>

</body>
</html>