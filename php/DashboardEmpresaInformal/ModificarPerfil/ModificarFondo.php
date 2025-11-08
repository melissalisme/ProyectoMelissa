<?php
session_start();
include("../../conexion.php");
$idEmpresa = $_SESSION['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {



    echo"ENTRO AQUI";
//*$_FILES es un array asociativo multidimensional que contiene información sobre los archivos subidos.
    $fondo         = $_FILES['fondo'];
//Carpeta en la que se guardará
  $directorio_destino = "../../../img";


//ACEDEMOS A LOS VALORES DEL ARRAY $FILES
//*TMP nos indica la ruta temporal en el servidor donde PHP guarda el archivo  "C:\xampp\tmp\php1234.tmp"
    $tmp_name     = $fondo['tmp_name'];
//*NAME: Nombre de la foto miimagen.jpg
    $img_file     = $fondo['name'];  
//*TYPE el tipo de imagen que es miimagen/jpg
    $img_type     = $fondo['type'];

//*STRPOS: Devuelve un número si la encuentra (posición donde empieza) o false si no la encuentra.
//SI NO ESTA VACIO(!empty) Y ES DE TIPO IMAGEN(strpos) JPEG O JPG O PNG ENTONCES....



    if(!empty($tmp_name) && (strpos($img_type, "gif") !== false or
    strpos($img_type, "jpeg") !== false or 
    strpos($img_type, "jpg") !== false or
    strpos($img_type, "png") !== false)) 
    {

        //DONDE SE GUARDARA LA IMAGEN 
        $destino = $directorio_destino . '/' . $img_file; 

        //Cambia la direccion temoporal de la imagen (tmp) al nuevo destino
         if (move_uploaded_file($tmp_name, $destino)) {
            //ACTUALIZA
                $sqlFondo = "UPDATE empresa SET fondo='$img_file' WHERE idEmpresa='$idEmpresa'";
                mysqli_query($conexion, $sqlFondo);
                $_SESSION['fondo'] = $img_file;
                header("Location:../PerEmpresa.php");
                exit;
               
        } else {
            echo "Error al mover la imagen.";
        }
    }else{
        header("Location:../PerEmpresa.php");
                exit;
       
    }
}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $fondo="FONDO.png";
        $sqlFondo = "UPDATE empresa SET fondo='$fondo' WHERE idEmpresa='$idEmpresa'";
        mysqli_query($conexion, $sqlFondo);
        $_SESSION['fondo'] = $fondo;
                header("Location:../PerEmpresa.php");
                exit;
}
?>