<?php
// BODYLIFE/nutricion/nutricion.php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Nutrición | BODY LIFE</title>

  <!-- Bootstrap local -->
  <link rel="stylesheet" href="/BODYLIFE/bootstrap-5.3.8-dist/css/bootstrap.min.css">

  <!-- Font (igual vibra pro) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Icons redes -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Tu CSS -->
  <link rel="stylesheet" href="/BODYLIFE/css/nutricion.css">
</head>

<body class="bg-bodylife">

  <!-- NAVBAR (misma cabecera) -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top bl-navbar">
    <div class="container-fluid px-4">

      <a class="navbar-brand d-flex align-items-center gap-2" href="/BODYLIFE/index.php">
        <img src="/BODYLIFE/img/principal/logo.jpg" class="brand-logo" alt="BODY LIFE">
        <span class="brand-text">BODY LIFE</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="/BODYLIFE/index.php">PRINCIPAL</a></li>
          <li class="nav-item"><a class="nav-link" href="/BODYLIFE/servicios/servicios.php">SERVICIOS</a></li>
          <li class="nav-item"><a class="nav-link" href="/BODYLIFE/instalaciones/instalaciones.php">INSTALACIONES</a></li>
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="/BODYLIFE/nutricion/nutricion.php">NUTRICIÓN</a></li>
          <li class="nav-item"><a class="nav-link" href="/BODYLIFE/experiencia/experiencia.php">EXPERIENCIAS</a></li>
          <li class="nav-item"><a class="nav-link" href="/BODYLIFE/register.php">REGISTRO</a></li>
        </ul>

        <div class="nav-social d-flex align-items-center">
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO 1 -->
  <section class="page-block" id="inicio">
    <div id="nutriHero1" class="carousel slide carousel-fade page-carousel" data-bs-ride="carousel" data-bs-interval="5200">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#nutriHero1" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#nutriHero1" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#nutriHero1" data-bs-slide-to="2"></button>
      </div>

      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1543362906-acfc16c67564?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
      </div>

      <div class="slide-overlay"></div>

      <div class="container content-wrap">
        <p class="eyebrow">NUTRICIÓN BODY LIFE</p>
        <h1 class="display-3 fw-900 mb-3">
          Come con estrategia. <span class="text-lime">Cambia tu cuerpo</span>.
          <div class="mt-4 hero-proof">
  <div class="proof-grid">
    <div class="proof-item">
      <div class="proof-title">No más “lunes empiezo”</div>
      <div class="proof-text">Te damos un plan que puedes sostener sin odiar tu vida.</div>
    </div>
    <div class="proof-item">
      <div class="proof-title">Comes lo que te gusta</div>
      <div class="proof-text">Ajustamos cantidades y opciones. Nada de prohibiciones absurdas.</div>
    </div>
    <div class="proof-item">
      <div class="proof-title">Resultados medibles</div>
      <div class="proof-text">Seguimiento + ajustes. Esto no va de motivación: va de método.</div>
    </div>
  </div>

  <div class="quote-strip mt-3">
    “Si tu plan es simple, tu constancia sube. Y cuando tu constancia sube, el cuerpo cambia.”
  </div>
</div>

        </h1>
        <p class="lead text-white-70 mb-4">
          No necesitas comer “perfecto”. Necesitas un plan que puedas cumplir.
          Ajustes simples + seguimiento real = resultados que se notan.
        </p>

        <div class="d-flex flex-wrap gap-3">
          <a class="btn btn-lime btn-lg" href="#plan">Ver plan</a>
          <a class="btn btn-outline-light btn-lg" href="#seguimiento">Quiero seguimiento</a>
        </div>

        <div class="pill-row mt-4">
          <div class="pill">Pérdida de grasa</div>
          <div class="pill">Ganancia muscular</div>
          <div class="pill">Rendimiento</div>
          <div class="pill">Hábitos sostenibles</div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#nutriHero1" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#nutriHero1" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </section>

  <!-- PAGE 2 -->
  <section class="page-block page-dark" id="plan">
    <div id="nutriHero2" class="carousel slide carousel-fade page-carousel" data-bs-ride="carousel" data-bs-interval="5600">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#nutriHero2" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#nutriHero2" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#nutriHero2" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#nutriHero2" data-bs-slide-to="3"></button>
      </div>

      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1526366003456-1b8f1d3d7b41?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
      </div>
      <section class="mid-section">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <p class="eyebrow mb-2">CAMBIO REAL</p>
        <h3 class="display-6 fw-900 mb-3">
          Tu cuerpo cambia cuando tu alimentación deja de ser un caos.
        </h3>
        <p class="text-white-70 mb-4">
          No es magia. Es coherencia: comer lo suficiente, lo correcto y en el momento adecuado.
          La diferencia entre “hacerlo a medias” y hacerlo bien se nota en semanas.
        </p>

        <div class="row g-3">
          <div class="col-md-6">
            <div class="mini-card">
              <div class="mini-title">Antes</div>
              <div class="mini-text">Picoteo, hambre, ansiedad y cero estructura.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mini-card mini-card-glow">
              <div class="mini-title">Después</div>
              <div class="mini-text">Plan simple, energía estable y progreso visible.</div>
            </div>
          </div>
        </div>

        <div class="d-flex gap-3 mt-4 flex-wrap">
          <a class="btn btn-lime btn-lg" href="#seguimiento">Quiero control</a>
          <a class="btn btn-outline-light btn-lg" href="/BODYLIFE/register.php">Hablar con el coach</a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="mosaic">
          <div class="m1" style="background-image:url('https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1400&q=80');"></div>
          <div class="m2" style="background-image:url('https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1400&q=80');"></div>
          <div class="m3" style="background-image:url('https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?auto=format&fit=crop&w=1400&q=80');"></div>
        </div>

        <div class="mosaic-caption mt-3">
          <span class="text-lime fw-800">Tip:</span> si entrenas fuerte pero comes “a ojo”, te estás frenando.
        </div>
      </div>
    </div>
  </div>
</section>

      <div class="slide-overlay"></div>

      <div class="container content-wrap">
        <p class="eyebrow">PLAN PERSONALIZADO</p>
        <h2 class="display-4 fw-900 mb-3">
          Tu plan no es “dieta”. Es <span class="text-lime">control</span>.
        </h2>
        <p class="lead text-white-70 mb-4">
          Calorías y macros ajustados a tu objetivo, preferencias y rutina.
          Sin prohibiciones absurdas: con estructura.
        </p>

        <div class="row g-3 mt-2">
          <div class="col-md-6 col-lg-3">
            <div class="glass-card">
              <div class="gc-title">Diagnóstico</div>
              <div class="gc-text">Objetivo, hábitos, horarios, historia y puntos débiles.</div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="glass-card">
              <div class="gc-title">Estrategia</div>
              <div class="gc-text">Déficit/superávit, macros, hambre, adherencia.</div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="glass-card">
              <div class="gc-title">Guías simples</div>
              <div class="gc-text">Opciones por comida + listas de compra.</div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="glass-card">
              <div class="gc-title">Flexibilidad</div>
              <div class="gc-text">Plan real para vida real: fines de semana incluidos.</div>
            </div>
          </div>
        </div>

        <div class="d-flex gap-3 mt-4 flex-wrap">
          <a class="btn btn-lime btn-lg" href="#seguimiento">Quiero seguimiento</a>
          <a class="btn btn-outline-light btn-lg" href="#resultados">Ver resultados</a>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#nutriHero2" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#nutriHero2" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </section>

  <!-- PAGE 3 -->
  <section class="page-block" id="seguimiento">
    <div id="nutriHero3" class="carousel slide carousel-fade page-carousel" data-bs-ride="carousel" data-bs-interval="5400">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#nutriHero3" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#nutriHero3" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#nutriHero3" data-bs-slide-to="2"></button>
      </div>

      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1543339308-43e59d6b73a6?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
      </div>

      <div class="slide-overlay"></div>

      <div class="container content-wrap">
        <p class="eyebrow">SEGUIMIENTO REAL</p>
        <h2 class="display-4 fw-900 mb-3">
          Tú pones el esfuerzo. Nosotros ponemos el <span class="text-lime">control</span>.
        </h2>
        <p class="lead text-white-70 mb-4">
          El progreso no es lineal. Por eso medimos, ajustamos y te mantenemos en el camino.
          Sin caos. Sin adivinar.
        </p>

        <div class="row g-3">
          <div class="col-lg-6">
            <div class="panel">
              <h3 class="h4 fw-800 mb-2">Qué revisamos cada semana</h3>
              <ul class="list-check">
                <li><span>✓</span> Peso, medidas y fotos (si quieres)</li>
                <li><span>✓</span> Hambre, energía y rendimiento</li>
                <li><span>✓</span> Pasos, entreno y descanso</li>
                <li><span>✓</span> Adherencia real (sin mentiras)</li>
              </ul>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="panel panel-glow">
              <h3 class="h4 fw-800 mb-2">Cómo ajustamos</h3>
              <div class="steps">
                <div class="step"><div class="step-n">1</div><div>Te escuchamos: qué te cuesta y por qué.</div></div>
                <div class="step"><div class="step-n">2</div><div>Retocamos calorías/macros o timing.</div></div>
                <div class="step"><div class="step-n">3</div><div>Te dejamos una pauta simple que puedas cumplir.</div></div>
                <div class="step"><div class="step-n">4</div><div>Repetimos. Y el cuerpo responde.</div></div>
              </div>
              <a class="btn btn-lime w-100 mt-3" href="/BODYLIFE/register.php">Empezar seguimiento</a>
            </div>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#nutriHero3" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#nutriHero3" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </section>
  <div class="container mt-4">
  <div class="objections">
    <div class="obj">
      <div class="obj-q">“No tengo tiempo”</div>
      <div class="obj-a">Perfecto: te damos opciones rápidas y una estructura simple.</div>
    </div>
    <div class="obj">
      <div class="obj-q">“Me pierdo con macros”</div>
      <div class="obj-a">No hace falta obsesión: usamos guías claras y ajustes inteligentes.</div>
    </div>
    <div class="obj">
      <div class="obj-q">“Los fines de semana me matan”</div>
      <div class="obj-a">Planificamos flexibilidad. No se trata de sufrir: se trata de controlar.</div>
    </div>
  </div>
</div>


  <!-- PAGE 4 -->
  <div class="row g-3 mt-4">
  <div class="col-lg-4">
    <div class="testimonial">
      <div class="t-title">“Por fin lo sostengo”</div>
      <div class="t-text">Dejé las dietas locas. Ahora tengo plan, energía y resultados constantes.</div>
      <div class="t-tag">Objetivo: pérdida de grasa</div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="testimonial">
      <div class="t-title">“Entreno mejor”</div>
      <div class="t-text">Comer bien me cambió el rendimiento. Más fuerza, mejor recuperación.</div>
      <div class="t-tag">Objetivo: rendimiento</div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="testimonial">
      <div class="t-title">“Sin ansiedad”</div>
      <div class="t-text">Aprendí a organizarme. Ahora no vivo con hambre ni culpa.</div>
      <div class="t-tag">Objetivo: hábitos</div>
    </div>
  </div>
</div>

  <section class="page-block page-dark" id="resultados">
    <div id="nutriHero4" class="carousel slide carousel-fade page-carousel" data-bs-ride="carousel" data-bs-interval="5200">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#nutriHero4" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#nutriHero4" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#nutriHero4" data-bs-slide-to="2"></button>
      </div>

      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1526401485004-2fda9f6d18b3?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1506084868230-bb9d95c24759?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1524593166156-312f362cada0?auto=format&fit=crop&w=2400&q=80');"></div>
        </div>
      </div>

      <div class="slide-overlay"></div>

      <div class="container content-wrap">
        <p class="eyebrow">RESULTADOS</p>
        <h2 class="display-4 fw-900 mb-3">
          Lo que no se mide, no se mejora. <span class="text-lime">Aquí se mejora</span>.
        </h2>
        <p class="lead text-white-70 mb-4">
          Menos ansiedad con la comida, más control, más energía. Tu cuerpo cambia cuando tu plan por fin tiene sentido.
        </p>

        <div class="row g-3">
          <div class="col-md-4">
            <div class="big-metric">
              <div class="bm-num">+Constancia</div>
              <div class="bm-text">Plan simple que se mantiene.</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="big-metric">
              <div class="bm-num">+Energía</div>
              <div class="bm-text">Comes para rendir, no para sobrevivir.</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="big-metric">
              <div class="bm-num">+Resultados</div>
              <div class="bm-text">Ajustes semanales, progreso continuo.</div>
            </div>
          </div>
        </div>

        <div class="cta mt-4">
          <div class="cta-text">
            <div class="cta-title">¿List@ para hacerlo bien?</div>
            <div class="text-white-70">Te montamos el plan, te guiamos y lo ajustamos contigo.</div>
          </div>
          <div class="cta-actions">
            <a class="btn btn-lime btn-lg" href="/BODYLIFE/register.php">Empiezo hoy</a>
            <a class="btn btn-outline-light btn-lg" href="/BODYLIFE/servicios/servicios.php">Ver packs</a>
          </div>
        </div>

        <div class="scroll-links mt-4">
          <a href="#inicio">↑ Inicio</a>
          <span>•</span>
          <a href="#plan">Plan</a>
          <span>•</span>
          <a href="#seguimiento">Seguimiento</a>
          <span>•</span>
          <a href="#resultados">Resultados</a>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#nutriHero4" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#nutriHero4" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </section>

  <footer class="py-4 footer-mini">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
      <div class="text-white-50">© <?php echo date("Y"); ?> BODY LIFE</div>
      <div class="text-white-50">Nutrición • Seguimiento • Resultados</div>
    </div>
  </footer>

  <script src="/BODYLIFE/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
