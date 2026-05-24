<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");


$fil = 'fecha';
if (isset($_POST['submit'])) {
	//$loan_type = $_POST['loan_type'];
	$fil = $filt;
}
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
			<?php echo mlx_get_lang("Lista de Fiadores"); ?>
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

				<!-- ///////////////////////////// -->
				<?php
				$attributes = array('name' => 'manage_form_post', 'class' => 'form');
				echo form_open_multipart('ploan/manage', $attributes); ?>
				<!--<div class="row">
					<div class="col-md-12">
						<div class="row">
						<div class="col-md-3">
									<label for="user_list"><?php echo mlx_get_lang('Seleccionar Gestor'); ?></label>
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
							<div class="col-sm-4">
							<input type="radio" name="filtro" <?php  if ($fil == 'fecha') echo 'checked="checked"'; ?> value="fe_cancelacion" id="filtro" class="filtro"><label for="dia">&nbsp;&nbsp;Fecha de Vencimiento</label>
							<input type="radio" name="filtro" <?php  if ($fil == 'dia') echo 'checked="checked"'; ?> value="dia_semana" id="filtro" class="filtro" ><label for="dia">&nbsp;&nbsp;Dia de Semana</label>
							
								

									<div class="form-group specific_date_container" style="<?php if ($fil != 'fecha') echo 'display:none;'; ?>width:70%;" >

									<div class="input-group">

										<div class="input-group-addon">

											<i class="fa fa-calendar"></i>

										</div>

										<input type="text" class="form-control pull-right" id="reservation" name="loan_dates" value="<?php if (isset($_POST['loan_dates'])) echo $_POST['loan_dates'];
																																		else {
																																			echo $myHelpers->global_lib->get_default_date('', time()) . ' - ' . $myHelpers->global_lib->get_default_date('', time());
																								} ?>">

									</div>
									</div>
									<div class="div_select" style="<?php if ($fil != 'dia') echo 'display:none;'; ?>width:70%;">
										<select class="form-control select2" style="width: 100%;" id="semana_list" name="semana_list" data-id="semana" data-type="att">
											<option value="0">Seleccionar --</option>	
											<option value="Lunes" <?php if(isset($valor) && $valor == "Lunes") echo "Selected"; ?>>Lunes</option>
											<option value="Martes" <?php if(isset($valor) && $valor == "Martes") echo "Selected"; ?>>Martes</option>
											<option value="Miercoles" <?php if(isset($valor) && $valor == "Miercoles") echo "Selected"; ?>>Miercoles</option>
											<option value="Jueves" <?php if(isset($valor) && $valor == "Jueves") echo "Selected"; ?>>Jueves</option>
											<option value="Viernes" <?php if(isset($valor) && $valor == "Viernes") echo "Selected"; ?>>Viernes</option>
											<option value="Sabado" <?php if(isset($valor) && $valor == "Sabado") echo "Selected"; ?>>Sabado</option>
											<option value="Domingo" <?php if(isset($valor) && $valor == "Domingo") echo "Selected"; ?>>Domingo</option>
										</select>										
									</div>									

							</div>
							
						</div>
					</div>
					
				</div>
				</form>-->
				<div class="row no-print">
					<div class="col-md-12 text-center">
								<!--<input type="submit" class="btn btn-primary" name="submit" value="Generar">-->
								<?php if($this->session->userdata('prest_exp') == 'Y'){echo '<a  id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>';}?>
								<!--<a  id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>-->
					</div>
				</div>

				<div class="no-print">
					<table id="example">
						<thead>
							<tr>
								<th>No.</th>
								<th>Nombres del Fiador</th>
								<th>Identificación</th>
								<th>Genero</th>
								<th>Celular</th>
								<th>Direccion</th>
								<th>No. Cliente</th>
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
								<!--<th>Promotor</th>
								<th>Gestor</th>
								<th>U. Desemb.</th>-->
								<th>F. Aprobacion</th>
								<th>F. Solicitud.</th>
								<th>F. Venci.</th>
								<th>Mov. Cuota</th>
								<th>Día Pago</th>
								<th>Monto. Des(C$)</th>
								<th>Interes %</th>
								<th>Plazo</th>
								<th>Plazo Días</th>
								<th>Frecuencia</th>
								<th>Cuota (C$)</th>
								<th>Saldo Princ.</th>
								<th>Saldo Actual</th>
								<th>Saldo pendiente</th>
								<th>Días de atraso</th>
								<th>Recuperaciòn</th>
								<!--<th>Pagar Cuota</th>
								<th>Acción</th>-->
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
										///////// Validar si cliente existe en tabla customers
										$rc = $myHelpers->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$row->num_identificacion'");
										if ($rc->num_rows() > 0) {
											$acc_row = $rc->row();
											$NoCliente = $acc_row->customer_ID;
										} else {
											$NoCliente = "Error! No tiene asignado No. CLiente";
										}
										//////// Fin Validar si cliente existe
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
									<?php 
									//Extraer datos de los fiadores
									$Query_Fiador = $this->Common_model->commonQuery("select * from fiadores where id_fiador = $row->fiador");
									if($Query_Fiador->num_rows() > 0)
									{
										$rowFiador = $Query_Fiador->row();
									}
									?>
									<tr>
										<td><?php echo $cont;?></td>
										<td><?php echo $rowFiador->nombres;?></td>
										<td><?php echo $rowFiador->cedula;?></td>
										<td><?php echo $rowFiador->genero;?></td>
										<td><?php echo $rowFiador->celular;?></td>
										<td><?php echo $rowFiador->direccion;?></td>
										<td><?php echo $NoCliente ?></td>
										<td><?php echo $row->customer_ID //No. Prestamo ?></td>
										<td><?php echo $row->ciclo //Ciclo ?></td>
										<td><?php echo $row->num_identificacion //Identificacion ?></td>
										<td><?php echo $myHelpers->global_lib->get_default_date('', $row->fe_nacimiento); ?></td>
										<td><?php echo $row->estado_civil ?></td>
										<td><?php echo $sexo ?></td>
										<td><?php echo $row->customer_name ?></td>
										<td><?php echo $row->departamento ?></td>
										<td><?php echo $row->municipio ?></td>
										<td><?php echo $row->direccion_neg ?></td>
										<td><?php echo $row->customer_address ?></td>
										<td><?php echo $row->customer_mobile ?></td>
										<td><?php echo $row->act_economica ?></td>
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
									   <!--<td><?php echo $cod_promotor; ?></td>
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
										</td>-->
										<td><?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); //$myHelpers->global_lib->get_default_date('', $row->entry_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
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
										</div>
										<td><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
										<td><?php $it = $row->interest_rate; echo  $it; ?></td>
										<td><?php echo round($row->total_cuotas) ?></td>
										<td><?php echo (floatval($row->time_periods) * 30);// echo $row->time_periods * 30 ?></td>
										<td><?php echo $frecuencia_p ?></td>
										<td><?php echo  $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
										<td><?php echo round($row->principal_amount - ($row->principal_amount / $row->total_monto_pagar * $row->total_amount_deposite),2);?></td>
										<td><?php echo $row->total_monto_pagar - $row->total_amount_deposite ?></td>
										<td><?php if ($saldo_pendiente < 0) echo 0.00; else echo $saldo_pendiente ?></td>
										<td><?php if ($diasatraso < 0 ) echo 0; else echo $diasatraso; ?></td>
										<td><?php
												if($diasatraso <= 0) 
													$txt = '<span class="label label-default">Normal</span>';
												if($diasatraso >= 1 && $diasatraso <=30) 
													$txt = '<span class="label label-success">Arreglo de pago</span>';
												if($diasatraso >= 31 && $diasatraso <= 90) 
													$txt = '<span class="label label-info">Cobro Administrativo</span>';
												if($diasatraso >= 91 && $diasatraso <= 300)
													$txt = '<span class="label label-warning">Cobro Extra Judicial</span>';
												if($diasatraso >= 301)
													$txt = '<span class="label label-danger">Saneado</span>';
												
												echo $txt;
										?>
										
										</td>
										
										<?php 
										$data3 = $this->Common_model->commonQuery("
										select * from reducing_balance_loan_payments rblp 
										where rblp.loan_id = $row->loan_id
										order by rblp_id DESC 
										limit 1");
										if ($data3->num_rows() > 0) {
											$loan_payment_last_rows = $data3->row();
											$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
											$outstanding_amount = $loan_payment_last_rows->end_month_outstanding;
											} else {
				
												$undeposite_penalty = '0';
											}
										?>
										<!--<td>
											<?php
											$cuota_pagadas = floor($row->total_amount_deposite / $row->casignada);
											if (((( floatval($row->time_periods) * $row->total_cuotas)  - $cuota_pagadas) > 0) || $undeposite_penalty > 0) {
											?>
												<a class="pay_now_model btn bg-olive btn-sm" data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-emi_type="<?php echo $row->emi_type; ?>" href="#" title="<?php echo mlx_get_lang("Pay Now"); ?>"><i class="fa fa-credit-card fa-2x"></i></a>
											<?php } else if (((($row->time_periods * $row->total_cuotas) - $cuota_pagadas) == 0 && $undeposite_penalty == 0)) {
												echo '<span style="color:red;">Cancelado</span>';
											} ?>
										</td>-->


										<!--<td class="action_block clase">
										<?php if($this->session->userdata('prest_imprimir') == 'Y'){ ?>
											<a href="<?php $segments = array('report', 'plan_pago', $myHelpers->EncryptClientId($row->customer_ID));
														echo site_url($segments); ?>" title="Plan de Pago" data-toggle="tooltip" class="btn btn-sm btn-default" target="_blank">PP</a>
														
											<a href="<?php $segments = array('ploan', 'invoice', $myHelpers->EncryptClientId($row->loan_id));
														echo site_url($segments); ?>" title="Estado de Cuenta" data-toggle="tooltip" class="btn btn-sm btn-primary"><i class="fa fa-print"></i></a>
										<?php }?>											

											<a href="<?php $segments = array('ploan', 'add_new', $myHelpers->EncryptClientId($row->customer_ID));
														echo site_url($segments).'?cid=ver'; ?>" title="Administrar Garantia" data-toggle="tooltip" class="btn btn-sm btn-default" target="_blank"><strong>G</strong></i></a>
											
										<?php if($this->session->userdata('prest_eliminar') == 'Y'){ ?>
											<?php if ($this->session->userdata('user_type') == 'admin') { ?>
												<a href="<?php $segments = array('ploan', 'delete_loan', $myHelpers->EncryptClientId($row->loan_id),$myHelpers->EncryptClientId($row->customer_ID));
															echo site_url($segments); ?>" title="<?php echo mlx_get_lang("Delete"); ?>" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
											<?php }
											} ?>
											<?php if ($this->session->userdata('user_type') == 'admin') { ?>
													<a href="<?php $segments = array('ploan', 'edit', $myHelpers->EncryptClientId($row->loan_id), $myHelpers->EncryptClientId($row->customer_ID));
																echo site_url($segments); ?>" title="Cambiar Condiciones" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>
												<?php } ?>
												<?php if ($this->session->userdata('user_type') == 'admin') { ?>
													--<a href="<?php $segments = array('customer', 'mover', $myHelpers->EncryptClientId($row->loan_id), $myHelpers->EncryptClientId($row->customer_ID));
																echo site_url($segments); ?>" title="Mover Cliente" data-toggle="tooltip" class="btn btn-sm btn-primary"><i class="fa fa-share-square-o fa-2x"></i></a>-->
													<!--<a class="move_sucu btn btn-sm btn-primary" data-toggle="tooltip" data-id="<?php echo $row->num_identificacion; ?>" href="#" title="<?php echo "Mover Cliente"; ?>"><i class="fa fa-share-square-o fa-2x"></i></a>--
												<?php } ?>
										</td>	-->
									</tr>
						<?php }//else {} 	}
						?>
						</tbody>
						<tfoot style="display:none">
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
				<table hidden id="CampoPrint" class="table-responsive">
						<thead>
							<tr>
								<th>No.</th>
								<th>Nombres del Fiador</th>
								<th>Identificación</th>
								<th>Genero</th>
								<th>Celular</th>
								<th>Direccion</th>
								<th>No. Cliente</th>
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
								<!--<th>Promotor</th>
								<th>Gestor</th>
								<th>U. Desemb.</th>-->
								<th>F. Aprobacion</th>
								<th>F. Solicitud.</th>
								<th>F. Venci.</th>
								<th>Mov. Cuota</th>
								<th>Día Pago</th>
								<th>Monto. Des(C$)</th>
								<th>Interes %</th>
								<th>Plazo</th>
								<th>Plazo Días</th>
								<th>Frecuencia</th>
								<th>Cuota (C$)</th>
								<th>Saldo Princ.</th>
								<th>Saldo Actual</th>
								<th>Saldo pendiente</th>
								<th>Días de atraso</th>
								<th>Recuperaciòn</th>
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
										///////// Validar si cliente existe en tabla customers
										$rc = $myHelpers->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$row->num_identificacion'");
										if ($rc->num_rows() > 0) {
											$acc_row = $rc->row();
											$NoCliente = $acc_row->customer_ID;
										} else {
											$NoCliente = "Error! No tiene asignado No. CLiente";
										}
										//////// Fin Validar si cliente existe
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
									<?php 
									//Extraer datos de los fiadores
									$Query_Fiador = $this->Common_model->commonQuery("select * from fiadores where id_fiador = $row->fiador");
									if($Query_Fiador->num_rows() > 0)
									{
										$rowFiador = $Query_Fiador->row();
									}
									?>
									<tr>
										<td><?php echo $cont;?></td>
										<td><?php echo $rowFiador->nombres;?></td>
										<td><?php echo $rowFiador->cedula;?></td>
										<td><?php echo $rowFiador->genero;?></td>
										<td><?php echo $rowFiador->celular;?></td>
										<td><?php echo $rowFiador->direccion;?></td>
										<td><?php echo $NoCliente ?></td>
										<td><?php echo $row->customer_ID //No. Prestamo ?></td>
										<td><?php echo $row->ciclo //Ciclo ?></td>
										<td><?php echo $row->num_identificacion //Identificacion ?></td>
										<td><?php echo $myHelpers->global_lib->get_default_date('', $row->fe_nacimiento); ?></td>
										<td><?php echo $row->estado_civil ?></td>
										<td><?php echo $sexo ?></td>
										<td><?php echo $row->customer_name ?></td>
										<td><?php echo $row->departamento ?></td>
										<td><?php echo $row->municipio ?></td>
										<td><?php echo $row->direccion_neg ?></td>
										<td><?php echo $row->customer_address ?></td>
										<td><?php echo $row->customer_mobile ?></td>
										<td><?php echo $row->act_economica ?></td>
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
										<!--<td><?php echo $cod_promotor; ?></td>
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
										</div>-->
										<td><?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion); //$myHelpers->global_lib->get_default_date('', $row->entry_date); ?></td>
										<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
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
										<td><?php echo round($row->total_cuotas) ?></td>
										<td><?php echo $row->time_periods * 30 ?></td>
										<td><?php echo $frecuencia_p ?></td>
										<td><?php echo  $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
										<td><?php echo round($row->principal_amount - ($row->principal_amount / $row->total_monto_pagar * $row->total_amount_deposite),2);?></td>
										<td><?php echo $row->total_monto_pagar - $row->total_amount_deposite ?></td>
										<td><?php if ($saldo_pendiente < 0) echo 0.00; else echo $saldo_pendiente ?></td>	
										<td><?php if ($diasatraso < 0 ) echo 0; else echo $diasatraso; ?></td>
										<td><?php
												if($diasatraso <= 0) 
													$txt = '<span class="label label-default">Normal</span>';
												if($diasatraso >= 1 && $diasatraso <=30) 
													$txt = '<span class="label label-success">Arreglo de pago</span>';
												if($diasatraso >= 31 && $diasatraso <= 90) 
													$txt = '<span class="label label-info">Cobro Administrativo</span>';
												if($diasatraso >= 91 && $diasatraso <= 300)
													$txt = '<span class="label label-warning">Cobro Extra Judicial</span>';
												if($diasatraso >= 301)
													$txt = '<span class="label label-danger">Saneado</span>';
												
												echo $txt;
										?>										
										</td>
									</tr>
						<?php }//else {} 	}
						?>
						</tbody>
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
		var nombre = 'Lista de Prestamo';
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
				,
				{
					"orderable": false,
					"targets": 16
				},
				{
					"orderable": false,
					"targets": 17
				},
				{
					"orderable": false,
					"targets": 18
				},
				{
					"orderable": false,
					"targets": 19
				},
				{
					"orderable": false,
					"targets": 20
				},
				{
					"orderable": false,
					"targets": 21
				},
				{
					"orderable": false,
					"targets": 22
				},
				{
					"orderable": false,
					"targets": 23
				},
				{
					"orderable": false,
					"targets": 24
				},
				{
					"orderable": false,
					"targets": 25
				},
				{
					"orderable": false,
					"targets": 26
				},
				{
					"orderable": false,
					"targets": 27
				},
				{
					"orderable": false,
					"targets": 28
				},
				{
					"orderable": false,
					"targets": 29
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