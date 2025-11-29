<?
$index=true;
$color_base = "body-dark-primary";



include("header.php");


list($portadaRecords, $portadaMetaData) = getRecords(array(
    'tableName'   => 'portada',
    'allowSearch' => 0,
    'limit'       => '1',
));

$portada = @$portadaRecords[0]; // get first record

$config_portada 	= 	array(
    'portada'			    =>	    $portada,
    'productos'     =>  $productos_destacados,
);


echo tpl('portada',$config_portada);

include("footer.php");


?>