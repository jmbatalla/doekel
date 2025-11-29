<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
	'tableName'   => 'otros_contenidos',
	'where'       => 'num="'.intval($num).'"',
	'limit'       => '1',
));
$apartado = @$apartadosRecords[0]; // get first record							

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");
$apartado["name"] = $apartado["title"];

list($otros_contenidosRecords, $otros_contenidosMetaData) = getRecords(array(
    'tableName'   => 'otros_contenidos',
    'allowSearch' => 0,
));	

$doekel = true;
include("header.php");

if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

$portada = dame_registros("portada","","",1);$portada = @$portada[0];

$config_apartados 	= 	array(
						'portada'			=>	@$portada,
						'apartado'			=>	$apartado,
    'otros_contenidos'			=>	$otros_contenidosRecords
					);

echo tpl('otros_contenidos',$config_apartados);

include("footer.php");
?>
