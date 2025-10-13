<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Vendedor</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="../../css/DashboardVistaEmpresa/PerfilEmpresa1.css">
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <section class="seccion-perfil-usuario">
        <div class="perfil-usuario-header">
            <div class="perfil-usuario-portada">
                <div class="perfil-usuario-avatar">
                    <?php
                    session_start();
                    include('../conexion.php');


                   
                    
                    $fotoPerfil=$_SESSION['fotoPerfil'];
                    ?>
                    <!--<img src="../img/perfiles/LOGO FINAL.jpg" alt="img-avatar">-->
                     <img src="../images/<?php echo $fotoPerfil; ?>" alt="img-avatar">
                    <button type="button" class="boton-avatar">
                        <i class="far fa-image"></i>
                    </button>
                </div>
                <button type="button" class="boton-portada">
                    <i class="far fa-image"></i> Cambiar fondo
                </button>
            </div>
        </div>

        
        <div class="perfil-usuario-body">
            <div class="perfil-usuario-bio">
                <?php
                $nombreusuario=  $_SESSION['usuario'];
                $fotoPerfil= $_SESSION['fotoPerfil'];

                echo'<h3 class="titulo">'.$nombreusuario.'</h3>';
                echo'<p class="texto">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                    tempor incididunt ut labore et dolore magna aliqua Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum dicta itaque, natus repellat iusto ad quam quas corrupti numquam nulla quaerat atque iure deleniti nemo aspernatur molestiae assumenda cumque ipsa.
                </p>';
                ?>
                    
            </div>
             <div class="redes-sociales">
                <a href="" class="boton-redes facebook fab fa-facebook-f"><i class="icon-facebook"></i></a>
                <a href="" class="boton-redes twitter fab fa-twitter"><i class="icon-twitter"></i></a>
                <a href="" class="boton-redes instagram fab fa-instagram"><i class="icon-instagram"></i></a>
            </div>


        </div>

        <div class="perfil-usuario-cambiar">
            <div class="contenedor2">
            <div class="formulario">
                    <form action="Cambiar" method="post" enctype="multipart/form-data" >
                        <table class="2">
                            <tr>
                                <td colspan="2">
                                    <div>
                                        <h2>Editar Perfil</h2>
                                    </div>
                                </td>
                            </tr> 
                            
        
    
                            <tr>
                                <td>
                                    <div class="input-contenedor2" >
                                        <i class="la la-folder"></i>
                                        <input type="text" name="descripcion">
                                        <label for="descripción">Descripción</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="las la-calendar"></i>
                                        <input type="file" name="foto" >
                                        <label for="foto">Foto de Perfil</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td >
                                    <div class="input-contenedor2" >
                                        <i class="la la-folder"></i>
                                        <input type="text" name="LinkTikTok">
                                        <label for="descripción">Link de Tik Tok</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="input-contenedor2" >
                                        <i class="la la-folder"></i>
                                        <input type="text" name="LinkInstagram">
                                        <label for="descripción">Link de Instagram</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="input-contenedor2" >
                                        <i class="la la-folder"></i>
                                        <input type="text" name="LinkFacebook">
                                        <label for="descripción">Link de Facebook</label>
                                    </div>
                                </td>
                            </tr>
                    
                            <tr>
                                <td>
                                    <div>
                                        <button type="submit">Guardar Cambios</button>
                                    </div>
                                </td>
                            </tr>
                        </table>
                                
                    </form>
            </div>
          </div>


        </div>
        
        
  </section>
      <section class="top-productos">
        <h2 class="heading-1">Mis Productos</h2>
        <div class="container-products">
            <!--PRODUCTO-->
<?php



$idEmpresa = 8;

$sqlProducto = "SELECT * FROM producto WHERE idEmpresa = $idEmpresa";
$resultadoProducto = mysqli_query($conexion, $sqlProducto);

if ($resultadoProducto && $resultadoProducto->num_rows > 0) {
    while ($fila = $resultadoProducto->fetch_assoc()) {
        echo '<div class="card-product">';
        echo '<div class="container-img">';
        echo '<img src="../DashboardEmpresa/imgproducto/' . htmlspecialchars($fila['fotoProducto'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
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

</body>

</html>