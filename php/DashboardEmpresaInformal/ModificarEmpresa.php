<?php
session_start();
include("../conexion.php");

// Verificamos que el formulario fue enviado
if(isset($_POST['nombreUsuario'])) {

    $idEmpresa = $_SESSION['idEmpresa']; // ID del usuario logueado
    $idPropietario= $_SESSION['idPropietario'];
    // Recibimos los datos del formulario
    $nombreEmpresa = $_POST['nombreEmpresa'];
    $nombreUsuario = $_POST['nombreUsuario'];
    $password = $_POST['password'];

    $rubros=$_POST['rubros'];

    $nombre = $_POST['nombre'];
    $apPaterno = $_POST['apPaterno'];
    $apMaterno = $_POST['apMaterno'];
    $fechaNac = $_POST['fechaNac'];
    $ci = $_POST['ci'];
    $genero = $_POST['genero'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
   
   
    $sqlempresa= "UPDATE empresa SET 

                nombreUsuario='$nombreUsuario',
                nombreEmpresa='$nombreEmpresa',
                password='$password',
                email='$email',
                nroTelefono='$telefono'

            WHERE idEmpresa='$idEmpresa'";

    if(mysqli_query($conexion, $sqlempresa)){
         
            $_SESSION['usuario']=$nombreUsuario;
            $_SESSION['telefono'] = $telefono;
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;

        } else {
            echo "Error: " . mysqli_error($conexion);
        }




        $sqlPropietario= "UPDATE propietario SET 

                fechaNac='$fechaNac',
                apPaterno='$apPaterno',
                apMaterno='$apMaterno',
                nombre='$nombre'

            WHERE idPropietario='$idPropietario'";

    if(mysqli_query($conexion, $sqlPropietario)){
            
            $_SESSION['fechaNac'] = $fechaNac;
            $_SESSION['apPaterno'] = $apPaterno;
            $_SESSION['apMaterno'] = $apMaterno;
            $_SESSION['nombre'] = $nombre;
           

        } else {
            echo "Error: " . mysqli_error($conexion);
        }

        $sqlEliminarRubro="DELETE FROM empresa_rubro WHERE idEmpresa = $idEmpresa";
        mysqli_query($conexion, $sqlEliminarRubro);

        $nuevosRubros = [];
            foreach($rubros as $rubroNombre){
                //ME DA EL ID DEL RUBRO QUE SELECCIONE
                $resultadoRubro = mysqli_query($conexion, "SELECT idRubro FROM rubro WHERE nombreRubro='$rubroNombre'");
                if($rowRubro = mysqli_fetch_assoc($resultadoRubro)){
                    $idRubro = $rowRubro['idRubro'];
                    mysqli_query($conexion, "INSERT INTO empresa_rubro (idEmpresa, idRubro) VALUES ($idEmpresa, $idRubro)");
                    $nuevosRubros[] = $rubroNombre;
                }
            }
        echo "<script>alert('Datos actualizados correctamente'); window.location.href='PerEmpresa.php';</script>";     
}

?>

