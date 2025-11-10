<?php

//!PREG REPLACE

use function PHPSTORM_META\map;

echo"<h2>PREG REPLACE</h2>";
 //*preg_replace('patrón', 'reemplazo', 'texto');
$busqueda="Hola                        me                llamo Melissa";
$busqueda=strtolower($busqueda);
$busqueda=preg_replace("/\s+/", ".", $busqueda);
echo $busqueda."<br>";


$productos="Hola quiero (piña, manzana, cebolla)";
$regularexpression="/\((.*?)\)/";
$productos= preg_replace($regularexpression,'piña',$productos);
echo $productos."<br>";

//!IMPLODE
echo"<h2>IMPLODE</h2>";
//*Cambia un array en un string
$profesores= array("Sergio", "Zulema", "Adalid");
$profesores= implode('.',$profesores); // el '.' es lo que usara para separa los terminos del array
echo $profesores."<br>";

//!EXPLODE
echo"<h2>EXPLODE</h2>";
//*Cambia un string en un array
$productos="piña manzana cebolla tomate zanahoria";
echo "ANTES:".$productos."<br>";
//usa los espacios para separar por elemento
$productos=explode(" ", $productos);
echo $productos[1]."<br>";
$count=count($productos);

echo"DESPUES:";
for($i=0;$i<$count;$i++ ){
    echo $productos[$i].", ";
}
echo"<br>";


//!ARRAY MAP
//* aplica una funcion a cada parte del array
echo"<h2>ARRAY MAP</h2>";

;

$ropa=array('CAmiseta', 'ROPero', 'PANTALON', 'zandalias');

echo "ANTES:";
$countropa1=count($ropa);
for($i=0;$i<$countropa1;$i++ ){
    echo $ropa[$i].", ";
}
echo"<br>";

$ropa=array_map('strtolower',$ropa );


echo "DESPUES:";
$countropa=count($ropa);
for($i=0;$i<$countropa;$i++ ){
    echo $ropa[$i].", ";
}
echo"<br>";







//!ARRAY FILTER
//* devuelve del array lo elemntos que dan true con el array
echo"<h2>ARRAY FILTER </h2>";

echo "ANTES:";

        $numeros=array(1,2,2,2,2,2,2,3,5,7,8);

$countnumeros1=count($numeros);
for($i=0;$i<$countnumeros1;$i++ ){
    echo $numeros[$i].", ";
}
echo"<br>";

function isEven($num) {
    return $num % 2 == 0; // Devuelve true si es par
}

        $numeros=array_filter($numeros, 'isEven');

echo "DESPUES:";
foreach($numeros as $n) {
    echo $n . ", ";
}


//!FUNCION ANÓNIMA
//* es una funcion que no tiene nombre
echo"<h2>FUNCION ANÓNIMA</h2>";
$suma= function($t){
    return $t+2;
};
echo $suma(2);

//! IN ARRAY
//*verifica si un valor existe en el array
$ropa=array('camiseta','pantalon','polera');
$miropa="pantalon";
$esta=in_array($miropa,$ropa);
echo$esta;

?>