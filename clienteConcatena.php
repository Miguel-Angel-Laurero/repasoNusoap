<?php
require_once('nusoap/nusoap.php');

//instanciar un objeto de tipo cliente
$cliente = new nusoap_client("http://localhost/repasoNusoap/servicioConcatena.php?wsdl",true);//LA RUTA ES LA DEL XML DEL SERVICIO


//Recogemos los datos del form
$cadena1 = isset($_POST["cadena1"])?$_POST["cadena1"]:"";
$cadena2 = isset($_POST["cadena2"])?$_POST["cadena2"]:"";
//Llamar a la funcion 
$resultado = $cliente->call("concatenar", array("cadena1"=>$cadena1,"cadena2" =>$cadena2));

echo "<p>$resultado</p>"
?>