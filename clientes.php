<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
	'tableName'   => 'apartados',
	'where'       => 'enlace LIKE "%clientes%"',
	'limit'       => '1',
));
$apartado = @$apartadosRecords[0]; // get first record							

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = $apartado["titulo_de_pagina"];
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = $apartado["metatag_descripcion"];
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = $apartado["metatag_palabras"];

include("header.php");

if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

$portada = dame_registros("portada","","",1);$portada = @$portada[0];
$clientes = dame_registros("clientes");
$apartado[PREFIJO."content"].="<div class='separa-40'></div>".modulo("colaboradores",array("clientes" => $clientes));
?>

<?

$config_apartados 	= 	array(
						'portada'			=>	@$portada,
						'apartado'			=>	$apartado,
						'nombre'			=>	$apartado[PREFIJO."name"],
						'contenido_texto'	=>	$apartado[PREFIJO."content"],
					);

echo tpl('apartados',$config_apartados);
?>

<?
include("footer.php");
?>
