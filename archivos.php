<?
include("header.php");
if ($_SESSION["user"]!="ok") die("Error");	
?>

<div id="contenido_principal">
	<div class="container">
		<div class="row">
			<div class="col-md-12 apartados">
				
				<div class="galeria">
					<div class="titular">
		                <h3 class="sin_icono">Archivos para descargar</h3>
		            </div>
		            <div class="clearfix"></div>
					<div class="buscador">
						<form action="" method="post">
							<div class="col-md-2"></div>
							<div class="col-md-3">
								<select name="formato" id="formato" class="form-control">
									<option value="">Formato</option>
									<option value="xls" <?if (@$_REQUEST["formato"]=="xls") echo "SELECTED";?>>Excel</option>
									<option value="pdf" <?if (@$_REQUEST["formato"]=="pdf") echo "SELECTED";?>>PDF</option>
									<option value="zip" <?if (@$_REQUEST["formato"]=="zip") echo "SELECTED";?>>ZIP</option>
									<option value="doc" <?if (@$_REQUEST["formato"]=="doc") echo "SELECTED";?>>Documento Word</option>
									<option value="rar" <?if (@$_REQUEST["formato"]=="rar") echo "SELECTED";?>>RAR</option>
								</select>
							</div>
							<div class="col-md-1">
								<select name="dia" id="dia" class="form-control">
									<option value="">Día</option>
									<?for($i=1;$i<=31;$i++){?>
										<option value="<?=$i;?>" <?if (@$_REQUEST["dia"]==$i) echo "SELECTED";?>><?=$i;?></option>
									<?}?>
								</select>
							</div>
							<div class="col-md-1">
								<select name="mes" id="mes" class="form-control">
									<option value="">Mes</option>
									<?for($i=1;$i<=12;$i++){?>
										<option value="<?=$i;?>" <?if (@$_REQUEST["mes"]==$i) echo "SELECTED";?>><?=$i;?></option>
									<?}?>
								</select>
							</div>
							<div class="col-md-2">
								<select name="ano" id="ano" class="form-control">
									<option value="">Año</option>
									<?for($i=2014;$i<=intval(date("Y",time()));$i++){?>
										<option value="<?=$i;?>" <?if (@$_REQUEST["ano"]==$i) echo "SELECTED";?>><?=$i;?></option>
									<?}?>
								</select>
							</div>
							<div class="col-md-1">
								<input type="submit" class="btn btn-primary btn-block" value="Buscar" name="buscar">	
							</div>
							<div class="col-md-2"></div>
							<div class="clearfix"></div>
						</form>
					</div>
					<ul class="lista_archivos_interno">
						<?
							$cadena="";
							if ((@$_REQUEST["dia"]!="")&&(@$_REQUEST["mes"]!="")&&(@$_REQUEST["ano"]!="")){
								$cadena = " AND fecha = '".$_REQUEST["ano"]."-".$_REQUEST["mes"]."-".$_REQUEST["dia"]."'";
							}

							list($archivos, $mensajesMetaData) = getRecords(array(
							  'tableName'   => 'archivos',
							  'where'		=> "(usuarios=".$usuariosRecord["num"]." OR usuarios='')".$cadena,
							  'orderBy'		=> "createdDate DESC",
							  'perPage'		=> 3,
							  'allowSearch' => 0,
							));
							if (!$archivos) echo "<p>No se han encontrado resultados en los términos de búsqueda definidos</p>";
							?>
						
						<?foreach ($archivos as $galeria_de_archivos):?>
							<li >
								<h5>
									Fecha de publicación : <?=date("d-m-Y",strtotime($galeria_de_archivos["fecha"]));?> 
								</h5>
								<?foreach ($galeria_de_archivos["archivos"] as $upload):?>
									<div>
										<a href="<?=$upload["urlPath"];?>">
											
											<div class="content">
												<?
												$foto="";
												
												$extension_cadena = substr($upload["urlPath"],strlen($upload["urlPath"])-3,3);

												switch($extension_cadena){
													case "xls":$foto=RUTA_PLANTILLA."/images/xls.png";$formato="xls";break;
													case "pdf":$foto=RUTA_PLANTILLA."/images/pdf.png";$formato="pdf";break;
													case "rar":$foto=RUTA_PLANTILLA."/images/rar.png";$formato="rar";break;
													case "doc":$foto=RUTA_PLANTILLA."/images/doc.png";$formato="doc";break;
													case "zip":$foto=RUTA_PLANTILLA."/images/zip.png";$formato="zip";break;
													default:
														$foto="/images/defecto.png";
												}
												if ((@$_REQUEST["formato"]=="")||(@$_REQUEST["formato"]==$formato)){
													?>
													<div class="imagen" style="background-image: url(<?=$foto;?>);"></div>
													<div class="texto">
														<h6><?=$upload["info1"];?></h6>
														<p><?=$upload["info2"];?></p>
													</div>
													<?
												}
												?>
											</div>
											
										</a>
									</div>
								
								<?endforeach;?>
							</li>
						<?endforeach;?>
						
					</ul>

					<div style="margin-bottom:20px"><?dame_paginacion($mensajesMetaData);?></div>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
</div>
<?
include("footer.php");
?>
<script>
	$("ul.lista_archivos_interno li").each(function(){
		if (!$(this).find(".imagen").length) $(this).remove();
	});
</script>
