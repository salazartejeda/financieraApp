<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
     
class Api extends REST_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('Authorization_Token');
	}

	
    public function loan_payment_get($loan_id = 0, $deposit_amount = 0, $user = 1)
	{	
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->model('Caja_model');
        $this->load->model('Transaccion_model');
		$this->load->helper('text');
		
		
		//extract($_POST);
		$data = $this->global_lib->uri_check();
		//$CI->load->library('simpleimage');
		//$entry_time = time();
		//$entry_time = $fe_pagado;

		$hora = time();
		$txt_recuperacion ='';

		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{

			$DatosFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
		

		//Calculos en el Ajax
		$data1 = $this->Common_model->commonQuery("
				select * from loans 
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loans.loan_id = $loan_id");
		$loan_detail = $data1->row();

		$data2 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0
				order by payment_id DESC 
				limit 1");

		if ($data2->num_rows() > 0) {
			$loan_payment_last_row = $data2->row();
			$due_date = $loan_payment_last_row->due_date;

			$entry_date = $loan_payment_last_row->entry_date;
			$advance_emi = 1;
		} else {
			$due_date = $loan_detail->loan_date;
			$entry_date = $loan_detail->entry_date;
			$advance_emi = 0;
		}
		$emi_type = $loan_detail->emi_type;
		$emi_type_text = 'Flat EMI';


		$total_undeposited_emi_amount_count = 0;
		$total_emi_count_amount = 0;
		$total_emi_deposite_count_amount = 0;
		$data4 = $this->Common_model->commonQuery("
				select sum(emi_amount) as total_emi_amount,sum(deposit_amount) as total_deposit_amount from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0
				");
		if ($data4->num_rows() > 0) {
			$ud_emi_row = $data4->row();
			$ud_emi_row->total_emi_amount;
			$total_undeposited_emi_amount_count += ($ud_emi_row->total_emi_amount - $ud_emi_row->total_deposit_amount);
		}

		$total_loan_payment_count = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0");

		$paid_emi_count = $total_loan_payment_count->num_rows();
		$cuota_depositadas = floor($ud_emi_row->total_deposit_amount / $loan_detail->casignada);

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

		$next_due_date = $this->global_lib->get_default_date("", strtotime('+' . $due_months . ' month', $next_month));


		/*
		if(!$advance_emi)
			$due_months = $due_months + 1;
		*/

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

		if ($due_days < 0) {
			$due_days = 0;
		} else if ($due_days != 0 || $due_days > 0) {
			$due_days = $due_days;
		}


		$penalty_per_day = (($loan_detail->casignada * $loan_detail->penalty) / 100);

		$data3 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id
				order by payment_id DESC 
				limit 1");
		if ($data3->num_rows() > 0) {
			$loan_payment_last_rows = $data3->row();
			$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
		} else {

			$undeposite_penalty = '0';
		}

		////////
		$fr = $loan_detail->frecuencia;
		if ($fr == 1) {
			$pl = $loan_detail->time_periods * 28;
			$sumarsemana = 1;
			$plazosuma = 'days';
			$dias_cuota = 1;
		} else if ($fr == 7) {
			$pl = $loan_detail->time_periods * 4;
			$sumarsemana = 1;
			$plazosuma = 'week';
			$dias_cuota = 7;
		} else if ($fr == 15) {
			$pl = $loan_detail->time_periods * 2;
			$sumarsemana = 2;
			$plazosuma = 'week';
			$dias_cuota = 14;
		} else {
			$pl = $loan_detail->time_periods;
			$sumarsemana = 4;
			$plazosuma = 'week';
			$dias_cuota = 28;
		}
		////////////////////////////
		//Calcular Fecha de Pago
		$transcurrido = time() - $loan_detail->loan_date;
		$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
		$cuota_al_dia = $ptranscurridodias / $dias_cuota;		
		$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
		$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
		$saldo_pendiente = $cuota_atrasada * $loan_detail->casignada;
		
		if (floor($cuota_pagada) == 0) {
			$sc = 1 * $sumarsemana;
		} else {
			$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
		}
		$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));

		//Calculo de pagos diarios
		$diasValidosAtrasados = 0;
		if($fr == 1){
			//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota)) / (60 * 60 * 24));
			$fechaCuota =strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota); 
			$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
			//Validar dias atrasado de acuerdo al campo cobranza
			$cobranza = $loan_detail->cobranza;											
			$fechapago1 = $fechaCuota;
			for($s = 1; $s <= $diasatraso; $s++){
				$fechapago1 = strtotime('+'.$dias_cuota.' days', $fechapago1);
				$dia_val = date('l', $fechapago1);
				if($cobranza == "Lunes a Viernes"){
					if($dia_val == 'Sunday' || $dia_val == 'Saturday'){	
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
			$cuota_al_dia = $diasValidosAtrasados / $dias_cuota;
			$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
			$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
			$diasatraso = $diasValidosAtrasados - $cuota_pagada;
		}
		//fin calculo pagos diarios

		$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date));
		
		//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));
		//FinCalcular Fecha de Pago
		///////

		if (($pl) == $cuota_depositadas) {
			$loan_detail->emi_amount = 0;
			$due_months = 0;
		}
		if ($loan_detail->loan_type == 'personal')
			$l_type = 'ploan';
		else if ($loan_detail->loan_type == 'vehicle')
			$l_type = 'vloan';

		//$l_id = $this->EncryptClientId($loan_detail->loan_id);

		//Fin calculos ajax

		//Datos del formulario
		$customer_acc_no = $loan_detail->customer_acc_no;
		$nombre_cte = $loan_detail->customer_name;
		$loan_type = $loan_detail->loan_type;
		$time_periods = $loan_detail->time_periods;
		$loan_date = $loan_detail->loan_date;
		$comp_cheque_no = $loan_detail->comp_cheque_no;
		$comp_bank_name = $loan_detail->comp_bank_name;
		$emi_type = $loan_detail->emi_type;
		$porcentaje_principal = $loan_detail->porcentaje_principal;
		$porcentaje_interes = $loan_detail->porcentaje_interes;
		$porcentaje_seguro = $loan_detail->porcentaje_seguro;
		$porcentaje_mv =  $loan_detail->porcentaje_mv;

		$emi_amount = $loan_detail->casignada;
		$customer_id = $loan_detail->customer_ID;

		$payment_mode = "cash";

		//Calculados en el formulario
		$penalty_amount = round($due_days * $penalty_per_day);
		$penalty_deposited = round(($due_days * $penalty_per_day));
		$undeposite_penalty_deposited = 0;

		//Fin datos del formulario

		if ($loan_type == 'personal')
			$l_type = 'ploan';
		else
			$l_type = '';		
		//$payment_date = time();

        $tod = $this->global_lib->get_default_date('',time());
		//$payment_date = $this->global_lib->get_timestamp_from_date($tod, 'end');
		$payment_date = $this->global_lib->get_timestamp_from_date($tod, 'start');
		//$entry_time = $tod;
		//$entry_time = $this->global_lib->get_default_date(time(), 'start');
		$entry_time = $this->global_lib->get_default_date($payment_date);


		//$payment_date = $this->global_lib->get_timestamp_from_date($payment_date, 'start');
		//$payment_date = $this->global_lib->get_timestamp_from_date('15/09/2021','start');
        //$this->load->library('Calculo');
		//$c = new Calculo();
		//$payment_date = $this->calculo->getFecha("hola");
		
		//$payment_date = time();

		$id_recibo = 0;

		if ($emi_type == 'flat_emi') {
			$data = $this->Common_model->commonQuery("	select * from loan_payments 
				where loan_payments.loan_id = $loan_id 	order by payment_id DESC limit 1");


			if ($data->num_rows() > 0) {
				$loan_payment_last_row = $data->row();
				$next_month = $loan_payment_last_row->due_date;
				$next_month = strtotime('+1 month', $next_month);
			} else {
				$next_month = $loan_date;
			}

			if ($deposit_amount > 0){
				/*$total_emi_deposite = $this->Common_model->commonQuery("select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0");*/

				$total_emi_depo = ceil(round($deposit_amount) / $emi_amount);

				//Calcular total de cuota depositada
				$rc = $this->Common_model->commonQuery("select * from loans where loan_id = '$loan_id'");
				if ($rc->num_rows() > 0) {
					$m_row = $rc->row();
					$cuota_depositadas = floor($m_row->total_amount_deposite / $m_row->casignada);
					$fr5 = $m_row->frecuencia;
					//CAlculo estado forma de recuperacion					
					if ($fr5 == 1) {
						$sumarsemana = 1;
						$plazosuma = 'days';
					} else if ($fr5 == 7) {
						$sumarsemana = 1;
						$plazosuma = 'week';						
					} else if ($fr5 == 15) {
						$sumarsemana = 2;
						$plazosuma = 'week';						
					} else {
						$sumarsemana = 4;
						$plazosuma = 'week';						
					}
					$cuota_pagada = $m_row->total_amount_deposite / $m_row->casignada;

					if (floor($cuota_pagada) == 0) {
						$sc = 1 * $sumarsemana;
					} else {
						$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
					}

					$diasValidosAtrasados = 0;
					$dias_noCuentan = 0;
					if($fr == 1){
						//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota)) / (60 * 60 * 24));
						$fechaCuota =strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota); 
						$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
						//Validar dias atrasado de acuerdo al campo cobranza
						$cobranza = $loan_detail->cobranza;											
						$fechapago1 = $fechaCuota;
						$diasFeriado = 0;
						for($s = 1; $s <= $diasatraso; $s++){
							$fechapago1 = strtotime('+'.$dias_cuota.' days', $fechapago1);
							$dia_val = date('l', $fechapago1);
							$fer = 0;
							foreach ($DatosFeriado->result() as $row2) {
								//A partir de fecha de proximo pago
								if($row2->fecha == $fechapago1){
									$fer = 1;
									$diasFeriado = $diasFeriado +1;
								}
							}
							if($fer == 0){
								if($cobranza == "Lunes a Viernes"){
									if($dia_val == 'Sunday' || $dia_val == 'Saturday'){	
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
						$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
						//$cuota_atrasada = $diasValidosAtrasados - $cuota_pagada;
						$diasatraso = $diasValidosAtrasados - $cuota_pagada;
					}else{
						$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));
						$ContadorPagos = 1;
											
						$fechaPaga = $loan_detail->loan_date;
						//Se valida dias feriados
						for($s = 0; $ContadorPagos <= $pl; $s++){
							$fer = 0;
							$fechaPaga = strtotime('+'.$sumarsemana.' week', $fechaPaga);
							foreach ($DatosFeriado->result() as $row2) {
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
					//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $m_row->loan_date)) / (60 * 60 * 24));
					
					if($diasatraso <= 0) 
						$txt_recuperacion = 'Normal';
					if($diasatraso >= 1 && $diasatraso <=30) 
						$txt_recuperacion = 'Arreglo de pago';
					if($diasatraso >= 31 && $diasatraso <= 90) 
						$txt_recuperacion = 'Cobro Administrativo';
					if($diasatraso >= 91 && $diasatraso <= 300)
						$txt_recuperacion = 'Cobro Extra Judicial';
					if($diasatraso >= 301)
						$txt_recuperacion = 'Saneado';				
					
					//Fin calculo
					
				//Si tiene dias de atraso, sera recuperacion en mora
				//codigo para caculo dd mora
				
				$saldo_mora = 0;
				if($diasatraso > 0){
					$montoIngresadoM = $deposit_amount;
					$transcurridoM = time() - $loan_detail->loan_date;
					$ptranscurridodiasM = floor($transcurridoM / (60 * 60 * 24));					
					$cuota_al_diaM = $ptranscurridodiasM / $dias_cuota;
					$cuota_atrasadaM = floor($cuota_al_diaM) - $cuota_pagada;

					$cuotasAPagar = $montoIngresadoM / $m_row->casignada;

					if($cuota_atrasadaM > 0)
						$diferenciaCuotas = $cuota_atrasadaM - $cuotasAPagar;
					else
						$diferenciaCuotas = $cuotasAPagar * (-1);


					if($diferenciaCuotas == 0)
					{
						//$cuotaSinMora = $diferenciaCuotas;
						$saldo_mora = $montoIngresadoM;
						$recup = "valor 0 Paga toas las cuotas atrasadas, todo el dinero es recuperacion de mora";
					}else if($diferenciaCuotas < 0)
					{
						$saldoSinMora = ($diferenciaCuotas * -1);
						//$cuotaSinMora = $diferenciaCuotas;
						$saldo_mora = $montoIngresadoM - ($m_row->casignada * $saldoSinMora);
						$recup = "Paga cuotas atrasada que es mora y el restante es dinero sin mora";
					}else if($diferenciaCuotas > 0)
					{
						//$cuotaSinMora = $diferenciaCuotas;
						$saldo_mora = $montoIngresadoM;
						$recup = "queda con cuotas atrasada pendientes, todo el dinero es recuperacion mora";
					}
				}
				
				//fin recuperacion en mora

				} else {
					$idc = "-";
				}
				//Fin calcular total de cuota depositada

				//Calcular Periodo				

				if ($fr5 == 1) {
					$periodo = $time_periods * 28;
				} else if ($fr5 == 7) {
					$periodo = $time_periods * 4;
				} else if ($fr5 == 15) {
					$periodo = $time_periods * 2;
				} else {
					$periodo = $time_periods * 1;
				}
				//Fin Calcular Periodo


				///Tengo que calcular el periodo por semana
				if (($periodo - $cuota_depositadas) < $total_emi_depo) {
					$total_emi_depo = ($periodo - $cuota_depositadas);
				}


				$user_id = 1;

				//Validar Numero de Recibo 
				$datorecibo = array(
					'fecha' => $entry_time,
					'id_loan' => $loan_id, 
					'id_customer' => $customer_id,
					'saldo_mora' => $saldo_mora
				);
				$id_recibo = $this->Common_model->commonInsert('recibos', $datorecibo);
				//Fin Validar Numero de Recibo 
				//Registro en caja
				$idUser = $user;
				$caja_abierta = $this->Caja_model->obtener_caja_abierta($idUser);
				if($caja_abierta != false) {					
					$idCajaAbierta = $caja_abierta;
					$monto = $deposit_amount;
					$tipo = 'INGRESOS';
					$descripcion = "Pago de Cliente: ".$nombre_cte." / No. Transaccion: ".$id_recibo." / No. Prestamo: ".$customer_acc_no;
					$this->Transaccion_model->registrar_transaccion($monto, $tipo, $descripcion, $idCajaAbierta, $idUser, "CORDOBA");
				}				
				//Fin Registro en Caja

				$recu_mora = "N";
				for ($i = 0; $i < $total_emi_depo; $i++) {
					/*
					$next_due_date = date("d/m/Y", strtotime('+'.$i.' month', $next_month));
					$date_explode = explode('/',$next_due_date);
					$next_due_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
					*/
					$next_due_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('', strtotime('+' . $i . ' month', $next_month)), 'start');

					if (($total_emi_depo - 1) == $i) {
						if (($emi_amount * $i) > $deposit_amount)
							$undeposite_penalty += (($emi_amount * $i) - $deposit_amount);

						$deposit_amount = $deposit_amount - ($emi_amount * ($i));

						//$principal = $porcentaje_principal * $deposit_amount;
						//$interes = $porcentaje_interes * $deposit_amount;
						// veniraqui


						$datai = array(
							'customer_id' => $customer_id,
							'loan_id' => $loan_id,
							'emi_amount' => $emi_amount,
							'deposit_amount' => $deposit_amount,
							'penalty_amount' => round($penalty_amount),
							'penalty_deposited' => round($penalty_deposited),
							'undeposite_penalty' => $undeposite_penalty,
							'undeposite_penalty_deposited' => $undeposite_penalty_deposited,
							'due_date' => $next_due_date,
							'payment_date' => $payment_date,
							'entry_date' => $entry_time,
							'user_id' => $user,
							'payment_mode' => $payment_mode,
							//'principal' => $principal,
							//'interes' => $interes,
							'porcentaje_principal' => $porcentaje_principal,
							'porcentaje_interes' => $porcentaje_interes,
							'id_recibo' => $id_recibo,
							'porcentaje_seguro' => $porcentaje_seguro,
							'porcentaje_mv' => $porcentaje_mv,
							'medio' => "APP",
							'hora' => $hora,
							'recu_mora' => $recu_mora
							
						);

						if ($payment_mode == 'cash') {
							$datai1 = array(
								'loan_id' => $loan_id,
								'payment_in' => $deposit_amount,
								'payment_out' => 0,
								'payment_log' => 'Cuota Recibida de No. Préstamo. ' . $customer_acc_no,
								'payment_date' => time(),
								'trans_type' => $l_type,
								'transaction' => 'emi',
								'user_id' => $user
							);
							$this->Common_model->commonInsert('capital_account', $datai1);
						} else {
						}

						if (round($penalty_deposited) > 0) {
							if ($payment_mode == 'cash') {
								$datai2 = array(
									'loan_id' => $loan_id,
									'payment_in' => round($penalty_deposited),
									'payment_out' => 0,
									'payment_log' => 'Mora Recibida de No. Préstamo. ' . $customer_acc_no,
									'payment_date' => time(),
									'trans_type' => $l_type,
									'transaction' => 'penalty',
									'user_id' => $user
								);
								$this->Common_model->commonInsert('capital_account', $datai2);
							} else {
							}
						}

						//undeposite penalty deposited
						if ($undeposite_penalty_deposited > 0) {
							if ($payment_mode == 'cash') {
								$datai2 = array(
									'loan_id' => $loan_id,
									'payment_in' => $undeposite_penalty_deposited,
									'payment_out' => 0,
									'payment_log' => 'Mora Pendiente Recibida de No. Préstamo. ' . $customer_acc_no,
									'payment_date' => time(),
									'trans_type' => $l_type,
									'transaction' => 'penalty',
									'user_id' => $user
								);
								$this->Common_model->commonInsert('capital_account', $datai2);
							} else {
							}
						}
					} else {

						//$principal = $porcentaje_principal * $deposit_amount;
						//$interes = $porcentaje_interes * $deposit_amount;

						$datai = array(
							'customer_id' => $customer_id,
							'loan_id' => $loan_id,
							'emi_amount' => $emi_amount,
							'deposit_amount' => $emi_amount,
							'penalty_amount' => 0,
							'penalty_deposited' => 0,
							'undeposite_penalty' => $undeposite_penalty,
							'undeposite_penalty_deposited' => 0,
							'due_date' => $next_due_date,
							'payment_date' => $payment_date,
							'entry_date' => $entry_time,
							'user_id' => $user,
							'payment_mode' => $payment_mode,
							//'principal' => $principal,
							//'interes' => $interes,
							'porcentaje_principal' => $porcentaje_principal,
							'porcentaje_interes' => $porcentaje_interes,
							'id_recibo' => $id_recibo,
							'porcentaje_seguro' => $porcentaje_seguro,
							'porcentaje_mv' => $porcentaje_mv,
							'medio' => "APP",
							'hora' => $hora,
							'recu_mora' => $recu_mora
						);


						if ($payment_mode == 'cash') {
							$datai1 = array(
								'loan_id' => $loan_id,
								'payment_in' => $emi_amount,
								'payment_out' => 0,
								'payment_log' => 'Cuota Recibda de No. Préstamo. ' . $customer_acc_no,
								'payment_date' => time(),
								'trans_type' => $l_type,
								'transaction' => 'emi',
								'user_id' => $user
							);
							$this->Common_model->commonInsert('capital_account', $datai1);
						} else {
						}
					}

					$lp_id = $this->Common_model->commonInsert('loan_payments', $datai);

					$sql = "select sum(deposit_amount) as total_amount_deposite,
							sum(penalty_deposited) as total_penalty_deposite
							from loan_payments 
							where loan_id = $loan_id";
					$data = $this->Common_model->commonQuery($sql);
					if ($data->num_rows() > 0) {
						$row = $data->row();
						$total_amount_deposite = $row->total_amount_deposite;
						$total_penalty_deposite = $row->total_penalty_deposite;
					} else {
						$total_amount_deposite = 0;
						$total_penalty_deposite = 0;
					}

					$datai = array(
						'total_amount_deposite' => $total_amount_deposite,
						'total_penalty_deposite' => $total_penalty_deposite,
						'total_penalty_undeposite' => $undeposite_penalty
					);
					
					$this->Common_model->commonUpdate('loans', $datai, 'loan_id', $loan_id);
				}
			} else {
				$next_due_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('', strtotime('+1 month', $next_month)), 'start');

				$datai = array(
					'customer_id' => $customer_id,
					'loan_id' => $loan_id,
					'emi_amount' => $emi_amount,
					'deposit_amount' => 0,
					'penalty_amount' => round($penalty_amount),
					'penalty_deposited' => round($penalty_deposited),
					'undeposite_penalty' => $undeposite_penalty,
					'undeposite_penalty_deposited' => $undeposite_penalty_deposited,
					'due_date' => $next_due_date,
					'payment_date' => $payment_date,
					'entry_date' => $entry_time,
					'user_id' => $user,
					'payment_mode' => $payment_mode,
					//'principal' => $principal,
					//'interes' => $interes,
					'porcentaje_principal' => $porcentaje_principal,
					'porcentaje_interes' => $porcentaje_interes,
					'id_recibo' => $id_recibo,
					'porcentaje_seguro' => $porcentaje_seguro,
					'porcentaje_mv' => $porcentaje_mv,
					'medio' => "APP",
					'hora' => $hora,
					'recu_mora' => $recu_mora
				);

				$lp_id = $this->Common_model->commonInsert('loan_payments', $datai);

				if (round($penalty_deposited) > 0) {

					if ($payment_mode == 'cash') {
						$datai1 = array(
							'loan_id' => $loan_id,
							'payment_in' => $emi_amount,
							'payment_out' => 0,
							'payment_log' => 'Mora Recibida de No. Préstamo. ' . $customer_acc_no,
							'payment_date' => time(),
							'trans_type' => $l_type,
							'transaction' => 'penalty',
							'user_id' => $user
						);
						$this->Common_model->commonInsert('capital_account', $datai1);
					} else {
					}
				}

				if ($undeposite_penalty_deposited > 0) {

					if ($payment_mode == 'cash') {
						$datai1 = array(
							'loan_id' => $loan_id,
							'payment_in' => $undeposite_penalty_deposited,
							'payment_out' => 0,
							'payment_log' => 'Mora pendiente recibida de No. Préstamo. ' . $customer_acc_no,
							'payment_date' => time(),
							'trans_type' => $l_type,
							'transaction' => 'penalty',
							'user_id' => $user
						);
						$this->Common_model->commonInsert('capital_account', $datai1);
					} else {
					}
				}

				$sql = "select sum(deposit_amount) as total_amount_deposite,
						sum(penalty_deposited) as total_penalty_deposite
						from loan_payments 
						where loan_id = $loan_id";
				$data = $this->Common_model->commonQuery($sql);
				if ($data->num_rows() > 0) {
					$row = $data->row();
					$total_amount_deposite = $row->total_amount_deposite;
					$total_penalty_deposite = $row->total_penalty_deposite;
				} else {
					$total_amount_deposite = 0;
					$total_penalty_deposite = 0;
				}

				$datai = array(
					'total_amount_deposite' => $total_amount_deposite,
					'total_penalty_deposite' => $total_penalty_deposite,
					'total_penalty_undeposite' => $undeposite_penalty
				);
				$this->Common_model->commonUpdate('loans', $datai, 'loan_id', $loan_id);
			}
			//Calcular si ya cancelo 
			$rc1 = $this->Common_model->commonQuery("select * from loans where loan_id = '$loan_id'");
			if ($rc->num_rows() > 0) {
				$m_row1 = $rc1->row();
				$total_pagado = $m_row1->total_amount_deposite;
				$total_a_pagar = $m_row1->total_monto_pagar;
			} else {
				$idc = "-";
			}
			if ($total_a_pagar > $total_pagado){
				//$datai3 = array(
				//	'fecha_cancelacion' => 'pendiente',
				//);
				//$this->Common_model->commonUpdate('loans', $datai3, 'loan_id', $loan_id);
			}else{
				$conver_time = $this->global_lib->get_default_date('', time());
				$hoy1 = $this->global_lib->get_timestamp_from_date($conver_time );
				$datai3 = array(
					'fecha_cancelacion' => $hoy1,
					'estado_recuperacion' =>$txt_recuperacion
				);
				$this->Common_model->commonUpdate('loans', $datai3, 'loan_id', $loan_id);
			}
			//Fin calcular si ya cancelo
		} else if ($emi_type == 'reducing_emi') {
		}



	if($id_recibo > 0){
		$todo = array(
			'estado'=> 1,
			'id_recibo' => $id_recibo,
			'datos' => "Pago realizado"
	
		);
	}else{
		$todo = array(
			'estado'=> 2,
			'id_recibo' => $id_recibo,
			'datos' => "Error al procesar el pago, intentelo de nuevo"
	
		);
	}
	}
		
	$this->response($todo);

/*		header('Content-type: application/json');
		echo json_encode(array('entry_time' => $entry_time));
		exit;*/
	}


	public function generar_get($l_id = NULL, $u_id = Null)
    {
		//Pendiente la Fecha
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		//$l_id = "eccbc87e3";
		//$ed = "1633577797";
		//$ed = $this->global_lib->get_default_date('',$ed);
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
	//	$data['theme']=$theme;
		//$decId = $this->DecryptClientId($l_id);
		//$decId = 3;
		$decId = $l_id;
		$user = $u_id;
		$tod = $this->global_lib->get_default_date('',time());

		
		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					
					where loans.loan_id = $decId");	
		
		$where = ' and loan_payments.entry_date = '.$tod;
		
		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.nota_credi <> 'Y' and loan_payments.loan_id = $decId  $where and loan_payments.deposit_amount <> 0
					order by loan_payments.payment_id DESC");
		$data['detail_payments'] = $this->Common_model->commonQuery("
					select user_id,sum(deposit_amount) as deposit_amount, sum(penalty_deposited) as penalty_deposited, sum(undeposite_penalty_deposited) as undeposite_penalty_deposited,payment_date,id_recibo, hora from loan_payments
					where loan_payments.nota_credi <> 'Y' and loan_id = $decId and loan_payments.user_id = $user and entry_date = '".$tod."'
					and deposit_amount > 0 group by id_recibo
					order by id_recibo  desc");
					
		$data['total_loan_paid'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.nota_credi <> 'Y'and loan_payments.loan_id = $decId and loan_payments.deposit_amount <> 0
					order by loan_payments.payment_id DESC");
		
		$data['query2'] = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
		//echo $lpd->num_rows();
		//exit;
		
		$option_meta = $this->Common_model->commonQuery("select * from options ");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}		
		$this->load->library('pdf');
     //  $html = $this->load->view('default/pdfprueba', $data, true);
	  //$html = $this->load->view('default/report/emi_receipt_app', $data, true);
        //$this->pdf->createPDF($html, 'mypdf');
       //$this->pdf->createPDF($html, 'mypdf', false);
		$this->load->view("$theme/report/emi_receipt_app",$data);
	}

	public function EncryptClientId($id)
	{
		return substr(md5($id), 0, 8).dechex($id);
	}

	public function DecryptClientId($id)
	{
		$md5_8 = substr($id, 0, 8);
		$real_id = hexdec(substr($id, 8));
		return ($md5_8==substr(md5($real_id), 0, 8)) ? $real_id : 0;
	}

	public function loan_get()
	{
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		//$hoy = time();
		//$dia = $this->traducir_dia(date('l', $hoy));
		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{
				$fe_hoy_f = $this->global_lib->get_default_date("", time());
				$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
				$fechaHoy = date('d/m/Y');
				$user_detail = array();
				$datos = $this->authorization_token->validateToken($headers['Authorization']);
				if($datos['status'] == true)
					$id_usr =  $datos['data']->id;
				
		$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where cst.asignado = '$id_usr' and loan_type='personal' and fecha_vencimiento >= '$fe_hoy' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");
		
		//$query = $this->Common_model->commonQuery("SELECT * FROM users ");

        if ($query->num_rows() > 0) {
            foreach($query->result() as $row){

				$fr5 = $row->frecuencia;
				$time_periods = $row->time_periods;
				if ($fr5 == 1) {
					$CantPagos = floatval($time_periods) * 28;
					$sumarsemana = 1;
					$plazosuma = 'days';
					$dias_cuota = 1;
				} else if ($fr5 == 7) {
					$CantPagos = floatval($time_periods) * 4;
					$sumarsemana = 1;
					$plazosuma = 'week';
					$dias_cuota = 7;
				} else if ($fr5 == 15) {
					$CantPagos = floatval($time_periods) * 2;
					$sumarsemana = 2;
					$plazosuma = 'week';
					$dias_cuota = 14;
				} else {
					$CantPagos = floatval($time_periods);
					$sumarsemana = 4;
					$plazosuma = 'week';
					$dias_cuota = 28;
				}
				$cuota_pagada = $row->total_amount_deposite / $row->casignada;
				if (floor($cuota_pagada) == 0) {
					$sc = 1 * $sumarsemana;
				} else {
					$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
				}
				//Calcular Saldo Pendiente
				//Calcular Fecha de Pago
				$transcurrido = time() - $row->loan_date;										
				//$transcurrido = time() - $row->loan_date;
				$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));

				$query2 = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");				
				//Fin Calcular Saldo Pendiente
				$diasValidosAtrasados = 0;
				$dias_noCuentan = 0;
				if($fr5 == 1){
					$fechaCuota = strtotime('-'.$dias_cuota.' days', $row->fecha_primer_cuota);
					$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
					//Validar dias atrasado de acuerdo al campo cobranza
					$cobranza = $row->cobranza;											
					$fechapago = $fechaCuota;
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
					//$diasatraso = $diasValidosAtrasados;
					$diasatraso = $diasValidosAtrasados - $cuota_pagada;
					//Fin validar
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

				/*if($fr5 == 1){											
					$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
				}else{											
					$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date);
				}

				//Validacion dias Feriados
				$diasFEriados = 0;
				$fe_hoy_f = $this->global_lib->get_default_date("", time());
				$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
				$feriados = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
				foreach ($feriados->result() as $row2) {
					//A partir de fecha de proximo pago
					if($row2->fecha < $fe_hoy && $row2->fecha > $ProxPago){
						$diasFEriados = $diasFEriados +1;
					}
				}
				$diasatraso = $diasatraso - $diasFEriados;*/

				if($diasatraso > 0){

							$estado_pago = "No";
							$query2 = $this->Common_model->commonQuery("SELECT lp.deposit_amount, lp.payment_id FROM `loan_payments` lp inner join loans l on lp.loan_id = l.loan_id WHERE lp.entry_date = '$fechaHoy' and lp.nota_credi <> 'Y'and deposit_amount > 0 
							and lp.loan_id = $row->loan_id");
							if ($query2->num_rows() > 0) {
								$estado_pago = "Si";
							}
			//
							//$row = $query->row();
							$contactos = "";
							if($row->customer_mobile != "" && $row->customer_mobile != '0')
								$contactos = $contactos.' '.$row->customer_mobile;
							if($row->cel_tigo != "" && $row->cel_tigo != '0')
								$contactos = $contactos.' '.$row->cel_tigo;
							if($row->cel_claro != "" && $row->cel_claro != '0')
								$contactos = $contactos.' '.$row->cel_claro;
							
							
							//$contactos = $row->customer_mobile.' '.$row->cel_tigo.' '.$row->cel_claro;
							$u['id_prestamo'] = $row->customer_acc_no;
							$u['loan_id'] = $row->loan_id;
							$u['cedula'] = $row->num_identificacion;
							$u['name'] = strtoupper($row->customer_name);
							$u['monto'] = $row->principal_amount;
							$u['cuota'] = $row->casignada;
							$u['depositado'] = $row->total_amount_deposite;
							$u['total_pagar'] = $row->total_monto_pagar;
				//			$u['dia'] = $row->dia_pago;
							if($row->frecuencia == 1)
								$u['dia'] = $row->cobranza;
							else
								$u['dia'] = $row->dia_pago;
							$u['direccion'] = $row->customer_address;
							//$u['telefono1'] = $row->customer_mobile;
							$u['telefono1'] = $contactos;
							$u['estado_pago'] = $estado_pago;				

							array_push($user_detail,$u);
				}
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail
	
			);
        }else{
			$todo = array(
				'estado'=> 1,
				'datos' => "No hay datos"
	
			);
		}
		}
        //$num =  sizeof($user_detail);
        //header('Content-type: application/json');
		//echo json_encode(array('estado' => "1",'usuarios' => $user_detail));
		//echo json_encode($user_detail);
		$this->response($todo);
		
	}
	public function loan_vencida_get()
	{
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		//$hoy = time();
		//$dia = $this->traducir_dia(date('l', $hoy));
		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{

		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
		
		$user_detail = array();
		$datos = $this->authorization_token->validateToken($headers['Authorization']);
		if($datos['status'] == true)
			$id_usr =  $datos['data']->id;
		
		$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where cst.asignado = '$id_usr' and fecha_vencimiento < '$fe_hoy' and loan_type='personal' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");
		
		//$query = $this->Common_model->commonQuery("SELECT * FROM users ");
		$fechaHoy = date('d/m/Y');
        if ($query->num_rows() > 0) {
            foreach($query->result() as $row){

				$estado_pago = "No";
				$query2 = $this->Common_model->commonQuery("SELECT lp.deposit_amount, lp.payment_id FROM `loan_payments` lp inner join loans l on lp.loan_id = l.loan_id WHERE lp.entry_date = '$fechaHoy' and lp.nota_credi <> 'Y'and deposit_amount > 0 
				and lp.loan_id = $row->loan_id");
				if ($query2->num_rows() > 0) {
					$estado_pago = "Si";
				}

				$contactos = "";
				if($row->customer_mobile != "" && $row->customer_mobile != '0')
					$contactos = $contactos.' '.$row->customer_mobile;
				if($row->cel_tigo != "" && $row->cel_tigo != '0')
					$contactos = $contactos.' '.$row->cel_tigo;
				if($row->cel_claro != "" && $row->cel_claro != '0')
					$contactos = $contactos.' '.$row->cel_claro;


			    //$row = $query->row();
				$u['id_prestamo'] = $row->customer_acc_no;
				$u['loan_id'] = $row->loan_id;
				$u['cedula'] = $row->num_identificacion;
			    $u['name'] = strtoupper($row->customer_name);
			    $u['monto'] = $row->principal_amount;
				$u['cuota'] = $row->casignada;
				$u['depositado'] = $row->total_amount_deposite;
				$u['total_pagar'] = $row->total_monto_pagar;
	//			$u['dia'] = $row->dia_pago;
				if($row->frecuencia == 1)
					$u['dia'] = $row->cobranza;
				else
					$u['dia'] = $row->dia_pago;
				$u['direccion'] = $row->customer_address;
				$u['telefono1'] = $contactos;
				$u['estado_pago'] = $estado_pago;				

                array_push($user_detail,$u);
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail
	
			);
        }else{
			$todo = array(
				'estado'=> 1,
				'datos' => "No hay datos"
	
			);
		}
		}
        //$num =  sizeof($user_detail);
        //header('Content-type: application/json');
		//echo json_encode(array('estado' => "1",'usuarios' => $user_detail));
		//echo json_encode($user_detail);
		$this->response($todo);
		
	}
	public function loan_today_get($dia=null)
	{
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		//$hoy = time();
		//$dia = $this->traducir_dia(date('l', $hoy));
		// Obtener el día de hoy en letra
$dia_letra = date('l'); // Esto devuelve el nombre completo del día, por ejemplo, "Thursday"

// Si deseas obtener el nombre del día en español, puedes hacer una traducción simple
$nombre_dia_espanol = '';

switch ($dia_letra) {
    case 'Monday':
        $nombre_dia_espanol = 'Lunes';
        break;
    case 'Tuesday':
        $nombre_dia_espanol = 'Martes';
        break;
    case 'Wednesday':
        $nombre_dia_espanol = 'Miércoles';
        break;
    case 'Thursday':
        $nombre_dia_espanol = 'Jueves';
        break;
    case 'Friday':
        $nombre_dia_espanol = 'Viernes';
        break;
    case 'Saturday':
        $nombre_dia_espanol = 'Sabado';
        break;
    case 'Sunday':
        $nombre_dia_espanol = 'Domingo';
        break;
}


		$query2 = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
		$HoyFEriado = 0;
		//Validacion dias Feriados						
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
		foreach ($query2->result() as $row2) {							
			if($row2->fecha == $fe_hoy){
				$HoyFEriado = 1;
			}else{
				$HoyFEriado = 0;
			}
		}

		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else if($HoyFEriado == 1){
			$todo = array(
				'estado'=> 2,
				'datos' => "Hoy es dia Feriado...",
			);		
		}else{
		
		//$dia = "Sabados";
		//Se comenta por el momento pagos diarios cod 08-09-2023
	/*	if($dia == "Sabados"){
			$Dia_cobranza1 = "Lunes a Sabados";
			$Dia_cobranza2 = "Lunes a Domingo";
		}else if($dia == "Domingo"){
			$Dia_cobranza1 = "Lunes a Domingo";
		}else{
			$Dia_cobranza1 = "Lunes a Viernes";
		}*/
		$user_detail = array();
		$datos = $this->authorization_token->validateToken($headers['Authorization']);
		if($datos['status'] == true)
			$id_usr =  $datos['data']->id;
		
		/*$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where loan_type='personal' and loan_status = 'open' and dia_pago='$dia' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");*/
				
	/*	if($dia == "Sabados"){
			$where = " and (dia_pago='$dia' or (cobranza = '$Dia_cobranza1' or cobranza  = '$Dia_cobranza2'))";
		}else if($dia == "Domingo"){
			$where = " and (dia_pago='$dia' or cobranza = '$Dia_cobranza1')";
		}else{			
			$where = " and (dia_pago='$dia' or frecuencia = '1')";
		}	*/
		
		
		/*$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where cst.asignado = '$id_usr' and loan_type='personal' and loan_status = 'open' $where and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");*/
		$fechaHoy = date('d/m/Y');

		$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where cst.asignado = '$id_usr' and loan_type='personal' and (dia_pago = '$nombre_dia_espanol' or frecuencia = 1)and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");

		
		
        if ($query->num_rows() > 0) {
            foreach($query->result() as $row){

					//Toca pagar hoy y no adelantan cuotas, y dias atraso
						$fr5 = $row->frecuencia;
						$time_periods = $row->time_periods;
						if ($fr5 == 1) {
							$CantPagos = floatval($time_periods) * 28;
							$sumarsemana = 1;
							$plazosuma = 'days';
							$dias_cuota = 1;
						}else if ($fr5 == 7) {
							$CantPagos = floatval($time_periods) * 4;
							$sumarsemana = 1;
							$plazosuma = 'week';
							$dias_cuota = 7;
						} else if ($fr5 == 15) {
							$CantPagos = floatval($time_periods) * 2;
							$sumarsemana = 2;
							$plazosuma = 'week';
							$dias_cuota = 14;
						} else {
							$CantPagos = $time_periods;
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
						//$simularFEcha = "1679292000";
						$transcurrido = time() - $row->loan_date;
						$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));										
						
						//$saldo_pendiente = $cuota_atrasada * $row->casignada;
						
						//Fin calcular si cartera esta vencida el saldo
						$diasValidosAtrasados = 0;
						$dias_noCuentan = 0;
						if($fr5 == 1){											
							$fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
							$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
							//Validar dias atrasado de acuerdo al campo cobranza
							$cobranza = $row->cobranza;											
							$fechapago = $fechaCuota;
							//$fechapago = strtotime('-'.$sumarsemana.' days', $fechapago);
							$diasFeriado = 0 ;
							for($s = 1; $s <= $diasatraso; $s++){
								$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
								$dia_val = date('l', $fechapago);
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
										if($dia_val == 'Sunday' || $dia_val == 'Saturday'){														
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
							//$diasatraso = $diasValidosAtrasados;
							$diasatraso = $diasValidosAtrasados - $cuota_pagada;
							//Fin validar
							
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

						if($fr5 == 1 ){
							/*$cuota_al_dia = $diasatraso/$dias_cuota;
							$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
							$diasatraso = $cuota_atrasada;*/
							$cuota_atrasada = round($diasatraso,2);
						}else{
							$ptranscurridodias = $ptranscurridodias - $dias_noCuentan;
							$cuota_al_dia = $ptranscurridodias / $dias_cuota;
							//$cuota_al_dia = $diasatraso / $dias_cuota;
							//$cuota_atrasada =floor($cuota_al_dia) - $cuota_pagada;
							$cuota_atrasada = round(floor($cuota_al_dia) - $cuota_pagada, 2);
						}

					//fin validar dias atraso
					if($cuota_atrasada > 0){


						$query3 = $this->Common_model->commonQuery("SELECT lp.deposit_amount, lp.payment_id FROM `loan_payments` lp inner join loans l on lp.loan_id = l.loan_id WHERE lp.entry_date = '$fechaHoy' and lp.nota_credi <> 'Y'and deposit_amount > 0 
						and lp.loan_id = $row->loan_id");
						$estado_pago = "No";
						if ($query3->num_rows() > 0) {
							$estado_pago = "Si";
						}


						$contactos = "";
						if($row->customer_mobile != "" && $row->customer_mobile != '0')
							$contactos = $contactos.' '.$row->customer_mobile;
						if($row->cel_tigo != "" && $row->cel_tigo != '0')
							$contactos = $contactos.' '.$row->cel_tigo;
						if($row->cel_claro != "" && $row->cel_claro != '0')
							$contactos = $contactos.' '.$row->cel_claro;

							//if($row->dia_pago == $nombre_dia_espanol){
								//$row = $query->row();				
								$u['id_prestamo'] = $row->customer_acc_no;
								$u['loan_id'] = $row->loan_id;
								$u['cedula'] = $row->num_identificacion;
								$u['name'] = strtoupper($row->customer_name);
								$u['monto'] = $row->principal_amount;
								$u['cuota'] = $row->casignada;
								$u['depositado'] = $row->total_amount_deposite;
								$u['total_pagar'] = $row->total_monto_pagar;
								if($row->frecuencia == 1)
									$u['dia'] = $row->cobranza;
								else
									$u['dia'] = $row->dia_pago;
								$u['direccion'] = $row->customer_address;
								$u['telefono1'] = $contactos;
								$u['estado_pago'] = $estado_pago;	
								array_push($user_detail,$u);
							//}
							// array_push($user_detail,$u);
				}
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail
	
			);

        }else{
			$todo = array(
				'estado'=> 3,
				'datos' => "No hay datos"
	
			);
		}
		
		}
		
        //$num =  sizeof($user_detail);
        //header('Content-type: application/json');
		//echo json_encode(array('estado' => "1",'usuarios' => $user_detail));
		//echo json_encode($user_detail);
		$this->response($todo);
		
	}
	public function loan_total_get()
	{
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');


		$query2 = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
		$HoyFEriado = 0;
		//Validacion dias Feriados						
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
		foreach ($query2->result() as $row2) {							
			if($row2->fecha == $fe_hoy){
				$HoyFEriado = 1;
			}else{
				$HoyFEriado = 0;
			}
		}

		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else if($HoyFEriado == 1){
			$todo = array(
				'estado'=> 2,
				'datos' => "Hoy es dia Feriado...",
			);		
		}else{
		
		$user_detail = array();
		$datos = $this->authorization_token->validateToken($headers['Authorization']);
		if($datos['status'] == true)
			$id_usr =  $datos['data']->id;
		
		
		$fechaHoy = date('d/m/Y');

		$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where cst.asignado = '$id_usr' and loan_type='personal' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");
		
		
        if ($query->num_rows() > 0) {
            foreach($query->result() as $row){

				$query2 = $this->Common_model->commonQuery("SELECT lp.deposit_amount, lp.payment_id FROM `loan_payments` lp inner join loans l on lp.loan_id = l.loan_id WHERE lp.entry_date = '$fechaHoy' and lp.nota_credi <> 'Y'and deposit_amount > 0 
				and lp.loan_id = $row->loan_id");
				$estado_pago = "No";
			if ($query2->num_rows() > 0) {
				$estado_pago = "Si";
			}


			$contactos = "";
			if($row->customer_mobile != "" && $row->customer_mobile != '0')
				$contactos = $contactos.' '.$row->customer_mobile;
			if($row->cel_tigo != "" && $row->cel_tigo != '0')
				$contactos = $contactos.' '.$row->cel_tigo;
			if($row->cel_claro != "" && $row->cel_claro != '0')
				$contactos = $contactos.' '.$row->cel_claro;

				//if($row->dia_pago == $nombre_dia_espanol){
					//$row = $query->row();				
					$u['id_prestamo'] = $row->customer_acc_no;
					$u['loan_id'] = $row->loan_id;
					$u['cedula'] = $row->num_identificacion;
					$u['name'] = strtoupper($row->customer_name);
					$u['monto'] = $row->principal_amount;
					$u['cuota'] = $row->casignada;
					$u['depositado'] = $row->total_amount_deposite;
					$u['total_pagar'] = $row->total_monto_pagar;
					if($row->frecuencia == 1)
						$u['dia'] = $row->cobranza;
					else
						$u['dia'] = $row->dia_pago;
					$u['direccion'] = $row->customer_address;
					$u['telefono1'] = $contactos;
					$u['estado_pago'] = $estado_pago;	
					array_push($user_detail,$u);
				//}
               // array_push($user_detail,$u);
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail
	
			);

        }else{
			$todo = array(
				'estado'=> 3,
				'datos' => "No hay datos"
	
			);
		}
		
		}
		
        //$num =  sizeof($user_detail);
        //header('Content-type: application/json');
		//echo json_encode(array('estado' => "1",'usuarios' => $user_detail));
		//echo json_encode($user_detail);
		$this->response($todo);
		
	}


	public function GetLoan_get($id=0)
	{
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{
		
		$user_detail = array();
		
		//Calculo dia de atraso
		$data1 = $this->Common_model->commonQuery("
				select * from loans 
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loans.loan_id = $id");
		$query2 = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
		//if($data1->num_rows > 0){
			$loan_detail = $data1->row();
			$fr = $loan_detail->frecuencia;
			if ($fr == 1) {
				$pl = $loan_detail->time_periods * 28;
				$sumarsemana = 1;
				$plazosuma = 'days';
				$dias_cuota = 1;
			} else if ($fr == 7) {
				$pl = $loan_detail->time_periods * 4;
				$sumarsemana = 1;
				$plazosuma = 'week';
				$dias_cuota = 7;
			} else if ($fr == 15) {
				$pl = $loan_detail->time_periods * 2;
				$sumarsemana = 2;
				$plazosuma = 'week';
				$dias_cuota = 14;
			} else {
				$pl = $loan_detail->time_periods;
				$sumarsemana = 4;
				$plazosuma = 'week';
				$dias_cuota = 28;
			}
			$totalpagar = $loan_detail->total_monto_pagar;
			$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
			if (floor($cuota_pagada) == 0) {
				$sc = 1 * $sumarsemana;
			} else {
				$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
			}

		//	$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));
			$transcurrido = time() - $loan_detail->loan_date;
			$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
			//Fin Calculo dia de atraso

			//Validacion FEriado
			//Validar Fecha proxima Cuota									
			if($fr == 1){				
				$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota);
			}else{										
				$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date);
			}

			//Validacion dias Feriados
			//$diasFEriados = 0;
			$fe_hoy_f = $this->global_lib->get_default_date("", time());
			$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
			/*foreach ($query2->result() as $row2) {
				//A partir de fecha de proximo pago
				if($row2->fecha < $fe_hoy && $row2->fecha > $ProxPago){
					$diasFEriados = $diasFEriados +1;
				}
			}
			
			$diasatraso = $diasatraso - $diasFEriados;*/
			//Fin Validacion feriado

			//Calculo de movimiento cuota
			$mv_cuota = round($loan_detail->total_cuotas) . ' - ' . $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->total_amount_deposite / $loan_detail->casignada) . ' = ' . $this->global_lib->moneyFormaterWithoutSymbol((($totalpagar)  - $loan_detail->total_amount_deposite) / $loan_detail->casignada);

			//Calculo saldo total
			$data2 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $id and deposit_amount > 0
				order by payment_id DESC 
				limit 1");
				if ($data2->num_rows() > 0) {
					$loan_payment_last_row = $data2->row();
					$due_date = $loan_payment_last_row->due_date;
		
				} else {
					$due_date = $loan_detail->loan_date;
				}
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
				$penalty_per_day = (($loan_detail->casignada * $loan_detail->penalty) / 100);
			$saldo_total = $this->global_lib->moneyFormaterWithoutSymbol(($totalpagar - $loan_detail->total_amount_deposite) + ($due_days * $penalty_per_day));

			//Caculo saldo principal
			$saldoprincipal = $loan_detail->principal_amount - ($loan_detail->principal_amount / $totalpagar * $loan_detail->total_amount_deposite);

			//Calculo monto restante de cuota
			$diasValidosAtrasados = 0;
			$dias_noCuentan = 0;
			if($loan_detail->frecuencia == 1){
				$transcurrido = time() - $loan_detail->fecha_primer_cuota;

				$fechaCuota =strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota);
				$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
					//Validar dias atrasado de acuerdo al campo cobranza
				$cobranza = $loan_detail->cobranza;											
				$fechapago1 = $fechaCuota;
				$diasFeriado = 0 ;
				for($s = 1; $s <= $diasatraso; $s++){
					$fechapago1 = strtotime('+'.$dias_cuota.' days', $fechapago1);
					$dia_val = date('l', $fechapago1);
					//$dia_val = "Martes";
					$fer = 0;
					foreach ($query2->result() as $row2) {
						//A partir de fecha de proximo pago
						if($row2->fecha == $fechapago1){
							$fer = 1;
							$diasFeriado = $diasFeriado +1;
						}
					}
					if($fer == 0){
						if($cobranza == "Lunes a Viernes"){
							if($dia_val == 'Sunday' || $dia_val == 'Saturday'){	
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
				//$diasValidosAtrasados = $diasValidosAtrasados - $cuota_pagada;
				//$diasValidosAtrasados = $diasValidosAtrasados - $diasFEriados;
				$diasatraso = $diasValidosAtrasados - $cuota_pagada;

			}else{
				//$transcurrido = time() - $loan_detail->loan_date;
				$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));
				$ContadorPagos = 1;
				
				$fechaPaga = $loan_detail->loan_date;
				//Se valida dias feriados
				for($s = 0; $ContadorPagos <= $pl; $s++){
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
			
			//$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
			if($loan_detail->frecuencia == 1){
				//$cuota_al_dia = $diasValidosAtrasados / $dias_cuota;
				//$cuota_atrasada = $diasValidosAtrasados;	
				$cuota_atrasada = round($diasatraso,2);			
			}else{
				
				$ptranscurridodias = $ptranscurridodias - $dias_noCuentan;
				$cuota_al_dia = $ptranscurridodias / $dias_cuota;
				//$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
				$cuota_atrasada = round(floor($cuota_al_dia) - $cuota_pagada, 2);
			
			}
			
			//$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
			//$saldo_pendiente = $cuota_atrasada * $loan_detail->casignada;
			
			if ($loan_detail->fecha_vencimiento < $fe_hoy)
				$saldo_pendiente = $loan_detail->total_monto_pagar - $loan_detail->total_amount_deposite;
			else
				$saldo_pendiente = $cuota_atrasada * $loan_detail->casignada;

			if($diasatraso > 0)
				$diasatraso = ceil($diasatraso);// redondear al entero superior
		
		
			if($saldo_pendiente < 0)
				$saldo_pendiente = 0;

			//Proxima cuota
			$due_months = floor($datediff / (60 * 60 * 24 * 30));
			//$next_due_date = $this->global_lib->get_default_date("", strtotime('+' . $due_months . ' month', $next_month));

			//Llenar Datos
			$u['id_prestamo'] = $loan_detail->customer_acc_no;
			$u['nombre'] = $loan_detail->customer_name;
			$u['desembolso'] = $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->principal_amount);
			$u['cuota'] = $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->casignada);
			if($loan_detail->frecuencia == 1){
				if($diasatraso < 0)
					$diasatraso = 0;
				$u['dia_atraso'] = $diasatraso;

			}else{
				if($diasatraso < 0)
					$diasatraso = 0;
				$u['dia_atraso'] = $diasatraso;
			}			
			$u['mov_cuota'] = $mv_cuota;
			$u['saldo_total'] = $saldo_total;
			$u['saldo_pri'] = $this->global_lib->moneyFormaterWithoutSymbol($saldoprincipal);
			$u['saldo_pen_cuota'] = $this->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente);
			//$u['prox_cuota'] = $next_due_date;
			array_push($user_detail, $u);
		//}

	$todo = array(
		'estado'=> 1,
		'datos' => $user_detail

	);

		}
		
		$this->response($todo);
		
	}

	public function login_get($usr=null, $pass=null){

		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');

		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$user_detail = array();

		$sql="select user_id, nombres, apellidos, codigo from users where user_name='".$usr."' and user_pass = '".md5($pass)."'";
		$detail = $this->Common_model->commonQuery($sql);
		//usuario existe
		if($detail->num_rows()>0)
		{		
			$data=$detail->row();
			//verifica permiso para uso de app
			$sql2="select ac_app from roles where id_user= ".$data->user_id;
			$roles = $this->Common_model->commonQuery($sql2);
			if($roles->num_rows()>0){
				$r = $roles->row();
				if($r->ac_app == "Y")
				{
					$datosss = array( 
						'id_user' => $data->user_id,
						'fecha' => time(),
						'medio' => "APP"
						);
					
					$cu = $this->Common_model->commonInsert('acceso',$datosss);
		
					/*$u['estado'] = $data->estado;
					$u['tipo'] = $data->user_type;
					$u['nombres'] = $data->nombres." ".$data->apellidos;
					$u['codigo'] = $data->codigo;
					$u['cargo'] = $data->cargo;
					$u['id'] = $data->user_id;*/
					
					//array_push($user_detail, $u);	
					
					$dataTok = array(
						'id'=> $data->user_id,
						'nombre' => $data->nombres." ".$data->apellidos
					);
					$token = $this->authorization_token->generateToken($dataTok);

					$todo = array(
						'estado'=> 1,
						'id' => $data->user_id,
						'nombre' => $data->nombres." ".$data->apellidos,
						'codigo' => $data->codigo,
						'token' => $token
					);
			
				}else{
					$todo = array(
						'estado'=> 2,
						'datos' => "No tiene permisos, Contactar al admin."
				
					);
				}

			}
			
		}else{
			$todo = array(
				'estado'=> 2,
				'datos' => "Datos incorrectos validar Usuario-Password"
			);
		}

		$this->response($todo);
		 
	}

	public function allPay_today_get()
	{
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');

		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{
		
		$user_detail = array();

		$tod = $this->global_lib->get_default_date('',time());
		$payment_date = $this->global_lib->get_timestamp_from_date($tod, 'start');

			$detail_payments_today = $this->Common_model->commonQuery("
			select  l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv,lp.entry_date,lp.due_date, lp.user_id as idrecibe, medio from loan_payments as lp
			inner join loans l on l.loan_id=lp.loan_id where lp.entry_date = '".$tod."'
			and lp.nota_credi <> 'Y'and deposit_amount > 0 group by lp.id_recibo
			 order by lp.id_recibo  desc");			
			$data['filtro'] = 1;

		$totales = 0;
        if ($detail_payments_today->num_rows() > 0) {
            foreach($detail_payments_today->result() as $row){
			    //$row = $query->row();
				$rcte = $this->Common_model->commonQuery("select * from customers where customer_ID = "."'".$row->cte."'");
							if ($rcte->num_rows() > 0) {
								$rowcte = $rcte->row();
							}
				$u['fecha'] = date("d-m-Y",$row->payment_date);
				$u['nom_cte'] = $rowcte->customer_name;
				$u['num_tran'] = $row->id_recibo;
			    $u['total_abono'] = $row->abono;

                array_push($user_detail,$u);
				$totales = $totales + $row->abono;
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail,
				'totales' => $totales
	
			);
        }else{
			$todo = array(
				'estado'=> 3,
				'datos' => "No ha realizado pagos",
				'totales' => $totales
	
			);
		}
		}
		
        //$num =  sizeof($user_detail);
        //header('Content-type: application/json');
		//echo json_encode(array('estado' => "1",'usuarios' => $user_detail));
		//echo json_encode($user_detail);
		$this->response($todo);
		
	}

	public function allPay_user_get($id_user= NULL)
	{		
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{

		//$hoy = time();
		//$dia = $this->traducir_dia(date('l', $hoy));
		
		$user_detail = array();
		
/*		$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where loan_type='personal' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");*/
		
		//$query = $this->Common_model->commonQuery("SELECT * FROM users ");

		$tod = $this->global_lib->get_default_date('',time());
		$payment_date = $this->global_lib->get_timestamp_from_date($tod, 'start');

			$detail_payments_today = $this->Common_model->commonQuery("
			select  l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv,lp.entry_date,lp.due_date, lp.user_id as idrecibe, medio from loan_payments as lp
			inner join loans l on l.loan_id=lp.loan_id where lp.entry_date = '".$tod."' and lp.user_id = $id_user
			and lp.nota_credi <> 'Y'and deposit_amount > 0 group by lp.id_recibo
			 order by lp.id_recibo  desc");			
			$data['filtro'] = 1;

		$totales = 0;
        if ($detail_payments_today->num_rows() > 0) {
            foreach($detail_payments_today->result() as $row){
			    //$row = $query->row();
				$rcte = $this->Common_model->commonQuery("select customer_name as nom, num_identificacion as ced from customers where customer_ID = "."'".$row->cte."'");
							if ($rcte->num_rows() > 0) {
								$rowcte = $rcte->row();
							}
				//$u['fecha'] = date("d-m-Y",$row->payment_date);
				$u['cedula'] = $rowcte->ced;
				$u['nombre'] = $rowcte->nom;
				$u['transaccion'] = $row->id_recibo;
			    $u['pago'] = $row->abono;

                array_push($user_detail,$u);
				$totales = $totales + $row->abono;
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail,
				'totales' => $this->global_lib->moneyFormaterWithoutSymbol($totales)
	
			);
        }else{
			$todo = array(
				'estado'=> 2,
				'datos' => "No ha realizado pagos",
				'totales' => $this->global_lib->moneyFormaterWithoutSymbol($totales)
	
			);
		}
		
        //$num =  sizeof($user_detail);
        //header('Content-type: application/json');
		//echo json_encode(array('estado' => "1",'usuarios' => $user_detail));
		//echo json_encode($user_detail);
		}
		
		$this->response($todo);
		
	}

	public function branches_get()
	{
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$user_detail = array();		
		$query_su = $this->Common_model->commonQuery("SELECT id_sucursal, nombre,url,telefono FROM branch");
		
        if ($query_su->num_rows() > 0) {
            foreach($query_su->result() as $row){			    
				$u['id'] = $row->id_sucursal;
				$u['nombre'] = $row->nombre;
				$u['telefono'] = $row->telefono;
				$u['url'] = $row->url;

                array_push($user_detail,$u);				
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail				
	
			);
        }else{
			$todo = array(
				'estado'=> 2,
				'datos' => "No hay sucursales"
			);
		}
		$this->response($todo);
	}

	public function getDatosTok($headers = null){
		$this->load->model('Common_model');
		$band = 0;
		//$headers = $this->input->request_headers();
		//$datos = $this->validarTok($headers);
		$datos = $this->authorization_token->validateToken($headers['Authorization']);
		if($datos['status'] == true){
			$id_usr =  $datos['data']->id;
		    $sql="select user_name from users where user_id='".$id_usr."' ";
			$detail = $this->Common_model->commonQuery($sql);
			//usuario existe
			if($detail->num_rows()>0)
			{		
				$data=$detail->row();
				//verifica permiso para uso de app
				$sql2="select ac_app from roles where id_user= ".$id_usr;
				$roles = $this->Common_model->commonQuery($sql2);
				if($roles->num_rows()>0){
					$r = $roles->row();
					if($r->ac_app == "Y")
					{
						$band = $id_usr;

					}
				}
			}
			
			//$this->response($datos);
		}
		//return $band;
		return $band;
		//$this->response($datos);
	}

	/*public function validarTok($hds = null){
		$headers = $this->input->request_headers();
		$decodeToken = $this->authorization_token->validateToken($headers['Authorization']);
		$this->response($decodeToken);
	}*/

	//Sin conexion a datos m.
	public function loanDetalleTotal_get()
	{
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		
		$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);		
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{
		
		$user_detail = array();
		
		$query = $this->Common_model->commonQuery("select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where loan_type='personal' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) 
				order by cst.customer_name asc");
		
		//$query = $this->Common_model->commonQuery("SELECT * FROM users ");

        if ($query->num_rows() > 0) {
            foreach($query->result() as $row){
			    //$row = $query->row();
				$u['id_prestamo'] = $row->customer_acc_no;
				$u['loan_id'] = $row->loan_id;
				$u['cedula'] = $row->num_identificacion;
			    $u['name'] = $row->customer_name;
			    $u['monto'] = $row->principal_amount;
				$u['cuota'] = $row->casignada;
				$u['depositado'] = $row->total_amount_deposite;
				$u['total_pagar'] = $row->total_monto_pagar;
				$u['dia'] = $row->dia_pago;
				$u['direccion'] = $row->customer_address;
				//Fin detalle

                array_push($user_detail,$u);
            }
			$todo = array(
				'estado'=> 1,
				'datos' => $user_detail
	
			);
		//	$todo = $user_detail;
        }else{
			$todo = array(
				'estado'=> 1,
				'datos' => "No hay datos"
	
			);
		}
		}
        //$num =  sizeof($user_detail);
        //header('Content-type: application/json');
		//echo json_encode(array('estado' => "1",'usuarios' => $user_detail));
		//echo json_encode($user_detail);
		
		$this->response($todo);
		//$this->response($user_detail);
		
	}


}