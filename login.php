<?php
session_start();
include 'config/conexion.php'; // conexión a MariaDB
include 'templates/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];   // correo
    $password = $_POST['password']; // contraseña

    // Buscar usuario en la BD
    $sql = "SELECT * FROM app_users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Comparar contraseña en texto plano
        if ($password === $row['password_hash']) {
            // Guardar sesión
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['email']     = $row['email'];
            $_SESSION['role_id']   = $row['role_id'];

            // Si es admin (role_id = 1) → redirigir a panel admin
            if ($row['role_id'] == 1) {
                $_SESSION['admin'] = true;
                header("Location: admin/index.php");
                exit;
            } else {
                // Cliente normal → redirigir a productos
                header("Location: productos.php");
                exit;
            }
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>

<div class="container mt-5" style="max-width: 500px;">
    <h2 class="text-center">Login</h2>

    <?php if($error): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Correo</label>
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
