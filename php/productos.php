<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle del Producto | VLEB</title>
  <link rel="stylesheet" href="../css/productos.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
</head>
<body>
  <!-- ======= MENÚ SUPERIOR ======= -->
<header>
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
</header>
  
  //?<!-- ======= CATEGORÍA ======= -->
  <section class="categoria">
    <?php
      include('conexion.php');
      $idProducto= $_GET['id'];
      $idEmpresa = $_GET['empresa'];
      $sqlEmpresa="SELECT *FROM empresa WHERE idEmpresa=$idEmpresa";
      $resultEmpresa= mysqli_query($conexion, $sqlEmpresa);
      while($row = mysqli_fetch_assoc($resultEmpresa)){
        $nombreEmpresa= $row['nombreEmpresa'];
        $tipoEmpresa=$row['nombreEmpresa'];
        echo"tipoEmpresa";
      }  

      $sqlProducto = "SELECT * FROM producto WHERE idProducto = $idProducto";
      $resultProduct= mysqli_query($conexion, $sqlProducto);
      
      while($fila = mysqli_fetch_assoc($resultProduct)){
      $nombreProducto= $fila['nombreProducto'];
      $descripcion= $fila['descripcion'];
      $precio= $fila['precio'];
      $stock= $fila['stock'];
      $foto= $fila['fotoProducto'];
      
      }
      ?>

    <?php 
    
    echo '<h2>'.$nombreEmpresa.'</h2>'
    ?>
  </section>

  //?<!-- ======= DETALLE DEL PRODUCTO ======= -->
  <main class="producto-detalle container">
    <div class="imagen-producto">
      <img src="DashboardEmpresaFormal/imgproducto/<?php echo$foto ?>" alt="ABRIGO">
    </div>

    
    <div class="info-producto">
      <?php 
      echo '<h2>'.$nombreProducto.'</h2>'
      ?>
      
      <p class="precio">Bs. <?php echo$precio ?></p>
      <div class="cantidad">
        <span>Stock:</span>
        <label for="cantidad"><?php echo$stock ?></label>
      </div>
      <?php 
      echo '<p class="descripcion">'.$descripcion.'</p>';
      ?>


      <button class="btn-pedido">Realizar Pedido</button>
    </div>
     
    
    
    
    
  <!==//?====REVIEWS =======>
  <!--//? ======= REVIEWS ======= -->

  </main>

  <section class="reviews" id="reviews">
    <div class="middle-text">
      <h4> Nuestros Clientes</h4>
      <h2>Reseña de mis clientes</h2>
    </div>
  </section>

 <section class="reviews-content">
    
<!---//!COMENTARIO MIO-->


    



      <?php
    if(isset($_SESSION['usuario'])){
      if(isset($_SESSION['estado']) AND $_SESSION['estado']=="pendiente" ){
            echo"Inicie Sesión";
            $apMaterno="";
            $apPaterno="";
            $nombres="";
        }else{
          if(isset($_SESSION['nombres'])){
             $nombres= $_SESSION['nombres'];
          }else{
             $nombres= $_SESSION['nombre'];
          }
         
          $apMaterno= $_SESSION['apMaterno'];
          $apPaterno=$_SESSION['apPaterno'];
          $fotousuario= $_SESSION['fotoPerfil'];

?>
<form  action="EnviarResena.php" method="post">
  <div class="box enviarbox">
    <div class="texto">
      <p>
        <textarea name="resena" placeholder="Escribe una reseña..." class="reseña"></textarea>
      </p>
    </div>
      
      <div class="in-box">
        <div class="bx-img">
         <img src="images/<?php echo $fotousuario; ?>" alt="img-avatar">
        </div>
        <div class="bxx-text">
          <h4><?php echo $nombres."<br>".$apPaterno." ".$apMaterno?></h4>
          <h5>Food Blogger</h5>
          <div class="ratings">
            <i class="fa-regular fa-star" data-value="1"></i>
            <i class="fa-regular fa-star" data-value="2"></i>
            <i class="fa-regular fa-star" data-value="3"></i>
            <i class="fa-regular fa-star" data-value="4"></i>
            <i class="fa-regular fa-star" data-value="5"></i>


          </div>
          <?php $idEmpresa = $_GET['empresa'];?>

          <input type="hidden" name="calificacion" id="calificacion" value="0">
          <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
          <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
          <div class="enviarResena">
            <button name="enviarResena">
              Enviar Reseña
            </button>
          </div>
        </div>
      </div>
    </div>
    </form>
    <script>
  const stars = document.querySelectorAll('.ratings i');
  const inputCalificacion = document.getElementById('calificacion');

  stars.forEach(star => {
    star.addEventListener('click', () => {
      const value = star.getAttribute('data-value');
      inputCalificacion.value = value; // Guardamos valor para PHP

      // Cambiar todas las estrellas
      stars.forEach(s => {
        if(s.getAttribute('data-value') <= value){
          s.classList.remove('fa-regular');
          s.classList.add('fa-solid');
        } else {
          s.classList.remove('fa-solid');
          s.classList.add('fa-regular');
        }
      });
    });
  });
</script>
    
  <?php
        }
    }else{
            $apMaterno="";
            $apPaterno="";
            $nombres="";
    }
      
      ?>
      


<?php

$idProducto = $_GET['id']; // Ya lo tienes definido arriba

$sqlidUsuario="SELECT idUsuario FROM resena WHERE idProducto='$idProducto';";
$resultidUsuario = mysqli_query($conexion, $sqlidUsuario);

if(mysqli_num_rows($resultidUsuario) > 0){
while($idusuario = mysqli_fetch_assoc($resultidUsuario)) {
  $idUsuario=$idusuario['idUsuario'];
}

$sqlUsuario="SELECT*FROM usuarioplataforma WHERE idUsuario='$idUsuario';";
$resultUsuario = mysqli_query($conexion, $sqlUsuario);

while($usuario = mysqli_fetch_assoc($resultUsuario)) {
  $fotoUsuario = $usuario['fotoPerfil'];
  $nombreResena=$usuario['nombres'];
  $apPaternoResena=$usuario['apPaterno'];
  $apMaternoResena=$usuario['apMaterno'];
}



$sqlResenas="SELECT*FROM resena WHERE idProducto='$idProducto';";
$resultResenas = mysqli_query($conexion, $sqlResenas);



$nombreCompleto =$nombreResena . " " . $apPaternoResena . " " . $apMaternoResena;

while($resena = mysqli_fetch_assoc($resultResenas)) {
  //RECUPERANDO DATOS
   
    $texto = $resena['texto'];
    $calificacion = $resena['calificacion'];
    
    echo '<div class="box">';
    echo '<p>'.$texto.'</p>';
    echo '<div class="in-box">';
    echo '<div class="bx-img">';
    echo '<img src="images/'.$fotoUsuario.'" alt="img-avatar">';
    echo '</div>';
    echo '<div class="bxx-text">';
    echo '<h4>'.$nombreCompleto.'</h4>';
    echo '<h5>Cliente</h5>';
    echo '<div class="ratings">';
    
    // Mostrar las estrellas según la calificación
    for($i=1; $i<=5; $i++){
        if($i <= $calificacion){
            echo '<i class="fa-solid fa-star"></i>';
        } else {
            echo '<i class="fa-regular fa-star"></i>';
        }
    }

    echo '</div>'; // cerrar ratings
    echo '</div>'; // cerrar bxx-text
    echo '</div>'; // cerrar in-box
    echo '</div>'; // cerrar box
}
}
?>






    
    
    


    
   
    

    
  </section>



  <!-- ======= FOOTER ======= -->
  <footer>
    <p>© 2025 VLEB | Todos los derechos reservados</p>
  </footer>
</body>
</html>
