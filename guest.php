<?php
session_start();

// Configurar sesión como invitado
$_SESSION['user_id'] = 0;
$_SESSION['full_name'] = "Invitado";
$_SESSION['email'] = null;
$_SESSION['role_id'] = null;

// Redirigir a productos.php
header("Location: productos.php?guest=ok");
exit;
