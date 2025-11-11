<?php
session_start();
include("../../conexion.php");
$idEmpresa=$_POST['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['nombreEmpresa'])) {
        $nombreEmpresa = $_POST['nombreEmpresa'];
        $sqlNombre= "UPDATE empresa SET 
            nombreEmpresa='$nombreEmpresa'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlNombre);
           $_SESSION['nombreEmpresa'] = $nombreEmpresa;
           echo$nombreEmpresa;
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
