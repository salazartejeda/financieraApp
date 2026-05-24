<script>
	function progress(e) {
		if (e.lengthComputable) {
			$('#' + id + '_progress').show();
			$('progress').attr({
				value: e.loaded,
				max: e.total
			});
		}
	}
</script>
<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<?php
if (isset($query) && $query->num_rows() > 0) {
	$row = $query->row();

	$idcliente = $row->customer_id;
	$nom_fiador = $row->nombre_fiador;
	$ced_fiador = $row->cedula_fiador;
  	$cel_fiador = $row->cel_fiador;
  	$ocup_fiador = $row->ocup_fiador;
  	$dir_fiador = $row->dir_fiador;
	$bien_art = $row->bien_articulo;
	$anio = $row->anio;
	$marca = $row->marca;
	$modelo = $row->modelo;
	$serie = $row->serie;
	$color = $row->color;
	$dir_negocio = $row->dir_negocio;
	$dir_domicilio = $row->dir_domicilio;
	$valor = $row->valor;

} else {
	$idcliente = "";
	$nom_fiador = "";
	$ced_fiador = "";
  	$celfiador = "";
  	$ocup_fiador = "";
  	$dir_fiador = "";
	$bien_art = "";
	$anio = "";
	$marca = "";
	$modelo = "";
	$serie = "";
	$color = "";
	$dir_negocio = "";
	$dir_domicilio = "";
	$valor = "";
}
//Datos del Deudor
$rescliente = $this->Common_model->commonQuery("SELECT * FROM customers WHERE customer_ID = $idcliente");
if (isset($rescliente) && $rescliente->num_rows() > 0) {
	$rowcliente = $rescliente->row();
	$nom_deudor = $rowcliente->customer_name;
	$ced_deudor = $rowcliente->num_identificacion;
}

//Fin Datos del Deudor

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Editar Garantía</h1>
	</section>

	<!-- Main content -->
	<section class="content">

		<!-- form start -->
		<!--<form role="form">-->
		<?php
		$attributes = array('name' => 'edit_form_post', 'class' => 'form', 'id' => 'garantia_form');
		echo form_open_multipart('ploan/edit_garantia', $attributes); ?>


		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Detalles de Garantía</h3>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Nombre del Deudor &nbsp;:&nbsp;</label><span><?php echo $nom_deudor ?></span><br>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Cedula del Deudor &nbsp;:&nbsp;</label><span><?php echo $ced_deudor ?></span><br>
								</div>
							</div>
						</div>
						<hr style="margin-top:10px; margin-bottom:10px;">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label>Nombre del Fiador &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="nom_fiador" id="nom_fiador" placeholder="Escribir Nombre de Fiador" value="<?php echo $nom_fiador ?>">
									<input hidden name="idcliente" id="idcliente" value="<?php echo $idcliente ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Cedula del Fiador &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="ced_fiador" id="ced_fiador" placeholder="Ej. 0810101890001E" value="<?php echo $ced_fiador ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Celular del Fiador &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="cel_fiador" id="cel_fiador" placeholder="Celular de Fiador" value="<?php echo $cel_fiador ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Ocupación del Fiador &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="ocup_fiador" id="ocup_fiador" placeholder="Escribir Ocupación de Fiador" value="<?php echo $ocup_fiador ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Dirección del Fiador &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="dir_fiador" id="dirfiador" placeholder="Dirección de Fiador" value="<?php echo $dir_fiador ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Bienes y Articulos &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="bien_art" id="bien_art" placeholder="Describir Bien y Art" value="<?php echo $bien_art ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Año &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="anio" id="anio" placeholder="Ej. 2021" value="<?php echo $anio ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Marca &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="marca" id="marca" placeholder="Escribir Marca" value="<?php echo $marca ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Modelo &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="modelo" id="modelo" placeholder="Escribir el Modelo" value="<?php echo $modelo ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Serie &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="serie" id="serie" placeholder="Escribir Serie" value="<?php echo $serie ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Color &nbsp;:&nbsp;</label>
									<input type="text" class="form-control input-sm" name="color" id="color" placeholder="Escribir el Color" value="<?php echo $color ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Dirección Negocio &nbsp;:&nbsp;</label>
									<textarea class="form-control" rows="2" id="dir_negocio" name="dir_negocio" value="" placeholder="Agregar Dirección del Negocio"><?php echo $dir_negocio ?></textarea>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Dirección Domicilio &nbsp;:&nbsp;</label>
									<textarea class="form-control" rows="2" id="dir_domicilio" name="dir_domicilio" value="" placeholder="Agregar Dirección del Domicilio"><?php echo $dir_domicilio ?></textarea>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Valor &nbsp;:&nbsp;</label>
									<input type="number" class="form-control input-sm" name="valor" id="valor" value="<?php echo $valor ?>">
								</div>
							</div>
						</div>

						<div class="box-footer">
							<input hidden name="fun" id="fun" value="<?php echo $funcion; ?>">
							<input hidden name="garantia_id" id="garantia_id" value="<?php if (isset($row->id) && !empty($row->id)) echo $row->id; ?>">
							<input hidden name="C_id" id="C_id" value="<?php if (isset($row->customer_id) && !empty($row->customer_id)) echo $row->customer_id; ?>">
							<button type="submit" name="submit" class="btn btn-primary pull-left">Guardar</button>
						</div>


					</div><!-- /.box-body -->



				</div><!-- /.box -->

			</div><!-- end col-md-8-->


		</div><!-- end row-->

		</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->