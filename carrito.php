k<?php
session_start();

include 'config/conexion.php';
include 'templates/header.php';

/* Crear carrito si no existe */
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/* Agregar producto desde detalle_producto.php (POST con cantidad) */
if (isset($_POST['id'])) {
    $id_producto = intval($_POST['id']);
    $cantidad = intval($_POST['cantidad']);

    if ($cantidad < 1) $cantidad = 1;

    if (isset($_SESSION['carrito'][$id_producto])) {
        $_SESSION['carrito'][$id_producto] += $cantidad;
    } else {
        $_SESSION['carrito'][$id_producto] = $cantidad;
    }
}

/* Compatibilidad con enlaces antiguos tipo carrito.php?add=3 */
if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + 1;
}

/* Disminuir cantidad */
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]--;
        if ($_SESSION['carrito'][$id] <= 0) {
            unset($_SESSION['carrito'][$id]);
        }
    }
}

/* Eliminar producto */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    unset($_SESSION['carrito'][$id]);
}

$total = 0;
?>

<div class="container mt-5">
    <h2 class="mb-4">Carrito de Compras</h2>

    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="alert alert-info">
            Tu carrito está vacío.
        </div>

        <a href="productos.php" class="btn btn-primary">
            Ver productos
        </a>

    <?php else: ?>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>

            <?php
            foreach ($_SESSION['carrito'] as $id => $cantidad):
                $sql = "SELECT * FROM products WHERE id = $id";
                $resultado = $conn->query($sql);
                $producto = $resultado->fetch_assoc();

                $subtotal = $producto['price'] * $cantidad;
                $total += $subtotal;
            ?>

                <tr>
                    <td><?php echo $producto['name']; ?></td>

                    <td>S/ <?php echo number_format($producto['price'], 2); ?></td>

                    <td>
                        <a href="carrito.php?remove=<?php echo $id; ?>"
                           class="btn btn-sm btn-danger">-</a>

                        <span class="mx-2"><?php echo $cantidad; ?></span>

                        <a href="carrito.php?add=<?php echo $id; ?>"
                           class="btn btn-sm btn-success">+</a>
                    </td>

                    <td>S/ <?php echo number_format($subtotal, 2); ?></td>

                    <td>
                        <a href="carrito.php?delete=<?php echo $id; ?>"
                           class="btn btn-sm btn-outline-danger">
                           Eliminar
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

        <h4 class="text-end">
            Total: <span class="text-success">S/ <?php echo number_format($total, 2); ?></span>
        </h4>

        <div class="mt-4">
            <a href="productos.php" class="btn btn-secondary">
                Seguir comprando
            </a>

            <a href="checkout.php" class="btn btn-primary">
                Finalizar compra
            </a>
        </div>

    <?php endif; ?>
</div>

<?php include 'templates/footer.php'; ?>

