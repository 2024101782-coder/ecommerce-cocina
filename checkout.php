<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/conexion.php';
include 'templates/header.php';

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    echo "<div class='container mt-5'>
            <div class='alert alert-warning'>
                Tu carrito está vacío.
            </div>
          </div>";

    include 'templates/footer.php';
    exit;
}

/* Calcular total */
$total = 0;

foreach ($_SESSION['carrito'] as $id => $cantidad) {
    $sql = "SELECT * FROM products WHERE id = $id";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();
        $subtotal = $producto['price'] * $cantidad;
        $total += $subtotal;
    } else {
        die("Producto no encontrado ID: $id");
    }
}

/* Procesar pedido */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = $conn->real_escape_string($_POST['nombre']);
    $direccion = $conn->real_escape_string($_POST['direccion']);

    /* Insertar orden principal */
    $sql_order = "INSERT INTO orders (
                    customer_name,
                    shipping_address,
                    total_amount,
                    status,
                    created_at
                  ) VALUES (
                    '$nombre',
                    '$direccion',
                    '$total',
                    'Pendiente',
                    NOW()
                  )";

    if ($conn->query($sql_order)) {

        $order_id = $conn->insert_id;

        /* Insertar productos del pedido y actualizar stock */
        foreach ($_SESSION['carrito'] as $id => $cantidad) {

            $sql_producto = "SELECT * FROM products WHERE id = $id";
            $resultado_producto = $conn->query($sql_producto);

            if ($resultado_producto && $resultado_producto->num_rows > 0) {
                $producto = $resultado_producto->fetch_assoc();
                $precio_unitario = $producto['price'];

                // Insertar item en order_items
                $sql_item = "INSERT INTO order_items (
                                order_id,
                                product_id,
                                quantity,
                                unit_price
                             ) VALUES (
                                '$order_id',
                                '$id',
                                '$cantidad',
                                '$precio_unitario'
                             )";

                if (!$conn->query($sql_item)) {
                    die("Error en order_items: " . $conn->error);
                }

                // Actualizar stock del producto
                $sql_update_stock = "UPDATE products 
                                     SET stock = stock - $cantidad 
                                     WHERE id = $id AND stock >= $cantidad";
                if (!$conn->query($sql_update_stock)) {
                    die("Error al actualizar stock: " . $conn->error);
                }

            } else {
                die("Producto no encontrado ID: $id");
            }
        }

        /* Vaciar carrito */
        $_SESSION['carrito'] = [];

        echo "<div class='container mt-5'>
                <div class='alert alert-success'>
                    Gracias <strong>$nombre</strong>, tu pedido fue registrado correctamente.<br>
                    Dirección de entrega: $direccion<br>
                    Número de pedido: #$order_id<br>
                    El stock de los productos ha sido actualizado.
                </div>
                <a href='index.php' class='btn btn-primary'>
                    Volver al inicio
                </a>
              </div>";

        include 'templates/footer.php';
        exit;

    } else {
        die("Error en orders: " . $conn->error);
    }
}
?>

<div class="container mt-5">
    <h2>Finalizar Compra</h2>

    <h4 class="mt-4">Resumen del Pedido</h4>

    <ul class="list-group mb-4">
        <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>
            <?php
            $sql = "SELECT * FROM products WHERE id = $id";
            $resultado = $conn->query($sql);
            $producto = $resultado->fetch_assoc();
            $subtotal = $producto['price'] * $cantidad;
            ?>
            <li class="list-group-item d-flex justify-content-between">
                <?php echo $producto['name']; ?> (x<?php echo $cantidad; ?>)
                <span>S/ <?php echo number_format($subtotal, 2); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <h4 class="text-success">
        Total: S/ <?php echo number_format($total, 2); ?>
    </h4>

    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección de Entrega</label>
            <textarea name="direccion" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Confirmar Pedido
        </button>
    </form>
</div>

<?php include 'templates/footer.php'; ?>
