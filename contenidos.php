<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
	'tableName'   => 'apartados',
	'where'		=> 'num='.intval($familia),
	'allowSearch' => 0,
));
$apartado=@$apartadosRecords[0];	

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

list($contenidosRecords, $contenidosMetaData) = getRecords(array(
	'tableName'   => 'apartados',
	'where'		  => 'parentNum='.intval($familia),
	'allowSearch' => 0,
));

if (isset($num)) $cadena="num=".$num; else $cadena="parentNum=".$familia;
list($conteRecords, $conteMetaData) = getRecords(array(
	'tableName'   => 'apartados',
	'where'		  => $cadena,
));
$contenidoRecord=@$conteRecords[0];

if (@$_REQUEST["num"]){
	if (@$contenidoRecord["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($contenidoRecord,"titulo_de_pagina");
	if (@$contenidoRecord["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($contenidoRecord,"metatag_descripcion");
	if (@$contenidoRecord["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($contenidoRecord,"metatag_palabras");
}

$layout = "contenidos";

include("header.php");


if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}
if (!@$contenidoRecord) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

$portada = dame_registros("portada","","",1);$portada = @$portada[0];

echo tpl($layout,array(
						"apartado"				=>	$apartado,
						"portada"				=>  @$portada,
						"sub_contenidos"		=>	$contenidosRecords,
						"contenido"				=>	$contenidoRecord,
					)
);

include("footer.php");?>						
<script type="text/javascript">$(".apartados li[ident='<?=$familia;?>']").addClass("current");</script>
