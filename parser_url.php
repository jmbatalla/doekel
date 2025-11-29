<?
  // PARSEANDO LA URL
  $separador_url = explode("/",$_SERVER["REQUEST_URI"]);
  $separador_url_2 = explode("/",$separador_url[count($separador_url)-1]);
  $seccion = $separador_url_2[0];
  
  foreach ($_GET as $key => $val) {
	${$key} = $val;
  }
/*  switch ($seccion){
  	case "apartados":
  		$num = $num;
  	break;
  	case "contenidos":
  		if (isset($familia)) {
  			$familia = $familia;
  		}
  		if (isset($num)) {
  			$num = $num;
  		}

  	break;  	
  	case "otros_contenidos.php":
  		$num = damecampobd("otros_contenidos","title='".$name."'","num");

  	break;  	
  	case "noticias":
  		if (isset($num)) {
  			$num = $num;
  		}
  	break;  	

  	case "productos":
  		if (isset($categoria)) {
  			$categoria_name = $categoria_name;
  			$categoria_num = $categoria;
  		}
  		if (isset($num)) {
  			$num = $num;
  			$name = $num_name;
  		}
	  	
  	break;  	
  	
  }*/
  // -- PARSEANDO LA URL

?>