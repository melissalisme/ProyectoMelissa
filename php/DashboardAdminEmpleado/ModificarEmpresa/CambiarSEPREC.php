<?php
session_start();
include("../../conexion.php");
$idEmpresa=$_POST['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['seprec'])) {
        $seprec = $_POST['seprec'];
        $sqlTipoEmpresa= "UPDATE empresa SET 
            seprec='$seprec'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlTipoEmpresa);
           $_SESSION['seprec'] = $seprec;
           echo$seprec;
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
