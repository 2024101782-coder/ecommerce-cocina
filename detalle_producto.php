<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config/conexion.php';
include 'templates/header.php';

if (!isset($_GET['id'])) {
    die("Producto no encontrado.");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = $id AND is_active = 1";
$resultado = $conn->query($sql);

if ($resultado->num_rows == 0) {
    die("Producto no disponible.");
}

$producto = $resultado->fetch_assoc();
?>

<div class="container mt-5">
    <div class="row">

        <!-- Imagen -->
        <div class="col-md-6">
            <img src="assets/img/<?php echo $producto['image_url']; ?>"
                 class="img-fluid rounded shadow-sm"
                 alt="<?php echo $producto['name']; ?>">
        </div>

        <!-- Información -->
        <div class="col-md-6">
            <h2><?php echo $producto['name']; ?></h2>

            <p class="mt-3">
                <?php echo $producto['description']; ?>
            </p>

            <h3 class="text-success">
                S/ <?php echo number_format($producto['price'], 2); ?>
            </h3>

            <!-- Formulario para agregar al carrito con cantidad -->
            <form action="carrito.php" method="POST" class="mt-4">
                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

                <label for="cantidad" class="form-label">Cantidad:</label>
                <input type="number"
                       name="cantidad"
                       id="cantidad"
                       class="form-control"
                       value="1"
                       min="1"
                       required
                       style="width:120px;">

                <button type="submit" class="btn btn-success btn-lg mt-3">
                    Agregar al carrito
                </button>
            </form>

            <a href="productos.php" class="btn btn-secondary btn-lg mt-3">
                Volver
            </a>
        </div>
    </div>

    <!-- Feedback de comentarios -->
    <?php if (isset($_GET['comentario']) && $_GET['comentario'] == 'ok'): ?>
        <div class="alert alert-success mt-3">
            ✅ Comentario enviado correctamente.
        </div>
    <?php elseif (isset($_GET['comentario']) && $_GET['comentario'] == 'error'): ?>
        <div class="alert alert-danger mt-3">
            ❌ Ocurrió un error al enviar tu comentario.
        </div>
    <?php endif; ?>

    <!-- Comentarios -->
    <hr class="mt-5">
    <h4>Comentarios</h4>

    <?php if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0): ?>
        <div class="alert alert-warning mt-3">
            Debes iniciar sesión para dejar un comentario.
        </div>
    <?php else: ?>
        <form method="POST" action="guardar_comentario.php" class="mt-3">
            <input type="hidden" name="product_id" value="<?php echo $producto['id']; ?>">
            <div class="mb-3">
                <textarea name="comentario" class="form-control" rows="3" placeholder="Escribe tu comentario..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enviar comentario</button>
        </form>
    <?php endif; ?>

    <!-- Listado de comentarios -->
    <div class="mt-4">
        <?php
        require 'vendor/autoload.php'; // MongoDB
        $client = new MongoDB\Client("mongodb://localhost:27017");
        $collection = $client->ecommerce_reviews->comentarios;

        // Convertimos el cursor en array para evitar el error de rewind
        $comentariosCursor = $collection->find(
            ['product_id' => (int)$producto['id']],
            ['sort' => ['fecha' => -1]]
        );
        $comentarios = iterator_to_array($comentariosCursor);

        if (empty($comentarios)) {
            echo "<div class='alert alert-info'>No hay comentarios para este producto.</div>";
        } else {
	foreach ($comentarios as $c) {
	    echo "<div class='comentario-box'>";
	    echo "<div class='comentario-header'>" 
	         . htmlspecialchars($c['full_name']) 
	         . " (" . htmlspecialchars($c['email']) . ")</div>";
	    echo "<div class='comentario-fecha'>" 
	         . $c['fecha']->toDateTime()->format('Y-m-d H:i') 
	         . "</div>";
	    echo "<div class='comentario-texto'>" 
	         . htmlspecialchars($c['comentario']) 
	         . "</div>";
	    echo "</div>";
	}

        }
        ?>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
