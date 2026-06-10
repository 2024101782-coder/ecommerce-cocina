<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    // Conexión usando la URI del .env
    $manager = new MongoDB\Driver\Manager($_ENV['MONGO_URI']);

    echo "✅ Conexión exitosa a MongoDB<br>";
    echo "Base de datos: " . $_ENV['MONGO_DB'] . "<br>";
    echo "Colección: " . $_ENV['MONGO_COLLECTION'] . "<br>";
} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}
