<?php
session_start();
include('conexion.php');

// SI SE ENVIO UNA RESEÑA
if (isset($_POST['enviarResena'])) {
    $resena = trim($_POST['resena']);
    $idProducto = $_POST['idProducto'];
    $idEmpresa = $_POST['idEmpresa'];

    $idUsuario = $_SESSION['idUsuario']; 
    $calificacion = $_POST['calificacion'];

    echo$calificacion;

    // NO DEBE ESTAR VACIO EL TEXTO
    if (empty($resena)) {
        echo "<script>alert('Por favor escribe una reseña antes de enviarla.'); history.back();</script>";
        exit;
    }

    // Insertar en la base de datos
    $sql = "INSERT INTO resena (idUsuario, idProducto, texto, fechaResena, calificacion)
            VALUES ('$idUsuario', '$idProducto', '$resena', NOW(), '$calificacion')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('¡Reseña enviada con éxito!'); window.history.back();</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
} else {
    echo "Error: no se enviaron los datos correctamente.";
}
?>
