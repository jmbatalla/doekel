<?
list($otros_contenidosRecords, $otros_contenidosMetaData) = getRecords(array(
  'tableName'   => 'otros_contenidos',
  'allowSearch' => 0,
));	

$portada = dame_registros("portada","","num DESC",1);$portada=@$portada[0];
$apartados = dame_registros("apartados","visible_en_el_menu=1 and parentNum=0","siblingOrder DESC");

$config_footer 	= 	array(
		                'otros_contenidos'			=>	$otros_contenidosRecords,
                        'otros_apartados'           =>  $apartados,
		                'redes_sociales'			=>	@$configuracionRecord["redes_sociales"],
                        'portada'                   =>  $portada,
		                'configuracionRecord'		=>	@$configuracionRecord,
		                'index'						=>	@$index
					);

echo tpl('pie',$config_footer);
?>
<?if (@$apartado){?>
	<script>
        $(".sidebar-nav li:contains(<?=t($apartado,"name");?>)").addClass("active").parentsUntil( $( ".sidebar-nav" ), "li" ).addClass("active"); 
    </script>
<?}else{?>
    <script>
        $(".sidebar-nav li:first-child").addClass("active").parentsUntil( $( ".sidebar-nav" ), "li" ).addClass("active");
    </script>
<?}?>

