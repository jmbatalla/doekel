<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'		=> 'enlace LIKE "%registrar.html%"',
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

echo tpl("registrar",array(
    "portada"				=>	@$portada,
    "apartado"				=>	$apartado,
    "contacto_facebook"		=>	@$configuracionRecord["contacto_facebook"],
    "contacto_mapa_google"	=>	@$configuracionRecord["contacto_mapa_google"],
    "contacto_foto"			=>	@$configuracionRecord["contacto_foto"],
    "banner"				=>	@$apartado["fotos_cabecera"],
)
        );

$correoadmin=$configuracionRecord['correo_admin'];
if (isset($_POST["enviar"])){
    if ($_SESSION['key_captcha']!=md5($_POST["captcha"])){
?><script>alert("El código escrito no es válido");</script><?
    }else{

        $nombre = mysql_real_escape_string(addslashes($_REQUEST['nombre']));
        $correo = mysql_real_escape_string(addslashes($_REQUEST['correo']));
        $password = mysql_real_escape_string(addslashes($_REQUEST['password']));

        $usuario = dame_registros("usuarios","correo='".$correo."'","",1);$usuario = @$usuario[0];
        if (count($usuario)>0)
        {
             echo "<script>alert('".CORREO_REPE."');</script>";
        }
        else{
            $sql = "insert into cms_usuarios set num=null, createdDate='".date("Y-m-d H:i:s",time())."', updatedDate='".date("Y-m-d H:i:s",time())."', createdByUserNum=1, updatedByUserNum=1, dragSortOrder=".time();
            $sql.=", activo=0, nombre='$nombre', correo='$correo', clave='$password' ";
            $resultado = mysql_query($sql);
            if($resultado){
                echo "<script>alert('".REGISTRO_OK."');</script>";
            }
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