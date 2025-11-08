<?php
session_start();
include("../../conexion.php");
$idProducto=$_POST['idProducto'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['nombreProducto'])) {
        $nombreProducto = $_POST['nombreProducto'];
        $sqlNombre= "UPDATE producto SET 
            nombreProducto='$nombreProducto'
            WHERE idProducto='$idProducto' ";
        mysqli_query($conexion, $sqlNombre);
           $_SESSION['nombreProducto'] = $nombreProducto;
           echo$nombreProducto;
    }else{
        echo "<script>
        alert('El campo esta vacio');
        window.location.href = '../InventarioEmpresa.php;
        </script>";
        exit();
    }
    
        header("Location:../InventarioEmpresa.php");  
}

?>
