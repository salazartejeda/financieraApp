<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');
		$('.editCome').click(function() {
			var loan_id = $(this).attr('data-id');			
			$.ajax({
				url: '<?php echo site_url(); ?>ajax/open_model_Comentario',
				type: 'POST',
				success: function(res) {					
					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'loan_id': loan_id,
					'tipo_com' : 'car_corr' 
				},
				cache: false
			});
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
		<h1>Cartera Vencida</h1>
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
					echo form_open_multipart('cartera/cartera_vencida?id=' . $idusuario, $attributes); ?>
					<div class="col-md-3">
						<?php //if(!empty($idusuario)) $idusuario = 0; else $idusuario  
						?>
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
							<a href="<?php $segments = array('cartera', 'cartera_vencida_print', $idusuario);
													echo site_url($segments); ?>" title="Imprimir Cartera Vencida" data-toggle="tooltip" class="btn btn-primary" target="_blank">Print <i class="fa fa-print"></i></a>
						<?php } ?>
					</div>
					</form>
				</div>
				<div class="row">
					<div class="col-md-12">
						<h3 style="text-align: center;">Cartera Vencida - <?php echo $nombre_usurio_selec ?></h3>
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
										if ($fr5 == 1) {
											$sumarsemana = 1;
											$plazosuma = 'days';
											$dias_cuota = 1;
										}else if ($fr5 == 7) {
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
										//Calcular Fecha de Pago
										$transcurrido = time() - $row->loan_date;
										$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
										$cuota_al_dia = $ptranscurridodias / $dias_cuota;
										$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
										$saldo_pendiente = $cuota_atrasada * $row->casignada;
										$saldo_pendiente_total = $row->total_monto_pagar - $row->total_amount_deposite;
										//Fin Calcular Saldo Pendiente

										//if($saldo_pendiente > 0){ //esta condicion valida si el saldo es mayor a 0
										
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
											if (isset($row->loan_date) && !empty($row->loan_date))
												echo mlx_get_lang(date('l', $row->loan_date));
											else
												echo '-';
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
											$rcp = $myHelpers->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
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
											echo round($row->total_cuotas) . ' - ' . $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($row->total_monto_pagar - $row->total_amount_deposite) / $row->casignada) . '</strong>';
											?>
										</td>
										<td><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
										<td><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol(($row->principal_amount / $row->total_monto_pagar) * $row->casignada) ?></td>
										<td><?php echo round($row->total_cuotas) ?></td>
										<td><?php echo  $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
										<td>
										<?php
										///////// Sacar el codigo de Gestor de usuarios
										$usc = $myHelpers->Common_model->commonQuery("select codigo from users where user_id = '$row->asignado' limit 1");
										if ($usc->num_rows() > 0) {
											$usc_row = $usc->row();
											echo $gestor = $usc_row->codigo;
										} else {
											echo $gestor = "-";
										}
										//////// Fin 
										?>
										</td>
										<td><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->total_monto_pagar - $row->total_amount_deposite);?></td>
										<td>
										<?php
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
											echo $diasatraso;
										?>
										</td>
										<td>
										<?php
											echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente_total); 
										?>
										</td>
										<td class="no-print"><?php echo $row->cometario_cart_corr;?>
											<div>									
											<a href="#" id="" title="Editar Comentario" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>"data-toggle="tooltip" class="editCome btn btn-xs btn-warning"><i class="fa fa-edit fa-2x"></i></a>
											</div>
										</td>										
									</tr>
						<?php }//else {} 	}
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
										//Calcular Fecha de Pago
										$transcurrido = time() - $row->loan_date;
										$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
										$cuota_al_dia = $ptranscurridodias / $dias_cuota;
										$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
										$saldo_pendiente = $cuota_atrasada * $row->casignada;
										//Fin Calcular Saldo Pendiente

										if($saldo_pendiente > 0){ //esta condicion valida si el saldo es mayor a 0
										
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
											if (isset($row->loan_date) && !empty($row->loan_date))
												echo mlx_get_lang(date('l', $row->loan_date));
											else
												echo '-';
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
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_monto_pagar - $row->total_amount_deposite); ?></td>
										<td>
										<?php
											$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
											echo $diasatraso;
										?>
										</td>
										<td>
										<?php
											echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente_total);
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
		var nombre = 'cartera_vencida';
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