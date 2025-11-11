<?php
session_start();
include("../../conexion.php");
$idEmpresa=$_POST['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['nombreUsuario'])) {
        $nombreUsuario = $_POST['nombreUsuario'];
        $sqlNombre= "UPDATE empresa SET 
            nombreUsuario='$nombreUsuario'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlNombre);
           $_SESSION['nombreUsuario'] = $nombreUsuario;
           echo$nombreUsuario;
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
