<?php
session_start();
if(isset($_SESSION['usuario'])){
    session_destroy();
    echo "<script>alert('Se cerró la sesión'); window.location.href='Index.php';</script>";  
}else{
echo"Hay session";
}
?>