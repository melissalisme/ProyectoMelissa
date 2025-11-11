<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />


    
    <link rel="stylesheet" href="../../css/DashboardConsumidor/PerfilUsuario2.css">



    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    
    <!---FONTAWESOME CARPETA--->
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
<!---->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
     <?php
                session_start();
                include('../conexion.php');

                if (!isset($_SESSION['fotoPerfil']) OR $_SESSION['fotoPerfil'] == "") {
                    $fotoPerfil = "perfildefault.png";
                } else {
                    $fotoPerfil = $_SESSION['fotoPerfil'];
                    
                }


               if (isset($_SESSION['LinkTikTok']) && !empty($_SESSION['LinkTikTok'])) {
                    $LinkTikTok = $_SESSION['LinkTikTok'];
                } else {
                    $LinkTikTok = "";
                }

                if (isset($_SESSION['LinkInstagram']) && !empty($_SESSION['LinkInstagram'])) {
                    $LinkInstagram = $_SESSION['LinkInstagram'];
                } else {
                    $LinkInstagram = "";
                }

                if (isset($_SESSION['LinkFacebook']) && !empty($_SESSION['LinkFacebook'])) {
                    $LinkFacebook = $_SESSION['LinkFacebook'];
                } else {
                    $LinkFacebook = "";
                }
                
               if (!isset($_SESSION['fondo']) OR  $_SESSION['fondo'] == "") {
                    $fondo = "FONDO.png";
                } else {
                    $fondo = $_SESSION['fondo'];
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
                 $nombreUsuario=$_SESSION['usuario'];
               
            

                

                            
                echo "<h3 class='titulo'>".$nombreUsuario."</h3>";
                echo "<p class='texto'>".""."</p>";

                

                ?>
                    <div class="botenes-bio">
                        
                            <a href="DatosPersoConsumidor.php" class="BtnDatosPersonales">
                                <i class="fa-solid fa-user"></i>
                            Datos Personales
                            </a>

                            <a href="../Index.php" class="BtnAyuda">
                                <span class="fa-solid fa-house"></span> Inicio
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
<!------------------------------------------------------------------------------------------->



             

            <div class="perfil-usuario-footer">
               
                

                <br><h3 class="PerfilTitulo"> Soporte</h3>
                <ul class="lista-datos">
                   
                    <li>
                        <a href="../CerrarSesion.php" class="Inventario">
                            <i class="fas fa-sign-out"></i>Cerrar Sesión
                        </a>
                    </li>
                </ul>
                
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
</body>

</html>