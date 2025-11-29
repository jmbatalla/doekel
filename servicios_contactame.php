<?
require_once ("sesion.php");
require_once "funciones.php";


$tabla="servicios";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'		=> 'enlace LIKE "%servicios%"',
    'allowSearch' => 0,
));
$apartado=@$apartadosRecords[0];

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

$correoadmin=$configuracionRecord['correo_admin'];
if (isset($_POST["servicio"])){
	if ($_SESSION['key_captcha']!=md5($_POST["captcha"])){
		?><script>alert("El código escrito no es válido");</script><?
	}else{
		$headers = "From: ".$correoadmin." \r\n";
		$mensaje .="Servicio: ".$_POST["servicio"]."\r\n";
		$mensaje .="Nombre: ".$_POST["nombre"]."\r\n";
		$mensaje .="Correo: ".$_POST["correo"]."\r\n";
		$mensaje .="Teléfono: ".$_POST["telefono"]."\r\n";

		mail($correoadmin,'Solicitud de Servicio',utf8_decode($mensaje), $headers);
		echo "<script>alert('".CORREO_OK."');</script>";
	}
}

include("header.php");


$where = "visible=1";
if (@$_REQUEST["palabra"]) $where="visible=1 AND (title LIKE '%".strip_tags(addslashes($_REQUEST["palabra"]))."%')";

list($serviciosRecords, $serviciosMetaData) = getRecords(array(
    'tableName'   => $tabla,
    'orderBy'		=> 'dragSortOrder DESC',
    'where'		=> $where,
    'allowSearch' => 0,
));


$template = "servicios_contactame";

$portada = dame_registros("portada","","",1);$portada = @$portada[0];

echo tpl($template,array(
    "apartado"				=>	$apartado,
    "configuracionRecord"	=>	$configuracionRecord,
    "portada"               =>  $portada,
    "servicios"             =>  $serviciosRecords
)
        );


include("footer.php");
?>