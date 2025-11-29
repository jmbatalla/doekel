<?
 require_once("sesion.php");
 require_once("funciones.php");
 
  list($configuracionRecords, $configuracionMetaData) = getRecords(array(
    'tableName'   => 'configuracion',
	'allowSearch' => 0,
    'limit'       => '1',
  ));
  $configuracionRecord = @$configuracionRecords[0]; // get first record 


if (isset($_REQUEST["reemplazar_texto"])){
	$sql = "insert into cms_correcciones_de_google set num=null, createdDate='".date("Y-m-d H:i:s",time())."', updatedDate='".date("Y-m-d H:i:s",time())."', createdByUserNum=1, updatedByUserNum=1, dragSortOrder=".time();
	$sql.= ", texto_original = '".mysql_real_escape_string($_REQUEST["reemplazar_texto"])."', texto_reemplazado='".mysql_real_escape_string($_REQUEST["por"])."'";
	mysql_query($sql) or die(mysql_error());
	die();
}
if (isset($_REQUEST["action"])){
	if ($_REQUEST["action"]=="newsletter"){
	  	$header = "";
	  	$header .= "Reply-To: ".$configuracionRecord["correo_admin"]." <".$configuracionRecord["correo_admin"].">\r\n"; 
	    $header .= "Return-Path: ".$configuracionRecord["correo_admin"]." <".$configuracionRecord["correo_admin"].">\r\n"; 
	    $header .= "From: ".$configuracionRecord["correo_admin"]." <".$configuracionRecord["correo_admin"].">\r\n"; 
	    $header .= "Organization: ".$configuracionRecord["correo_admin"]."\r\n"; 
	    $header .= "Content-Type: text/html; charset=UTF-8\r\n"; 
	    
	    $body = "
	    	<h3>Nuevo usuario para newsletter</h3>
	    	<p>A continuaci&oacute;n le facilitamos el correo del usuario añadido al newsletter</p>
	    	<p>".$_REQUEST["email"]."</p>
	    ";
	    mail($configuracionRecord["correo_admin"], "Nuevo usuario newsletter", $body,$header);			

	    echo "Sus datos han sido recibidos";		
	}
}

if (isset($_REQUEST["guardar_datos"])){ 
	$datos = $_REQUEST["datos"];
	if (isset($_REQUEST["datos"]["empresa"])){$empresa=", empresa='".@$datos["empresa"]."', cif='".@$datos["cif"]."'";}else{$empresa="";}
	//$sql = "UPDATE cms_usuarios SET nombre='".$datos["nombre"]."', correo='".$datos["correo"]."', clave='".$datos["clave"]."', telefono='".$datos["telefono"]."', direccion_completa='".$datos["direccion"]."'".$empresa." WHERE num=".$_REQUEST["usuario"];
	$sql = "UPDATE cms_usuarios SET nombre='".$datos["nombre"]."', correo='".$datos["correo"]."', clave='".$datos["clave"]."'".$empresa." WHERE num=".$_REQUEST["usuario"];
	mysql_query($sql) or die(mysql_error());
	die("ok");
}


if (isset($_REQUEST["registro"])){ 

	  list($descuentoRecords, $descuentoMetaData) = getRecords(array(
	    'tableName'   => 'usuarios',
		'where'		  => 'correo="'.$_REQUEST["datos"]["correo"].'"',
	    'limit'       => '1',
	  ));
	  $descuentoRecords = @$descuentoRecords[0];	

	if (@$descuentoRecords&&@$descuentoRecords["activo"]==1){
		
		die("existe"); 
		
	}else{

		$datos = $_REQUEST["datos"];	
		
		
		if (!$descuentoRecords){
			$sql = "INSERT INTO cms_usuarios SET num=NULL, createdDate='".date("Y-m-d H:i:s",time())."',updatedDate='".date("Y-m-d H:i:s",time())."', createdByUserNum=1, updatedByUserNum=1, dragSortOrder=".time().",";
			$sql.= "nombre='".$datos["nombre"]."', correo='".$datos["correo"]."', clave='".$datos["clave"]."', telefono='".$datos["telefono"]."', direccion_completa='".$datos["direccion"]."',activo=0";

			mysql_query($sql) or die(mysql_error());
			$id_usuario = mysql_insert_id();
		}else{
			$id_usuario = $descuentoRecords["num"];
		}

		$cesta_html = "";
      	$cesta_html = urldecode($datos["cesta_html"]);

		$sql = "INSERT INTO cms_posibles_pedidos SET num=NULL, createdDate='".date("Y-m-d H:i:s")."', createdByUserNum=1, updatedDate='".date("Y-m-d H:i:s")."', updatedByUserNum=1, dragSortOrder=1231232";
        
        $sql.=", usuario=".$id_usuario;
        $sql.=", nombre='".$datos["nombre"]."'";
        $sql.=", correo='".$datos["correo"]."'";
        $sql.=", telefono='".$datos["telefono"]."'";
        $sql.=", direccion_completa='".$datos["direccion"]."'";          

		$sql.= ", title='".time()."', precio=".$datos["precio"].", estado_pedido=3, tipo_de_pago='PAYPAL', cesta='<table>".$cesta_html."</table>'";
	  	

	  	mysql_query($sql) or die(mysql_error());
	  	$identificador_compra = mysql_insert_id();

	  	// LINEAS DE COMPRA
	  	$cesta = explode("|",$datos["cesta"]);
	  	foreach ($cesta as $linea):
	  		if ($linea){
		  		$separado = explode("&",$linea);
		  		$sql = "INSERT INTO cms_lineas_de_compra SET num=NULL, createdDate='".date("Y-m-d H:i:s")."', createdByUserNum=1, updatedDate='".date("Y-m-d H:i:s")."', updatedByUserNum=1, dragSortOrder=1231232";
	        	$sql.=",pedido=".$identificador_compra.", producto=".$separado[1].", cantidad=".$separado[0];

			  	mysql_query($sql) or die(mysql_error());
	  		}
	  	endforeach;

	  	// CORREO


	  	$enlace="<a href='http://".$_SERVER["HTTP_HOST"]."/cesta.php?activar_cuenta=".$identificador_compra."'>http://".$_SERVER["HTTP_HOST"]."/cesta.php?activar_cuenta=".$identificador_compra."</a>";

	  	enviarcorreo($datos["correo"],"Activa tu cuenta en ".$configuracionRecord["tienda_nombre_empresa"],str_replace("{ENLACE}",$enlace,$configuracionRecord["correo_activacion_cuenta"]));
	  	enviarcorreo("pruebas@d2consulting.es","Activa tu cuenta en ".$configuracionRecord["tienda_nombre_empresa"]." ( copia weblaspalmas )",str_replace("{ENLACE}",$enlace,$configuracionRecord["correo_activacion_cuenta"]));
		die("ok");
	}
}

if (isset($_REQUEST["facebook"])){
	//$feed_facebook = lectorRSS($configuracionRecord["url_rss_estado"],20);
	//ini_set('user_agent', 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.9) Gecko/20071025 Firefox/2.0.0.9');

	$context = stream_context_create(array(
  		'http'=>array(
    	'user_agent' => 'Mozilla/5.0 (Windows NT 5.1) AppleWebKit/536.11 (KHTML, like Gecko) Chrome/20.0.1132.57 Safari/536.11'
   	)
	));
	
	//$xml2 = file_get_contents($configuracionRecord["url_rss_estado"], FALSE, $context);
	$feed_facebook = simplexml_load_file($configuracionRecord["url_rss_estado"]);
	//$feed_facebook = json_decode($xml2);
	
	
	
	
	if ($feed_facebook){
		$noti_facebook = array();
		$noti_facebook2 = array();
		$contnot = 0;
		foreach ($feed_facebook->channel->item as $noticia_facebook):
			if ($contnot<5){
				$noti_facebook["createdByUserNum"] = 1;
				$noti_facebook["fecha"] = date("Y-m-d H:i:s",strtotime($noticia_facebook->pubDate));
				$noti_facebook["link"] = $noticia_facebook->link;
				
				/*if ($noticia_facebook->alternate && $noticia_facebook->link->attributes()) {
    				$attrs = $noticia_facebook->link->attributes();
    				$noti_facebook["link"] = strval($attrs['href']);
				}*/
				
				$separador_titulo = explode("...",$noticia_facebook->title);
				
				$titulo = str_replace("Video","",$separador_titulo[0]);
				$titulo = str_replace("Photo","",$titulo);
				$titulo = str_replace(" - ","",$titulo);
				$separa_palabras_titulo = explode(" ",$titulo);
				$titulo_final = "";
				$cont=0;
				foreach ($separa_palabras_titulo as $palabra_titulo):
					if ($cont<20) $titulo_final .= $palabra_titulo." ";
					$cont++;
				endforeach;


				if ($titulo!=""){
					$noti_facebook["title"] = $titulo_final."...";
					array_push($noti_facebook2,$noti_facebook);
					$contnot++;
				}

			}


		endforeach;
		
	}
	if ($feed_facebook) $feed_facebook = $noti_facebook2;	
	
	echo json_encode($feed_facebook);
	
}

if (isset($_REQUEST["twitter"])){
	$feed_twitter = fb_parse_feed("https://script.google.com/macros/s/AKfycbzZzEvlBqtKgpOhHrPZKPTq1UbTXP6BJPEPocvljYOZiZmhFQg/exec?action=search&q=".$configuracionRecord["termino_twitter"],5);
	echo json_encode($feed_twitter);
}

if (isset($_REQUEST["comprueba_descuento"])){ 
  list($descuentoRecords, $descuentoMetaData) = getRecords(array(
    'tableName'   => 'codigos_descuento',
	'where'		  => 'codigo="'.$_REQUEST["comprueba_descuento"].'" AND usado=0',
    'limit'       => '1',
  ));
  header('Content-Type: application/json');
  die(json_encode($descuentoRecords));

}
if (@$_REQUEST["solicitar_info"]){
	header('Content-Type: application/json');
	$resultado = array();
	$curso = dame_registros("cursos","num=".intval(@$_REQUEST["curso"]),"",1);$curso=@$curso[0];
	if ($curso){
		$resultado["resultado"]="ok";
		$datos = "<ul>";
		$datos.= "<li><b>Nombre :</b> ".@$_REQUEST["datos"]["nombre"]."</li>";
		$datos.= "<li><b>Correo :</b> ".@$_REQUEST["datos"]["email"]."</li>";
		$datos.= "<li><b>Cómo nos conocio :</b> ".@$_REQUEST["datos"]["como_nos_conocio"]."</li>";
		$datos.= "<li><b>País :</b> ".@$_REQUEST["datos"]["pais"]."</li>";
		$datos.= "</ul>";
		enviarcorreo($configuracionRecord["correo_admin"],"Solicitud de +info","<h3>Se ha solicitado más información del curso ".$curso["title"]."</h3>".$datos);
		die(json_encode($resultado));
	}else{
		$resultado["resultado"]="nook";
		$resultado["error"]="El curso no se encuentra";
		die(json_encode($resultado));
	}
	
}

if (isset($_REQUEST["dame_precio_cantidades"])){ 
		
	  list($configuracionRecords, $configuracionMetaData) = getRecords(array(
	    'tableName'   => 'productos',
		'where'		  => 'num='.$_REQUEST["producto"],
	    'limit'       => '1',
	  ));
	  $producto = @$configuracionRecords[0]; // get first record 	
	  $cantidad = $_REQUEST["cantidad"];
    
    //Cambio Guillermo
    $precio_final=0;
    if ( is_numeric($producto["precio_oferta"]) )
                $precio_final = $producto["precio_oferta"];  
    else
                $precio_final = $producto["precio"];  
        
    //FIN CAMBIO GUILLERMO, ORIGINAL ABAJO
	 // $precio_final = $producto["precio"];

	  

	  if(@$producto["precio_por_cantidades"]){
	  		$producto["precio_por_cantidades"] = (array) json_decode($producto["precio_por_cantidades"]);
	  		$precios = explode(",",$producto["precio_por_cantidades"]);
	  		foreach ($producto["precio_por_cantidades"] as $precio):
	  			if ($precio->cantidad<=$cantidad) $precio_final = floatval($precio->precio/$precio->cantidad);
	  		endforeach;
	  }
	  $precio_final = round($precio_final * 100) / 100;
	  
	  echo $precio_final;
	  exit;
}

?>