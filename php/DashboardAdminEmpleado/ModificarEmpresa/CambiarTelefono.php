<?php
session_start();
include("../../conexion.php");
$idEmpresa=$_POST['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['nroTelefono'])) {
        $telefono = $_POST['nroTelefono'];
        $sqlTelefono= "UPDATE empresa SET 
            nroTelefono='$telefono'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlTelefono);
           $_SESSION['nombreUsuario'] = $nombreUsuario;
           echo$Telefono;
    }else{
        echo "<script>
        alert('El campo esta vacio');
        window.location.href = '../InventarioEmpresa.php;
        </script>";
        exit();
    }  
        header("Location:../Empresas.php");  
}

?>
