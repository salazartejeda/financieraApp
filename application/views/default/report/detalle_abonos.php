<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>
<style type="text/css">
	.fa-2x {
		font-size: 0.90em;
	}

	.clase {
		white-space: nowrap;
		overflow-x: auto;
	}

	@media print {

		.content-wrapper {width:100%;}
	.content, .invoice .row .col-xs-12{padding:0;}
	.invoice{
		padding:0;
		/*border:1px solid #ccc;*/
		/*margin-left:-230px;*/
	}
	.invoice .row{
		margin-left:0;
		margin-right:0;
	}
	.content-wrapper{
		margin-left:0px;
	}
	
	/*.table-responsive ,.table{
		overflow-x: inherit;
	}*/
	.table{
		table-layout: fixed;
		font-size:10px;
	}
	.table th, td {
		white-space: normal;
		word-wrap: break-word;
	}


	}
</style>
<!-- DataTables -->
<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>

<?php

//$loan_type = 'dia';
$loan_date = 'dia';
if (isset($_POST['submit'])) {
	//$loan_type = $_POST['loan_type'];
	$loan_date = $_POST['loan_date'];
}

?>

<script>
	$(document).ready(function() {
		$('input[type="radio"][name="loan_date"]').change(function() {

			if ($(this).val() == 'specific') {
				$('.specific_date_container').show('slow');
				$('.one_date_container').hide('slow');
				$('.container_gestorFe').hide('slow');
			}
			/*else
			{
				/*$('#reservation').val('');
				$('.specific_date_container').hide('slow');
				$('.one_date_container').show('slow');
			}*/
			if ($(this).val() == 'gestorFe') {
				$('.container_gestorFe').show('slow');
				$('.specific_date_container').hide('slow');
				$('.one_date_container').hide('slow');
			}

			if ($(this).val() == 'dia') {
				$('.one_date_container').show('slow');
				$('.specific_date_container').hide('slow');
				$('.container_gestorFe').hide('slow');
			}

		});

		$('#fe_dia').datepicker({
			autoclose: true,
			format: '<?php echo $default_date_format; ?>',
			useCurrent: false
		});

		$('#abonos').DataTable({
			"paging": false,
			"lengthChange": false,
			"searching": false,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"scrollX": true,
		});

		
		$('#fi_nc').on( 'click', function() {

			var id = $(this).attr('id');	
			if( $(this).is(':checked') ){
				$('#fi_mora').prop("checked", false);
				$('#fi_mora').val("N")
				$(this).val("Y");

			} else {
				$(this).val("N");
			}

			/*if( $(this).is(':checked') ){
				$(this).val("Y");

			} else {
				$(this).val("N");
			}*/
		});

		$('#fi_mora').on( 'click', function() {

			var id = $(this).attr('id');
			if( $(this).is(':checked') ){
				$('#fi_nc').prop("checked", false);
				$('#fi_nc').val("N")
				$(this).val("Y");

			} else {
				$(this).val("N");
			}

			/*if( $(this).is(':checked') ){
				$(this).val("Y");

			} else {
				$(this).val("N");
			}*/
		});

	});
</script>

<div class="content-wrapper">

	<section class="content-header">
		<h1> Detalle de Abonos</h1>

	</section>
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		}
		?>
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-body">
						<?php
						$attributes = array('name' => 'add_form_post', 'class' => 'form');
						echo form_open_multipart('report/detalle_Abo_cte', $attributes); ?>
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="col-sm-4">
										<input type="radio" name="loan_date" <?php if ($loan_date == 'dia') echo 'checked="checked"'; ?> value="dia" id="dia"><label for="dia">&nbsp;&nbsp;Buscar por dia:</label>
										<div class="form-group one_date_container" style="<?php if ($loan_date != 'dia') echo 'display:none;'; ?> width:70%;">
											<input type="text" class="form-control" value="<?php if (isset($_POST['fe_dia'])) echo $_POST['fe_dia'];
																							else echo $myHelpers->global_lib->get_default_date('', time()); ?>" required="required" name="fe_dia" id="fe_dia" placeholder="Seleccionar dia">
											<br>

											<label for="usuario_list">Seleccionar Gestor</label>
											<select class="form-control" style="width: 100%;" name="usuario_list2" id="usuario_list2" data-id="usuario_list2" data-type="att">
												<option value="0"><?php echo mlx_get_lang('Todos los gestores'); ?></option>
												<?php
												if (isset($usuarios_lista) && $usuarios_lista->num_rows() > 0) {
													foreach ($usuarios_lista->result() as $row) {
														if ($id_ge2 == $row->user_id) {
															$m = "Selected";
														} else {
															$m = "";
														}
														$nom_asin = explode(" ", $row->nombres);
														$ape_asin = explode(" ", $row->apellidos);
														$nombres = $nom_asin[0] . ' ' . $ape_asin[0];
														echo "<option value='" . $row->user_id .  "' $m>$row->codigo $nombres </option>";
													}
												}
												?>

											</select>											

										</div>
									</div>
									<div class="col-sm-4">
										<input type="radio" name="loan_date" <?php if ($loan_date == 'gestorFe') echo 'checked="checked"'; ?> value="gestorFe" id="gestorFe"><label for="dia">&nbsp;&nbsp;Recuperacion total:</label>

										<div class="form-group container_gestorFe" style="<?php if ($loan_date != 'gestorFe') echo 'display:none;'; ?> width:70%;">

											<label for="usuario_list">Seleccionar usuario que aplica pago</label>
											<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
												<option value="0"><?php echo mlx_get_lang('Todos los gestores'); ?></option>
												<?php
												if (isset($usuarios_lista) && $usuarios_lista->num_rows() > 0) {
													foreach ($usuarios_lista->result() as $row) {
														if ($id_ge == $row->user_id) {
															$m = "Selected";
														} else {
															$m = "";
														}
														$nom_asin = explode(" ", $row->nombres);
														$ape_asin = explode(" ", $row->apellidos);
														$nombres = $nom_asin[0] . ' ' . $ape_asin[0];
														echo "<option value='" . $row->user_id .  "' $m>$row->codigo $nombres </option>";
													}
												}
												?>

											</select>
											<br>
											<label for="fechas">Fechas </label>

											<div class="input-group">

												<div class="input-group-addon">

													<i class="fa fa-calendar"></i>

												</div>

												<input type="text" class="form-control pull-right" id="reservation2" name="loan_datesG" value="<?php if (isset($_POST['loan_datesG'])) echo $_POST['loan_datesG'];
																																				else {
																																					echo $myHelpers->global_lib->get_default_date('', time()) . ' - ' . $myHelpers->global_lib->get_default_date('', time());
																																				} ?>">

											</div><!-- /.input group -->

										</div>
									</div>
									<div class="col-sm-4">
										<!--<input type="radio" name="loan_date" <?php if ($loan_date == 'all') echo 'checked="checked"'; ?> value="all" id="all_dates"><label for="all_dates">&nbsp;&nbsp;Mes Actual</label>-->
										<input type="radio" name="loan_date" <?php if ($loan_date == 'specific') echo 'checked="checked"'; ?> value="specific" id="specific_dates"><label for="specific_dates"> &nbsp;&nbsp;Rango de Fechas (Recuperacion Global)</label>

										<div class="form-group specific_date_container" style="<?php if ($loan_date != 'specific') echo 'display:none;'; ?> width:70%;">

											<div class="input-group">

												<div class="input-group-addon">

													<i class="fa fa-calendar"></i>

												</div>

												<input type="text" class="form-control pull-right" id="reservation" name="loan_dates" value="<?php if (isset($_POST['loan_dates'])) echo $_POST['loan_dates'];
																																				else {
																																					echo $myHelpers->global_lib->get_default_date('', time()) . ' - ' . $myHelpers->global_lib->get_default_date('', time());
																																				} ?>">

											</div><!-- /.input group -->

										</div>
									</div>

								</div>

							</div>


							<div class="col-md-12">
								<!--<input type="radio" name="loan_date" <?php if ($loan_date == 'all') echo 'checked="checked"'; ?> value="all" id="all_dates"><label for="all_dates">&nbsp;&nbsp;Mes Actual</label>-->

							</div>


							<div class="col-md-12">
								<div class="">
									<input type="submit" class="btn btn-primary" name="submit" value="Generar">								
									<?php if($this->session->userdata('repor_exp') == 'Y'){ ?> 
										<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
									<?php } ?>
									<?php if($this->session->userdata('repor_imprimir') == 'Y'){ ?>
										<a href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
									<?php } ?>
									</div>
									<div class="form-group">
										<div class="checkbox">
												<label class="bg-success">
												<input type="checkbox" id="fi_nc" name="fi_nc" <?php if(isset($ck_fi_nc) && $ck_fi_nc == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';?>>
											<strong>Obtener NC</strong>
												</label>
										</div>
										<!--<div class="checkbox">
											<label class="bg-success">
												<input type="checkbox" id="fi_mora" name="fi_mora" <?php //if(isset($ck_fi_mora) && $ck_fi_mora == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';?>>
											<strong>Obtener Mora</strong>
												</label>
										</div>-->


									</div>
								
								
							</div>
							
						</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Main content -->
	<section class="content">
		<div class="invoice" id="CampoPrint">

			<?php
			if ($loan_date == 'specific')
				$this->load->view("default/report/sumatoria_diaria");
			if ($loan_date == 'gestorFe')
				$this->load->view("default/report/sumatoria_detalle_diaGes");
			if ($loan_date == 'dia')
				$this->load->view("default/report/sumatoria_detalle_dia", $detail_payments_today);

			?>
		</div>

	</section><!-- /.content -->
</div><!-- /.content-wrapper -->


<script>
	function exportF(elem) {
		var hoy = new Date();
		var nombre = 'DetalleAbonos_';
		var extension = 'xls';
		var exportar = nombre;

		var table = document.getElementById("CampoPrint");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
		elem.setAttribute("href", url);
		elem.setAttribute("download", exportar); // Choose the file name
		return false;
	}
</script>