<?php
    include("../../../paginaphp/conectar.php");
    $conn=conexion();
    session_start();
    $ciEmp=$_SESSION['ci'];
    $nomEmp=$_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>dashboard Admnistradora</title>
    <link rel="stylesheet" href="../../../estiloscss/dashboard/dashboardEmpleado/DashboardEmpleado.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
</head>
<body class="inventario">
   <input type="checkbox" id="menu-toggle">
    <div class="sidebar">
        <div class="side-header">
            <h3><span>Empleado</span></h3>
        </div>
        
        <div class="side-content">
            <div class="profile">
            <?php
                $sql="SELECT * FROM usuario WHERE tipoUser='empleado'";
                $resultado=mysqli_query($conn,$sql);

                $fila=mysqli_fetch_array($resultado);
                $com="../../../Imagenes/fotoPerfil/admin/".$fila['foto'];
            ?>
                 <img class="profile-img bg-img" src="<?php echo $com; ?>"> <br>
                 <h4><?php echo $nomEmp?></h4>
                 <a href="modificarPerfilEmp.php">Editar Perfil</a>
            </div>


            <div class="side-menu">
                <ul>
                    <li>
                       <a href="DashboardEmpleado.php">
                            <span class="las la-home"></span>
                            <small>Inicio</small>
                        </a>
                    </li>
                   
                    <li>
                       <a href="inventarioEmp.php" class="active">
                            <span class="las la-clipboard-list"></span>
                            <small>Inventario</small>
                        </a>
                    </li>
                    <li>
                       <a href="pedidosEmp.php">
                            <span class="las la-shopping-cart"></span>
                            <small>Pedidos</small>
                        </a>
                    </li>
                    <li>
                       <a href="clientesEmp.php">
                            <span class="las la-users"></span>
                            <small>Clientes</small>
                        </a>
                    </li>
                    
                </ul>
            </div>
        </div>
    




        <header>
            <div class="header-content">
                <label for="menu-toggle">
                    <span class="las la-bars"></span>
                </label>

                    <div class="user">
                    
                        <span class="las la-power-off"></span>
                        <span><a href="../../index.html">Salir</a></span>
                    </div>
                </div>
            </div>
        
        </header>

        <div class="main-content">
     <!--BUSCAR Inventario formulario-->

    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <main class="table" id="customers_table">
            <section class="table__header">
                 <h2>Inventario</h2>
                <div class="input-group">
                    <input type="search" name="id_Producto" placeholder="Buscar...">
                    <img src="../../../Imagenes/Material/search.png" alt="">
                </div>
            </section>
        <?php
        if($_SERVER['REQUEST_METHOD']=='POST' && !empty($_POST['id_Producto']))
        {
            $id=$_POST['id_Producto'];

            $sql="SELECT * FROM producto WHERE id_Producto=$id";
            $resultado=mysqli_query($conn,$sql);
            if($fila=mysqli_fetch_array($resultado)){
            ?>

        <section class="table__body">
            <table class="content-table">
            
                <tbody>
                    <tr>
                        <th>Codigo producto</th>
                        <td><?php echo $fila['id_Producto']; ?></td>
                    </tr>
                    <tr>
                        <th>Nombre Producto</th>
                        <td><?php echo $fila['nombre_Producto']; ?></td>
                    </tr>   
                    <tr>
                        <th>Año de elaboración</th>
                        <td><?php echo $fila['elaboracion']; ?></td>
                    </tr>
                    <tr>
                        <th>Componenetes del Producto</th>
                        <td><?php echo $fila['componentes_Producto']; ?></td>
                    </tr>
                    <tr>
                        <th>Año de añejamiento</th>
                        <td><?php echo $fila['anejamiento']; ?></td>
                    </tr>
                    <tr>
                        <th>Tipo Producto</th>
                        <td><?php echo $fila['tipo_Producto']; ?></td>
                    </tr>
                    <tr>
                        <th>Precio Producto</th>
                        <td><?php echo $fila['precioProducto']; ?></td>
                    </tr>
                    <tr>
                        <th>Cantidad</th>
                        <td><?php echo $fila['cantidadProducto']; ?></td>
                    </tr>
                    </tbody> 
            </table>
        </section>
            <?php }
        else
        { ?>
            <h2>Producto inexistente</h2>
      <?php  }
        }
        ?>
    </form> 
    </main>
</div>

</body>
</html>
    
