<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');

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

		$("#usuario_list").on('change', function() {
			$id_usurio_select = $("#usuario_list").val();
			//$("#usuario_list").val($idusuario)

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
			font-size: 70%;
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

<?php 
$HoyFEriado = 0;
//Validacion dias Feriados						
$fe_hoy_f = $this->global_lib->get_default_date("", time());
$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
foreach ($query2->result() as $row2) {							
	if($row2->fecha == $fe_hoy){
		$HoyFEriado = 1;
	}else{
		$HoyFEriado = 0;
	}
}
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Cartera del Día</h1>
	</section>

	<!-- Main content -->
	<section class="content">

		<!-- SELECT2 EXAMPLE -->
		<div class="box box-primary">

			<div class="box-body content-box">

				<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>
				<div class="row no-print">
					<?php
					$attributes = array('name' => 'add_form_post', 'class' => 'form');
					echo form_open_multipart('cartera/cartera_dia?id=' . $idusuario, $attributes); ?>
					
					<?php
							if($HoyFEriado == 0){
					?>
					<div class="col-md-3">					
						<select class="form-control select2" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
							<option value="0"><?php echo mlx_get_lang('Filtrar Por Gestor'); ?></option>
							<?php
							$nombre_usurio_selec = 'Todo';
							if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
								foreach ($usuarios_list->result() as $row) {
									if ($row->user_id == $idusuario) {
										$m = "Selected";
										$nombre_usurio_selec = $row->nombres;
									} else {
										$m = "";
									}
									echo "<option value='" . $row->user_id . "' $m>$row->codigo $row->nombres</option>";
								}
							}
							?>
						</select>
					</div>
					
					<div class="col-md-4 no-print">
						<input type="submit" class="btn btn-primary" name="submit" value="Generar">
						<?php if($this->session->userdata('cart_exp') == 'Y'){ ?>
							<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
						<?php } ?>
						<a style="display: none;" href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
						<?php if($this->session->userdata('cart_imprimir') == 'Y'){ ?>
							<a href="<?php $segments = array('cartera', 'cartera_dia_print', $idusuario);
													echo site_url($segments); ?>" title="Imprimir cartera del día" data-toggle="tooltip" class="btn btn-primary" target="_blank">Print <i class="fa fa-print"></i></a>
						<?php } ?>
						<a style="display: none;" href="#" onclick="window.print();return false;" class="btn btn-primary">Pago Diario <i class="fa fa-print"></i> </a>
						<?php if($this->session->userdata('cart_imprimir') == 'Y'){ ?>
							<a href="<?php $segments = array('cartera', 'cartera_pago_diario_print', $idusuario);
													echo site_url($segments); ?>" title="Cartera Pago Diario" data-toggle="tooltip" class="btn btn-primary" target="_blank">Pagos Diario <i class="fa fa-print"></i></a>
						<?php } ?>
					</div>
					<?php
							}	
					?>

					</form>
				</div>
				<div class="row">
					<div class="col-md-12">
						<h3 style="text-align: center;">Cartera del Día - <?php
						if($HoyFEriado == 1){
							echo "Feriado ".$fe_hoy_f;
						}else
							echo $nombre_usurio_selec?></h3>
					</div>
				</div>
				<div class="no-print">
					<table id="example">
						<thead>
							<tr>
								<th>No.</th>
								<th>No. Cliente</th>
								<th>Ciclo</th>
								<th>Día Pago</th>
								<th>Nombre del Cliente</th>
								<th>Dirección del Negocio</th>
								<th>Télefono</th>
								<th>Tipo Negocio</th>
								<th>F. Desemb.</th>
								<th>F. Venci.</th>
								<th>Ult Pago.</th>
								<th>Mov. Cuota</th>
								<th>Monto. Des(C$)</th>
								<th>Cuota Princ.</th>
								<th>Plazo</th>
								<th>Cuota (C$)</th>
								<th>Gestor</th>
								<th>Saldo Actual</th>
								<th>Días Atraso</th>
							</tr>
						</thead>
						<tbody>
						<?php
						
						if($HoyFEriado == 0){
								
							 if ($query->num_rows() > 0) {
								$cont = 0;
								$total_desem = 0;
								$total_cuota_p = 0;
								$total_cuota = 0;
								$total_saldo = 0;
								foreach ($query->result() as $row) {?>

									<?php
										//Fecha de Ultimo Pago
										$rcp = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
										if ($rcp->num_rows() > 0) {
											$accp_row = $rcp->row();
											$fecha_ultimo_pago = $accp_row->payment_date;
											$fecha_ultimo_pago = $myHelpers->global_lib->get_default_date("", $fecha_ultimo_pago);
										} else {
											$fecha_ultimo_pago = '-';
										}
										$dia_actual = $myHelpers->global_lib->get_default_date("", time());
										//calcular dias de atraso
										$fr5 = $row->frecuencia;
										$time_periods = $row->time_periods;
										if ($fr5 == 1) {
											$CantPagos = floatval($time_periods) * 28;
											$sumarsemana = 1;
											$plazosuma = 'days';
											$dias_cuota = 1;
										} else	if ($fr5 == 7) {
											$CantPagos = floatval($time_periods) * 4;
											$sumarsemana = 1;
											$plazosuma = 'week';
											$dias_cuota = 7;
										} else if ($fr5 == 15) {
											$CantPagos = floatval($time_periods) * 2;
											$sumarsemana = 2;
											$plazosuma = 'week';
											$dias_cuota = 14;
										} else {
											$CantPagos = floatval($time_periods);
											$sumarsemana = 4;
											$plazosuma = 'week';												
											$dias_cuota = 28;
										}
										////////////////////////////
										$cuota_pagada = $row->total_amount_deposite / $row->casignada;
										if($fr5 == 1){
											$cuota_transcurrida = (floor((time() - $row->fecha_primer_cuota) / (60 * 60 * 24))) / $dias_cuota;
										}else{
											$cuota_transcurrida = (floor((time() - $row->loan_date) / (60 * 60 * 24))) / $dias_cuota;
										}
										//$cuota_transcurrida = (floor((time() - $row->loan_date) / (60 * 60 * 24))) / $dias_cuota;

										

										if (floor($cuota_pagada) == 0) {
											$sc = 1 * $sumarsemana;
										} else {
											$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
										}
										$transcurrido = time() - $row->loan_date;
										$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));										
										
										/*if($fr5 == 1){
											$fecha_primerPago = strtotime('-'."1".' days', $row->fecha_primer_cuota);
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $fecha_primerPago)) / (60 * 60 * 24));
										}else{
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));

										}*/
										$diasValidosAtrasados = 0;
										$dias_noCuentan = 0;
										if($fr5 == 1){											
											$fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
											$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
											//Validar dias atrasado de acuerdo al campo cobranza
											$cobranza = $row->cobranza;											
											$fechapago = $fechaCuota;
                            				//$fechapago = strtotime('-'.$sumarsemana.' days', $fechapago);
											$diasFeriado = 0 ;
											for($s = 1; $s <= $diasatraso; $s++){
												$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
												$dia_val = mlx_get_lang(date('l', $fechapago));
												$fer = 0;
												foreach ($query2->result() as $row2) {
													//A partir de fecha de proximo pago
													if($row2->fecha == $fechapago){
														$fer = 1;
														$diasFeriado = $diasFeriado +1;
													}
												}
												if($fer == 0){
													if($row->cobranza == "Lunes a Viernes"){
														if($dia_val == 'Sabado' || $dia_val == 'Domingo'){														
															//
														}else{                            
															$diasValidosAtrasados = $diasValidosAtrasados +1;
														}
													}else if($cobranza == "Lunes a Sabados"){
														if($dia_val == 'Domingo'){                        
															//
														}else{                            
															$diasValidosAtrasados = $diasValidosAtrasados +1;
														}
													}else if($cobranza == "Lunes a Domingo"){
														$diasValidosAtrasados = $diasValidosAtrasados +1;
													}
												}
											}
											//$diasatraso = $diasValidosAtrasados;
											$diasatraso = $diasValidosAtrasados - $cuota_pagada;
											//Fin validar
											
										}else{
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
											$ContadorPagos = 1;											
											$fechaPaga = $row->loan_date;
											//Se valida dias feriados
											for($s = 0; $ContadorPagos <= $CantPagos; $s++){
												$fer = 0;
												$fechaPaga = strtotime('+'.$sumarsemana.' week', $fechaPaga);
												foreach ($query2->result() as $row2) {
													//A partir de fecha de proximo pago
													if($row2->fecha == $fechaPaga){
														$fer = 1;
													}

												}  
												if($fer == 1)
													$dias_noCuentan = $dias_noCuentan + $dias_cuota;
												
												$ContadorPagos = $ContadorPagos + 1;
											}
											$diasatraso = $diasatraso - $dias_noCuentan;
										
										}
										

										//Validar Fecha proxima Cuota									
										if($fr5 == 1){										
											$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
										}else{										
											$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date);
										}

										//Validacion dias Feriados
									//	$diasFEriados = 0;
										$fe_hoy_f = $this->global_lib->get_default_date("", time());
										$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
									/*	foreach ($query2->result() as $row2) {
											//A partir de fecha de proximo pago
											if($row2->fecha < $fe_hoy && $row2->fecha > $ProxPago){
												$diasFEriados = $diasFEriados +1;
											}
										}
										
										$diasatraso = $diasatraso - $diasFEriados;*/
										//$cuota_atrasada = floor((floor((time() - $row->loan_date) / (60 * 60 * 24))) / $dias_cuota) - ($row->total_amount_deposite / $row->casignada);
										//$cuota_atrasada = floor(floor(((time() - $row->loan_date) / (60 * 60 * 24))) / $dias_cuota) - ($row->total_amount_deposite / $row->casignada);
										//$saldo_pendiente = $cuota_atrasada * $row->casignada;

										if($fr5 == 1 ){
											$cuota_atrasada = round($diasatraso,2);
										}else{
											$ptranscurridodias = $ptranscurridodias - $dias_noCuentan;
											$cuota_al_dia = $ptranscurridodias / $dias_cuota;
											$cuota_atrasada = round(floor($cuota_al_dia) - $cuota_pagada, 2);
										}

										if ($row->fecha_vencimiento < $fe_hoy)
											$saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
										else
											$saldo_pendiente = $cuota_atrasada * $row->casignada;

										if($diasatraso > 0)
											$diasatraso = ceil($diasatraso);// redondear al entero superior

										//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));

										//Clietes nuevos y clientes que pagan hoy con saldo 0 o menor
											if (!($fecha_ultimo_pago == '-' && $diasatraso < 0 || $fecha_ultimo_pago == $myHelpers->global_lib->get_default_date("", time()) && $saldo_pendiente <= 0))
											{
									?>

									<?php
										///////// Validar si cliente existe en tabla customers
										$rc = $this->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$row->num_identificacion'");
										if ($rc->num_rows() > 0) {
											$acc_row = $rc->row();
											$NoCliente = $acc_row->customer_ID;
										} else {
											$NoCliente = "Error! No tiene asignado No. CLiente";
										}
										//////// Fin Validar si cliente existe
									?>
									<?php 
										$cont++;
										$total_desem = $total_desem + $row->principal_amount;
										$cuota_p = ($row->principal_amount / $row->total_monto_pagar) * $row->casignada;
										$total_cuota_p = $total_cuota_p + $cuota_p;
										$total_amount_to_be_paiddd = (floatval($row->time_periods) * $row->emi_amount);										
										$outstanding_amounttt = round(($total_amount_to_be_paiddd)  - $row->total_amount_deposite);
										$total_cuota = $total_cuota + $row->casignada;
										$total_saldo = $total_saldo + $outstanding_amounttt;
									?>
									<tr>
										<td><?php echo $cont; ?></td>
										<td><?php echo $NoCliente ?></td>
										<td><?php echo $row->ciclo ?></td>
										<td>
										<?php
										if($row->frecuencia == 1)
										{
											echo $row->cobranza;

										}else{
											if (isset($row->loan_date) && !empty($row->loan_date))
												echo mlx_get_lang(date('l', $row->loan_date));
											else
												echo '-';
										}
										?>
										</td>
										<td><?php echo $row->customer_name ?></td>
										<td><?php echo $row->direccion_neg ?></td>
										<td><?php echo $row->customer_mobile ?></td>
										<td><?php echo $row->act_economica ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); ?></td>
										<!--<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>-->
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
										<td>
											<?php echo  $fecha_ultimo_pago; ?>
										</td>
										<td>
											<?php 
											echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($row->total_monto_pagar - $row->total_amount_deposite) / $row->casignada) . '</strong>';
											?>
										</td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol(($row->principal_amount / $row->total_monto_pagar) * $row->casignada) ?></td>
										<td><?php echo round($row->total_cuotas) ?></td>
										<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
										<td>
										<?php
										///////// Sacar el codigo de Gestor de usuarios
										$usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$row->asignado' limit 1");
										if ($usc->num_rows() > 0) {
											$usc_row = $usc->row();
											echo $gestor = $usc_row->codigo;
										} else {
											echo $gestor = "-";
										}
										//////// Fin 
										?>
										</td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_monto_pagar - $row->total_amount_deposite); //if ($saldo_pendiente < 0) echo '0'; else  echo $saldo_pendiente ?></td>
										<td>
											<?php 
												if($diasatraso < 0)
													echo '<span class="label label-success">CA</span>'; 
												else
													echo $diasatraso; 
											?>
										</td>
											<?php 
												/*//Codigo temporal para cargar las fechas de la proxima cuota

												$fr5 = $row->frecuencia;
												if ($fr5 == 7) {
													$sumarsemana = 1;
													$plazosuma = 'week';
													$sumar_periodo_vencimiento = ($row->time_periods * 4) * $sumarsemana;
													$dias_cuota = 7;
												} else if ($fr5 == 15) {
													$sumarsemana = 2;
													$plazosuma = 'week';
													$sumar_periodo_vencimiento = ($row->time_periods * 2) * $sumarsemana;
													$dias_cuota = 14;
												} else {
													$sumarsemana = 4;
													$plazosuma = 'week';
													$sumar_periodo_vencimiento = ($row->time_periods * 4);
													$dias_cuota = 30;
												}
												$cuota_depositadas = floor($row->total_amount_deposite / $row->casignada);

												//Calcular Fecha de Pago
												$transcurrido = time() - $row->loan_date;
												$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));

												$cuota_al_dia = $ptranscurridodias / $dias_cuota;
												$cuota_pagada = $row->total_amount_deposite / $row->casignada;
												$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
												//$saldo_pendiente = $cuota_atrasada * $row->casignada;
												//calcular si cartera esta vencida el saldo
												if ($row->fecha_vencimiento < time())
												$saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
												else
												$saldo_pendiente = $cuota_atrasada * $row->casignada;
												//Fin calcular si cartera esta vencida el saldo

												if (floor($cuota_pagada) == 0) {
													$sc = 1 * $sumarsemana;
												} else {
													$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
												}
												//Validar Fecha proxima Cuota
												if($saldo_pendiente > 0){
													$fechapago = $this->global_lib->get_default_date("", strtotime('+' . 1 . ' ' . 'days' . '', time()));
												}else{
													$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date));
												}
												//Validar Fecha proxima Cuota
												//////////////////////
												echo $fechapago;
												$nDato = array(
													'fe_prox_pago' => $this->global_lib->get_timestamp_from_date($fechapago)
												);
										
												$post_id = $this->Common_model->commonUpdate('loans', $nDato, 'loan_id', $row->loan_id); */
											?>										
									</tr>
						<?php } else echo "";	}
						}
						?>
						</tbody>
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
								<th>Totales</th>								
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_desem);?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_cuota_p); ?></th>
								<th><?php echo "-";?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_cuota); ?></th>
								<th><?php echo "-";?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_saldo); ?></th>
								<th></th>
							</tr>
						</tfoot>
						<?php 	}
							?>

					</table>
				</div>
<?php 
	if($HoyFEriado == 0){
?>
				<table hidden id="CampoPrint" class="table table-responsive">
						<thead>
							<tr>
								<th>No.</th>
								<th>No. Cliente</th>
								<th>Ciclo</th>
								<th>Día Pago</th>
								<th>Nombre del Cliente</th>
								<th>Dirección del Negocio</th>
								<th>Télefono</th>
								<th>Tipo Negocio</th>
								<th>F. Desemb.</th>
								<th>F. Venci.</th>
								<th>Ult Pago.</th>
								<th>Mov. Cuota</th>
								<th>Monto. Des(C$)</th>
								<th>Cuota Princ.</th>
								<th>Plazo</th>
								<th>Cuota (C$)</th>
								<th>Gestor</th>
								<th>Saldo Actual</th>
								<th>Días Atraso</th>
							</tr>
						</thead>
						<tbody>
						<?php
								
							 if ($query->num_rows() > 0) {
								$cont = 0;
								$total_desem = 0;
								$total_cuota_p = 0;
								$total_cuota = 0;
								$total_saldo = 0;
								foreach ($query->result() as $row) {?>

									<?php
										//Fecha de Ultimo Pago
										$rcp = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
										if ($rcp->num_rows() > 0) {
											$accp_row = $rcp->row();
											$fecha_ultimo_pago = $accp_row->payment_date;
											$fecha_ultimo_pago = $myHelpers->global_lib->get_default_date("", $fecha_ultimo_pago);
										} else {
											$fecha_ultimo_pago = '-';
										}
										$dia_actual = $myHelpers->global_lib->get_default_date("", time());
										//calcular dias de atraso
										$fr5 = $row->frecuencia;
										$time_periods = $row->time_periods;
										if ($fr5 == 1) {
											$CantPagos = floatval($time_periods) * 28;
											$sumarsemana = 1;
											$plazosuma = 'days';
											$dias_cuota = 1;
										} else if ($fr5 == 7) {
											$CantPagos = floatval($time_periods) * 4;
											$sumarsemana = 1;
											$plazosuma = 'week';
											$dias_cuota = 7;
										} else if ($fr5 == 15) {
											$CantPagos = floatval($time_periods) * 2;
											$sumarsemana = 2;
											$plazosuma = 'week';
											$dias_cuota = 14;
										} else {
											$CantPagos = floatval($time_periods);
											$sumarsemana = 4;
											$plazosuma = 'week';												
											$dias_cuota = 28;
										}
										////////////////////////////
										$cuota_pagada = $row->total_amount_deposite / $row->casignada;
										if($fr5 == 1){
											$cuota_transcurrida = (floor((time() - $row->fecha_primer_cuota) / (60 * 60 * 24))) / $dias_cuota;
										}else{
											$cuota_transcurrida = (floor((time() - $row->loan_date) / (60 * 60 * 24))) / $dias_cuota;
										}
										//$cuota_transcurrida = (floor((time() - $row->loan_date) / (60 * 60 * 24))) / $dias_cuota;

									//	$cuota_atrasada = floor((floor((time() - $row->loan_date) / (60 * 60 * 24))) / $dias_cuota) - ($row->total_amount_deposite / $row->casignada);
									//	$saldo_pendiente = $cuota_atrasada * $row->casignada;

										if (floor($cuota_pagada) == 0) {
											$sc = 1 * $sumarsemana;
										} else {
											$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
										}

										$diasValidosAtrasados = 0;
										$dias_noCuentan = 0;
										if($fr5 == 1){											
											$fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
											$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
											//Validar dias atrasado de acuerdo al campo cobranza
											$cobranza = $row->cobranza;											
											$fechapago = $fechaCuota;
                            				//$fechapago = strtotime('-'.$sumarsemana.' days', $fechapago);
											$diasFeriado = 0 ;
											for($s = 1; $s <= $diasatraso; $s++){
												$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
												$dia_val = mlx_get_lang(date('l', $fechapago));
												$fer = 0;
												foreach ($query2->result() as $row2) {
													//A partir de fecha de proximo pago
													if($row2->fecha == $fechapago){
														$fer = 1;
														$diasFeriado = $diasFeriado +1;
													}
												}
												if($fer == 0){
													if($row->cobranza == "Lunes a Viernes"){
														if($dia_val == 'Sabado' || $dia_val == 'Domingo'){														
															//
														}else{                            
															$diasValidosAtrasados = $diasValidosAtrasados +1;
														}
													}else if($cobranza == "Lunes a Sabados"){
														if($dia_val == 'Domingo'){                        
															//
														}else{                            
															$diasValidosAtrasados = $diasValidosAtrasados +1;
														}
													}else if($cobranza == "Lunes a Domingo"){
														$diasValidosAtrasados = $diasValidosAtrasados +1;
													}
												}
											}
											//$diasatraso = $diasValidosAtrasados;
											$diasatraso = $diasValidosAtrasados - $cuota_pagada;
											//Fin validar
											
										}else{
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
											$ContadorPagos = 1;											
											$fechaPaga = $row->loan_date;
											//Se valida dias feriados
											for($s = 0; $ContadorPagos <= $CantPagos; $s++){
												$fer = 0;
												$fechaPaga = strtotime('+'.$sumarsemana.' week', $fechaPaga);
												foreach ($query2->result() as $row2) {
													//A partir de fecha de proximo pago
													if($row2->fecha == $fechaPaga){
														$fer = 1;
													}

												}  
												if($fer == 1)
													$dias_noCuentan = $dias_noCuentan + $dias_cuota;
												
												$ContadorPagos = $ContadorPagos + 1;
											}
											$diasatraso = $diasatraso - $dias_noCuentan;
										
										}
									/*	if($fr5 == 1){
											$fecha_primerPago = strtotime('-'."1".' days', $row->fecha_primer_cuota);
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $fecha_primerPago)) / (60 * 60 * 24));
										}else{
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));

										}*/

										//Validar Fecha proxima Cuota									
										if($fr5 == 1){										
											$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
										}else{										
											$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date);
										}

										//Validacion dias Feriados
									//	$diasFEriados = 0;
										$fe_hoy_f = $this->global_lib->get_default_date("", time());
										$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
									/*	foreach ($query2->result() as $row2) {
											//A partir de fecha de proximo pago
											if($row2->fecha < $fe_hoy && $row2->fecha > $ProxPago){
												$diasFEriados = $diasFEriados +1;
											}
										}
										
										$diasatraso = $diasatraso - $diasFEriados;*/
										if($fr5 == 1 ){
											$cuota_atrasada = round($diasatraso,2);
										}else{
											$ptranscurridodias = $ptranscurridodias - $dias_noCuentan;
											$cuota_al_dia = $ptranscurridodias / $dias_cuota;
											$cuota_atrasada = round(floor($cuota_al_dia) - $cuota_pagada, 2);
										}

										if ($row->fecha_vencimiento < $fe_hoy)
											$saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
										else
											$saldo_pendiente = $cuota_atrasada * $row->casignada;

										if($diasatraso > 0)
											$diasatraso = ceil($diasatraso);// redondear al entero superior

										//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));

										//Clietes nuevos y clientes que pagan hoy con saldo 0 o menor
											if (!($fecha_ultimo_pago == '-' && $diasatraso < 0 || $fecha_ultimo_pago == $myHelpers->global_lib->get_default_date("", time()) && $saldo_pendiente <= 0))
											{
									?>

									<?php
										///////// Validar si cliente existe en tabla customers
										$rc = $this->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$row->num_identificacion'");
										if ($rc->num_rows() > 0) {
											$acc_row = $rc->row();
											$NoCliente = $acc_row->customer_ID;
										} else {
											$NoCliente = "Error! No tiene asignado No. CLiente";
										}
										//////// Fin Validar si cliente existe
									?>
									<?php 
										$cont++;
										$total_desem = $total_desem + $row->principal_amount;
										$cuota_p = ($row->principal_amount / $row->total_monto_pagar) * $row->casignada;
										$total_cuota_p = $total_cuota_p + $cuota_p;
										$total_amount_to_be_paiddd = (floatval($row->time_periods) * $row->emi_amount);										
										$outstanding_amounttt = round(($total_amount_to_be_paiddd)  - $row->total_amount_deposite);
										$total_cuota = $total_cuota + $row->casignada;
										$total_saldo = $total_saldo + $outstanding_amounttt;
									?>
									<tr>
										<td><?php echo $cont; ?></td>
										<td><?php echo $NoCliente ?></td>
										<td><?php echo $row->ciclo ?></td>
										<td>
										<?php
											if($row->frecuencia == 1)
											{
												echo $row->cobranza;

											}else{
												if (isset($row->loan_date) && !empty($row->loan_date))
													echo mlx_get_lang(date('l', $row->loan_date));
												else
													echo '-';
											}
										?>
										</td>
										<td><?php echo $row->customer_name ?></td>
										<td><?php echo $row->direccion_neg ?></td>
										<td><?php echo $row->customer_mobile ?></td>
										<td><?php echo $row->act_economica ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); ?></td>
										<!--<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>-->
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
										<td>
											<?php echo  $fecha_ultimo_pago; ?>
										</td>
										<td>
											<?php 
											echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($row->total_monto_pagar - $row->total_amount_deposite) / $row->casignada) . '</strong>';
											?>
										</td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol(($row->principal_amount / $row->total_monto_pagar) * $row->casignada) ?></td>
										<td><?php echo round($row->total_cuotas) ?></td>
										<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
										<td>
										<?php
										///////// Sacar el codigo de Gestor de usuarios
										$usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$row->asignado' limit 1");
										if ($usc->num_rows() > 0) {
											$usc_row = $usc->row();
											echo $gestor = $usc_row->codigo;
										} else {
											echo $gestor = "-";
										}
										//////// Fin 
										?>
										</td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_monto_pagar - $row->total_amount_deposite); //if ($saldo_pendiente < 0) echo '0'; else  echo $saldo_pendiente?></td>
										<td>
											<?php 
												if($diasatraso < 0)
												echo '<span class="label label-success">CA</span>'; 
												else
													echo $diasatraso; 
											?>
										</td>									
									</tr>
						<?php } else echo "";	}
						?>
						</tbody>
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
								<th>Totales</th>								
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_desem);?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_cuota_p); ?></th>
								<th><?php echo "-";?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_cuota); ?></th>
								<th><?php echo "-";?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_saldo); ?></th>
								<th></th>
							</tr>
						</tfoot>
						<?php 	}
							?>

					</table>
		<?php 
			}
		?>
			</div>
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
		var nombre = 'cartera_dia';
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