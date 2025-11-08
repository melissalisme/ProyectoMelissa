<?php
session_start();
include("../../conexion.php");
  $idUsuario = $_SESSION['idUsuario'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario

    if(!empty($_POST['LinkFacebook'])) {
        $LinkFacebook = $_POST['LinkFacebook'];
        $sqlfacebook= "UPDATE usuarioplataforma SET 
            linkFacebook='$LinkFacebook'
            WHERE idUsuario='$idUsuario' ";
        mysqli_query($conexion, $sqlfacebook);
           $_SESSION['LinkFacebook'] = $LinkFacebook;
    }else{
        echo "<script>
        alert('El campo que intento modificar esta vacio, trate eliminandolo si desea quitar el link');
        window.location.href = '../PerfilUsuarioMio.php';
        </script>";
        exit();
    }
    
        header("Location:../PerfilUsuarioMio.php");  
}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $LinkFacebook="";
        $sqlfacebook= "UPDATE usuarioplataforma SET 
            linkFacebook='$LinkFacebook'
            WHERE idUsuario='$idUsuario' ";
        mysqli_query($conexion, $sqlfacebook);
        
        $_SESSION['LinkFacebook'] ="";
        header("Location:../PerfilUsuarioMio.php");
}

?>
