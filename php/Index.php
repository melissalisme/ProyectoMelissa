<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VLEP</title>
    <!--CSSSS-->
    <link rel="stylesheet" href="../css/Index.css">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">


    <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
</head>
<header class="header">

    <!-- BARRA DE NAVEGACIÓN -->
    <!-- MENÚ DE DOS FILAS -->
    <div class="menu container">
        <!-- FILA 1: Buscador (izq) + Logo centrado + sociales (der) -->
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

        <a href="Index.html" class="logo" aria-label="Ir al inicio">

        <a href="#" class="logo" aria-label="Ir al inicio">
            <img src="../img/Logos/VLEB-FINALBLANCO.png" alt="VLEB">
        </a>

        <div class="socials-1">
            <a href="#"><img src="../img/r1.svg" alt=""></a>
            <a href="#"><img src="../img/r2.svg" alt=""></a>
            <a href="#"><img src="../img/r3.svg" alt=""></a>
        </div>
        </div>

        <!-- FILA 2: Navbar -->
        <nav class="navbar">
        <ul>
            <li><a href="#">Inicio</a></li>
            <li><a href="#">Ayuda</a></li>
            <li><a href="#">Más Sobre Nosotros</a></li>
            <li><a href="#">Likes</a></li>
            <li><a href="#">Categorías</a></li>
            <li><a href="IniciarSesion.php" class="btn-Ingresar">Ingresar</a></li>
        </ul>
        </nav>
    </div>
<!--HASTA AQUI-->
    <div class="header-content container">
        
        <div class="header-txt">
        <h1>VLEB
        </h1>

        <p class="vlebdescrip">
        Descubre productos únicos y apoya a microempresas locales de La Paz.
        </p>
        <a href="#" class="btn-1">Información</a>
    </div>
        
    <div class="headerimg">
        <img class="logoheader" src="../img/Logos/VLEB-FINALBLANCO.png" alt="">
    </div>

    </div>

    </header>
    <div class="categorias">
    <div class="container-carousel">
    <h2 class="CategoriasTitulo">Comprar por categoría</h2>
    <div class="carousel">
<!-------------------------------------------------CARD-->
        <div class="card">
            <img src="../img/productos/tecnologia.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Electrónica</h3>
            <h2 class="cattxtdescrip">Dispositivos electrónicos como teléfonos, computadoras, televisores, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="../img/productos/ropa.txt" alt="" class="catimagen">
            <h3 class="cattexto">Ropa y Accesorios</h3>
            <h2 class="cattxtdescrip">prendas de vestir, calzado, accesorios como joyas, relojes, etc.</h2>
        </div>
        <!--CARD-->
        <div class="card">
            <img src="../img/productos/muebles.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Hogar y Muebles</h3>
            <h2 class="cattxtdescrip"> artículos para el hogar, muebles, decoración, electrodomésticos, etc.4. Alimentos y Bebidas: productos </h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="../img/productos/mundoverde.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Alimentos y Bebidas</h3>
            <h2 class="cattxtdescrip">Productos alimenticios, bebidas, vinos, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="Categorias/img/abrigos/02.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Salud y Belleza</h3>
            <h2 class="cattxtdescrip">Productos de cuidado personal, cosméticos, productos de higiene, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="Categorias/img/abrigos/02.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Deportes y Aire Libre</h3>
            <h2 class="cattxtdescrip">Artículos deportivos, equipo de camping, ropa y accesorios deportivos, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="Categorias/img/abrigos/01.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Juguetes y Juegos</h3>
            <h2 class="cattxtdescrip">Juguetes para niños, juegos de mesa, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="Categorias/img/abrigos/02.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Libros y Material de Oficina</h3>
            <h2 class="cattxtdescrip">Libros, material de oficina, papel, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="Categorias/img/abrigos/01.jpg" alt="" class="catimagen">
            <h3 class="cattexto">Automotriz</h3>
            <h2 class="cattxtdescrip">Accesorios y repuestos para vehículos, herramientas, etc.</h2>
        </div>
<!---------------------------------------------CARD-->
        <div class="card">
            <img src="img/productos/viajes.png" alt="" class="catimagen">
            <h3 class="cattexto">Viajes y Servicios</h3>
            <h2 class="cattxtdescrip"></h2>
        </div>
<!---------------------------------------------CARD-->
    </div>
    </div>
</div>

    <section class="top-productos">
        <h1 class="heading-1">Mejores Productos</h1>
        <div class="container-products">
            <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="../img/productos/viajes.png" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                         <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                        
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                         <p class="descripproduct">Viaja a copacabana con la mejor empresa</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-2">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>
            
                <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="../img/productos/mundoverde.jpg" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                         <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                         <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-2">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>
             <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                         <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                         <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-2">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>
             <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                         <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                         <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-2">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>    
             <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                         <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                         <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-2">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>   
             <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                         <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                         <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-2">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>  

        </div>
    </section>
</body>
</html>