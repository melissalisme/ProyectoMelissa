<?php
include 'conexion.php';

$fechaNac    = $_POST['fechaNac'];
$nombreUsuario= $_POST['nombreUsuario'];
$apPaterno    = $_POST['apPaterno'];
$apMaterno    = $_POST['apMaterno'];
$nombres      = $_POST['nombres'];
$telefono     = $_POST['telefono'];
$email        = $_POST['email'];
$password     = $_POST['password'];
$foto         = $_FILES['foto'];

$tmp_name     = $foto['tmp_name'];
$directorio_destino = "images";

$img_file     = $foto['name'];
$img_type     = $foto['type'];



$check_empresa_sql = "SELECT * FROM empresa WHERE nombreUsuario='$nombreUsuario' OR nombreEmpresa='$nombreEmpresa'";
$result_empresa = mysqli_query($conexion, $check_empresa_sql);

// VERIFICAMOS EL USUARIO EN LA TABLA USUARIOPLATAFORMA
$check_usuario_sql = "SELECT * FROM usuarioplataforma WHERE nombreUsuario='$nombreUsuario'";
$result_usuario = mysqli_query($conexion, $check_usuario_sql);

if (mysqli_num_rows($result_empresa) > 0) {
    // Usuario o empresa ya existen
    echo '<script>
    alert("El nombre de usuario o la empresa ya existen en la tabla empresa.");
    window.location="../html/crearcuentavendedorinformal.html";
    </script>';
} elseif (mysqli_num_rows($result_usuario) > 0) {
    // Usuario ya existe en la otra tabla
    echo '<script>
    alert("El nombre de usuario ya existe en la tabla de usuarios de plataforma.");
    window.location="../html/crearcuentavendedorinformal.html";
    </script>';
} else{


// Insertar el nombre del archivo, no todo el array
$sql="INSERT INTO usuarioplataforma 
(fechaNac, nombreUsuario, email, telefono, password, nombres, apPaterno, apMaterno, fotoPerfil) 
VALUES 
('$fechaNac','$nombreUsuario','$email', '$telefono', '$password', '$nombres', '$apPaterno','$apMaterno', '$img_file')";



// Validar si es imagen
if (strpos($img_type, "gif") !== false || 
    strpos($img_type, "jpeg") !== false || 
    strpos($img_type, "jpg") !== false || 
    strpos($img_type, "png") !== false) 
{
   
    $destino = $directorio_destino . '/' . $img_file;

    if (mysqli_query($conexion, $sql)) {
        if (move_uploaded_file($tmp_name, $destino)) {
            session_start();
            $_SESSION['fechaNac']=$fechaNac;
            $_SESSION['usuario']= $nombreUsuario;
            $_SESSION['apPaterno']=$apPaterno;
            $_SESSION['apMaterno']=$apMaterno;
            $_SESSION['nombres']=$nombres;
            $_SESSION['telefono']=$telefono;
            $_SESSION['email']=$email;
            $_SESSION['password']=$password;
            $_SESSION['fotoPerfil']=$img_file;

                header("Location:DashboardConsumidor/PerfilUsuarioMio.php");
                exit;

        } else {
            
            exit;
        }
    } else {
        echo "Error en la consulta: " . mysqli_error($conexion);
        exit;
    }
}
}

// Si llegamos hasta aquí es que algo falló
echo "Algo falló";
?>