<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="../css/IniciarSesion.css">
</head>
<body>
  <div class="container">
    
   
    <div class="form-box">
      <h2>Iniciar Sesión</h2>
      <hr>
      <?php
      if (isset($_GET['error'])){
      ?>

      <p class="error">

      <?php
      echo $_GET['error']
      ?>

      </p>
      l
      <?php
      }
      ?>
      <hr>

      <form action="Login.php" method="POST">
        <label>Nombre de Usuario</label>
        <input type="text" name="usuario" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Continuar</button>
      </form>

 
      <div class="google-login">
        <a href="google_login.php">Iniciar con Google</a>
      </div>

     
      <p>¿No tienes una cuenta? <a href="../html/QueSoy.html">Crear una</a></p>
    </div>

  
    <div class="img-box">
      <img src="../img/logoreal2.png" alt="Proyecto VLEP logo featuring stylized letters VLEP in blue and green with a welcoming and professional tone, set against a clean white background">
    </div>

  </div>
</body>
</html>

