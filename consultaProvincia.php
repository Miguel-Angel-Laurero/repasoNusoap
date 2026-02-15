<?php
require_once('nusoap/nusoap.php');

//instanciar un objeto de tipo cliente
$cliente = new nusoap_client("https://ovc.catastro.meh.es/ovcservweb/OVCSWLocalizacionRC/OVCCallejero.asmx?WSDL",true);//LA RUTA ES LA DEL XML DEL SERVICIO

//Llamar a la funcion 
$resultado = $cliente->call("ObtenerProvincias", array());//la operacion hay que mirarla en el xml

//hacemos un var_dump para poder ver los datos completos
// var_dump($resultado);

$provincias= $resultado['consulta_provinciero']['provinciero']['prov'];
// var_dump($provincias);

// echo($provincias);
 foreach ($provincias as $provincia){
     echo($provincia['np']."<br>");
};

?>