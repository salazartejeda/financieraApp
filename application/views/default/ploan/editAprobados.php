<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>
<!-- DataTables -->

<!--Pendiente Calculos al editar campos y guardar -->
<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {

		$('.alert').delay(5000).fadeOut('slow');

		$('.agregar_nueva_garantia_model').click(function() {
			$('.full_sreeen_overlay').show();
			var customer_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id'); ?>";
			var id_ver = "<?php echo $id_ver ?>";
			var func = "edit";
			if (user_id && user_id == 0) {
				window.location.href = '<?php echo site_url(); ?>logins';
			}

			url = '<?php echo site_url(); ?>ajax/agregar_nueva_garantia_callback_func';

			$.ajax({
				url: url,
				type: 'POST',
				success: function(res) {
					//$('.content-wrapper').append(res);

					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'customer_id': customer_id,
					'u_id': user_id,
					'id_ver': id_ver,
					'func' : func
				},
				cache: false

			});
			return false;
		});

	});
</script>
<style type="text/css">
	.fa-2x {
		font-size: 1.2em;
	}

	.w62 {
		width: 62px;
	}

	.pad-right-5 {
		padding-right: 5px !important;
	}
</style>

<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>

<?php

$default_date_format = $myHelpers->global_lib->get_default_date_format();
if (isset($customer_detail)) {
	$customer_id = $idc = $customer_detail->customer_ID;
	$account_no = $customer_detail->customer_acc_no;
	$name = $customer_detail->customer_name;
	$address = $customer_detail->customer_address;
	$mobile_no = $customer_detail->customer_mobile;
	$cedula_d = $customer_detail->num_identificacion;
} else {
	$customer_id = "";
	$account_no = "";
	$name = "";
	$address = "";
	$mobile_no = "";
	$cedula_d = "";
	$idc = "0";
}
 
$l_id = $myHelpers->DecryptClientId($loan_id);
$query = $this->Common_model->commonQuery("select * from loans where loan_id = $l_id");
if(isset($query) && $query->num_rows() > 0) {
	$row = $query->row();

	$fecha_pre = $row->fe_aprobacion;
	$fe_primer_C = $row->fecha_primer_cuota; //Fecha de primer cuota
	$monto_solicitad = $row->principal_amount;
	$tasa_int = $row->interest_rate;
	$plazo = $row->time_periods;
	$frecuencia = $row->frecuencia;
	$seguro = $row->file_charge;
	$mv = $row->mvalor;
	$mora = $row->penalty;
	$garantia =  $row->tipo_garantia;
	$recibir_sms = $row->asms;
	$cobranza = $row->cobranza;
	$acept_condiciones = $row->accredit;
	$observaion = $row->observaciones;
	
}

?>
<div class="content-wrapper">
	<section class="content-header">
		<h1> Editar Condiciones de Crédito </h1>
	</section>

	<section class="content">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		}
		?>
		<?php
		$attributes = array('name' => 'add_form_post', 'class' => 'form');
		echo form_open_multipart('ploan/editAprobados', $attributes); ?>

		<input type="hidden" name="user_id" class="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">
		<input type="hidden" name="l_id" id="l_id" value="<?php echo $l_id; ?>">

		<?php if ($id_ver == 'ver') $mostrar = 'hidden'; else $mostrar = ''; ?>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"> <?php echo mlx_get_lang("Datos Generales del Cliente"); ?></h3>

					</div><!-- /.box-header -->

					<div class="box-body">
						<div class="form-group col-md-3">
							<label for=""><?php echo mlx_get_lang("Nombre del Cliente"); ?></label>
							<input type="text" class="form-control input-sm" value="<?php echo $name; ?>" disabled="disabled">
						</div>
						<div class="form-group col-md-3">
							<label for=""><?php echo mlx_get_lang("No. Préstamo."); ?></label>
							<input type="text" class="form-control input-sm" value="<?php echo $account_no; ?>" disabled="disabled">
						</div>
						<div class="form-group col-md-3">
							<label for=""><?php echo mlx_get_lang("Télefono."); ?></label>
							<input type="text" class="form-control input-sm" value="<?php echo $mobile_no; ?>" disabled="disabled">
						</div>
						<div class="form-group col-md-3">
							<label for=""><?php echo mlx_get_lang("Dirección"); ?></label>
							<textarea style="width:100%;" disabled="disabled"><?php echo $address; ?></textarea>
						</div>
					</div>
				</div><!-- /.box -->

				<div style="display: none;" class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"> <?php echo mlx_get_lang("Cheque Information"); ?></h3>

					</div><!-- /.box-header -->

					<div class="box-body">
						<div class="form-group">
							<label for=""><?php echo mlx_get_lang("Company Cheque No."); ?></label>
							<input type="text" class="form-control input-sm" name="comp_cheque_no" placeholder="Enter Company Cheque No.">


						</div>

						<div class="form-group">
							<label for=""><?php echo mlx_get_lang("Company Bank Name"); ?></label>
							<input type="text" class="form-control input-sm" name="comp_bank_name" placeholder="Enter Company Bank Name">
						</div>

						<div class="form-group">
							<label for=""><?php echo mlx_get_lang("Party Bank Name"); ?></label>
							<input type="text" class="form-control input-sm" name="party_bank_name" placeholder="Enter Party Bank Name">
						</div>


					</div>


				</div><!-- /.box -->


			</div><!-- end col-md-4-->
			<div class="col-md-12" <?php echo $mostrar ?>>

				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos del Crédito Solicitado</h3>

					</div>
					<div class="box-body">

						<div class="row">

							<div class="col-md-3">
								<div class="form-group">
									<label for="loanDate"><?php echo mlx_get_lang("Loan Date"); ?></label>
									<div class="input-group">
										<div class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</div>
										<input type="text" class="form-control input-sm" value="<?php echo $myHelpers->global_lib->get_default_date('',$fecha_pre); ?>" required="required" id="loanDate" name="loanDate">

									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="fecha_primer_cuota">Primer Cuota Acordada</label>
									<div class="input-group">
										<div class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</div>
										<input type="text" class="form-control input-sm" value="<?php echo $myHelpers->global_lib->get_default_date('',$fe_primer_C); ?>" required="required" id="fecha_primer_cuota" name="fecha_primer_cuota">

									</div>
								</div>
								<input type="hidden" name="customer_ID" id="customer_ID" class="form-control input-sm" value="<?php echo $customer_id; ?>" readonly="readonly">
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="principalAmt">Monto Solicitado</label>
									<input type="number" class="form-control input-sm" value="<?php echo $monto_solicitad; ?>" required="required" id="principalAmt" name="principalAmt" placeholder="Monto Solicitado">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="interestRate">Tasa (% Mensual)</label>
									<input type="number" class="form-control input-sm" value="<?php echo $tasa_int; ?>" required="required" id="interestRate" step="any" name="interestRate" placeholder="Tasa, % Mensual">
								</div>
							</div>
							

							
						</div>
						<div class="row">
						<div class="col-md-3">
								<div class="form-group">
									<label for="timePeriods"><?php echo mlx_get_lang("Time Period (i.e. in months)"); ?></label>
									<input class="form-control input-sm" required="required" value="<?php echo $plazo; ?>" id="timePeriods" name="timePeriods" placeholder="Plazo. Eje: 3 o mas">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="frecuencia_list">Frecuencia </label>
									<select class="form-control " style="width: 100%;" name="frecuencia_list" id="frecuencia_list" data-id="frecuencia_list" data-type="att" required="required">
									<option value="1">Diario</option>
									<option value="7" <?php if($frecuencia == 7) echo "selected"; ?>>Semanal</option>
									<option value="15" <?php if($frecuencia == 15) echo "selected"; ?>>Quincenal</option>
									<option value="30" <?php if($frecuencia == 30) echo "selected"; ?>>Mensual</option>
									<!--	<option value="365">Anual</option>-->
									</select>

								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="cobranza">Modalidad de Cobranza </label>
									<select class="form-control " style="width: 100%;" name="cobranza" id="cobranza" data-id="cobranza" data-type="att" required="required">									
										<option value="Semanal" <?php if($cobranza == "Semanal") echo "selected"; ?>>Cada semana</option>
										<option value="Quincenal" <?php if($cobranza == "Quincenal") echo "selected"; ?>>Cada quincena</option>
										<option value="Mensual" <?php if($cobranza == "Mensual") echo "selected"; ?>>Cada mes</option>
										<option value="Lunes a Viernes" <?php if($cobranza == "Lunes a Viernes") echo "selected"; ?>>Lunes a Viernes</option>
										<option value="Lunes a Sabados" <?php if($cobranza == "Lunes a Sabados") echo "selected"; ?>>Lunes a Sabados</option>
										<option value="Lunes a Domingo" <?php if($cobranza == "Lunes a Domingo") echo "selected"; ?>>Lunes a Domingo</option>										
									</select>
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="fileCharge"><?php echo mlx_get_lang("Seguro %"); ?> </label>
									<input type="number" value="<?php echo $seguro; ?>" class="form-control input-sm" required="required" id="fileCharge" name="fileCharge" placeholder="Enter File Charge">
								</div>
							</div>							
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="fileCharge"><?php echo mlx_get_lang("M.V (Ej. 99.99)"); ?> </label>
									<input type="number" value="<?php echo $mv; ?>" class="form-control input-sm" required="required" id="mvalor" name="mvalor">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="penalty"><?php echo mlx_get_lang("Penalty(%)"); ?></label>
									<input type="number" value="<?php echo $mora; ?>" class="form-control input-sm" required="required" id="penalty" name="penalty" placeholder="Enter Penalty">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="garantia_list">Garantia Ofrecida </label>
									<select class="form-control " style="width: 100%;" name="garantia_list" id="garantia_list" data-id="garantia_list" data-type="att" required="required">
									<option value="Fianza" <?php if($garantia == "Fianza") echo "selected"; ?>>Fianza</option>
										<option value="Moviliaria" <?php if($garantia == "Moviliaria") echo "selected"; ?>>Mobiliaria</option>
										<option value="Hipotecaria" <?php if($garantia == "Hipotecaria") echo "selected"; ?>>Hipotecaria</option>
										<option value="Prenda" <?php if($garantia == "Prenda") echo "selected"; ?>>Prenda</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="asms_list">Acepta Recibir SMS </label>
									<select class="form-control " style="width: 100%;" name="asms_list" id="asms_list" data-id="asms_list" data-type="att" required="required">
										<option value="Si" <?php if($recibir_sms == "Si") echo "selected"; ?>>Si</option>
										<option value="No" <?php if($recibir_sms == "No") echo "selected"; ?>>No</option>
									</select>
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="accredit_list">Acep. Cond. de Créd. Dif. a Solicitada </label>
									<select class="form-control " style="width: 100%;" name="accredit_list" id="accredit_list" data-id="accredit_list" data-type="att" required="required">
									<option value="Si" <?php if($acept_condiciones == "Si") echo "selected"; ?>>Si</option>
									<option value="No" <?php if($acept_condiciones == "No") echo "selected"; ?>>No</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="observaciones"><?php echo mlx_get_lang("Observaciones"); ?></label>
									<input type="text" class="form-control input-sm" value="<?php echo $observaion; ?>" required="required" id="observaciones" name="observaciones">
								</div>
							</div>

							<div class="col-md-2" hidden>
								<div class="form-group">
									<label for="timePeriods"><?php echo mlx_get_lang("EMI Type"); ?></label><br />
									<input type="radio" class="minimal" id="emi_type_flat" name="emi_type" value="flat_emi" checked="checked">
									<label for="emi_type_flat"><?php echo mlx_get_lang("Flat EMI"); ?> </label><br />
									<!--<input type="radio" class="minimal" id="emi_type_reducing" name="emi_type" value="reducing_emi">
									<label for="emi_type_reducing"><?php echo mlx_get_lang("Reducing Balance EMI"); ?></label>-->
								</div>
							</div>

							<div class="col-md-2" hidden>
								<div class="form-group">
									<label for=""><?php echo mlx_get_lang("Payment Mode"); ?></label> <br />
									<!--<input type="radio" class="minimal" id="cheque" name="payment_mode" value="cheque">
									<label for="cheque"><?php echo mlx_get_lang("Cheque"); ?></label><br />-->
									<input type="radio" class="minimal" id="cash" name="payment_mode" value="cash" checked="checked">
									<label for="cash"><?php echo mlx_get_lang("Cash"); ?> </label>

								</div>
							</div>
						</div>

						<hr style="margin-top:10px; margin-bottom:10px;">

						<div class="row flat-emi-block" >
							<div class="col-md-3">
								<div class="form-group">
									<label for="netAmt"><?php echo mlx_get_lang("Net Amount"); ?></label> <small><?php echo mlx_get_lang("(Principal - File Charge)"); ?></small>
									<input type="text" class="form-control input-sm" value="<?php echo $row->net_amount; ?>" required="required" id="netAmt" name="netAmt" readonly="readonly">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="interestAmtperMonth"><?php echo mlx_get_lang("Interes por Mes"); ?></label>
									<input type="text" class="form-control input-sm" value="<?php echo $row->interest_per_month; ?>" required="required" id="interestAmtperMonth" name="interestAmtPerMonth" readonly="readonly">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="emiAmt"><?php echo mlx_get_lang("Cuota Mensual"); ?></label>
									<input type="text" class="form-control input-sm" value="<?php echo $row->emi_amount; ?>" required="required" id="emiAmt" name="emiAmt" readonly="readonly">
								</div>
							</div>

							<div hidden class="col-md-3">
								<div class="form-group">
									<label for="interestAmtperYear"><?php echo mlx_get_lang("Interest Amount per Year"); ?></label>
									<input type="text" class="form-control input-sm" value="<?php echo $row->interest_per_year; ?>" required="required" id="interestAmtperYear" name="interestAmtPeryear" readonly="readonly">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="xasig">Cuota del Préstamo</label><input type="text" value="Cuota Semanal" id="xasig" readonly="readonly" hidden>
									<input type="text" class="form-control input-sm" value="<?php echo $row->casignada; ?>"  required="required" id="casignada" name="casignada">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="interestAmt"><?php echo mlx_get_lang("Total Intereses a Pagar"); ?></label>
									<input type="text" class="form-control input-sm" value="<?php echo ($row->interest_per_month * $plazo); ?>" required="required" id="interestAmt" name="interestAmt" readonly="readonly">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="totalAmt"><?php echo mlx_get_lang("Total Amount"); ?></label> <small><?php echo mlx_get_lang("(Principal + Interest)"); ?></small>
									<input type="text" class="form-control input-sm" value="<?php echo $row->total_monto_pagar; ?>" required="required" id="totalAmt" name="totalAmt" readonly="readonly">
								</div>
							</div>
							
						</div>

					</div>
					<div class="box-footer">
						<button name="submit" type="submit" class="btn btn-primary pull-left"><?php echo mlx_get_lang("Actualizar"); ?></button>
					</div>
				</div>
				<div class="box box-primary emi-detail-box" style="display:none;">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang("EMI Details"); ?></h3>

					</div>

					<div class="box-body">
						<div class="table-responsive">
							<table class="table table-bordered table-striped emi-detail-table">
								<thead>
									<tr>
										<th>#</th>
										<th><?php echo mlx_get_lang("Date"); ?></th>
										<th><?php echo mlx_get_lang("Begin Month Oustanding"); ?></th>
										<th><?php echo mlx_get_lang("EMI"); ?></th>
										<th><?php echo mlx_get_lang("Interest Payment"); ?></th>
										<th><?php echo mlx_get_lang("Principal Repayment"); ?></th>
										<th><?php echo mlx_get_lang("Pre-Payment"); ?></th>
										<th><?php echo mlx_get_lang("End Month Outstanding"); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="8" align="center"><?php echo mlx_get_lang("No Data Available"); ?></td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<th>#</th>
										<th><?php echo mlx_get_lang("Date"); ?></th>
										<th><?php echo mlx_get_lang("Begin Month Oustanding"); ?></th>
										<th><?php echo mlx_get_lang("EMI"); ?></th>
										<th><?php echo mlx_get_lang("Interest Payment"); ?></th>
										<th><?php echo mlx_get_lang("Principal Repayment"); ?></th>
										<th><?php echo mlx_get_lang("Pre-Payment"); ?></th>
										<th><?php echo mlx_get_lang("End Month Outstanding"); ?></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div><!-- end row-->

		<div class="row">
			<div class="col-md-12">

				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Registro de Bienes en Garantias Mobiliaria</h3>
					</div>

					<div class="box box-primary content">
						<div class="box-body">
							<div class="row">
								<div class="col-md-12 text-center">
									<h5><strong>DESCRIPCION Y DETALLE DE GARANTIAS MOBILIARIAS OFRECIDAS POR EL CLIENTE SOLICITANTE</strong></h5>
								</div>
								<?php $query = $this->Common_model->commonQuery("SELECT * FROM garantias WHERE customer_id = $idc order by id desc");	?>
								<div class="row">
									<div class="col-md-12">

										<a class="agregar_nueva_garantia_model btn bg-olive btn-sm" data-toggle="tooltip" data-id="<?php echo $customer_id; ?>" href="#" title="Agregar Garantia"><span>Clic Aquí para Agregar Nuevo </span><i class="fa fa-plus fa-2x"></i></a>
										<table id="example2" class="table table-bordered table-hover">
											<thead>
												<tr>
													<th>No.</th>
													<th>Propietario</th>
													<th>Fiador</th>
													<th>Bienes y Art</th>
													<th>Año</th>
													<th>Marca</th>
													<th>Modelo</th>
													<th>Serie</th>
													<th>Color</th>
													<th>Dir. Negocio</th>
													<th>Dir. Domicilio</th>
													<th>Valor</th>
													<th>Observación</th>
													<th><?php echo mlx_get_lang('Action'); ?></th>
												</tr>
											</thead>
											<tbody>

												<?php if ($query->num_rows() > 0) {
													$n = 0;
													foreach ($query->result() as $row) {
														$n++;
												?>
														<tr>
															<td><?php echo  $n; ?></td>
															<td><?php echo  $row->propietario; ?></td>
															<td><?php echo  $row->nombre_fiador; ?></td>
															<td><?php echo  $row->bien_articulo; ?></td>
															<td><?php echo  $row->anio; ?></td>
															<td><?php echo  $row->marca; ?></td>
															<td><?php echo  $row->modelo; ?></td>
															<td><?php echo  $row->serie; ?></td>
															<td><?php echo  $row->color; ?></td>
															<td><?php echo  $row->dir_negocio; ?></td>
															<td><?php echo  $row->dir_domicilio; ?></td>
															<td><?php echo  $row->valor; ?></td>
															<td><?php echo  $row->observacion; ?></td>
															<td class="action_block">
																<?php if ($this->session->userdata('user_type') == 'admin') { ?>
																	<a href="<?php $segments = array('ploan', 'edit_garantia', $myHelpers->EncryptClientId($row->id),"edit");
																				echo site_url($segments); ?>" title="Editar Garantía" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>

																	<a href="<?php $segments = array('ploan', 'delete_garantia', $myHelpers->EncryptClientId($row->id),$loan_id,$myHelpers->EncryptClientId($customer_id),"edit");
																				echo site_url($segments); ?>" title="Delete" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
																<?php } ?>
															</td>
														</tr>
												<?php 	}
												}	?>

											</tbody>

										</table>
									</div>
								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<script type="text/javascript">
	$(document).ready(function() {

		$('#loanDate, #fecha_primer_cuota').datepicker({
			autoclose: true,
			format: '<?php echo $default_date_format; ?>',
			useCurrent: false
		});

		/*var principalAmt;
		var timePeriods;
		var interestRate;
		var netAmt;
		var fileCharge;
		var mvalor;
		var advanceEmi = 'no';*/

		var principalAmt = <?php echo $monto_solicitad; ?>;
		var timePeriods = <?php echo $plazo; ?>; 
		var interestRate = <?php echo ($tasa_int * 12); ?>;
		var netAmt = <?php echo $row->net_amount; ?>;
		var fileCharge = <?php echo $seguro; ?>;
		var mvalor = <?php echo $mv; ?>;
		var advanceEmi = 'no';
		var totalPagar;
		var casignada;

		$("#principalAmt").on("change", function() {
			principalAmt = $(this).val().replace(/,/g, "");
			calculateEMI();
		}).on("focus", function(e) {
			var $this = $(this);
			var num = $this.val().replace(/,/g, "");
			$this.val(num);
		}).on("blur", function(e) {
			var $this = $(this);
			var num = $this.val();
			var num2 = RemoveRougeChar(num);
			$this.val(num2);
		});

		function RemoveRougeChar(convertString) {
			return convertString;
			/*var n = convertString.toString();
        var newvalue = n.replace(/,/g, ''); 
		var valuewithcomma = Number(newvalue).toLocaleString('en-IN');
        return valuewithcomma; */

		}
		$("#cobranza").on("change", function() {
			//timePeriods = $(this).val();
			calculateEMI();
		});

		$("#timePeriods").on("change", function() {
			timePeriods = $(this).val();			
			calculateEMI();
		});
		$("#frecuencia_list").on("change", function() {
			frecuencia = $(this).val();
			calculateEMI();

			var frec = $("#frecuencia_list").val();
			//Pagos diario
			if (frec == 1) {
				//$('#fechas option[value="'+item+'"]').remove();				
				$('#cobranza option[value="'+"Mensual"+'"]').hide();
				$('#cobranza option[value="'+"Quincenal"+'"]').hide();
				$('#cobranza option[value="'+"Semanal"+'"]').hide();

				$('#cobranza option[value="'+"Lunes a Viernes"+'"]').show();				
				$('#cobranza option[value="'+"Lunes a Sabados"+'"]').show();
				$('#cobranza option[value="'+"Lunes a Domingo"+'"]').show();


			}
			if (frec == 7) {
				//$('#fechas option[value="'+item+'"]').remove();
				$('#cobranza option[value="'+"Lunes a Viernes"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Sabados"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Domingo"+'"]').hide();

				$('#cobranza option[value="'+"Mensual"+'"]').hide();
				$('#cobranza option[value="'+"Quincenal"+'"]').hide();
				$('#cobranza option[value="'+"Semanal"+'"]').show();

			}

			if (frec == 15) {
				//$('#fechas option[value="'+item+'"]').remove();
				$('#cobranza option[value="'+"Lunes a Viernes"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Sabados"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Domingo"+'"]').hide();

				$('#cobranza option[value="'+"Mensual"+'"]').hide();
				$('#cobranza option[value="'+"Quincenal"+'"]').show();
				$('#cobranza option[value="'+"Semanal"+'"]').hide();

			}
			if (frec == 15) {
				//$('#fechas option[value="'+item+'"]').remove();
				$('#cobranza option[value="'+"Lunes a Viernes"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Sabados"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Domingo"+'"]').hide();

				$('#cobranza option[value="'+"Mensual"+'"]').hide();
				$('#cobranza option[value="'+"Quincenal"+'"]').show();
				$('#cobranza option[value="'+"Semanal"+'"]').hide();

			}
			if (frec == 30) {
				//$('#fechas option[value="'+item+'"]').remove();
				$('#cobranza option[value="'+"Lunes a Viernes"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Sabados"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Domingo"+'"]').hide();

				$('#cobranza option[value="'+"Mensual"+'"]').show();
				$('#cobranza option[value="'+"Quincenal"+'"]').hide();
				$('#cobranza option[value="'+"Semanal"+'"]').hide();

			}
			if (frec == 365) {
				//$('#fechas option[value="'+item+'"]').remove();
				$('#cobranza option[value="'+"Lunes a Viernes"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Sabados"+'"]').hide();
				$('#cobranza option[value="'+"Lunes a Domingo"+'"]').hide();

				$('#cobranza option[value="'+"Mensual"+'"]').hide();
				$('#cobranza option[value="'+"Quincenal"+'"]').hide();
				$('#cobranza option[value="'+"Semanal"+'"]').hide();

			}
		});

		$("#casignada").on("change", function() {
			casignada = ($(this).val());
			var fc = $("#frecuencia_list").val();
			//Pagos diario
			if (fc == 1) {totalPagar = ((casignada * timePeriods * 22) - principalAmt)/timePeriods/principalAmt*100;}
			if (fc == 7) {totalPagar = ((casignada * timePeriods * 4) - principalAmt)/timePeriods/principalAmt*100;}
			if (fc == 15) {totalPagar = ((casignada * timePeriods * 2) - principalAmt)/timePeriods/principalAmt*100;}
			if (fc == 30) {totalPagar = ((casignada * timePeriods) - principalAmt)/timePeriods/principalAmt*100;}
			$("#interestRate").val(RemoveRougeChar((totalPagar).toFixed(4)));
			interestRate = totalPagar*12;
			
			calculateEMI();
		});

		$("#interestRate").on("change", function() {
			interestRate = ($(this).val()) * 12;
			calculateEMI();
		});

		$("#fileCharge").on("change", function() {
			fileCharge = $(this).val();
			calculateEMI();

		});
		
		$("#mvalor").on("change", function() {
			mvalor = $(this).val();
			calculateEMI();

		});

		$('input[name=emi_type]:radio').on('ifChanged', function(event) {
			$(event.target).trigger('change');
		});

		$("input[name=emi_type]:radio").on("change", function() {
			if ($("input[name=emi_type]:radio:checked").val() == 'flat_emi') {
				$('.flat-emi-block').show();
			} else {
				$('.flat-emi-block').hide();
			}
			calculateEMI();
		});

		function getDateByFormat(loanDate) {
			<?php if ($default_date_format == 'dd/mm/yyyy') { ?>
				var res = loanDate.split("/");
				loanDate = res[1] + '/' + res[0] + '/' + res[2];
			<?php } ?>
			return loanDate;
		}

		function calculateEMI() {
			var interestYearly; //= ( principalAmt  * interestRate) / 100;
			var interestMonthly; //= interestYearly / 12;

			var totalInterest; //	 = (timePeriods * interestMonthly );
			var totalAmount; //= parseInt(totalInterest) + parseInt(principalAmt);

			var emi_type = $("input[name=emi_type]:radio:checked").val();
			//alert(emi_type);
			var EMI;
			if (emi_type == 'flat_emi') {
				interestYearly = (( -(-principalAmt) * interestRate) / 100);
				interestMonthly = (interestYearly / 12);
				totalInterest = (timePeriods * interestMonthly);
				totalAmount = (totalInterest) -(-principalAmt);
				if (advanceEmi == 'yes')
					EMI = (totalAmount / (timePeriods - 1));
				else
					EMI = ( (totalAmount - (-fileCharge -mvalor)) / (timePeriods));

			} else {
				var i = interestRate;
				if (i > 1.0) {
					i = i / 100.0;
					i = i / 12;
				}
				//i /= 12;
				var pow = 1;
				//numpayment*12
				for (var j = 0; j < timePeriods; j++)
					pow = pow * (1 + i);

				EMI = (((principalAmt) * pow * i) / (pow - 1));

				interestYearly = EMI * 12;
				interestMonthly = EMI;

				var actutalPrincipalAmt = principalAmt ;
				var overallInt = 0;
				for (var n = 1; n <= timePeriods; n++) {
					var perMonthInt = (((actutalPrincipalAmt * interestRate) / 100) / 12);
					var actualEMiAmt = EMI - perMonthInt;
					overallInt += Math.round(perMonthInt);
					actutalPrincipalAmt = actutalPrincipalAmt - actualEMiAmt;
				}


				//totalInterest	 = (timePeriods * interestMonthly );
				totalInterest = overallInt;
				totalAmount = (totalInterest) + Math.round(principalAmt);

			}

			if (!isNaN(interestMonthly) && !isNaN(EMI)) {
				fileCharge = $("#fileCharge").val();
				mvalor = $("#mvalor").val();

				/*if(advanceEmi == 'yes')
					netAmt = principalAmt  -  ( ( (principalAmt * fileCharge) /100) + (1 * EMI));
				else
					netAmt = principalAmt  -  ( ( (principalAmt * fileCharge) /100));*/

				if (advanceEmi == 'yes')
					netAmt = principalAmt - ( -(1 * EMI));
				else
					netAmt = principalAmt - (-0);

				$("#emiAmt").val(RemoveRougeChar(EMI.toFixed(2)));

				var frec = $("#frecuencia_list").val();
				//Pagos diario
				if (frec == 1) {
					
					$cobranza = $("#cobranza").val();
					$pagosMes = 22;
					if($cobranza == "Lunes a Viernes")
						$pagosMes = 22;
					if($cobranza == "Lunes a Sabados")
						$pagosMes = 24;
					
					if($cobranza == "Lunes a Domingo")
						$pagosMes = 28;
					$("#casignada").val(RemoveRougeChar((EMI / $pagosMes).toFixed(2)));
					$("#xasig").val('Cuota Semanal');

				}else
				if (frec == 7) {
					$("#casignada").val(RemoveRougeChar((EMI / 4).toFixed(2)));
					$("#xasig").val('Cuota Semanal');

				} else
				if (frec == 15) {
					$("#casignada").val(RemoveRougeChar((EMI / 2).toFixed(2)));
					$("#xasig").val('Cuota Quincenal');
				} else
				if (frec == 30) {
					$("#casignada").val(RemoveRougeChar((EMI).toFixed(2)));
					$("#xasig").val('Cuota Mensual');
				} else
				if (frec == 365) {
					$("#casignada").val(RemoveRougeChar((EMI * 12).toFixed(2)));
					$("#xasig").val('Cuota Anual');
				}

				var seguromvalor = - (-$("#fileCharge").val()-$("#mvalor").val());

				$("#interestAmt").val(RemoveRougeChar(totalInterest.toFixed(2)));
				$("#totalAmt").val(RemoveRougeChar(totalAmount.toFixed(2)) - (-seguromvalor) );
				$("#netAmt").val(RemoveRougeChar(netAmt.toFixed(2)));
				$("#interestAmtperMonth").val(RemoveRougeChar(interestMonthly.toFixed(2)));
				$("#interestAmtperYear").val(RemoveRougeChar(interestYearly.toFixed(2)));

				var output = '';
				var bmo = principalAmt;
				var ip = 0;
				var pr = 0;
				var pp = 0;
				var emo = 0;
				var start_date = $('#loanDate').val();

				for (var j = 1; j <= timePeriods; j++) {

					var d = new Date(getDateByFormat(start_date)); // January 1, 2000
					d.setMonth(d.getMonth() + 1);
					<?php if ($default_date_format == 'dd/mm/yyyy') { ?>
						start_date = d.getDate() + '/' + (d.getMonth() + 1) + '/' + d.getFullYear();
					<?php } else { ?>
						start_date = (d.getMonth() + 1) + '/' + d.getDate() + '/' + d.getFullYear();
					<?php } ?>

					if (j > 1) {
						bmo = emo.toFixed(2);
					}
					if (j == 1 && advanceEmi != 'yes') {
						ip = 0;
						pr = 0;
						emo = (bmo - pr).toFixed(2);
					} else {
						ip = ((bmo * interestRate) / (12 * 100)).toFixed(2);
						pr = (EMI - ip).toFixed(2);
						emo = (bmo - pr).toFixed(2);
					}
					if (emo < 0) {
						emo = 0;
					}
					output += '<tr>' +
						'<td>' + (j) + '</td>' +
						'<td>' + start_date + '</td>' +
						'<td>' + RemoveRougeChar(bmo) + '</td>' +
						'<td>' + RemoveRougeChar(EMI.toFixed(2)) + '</td>' +
						'<td>' + RemoveRougeChar(ip) + '</td>' +
						'<td>' + RemoveRougeChar(pr) + '</td>' +
						'<td>' + RemoveRougeChar(pp) + '</td>' +
						'<td>' + RemoveRougeChar(emo) + '</td>' +
						' </tr>';
					if (emo == 0) {
						break;
					}
				}
				$('.emi-detail-table tbody').html(output);
				if (emi_type == 'flat_emi') {
					$('.emi-detail-box').hide();
				} else {
					$('.emi-detail-box').show();
				}
			} else {
				/*$("#emiAmt").val('');
				$("#interestAmt").val('');	
				$("#totalAmt").val('');
				$("#netAmt").val('');
				$("#interestAmtperMonth").val('');
				$("#interestAmtperYear").val('');*/

				$('.emi-detail-box').hide();
				$('.emi-detail-table tbody').html('');
			}

		}

	});
</script>


<!-- DataTables -->
<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>

<script>
	$(function() {
		//$("#example1").DataTable();
		$('#example2').DataTable({
			//new cod
			"language": {
				"emptyTable": "No hay datos disponibles en la tabla.",
				"info": "Del _START_ al _END_ de _TOTAL_ ",
				"infoEmpty": "Mostrando 0 registros de un total de 0.",
				"infoFiltered": "(filtrados de un total de _MAX_ registros)",
				"infoPostFix": "(actualizados)",
				"lengthMenu": "Mostrar _MENU_ registros",
				"loadingRecords": "Cargando...",
				"processing": "Procesando...",
				"search": "Buscar:",
				"searchPlaceholder": "Dato para buscar",
				"zeroRecords": "No se han encontrado coincidencias.",
				"paginate": {
					"first": "Primera",
					"last": "Última",
					"next": "Siguiente",
					"previous": "Anterior"
				}
			}, //fin new cod
			"paging": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"scrollX": true,
			"columnDefs": [{
					"orderable": false,
					"targets": 2
				},
				{
					"orderable": false,
					"targets": 3
				}, {
					"orderable": false,
					"targets": 4
				}, {
					"orderable": false,
					"targets": 5
				}, {
					"orderable": false,
					"targets": 6
				}
			]
		});


		$('.content-box .select-all').click(function() {
			//alert($(this).is(':checked'));
			if ($(this).is(':checked'))
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', true);
			else {
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', false);
				$(this).parent().parent().parent().parent().find(':checkbox').removeAttr('checked');
			}
		});


	});
</script>