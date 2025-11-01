<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventario</title>
  <link rel="stylesheet" href="../../css/DashboardEmpresa/InventarioEmpresa.css">
  <!-- Line Awesome para iconos -->
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">

<!---->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
<?php
                    session_start();
                    include('../conexion.php');


                   
                    
                    $fotoPerfil=$_SESSION['fotoPerfil'];
                     $nombre=$_SESSION['nombre'];
                    ?>
  <!-- Sidebar -->
  <input type="checkbox" id="menu-toggle">
  <div class="sidebar">
    <div class="side-header">
      <h3 class="logo">V<span>LEB</span></h3>
    </div>

    <div class="side-content">
      <div class="profile">
        <img class="profile-img"  src="../images/<?php echo $fotoPerfil; ?>" alt="Perfil"> 
        <h4><?php echo $nombre; ?></h4>
        <a href="#">Editar Perfil</a>
      </div>

        <div class="side-menu">
        <ul>
            <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
            <li><a href="PerEmpresa.php"><span class="las la-home"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosEmpresa.php" ><span class="las la-user-alt"></span><small>Informacion de la Empresa</small></a></li>
            <li><a href="Catalogo.php"><span class="las la-shopping-cart"></span><small>Catalogo</small></a></li>
            <li><a href="InventarioEmpresa.php" class="active"><span class="las la-clipboard-list"></span><small>Inventario</small></a></li>
            <li><a href="RegistroInv.php"><span class="las la-edit"></span><small>Registrar</small></a></li>
           
        </ul>
        </div>
    </div>
    </div>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="main-content">
    <header>
      <div class="header-content">
        <label for="menu-toggle" class="menu-icon">
          <span class="las la-bars"></span>
        </label>
        <div class="header-menu">
          <div class="user">
            <span class="las la-power-off"></span>
            <span><a href="#">Salir</a></span>
          </div>
        </div>
      </div>
    </header>

    <main>
      <?php
    

    ?>
        <form action="InventarioEmpresa.php" method="GET">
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
     $idEmpresa=$_SESSION['idEmpresa'];
          $where ="";
         if(isset($_GET['enviar']) ){
            $busqueda = $_GET['busqueda'];
            if(!empty($_GET['busqueda'])){
                
                //Para buscar en el inventario
                //$where="WHERE nombreProducto LIKE '%" .$busqueda . "%' OR
                //descripcion LIKE '%" .$busqueda . "%' ";
                $where="WHERE idProducto LIKE '%" .$busqueda. "%' AND idEmpresa='$idEmpresa'";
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
                        <th>Foto del Producto</th>
                        <th>Más</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $idEmpresa=$_SESSION['idEmpresa'];

                    $sql="SELECT * FROM producto WHERE idEmpresa='$idEmpresa';";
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
                        <td>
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
    </main>
  </div>

</body>
</html>
