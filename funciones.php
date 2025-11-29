<?
require_once "cmsAdmin/lib/viewer_functions.php";

$configuracionRecord = dame_registros("configuracion","","",1);$configuracionRecord=@$configuracionRecord[0];   

$sep=explode(".",$_SERVER["HTTP_HOST"]);
    $dominio = @$sep[count($sep)-2].".".@$sep[count($sep)-1];
$subdominio = @$sep[count($sep)-3];

function dame_registros($tabla,$where="",$order="DragSortOrder DESC",$limit=1000){
    list($configuracionRecords, $configuracionMetaData) = getRecords(array(
        'tableName'   => $tabla,
        'where'     => $where,
        'allowSearch' => 0,
        'orderBy'   => $order,
        'limit'       => $limit,

    ));
    if ($configuracionRecords) return $configuracionRecords; else return array();
}
function ordenarArray ($toOrderArray, $field, $inverse = false) {
    $position = array();
    $newRow = array();
    foreach ($toOrderArray as $key => $row) {
        $position[$key]  = $row[$field];
        $newRow[$key] = $row;
    }
    if ($inverse) {
        arsort($position);
    }
    else {
        asort($position);
    }
    $returnArray = array();
    foreach ($position as $key => $pos) {     
        $returnArray[] = $newRow[$key];
    }
    return $returnArray;
}

function dame_idiomas(){
    $array_ini = parse_ini_file($_SERVER["DOCUMENT_ROOT"]."/cmsAdmin/data/settings.dat.php", true);
    $resultado = array();
    if (@$array_ini["idiomas"]){

        foreach ($array_ini["idiomas"] as $idioma => $valor):

        if ($valor!=""){
            if ($valor=="www") $valor="";
            array_push($resultado,array("idioma" => $idioma,"valor" => $valor));
        }
        endforeach;
    }
    return $resultado;
}


function enviarcorreo($destinatario="publicidad@d2consulting.es",$asunto="Error al enviar correo",$contenido="",$respuesta=""){
    global $configuracionRecord;

    $correoadmin=$configuracionRecord["correo_admin"];
    $headers = "From: ".$correoadmin." \r\nContent-type: text/html; charset=iso-8859-1\r\n";

    $mensaje = "
	    <html>
	    <head>
	    	<title>".$asunto."</title>
	    	<style>
	    		body{font-family:Arial;color:#777;background-color:#fafafa}
	    		#contenido{max-width:640px;margin:0 auto;border:solid 1px #ddd;padding:20px;background-color:#fff}
	    		h3{font-weight:normal;color:#111;}
	    		table td{border:solid 1px #ddd;padding:5px;width:100%;margin:0px;}
	    	</style>
	    </head>
	    <body>
	    	<div id='contenido'>
		    	".$contenido."
		    </div>
	    </body>
	    </html>
    ";	 

    $sfrom=$configuracionRecord["correo_admin"]; 
    $sdestinatario=$destinatario;  
    $ssubject=$asunto; 
    $shtml=$mensaje;
    $sheader = "From: ".$sfrom."\r\n";
    $sheader .= "MIME-Version: 1.0\r\n";
    $sheader .= "Content-Type: text/html; charset=ISO-8859-1\r\n";	
    $header = "";
    $header .= "Reply-To: ".$configuracionRecord["tienda_nombre_empresa"]." <".$configuracionRecord["correo_admin"].">\r\n"; 
    $header .= "Return-Path: ".$configuracionRecord["tienda_nombre_empresa"]." <".$configuracionRecord["correo_admin"].">\r\n"; 
    $header .= "From: ".$configuracionRecord["tienda_nombre_empresa"]." <admin@weblaspalmas.cyberneticos.com>\r\n"; 
    $header .= "Organization: ".$configuracionRecord["tienda_nombre_empresa"]."\r\n"; 
    $header .= "Content-Type: text/html; charset=UTF-8\r\n"; 

    if (mail($sdestinatario,$ssubject,$shtml,$header)){
        if ($respuesta!="") echo "<div class='box success'>".$respuesta."</div>";
    }else{
        echo '<div class="notice error"><i class="icon-remove-sign icon-large"></i>Fallo al enviar el mensaje <a href="#close" class="icon-remove"></a></div>';
    }	
}

function fb_count() {
    global $fbcount;
    $facebook = file_get_contents('http://api.facebook.com/restserver.php?method=links.getStats&urls=http://'.$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]);
    $fbbegin = '<share_count>'; $fbend = '</share_count>';
    $fbpage = $facebook;
    $fbparts = explode($fbbegin,$fbpage);
    $fbpage = $fbparts[1];
    $fbparts = explode($fbend,$fbpage);
    $fbcount = $fbparts[0];
    if($fbcount == '') { $fbcount = '0'; }
    return $fbcount;
}
function dameregistro($tabla,$where=""){
    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => $tabla,
        'where'		=> $where,
        'allowSearch' => 0,
    ));	
    if ($apartadosRecords){
        return $apartadosRecords;
    }else{
        return 0;
    }

}
function twitter_count(){
    $twitter = file_get_contents('http://urls.api.twitter.com/1/urls/count.json?url=http://'.$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]);
    $twitter2 = json_decode($twitter);
    $twitter2 = (array) $twitter2;
    return $twitter2["count"];
}

function dame_codigo_youtube($enlace){
    $sep=explode("/",$enlace);
    return $sep[count($sep)-1];
}

function dame_registros_con_id($tabla,$where="",$order="DragSortOrder DESC",$limite=10000){
    list($anunciosRecords, $anunciosMetaData) = getRecords(array(
        'tableName'   => $tabla,
        'where'       => $where,
        'orderBy'   => $order,
        'limit'   => $limite,
        'allowSearch' => 0
    ));

    if ($anunciosRecords) {
        $resultado = array();
        foreach ($anunciosRecords as $record):
        $resultado[$record["num"]] = $record;
        endforeach;
        return $resultado; 
    }else{
        return 0; 
    } 
}

function tpl($p,$d=array()){
    global $configuracionRecord,$subdominio,$dominio,$vehiculos_id,$todas_categorias;
    extract($d);
    ob_start();
    require("./".PLANTILLA."/".$p.'.tpl');
    return ob_get_clean();
}
function modulo($p,$d=array()){
    global $configuracionRecord,$subdominio,$dominio,$vehiculos_id,$todas_categorias;
    extract($d);
    ob_start();
    require("./".PLANTILLA."/modulos/".$p.'.tpl');
    return ob_get_clean();
}

function modulo_php($p,$d=array()){
    extract($d);
    ob_start();
    require("./modulos_php/".$p.'.php');
    return ob_get_clean();
}

function hayhijoscategoriamenu($record,$layout=0){

    if ($record["layout"]==$layout){
        list($apartadosRecords, $apartadosMetaData) = getRecords(array(
            'tableName'   => 'apartados',
            'where'		=> 'parentNum='.$record["num"],
            'allowSearch' => 0,
        ));	
        return count($apartadosRecords);
    }else{
        return false;
    }
}

function hayhijoscategoria_producto($record,$layout=0){

    if ($record["layout"]==$layout){
        list($apartadosRecords, $apartadosMetaData) = getRecords(array(
            'tableName'   => 'categorias_productos',
            'where'		=> 'parentNum='.$record["num"],
            'allowSearch' => 0,
        ));	
        return count($apartadosRecords);
    }else{
        return false;
    }
}

function dame_profesores(){
    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   	=> 'profesores',
        'allowSearch'		=> 0,
    ));



    $contenido = "";
    $colores = array("#00668b","#ffba37","#34211e","#f43124");
    $cont=0;
    foreach ($apartadosRecords as $record):
    if ($record["foto"]) $foto=$record["foto"][0]["urlPath"]; else $foto=RUTA_PLANTILLA."/images/sinimagen.png";
    $contenido.="
			<div class='col_6' style='border:solid 1px #eee;padding:10px;'>
				<div class='col_4'>
					<a href='/profesores/".$record["num"]."-".parsea_enlace($record["departamento"]).".html' style='color:#2f63a3;'>
						<div style='width:90%;height:100px;border:solid 5px ".$colores[$cont].";overflow:hidden;background-color:#fff;background-image:url(".$foto.");background-position:center center;background-repeat:no-repeat;background-size:cover;'></div>
					</a>
				</div>
				<div class='col_8'>
					<h3 style='color:#2f63a3;margin-top:0px;font-size:16px;margin-bottom:0px;'><a href='profesores.php?id=".$record["num"]."' style='color:#2f63a3;'>".$record["departamento"]."</a></h3>
					<p style='margin:0px;margin-bottom:10px;font-size:12px;text-align:left;'>".$record["persona_de_contacto"]."</p>
					<p style='margin:0px;font-size:12px;'>E-mail : <br><a style='font-size:12px;' href='mailto:".$record["email"]."'>".$record["email"]."</a></p>
					<p style='margin:0px;font-size:12px;'>Tel&eacute;fono : ".$record["movil"]."</p>
				</div>	
			</div>		
		";
    $cont++;
    if ($cont==4) $cont=0;
    endforeach;	

    return $contenido;
}

function parsea($texto){
    $resultado = $texto;
    $resultado = str_replace(" ",$texto);
    return $resultado;
}

function parsea_fecha($fecha){
    $meses = array("","Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
    return date("d",strtotime($fecha))." de ".$meses[date("n",strtotime($fecha))]." de ".date("Y",strtotime($fecha));
}

function parsea_enlace($enlace){
    $enla = strtolower($enlace);
    $enla = str_replace(" ","-",$enla);
    $enla = str_replace(".","-",$enla);
    $enla = str_replace("?","",$enla);
    $enla = str_replace("á","a",$enla);
    $enla = str_replace("é","e",$enla);
    $enla = str_replace("í","i",$enla);
    $enla = str_replace("&","",$enla);
    $enla = str_replace("ó","o",$enla);
    $enla = str_replace("ú","u",$enla);
    $enla = str_replace("ñ","n",$enla);
    $enla = str_replace("!","",$enla);
    $enla = str_replace("¡","",$enla);
    $enla = str_replace(";","",$enla);
    $enla = str_replace("\"","",$enla);
    $enla = str_replace("/","",$enla);
    $enla = str_replace(",","_",$enla);
    $enla = str_replace("(","",$enla);
    $enla = str_replace(")","",$enla);
    $enla = str_replace("Á","A",$enla);
    $enla = str_replace("É","E",$enla);
    $enla = str_replace("Í","I",$enla);
    $enla = str_replace("Ö","O",$enla);
    $enla = str_replace("Ü","U",$enla);
    $enla = str_replace("Ó","O",$enla);
    $enla = str_replace("Ú","U",$enla);
    $enla = str_replace("Ñ","n",$enla);
    $enla = str_replace("?","",$enla);
    $enla = str_replace("¿","",$enla);
    $enla = str_replace(":","",$enla);
    $enla = str_replace('"',"",$enla);
    $enla = str_replace("'","",$enla);
    $enla = str_replace("`","",$enla);
    $enla = str_replace("»","",$enla);
    $enla = str_replace("«","",$enla);
    $enla = str_replace("ä","a",$enla);
    $enla = str_replace("ë","e",$enla);
    $enla = str_replace("ï","i",$enla);
    $enla = str_replace("ö","o",$enla);
    $enla = str_replace("ü","u",$enla);
    $enla = str_replace("+","plus",$enla);

    $enla = strtolower($enla);

    return $enla;
}



function dame_opciones_producto($opciones){
?>
<ul class="opciones_producto">
    <?
    $opciones = explode("\t",$opciones);
    foreach ($opciones as $opcion):
    if ($opcion!=""){
    ?>
    <li>
        <?
        list($categorias_opcionesRecords, $categorias_opcionesMetaData) = getRecords(array(
            'tableName'   => 'categorias_opciones',
            'where'		=> 'num='.$opcion,
            'allowSearch' => 0,
            'limit'		=> 1,
        ));
        if ($categorias_opcionesRecords){
            $categoria = $categorias_opcionesRecords[0];

            list($opcionesRecords, $opcionesMetaData) = getRecords(array(
                'tableName'   => 'opciones',
                'where'		=> 'categoria='.$categoria["num"],
                'allowSearch' => 0,
            ));				

            switch ($categoria["tipo"]){
                case "desplegable":
        ?>
        <p><?=$categoria["title"];?> : 
            <select name="op_<?=str_replace(" ","_",strtolower($categoria["title"]));?>">
                <?foreach ($opcionesRecords as $record):?>
                <option><?=$record["title"];?></option>
                <?endforeach;?>			
            </select>
        </p>
        <?
                    break;
                case "radio":
        ?>
        <p><?=$categoria["title"];?> : </p>
        <ul>
            <?foreach ($opcionesRecords as $record):?>
            <li >

                <input name="op_<?=str_replace(" ","_",strtolower($categoria["title"]));?>" type="radio" value="<?=$record["title"];?>" checked>
                <?if ($record["imagen_descriptiva"]) {?>
                <div style="width:50px;height:40px;">
                    <?echo "<img src='".$record["imagen_descriptiva"][0]["urlPath"]."' class='imagencentrada_sinhueco borde' width=30 height=30 style='margin:0 auto;'/>";?>
                </div>
                <?}?>
                <div style="margin-top:5px;" class="opcion"><?=$record["title"];?></div>
                <div class="clearfix"></div>
            </li>
            <?endforeach;?>			
        </ul>
        <div class="clearfix"></div>
        <?					
                    break;
            }
        }
        ?>
    </li>
    <?
    }
    endforeach;
    ?>
</ul>
<?
}

function cabecera_interna($records=0){
?>
<div class="col_12">
    <div id="banner" class="hide-phone">
        <img src="<?=$records[0]["urlPath"];?>" class="full-width" style="max-height:200px;"/>
    </div>
</div>
<?
                                     }


function dame_paginacion($productosMetaData){
    if ($productosMetaData['totalPages']>1){
        if (@$_REQUEST["page"]){
            $productosMetaData["nextPageLink"] = str_replace("/pagina-".$_REQUEST["page"].".html","",$_SERVER["REQUEST_URI"])."/pagina-".$productosMetaData["nextPage"].".html";
            $productosMetaData["prevPageLink"] = str_replace("/pagina-".$_REQUEST["page"].".html","",$_SERVER["REQUEST_URI"])."/pagina-".$productosMetaData["prevPage"].".html";
        }else{
            $productosMetaData["nextPageLink"] = str_replace(".html","",$_SERVER["REQUEST_URI"])."/pagina-".$productosMetaData["nextPage"].".html";
            $productosMetaData["prevPageLink"] = str_replace(".html","",$_SERVER["REQUEST_URI"])."/pagina-".$productosMetaData["prevPage"].".html";
        }
?>
<div class="clearfix"></div>
<div class="post_pager">
    <div class="btn-group" role="group">
        <?php if ($productosMetaData['prevPage']): ?>
        <a class="btn btn-lg btn-default" href="<?php echo $productosMetaData['prevPageLink'] ?>"><?=ANTERIOR;?></a>
        <?php else: ?>
        <a href="#"  class="btn btn-lg btn-default"><?=ANTERIOR;?></a>
        <?php endif ?>

        <button type="button" class="btn btn-lg btn-default"><?=PAGINA;?> <?php echo $productosMetaData['page'] ?> <?=DE;?> <?php echo $productosMetaData['totalPages'] ?></button>

        <?php if ($productosMetaData['nextPage']): ?>
        <a href="<?php echo $productosMetaData['nextPageLink'] ?>"  class="btn btn-lg btn-default"><?=SIGUIENTE;?></a>
        <?php else: ?>
        <a href="#"  class="btn btn-lg btn-default"><?=SIGUIENTE;?></a>
        <?php endif ?>

    </div>
</div> 
<div class="clearfix"></div>



<?
    }
}

function calcula_precio_producto($record){
    $descuento=0;
    $descuento_a_restar=0;
    $precio = floatval(str_replace("€","",$record["precio"]));
    if (strpos($record["descuento"],"%")) {
        $descuento_a_restar = $precio*(floatval(str_replace("%","",str_replace("-","",$record["descuento"])))/100);
    }else{
        $descuento_a_restar = floatval(str_replace("-","",$record["descuento"]));	
    }
    if (!@$record["descuento"]) $descuento=0;
    $resultado = floatval($precio)-floatval($descuento_a_restar);
    if ($descuento_a_restar) $resultado.="€ <span>(".$record["descuento"].")</span>"; else $resultado.="€";
    return $resultado;
}

function dame_lista_productos($limite,$where="",$order="dragSortOrder DESC"){
    if ($where) $where = "(".$where.") AND oculto=0"; else $where = "oculto=0";

    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'productos',
        'where'		  => $where,
        'orderBy'	  => $order,
        'allowSearch' => 0,
        'perPage'     => 9,
    ));
    $categorias_con_id = dame_registros_con_id("categorias_productos","","siblingOrder ASC");
    if ($apartadosRecords){	
        $cont=0;
        foreach ($apartadosRecords as $record):
        $cont++;
?>
<div class="col-lg-3 col-md-4 col-sm-6">
    <?
        echo modulo('producto',array(
            "record"	=>	$record,
            "categoria"=>  $categorias_con_id[$record["categoria"]],
            "detalle"	=>	0
        )
                   );
    ?>
</div>										
<?endforeach;
    }else{
?>
<div class="centrado"><p>No se han encontrado ofertas en esta categor&iacute;a</p></div>
<?
    }

    return $apartadosMetaData;
}

function dameplazasdisponiblescurso($curso){
    list($tallajeRecords, $tallajeMetaData) = getRecords(array(
        'tableName'   => "matriculados",
        'where'       => "curso_programado=".$curso." AND activado=1",
        'allowSearch' => 0,
    ));
    return count($tallajeRecords);
}

function dame_padre_categoria($num){
    list($tallajeRecords, $tallajeMetaData) = getRecords(array(
        'tableName'   => "categorias_productos",
        'where'       => "num=".$num,
        'allowSearch' => 0,
        'limit'		  => 1,
    ));
    $cat=@$tallajeRecords[0];
    if ($cat["parentNum"]!=0) {
        return dame_padre_categoria($cat["parentNum"]);
    }else{
        return $cat["num"];
    }

}

function damecursoprogramado($curso){
    list($tallajeRecords, $tallajeMetaData) = getRecords(array(
        'tableName'   => "cursos_programados",
        'where'       => "num=".$curso,
        'allowSearch' => 0,
        'limit'		  => 1,
    ));
    return $tallajeRecords[0]["fecha"];
}

function dameurl(){
    $url=$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
    $url2=strripos($url,"/");
    $url=substr($url,0,$url2);
    return "http://".$url;
}

function categorias_lateral($padre,$padre_name){
    global $configuracionRecord;

?>
<div class="bloque busbus">
    <div class="contenido">
        <form action="/buscar.php" method="get" class="busqueda2" style="padding:10px 0;">
            <input type="text" name="palabra" placeholder="<?=BUSCAR;?>">
        </form>
    </div>
</div>
<?if ($configuracionRecord["tienda_activada"]){?>
<div style="margin:10px 0;">
    <a href="/cesta.php" class="button red" style="width:100%;"><i class="icon-shopping-cart icon-large"></i>&nbsp;&nbsp;<?=VER_CESTA;?></a>
</div>
<?}?>

<div class="bloque lateral_categorias" style="position:relative;">
    <h3><?=$padre_name;?></h3>
    <div class="desplegable" style="position:absolute;top:5px;right:10px;"><a href="javascript:void(0);" onclick="$(this).parent().parent().find('.contenido').slideToggle();if($(this).find('i').hasClass('icon-angle-up')){$(this).find('i').removeClass('icon-angle-up').addClass('icon-angle-down');}else{$(this).find('i').removeClass('icon-angle-down').addClass('icon-angle-up');};"><i class="icon-angle-down icon-2x"></i></a></div>
    <div class="contenido">
        <?
    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'categorias_productos',
        'allowSearch' => 0,
        'where'	    => 'parentNum='.$padre,
    ));
    echo "

			<ul class='alt categorias_lateral'>";
    $cont=0;
    foreach ($apartadosRecords as $record):
    $cont++;
    if ($cont==1){
        $categoria=$record["num"];			
    }
        ?>	
        <li>

            <?
    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'categorias_productos',
        'allowSearch' => 0,
        'where'	    => 'parentNum='.$record["num"],
    ));			
    if ($apartadosRecords){
            ?>
            <a href="javascript:void(0);" class="categoria_principal"><?=$record[PREFIJO."name"];?></a>	
            <ul class="subcat"><?
        foreach ($apartadosRecords as $subcategoria):
        list($apartadosRecords, $apartadosMetaData) = getRecords(array(
            'tableName'   => 'categorias_productos',
            'allowSearch' => 0,
            'where'	    => 'parentNum='.$subcategoria["num"],
        ));
        if ($apartadosRecords){
                ?>
                <li>
                    <a href="javascript:void(0);" class="subcategoria_principal"><?=$subcategoria[PREFIJO."name"];?></a>	
                    <ul class="subsubcat">
                        <?
            foreach ($apartadosRecords as $subsubcategoria):
                        ?>
                        <li <?if (isset($_GET["categoria"])){if ($_GET["categoria"]==$subsubcategoria["num"]) echo "class='activo'";}?>>
                            <a href="/"<?=t($configuracionRecord,"productos")?>"/<?=$padre;?>-<?=parsea_enlace($padre_name);?>/<?=$subsubcategoria["num"];?>-<?=parsea_enlace($subsubcategoria["name"]);?>.html"><?=$subsubcategoria[PREFIJO."name"];?></a> 
                        </li>
                        <?
            endforeach;
                        ?>
                    </ul>
                </li>
                <?
        }else{
                ?>
                <li <?if (isset($_GET["categoria"])){if ($_GET["categoria"]==$subcategoria["num"]) echo "class='activo'";}?>><a href="/"<?=t($configuracionRecord,"productos")?>"/<?=$padre;?>-<?=parsea_enlace($padre_name);?>/<?=$subcategoria["num"];?>-<?=parsea_enlace($subcategoria["name"]);?>.html"><?=$subcategoria[PREFIJO."name"];?></a></li>
                <?
        }
        endforeach;
                ?></ul><?
    }else{
            ?>
            <a href="\productos\<?=$record["num"];?>-<?=parsea_enlace($record["name"]);?>.html"><?=$record[PREFIJO."name"];?></a>	
            <?
    }?>
        </li>
        <?endforeach;
        ?>
        <script>
            $(".categoria_principal").click(function(){
                $(".categorias_lateral ul").slideUp();
                $(this).parent().find(".subcat").slideDown();
            });
            $(".subcategoria_principal").click(function(){
                $(".categorias_lateral .subsubcat").slideUp();
                $(this).parent().find(".subsubcat").slideDown();
            });
            $(".activo").parent().show();
            $(".activo").parent().parent().parent().show();
        </script>
        <?
    if (isset($_GET["categoria"])) $categoria=$_GET["categoria"];
    echo "</ul>";

        ?>			
    </div>
</div>
<?
    return $categoria;	
}

function tienevarioscontenidos($num){
    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'apartados',
        'where'		=> 'parentNum='.$num.' and layout=1',
        'allowSearch' => 0,
    ));
    return count($apartadosRecords);
}

function damecampobd($tabla,$where,$campo){
    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => $tabla,
        'where'		=> $where,
        'allowSearch' => 0,
        'limit'		=> 1,
    ));	
    return @$apartadosRecords[0][$campo];
}
function parsea_imagen($imagen,$url_completa=false){

    if ($url_completa)
        return "http://".$_SERVER["HTTP_HOST"].str_replace("plupload/multiupload/../../","",$imagen);
    else
        return str_replace("plupload/multiupload/../../","",$imagen);
}

function muestracategorias($padre=0,$subnivel=false,$actual=0){
    global $configuracionRecord;

    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'categorias',
        'where'		=> 'parentNum='.$padre,
        'allowSearch' => 0,
    ));
    $cont2=0;

    foreach ($apartadosRecords as $cont => $record):
    $hijos = dame_registros("categorias","parentNum=".$record["num"],"siblingOrder ASC");
    $icono = '';
    //if ($record["depth"]>0) $icono = '<i class="fa fa-angle-right"></i>&nbsp;&nbsp;';

    if (@$_REQUEST["categoria"]==$record["num"]) $clase="active"; else $clase="";

    if (!$hijos){
        if ( $record["parentNum"]==0 )
            echo '<li class="categoria_option categoria_padre">';
        else
            echo '<li class="categoria_option" >';

        if (!$record["enlace"]){
            echo '<a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"productos").'/'.parsea_enlace(t($record,"name")).'/'.$record["num"].'.html" class="'.$clase.'">'.$icono.''.t($record,"name").'</a>';
        }else{
            echo '<a href="'.t($record,"enlace").'" class="'.$clase.'">'.$icono.''.t($record,"name").'</a>';
        }
        echo '</li>';
    }else{
        if ($record["parentNum"]==0) $clasedrop = (@$_REQUEST["categoria"]==$record["num"]) ? "active dropdown keep-open" : "dropdown keep-open"; else $clasedrop= (@$_REQUEST["categoria"]==$record["num"]) ? "active dropdown-submenu" : "dropdown-submenu";
        if ($record["parentNum"]==0) $multi = "multi-level"; else $multi="";

        echo '<li class="categoria_option categoria_padre">';
        echo '<a href="javascript:void(0);" class="categoria_principal">'.$icono.''.t($record,"name").'</a>';
        echo '<ul class="subcat">';
        muestracategorias($record["num"],true,$actual);
        echo '</ul>
				<div class="clearfix"></div>
				';
        echo '</li>';

    }

    endforeach;
    return $apartadosRecords;
}

function muestraservicios($apartado,$subnivel=false,$actual=0){
    global $configuracionRecord;

    if (!isset($GLOBALS["primer_nivel"])||$apartado["depth"]<=@$GLOBALS["primer_nivel"]["depth"]) $GLOBALS["primer_nivel"] = $apartado;

    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'apartados',
        'where'		=> 'parentNum='.$apartado["num"].' AND visible_en_el_menu=1',
        'allowSearch' => 0,
    ));
    $cont2=0;

    foreach ($apartadosRecords as $cont => $record):

    $icono = '';

    if (@$actual==$record["num"]) $clase="active"; else $clase="";

    echo '<li depth="'.$record["depth"].'" class="'.$clase.'">';

    if (!$record["enlace"]){
        if (hayhijoscategoriamenu($record,1)){
            echo '<a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"contenidos").'/'.parsea_enlace(t($record,"name")).'/'.$record["num"].'.html" class="">'.$icono.''.t($record,"name").'</a>';
        }else{
            if (!$subnivel){
                echo '<a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"contenidos").'/'.parsea_enlace(t($apartado,"name")).'/'.parsea_enlace(t($record,"name")).'/'.$apartado["num"].'/'.$record["num"].'.html" class="">'.$icono.''.t($record,"name").'</a>';	
            }else{
                echo '<a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"contenidos").'/'.parsea_enlace(t($GLOBALS["primer_nivel"],"name")).'/'.parsea_enlace(t($record,"name")).'/'.$GLOBALS["primer_nivel"]["num"].'/'.$record["num"].'.html" class="">'.$icono.''.t($record,"name").'</a>';	

            }

        }
    }else{
        echo '<a href="'.t($record,"enlace").'" class="">'.$icono.''.t($record,"name").'</a>';
    }
    echo '</li>';


    endforeach;
    return $apartadosRecords;
}

function muestramenu($parentNum=0){
    global $configuracionRecord;

    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'apartados',
        'where'		=> 'parentNum='.$parentNum.' AND visible_en_el_menu=1 AND menu_superior=0',
        'allowSearch' => 0,
    ));
    $cont2=0;

    $mitad = intval(count($apartadosRecords)/2);

    foreach ($apartadosRecords as $cont => $record):

    $icono = '';
    //if ($cont==$mitad) echo '<li class="hidden-xs"><a href="'.RUTA_RAIZ.'/index.php" class="logo"><img src="'.RUTA_PLANTILLA.'/images/logo.png"></a></li>';

    if (!hayhijoscategoriamenu($record)){
        echo '<li>';

        if (!$record["enlace"]){
            if (hayhijoscategoriamenu($record,1)){
                echo '<div class="underline"><a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"contenidos").'/'.parsea_enlace(t($record,"name")).'/'.$record["num"].'.html" class="">'.$icono.''.t($record,"name").'</a></div>';
            }else{
                echo '<div class="underline"><a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"apartados")."/".parsea_enlace(t($record,"name")).'/'.$record["num"].'.html" class="">'.$icono.''.t($record,"name").'</a></div>';
            }
        }else{
            //$enlace = (strpos("ttp",$record["enlace"])) ? t($record,"enlace") : RUTA_RAIZ.t($record,"enlace");
            $extra = "";
            if (strpos(t($record,"enlace"), 'http://') !== false) {
                $extra = ' target="_blank" ';
            }

            echo '<div class="underline"><a href="'.t($record,"enlace").'" class="" '.$extra.' >'.$icono.''.t($record,"name").'</a></div>';
        }
        echo '</li>';
    }else{
        if ($record["parentNum"]==0) $clasedrop = "dropdown"; else $clasedrop="dropdown-submenu";
        echo '<li class="'.$clasedrop.'">';
        echo '<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="true">'.$icono.''.t($record,"name").'</a>';
        echo '<ul class="dropdown-menu multi-level" role="menu" aria-labelledby="dropdownMenu">';
        muestramenu($record["num"]);
        echo '</ul>';
        echo '</li>';

    }			



    endforeach;
    return $apartadosRecords;
}

function muestramenu_superior($parentNum=0){
    global $configuracionRecord;

    list($apartadosRecords, $apartadosMetaData) = getRecords(array(
        'tableName'   => 'apartados',
        'where'		=> 'parentNum='.$parentNum.' AND visible_en_el_menu=1 AND menu_superior=1',
        'allowSearch' => 0,
    ));
    $cont2=0;

    $mitad = intval(count($apartadosRecords)/2);

    foreach ($apartadosRecords as $cont => $record):

    $icono = '';
    //if ($cont==$mitad) echo '<li class="hidden-xs"><a href="'.RUTA_RAIZ.'/index.php" class="logo"><img src="'.RUTA_PLANTILLA.'/images/logo.png"></a></li>';

    if (!hayhijoscategoriamenu($record)){
        echo '<li>';

        if (!$record["enlace"]){
            if (hayhijoscategoriamenu($record,1)){
                echo '<a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"contenidos").'/'.parsea_enlace(t($record,"name")).'/'.$record["num"].'.html" class="">'.$icono.''.t($record,"name").'</a>';
            }else{
                echo '<a href="'.RUTA_RAIZ.'/'.t($configuracionRecord,"apartados")."/".parsea_enlace(t($record,"name")).'/'.$record["num"].'.html" class="">'.$icono.''.t($record,"name").'</a>';
            }
        }else{
            //$enlace = (strpos("ttp",$record["enlace"])) ? t($record,"enlace") : RUTA_RAIZ.t($record,"enlace");

            echo '<a href="'.t($record,"enlace").'" class="">'.$icono.''.t($record,"name").'</a>';
        }
        echo '</li>';
    }else{
        if ($record["parentNum"]==0) $clasedrop = "dropdown"; else $clasedrop="dropdown-submenu";
        echo '<li class="'.$clasedrop.'">';
        echo '<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="true">'.$icono.''.t($record,"name").'</a>';
        echo '<ul class="dropdown-menu multi-level" role="menu" aria-labelledby="dropdownMenu">';
        muestramenu($record["num"]);
        echo '</ul>';
        echo '</li>';

    }			



    endforeach;
    return $apartadosRecords;
}

function devolverinscritosaevento($num_evento){

    $num_usuarios = -1;
    $tabla ="cms_contactos_eventos";
    $sql = "SELECT COUNT(*) as total FROM ".$tabla." where admitido=1 and evento_asociado=".$num_evento;

    $result = mysql_query($sql);
    $data=mysql_fetch_assoc($result);

    $num_usuarios = $data['total'];

    return $num_usuarios;
}

function traduccion_mini_mes($mes){
    switch($mes) {
        case "Jan" : return "Ene";
            break;
        case "Feb" : return "Feb";
            break;
        case "Mar" : return "Mar";
            break;
        case "Apr" : return "Abr";
            break;
        case "May" : return "May";
            break;
        case "Jun" : return "Jun";
            break;
        case "Jul" : return "Jul";
            break;
        case "Ago" : return "Ago";
            break;
        case "Sep" : return "Sep";
            break;
        case "Oct" : return "Oct";
            break;
        case "Nov" : return "Nov";
            break;
        case "Dec" : return "Dic";
    }   
}

function mostrarcategorias($nombre_tabla='categorias',$padre=0,$id='accordion_cat'){

    $num_activo = @$_REQUEST['categoria'];
    if($num_activo != NULL && $num_activo != '')
        $categoria_actual = dame_registros($nombre_tabla,"num=".$num_activo,'',1); $categoria_actual = $categoria_actual[0];

    global $configuracionRecord;

    $categorias = dame_registros($nombre_tabla,"parentNum=$padre","siblingOrder ASC");

    //PRIMERO LA BASE (si 0)
    if($padre==0)
        echo '<div class="panel-group" id="'.$id.'" role="tablist" aria-multiselectable="true"><div class="panel panel-default panel-categorias">';

    //Recorremos las categorias
    foreach($categorias as $categoria):

    $categorias_hijo = dame_registros($nombre_tabla,"parentNum=".$categoria['num'],"siblingOrder ASC");

    //si tiene hijos y si no
    if(count($categorias_hijo)>0){
        echo '<li><a data-toggle="collapse" data-parent="#'.$id.'" href="#collapse'.$id.''.t($categoria,'num').'" aria-expanded="false" aria-controls="collapse'.t($categoria,'num').'">'.t($categoria,'name').'</a></li>';

        $clase_papi='';
        if($categoria_actual['parentNum']==$categoria['num'])
            $clase_papi='in';

        echo '<div id="collapse'.$id.''.t($categoria,'num').'" class="panel-collapse collapse '.$clase_papi.'" role="tabpanel" aria-labelledby="headingOne">';
        mostrarcategorias($nombre_tabla,$categoria['num']);
        echo '</div>';
    }else{
        $clase='';
        if($padre!=0)
            $clase.=' hijo ';
        if ($categoria['num'] == $num_activo)
            $clase.=' active ';
        echo '<li class="'.$clase.'"><a href="/'.t($configuracionRecord,'productos').'/'.parsea_enlace(t($categoria,'name')).'/'.parsea_enlace(t($categoria,'num')).'.html">'.t($categoria,'name').'</a></li>';
    }

    endforeach;

    //ACABAMOS
    if($padre==0)
        echo '</div></div>';
}

?>