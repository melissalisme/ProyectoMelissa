<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../stylecategorias.css">
    <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
</head>
<body>
    <header class="header">
        <div class="menu container">
        <!-- FILA 1: Buscador (izq) + Logo centrado + sociales (der) -->
        <div class="top-row">
          <form class="search" role="search" aria-label="Buscar en VLEB" method="get"  action="Categorias.php">
            <input type="search" placeholder="Buscar productos…" name="busqueda" value="<?php echo $_REQUEST['nombre'] ?? ''; ?>">
            <input type="hidden" name="modulo" value="productos">
            <button type="submit">Buscar</button>
        </form>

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
            <li><a href="Index.php">Inicio</a></li>
            <li><a href="#">Iniciar Sesión</a></li>
            <li><a href="#">Ayuda</a></li>
            <li><a href="#">Más Sobre Nosotros</a></li>
            <li><a href="#">Likes</a></li>
            <li><a href="#">Categorías</a></li>
        </ul>
        </nav>
    </div>
    </header>
<section class="top-productos">
    
    <div class="store-wrapper">
        <div class="category_list">
            <a href="#" class="category_item" category="all">Todo</a>
            <a href="#" class="category_item" category="ordenadores">Ordenadores</a>
            <a href="#" class="category_item" category="laptops">Laptops</a>
            <a href="#" class="category_item" category="smartphones">Smartphones</a>
            <a href="#" class="category_item" category="monitores">Monitores</a>
            <a href="#" class="category_item" category="audifonos">Audifonos</a>
            <a href="#" class="category_item" category="audifonos">Audifonos</a>
            <a href="#" class="category_item" category="audifonos">Audifonos</a>
            <a href="#" class="category_item" category="audifonos">Audifonos</a>
            <a href="#" class="category_item" category="audifonos">Audifonos</a>
            <a href="#" class="category_item" category="audifonos">Audifonos</a>
            <a href="#" class="category_item" category="audifonos">Audifonos</a>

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
                        echo '<img src="DashboardEmpresa/imgproducto/' . htmlspecialchars($fila['fotoProducto'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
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
        
    </section>
</body>
</html>