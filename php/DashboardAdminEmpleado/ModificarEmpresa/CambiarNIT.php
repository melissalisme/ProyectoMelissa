<?php
session_start();
include("../../conexion.php");
$idEmpresa=$_POST['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['nit'])) {
        $nit = $_POST['nit'];
        $sqlNIT= "UPDATE empresa SET 
            nit='$nit'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlNIT);
           $_SESSION['nit'] = $nit;
           echo$nit;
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
