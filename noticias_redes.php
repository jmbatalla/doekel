<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
  'tableName'   => 'apartados',
  'where'		=> 'enlace LIKE "%noticias%"',
  'allowSearch' => 0,
  'limit'		=> 1,
));
$apartado=@$apartadosRecords[0];

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

include("header.php");

$portada = dame_registros("portada","","",1);$portada = @$portada[0];
//$delegaciones = dame_registros("delegaciones");

echo tpl("noticias_redes",array(
						"portada"				=>	@$portada,
						"apartado"				=>	$apartado,
						"contacto_facebook"		=>	@$configuracionRecord["contacto_facebook"],
						"contacto_mapa_google"	=>	@$configuracionRecord["contacto_mapa_google"],
						"contacto_foto"			=>	@$configuracionRecord["contacto_foto"],
						"banner"				=>	@$apartado["fotos_cabecera"],
					)
);

include("footer.php");?>
