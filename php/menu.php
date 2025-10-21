<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/menu.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Document</title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

</head>
<body>
 <div class="menu">
    <div class="top-row">
        <form class="search" role="search" aria-label="Buscar en VLEB" method="get"  action="Categorias.php">
            <input type="search" placeholder="Buscar productos…" name="busqueda" value="<?php echo $_REQUEST['nombre'] ?? ''; ?>">
            <input type="hidden" name="modulo" value="productos">
            <button type="submit">Buscar</button>
        </form> 
        <?php
         
         
            include("conexion.php"); // tu conexión a la base de datos
                // Verificamos si se envió el formulario
                if(isset($_GET['busqueda']) && !empty(trim($_GET['busqueda']))){
                    
                    $busqueda = $_GET['busqueda'];

                    // Evitamos inyección SQL usando mysqli_real_escape_string
                    $busqueda_safe = mysqli_real_escape_string($conexion, $busqueda);

                    // Consulta para buscar por nombreProducto o descripcion
                    $sql = "SELECT * FROM producto 
                            WHERE nombreProducto LIKE '%$busqueda_safe%' 
                            OR descripcion LIKE '%$busqueda_safe%'";

                    $resultado = mysqli_query($conexion, $sql);

                    if($resultado && $resultado->num_rows > 0){
                        echo "<h3>Resultados encontrados:</h3>";
                        while($fila = mysqli_fetch_assoc($resultado)){
                            // Imprime solo el nombre del producto
                            echo "<p>Producto: " . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . "</p>";
                        }
                    } else {
                        echo "<p>No se encontró ningún producto con '$busqueda'.</p>";
                    }
                }

            $conexion->close();
            ?>

      <a href="#" class="logo">
        <img src="../img/Logos/VLEB-FINALBLANCO.png" alt="VLEB">
      </a>

      <div class="socials-1">
        <img src="../img/r1.svg" alt="">
        <img src="../img/r2.svg" alt="">
        <img src="../img/r3.svg" alt="" class="socialfinal">
    
        
      </div>
      <div class="bx-img">
        <?php
        include("conexion.php");
        session_start();
            if(isset($_SESSION['fotoPerfil'])){
                $fotousuario= $_SESSION['fotoPerfil'];


                if(isset($_SESSION['tipoEmpresa'])){

                    if($_SESSION['tipoEmpresa']=="formal"){
                        echo'<a href="DashboardEmpresaFormal/PerEmpresa.php">';
                        echo'<img class="avatar" src="images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                    }elseif($_SESSION['tipoEmpresa']=="informal"){
                      echo'<a href="DashboardEmpresaInformal/PerEmpresa.php">';
                        echo'<img class="avatar" src="images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                    }


                }elseif(isset($_SESSION['tipoAdmin'])){
                        
                        echo'<a href="DashboardAdminEmpleado/PerAdmin.php">';
                        echo'<img class="avatar" src="images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                }else{
                    echo'<a href="DashboardConsumidor/PerfilUsuarioMio.php">';
                        echo'<img class="avatar" src="images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                }
            }
        ?>
        </div>
    </div>

    <nav class="navbar">
      <ul>
        <li class="pestaña"><a href="Index.php">INICIO</a></li>
        <li class="pestaña"><a href="#">AYUDA</a></li>
        <li class="pestaña"><a href="../html/Bienvenida.html">MAS SOBRE NOSOTROS</a></li>
        <li class="pestaña"><a href="#">EMPRESAS</a></li>
        <li class="pestaña"><a href="Categorias.php">CATEGORIAS</a></li>
        <li><a href="IniciarSesion.php" class="btn-Ingresar">Ingresar</a></li>
      </ul>
    </nav>
  </div>

</body>
</html>
