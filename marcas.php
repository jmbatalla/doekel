<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'       => 'enlace like "%marcas%"',
    'limit'       => '1',
));
$apartado = @$apartadosRecords[0]; // get first record							

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

include("header.php");

if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

//PARTE DE MARCAS

$sql_marcas_valoraciones = "select marcas.*,valoraciones.*,marcas.num as id_marca from cms_marcas marcas inner join cms_modelos modelos on marcas.num=modelos.marca inner join cms_valoraciones valoraciones on modelos.num=valoraciones.modelo";
$resultado = mysql_query($sql_marcas_valoraciones);



//VARIABLE
$marcas_valoraciones=array();

///METO RESULTADO EN ARRAY
if ($resultado)
    while ($fila = mysql_fetch_assoc($resultado)) {
        array_push($marcas_valoraciones, $fila);
    }


//CREO UN ARRAY CON SUMATORIO Y NUMERO TOTAL
$marcas_orden = array();
foreach($marcas_valoraciones as $marca):
$marcas_orden[$marca['id_marca']]['nota_total'] += $marca['valoracion_general'];
$marcas_orden[$marca['id_marca']]['numero_total'] += 1;
endforeach;



//CREO EL ARRAY REAL DE MEDIAS
$marcas_medias = array();
foreach($marcas_orden as $marca=>$datos):
$marcas_medias[$marca] = $datos['nota_total']/$datos['numero_total'];
endforeach;

//ORDENO POR MEDIA
arsort($marcas_medias);



$config_apartados 	= 	array(
    'portada'			=>	@$portada,
    'apartado'			=>	$apartado,
    "marcas_valoraciones"  =>  $marcas_valoraciones,
    "marcas_medias"         =>  $marcas_medias,
);

echo tpl('marcas',$config_apartados);

include("footer.php");
?>
