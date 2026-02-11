<?php
require_once('nusoap/nusoap.php');

//instanciar un objeto de tipo cliente
$cliente = new nusoap_client("http://localhost/repasoNusoap/servicioConcatenaComplejo.php?wsdl",true);//LA RUTA ES LA DEL XML DEL SERVICIO


//Recogemos los datos del form
$cadena1 = isset($_POST["cadena1"])?$_POST["cadena1"]:"";
$cadena2 = isset($_POST["cadena2"])?$_POST["cadena2"]:"";
$cadenas = array(
    "cadena1" => $cadena1,
    "cadena2" => $cadena2
);
//Llamar a la funcion 
$resultado = $cliente->call("concatenar", array("cadenas"=>$cadenas));

echo "<p>$resultado</p>"
?>