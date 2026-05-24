<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
$filtro_ina = 'gestor';
if (isset($_POST['submit'])) {
	//$loan_type = $_POST['loan_type'];
	$filtro_ina = $_POST['filtro_ina'];
}
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');

		$('.editCome').click(function() {
			var loan_id = $(this).attr('data-id');
			//alert('Click '+loan_id);
			$.ajax({
				url: '<?php echo site_url(); ?>ajax/open_model_Comentario',
				type: 'POST',
				success: function(res) {
					//$('.content-wrapper').append(res);
					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'loan_id': loan_id,
					'tipo_com': 'inactivo'
				},
				cache: false
			});
		});
		$('input[type="radio"][name="filtro_ina"]').change(function() {

			if ($(this).val() == 'gestor') {
				$('#div_gestor').show('slow');
				$('#div_fecha').hide('slow');
				$('#div_estado').hide('slow');
			}
			if ($(this).val() == 'fecha') {
				$('#div_fecha').show('slow');
				$('#div_gestor').hide('slow');
				$('#div_estado').hide('slow');
			}

			if ($(this).val() == 'estado') {
				$('#div_fecha').hide('slow');
				$('#div_gestor').hide('slow');
				$('#div_estado').show('slow');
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
			Clientes Inactivos
		</h1>

	</section>

	<!-- Main content -->
	<section class="content">

		<!-- SELECT2 EXAMPLE -->
		<div class="box box-primary">
			<div class="row">
				<div class="col-md-12">
					<h3 style="text-align: center;">Lista de Clientes Inactivos</h3>
				</div>
			</div>
			<div class="col-md-12 no-print">
				<?php
				$attributes = array('name' => 'add_form_post', 'class' => 'form');
				echo form_open_multipart('customer/inactivo?id=' . $idusuario, $attributes); ?>
				<div class="col-md-12">
					<input type="radio" name="filtro_ina" <?php if ($filtro_ina == 'gestor') echo 'checked="checked"'; ?> value="gestor" id="gestor"><label for="dia">&nbsp;&nbsp;Gestor </label>
					<input type="radio" name="filtro_ina" <?php if ($filtro_ina == 'fecha') echo 'checked="checked"'; ?> value="fecha" id="fecha"><label for="dia">&nbsp;&nbsp;Fecha Cancelacion</label>
					<input type="radio" name="filtro_ina" <?php if ($filtro_ina == 'estado') echo 'checked="checked"'; ?> value="estado" id="estado"><label for="dia">&nbsp;&nbsp;Estado </label>
				</div>
				<div class="col-md-3" id="div_gestor" <?php if ($filtro_ina != 'gestor') echo 'hidden'; ?>>
					<?php //if(!empty($idusuario)) $idusuario = 0; else $idusuario  
					?>
					<select class="form-control select2" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
						<option value="0"><?php echo mlx_get_lang('Todos'); ?></option>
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
				<div class="col-md-3" id="div_fecha" <?php if ($filtro_ina != 'fecha') echo 'hidden'; ?>>
					<?php //if(!empty($idusuario)) $idusuario = 0; else $idusuario  
					?>

					<div class="input-group">

						<div class="input-group-addon">

							<i class="fa fa-calendar"></i>

						</div>

						<input type="text" class="form-control pull-right" id="reservation" name="fecha_ven" value="<?php if (isset($_POST['fecha_ven'])) echo $_POST['fecha_ven'];
																													else {
																														echo $myHelpers->global_lib->get_default_date('', time()) . ' - ' . $myHelpers->global_lib->get_default_date('', time());
																													} ?>">
					</div>

				</div>
				<div class="col-md-3" id="div_estado" <?php if ($filtro_ina != 'estado') echo 'hidden'; ?>>
					<select class="form-control" style="width: 100%;" name="estado_list" id="estado_list" data-id="estado_list" data-type="att">
						<option value="C"><?php echo mlx_get_lang('Ambos '); ?></option>
						<option value="Y" <?php if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'Y') echo 'Selected';  ?>><?php echo mlx_get_lang('Aplica'); ?></option>
						<option value="N" <?php if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'N') echo 'Selected';  ?>><?php echo mlx_get_lang('No Aplica'); ?></option>
					</select>
				</div>

				<div class="col-md-4 no-print">
					<input type="submit" class="btn btn-primary" name="submit" value="Generar">
					<?php if($this->session->userdata('cte_exportar') == 'Y'){ ?>
						<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
					<?php } ?>
					<?php if($this->session->userdata('cte_imprimir') == 'Y'){ ?>
						<a style="display:none" href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
					<?php } ?>
				</div>
				</form>
			</div>
			<br>
			<div class="box-body content-box">

				<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>
				<?php
				$cliente_ids = array();
				$cliente_rows = $this->Common_model->commonQuery("select customer_ID, num_identificacion from clientes");
				if ($cliente_rows->num_rows() > 0) {
					foreach ($cliente_rows->result() as $cliente_row) {
						$cliente_ids[$cliente_row->num_identificacion] = $cliente_row->customer_ID;
					}
				}

				$user_codes = array();
				$user_rows = $this->Common_model->commonQuery("select user_id, codigo from users");
				if ($user_rows->num_rows() > 0) {
					foreach ($user_rows->result() as $user_row) {
						$user_codes[$user_row->user_id] = $user_row->codigo;
					}
				}

				$last_payment_dates = array();
				$last_payment_rows = $this->Common_model->commonQuery("
					select lp.loan_id, lp.payment_date
					from loan_payments lp
					inner join (
						select loan_id, max(payment_id) as payment_id
						from loan_payments
						group by loan_id
					) last_lp on last_lp.payment_id = lp.payment_id");
				if ($last_payment_rows->num_rows() > 0) {
					foreach ($last_payment_rows->result() as $payment_row) {
						$last_payment_dates[$payment_row->loan_id] = $payment_row->payment_date;
					}
				}

				$active_identificaciones = array();
				$active_rows = $this->Common_model->commonQuery("
					select cst.num_identificacion
					from loans
					inner join customers cst on cst.customer_ID = loans.customer_ID
					where loan_type = 'personal'
					and loan_status = 'open'
					and ROUND(loans.total_monto_pagar) > ROUND(loans.total_amount_deposite)
					group by cst.num_identificacion");
				if ($active_rows->num_rows() > 0) {
					foreach ($active_rows->result() as $active_row) {
						$active_identificaciones[$active_row->num_identificacion] = true;
					}
				}
				?>

				<table id="example" class="table-bordered table-hover">
					<thead>
						<tr>
							<th>No. Cliente</th>
							<th>Ciclos</th>
							<th>Promotor</th>
							<th>Gestor</th>
							<th>Identificación</th>
							<th>Nombre del Cliente</th>
							<th>Dirección del Negocio</th>
							<th>Municipio</th>
							<th>Barrio</th>
							<th>Zona</th>
							<th>Télefono</th>
							<th>Negocio</th>
							<th>F. Desembolso</th>
							<th>F. Vencimiento</th>
							<th>F. Cancelación</th>
							<th>Estado</th>
							<th>Comentarios</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

								$outstanding_amount = 0;
								$y_list = '';


								////Fecha de Vencimiento
								////////
							/*	$fr5 = $row->frecuencia;
								if ($fr5 == 7) {
									$sumarsemana = 1;
									$plazosuma = 'week';
									$sumar_periodo_vencimiento = ( floatval(floatval($row->time_periods ) ) * 4) * $sumarsemana;
								} else if ($fr5 == 15) {
									$sumarsemana = 15;
									$plazosuma = 'day';
									$sumar_periodo_vencimiento = (floatval($row->time_periods ) * 2) * $sumarsemana;
								} else {
									$sumarsemana = 4;
									$plazosuma = 'week';
									$sumar_periodo_vencimiento = (floatval($row->time_periods ) * 4);
								}


								$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $row->loan_date);*/
								//$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);
								$mfecha_vence = $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento);

								if (isset($row->loan_date) && !empty($row->loan_date)) {
									//$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $row->total_emi . ' month', $row->loan_date));
									//echo $next_due_date;
									$mfecha_vence;
								} else
									$mfecha_vence =  '-';
								////Fin Fecha de Vencimiemto

								$saldo_principal = round($row->principal_amount - ($row->principal_amount / $row->total_monto_pagar * $row->total_amount_deposite));

								if (isset($row->frecuencia) && !empty($row->frecuencia)) {
									if ($row->frecuencia == 7)
										$pl = 4;
									else if ($row->frecuencia == 15)
										$pl = 2;
									else
										$pl = 1;
								} else
									$pl = 0;

								//Validao por FILTRO APLICA O NO
								if ($filtro_ina == 'estado') {

									if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'Y') {
										if ($row->aplica == 'Y')
											$y_list = '';
										else
											$y_list = 'style="display:none"';
									}
									if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'N') {
										if ($row->aplica == 'N')
											$y_list = '';
										else
											$y_list = 'style="display:none"';
									}
									if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'C')
										$y_list = '';
								}

								if (isset($active_identificaciones[$row->num_identificacion])) {
									$validar_ident = 'style="display:none"';
								} else {
									$validar_ident = '';
									if ($y_list == '') {



										//Fin Validar si hay prestamos activos
										?>

										<tr <?php //echo $validar_ident; 
											?> <?php //if ($filtro_ina == 'estado') echo $y_list; 
																			?>>
											<?php
											$idc = isset($cliente_ids[$row->num_identificacion]) ? $cliente_ids[$row->num_identificacion] : $row->customer_ID;

											?>
											<td><?php echo $idc; ?></td>
											<td><?php echo  $row->ciclo; ?></td>
											<?php $pu = isset($user_codes[$row->user_id]) ? $user_codes[$row->user_id] : "-"; ?>
											<td><?php echo $pu; ?></td>
											<?php $idc = isset($user_codes[$row->asignado]) ? $user_codes[$row->asignado] : "-"; ?>
											<td><?php echo $idc; ?></td>
											<td> <?php echo  ucfirst($row->num_identificacion); ?></td>
											<td><?php echo  ucfirst($row->customer_name); ?></td>
											<td><?php echo  $row->direccion_neg; ?></td>
											<td><?php echo  $row->municipio; ?></td>
											<td><?php echo  $row->barrio; ?></td>
											<td><?php echo  $row->zona; ?></td>
											<td><?php echo  $row->customer_mobile; ?></td>
											<td><?php echo  $row->act_economica; ?></td>
											<td><?php echo  $myHelpers->global_lib->get_default_date("", $row->loan_date); ?></td>
											<td><?php echo  $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento); ?></td>
											<td>
												<?php
												if (isset($last_payment_dates[$row->loan_id])) {
													$fecha_cancelacion = $last_payment_dates[$row->loan_id];
													echo $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
												} else {
													echo '-';
												}
												?>
											</td>
											<td>
												<?php
												$cuota_pagadas = floor($row->total_amount_deposite / $row->casignada);
												if (((floatval($row->time_periods ) * $pl)  - $cuota_pagadas) > 0) {
												?>
													<span class="label label-warning">Inactivo</span>
												<?php } else if (((floatval($row->time_periods ) * $pl) - $cuota_pagadas) == 0) {
													echo '<span class="label label-warning">Inactivo</span>';
												} ?>
											</td>
											<td>
												<p class="text-center">
													<span <?php if ($row->aplica == 'Y') echo 'class="label label-success"';
															elseif ($row->aplica == 'N') echo 'class="label label-danger"';
															else echo 'class="label label-info"'; ?>>
														<?php if ($row->aplica == 'Y') echo "Aplica";
														elseif ($row->aplica == 'N') echo "No Aplica";
														else echo "Estado no definido";
														?>
													</span>
												</p>
												<p><?php echo $row->comentario; ?></p>
												<div>
													<a href="#" id="" title="Editar Comentario" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-toggle="tooltip" class="editCome btn btn-xs btn-info"><i class="fa fa-edit fa-2x"></i></a>
												</div>
											</td>
										</tr>
						<?php
									}
								}
							}
						}			?>
					</tbody>
				</table>
			</div>
			<table hidden id="example2" class="table-bordered table-hover">
					<thead>
						<tr>
							<th>No. Cliente</th>
							<th>Ciclos</th>
							<th>Promotor</th>
							<th>Gestor</th>
							<th>Identificación</th>
							<th>Nombre del Cliente</th>
							<th>Dirección del Negocio</th>
							<th>Municipio</th>
							<th>Barrio</th>
							<th>Zona</th>
							<th>Télefono</th>
							<th>Negocio</th>
							<th>F. Desembolso</th>
							<th>F. Vencimiento</th>
							<th>F. Cancelación</th>
							<th>Estado</th>
							<th>Comentarios</th>
						</tr>
					</thead>
					<tbody>
					<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

								$outstanding_amount = 0;
								$y_list = '';


								////Fecha de Vencimiento
								////////
							/*	$fr5 = $row->frecuencia;
								if ($fr5 == 7) {
									$sumarsemana = 1;
									$plazosuma = 'week';
									$sumar_periodo_vencimiento = ( floatval(floatval($row->time_periods ) ) * 4) * $sumarsemana;
								} else if ($fr5 == 15) {
									$sumarsemana = 15;
									$plazosuma = 'day';
									$sumar_periodo_vencimiento = (floatval($row->time_periods ) * 2) * $sumarsemana;
								} else {
									$sumarsemana = 4;
									$plazosuma = 'week';
									$sumar_periodo_vencimiento = (floatval($row->time_periods ) * 4);
								}


								$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $row->loan_date);*/
								//$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);
								$mfecha_vence = $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento);

								if (isset($row->loan_date) && !empty($row->loan_date)) {
									//$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $row->total_emi . ' month', $row->loan_date));
									//echo $next_due_date;
									$mfecha_vence;
								} else
									$mfecha_vence =  '-';
								////Fin Fecha de Vencimiemto

								$saldo_principal = round($row->principal_amount - ($row->principal_amount / $row->total_monto_pagar * $row->total_amount_deposite));

								if (isset($row->frecuencia) && !empty($row->frecuencia)) {
									if ($row->frecuencia == 7)
										$pl = 4;
									else if ($row->frecuencia == 15)
										$pl = 2;
									else
										$pl = 1;
								} else
									$pl = 0;

								//Validao por FILTRO APLICA O NO
								if ($filtro_ina == 'estado') {

									if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'Y') {
										if ($row->aplica == 'Y')
											$y_list = '';
										else
											$y_list = 'style="display:none"';
									}
									if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'N') {
										if ($row->aplica == 'N')
											$y_list = '';
										else
											$y_list = 'style="display:none"';
									}
									if (isset($_POST['estado_list']) && $_POST['estado_list'] == 'C')
										$y_list = '';
								}

								if (isset($active_identificaciones[$row->num_identificacion])) {
									$validar_ident = 'style="display:none"';
								} else {
									$validar_ident = '';
									if ($y_list == '') {



										//Fin Validar si hay prestamos activos
										?>

										<tr <?php //echo $validar_ident; 
											?> <?php //if ($filtro_ina == 'estado') echo $y_list; 
																			?>>
											<?php
											$idc = isset($cliente_ids[$row->num_identificacion]) ? $cliente_ids[$row->num_identificacion] : $row->customer_ID;

											?>
											<td><?php echo $idc; ?></td>
											<td><?php echo  $row->ciclo; ?></td>
											<?php $pu = isset($user_codes[$row->user_id]) ? $user_codes[$row->user_id] : "-"; ?>
											<td><?php echo $pu; ?></td>
											<?php $idc = isset($user_codes[$row->asignado]) ? $user_codes[$row->asignado] : "-"; ?>
											<td><?php echo $idc; ?></td>
											<td> <?php echo  ucfirst($row->num_identificacion); ?></td>
											<td><?php echo  ucfirst($row->customer_name); ?></td>
											<td><?php echo  $row->direccion_neg; ?></td>
											<td><?php echo  $row->municipio; ?></td>
											<td><?php echo  $row->barrio; ?></td>
											<td><?php echo  $row->zona; ?></td>
											<td><?php echo  $row->customer_mobile; ?></td>
											<td><?php echo  $row->act_economica; ?></td>
											<td><?php echo  $myHelpers->global_lib->get_default_date("", $row->loan_date); ?></td>
											<td><?php echo  $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento); ?></td>
											<td>
												<?php
												if (isset($last_payment_dates[$row->loan_id])) {
													$fecha_cancelacion = $last_payment_dates[$row->loan_id];
													echo $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
												} else {
													echo '-';
												}
												?>
											</td>
											<td>
												<?php
												$cuota_pagadas = floor($row->total_amount_deposite / $row->casignada);
												if (((floatval($row->time_periods ) * $pl)  - $cuota_pagadas) > 0) {
												?>
													<span class="label label-warning">Inactivo</span>
												<?php } else if (((floatval($row->time_periods ) * $pl) - $cuota_pagadas) == 0) {
													echo '<span class="label label-warning">Inactivo</span>';
												} ?>
											</td>
											<td>
												<p class="text-center">
													<span <?php if ($row->aplica == 'Y') echo 'class="label label-success"';
															elseif ($row->aplica == 'N') echo 'class="label label-danger"';
															else echo 'class="label label-info"'; ?>>
														<?php if ($row->aplica == 'Y') echo "Aplica";
														elseif ($row->aplica == 'N') echo "No Aplica";
														else echo "Estado no definido";
														?>
													</span>
												</p>
												<p><?php echo $row->comentario; ?></p>
												<div>
													<a href="#" id="" title="Editar Comentario" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-toggle="tooltip" class="editCome btn btn-xs btn-info"><i class="fa fa-edit fa-2x"></i></a>
												</div>
											</td>
										</tr>
						<?php
									}
								}
							}
						}			?>
					</tbody>
				</table>
			</div><!-- /.box -->

		<!-- /.row -->

	</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<!-- DataTables -->
<script>
	function exportF(elem) {
		var hoy = new Date();
		var nombre = 'Clientes_Inactivos_';
		var extension = 'xls';
		var exportar = nombre + hoy + extension;

		var table = document.getElementById("example2");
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
<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>
