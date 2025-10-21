<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VLEP</title>
    <!--CSSSS-->
    <link rel="stylesheet" href="../css/Index2.css">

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
        <li class="pestaña"><a href="#">AYUDA</a></li>
        <li class="pestaña"><a href="../html/Bienvenida.html">MAS SOBRE NOSOTROS</a></li>
        <li class="pestaña"><a href="#">EMPRESAS</a></li>
        <li class="pestaña"><a href="Categorias.php">CATEGORIAS</a></li>
        <li><a href="IniciarSesion.php" class="btn-Ingresar">Ingresar</a></li>
      </ul>
    </nav>
  </div>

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

   <div class="container-products">
          <?php
include("conexion.php");

// Lista de palabras comunes que queremos ignorar
$stopwords = ['de','la','el','los','las','y','en','a','un','una','del','al'];

// AND u OR según quieras todas o alguna palabra
$joiner = 'OR'; // si quieres que todas las palabras estén en el producto
// $joiner = 'OR'; // si quieres que solo alguna palabra coincida

if (isset($_GET['busqueda'])) {
    $busqueda = trim($_GET['busqueda']);

    if ($busqueda !== '') {
        // Normalizar espacios múltiples
        $busqueda = preg_replace('/\s+/', ' ', $busqueda);
        // Separar por espacios
        $terms = explode(' ', $busqueda);
        // Convertir a minúsculas
        $terms = array_map('mb_strtolower', $terms);
        // Eliminar palabras vacías o stopwords
        $terms = array_filter($terms, function($t) use ($stopwords) {
            return $t !== '' && !in_array($t, $stopwords);
        });

        if (count($terms) > 0) {
            $where_parts = [];
            $params = [];
            foreach ($terms as $t) {
                $where_parts[] = "(LOWER(nombreProducto) LIKE? OR LOWER(descripcion) LIKE ?)";
                $params[] = '%' . $t . '%';
                $params[] = '%' . $t . '%';
            }

            $where_sql = implode(" $joiner ", $where_parts);
            $sql = "SELECT * FROM producto WHERE $where_sql";

            $stmt = $conexion->prepare($sql);
            if ($stmt) {
                if (count($params) > 0) {
                    $types = str_repeat('s', count($params));
                    $bind_names = [];
                    $bind_names[] = & $types;
                    for ($i = 0; $i < count($params); $i++) {
                        $bind_names[] = & $params[$i];
                    }
                    call_user_func_array([$stmt, 'bind_param'], $bind_names);
                }

                $stmt->execute();
                $resultado = $stmt->get_result();

                if ($resultado && $resultado->num_rows > 0) {
                    while ($fila = $resultado->fetch_assoc()) {
                        $idproducto=$fila['idProducto'];
                        $idEmpresa=$fila['idEmpresa'];
                        $sqlEmpresa="SELECT nombreEmpresa FROM empresa WHERE idEmpresa=$idEmpresa";
                        $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);
                        while($row = mysqli_fetch_assoc($resultEmpresa)){
                            $nombreEmpresa= $row['nombreEmpresa'];
                           
                        }

                        // Aquí va tu código para mostrar cada tarjeta
                        echo '<div class="card-product">';
                        echo '<div class="container-img">';
                        echo '<img src="DashboardEmpresaFormal/imgproducto/' . htmlspecialchars($fila['fotoProducto'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
                        echo '<div class="button-group">';
                        echo '<span><i class="fa-regular fa-eye"></i></span>';
                        echo '<span><i class="fa-regular fa-heart"></i></span>';
                        echo '<span><i class="fa-solid fa-code-compare"></i></span>';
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
                        echo '<h4>'.$nombreEmpresa.'</h4>';
                        echo '<h3>' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '</h3>';

                        //MAS INFORMACIÓN
                        echo '<a href="productos.php?id=' . $idproducto . '&empresa=' . $idEmpresa . '" class="btn-1">Más Información</a>';

                        echo '<p class="price">' . number_format($fila['precio'], 2) . ' Bs.</p>';
                        echo '</div></div></div>';
                    }
                } else {
                    echo "<p>No se encontró ningún producto con '".htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8')."'.</p>";
                }

                $stmt->close();
            } else {
                echo "<p>Error al preparar la consulta: " . htmlspecialchars($conexion->error, ENT_QUOTES, 'UTF-8') . "</p>";
            }
        } else {
            echo "<p>Palabras de búsqueda demasiado comunes.</p>";
        }
    }
}

$conexion->close();
?>


        
        </div>
</body>
</html>