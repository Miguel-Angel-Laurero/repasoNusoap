<?php
require_once('nusoap/nusoap.php');

//instanciar el objeto invocando al constructor del servicio
$server = new nusoap_server();

//Configurar el WSDL
$server->configureWSDL('ServicioConcatenarComplejo','urn:ServicioConcatenarComplejo');
//definir el tipo complejo
$server->wsdl->addComplexType(
    'Cadenas',//Nombre: Tipo complejo
    'complexType',//Tipo complejo, siempre complexType
    'struct',//tipo estructura u objeto en PHP
    'all',//siempre all
    '',//restriccion
    elements: array(
        "cadena1"=> array('name'=>'cadena1','type' => 'xsd:string'),
        "cadena2"=> array('name'=>'cadena2','type' => 'xsd:string')
    )//definicion del tipo

);
//Registrar el servicio web
$server->register(
    "concatenar",//nombre de la funcion
    array("cadenas"=>"tns:Cadenas"),//paramentrtos de entrada
    array("resultado"=>"xsd:string"),//parametros de retorno
    'urn:ServicioConcatenarComplejo',//namespace
    'urn:ServicioConcatenarComplejo#concatenarComplejo',//soapaction
    "rpc",//estilo , siempre rpc
    "encoded",//uso, siemopre encoded
    "Concatena dos cadenas" //descripcion
);

//Declarar la funcion 
function concatenar($cadenas){
    return $cadenas['cadena1'].$cadenas['cadena2'];
}

//procesar la peticion SOAP
$server->service(file_get_contents("php://input"));
?>