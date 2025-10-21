<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mis Datos Personales</title>
  <link rel="stylesheet" href="../../css/DashboardConsumidor/DatosPersonales1.css">
</head>
<body class="registro-body">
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
              session_start();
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
</body>
</html>
