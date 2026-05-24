<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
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
			Lista de Préstamos Cancelados
		</h1>

	</section>
	<!-- Main content -->
	<section class="content">
		<!-- SELECT2 EXAMPLE -->
		<div class="box box-primary">
			<div class="box-body content-box table-responsive">
				<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>
				<div class="row">
					<div class="col-md-12">
						<h3 style="text-align: center;">Lista de Préstamos Cancelados</h3>
					</div>
				</div>
				<div class="row no-print">
					
					</form>
				</div>
				<!-- ///////////////////////////// -->
				<?php
				$attributes = array('name' => 'desembolsado_form_post', 'class' => 'form');
				echo form_open_multipart('ploan/cancelaciones', $attributes); ?>
				<div class="row no-print">
					<div class="col-md-12">
						
							<div class="col-md-4">
								<label>Rango de Fechas (Filtro)</label>
								<div class="form-group specific_date_container" style="width:70%;">
									<div class="input-group">
										<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
										<input type="text" class="form-control pull-right" id="reservation" name="loan_dates" value="<?php if (isset($_POST['loan_dates'])) echo $_POST['loan_dates'];
																																		else {
																																			echo $myHelpers->global_lib->get_default_date('', time()) . ' - ' . $myHelpers->global_lib->get_default_date('', time());
																																		} ?>">
									</div><!-- /.input group -->
								</div>
							</div>
							<div class="col-md-3 no-print">
								<div class="col-sm-6">
								<input type="submit" class="btn btn-primary" name="submit" value="Generar"></div>
								
								<div class="col-sm-6">
								<?php if($this->session->userdata('prest_exp') == 'Y'){ ?>									
									<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
								<?php } ?>
								</div>
								<?php if($this->session->userdata('prest_imprimir') == 'Y'){ ?>
									<!--<a href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>-->
								<?php } ?>
							</div>
						
					</div>
				</div>
				</form>
				<table id="example" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>No.</th>
							<th>No. Client</th>
							<th>No. Prést</th>
							<th>Ciclo</th>
							<th>Identificación</th>
							<th>F. Nacimiento</th>
							<th>Estado Civil</th>
							<th>Sexo</th>
							<th>Nombre del Cliente</th>
							<th>Departamento</th>
							<th>Municipio</th>
							<th>Dirección del Negocio</th>
							<th>Dirección del Domicilio</th>
							<th>Télefono</th>
							<th>Negocio</th>
							<th>Promotor</th>
							<th>Gestor</th>
							<th>U. Desemb.</th>
							<th>F. Aprobacion</th>
							<th>F. Solicitud.</th>
							<th>F. Venci.</th>
							<!--<th>F. Desemb</th>
							<th>Vencimiento</th>-->							
							<th>Mov. Cuota</th>
							<th>Día Pago</th>
							<th>Mont. Des(C$)</th>
							<th>Interés (%)</th>
							<th>Plazo</th>
							<th>Plazo Días</th>
							<th>Frecuencia</th>
							<th>Cuota</th>
							<th>Saldo Actual</th>
							<th>F. Cancelación</th>
							<th>T. Cancelación</th>
							<th>Recuperaciòn</th>
							<th class="no-print">Acción</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							$cont = 0;
							foreach ($query->result() as $row) {
								$time_periods = floatval(floatval($row->time_periods));
								?>
								<tr>
									<?php
									///////// Validar si cliente existe en tabla customers
									$rc = $this->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$row->num_identificacion'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->customer_ID;
									} else {
									}
									//////// Fin Validar si cliente existe
									$cont++;
									?>
									<td><?php echo $cont;?></td>
									<td><?php echo $idc; ?></td>
									<td><?php echo  $row->customer_acc_no; ?></td>
									<td><?php echo  $row->ciclo; ?></td>									
									<td><?php echo $row->num_identificacion //Identificacion ?></td>
									<td><?php echo $myHelpers->global_lib->get_default_date('', $row->fe_nacimiento); ?></td>
									<td><?php echo $row->estado_civil ?></td>
									<td><?php if ($row->genero == "Femenino") $sexo = "F"; else $sexo = "M"; 
										echo $sexo;
									?></td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo $row->departamento ?></td>
									<td><?php echo $row->municipio ?></td>
									<td><?php echo  $row->direccion_neg; ?></td>
									<td><?php echo $row->customer_address ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<td><?php echo  $row->act_economica; ?></td>
									<?php
										///////// 
										$ru_promotor = $this->Common_model->commonQuery("select u.codigo from users as u where user_id = '$row->user_id' limit 1");
										if ($ru_promotor->num_rows() > 0) {
											$au_promotor_row = $ru_promotor->row();
											$cod_promotor = $au_promotor_row->codigo;
										} else {
											$cod_promotor = "-";
										}
										//////// Fin 
										?>
										<td><?php echo $cod_promotor; ?></td>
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
										<td>
											<?php 
											if($row->id_entrega != NULL &&  $row->id_entrega != 0){
												$d = $this->Common_model->commonQuery("select u.codigo from users as u where user_id = '$row->id_entrega' limit 1");
												if ($d->num_rows() > 0) {
													$u_row = $d->row();
													$u_d = $u_row->codigo;
												}else
													$u_d = "-";

											}else
												$u_d = "No regitrado";									
											
											echo $u_d;
											?>
										</td>
										<td><?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); //$myHelpers->global_lib->get_default_date('', $row->entry_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
										
									<!--<td><?php //echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
									<td><?php //if (!empty($row->fecha_vencimiento)) echo $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento);
									//	else echo '-'; ?></td>-->
									
									<td><?php echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($row->total_monto_pagar - $row->total_amount_deposite) / $row->casignada) . '</strong>';?></td>
									<td>
										<?php
											if (isset($row->loan_date) && !empty($row->loan_date))
												echo mlx_get_lang(date('l', $row->loan_date));
											else
												echo '-';
										?>
										</td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
									<td><?php echo $row->interest_rate; ?></td>
									<td><?php echo  round($row->total_cuotas); ?></td>
									<td><?php echo floatval($row->time_periods) * 30 ?></td>
									<td><?php
									//CALCULAR FRECUENCIA DEL CLIENTE
									if($row->frecuencia == 7) $frecuencia_p = 'Semanal';
									else if ($row->frecuencia == 15) $frecuencia_p = 'Quincenal';
									else if ($row->frecuencia == 30) $frecuencia_p = 'Mensual';
									else $frecuencia_p = 'Anual';

									echo $frecuencia_p ?></td>									
									
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
									<td><?php echo 0;//echo $row->total_monto_pagar - $row->total_amount_deposite ?></td>
									<td>
										<?php
										//Fecha de Cancelacion
										$rcp = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
										if ($rcp->num_rows() > 0) {
											$accp_row = $rcp->row();
											$fecha_cancelacion = $accp_row->payment_date;
											echo $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
										} else {
											echo '-';
										}
										//Fin Fecha Cancelacion
										?>
									</td>
									<td>
										<?php
										if ($fecha_cancelacion > $row->fecha_vencimiento) {
											echo 'Vencido';
										} else {
											echo 'Normal';
										}

										?>
									</td>
									<td><?php 
									if($row->estado_recuperacion == '')
										echo '<span class="label label-default">Normal</span>';
									else{
										if($row->estado_recuperacion == 'Normal')
											$txt = '<span class="label label-default">Normal</span>';
										if($row->estado_recuperacion == 'Arreglo de pago')
											$txt = '<span class="label label-success">Arreglo de pago</span>';
										if($row->estado_recuperacion == 'Cobro Administrativo')
											$txt = '<span class="label label-info">Cobro Administrativo</span>';
										if($row->estado_recuperacion == 'Cobro Extra Judicial')
											$txt = '<span class="label label-warning">Cobro Extra Judicial</span>';
										if($row->estado_recuperacion == 'Saneado')
											$txt = '<span class="label label-danger">Saneado</span>';

										echo $txt;
									}
										
									?></td>
									<td class="action_block clase no-print">
										<a href="<?php $segments = array('ploan', 'invoice', $myHelpers->EncryptClientId($row->loan_id));
											echo site_url($segments); ?>" title="Estado de Cuenta" data-toggle="tooltip" class="btn btn-sm btn-primary" target="_blank"><i class="fa fa-print"></i>
										</a>
									</td>

								</tr>
						<?php 	}
						}	?>




					</tbody>

				</table>

				<table hidden id="example1">
					<thead>
						<tr>
						<th>No.</th>
							<th>No. Client</th>
							<th>No. Prést</th>
							<th>Ciclo</th>
							<th>Identificación</th>
							<th>F. Nacimiento</th>
							<th>Estado Civil</th>
							<th>Sexo</th>
							<th>Nombre del Cliente</th>
							<th>Departamento</th>
							<th>Municipio</th>
							<th>Dirección del Negocio</th>
							<th>Dirección del Domicilio</th>
							<th>Télefono</th>
							<th>Negocio</th>
							<th>Promotor</th>
							<th>Gestor</th>
							<th>U. Desemb.</th>
							<th>F. Aprobacion</th>
							<th>F. Solicitud.</th>
							<th>F. Venci.</th>
							<!--<th>F. Desemb</th>
							<th>Vencimiento</th>-->							
							<th>Mov. Cuota</th>
							<th>Día Pago</th>
							<th>Mont. Des(C$)</th>
							<th>Interés (%)</th>
							<th>Plazo</th>
							<th>Plazo Días</th>
							<th>Frecuencia</th>
							<th>Cuota</th>
							<th>Saldo Actual</th>
							<th>F. Cancelación</th>
							<th>T. Cancelación</th>
							<th>Recuperaciòn</th>
						</tr>
					</thead>
					<tbody>
					<?php if ($query->num_rows() > 0) {
							$cont = 0;
							foreach ($query->result() as $row) {
								$time_periods = floatval(floatval($row->time_periods));
								?>
								<tr>
									<?php
									///////// Validar si cliente existe en tabla customers
									$rc = $this->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$row->num_identificacion'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->customer_ID;
									} else {
									}
									//////// Fin Validar si cliente existe
									$cont++;
									?>
									<td><?php echo $cont;?></td>
									<td><?php echo $idc; ?></td>
									<td><?php echo  $row->customer_acc_no; ?></td>
									<td><?php echo  $row->ciclo; ?></td>									
									<td><?php echo $row->num_identificacion //Identificacion ?></td>
									<td><?php echo $myHelpers->global_lib->get_default_date('', $row->fe_nacimiento); ?></td>
									<td><?php echo $row->estado_civil ?></td>
									<td><?php if ($row->genero == "Femenino") $sexo = "F"; else $sexo = "M"; 
										echo $sexo;
									?></td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo $row->departamento ?></td>
									<td><?php echo $row->municipio ?></td>
									<td><?php echo  $row->direccion_neg; ?></td>
									<td><?php echo $row->customer_address ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<td><?php echo  $row->act_economica; ?></td>
									<?php
										///////// 
										$ru_promotor = $this->Common_model->commonQuery("select u.codigo from users as u where user_id = '$row->user_id' limit 1");
										if ($ru_promotor->num_rows() > 0) {
											$au_promotor_row = $ru_promotor->row();
											$cod_promotor = $au_promotor_row->codigo;
										} else {
											$cod_promotor = "-";
										}
										//////// Fin 
										?>
										<td><?php echo $cod_promotor; ?></td>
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
										<td>
											<?php 
											if($row->id_entrega != NULL &&  $row->id_entrega != 0){
												$d = $this->Common_model->commonQuery("select u.codigo from users as u where user_id = '$row->id_entrega' limit 1");
												if ($d->num_rows() > 0) {
													$u_row = $d->row();
													$u_d = $u_row->codigo;
												}else
													$u_d = "-";

											}else
												$u_d = "No regitrado";									
											
											echo $u_d;
											?>
										</td>
										<td><?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); //$myHelpers->global_lib->get_default_date('', $row->entry_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
										
									<!--<td><?php //echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
									<td><?php //if (!empty($row->fecha_vencimiento)) echo $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento);
									//	else echo '-'; ?></td>-->
									
									<td><?php echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($row->total_monto_pagar - $row->total_amount_deposite) / $row->casignada) . '</strong>';?></td>
									<td>
										<?php
											if (isset($row->loan_date) && !empty($row->loan_date))
												echo mlx_get_lang(date('l', $row->loan_date));
											else
												echo '-';
										?>
										</td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
									<td><?php echo $row->interest_rate; ?></td>
									<td><?php echo  round($row->total_cuotas); ?></td>
									<td><?php echo floatval($row->time_periods) * 30 ?></td>
									<td><?php
									//CALCULAR FRECUENCIA DEL CLIENTE
									if($row->frecuencia == 7) $frecuencia_p = 'Semanal';
									else if ($row->frecuencia == 15) $frecuencia_p = 'Quincenal';
									else if ($row->frecuencia == 30) $frecuencia_p = 'Mensual';
									else $frecuencia_p = 'Anual';

									echo $frecuencia_p ?></td>									
									
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
									<td><?php echo 0;//echo $row->total_monto_pagar - $row->total_amount_deposite ?></td>
									<td>
										<?php
										//Fecha de Cancelacion
										$rcp = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
										if ($rcp->num_rows() > 0) {
											$accp_row = $rcp->row();
											$fecha_cancelacion = $accp_row->payment_date;
											echo $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
										} else {
											echo '-';
										}
										//Fin Fecha Cancelacion
										?>
									</td>
									<td>
										<?php
										if ($fecha_cancelacion > $row->fecha_vencimiento) {
											echo 'Vencido';
										} else {
											echo 'Normal';
										}

										?>
									</td>
									<td><?php 
									if($row->estado_recuperacion == '')
										echo 'Normal';
									else
										echo $row->estado_recuperacion;
									?></td>
								</tr>
						<?php 	}
						}	?>
						<?php
						
						//Comtando sin USO
						/* if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {
								$time_periods = floatval(floatval($row->time_periods));
								?>
								<tr>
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
									<td><?php echo  $row->customer_acc_no; ?></td>
									<td><?php echo  $row->ciclo; ?></td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo  $row->direccion_neg; ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<td><?php echo  $row->act_economica; ?></td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
									<td><?php if (!empty($row->fecha_vencimiento)) echo $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento);
										else echo '-'; ?></td>
									<td>
										<?php
										//Fecha de Cancelacion
										$rcp = $this->Common_model->commonQuery("select * from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
										if ($rcp->num_rows() > 0) {
											$accp_row = $rcp->row();
											$fecha_cancelacion = $accp_row->payment_date;
											echo $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
										} else {
											echo '-';
										}
										//Fin Fecha Cancelacion
										?>
									</td>
									<td>
										<?php
										if ($fecha_cancelacion > $row->fecha_vencimiento) {
											echo 'Vencido';
										} else {
											echo 'Normal';
										}

										?>
									</td>
									<td><?php echo round($row->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($row->total_monto_pagar - $row->total_amount_deposite) / $row->casignada) . '</strong>';?></td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
									<td><?php echo $row->interest_rate; ?></td>
									<td><?php echo  round($row->total_cuotas); ?></td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>

								</tr>
						<?php 	}
						}	*/
						//fIN COMENTADO SIN USO?>




					</tbody>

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
		var nombre = 'Prestamos_Cancelados_';
		var extension = 'xls';
		var exportar = nombre + hoy + extension;

		var table = document.getElementById("example1");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
		elem.setAttribute("href", url);
		elem.setAttribute("download", exportar); // Choose the file name
		return false;
	}
</script>

<script>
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