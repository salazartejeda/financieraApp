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
			font-size: 60%;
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
  <?php $myHelpers->load->view("default/header-top");?>
  
  <?php $myHelpers->load->view("default/sidebar-left");?>

  <body onLoad="window.print();">
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Consolidado de Cartera</h1>
	</section>

	<!-- Main content -->
	<section class="content">

		<!-- SELECT2 EXAMPLE -->
		<div class="box">

			<div class="box-body content-box">
				<div class="row no-print">
					<div class="col-xs-12">
						<a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right">Print <i class="fa fa-print"></i> </a>
					</div>
				</div>
				<h3 style="text-align: center;">Consolidado de Cartera</h3>
				<div class="table-responsive">
				<table class="table-bordered">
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
								<th>Saldo pendiente</th>
								<th>Tipo de cartera</th>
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
										////////
										$fr5 = $row->frecuencia;
										$time_periods = $row->time_periods;
										if ($fr5 == 1) {
											$CantPagos = floatval($time_periods) * 28;
											$sumarsemana = 1;
											$plazosuma = 'days';
											$dias_cuota = 1;
										}else if ($fr5 == 7) {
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
										

										if (floor($cuota_pagada) == 0) {
											$sc = 1 * $sumarsemana;
										} else {
											$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
										}
										//Calcular Saldo Pendiente
										$fe_hoy_f = $this->global_lib->get_default_date("", $dia_val);
										$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
										//Calcular Fecha de Pago
										
										$transcurrido = $fe_hoy - $row->loan_date;										
										//$transcurrido = $fe_hoy - $row->loan_date;
										$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
										
										//Fin Calcular Saldo Pendiente

											//Fecha de Ultimo Pago
											$rcp = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
											if ($rcp->num_rows() > 0) {
												$accp_row = $rcp->row();
												$fecha_cancelacion = $accp_row->payment_date;
												$fh_ult_pago = $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
											} else {
												$fh_ult_pago = '-';
											}
											//Fin Fecha Ultimo Pago

											
										$dia_hoy = mlx_get_lang(date('l', $fe_hoy));
										$diasValidosAtrasados = 0;
										$dias_noCuentan = 0;
										if($fr5 == 1){
											$fechaCuota = strtotime('-'.$dias_cuota.' days', $row->fecha_primer_cuota);
											$diasatraso = floor(($dia_val - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
											//Validar dias atrasado de acuerdo al campo cobranza
											$cobranza = $row->cobranza;											
                            				$fechapago = $fechaCuota;
											$diasFeriado = 0 ;
											for($s = 1; $s <= $diasatraso; $s++){
												$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
												$dia_valP = mlx_get_lang(date('l', $fechapago));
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
														if($dia_valP == 'Sabado' || $dia_valP == 'Domingo'){														
															//
														}else{                            
															$diasValidosAtrasados = $diasValidosAtrasados +1;
														}
													}else if($cobranza == "Lunes a Sabados"){
														if($dia_valP == 'Domingo'){                        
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
											$diasatraso = floor(($dia_val - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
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
										
										//$diasatraso = floor(($dia_val - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
										//Validar Fecha proxima Cuota									
										if($fr5 == 1){
											//$ProxPago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota));
											$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
										}else{
											//$ProxPago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date));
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
										if($fr5 == 1){
										/*	$cuota_al_dia = $diasatraso / $dias_cuota;
											$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
											$diasatraso = $cuota_atrasada;*/
											$cuota_atrasada = round($diasatraso,2);

										}else{
											$ptranscurridodias = $ptranscurridodias - $dias_noCuentan;
											$cuota_al_dia = $ptranscurridodias / $dias_cuota;
											//$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
											$cuota_atrasada = round(floor($cuota_al_dia) - $cuota_pagada, 2);
										//	$saldo_pendiente = $cuota_atrasada * $row->casignada;

										}

										if ($row->fecha_vencimiento < $fe_hoy)
											$saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
										else
											$saldo_pendiente = $cuota_atrasada * $row->casignada;

										if($diasatraso > 0)
											$diasatraso = ceil($diasatraso);

										if (!($fh_ult_pago == '-' && $diasatraso < 0 || $fh_ult_pago == $myHelpers->global_lib->get_default_date("", $dia_val) && $saldo_pendiente <= 0)){
											$var1 = 1;
										}else $var1 = 0;

										if ( $row->fecha_vencimiento < $fe_hoy)
										{
											$cartera = 'V';
										} elseif($diasatraso > 0 && $row->fecha_vencimiento >= $fe_hoy) {
											$cartera = 'MC';
										}elseif($row->dia_pago == $dia_hoy && $var1 == 1){
											$cartera = 'D';
										}else{
											if($row->cobranza == 'Lunes a Viernes' || $row->cobranza == 'Lunes a Sabados' || $row->cobranza == 'Lunes a Domingo'){
												$cartera = 'PD';
											}else $cartera = 'W';											
										}
										
										if ($cartera <> 'W'){
										
									?>
									<?php
										///////// Validar si cliente existe en tabla customers
										$rc = $myHelpers->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$row->num_identificacion'");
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
										<td><?php echo $cont;?></td>
										<td><?php echo $NoCliente ?></td>
										<td><?php echo $row->ciclo ?></td>
										<td>
										<?php
										if($fr5 == 1)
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
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
										<td><?php echo $fh_ult_pago ?></td>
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
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_monto_pagar - $row->total_amount_deposite) ?></td>
										<td> <?php if ($diasatraso < 0) echo '0'; else echo $diasatraso; ?></td>
										<td> <?php if ($saldo_pendiente < 0) echo '0'; else echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente); ?> </td>
										<td>
											<?php 
												if($cartera == 'D') echo '<span class="label label-success">'.$cartera.'</span>'; 
												elseif ($cartera == 'MC') echo '<span class="label label-warning">'.$cartera.'</span>'; 
												elseif ($cartera == 'V') echo '<span class="label label-danger">'.$cartera.'</span>'; 
												elseif ($cartera == 'PD') echo '<span class="label label-primary">'.$cartera.'</span>';
											   else echo $cartera; 
												
											?>
										</td>
									</tr>
						<?php } else {} 	}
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
						<?php  	}
							?>

					</table>
					</div>
			</div>
		</div><!-- /.box -->

		<!-- /.row -->

	</section><!-- /.content -->
</div><!-- /.content-wrapper -->
</body>

<!-- DataTables -->
<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>
