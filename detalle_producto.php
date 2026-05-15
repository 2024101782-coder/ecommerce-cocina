<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
</div>

<?php include 'templates/footer.php'; ?>
