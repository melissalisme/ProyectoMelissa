<?php
session_start();
include("../../conexion.php");
 $idEmpresa = $_SESSION['idEmpresa'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario

   if(!empty($_POST['LinkInstagram'])) {
       $LinkInstagram = $_POST['LinkInstagram'];
        $sqlinstagram= "UPDATE empresa SET 
            linkInstagram='$LinkInstagram'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlinstagram);
         $_SESSION['LinkInstagram'] = $LinkInstagram;
    }else{
        echo "<script>
        alert('Noooooooo VACIOO');
        window.location.href = '../PerEmpresa.php';
        </script>";
        exit();
    }
    
        header("Location:../PerEmpresa.php");  
}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $LinkInstagram="";
        $sqlinstagram= "UPDATE empresa SET 
            linkInstagram='$LinkInstagram'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlinstagram);
        
        $_SESSION['LinkInstagram'] ="";
        header("Location:../PerEmpresa.php");
}

?>
