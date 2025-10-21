<?php
session_start();
include('../conexion.php');
$nombreProducto=$_POST['nombreProducto'];
$descripcion=$_POST['descripcion'];
$precio=$_POST['precio'];
$stock=$_POST['stock'];
$foto         = $_FILES['foto'];

$tmp_name     = $foto['tmp_name'];
$directorio_destino = "imgproducto";

$img_file     = $foto['name'];
$img_type     = $foto['type'];
$idEmpresa=$_SESSION['idEmpresa'];



$sql="INSERT INTO producto
(nombreProducto,descripcion,stock,precio, fotoProducto,idEmpresa) 
VALUES 
('$nombreProducto','$descripcion','$stock','$precio','$img_file',$idEmpresa)";

// Validar si es imagen
if (strpos($img_type, "gif") !== false || 
    strpos($img_type, "jpeg") !== false || 
    strpos($img_type, "jpg") !== false || 
    strpos($img_type, "png") !== false) 
{
   
    $destino = $directorio_destino . '/' . $img_file;

    if (mysqli_query($conexion, $sql)) {
        if (move_uploaded_file($tmp_name, $destino)) {
            
            $_SESSION['nombreProducto']=$nombreProducto;
            $_SESSION['descripcion']= $descripcion;
            $_SESSION['precio']=$precio;
            $_SESSION['stock']=$stock;
            $_SESSION['fotoProducto']=$img_file;

                header("Location:PerEmpresa.php");
                exit;

        } else {
            
            exit;
        }
    } else {
        echo "Error en la consulta: " . mysqli_error($conexion);
        exit;
    }
}

// Si llegamos hasta aquí es que algo falló
echo "Algo falló";
?>