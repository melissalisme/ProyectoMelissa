<?php
session_start();
include('../conexion.php');
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Vendedor</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="../../css/DashboardEmpresa/Inventario.css">
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

<!---->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
   
     <!--REGISTRAR INVENTARIO-->
    <main class="maininv">
        <div class="contenedor2">
            <div class="formulario">
               
                    <form action="RegistrarInventario.php" method="post" enctype="multipart/form-data" >
                        <table class="2">
                            <tr>
                                <td colspan="2">
                                    <div>
                                        <h2>Registrar Productos</h2>
                                    </div>
                                </td>
                            </tr> 
                            
        
    
                            <tr>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="la la-folder"></i>
                                        <input type="text" name="nombreProducto">
                                        <label for="nombreProducto">Nombre del producto</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="las la-archive"></i>
                                        <input type="text" name="descripcion" >
                                        <label for="descripcion">Descripción del producto</label>
                                    </div>
                                </td>
                            </tr>
    
    
                            <tr>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="la la-money"></i>
                                        <input type="number" name="precio" >
                                        <label for="precios">Precio del Producto</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="las la-folder"></i>
                                        <input type="number" name="stock" >
                                        <label for="stock">Cantidad del producto</label>
                                    </div>
                                </td>
                            </tr>
                              <tr>
                                <td colspan="2">
                                    <div class="input-contenedor2">
                                        <i class="las la-calendar"></i>
                                        <input type="file" name="foto" >
                                        <label for="foto">Foto del producto</label>
                                    </div>
                                </td>
                            
                            </tr>

                            <tr>
                                <td>
                                    <div>
                                        <button type="submit">Registrar</button>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <button type="reset">Limpiar</button>
                                    </div>
                                </td>
                            </tr>
                        </table>
                                
                    </form>
            </div>
          </div>
    </main>
    
    <section class="top-productos">
        <h2 class="heading-1">Mis Productos</h2>
        <div class="container-products">
            <!--PRODUCTO-->
<?php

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
        echo '<img src="imgproducto/' . htmlspecialchars($fila['fotoProducto'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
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
  <section class="seccion-perfil-usuario">
<!------------------------------------------------------------------------------------------->


            


           
        
    </section>
</body>

</html>