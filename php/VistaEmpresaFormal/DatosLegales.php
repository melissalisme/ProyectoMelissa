<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Informacio de empresa</title>
  <link rel="stylesheet" href="../../css/VistaEmpresaFormal/DatosLegales.css">
  <link rel="stylesheet" href="../../css/VistaEmpresaFormal/PerfilEF5.css">
  <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

</head>
 <?php
include('../conexion.php');
$idEmpresa = $_GET['empresa'];
//CONSULTA EMPRESA
$sqlEmpresa="SELECT*FROM empresa WHERE idEmpresa=$idEmpresa";
$resultEmpresa= mysqli_query($conexion, $sqlEmpresa);

while($rowEmpresa = mysqli_fetch_assoc($resultEmpresa)){
    $nombreusuario=$rowEmpresa['nombreUsuario'];
    $nombreEmpresa=$rowEmpresa['nombreEmpresa'];
    $email=$rowEmpresa['email'];
    $telefono=$rowEmpresa['nroTelefono'];
    $fotoPerfil=$rowEmpresa['fotoPerfil'];


    $descripcionEmpresa=$rowEmpresa['descripcionEmpresa'];
    $LinkTikTok=$rowEmpresa['linkTikTok'];
    $LinkInstagram=$rowEmpresa['linkInstagram'];
    $LinkFacebook=$rowEmpresa['linkFacebook'];
    
    $fotoNIT= $rowEmpresa['fotoNIT'];         // solo formal
    $fotoSEPREC= $rowEmpresa['fotoSEPREC']; 
  // 'formal' o 'informal'
    $seprec= $rowEmpresa['seprec'];          // solo formal
    $nit= $rowEmpresa['nit']; 
    $tipoEmpresa=$rowEmpresa['tipoEmpresa'];
    

      }
    ?>

<body class="registro-body">
<?php
echo '<a href="PerfilEmpresaFormal.php?empresa=' . $idEmpresa . 
     '&tipoempresa=' . $tipoEmpresa . '" class="volver">
     <i class="fa-solid fa-chevron-left"></i>
     </a>';
?>


  <div class="registro-fondo">
    <!-- Fila superior: logo y formulario -->
    <div class="Logo-container">
      <a href="#" class="logo">
        <img src="../images/<?php echo $fotoPerfil; ?>" alt="Logo Empresa">
      </a>
    </div>

    <div class="registro-container">
      <div class="registro-box">
        <h2 class="tituloDatosP"> Información de <?php echo $nombreEmpresa;?></h2>
        <form action="ModificarEmpresa.php" method="POST" class="formulario">
          <?php
            echo '<label for="nombreEmpresa">Nombre de su Empresa</label>';
            echo '<input type="text" name="nombreEmpresa" required value="'.$nombreEmpresa.'" readonly>';

            echo '<label for="nombreUsuario">Nombre de Usuario</label>';
            echo '<input type="text" name="nombreUsuario" required value="'.$nombreusuario.'" readonly>';

            echo '<label for="telefono">Teléfono</label>';
            echo '<input type="tel" name="telefono" required value="'.$telefono.'" readonly>';

            echo '<label for="email">Correo Electrónico</label>';
            echo '<input type="email" name="email" required value="'.$email.'" readonly>';

            echo'<label for="seprec">Número de Matricula de Comercio</label>';
            echo'<input type="number" name="seprec" required value="'.$seprec.'">';

            echo'<label for="nit">Número de Identificación Tributaria</label>';
            echo'<input type="number" name="nit" required value="'.$nit.'">';
          ?>
        </form>
      </div>
    </div>
      
     <!-- Nueva sección para documentos -->
  <div class="grupo nit">
      
      <h3>NIT</h3>
      <div class="fotonit">
        <img src="../documentos/<?php echo $fotoNIT; ?>" alt="NIT">
      </div>
    </div>

    <div class="grupo seprec">
      <h3>SEPREC</h3>
      <div class="fotoseprec">
        <img src="../documentos/<?php echo $fotoSEPREC; ?>" alt="SEPREC">
      </div>
  </div>

 
</body>

</html>
