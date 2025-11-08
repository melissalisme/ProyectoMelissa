<?php
session_start();
include("../../conexion.php");
 $idUsuario = $_SESSION['idUsuario'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario

    if(!empty($_POST['LinkTikTok'])) {
       $LinkTikTok = $_POST['LinkTikTok'];
        $sqltiktok= "UPDATE usuarioplataforma SET 
            linkTikTok='$LinkTikTok'
            WHERE idUsuario='$idUsuario' ";
        mysqli_query($conexion, $sqltiktok);
        $_SESSION['LinkTikTok'] = $LinkTikTok;

    }else{
        echo "<script>
        alert('El campo que intento modificar esta vacio, trate eliminandolo si desea quitar el link');
        window.location.href = '../PerfilUsuarioMio.php';
        </script>";
        exit();
    }
    
        header("Location:../PerfilUsuarioMio.php");  
}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $LinkTikTok="";
        $sqltiktok= "UPDATE usuarioplataforma SET 
            linkTikTok='$LinkTikTok'
            WHERE idUsuario='$idUsuario' ";
        mysqli_query($conexion, $sqltiktok);
        
        $_SESSION['LinkTikTok'] ="";
        header("Location:../PerfilUsuarioMio.php");
}

?>
