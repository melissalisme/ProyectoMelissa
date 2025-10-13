<?php 
    // Datos de conexión
    $servidor = 'localhost';
    $usuario = 'root';
    $password = '';
    $nombreBBDD = 'db_vleb';

    try{
        $conexion = mysqli_connect($servidor,$usuario,$password,$nombreBBDD);
    }
    catch(Throwable $e){
        die('Error de conexión ' . $e->getMessage());
    }    
?>