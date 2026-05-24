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
		<h1>Historial de Credito</h1>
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
				<h3 style="text-align: center;">Historial de Credito</h3>
				<div class="table-responsive">
				<table class="table-bordered">
						<thead>
							<tr>
								<th>No.</th>
								<th>No. Cliente</th>
								<th>No. Prést</th>
								<th>Ciclo</th>
								<th>Identificación</th>
								<th>Nombre del Cliente</th>
								<th>Dirección del Negocio</th>
								<th>Télefono</th>
								<th>Negocio</th>
								<th>Promotor</th>
								<th>Gestor</th>
								<th>F. Aprobacion</th>
								<th>F. Venci.</th>
								<th>Mov. Cuota</th>
								<th>Día Pago</th>
								<th>Monto. Des(C$)</th>
								<th>Interes %</th>
								<th>Cuota (C$)</th>
								<th>Saldo Actual</th>
								<th>Saldo pendiente</th>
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
										if ($fr5 == 7) {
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
										$cuota_al_dia = $ptranscurridodias / $dias_cuota;
										$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
										//$saldo_pendiente = $cuota_atrasada * $row->casignada;
										//Fin Calcular Saldo Pendiente

										//calcular si cartera esta vencida el saldo
										$fe_hoy_f = $this->global_lib->get_default_date("", time());
										$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
										if ($row->fecha_vencimiento < $fe_hoy)
											$saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
										else
											$saldo_pendiente = $cuota_atrasada * $row->casignada;
										//Fin calcular si cartera esta vencida el saldo
										$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));

										//if($saldo_pendiente > 0){ //esta condicion valida si el saldo es mayor a 0
										
									?>
									<?php
										$NoCliente = !empty($row->no_cliente_base) ? $row->no_cliente_base : "Error! No tiene asignado No. CLiente";
										//CALCULAR FRECUENCIA DEL CLIENTE
										if($row->frecuencia == 7) $frecuencia_p = 'Semanal';
										else if ($row->frecuencia == 15) $frecuencia_p = 'Quincenal';
										else if ($row->frecuencia == 30) $frecuencia_p = 'Mensual';
										else $frecuencia_p = 'Anual';
										//FIN CALCULAR FRECUENCIA DEL CLIENTE
										if ($row->genero == "Femenino") $sexo = "F"; else $sexo = "M";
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
										<td><?php echo $row->customer_ID //No. Prestamo ?></td>
										<td><?php echo $row->ciclo //Ciclo ?></td>
										<td><?php echo $row->num_identificacion //Identificacion ?></td>
										<td><?php echo $row->customer_name ?></td>
										<td><?php echo $row->direccion_neg ?></td>
										<td><?php echo $row->customer_mobile ?></td>
										<td><?php echo $row->act_economica ?></td>
										<?php $cod_promotor = !empty($row->promotor_codigo) ? $row->promotor_codigo : "-"; ?>
										<td><?php echo $cod_promotor; ?></td>
										<td>
										<?php echo !empty($row->gestor_codigo) ? $row->gestor_codigo : "-"; ?>
										</td>
										<td><?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); //$myHelpers->global_lib->get_default_date('', $row->entry_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
										<td>
											<?php 
											echo round($row->total_cuotas) . ' - ' . $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($row->total_monto_pagar - $row->total_amount_deposite) / $row->casignada) . '</strong>';
											?>
										</td>
										<td>
										<?php
											if (isset($row->loan_date) && !empty($row->loan_date))
												echo mlx_get_lang(date('l', $row->loan_date));
											else
												echo '-';
										?>
										</td>
										<td><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
										<td><?php $it = $row->interest_rate; echo  $it; ?></td>
										<td><?php echo  $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
										<td><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->total_monto_pagar - $row->total_amount_deposite) ?></td>
										<td><?php if ($saldo_pendiente < 0) echo 0.00; else echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente) ?></td>									
									</tr>
						<?php }//else {} 	}
						?>
						</tbody>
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
