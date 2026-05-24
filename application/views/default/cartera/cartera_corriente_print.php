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
  <?php $this->load->view("default/header-top");?>
  
  <?php $this->load->view("default/sidebar-left");?>

  <body onLoad="window.print();">
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Cartera Corriente</h1>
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
				<h3 style="text-align: center;">Cartera Corriente</h3>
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
								<th class="no-print">Acción</th>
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
										if ($fr5 == 1) {
											$sumarsemana = 1;
											$plazosuma = 'days';
											$dias_cuota = 1;
										} else if ($fr5 == 7) {
											$sumarsemana = 1;
											$plazosuma = 'week';
											$dias_cuota = 7;
										} else if ($fr5 == 15) {
											$sumarsemana = 2;
											$plazosuma = 'week';
											$dias_cuota = 14;
										} else {
											$sumarsemana = 4;
											$plazosuma = 'week';
											$dias_cuota = 30;
										}
										////////////////////////////
										$cuota_pagada = $row->total_amount_deposite / $row->casignada;
										

										if (floor($cuota_pagada) == 0) {
											$sc = 1 * $sumarsemana;
										} else {
											$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
										}
										//Calcular Saldo Pendiente
										//Calcular Fecha de Pago
										
										$transcurrido = time() - $row->loan_date;
										$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
										
										//Fin Calcular Saldo Pendiente
										$diasValidosAtrasados = 0;
										if($fr5 == 1){											
											$fechaCuota = strtotime('-'.$dias_cuota.' days', $row->fecha_primer_cuota);
											$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
											//Validar dias atrasado de acuerdo al campo cobranza
											$cobranza = $row->cobranza;
											$fechapago = $fechaCuota;
											for($s = 1; $s <= $diasatraso; $s++){
												$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
												$dia_val = mlx_get_lang(date('l', $fechapago));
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
											$diasatraso = $diasValidosAtrasados;
											//Fin validar
											
										}else{
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
										}

										//Validar Fecha proxima Cuota									
										if($fr5 == 1){
											//$ProxPago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota));
											$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
										}else{
											//$ProxPago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date));
											$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date);
										}

										//Validacion dias Feriados
										$diasFEriados = 0;
										$fe_hoy_f = $this->global_lib->get_default_date("", time());
										$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
										foreach ($query2->result() as $row2) {
											//A partir de fecha de proximo pago
											if($row2->fecha < $fe_hoy && $row2->fecha > $ProxPago){
												$diasFEriados = $diasFEriados +1;
											}
										}
										
										$diasatraso = $diasatraso - $diasFEriados;

										if($fr5 == 1){
											$cuota_al_dia = $diasatraso/$dias_cuota;
											$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
											//$saldo_pendiente = $cuota_atrasada * $row->casignada;
											$diasatraso = $cuota_atrasada;
										}else{
											$cuota_al_dia = $ptranscurridodias / $dias_cuota;
											$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
											//$saldo_pendiente = $cuota_atrasada * $row->casignada;
										}
										if ($row->fecha_vencimiento < $fe_hoy)
											$saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
										else
											$saldo_pendiente = $cuota_atrasada * $row->casignada;
										//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
										if($saldo_pendiente > 0 && $diasatraso > 0){ //esta condicion valida si el saldo es mayor a 0
										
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
										if($fr5 ==1){
											echo $cobranza;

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
										<td>
										<?php
											//Fecha de Ultimo Pago
											$rcp = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
											if ($rcp->num_rows() > 0) {
												$accp_row = $rcp->row();
												$fecha_cancelacion = $accp_row->payment_date;
												echo $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
											} else {
												echo '-';
											}
											//Fin Fecha Ultimo Pago
											?>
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
										<td><?php echo $row->total_monto_pagar - $row->total_amount_deposite ?></td>
										<td>
										<?php
											echo $diasatraso;
										?>
										</td>
										<td>
										<?php
											echo $saldo_pendiente; 
										?>
										</td>
										<td class="no-print"><?php echo $row->cometario_cart_corr;?>
											<div>									
											<a href="#" id="" title="Editar Comentario" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>"data-toggle="tooltip" class="editCome btn btn-xs btn-warning"><i class="fa fa-edit fa-2x"></i></a>
											</div>
										</td>										
									</tr>
						<?php }else {} 	}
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

<script>

	$(function() {
		$('#example').DataTable({
			"paging": false,
			"lengthChange": false,
			"searching": false,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"scrollX": false,
			"aaSorting": [[ 19, "asc" ]],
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
	});
</script>