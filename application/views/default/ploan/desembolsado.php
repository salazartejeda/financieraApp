<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');
			
		$('.editar_desem_model').click(function(){
			var cst_id = $(this).attr('data-id');
			
			//alert("id:"+cst_id);
			$('.full_sreeen_overlay').show();
			var url = '<?php echo site_url(); ?>ajax/open_model_usr_desem';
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
					'cst_id': cst_id
				},
				cache: false

			});
			return false;

		});
		$('.editar_desem_model2').click(function(){
			var cst_id = $(this).attr('data-id');
			
			//alert("id:"+cst_id);
			$('.full_sreeen_overlay').show();
			var url = '<?php echo site_url(); ?>ajax/open_model_usr_desem2';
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
					'cst_id': cst_id
				},
				cache: false

			});
			return false;

		});

		$('.editar_gestor_model').click(function(){
			var cst_id = $(this).attr('data-id');
			
			//alert("id:"+cst_id);
			$('.full_sreeen_overlay').show();
			var url = '<?php echo site_url(); ?>ajax/open_model_usr_gestor';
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
					'cst_id': cst_id
				},
				cache: false

			});
			return false;

		});

		$('.pay_now_model').click(function() {
			$('.full_sreeen_overlay').show();
			var loan_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id'); ?>";
			if (user_id && user_id == 0) {
				window.location.href = '<?php echo site_url(); ?>logins';
			}
			var emi_type = $(this).attr('data-emi_type');
			var url = '';
			if (emi_type == 'flat_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_flat_emi_callback_func';
			else if (emi_type == 'reducing_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_reducing_emi_callback_func';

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
					'loan_id': loan_id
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

	.clase {
		white-space: nowrap;
		overflow-x: auto;
	}

	@media print {
		.off_cus_copy_text {
			color: red;
		}

		div table {
			font-size: 50%;
		}

		p {
			margin-bottom: 0px;
		}

		h3 {
			font-size: 100%;
		}

		.block_footer {
			margin-bottom: 1px;
			padding-bottom: 1px;
		}

		.invoice {
			margin: auto;
			width: 100%;
		}

		.fecha {
			font-size: 9px;
		}
	}
</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Lista de Préstamos Desembolsados
		</h1>

	</section>

	<!-- Main content -->
	<section class="content">

		<!-- SELECT2 EXAMPLE -->
		<div class="box box-primary">
			<div class="row">
				<div class="col-md-12">
					<h3 style="text-align: center;">Lista de Préstamos Desembolsados</h3>					
				</div>
			</div>
			<div class="row no-print">
				<div class="col-md-4 no-print">
					<a style="display:none" href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
				</div>
				</form>
			</div>
			<div class="box-body content-box table-responsive">

				<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>

				<!-- ///////////////////////////// -->
				<?php
				$attributes = array('name' => 'desembolsado_form_post', 'class' => 'form');
				echo form_open_multipart('ploan/desembolsado', $attributes); ?>
				<div class="row no-print">
					<div class="col-md-12">
						<div class="row">
								<div class="col-md-3">
									<label for="user_list"><?php echo mlx_get_lang('Seleccionar Promotor/Gestor'); ?></label>
									<select class="form-control select2" style="width: 100%;" id="usr_list" name="usr_list" data-id="Customer" data-type="att">
										<option value="0"><?php echo mlx_get_lang('Todos'); ?></option>
										<?php
										if (isset($lista) && $lista->num_rows() > 0) {
											foreach ($lista->result() as $rowU) {
												if ($usr_ == $rowU->user_id) {
													$m = "Selected";
												} else {
													$m = "";
												}
												$nom_asin = explode(" ", $rowU->nombres);
												$ape_asin = explode(" ", $rowU->apellidos);
												$nombres = $nom_asin[0] . ' ' . $ape_asin[0];
												echo "<option value='" . $rowU->user_id . "' $m>".$rowU->codigo." ".$nombres."</option>";
											}
										}
										?>

									</select>
								</div>


							<div class="col-md-4">
								<label>Rango de Fechas (Filtro por Fecha de Aprobación)</label>

								<div class="form-group specific_date_container" style="width:80%;">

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
							<div class="col-md-3">
								<br>																										
								<input type="submit" class="btn btn-primary " name="submit" value="Generar">
								<?php if($this->session->userdata('prest_exp') == 'Y'){ ?>
									<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
				</form>

				<div >
				<table id="example" class="no-print">
					<thead>
						<tr>
							<th>No</th>
							<th>No. Client</th>
							<th>No. Prést</th>
							<th>Ciclo</th>
							<th>Nombre</th>
							<th>Télefono</th>
							<th>Promotor</th>
							<th>Gestor</th>
							<th>U. Desemb.</th>
							<th>F. Solicitud</th>
							<th>F. Aprobación</th>
							<th>Vencimiento</th>
							<th>Mov. Cuota</th>
							<th>Mont. Des(C$)</th>
							<th>NC Prestamo Ant.</th>
							<th>Monto a Entregar</th>
							<th>Interés (%)</th>
							<th>Plazo</th>
							<th>Cuota</th>
							<th>Saldo Principal</th>
							<th>Saldo Total</th>
							<th>Tipo Desem.</th>
							<th>Acción</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							$cont = 0;
							$tt_monto_d = 0;
							$tt_monto_NC = 0;
							$tt_monto_Entregar = 0;
							$tt_cuotas = 0;
							$tt_saldo_p = 0;
							$tt_saldo = 0;
							foreach ($query->result() as $row) {
								$outstanding_amount = 0;

						?>
								<?php
								if (isset($row->frecuencia) && !empty($row->frecuencia)) {
									if ($row->frecuencia == 7)
										$pl = 4;
									else if ($row->frecuencia == 15)
										$pl = 2;
									else if ($row->frecuencia == 1)
										$pl = 28;
									else
										$pl = 1;
								} else
									$pl = 0;

								$cont++;
								?>
								<tr>
									<td><?php echo $cont; ?></td>
									<?php
									///////// Validar si cliente existe en tabla customers
									$rc = $this->Common_model->commonQuery("select * from clientes where num_identificacion = '$row->num_identificacion'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->customer_ID;
									} else {
									}
									//////// Fin Validar si cliente existe
									?>
									<td><?php echo $idc; ?></td>
									<td><?php echo  $row->customer_ID; ?></td>
									<td><?php echo  $row->ciclo; ?></td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<?php
									///////// 
									$ru = $this->Common_model->commonQuery("select * from users where user_id = '$row->user_id'");
									if ($ru->num_rows() > 0) {
										$au_row = $ru->row();
										$pu = $au_row->codigo;
									} else {
										$pu = "-";
									}
									//////// Fin 
									?>
									<td><a class="editar_desem_model " data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->customer_ID); ?>" href="#" title="<?php echo "Click para editar"; ?>"><strong><?php echo $pu; ?></strong></a></td>
									<?php
									///////// 
									$rc = $this->Common_model->commonQuery("select * from users where user_id = '$row->asignado'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->codigo;
									} else {
										$idc = "-";
									}
									//////// Fin 
									?>
									<td><a class="editar_gestor_model " data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->customer_ID); ?>" href="#" title="<?php echo "Click para editar"; ?>"><strong><?php echo $idc; ?></strong></a></td>
									<td><?php 
									if($row->id_entrega != NULL &&  $row->id_entrega != 0){
										$d = $this->Common_model->commonQuery("select * from users where user_id = '$row->id_entrega'");
										if ($d->num_rows() > 0) {
											$u_row = $d->row();
											$u_d = $u_row->codigo;
										}else
											$u_d = "-";

									}else
										$u_d = "No regitrado";									
									
									?>
									<a class="editar_desem_model2" data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" href="#" title="<?php echo "Click para editar"; ?>"><strong><?php echo $u_d; ?></strong></a>
									</td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->entry_date); //FEcha que se envio la solicitud?></td>
									<td><?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); ?> </td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
									<td class="clase">
										<?php

										if (isset($row->frecuencia) && !empty($row->frecuencia)) {
											if ($row->frecuencia == 1)
												$plz = floatval($row->time_periods) * 28;
											else if ($row->frecuencia == 7)
												$plz = floatval($row->time_periods) * 4;
											else if ($row->frecuencia == 15)
												$plz = floatval($row->time_periods) * 2;
											else
												$plz = floatval($row->time_periods);
										} else
											$plz = 0;

										if (isset($row->time_periods) && !empty($row->time_periods)) {
											//echo ($row->total_emi) . ' - ' . $emi_paid . ' = <strong style="color:red;">' . (($row->total_emi) - $emi_paid) . '</strong>';
											$total_pagar0 = $row->total_monto_pagar;
											if($row->frecuencia == 1)
												echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($total_pagar0 - $row->total_amount_deposite) / $row->casignada) . '</strong>';
											else
												echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($total_pagar0 - $row->total_amount_deposite) / $row->casignada) . '</strong>';
										} else echo '-';
										?>
									</td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); $tt_monto_d = $tt_monto_d + $row->principal_amount;?></td>
									<td><?php if($row->saldo_pendiente > 0){
												echo  $this->global_lib->moneyFormaterWithoutSymbol($row->saldo_pendiente);
												$tt_monto_NC = $tt_monto_NC + $row->saldo_pendiente;
												}else
													echo  $this->global_lib->moneyFormaterWithoutSymbol(0);
													?>
												
									</td>
									<td><?php if($row->saldo_pendiente > 0){
												$monto_entrega = $row->principal_amount - $row->saldo_pendiente;
												echo  $this->global_lib->moneyFormaterWithoutSymbol($monto_entrega);
											//	$tt_monto_Entregar = $tt_monto_Entregar + $monto_entrega;
												}else{
													$monto_entrega = $row->principal_amount;
													echo  $this->global_lib->moneyFormaterWithoutSymbol($monto_entrega);
												}
												$tt_monto_Entregar = $tt_monto_Entregar + $monto_entrega;
													?>
												
									</td>
									
									<td><?php $it = $row->interest_rate;
										echo  $it; ?></td>
									<?php
									if (isset($row->frecuencia) && !empty($row->frecuencia)) {
										if ($row->frecuencia == 1)
											$plz = floatval($row->time_periods) * 28;
										else if ($row->frecuencia == 7)
											$plz = floatval($row->time_periods) * 4;
										else if ($row->frecuencia == 15)
											$plz = floatval($row->time_periods) * 2;
										else
											$plz = floatval($row->time_periods);
									} else
										$plz = '-';
									?>
									<td><?php echo  $plz; ?></td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); $tt_cuotas = $tt_cuotas + $row->casignada;?></td>
									<td><?php
											$total_amount_to_be_paid = (floatval($row->time_periods) * $row->emi_amount);
											$saldo_principal = round($row->principal_amount - ($row->principal_amount / $total_amount_to_be_paid * $row->total_amount_deposite));
											$outstanding_amount = round(($total_amount_to_be_paid)  - $row->total_amount_deposite);
											 echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_principal); $tt_saldo_p = $tt_saldo_p + $saldo_principal;?></td>
									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); $tt_saldo = $tt_saldo + $outstanding_amount;?></td>
									<td><?php
									if($row->tipo_prestamo == "")
										echo "-";
									else
										echo $row->tipo_prestamo;
									
									?></td>
									<td>
										<?php if ($this->session->userdata('user_type') == 'admin') { ?>
											<a href="<?php $segments = array('ploan', 'edit', $myHelpers->EncryptClientId($row->loan_id), $myHelpers->EncryptClientId($row->customer_ID));
																echo site_url($segments); ?>" title="Cambiar Condiciones" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>
										<?php } ?>
									</td>
								</tr>
						<?php 	}?>
							<tfoot>
							<tr>
								<th></th>
								<th></th>
								<th></th> 
								<th></th>
								<th></th>
								<th></th>  
								<th></th>
								<th></th>
								<th></th> 
								<th></th>
								<th></th>
								<th></th>
								<th>Totales</th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_monto_d);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_monto_NC);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_monto_Entregar);?></th>
								<th><?php echo  '-';?></th>
								<th><?php echo  '-';?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_cuotas);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_saldo_p);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_saldo);?></th>
								<th><?php echo  '-';?></th>
								<th><?php echo  '-';?></th>
							</tr>
						</tfoot>
					<?php	}	?>
				</table>
				</div>
			</div>
				
				<table hidden id="CampoPrint" class="table table-responsive">
					<thead>
						<tr>
							<th>No</th>
							<th>No. Client</th>
							<th>No. Prést</th>
							<th>Ciclo</th>
							<th>Nombre</th>
							<th>Télefono</th>
							<th>Promotor</th>
							<th>Gestor</th>
							<th>U. Desemb.</th>
							<th>F. Solicitud</th>
							<th>F. Aprobación</th>
							<th>Vencimiento</th>
							<th>Mov. Cuota</th>
							<th>Mont. Des(C$)</th>
							<th>NC Prestamo Ant.</th>
							<th>Monto a Entregar</th>
							<th>Interés (%)</th>
							<th>Plazo</th>
							<th>Cuota</th>
							<th>Saldo Principal</th>
							<th>Saldo Total</th>
							<th>Tipo Desem.</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							$cont = 0;
							$tt_monto_d = 0;
							$tt_monto_NC = 0;
							$tt_monto_Entregar = 0;
							$tt_cuotas = 0;
							$tt_saldo_p = 0;
							$tt_saldo = 0;
							foreach ($query->result() as $row) {
								$outstanding_amount = 0;

						?>
								<?php
								if (isset($row->frecuencia) && !empty($row->frecuencia)) {
									if($row->frecuencia == 1)
										$pl = 28;
									if ($row->frecuencia == 7)
										$pl = 4;
									else if ($row->frecuencia == 15)
										$pl = 2;
									else
										$pl = 1;
								} else
									$pl = 0;

								$cont++;
								?>
								<tr>
									<td><?php echo $cont; ?></td>
									<?php
									///////// Validar si cliente existe en tabla customers
									$rc = $this->Common_model->commonQuery("select * from clientes where num_identificacion = '$row->num_identificacion'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->customer_ID;
									} else {
									}
									//////// Fin Validar si cliente existe
									?>
									<td><?php echo $idc; ?></td>
									<td><?php echo  $row->customer_ID; ?></td>
									<td><?php echo  $row->ciclo; ?></td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<?php
									///////// 
									$ru = $this->Common_model->commonQuery("select * from users where user_id = '$row->user_id'");
									if ($ru->num_rows() > 0) {
										$au_row = $ru->row();
										$pu = $au_row->codigo;
									} else {
										$pu = "-";
									}
									//////// Fin 
									?>
									<td><a class="editar_desem_model " data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->customer_ID); ?>" href="#" title="<?php echo "Click para editar"; ?>"><strong><?php echo $pu; ?></strong></a></td>
									<?php
									///////// 
									$rc = $this->Common_model->commonQuery("select * from users where user_id = '$row->asignado'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->codigo;
									} else {
										$idc = "-";
									}
									//////// Fin 
									?>
									<td><?php echo $idc; ?></td>
									<td><?php 
									if($row->id_entrega != NULL &&  $row->id_entrega != 0){
										$d = $this->Common_model->commonQuery("select * from users where user_id = '$row->id_entrega'");
										if ($d->num_rows() > 0) {
											$u_row = $d->row();
											$u_d = $u_row->codigo;
										}else
											$u_d = "-";

									}else
										$u_d = "No regitrado";									
									
									?>
									<a class="editar_desem_model2" data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" href="#" title="<?php echo "Click para editar"; ?>"><strong><?php echo $u_d; ?></strong></a>
									</td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
									<td><?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); ?> </td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
									<td class="clase">
										<?php

										if (isset($row->frecuencia) && !empty($row->frecuencia)) {
											if ($row->frecuencia == 1)
												$plz = floatval($row->time_periods) * 28;
											else if ($row->frecuencia == 7)
												$plz = floatval($row->time_periods) * 4;
											else if ($row->frecuencia == 15)
												$plz = floatval($row->time_periods) * 2;
											else
												$plz = floatval($row->time_periods);
										} else
											$plz = 0;

										if (isset($row->time_periods) && !empty($row->time_periods)) {
											//echo ($row->total_emi) . ' - ' . $emi_paid . ' = <strong style="color:red;">' . (($row->total_emi) - $emi_paid) . '</strong>';
											$total_pagar0 = $row->total_monto_pagar;
											if($row->frecuencia == 1)
												echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($total_pagar0 - $row->total_amount_deposite) / $row->casignada) . '</strong>';
											else
												echo ($plz) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($total_pagar0 - $row->total_amount_deposite) / $row->casignada) . '</strong>';

										} else echo '-';
										?>
									</td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); $tt_monto_d = $tt_monto_d + $row->principal_amount;?></td>
									<td><?php if($row->saldo_pendiente > 0){
												echo  $this->global_lib->moneyFormaterWithoutSymbol($row->saldo_pendiente);
												$tt_monto_NC = $tt_monto_NC + $row->saldo_pendiente;
												}else
													echo  $this->global_lib->moneyFormaterWithoutSymbol(0);
													?>
												
									</td>
									<td><?php if($row->saldo_pendiente > 0){
												$monto_entrega = $row->principal_amount - $row->saldo_pendiente;
												echo  $this->global_lib->moneyFormaterWithoutSymbol($monto_entrega);
											//	$tt_monto_Entregar = $tt_monto_Entregar + $monto_entrega;
												}else{
													$monto_entrega = $row->principal_amount;
													echo  $this->global_lib->moneyFormaterWithoutSymbol($monto_entrega);
												}
												$tt_monto_Entregar = $tt_monto_Entregar + $monto_entrega;
													?>
									</td>
									<td><?php $it = $row->interest_rate;
										echo  $it; ?></td>
									<?php
									if (isset($row->frecuencia) && !empty($row->frecuencia)) {
										if ($row->frecuencia == 1)
											$plz = floatval($row->time_periods) * 28;
										else if ($row->frecuencia == 7)
											$plz = floatval($row->time_periods) * 4;
										else if ($row->frecuencia == 15)
											$plz = floatval($row->time_periods) * 2;
										else
											$plz = floatval($row->time_periods);
									} else
										$plz = '-';
									?>
									<td><?php echo  $plz; ?></td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); $tt_cuotas = $tt_cuotas + $row->casignada;?></td>
									<td><?php
											$total_amount_to_be_paid = (floatval($row->time_periods) * $row->emi_amount);
											$saldo_principal = round($row->principal_amount - ($row->principal_amount / $total_amount_to_be_paid * $row->total_amount_deposite));
											$outstanding_amount = round(($total_amount_to_be_paid)  - $row->total_amount_deposite);
											 echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_principal); $tt_saldo_p = $tt_saldo_p + $saldo_principal;?></td>
									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); $tt_saldo = $tt_saldo + $outstanding_amount;?></td>
									<td><?php
									if($row->tipo_prestamo == "")
										echo "-";
									else
										echo $row->tipo_prestamo;
									
									?></td>
								</tr>
						<?php 	}?>
							<tfoot>
							<tr>
								<th></th>
								<th></th>
								<th></th> 
								<th></th>
								<th></th>
								<th></th>  
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>								
								<th>Totales</th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_monto_d);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_monto_NC);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_monto_Entregar);?></th>								
								<th><?php echo  '-';?></th>
								<th><?php echo  '-';?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_cuotas);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_saldo_p);?></th>
								<th><?php  echo  $this->global_lib->moneyFormater($tt_saldo);?></th>								
							</tr>
						</tfoot>
					<?php	}	?>
				</table>
		</div><!-- /.box -->

		<!-- /.row -->

	</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<!-- DataTables -->
<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>
<script>
function exportF(elem) {
		var hoy = new Date();
		var nombre = 'Lista de Desembolsados';
		var extension = 'xls';
		var exportar = nombre;
		
		var table = document.getElementById("CampoPrint");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
		elem.setAttribute("href", url);
		elem.setAttribute("download", exportar); // Choose the file name
		return false;
	}

	$(function() {
		//$("#example1").DataTable();
		$('#example').DataTable({
			"paging": true,
			"lengthChange": true,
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
				},
				{
					"orderable": false,
					"targets": 6
				}, {
					"orderable": false,
					"targets": 7
				}, {
					"orderable": false,
					"targets": 8
				},
				{
					"orderable": false,
					"targets": 9
				}, {
					"orderable": false,
					"targets": 10
				}, {
					"orderable": false,
					"targets": 11
				},
				{
					"orderable": false,
					"targets": 12
				}, {
					"orderable": false,
					"targets": 13
				}, {
					"orderable": false,
					"targets": 14
				},
				{
					"orderable": false,
					"targets": 15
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