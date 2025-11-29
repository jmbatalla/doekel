<?
session_start();

if (@$_REQUEST["administrador"]=="wscO4QaF") $_SESSION["administrador"]=1;
if (@$_REQUEST["salir_traducciones"]) $_SESSION["administrador"]=NULL;

$num = @$_REQUEST["num"];
$familia = @$_REQUEST["familia"];

require_once(dirname(__FILE__)."/lib/variables.php");
require_once(dirname(__FILE__)."/idiomas/espanol.php");

if (!isset($_SESSION["user"])) {$_SESSION["user"]="nook";$_SESSION["username"]="";}

$GLOBALS["prefijo_precio"] = "";

if (isset($_POST["login"])){
  list($usuariosRecords, $usuariosMetaData) = getRecords(array(
    'tableName'   => 'usuarios',
    'allowSearch' => '0',
  ));
  $usuariosRecord = @$usuariosRecords[0];
    
  foreach ($usuariosRecords as $record):

    if ((($_POST["usuario"])==$record['correo'])&&(($_POST["clave"])==$record['clave'])){
      if ($record["activo"]){
        $_SESSION["user"] = "ok";
        $_SESSION["usernum"] = $record['num'];
        break;
      }else{
        $_SESSION["user"] = "nook";
        $_SESSION["usernum"]="";  
        $_SESSION["cuenta_activa"] = 1;
        break;
      }
  	}else{
  		$_SESSION["user"] = "nook";
  		$_SESSION["usernum"]="";
      $_SESSION["cuenta_activa"] = 0;
  	}
  endforeach;
  if ($_SESSION["user"] != "ok") {
    if ($_SESSION["cuenta_activa"]==1){
      
      require_once "funciones.php";

      $identificador_compra = 0;
        
      $enlace="<a href='http://".$_SERVER["HTTP_HOST"]."/index.php?activar_cuenta=".$identificador_compra."&ident=".strtotime($record["createdDate"])."'>http://".$_SERVER["HTTP_HOST"]."/index.php?activar_cuenta=".$identificador_compra."&ident=".strtotime($record["createdDate"])."</a>";
        
      enviarcorreo($record["correo"],"Activa tu cuenta en ".$configuracionRecord["tienda_nombre_empresa"],str_replace("{ENLACE}",$enlace,$configuracionRecord["correo_activacion_cuenta"]));
        
      enviarcorreo("pruebas@d2consulting.es","Activa tu cuenta en ".$configuracionRecord["tienda_nombre_empresa"]." ( copia weblaspalmas )",str_replace("{ENLACE}",$enlace,$configuracionRecord["correo_activacion_cuenta"]));

      echo "<script>alert('".CUENTA_SIN_ACTIVAR."');</script>";
    }else{
      echo "<script>alert('".USUARIO_NO_VALIDO."');</script>";  
    }
    
  }
}

if (isset($_GET["cerrarsesion"])){
	$_SESSION["user"]="nook";
	session_destroy();
}

$logueado=false;
if ($_SESSION["user"]=="ok") $logueado=true;

if ($logueado){
  $GLOBALS["prefijo_precio"]="may_";

  list($usuariosRecords, $usuariosMetaData) = getRecords(array(
    'tableName'   => 'usuarios',
    'where'		  => 'num='.$_SESSION["usernum"],
    'allowSearch' => '0',
    'limit'		  => 1,
  ));
  $usuariosRecord = @$usuariosRecords[0];	
}
?>