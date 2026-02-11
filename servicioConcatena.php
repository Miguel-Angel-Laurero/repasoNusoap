<?php
require_once('nusoap/nusoap.php');

//instanciar el objeto incoacndo al constructor del servicio
$server = new nusoap_server();

//Configurar el WSDL
$server->configureWSDL('ServicioConcatenar','urn:ServicioConcatenar');
//Registrar el servicio web
$server->register(
    "concatenar",//nombre de la funcion
    array("cadena1"=>"xsd:string", "cadena2"=>"xsd:string"),//paramentrtos de entrada
    array("resultado"=>"xsd:string"),//parametros de retorno
    'urn:ServicioConcatenar',//namespace
    'urn:ServicioConcatenar#concatenar',//soapaction
    "rpc",//estilo , siempre rpc
    "encoded",//uso, siemopre encoded
    "Concatena dos cadenas" //descripcion
);

//Declarar la funcion 
function concatenar($cadena1, $cadena2){
    return $cadena1.$cadena2;
}

//procesar la peticion SOAP
$server->service(file_get_contents("php://input"));
?>