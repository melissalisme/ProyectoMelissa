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



    $foto         = $_FILES['foto'];
    $tmp_name     = $foto['tmp_name'];
    $directorio_destino = "../images";

    $img_file     = $foto['name'];
    $img_type     = $foto['type'];
   
    

    if(!empty($tmp_name) && (strpos($img_type, "gif") !== false || 
    strpos($img_type, "jpeg") !== false || 
    strpos($img_type, "jpg") !== false || 
    strpos($img_type, "png") !== false)) 
    {
        $destino = $directorio_destino . '/' . $img_file; 
         if (move_uploaded_file($tmp_name, $destino)) {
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
