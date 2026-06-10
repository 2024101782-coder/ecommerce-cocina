<?php
session_start();

// Destruir toda la sesión actual
session_unset();
session_destroy();

// Reiniciar como invitado
session_start();
$_SESSION['user_id']   = 0;
$_SESSION['full_name'] = "Invitado";
$_SESSION['email']     = null;
$_SESSION['role_id']   = null;

// Redirigir a productos.php como invitado
header("Location: productos.php?logout=ok");
exit;
