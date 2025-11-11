<?php
session_start();

//!TRES TIPOS DE ESTADOS ACEPTADA PENDIENTE RECHAZADA
include("../../conexion.php");

$idEmpresa=$_POST['idEmpresa'];
echo $idEmpresa;
if(isset($_POST['accion']) AND $_POST['accion']=='bannear') {
    echo"entroaquí";
   // ID del usuario logueado
    // Recibimos los datos del formulario
        $sqlBannear= "UPDATE empresa SET 
                estado='banneada'
                WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlBannear);
        header("Location:../BannearEmpresas.php");

}elseif(isset($_POST['accion']) AND $_POST['accion']=='rechazar'){ 
        $sqlRechazar= "UPDATE empresa SET 
                estado='rechazada'
                WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlRechazar);
        
        header("Location:../BannearEmpresas.php");
}

?>
