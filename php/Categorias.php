<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/Categoria9.css">
    <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
</head>
<body>
     <?php
    if (isset($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
    }else{
    $busqueda = "";
    }
    ?>
    <header class="header">
        <div class="menu">
            <div class="top-row">
                <form class="search" role="search" aria-label="Buscar en VLEB" method="get"  action="Categorias.php">
                    <input type="search" placeholder="Buscar productos…" name="busqueda" value="<?php echo $busqueda?>">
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
            <!-- Botón de menú (hamburguesa) -->
            
            
          
            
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

    </header>
<section class="top-productos">
    
            <div class="store-wrapper">
                <div class="category_list">
            <?php
            //? si se envia una categoria  $categoriaActiva toma ese valor, si no toma 'all'
            if(isset($_GET['categoria'])){
            $categoriaActiva = $_GET['categoria'];
            } else {
            $categoriaActiva = 'all';
            }
            ?>

                <a href="Categorias.php?categoria=all" class="category_item 
                <?php 
                //Lo que hace es tenemos una categoria activa y la comparamos con cada una de las categorias si coincide le agrega la clase active
                    if($categoriaActiva == 'all'){
                        echo 'active';
                    } 
                ?>
                ">Todo</a>

                <a href="Categorias.php?categoria=1" class="category_item 
                <?php 
                    if($categoriaActiva == '1'){
                        echo 'active';
                    } 
                ?>
                ">Electrónica</a>

                <a href="Categorias.php?categoria=2" class="category_item 
                <?php 
                    if($categoriaActiva == '2'){
                        echo 'active';
                    } 
                ?>
                ">Ropa y Accesorios</a>

                <a href="Categorias.php?categoria=3" class="category_item 
                <?php 
                    if($categoriaActiva == '3'){
                        echo 'active';
                    } 
                ?>
                ">Hogar y Muebles</a>

                <a href="Categorias.php?categoria=4" class="category_item 
                <?php 
                    if($categoriaActiva == '4'){
                        echo 'active';
                    } 
                ?>">Alimentos y Bebidas</a>

                <a href="Categorias.php?categoria=5" class="category_item 
                <?php 
                    if($categoriaActiva == '5'){
                        echo 'active';
                    } 
                ?>
                ">Salud y Belleza</a>

                <a href="Categorias.php?categoria=6" class="category_item 
                <?php 
                    if($categoriaActiva == '6'){
                        echo 'active';
                    } 
                ?>
                ">Deportes y Aire Libre</a>

                <a href="Categorias.php?categoria=7" class="category_item 
                <?php 
                    if($categoriaActiva == '7'){
                        echo 'active';
                    } 
                ?>
                ">Juguetes y Juegos</a>

                <a href="Categorias.php?categoria=8" class="category_item 
                <?php 
                    if($categoriaActiva == '8'){
                        echo 'active';
                    } 
                ?>
                ">Libros y Material de Oficina</a>

                <a href="Categorias.php?categoria=9" class="category_item 
                <?php 
                    if($categoriaActiva == '9'){
                        echo 'active';
                    } 
                ?>
                ">Automotriz</a>

                <a href="Categorias.php?categoria=10" class="category_item 
                <?php 
                    if($categoriaActiva == '10'){
                        echo 'active';
                    } 
                ?>
                ">Viajes y Servicios</a>

        </div>

    




         <div class="container-products">
          <?php
include("conexion.php");

// Lista de palabras comunes que queremos ignorar
$stopwords = ['de','la','el','los','las','y','en','a','un','una','del','al'];

// AND u OR según quieras todas o alguna palabra
$joiner = 'OR'; // si quieres que todas las palabras estén en el producto
// $joiner = 'OR'; // si quieres que solo alguna palabra coincida

if  (isset($_GET['busqueda']) && trim($_GET['busqueda']) !== '') {
    $busqueda = trim($_GET['busqueda']);

    if ($busqueda !== '') {
        

        //preg_replace reemplazara los espcacios en blanco por un solo espacio}
        //ejemplo: $busqueda= "uva      rica"; nos devolverá "uva rica"  
        //*preg_replace('patrón', 'reemplazo', 'texto');
        //  "\s+" representa  un espacio(\s)  o mas
        $busqueda = preg_replace('/\s+/', ' ', $busqueda);



        //usa los espacios para separar por elemento, osea encuentra un espacio y crea un elemento del array
        $terms = explode(' ', $busqueda);
        // Convertir a minúsculas

        //* aplica una funcion a cada parte del array, en este cason es mb_strtolower

        $terms = array_map('mb_strtolower', $terms);

        //*Recorre cada elemento del array y solo mantiene los que hagan que la función devuelva TRUE
        // SI 

        // Eliminar palabras vacías o stopwords
        //&terms son  todas las palabras que busco el usuario separado como array
        //$t es una variable anónima que guarda la variable que esta siendo evaluada en ese momento por array filter
        $terms = array_filter($terms, function($t) use ($stopwords) {
            //devuelve el elemento $t si no esta en el array stopwords
            return $t !== '' && !in_array($t, $stopwords);
        });//$terms es filtrado por lo cual se queda solo con los elemntos que no forman parte de stopswords

        if (count($terms) > 0) {
            $where_parts = [];
            $params = [];
            //Repite el where para cada palabra
            foreach ($terms as $t) {
                $where_parts[] = "(LOWER(nombreProducto) LIKE? OR LOWER(descripcion) LIKE ?)";
                $params[] = '%' . $t . '%'; //reemplaza el ? de nombre producto
                $params[] = '%' . $t . '%'; //reemplaza el ? de descripcion
            }

            $where_sql = implode(" $joiner ", $where_parts); //une los los where parts de cada palabra con el joiner que elija
            $sql = "SELECT * FROM producto WHERE $where_sql  AND stock > 0 ORDER BY promedioResenas DESC, cantidadResenas DESC";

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
                        //CONSULTA EL NOMBRE DE LA EMPRESA
                        $sqlEmpresa="SELECT* FROM empresa WHERE idEmpresa=$idEmpresa  AND estado!='banneada' AND estado!='rechazada' AND estado!='pendiente';";
                        
                        $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);
                       
                       
                        while($row = mysqli_fetch_assoc($resultEmpresa)){
                            $nombreEmpresa= $row['nombreEmpresa'];
                            $tipoEmpresa=$row['tipoEmpresa'];
                           
                       
                       
                        $sqlidCategoria="SELECT idCategoria FROM producto_categoria WHERE idProducto='$idproducto'";
                        $resultidCategoria= mysqli_query($conexion, $sqlidCategoria);
                        
                        if (mysqli_num_rows($resultidCategoria) > 0) {
                            while($row = mysqli_fetch_assoc($resultidCategoria)){


                                //!ID CATEGORIA
                                $idCategoria= $row['idCategoria'];
                                
                            }
                       
                            $sqlCategoriaNombre="SELECT* FROM categoria WHERE idCategoria='$idCategoria'";
                            $resultCategoriaNombre= mysqli_query($conexion, $sqlCategoriaNombre);
                            
                            
                            while($row = mysqli_fetch_assoc($resultCategoriaNombre)){


                                
                                $nombreCategoria= $row['nombreCategoria'];
                                
                            }
                        }
                        //!PROMEDIO RESEÑAS
                        $promedioResenas=$fila['promedioResenas'];
                        

                        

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
                                    $promedio = floatval($promedioResenas);
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($promedio)) {
                                            // Estrella llena
                                            echo '<i class="fa-solid fa-star"></i>';
                                        } elseif ($i - 0.5 <= $promedio) {
                                            // Media estrella
                                            echo '<i class="fa-solid fa-star-half-stroke"></i>';
                                        } else {
                                            // Estrella vacía
                                            echo '<i class="fa-regular fa-star"></i>';
                                        }
                                    }
                                    
                                    echo '<span class="rating-number"> ' . number_format($promedio, 1) . '</span>';


                        echo '</div>';
                        echo '<p class="descripproduct">' . htmlspecialchars($fila['descripcion'], ENT_QUOTES, 'UTF-8') . '</p>';
                       
                        echo '<h3 >' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '</h3>';
                        
                        //MUSTRA EL NOMBRE DE LA EMPRESA
                       
                       echo '<div class="tipo-empresa">';

                        if($tipoEmpresa=="formal"){
                            echo '<span class="verificada"> Formal</span>';
                        } else {
                            echo '<span class="pendiente">Informal</span>';
                        }
                    echo '</div>';
  

                    echo '<div class="nombre-empresa">';


                        if($tipoEmpresa=="informal"){
                            echo '<a href="VistaEmpresaInformal/PerfilEmpresaInformal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        } else {
                            echo '<a href="VistaEmpresaFormal/PerfilEmpresaFormal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        }
                    echo '</div>';  

                        //!MAS INFORMACIÓN
                        //!EL BOTON GUARDA LOS ID EN UN GET id y un  GET empresa
                       echo '<a href="productos.php?id=' . $idproducto . 
                        '&empresa=' . $idEmpresa . 
                        '&tipoempresa=' . $tipoEmpresa . 
                        '&entroproducto=entro" class="btn-1">Más Información</a>';

                        echo '<p class="price">' . number_format($fila['precio'], 2) . ' Bs.</p>';
                        echo '</div></div></div>';

                     }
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



    //!BUSCAR POR CATEGORIA
}  elseif (isset($_GET['categoria'])) {
        $categoria = $_GET['categoria'];

        if ($categoria === "all") {
            $sql = "SELECT * FROM producto WHERE stock > 0 ORDER BY promedioResenas DESC, cantidadResenas DESC";
            $resultado = mysqli_query($conexion, $sql);
                //!IMPRIME TODOS LOS PRODUCTOS
                if (isset($resultado) && $resultado->num_rows > 0) {

                        while ($fila = mysqli_fetch_assoc($resultado)) {
                            $idproducto=$fila['idProducto']; 
                            $fotoProducto=$fila['fotoProducto']; 
                            $nombreProducto=$fila['nombreProducto']; 
                            $descripcion=$fila['descripcion'];
                            $precio=$fila['precio'];
                            $idEmpresa=$fila['idEmpresa']; 

                              //!PROMEDIO RESEÑAS
                            $promedioResenas=$fila['promedioResenas'];
                            

                                    //CONSULTA EL NOMBRE DE LA EMPRESA
                                    $sqlEmpresa="SELECT* FROM empresa WHERE idEmpresa=$idEmpresa AND estado!='banneada' AND estado!='rechazada' AND estado!='pendiente';";
                                    $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);
                                    while($row = mysqli_fetch_assoc($resultEmpresa)){
                                        $nombreEmpresa= $row['nombreEmpresa'];
                                        $tipoEmpresa=$row['tipoEmpresa'];
                                    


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
                                    $promedio = floatval($promedioResenas);
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($promedio)) {
                                            // Estrella llena
                                            echo '<i class="fa-solid fa-star"></i>';
                                        } elseif ($i - 0.5 <= $promedio) {
                                            // Media estrella
                                            echo '<i class="fa-solid fa-star-half-stroke"></i>';
                                        } else {
                                            // Estrella vacía
                                            echo '<i class="fa-regular fa-star"></i>';
                                        }
                                    }
                                    
                                    echo '<span class="rating-number"> ' . number_format($promedio, 1) . '</span>';


                        echo '</div>';
                        echo '<p class="descripproduct">' . htmlspecialchars($fila['descripcion'], ENT_QUOTES, 'UTF-8') . '</p>';
                       
                        echo '<h3 >' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '</h3>';
                        
                        //MUSTRA EL NOMBRE DE LA EMPRESA
                       
                       echo '<div class="tipo-empresa">';

                        if($tipoEmpresa=="formal"){
                            echo '<span class="verificada"> Formal</span>';
                        } else {
                            echo '<span class="pendiente">Informal</span>';
                        }
                    echo '</div>';
  

                    echo '<div class="nombre-empresa">';


                        if($tipoEmpresa=="informal"){
                            echo '<a href="VistaEmpresaInformal/PerfilEmpresaInformal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        } else {
                            echo '<a href="VistaEmpresaFormal/PerfilEmpresaFormal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        }
                    echo '</div>';  

                        //!MAS INFORMACIÓN
                        //!EL BOTON GUARDA LOS ID EN UN GET id y un  GET empresa
                       echo '<a href="productos.php?id=' . $idproducto . 
                        '&empresa=' . $idEmpresa . 
                        '&tipoempresa=' . $tipoEmpresa . 
                        '&entroproducto=entro" class="btn-1">Más Información</a>';

                        echo '<p class="price">' . number_format($fila['precio'], 2) . ' Bs.</p>';
                        echo '</div></div></div>';
                        }
                        }
                    } else {
                        echo "<p>No hay productos en esta categoría.</p>";
                    }

        } else {
          // Buscar el ID productos con esa categoria
            //!IMPRIME POR CATEGORIA
            $idCategorias = $_GET['categoria'];
            


              // Buscar productos que pertenecen a ese idcategoría
            $sqlProductos = "SELECT * FROM producto_categoria WHERE idCategoria=$idCategorias";
            $resultadoidProductos= mysqli_query($conexion, $sqlProductos);
            while($row = mysqli_fetch_assoc($resultadoidProductos)){     
                $idproducto= $row['idProducto']; 

                
                $sqlProductoDatos="SELECT * FROM producto WHERE idProducto=$idproducto AND stock > 0 ORDER BY promedioResenas DESC, cantidadResenas DESC";

                
                $resultadoProductoDatos= mysqli_query($conexion, $sqlProductoDatos);
                while($rowProductoDatos = mysqli_fetch_assoc($resultadoProductoDatos)){     
                $fotoProducto=$rowProductoDatos['fotoProducto']; 
                $nombreProducto=$rowProductoDatos['nombreProducto']; 
                $descripcion=$rowProductoDatos['descripcion'];
                $precio=$rowProductoDatos['precio'];
                $idEmpresa=$rowProductoDatos['idEmpresa']; 
                $promedioResenas=$rowProductoDatos['promedioResenas'];


                        //CONSULTA EL NOMBRE DE LA EMPRESA
                        $sqlEmpresa="SELECT* FROM empresa WHERE idEmpresa=$idEmpresa AND estado!='banneada' AND estado!='rechazada' AND estado!='pendiente'";
                        $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);
                        while($row = mysqli_fetch_assoc($resultEmpresa)){
                            $nombreEmpresa= $row['nombreEmpresa'];
                            $tipoEmpresa=$row['tipoEmpresa'];
                        


                        echo '<div class="card-product">';
                        echo '<div class="container-img">';
                        echo '<img src="DashboardEmpresaFormal/imgproducto/' . htmlspecialchars($fotoProducto, ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($nombreProducto, ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
                        echo '<div class="button-group">';
                        echo '<span><i class="fa-regular fa-eye"></i></span>';
                        echo '<span><i class="fa-regular fa-heart"></i></span>';
                        echo '<span><i class="fa-solid fa-code-compare"></i></span>';
                        echo '</div>';
                        echo '<div class="content-card-product">';
                       echo '<div class="stars">';
                                    $promedio = floatval($promedioResenas);
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($promedio)) {
                                            // Estrella llena
                                            echo '<i class="fa-solid fa-star"></i>';
                                        } elseif ($i - 0.5 <= $promedio) {
                                            // Media estrella
                                            echo '<i class="fa-solid fa-star-half-stroke"></i>';
                                        } else {
                                            // Estrella vacía
                                            echo '<i class="fa-regular fa-star"></i>';
                                        }
                                    }
                                    
                                    echo '<span class="rating-number"> ' . number_format($promedio, 1) . '</span>';


                        echo '</div>';
                        echo '<p class="descripproduct">' . htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') . '</p>';
                       
                        echo '<h3>' . htmlspecialchars($nombreProducto, ENT_QUOTES, 'UTF-8') . '</h3>';
                        
                        //MUSTRA EL NOMBRE DE LA EMPRESA
                       
                        echo '<div class="tipo-empresa">';

                        if($tipoEmpresa=="formal"){
                            echo '<span class="verificada"> Formal</span>';
                        } else {
                            echo '<span class="pendiente">Informal</span>';
                        }
                    echo '</div>';


                    echo '<div class="nombre-empresa">';


                        if($tipoEmpresa=="informal"){
                            echo '<a href="VistaEmpresaInformal/PerfilEmpresaInformal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        } else {
                            echo '<a href="VistaEmpresaFormal/PerfilEmpresaFormal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        }
                    echo '</div>'; 

                         echo '<a href="productos.php?id=' . $idproducto . 
                        '&empresa=' . $idEmpresa . 
                        '&tipoempresa=' . $tipoEmpresa . 
                        '&entroproducto=entro" class="btn-1">Más Información</a>';

                        echo '<p class="price">' . number_format($precio, 2) . ' Bs.</p>';
                        echo '</div></div></div>';       

                    }
                }


            }

    }  
    
}else{
    $sql = "SELECT * FROM producto WHERE stock > 0 ORDER BY promedioResenas DESC, cantidadResenas DESC";
            $resultado = mysqli_query($conexion, $sql);
                //!IMPRIME TODOS LOS PRODUCTOS
                if (isset($resultado) && $resultado->num_rows > 0) {

                        while ($fila = mysqli_fetch_assoc($resultado)) {
                            $idproducto=$fila['idProducto']; 
                            $fotoProducto=$fila['fotoProducto']; 
                            $nombreProducto=$fila['nombreProducto']; 
                            $descripcion=$fila['descripcion'];
                            $precio=$fila['precio'];
                            $idEmpresa=$fila['idEmpresa']; 
                            $promedioResenas=$fila['promedioResenas'];

                                    //CONSULTA EL NOMBRE DE LA EMPRESA
                                    $sqlEmpresa="SELECT* FROM empresa WHERE idEmpresa=$idEmpresa AND estado!='banneada' AND estado!='rechazada' AND estado!='pendiente'";
                                    $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);
                                    while($row = mysqli_fetch_assoc($resultEmpresa)){
                                        $nombreEmpresa= $row['nombreEmpresa'];
                                        $tipoEmpresa=$row['tipoEmpresa'];
                                   
                                    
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
                                    $promedio = floatval($promedioResenas);
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($promedio)) {
                                            // Estrella llena
                                            echo '<i class="fa-solid fa-star"></i>';
                                        } elseif ($i - 0.5 <= $promedio) {
                                            // Media estrella
                                            echo '<i class="fa-solid fa-star-half-stroke"></i>';
                                        } else {
                                            // Estrella vacía
                                            echo '<i class="fa-regular fa-star"></i>';
                                        }
                                    }
                                    
                                    echo '<span class="rating-number"> ' . number_format($promedio, 1) . '</span>';


                        echo '</div>';
                        echo '<p class="descripproduct">' . htmlspecialchars($fila['descripcion'], ENT_QUOTES, 'UTF-8') . '</p>';
                       
                        echo '<h3 >' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '</h3>';
                        
                        //MUSTRA EL NOMBRE DE LA EMPRESA
                       
                       echo '<div class="tipo-empresa">';

                        if($tipoEmpresa=="formal"){
                            echo '<span class="verificada"> Formal</span>';
                        } else {
                            echo '<span class="pendiente">Informal</span>';
                        }
                    echo '</div>';
  

                    echo '<div class="nombre-empresa">';


                        if($tipoEmpresa=="informal"){
                            echo '<a href="VistaEmpresaInformal/PerfilEmpresaInformal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        } else {
                            echo '<a href="VistaEmpresaFormal/PerfilEmpresaFormal.php?empresa='.$idEmpresa. '" class="nom">'.$nombreEmpresa.'</a>';
                        }
                    echo '</div>';  

                        //!MAS INFORMACIÓN
                        //!EL BOTON GUARDA LOS ID EN UN GET id y un  GET empresa
                       echo '<a href="productos.php?id=' . $idproducto . 
                        '&empresa=' . $idEmpresa . 
                        '&tipoempresa=' . $tipoEmpresa . 
                        '&entroproducto=entro" class="btn-1">Más Información</a>';

                        echo '<p class="price">' . number_format($fila['precio'], 2) . ' Bs.</p>';
                        echo '</div></div></div>';
                        
                         }
                        }
                    } else {
                        echo "<p>No hay productos en esta categoría.</p>";
                    }
}

$conexion->close();
?>


        
        </div>
        
    </section>
</main>
</body>
</html>