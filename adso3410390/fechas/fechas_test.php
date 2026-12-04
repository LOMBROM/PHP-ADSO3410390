<?php 
	//imprimir en php 
	echo "Fecha actual: "." </br>"; 
	echo""." </br>";
	
	echo date("Y-m-d H:i:s ") ;
	
	$fecha = new DateTime();
	echo""." </br>";
echo $fecha->format('Y-m-d H:i:s');
// Salida: 2026-10-26 14:30:15
$fecha = DateTime::createFromFormat('d/m/Y', '11/12/2003');
echo""." </br>";
echo $fecha->format('Y-m-d');
// Salida: 2026-08-15

?>
	