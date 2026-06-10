<?php
session_start();
require 'vendor/autoload.php'; // MongoDB

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0) {
    header("Location: productos.php?error=login_required");
    exit;
}

$product_id = intval($_POST['product_id']);
$comentario = trim($_POST['comentario']);

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->ecommerce_reviews->comentarios;

$collection->insertOne([
    'product_id' => $product_id,
    'user_id'    => $_SESSION['user_id'],
    'full_name'  => $_SESSION['full_name'],
    'email'      => $_SESSION['email'],
    'comentario' => $comentario,
    'fecha'      => new MongoDB\BSON\UTCDateTime()
]);

header("Location: detalle_producto.php?id=$product_id&comentario=ok");
exit;
?>
