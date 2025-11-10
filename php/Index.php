<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VLEP</title>
    <!--CSSSS-->
    <link rel="stylesheet" href="../css/Index5.css">

  <!---LIBRERIA PARA PONER SCRIPTS DE ALERTAS--->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">


    <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
</head>
<header class="header">
      <!-- IniciarSesion.php -->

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
<?php
if(isset($_GET['registro'])){ 
    if($_GET['registro']=="pendiente"){
    ?>
<script>
Swal.fire({
  icon: "success",
  title: "¡Gracias por registrarse!",
  html: '<p style="font-size: 18px;">Su cuenta ha sido recibida y se encuentra en revisión.<br>Por favor, vuelva a consultar en las próximas 24 horas.</p>',
  confirmButtonText: "Entendido",
  confirmButtonColor: '#3085d6',
});
</script>
<?php } 
}?>

      <a href="#" class="logo">
        <img src="../img/Logos/VLEB-FINALBLANCO.png" alt="MIPYME LOGO">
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




        //!MOSTRAR FOTO DE PERFIL
        if(isset($_SESSION['estado']) AND $_SESSION['estado']=="pendiente"){
            echo"Inicie Sesión";
        }else{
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
        }

            
        ?>
        </div>
    </div>

    <nav class="navbar">
      <ul>
        <li class="pestaña"><a href="Index.php">INICIO</a></li>
        <li class="pestaña"><a href="Categorias.php">PRODUCTOS</a></li>
        <li class="pestaña"><a href="#">EMPRESAS</a></li>
        <li class="pestaña"><a href="../html/Bienvenida.php">MÁS SOBRE NOSOTROS</a></li>
        <li><a href="IniciarSesion.php" class="btn-Ingresar">Ingresar</a></li>
      </ul>
    </nav>
  </div>

    <div class="header-content container">
        
        <div class="header-txt">
        <img class="iconoheader" src="../img/Logos/ISOTIPOFINAL.png" alt="">
        

        <p class="vlebdescrip">
        Descubre productos únicos y apoya a micro, pequeñas y medianas empresas de Bolivia.
        </p>
        <a href="#" class="btn-1">Información</a>
    </div>
        
    <div class="headerimg">
        <img class="logoheader" src="../img/Logos/LOGOFINAL.jpg" alt="">
    </div>

    </div>

    </header>
    <div class="categorias">
    <div class="container-carousel">
    <h2 class="CategoriasTitulo">Comprar por categoría</h2>
    <div class="carousel">


<?php
include("conexion.php");

// Función que procesa una categoría y devuelve la foto del producto con mayor promedio
function productoConMayorPromedio($conexion, $categoria) {
    $sqlSeleccionarCategoria = "SELECT * FROM `producto_categoria` WHERE idCategoria=$categoria";
    $resultadoSeleccionarCategoria = mysqli_query($conexion, $sqlSeleccionarCategoria);

    $productosIds = [];
    while($fila = mysqli_fetch_assoc($resultadoSeleccionarCategoria)){
        $productosIds[] = $fila['idProducto'];
    }

    if (!empty($productosIds)) {
        $ids = implode(",", $productosIds);
        $sqlCategoria = "SELECT * FROM producto WHERE idProducto IN ($ids) ORDER BY promedioResenas DESC LIMIT 1";
        $resultadoCategoria = mysqli_query($conexion, $sqlCategoria);

        if($producto = mysqli_fetch_assoc($resultadoCategoria)){
            
            $fotoCategoria = $producto['fotoProducto'];
            
            return $fotoCategoria;
        }
    } else {
        $fotoCategoria="";
    }
}

// Recorremos las categorías del 1 al 10 y creamos variables dinámicas
for($i = 1; $i <= 10; $i++) {
    $nombreVariable = "fotoCategoria" . $i; // nombre dinámico de la variable
    $$nombreVariable = productoConMayorPromedio($conexion, $i); // se crea $fotoCategoria1, $fotoCategoria2, etc.
}

?>






<!-------------------------------------------------CARD-->
        <div class="card">
            <a href="Categorias.php?categoria=1">
             <?php
        if(!empty($fotoCategoria1)){
            echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria1' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
            echo '<img src="DashboardEmpresaFormal/imgproducto/electronica.jpg" alt="Deportes" class="catimagen">';
        }
        ?>
                 
            </a>
            <h3 class="cattexto">Electrónica</h3>
           
            <h2 class="cattxtdescrip">Dispositivos electrónicos como teléfonos, computadoras, televisores, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
             <a href="Categorias.php?categoria=2">
                <?php
        if(!empty($fotoCategoria2)){
            echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria2' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
             echo '<img src="DashboardEmpresaFormal/imgproducto/ropa.jpg" alt="Deportes" class="catimagen">';
        }
        ?>
            </a>
            <h3 class="cattexto">Ropa y Accesorios</h3>
            <h2 class="cattxtdescrip">prendas de vestir, calzado, accesorios como joyas, relojes, etc.</h2>
        </div>
        <!--CARD-->
        <div class="card">
             <a href="Categorias.php?categoria=3">
                 <?php
        if(!empty($fotoCategoria3)){
            echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria3' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
            echo '<img src="DashboardEmpresaFormal/imgproducto/muebles.jpg" alt="Deportes" class="catimagen">';
        }
        ?>
            </a>
            <h3 class="cattexto">Hogar y Muebles</h3>
            <h2 class="cattxtdescrip"> artículos para el hogar, muebles, decoración, electrodomésticos, etc.4. Alimentos y Bebidas: productos </h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
             <a href="Categorias.php?categoria=4">
               <?php
        if(!empty($fotoCategoria4)){
            echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria4' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
             echo '<img src="DashboardEmpresaFormal/imgproducto/alimentos.jpg" alt="Deportes" class="catimagen">';
        }
        ?>
            </a>
            <h3 class="cattexto">Alimentos y Bebidas <?php echo$fotoCategoria4;?></h3>
            <h2 class="cattxtdescrip">Productos alimenticios, bebidas, vinos, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
             <a href="Categorias.php?categoria=5">
                 <?php
        if(!empty($fotoCategoria5)){
            echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria5' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
             echo '<img src="DashboardEmpresaFormal/imgproducto/belleza.jpg" alt="Deportes" class="catimagen">';
        }
        ?>
            </a>
            <h3 class="cattexto">Salud y Belleza</h3>
            <h2 class="cattxtdescrip">Productos de cuidado personal, cosméticos, productos de higiene, etc.</h2></a>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
             <a href="Categorias.php?categoria=6">
                <?php
                if(!empty($fotoCategoria6)){
                    echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria6' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                    echo '<img src="DashboardEmpresaFormal/imgproducto/Deportes.jpg" alt="Deportes" class="catimagen">';
                }
                ?>
            </a>
            <h3 class="cattexto">Deportes y Aire Libre</h3>
            <h2 class="cattxtdescrip">Artículos deportivos, equipo de camping, ropa y accesorios deportivos, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
             <a href="Categorias.php?categoria=7">
                 <?php
                if(!empty($fotoCategoria7)){
                    echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria7' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                     echo '<img src="DashboardEmpresaFormal/imgproducto/Juguetes.jpg" alt="Deportes" class="catimagen">';
                }
                ?>
                
            </a>
            <h3 class="cattexto">Juguetes y Juegos</h3>
            <h2 class="cattxtdescrip">Juguetes para niños, juegos de mesa, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <a href="Categorias.php?categoria=8">
                <?php
                if(!empty($fotoCategoria8)){
                    echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria8' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                    echo '<img src="DashboardEmpresaFormal/imgproducto/materialdeoficina.jpg" alt="Deportes" class="catimagen">';
                }
                ?>
            </a>
            <h3 class="cattexto">Libros y Material de Oficina</h3>
            <h2 class="cattxtdescrip">Libros, material de oficina, papel, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <a href="Categorias.php?categoria=9">
                <?php
                if(!empty($fotoCategoria9)){
                    echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria9' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                 echo '<img src="DashboardEmpresaFormal/imgproducto/automotriz.jpg" alt="Deportes" class="catimagen">';
                }
                ?>
            </a>
            <h3 class="cattexto">Automotriz</h3>
            <h2 class="cattxtdescrip">Accesorios y repuestos para vehículos, herramientas, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <a href="Categorias.php?categoria=10">
                <?php
                if(!empty($fotoCategoria10)){
                    echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria10' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                    echo '<img src="DashboardEmpresaFormal/imgproducto/viajes.jpg" alt="Deportes" class="catimagen">';
                }
                ?>
            </a>
            <h3 class="cattexto">Viajes y Servicios</h3>
            <h2 class="cattxtdescrip"></h2>
        </div>
<!---------------------------------------------CARD-->
    </div>
    </div>
</div>


 <section class="top-productos">
        <h2 class="heading-1">Mis Productos</h2>
        <div class="container-products">
            <!--PRODUCTO-->
<?php

        include('conexion.php');



$sqlProducto = "SELECT * FROM producto ";
$resultadoProducto = mysqli_query($conexion, $sqlProducto);

if ($resultadoProducto && $resultadoProducto->num_rows > 0) {
    while ($fila = $resultadoProducto->fetch_assoc()) {
        echo '<div class="card-product">';
        echo '<div class="container-img">';
        echo '<img src="DashboardEmpresaFormal/imgproducto/' . htmlspecialchars($fila['fotoProducto'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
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
        echo '<button class="btn-2">Más Información</button>';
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
</body>
</html>