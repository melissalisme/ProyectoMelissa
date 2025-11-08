<?php
session_start();
include("conexion.php");
$nombreusuario=$_SESSION['usuario'];
$password=$_SESSION['password'];
$email=$_SESSION['email'];
$telefono= $_SESSION['telefono'];
$fechaNac=$_SESSION['fechaNac'];
$idPropietario=  $_SESSION['idPropietario'];

$nombreEmpresa=$_SESSION['nombreEmpresa'];
$rubros=$_SESSION['nombreRubros']; 
$nombre=$_SESSION['nombre'];
$fechaNac=$_SESSION['fechaNac'];
$apPaterno=$_SESSION['apPaterno'];
$apMaterno= $_SESSION['apMaterno'];

echo $nombre."<br>";
echo $apMaterno."<br>";
echo $apPaterno."<br>";
echo $fechaNac."<br>";
echo $email."<br>";
echo"HOLAAAAA". $nombreusuario."<br>" ;
echo $nombreEmpresa."<br>";
echo $password."<br>";
echo $telefono."<br>";
echo $fechaNac."<br>"."<br>"."<br>";


echo $idPropietario;

 $fotoNIT=$_SESSION['fotoNIT'];
 echo"ESTAAAAAQA";
 echo $fotoNIT;

       
?>