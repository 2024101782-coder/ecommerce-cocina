<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php 
include 'config/conexion.php';
include 'templates/header.php'; 

// Obtener los 3 productos más baratos
$sqlPromo = "SELECT * FROM products WHERE is_active = 1 ORDER BY price ASC LIMIT 3";
$promos = $conn->query($sqlPromo);
?>

<div class="container mt-4">
    <h1 class="text-center">Tienda de Utensilios de Cocina</h1>
    <p class="text-center">Bienvenido a nuestra tienda</p>

    <!-- ============================
         SECCIÓN DE PROMOCIONES
    ============================= -->
    <div class="container mt-5">
        <h2 class="text-center text-warning mb-4">
            ⭐ Aprovecha la promoción ⭐
        </h2>

        <p class="text-center text-light mb-5">
            Los mejores precios de hoy, seleccionados para ti.
        </p>

        <div class="row">
            <?php while($p = $promos->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card promo-card h-100 shadow-lg">
                        <img src="assets/img/<?php echo $p['image_url']; ?>"
                             class="card-img-top"
                             alt="<?php echo $p['name']; ?>"
                             style="height: 250px; object-fit: cover;">

                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $p['name']; ?></h5>

                            <p class="card-text">
                                <?php echo $p['description']; ?>
                            </p>

                            <h4 class="text-success fw-bold">
                                S/ <?php echo number_format($p['price'], 2); ?>
                            </h4>

                            <a href="detalle_producto.php?id=<?php echo $p['id']; ?>"
                               class="btn btn-primary mt-3">
                               Ver producto
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

</div>

<?php include 'templates/footer.php'; ?>
