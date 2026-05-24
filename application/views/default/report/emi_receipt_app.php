<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php //echo mlx_get_lang("EMI Receipt"); ?> | <?php //if (isset($company_title) && !empty($company_title))
														//	echo $company_title; ?></title>
	<!-- Tell the browser to be responsive to screen width -->
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<?php
	echo link_tag("themes/default/bootstrap/css/bootstrap.min.css");
	echo link_tag("themes/default/css/AdminLTE.min.css");
	?>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
	<!-- Ionicons -->
	<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	<style>
		.mentor_info,
		.mentor_info h3,
		.mentor_info address {
			text-align: center;
		}

		.mentor_info h3 {
			font-weight: bold;
			margin-top: 0px;
			margin-bottom: 0px;
		}

		.termination_block {
			text-align: center;
		}

		.termination_block span {
			font-size: 9px;
			font-weight: bold;
			text-decoration: underline;
			text-transform: uppercase;
		}

		.subject_block {
			text-align: center;
			font-size: 9px;
		}

		.subject_block span {
			font-size: 9px;
			font-weight: bold;
			text-decoration: underline;
			font-style: oblique;
		}

		.table thead tr th {
			text-transform: uppercase;
		}

		.note {
			font-size: 9px;
			font-weight: bold;
			text-align: center;
			text-transform: uppercase;
		}

		.block_footer {
			border-bottom: 1px dashed #333;
			margin-bottom: 1px;
			padding-bottom: 1px;
		}

		body {
			font-size: 9px;
		}

		.text-align-right {
			text-align: right;
		}

		.margin_0 {
			margin: 0;
		}

		.emi_receipt .top_heading {
			font-weight: bold;
			font-size: 9px;
		}

		.off_cus_copy_text {
			color: red;
			font-size: 9px;
			font-weight: normal;
			text-transform: uppercase;
			font-weight: 800;
			-webkit-print-color-adjust: exact;
		}

		.numb {
			font-size: 9px;
			font-weight: bold;
		}


		.receipt_type {
			font-weight: normal;
			text-transform: none;
			margin-bottom: 1px;
		}

		.receipt_type>span {
			text-transform: uppercase;
			text-decoration: underline;
			border-bottom: 1px solid #000;
		}

		.receipt_type>span strong {
			text-transform: none;
			font-weight: normal;
		}

		.authorised_signature_box {
			border: 1px solid #000;
			display: inline-block;
			height: 40px;
			width: 95%;
		}

		.invoice {
			margin: 0px auto;
			width: 100%;
			/*min-height: 800px;*/
		}

/*		@media print,
		only screen and (max-width: 200px) {

			body,
			table,
			tr,
			td {
				font-size: 12px;
				font-weight: bold;
				font-family: Courier, "Lucida Console", monospace;

				padding: 0;
				margin: 0;

			}
		}

		@media print {
			.off_cus_copy_text {
				color: red;
			}

			p {
				margin-bottom: 0px;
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
		}*/

		.text-align-right {
			text-align: right;
		}

		.text-align-center {
			text-align: center;
		}

		.margin_0 {
			margin: 0;
		}
	</style>


</head>

<body>
<div class="wrapper">
		<section class="invoice">

			<?php

			if ($customer_loan_detail->num_rows() > 0) {
				$row = $customer_loan_detail->row();
				$customer_name = ucfirst($row->customer_name);
				$account_no =  $row->customer_acc_no;
				$ciclo = $row->ciclo;
				$emi_amount = $row->emi_amount;
				$cuota = $row->casignada;
				$saldo_actual = $row->total_monto_pagar - $row->total_amount_deposite;
				$monto_desembolsado = $row->principal_amount;
				//$fecha_desembolso =  $row->loan_date;
				$fecha_desembolso =  $row->fe_aprobacion;
				$fecha_final = $row->fecha_vencimiento;
				$cuota_atrasada = 0;
				////Fecha de Vencimiento
				////////
				$fr5 = $row->frecuencia;
				$time_periods = $row->time_periods;
				if ($fr5 == 1) {
					$sumarsemana = 1;
					$CantPagos = floatval($time_periods) * 28;
					$plazosuma = 'days';
					$sumar_periodo_vencimiento = ($row->time_periods * 28);
					$dias_cuota = 1;
				}else if ($fr5 == 7) {
					$sumarsemana = 1;
					$CantPagos = floatval($time_periods) * 4;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($row->time_periods * 4) * $sumarsemana;
					$dias_cuota = 7;
				} else if ($fr5 == 15) {
					$sumarsemana = 2;
					$CantPagos = floatval($time_periods) * 2;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($row->time_periods * 2) * $sumarsemana;
					$dias_cuota = 14;
				} else {
					$sumarsemana = 4;
					$CantPagos = floatval($time_periods);
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($row->time_periods * 4);
					$dias_cuota = 28;
				}


				$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $row->loan_date);
				$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);

				if (isset($row->loan_date) && !empty($row->loan_date)) {
					//$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $row->total_emi . ' month', $row->loan_date));
					//echo $next_due_date;
					$mfecha_vence;
				} else
					$mfecha_vence =  '-';
				////Fin Fecha de Vencimiemto
				///*****************************************

				$cuota_depositadas = floor($row->total_amount_deposite / $row->casignada);

				//Calcular Fecha de Pago
				$transcurrido = time() - $row->loan_date;
				$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
				$cuota_al_dia = $ptranscurridodias / $dias_cuota;
				$cuota_pagada = $row->total_amount_deposite / $row->casignada;
				$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
				//$saldo_pendiente = $cuota_atrasada * $row->casignada;
				



				if (floor($cuota_pagada) == 0) {
					$sc = 1 * $sumarsemana;
				} else {
					$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
				}
				//Validar Fecha proxima Cuota
				/*if($saldo_pendiente > 0){
					$fechapago = $this->global_lib->get_default_date("", strtotime('+' . 1 . ' ' . 'days' . '', time()));
				}else{
					$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date));
				}*/
				//Validar Fecha proxima Cuota
				//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));

				//Valida segun pagos diarios
				$diasValidosAtrasados = 0;
				$dias_noCuentan = 0;
				if($fr5 == 1){
					//$fecha_primerPago = strtotime('-'."1".' days', $row->fecha_primer_cuota);
					//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $fecha_primerPago)) / (60 * 60 * 24));
					$fechaCuota =strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $row->fecha_primer_cuota); 
					$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
					//Validar dias atrasado de acuerdo al campo cobranza
					$cobranza = $row->cobranza;											
					$fechapago1 = $fechaCuota;
					$diasFeriado = 0;
					for($s = 1; $s <= $diasatraso; $s++){
						$fechapago1 = strtotime('+'.$dias_cuota.' days', $fechapago1);
						$dia_val = (date('l', $fechapago1));
						$fer = 0;
						foreach ($query2->result() as $row2) {
							//A partir de fecha de proximo pago
							if($row2->fecha == $fechapago1){
								$fer = 1;
								$diasFeriado = $diasFeriado +1;
							}
						}
						if($fer == 0){
							if($row->cobranza == "Lunes a Viernes"){
								if($dia_val == 'Saturday' || $dia_val == 'Sunday'){														
									//
								}else{                            
									$diasValidosAtrasados = $diasValidosAtrasados +1;
								}
							}else if($cobranza == "Lunes a Sabados"){
								if($dia_val == 'Sunday'){                        
									//
								}else{                            
									$diasValidosAtrasados = $diasValidosAtrasados +1;
								}
							}else if($cobranza == "Lunes a Domingo"){
								$diasValidosAtrasados = $diasValidosAtrasados +1;
							}
						}
					}
					/*$cuota_al_dia = $diasValidosAtrasados / $dias_cuota;
					$cuota_pagada = $row->total_amount_deposite / $row->casignada;
					$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
					$diasatraso = $diasValidosAtrasados - $cuota_pagada;*/
					$diasatraso = $diasValidosAtrasados - $cuota_pagada;
					$cuota_atrasada = round($diasatraso,2);
					
				}else{
					$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));	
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
				//Fin validacion pagos diarios

				//Validacion dias feriados
				//Validar Fecha proxima Cuota									
					if($fr5 == 1){										
						$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
					}else{										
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
					}*/
				//Fin validacion dias feriados
			//	$diasatraso = $diasatraso - $diasFEriados;

				if ($row->fecha_vencimiento < time())
					$saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
				else
					$saldo_pendiente = $cuota_atrasada * $row->casignada;
				
				
				//$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' week', $row->loan_date);
				$fecha_vence = $row->fecha_vencimiento;
				$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);
				$dias_vencido = floor((time() - $fecha_vence) / (60 * 60 * 24));
				//FinCalcular Fecha de Pago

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

				///****************************************** */ */
			} else {
				$customer_name = '';
				$account_no = "";
				$emi_amount = "";
				$cuota = "";
				$total_pagar = '';
				$monto_desembolsado = '';
			}


			$total_deposited = 0;
			$total_penalty_deposited = 0;
			$undeposite_penalty_deposited = 0;
			$total_emi_count = 0;
			$grand_total = 0;
            //cod agregado al crear api rest
            $id_recibo = 0;
			$fechaPagoC = 0; 
			$hora = 0;
			$aplica_pago = 0;
            //
			/*if ($loan_payment_detail->num_rows() > 0) {
				$emi_paid_count = $loan_payment_detail->num_rows();
				$row_p = $loan_payment_detail->row();
				foreach ($loan_payment_detail->result() as $loan_payment_detail_row) {
                    $id_recibo = $loan_payment_detail_row->id_recibo;
					$fechaPagoC = $loan_payment_detail_row->payment_date;
					$total_deposited += $loan_payment_detail_row->deposit_amount;
					//if(round($loan_payment_detail_row->deposit_amount) != 0)
					//	 $total_emi_count++;
					$total_penalty_deposited += round($loan_payment_detail_row->penalty_deposited);
					$undeposite_penalty_deposited += round($loan_payment_detail_row->undeposite_penalty_deposited);
				}
			}*/
			//
			if ($detail_payments->num_rows() > 0) {
				$emi_paid_count = $detail_payments->num_rows();
				$row_p = $detail_payments->row();
				$aplica_pago = $row_p->user_id;
				$hora = $row_p->hora;
				$id_recibo = $row_p->id_recibo;
				$fechaPagoC = $row_p->payment_date;
				$total_deposited = $row_p->deposit_amount;
				//if(round($loan_payment_detail_row->deposit_amount) != 0)
				//	 $total_emi_count++;
				$total_penalty_deposited = round($row_p->penalty_deposited);
				$undeposite_penalty_deposited = round($row_p->undeposite_penalty_deposited);
			}

				//$id_usuario = $this->session->userdata('user_id');
			//$ru = $this->Common_model->commonQuery("select * from users where user_id = '$id_usuario'");
			$ru = $this->Common_model->commonQuery("select * from users where user_id = $aplica_pago");
			if ($ru->num_rows() > 0) {
				$au_row = $ru->row();
				$id_sucursal = $au_row->id_sucursal;
			} else {
				$idsucursal = 1;
			}
			$su = $this->Common_model->commonQuery("select * from branch where id_sucursal = '$id_sucursal'");
			if ($su->num_rows() > 0) {
				$fila = $su->row();
				$nombre_sucursal = $fila->nombre;
			} else {
				$nombre_sucursal = 'MyMTFinancia';
			}

			//
			if($saldo_pendiente > 0){
				$fechapago = $this->global_lib->get_default_date("", strtotime('+' . 1 . ' ' . 'days' . '', $fechaPagoC));
			}else{
				$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date));
			}
			//

            
			$grand_total += $total_deposited + $total_penalty_deposited + $undeposite_penalty_deposited;

			$total_emi_count = $total_loan_paid->num_rows();

			$payment_detail_array = array();
			if ($total_deposited != 0)
				$payment_detail_array[] = array('text' => $total_emi_count . 'º CUOTA RECIBIDA (' . $cuota . ' * ' . $emi_paid_count . ' CUOTA)', 'amount' => $this->global_lib->moneyFormaterWithoutSymbol($total_deposited));
			if ($total_penalty_deposited != 0)
				$payment_detail_array[] = array('text' => 'MORA RECIBIDA', 'amount' => $this->global_lib->moneyFormaterWithoutSymbol($total_penalty_deposited));
			if ($undeposite_penalty_deposited != 0)
				$payment_detail_array[] = array('text' => 'MORA ATRASADA', 'amount' => $this->global_lib->moneyFormaterWithoutSymbol($undeposite_penalty_deposited));

			$branding = $this->global_lib->get_branding();
			?>

			<b><div class="row invoice-info">
				<div class="col-xs-12">
					<div class="text-center img">
						<img src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>" style="width:60px">
					</div>
					<div style="display: none;" class="top_heading text-center"><?php //if (isset($company_title) && !empty($company_title)) echo $company_title;
                      echo $company_title;?></div>
					<h5 style="display: none;" class="text-center"><?php echo $branding['document_footer_text']; ?></h5>
					<p class=" text-center"><?php echo $nombre_sucursal ?></p>
					<div class=" text-center"> <img src="<?php echo base_url("themes/default/img/whatsapp.png"); ?>" alt="" style="width:20px"> <?php echo $fila->telefono ?></div>
				</div>
			</div>
            <div class="row" style="border-top: 1px solid #000;  margin-top: 0px;">
			<!--	<div class="col-xs-6 fecha">Fecha:<?php echo $myHelpers->global_lib->get_default_date('', $fechaPagoC); //date("d-m-Y");  ?></div>
				<div class="col-xs-6 fecha">Hora: <?php echo date("H:i:s", $fechaPagoC);  ?></div>-->
                <div class="col-xs-6 fecha">Fecha:<?php echo date("d-m-Y");  ?></div>
				<div class="col-xs-6 fecha">Hora: <?php echo date('h:i a',$hora);  ?></div>
			</div>
			<div class="row">
				<div class="col-xs-6" sty><b>#Transacción</b></div>
				<div class="col-xs-6"><?php echo $id_recibo; ?></div>
			</div>
			<div class="row">
				<div class="col-xs-6">Cajero / Gestor</div>
				<div class="col-xs-6"><?php echo $au_row->codigo ?></div>
			</div>
			<div class="row" style="border-bottom: 1px solid #000;  margin-bottom: 0px;">
				<div class="col-xs-6">#Préstamo</div>
				<div class="col-xs-6"><?php echo $ciclo ?></div>
			</div>
			<div class="row">
				<div class="col-xs-12">Cliente: <span style="text-transform:uppercase;"><?php echo $customer_name; ?></span></div>
			</div>
			<div style="border: 1px solid #000" class="row">
				<div class="col-xs-6">Monto Pagado</div>
				<div class="col-xs-6">C$ <?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_deposited) ?></div>
			</div>
			<div class="row">
				<div class="col-xs-6">Saldo Anterior</div>
				<div class="col-xs-6">C$ <?php echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_actual + $total_deposited) ?></div>
			</div>
			<div style="border: 1px solid #000" class="row">
				<div class="col-xs-6">Saldo Actual</div>
				<div class="col-xs-6">C$ <?php echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_actual) ?></div>
			</div>
			<div class="row">
				<div class="col-xs-6">Saldo Pendiente</div>
				<div class="col-xs-6">C$ <?php if ($saldo_pendiente > 0) echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente); else echo 0.00; ?></div>
			</div>
			<div style="border: 1px solid #000" class="row">
				<div class="col-xs-6">#día de Atraso</div>
				<div class="col-xs-6"><?php if ($diasatraso < 0) echo '0';
										else echo $diasatraso ?></div>
			</div>
			<div class="row">
				<div class="col-xs-6">#Cuot Atrasada</div>
				<div class="col-xs-6"><?php if ($saldo_pendiente > 0) echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente / $row->casignada); else echo 0.00; ?></div>
			</div>
			<div style="border: 1px solid #000" class="row">
				<div class="col-xs-6">#días Vencido</div>
				<div class="col-xs-6"><?php if ($dias_vencido < 0) echo '0';
										else echo $dias_vencido; ?></div>
			</div>
			<div class="row">
				<div class="col-xs-6">Fecha Desembolso</div>
				<div class="col-xs-6"><?php echo $myHelpers->global_lib->get_default_date('', $fecha_desembolso); ?></div>
			</div>
			<div style="border: 1px solid #000" class="row">
				<div class="col-xs-6">Vencimiento</div>
				<div class="col-xs-6"><?php echo $myHelpers->global_lib->get_default_date('', $fecha_final) ?></div>
			</div>
			<div class="row">
				<div class="col-xs-6">Desembolsado</div>
				<div class="col-xs-6">C$ <?php echo $this->global_lib->moneyFormaterWithoutSymbol($monto_desembolsado) ?></div>
			</div>

			<!--<div class="row" style="border-top: 1px solid #000;  margin-top: 0px;">
				<div class="col-xs-12">
					<spa>Fecha Proximo Pago: <?php //echo $fechapago ?></span>
				</div>
			</div>-->
			<div class="row fecha2" style="border-top: 1px solid #000;  margin-top: 0px;">
				<div class="col-xs-6">
					<span>Proximo:<?php echo $fechapago; 
					$nDato = array(
						'fe_prox_pago' => $this->global_lib->get_timestamp_from_date($fechapago)
					);
			
					$post_id = $this->Common_model->commonUpdate('loans', $nDato, 'loan_id', $row->loan_id);?></span>
				</div>
				<div class="col-xs-6">
					<span>Ulti.:
						<?php 
						//Fecha de Ultimo Pago
						$rcp = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '$row->loan_id' order by payment_id desc limit 1");
						if ($rcp->num_rows() > 0) {
							$accp_row = $rcp->row();
							$fecha_cancelacion = $accp_row->payment_date;
							echo $fh_ult_pago = $myHelpers->global_lib->get_default_date("", $fecha_cancelacion);
						} else {
							echo $fh_ult_pago = '-';
						}
						//Fin Fecha Ultimo Pago
						?>
					</span>
				</div>
				<div class="col-xs-6">
					<span>Aprobado:<?php if($row->fe_aprobacion == 0) echo $myHelpers->global_lib->get_default_date('', $row->entry_date); else echo $myHelpers->global_lib->get_default_date('', $row->fe_aprobacion);?></span>
				</div>
				<div class="col-xs-6">
					<span>Vence:
						<?php
							echo $myHelpers->global_lib->get_default_date("", $row->fecha_vencimiento);
						?>
					</span>
				</div>
			</div>

			<div class="row block_footer">
				<div class="col-xs-12">
					<div class="text-align-center" >
						<span class="authorised_signature_box">&nbsp;</span><br>
						<span class="text-align-center">Firma del Depositante </span><br>
						<span class="text-align-center">Apruebo la veracidad del contenido aquí impreso</span>
					</div>
				</div>
			</div>
        </section>
    </div>
    </b>
	<?php
	echo script_tag("themes/js/app.min.js");
	?>
</body>

</html>
