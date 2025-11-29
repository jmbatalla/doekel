<?
require_once ("sesion.php");
require_once "funciones.php";

$tabla = mysql_real_escape_string($_REQUEST['tabla']);

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
	'tableName'   => 'apartados',
	'where'       => " name like '%$tabla%' ",
	'limit'       => '1',
));
$apartado = @$apartadosRecords[0]; // get first record							

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

$lugares = dame_registros("$tabla");

include("header.php");

if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}


$config_apartados 	= 	array(
						'portada'			=>	@$portada,
						'apartado'			=>	$apartado,
                        'lugares'           =>  @$lugares
					);

echo tpl('lugares',$config_apartados);

include("footer.php");
?>
