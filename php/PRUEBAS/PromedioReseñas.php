
    <?php 
    include '../conexion.php';
    session_start();
    $idProducto=13  ;
    $sqlCalificacion="SELECT * FROM resena WHERE idProducto=$idProducto";
    $totalCalificacion=0;
    $cantidadResenas=0;

    $result = mysqli_query($conexion, $sqlCalificacion);
    if($result -> num_rows>0){
        foreach ($result as $fila){
            $cantidadResenas++;
            $totalCalificacion += $fila['calificacion'];
        
        }
    }
    $promedioCalificacion = $totalCalificacion / $cantidadResenas;
    $promedioCalificacion= round($promedioCalificacion, 2);
    echo "Promedio de calificaciones: " . $promedioCalificacion . "<br>";


    echo "CANTIDAD DE RESEÑAS:". $cantidadResenas."<br>";
   
   
   $sqlACantidadResenas="UPDATE producto 
SET cantidadResenas = $cantidadResenas, promedioResenas=$promedioCalificacion 
                            WHERE idProducto = $idProducto";
    mysqli_query($conexion, $sqlACantidadResenas);
 ?>