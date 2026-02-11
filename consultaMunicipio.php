<?php
require_once('nusoap/nusoap.php');

//instanciar un objeto de tipo cliente
$cliente = new nusoap_client("https://ovc.catastro.meh.es/ovcservweb/OVCSWLocalizacionRC/OVCCallejero.asmx?WSDL",true);//LA RUTA ES LA DEL XML DEL SERVICIO


//Llamar a la funcion 
$resultado = $cliente->call("ObtenerMunicipios", array("Provincia"=>"Cantabria"));//la operacion hay que mirarla en el xml

//hacemos un var_dump para poder ver los datos completos
//var_dump($resultado);

$municipios= $resultado['consulta_municipiero']['municipiero']['muni'];

foreach ($municipios as $municipio){
    echo($municipio['nm']."<br>");
};

?>