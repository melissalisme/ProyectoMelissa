<?php
session_start();
include("../../conexion.php");
$idProducto=$_POST['idProducto'];

if(isset($_POST['accion']) AND $_POST['accion']=='modificar') {



    echo"ENTRO AQUI";
//*$_FILES es un array asociativo multidimensional que contiene información sobre los archivos subidos.
    $fotoProducto       = $_FILES['fotoProducto'];
//Carpeta en la que se guardará
  $directorio_destino = "../../DashboardEmpresaFormal/imgproducto";


//ACEDEMOS A LOS VALORES DEL ARRAY $FILES
//*TMP nos indica la ruta temporal en el servidor donde PHP guarda el archivo  "C:\xampp\tmp\php1234.tmp"
    $tmp_name     = $fotoProducto['tmp_name'];
//*NAME: Nombre de la foto miimagen.jpg
    $img_file     = $fotoProducto['name'];  
//*TYPE el tipo de imagen que es miimagen/jpg
    $img_type     = $fotoProducto['type'];
   


//*STRPOS: Devuelve un número si la encuentra (posición donde empieza) o false si no la encuentra.
//SI NO ESTA VACIO(!empty) Y ES DE TIPO IMAGEN(strpos) JPEG O JPG O PNG ENTONCES....



    if(!empty($tmp_name) && (strpos($img_type, "gif") !== false or
    strpos($img_type, "jpeg") !== false or 
    strpos($img_type, "jpg") !== false or
    strpos($img_type, "png") !== false)) 
    {

        //DONDE SE GUARDARA LA IMAGEN 
        $destino = $directorio_destino . '/' . $img_file; 

        //Cambia la direccion temoporal de la imagen (tmp) al nuevo destino
         if (move_uploaded_file($tmp_name, $destino)) {
            //ACTUALIZA
                $sqlFoto = "UPDATE producto SET fotoProducto='$img_file' WHERE idProducto='$idProducto'";
                mysqli_query($conexion, $sqlFoto);
                $_SESSION['fotoProducto'] = $img_file;
                header("Location:../InventarioEmpresa.php");
                exit;
               
        } else {
            echo "Error al mover la imagen.";
        }
    }else{
        header("Location:../InventarioEmpresa.php");
                exit;
       
    }
}
?>