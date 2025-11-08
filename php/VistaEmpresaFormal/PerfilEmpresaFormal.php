<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Vendedor</title>
    
    
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    
    
    <link rel="stylesheet" href="../../css/VistaEmpresaFormal/PerfilEF3.css">
    
    
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <?php
      include('../conexion.php');
      session_start();
      //RECUPERAMOS EL ID EMPRESA DE LA URL CON GET
      $idEmpresa = $_GET['empresa'];
    //CONSULTA EMPRESA
      $sqlEmpresa="SELECT*FROM empresa WHERE idEmpresa=$idEmpresa";
      $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);

        while($rowEmpresa = mysqli_fetch_assoc($resultEmpresa)){
            $nombreEmpresa=$rowEmpresa['nombreEmpresa'];
            $email=$rowEmpresa['email'];
            $nroTelefono=$rowEmpresa['nroTelefono'];
            $fotoPerfil=$rowEmpresa['fotoPerfil'];
            $idPropietario=$rowEmpresa['idPropietario'];


            $descripcionEmpresa=$rowEmpresa['descripcionEmpresa'];
            $LinkTikTok=$rowEmpresa['linkTikTok'];
            $LinkInstagram=$rowEmpresa['linkInstagram'];
            $LinkFacebook=$rowEmpresa['linkFacebook'];
            
        
            $tipoEmpresa= $rowEmpresa['tipoEmpresa']; // 'formal' o 'informal'
            $seprec= $rowEmpresa['seprec'];          // solo formal
            $nit= $rowEmpresa['nit']; 
            
            $fotoNIT= $rowEmpresa['fotoNIT'];         // solo formal
            $fotoSEPREC= $rowEmpresa['fotoSEPREC']; 
            $fondo= $rowEmpresa['fondo'];                    
            // solo formal
            
    }  
  ?>
    <section class="seccion-perfil-usuario">
        <div class="perfil-usuario-header">
            <div class="perfil-usuario-portada"

             style="background-image: url('../../img/<?php echo"$fondo"; ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;">


                <div class="perfil-usuario-avatar">
                    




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
                

                echo'<h3 class="titulo">'.$nombreEmpresa.'</h3>';
                echo'<p class="texto">'.$descripcionEmpresa.'</p>';  
                echo'<p class="texto">'.$seprec.'</p>'; 
                echo'<p class="texto">'.$nit.'</p>';   
                ?>
                    
            </div>
            <div class="redes-sociales">
    <?php
    echo'<a href="'.$LinkFacebook.'" class="boton-redes facebook fab fa-facebook-f"><i class="icon-facebook"></i></a>';
    echo'<a href="'.$LinkTikTok.'" class="boton-redes tiktok fab fa-tiktok"><i class="icon-tiktok"></i></a>';
    echo'<a href="'.$LinkInstagram.'" class="boton-redes instagram fab fa-instagram"><i class="icon-instagram"></i></a>';
    ?>
</div>



        </div>

        
        
    </section>




    <div class="documentos">
        <div class="grupo">
            <h3>NIT</h3>
            <div class="fotonit">
                <img src="../documentos/<?php echo $fotoNIT; ?>" alt="img-avatar">
            </div>
        </div>

        <div class="grupo">
            <h3>SEPREC</h3>
            <div class="fotoseprec">
                <img src="../documentos/<?php echo $fotoSEPREC; ?>" alt="img-avatar">
            </div> 
        </div>
    </div>







    <section class="top-productos">
        <h2 class="heading-1">Mis Productos</h2>
        <div class="container-products">
            <!--PRODUCTO-->
<?php

$sqlProducto = "SELECT * FROM producto WHERE idEmpresa = $idEmpresa";
$resultadoProducto = mysqli_query($conexion, $sqlProducto);

if ($resultadoProducto && $resultadoProducto->num_rows > 0) {
    while ($fila = $resultadoProducto->fetch_assoc()) {

        $fotoProducto= htmlspecialchars($fila['fotoProducto'], ENT_QUOTES, 'UTF-8');
        echo '<div class="card-product">';
        echo '<div class="container-img">';
        echo '<img src="../DashboardEmpresaFormal/imgproducto/' .$fotoProducto . '" alt="' . htmlspecialchars($fila['nombreProducto'], ENT_QUOTES, 'UTF-8') . '" class="catimagen">';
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