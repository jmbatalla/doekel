<?
require_once ("sesion.php");
require_once "funciones.php";

$correoadmin=$configuracionRecord['correo_admin'];
if (isset($_POST["enviar"])){
    if ($_SESSION['key_captcha']!=md5($_POST["captcha"])){
?><script>alert("El código escrito no es válido");</script><?
    }else{
        $headers = "From: ".$correoadmin." \r\n";
        $mensaje ="Tipo de Contacto: ".$_POST["tipo_de_contacto"]."\r\n";
        $mensaje ="Producto: ".$_POST["producto"]."\r\n";
        $mensaje .="Nombre: ".$_POST["nombre"]."\r\n";
        $mensaje .="Apellidos: ".$_POST["apellidos"]."\r\n";
        $mensaje .="Correo: ".$_POST["correo"]."\r\n";
        $mensaje .="Teléfono: ".$_POST["telefono"]."\r\n";
        if (@$_POST["mensaje"]) $mensaje .="Mensaje: ".$_POST["mensaje"]."\r\n";

        mail($correoadmin,'Solicitud presupuesto desde la web',utf8_decode($mensaje), $headers);
        echo "<script>alert('".CORREO_OK."');</script>";
    }
}


list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'       => 'enlace LIKE "%maquinaria%"',
    'allowSearch' => 0,
    'limit'       => '1',
));

$apartado = @$apartadosRecords[0]; // get first record			

//$categorias = dame_registros_con_id("categorias_productos","","siblingOrder ASC");

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = $apartado["titulo_de_pagina"];
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = $apartado["metatag_descripcion"];
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = $apartado["metatag_palabras"];

/*
if (@$_REQUEST["categoria"]) {
	$configuracionRecord["titulo_de_pagina"] = $categorias[$_REQUEST["categoria"]]["name"]." - ".$configuracionRecord["titulo_de_pagina"];
	$configuracionRecord["metatag_descripcion"] = $categorias[$_REQUEST["categoria"]]["content"]." - ".$configuracionRecord["metatag_descripcion"];
}
*/
if (@$_REQUEST["palabra"]) {
    $configuracionRecord["titulo_de_pagina"] = addslashes($_REQUEST["palabra"])." - ".$configuracionRecord["titulo_de_pagina"];
}
if (@$_REQUEST["num"]){
    $producto = dame_registros("productos","num=".intval($num),"",1);$producto=@$producto[0];
    $configuracionRecord["titulo_de_pagina"] = $producto["name"]." - ".$configuracionRecord["titulo_de_pagina"];
    $configuracionRecord["metatag_descripcion"] = strip_tags($producto["name"])." - ".$configuracionRecord["metatag_descripcion"];	

    if (@$producto["fotos"])
        $otros_metas = '
			<meta property="og:image" content="'.parsea_imagen($producto["fotos"][0]["urlPath"],true).'" />

			<meta name="twitter:card" content="summary">
			<meta name="og:url" content="http://'.$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"].'" />
			<meta name="og:title" content="'.$producto["name"].'" />
			<meta name="og:description" content="'.strip_tags($producto["name"]).'" />
		';
}




if (!@$_REQUEST["num"]){


    $categoria_actual = 0;
    $idioma_actual = @$_REQUEST["idioma"];

    /********************* AJAX *********************/

    if (@$_REQUEST['dame_productos']){

        $where = " productos.num!=0 ";
        if (@$_REQUEST["palabra"]) {
            $where.=" AND title LIKE '%".mysql_real_escape_string(addslashes($_REQUEST["palabra"]))."%' ";
        }

        if (@$_REQUEST["tag"]) {
            $where.=" AND tags LIKE '%\t".mysql_real_escape_string(addslashes($_REQUEST["tag"]))."\t%' ";
        }

        if (@$_REQUEST["categoria"]) {
            $where.=" AND categoria = '".mysql_real_escape_string(addslashes($_REQUEST["categoria"]))."' ";
        }

        if (@$_REQUEST["estado"]) {
            $where.=" AND estado = '".mysql_real_escape_string(addslashes($_REQUEST["estado"]))."' ";
        }


        list($productos, $productosMetaData) = getRecords(array(
            'tableName'   => "productos",
            'where'       => $where,
            'orderBy'   	=> $order_by,
            'perPage'   	=> 6,
            'allowSearch' => 0,
            //'joinTable' => "valoraciones"
            //'leftJoin'  => array('valoraciones'=>'num'),
            //'debugSql'      => true, 
        ));

        if (@$productos){
            foreach ($productos as $producto):

?>
<div class="col-md-4 col-sm-6">
    <? echo modulo("producto",array("producto" => $producto,"categorias_id" => @$categorias_id)); ?>
</div>

<? endforeach;?>

<script>

    //    console.log('totalPages <?=$productosMetaData['totalPages']?>');
    //    console.log('Page <?=$productosMetaData['page']?>');
    //    console.log('-------');

    document.getElementById("paginas_totales").value = "<?=$productosMetaData['totalPages']?>";
    document.getElementById("pagina_actual").value = "<?=$productosMetaData['page']?>";
</script>

<?
        }else{
            echo modulo("no-se-encuentran-resultados");
        }
        die();
    }

    /********************* FIN AJAX *********************/

    $tags = dame_registros("tags");

    $config_apartados 	= 	array(
        'apartado'			=>	$apartado,
        'productosMetaData'	=>	$productosMetaData,
        'configuracionRecord'=>  $configuracionRecord,
        'idioma_actual' => $idioma_actual,
        'tags' =>  $tags,
        'categorias_id'     =>  $categorias_id
    );

    //VISIBLEZONE
    include("header.php");
    echo tpl('productos_lista',$config_apartados);	


}else{


    $producto = dame_registros("productos","num=".intval($num),"",1);$producto=@$producto[0];
    //require_once "modulos_php/favoritos/funciones.php";

    $config_apartados 	= 	array(
        'clase_mensaje' => $clase_mensaje,
        'mensaje'   => $mensaje,
        'valoracion_del_tipo' => $valoracion_del_tipo,
        'apartado'			=>	$apartado,
        'producto'			=>	$producto,
        'categorias'		=>	$categorias,
        'categorias_id'     =>  $categorias_id
    );

    //VISIBLEZONE
    include("header.php");
    echo tpl('productos_detalle',$config_apartados);
}

if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

include("footer.php");

if (!@$_REQUEST["num"]){
?>
<script>
    function dame_productos(paginacion = false){



        var datos = {
            dame_productos:1
        }

        if($('#tag').val() != 0){
            datos['tag'] = $('#tag').val();
        }

        if($('#categoria').val() != 0){
            datos['categoria'] = $('#categoria').val();
        }

        if($('#buscador').val() != '' && $('#buscador').val().length > 0 ){
            datos['palabra'] = $('#buscador').val();
        }

        if($('#estado').val() != 0){
            datos['estado'] = $('#estado').val();
        }


        if (paginacion){
            datos['page'] = pagina;
            pagina = pagina+1;
        }else{
            sobrescribir = true;
            pagina = 2;
        }

        //datos["categoria"] = categoria;
        $.ajax({
            type:"post",
            data:datos,
            url:"<?=$_SERVER['PHP_SELF'];?>",
            success:function(data){

                //                console.log('Siguiente page '+pagina);
                //                console.log('totalPages <?=$productosMetaData['totalPages']?>');
                //                console.log('Page <?=$productosMetaData['page']?>');
                //                console.log('pageResultsStart <?=$productosMetaData['pageResultsStart']?>');
                //                console.log('-------');



                if (data!=""){

                    $(".btn-cargar-mas").addClass("hidden");
                    if (pagina <= 2)
                        $("#productos").html(data);
                    else
                    {
                        if (data.search("No se encuentran resultados") == -1)
                            $("#productos").append(data);
                    }

                    //obtengo paginas del form 
                    var pag_totales = $( "#paginas_totales" ).val();
                    var pag_actual = $( "#pagina_actual" ).val();

                    //if ( (data.search("No se encuentran resultados") == -1 && data.length != 1 ) && <? if (@$_REQUEST["palabra"]){echo "false";}else{echo "true";} ?> && $("#selectmarca").serialize() == '' ){
                    if ( (data.search("No se encuentran resultados") == -1 && data.length != 1 )){

                        console.log(pag_actual+"/"+pag_totales);
                        var pagina_siguiente = parseInt(pag_actual)+1;

                        //PARA NO SACAR EL BOTON SI NO AHCE FALTA
                        if (pag_actual < pag_totales)
                            $("#productos").append("<div class='clearfix'></div><div id='mas' class='text-center'><a href='javascript:void(0);' onclick='dame_productos(\""+pagina_siguiente+"\")' class='btn btn-info btn-cargar-mas'><i class='fa fa-plus'></i>&nbsp;&nbsp;Cargar Más</a></div>");

                    }
                }

                var height = $("#productos").height() ;
                $("#listado").css({ 'height': height + "px" });

            }
        });
    }

    /*palabras desde index*/
    <?
                        if ( @$_REQUEST["palabra"]!="" && @$_REQUEST["index"]==1 ) {
    ?>
    $('#buscador').val('<?=mysql_real_escape_string(addslashes($_REQUEST["palabra"]))?>');
    <?
                        }
    ?>

    //primera vez
    dame_productos();

    /**EVENTOS NECESARIOS**/



    $('#estado').on('change', function() {
        dame_productos();
    })


    $('#buscador').bind("enterKey",function(e){
        dame_productos();
    });
    $('#buscador').keyup(function(e){
        if(e.keyCode == 13)
        {
            $(this).trigger("enterKey");
        }
    });

    $(document).on("keypress", 'form.busqueda_lista', function (e) {
        var code = e.keyCode || e.which;
        if (code == 13) {
            e.preventDefault();
            return false;
        }
    });


    //    $("#ex2").on("slide", function(slideEvt) {
    //        actualizarMensajeSlider(slideEvt.value[0],slideEvt.value[1]);
    //    });
    //
    //    $("#ex2").on("slideStop", function(slideEvt) {
    //        actualizarMensajeSlider(slideEvt.value[0],slideEvt.value[1]);
    //    });
    //
    //
    //
    //    function commaSeparateNumber(val){
    //        while (/(\d+)(\d{3})/.test(val.toString())){
    //            val = val.toString().replace(/(\d+)(\d{3})/, '$1'+'.'+'$2');
    //        }
    //        return val;
    //    }
    //
    //    function actualizarMensajeSlider(bajo, alto){
    //        $("#precio_bajo").text(commaSeparateNumber(bajo));
    //        $("#precio_alto").text(commaSeparateNumber(alto));
    //    }

</script>
<?}?>