<?php
session_start();
include('../conexion.php');
//RECIBIMOS EL ARRAY CATEGORIA



$categoria=$_POST['categoria'];

$nombreProducto=$_POST['nombreProducto'];
$descripcion=$_POST['descripcion'];
$precio=$_POST['precio'];
$stock=$_POST['stock'];
$foto         = $_FILES['foto'];

$tmp_name     = $foto['tmp_name'];
$directorio_destino = "../DashboardEmpresaFormal/imgproducto";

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

        $idProducto = mysqli_insert_id($conexion);

        if (move_uploaded_file($tmp_name, $destino)) {
            
            $_SESSION['nombreProducto']=$nombreProducto;
            $_SESSION['descripcion']= $descripcion;
            $_SESSION['precio']=$precio;
            $_SESSION['stock']=$stock;
            $_SESSION['fotoProducto']=$img_file;

              

            foreach($categoria as $categoriaNombre){
                $sqlidCategoria="SELECT idCategoria FROM categoria WHERE nombreCategoria='$categoriaNombre'";

                $resultadoidCategoria = mysqli_query($conexion,$sqlidCategoria );
                if($row = mysqli_fetch_assoc($resultadoidCategoria)){
                    $idCategoria = $row['idCategoria'];

                    mysqli_query($conexion, "INSERT INTO producto_categoria (idCategoria, idProducto) VALUES ($idCategoria, $idProducto)");
                }
            } 
            header("Location:RegistroInv.php");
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