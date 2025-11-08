
    <?php 
    include 'conexion.php';
    session_start();
    $idProducto=4;
    $sqlACantidadResenas="SELECT * FROM resena WHERE idProducto=$idProducto";
    $cantidadResenas=0;

    $result = mysqli_query($conexion, $sqlACantidadResenas);
    if($result -> num_rows>0){
        foreach ($result as $fila){
            $cantidadResenas++;
            
            echo $fila['idResena']."<br>";
            echo $fila['idUsuario']."<br>";
            echo $fila['idProducto']."<br>";
            echo $fila['fechaResena']."<br>";
            echo $fila['calificacion']."<br>"."<br>";
        
        }
    }
    echo  $cantidadResenas."<br>";
    $sqlACantidadResenas="UPDATE producto 
SET cantidadResenas = $cantidadResenas 
                            WHERE idProducto = $idProducto";
    mysqli_query($conexion, $sqlACantidadResenas);
 ?>
