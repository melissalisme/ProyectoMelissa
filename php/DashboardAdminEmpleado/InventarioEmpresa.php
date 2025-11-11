<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel con Sidebar</title>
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
        <h4>Eva Garcia</h4>
        <a href="#">Editar Perfil</a>
      </div>

        <div class="side-menu">
        <ul>
          
          <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
            <li><a href="PerAdmin.php"><span class="fa-solid fa-user"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosPersoAdmin.php" ><span class="las la-user-alt"></span><small>Informacion Personal</small></a></li>
            <li><a href="SolicitudEmpresas.php"><span class="fa-regular fa-address-card"></span><small>Solicitud Empresas</small></a></li>
            <li><a href="Empresas.php"><span class="fa-solid fa-building-user"></span><small>Empresas</small></a></li>
            <li><a href="EmpresasBanneadas.php"><span class="fa-solid fa-ban"></span><small>Empresas Banneadas</small></a></li>
             <li><a href="InventarioEmpresa.php" class="active"><span class="fa-solid fa-boxes-stacked"></span><small>Empresas Inventario</small></a></li>
             <li><a href="RegistroInv.php"><span class="las la-edit"></span><small>Registro Inventario</small></a></li>
             <li><a href="BannearEmpresas.php"><span class="fa-solid fa-user-slash"></span><small>Bannear Empresas</small></a></li>
            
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
                    <input type="search" name="busqueda" placeholder="Buscar por código...">
                    <img src="../img/search.png" alt="">
                    <button type="submit" name="enviar">Buscar</button>
                </div>
            </section>
          </form>
     <?php
     
          $where ="";
         if(isset($_GET['enviar']) ){
            $busqueda = $_GET['busqueda'];
            if(!empty($_GET['busqueda'])){
                
                //Para buscar en el inventario
                //$where="WHERE nombreProducto LIKE '%" .$busqueda . "%' OR
                //descripcion LIKE '%" .$busqueda . "%' ";
                $where="WHERE idProducto= $busqueda; ";
                $sql ="SELECT *FROM producto $where";
         $resultado = mysqli_query($conexion,$sql);
         
         if($resultado -> num_rows>0){

          
            foreach ($resultado as $registro){
              ?>
              <?php 
                $idProducto=$registro['idProducto']; 
                $nombreProducto=$registro['nombreProducto'];
                $descripcion=$registro['descripcion'];
              ?>
              <?php 
                      $idProducto=$registro['idProducto'];
                      $nombreProducto=$registro['nombreProducto'];
                      $descripcion=$registro['descripcion'];
                      $stock=$registro['stock'];
                      $precio=$registro['precio'];
                      $idEmpresa=$registro['idEmpresa'];
                      

                       
                      ?>
                <div  class=''>
                <table class="content-table">
                  <tbody>
                    <tr>
                      <th>Código del Producto</th>
                      <td>
                        <?php echo $idProducto; ?>
                      </td>
                      
                      
                    </tr>
                      <tr>
                      <th>Id Empresa</th>
                      <td>
                        <?php echo $idEmpresa; ?>
                      </td>
                      
                      
                    </tr>

                    <form action="ModificarInventario/CambiarNombreProducto.php" method="post">
                      <!-- GUARDANDO ID DEL PRODUCTO DE ESTA FILA -->
                            <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
                    <tr>
                      <th>Nombre del Producto</th>
                      <td>
                        <input type="text" name="nombreProducto" value="<?php echo $nombreProducto; ?>">
                      </td>
                      <td>
                        <div class="actions">
                            <button type="submit" name="accion" value="modificar">
                                <span class="las la-edit"></span>
                            </button>
                        </div>   
                      </td>
                    </tr> 
                    </form>

                    <form action="ModificarInventario/CambiarDescripcion.php" method="post" enctype="multipart/form-data">
                      <!-- GUARDANDO ID DEL PRODUCTO DE ESTA FILA -->
                    <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
                    <tr>
                      <th>Descripcion del Producto</th>
                       
                      <td>
                        <input type="text" name="descripcion" value="<?php echo $descripcion; ?>">
                      </td>
                      
                      <td>
                        <div class="actions">
                            <button type="submit" name="accion" value="modificar">
                                <span class="las la-edit"></span>
                            </button>
                            
                        </div>   
                      </td>
                    </tr>
                    </form>

                    <form action="ModificarInventario/CambiarStock.php" method="post" enctype="multipart/form-data">
                      <!-- GUARDANDO ID DEL PRODUCTO DE ESTA FILA -->
                            <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
                    <tr>
                      <th>Cantidad del Producto</th>
                       <td>
                        <input type="number" name="stock" value="<?php echo $stock; ?>">
                      </td>
                      <td>
                        <div class="actions">
                          <button type="submit" name="accion" value="modificar">
                            <span class="las la-edit"></span>
                          </button>
                        </div>   
                      </td>
                    </tr>
                    </form>

                    <form action="ModificarInventario/CambiarPrecio.php" method="post" enctype="multipart/form-data">
                      <!-- GUARDANDO ID DEL PRODUCTO DE ESTA FILA -->
                            <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
                    <tr>
                          <th>Precio Producto</th>
                          <td>
                            <input type="number" name="precio" value="<?php echo $precio; ?>">
                          </td>
                          <td>
                          <div class="actions">
                              <button type="submit" name="accion" value="modificar">
                                  <span class="las la-edit"></span>
                              </button>
                              
                          </div>   
                        </td>
                    </tr>
                    </form>

                    <form action="ModificarInventario/CambiarFotoProducto.php" method="post" enctype="multipart/form-data">
                      <!-- GUARDANDO ID DEL PRODUCTO DE ESTA FILA -->
                            <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
                    <tr>
                          <th>Foto Producto</th>
                          <td>
                            <input type="file" name="fotoProducto" >
                          </td>
                          <td>
                          <div class="actions">
                              <button type="submit" name="accion" value="modificar">
                                  <span class="las la-edit"></span>
                              </button>
                          </div>   
                        </td>
                    </tr>
                    </form>

                    </tbody>
                </table>
                <hr>
                <br>
            </div>
              <?php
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
        


        <!--MOSTRAR Inventario formulario-->
        <section class="table__body">
            <table class="content-table">
            <thead>
                <tr>
                        <th>Codigo del Producto</th>
                        <th>Id Empresa</th>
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
                

                    $sql="SELECT * FROM producto;";
                    $resultado=mysqli_query($conexion,$sql);
                    while($fila=mysqli_fetch_array($resultado))
                    {
                    $idProducto=$fila['idProducto']; 
                    $idEmpresa=$fila['idEmpresa'];
                ?>
                    <tr>

                        <td><?php 
                       
                        echo $fila['idProducto']; 
                        ?></td>
                         <td><?php echo $fila['idEmpresa']; ?></td>
                        <td><?php echo $fila['nombreProducto']; ?></td>
                        <td><?php echo $fila['descripcion']; ?></td>
                        <td><?php echo $fila['stock']; ?></td>
                        <td><?php echo $fila['precio']; ?></td>
                        <td><?php echo $fila['fotoProducto']; ?></td>
                        <td>
                          <form action="ModificarInventario/ActualizarInventario.php" method="post">
                              <!-- LOS INPUTS GUARDAN LOS DATOS -->
                               <!-- GUARDANDO ID DEL PRODUCTO DE ESTA FILA -->
                            <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
                            <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
                            
                            <div class="actions">
                              

                              <button type="submit" name="accion" value="eliminar">
                                <span ><i class="las la-trash-alt"></i></span>
                              </button>
                            </div>
                          </form>
                           <form action="InventarioEmpresa.php" method="get">
                              <!-- LOS INPUTS GUARDAN LOS DATOS -->
                               <!-- GUARDANDO ID DEL PRODUCTO DE ESTA FILA -->


                            <input type="hidden" name="busqueda" value="<?php echo $idProducto; ?>">
                            <input type="hidden" name="enviar" value="1">
                            
                            <div class="actions">
                              <button type="submit" name="accion" value="modificar">
                                <span ><i class="las la-edit"></i></span>
                              </button>
                            
                            
                            </div>
                          </form>
                        </td>
                    </tr>
                     <?php 
                     } 
                     ?>
                </tbody> 
            </table>
            <div class="add">
                <button type="submit"><a href="RegistroInv.php">Agregar</a></button>
            </div>
        </section>
    </main>
  </div>

</body>
</html>
