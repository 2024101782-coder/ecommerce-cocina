
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/conexion.php';

if (!isset($_GET['id'])) {
    die("ID no válido.");
}

$id = intval($_GET['id']);

$sql = "UPDATE products 
        SET is_active = 0,
            updated_at = NOW()
        WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: productos.php");
    exit;
} else {
    echo "Error al desactivar producto: " . $conn->error;
}
?>
