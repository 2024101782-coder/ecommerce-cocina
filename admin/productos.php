<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/conexion.php';
include '../templates/header.php';

$sql = "SELECT p.*, c.name AS categoria
        FROM products p
        JOIN categories c ON p.category_id = c.id";

$resultado = $conn->query($sql);
?>

<div class="container mt-5">
    <h2>Panel Administrador - Productos</h2>

    <a href="agregar_producto.php" class="btn btn-success mb-3">
        Agregar Producto
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Activo</th>
		<th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php while($producto = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $producto['id']; ?></td>
                <td><?php echo $producto['name']; ?></td>
                <td><?php echo $producto['categoria']; ?></td>
                <td>S/ <?php echo number_format($producto['price'], 2); ?></td>
                <td>
    		<?php echo $producto['is_active'] ? 'Sí' : 'No'; ?>
		</td>

		<td>
		    <a href="editar_producto.php?id=<?php echo $producto['id']; ?>" 
		       class="btn btn-warning btn-sm">
		       Editar
		    </a>

   		    <a href="desactivar_producto.php?id=<?php echo $producto['id']; ?>" 
		       class="btn btn-danger btn-sm"
      		       onclick="return confirm('¿Desactivar producto?');">
      		       Desactivar
   		    </a>
		</td>
            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>
</div>

<?php include '../templates/footer.php'; ?>
