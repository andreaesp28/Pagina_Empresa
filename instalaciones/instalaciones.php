<?php
// instalaciones/instalaciones.php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Instalaciones | BODY LIFE</title>

  <link rel="stylesheet" href="/BODYLIFE/bootstrap-5.3.8-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="/BODYLIFE/css/instalaciones_v2.css">



  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>


<body class="bg-bodylife">

  <!-- NAV (si ya tienes un include, reemplaza esto por tu include) -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top bl-navbar">
  <div class="container-fluid px-4">

  <a class="navbar-brand d-flex align-items-center gap-2" href="/BODYLIFE/index.php">
  <img src="/BODYLIFE/img/principal/logo.jpg" class="brand-logo" alt="BODY LIFE">
  <span class="brand-text">BODY LIFE</span>
</a>


    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="nav-link" href="/BODYLIFE/index.php">PRINCIPAL</a>
<a class="nav-link" href="/BODYLIFE/servicios/servicios.php">SERVICIOS</a>
<a class="nav-link active" href="/BODYLIFE/instalaciones/instalaciones.php">INSTALACIONES</a>
<a class="nav-link" href="/BODYLIFE/nutricion/nutricion.php">NUTRICIÓN</a>
<a class="nav-link" href="/BODYLIFE/experiencia/experiencia.php">EXPERIENCIAS</a>

  <a class="nav-link nav-registro" href="/BODYLIFE/register.php">REGISTRO</a>


<div class="nav-social d-flex align-items-center">
  <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
  <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
  <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
</div>

  </div>
</nav>




  <!-- HERO / CAROUSEL GIGANTE -->
  <header class="hero-wrap">
    <div id="instalacionesCarousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#instalacionesCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#instalacionesCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#instalacionesCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#instalacionesCarousel" data-bs-slide-to="3"></button>
      </div>

      <div class="carousel-inner">

        <!-- 1 -->
        <div class="carousel-item active">
          <div class="hero-slide"
               style="background-image:url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=2400&q=80');">
          </div>
          <div class="hero-overlay"></div>

          <div class="container hero-content">
            <p class="eyebrow mb-2">INSTALACIONES BODY LIFE</p>
            <h1 class="display-3 fw-800 mb-3">
              Un centro diseñado para <span class="text-lime">transformarte</span>.
            </h1>
            <p class="lead text-white-70 mb-4">
              Espacios amplios, equipos top y zonas pensadas para fuerza, glúteos y entrenamiento en grupo.
              Aquí no vienes a “hacer ejercicio”: vienes a ganar resultados.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-lime btn-lg" href="#tour">Ver tour</a>
              <a class="btn btn-outline-light btn-lg" href="../register.php">Quiero empezar</a>
            </div>

            <div class="hero-badges mt-4">
              <div class="badge-glow">Grupos guiados</div>
              <div class="badge-glow">Zona glúteos</div>
              <div class="badge-glow">Entrenador personal</div>
              <div class="badge-glow">Ambiente premium</div>
            </div>
          </div>
        </div>

        <!-- 2 -->
        <div class="carousel-item">
          <div class="hero-slide"
               style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=2400&q=80');">
          </div>
          <div class="hero-overlay"></div>
          <div class="container hero-content">
            <p class="eyebrow mb-2">FUERZA • POTENCIA • ESTÉTICA</p>
            <h2 class="display-4 fw-800 mb-3">
              Más espacio. Más enfoque. <span class="text-lime">Más progreso</span>.
            </h2>
            <p class="lead text-white-70 mb-4">
              Entrena sin agobios: estaciones claras, flujo cómodo y un entorno que te empuja a mejorar.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-lime btn-lg" href="#zonas">Ver zonas</a>
              <a class="btn btn-outline-light btn-lg" href="../servicios/servicios.php">Ver servicios</a>
            </div>
          </div>
        </div>

        <!-- 3 -->
        <div class="carousel-item">
          <div class="hero-slide"
               style="background-image:url('https://images.unsplash.com/photo-1599058918144-1ffabb6ab9a0?auto=format&fit=crop&w=2400&q=80');">
          </div>
          <div class="hero-overlay"></div>
          <div class="container hero-content">
            <p class="eyebrow mb-2">ENTRENAMIENTO EN GRUPO</p>
            <h2 class="display-4 fw-800 mb-3">
              Energía real: <span class="text-lime">grupo</span> que motiva, coach que guía.
            </h2>
            <p class="lead text-white-70 mb-4">
              Sesiones dinámicas para quemar, tonificar y progresar. Si te gusta sentirte imparable, este es tu sitio.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-lime btn-lg" href="#clases">Ver clases</a>
              <a class="btn btn-outline-light btn-lg" href="../register.php">Reservar</a>
            </div>
          </div>
        </div>

        <!-- 4 -->
        <div class="carousel-item">
          <div class="hero-slide"
               style="background-image:url('https://images.unsplash.com/photo-1579758629938-03608ccdbaba?auto=format&fit=crop&w=2400&q=80');">
          </div>
          <div class="hero-overlay"></div>
          <div class="container hero-content">
            <p class="eyebrow mb-2">ZONA GLÚTEOS</p>
            <h2 class="display-4 fw-800 mb-3">
              Glúteos que se notan: <span class="text-lime">máquinas + técnica</span>.
            </h2>
            <p class="lead text-white-70 mb-4">
              Hip thrust, poleas, bandas, mancuernas y trabajo específico. No improvisas: entrenas con intención.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-lime btn-lg" href="#gluteos">Ver zona glúteos</a>
              <a class="btn btn-outline-light btn-lg" href="../servicios/servicios.php">Packs recomendados</a>
            </div>
          </div>
        </div>

      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#instalacionesCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#instalacionesCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </header>

  <!-- SECCIÓN: IMPACTO RÁPIDO -->
  <section class="section-pad" id="tour">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-5">
          <div class="panel panel-glow h-100">
            <p class="eyebrow mb-2">POR QUÉ SE SIENTE DIFERENTE</p>
            <h3 class="h1 fw-800 mb-3">No es “otro gimnasio”. Es un espacio que vende resultados.</h3>
            <p class="text-white-70 mb-4">
              Si te cuesta mantener constancia, aquí lo tienes fácil: ambiente, estructura, zonas claras y acompañamiento real.
              Entras, entrenas, progresas.
            </p>

            <div class="mini-metrics">
              <div class="metric">
                <div class="metric-num">+60</div>
                <div class="metric-text">Estaciones y accesorios</div>
              </div>
              <div class="metric">
                <div class="metric-num">100%</div>
                <div class="metric-text">Enfoque en técnica</div>
              </div>
              <div class="metric">
                <div class="metric-num">TOP</div>
                <div class="metric-text">Zona glúteos</div>
              </div>
            </div>

            <div class="d-flex gap-3 mt-4 flex-wrap">
              <a class="btn btn-lime" href="../register.php">Empiezo hoy</a>
              <a class="btn btn-outline-light" href="#zonas">Ver instalaciones</a>
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="panel panel-media h-100">
            <div class="media-bg"
                 style="background-image:url('https://images.unsplash.com/photo-1517963879433-6ad2b056d712?auto=format&fit=crop&w=2400&q=80');">
            </div>
            <div class="media-overlay"></div>
            <div class="media-content">
              <h4 class="fw-800 mb-2">“Cuando el sitio se ve serio, tu entrenamiento también.”</h4>
              <p class="mb-0 text-white-70">
                Luz, amplitud y estética pro. Te sube el nivel sin que te des cuenta.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECCIÓN: ZONAS -->
  <section class="section-pad section-darker" id="zonas">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <p class="eyebrow mb-2">NUESTRAS ZONAS</p>
          <h3 class="h1 fw-800 mb-0">Todo lo que necesitas, en el orden correcto.</h3>
        </div>
        <a class="btn btn-outline-light" href="../register.php">Reserva una visita</a>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="card card-zone h-100">
            <div class="zone-img" style="background-image:url('https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=1200&q=80');"></div>
            <div class="card-body">
              <h5 class="card-title fw-800">Fuerza total</h5>
              <p class="card-text text-white-70">Rack, barras, mancuernas, bases sólidas. Aquí se construye cuerpo.</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3" id="gluteos">
          <div class="card card-zone h-100">
            <div class="zone-img" style="background-image:url('https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&w=1200&q=80');"></div>
            <div class="card-body">
              <h5 class="card-title fw-800">Zona glúteos</h5>
              <p class="card-text text-white-70">Hip thrust, poleas, bancos, accesorios. Glúteo con estrategia.</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3" id="clases">
          <div class="card card-zone h-100">
            <div class="zone-img" style="background-image:url('https://images.unsplash.com/photo-1517832207067-4db24a2ae47c?auto=format&fit=crop&w=1200&q=80');"></div>
            <div class="card-body">
              <h5 class="card-title fw-800">Clases grupales</h5>
              <p class="card-text text-white-70">Energía alta, coach presente y estructura. Sales con la tarea hecha.</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="card card-zone h-100">
            <div class="zone-img" style="background-image:url('https://images.unsplash.com/photo-1558611848-73f7eb4001a1?auto=format&fit=crop&w=1200&q=80');"></div>
            <div class="card-body">
              <h5 class="card-title fw-800">Funcional & movilidad</h5>
              <p class="card-text text-white-70">Cuerdas, trineo, core, estiramientos. Rendimiento y prevención.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- STRIP -->
      <div class="strip mt-5">
        <div class="strip-inner">
          <div class="strip-item"><span class="dot"></span>Ambiente premium</div>
          <div class="strip-item"><span class="dot"></span>Coach que corrige</div>
          <div class="strip-item"><span class="dot"></span>Rutinas con intención</div>
          <div class="strip-item"><span class="dot"></span>Instalaciones que motivan</div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECCIÓN: EXPERIENCIA (fondo brutal) -->
  <section class="section-pad section-bg-wow">
    <div class="bg-wow"
         style="background-image:url('https://images.unsplash.com/photo-1526401485004-2fda9f6d18b3?auto=format&fit=crop&w=2400&q=80');">
    </div>
    <div class="bg-wow-overlay"></div>

    <div class="container position-relative">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7">
          <p class="eyebrow mb-2">LA EXPERIENCIA BODY LIFE</p>
          <h3 class="display-5 fw-800 mb-3">
            Entras con dudas. Sales con <span class="text-lime">confianza</span>.
          </h3>
          <p class="lead text-white-70 mb-4">
            Cuando el entorno está cuidado, tú también te cuidas.
            Y cuando entrenas con orden, el cuerpo responde.
          </p>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="bullet">
                <div class="bullet-icon">✓</div>
                <div>
                  <div class="fw-800">Zonas claras</div>
                  <div class="text-white-70">No pierdes tiempo. Te enfocas.</div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="bullet">
                <div class="bullet-icon">✓</div>
                <div>
                  <div class="fw-800">Técnica primero</div>
                  <div class="text-white-70">Menos lesiones, más progreso.</div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="bullet">
                <div class="bullet-icon">✓</div>
                <div>
                  <div class="fw-800">Grupos con energía</div>
                  <div class="text-white-70">Motivación real, sin postureo.</div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="bullet">
                <div class="bullet-icon">✓</div>
                <div>
                  <div class="fw-800">Zona glúteos seria</div>
                  <div class="text-white-70">Trabajo específico que se nota.</div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-3 mt-4 flex-wrap">
            <a class="btn btn-lime btn-lg" href="../register.php">Quiero una visita</a>
            <a class="btn btn-outline-light btn-lg" href="../servicios/servicios.php">Ver packs</a>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="panel panel-glass">
            <h4 class="fw-800 mb-3">Tour rápido</h4>
            <p class="text-white-70 mb-4">
              Si quieres un sitio que te obligue a mejorar (por lo bien montado que está), ven a verlo.
            </p>
            <div class="list-check">
              <div class="lc"><span>★</span> Zona fuerza completa</div>
              <div class="lc"><span>★</span> Zona glúteos (hip thrust / poleas)</div>
              <div class="lc"><span>★</span> Espacio grupal para sesiones</div>
              <div class="lc"><span>★</span> Área funcional + movilidad</div>
            </div>
            <a class="btn btn-lime w-100 mt-4" href="../register.php">Reservar visita</a>
            <small class="d-block text-center text-white-50 mt-2">Cupo limitado por horario.</small>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA FINAL -->
  <section class="section-pad section-darker">
    <div class="container">
      <div class="cta-box">
        <div class="row g-4 align-items-center">
          <div class="col-lg-8">
            <h3 class="h1 fw-800 mb-2">Instalaciones que se ven. Resultados que se notan.</h3>
            <p class="text-white-70 mb-0">
              Si quieres un lugar serio, con estética pro y entrenamiento real: este es.
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a class="btn btn-lime btn-lg w-100 w-lg-auto" href="../register.php">Empieza ahora</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="py-4 footer-mini">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
      <div class="text-white-50">© <?php echo date("Y"); ?> BODY LIFE</div>
      <div class="text-white-50">Instalaciones • Entrenador personal • Grupos • Glúteos</div>
    </div>
  </footer>

  <script src="/BODYLIFE/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
