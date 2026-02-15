<?php
    require_once("nusoap/nusoap.php");
    require_once("consultaProvinciaSelect.php");

    $client = new nusoap_client("https://ovc.catastro.meh.es/ovcservweb/OVCSWLocalizacionRC/OVCCallejero.asmx?WSDL",true);

    $resultado = $client->call("ObtenerMunicipios",array("Provincia"=>$provinciaSelect));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>  
    <?php
    foreach ($resultado as $consulta) {
        foreach($consulta['municipiero'] as $municipios){
            // var_dump($municipios);
            foreach($municipios as $municipio){          
                echo "<p>{$municipio['nm']}</p>";
            }
        }
    }
    ?>
</body>
</html>

