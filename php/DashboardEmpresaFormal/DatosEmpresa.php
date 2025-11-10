<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel con Sidebar</title>
      <!-- Line Awesome para iconos -->
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
  <link rel="stylesheet" href="../../css/DashboardEmpresa/DatoEmpresa.css">
  <!-- Line Awesome para iconos -->
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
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
        <img class="profile-img" src="../images/<?php echo $fotoPerfil; ?>" alt="Perfil"> 
        <h4><?php echo $nombre; ?></h4>
        <a href="#">Editar Perfil</a>
      </div>

      <div class="side-menu">
        <ul>
         
          <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
          <li><a href="PerEmpresa.php"><span class="las la-home"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosEmpresa.php" class="active"><span class="las la-user-alt"></span><small>Informacion de la Empresa</small></a></li>
            <li><a href="Catalogo.php"><span class="las la-shopping-cart"></span><small>Catalogo</small></a></li>
            <li><a href="InventarioEmpresa.php" ><span class="las la-clipboard-list"></span><small>Inventario</small></a></li>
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
  </div>







  <main class="registro-body">
  <div class="registro-fondo">
    <div class="Logo-container">
      <a href="#" class="logo" aria-label="Ir al inicio">
        <img src="../../img/Logos/VLEB-FINALBLANCO.png" alt="VLEB">
      </a>
    </div>
    <div class="registro-container">
        <div class="registro-box">
          <h2 class="tituloDatosP"> Información de mi Empresa</h2>
          <form action="ModificarEmpresa.php" method="POST" class="formulario">
            <?php
             
              include("../conexion.php");
              $password=$_SESSION['password'];
              $email=$_SESSION['email'];
              $telefono= $_SESSION['telefono'];
              $foto= $_SESSION['fotoPerfil'];

              $nombre= $_SESSION['nombre'];
              $fechaNac=$_SESSION['fechaNac'];
              $apPaterno=$_SESSION['apPaterno'];
              $apMaterno= $_SESSION['apMaterno'];
              $ci= $_SESSION['ci'];

              $seprec=$_SESSION['seprec'];          // solo formal
              $nit=$_SESSION['nit'];   
              
              $direccion=$_SESSION['direccion'];

              $nombreusuario=$_SESSION['usuario'];
              $nombreEmpresa=$_SESSION['nombreEmpresa'];
              $nombre=$_SESSION['nombre'];
              $rubrosSeleccionados = isset($_SESSION['nombreRubros']) ? $_SESSION['nombreRubros'] : [];
              $metodosSeleccionados = isset($_SESSION['nombreMetodoPago']) ? $_SESSION['nombreMetodoPago'] : [];


            echo'<label for="nombreEmpresa">Nombre de su Empresa</label>';
            echo'<input type="text" name="nombreEmpresa" required value="'.$nombreEmpresa.'">';

            echo'<label for="seprec">Número de Matricula de Comercio</label>';
            echo'<input type="number" name="seprec" required value="'.$seprec.'">';

            echo'<label for="nit">Número de Identificación Tributaria</label>';
            echo'<input type="number" name="nit" required value="'.$nit.'">';

            echo'<label for="direccion">Dirección comercial</label>';
            echo'<input type="text" name="direccion" required value="'.$direccion.'">';

            echo'<label for="nombreUsuario">Nombre de Usuario</label>';
            echo'<input type="text" name="nombreUsuario" required value="'.$nombreusuario.'">';

            echo'<label for="password">Contraseña</label>';
            echo'<input type="password" name="password" required value="'.$password.'">';

            echo'<label for="nombre">Nombre</label>';
            echo'<input type="text" name="nombre" required value="'.$nombre.'">';

            echo'<label for="apPaterno">Apellido Paterno</label>';
            echo'<input type="text" name="apPaterno" required value="'.$apPaterno.'">';

            echo'<label for="apMaterno">Apellido Materno</label>';
            echo'<input type="text" name="apMaterno" required value="'.$apMaterno.'">';
            
            echo'<label for="fechaNac">Fecha de Nacimiento</label>';
            echo'<input type="date" name="fechaNac" required value="'.$fechaNac.'">';

            echo'<label for="ci">CI</label>';
            echo'<input type="text" name="ci" required value="'.$ci.'">';

            echo'<label for="genero">Género</label>';
            echo'<select name="genero" required>';
            echo'<option value="Femenino">Femenino</option>';
            echo'<option value="Masculino">Masculino</option>';
            echo'<option value="Otro">Otro</option>';
            echo'<option value="Prefiero no decirlo">Prefiero no decirlo</option>';
            echo'</select>';


            echo'<label for="telefono">Teléfono</label>';
            echo'<input type="tel" name="telefono" required value="'.$telefono.'">';


            echo'<label for="email">Correo Electrónico</label>';
            echo'<input type="email" name="email" required value="'.$email.'">';

 ?>
                        <!-- RUBROS -->
            <label><b>¿Qué tipo de productos vende?</b></label><br>
            <div class="productos-vende">
           
            <input type="checkbox" name="rubros[]" value="Electrónica" 
              <?php if(in_array("Electrónica", $rubrosSeleccionados)) echo "checked"; ?> > Electrónica<br>
            <input type="checkbox" name="rubros[]" value="Ropa y Accesorios" 
              <?php if(in_array("Ropa y Accesorios", $rubrosSeleccionados)) echo "checked"; ?> > Ropa y Accesorios<br>
            <input type="checkbox" name="rubros[]" value="Hogar y Muebles" 
              <?php if(in_array("Hogar y Muebles", $rubrosSeleccionados)) echo "checked"; ?> > Hogar y Muebles<br>
            <input type="checkbox" name="rubros[]" value="Alimentos y Bebidas" 
              <?php if(in_array("Alimentos y Bebidas", $rubrosSeleccionados)) echo "checked"; ?> > Alimentos y Bebidas<br>

            <input type="checkbox" name="rubros[]" value="Salud y Belleza" 
              <?php if(in_array("Salud y Belleza", $rubrosSeleccionados)) echo "checked"; ?> > Salud y Belleza<br>

            <input type="checkbox" name="rubros[]" value="Deportes y Aire Libre" 
              <?php if(in_array("Deportes y Aire Libre", $rubrosSeleccionados)) echo "checked"; ?> > Deportes y Aire Libre<br>

            <input type="checkbox" name="rubros[]" value="Juguetes y Juegos" 
              <?php if(in_array("Juguetes y Juegos", $rubrosSeleccionados)) echo "checked"; ?> > Juguetes y Juegos<br>

            <input type="checkbox" name="rubros[]" value="Libros y Material de oficina" 
              <?php if(in_array("Libros y Material de oficina", $rubrosSeleccionados)) echo "checked"; ?> > Libros y Material de oficina<br>

            <input type="checkbox" name="rubros[]" value="Automotriz" 
              <?php if(in_array("Automotriz", $rubrosSeleccionados)) echo "checked"; ?> > Automotriz<br>

            <input type="checkbox" name="rubros[]" value="Viajes y Servicios" 
              <?php if(in_array("Viajes y Servicios", $rubrosSeleccionados)) echo "checked"; ?> > Viajes y Servicios<br>
            </div>

            <button type="submit" class="btn-guardar">Guardar Cambios</button>
          </form>
        </div>
    </div>
  </div>
</main>


</body>
</html>