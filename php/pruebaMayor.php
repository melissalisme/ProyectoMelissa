<?php
include("conexion.php");

// Función que procesa una categoría y devuelve la foto del producto con mayor promedio
function productoConMayorPromedio($conexion, $categoria) {
    $sqlSeleccionarCategoria = "SELECT * FROM `producto_categoria` WHERE idCategoria=$categoria";
    $resultadoSeleccionarCategoria = mysqli_query($conexion, $sqlSeleccionarCategoria);

    $productosIds = [];
    while($fila = mysqli_fetch_assoc($resultadoSeleccionarCategoria)){
        $productosIds[] = $fila['idProducto'];
    }

    if (!empty($productosIds)) {
        $ids = implode(",", $productosIds);
        $sqlCategoria = "SELECT * FROM producto WHERE idProducto IN ($ids) ORDER BY promedioResenas DESC LIMIT 1";
        $resultadoCategoria = mysqli_query($conexion, $sqlCategoria);

        if($producto = mysqli_fetch_assoc($resultadoCategoria)){
            echo "Categoría $categoria - Producto con mayor promedio: " . $producto['nombreProducto'] . " - Promedio: " . $producto['promedioResenas'] . "<br>";
            $fotoCategoria = $producto['fotoProducto'];
            echo "<img src='DashboardEmpresaFormal/imgproducto/$fotoCategoria' alt='Producto con mayor promedio'><br>";
            return $fotoCategoria;
        }
    } else {
        echo "Categoría $categoria - No hay productos.<br>";
        return "";
    }
}

// Recorremos las categorías del 1 al 10 y creamos variables dinámicas
for($i = 1; $i <= 10; $i++) {
    $nombreVariable = "fotoCategoria" . $i; // nombre dinámico de la variable
    $$nombreVariable = productoConMayorPromedio($conexion, $i); // se crea $fotoCategoria1, $fotoCategoria2, etc.
}

?>
