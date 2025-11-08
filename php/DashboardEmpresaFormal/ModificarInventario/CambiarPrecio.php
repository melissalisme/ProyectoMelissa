<?php
session_start();
include("../../conexion.php");
$idProducto=$_POST['idProducto'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['precio'])) {
        $precio = $_POST['precio'];
        $sqlPrecio= "UPDATE producto SET 
            precio='$precio'
            WHERE idProducto='$idProducto' ";
            mysqli_query($conexion, $sqlPrecio);
           $_SESSION['precio'] = $precio;
          
    }else{
        echo "<script>
        alert('El precio no puede estar vacio');
        window.location.href = '../InventarioEmpresa.php';
        </script>";
        exit();
        
    }
    
        header("Location:../InventarioEmpresa.php");  
}

?>