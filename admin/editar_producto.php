<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/conexion.php';
include '../templates/header.php';

if (!isset($_GET['id'])) {
    die("Producto no válido.");
}

$id = intval($_GET['id']);

/* Guardar cambios */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $category_id = intval($_POST['category_id']);
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $is_active = intval($_POST['is_active']);

    $sql_update = "UPDATE products SET
                    category_id = '$category_id',
                    name = '$name',
                    description = '$description',
                    price = '$price',
                    is_active = '$is_active',
                    updated_at = NOW()
                   WHERE id = $id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<div class='container mt-3'><div class='alert alert-success'>Producto actualizado correctamente.</div></div>";
    } else {
        echo "<div class='container mt-3'><div class='alert alert-danger'>Error: " . $conn->error . "</div></div>";
    }
}

/* Obtener producto */
$sql = "SELECT * FROM products WHERE id = $id";
$resultado = $conn->query($sql);

if ($resultado->num_rows == 0) {
    die("Producto no encontrado.");
}

$producto = $resultado->fetch_assoc();

/* Obtener categorías */
$categorias = $conn->query("SELECT * FROM categories");
?>

<div class="container mt-5">
    <h2>Editar Producto</h2>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select name="category_id" class="form-control" required>

                <?php while($cat = $categorias->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>"
                        <?php if($cat['id'] == $producto['category_id']) echo 'selected'; ?>>
                        <?php echo $cat['name']; ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" 
                   name="name" 
                   class="form-control"
                   value="<?php echo htmlspecialchars($producto['name']); ?>" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" class="form-control" required><?php echo htmlspecialchars($producto['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" 
                   step="0.01" 
                   name="price" 
                   class="form-control"
                   value="<?php echo $producto['price']; ?>" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select name="is_active" class="form-control">
                <option value="1" <?php if($producto['is_active']) echo 'selected'; ?>>
                    Activo
                </option>
                <option value="0" <?php if(!$producto['is_active']) echo 'selected'; ?>>
                    Inactivo
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Guardar Cambios
        </button>

        <a href="productos.php" class="btn btn-secondary">
            Volver
        </a>

    </form>
</div>

<?php include '../templates/footer.php'; ?>
