<?php
session_start();
include("../../conexion.php");
 $idEmpresa = $_SESSION['idEmpresa'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario

    if(!empty($_POST['LinkTikTok'])) {
       $LinkTikTok = $_POST['LinkTikTok'];
        $sqltiktok= "UPDATE empresa SET 
            linkTikTok='$LinkTikTok'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqltiktok);
        $_SESSION['LinkTikTok'] = $LinkTikTok;

    }else{
        echo "<script>
        alert('Noooooooo VACIOO');
        window.location.href = '../PerEmpresa.php';
        </script>";
        exit();
    }
    
        header("Location:../PerEmpresa.php");  
}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $LinkTikTok="";
        $sqltiktok= "UPDATE empresa SET 
            linkTikTok='$LinkTikTok'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqltiktok);
        
        $_SESSION['LinkTikTok'] ="";
        header("Location:../PerEmpresa.php");
}

?>
