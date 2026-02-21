<?php
// servicios/servicios.php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BODY LIFE | Servicios</title>

  <!-- Bootstrap local -->
  <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- CSS principal del proyecto -->
  <link rel="stylesheet" href="../css/servicios.css">
</head>

<body class="page-servicios">

<!-- FONDO: Carrusel pantalla completa para TODA la PÁGINA -->
<div id="bgCarousel" class="carousel slide carousel-fade bg-carousel" data-bs-ride="carousel" data-bs-interval="1200">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=2400&q=80" alt="Fondo 1">
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=2400&q=80" alt="Fondo 2">
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1517838277536-f5f99be50138?auto=format&fit=crop&w=2400&q=80" alt="Fondo 3">
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1554284126-aa88f22d8b74?auto=format&fit=crop&w=2400&q=80" alt="Fondo 4">
    </div>

  </div>
</div>

<!-- Capa oscura + verde (para legibilidad) -->
<div class="bg-carousel-overlay"></div>

<!-- Wrapper para que TODO tu contenido quede encima del carrusel -->
<div class="page-content">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top bl-navbar">
  <div class="container-fluid px-4">

    <a class="navbar-brand d-flex align-items-center gap-2" href="../index.php">
      <img src="../img/principal/logo.jpg" class="brand-logo" alt="BODY LIFE">
      <span class="brand-text">BODY LIFE</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="../index.php">PRINCIPAL</a></li>
        <li class="nav-item"><a class="nav-link active" href="./servicios.php">SERVICIOS</a></li>
        <li class="nav-item"><a class="nav-link" href="../instalaciones/instalaciones.php">INSTALACIONES</a></li>
        <li class="nav-item"><a class="nav-link" href="../nutricion/nutricion.php">NUTRICIÓN</a></li>
        <li class="nav-item"><a class="nav-link" href="../experiencia/experiencia.php">EXPERIENCIAS</a></li>
        <li class="nav-item"><a class="nav-link" href="../register.php">REGISTRO</a></li>
      </ul>

      <div class="nav-social d-flex align-items-center">
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </div>
  </div>
</nav>

<!-- HERO: Carrusel pantalla completa -->
<header class="services-hero">
  <div id="servicesCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="1200">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#servicesCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#servicesCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#servicesCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#servicesCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
    </div>

    <div class="carousel-inner">

      <div class="carousel-item active">
        <img
          src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=2200&q=80"
          class="d-block w-100"
          alt="Entrenamiento personal"
        >
        <div class="services-overlay"></div>
        <div class="carousel-caption services-caption">
          <div class="caption-kicker">SERVICIOS BODY LIFE</div>
          <h1 class="caption-title">Entrenamiento personal<br>con método</h1>
          <p class="caption-sub">
            Fuerza, movilidad y rendimiento. Técnica correcta + progresión real + seguimiento.
          </p>
          <div class="d-flex flex-wrap gap-3 mt-3">
            <a href="#packs" class="btn btn-accent">Ver servicios</a>
            <a href="../experiencia/experiencia.php" class="btn btn-outline-light">Ver tarifas</a>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <img
          src="https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=2200&q=80"
          class="d-block w-100"
          alt="Fuerza y progreso"
        >
        <div class="services-overlay"></div>
        <div class="carousel-caption services-caption">
          <div class="caption-kicker">PROGRESIÓN</div>
          <h2 class="caption-title">Fuerza &amp; rendimiento</h2>
          <p class="caption-sub">
            Plan semanal con cargas, repeticiones y control de técnica. Avances medibles.
          </p>
          <div class="d-flex flex-wrap gap-3 mt-3">
            <a href="#metodo" class="btn btn-accent">Cómo trabajamos</a>
            <a href="#faq" class="btn btn-outline-light">Dudas frecuentes</a>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <img
          src="https://images.unsplash.com/photo-1517838277536-f5f99be50138?auto=format&fit=crop&w=2200&q=80"
          class="d-block w-100"
          alt="Movilidad y salud"
        >
        <div class="services-overlay"></div>
        <div class="carousel-caption services-caption">
          <div class="caption-kicker">SALUD PRIMERO</div>
          <h2 class="caption-title">Movilidad &amp; prevención</h2>
          <p class="caption-sub">
            Entrenar para moverte mejor, reducir molestias y construir un cuerpo fuerte de verdad.
          </p>
          <div class="d-flex flex-wrap gap-3 mt-3">
            <a href="#packs" class="btn btn-accent">Elegir pack</a>
            <a href="#contacto" class="btn btn-outline-light">Contactar</a>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <img
          src="https://images.unsplash.com/photo-1554284126-aa88f22d8b74?auto=format&fit=crop&w=2200&q=80"
          class="d-block w-100"
          alt="Nutrición"
        >
        <div class="services-overlay"></div>
        <div class="carousel-caption services-caption">
          <div class="caption-kicker">APOYO NUTRICIONAL</div>
          <h2 class="caption-title">Nutrición práctica</h2>
          <p class="caption-sub">
            Ajustes simples que sostienen tu objetivo: perder grasa, ganar masa o rendir mejor.
          </p>
          <div class="d-flex flex-wrap gap-3 mt-3">
            <a href="../nutricion/nutricion.php" class="btn btn-accent">Ver nutrición</a>
            <a href="#packs" class="btn btn-outline-light">Ver packs</a>
          </div>
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#servicesCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
      <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#servicesCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
      <span class="visually-hidden">Siguiente</span>
    </button>
  </div>

  <!-- Barra inferior del hero -->
  <div class="hero-bottom-bar">
    <div class="container">
      <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <div class="d-flex flex-wrap gap-2">
          <span class="chip"><i class="fa-solid fa-dumbbell"></i>Fuerza</span>
          <span class="chip"><i class="fa-solid fa-heart-pulse"></i>Salud</span>
          <span class="chip"><i class="fa-solid fa-person-running"></i>Rendimiento</span>
          <span class="chip"><i class="fa-solid fa-clipboard-check"></i>Seguimiento</span>
        </div>
        <a href="#packs" class="hero-link">
          Ver packs <i class="fa-solid fa-arrow-down-long ms-1"></i>
        </a>
      </div>
    </div>
  </div>
</header>

<!-- SECCIÓN: Método -->
<section id="metodo" class="bl-section">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="bl-kicker">CÓMO TRABAJAMOS</div>
        <h2 class="bl-title">Estructura, técnica y progresión real</h2>
        <p class="bl-text">
          Aquí no vienes a “matarte” sin rumbo. Evaluamos tu punto de partida, definimos objetivo,
          y construimos un plan que puedas sostener. Entrenas con técnica, control y constancia.
        </p>

        <div class="row g-3 mt-2">
          <div class="col-12 col-md-6">
            <div class="mini-feature">
              <i class="fa-solid fa-clipboard-list"></i>
              <div>
                <div class="mini-title">Evaluación inicial</div>
                <div class="mini-sub">Movilidad, fuerza base y hábitos.</div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="mini-feature">
              <i class="fa-solid fa-chart-line"></i>
              <div>
                <div class="mini-title">Progresión planificada</div>
                <div class="mini-sub">Cargas y volumen con sentido.</div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="mini-feature">
              <i class="fa-solid fa-person-circle-check"></i>
              <div>
                <div class="mini-title">Seguimiento</div>
                <div class="mini-sub">Ajustes según tu evolución.</div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="mini-feature">
              <i class="fa-solid fa-shield-heart"></i>
              <div>
                <div class="mini-title">Salud primero</div>
                <div class="mini-sub">Prevenir lesiones y rendir.</div>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="#packs" class="btn btn-accent">Elegir pack</a>
          <a href="../instalaciones/instalaciones.php" class="btn btn-outline-light">Ver instalaciones</a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="method-card">
          <div class="method-badge"><i class="fa-solid fa-bolt"></i> Plan claro</div>
          <h3 class="method-title">Un sistema simple que funciona</h3>
          <p class="method-text">
            Entrenamiento orientado a resultados: fuerza + movilidad + acondicionamiento.
            Lo que se mide, mejora.
          </p>
          <ul class="method-list">
            <li><i class="fa-solid fa-check"></i> Rutinas por fases (4–8 semanas)</li>
            <li><i class="fa-solid fa-check"></i> Técnica y ejecución como prioridad</li>
            <li><i class="fa-solid fa-check"></i> Control de cargas y progresión</li>
            <li><i class="fa-solid fa-check"></i> Revisión semanal / quincenal</li>
          </ul>
          <div class="method-cta">
            <a class="btn btn-accent w-100" href="../experiencia/experiencia.php">
              Ver experiencia / tarifas
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SECCIÓN: Packs -->
<section id="packs" class="bl-section bl-section-alt">
  <div class="container">
    <div class="text-center mb-4">
      <div class="bl-kicker justify-content-center">SERVICIOS</div>
      <h2 class="bl-title">Elige el formato que mejor encaje contigo</h2>
      <p class="bl-text mx-auto" style="max-width: 820px;">
        Entrenamiento 1:1, semiprivado, planes online y apoyo nutricional. Todo con el estilo BODY LIFE:
        método, control y resultados reales.
      </p>
    </div>

    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-12 col-md-6 col-xl-3">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-user-check"></i></div>
          <h3 class="service-title">Personal 1:1</h3>
          <p class="service-text">Sesiones privadas. Técnica, progresión y seguimiento total.</p>
          <ul class="service-list">
            <li><i class="fa-solid fa-check"></i> Evaluación inicial</li>
            <li><i class="fa-solid fa-check"></i> Plan semanal</li>
            <li><i class="fa-solid fa-check"></i> Corrección técnica</li>
          </ul>
          <a href="../experiencia/experiencia.php" class="btn btn-accent w-100">Ver tarifas</a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-12 col-md-6 col-xl-3">
        <div class="service-card featured">
          <div class="service-tag">Más elegido</div>
          <div class="service-icon"><i class="fa-solid fa-people-group"></i></div>
          <h3 class="service-title">Semiprivado</h3>
          <p class="service-text">Entrena en grupo pequeño (2–4) con control y método.</p>
          <ul class="service-list">
            <li><i class="fa-solid fa-check"></i> Mejor precio/sesión</li>
            <li><i class="fa-solid fa-check"></i> Progresión por niveles</li>
            <li><i class="fa-solid fa-check"></i> Seguimiento</li>
          </ul>
          <a href="#contacto" class="btn btn-accent w-100">Quiero información</a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-12 col-md-6 col-xl-3">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-laptop"></i></div>
          <h3 class="service-title">Plan Online</h3>
          <p class="service-text">Rutina en app o PDF + revisiones. Ideal si entrenas por tu cuenta.</p>
          <ul class="service-list">
            <li><i class="fa-solid fa-check"></i> Plan por objetivos</li>
            <li><i class="fa-solid fa-check"></i> Progresión semanal</li>
            <li><i class="fa-solid fa-check"></i> Revisión periódica</li>
          </ul>
          <a href="#faq" class="btn btn-outline-light w-100">Ver dudas</a>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-12 col-md-6 col-xl-3">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-apple-whole"></i></div>
          <h3 class="service-title">Nutrición</h3>
          <p class="service-text">Ajustes prácticos: adherencia, hábitos y objetivos reales.</p>
          <ul class="service-list">
            <li><i class="fa-solid fa-check"></i> Pérdida / ganancia</li>
            <li><i class="fa-solid fa-check"></i> Rendimiento</li>
            <li><i class="fa-solid fa-check"></i> Plan sostenible</li>
          </ul>
          <a href="../nutricion/nutricion.php" class="btn btn-accent w-100">Ver nutrición</a>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="cta-strip mt-5">
      <div class="cta-left">
        <div class="cta-title">¿No sabes qué pack elegir?</div>
        <div class="cta-sub">Te lo digo claro: te hacemos una recomendación según objetivo y nivel.</div>
      </div>
      <div class="cta-right">
        <a href="#contacto" class="btn btn-accent">Pedir recomendación</a>
        <a href="../experiencia/experiencia.php" class="btn btn-outline-light">Ver tarifas</a>
      </div>
    </div>

  </div>
</section>

<!-- SECCIÓN: Testimonios -->
<section class="bl-section">
  <div class="container">
    <div class="text-center mb-4">
      <div class="bl-kicker justify-content-center">RESULTADOS</div>
      <h2 class="bl-title">Gente real, progreso real</h2>
      <p class="bl-text mx-auto" style="max-width: 820px;">
        Entrenar con método se nota. Menos lesiones, más fuerza, mejor físico y más energía.
      </p>
    </div>

    <div class="row g-4">
      <div class="col-12 col-lg-4">
        <div class="quote-card">
          <div class="quote-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="quote-text">“Por fin un plan claro. Técnica, progresión y constancia. He subido fuerza sin dolor.”</p>
          <div class="quote-author">— Cliente (Fuerza)</div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="quote-card">
          <div class="quote-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="quote-text">“Semiprivado top. Me motiva el grupo, pero corrigen como si fuese personal.”</p>
          <div class="quote-author">— Cliente (Semiprivado)</div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="quote-card">
          <div class="quote-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="quote-text">“Con el plan online no improviso. Revisiones y ajustes: se nota el seguimiento.”</p>
          <div class="quote-author">— Cliente (Online)</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECCIÓN: FAQ -->
<section id="faq" class="bl-section bl-section-alt">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-5">
        <div class="bl-kicker">FAQ</div>
        <h2 class="bl-title">Dudas frecuentes</h2>
        <p class="bl-text">
          Respuestas claras. Si tienes una situación concreta (lesión, objetivo específico),
          te orientamos antes de empezar.
        </p>
        <a href="#contacto" class="btn btn-accent mt-2">Hablar ahora</a>
      </div>

      <div class="col-lg-7">
        <div class="accordion bl-accordion" id="faqAcc">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
                ¿Necesito estar en forma para empezar?
              </button>
            </h2>
            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
              <div class="accordion-body">
                No. Ajustamos el plan a tu nivel. Empezamos con técnica, movilidad y progresión segura.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                ¿Cuántos días a la semana recomendáis?
              </button>
            </h2>
            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
              <div class="accordion-body">
                Depende del objetivo y tiempo disponible. Lo típico: 2–4 sesiones/semana.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3">
                Tengo molestias o lesión: ¿puedo entrenar?
              </button>
            </h2>
            <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
              <div class="accordion-body">
                Sí, con criterio. Ajustamos ejercicios, cargas y rango de movimiento. Prioridad: seguridad.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f4">
                ¿El plan online incluye seguimiento?
              </button>
            </h2>
            <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
              <div class="accordion-body">
                Sí: revisiones periódicas y ajustes. Sin seguimiento, un plan es solo papel.
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SECCIÓN: Contacto -->
<section id="contacto" class="bl-section">
  <div class="container">
    <div class="contact-card">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7">
          <div class="bl-kicker">CONTACTO</div>
          <h2 class="bl-title mb-2">Te ayudamos a elegir el mejor servicio</h2>
          <p class="bl-text mb-0">
            Escríbenos y cuéntanos tu objetivo. Te respondemos con una recomendación clara.
          </p>
        </div>
        <div class="col-lg-5">
          <div class="d-grid gap-2">
            <a class="btn btn-accent" href="tel:+34634077665">
              <i class="fa-solid fa-phone me-2"></i>Llamar: 634 07 76 65
            </a>
            <a class="btn btn-outline-light" href="#">
              <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp
            </a>
            <a class="btn btn-outline-light" href="../register.php">
              <i class="fa-solid fa-user-plus me-2"></i>Registrarme
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer-main">
  <div class="container-fluid px-5">
    <div class="footer-row">

      <div class="footer-left">
        <img src="../img/principal/logo.jpg" class="brand-logo" alt="BODY LIFE">
        <div>
          <div class="fw-bold">BODY LIFE</div>
          <div class="footer-sub">Centro de Entrenamiento Personal</div>
        </div>
      </div>

      <div class="footer-center">
        <div class="fw-bold mb-1">Ubicación</div>
        <div class="footer-address">
          Edificio Cibeles, Av. de Andalucía, Local 106H<br>
          29740 Torre del Mar, Málaga
        </div>
        <a href="https://share.google/NZnKSiMBArRLo4Hu7" target="_blank" class="footer-location">
          <i class="fa-solid fa-location-dot"></i> Cómo llegar
        </a>
      </div>

      <div class="footer-right">
        <div class="fw-bold mb-1">Contacto</div>
        <div class="footer-contact">
          <a href="tel:+34634077665">
            <i class="fa-solid fa-phone"></i> 634 07 76 65
          </a>
        </div>

        <div class="footer-social">
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>

        <div class="footer-copy">
          © <?php echo date("Y"); ?> BODY LIFE · Todos los derechos reservados
        </div>
      </div>

    </div>
  </div>
</footer>
</div> <!-- /page-content -->

<script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
