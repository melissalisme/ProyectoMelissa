<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VLEP</title>
    <!--CSSSS-->
    <link rel="stylesheet" href="../css/Bienvenida3.css">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">


    <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
</head>
<header class="header">
   


<div class="menu">
  
            <div class="top-row">
                <form class="search" role="search" aria-label="Buscar en VLEB" method="get"  action="Categorias.php">
                    <input type="search" placeholder="Buscar productos…" name="busqueda" value="<?php echo $_REQUEST['nombre'] ?? ''; ?>">
                    <input type="hidden" name="modulo" value="productos">
                    <button type="submit">Buscar</button>
                </form> 
                <a href="#" class="logo">
                <img src="../img/Logos/VLEB-FINALBLANCO.png" alt="VLEB">
                </a>
                <div class="socials-1">
                    <img src="../img/r1.svg" alt="">
                    <img src="../img/r2.svg" alt="">
                    <img src="../img/r3.svg" alt="" class="socialfinal">
                </div>
                <div class="bx-img">



<!----------------------------------------------------------FOTO DE PERFIL-------------------------------------------------->
<!----------------------------------------------------------FOTO DE PERFIL---------------------------------------------------------->
<!----------------------------------------------------------FOTO DE PERFIL-------------------------------------------------->
<!----------------------------------------------------------FOTO DE PERFIL-------------------------------------------------->
                           <?php
        include("../php/conexion.php");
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
                        echo'<img class="avatar" src="../php/images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                    }elseif($_SESSION['tipoEmpresa']=="informal"){
                      echo'<a href="DashboardEmpresaInformal/PerEmpresa.php">';
                        echo'<img class="avatar" src="../php/images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                    }


                }elseif(isset($_SESSION['tipoAdmin'])){
                        
                        echo'<a href="DashboardAdminEmpleado/PerAdmin.php">';
                        echo'<img class="avatar" src="../php/images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                }elseif(isset($_SESSION['usuario'])){
                    echo'<a href="DashboardConsumidor/PerfilUsuarioMio.php">';
                        echo'<img class="avatar" src="../php/images/'.$fotousuario.'" alt="img-avatar">';
                        echo"</a>";
                }
            }
        }

            
        ?>
                </div>
            </div>

            <nav class="navbar">
                <ul>
                    <li class="pestaña"><a href="../php/Index.php">INICIO</a></li>
                    <li class="pestaña"><a href="../php/Categorias.php">PRODUCTOS</a></li>
                    <li class="pestaña"><a href="#">EMPRESAS</a></li>
                    <li class="pestaña"><a href="../html/Bienvenida.php">MAS SOBRE NOSOTROS</a></li>
                    <li><a href="../php/IniciarSesion.php" class="btn-Ingresar">Ingresar</a></li>
                </ul>
            </nav>
        </div>

  
<!--HASTA AQUI-->
    <div class="header-content-row">
    <div class="header-content container">
        <h1>Bienvenido a V.L.E.P.</h1>
        <div class="header-txt">
            <p class="vlebdescrip">
                Somos <strong>V.L.E.P.</strong> una plataforma que impulsa a las microempresas paceñas, conectando emprendedores con compradores de forma rápida y sencilla.
            </p>
        </div>
    </div>
    <div class="header-content container">
            <h1>¿Qué Hacemos?</h1>
            <div class="header-txt">
            <p class="vlebdescrip">
                Ayudamos a mostrar y localizar productos mediante filtros inteligentes, mejorando la visibilidad y las ventas de los negocios locales.
            </p>
        </div>
    </div>
</div>
         <div class="header-content container card-video-destacada">
    <h1>VLEB</h1>
    <div class="header-txt">
        <p class="vlebdescrip">
            Descubre productos únicos y apoya a microempresas locales de La Paz.
        </p>
    </div>
    <div class="headerimg">
        <video controls class="video-destacado" poster="../img/poster-video.jpg">
            <source src="../videos/vleb-presentacion.mp4" type="video/mp4">
            Tu navegador no soporta la reproducción de video.
        </video>
    </div>
    <div class="boton-informacion">
        <a href="#" class="btn-1">Información</a>
    </div>
</div>






<?php
include("../php/conexion.php");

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
        $fotoCategoria="h";
    }
}

// Recorremos las categorías del 1 al 10 y creamos variables dinámicas
for($i = 1; $i <= 10; $i++) {
    $nombreVariable = "fotoCategoria" . $i; // nombre dinámico de la variable
    $$nombreVariable = productoConMayorPromedio($conexion, $i); // se crea $fotoCategoria1, $fotoCategoria2, etc.
}

?>










    
    </header>
    <div class="categorias">
    <div class="container-carousel">
    <h2 class="CategoriasTitulo">Comprar por categoría</h2>
    <div class="carousel">

<!-------------------------------------------------CARD-->
        <div class="card">
            <a href="Categorias.php?categoria=1">
             <?php
        if(!empty($fotoCategoria1)){
            echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria1' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
            echo '<img src="../php/DashboardEmpresaFormal/imgproducto/electronica.jpg" alt="Deportes" class="catimagen">';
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
            echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria2' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
             echo '<img src="../php/DashboardEmpresaFormal/imgproducto/ropa.jpg" alt="Deportes" class="catimagen">';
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
            echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria3' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
            echo '<img src="../php/DashboardEmpresaFormal/imgproducto/muebles.jpg" alt="Deportes" class="catimagen">';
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
            echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria4' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
             echo '<img src="../php/DashboardEmpresaFormal/imgproducto/alimentos.jpg" alt="Deportes" class="catimagen">';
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
            echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria5' alt='Producto con mayor promedio'class='catimagen'>";
        } else {
             echo '<img src="../php/DashboardEmpresaFormal/imgproducto/belleza.jpg" alt="Deportes" class="catimagen">';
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
                    echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria6' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                    echo '<img src="../php/DashboardEmpresaFormal/imgproducto/Deportes.jpg" alt="Deportes" class="catimagen">';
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
                    echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria7' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                     echo '<img src="../php/DashboardEmpresaFormal/imgproducto/Juguetes.jpg" alt="Deportes" class="catimagen">';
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
                    echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria8' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                    echo '<img src="../php/DashboardEmpresaFormal/imgproducto/materialdeoficina.jpg" alt="Deportes" class="catimagen">';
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
                    echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria9' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                 echo '<img src="../php/DashboardEmpresaFormal/imgproducto/automotriz.jpg" alt="Deportes" class="catimagen">';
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
                    echo "<img src='../php/DashboardEmpresaFormal/imgproducto/$fotoCategoria10' alt='Producto con mayor promedio'class='catimagen'>";
                } else {
                    echo '<img src="../php/DashboardEmpresaFormal/imgproducto/viajes.jpg" alt="Deportes" class="catimagen">';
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
</body>
</html>