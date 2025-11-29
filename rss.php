<?
require_once "cmsAdmin/lib/viewer_functions.php";
include("funciones.php");

header('Content-Type: text/xml'); 
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '
<rss version="2.0">
	<channel>
    <title>Experto en Asesoría Fiscal</title>
    <link>http://asesoriafiscal.ulpgc.es/</link>
    <language>es-CL</language>
    <description>Experto en Asesoría Fiscal</description>
    <generator>Experto en Asesoría Fiscal</generator>';

list($configuracionRecords, $configuracionMetaData) = getRecords(array(
  'tableName'   => 'noticias',
  'allowSearch'	=> 0,
  'orderBy'		=> 'createdDate DESC',
  'limit'		=> 50,

));

foreach ($configuracionRecords as $record):
if ($record["foto"]) $foto=str_replace("plupload/multiupload/../../","",$record["foto"][0]["urlPath"]); else $foto="/images/sinimagen.png";
echo '
    <item>
		<title>'.$record["title"].'</title>
		<link>http://asesoriafiscal.ulpgc.es/noticias/'.$record["num"].'-'.parsea_enlace($record["title"]).'.html</link>
		<pubDate>'.$record["createdDate"].'</pubDate>
		<category>Noticias</category>';
		if ($record["foto"]){ echo '<image><link>http://asesoriafiscal.ulpgc.es/noticias/'.$record["num"].'-'.parsea_enlace($record["title"]).'.html</link><title>Asesoriafiscal.ulpgc.es</title><url>http://asesoriafiscal.ulpgc.es'.$foto.'</url></image>';}
echo '
		<description><![CDATA[<img src="http://asesoriafiscal.ulpgc.es'.$foto.'" align="center" width=200/><br><br>'.$record["subtitulo"].$record["content"].']]></description>
	</item>';
endforeach;

echo '</channel>
</rss>';
?>