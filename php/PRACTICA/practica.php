<?php
// Conexión a MySQL
$host = "localhost";
$user = "root";
$password = ""; // Cambia si tu contraseña es diferente
$dbname = "practica_frutas";

$conexion = mysqli_connect($host, $user, $password, $dbname);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

echo "<h1>Tabla de frutas</h1>";



// Consulta
$sql = "SELECT * FROM frutas";
$result = mysqli_query($conexion, $sql);

echo"<h2>MYSQLI_FETCH_ASSOC</h2>";

$fila = mysqli_fetch_assoc($result);
echo $fila['color'];

echo"<h3>Con while</h3>";

$result = mysqli_query($conexion, $sql);
while($fila = mysqli_fetch_assoc($result)){
    echo $fila['id'].$fila['nombre'].$fila['color']."<br>";
}


echo"<h2>MYSQLI_FETCH_ARRAY</h2>";
echo "<br>";
$result = mysqli_query($conexion, $sql);
$row = mysqli_fetch_array($result);
echo $row['nombre'].$row['color']."<br>";

echo"<h3>Con while</h3>";
$result = mysqli_query($conexion, $sql);
while($row = mysqli_fetch_array($result, MYSQLI_BOTH)){
echo $row[0]. "<br>";
echo $row[1]. "<br>"; 
echo $row[2]. "<br>". "<br>";
}
echo"<br>";


echo"<h2>MYSQLI_FETCH_ALL</h2>";

$result= mysqli_query($conexion, $sql);
$row = mysqli_fetch_all($result);
echo $row[1][1]. "<br>";

$result= mysqli_query($conexion, $sql);
$row = mysqli_fetch_all($result, MYSQLI_ASSOC);
echo $row[1]['nombre'];
echo $row[1]['color'];


