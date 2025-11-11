<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel con Sidebar</title>
    <link rel="stylesheet" href="../../css/DashboardEmpresa/Registro.css">
    <link rel="stylesheet" href="../../fontawesome/fontawesome-free-7.0.1-web/css/all.css">


    <!-- Line Awesome para iconos -->
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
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
        <a href="../CerrarSesion.php">Editar Perfil</a>
      </div>

        <div class="side-menu">
        <ul>
           <li><a href="../Index.php"><span class="fa-solid fa-house"></span><small>Inicio</small></a></li>
            <li><a href="PerAdmin.php"><span class="fa-solid fa-user"></span><small>Mi Perfil</small></a></li>
            <li><a href="DatosPersoAdmin.php" ><span class="las la-user-alt"></span><small>Informacion Personal</small></a></li>
            <li><a href="SolicitudEmpresas.php"><span class="fa-regular fa-address-card"></span><small>Solicitud Empresas</small></a></li>
            <li><a href="Empresas.php"><span class="fa-solid fa-building-user"></span><small>Empresas</small></a></li>
            <li><a href="EmpresasBanneadas.php"><span class="fa-solid fa-ban"></span><small>Empresas Banneadas</small></a></li>
             <li><a href="InventarioEmpresa.php"><span class="fa-solid fa-boxes-stacked"></span><small>Empresas Inventario</small></a></li>
             <li><a href="RegistroInv.php" class="active"><span class="las la-edit"></span><small>Registro Inventario</small></a></li>
            <li><a href="BannearEmpresas.php"><span class="fa-solid fa-user-slash"></span><small>Bannear Empresas</small></a></li>
        </ul>
        </div>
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
            <span><a href="../CerrarSesion.php">Salir</a></span>
            </div>
        </div>
        </div>
    </header>

    <main>
    <main class="maininv">
        <div class="contenedor2">
            <div class="formulario">
                    <form action="RegistrarInventario.php" method="post" enctype="multipart/form-data" >
                        <table class="2">
                            <tr>
                                <td colspan="2">
                                    <div>
                                        <h2>Registrar Productos</h2>
                                    </div>
                                </td>
                            </tr> 
                            
        
    
                            <tr>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="la la-folder"></i>
                                        <input type="text" name="nombreProducto">
                                        <label for="nombreProducto">Nombre del producto</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="las la-archive"></i>
                                        <input type="text" name="descripcion" >
                                        <label for="descripcion">Descripción del producto</label>
                                    </div>
                                </td>
                            </tr>
    
    
                            <tr>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="la la-money"></i>
                                        <input type="number" name="precio" >
                                        <label for="precios">Precio del Producto</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-contenedor2">
                                        <i class="las la-folder"></i>
                                        <input type="number" name="stock" >
                                        <label for="stock">Cantidad del producto</label>
                                    </div>
                                </td>
                            </tr>
                              <tr>
                                <td colspan="2">
                                    <div class="input-contenedor2">
                                        <i class="las la-calendar"></i>
                                        <input type="file" name="foto" >
                                        <label for="foto">Foto del producto</label>
                                    </div>
                                </td>
                                
                            
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <div class="input-contenedor2">
                                        <i class="las la-calendar"></i>
                                        <input type="number" name="idEmpresa" >
                                        <label for="foto">Id Empresa</label>
                                    </div>
                                </td>
                                
                            
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <label>¿A qué categoria pertence su producto?</label>
                                        <div class="productos-vende">
                                            <label><input type="checkbox" name="categoria[]" value="Electrónica"> Electrónica</label>
                                            <label><input type="checkbox" name="categoria[]" value="Ropa y Accesorios"> Ropa y accesorios</label>
                                            <label><input type="checkbox" name="categoria[]" value="Hogar y Muebles"> Hogar y muebles</label>
                                            <label><input type="checkbox" name="categoria[]" value="Alimentos y Bebidas"> Alimentos y bebidas</label>
                                            <label><input type="checkbox" name="categoria[]" value="Salud y Belleza"> Salud y belleza</label>
                                            <label><input type="checkbox" name="categoria[]" value="Deportes y Aire Libre"> Deportes y aire libre</label>
                                            <label><input type="checkbox" name="categoria[]" value="Juguetes y Juegos"> Juguetes y juegos</label>
                                            <label><input type="checkbox" name="categoria[]" value="Libros y Material de oficina"> Libros y material de oficina</label>
                                            <label><input type="checkbox" name="categoria[]" value="Automotriz"> Automotriz</label>
                                            <label><input type="checkbox" name="categoria[]" value="Viajes y Servicios"> Viajes y servicios</label>
                                        </div>
                                </td>
                            
                            </tr>

                            <tr>
                                <td>
                                    <div>
                                        <button type="submit">Registrar</button>
                                    </div>
                                </td>
                               
                            </tr>
                        </table>
                                
                    </form>
            </div>
          </div>
    </main>
    </main>
  </div>

</body>
</html>
