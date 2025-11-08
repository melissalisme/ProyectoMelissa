<?php
session_start();
include("../../conexion.php");
$idProducto=$_POST['idProducto'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['descripcion'])) {
        $descripcion = $_POST['descripcion'];
        $sqlDescripcion= "UPDATE producto SET 
            descripcion='$descripcion'
            WHERE idProducto='$idProducto' ";
            mysqli_query($conexion, $sqlDescripcion);
           $_SESSION['descripcion'] = $descripcion;
          
    }else{
        echo "<script>
        alert('El campo esta vacio');
        window.location.href = '../InventarioEmpresa.php';
        </script>";
        exit();
        
    }
    
        header("Location:../InventarioEmpresa.php");  
}

?>
