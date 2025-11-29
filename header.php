<?
require_once ("sesion.php");
if (isset($_GET["pruebas"]) && @$_GET["pruebas"]==1 ) $_SESSION["pruebas"]=true;

require_once "funciones.php";

if (!isset($current)) $current=0;

$portada = dame_registros("portada","","",1); $portada=@$portada[0];
//$categorias = dame_registros("categorias_productos","","","");
$idiomas = dame_idiomas();

$config_header 	= 	array(
		                'titulo_de_pagina'	=>	$configuracionRecord["titulo_de_pagina"],
		                'logueado'			=>	$logueado,
						'pagina_publicada'	=>	$configuracionRecord["pagina_publicada"],
		                'current'			=>	$current,
		                'portada'			=>	@$portada,
		                'index'				=>	@$index,
		                'configuracionRecord' => $configuracionRecord,
		                'meta_descripcion'	=>  $configuracionRecord["metatag_descripcion"],
		                'meta_palabras'		=>  $configuracionRecord["metatag_palabras"],
		                'otros_metas'		=>	@$otros_metas,
		                'color_base'		=>	@$color_base,
		                'idiomas'			=>	@$idiomas,
                        'doekel'            => @$doekel
					);

if ($logueado) {
	$pepe=array('usuario' => $usuariosRecord); 
	$config_header = array_merge((array)$config_header,(array)$pepe);
}
if ($configuracionRecord["pagina_publicada"]){
	echo tpl('cabecera',$config_header);	
}else{
	if (!isset($_SESSION["pruebas"])){
		die(tpl('mantenimiento',$config_header));
		
	}else{
		if (isset($_SESSION["pruebas"])){
			if ($configuracionRecord["pagina_publicada"]==0){
			?>
			
			<?
			}
		}		
		echo tpl('cabecera',$config_header);	
	}
	
}
?>
