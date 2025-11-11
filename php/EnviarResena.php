<?php
session_start();
include('conexion.php');

if (isset($_POST['enviarResena'])) {
    $resena = trim($_POST['resena']);
    $idProducto = $_POST['idProducto'];
    $idEmpresa = $_POST['idEmpresa'];
    $idUsuario = $_SESSION['idUsuario']; 
    $calificacion = $_POST['calificacion'];

    if (empty($resena)) {
        echo "<script>alert('Por favor escribe una reseña antes de enviarla.'); window.history.back();</script>";
        exit;
    }

    // Insertar la reseña
    $sql = "INSERT INTO resena (idUsuario, idProducto, texto, fechaResena, calificacion)
            VALUES ('$idUsuario', '$idProducto', '$resena', NOW(), '$calificacion')";
    if (!mysqli_query($conexion, $sql)) {
        echo "Error al insertar la reseña: " . mysqli_error($conexion);
        exit;
    }

    //! ACTUALIZAR LA CANTIDAD DE RESEÑAS EN LA TABLA PRODUCTO

    $sqlResenas="SELECT * FROM resena WHERE idProducto=$idProducto";
    $cantidadResenas=0;
    $totalCalificacion=0;

    $result = mysqli_query($conexion, $sqlResenas);
    if($result -> num_rows>0){
        foreach ($result as $fila){
            $cantidadResenas++;
            $totalCalificacion += $fila['calificacion'];
        }
    }
    //CALCULAMOS EL PROMEDIO DE PUNTUACION  DE RESEÑAS 
    $promedioResenas = $totalCalificacion / $cantidadResenas;
    $promedioResenas= round($promedioResenas, 2);


   $sqlACantidadResenas="UPDATE producto SET cantidadResenas = $cantidadResenas, promedioResenas=$promedioResenas
                        WHERE idProducto = $idProducto";
                        
    mysqli_query($conexion, $sqlACantidadResenas);

    
   

    //!REDIRIGIR A LA PAGINA PRODUCTO
    echo "<script>
        alert('¡Reseña enviada con éxito!');
        window.location.href='productos.php?id=$idProducto&empresa=$idEmpresa';
      </script>";
    exit;
} else {
    echo "Error: no se enviaron los datos correctamente.";
}
?>
