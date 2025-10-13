<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Vendedor</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="../css/PerfilVendedor.css">
    <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

<!---->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <section class="seccion-perfil-usuario">
        <div class="perfil-usuario-header">
            <div class="perfil-usuario-portada">
                <div class="perfil-usuario-avatar">
                    
                    <img src="../img/perfiles/LOGO FINAL.jpg" alt="img-avatar">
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
                session_start();
                 include('../conexion.php');
                $nombreusuario=  $_SESSION['usuario'];
                $fotoPerfil= $_SESSION['fotoPerfil'];
                echo'<h3 class="titulo">'.$nombreusuario.'</h3>';
                echo'<p class="texto">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                    tempor incididunt ut labore et dolore magna aliqua Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum dicta itaque, natus repellat iusto ad quam quas corrupti numquam nulla quaerat atque iure deleniti nemo aspernatur molestiae assumenda cumque ipsa.
                </p>';
                
                ?>
                    <div class="botenes-bio">
                        <a href="DatosPersoVendedor.php" class="BtnDatosPersonales">
                                <i class="fa-solid fa-user"></i>
                            Información de mi Empresa
                        </a>
                        <button class="BtnAyuda"><i class="fa-solid fa-headset"></i>Ayuda</button>
                    </div>
            </div>
             <div class="redes-sociales">
                <a href="" class="boton-redes facebook fab fa-facebook-f"><i class="icon-facebook"></i></a>
                <a href="" class="boton-redes twitter fab fa-twitter"><i class="icon-twitter"></i></a>
                <a href="" class="boton-redes instagram fab fa-instagram"><i class="icon-instagram"></i></a>
            </div>
            <div class="perfil-usuario-footer">
                <h3 class="PerfilTitulo"> Perfil</h3>
                <ul class="lista-datos">
                    <li><i class="fa-solid fa-heart"></i> Favoritos</li>
                </ul>

                <br><h3 class="PerfilTitulo"> Soporte</h3>
                <ul class="lista-datos">
                    <li><i class="fa-solid fa-circle-info"></i> Términos y  Condiciones</li>
                    <li><i class="fa-solid fa-circle-info"></i> Términos y  Condiciones</li>
                    <li><i class="fa-solid fa-circle-info"></i> Políticas de Privacidad</li><br>
                    <li><i class="fas fa-sign-out"></i>Cerrar Sesión</li>
                </ul>
                
            </div>

        </div>
        
  </section>

    <section class="top-productos">
        <h2 class="heading-1">MIS PRODUCTOS</h2>
        <div class="container-products">
            <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="../../img/productos/mundoverde.jpg" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                            <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                            <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-1">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>
            
                <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                            <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                            <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-1">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>
             <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                            <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                            <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-1">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>
             <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                            <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                            <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-1">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>    
            <!--PRODUCTO-->
            <!--PRODUCTO-->
            <!--PRODUCTO-->
            <!--PRODUCTO-->
            <!--PRODUCTO-->
            <!--PRODUCTO-->
            <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                            <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                            <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-2">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>   
             <!--PRODUCTO-->
            <div class="card-product">
                <div class="container-img">
                    <img src="img/productos/ropa.txt" alt="" class="catimagen">
                    <div class="button-group">
                        <span>
                            <i class="fa-regular fa-eye"></i>
                        </span>
                        <span>
                            <i class="fa-regular fa-heart"></i>
                        </span>
                        <span>
                            <i class="fa-solid fa-code-compare"></i>
                        </span>
                    </div>
                    <div class="content-card-product">
                        <div class="stars"> 
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                            <p class="descripproduct">Esta es una prenda de vestir que reinvindica a los indigenas</p>
                        <h3>Vestido Indigena</h3>
                            <button class="btn-1">Más Información</button>
                        <p class="price">4.60 Bs.</p>
                    </div>
                </div>
            </div>  

        </div>
    </section>
  <section class="seccion-perfil-usuario">
<!------------------------------------------------------------------------------------------->

            

           
        
    </section>
</body>

</html>

