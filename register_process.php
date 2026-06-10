<?php
session_start();
require 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO app_users (role_id, full_name, email, password_hash, phone, address, created_at, updated_at)
            VALUES (2, ?, ?, ?, ?, ?, NOW(), NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $full_name, $email, $password, $phone, $address);

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email'] = $email;
        $_SESSION['role_id'] = 2;

        header("Location: productos.php?registro=ok");
        exit;
    } else {
        header("Location: register.php?error=1");
        exit;
    }
}
