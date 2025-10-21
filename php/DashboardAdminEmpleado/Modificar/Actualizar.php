<?php
session_start();

//!TRES TIPOS DE ESTADOS ACEPTADA PENDIENTE RECHAZA BANNEADA
include("../../conexion.php");


$idEmpresa=$_POST['idEmpresa'];
echo $idEmpresa;
if(isset($_POST['accion']) AND $_POST['accion']=='aceptar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario
    $sqlAceptar= "UPDATE empresa SET 
            estado='aceptada'
            WHERE idEmpresa='$idEmpresa' ";
    mysqli_query($conexion, $sqlAceptar);
    
    header("Location:../Empresas.php");

}elseif(isset($_POST['accion']) AND $_POST['accion']=='rechazar'){ 
    $sqlRechazar= "UPDATE empresa SET 
            estado='rechazada'
            WHERE idEmpresa='$idEmpresa' ";
    mysqli_query($conexion, $sqlRechazar);
        
    header("Location:../Empresas.php");
}elseif(isset($_POST['accion']) AND $_POST['accion']=='pendiente'){ 
    $sqlPendiente= "UPDATE empresa SET 
            estado='pendiente'
            WHERE idEmpresa='$idEmpresa' ";
    mysqli_query($conexion, $sqlPendiente);
        
    header("Location:../Empresas.php");
}elseif(isset($_POST['accion']) AND $_POST['accion']=='bannear'){ 
    $sqlBannear= "UPDATE empresa SET 
            estado='banneada'
            WHERE idEmpresa='$idEmpresa' ";
    mysqli_query($conexion, $sqlBannear);
        
    header("Location:../Empresas.php");
}

?>
