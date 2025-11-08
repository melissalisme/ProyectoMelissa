<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/DashboardEmpresa/Inv2.css">
</head>
<body>
    <?php
     
        session_start();
        include('../conexion.php');

    ?>
        <form action="Inv2.php" method="GET">
        <main class="table" id="customers_table">
            <section class="table__header">
                 <h2>Inventario</h2>
                <div class="input-group">
                    <input type="search" name="busqueda" placeholder="Buscar...">
                    <img src="../img/search.png" alt="">
                    <button type="submit" name="enviar">Buscar</button>
                </div>
            </section>
     <?php
          $where ="";
         if(isset($_GET['enviar']) ){
            $busqueda = $_GET['busqueda'];
            if(!empty($_GET['busqueda'])){
                
                //Para buscar en el inventario
                //$where="WHERE nombreProducto LIKE '%" .$busqueda . "%' OR
                //descripcion LIKE '%" .$busqueda . "%' ";
                $where="WHERE idProducto LIKE '%" .$busqueda. "%'";
                $sql ="SELECT *FROM producto $where";
         $resultado = mysqli_query($conexion,$sql);
         
         if($resultado -> num_rows>0){
            foreach ($resultado as $registro){
                echo"<div  class=''>";
                echo'<table class="content-table">';
                    echo'<tbody>';
                        echo'<tr>';
                            echo'<th>Código del Producto</th>';
                            echo "<td>".$registro['idProducto']."</td>";
                        echo"</tr>";
                        echo"<tr>";
                            echo'<th>Nombre del Producto</th>';
                            echo "<td>".$registro['nombreProducto']."</td>";
                        echo'</tr>';   
                        echo'<tr>';
                            echo'<th>Descripcion del Producto</th>';
                             echo "<td>".$registro['descripcion']."</td>";
                        echo'</tr>';
                        echo'<tr>';
                            echo'<th>Cantidad del Producto</th>';
                            echo "<td>".$registro['stock']."</td>";
                        echo'</tr>';
            
                        echo'<tr>';
                            echo'<th>Precio Producto</th>';
                            echo "<td>".$registro['precio']."</td>";
                        echo'</tr>';
                        echo'<tr>';
                            echo'<th>Foto Producto</th>';
                            echo "<td>".$registro['fotoProducto']."</td>";
                        echo'</tr>';
                    echo'</tbody>';
                echo'</table>';
                echo"<hr>";
                echo"<br>";
            echo"</div>";
            
            }
         } else{
            
            echo "No hay registros";
            
         }
            }else{
            
            echo "No envio ningún dato,ó el producto es inexistente";
            
            } 
         }else{
          
         }
         
         ?>
         
        <section class="table__body">
         
        </section>
        </form>


        <!--MOSTRAR Inventario formulario-->
        <section class="table__body">
            <table class="content-table">
            <thead>
                <tr>
                        <th>Codigo del Producto</th>
                        <th>Nombre del Producto</th>
                        <th>Descripción del Producto</th>
                        <th>Cantidad del Producto</th>
                        <th>Precio del Producto</th>
                        <th>Foto dsel Producto</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql="SELECT * FROM producto;";
                    $resultado=mysqli_query($conexion,$sql);
                    while($fila=mysqli_fetch_array($resultado))
                    {
                ?>
                    <tr>
                        <td><?php echo $fila['idProducto']; ?></td>
                        <td><?php echo $fila['nombreProducto']; ?></td>
                        <td><?php echo $fila['descripcion']; ?></td>
                        <td><?php echo $fila['stock']; ?></td>
                        <td><?php echo $fila['precio']; ?></td>
                        <td><?php echo $fila['fotoProducto']; ?></td>
                            <div class="actions">

                                <a href="modificarInventario.php?id=<?php echo $fila['idProducto']; ?>"><span class="las la-edit"></span></a>
                                <a href="../../../paginaphp/eliminarInventarioAdmin.php?clave=<?php echo $fila['idProducto']; ?>" onclick="return confirmarBorrar()";><span class="las la-trash-alt"></span></a>
                            </div>
                        </td>
                    </tr>
                     <?php 
                     } 
                     ?>
                </tbody> 
            </table>
            <div class="add">
                <button type="submit"><a href="formInventario.html">Agregar</a></button>
            </div>
        </section>
</body>
</html>