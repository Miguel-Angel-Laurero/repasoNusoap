<?php
error_reporting(0);
require_once('nusoap/nusoap.php');

$service= 'ServicioLibro';
$server = new nusoap_server();
$server->configureWSDL($service, 'urn:'.$service);//urn : uniform resource name
$server->wsdl->addComplexType(
    'Libro', //nombre del tipo
    'complexType',
    'struct',
    'all',
    '',
    array( 
            'titulo'=>array('name'=>'titulo', 'type'=>'xsd:string'),
            'autor'=>array('name'=>'autor', 'type'=>'xsd:string'),
            'anio'=>array('name'=>'anio', 'type'=>'xsd:integer'),
            'ISBN'=>array('name'=>'ISBN', 'type'=>'xsd:integer'),
        )
);
$server->register(
    'addlibro', // nombre del metodo
    array('libro'=> 'tns:Libro'), // parametros de entrada
    array('return' => 'xsd:string'), // parametros de salida
    'urn:ServicioLibro', //namespace
    'urn:ServicioLibro#addlibro', // soapaction, servicio + metodo a utilizar
    'rpc', // estilo, forma de invocar el metodo
    'encoded', // uso, forma de codificar los datos
    'Servicio de que añade libros' // documentacion
);
//funcion del servicio
function addLibro($libro){
    return json_encode($libro);
    // return "Titulo:{$libro['titulo']}, Autor: {$libro['autor']},  Anio: {$libro['anio']}, ISBN: {$libro['ISBN']}";
}

//Procesar la peticion, sin esto no funcionara el servicio
//input lee los datos de la peticion
$server->service(file_get_contents("php://input"));

?>