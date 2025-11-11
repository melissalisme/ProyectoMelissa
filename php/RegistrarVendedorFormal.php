<?php
include 'conexion.php';

//                                  RECUPERANDO VALORES DEL FORMULARIO
//PROPIETARIO
$fechaNac    = $_POST['fechaNac'];
$nombre=$_POST['nombre'];
$apPaterno=$_POST['apPaterno'];
if(isset($_POST['apMaterno'])){
$apMaterno=$_POST['apMaterno'];
}else{
    $apMaterno="";
}
$ci=$_POST['ci'];
$genero=$_POST['genero'];

//EMPRESA
$nombreEmpresa=$_POST['nombreEmpresa'];
$nombreUsuario=$_POST['nombreUsuario'];
$password=$_POST['password'];

$seprec=$_POST['seprec'];
$nit=$_POST['nit'];

$tipoEmpresa="formal";
$direccion=$_POST['direccion'];
//
//$_FILES es un array asociativo multidimensional que contiene información sobre los archivos subidos.
$foto         = $_FILES['foto'];
$telefono     = $_POST['telefono'];
$email        = $_POST['email'];

//RUBRO
$rubros=$_POST['rubros'];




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
} else {
  //! GUARDAR DATOS DE PROPIETARIO
$sqlPropietario="INSERT INTO propietario
(fechaNac, nombre, apPaterno, apMaterno,ci, genero) 
VALUES 
('$fechaNac','$nombre', '$apPaterno','$apMaterno', '$ci', '$genero')";
$resultPropietario = mysqli_query($conexion, $sqlPropietario);


if($resultPropietario){
    $idPropietario = mysqli_insert_id($conexion); // <-- capturamos el ID del propietario
} else {
    echo "Error al registrar propietario: " . mysqli_error($conexion);
    exit;
}  

//



//!ESTADO DE LA EMPRESA
$estado="pendiente";

//! GUARDAR DATOS DE EMPRESA
$sqlEmpresa = "INSERT INTO empresa (nombreUsuario, password, nroTelefono,  fotoPerfil, nombreEmpresa, email, seprec, nit, tipoEmpresa, idPropietario,estado) 
VALUES ('$nombreUsuario','$password','$telefono','$img_file','$nombreEmpresa','$email', '$seprec','$nit','$tipoEmpresa', '$idPropietario','$estado')";

if(mysqli_query($conexion, $sqlEmpresa)){
    //SI SE INSERTAN LOS DATOS Y SE HACE LA CONEXION
    $idEmpresa = mysqli_insert_id($conexion); // Obtiene el id
} else {
    echo "Error al registrar la empresa: ".mysqli_error($conexion);
    exit;
}
//GUARDAR IMAGENEN
//STRPOS: Devuelve un número si la encuentra (posición donde empieza) o false si no la encuentra.
//VERIFICAMOS SI ES DE TIPO GIF JPEG JPG O PNG

if (strpos($img_type, "gif") !== false || 
    strpos($img_type, "jpeg") !== false || 
    strpos($img_type, "jpg") !== false || 
    strpos($img_type, "png") !== false) 
{
    $destino = $directorio_destino . '/' . $img_file;
    move_uploaded_file($tmp_name, $destino);
}else{
    echo "No es una imagen";
}

//! GUARDAR DATOS DE SUCURSAL
$sqlSucursal="INSERT INTO sucursal
(direccion,idEmpresa) 
VALUES 
('$direccion', '$idEmpresa')";
$resultSucursal = mysqli_query($conexion, $sqlSucursal);



//! ----------------- INSERTAR RUBROS EN TABLA INTERMEDIA -----------------
foreach($rubros as $rubroNombre){
    $res = mysqli_query($conexion, "SELECT idRubro FROM rubro WHERE nombreRubro='$rubroNombre'");
    if($r = mysqli_fetch_assoc($res)){
        $idRubro = $r['idRubro'];
        mysqli_query($conexion, "INSERT INTO empresa_rubro (idEmpresa, idRubro) VALUES ($idEmpresa, $idRubro)");
    }
}

// ----------------- SESIÓN Y REDIRECCIÓN -----------------
session_start();
$_SESSION['usuario'] = $nombreUsuario;
$_SESSION['nombreEmpresa'] = $nombreEmpresa;
$_SESSION['ci'] = $ci;
$_SESSION['fotoPerfil'] = $img_file;
$_SESSION['rubros'] = $rubros; 
$_SESSION['email']=$email;
$_SESSION['fechaNac']=$fechaNac;
$_SESSION['nombre']= $nombre;
$_SESSION['apPaterno']=$apPaterno;
$_SESSION['apMaterno']=$apMaterno;
$_SESSION['password']=$password;
$_SESSION['telefono']=$telefono;


$_SESSION['estado']=$estado;


$_SESSION['tipoEmpresa']=$tipoEmpresa;
$_SESSION['seprec']=$seprec;
$_SESSION['NIT']=$nit;
$_SESSION['direccion']=$direccion;



header("Location:Index.php?registro=pendiente");
        exit();
        }
?>