<?php
require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    $manager = new MongoDB\Driver\Manager($_ENV['MONGO_URI']);

    // Insertar un documento de prueba
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert(['mensaje' => 'Prueba desde PHP']);
    $manager->executeBulkWrite($_ENV['MONGO_DB'] . '.' . $_ENV['MONGO_COLLECTION'], $bulk);

    // Leer documentos
    $query = new MongoDB\Driver\Query([]);
    $cursor = $manager->executeQuery($_ENV['MONGO_DB'] . '.' . $_ENV['MONGO_COLLECTION'], $query);

    foreach ($cursor as $doc) {
        echo "Documento: " . json_encode($doc) . "<br>";
    }

} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
