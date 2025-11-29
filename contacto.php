<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'		=> 'enlace LIKE "%contacto%"',
    'allowSearch' => 0,
    'limit'		=> 1,
));
$apartado=@$apartadosRecords[0];

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

list($otros_contenidosRecords, $otros_contenidosMetaData) = getRecords(array(
    'tableName'   => 'otros_contenidos',
    'allowSearch' => 0,
));	

$doekel = true;
include("header.php");

$portada = dame_registros("portada","","",1);$portada = @$portada[0];
$contacto = dame_registros("contacto","","",1);$contacto = @$contacto[0];
$delegaciones = dame_registros("delegaciones","","",2);

echo tpl("contacto",array(
    "portada"				=>	@$portada,
    "apartado"				=>	$apartado,
    "contacto_facebook"		=>	@$configuracionRecord["contacto_facebook"],
    "contacto_mapa_google"	=>	@$configuracionRecord["contacto_mapa_google"],
    "contacto_foto"			=>	@$configuracionRecord["contacto_foto"],
    "banner"				=>	@$apartado["fotos_cabecera"],
    "delegaciones"  => $delegaciones,
    'otros_contenidos'			=>	$otros_contenidosRecords,
    'contacto'=>$contacto
)
        );

$correoadmin=$configuracionRecord['correo_admin'];
if (isset($_POST["enviar"])){
    if (!$_REQUEST["g-recaptcha-response"])
    {
        echo "<script>alert('".CAPTCHA_ERROR."');</script>";
    }
    else
    {
        $response=json_decode(file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6Ld1iRsUAAAAAG__v_vc08u58mxgWiMBIJHNQnMw&response=".$_REQUEST["g-recaptcha-response"]."&remoteip=".$_SERVER['REMOTE_ADDR']), true);
        if($response['success'] == false)
        {
            echo "<script>alert('".CAPTCHA_ERROR."');</script>";
        }
        else
        {
            $headers = "From: ".$correoadmin." \r\n";
            $mensaje ="Tipo de Contacto: ".$_POST["tipo_de_contacto"]."\r\n";
            $mensaje .="Nombre: ".$_POST["nombre"]."\r\n";
            $mensaje .="Apellidos: ".$_POST["apellidos"]."\r\n";
            $mensaje .="Correo: ".$_POST["correo"]."\r\n";
            $mensaje .="Teléfono: ".$_POST["telefono"]."\r\n";
            $mensaje .="Asunto: ".$_POST["asunto"]."\r\n";
            if (@$_POST["mensaje"]) $mensaje .="Mensaje: ".$_POST["mensaje"]."\r\n";

            mail($correoadmin,'Contacto desde la Web',utf8_decode($mensaje), $headers);
            echo "<script>alert('".CORREO_OK."');</script>";
        }
    }
}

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