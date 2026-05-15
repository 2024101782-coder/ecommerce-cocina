<?php
session_start();
include 'templates/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    if ($usuario === 'admin' && $password === 'admin123') {
        $_SESSION['admin'] = true;
        header("Location: admin/index.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>

<div class="container mt-5" style="max-width: 500px;">
    <h2 class="text-center">Login Administrador</h2>

    <?php if($error): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Iniciar Sesión
        </button>

    </form>
</div>

<?php include 'templates/footer.php'; ?>
