<?php
session_start();
include("../../conexion.php");
 $idEmpresa = $_SESSION['idEmpresa'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario

    if(!empty($_POST['LinkFacebook'])) {
        $LinkFacebook = $_POST['LinkFacebook'];
        $sqlfacebook= "UPDATE empresa SET 
            linkFacebook='$LinkFacebook'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlfacebook);
           $_SESSION['LinkFacebook'] = $LinkFacebook;
    }else{
        echo "<script>
        alert('Noooooooo VACIOO');
        window.location.href = '../PerEmpresa.php';
        </script>";
        exit();
    }
    
        header("Location:../PerEmpresa.php");  
}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $LinkFacebook="";
        $sqlfacebook= "UPDATE empresa SET 
            linkFacebook='$LinkFacebook'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlfacebook);
        
        $_SESSION['LinkFacebook'] ="";
        header("Location:../PerEmpresa.php");
}

?>
