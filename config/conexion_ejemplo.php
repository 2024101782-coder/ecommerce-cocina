<?php
$host = "127.0.0.1";
$usuario = "user";
$contrasena = "contraUser";
$basedatos = "piñitaDB";

$conn = new mysqli($host, $usuario, $contrasena, $basedatos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
