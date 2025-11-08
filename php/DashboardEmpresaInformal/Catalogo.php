<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel con Sidebar</title>
  <link rel="stylesheet" href="../../css/DashboardEmpresa/Catalogo.css">
  <!-- Line Awesome para iconos -->
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">


<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />

</head>
<body>
<?php
                    session_start();
                    include('../conexion.php');


                   
                    
                    $fotoPerfil=$_SESSION['fotoPerfil'];
                    ?>
  <!-- Sidebar -->
  <input type="checkbox" id="menu-toggle">
  <div class="sidebar">
    <div class="side-header">
      <h3 class="logo">MI<span>PYME</span></h3>
    </div>

    <div class="side-content">
      <div class="profile">
        <img class="profile-img" src="../images/<?php echo $fotoPerfil; ?>" alt="Perfil"> 
        <h4>Eva Garcia</h4>
        <a href="#">Editar Perfil</a>
      </div>

      <div class="side-menu">
        <ul>
            <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
             <li><a href="PerEmpresa.php""><span class="las la-home"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosEmpresa.php" ><span class="las la-user-alt"></span><small>Informacion de la Empresa</small></a></li>
            <li><a href="Catalogo.php"class="active"><span class="las la-shopping-cart"></span><small>Catalogo</small></a></li>
            <li><a href="InventarioEmpresa.php"><span class="las la-clipboard-list"></span><small>Inventario</small></a></li>
            <li><a href="RegistroInv.php"><span class="las la-edit"></span><small>Registrar</small></a></li>
            
        </ul>
      </div>
    </div>
  </div>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="main-content">
    <header>
      <div class="header-content">
        <label for="menu-toggle" class="menu-icon">
          <span class="las la-bars"></span>
        </label>
        <div class="header-menu">
          <div class="user">
            <span class="las la-power-off"></span>
            <span><a href="../CerrarSesion.php">Salir</a></span>
          </div>
        </div>
      </div>
    </header>

    <main>
       <section class="top-productos">
        <h2 class="heading-1">Mis Productos</h2>
        <div class="container-products">
            <!--PRODUCTO-->
<?php

        include('../conexion.php');

if (!isset($_SESSION['idEmpresa'])) {
    die("Error: No se encontró la sesión de la empresa.");
}
$idEmpresa = intval($_SESSION['idEmpresa']);

$sqlProducto = "SELECT * FROM producto WHERE idEmpresa = $idEmpresa";
$resultadoProducto = mysqli_query($conexion, $sqlProducto);

if ($resultadoProducto && $resultadoProducto->num_rows > 0) {
    while ($fila = $resultadoProducto->fetch_assoc()) {
        echo '<div class="card-product">';
        echo '<div class="container-img">';
        echo '<img src="../DashboardEmpresaFormal/imgproducto/' . htmlspecialchars($fila['fotoProducto'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
        echo '<div class="button-group">';
        echo '<span><i class="fa-regular fa-eye"></i></span>';
        echo '<span><i class="fa-regular fa-heart"></i></span>';
        echo '<span><i class="fa-solid fa-code-compare"></i></span>';
        echo '</div>';
        echo '</div>';
        echo '<div class="content-card-product">';
        echo '<div class="stars">';
        echo '<i class="fa-solid fa-star"></i>';
        echo '<i class="fa-solid fa-star"></i>';
        echo '<i class="fa-solid fa-star"></i>';
        echo '<i class="fa-solid fa-star"></i>';
        echo '<i class="fa-regular fa-star"></i>';
        echo '</div>';
        echo '<p class="descripproduct">' . htmlspecialchars($fila['descripcion'], ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<h3>' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '</h3>';
        echo '<button class="btn-1">Más Información</button>';
        echo '<p class="price">' . number_format($fila['precio'], 2) . ' Bs.</p>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo "<p>No se encontraron productos.</p>";
}
?>


        </div>
    </section>
    </main>
  </div>

</body>
</html>
