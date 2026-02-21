<?php
declare(strict_types=1);
session_start();
require __DIR__ . "/inc/db.php";

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name  = trim((string)($_POST["full_name"] ?? ""));
  $email = trim((string)($_POST["email"] ?? ""));
  $pass  = (string)($_POST["password"] ?? "");

  if ($name === "" || $email === "" || $pass === "") {
    $msg = "Rellena nombre, email y contraseña.";
    $msgClass = "err";
  } else {
    try {
      $hash = password_hash($pass, PASSWORD_BCRYPT);
      $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
      $stmt->execute([$name, $email, $hash]);

      $msg = "Usuario registrado correctamente. Ya puedes iniciar sesión en la página principal.";
      $msgClass = "ok";
    } catch (PDOException $e) {
      // 23000 suele ser duplicate key (email repetido)
      $msg = "No se pudo registrar. ¿Ese email ya existe?";
      $msgClass = "err";
    }
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registro · FitForge</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="container">
    <header class="topbar">
      <div class="brand">
        <div class="logo"></div>
        <div>
          <h1>FitForge</h1>
          <small>Registro de usuarios</small>
        </div>
      </div>

      <nav>
        <div class="dropdown">
          <button>Menú ▾</button>
          <div class="dropdown-content">
            <a href="index.php">🏠 Inicio</a>
            <a href="register.php">📝 Registro</a>
            <a href="users.php">📋 Ver usuarios</a>
          </div>
        </div>
      </nav>
    </header>

    <section class="hero">
      <div class="card">
        <h2>Únete al “Modo Bestia”</h2>
        <p style="color:var(--muted);">
          Oferta imaginaria de esta semana: <strong style="color:var(--accent)">-30%</strong> en el plan “Potencia”
          + una guía secreta (ficticia) llamada “Dormir como un atleta”.
        </p>

        <div class="card" style="margin-top:14px; background:rgba(0,0,0,.18);">
          <h3 style="margin:0 0 10px;">Registro</h3>

          <form class="form" method="post" action="register.php">
            <div>
              <label>Nombre completo</label>
              <input type="text" name="full_name" required placeholder="Ej: Andrea López" />
            </div>
            <div>
              <label>Email</label>
              <input type="email" name="email" required placeholder="ejemplo@correo.com" />
            </div>
            <div>
              <label>Contraseña</label>
              <input type="password" name="password" required placeholder="Crea una contraseña" />
            </div>

            <button class="primary" type="submit">Crear cuenta</button>
          </form>

          <?php if ($msg): ?>
            <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="card">
        <h3 style="margin:0 0 12px;">Mini-promo (ficticia)</h3>

        <div class="banner" style="height:160px; margin-bottom:12px;">
          <img
            alt="Entrenamiento con pesas"
            src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=70"
          />
        </div>

        <div class="banner" style="height:160px;">
          <img
            alt="Entrenamiento funcional"
            src="https://images.unsplash.com/photo-1517964603305-11c0f6f66012?auto=format&fit=crop&w=1200&q=70"
          />
        </div>

        <p style="color:var(--muted); margin:12px 0 0;">
          Bono inventado: “Desbloquea el nivel *Titanio* si completas 8 sesiones seguidas”.
        </p>
      </div>
    </section>

    <div class="footer">
      Consejo real: si algo duele raro, se ajusta el plan. Dolor ≠ progreso.
    </div>
  </div>
</body>
</html>
