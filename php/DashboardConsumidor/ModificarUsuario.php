<?php
session_start();
include("../conexion.php");


if(isset($_POST['nombres'])) {

    $usuario=$_POST['usuario'];
     // obtenemos el ID del usuario
    // Recibimos los datos del formulario
    $fechaNac = $_POST['fecha_nac'];
    $apPaterno = $_POST['ap_paterno'];
    $apMaterno = $_POST['ap_materno'];
    $nombres = $_POST['nombres'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $idUsuario= $_SESSION['idUsuario'];


    // Actualizamos los datos en la base de datos
    $sql = "UPDATE usuarioplataforma SET 
                nombreUsuario='$usuario',
                fechaNac='$fechaNac',
                apPaterno='$apPaterno',
                apMaterno='$apMaterno',
                nombres='$nombres',
                telefono='$telefono',
                email='$email',
                password='$password'
            WHERE idUsuario='$idUsuario'";

    if(mysqli_query($conexion, $sql)){
        echo "<script>alert('Datos actualizados correctamente'); window.location.href='PerfilUsuarioMio.php';</script>";
        // Actualizamos también las variables de sesión
        $_SESSION['fechaNac'] = $fechaNac;
        $_SESSION['apPaterno'] = $apPaterno;
        $_SESSION['apMaterno'] = $apMaterno;
        $_SESSION['nombres'] = $nombres;
        $_SESSION['telefono'] = $telefono;
        $_SESSION['email'] = $email;
        $_SESSION['password'] = $password;
        $_SESSION['usuario']= $usuario;

    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>
