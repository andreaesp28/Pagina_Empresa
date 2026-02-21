<?php
// PRINCIPAL - BODY LIFE
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BODY LIFE | Centro de Entrenamiento Personal</title>

  <!-- Bootstrap local -->
  <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">

  <!-- Iconos -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
 :root{
  --accent:#b8ff2c;
  --bg:#0b0c0f;
  --bg2:#0f1116;
  --line:rgba(255,255,255,.12);
  --muted:rgba(255,255,255,.72);
}

body{
  background:var(--bg);
  color:#fff;
}


/* ================= NAVBAR (ARREGLADO) ================= */
.navbar{
  background: linear-gradient(
    180deg,
    rgba(0,0,0,.95),
    rgba(0,0,0,.85)
  );
  border-bottom: 1px solid rgba(255,255,255,.12);
}


.brand-logo{
  width:30px;
  height:30px;
  object-fit:contain;
  border-radius:14px;
}

.brand-text{
  font-weight:900;
  letter-spacing:1px;
  font-size:1.25rem; /* un pelín menos para que no empuje */
}

.navbar .navbar-nav{
  flex-wrap: nowrap;
}

.nav-link{
  color:rgba(255,255,255,.88)!important;
  font-weight:800;
  letter-spacing:1px;
  text-transform:uppercase;
  font-size:.95rem;
  padding: .35rem .85rem !important; /* CLAVE */
  white-space: nowrap;              /* CLAVE */
}

.nav-link:hover,
.nav-link.active{
  color:var(--accent)!important;
}

.nav-social{
  margin-left: 10px;
  white-space: nowrap;
}

.nav-social a{
  color:rgba(255,255,255,.85);
  margin-left:.9rem;     /* CLAVE */
  font-size:1.2rem;      /* CLAVE */
  text-decoration:none;
}

.nav-social a:hover{
  color:var(--accent);
}


/* ================= HERO ================= */
.hero{
  padding-top:200px;
  background:
    radial-gradient(900px 600px at 30% 20%, rgba(184,255,44,.16), transparent 60%),
    linear-gradient(180deg, rgba(0,0,0,.65), rgba(0,0,0,.95)),
    url("https://images.unsplash.com/photo-1571902943202-507ec2618e8f");
  background-size:cover;
  background-position:center;
  border-bottom:1px solid rgba(255,255,255,.08);

}


.hero-inner{
  padding:3.2rem 0;
}

.hero-kicker{
  color:var(--accent);
  font-weight:900;
  letter-spacing:1.2px;
  text-transform:uppercase;
  font-size:1.4rem;
}

.hero-title{
  font-weight:900;
  line-height:1.05;
  font-size:clamp(3rem,5.5vw,4.6rem);
}

.hero-sub{
  color:var(--muted);
  max-width:700px;
  font-size:1.05rem;
  line-height:1.6;
}

.hero .col-lg-5{
  transform: translate(30px, -100px);
}
.hero .col-lg-7{
  transform: translateY(40px); /* baja el carrusel */
}




/* chips */
.chip{
  border:1px solid var(--line);
  background:rgba(0,0,0,.25);
  padding:.55rem 1rem;
  border-radius:999px;
  font-size:1.05rem;
  display:inline-flex;
  gap:.6rem;
  align-items:center;
}

/* botones */
.btn-accent{
  background:var(--accent);
  color:#0b0c0f;
  border:0;
  font-weight:900;
  border-radius:12px;
  padding:.95rem 1.4rem;
}

.btn-accent:hover{
  filter:brightness(.95);
}

/* ================= HERO PANEL / CARRUSEL ================= */
.hero-panel{
  height:520px;
  border:1px solid rgba(255,255,255,.12);
  border-radius:18px;
  overflow:hidden;
  background:rgba(0,0,0,.30);
  box-shadow:0 20px 60px rgba(0,0,0,.45);
  margin-top:-180px;
}


.carousel,
.carousel-inner,
.carousel-item{
  height:100%;
}

.carousel-item img{
  width:100%;
  height:100%;
  object-fit:cover;
  object-position:center center;
  display:block;
}

/* caption */
.carousel-caption{
  text-align:left;
  left:7%;
  right:7%;
  bottom:10%;
  background:rgba(0,0,0,.35);
  border:1px solid rgba(255,255,255,.10);
  border-radius:14px;
  padding:12px 14px;
  backdrop-filter:blur(8px);
}

.carousel-caption h5{
  font-weight:900;
  margin:0 0 .25rem;
}

.carousel-caption p{
  margin:0;
  color:rgba(255,255,255,.8);
}

/* ================= SECCIÓN INFERIOR ================= */
.section{
  min-height:100vh;
  padding:8rem 0;
  background:
    linear-gradient(180deg, rgba(0,0,0,.75), rgba(0,0,0,.9)),
    url("img/principal/fondo.jpg");
  background-size:cover;
  background-position:center;
}

.section-title{
  font-weight:900;
  font-size:4.2rem;
}

.section-sub{
  color:var(--muted);
  font-size:1.05rem;
  line-height:1.65;
}

/* cards */
.section-cards{
  max-width:920px;
  margin:0 auto;
}

.card.card-dark{
  padding: 1.4rem 1.6rem;   /* más compactas */
  min-height: auto;        /* deja que el contenido mande */
  border-radius: 18px;
}


.card.card-dark:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 45px rgba(0,0,0,.25);
}

.card.card-dark h5{
  font-size:1.45rem;
  font-weight:900;
  color:#111;
}

.card.card-dark p,
.card.card-dark span,
.card.card-dark li{
  color: #111 !important;
}


.card.card-dark i{
  font-size:2.8rem;
  color:var(--accent);
}

/* ================= FOOTER ================= */
.footer-main{
  border-top:1px solid var(--line);
  background:#07080b;
  padding:0,8rem 0;
}

.footer-row{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:2rem;
}

.footer-sub{
  color:rgba(255,255,255,.6);
  font-size:.9rem;
}

.footer-address{
  color:rgba(255,255,255,.75);
  font-size:.9rem;
}

.footer-location{
  color:var(--accent);
  font-weight:700;
  text-decoration:none;
}

.footer-location:hover{
  text-decoration:underline;
}

.footer-social a{
  color:rgba(255,255,255,.85);
  margin-left:1rem;
  font-size:1.2rem;
}

.footer-social a:hover{
  color:var(--accent);
}

/* ================= RESPONSIVE ================= */
@media (max-width: 992px){
  .hero-panel{
    margin-top:0;
    height:360px;
  }
}

@media (max-width: 768px){
  .footer-row{
    flex-direction:column;
    text-align:center;
  }
}

 </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top bl-navbar">

  <div class="container-fluid px-4">

    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <img src="img/principal/logo.jpg" class="brand-logo" alt="BODY LIFE">
      <span class="brand-text">BODY LIFE</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="index.php">PRINCIPAL</a></li>
        <li class="nav-item"><a class="nav-link" href="servicios/servicios.php">SERVICIOS</a></li>
        <li class="nav-item"><a class="nav-link" href="instalaciones/instalaciones.php">INSTALACIONES</a></li>
        <li class="nav-item"><a class="nav-link" href="nutricion/nutricion.php">NUTRICIÓN</a></li>
        <li class="nav-item"><a class="nav-link" href="experiencia/experiencia.php">EXPERIENCIA</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">REGISTRO</a></li>
      </ul>

      <div class="nav-social d-flex align-items-center">
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </div>
  </div>
</nav>

<!-- HERO PRINCIPAL -->
<header class="hero">
<div class="container-fluid hero-inner hero-inner-wide">
    <div class="row align-items-start g-4">
      <div class="col-lg-5">
        <div class="hero-kicker">WELCOME TO BODY LIFE</div>
        <h1 class="hero-title">Centro de Entrenamiento<br>Personal</h1>

        <p class="hero-sub">
          Entrenamiento personalizado con método: fuerza, movilidad, rendimiento y salud.
          Programación real, técnica correcta y seguimiento continuo para que avances sin perder tiempo.
        </p>

        <div class="d-flex flex-wrap gap-2 mt-3">
          <span class="chip"><i class="fa-solid fa-dumbbell"></i>Fuerza</span>
          <span class="chip"><i class="fa-solid fa-heart-pulse"></i>Salud</span>
          <span class="chip"><i class="fa-solid fa-person-running"></i>Rendimiento</span>
          <span class="chip"><i class="fa-solid fa-clipboard-check"></i>Seguimiento</span>
        </div>

        <div class="d-flex flex-wrap gap-5 mt-4">
          <a href="experiencia/experiencia.php" class="btn btn-accent">Ver experiencia / tarifas</a>
          <a href="instalaciones/instalaciones.php" class="btn btn-outline-light">Ver instalaciones</a>
        </div>
      </div>

      <div class="col-lg-7">
        <!-- Carrusel Bootstrap (panel visual como FITX) -->
        <div class="hero-panel">
          <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3500">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>

            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=1600&q=80" alt="Entrenamiento personal">
                <div class="carousel-caption">
                  <h5>Entrenamiento Personal</h5>
                  <p>Plan hecho para ti, con control de técnica y objetivos claros.</p>
                </div>
              </div>

              <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80" alt="Fuerza y rendimiento">
                <div class="carousel-caption">
                  <h5>Fuerza y Rendimiento</h5>
                  <p>Progresión planificada: cargas, repeticiones y evolución semanal.</p>
                </div>
              </div>

              <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1554284126-aa88f22d8b74?auto=format&fit=crop&w=1600&q=80" alt="Movilidad y salud">
                <div class="carousel-caption">
                  <h5>Movilidad y Salud</h5>
                  <p>Entrenar para moverte mejor, prevenir lesiones y sentirte fuerte.</p>
                </div>
              </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
              <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
              <span class="visually-hidden">Siguiente</span>
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>
</header>

<!-- SECCIÓN: Presentación -->
<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Texto izquierda -->
      <div class="col-lg-5">
        <h2 class="section-title">Entrenamiento con método</h2>

        <p class="section-sub mt-2">
          BODY LIFE es un centro de entrenamiento personal enfocado en resultados reales.
          Evaluamos tu punto de partida, definimos objetivos y construimos un plan claro.
        </p>

        <p class="section-sub">
          Aquí entrenas con estructura: técnica, progresión, control y constancia.
          Lo que se hace, se mide. Lo que se mide, mejora.
        </p>

        <a href="servicios/servicios.php" class="btn btn-accent mt-2">Ver servicios</a>
      </div>

      <!-- Cards derecha (centradas) -->
      <div class="col-lg-7 d-flex align-items-center">
        <div class="row g-5 justify-content-center section-cards">

          <div class="col-12 col-md-6">
            <div class="card card-dark">
              <div class="d-flex align-items-start gap-3">
                <i class="fa-solid fa-user-check icon-accent mt-1"></i>
                <div>
                  <h5 class="mb-1 fw-bold">Seguimiento personal</h5>
                  <p class="mb-0" style="color: var(--muted);">Evaluación inicial, control técnico y ajustes según tu progreso.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6">
            <div class="card card-dark">
              <div class="d-flex align-items-start gap-3">
                <i class="fa-solid fa-chart-line icon-accent mt-1"></i>
                <div>
                  <h5 class="mb-1 fw-bold">Progresión planificada</h5>
                  <p class="mb-0" style="color: var(--muted);">Rutinas con objetivos semanales: fuerza, hipertrofia o rendimiento.</p>
                </div>
              </div>
            </div>
          </div>
         

          <div class="col-12 col-md-6">
            <div class="card card-dark">
              <div class="d-flex align-items-start gap-3">
                <i class="fa-solid fa-heart-pulse icon-accent mt-1"></i>
                <div>
                  <h5 class="mb-1 fw-bold">Salud primero</h5>
                  <p class="mb-0" style="color: var(--muted);">Movilidad, prevención de lesiones y trabajo inteligente.</p>
                </div>
              </div>
            </div>
          </div>
         


          <div class="col-12 col-md-6">
            <div class="card card-dark">
              <div class="d-flex align-items-start gap-3">
                <i class="fa-solid fa-apple-whole icon-accent mt-1"></i>
                <div>
                  <h5 class="mb-1 fw-bold">Nutrición como apoyo</h5>
                  <p class="mb-0" style="color: var(--muted);">La alimentación acompaña tu objetivo: ganancia, pérdida o rendimiento.</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
<footer class="footer-main">
  <div class="container-fluid px-5">
    <div class="footer-row">

      <!-- IZQUIERDA: LOGO -->
      <div class="footer-left">
        <img src="img/principal/logo.jpg" class="brand-logo" alt="BODY LIFE">
        <div>
          <div class="fw-bold">BODY LIFE</div>
          <div class="footer-sub">Centro de Entrenamiento Personal</div>
        </div>
      </div>

      <!-- CENTRO: UBICACIÓN -->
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

      <!-- DERECHA: CONTACTO -->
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




<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
