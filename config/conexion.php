<?php
$host = "127.0.0.1";
$usuario = "ecomuser";
$contrasena = "123456";
$basedatos = "ecommerce_db";

$conn = new mysqli($host, $usuario, $contrasena, $basedatos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
