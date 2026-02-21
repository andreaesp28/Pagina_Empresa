<?php
declare(strict_types=1);
session_start();
require __DIR__ . "/inc/db.php";

$stmt = $pdo->query("SELECT id, full_name, email, created_at FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();

$isLogged = isset($_SESSION["user_id"]);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Usuarios · FitForge</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="container">
    <header class="topbar">
      <div class="brand">
        <div class="logo"></div>
        <div>
          <h1>FitForge</h1>
          <small>Usuarios registrados</small>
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

        <?php if ($isLogged): ?>
          <a class="primary" style="padding:10px 12px;" href="logout.php">Salir</a>
        <?php endif; ?>
      </nav>
    </header>

    <section class="card">
      <h2 style="margin:0 0 8px;">Tabla de usuarios</h2>
      <p style="color:var(--muted); margin:0 0 14px;">
        Mostrando datos desde MySQL (conexión vía PDO).
      </p>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Alta</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?php echo (int)$u["id"]; ?></td>
              <td><?php echo htmlspecialchars($u["full_name"]); ?></td>
              <td><?php echo htmlspecialchars($u["email"]); ?></td>
              <td><?php echo htmlspecialchars($u["created_at"]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="4">Total: <?php echo count($users); ?> usuarios</td>
          </tr>
        </tfoot>
      </table>
    </section>

    <div class="footer">
      Tip: si quieres paginación o búsqueda por nombre/email, se añade en 10 líneas.
    </div>
  </div>
</body>
</html>
