<?php
require_once('nusoap/nusoap.php');

//instanciar un objeto de tipo cliente
$cliente = new nusoap_client("https://ovc.catastro.meh.es/ovcservweb/OVCSWLocalizacionRC/OVCCallejero.asmx?WSDL",true);//LA RUTA ES LA DEL XML DEL SERVICIO

//Llamar a la funcion 
$resultado = $cliente->call("ObtenerProvincias", array());//la operacion hay que mirarla en el xml

echo"<form action='' method='post'>";
echo "<select name='provincia'>";
foreach ($resultado as $consulta) {
    foreach($consulta['provinciero'] as $provincias){
        foreach($provincias as $provincia){          
            echo "<option >{$provincia['np']}</option>";
        }
    }
}
echo "</select>";
echo "<input type='submit' value='Buscar' name='municipiosProvincia'>";
echo "<form>";

$provincias= $resultado['consulta_provinciero']['provinciero']['prov'];
// var_dump($provincias);

// echo($provincias);
 foreach ($provincias as $provincia){
    $provinciaSelect = isset($_POST['provincia']) ? $_POST['provincia'] : 'default';
};

?>