<style type="text/css">
	

	@media print {
		.off_cus_copy_text {
			color: red;
		}

		.content-wrapper {
			width: 100%;
			font-size: 75%;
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
		div table {
			font-size: 75%;
		}
	}
</style>
<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<?php
//carga directa de la vista estado de cuenta
if ($customer_loan_detail->num_rows() > 0) {
	$row = $customer_loan_detail->row();

	$loan_id = $row->loan_id;
	$customer_ID  =  $row->customer_ID;
	$customer_name = $row->customer_name;
	$customer_address = $row->customer_address;
	$municipio = $row->municipio;
	$barrio = $row->barrio;
	$negocio = $row->act_economica;
	$identificacion = $row->num_identificacion;
	$customer_mobile = $row->customer_mobile;
	$id_asig = $row->asignado;
	$customer_acc_no = $row->customer_acc_no;
	$principal_amount = $row->principal_amount;
	$frecuencia = $row->frecuencia;
	$file_charge = $row->file_charge;
	$seguro = $row->file_charge;
	$mvalor = $row->mvalor;
	$penalty = $row->penalty;
	$interest_rate = $row->interest_rate;
	$montoDepositado = $row->total_amount_deposite;
	$net_amount = $row->net_amount;
	$time_periods = ($row->time_periods);
	$cuota = $row->casignada;
	$ciclo = $row->ciclo;
	$loan_type = $row->loan_type;
	$loan_date = $row->loan_date;
	$fecha_aprobacion = $row->fe_aprobacion;
	$emi_amount = $row->emi_amount;
	$guarantor1 = $row->guarantor1;
	$guarantor2 = $row->guarantor2;
	$photo_url = $row->customer_photo_proof;
	$total_amount_deposite = $row->total_amount_deposite;
	$total_monto_pagar = $row->total_monto_pagar;
	$total_intereses = $row->total_intereses;
	$fecha_vencimiento = $row->fecha_vencimiento;
	$comentarios = $row->observaciones;
	$direccion_negocio = $row->direccion_neg;
	$fe_primer_cuota = $row->fecha_primer_cuota;
	$saldo_pendienteNC = $row->saldo_pendiente;
} else {
	$customer_name = '';
	$customer_address = '';
	$customer_mobile = '';
	$customer_acc_no = '';
	$principal_amount = '';
	$file_charge = 0;
	$penalty = 0;
	$interest_rate = 0;
	$net_amount = 0;
	$time_periods = 0;
	$loan_type = '';
	$emi_amount = 0;
	$loan_date = '';
	$total_amount_deposite = 0;
	$emi_type = 'Flat';
	$direccion_negocio = '';
	$saldo_pendienteNC = 0;
}

/*$total_loan_payment_count = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0");*/

$total_loan_payment_count = $this->Common_model->commonQuery("
				select * from recibos
				where id_loan = $loan_id");



$paid_emi_count = $total_loan_payment_count->num_rows();
$cuota_depositadas = floor($total_amount_deposite / $cuota);
//$cuota_pagada = $row->total_amount_deposite / $row->casignada;


$total_amount = $total_monto_pagar;
//$total_amount = ($time_periods * $emi_amount);
$totalInterest	 = $total_intereses;


if (!isset($page_header)) $page_header = "Estado de Cuenta";
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<!-- <h1> <?php echo mlx_get_lang("Invoice"); ?> </h1>-->
		<!--<h1>Estado de Cuenta</h1>-->
	</section>

	<!-- Main content -->
	<section class="content">
		<div class="invoice">
			<!-- title row -->
			<div class="row">
				<div class="col-xs-12">
					<h2 style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);" class="page-header"><?php if (isset($company_title) && !empty($company_title)) echo $company_title;
																														else echo '&nbsp;'; ?></h2>

					<h2 class="page-header">
						<?php echo $page_header; ?>
						<small class="pull-right"><?php echo mlx_get_lang("Date"); ?>: <?php echo $myHelpers->global_lib->get_default_date('', time()); ?></small>
					</h2>
				</div><!-- /.col -->
			</div>
			<!-- info row -->
			<div class="row invoice-info">
            <div class="col-xs-4">
				
							<h5><strong><?php echo mlx_get_lang("Customer Details"); ?></strong></h5>
							<hr>
							<address>
								<?php /* if(isset($photo_url) && !empty($photo_url)) { ?>
									<img src="<?php echo base_url().'uploads/customer/'.$photo_url; ?>" height="150" width="150"><br>
								<?php } */?>
								<?php 
								$rc = $this->Common_model->commonQuery("select * from clientes where num_identificacion ="."'".$identificacion."'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->customer_ID;
									} ?>
								<strong><?php echo 'No.Cliente: '; ?></strong><?php echo $idc; ?><br>
								<strong><?php echo $customer_name; ?></strong><br>
								<strong><?php echo mlx_get_lang("Phone"); ?>:</strong> <?php echo $customer_mobile; ?><br>
								<strong>Dir. </strong><?php echo $direccion_negocio; ?><br>
								<strong>Negocio: </strong><?php echo $negocio; ?><br>

								</address>
			</div>			 
					
			<div class="col-xs-8">
				<?php 
				if ($frecuencia == 1) {
					$CantPagos = floatval($time_periods) * 22;
					$frec = 'Diario';
					$fpago = '1';
					$sumarsemana = 1;
					$plazosuma = 'days';
					$plazoFrec = $CantPagos . ' dias';
					$dias_cuota = 1;
				}
				else if ($frecuencia == 7) {
					$CantPagos = floatval($time_periods) * 4;
					$frec = 'Semanal';
					$fpago = '1';
					$sumarsemana = 1;
					$plazosuma = 'week';
					$plazoFrec = $CantPagos . ' semanas';
					$dias_cuota = 7;
				} else if ($frecuencia == 15) {
					$CantPagos = $time_periods * 2;
					$frec = 'Quincenal';
					$fpago = '2';
					$sumarsemana = 2;
					$plazosuma = 'week';
					$plazoFrec = $CantPagos . ' quincenas';
					$dias_cuota = 14;
				} else {
					$CantPagos = $time_periods;
					$frec = 'Mensual';
					$fpago = '4';
					$sumarsemana = 1;
					$plazosuma = 'week';
					$plazoFrec = $CantPagos . ' meses';
					$dias_cuota = 22;
				}

				if($frecuencia == 1){
					$feCuota = strtotime('-' . $fpago . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
					$primera_cuota = strtotime('+'.$fpago.' days', $feCuota);
				}else{
					$primera_cuota = strtotime('+'.$fpago.' week', $loan_date);
				}

				//$primera_cuota = strtotime('+'.$fpago.' week', $loan_date);



				if (floor($cuota_depositadas) == 0) {
					$sc = 1 * $sumarsemana;
				} else {
					$sc = (floor($cuota_depositadas) + 1) * $sumarsemana;
				}
				$diasValidosAtrasados = 0;
				$dias_noCuentan = 0;
				if($frecuencia == 1){					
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
					$diasatraso = $diasValidosAtrasados - $cuota_depositadas;
					//Fin validar
				}else{
					$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
					$ContadorPagos = 1;					
					$fechaPaga = $row->loan_date;
					//Se valida dias feriados
					for($s = 0; $ContadorPagos <= $CantPagos; $s++){
						$fer = 0;
						$fechaPaga = strtotime('+'.$fpago.' week', $fechaPaga);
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
				//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_date)) / (60 * 60 * 24));

				/*$amortizacion = $principal_amount / $CantPagos;
				$interss = ($principal_amount * ($interest_rate / 100)) / 4;
				$cuota = $amortizacion + $interss;

				$Totlainterss = (($principal_amount * ($interest_rate / 100)) / 4) * $CantPagos;*/
				//$cuota = $totalInterest /$CantPagos;

				?>
				<?php
				//Validar Fecha proxima Cuota									
				/*if($frecuencia == 1){										
					$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
				}else{										
					$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date);
				}
				//Validacion dias Feriados
				$diasFEriados = 0;
				$fe_hoy_f = $this->global_lib->get_default_date("", time());
				$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
				foreach ($query2->result() as $row2) {
					if($row2->fecha < $fe_hoy && $row2->fecha > $ProxPago){
						$diasFEriados = $diasFEriados +1;
					}
				}
				
				$diasatraso = $diasatraso - $diasFEriados;*/
				if($diasatraso > 0)
					$diasatraso = ceil($diasatraso);
				?>
				<div>
					<h5 class="text-center"><strong>Detalles del Prestamo</strong></h5>
				</div>
				<hr>
				<div class="col-xs-4">
					<b>No.Prestamo: </b> <?php echo $customer_acc_no; ?><br>
					<b>No.Ciclo: </b> <?php echo $ciclo; ?><br>
					<!--<b><?php echo mlx_get_lang("Account Opening Date"); ?>:</b> <?php echo $myHelpers->global_lib->get_default_date('', $loan_date); ?><br>-->

					<b><?php echo mlx_get_lang("Account Opening Date"); ?>:</b> <?php echo $myHelpers->global_lib->get_default_date('', $fecha_aprobacion); ?></br>
					<!--<b><?php echo mlx_get_lang("Loan Type"); ?>:</b> <?php echo ucfirst($loan_type); ?><br>-->
					<!--<b><?php echo mlx_get_lang("EMI Type"); ?>:</b> <?php echo $emi_label; ?><br>-->
					<b>Monto Desembolso: </b> <?php echo $this->global_lib->moneyFormater($principal_amount); ?></br>
					<?php if($saldo_pendienteNC > 0){?>
						<b><strong>NC prestamo anterior</strong> : </b> <?php if(isset($saldo_pendienteNC) && !empty($saldo_pendienteNC)) echo $this->global_lib->moneyFormater($saldo_pendienteNC);?><br>
						<b><strong>Monto Entregado</strong> : </b> <?php echo $this->global_lib->moneyFormater($principal_amount - $saldo_pendienteNC);?><br>
                	 <?php }?>
					<b>Tasa Mensual: </b> <?php echo $interest_rate . ' %'; ?><br>
					<b>Intereses a Pagar: </b> <?php echo $this->global_lib->moneyFormater($totalInterest); ?><br>
					

				</div>
				<div class="col-xs-4">
				<b>Total a pagar: </b> <?php $total_pagar0 = $total_monto_pagar;
											echo $this->global_lib->moneyFormater($total_pagar0); ?><br>
					<b>Gestor: </b> <?php
									$rc = $this->Common_model->commonQuery("select * from users where user_id = " . "'" . $id_asig . "'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$codigo_asig = $acc1_row->codigo;
										$nom_asin = explode(" ", $acc1_row->nombres);
										$ape_asin = explode(" ", $acc1_row->apellidos);
									}
									echo $codigo_asig . ' ' . $nom_asin[0] . ' ' . $ape_asin[0]; ?><br>
					<b><?php echo mlx_get_lang("Account End Date"); ?>:</b>
					<?php
					echo $myHelpers->global_lib->get_default_date("",$fecha_vencimiento);
					//echo $myHelpers->global_lib->get_default_date("",$primera_cuota);
					//echo $end_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $time_periods . ' month', $loan_date));
					?><br>
					<b>Frecuencia: </b> <?php echo $frec; ?><br>
					<b>Dia de pagos:</b> <?php
					if($frecuencia == 1){
						echo $row->cobranza;

					}else{
						echo mlx_get_lang(date('l', strtotime('+' . $fpago . ' week', $loan_date))); 
					}
					 
					 
					 ?><br>
					<b>Valor de cuota: </b> <?php echo $this->global_lib->moneyFormater($cuota); ?><br>

					<b>Dia(s) de atraso: </b><?php if($diasatraso < 0) echo '0'; else echo $diasatraso; ?><br>
					

				</div>
				<div class="col-xs-4">
					<?php 
						$res_lp = $this->Common_model->commonQuery("select sum(deposit_amount) as t_depositado, sum(mv) as t_mv, sum(seguro) as t_seguro, sum(principal) as t_principal, sum(interes) as t_interes from loan_payments 
						where loan_payments.loan_id = $loan_id and deposit_amount > 0");
						$row_res_lp = $res_lp->row();
						$s_p = $principal_amount - $row_res_lp->t_principal;
						$s_i = ($total_intereses) - $row_res_lp->t_interes;
						$s_s = $seguro - $row_res_lp->t_seguro;
						$s_mv = $mvalor - $row_res_lp->t_mv;
						//$total_abonado_hoy = $row_res_lp->t_depositado;
					
					?>
					<b>Plazo:</b> <?php echo $plazoFrec; ?><br>
					<b>Total Abonado: </b><?php echo $this->global_lib->moneyFormater($montoDepositado); ?><br>
					<b>Saldo Principal: </b><?php echo $this->global_lib->moneyFormater($s_p); ?><br>
					<b>Saldo de Intereses:</b> <?php echo $this->global_lib->moneyFormater($s_i); ?><br>
					<b>Saldo MV: </b><?php echo $this->global_lib->moneyFormater($s_mv); ?><br>
					<b>Saldo Total: </b><?php echo $this->global_lib->moneyFormater($total_monto_pagar - $montoDepositado); ?><br>
					<b>Saldo Seguro: </b><?php echo $this->global_lib->moneyFormater($s_s); ?><br>
				</div>
			</div>

			</div>

			<div class="row no-print">
				<div class="col-sm-12">
					<p><strong>Formatos</strong></p>
					<a href="<?php $segments = array('ploan', 'generar_repoSolitud', $myHelpers->EncryptClientId($loan_id));
															echo site_url($segments); ?>" title="Solicitud de Prestamo" data-toggle="tooltip" class="btn btn-sm btn-info" target="_blank"><i class="fa  fa-file-text-o"></i></a>

					<a href="<?php $segments = array('ploan', 'generar_repoGlobal', $myHelpers->EncryptClientId($loan_id));
								echo site_url($segments); ?>" title="Recibo" data-toggle="tooltip" class="btn btn-sm btn-primary" target="_blank"><i class="fa  fa-file-text-o"></i></a>
					
					<a href="<?php $segments = array('ploan', 'generar_repoGlobal_2', $myHelpers->EncryptClientId($loan_id));
								echo site_url($segments); ?>" title="Pagare" data-toggle="tooltip" class="btn btn-sm btn-info" target="_blank"><i class="fa  fa-file-text-o"></i></a>

					<a href="<?php $segments = array('ploan', 'generar_compromiso', $myHelpers->EncryptClientId($loan_id));
								echo site_url($segments); ?>" title="Compromiso de pago" data-toggle="tooltip" class="btn btn-sm btn-primary" target="_blank"><i class="fa  fa-file-text-o"></i></a>
					
					<a href="<?php $segments = array('ploan', 'generar_requerimiento', $myHelpers->EncryptClientId($loan_id));
														echo site_url($segments); ?>" title="Requerimiento de pago" data-toggle="tooltip" class="btn btn-sm btn-info" target="_blank"><i class="fa  fa-file-text-o"></i></a>


				</div>
			<div>
					<br><br>
			<div class="row">
				<div class="col-sm-12">
				<b>Comentarios del prestamo: </b><?php echo $comentarios; ?><br>
				<?php  /*if($saldo_pendienteNC > 0){?>
							<h4 class="text-red bg-info text-center">Se deducieron <?php echo $myHelpers->global_lib->moneyFormater($saldo_pendienteNC);?> para cancelar prestamo anterior y se aplico NC</h4>
						<?php } */?>
				</div>

			</div>
			<!-- /.row -->

			<!-- Table row -->
			<div class="row">
				<div class="box-body content-box table-responsive">
					<table class="table table-bordered table-hover">
						<thead>
							<tr>
								<th>No.</th>
								<th>Fecha</th>
								<th>Cultura de pago</th>
								<th>No. Transaccion</th>
								<th>Aplica Pago</th>
								<th>Principal Inicial</th>
								<th>Total a pagar</th>
								<th>Monto Abonado</th>
								<!--<th>Saldo</th>-->
								<!-- <th>Cultura de Pago</th>-->
								<th>Saldo Pendiente</th>
								<th>Abon. Principal</th>
								<th>Abon. Intereses</th>
								<th>Saldo Principal</th>
								<th>Interes a Pagar</th>
								<th>Interes Pendiente</th>
							</tr>
						</thead>
						<tbody>

							<tr>
								<?php 
								/*if($sum_lp->num_rows() == 0)
								{
									$principal_ini = $principal_amount;
								}else{

								}*/								
								
								if ($total_loan_payment_count->num_rows() > 0) {
									//cod 2jul
									$sum_lp = $this->Common_model->commonQuery("select sum(deposit_amount) as t_depositado, sum(principal) as t_principal, sum(interes) as t_interes from loan_payments 
									where loan_payments.loan_id = $loan_id and deposit_amount > 0");
									/*$sum_lp = $this->Common_model->commonQuery("select sum(deposit_amount) as t_depositado, sum(principal) as t_principal, sum(interes) as t_interes from loan_payments 
									where loan_payments.loan_id = $loan_id and deposit_amount > 0 group by id_recibo");*/
									$row_sum_lp = $sum_lp->row();


									$sumaPP = 0;
									$sumaTMP = 0;
									$restaTMP = $total_monto_pagar;
									$restaMontoIni = $principal_amount;
									$restaMontoInteres = $total_intereses;
									$N = 0;
									$saldoP = $total_pagar0;
									$t_intersPagar = $totalInterest;
									$totalPAgos = $total_pagar0;

									//$fe_pago_ant = 0;
									$fe_pago_ultimo = $primera_cuota;

									foreach ($total_loan_payment_count->result() as $rowLP) {										
										
										//cod 06 jul
										$sum_lp = $this->Common_model->commonQuery("select user_id, nota_credi,payment_date, sum(deposit_amount) as t_depositado, sum(principal) as t_principal, sum(interes) as t_interes from loan_payments 
										where id_recibo = $rowLP->id and deposit_amount > 0");
										$row_sum_Rec = $sum_lp->row();
										if($row_sum_Rec->nota_credi == 'Y'){
											//No sumar al item ya que no es un pago efectivo
										}else{
											$N = $N + 1;
										}
										$restaTMP = $restaTMP - $row_sum_Rec->t_depositado;
										$restaMontoIni = $restaMontoIni - $row_sum_Rec->t_principal;
										//fincod
										//calculos dias entre pagos
										$fecha_pago_cuota = $row_sum_Rec->payment_date;
										$lapso_pago = (floor(($fe_pago_ultimo - $fecha_pago_cuota) / (60 * 60 * 24))* -1);
										$fe_pago_ultimo = $fecha_pago_cuota;
									
										$consulta_u = $this->Common_model->commonQuery("select codigo from users where user_id = '".$row_sum_Rec->user_id."'");
										$row_u = $consulta_u->row();
										$User_aplica = $row_u->codigo;
										


								?>
										<td><?php
										if($row_sum_Rec->nota_credi == 'Y'){
											echo '<p><strong>NC</strong></p>';
										}else{
											echo $N;											
										}
										 
										 ?></td>
										<td><?php echo $myHelpers->global_lib->get_default_date('', $row_sum_Rec->payment_date); ?></td>
										<td><?php echo $lapso_pago;?></td>
										<!--<td><?php echo $codigo_asig; ?></td>-->
										<td><?php echo $rowLP->id; ?></td>
										<td><?php echo $User_aplica; ?></td>
										<td><?php if($N == 1) {echo $this->global_lib->moneyFormaterWithoutSymbol($principal_amount); $sumaPP = $sumaPP + $row_sum_Rec->t_principal;}else{echo $this->global_lib->moneyFormaterWithoutSymbol($principal_amount - $sumaPP); $sumaPP = $sumaPP + $row_sum_Rec->t_principal;} ?></td>
										<td><?php if($N == 1) {echo $this->global_lib->moneyFormaterWithoutSymbol($total_monto_pagar); $sumaTMP = $sumaTMP + $row_sum_Rec->t_depositado;}else{echo $this->global_lib->moneyFormaterWithoutSymbol($total_monto_pagar - $sumaTMP); $sumaTMP = $sumaTMP + $row_sum_Rec->t_depositado;} ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row_sum_Rec->t_depositado); ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($restaTMP); ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row_sum_Rec->t_principal); ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row_sum_Rec->t_interes); ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($restaMontoIni); ?></td>
										<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($restaMontoInteres); ?></td>
										<td><?php $restaMontoInteres = $restaMontoInteres - $row_sum_Rec->t_interes; echo $this->global_lib->moneyFormaterWithoutSymbol($restaMontoInteres); ?></td>
							</tr>
					<?php }
								} ?>
						</tbody>
					</table>
				</div><!-- /.col -->
			</div><!-- /.row -->

			<div class="row">
				<!-- accepted payments column -->
				<div class="col-xs-12">

					<?php if ((isset($company_title) && !empty($company_title)) ||
						(isset($company_address) && !empty($company_address)) ||
						(isset($company_tel) && !empty($company_tel)) ||
						(isset($company_email) && !empty($company_email))
					) {



					?>
						<!-- <p class="lead"><?php echo mlx_get_lang("About Company"); ?></p>-->
						<p class="text-muted well well-sm no-shadow" style="margin-top: 10px; text-align:center;">
							<strong>
								<?php if (isset($company_title) && !empty($company_title))
									echo $company_title; ?></strong><br><br>
							<span>
								<?php if (isset($company_address) && !empty($company_address))
									echo $company_address; ?>
							</span><br>
							<span>
								<?php if (isset($company_tel) && !empty($company_tel))
									echo 'Tel. : ' . $company_tel; ?>
							</span><br>
							<span>
								<?php if (isset($company_email) && 	!empty($company_email))
									echo 'Email : ' . $company_email; ?>
							</span>
						</p>
					<?php } ?>
				</div><!-- /.col -->

			</div><!-- /.row -->

			<!-- this row will not appear when printing -->
			<div class="row no-print">
				<div class="col-xs-12">

					<!--invoice-print.html-->
					<!--<a href="<?php
									if ($loan_type == 'personal')
										$l_type = 'ploan';
									else if ($loan_type == 'vehicle')
										$l_type = 'vloan';
									else if ($loan_type == 'education')
										$l_type = 'eloan';
									else if ($loan_type == 'festival')
										$l_type = 'floan';

									$segments = array($l_type, 'invoice_details', $myHelpers->EncryptClientId($loan_id));
									echo site_url($segments);
									?>" class="btn btn-success pull-right" style="margin-left:10px;"> <?php echo mlx_get_lang("Transaction Details Invoice"); ?> <i class="fa fa-check"></i></a>-->
					<a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right">Print <i class="fa fa-print"></i> </a>

				</div>
			</div>
		</div>
	</section>
</div>