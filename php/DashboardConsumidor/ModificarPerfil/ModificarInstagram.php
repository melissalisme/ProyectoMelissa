<?php
session_start();
include("../../conexion.php");
 $idUsuario = $_SESSION['idUsuario'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario

   if(!empty($_POST['LinkInstagram'])) {
       $LinkInstagram = $_POST['LinkInstagram'];
        $sqlinstagram= "UPDATE usuarioplataforma SET 
            linkInstagram='$LinkInstagram'
            WHERE idUsuario='$idUsuario' ";
        mysqli_query($conexion, $sqlinstagram);
         $_SESSION['LinkInstagram'] = $LinkInstagram;
    }else{
        echo "<script>
        alert('El campo que intento modificar esta vacio, trate eliminandolo si desea quitar el link');
        window.location.href = '../PerfilUsuarioMio.php';
        </script>";
        exit();
    }
    
        header("Locati(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $LinkInstagram="";
        $sqlinstagram= "UPDATE usuarioplataforma SET 
            linkInstagram='$LinkInstagram'
            WHERE idUsuario='$idUsuario' ";
        mysqli_query($conexion, $sqlinstagram);
        
        $_SESSION['LinkInstagram'] ="";
        header("Location:../PerfilUsuarioMio.php");
}

?>
on:../PerfilUsuarioMio.php");  
}elseif