<?php
session_start();
include("../../conexion.php");
$idProducto=$_POST['idProducto'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['stock'])) {
        $stock = $_POST['stock'];
        $sqlStock= "UPDATE producto SET 
            stock='$stock'
            WHERE idProducto='$idProducto' ";
            mysqli_query($conexion, $sqlStock);
           $_SESSION['stock'] = $stock;
          
    }else{
        $stock = 0;
        $sqlStock= "UPDATE producto SET 
            stock='$stock'
            WHERE idProducto='$idProducto' ";
            mysqli_query($conexion, $sqlStock);

        echo "<script>
        alert('Este producto esta agotado');
        window.location.href = '../InventarioEmpresa.php';
        </script>";
        exit();
        
    }
    
        header("Location:../InventarioEmpresa.php");  
}

?>