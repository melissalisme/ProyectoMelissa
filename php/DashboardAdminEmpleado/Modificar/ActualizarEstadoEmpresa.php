<?php
session_start();

//!TRES TIPOS DE ESTADOS ACEPTADA PENDIENTE RECHAZADA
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
        header("Location:../SolicitudEmpresas.php");

}elseif(isset($_POST['accion']) AND $_POST['accion']=='rechazar'){ 
        $sqlRechazar= "UPDATE empresa SET 
                estado='rechazada'
                WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlRechazar);
        
        header("Location:../SolicitudEmpresas.php");
}

?>
