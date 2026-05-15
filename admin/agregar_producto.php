<?php
include '../config/conexion.php';
include '../templates/header.php';

/* Guardar producto */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $category_id = intval($_POST['category_id']);
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);

    $sql = "INSERT INTO products (
                category_id,
                name,
                description,
                price,
                image_url,
                is_active,
                created_at,
                updated_at
            ) VALUES (
                '$category_id',
                '$name',
                '$description',
                '$price',
                'default.jpg',
                1,
                NOW(),
                NOW()
            )";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='container mt-3'><div class='alert alert-success'>Producto agregado correctamente.</div></div>";
    } else {
        echo "<div class='container mt-3'><div class='alert alert-danger'>Error: " . $conn->error . "</div></div>";
    }
}

/* Obtener categorías */
$categorias = $conn->query("SELECT * FROM categories");
?>

<div class="container mt-5">
    <h2>Agregar Nuevo Producto</h2>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select name="category_id" class="form-control" required>
                <option value="">Seleccione una categoría</option>

                <?php while($cat = $categorias->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>">
                        <?php echo $cat['name']; ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre del Producto</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio (S/)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            Guardar Producto
        </button>

        <a href="productos.php" class="btn btn-secondary">
            Volver
        </a>

    </form>
</div>

<?php include '../templates/footer.php'; ?>
