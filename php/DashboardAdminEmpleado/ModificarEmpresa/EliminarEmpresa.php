<?php
session_start();


include("../../conexion.php");


$idEmpresa=$_POST['idEmpresa'];
if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
   // ID del usuario logueado
    // Recibimos los datos del formulario
        $sqlModificar= "UPDATE empresa SET 
                estado='aceptada'
                WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlAceptar);
        header("Location:../SolicitudEmpresas.php");

}elseif(isset($_POST['accion']) AND $_POST['accion']=='eliminar'){ 
        $sqlEliminarSucursal= "DELETE FROM sucursal WHERE idEmpresa = '$idEmpresa'";
        mysqli_query($conexion, $sqlEliminarSucursal);

        $sqlEliminarProducto= "DELETE FROM producto WHERE idEmpresa = '$idEmpresa'";
        mysqli_query($conexion, $sqlEliminarProducto);

        $SqlEliminarRubro= "DELETE FROM rubro WHERE idEmpresa = '$idEmpresa'";
        mysqli_query($conexion, $sqlEliminarSucursal);

        $SqlEliminarEmpresa= "DELETE FROM empresa WHERE idEmpresa = '$idEmpresa'";
        mysqli_query($conexion, $SqlEliminarEmpresa);

        header("Location:../Empresas.php");
        
}

?>
