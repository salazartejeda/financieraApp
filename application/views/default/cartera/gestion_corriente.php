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
			<div class="row no-print" style="display: none;">
				<?php
				$attributes = array('name' => 'add_form_post', 'class' => 'form');
				echo form_open_multipart('cartera/cartera_corriente?id=' . $idusuario, $attributes); ?>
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
					<?php if($this->session->userdata('cart_imprimir') == 'Y'){ ?>
						<a href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
					<?php } ?>
				</div>
				</form>
			</div>
			<div class="row">
				<div class="col-md-12">
					<h3 style="text-align: center;">Cartera Corriente - <?php echo $nombre_usurio_selec ?></h3>
				</div>
			</div>
			<div class="table-responsive">
				<table id="example" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>No.</th>
							<th>No. Cliente</th>
							<th>Día Pago</th>
							<th>Nombre del Cliente</th>
							<th>Dirección del Negocio</th>
							<th>Télefono</th>
							<th>Tipo Negocio</th>
							<th>F. Desemb.</th>
							<th>F. Venci.</th>
							<th>Ult. Pago</th>
							<th>Mov. Cuota</th>
							<th>Monto. Des(C$)</th>
							<th>Cuota Princ.</th>
							<th>Plazo</th>
							<th>Cuota (C$)</th>
							<th>Gestor</th>
							<th>Saldo Actual</th>
							<th>Días Atraso</th>
							<th>Saldo Pendiente</th>
							<th class="no-print">Comentarios</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							$cont = 0;
							$total_desem = 0;
							$total_cuota_p = 0;
							$total_cuota = 0;
							$total_saldo = 0;
							$total_saldo_pen = 0;

							foreach ($query->result() as $row) {

								$outstanding_amount = 0;
								if ($row->emi_type == 'reducing_emi') {
									//No aplica
								} else if ($row->emi_type == 'flat_emi') {
									$time_periods = $row->time_periods;
									$data2 = $myHelpers->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id and deposit_amount > 0
									order by payment_id DESC 
									limit 1");

									if ($data2->num_rows() > 0) {
										$loan_payment_last_row = $data2->row();
										$due_date = $loan_payment_last_row->due_date;
									} else {
										$due_date = $row->loan_date;
									}

									$total_loan_payment_count = $myHelpers->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id and deposit_amount > 0");

									$emi_paid = $total_loan_payment_count->num_rows();

									$p_date = $due_date;

									$e_date = time();
									$datediff = ($e_date - $p_date);
									$due_months = floor($datediff / (60 * 60 * 24 * 30));
									if ($due_months == 0 || $due_months < 0)
										$due_months = 1;

									$next_month = $due_date;

									if ($next_month > time() && $data2->num_rows() > 0)
										$due_months = 1;
									else if ($next_month > time() && $data2->num_rows() == 0)
										$due_months = 0;

									$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $due_months . ' month', $next_month));


									//$next_month = $due_date;
									if ($data2->num_rows() > 0) {
										$next_month = strtotime('+1 month', $due_date);
									} else {
										$next_month = $due_date;
									}

									$next_due_date_after_one = $next_month;

									$p_date = $next_due_date_after_one;
									$e_date = time();
									$datediff = ($e_date - $p_date);

									$due_days = floor($datediff / (60 * 60 * 24));
									$due_days = $due_days - 3;
									if ($due_days < 0)
										$due_days = 0;
									else if ($due_days != 0 || $due_days > 0)
										$due_days = $due_days;

									$EMI = $row->emi_amount;
									$penalty_per_day = (($EMI * $row->penalty) / 100);

									$data3 = $this->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id
									order by payment_id DESC 
									limit 1");
									if ($data3->num_rows() > 0) {
										$loan_payment_last_rows = $data3->row();
										$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
									} else {

										$undeposite_penalty = '0';
									}

									if ($time_periods == $total_loan_payment_count->num_rows()) {
										$EMI = $due_months = 0;
									}


									$today_date = $myHelpers->global_lib->get_default_date('end_date', time());

									$sql = "select * from loan_payments 
									where loan_id = $row->loan_id and due_date > $today_date";
									$advance_payment_month = 0;
									$advance_payment_date = 0;
									$advance_loan_payments_data = $myHelpers->Common_model->commonQuery("$sql");
									if ($advance_loan_payments_data->num_rows() > 0) {
										$advance_payment_month = $advance_loan_payments_data->num_rows();
										foreach ($advance_loan_payments_data->result() as $advance_row) {
											$advance_payment_date = $advance_row->due_date;
										}
									}
									$end_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $time_periods . ' month', $row->loan_date));



									if ($row->emi_type == 'flat_emi') {
										$interestYearly = (($row->principal_amount  * $row->interest_rate) / 100);
										$interestMonthly = ($interestYearly / 12);
									} else {
										$interestYearly = $row->emi_amount * 12;
										$interestMonthly = $row->emi_amount;
									}
									$totalInterest	 = (($row->time_periods) * $interestMonthly);
									$total_amount = $row->principal_amount + $totalInterest;
									$total_amount_deposite  = $row->total_amount_deposite;
									//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;

									$total_amount_to_be_paid = (($row->time_periods) * $row->emi_amount);
									//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;
									$outstanding_amount = round(($total_amount_to_be_paid)  - $total_amount_deposite);

									$saldo_principal = round($row->principal_amount - ($row->principal_amount / $total_amount_to_be_paid * $total_amount_deposite));
								}
						?>
								<?php
								if (isset($row->frecuencia) && !empty($row->frecuencia)) {
									if ($row->frecuencia == 1)
										$pl = 1;
									else if ($row->frecuencia == 7)
										$pl = 4;
									else if ($row->frecuencia == 15)
										$pl = 2;
									else
										$pl = 1;
								} else
									$pl = 0;
								?>

								<!-- Validar Cartera del dia -->
								<?php
								$total_loan_payment_count = $this->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id and deposit_amount > 0");

								$paid_emi_count = $total_loan_payment_count->num_rows();
								////////
								$fr5 = $row->frecuencia;
								if ($fr5 == 1) {
									$sumarsemana = 1;
									$plazosuma = 'days';
									$dias_cuota = 1;
								} else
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

								//Calcular Fecha de Pago
								$transcurrido = time() - $row->loan_date;
								$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
								$cuota_al_dia = $ptranscurridodias / $dias_cuota;
								$cuota_pagada = $total_amount_deposite / $row->casignada;
								$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
								$saldo_pendiente = $cuota_atrasada * $row->casignada;

								if (floor($cuota_pagada) == 0) {
									$sc = 1 * $sumarsemana;
								} else {
									$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
								}
								$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date));
								$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
								//FinCalcular Fecha de Pago


								$fecha_vence = strtotime('+' . $time_periods . ' month', $row->loan_date);
								$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);
								$dias_vencido = floor((time() - $row->fecha_vencimiento) / (60 * 60 * 24));

								if (($diasatraso > 0) && ($dias_vencido <= 0)) {
									$mostrar_cartera_dia = '';
								} else {
									$mostrar_cartera_dia = 'hidden';
								}
								//<!-- Validar Si ya cancelo el prestamo -->
								if (((($time_periods * $pl)  - $emi_paid) > 0) || $undeposite_penalty > 0) {
									$mostrarfila = '';
								} else if (((($time_periods * $pl) - $emi_paid) == 0 && $undeposite_penalty == 0)) {
									$mostrarfila = 'hidden';
								}
								//<!-- Fin Validar Si ya cancelo el prestamo -->
								if (($mostrarfila == '' && $mostrar_cartera_dia == '') || ($mostrar_cartera_dia == '' && $mostrarfila == '')) {
									$mx = '';
									$cont++;
									$total_desem = $total_desem + $row->principal_amount;
									$cuota_p = ($row->principal_amount / $row->total_monto_pagar) * $row->casignada;
									$total_cuota_p = $total_cuota_p + $cuota_p;
									$total_amount_to_be_paiddd = (($row->time_periods) * $row->emi_amount);										
									$outstanding_amounttt = round(($total_amount_to_be_paiddd)  - $total_amount_deposite);
									$total_cuota = $total_cuota + $row->casignada;
									$total_saldo = $total_saldo + $outstanding_amounttt;
									$total_saldo_pen = $total_saldo_pen + $saldo_pendiente;

								} else {
									$mx = 'style="display:none"';
								}
								///////
								//Saldo Pendiente
								$total_undeposited_emi_amount_count = 0;
								$total_emi_count_amount = 0;
								$total_emi_deposite_count_amount = 0;
								$data4 = $this->Common_model->commonQuery("
									select sum(emi_amount) as total_emi_amount,sum(deposit_amount) as total_deposit_amount from loan_payments 
									where loan_payments.loan_id = $row->loan_id and deposit_amount > 0
									");
								if ($data4->num_rows() > 0) {
									$ud_emi_row = $data4->row();
									$ud_emi_row->total_emi_amount;
									$total_undeposited_emi_amount_count += ($ud_emi_row->total_emi_amount - $ud_emi_row->total_deposit_amount);
								}
								//Fin Salado Pendiete
								?>


								<!-- Fin Validar Cartera del dia -->
								<tr <?php echo $mx; ?>>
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
									<td><?php echo $cont; ?></td>
									<td><?php echo $idc ?></td>
									<td>
										<?php
										if (isset($row->loan_date) && !empty($row->loan_date))
											//echo $myHelpers->global_lib->get_default_date('l', $row->loan_date);
											echo mlx_get_lang(date('l', $row->loan_date));
										else
											echo '-';
										?>
									</td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo  $row->direccion_neg; ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<td><?php echo  $row->act_economica; ?></td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
									<td>
										<?php
											//Fecha ultimo Pago
											$rcp = $this->Common_model->commonQuery("select * from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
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

										if (isset($row->frecuencia) && !empty($row->frecuencia)) {
											if ($row->frecuencia == 7)
												$plz = $time_periods * 4;
											else if ($row->frecuencia == 15)
												$plz = $time_periods * 2;
											else
												$plz = $time_periods;
										} else
											$plz = 0;

										if (isset($time_periods) && !empty($time_periods)) {
											//echo ($row->total_emi) . ' - ' . $emi_paid . ' = <strong style="color:red;">' . (($row->total_emi) - $emi_paid) . '</strong>';
											$total_pagar0 = $row->total_monto_pagar;
											echo ($plz) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($total_pagar0 - $row->total_amount_deposite) / $row->casignada) . '</strong>';
										} else echo '-';
										?>
									</td>
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol(($row->principal_amount / $total_pagar0) * $row->casignada) ?></td>

									<?php
									if (isset($row->frecuencia) && !empty($row->frecuencia)) {
										if ($row->frecuencia == 7) {
											$plz = $row->time_periods * 4;
											$pzatraso = 7;
										} else if ($row->frecuencia == 15) {
											$plz = $row->time_periods * 2;
											$pzatraso = 15;
										} else {
											$plz = $row->time_periods;
											$pzatraso = 30;
										}
									} else
										$plz = '-';
									?>
									<td><?php echo  $plz; ?></td>

									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
									<?php
									///////// 
									$rc = $this->Common_model->commonQuery("select * from users where user_id = '$row->asignado'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->codigo;
									} else {
										$idc = 0;
									}
									//////// Fin 
									?>
									<td><?php echo $idc; ?></td>
									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); ?></td>
									<td><?php echo $diasatraso ?></td>
									<td><?php echo $saldo_pendiente; ?></td>
									<td class="no-print"><?php echo $row->cometario_cart_corr; ?>
										<div>
											<a href="#" id="" title="Editar Comentario" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-toggle="tooltip" class="editCome btn btn-xs btn-warning"><i class="fa fa-edit fa-2x"></i></a>
										</div>
									</td>
								</tr>
						<?php 	
						}	?>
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
								<th>Totales</th>								
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_desem);?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_cuota_p); ?></th>
								<th><?php echo "-";?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_cuota); ?></th>
								<th><?php echo "-";?></th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_saldo); ?></th>
								<th>-</th>
								<th><?php echo  $myHelpers->global_lib->moneyFormater($total_saldo_pen); ?></th>
								<th></th>

							</tr>
						</tfoot>
						
				</table>
				<?php 	
						}	?>
			</div>
			<table hidden id="example">
				<thead>
					<tr>
						<th>No. Cliente</th>
						<th>Día Pago</th>
						<th>Nombre del Cliente</th>
						<th>Dirección del Negocio</th>
						<th>Télefono</th>
						<th>Tipo Negocio</th>
						<th>F. Desemb.</th>
						<th>F. Venci.</th>
						<th>Mov. Cuota</th>
						<th>Monto. Des(C$)</th>
						<th>Cuota Princ.</th>
						<th>Plazo</th>
						<th>Cuota (C$)</th>
						<th>Gestor</th>
						<th>Saldo Actual</th>
						<th>Días Atraso</th>
						<th>Saldo Pendiente</th>
					</tr>
				</thead>
				<tbody>
					<?php if ($query->num_rows() > 0) {
						foreach ($query->result() as $row) {

							$outstanding_amount = 0;
							if ($row->emi_type == 'reducing_emi') {
								//No aplica
							} else if ($row->emi_type == 'flat_emi') {
								$time_periods = $row->time_periods;
								$data2 = $myHelpers->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id and deposit_amount > 0
									order by payment_id DESC 
									limit 1");

								if ($data2->num_rows() > 0) {
									$loan_payment_last_row = $data2->row();
									$due_date = $loan_payment_last_row->due_date;
								} else {
									$due_date = $row->loan_date;
								}

								$total_loan_payment_count = $myHelpers->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id and deposit_amount > 0");

								$emi_paid = $total_loan_payment_count->num_rows();

								$p_date = $due_date;

								$e_date = time();
								$datediff = ($e_date - $p_date);
								$due_months = floor($datediff / (60 * 60 * 24 * 30));
								if ($due_months == 0 || $due_months < 0)
									$due_months = 1;

								$next_month = $due_date;

								if ($next_month > time() && $data2->num_rows() > 0)
									$due_months = 1;
								else if ($next_month > time() && $data2->num_rows() == 0)
									$due_months = 0;

								$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $due_months . ' month', $next_month));


								//$next_month = $due_date;
								if ($data2->num_rows() > 0) {
									$next_month = strtotime('+1 month', $due_date);
								} else {
									$next_month = $due_date;
								}

								$next_due_date_after_one = $next_month;

								$p_date = $next_due_date_after_one;
								$e_date = time();
								$datediff = ($e_date - $p_date);

								$due_days = floor($datediff / (60 * 60 * 24));
								$due_days = $due_days - 3;
								if ($due_days < 0)
									$due_days = 0;
								else if ($due_days != 0 || $due_days > 0)
									$due_days = $due_days;

								$EMI = $row->emi_amount;
								$penalty_per_day = (($EMI * $row->penalty) / 100);

								$data3 = $this->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id
									order by payment_id DESC 
									limit 1");
								if ($data3->num_rows() > 0) {
									$loan_payment_last_rows = $data3->row();
									$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
								} else {

									$undeposite_penalty = '0';
								}

								if ($time_periods == $total_loan_payment_count->num_rows()) {
									$EMI = $due_months = 0;
								}


								$today_date = $myHelpers->global_lib->get_default_date('end_date', time());

								$sql = "select * from loan_payments 
									where loan_id = $row->loan_id and due_date > $today_date";
								$advance_payment_month = 0;
								$advance_payment_date = 0;
								$advance_loan_payments_data = $myHelpers->Common_model->commonQuery("$sql");
								if ($advance_loan_payments_data->num_rows() > 0) {
									$advance_payment_month = $advance_loan_payments_data->num_rows();
									foreach ($advance_loan_payments_data->result() as $advance_row) {
										$advance_payment_date = $advance_row->due_date;
									}
								}
								$end_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $time_periods . ' month', $row->loan_date));



								if ($row->emi_type == 'flat_emi') {
									$interestYearly = (($row->principal_amount  * $row->interest_rate) / 100);
									$interestMonthly = ($interestYearly / 12);
								} else {
									$interestYearly = $row->emi_amount * 12;
									$interestMonthly = $row->emi_amount;
								}
								$totalInterest	 = (($row->time_periods) * $interestMonthly);
								$total_amount = $row->principal_amount + $totalInterest;
								$total_amount_deposite  = $row->total_amount_deposite;
								//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;

								$total_amount_to_be_paid = (($row->time_periods) * $row->emi_amount);
								//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;
								$outstanding_amount = round(($total_amount_to_be_paid)  - $total_amount_deposite);

								$saldo_principal = round($row->principal_amount - ($row->principal_amount / $total_amount_to_be_paid * $total_amount_deposite));
							}
					?>
							<?php
							if (isset($row->frecuencia) && !empty($row->frecuencia)) {
								if ($row->frecuencia == 7)
									$pl = 4;
								else if ($row->frecuencia == 15)
									$pl = 2;
								else
									$pl = 1;
							} else
								$pl = 0;
							?>

							<!-- Validar Cartera del dia -->
							<?php
							$total_loan_payment_count = $this->Common_model->commonQuery("
									select * from loan_payments 
									where loan_payments.loan_id = $row->loan_id and deposit_amount > 0");

							$paid_emi_count = $total_loan_payment_count->num_rows();
							////////
							$fr5 = $row->frecuencia;
							if ($fr5 == 7) {
								$sumarsemana = 1;
								$plazosuma = 'week';
							} else if ($fr5 == 15) {
								$sumarsemana = 2;
								$plazosuma = 'week';
							} else {
								$sumarsemana = 1;
								$plazosuma = 'month';
							}
							////////////////////////////

							//Calcular Fecha de Pago
							$transcurrido = time() - $row->loan_date;
							$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
							if ($paid_emi_count == 0) {
								$sc = 1 * $sumarsemana;
							} else {
								$sc = ($paid_emi_count + 1) * $sumarsemana;
							}
							$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date));
							$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
							//FinCalcular Fecha de Pago


							$fecha_vence = strtotime('+' . $time_periods . ' month', $row->loan_date);
							$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);
							$dias_vencido = floor((time() - $row->fecha_vencimiento) / (60 * 60 * 24));

							if (($diasatraso > 0) && ($dias_vencido <= 0)) {
								$mostrar_cartera_dia = '';
							} else {
								$mostrar_cartera_dia = 'hidden';
							}
							//<!-- Validar Si ya cancelo el prestamo -->
							if (((($time_periods * $pl)  - $emi_paid) > 0) || $undeposite_penalty > 0) {
								$mostrarfila = '';
							} else if (((($time_periods * $pl) - $emi_paid) == 0 && $undeposite_penalty == 0)) {
								$mostrarfila = 'hidden';
							}
							//<!-- Fin Validar Si ya cancelo el prestamo -->
							if (($mostrarfila == '' && $mostrar_cartera_dia == '') || ($mostrar_cartera_dia == '' && $mostrarfila == '')) {
								$mx = '';
							} else {
								$mx = 'style="display:none"';
							}
							///////
							?>


							<!-- Fin Validar Cartera del dia -->
							<tr <?php echo $mx; ?>>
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
								<td><?php echo $idc ?></td>
								<td>
									<?php
									if (isset($row->loan_date) && !empty($row->loan_date))
										//echo $myHelpers->global_lib->get_default_date('l', $row->loan_date);
										echo mlx_get_lang(date('l', $row->loan_date));
									else
										echo '-';
									?>
								</td>
								<td><?php echo  ucfirst($row->customer_name); ?></td>
								<td><?php echo  $row->direccion_neg; ?></td>
								<td><?php echo  $row->customer_mobile; ?></td>
								<td><?php echo  $row->act_economica; ?></td>
								<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
								<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->fecha_vencimiento); ?></td>
								<td>
									<?php

									if (isset($row->frecuencia) && !empty($row->frecuencia)) {
										if ($row->frecuencia == 7)
											$plz = $time_periods * 4;
										else if ($row->frecuencia == 15)
											$plz = $time_periods * 2;
										else
											$plz = $time_periods;
									} else
										$plz = 0;

									if (isset($time_periods) && !empty($time_periods)) {
										//echo ($row->total_emi) . ' - ' . $emi_paid . ' = <strong style="color:red;">' . (($row->total_emi) - $emi_paid) . '</strong>';
										$total_pagar0 = $row->total_monto_pagar;
										echo ($plz) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite / $row->casignada) . ' = <strong style="color:red;">' . $this->global_lib->moneyFormaterWithoutSymbol(($total_pagar0 - $row->total_amount_deposite) / $row->casignada) . '</strong>';
									} else echo '-';
									?>
								</td>
								<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
								<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol(($row->principal_amount / $total_pagar0) * $row->casignada) ?></td>

								<?php
								if (isset($row->frecuencia) && !empty($row->frecuencia)) {
									if ($row->frecuencia == 7)
										$plz = $row->time_periods * 4;
									else if ($row->frecuencia == 15)
										$plz = $row->time_periods * 2;
									else
										$plz = $row->time_periods;
								} else
									$plz = '-';
								?>
								<td><?php echo  $plz; ?></td>

								<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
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
								<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); ?></td>
								<td><?php echo $diasatraso ?></td>
								<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($undeposite_penalty); ?></td>
							</tr>
					<?php 	}
					}	?>
				</tbody>
			</table>
		</div>
	</div><!-- /.box -->

	<!-- /.row -->

</section><!-- /.content -->