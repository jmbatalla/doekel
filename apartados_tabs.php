<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
	'tableName'   => 'apartados',
	'where'       => 'enlace like "%acerca-de-h%"',
	'limit'       => '1',
));
$apartado = @$apartadosRecords[0]; // get first record							

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

include("header.php");

if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

$portada = dame_registros("portada","","",1);$portada = @$portada[0];
$empresa = dame_registros("empresa","","",1);$empresa = @$empresa[0];

$config_apartados 	= 	array(
						'portada'			=>	@$portada,
						'apartado'			=>	$apartado,
                        'empresa'           =>  $empresa
					);

echo tpl('apartados_tabs',$config_apartados);

include("footer.php");
?>
