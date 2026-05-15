<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Cocina</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Ecommerce Cocina</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto">

   		 <li class="nav-item">
   		     <a class="nav-link" href="/ecommerce-cocina/index.php">
        		 Inicio
        	     </a>
   		 </li>

   		 <li class="nav-item">
   		     <a class="nav-link" href="/ecommerce-cocina/productos.php">
           		 Productos
       		     </a>
   		 </li>

		<li class="nav-item">
		     <a class="nav-link" href="/ecommerce-cocina/carrito.php">
			 Ver carrito
		     </a>
		</li>

   		 <?php if(isset($_SESSION['admin'])): ?>

       		     <li class="nav-item">
           		 <a class="nav-link" href="/ecommerce-cocina/admin/productos.php">
               		     Panel Admin
           		 </a>
       		     </li>

	             <li class="nav-item">
            		  <a class="nav-link text-danger" href="/ecommerce-cocina/logout.php">
               		      Cerrar Sesión
           		  </a>
       		     </li>

   		 <?php else: ?>

       		     <li class="nav-item">
           		  <a class="nav-link" href="/ecommerce-cocina/login.php">
              		      Login Admin
           		  </a>
       		     </li>

  		  <?php endif; ?>

	      </ul>
        </div>
    </div>
</nav>
