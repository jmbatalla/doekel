<?
require_once ("sesion.php");
require_once "funciones.php";

$tpl = 'marca';
if(@$_REQUEST['marca'] == "brandsillusion" || @$_REQUEST['marca'] == "fashiondeal" || @$_REQUEST['marca'] == "supremegrip" || @$_REQUEST['marca'] == "nasa" || @$_REQUEST['marca'] == "whatsdeal" || @$_REQUEST['marca'] == "other_brands" || @$_REQUEST['marca'] == "avia" || @$_REQUEST['marca'] == "trendpool" || @$_REQUEST['marca'] == "the52dropproject") {
    $nombreApartado = mysql_real_escape_string($_REQUEST["marca"]);

    if (@$_REQUEST['marca'] == "brandsillusion" ){
        $tpl = 'marca_brands';
        //$marcas_tabla = 'marcas_brands';
    }
    if (@$_REQUEST['marca'] == "fashiondeal" ){
        $tpl = 'marca_fashion';
        //$marcas_tabla = 'marcas';
    } 
    if (@$_REQUEST['marca'] == "supremegrip" ){
        $tpl = 'marca_supreme';
        //$marcas_tabla = 'marcas';
    }
    if (@$_REQUEST['marca'] == "nasa" ){
        $tpl = 'marca_nasa';
    }
    if (@$_REQUEST['marca'] == "the52dropproject" ){
        $tpl = 'marca_the52dropproject';
    }
    if (@$_REQUEST['marca'] == "whatsdeal" ){
        $tpl = 'marca_whatsdeal';
        $marcas_tabla = 'marcas';
    }
    if (@$_REQUEST['marca'] == "other_brands" ){
        $tpl = 'marca_otherbrands';
        $marcas_tabla = 'marcas_otros';
    }
    if (@$_REQUEST['marca'] == "avia" ){
        $tpl = 'marca_avia';
    }
    if (@$_REQUEST['marca'] == "trendpool" ){
        $tpl = 'trendpool';
    }
}
else {
    die();
}

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'		=> 'enlace LIKE "%'.$nombreApartado.'%"',
    'allowSearch' => 0,
    'limit'		=> 1,
));
$apartado=@$apartadosRecords[0];

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

include("header.php");

$portada = dame_registros("portada","","",1);$portada = @$portada[0];
//$alphasensegames = dame_registros("alphasensegames","","",1);$alphasensegames = @$alphasensegames[0];
$testimonios = dame_registros("testimonios");
$sedes = dame_registros("delegaciones","sede_central=0");
$sede_principal = dame_registros("delegaciones","sede_central=1"); $sede_principal = $sede_principal[0];
if ($marcas_tabla)
    $marcas = dame_registros($marcas_tabla,"", "dragSortOrder desc");

list($otros_contenidosRecords, $otros_contenidosMetaData) = getRecords(array(
    'tableName'   => 'otros_contenidos',
    'allowSearch' => 0,
));	

if (@$_REQUEST["marca"]){
    $marca = mysql_real_escape_string($_REQUEST["marca"]);

    $producto = dame_registros($marca,"","",1);
    $producto = $producto[0];



    $configuracionRecord["titulo_de_pagina"] = $producto["titulo"]." - ".$configuracionRecord["titulo_de_pagina"];
    $configuracionRecord["metatag_descripcion"] = strip_tags($producto["titulo"])." - ".$configuracionRecord["metatag_descripcion"];	

    if (@$producto["fotos"])
        $otros_metas = '
			<meta property="og:image" content="'.parsea_imagen($producto["fotos"][0]["urlPath"],true).'" />

			<meta name="twitter:card" content="summary">
			<meta name="og:url" content="http://'.$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"].'" />
			<meta name="og:title" content="'.@$producto["name"].'" />
			<meta name="og:description" content="'.strip_tags(@$producto["name"]).'" />
		';
}

echo tpl($tpl,array(
    "portada"				=>	@$portada,
    "apartado"				=>	$apartado,
    //"game"                  => $alphasensegames,
    "testimonios"           => $testimonios,
    "sedes"                 => $sedes,
    "sede_principal"        =>  $sede_principal,
    "otros_contenidos"			=>	$otros_contenidosRecords,
    "producto"              => $producto,   
    "marcas"                => $marcas
)
        );

$correoadmin=$producto['correo_destino_formulario'];
//$correoadmin='pruebas@d2consulting.es';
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
            $mensaje ="Tipo de Contacto: ".$_POST["tipo_de_contacto"].". Web: ".@$_REQUEST['marca']." \r\n";
            $mensaje .="Nombre: ".$_POST["nombre"]."\r\n";
            $mensaje .="Correo: ".$_POST["correo"]."\r\n";
            $mensaje .="Teléfono: ".$_POST["telefono"]."\r\n";
            $mensaje .="Asunto: ".$_POST["asunto"]."\r\n";
            if (@$_POST["mensaje"]) $mensaje .="Mensaje: ".$_POST["mensaje"]."\r\n";

            if($_POST["mensaje"] != strip_tags($_POST["mensaje"])) {

                //es spam

            } else {

                //comprueba el campo surname si esta vacio
                if ($_REQUEST['surname']=='' || $_REQUEST['surname']==null )
                    mail($correoadmin,'Contacto desde la Web',utf8_decode($mensaje), $headers);

            }
            echo "<script>alert('".CORREO_OK."');</script>";
        }
    }
}

?>

<?include("footer.php");?>

<script>
    function click_button(){
        if( $("#cuadrado_cambado").hasClass('abierto') ){
            $("#cuadrado_cambado").removeClass('abierto');
            $("#cuadrado_logo").removeClass('oculto');
            $("#cuadrado_content_superior").removeClass('visible');
            $("#adornos_inferiores").removeClass('visible');


        }else{
            $("#cuadrado_cambado").addClass('abierto');
            $("#cuadrado_logo").addClass('oculto');
            $("#cuadrado_content_superior").addClass('visible');
            $("#adornos_inferiores").addClass('visible');
        }
    }

    //$( "#boton_cuadro_desplegable" ).click(function() { click_button(); });
    $( "#cuadrado_logo" ).click(function() { click_button(); });
    $( "#cuadrado_cambado" ).click(function() { click_button(); });
    $( "#cuadrado_content_superior" ).click(function() { click_button(); });

    $(document).ready(function() {
        $("#carousel").waterwheelCarousel({
            separation: 500,
            movedToCenter: function($newCenterItem) {

                var imageID = $newCenterItem.attr('id'); 
                var titulo = $newCenterItem.attr('titulo'); 
                var texto = $newCenterItem.attr('texto'); 

                $('#titulo_juego').html(titulo); 
                $('#descripcion_juego').html(texto); 
            }
        });
    });

</script>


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