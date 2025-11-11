<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel con Sidebar</title>
  <link rel="stylesheet" href="../../css/DashboardAdmin/SolicitudEmpresas.css">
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
      <h3 class="logo">MI<span>PYME</span></h3>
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
            <li><a href="Empresas.php"class="active"><span class="fa-solid fa-building-user"></span><small>Empresas</small></a></li>
            <li><a href="EmpresasBanneadas.php"><span class="fa-solid fa-ban"></span><small>Empresas Banneadas</small></a></li>
             <li><a href="InventarioEmpresa.php"><span class="fa-solid fa-boxes-stacked"></span><small>Empresas Inventario</small></a></li>
             <li><a href="RegistroInv.php" ><span class="las la-edit"></span><small>Registro Inventario</small></a></li>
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
        <form action="EmpresasPerfil.php" method="GET">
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
                
                $where="WHERE idEmpresa ='$busqueda'";
                $sql ="SELECT *FROM empresa $where";
         $resultado = mysqli_query($conexion,$sql);
         
         if($resultado -> num_rows>0){

          
            foreach ($resultado as $registro){
              ?>
             
              <?php 
                      $idEmpresa=$registro['idEmpresa'];
                      $nombreEmpresa=$registro['nombreEmpresa'];
                      $nombreUsuario=$registro['nombreUsuario'];
                      $nroTelefono=$registro['nroTelefono'];
                      $tipoEmpresa=$registro['tipoEmpresa'];
                      $seprec=$registro['seprec'];
                      $nit=$registro['nit'];
                      $estado=$registro['estado'];
                    
                       
                      ?>
                <div  class=''>
                <table class="content-table">
                  <tbody>
                    <tr>
                      <th>Id Empresa</th>
                      <td>
                        <?php echo $idEmpresa; ?>
                      </td>
                      
                      
                    </tr>

                    <form action="ModificarEmpresa/CambiarNombreEmpresa.php" method="post">
                        <!-- GUARDANDO ID DE LA EMPRESA DE ESTA FILA -->
                      <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
                      <tr>
                        <th>Nombre Empresa</th>

                        <td>
                          <input type="text" name="nombreEmpresa" value="<?php echo $nombreEmpresa; ?>">
                        </td>

                        <td>
                          <div class="actions">
                              <button type="submit" name="accion" value="modificar">
                                  <span class="las la-edit"></span>
                              </button>
                          </div>   
                        </td>
                        
                      </form>

                      <form action="Modificar/Actualizar.php" method="post">
                        <td>
                            <!-- LOS INPUTS GUARDAN LOS DATOS -->
                            <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
                            <div class="actions">
                                 <button type="submit" name="accion" value="pendiente">
                                    <span ><i class="fa-solid fa-check"></i>PENDIENTE</span>
                                </button>
                                <button type="submit" name="accion" value="aceptar">
                                    <span ><i class="fa-solid fa-check"></i>ACEPTADA</span>
                                </button>
                                <button type="submit" name="accion" value="rechazar">
                                    <span ><i class="las la-trash-alt"></i>RECHAZADA</span>
                                </button>
                                <button type="submit" name="accion" value="bannear">
                                    <span ><i class="fa-solid fa-check"></i>BANNEADA</span>
                                </button>
                            </div>

                        </form>
                            </td>
                    </tr> 
                    

                    <form action="ModificarInventario/CambiarDescripcion.php" method="post" enctype="multipart/form-data">
                      <!-- GUARDANDO ID DE LA EMPRESA DE ESTA FILA -->
                    <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
                    <tr>
                      <th>N° Teléfono</th>
                       
                      <td>
                        <input type="text" name="nroTelefono" value="<?php echo $nroTelefono; ?>">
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
                      <!-- GUARDANDO ID DE LA EMPRESA DE ESTA FILA -->
                    <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
                    <tr>
                      <th>Tipo de Empresa</th>
                       <td>
                        <input type="text" name="tipoEmpresa" value="<?php echo $tipoEmpresa; ?>">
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
                
                            <!-- GUARDANDO ID DE LA EMPRESA DE ESTA FILA -->
                    <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
                    <tr>
                          <th>SEPREC</th>
                          <td>
                            <input type="text" name="seprec" value="<?php echo $seprec; ?>">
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
                    <!-- GUARDANDO ID DE LA EMPRESA DE ESTA FILA -->
                    <input type="hidden" name="idEmpresa" value="<?php echo $idEmpresa; ?>">
                    <tr>
                          <th>NIT</th>
                          <td>
                            <input type="TEXT" name="nit" value="<?php echo $nit; ?>">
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
         


        <!--MOSTRAR Inventario formulario-->
        <section class="table__body">
            <table class="content-table">
                <thead>
                    <tr>
                        <th>Id Empresa</th>
                        <th>Nombre de la Empresa</th>
                        <th>Nombre de Usuario</th>
                        <th>Número de Telefono</th>
                        <th>Tipo de Empresa</th>
                        <th>Matrícula de Comercio</th>
                        <th>NIT</th>
                        <th>Estado</th>
                        <th>Más</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                      $sql="SELECT * FROM empresa";
                        $resultado=mysqli_query($conexion,$sql);
                        while($fila=mysqli_fetch_array($resultado))
                        {
                        $idEmpresa=$fila['idEmpresa'];
                    ?>
                    <tr>
                        <td><?php echo $fila['idEmpresa']; ?></td>
                        <td><?php echo $fila['nombreEmpresa']; ?></td>
                        <td><?php echo $fila['nombreUsuario']; ?></td>
                        <td><?php echo $fila['nroTelefono']; ?></td>
                        <td><?php echo $fila['tipoEmpresa']; ?></td>
                        <td><?php echo $fila['seprec']; ?></td>
                        <td><?php echo $fila['nit']; ?></td>
                        <td><?php echo $fila['estado']; ?></td>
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
            
        </section>
    </main>
    </div>

</body>
</html>
