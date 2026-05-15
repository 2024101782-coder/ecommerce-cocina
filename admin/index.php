<?php
include '../config/conexion.php';
include '../templates/header.php';

// Obtener totales
$totalProductos = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$productosActivos = $conn->query("SELECT COUNT(*) AS total FROM products WHERE is_active = 1")->fetch_assoc()['total'];
$totalCategorias = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$totalPedidos = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];

// Filtro de estado
$estado = isset($_GET['estado']) ? $_GET['estado'] : 'todos';

$condicion = "";
if ($estado !== 'todos') {
    $estado = $conn->real_escape_string($estado);
    $condicion = "WHERE status = '$estado'";
}

// Obtener pedidos filtrados
$pedidos = $conn->query("SELECT * FROM orders $condicion ORDER BY id DESC");
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Dashboard Administrador</h1>

    <div class="row text-center">

        <div class="col-md-3 mb-3">
            <div class="p-3 bg-primary text-white rounded shadow">
                <h4>Total Productos</h4>
                <p class="fs-3"><?php echo $totalProductos; ?></p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="p-3 bg-success text-white rounded shadow">
                <h4>Productos Activos</h4>
                <p class="fs-3"><?php echo $productosActivos; ?></p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="p-3 bg-warning text-dark rounded shadow">
                <h4>Categorías</h4>
                <p class="fs-3"><?php echo $totalCategorias; ?></p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="p-3 bg-danger text-white rounded shadow">
                <h4>Pedidos</h4>
                <p class="fs-3"><?php echo $totalPedidos; ?></p>
            </div>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="productos.php" class="btn btn-primary btn-lg">Gestionar Productos</a>
    </div>

    <hr class="my-5">

    <h2 class="mb-4">Listado de Pedidos</h2>

    <!-- Filtro de estado -->
    <form method="GET" class="mb-4">
        <label class="fw-bold">Filtrar por estado:</label>
        <select name="estado" class="form-select" style="max-width: 300px;" onchange="this.form.submit()">
            <option value="todos" <?php echo ($estado === 'todos') ? 'selected' : ''; ?>>Todos</option>
            <option value="pendiente" <?php echo ($estado === 'pendiente') ? 'selected' : ''; ?>>Pendientes</option>
            <option value="entregado" <?php echo ($estado === 'entregado') ? 'selected' : ''; ?>>Entregados</option>
            <option value="cancelado" <?php echo ($estado === 'cancelado') ? 'selected' : ''; ?>>Cancelados</option>
        </select>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>User ID</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Dirección</th>
                </tr>
            </thead>
            <tbody>

                <?php if ($pedidos->num_rows == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center">No hay pedidos para este estado.</td>
                    </tr>
                <?php else: ?>
                    <?php while ($p = $pedidos->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $p['id']; ?></td>
                            <td><?php echo $p['customer_name']; ?></td>
                            <td><?php echo $p['user_id']; ?></td>
                            <td>S/ <?php echo number_format($p['total_amount'], 2); ?></td>
                            <td><?php echo ucfirst($p['status']); ?></td>
                            <td><?php echo $p['shipping_address']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php include '../templates/footer.php'; ?>
