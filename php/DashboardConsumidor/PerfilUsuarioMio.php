<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="../../css/DashboardConsumidor/PerfilUsuario.css">
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

<!---->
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
                $fotoPerfil=$_SESSION['fotoPerfil'];

                echo "<h3 class='titulo'>".$nombreUsuario."</h3>";
                echo "<p class='texto'>"."Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua."."</p>";
                ?>
                    <div class="botenes-bio">
                        
                            <a href="DatosPersoConsumidor.php" class="BtnDatosPersonales">
                                <i class="fa-solid fa-user"></i>
                            Datos Personales
                            </a>
                            <a href="DatosPersoConsumidor.php" class="BtnAyuda">
                                <i class="fa-solid fa-user"></i>
                            Ayuda
                            </a>
                    </div>
            </div>
<!------------------------------------------------------------------------------------------->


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
                        <a href="Inventario.php" class="Inventario">
                            <i class="fa-solid fa-circle-info"></i>
                            Inventario 
                        </a>
                    </li>
                    <li>
                        <a href="../CerrarSesion.php" class="Inventario">
                            <i class="fas fa-sign-out"></i>Cerrar Sesión
                        </a>
                    </li>
                </ul>
                
            </div>


            <div class="redes-sociales">
                <a href="" class="boton-redes facebook fab fa-facebook-f"><i class="icon-facebook"></i></a>
                <a href="" class="boton-redes twitter fab fa-twitter"><i class="icon-twitter"></i></a>
                <a href="" class="boton-redes instagram fab fa-instagram"><i class="icon-instagram"></i></a>
            </div>
        </div>
    </section>
</body>

</html>