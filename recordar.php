<?
include("header.php");
  
?>

<div id="contenido_principal">
		<div class="container">
			<div class="row">

				<div class="col-md-12">

					        <?
					        if (isset($_POST["enviarcorreo"])){
							  list($apartadosRecords, $apartadosMetaData) = getRecords(array(
							    'tableName'   => 'usuarios',
							    'where'       => 'correo="'.$_POST["correo"].'"',
							    'allowSearch' => 0,
							    'limit'		  => 1,
							  ));		
							  $usuariosRecord=@$apartadosRecords[0];   
							if ($usuariosRecord){     
								$datos = "&nbsp;&nbsp;".CORREO.": ".$usuariosRecord["correo"]."<br>&nbsp;&nbsp;".CONTRASENA." : ".$usuariosRecord["clave"];
								$contenido = str_replace("{DATOS}",$datos,$configuracionRecord["correo_recordar_contrasena"]);	
					        	enviarcorreo($_POST["correo"],RECUPERAR_CONTRASENA,$contenido);
					        
					        ?>
						        <h3 class="titulo"><?=OLVIDADO_5;?></h3>
							    <p><?=OLVIDADO_6;?></p>
					        <?
					    	}else{
                                //CORREO MALO
					    		?>
					    		<h3  class="titulo"><?=OLVIDADO_3;?></h3>
					    		<p><?=OLVIDADO_4;?></p>
					    		<?

					    	}
					    	}else{?>
					        	<h3 class="titulo"><?=OLVIDADO_1;?></h3>
						        <p><?=OLVIDADO_2;?></p>
						        <br>
						        <form action='recordar.php' method="POST" class="recordar">
						        	<div class="row">
						        		<div class="col-md-4"><input type='correo' name='correo' placeholder='<?=DIRECCION_DE_EMAIL;?>' class="form-control"></div>
							        	<div class="col-md-3"><input type="submit" name='enviarcorreo' value='<?=OBTENER_MI_CONTRASENA;?>' class="btn btn-default submit" /></div>
							        </div>
						        </form>
					        <?
					        }
					        ?>

				</div>
				<div class="clearfix"></div>
			</div>
		</div>
</div>
<?
include("footer.php");
?>