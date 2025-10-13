<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel con Sidebar</title>
  <link rel="stylesheet" href="../../css/DashboardEmpresa/Menu.css">
  <!-- Line Awesome para iconos -->
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
</head>
<body>

  <!-- Sidebar -->
  <input type="checkbox" id="menu-toggle">
  <div class="sidebar">
    <div class="side-header">
      <h3 class="logo">V<span>LEB</span></h3>
    </div>

    <div class="side-content">
      <div class="profile">
        <img class="profile-img" src="admin.jpg" alt="Perfil"> 
        <h4>Eva Garcia</h4>
        <a href="#">Editar Perfil</a>
      </div>

      <div class="side-menu">
        <ul>
          <li><a href="#" class="active"><span class="las la-home"></span><small>Mi perfil</small></a></li>
          <li><a href="#"><span class="las la-user-alt"></span><small>Registrar</small></a></li>
          <li><a href="#"><span class="las la-clipboard-list"></span><small>Inventario</small></a></li>
          <li><a href="#"><span class="las la-shopping-cart"></span><small>Pedidos</small></a></li>
          <li><a href="#"><span class="las la-users"></span><small>Clientes</small></a></li>
          <li><a href="#"><span class="las la-user-tag"></span><small>Clientes VIP</small></a></li>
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
      <h1>Bienvenido al Panel</h1>
      <p>Aquí va el contenido de tu página.</p>
      <p>Puedes poner formularios, tablas, gráficos o lo que necesites.</p>
    </main>
  </div>

</body>
</html>
