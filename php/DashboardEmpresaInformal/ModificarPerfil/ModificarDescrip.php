<?php
session_start();
include("../../conexion.php");
 $idEmpresa = $_SESSION['idEmpresa'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario

    if(!empty($_POST['descripcion'])) {
        $descripcion = $_POST['descripcion'];
        $sqldescripcion= "UPDATE empresa SET 
            descripcionEmpresa='$descripcion'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqldescripcion);
         $_SESSION['descripcionEmpresa'] = $descripcion;
    }else{
        echo "<script>
        alert('El campo esta vacio');
        window.location.href = '../PerEmpresa.php';
        </script>";
        exit();
    }
    
        header("Location:../PerEmpresa.php");  
}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $descripcion="";
       $sqldescripcion= "UPDATE empresa SET 
            descripcionEmpresa='$descripcion'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqldescripcion);
         $_SESSION['descripcionEmpresa'] = $descripcion;
        header("Location:../PerEmpresa.php");
}

?>
