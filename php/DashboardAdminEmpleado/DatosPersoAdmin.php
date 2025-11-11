<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel con Sidebar</title>
  <link rel="stylesheet" href="../../css/DashboardEmpresa/DatoEmpresa.css">


  <!-- Line Awesome para iconos -->
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

<!---->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
<?php
                    session_start();
                    include('../conexion.php');
                    
                    $fotoPerfil=$_SESSION['fotoPerfil'];
                    ?>
  <!-- Sidebar -->
  <input type="checkbox" id="menu-toggle">
  <div class="sidebar">
    <div class="side-header">
      <h3 class="logo">MI<span>PYME</span></h3>
    </div>

    <div class="side-content">
      <div class="profile">
        <img class="profile-img"  src="../images/<?php echo $fotoPerfil; ?>" alt="Perfil"> 
        <h4>Eva Garcia</h4>
        <a href="../CerrarSesion.php">Editar Perfil</a>
      </div>

        <div class="side-menu">
        <ul>
          <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
            <li><a href="PerAdmin.php"><span class="fa-solid fa-user"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosPersoAdmin.php"class="active" ><span class="las la-user-alt"></span><small>Informacion Personal</small></a></li>
            <li><a href="SolicitudEmpresas.php"><span class="fa-regular fa-address-card"></span><small>Solicitud Empresas</small></a></li>
            <li><a href="Empresas.php"><span class="fa-solid fa-building-user"></span><small>Empresas</small></a></li>
            <li><a href="EmpresasBanneadas.php"><span class="fa-solid fa-ban"></span><small>Empresas Banneadas</small></a></li>
             <li><a href="InventarioEmpresa.php"><span class="fa-solid fa-boxes-stacked"></span><small>Empresas Inventario</small></a></li>
             <li><a href="RegistroInv.php" ><span class="las la-edit"></span><small>Registro Inventario</small></a></li>
             <li><a href="BannearEmpresas.php"><span class="fa-solid fa-user-slash"></span><small>Bannear Empresas</small></a></li>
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
            <span><a href="#">Salir</a></span>
          </div>
        </div>
      </div>
    </header>

    <main>
     <div class="registro-fondo">
    <div class="Logo-container">
      <a href="#" class="logo" aria-label="Ir al inicio">
        <img src="../../img/Logos/VLEB-FINALBLANCO.png" alt="VLEB">
      </a>
    </div>
    <div class="registro-container">
        <div class="registro-box">
          <h2 class="tituloDatosP">Mis Datos Personales</h2>
          <form action="ModificarUsuario.php" method="POST" class="formulario"> <!----mee falta poner el php-->
            <?php
          
              include("../conexion.php");
 
              $usuario=$_SESSION['usuario'];
              $password=$_SESSION['password'];
              $email=$_SESSION['email'];
              $telefono= $_SESSION['telefono'];
              $nombres= $_SESSION['nombres'];
              $fechaNac=$_SESSION['fechaNac'];
              $apPaterno=$_SESSION['apPaterno'];
              $apMaterno= $_SESSION['apMaterno'];
              $ci= $_SESSION['ci'];
            echo'<label for="usuario">Usuario</label>';
            echo'<input type="text" name="usuario" required value="'.$usuario.'">';

            echo '<label for="ap_paterno">Apellido Paterno</label>';
            echo'<input type="text" name="ap_paterno" required value="'. $apPaterno.'">';

            echo'<label for="ap_materno">Apellido Materno</label>';
            echo'<input type="text" name="ap_materno" required value="'.$apMaterno.'">';

            echo'<label for="nombres">Nombres</label>';
            echo'<input type="text" name="nombres" required value="'.$nombres.'">';
            
            echo'<label for="ci">Carnet de Identidad</label>';
            echo'<input type="text" name="ci" required value="'.$ci.'">';

            echo "<label for='fecha_nac'>Fecha de Nacimiento</label>";
            echo '<input type="date" name="fecha_nac" required value="'.$fechaNac.'">';

            echo'<label for="telefono">Teléfono</label>';
            echo'<input type="tel" name="telefono" required value="'. $telefono .'">';

            echo'<label for="email">Correo Electrónico</label>';
            echo'<input type="email" name="email" required value="'. $email . '">';

            echo'<label for="password">Contraseña</label>';
            echo'<input type="password" name="password" required value="'. $password .'">';
            ?>
          </form>
        </div>
    </div>
  </div>
    </main>
    </div>

</body>
</html>
