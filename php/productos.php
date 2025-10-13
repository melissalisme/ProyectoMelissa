<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle del Producto | VLEB</title>
  <link rel="stylesheet" href="../css/productos.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
</head>
<body>
  <!-- ======= MENÚ SUPERIOR ======= -->
  <div class="menu">
    <div class="top-row">
      <form class="search">
        <input type="text" placeholder="Buscar productos..." />
        <button type="submit">Buscar</button>
      </form>

      <a href="#" class="logo">
        <img src="../img/Logos/VLEB-FINALBLANCO.png" alt="VLEB">
      </a>

      <div class="socials-1">
        <img src="../img/r1.svg" alt="">
        <img src="../img/r2.svg" alt="">
        <img src="../img/r3.svg" alt="">
      </div>
    </div>

    <nav class="navbar">
      <ul>
        <li><a href="#">INICIO</a></li>
        <li><a href="#">AYUDA</a></li>
        <li><a href="#">MAS SOBRE NOSOTROS</a></li>
        <li><a href="#">LIKES</a></li>
        <li><a href="#">CATEGORIAS</a></li>
        <li><a href="#" class="btn-Ingresar">INGRESAR</a></li>
      </ul>
    </nav>
  </div>

  
  <!-- ======= CATEGORÍA ======= -->
  <section class="categoria">
    <?php
      include('conexion.php');
      session_start();
      $id= $_GET['id'];
      $idEmpresa = $_GET['empresa'];
      $sqlEmpresa="SELECT nombreEmpresa FROM empresa WHERE idEmpresa=$idEmpresa";
      $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);
      while($row = mysqli_fetch_assoc($resultEmpresa)){
        $nombreEmpresa= $row['nombreEmpresa'];

      }  

      $sqlProducto = "SELECT * FROM producto WHERE idProducto = $id";
      $resultProduct= mysqli_query($conexion, $sqlProducto);
      
      while($fila = mysqli_fetch_assoc($resultProduct)){
      $nombreProducto= $fila['nombreProducto'];
      $descripcion= $fila['descripcion'];
      $precio= $fila['precio'];
      $stock= $fila['stock'];
      $foto= $fila['fotoProducto'];
      }
      ?>

    <?php 
    echo '<h2>'.$nombreEmpresa.'</h2>'
    ?>
  </section>

  <!-- ======= DETALLE DEL PRODUCTO ======= -->
  <main class="producto-detalle container">
    <div class="imagen-producto">
      <img src="DashboardEmpresa/imgproducto/<?php echo$foto ?>" alt="ABRIGO">
    </div>

    <div class="info-producto">
      <?php 
      echo '<h2>'.$nombreProducto.'</h2>'
      ?>
      
      <p class="precio">Bs. <?php echo$precio ?></p>
      <div class="cantidad">
        <span>Stock:</span>
        <label for="cantidad"><?php echo$stock ?></label>
      </div>
      <?php 
      echo '<p class="descripcion">'.$descripcion.'</p>';
      ?>


      <button class="btn-pedido">Realizar Pedido</button>
    </div>
      <!-- ======= REVIEWS ======= -->


  </main>

  <section class="reviews" id="reviews">
    <div class="middle-text">
      <h4> Nuestros Clientes</h4>
      <h2>Reseña de mis clientes</h2>
    </div>
  </section>

 <section class="reviews-content">
    <div class="box">
      <p>
        “Excelente calidad, los colores son hermosos y el material es muy cómodo.”
      </p>
      <div class="in-box">
        <div class="bxx-text">
          <h4>Carlos Arturo</h4>
          <h5>Food Blogger</h5>
          <div class="ratings">
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
          </div>
        </div>
      </div>
    </div>



    <div class="box">
      <p>
        “Excelente calidad, los colores son hermosos y el material es muy cómodo.”
      </p>
      <div class="in-box">
        
        <div class="bxx-text">
          <h4>Carlos Arturo</h4>
          <h5>Food Blogger</h5>
          <div class="ratings">
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
          </div>
        </div>
      </div>
    </div>


    <div class="box">
      <p>
        “Excelente calidad, los colores son hermosos y el material es muy cómodo.”
      </p>
      <div class="in-box">
        <div class="bxx-text">
          <h4>Carlos Arturo</h4>
          <h5>Food Blogger</h5>
          <div class="ratings">
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
            <a href="#"><i class="fa-solid fa-star"></i></i></a>
          </div>
        </div>
      </div>
    </div>

  </section>



  <!-- ======= FOOTER ======= -->
  <footer>
    <p>© 2025 VLEB | Todos los derechos reservados</p>
  </footer>
</body>
</html>
