<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel con Sidebar</title>
  <link rel="stylesheet" href="../../css/DashboardEmpresa/Documentos.css">
  <!-- Line Awesome para iconos -->
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
  <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">


   
</head>
<body>
<?php
  session_start();
  include('../conexion.php');
  $fotoPerfil=$_SESSION['fotoPerfil'];
  $nombre=$_SESSION['nombre'];
 
?>
  <!-- Sidebar -->
  <input type="checkbox" id="menu-toggle">
  <div class="sidebar">
    <div class="side-header">
      <h3 class="logo">V<span>LEB</span></h3>
    </div>

    <div class="side-content">
      <div class="profile">
        <img class="profile-img"  src="../images/<?php echo $fotoPerfil; ?>" alt="Perfil">  
        <h4><?php echo $nombre; ?></h4>
        <a href="#">Editar Perfil</a>
      </div>

      <div class="side-menu">
        <ul>
           <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
            <li><a href="PerEmpresa.php"><span class="las la-home"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosEmpresa.php" ><span class="las la-user-alt"></span><small>Informacion de la Empresa</small></a></li>
            <li><a href="Catalogo.php"><span class="las la-shopping-cart"></span><small>Catalogo</small></a></li>
            <li><a href="InventarioEmpresa.php"><span class="las la-clipboard-list"></span><small>Inventario</small></a></li>
            <li><a href="RegistroInv.php"><span class="las la-edit"></span><small>Registrar</small></a></li>
            <li><a href="Documentos.php"class="active"><span class="las la-edit"></span><small>NIT- Matricula de Comercio</small></a></li>
        </ul>
      </div>
    </div>
  </div>
  <?php
   
                 
                 $fotoNIT=$_SESSION['fotoNIT'];  
                 $fotoSEPREC=$_SESSION['fotoSEPREC'];       
  ?>
  <!-- CONTENIDO PRINCIPAL -->
  <div class="main-content">
    <header>
      <div class="header-content">
        <label for="menu-toggle" class="menu-icon">
          <span class="las la-bars"></span>
        </label>
        <div class="header-menu">
          <div class="user">
            <span class="las la-power-off"></span>
            <span><a href="../CerrarSesion.php">Salir</a></span>
          </div>
        </div>
      </div>
    </header>

    <main>
        <div class="documentos">
            <div class="grupo">
                <h3>NIT</h3>
                <div class="fotonit">
                    <img src="../documentos/<?php echo $fotoNIT; ?>" alt="img-avatar">
                </div>
                <div class="cambiar-foto">
                    <form action="ModificarDocumentos/CambiarNIT.php" method="post" enctype="multipart/form-data" >
                        <tr>
                            <td>
                                <div class="input-contenedor2">
                                     <label for="foto">Cambiar Foto NIT</label>
                                    <input type="file" name="foto" value="<?php echo$fotoNIT?>">
                                   
                                </div>
                            </td>
                            <td>
                                <div class="actions">
                                <button type="submit" name="accion" value="modificar">
                                    <span class="las la-edit"></span>
                                </button>

                                </div>                                              
                            </td>
                        </tr>
                    </form>
                </div>
               
            </div>

            <div class="grupo">
                <h3>SEPREC</h3>
                <div class="fotoseprec">
                    <img src="../documentos/<?php echo $fotoSEPREC; ?>" alt="img-avatar">
                </div>
                  <div class="cambiar-foto">
                    <form action="ModificarDocumentos/CambiarSEPREC.php" method="post" enctype="multipart/form-data" >
                        <tr>
                            <td>
                                <div class="input-contenedor2">
                                     <label for="foto">Cambiar Foto SEPREC</label>
                                    <input type="file" name="foto" value="<?php echo$fotoSEPREC?>">
                                   
                                </div>
                            </td>
                            <td>
                                <div class="actions">
                                <button type="submit" name="accion" value="modificar">
                                    <span class="las la-edit"></span>
                                </button>

                                </div>                                              
                            </td>
                        </tr>
                    </form>
                </div>
            </div>
        </div>
    </main>

</div>

</body>
</html>
