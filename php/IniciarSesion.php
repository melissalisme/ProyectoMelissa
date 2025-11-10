<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="../css/IniciarSesion3.css">
  <link rel="stylesheet" href="../fontawesome/fontawesome-free-7.0.1-web/css/all.css">
  <!---LIBRERIA PARA PONER SCRIPTS DE ALERTAS--->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="container"> 
    
   
    <div class="form-box">
      <h2>Iniciar Sesión</h2>
      <hr>

     <!-- IniciarSesion.php -->
<?php 
if(isset($_GET['error'])){ ?>
<script>
Swal.fire({
  icon: "error",
  title: "Oops...",
  text: "Usuario o ontraseña incorrecta",
  confirmButtonColor:'#F55452',
});
</script>
<?php } ?>


<?php 
if(isset($_GET['estado'])){ 
  if($_GET['estado']=="pendiente"){
  ?>
<script>
Swal.fire({
  icon: "error",
  title: "Oops...",
  text: "Su solicitud aún está pendiente de aprobación. Por favor, espere mientras la revisamos.",
  confirmButtonColor:'#F55452',
});
</script>
<?php }elseif($_GET['estado']=="rechazada"){?>

  <script>
Swal.fire({
  icon: "error",
  title: "Oops...",
  text: "Su solicitud de cuenta fue rechazada. Por favor, contacte con soporte para más información.",
  confirmButtonColor:'#F55452',
});
</script>

<?php }elseif($_GET['estado']=="banneada"){?>
 <script>
Swal.fire({
  icon: "error",
  title: "Cuenta bloqueada",
  text: "Su empresa ha sido bloqueada y no puede acceder a la plataforma. Por favor, contacte con soporte para más información.",
  confirmButtonColor:'#F55452',
});
</script>


<?php }else{?>
<?php }
}
?>
<!---VOOLVER A LA PAGINA PRINCIPAL--->
      <a href="Index.php" class="volver"><i class="fa-solid fa-chevron-left"></i></a>


      <form action="Login.php" method="POST">
        <label>Nombre de Usuario</label>
        <input type="text" name="usuario" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Continuar</button>
      </form>

 
      <div class="google-login">
        <a href="google_login.php" id="btn_session">Iniciar con Google</a>
      </div>

     
      <p>¿No tienes una cuenta? <a href="../html/CrearCuenta.html">Crear una</a></p>
    </div>

  
    <div class="img-box">
      <img src="../img/logos/logoreal6.png" alt="MIPYME logo">
    </div>

  </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  
</body>
</html>
