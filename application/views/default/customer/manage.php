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

		$('input[type="radio"][name="filtro"]').change(function() {

			if ($(this).val() == 'fe_cancelacion') {
				$('.specific_date_container').show('slow');
				$('.div_select').hide('slow');				
			}
			if ($(this).val() == 'dia_semana') {
				$('.specific_date_container').hide('slow');
				$('.div_select').show('slow');
			}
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
</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Historial de Credito
		</h1>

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
					echo form_open_multipart('customer/manage', $attributes); ?>
					<div class="col-md-4 no-print">
						<input style="display:none" type="submit" class="btn btn-primary" name="submit" value="Generar">
						<?php if($this->session->userdata('cte_exportar') == 'Y'){ ?>
							<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
						<?php } ?>						
						<?php if($this->session->userdata('cte_imprimir') == 'Y'){ ?>
							<a href="<?php $segments = array('customer', 'manage_print');
													echo site_url($segments); ?>" title="Imprimir Historial de Credito" data-toggle="tooltip" class="btn btn-primary" target="_blank">Print <i class="fa fa-print"></i></a>
						<?php } ?>
					</div>
					</form>
				</div>
			</div>

			</br>

				<div class="no-print">
					<table id="example">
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
								<th>Acción</th>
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
										<td><?php echo $row->total_monto_pagar - $row->total_amount_deposite ?></td>
										<td><?php if ($saldo_pendiente < 0) echo 0.00; else echo $saldo_pendiente ?></td>


										<td class="action_block clase">
											<a href="<?php $segments = array('customer', 'view', $myHelpers->EncryptClientId($row->customer_ID));
														echo site_url($segments); ?>" title="Perfil del cliente" data-toggle="tooltip" class="btn btn-sm btn-default"><i class="fa fa-user"></i></a>
											<a href="<?php $segments = array('report', 'plan_pago', $myHelpers->EncryptClientId($row->customer_ID));
														echo site_url($segments); ?>" title="Plan de Pago" data-toggle="tooltip" class="btn btn-sm btn-default" target="_blank">PP</a>
											<a href="<?php $segments = array('ploan', 'invoice', $myHelpers->EncryptClientId($row->loan_id));
														echo site_url($segments); ?>" title="Estado de Cuenta" data-toggle="tooltip" class="btn btn-sm btn-primary"><i class="fa fa-print"></i></a>
											
											<?php if ($this->session->userdata('user_type') == 'admin') { ?>
												<a style="display:none" href="<?php $segments = array('ploan', 'delete_loan', $myHelpers->EncryptClientId($row->loan_id),$myHelpers->EncryptClientId($row->customer_ID));
															echo site_url($segments); ?>" title="<?php echo mlx_get_lang("Delete"); ?>" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
											<?php } ?>
										</td>										
									</tr>
						<?php }//else {} 	}
						?>
						</tbody>
						<?php  	}
							?>

					</table>
				</div>
				<?php if (false) { ?>
				<table hidden id="CampoPrint" class="table-responsive">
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
										<td><?php echo $row->total_monto_pagar - $row->total_amount_deposite ?></td>
										<td><?php if ($saldo_pendiente < 0) echo 0.00; else echo $saldo_pendiente ?></td>									
									</tr>
						<?php }//else {} 	}
						?>
						</tbody>
						<?php  	}
							?>
					</table>
				<?php } ?>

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
		if (window.exportTableToExcel) {
			return window.exportF(elem, '#example', 'Historial_Credito');
		}
		var table = document.getElementById("example");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
		elem.setAttribute("href", url);
		elem.setAttribute("download", "Historial_Credito.xls");
		return true;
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
