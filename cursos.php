<?
require_once ("sesion.php");
require_once "funciones.php";

list($apartadosRecords, $apartadosMetaData) = getRecords(array(
    'tableName'   => 'apartados',
    'where'       => " enlace like '%curso%' ",
    'limit'       => '1',
    'allowSearch' => 0,
    //'debugSql'      => true, 
));
$apartado = @$apartadosRecords[0]; // get first record		

include "./modulos_php/compras/stripe-modular.php" ;

if (@$apartado["titulo_de_pagina"]!="") $configuracionRecord["titulo_de_pagina"] = t($apartado,"titulo_de_pagina");
if (@$apartado["metatag_descripcion"]!="") $configuracionRecord["metatag_descripcion"] = t($apartado,"metatag_descripcion");
if (@$apartado["metatag_palabras"]!="") $configuracionRecord["metatag_palabras"] = t($apartado,"metatag_palabras");

if (@$_REQUEST["num"]){
    $num = @$_REQUEST["num"];
    $producto = dame_registros("cursos","num=".intval($num),"",1);$producto=@$producto[0];

    $configuracionRecord["titulo_de_pagina"] = $producto["title"]." - ".$configuracionRecord["titulo_de_pagina"];
    $configuracionRecord["metatag_descripcion"] = strip_tags($producto["title"])." - ".$configuracionRecord["metatag_descripcion"];	

    if (@$producto["fotos"])
        $otros_metas = '
			<meta property="og:image" content="'.parsea_imagen($producto["foto"][0]["urlPath"],true).'" />

			<meta name="twitter:card" content="summary">
			<meta name="og:url" content="http://'.$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"].'" />
			<meta name="og:title" content="'.$producto["title"].'" />
			<meta name="og:description" content="'.strip_tags($producto["descripcion_corta"]).'" />
		';
}

if (!@$_REQUEST['num']){

    /********************* AJAX *********************/

    if (@$_REQUEST['dame_productos']){

        //BUSQUEDA A SQL

        $categoria_actual = 0;

        $where = " oculto=0 ";

        if (@$_REQUEST["palabra"] != ''){
            $where.=" and title like '%".strip_tags(addslashes($_REQUEST["palabra"]))."%' ";
        }

        if (@$_REQUEST["zonas"] != 0){
            $where.=" and zonas like '%".strip_tags(addslashes($_REQUEST["zonas"]))."%' ";
        }

        list($productos, $productosMetaData) = getRecords(array(
            'tableName'   => "cursos",
            'where'       => $where,
            'allowSearch' => 0,
            //'debugSql'      => true, 
        ));

        //FIN BUSQUEDA
        if (@$productos){
            foreach ($productos as $cont=>$producto):
?><div class="col-md-4"><?
            echo modulo("curso",array("producto" => $producto, "interior" => true, 'cont'=>$cont));
    ?></div>

<? endforeach;?>

<script>

    //console.log('totalPages <?=$productosMetaData['totalPages']?>');
    //console.log('Page <?=$productosMetaData['page']?>');
    //console.log('-------');

    //document.getElementById("paginas_totales").value = "<?=$productosMetaData['totalPages']?>";
    //document.getElementById("pagina_actual").value = "<?=$productosMetaData['page']?>";

    //COMPRUEBA FAVORITOS!!
    //comprueba_favoritos();
</script>


<?
        }else{
            echo modulo("no-se-encuentran-resultados");
        }
        die();
    }

    /********************* FIN AJAX *********************/


    include("header.php");

    if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

    $config_apartados 	= 	array(
        'portada'			=>	@$portada,
        'apartado'			=>	$apartado,
        'formacion'         =>  @$formacion
    );

    echo tpl('cursos_lista',$config_apartados);


}else{

    include("header.php");

    if (!@$apartado) {echo tpl("apartados",array("apartado" => array("name" => "Error","enlace" => ""), "nombre" => PAGINA_NO_ENCONTRADA,"contenido" => PAGINA_NO_ENCONTRADA_TEXTO));die();}

    $config_apartados 	= 	array(
        'apartado'			=>	$apartado,
        'producto'          => @$producto
    );

    echo tpl('curso_interior',$config_apartados);
}



include("footer.php");

if (!@$_REQUEST["num"]){
?>
<script>
    function dame_productos(paginacion = false){

        var datos = {
            dame_productos:1
        }


        /*VENTA O ALQUILER*/
        datos['palabra'] = $('#palabra').val();

        /*Zonas*/
        
        if($('#zonas').val() != ''){
            datos['zonas'] = $('#zonas').val();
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

                console.log(data);

                console.log('Siguiente page '+pagina);
                console.log('totalPages <?=$productosMetaData['totalPages']?>');
                console.log('Page <?=$productosMetaData['page']?>');
                console.log('pageResultsStart <?=$productosMetaData['pageResultsStart']?>');
                console.log('-------');

                if (data!=""){

                    $(".btn-cargar-mas").addClass("hidden");
                    if (pagina <= 2)
                        $("#lista_productos").html(data);
                    else
                    {
                        if (data.search("No se encuentran resultados") == -1)
                            $("#lista_productos").append(data);
                    }

                    //obtengo paginas del form 
                    var pag_totales = $( "#paginas_totales" ).val();
                    var pag_actual = $( "#pagina_actual" ).val();

                    if ( (data.search("No se encuentran resultados") == -1 && data.length != 1 )){

                        console.log(pag_actual+"/"+pag_totales);
                        var pagina_siguiente = parseInt(pag_actual)+1;

                        //PARA NO SACAR EL BOTON SI NO AHCE FALTA
                        if (pag_actual < pag_totales)
                            $("#lista_productos").append("<div class='clearfix'></div><div id='mas' class='text-center'><a href='javascript:void(0);' onclick='dame_productos(\""+pagina_siguiente+"\")' class='btn btn-info btn-cargar-mas'><i class='fa fa-plus'></i>&nbsp;&nbsp;Cargar Más</a></div>");

                    }
                }
            }
        });
    }


    <?
    if($_REQUEST['palabra']){
    ?>
    $('#palabra').val("<?=$_REQUEST['palabra']?>");
    <?
    }
    ?>


    //primera vez
    dame_productos();

    /**EVENTOS NECESARIOS**/

    $('#palabra').on('change', function() {
        dame_productos();
    })

    $('#palabra').bind("enterKey",function(e){
        dame_productos();
    });
    $('#palabra').keyup(function(e){
        if(e.keyCode == 13)
        {
            $(this).trigger("enterKey");
        }
    });

    $('#zonas').on('change', function() {
        dame_productos();
    })

    $("#buscador_formacion").submit(function(e){
        return false;
    });

</script>
<? } ?>
