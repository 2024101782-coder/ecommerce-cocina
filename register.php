<?php
session_start();
include 'templates/header.php';
?>

<div class="container mt-5">
    <h2>Crear cuenta</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">❌ Ocurrió un error al registrar tu cuenta.</div>
    <?php endif; ?>

    <form method="POST" action="register_process.php" class="mt-3">
        <div class="mb-3">
            <label for="full_name" class="form-label">Nombre completo</label>
            <input type="text" name="full_name" id="full_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Teléfono</label>
            <input type="text" name="phone" id="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Dirección</label>
            <textarea name="address" id="address" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success w-100">Registrarme</button>
    </form>
</div>

<?php include 'templates/footer.php'; ?>
