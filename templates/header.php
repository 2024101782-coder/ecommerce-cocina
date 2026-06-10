<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Cocina</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/ecommerce-cocina/assets/css/styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/ecommerce-cocina/index.php">Ecommerce Cocina</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/ecommerce-cocina/index.php">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/ecommerce-cocina/productos.php">Productos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/ecommerce-cocina/carrito.php">Ver carrito</a>
                </li>

                <?php if(isset($_SESSION['admin'])): ?>
                    <!-- Si es administrador -->
                    <li class="nav-item">
                        <a class="nav-link" href="/ecommerce-cocina/admin/productos.php">Panel Admin</a>
                    </li>
                <?php endif; ?>

                <!-- Usuario conectado / Invitado -->
                <li class="nav-item d-flex align-items-center">
                    <span class="nav-link">
                        Usuario: <?= $_SESSION['full_name'] ?? "Invitado"; ?>
                    </span>

                    <?php if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0): ?>
                        <!-- Invitado: botón Iniciar sesión -->
                        <button class="btn btn-sm btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                          Iniciar sesión
                        </button>
                    <?php else: ?>
                        <!-- Usuario real (incluye admin): botón Cerrar sesión -->
                        <a href="/ecommerce-cocina/logout.php" class="btn btn-sm btn-outline-danger ms-2">
                            Cerrar sesión
                        </a>
                    <?php endif; ?>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Modal de inicio de sesión -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Iniciar sesión</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="/ecommerce-cocina/login.php">
          <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" name="password" id="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Ingresar</button>
        </form>
        <hr>
        <form method="POST" action="/ecommerce-cocina/guest.php">
          <button type="submit" class="btn btn-secondary w-100">Ingresar como invitado</button>
        </form>
        <div class="mt-3 text-center">
          <a href="/ecommerce-cocina/register.php">¿No tienes cuenta? Regístrate aquí</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
