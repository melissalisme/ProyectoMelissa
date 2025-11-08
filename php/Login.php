<?php
session_start();

// Borrar cualquier sesión anterior
session_unset();     // elimina todas las variables
session_destroy();   // destruye la sesión actual

// Crear una sesión nueva y vacía
session_start();
include('conexion.php');


if (isset($_POST['usuario']) && isset($_POST['password'])) {
  
  //FUNCION PARA VALIDAR MIS DATOS
  function validate($data){
    //TRIM: ELIMINA ESPACIOS EN BALNCO AL INCIO Y FINAL DE UNA CADENA 
  $data=trim($data);
  //stripslashes ELIMINA CUALQUIER BARRA EN NUESTRA CADENA
  $data=stripslashes($data);
  //ELIMINA CUALQUIER CARACTER ESPECIAL
  $data=htmlspecialchars($data);
  return $data;
  }


  //LLAMAMOS A LA FUNCION  VALIDATE PARA CADA DATO
  $usuario=validate($_POST['usuario']);
  $password=validate($_POST['password']);


  if (empty($usuario)) {
    header("Location:IniciarSesion.php?error=El Usuario Es Requerido");
  exit();
  }elseif (empty($password)) {
    header("Location: IniciarSesion.php?error=La clave Es Requerida");
    exit();
  }else{




    //$password= md5($password);
    $Sql="SELECT*FROM usuarioplataforma WHERE nombreUsuario= '$usuario' AND password='$password'";
    $result=mysqli_query($conexion, $Sql);


    //CONSULTAMOS EL ID EMPRESA
    $Sql1="SELECT idEmpresa FROM empresa WHERE nombreUsuario= '$usuario' AND password='$password'";
    $result1=mysqli_query($conexion, $Sql1);



    $Sql2="SELECT *FROM admin WHERE nombreUsuario='$usuario' AND password= '$password'";
    $result2=mysqli_query($conexion, $Sql2);




    if($row=mysqli_fetch_array($result)){  
      


        $_SESSION['usuario']= $row['nombreUsuario'];
        $_SESSION['password']=$row['password'];
        $_SESSION['email']=$row['email'];
        $_SESSION['telefono']=$row['telefono'];
        $_SESSION['nombres']= $row['nombres'];
        $_SESSION['apPaterno']= $row['apPaterno'];
        $_SESSION['apMaterno']= $row['apMaterno'];
        $_SESSION['fechaNac']= $row['fechaNac'];
        $_SESSION['idUsuario']= $row['idUsuario'];
        $_SESSION['fotoPerfil']= $row['fotoPerfil'];
        $_SESSION['LinkTikTok']=$row['linkTikTok'];
        $_SESSION['LinkInstagram']=$row['linkInstagram'];
        $_SESSION['LinkFacebook']=$row['linkFacebook'];
        $_SESSION['fondo']=$row['fondo'];
        

        header("Location:DashboardConsumidor/PerfilUsuarioMio.php");
        exit();


//!SI ES EMPRESA
    }elseif($fila=mysqli_fetch_array($result1)){
     
//*ESTADO DE LA EMPRESA
      


      
      //SACAMOS EL ID EMPRESA Y LO IMPRIMIMOS
      $idEmpresa= $fila['idEmpresa'];
      $_SESSION['idEmpresa']=$fila['idEmpresa'];
      echo $idEmpresa;

      
      //CONSULTAMOS EL IDRUBRO
      $Sql2="SELECT idRubro FROM empresa_rubro where idEmpresa=$idEmpresa";
      $result2=mysqli_query($conexion,$Sql2);




      //SACAMOS LOS ID RUBRO Y LO IMPRIMIMOS
      while ($row2= mysqli_fetch_assoc($result2)){
        $idRubro=$row2['idRubro'];
        
        echo $idRubro. "<br>";
        //CONSULTAMOS EL NOMBRE RUBRO
        $Sql3="SELECT nombreRubro FROM rubro where idRubro=$idRubro";
        $result3 = mysqli_query($conexion, $Sql3);
        //GUARDAMOS LOS NOMBRE RUBRO EN UN ARRAy
            if ($row3 = mysqli_fetch_assoc($result3)) {
            $nombreRubros[]= $row3['nombreRubro'];
        }
      }


      //----------------------------------------------------------SESSSION-------------------------------------------------------//
      //GUARDAMOS EL ARRAY EN UN SESSION
      $_SESSION['nombreRubros'] = $nombreRubros;
      $_SESSION['idEmpresa']=$fila['idEmpresa'];

      //----------------------------------------------------------SESSSION-------------------------------------------------------//


      //IMPRIMIENDO CON EL ARRAY
      foreach ($_SESSION['nombreRubros'] as $rubro) {
          echo $rubro . "<br>";
      }


      // CREAMOS VARIABLES PARA GUARDAR POR RUBROS SEPARADOS
      $contador = 1;
      foreach ($_SESSION['nombreRubros'] as $rubro) {
          ${"rubro".$contador} = $rubro; // CREA LOS RUBROS
          $contador++;
      }
      
      //IMPRIMIR LAS VARIABLES POR SEPAREADO
      echo"estas imprimiendo las variables";
      echo $rubro1 . "<br>";
      echo $rubro2 . "<br>";
//-----------------------------------------------------------------------------------------------------------
//-----------------------------------------------------------------------------------------------------------
//----------------------------SACANDO LOS DATOS DE LA EMPRESA------------------------------------------------
//-----------------------------------------------------------------------------------------------------------
//-----------------------------------------------------------------------------------------------------------
      $SqlEmpresa="SELECT*FROM empresa WHERE nombreUsuario= '$usuario' AND password='$password'";
      $resultEmpresa=mysqli_query($conexion,$SqlEmpresa);
      while($rowEmpresa=mysqli_fetch_assoc($resultEmpresa)){
//----------------------------------------------------------SESSSION-------------------------------------------------------//
        $_SESSION['usuario']=$rowEmpresa['nombreUsuario'];
        $_SESSION['nombreEmpresa']=$rowEmpresa['nombreEmpresa'];
        $_SESSION['password']=$rowEmpresa['password'];
        $_SESSION['email']=$rowEmpresa['email'];
        $_SESSION['telefono']=$rowEmpresa['nroTelefono'];
        $_SESSION['fotoPerfil']=$rowEmpresa['fotoPerfil'];
        $idPropietario=$rowEmpresa['idPropietario'];
        $_SESSION['fondo']=$rowEmpresa['fondo'];


        $_SESSION['fotoNIT']=$rowEmpresa['fotoNIT'];
        $_SESSION['fotoSEPREC']=$rowEmpresa['fotoSEPREC'];

        
        $estado=$rowEmpresa['estado'];

        $_SESSION['descripcionEmpresa']=$rowEmpresa['descripcionEmpresa'];
        $_SESSION['LinkTikTok']=$rowEmpresa['linkTikTok'];
        $_SESSION['LinkInstagram']=$rowEmpresa['linkInstagram'];
        $_SESSION['LinkFacebook']=$rowEmpresa['linkFacebook'];
        $_SESSION['direccion']=$row['direccionEmpresa'];

        
        
       
        $_SESSION['tipoEmpresa'] = $rowEmpresa['tipoEmpresa']; // 'formal' o 'informal'
        $_SESSION['seprec'] = $rowEmpresa['seprec'];          // solo formal
        $_SESSION['nit'] = $rowEmpresa['nit'];                // solo formal
        $_SESSION['verificada'] = $rowEmpresa['verificada'];

//----------------------------------------------------------SESSSION-------------------------------------------------------//
      }
       $_SESSION['idPropietario']=$idPropietario;
//-----------------------------------------------------------------------------------------------------------
//-----------------------------------------------------------------------------------------------------------
//!----------------------------SACANDO LOS DATOS DEL PROPIETARIO------------------------------------------------
//-----------------------------------------------------------------------------------------------------------
//-----------------------------------------------------------------------------------------------------------

echo "ID Propietario: " . $idPropietario;

      $SqlPropietario="SELECT * FROM propietario INNER JOIN empresa ON propietario.idPropietario = empresa.idPropietario WHERE propietario.idPropietario = $idPropietario";
      $resultPropietario=mysqli_query($conexion,$SqlPropietario);
      while($rowPropietario=mysqli_fetch_assoc($resultPropietario)){
//----------------------------------------------------------SESSSION-------------------------------------------------------//
        $_SESSION['ci']=$rowPropietario['ci'];
        $_SESSION['nombre']= $rowPropietario['nombre'];
        $_SESSION['apPaterno']= $rowPropietario['apPaterno'];
        $_SESSION['apMaterno']= $rowPropietario['apMaterno'];
        $_SESSION['fechaNac']= $rowPropietario['fechaNac'];
//----------------------------------------------------------SESSSION-------------------------------------------------------//
      }



      $SqlSucursal = "SELECT * FROM sucursal INNER JOIN empresa ON sucursal.idEmpresa = empresa.idEmpresa WHERE sucursal.idEmpresa =$idEmpresa";
            $resultSucursal=mysqli_query($conexion,$SqlSucursal);
            while($rowSucursal=mysqli_fetch_assoc($resultSucursal)){
      //----------------------------------------------------------SESSSION-------------------------------------------------------//
          $_SESSION['direccion']=$rowSucursal['direccion'];
      //----------------------------------------------------------SESSSION-------------------------------------------------------//
            }




//-----------------------------------------------------------------------------------------------------------
//-----------------------------------------------------------------------------------------------------------
//----------------------------METODO PAGO------------------------------------------------
//-----------------------------------------------------------------------------------------------------------
//-----------------------------------------------------------------------------------------------------------

      //CONSULTAMOS EL ID METODO PAGO
      $SqlMetodoPago="SELECT idMetodoPago FROM empresa_metodopago where idEmpresa=$idEmpresa";
      $resultidMetodoPago=mysqli_query($conexion,$SqlMetodoPago);

      //SACAMOS LOS ID RUBRO Y LO IMPRIMIMOS
      while ($rowMetodoPago= mysqli_fetch_assoc($resultidMetodoPago)){
        $idMetodoPago=$rowMetodoPago['idMetodoPago'];
        echo $idMetodoPago. "<br>";
        //CONSULTAMOS EL NOMBRE RUBRO
        $SqlnombreMetodoPago="SELECT nombreMetodoPago FROM metodopago  where idMetodoPago=$idMetodoPago";
        $resultnombreMetodoPago = mysqli_query($conexion, $SqlnombreMetodoPago);
        //GUARDAMOS LOS NOMBRE RUBRO EN UN ARRAy
            if ($rownombreMetodoPago = mysqli_fetch_assoc($resultnombreMetodoPago)) {
            $nombreMetodoPago[]= $rownombreMetodoPago['nombreMetodoPago'];
        }
      }


      //----------------------------------------------------------SESSSION-------------------------------------------------------//
      //GUARDAMOS EL ARRAY EN UN SESSION
      $_SESSION['nombreMetodoPago'] = $nombreMetodoPago;
      //----------------------------------------------------------SESSSION-------------------------------------------------------//

      //IMPRIMIENDO CON EL ARRAY
      foreach ($_SESSION['nombreMetodoPago'] as $nombreMetodoPago) {
          echo $nombreMetodoPago . "<br>";
      }


      // CREAMOS VARIABLES PARA GUARDAR POR RUBROS SEPARADOS
      $contador = 1;
      foreach ($_SESSION['nombreMetodoPago'] as $nombreMetodoPago) {
          ${"nombreMetodoPago".$contador} = $nombreMetodoPago; // CREA LOS RUBROS
          $contador++;
      }
      
      //IMPRIMIR LAS VARIABLES POR SEPAREADO
      echo"estas imprimiendo las variables";
      echo $nombreMetodoPago1 . "<br>";
      echo $nombreMetodoPago2 . "<br>";
 //header("Location:Datos.php");

    if($estado=='pendiente'){
        header("Location:IniciarSesion.php?estado=pendiente");
        exit();
    } elseif($estado=='rechazada'){
        header("Location:IniciarSesion.php?estado=rechazada");
        exit();
    }elseif($estado=='banneada')
    {
        header("Location:IniciarSesion.php?estado=banneada");
        exit();
    }else{
            if($_SESSION['tipoEmpresa'] == 'formal'){
                header("Location:DashboardEmpresaFormal/PerEmpresa.php?inicio=Inicio sesioncorrectamente");
                exit();
            } else { // informal
                header("Location:DashboardEmpresaInformal/PerEmpresa.php?inicio=Iniciosesioncorrectamente");
                exit();
            }
    }

       


          //!OTRO USUARIO     ADMIN
    }elseif($row=mysqli_fetch_array($result2)){
    
        $_SESSION['usuario']= $row['nombreUsuario'];
        $_SESSION['password']=$row['password'];
        $_SESSION['email']=$row['email'];
        $_SESSION['telefono']=$row['telefono'];
        $_SESSION['nombres']= $row['nombres'];
        $_SESSION['apPaterno']= $row['apPaterno'];
        $_SESSION['apMaterno']= $row['apMaterno'];
        $_SESSION['idAdmin']= $row['idAdmin'];
        $_SESSION['fotoPerfil']= $row['fotoPerfil'];
        $_SESSION['fechaNac']= $row['fechaNac'];
        $_SESSION['LinkTikTok']=$row['linkTikTok'];
        $_SESSION['LinkInstagram']=$row['linkInstagram'];
        $_SESSION['LinkFacebook']=$row['linkFacebook'];
        $_SESSION['tipoAdmin'] = $row['tipoAdmin']; 
        $_SESSION['ci']=$row['ci'];
  
        if($_SESSION['tipoAdmin'] == 'master'){
                 header("Location:DashboardEmpresaFormal/PerEmpresa.php?inicio=Inicio sesioncorrectamente");
                exit();
            } else { // empleado
                header("Location:DashboardAdminEmpleado/PerAdmin.php?inicio=Iniciosesioncorrectamente");
                exit();
            }

    }else{
header("Location:IniciarSesion.php?error=Usuario o clave incorrecta ");
                exit();
    } 
  }
}
?>
