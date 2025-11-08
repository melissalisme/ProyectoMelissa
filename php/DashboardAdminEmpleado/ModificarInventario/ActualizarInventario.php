<?php
session_start();


include("../../conexion.php");


$idEmpresa=$_POST['idEmpresa'];
$idProducto=$_POST['idProducto'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario
        $sqlModificar= "UPDATE empresa SET 
                estado='aceptada'
                WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlAceptar);
        header("Location:../SolicitudEmpresas.php");

}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $sqlEliminar= "DELETE FROM producto WHERE idProducto = '$idProducto'";
        mysqli_query($conexion, $sqlEliminar);
        header("Location:../InventarioEmpresa.php");
        
}

?>
