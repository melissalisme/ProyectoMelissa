<?php
session_start();
include("../../conexion.php");
$idEmpresa = $_SESSION['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    echo"ENTRO AQUI";
//*$_FILES es un array asociativo multidimensional que contiene información sobre los archivos subidos.
    $fotoSEPREC         = $_FILES['foto'];
//Carpeta en la que se guardará
  $directorio_destino = "../../documentos";


//ACEDEMOS A LOS VALORES DEL ARRAY $FILES
//*TMP nos indica la ruta temporal en el servidor donde PHP guarda el archivo  "C:\xampp\tmp\php1234.tmp"
    $tmp_name     = $fotoSEPREC['tmp_name'];
//*NAME: Nombre de la foto miimagen.jpg
    $img_file     = $fotoSEPREC['name'];  
//*TYPE el tipo de imagen que es miimagen/jpg
    $img_type     = $fotoSEPREC['type'];
   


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
                $sqlFotoSEPREC = "UPDATE empresa SET fotoSEPREC='$img_file' WHERE idEmpresa='$idEmpresa'";
                mysqli_query($conexion, $sqlFotoSEPREC);
                $_SESSION['fotoSEPREC'] = $img_file;
                header("Location:../Documentos.php");
                exit;
               
        } else {
            echo "Error al mover la imagen.";
        }
    }else{
        header("Location:../Documentos.php");
                exit;
       
    }
}
?>