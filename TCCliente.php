<?php
require_once("nusoap/nusoap.php");
$cliente = new nusoap_client('http://localhost/repasoNusoap/TCServidor.php?wsdl', true);
$error = $cliente->getError();
if ($error) {
    echo "<h2>Error al crear el cliente SOAP</h2><pre>" . $error . "</pre>";
    exit();
}
if(isset($_POST['addlibro'])){
    $titulo=isset($_POST['titulo']) ? $_POST['titulo'] : '';
    $autor=isset($_POST['autor']) ? $_POST['autor'] : '';
    $anio=isset($_POST['anio']) ? (int)$_POST['anio'] : 0;
    $isbn=isset($_POST['ISBN']) ? (int)$_POST['ISBN'] : 0;
    $libro=[
        "titulo" => $titulo,
        "autor"=> $autor,
        "anio"=> $anio,
        "ISBN"=>$isbn
    ];
    $resultado = $cliente->call('addlibro', array('libro'=> $libro));
    echo "<h2>Resultado desde el servicio web:</h2>";
    // echo json_encode($resultado);
    echo $resultado;
}
?>