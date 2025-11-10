<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel con Sidebar</title>
    <!-- MIS ESTILOS-->
    <link rel="stylesheet" href="../../css/DashboardEmpresa/Per4.css">
    <!-- Line Awesome para iconos -->
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    
    <!---FONTAWESOME CARPETA--->
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

    <!---LIBRERIA PARA PONER SCRIPTS DE ALERTAS--->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!--MONSERRAT FUENTE-->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
<?php
    session_start();
    include('../conexion.php');
    $fotoPerfil=$_SESSION['fotoPerfil'];
    $nombre=$_SESSION['nombre'];
    
?>

  <!-- IniciarSesion.php -->
<?php
if(isset($_GET['inicio'])){ ?>
<script>
Swal.fire({
  icon: "success",
  title: "¡Bienvenido!",
  html: '<p style="font-size: 20px;"> Inicio de Sesión Exitoso</p>',
  showConfirmButton: false,
  timer: 1800
});
</script>
<?php } ?>





  <!-- Sidebar -->
  <input type="checkbox" id="menu-toggle">
  <div class="sidebar">
    <div class="side-header">
      <h3 class="logo">V<span>LEB</span></h3>
    </div>

    <div class="side-content">
      <div class="profile">
        <img class="profile-img" src="../images/<?php echo $fotoPerfil; ?>" alt="Perfil"> 
        <h4><?php echo $nombre; ?></h4>
        <a href="#">Editar Perfil</a>
      </div>

      <div class="side-menu">
        <ul>
            <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
            <li><a href="PerEmpresa.php"class="active"><span class="las la-home"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosEmpresa.php" ><span class="las la-user-alt"></span><small>Informacion de la Empresa</small></a></li>
            <li><a href="Catalogo.php"><span class="las la-shopping-cart"></span><small>Catalogo</small></a></li>
            <li><a href="InventarioEmpresa.php"><span class="las la-clipboard-list"></span><small>Inventario</small></a></li>
            <li><a href="RegistroInv.php"><span class="las la-edit"></span><small>Registrar</small></a></li>
            <li><a href="Documentos.php"><span class="las la-edit"></span><small>NIT- Matricula de Comercio</small></a></li>
          
        </ul>
      </div>
    </div>
  </div>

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
        <?php
                $nombreusuario=  $_SESSION['usuario'];
                $fotoPerfil=$_SESSION['fotoPerfil'];
               

                if(isset($_SESSION['descripcionEmpresa'])){
                     $descripcion= $_SESSION['descripcionEmpresa'];
                }else{
                     $descripcion="";
                }

                if(isset($_SESSION['LinkTikTok'])AND isset($_SESSION['LinkFacebook']) AND isset($_SESSION['LinkInstagram']) ){
                $LinkTikTok=$_SESSION['LinkTikTok'];
                $LinkInstagram=$_SESSION['LinkInstagram'];
                $LinkFacebook=$_SESSION['LinkFacebook'];  
                }else{
                $LinkTikTok="";
                $LinkInstagram="";
                $LinkFacebook=""; 
                }

                  if($_SESSION['fondo']=="") {
                    $fondo="FONDO.png";
                }else{
                    $fondo=$_SESSION['fondo'];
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
                echo'<h3 class="titulo">'.$nombreusuario.'</h3>';


                echo'<p class="texto">'.$descripcion.'</p>';    
?>

                    <div class="botenes-bio">
                        <a href="DatosEmpresa.php" class="BtnDatosPersonales">
                                <i class="fa-solid fa-user"></i>
                            Información de mi Empresa
                        </a>
                         <a href="RegistroInv.php" class="BtnAyuda">
                                <i class="fa-solid fa-user"></i>
                            Inventario
                        </a>
                        
                    </div>
            </div>
<!--  Formulario Cambiar Datos -->
            <div class="perfil-usuario-cambiar">
                        <div class="contenedor2">
                        <div class="formulario">
                          
                                
                                    <table class="2">
                                        <tr>
                                            <td colspan="2">
                                                <div>
                                                    <h2>Editar Perfil</h2>
                                                </div>
                                            </td>
                                        </tr> 
                                        
                    
                                <!-- Descripción -->
                                 <form action="ModificarPerfil/ModificarDescrip.php" method="post" enctype="multipart/form-data" >
                                        <tr>
                                            <td>
                                                <div class="input-contenedor2" >
                                                    <i class="la la-folder"></i>
                                                    <textarea name="descripcion" placeholder="Escribe tu descripción aquí" rows="5"><?php echo$descripcion?></textarea>
                                                    <label for="descripción">Descripción</label>
                                                </div>

                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button type="submit" name="accion" value="modificar">
                                                        <span class="las la-edit"></span>
                                                    </button>
                                                    <button type="submit" name="accion" value="eliminar">
                                                        <span class="las la-trash-alt"></span>
                                                    </button>
                                                </div>                                              
                                            </td>
                                            
                                        </tr>
                                    </form>

                                <!-- Foto de Perfil -->
                                  <form action="ModificarPerfil/ModificarFoto.php" method="post" enctype="multipart/form-data" >
                                        <tr>
                                            <td>
                                                <div class="input-contenedor2">
                                                    <i class="las la-calendar"></i>
                                                    <input type="file" name="foto" value="<?php echo$fotoPerfil?>">
                                                    <label for="foto">Foto de Perfil</label>
                                                </div>
                                            </td>
                                              <td>
                                                <div class="actions">
                                                <button type="submit" name="accion" value="modificar">
                                                    <span class="las la-edit"></span>
                                                </button>
                                                <button type="submit" name="accion" value="eliminar">
                                                    <span class="las la-trash-alt"></span>
                                                </button>
                                            </div>                                              
                                            </td>
                                        </tr>
                                    </form>
                                     <!-- Foto de    Fondo de Perfil -->
                                  <form action="ModificarPerfil/ModificarFondo.php" method="post" enctype="multipart/form-data" >
                                        <tr>
                                            <td>
                                                <div class="input-contenedor2">
                                                    <i class="las la-calendar"></i>
                                                    <input type="file" name="fondo" value="<?php echo$fondo?>">
                                                    <label for="foto">Foto de Fondo</label>
                                                </div>
                                            </td>
                                              <td>
                                                <div class="actions">
                                                <button type="submit" name="accion" value="modificar">
                                                    <span class="las la-edit"></span>
                                                </button>
                                                <button type="submit" name="accion" value="eliminar">
                                                    <span class="las la-trash-alt"></span>
                                                </button>
                                            </div>                                              
                                            </td>
                                        </tr>
                                    </form>
                                <!-- Links de Redes Sociales -->
                                        <!-- Tik Tok-->
                                    <form action="ModificarPerfil/ModificarTikTok.php" method="post" enctype="multipart/form-data" >
                                        <tr>
                                            <td >
                                                <div class="input-contenedor2" >
                                                    <i class="la la-folder"></i>
                                                    <input type="text" name="LinkTikTok"value="<?php echo$LinkTikTok?>">
                                                    <label for="descripción">Link de Tik Tok</label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button type="submit" name="accion" value="modificar">
                                                        <span class="las la-edit"></span>
                                                    </button>
                                                    <button type="submit" name="accion" value="eliminar">
                                                        <span class="las la-trash-alt"></span>
                                                    </button>
                                                </div>                                              
                                            </td>
                                        </tr>
                                    </form>
                                        <!-- Instagram -->
                                    <form action="ModificarPerfil/ModificarInstagram.php" method="post" enctype="multipart/form-data" >
                                        <tr>
                                            <td>
                                                <div class="input-contenedor2" >
                                                    <i class="la la-folder"></i>
                                                    <input type="text" name="LinkInstagram"value="<?php echo$LinkInstagram?>">
                                                    <label for="descripción">Link de Instagram</label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button type="submit" name="accion" value="modificar">
                                                        <span class="las la-edit"></span>
                                                    </button>
                                                    <button type="submit" name="accion" value="eliminar">
                                                        <span class="las la-trash-alt"></span>
                                                    </button>
                                                </div>                                              
                                            </td>
                                        </tr>
                                     </form>
                                        <!-- Facebook -->
                                    <form action="ModificarPerfil/ModificarFacebook.php" method="post" enctype="multipart/form-data" >

                                        <tr>
                                            <td>
                                                <div class="input-contenedor2" >
                                                    <i class="la la-folder"></i>
                                                    <input type="text" name="LinkFacebook"value="<?php echo$LinkFacebook?>">
                                                    <label for="descripción">Link de Facebook</label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button type="submit" name="accion" value="modificar">
                                                        <span class="las la-edit"></span>
                                                    </button>
                                                    <button type="submit" name="accion" value="eliminar">
                                                        <span class="las la-trash-alt"></span>
                                                    </button>
                                                </div>                                              
                                            </td>
                                        </tr>
                                     </form>
                                <!-- Botones -->
                                       
                                    </table>
                                            
                                </form>
                        </div>
                      </div>


                    </div>


             <div class="redes-sociales">
                <?php

                echo'<a href="'.$LinkFacebook.'" class="boton-redes facebook fab fa-facebook-f"><i class="icon-facebook"></i></a>';
                echo'<a href="'.$LinkTikTok.'" class="boton-redes tiktok fab fa-tiktok"><i class="icon-tiktok"></i></a>';
                echo'<a href="'.$LinkInstagram.'" class="boton-redes instagram fab fa-instagram"><i class="icon-instagram"></i></a>';
                ?>
            </div>
            
            <div class="perfil-usuario-footer">
                <h3 class="PerfilTitulo"> Perfil</h3>
                <ul class="lista-datos">
                    <li><i class="fa-solid fa-heart"></i> Favoritos</li>
                </ul>

                <br><h3 class="PerfilTitulo"> Soporte</h3>
                <ul class="lista-datos">
                    <li><i class="fa-solid fa-circle-info"></i> Términos y  Condiciones</li>
                    <li><i class="fa-solid fa-circle-info"></i> Políticas de Privacidad</li><br>
                      <li>
                        <a href="" class="Inventario">
                            <i class="fas fa-sign-out"></i>Cerrar Sesión
                        </a>
                    </li>
                </ul>
                
            </div>

        </div>
        
  </section>

    </main>
  </div>

</body>
</html>