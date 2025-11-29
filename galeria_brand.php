<?
require_once ("sesion.php");
require_once "funciones.php";


list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'       => 'enlace like "%brandsillusion%"',
    'allowSearch' => 0,
    'limit'       => '1',
));
$apartado = @$apartadosRecords[0]; // get first record							





if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = $apartado["titulo_de_pagina"];
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = $apartado["metatag_descripcion"];
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = $apartado["metatag_palabras"];

if (@$apartado["color_de_la_seccion"]) $color_base = $apartado["color_de_la_seccion"];

if (@$apartado["control_de_muestra"]) {
	$control_de_muestra = json_decode($apartado["control_de_muestra"]);
	foreach ($control_de_muestra as $control):
		$control = (array) $control;
		if ($control["variable"]=="clase_fondo") $color_base = ($color_base) ? $color_base." ".$control["valor"] : $control["valor"];
		if ($control["variable"]=="banner_grande"&&$control["valor"]=="true") $apartado["banner_grande"] = true; else $apartado["banner_grande"] = false;
	endforeach;
}


$producto = dame_registros("brandsillusion","","",1);
$producto = $producto[0];

include("header.php");

list($otros_contenidosRecords, $otros_contenidosMetaData) = getRecords(array(
    'tableName'   => 'otros_contenidos',
    'allowSearch' => 0,
));	

$portada = dame_registros("portada","","",1);$portada = @$portada[0];

$galerias = dame_registros("marcas");
if (sizeof($galerias) < 2){
    $num = $galerias[0]['num'];
    @$_REQUEST["num"] = $galerias[0]['num'];
}

if (@$num){
    $galeria = dame_registros("marcas_brands","num=".intval(@$_REQUEST["num"]),"",1);$galeria = @$galeria[0];
    //if (!$galeria) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}
    $config_apartados 	= 	array(
        'portada'			=>	@$portada,
        'apartado'			=>	$apartado,
        'nombre'			=>	$apartado[PREFIJO."name"],
        /*'contenido_texto'	=>	$apartado[PREFIJO."content"],*/
        'galeria'			=>	@$galeria,
        'producto'          =>  @$producto,
        'otros_contenidos'  =>  $otros_contenidosRecords
    );

    echo tpl('galeria_detalle',$config_apartados);

}else{

    $galerias = dame_registros("galerias");
    $config_apartados 	= 	array(
        'portada'			=>	@$portada,
        'apartado'			=>	$apartado,
        'nombre'			=>	$apartado[PREFIJO."name"],
        'contenido_texto'	=>	$apartado[PREFIJO."content"],
        'galerias'			=>	@$galerias,
    );

    echo tpl('galeria_lista',$config_apartados);

}
include("footer.php");
?>
