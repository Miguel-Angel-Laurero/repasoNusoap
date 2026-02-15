<?php
    require_once("nusoap/nusoap.php");

    $client= new nusoap_client("https://ovc.catastro.meh.es/ovcservweb/OVCSWLocalizacionRC/OVCCallejero.asmx?WSDL",true);


    $resultado= $client->call('ObtenerCallejero',array('Provincia'=>'Murcia','Municipio'=>'Cartagena'));

    // var_dump($resultado['consulta_callejero']['callejero']['calle']);

    $calles= $resultado['consulta_callejero']['callejero']['calle'];

    foreach($calles  as $calle)
     {
         echo $calle['dir']['nv']."<br>";
      }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>