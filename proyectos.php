<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
  'tableName'   => 'apartados',
  'where'		=> 'enlace LIKE "%proyecto%"',
  'allowSearch' => 0,
  'limit'		=> 1,
));
$apartado=@$apartadosRecords[0];

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

include("header.php");

$correoadmin=$configuracionRecord['correo_admin'];
if (isset($_POST["enviar"])){
	if ($_SESSION['key_captcha']!=md5($_POST["captcha"])){
		?><script>alert("El código escrito no es válido");</script><?
	}else{
		$headers = "From: ".$correoadmin." \r\n";
		$mensaje ="Proyecto: ".$configuracionRecord['titulo_promocion']."\r\n";
		$mensaje .="Tipo de Contacto: ".$_POST["tipo_de_contacto"]."\r\n";
		$mensaje .="Nombre Completo: ".$_POST["nombre"]."\r\n";
		$mensaje .="Teléfono: ".$_POST["telefono"]."\r\n";

		mail($correoadmin,'Usuario solicita llamada por telefono',utf8_decode($mensaje), $headers);
		echo "<script>alert('".CORREO_OK."');</script>";
	}
}

$portada = dame_registros("portada","","",1);$portada = @$portada[0];
$proyectos = dame_registros("proyecto");

echo tpl("proyectos",array(
						"portada"				=>	@$portada,
						"apartado"				=>	$apartado,
						"contacto_facebook"		=>	@$configuracionRecord["contacto_facebook"],
						"contacto_mapa_google"	=>	@$configuracionRecord["contacto_mapa_google"],
						"contacto_foto"			=>	@$configuracionRecord["contacto_foto"],
						"banner"				=>	@$apartado["fotos_cabecera"],
                        "proyectos"             =>  @$proyectos
					)
);


?>

<?include("footer.php");?>
<script>$(".tabs li.active a").click();</script>

<script>

	$("form").submit(function(e){
		var error=0;
		$(this).find("[required]").each(function(){
			if ($(this).val()==""){
				error+=1;
				$(this).css("border-color","#ff4000").focus(function(){ $(this).css("border-color","#ddd"); });
			}
		});
		if (error) {
			e.preventDefault();
			alert("Debe rellenar los campos obligatorios");
		}
	});

	$(".captcha").click(function(){
		$(this).attr("src","/captcha.php");
	});
</script>