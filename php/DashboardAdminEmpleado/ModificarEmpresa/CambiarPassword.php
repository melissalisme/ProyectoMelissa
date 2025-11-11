<?php
session_start();
include("../../conexion.php");
$idEmpresa=$_POST['idEmpresa'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {
    // Recibimos los datos del formulario

    if(!empty($_POST['password'])) {
        $password = $_POST['password'];
        $sqlPassword= "UPDATE empresa SET 
            password='$password'
            WHERE idEmpresa='$idEmpresa' ";
        mysqli_query($conexion, $sqlPassword);
           $_SESSION['password'] = $password;
           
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
