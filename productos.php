<?php
include 'config/conexion.php';
include 'templates/header.php';

// Obtener categorías
$sqlCat = "SELECT * FROM categories ORDER BY name ASC";
$categorias = $conn->query($sqlCat);

// Detectar categoría seleccionada
$categoriaSeleccionada = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;

// Obtener productos filtrados
if ($categoriaSeleccionada > 0) {
    $sqlProd = "SELECT * FROM products 
                WHERE is_active = 1 
                AND category_id = $categoriaSeleccionada";
} else {
    $sqlProd = "SELECT * FROM products 
                WHERE is_active = 1";
}

$productos = $conn->query($sqlProd);
?>

<div class="container mt-4">
    <h1 class="text-center">Nuestros Productos</h1>

    <!-- Selector de categoría -->
    <form method="GET" class="mt-4 mb-4">
        <label class="form-label fw-bold">Filtrar por categoría:</label>
        <select name="categoria" class="form-select" style="max-width: 300px;" onchange="this.form.submit()">
            <option value="0">Todas las categorías</option>

            <?php while ($cat = $categorias->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>"
                    <?php echo ($categoriaSeleccionada == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <!-- Productos -->
    <div class="row mt-4">

        <?php if ($productos->num_rows == 0): ?>
            <div class="alert alert-warning">
                No hay productos en esta categoría.
            </div>
        <?php endif; ?>

        <?php while ($p = $productos->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="assets/img/<?php echo $p['image_url']; ?>"
                         class="card-img-top"
                         alt="<?php echo $p['name']; ?>"
                         style="height: 250px; object-fit: cover;">

                    <div class="card-body">
                        <h5 class="card-title"><?php echo $p['name']; ?></h5>
                        <p class="card-text"><?php echo $p['description']; ?></p>

                        <h4 class="text-success">
                            S/ <?php echo number_format($p['price'], 2); ?>
                        </h4>

                        <a href="detalle_producto.php?id=<?php echo $p['id']; ?>"
                           class="btn btn-primary mt-3">
                           Ver detalle
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

    </div>
</div>

<?php include 'templates/footer.php'; ?>
