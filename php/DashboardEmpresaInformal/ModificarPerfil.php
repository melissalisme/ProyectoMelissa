<?php
session_start();
include("../conexion.php");

// Verificamos que el formulario fue enviado
if(isset($_POST['Enviar'])) {
   $idEmpresa = $_SESSION['idEmpresa']; // ID del usuario logueado
    // Recibimos los datos del formulario



    
    if(!empty($_POST['descripcion'])) {
        $descripcion = $_POST['descripcion'];
        $sqldescripcion= "UPDATE empresa SET 
            descripcionEmpresa='$descripcion'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqldescripcion);
         $_SESSION['descripcionEmpresa'] = $descripcion;
    }

    if(!empty($_POST['LinkTikTok'])) {
       $LinkTikTok = $_POST['LinkTikTok'];
        $sqltiktok= "UPDATE empresa SET 
            linkTikTok='$LinkTikTok'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqltiktok);
        $_SESSION['LinkTikTok'] = $LinkTikTok;
    }

    if(!empty($_POST['LinkInstagram'])) {
       $LinkInstagram = $_POST['LinkInstagram'];
        $sqlinstagram= "UPDATE empresa SET 
            linkInstagram='$LinkInstagram'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlinstagram);
         $_SESSION['LinkInstagram'] = $LinkInstagram;
    }
    if(!empty($_POST['LinkFacebook'])) {
       $LinkFacebook = $_POST['LinkFacebook'];
        $sqlfacebook= "UPDATE empresa SET 
            linkFacebook='$LinkFacebook'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlfacebook);
           $_SESSION['LinkFacebook'] = $LinkFacebook;
    }


//$_FILES es un array asociativo multidimensional que contiene información sobre los archivos subidos.
    $foto         = $_FILES['foto'];
//Carpeta en la que se guardará
  $directorio_destino = "../images";


//ACEDEMOS A LOS VALORES DEL ARRAY $FILES
//TMP nos indica la ruta temporal en el servidor donde PHP guarda el archivo  "C:\xampp\tmp\php1234.tmp"
    $tmp_name     = $foto['tmp_name'];
//NAME: Nombre de la foto miimagen.jpg
    $img_file     = $foto['name'];  
//TYPE el tipo de imagen que es miimagen/jpg
    $img_type     = $foto['type'];
   


//STRPOS: Devuelve un número si la encuentra (posición donde empieza) o false si no la encuentra.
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
                $sqlFoto = "UPDATE empresa SET fotoPerfil='$img_file' WHERE idEmpresa='$idEmpresa'";
                mysqli_query($conexion, $sqlFoto);
                $_SESSION['fotoPerfil'] = $img_file;
                header("Location:/PerEmpresa.php");
                exit;

        } else {
            echo "Error al mover la imagen.";
        }
    }else{
        header("Location:PerEmpresa.php");
                exit;
       
    }
       
    }

?>
