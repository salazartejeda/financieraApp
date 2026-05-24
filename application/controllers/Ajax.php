<?php if (!defined('BASEPATH')) exit('No direct script access allowed');


	include(APPPATH.'config/database.php');


class Ajax extends MY_Controller
{

	public function index()
	{		
		redirect('/main', 'location');
	}

	public function upload_images_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$target = "";
		if ($user_type == 'guarantor')
			$target = 'guarantor/';
		else if ($user_type == 'customer')
			$target = 'customer/';
		if (isset($_FILES) && !empty($_FILES)) {
			$name = $_FILES["img"]["name"];
			$path_parts = pathinfo($_FILES["img"]["name"]);
			$extension = $path_parts['extension'];
			$actual_name = $path_parts['filename'];
			$exp_data = explode(' ', $actual_name);
			$actual_name = implode('_', $exp_data);
			$name = $actual_name . '-' . time() . "." . $extension;
			$CI->simpleimage->load($_FILES['img']['tmp_name']);
			$CI->simpleimage->save('uploads/' . $target . $name);
			header('Content-type: application/json');
			echo json_encode(array('img_url' => base_url() . 'uploads/' . $target . $name, 'img_name' => $name));
		}
	}

	public function delete_images_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->model('Common_model');
		$this->load->library('Global_lib');
		$target = "";
		if ($user_type == 'guarantor')
			$target = 'guarantor/';
		else if ($user_type == 'customer')
			$target = 'customer/';

		if (file_exists('uploads/' . $target . $img_name)) {
			unlink('uploads/' . $target . $img_name);
		}

		if (isset($customer_id) && isset($field_name)) {
			$datai = array(
				$field_name => ""
			);
			$encId = $this->DecryptClientId($customer_id);
			$this->Common_model->commonUpdate('customers', $datai, 'customer_ID', $encId);
		}
		if (isset($guarantor_id) && isset($field_name)) {
			$datai = array(
				$field_name => ""
			);
			$encId = $this->DecryptClientId($guarantor_id);
			$this->Common_model->commonUpdate('guarantors', $datai, 'guarantor_ID', $encId);
		}

		echo 'success';
	}

	public function fetch_guarantor_details()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$guarantor_detail = array();
		$encId = $this->DecryptClientId($id);
		$result = $this->Common_model->commonQuery("select * from guarantors where guarantor_ID = $encId");
		if ($result->num_rows() > 0) {
			$guarantor_row = $result->row();
			$guarantor_detail['name'] = $guarantor_row->guarantor_name;
			$guarantor_detail['mobile'] = $guarantor_row->guarantor_mobile;
			$guarantor_detail['tconocerlo'] = $guarantor_row->guarantor_tconocerlo;
			$guarantor_detail['address'] = $guarantor_row->guarantor_address;
			$guarantor_detail['photo_proof'] = $guarantor_row->guarantor_photo_proof;
			$guarantor_detail['photo_proof_url'] = base_url() . '/uploads/guarantor/' . $guarantor_row->guarantor_photo_proof;
			$guarantor_detail['id_proof'] = $guarantor_row->guarantor_id_proof;
			$guarantor_detail['id_proof_url'] = base_url() . '/uploads/guarantor/' . $guarantor_row->guarantor_id_proof;
		}

		header('Content-type: application/json');
		echo json_encode(array('guarantor_detail' => $guarantor_detail));
	}
	public function fetch_fiador_details()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$fiador_detail = array();
		$encId = $this->DecryptClientId($id);
		$result = $this->Common_model->commonQuery("select * from fiadores where id_fiador = $encId");
		if ($result->num_rows() > 0) {
			$fiador_row = $result->row();
			$fiador_detail['nombres'] = $fiador_row->nombres;
			$fiador_detail['cedula'] = $fiador_row->cedula;
			$fiador_detail['genero'] = $fiador_row->genero;
			$fiador_detail['celular'] = $fiador_row->celular;
			$fiador_detail['direccion'] = $fiador_row->direccion;
			//New Codigo
		}
		header('Content-type: application/json');
		echo json_encode(array('fiador_detail' => $fiador_detail));
	}

	public function fetch_customer_details()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$customer_detail = array();
		$encId = $this->DecryptClientId($id);
		$result = $this->Common_model->commonQuery("select * from clientes where customer_ID = $encId");
		if ($result->num_rows() > 0) {
			$customer_row = $result->row();
			$customer_detail['name'] = $customer_row->customer_name;
			$customer_detail['mobile'] = $customer_row->customer_mobile;
			$customer_detail['address'] = $customer_row->customer_address;
			//New Codigo
			$customer_detail['nacionalidad'] = $customer_row->nacionalidad;
			//$customer_detail['celTigo'] = $customer_row->customer_mobile;
			//$customer_detail['direccion'] = $customer_row->customer_address;
			$customer_detail['ciclo'] = $customer_row->ciclo;
			$customer_detail['clx'] = $customer_row->ciclo;
			$customer_detail['CustomerAccountNo'] = $customer_row->customer_acc_no;
			$customer_detail['genero'] = $customer_row->genero;
			$customer_detail['identif_list'] = $customer_row->tipo_identificacion;
			$customer_detail['o_t_idetif'] = $customer_row->otro_tipo_identif;
			$customer_detail['num_identi'] = $customer_row->num_identificacion;
			$customer_detail['fe_emi'] = $this->global_lib->get_default_date('', $customer_row->fecha_emision);
			$customer_detail['fe_ven'] = $this->global_lib->get_default_date('', $customer_row->fe_vencimiento);
			$customer_detail['fe_nac'] = $this->global_lib->get_default_date('', $customer_row->fe_nacimiento);
			$customer_detail['edad'] = $customer_row->edad;
			$customer_detail['escol'] = $customer_row->escolaridad;
			$customer_detail['profesion'] = $customer_row->profesion;
			$customer_detail['oficio'] = $customer_row->oficio;
			$customer_detail['e_civil'] = $customer_row->estado_civil;
			$customer_detail['cel_claro'] = $customer_row->cel_claro;
			$customer_detail['cel_tigo'] = $customer_row->cel_tigo;
			$customer_detail['depart'] = $customer_row->departamento;
			$customer_detail['municipio'] = $customer_row->municipio;
			$customer_detail['barrio'] = $customer_row->barrio;
			$customer_detail['zona'] = $customer_row->zona;
			$customer_detail['vivienda'] = $customer_row->vivienda;
			$customer_detail['nom_dueno'] = $customer_row->nom_dueno;
			$customer_detail['t_residir'] = $customer_row->t_residir;
			$customer_detail['nom_cony'] = $customer_row->nom_conyuge;
			$customer_detail['ape_cony'] = $customer_row->ape_conyuge;
			$customer_detail['oficio_con'] = $customer_row->oficio_con;
			$customer_detail['salario'] = $customer_row->salario;
			$customer_detail['n_m_fami'] = $customer_row->num_miembro_fami;
			$customer_detail['n_depen'] = $customer_row->num_dependen;
			$customer_detail['tip_neg'] = $customer_row->tipo_negocio;
			$customer_detail['act_econo'] = $customer_row->act_economica;
			$customer_detail['act_seg_econo'] = $customer_row->act_secun_econo;
			$customer_detail['exper'] = $customer_row->experiencia;
			$customer_detail['orig_fonds'] = $customer_row->origen_fondos;
			$customer_detail['t_operar'] = $customer_row->tiempo_ope;
			$customer_detail['o_ingre'] = $customer_row->otros_ingresos;
			$customer_detail['otr_t_ingre'] = $customer_row->otros_ingreso_recib;
			$customer_detail['ingredia'] = $customer_row->ingreso_x_dia;
			$customer_detail['dir_neg'] = $customer_row->direccion_neg;
			$customer_detail['monto_oingresos'] = $customer_row->monto_oingresos;

			$customer_detail['i_buenos'] = $customer_row->i_buenos;
			$customer_detail['i_regular'] = $customer_row->i_regular;
			$customer_detail['i_bajos'] = $customer_row->i_bajos;
			$customer_detail['d_bueno'] = $customer_row->d_bueno;
			$customer_detail['i_promedio'] = $customer_row->i_promedio;
			$customer_detail['asignado'] = $customer_row->asignado;
			//fin cod

			//Fin New Codigo
			$customer_detail['photo_proof'] = $customer_row->customer_photo_proof;
			$customer_detail['photo_proof_url'] = base_url() . '/uploads/customer/' . $customer_row->customer_photo_proof;
			$customer_detail['id_proof'] = $customer_row->customer_id_proof;
			$customer_detail['id_proof_url'] = base_url() . '/uploads/customer/' . $customer_row->customer_id_proof;
			$customer_detail['id2_proof'] = $customer_row->customer_id2_proof;
			$customer_detail['id2_proof_url'] = base_url() . '/uploads/customer/' . $customer_row->customer_id2_proof;
		}

		header('Content-type: application/json');
		echo json_encode(array('customer_detail' => $customer_detail));
	}

	public function add_guarantor_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$datai = array(
			'guarantor_name' => trim($guarantor_name),
			'guarantor_mobile' => trim($guarantor_mobile),
			'guarantor_tconocerlo' => trim($guarantor_tconocerlo),
			'guarantor_address' => trim($guarantor_address),
			'entry_date' => time(),
			'current_status' => 'publish',
			'guarantor_photo_proof' => $guarantor_photo_proof,
			'guarantor_id_proof' => $guarantor_id_proof,
			'user_id' => $user_id
		);

		$post_id = $this->Common_model->commonInsert('guarantors', $datai);
		$encId = $this->EncryptClientId($post_id);
		header('Content-type: application/json');
		echo json_encode(array('guarantor_id' => $encId, 'guarantor_name' => trim($guarantor_name)));
	}

	public function open_add_loan_model_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog" >
					<div class="modal-content">
					  <form method="POST" name="add_loan_form" id="add_loan_form" class="add_loan_form">
					  <div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title">' . mlx_get_lang("Agregar Datos del Credito Solicitado") . '</h4>
					  </div>
					  <div class="modal-body">
						<div class="row">
							<div class="col-md-9">
								<span><input class="minimal" type="radio" name="loan_type" value="ploan" checked="checked" id="p_loan_type">&nbsp;&nbsp;<label for="p_loan_type">' . mlx_get_lang("Condiciones del Prestamo") . '</label></span>
								<span style="display: none;"><input class="minimal" type="radio" name="loan_type" value="vloan" id="v_loan_type">&nbsp;&nbsp;<label for="v_loan_type">' . mlx_get_lang("Vehicle Loan") . '</span></label>
							</div>
						</div>
						<input type="hidden" name="customer_id"  value="' . $customer_id . '">
					  </div> 
					   <div class="modal-footer">
						<button type="button" class="btn btn-default pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
						<button type="button" name="submit" class="btn btn-primary continue" >' . mlx_get_lang("Continue") . '</button>
					  </div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  <script>
			  $(document).ready(function() {
				  
				  $("input[type=checkbox].minimal, input[type=radio].minimal").iCheck({
				  checkboxClass: "icheckbox_minimal-blue",
				  radioClass: "iradio_minimal-blue"
				});
				  
				  $(".close,.hide-model").click(function() {
					  /*$(".modal").hide();*/
					  $(".model_wrapper").html("");
				  });
				 
				  $(".continue").click(function() {
					  var loan_type = $("input[type=radio][name=loan_type]:checked").val();
					  var customer_id = $("input[type=hidden][name=customer_id]").val();
					  /*$(".modal").hide();*/
					  $(".model_wrapper").html("");
					  window.location.href = "' . site_url() . '"+loan_type+"/add_new/"+customer_id;
				  });
				  
			  });
			  </script>
			  ';
	}


	public function open_pay_now_model_flat_emi_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($loan_id);
		$user_id = $this->EncryptClientId($this->session->userdata('user_id'));

		$data1 = $this->Common_model->commonQuery("
				select * from loans 
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loans.loan_id = $decId");
		$loan_detail = $data1->row();

		$data2 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $decId and deposit_amount > 0
				order by payment_id DESC 
				limit 1");
		$DatosFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
		

		if ($data2->num_rows() > 0) {
			$loan_payment_last_row = $data2->row();
			$due_date = $loan_payment_last_row->due_date;

			$entry_date = $loan_payment_last_row->entry_date;
			$advance_emi = 1;
		} else {
			if($loan_detail->frecuencia == 1){
				$due_date = $loan_detail->fecha_primer_cuota;
			}else{
				$due_date = $loan_detail->loan_date;
			}
			
			//$due_date = $loan_detail->loan_date;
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
				where loan_payments.loan_id = $decId and deposit_amount > 0
				");
		if ($data4->num_rows() > 0) {
			$ud_emi_row = $data4->row();
			$ud_emi_row->total_emi_amount;
			$total_undeposited_emi_amount_count += ($ud_emi_row->total_emi_amount - $ud_emi_row->total_deposit_amount);
		}

		$total_loan_payment_count = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $decId and deposit_amount > 0");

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
				where loan_payments.loan_id = $decId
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
			$dias_cuota = 30;
		}
		////////////////////////////

		//Calcular Fecha de Pago
		/*if($fr == 1){
			$transcurrido = time() - $loan_detail->fecha_primer_cuota;
		}else{
			$transcurrido = time() - $loan_detail->row->loan_date;
		}*/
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

		if($fr == 1){
			$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . 'days' . '', $loan_detail->fecha_primer_cuota));
			
			/*$fechapago = $this->global_lib->get_default_date("", strtotime('+' . 1 . ' ' . 'days' . '', time()));
	    	$fechapagoVal =  strtotime('+' . 0 . ' ' . 'days' . '', time());
			$dia_val = mlx_get_lang(date('l', $fechapagoVal));
			if($cobranza == "Lunes a Viernes"){
				if($dia_val == 'Sabado' ){
					$fechapago = $this->global_lib->get_default_date("", strtotime('+' . 2 . ' ' . 'days' . '', time()));
				}				
				if($dia_val == 'Domingo'){
					$fechapago = $this->global_lib->get_default_date("", strtotime('+' . 1 . ' ' . 'days' . '', time()));
				}
			}
			if($cobranza == "Lunes a Sabados"){				
				if($dia_val == 'Domingo'){
					$fechapago = $this->global_lib->get_default_date("", strtotime('+' . 1 . ' ' . 'days' . '', time()));
				}
			}
			if($cobranza == "Lunes a Domingo"){
				
			}*/
			
		}else{
			$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date));
		}
		//$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date));
		$diasValidosAtrasados = 0;
		$dias_noCuentan = 0;
		if($fr == 1){
			//$fecha_primerPago = strtotime('-'."1".' days', $loan_detail->fecha_primer_cuota);
			//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $fecha_primerPago)) / (60 * 60 * 24));
			$fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota);
			$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
			$fechapago1 = $fechaCuota;
			$cobranza = $loan_detail->cobranza;
			//$fechapago = strtotime('-'.$sumarsemana.' days', $fechapago);
			$diasFeriado = 0;
			for($s = 1; $s <= $diasatraso; $s++){
				$fechapago1 = strtotime('+'.$dias_cuota.' days', $fechapago1);
				$dia_val = mlx_get_lang(date('l', $fechapago1));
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
			$diasatraso = $diasValidosAtrasados - $cuota_pagada;
			//$saldo_pndiente = $diasatraso * $loan_detail->casignada;
			//Fin validar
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
		//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));
		//FinCalcular Fecha de Pago
		///////

		//Validar Fecha proxima Cuota									
		if($fr == 1){			
			$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota);
		}else{			
			$ProxPago = strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date);
		}

		//Validacion dias Feriados
	/*	$diasFEriados = 0;
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
		foreach ($DatosFeriado->result() as $row2) {
			//A partir de fecha de proximo pago
			if($row2->fecha < $fe_hoy && $row2->fecha > $ProxPago){
				$diasFEriados = $diasFEriados +1;
			}
		}

		$diasatraso = $diasatraso - $diasFEriados;*/
		
		if ($loan_detail->fecha_vencimiento < $fe_hoy)
			$saldo_pendiente = $loan_detail->total_monto_pagar - $loan_detail->total_amount_deposite;
		else{
			if($fr == 1){
				$saldo_pendiente =  round($diasatraso,2) * $loan_detail->casignada;
			}else
				$saldo_pendiente = $cuota_atrasada * $loan_detail->casignada;
		}
			
		//Fin Validar

		if (($pl) == $cuota_depositadas) {
			$loan_detail->emi_amount = 0;
			$due_months = 0;
		}
		if ($loan_detail->loan_type == 'personal')
			$l_type = 'ploan';
		else if ($loan_detail->loan_type == 'vehicle')
			$l_type = 'vloan';

		$l_id = $this->EncryptClientId($loan_detail->loan_id);

		$segments1 = array('ajax', 'loan_payment_callback_func');
		$segments2 = array('ajax', 'change_payment_date_callback_func');
		$default_date_format = $this->global_lib->get_default_date_format();

		$totalpagar = $loan_detail->total_monto_pagar;
		$saldoprincipal = $loan_detail->principal_amount - ($loan_detail->principal_amount / $totalpagar * $loan_detail->total_amount_deposite);
		$saldo_total_actual = max(0, $totalpagar - $loan_detail->total_amount_deposite);
		
		if($saldo_pendiente < 0)
			$saldo_pendiente = 0;
		
		if($diasatraso < 0)
			$diasatraso = 0;
		
		if($diasatraso > 0)
			$diasatraso = ceil($diasatraso);

		$frequency_text = 'Mensual';
		if ((int) $loan_detail->frecuencia == 1) {
			$frequency_text = 'Diario';
			if (!empty($loan_detail->cobranza)) {
				$frequency_text .= ' / ' . $loan_detail->cobranza;
			}
		} elseif ((int) $loan_detail->frecuencia == 7) {
			$frequency_text = 'Semanal';
		} elseif ((int) $loan_detail->frecuencia == 15) {
			$frequency_text = 'Quincenal';
		} elseif ((int) $loan_detail->frecuencia >= 360) {
			$frequency_text = 'Anual';
		}
		$paid_installments_text = $loan_detail->casignada > 0 ? $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->total_amount_deposite / $loan_detail->casignada) : '0';
		$pending_installments_text = $loan_detail->casignada > 0 ? $this->global_lib->moneyFormaterWithoutSymbol($saldo_total_actual / $loan_detail->casignada) : '0';
		$p = round(($due_days * $penalty_per_day));
		if($p < 0)
			$p = 0;


		echo '<div class="example-modal">
				<div class="modal payment-modal-shell">
				  <div class="modal-dialog payment-dialog">
					<div class="modal-content payment-modal">
					  <form method="POST" name="loan_payment_form" id="loan_payment_form" class="loan_payment_form">
					  <div class="modal-header payment-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><span>Registro de pago</span><small>' . $this->global_lib->get_default_date("", time()) . '</small></h4>
					  </div>
					  <div class="modal-body payment-body payment-compact-body">
						<div class="payment-hidden-fields">
							<input type="hidden" name="customer_acc_no" value="' . $loan_detail->customer_acc_no . '">
							<input type="hidden" name="nombre_cte" value="' . $loan_detail->customer_name . '">
							<input type="hidden" name="loan_type" value="' . $loan_detail->loan_type . '">
							<input type="hidden" name="time_periods" value="' . $loan_detail->time_periods . '">
							<input type="hidden" name="loan_date" value="' . $loan_detail->loan_date . '">
							<input type="hidden" name="comp_cheque_no" value="' . $loan_detail->comp_cheque_no . '">
							<input type="hidden" name="comp_bank_name" value="' . $loan_detail->comp_bank_name . '">
							<input type="hidden" name="emi_type" value="' . $emi_type . '">
							<input type="hidden" name="customer_id" value="' . $loan_detail->customer_ID . '">
							<input type="hidden" name="loan_id" value="' . $loan_detail->loan_id . '">
							<input type="hidden" name="due_date" value="' . $fechapago . '">
							<input type="hidden" name="emi_amount" value="' . $loan_detail->casignada . '">
							<input type="hidden" name="emi_to_deposite" class="emi_to_deposite" value="' . ($loan_detail->casignada * $due_months) . '">
							<input type="hidden" name="porcentaje_principal" id="porcentaje_principal" value="' . $loan_detail->porcentaje_principal . '">
							<input type="hidden" name="porcentaje_interes" id="porcentaje_interes" value="' . $loan_detail->porcentaje_interes . '">
							<input type="hidden" name="porcentaje_seguro" id="porcentaje_seguro" value="' . $loan_detail->porcentaje_seguro . '">
							<input type="hidden" name="porcentaje_mv" id="porcentaje_mv" value="' . $loan_detail->porcentaje_mv . '">
							<input type="hidden" class="form-control penalty_amount" id="penalty_amount" name="penalty_amount" value="' . $p . '">
							<input type="hidden" class="form-control undep_penalty_amount" id="undep_penalty_amount" name="undep_penalty_amount" value="' . round($undeposite_penalty) . '">
							<input type="hidden" min="0" class="form-control penalty_deposited" id="penalty_deposited" name="penalty_deposited" value="' . $p . '">
							<input type="hidden" min="0" class="form-control undeposite_penalty_deposited" id="undeposite_penalty_deposited" name="undeposite_penalty_deposited" value="0">
							<input type="hidden" min="0" class="form-control undeposite_penalty" id="undeposite_penalty" name="undeposite_penalty" value="' . $undeposite_penalty . '">
							<input type="hidden" name="payment_mode" value="cash">
						</div>

						<div class="payment-client-strip">
							<div>
								<span>Cliente</span>
								<strong>' . $loan_detail->customer_name . '</strong>
								<small>Prestamo ' . $loan_detail->customer_acc_no . ' - Tipo ' . $emi_type_text . '</small>
							</div>
							<div class="payment-delay-pill">
								<span>' . $diasatraso . '</span>
								<small>dias atraso</small>
							</div>
						</div>

						<div class="payment-mini-grid">
							<div class="payment-mini-card featured">
								<span>Saldo total</span>
								<strong class="total_amount_span">' . $this->global_lib->moneyFormaterWithoutSymbol($saldo_total_actual + ($due_days * $penalty_per_day)) . '</strong>
								<small>' . $this->site_currency_symbol . '</small>
							</div>
							<div class="payment-mini-card">
								<span>Cuota</span>
								<strong>' . $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->casignada) . '</strong>
								<small>' . $this->site_currency_symbol . '</small>
							</div>
							<div class="payment-mini-card">
								<span>Saldo principal</span>
								<strong>' . $this->global_lib->moneyFormaterWithoutSymbol($saldoprincipal) . '</strong>
								<small>' . $this->site_currency_symbol . '</small>
							</div>
							<div class="payment-mini-card">
								<span>Proximo pago</span>
								<strong>' . $fechapago . '</strong>
							</div>
							<div class="payment-mini-card">
								<span>Cuotas</span>
								<strong>' . $paid_installments_text . ' / ' . $pending_installments_text . '</strong>
								<small>pagadas / pendientes</small>
							</div>
							<div class="payment-mini-card">
								<span>Frecuencia</span>
								<strong>' . $frequency_text . '</strong>
							</div>
						</div>

						<div class="payment-action-card">
							<div class="payment-field">
								<label>Fecha de pago</label>
								<input type="hidden" type="text" class="form-control payment_date" required="required" id="payment_date" name="payment_date" data-inputmask="alias: ' . $default_date_format . '" data-mask value="' . $this->global_lib->get_default_date('', time()) . '">
								<input readonly class="form-control p_p_date" name="p_p_date" data-inputmask="alias: ' . $default_date_format . '" data-mask value="' . $this->global_lib->get_default_date('', time()) . '">
							</div>
							<div class="payment-field">
								<label>Monto a pagar (' . $this->site_currency_symbol . ')</label>
								<div class="payment-amount-row">';


		echo '<select name="emi_install" class="emi_install" style="display: inline-block; width: 30%;padding:7px 12px;">
								';
		$emi_to_paid_count = ($pl) - ($cuota_depositadas);
		for ($n = 1; $n <= ($emi_to_paid_count); $n++) {
			echo '<option value="' . $n . '"';
			if (($due_months) == $n)
				echo ' selected="selected" ';
			echo '>' . $n . '</option>';
		}

		
		//$ValorCuota = ($loan_detail->casignada * $due_months);
		$ValorCuota = min($loan_detail->casignada, $saldo_total_actual);
		echo '</select>';
		echo  '<input type="number" min="0.01" max="' . $saldo_total_actual . '" step="0.01" class="form-control deposit_amount" id="deposit_amount" name="deposit_amount" placeholder="Monto" value="' . $ValorCuota . '" required >
								<input type="hidden" class="max_deposit_amount" value="' . $saldo_total_actual . '">
								<input type="hidden" name="due_montn_count" class="due_montn_count" value="' . $due_months . '">';


		echo '</div>
							</div>
						</div>';

		//Cod nota credi
		echo '<div class="payment-note-card">
					<label class="payment-check">
						<input type="checkbox" id="nc" name="nc">
						<span>Aplicar nota de credito</span>
					</label>
					<div id="campo_comentarioNC" hidden>
						<label>Comentario de la nota de credito</label>
						<textarea class="form-control" rows="2" id="comentario_NC" name="comentario_NC" placeholder="Ingresar comentario"></textarea>
					</div>
				</div>';
		//fin cod
		echo '</div>
						
					   <div class="modal-footer payment-footer">
						<button type="button" class="btn btn-default pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
						<button type="submit" name="submit" class="btn btn-primary" id="pay-amount">' . mlx_get_lang("Pagar") . '</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
			  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			';
?>
		<script>
			function change_date() {
				var emi_count_change = 0;
				var emi_count_limit = 0;
				if (parseInt($(".emi_install").val()) < parseInt($(".due_montn_count").val())) {
					emi_count_change = parseInt($(".emi_install").val());
					emi_count_limit = parseInt($(".due_montn_count").val());

				}
				$(".undeposite_penalty").val($(".undep_penalty_amount").val());
				//alert(emi_count_change);
				$(".modal .overlay").show();
				var payment_date = $(".payment_date").val();
				var emi_to_deposite = $(".emi_to_deposite").val();
				$.ajax({
					url: "<?php echo site_url($segments2); ?>",
					type: "POST",
					data: {
						payment_date: payment_date,
						decId: <?php echo $decId; ?>,
						emi_count_change: emi_count_change,
						emi_count_limit: emi_count_limit
					},
					cache: false,
					success: function(data) {
						//alert(data);
						//alert(parseInt(data.penalty_amount));  
						/*if(data.error)
							  {
								$(".payment_date").val($(".p_p_date").val());
								alert(data.error);  
							  }
							  else
							  {*/
						$(".p_p_date").val(payment_date);
						$(".total_amount_span").text(parseInt(emi_to_deposite) + parseInt(data.penalty_amount));
						$(".penalty_deposited").val(data.penalty_amount);
						$(".penalty_amount").val(data.penalty_amount);
						$(".penalty_amount").parent().find("span").text(data.penalty_amount_text);
						//}
						$(".modal .overlay").hide();
					}
				});
			}



			$(document).ready(function() {


				$(".emi_install").change(function() {
					change_date();
					var emi_amount = $("input[type=hidden][name=emi_amount]").val();
					var install = $(this).val();
					var suggested = parseFloat(emi_amount * install);
					var maxDeposit = parseFloat($(".max_deposit_amount").val() || 0);
					if (maxDeposit > 0 && suggested > maxDeposit) {
						suggested = maxDeposit;
					}
					$("input.deposit_amount").val(suggested.toFixed(2));

					$("#penalty_deposited_reset, #undeposite_penalty_reset, #undeposite_penalty_deposited_reset").removeAttr("checked");
				});

				$(".payment_date").datepicker({
					format: "'.$default_date_format.'",
					autoclose: "true"
				}).on("changeDate", function(e) {
					change_date();

				}).on("show", function(e) {
					if (e.date) {
						$(this).data("stickyDate", e.date);
					} else {
						$(this).data("stickyDate", null);
					}
				}).on("hide", function(e) {
					var stickyDate = $(this).data("stickyDate");

					if (!e.date && stickyDate) {
						$(this).datepicker("setDate", stickyDate);
						$(this).data("stickyDate", null);
					}
				});


				var penalty_deposited_base = ($(".penalty_amount").val());
				var undeposite_penalty_deposited_base = $(".undeposite_penalty_deposited").val();
				var undeposite_penalty_base = $(".undeposite_penalty").val();

				/* var checkin  = $(".payment_date").datepicker({
					  format: "dd/mm/yyyy"
					 }).on("changeDate", function(ev) {
						 checkin.hide();
					 }).data("datepicker");*/

				/*
				  $(".payment_date").on("change",function() {
					  
					  $(".modal .overlay").show();
					  var payment_date = $(this).val();
					  
					  $.ajax({
						  url: "'.site_url($segments2).'",
						  type: "POST",
						  data:{payment_date:payment_date,decId:'.$decId.'},
						  cache: false,
						  success: function(data){
							  
							  if(data.error)
							  {
								$(".payment_date").val($(".p_p_date").val());
								alert(data.error);  
							  }
							  else
							  {
								$(".p_p_date").val(payment_date);
								
								$(".penalty_deposited").val(data.penalty_amount);
								$(".penalty_amount").val(data.penalty_amount);
								$(".penalty_amount").parent().find("span").text(data.penalty_amount_text);
							  }
							  $(".modal .overlay").hide();
						  }
						});
						return false;
				  });
				  */

				$(".close,.hide-model").click(function() {
					$(".model_wrapper").html("");
				});
				$('#nc').on( 'click', function() {
					var id = $(this).attr('id');

					if( $(this).is(':checked') ){
						$(this).val("Y");	
						$('#campo_comentarioNC').show('slow');
					}else{
						$(this).val("N");						
						$('#campo_comentarioNC').hide('slow');
					}
				});

				$(".loan_payment_form").on("submit", function() {

					var thiss = $(this);
					var maxDeposit = parseFloat($(".max_deposit_amount").val() || 0);
					var deposit = parseFloat($(".deposit_amount").val() || 0);
					if (maxDeposit > 0 && deposit > maxDeposit) {
						alert("El monto no puede ser mayor al saldo actual.");
						$(".deposit_amount").val(maxDeposit.toFixed(2)).focus();
						return false;
					}

					if ($(".deposit_amount").val() == 0 &&
						$(".penalty_deposited").val() == 0 &&
						$(".undeposite_penalty_deposited").val() == 0) {
						$(".undeposite_penalty_deposited").focus();
						alert("Please Enter Undeposited Penalty Amount into Undeposited Penalty Deposited");
					} else {
						$(".modal .overlay").show();						
						
						$.ajax({
							url: "<?php echo site_url($segments1); ?>",
							type: "POST",
							data: thiss.serialize(),
							cache: false,
							//async: false,
							//timeout: 30000,
							//dataType:"json",
							success: function(data) {								
								if($("#nc").is(':checked') ){									
									alert("Nota credito aplicada.");
									window.location.href = "<?php echo site_url(); ?>report/print_notaCred/<?php echo $l_id; ?>/<?php echo $user_id; ?>/?ed=" + data.entry_time;
								}else{								
									alert("Pago realizado con exito.");
									window.location.href = "<?php echo site_url(); ?>report/emi_receipt/<?php echo $l_id; ?>/<?php echo $user_id; ?>/?ed=" + data.entry_time;
								}
								$(".modal .overlay").hide();
								$(".model_wrapper").html("");
							},
							error: function(par1, par2, par3) {								
								alert(par1 + ' ' + par2 + ' ' + par3);
								//$(".modal .overlay").hide();
								//$(".model_wrapper").html("");
							}
						});

					}
					return false;
				});

				/*
				$(".deposit_amount").on("change",function() {
					var emi = $("input[type=hidden][name=emi_amount]").val();
					var depo = $(this).val();
					if(depo % emi != 0)
					{	
						alert("Enter Amount Multiply of EMI.");
						$(this).focus();
						return false;
					}
				});
				*/
				/*
				$(".deposit_amount").on("change",function() {
					
					var emi_to_deposite = $("input[type=hidden][name=emi_to_deposite]").val();
					//var emi = $("input[type=hidden][name=emi_amount]").val();
					var depo = $(this).val();
					$(".undeposite_penalty").val(emi_to_deposite-depo);
				});
				*/
				$(".penalty_deposited").on("change", function() {
					var penalty_amount = parseInt($(".penalty_amount").val());
					var undep_penalty_amount = parseInt($(".undep_penalty_amount").val());
					var pen_depo = parseInt($(this).val());
					var undeposite_penalty_deposited = parseInt($(".undeposite_penalty_deposited").val());
					var un_amount = (((penalty_amount + undep_penalty_amount) - (pen_depo + undeposite_penalty_deposited)));
					if (un_amount > 0)
						$(".undeposite_penalty").val(un_amount);
					else
						$(".undeposite_penalty").val(0);
					penalty_deposited_base = $(this).val();
					return false;
				});

				$(".reset").on("change", function() {
					var cls = $(this).attr("data-cls");
					if ($(this).is(":checked")) {

						if (cls == "penalty_deposited")
							penalty_deposited_base = $(".penalty_deposited").val();
						else if (cls == "undeposite_penalty_deposited")
							undeposite_penalty_deposited_base = $(".undeposite_penalty_deposited").val();
						else if (cls == "undeposite_penalty")
							undeposite_penalty_base = $(".undeposite_penalty").val();

						$(this).parent().parent().find("input[type=number]").val("0");

					} else {
						if (cls == "penalty_deposited")
							$(this).parent().parent().find("input[type=number]").val(penalty_deposited_base);
						else if (cls == "undeposite_penalty_deposited")
							$(this).parent().parent().find("input[type=number]").val(undeposite_penalty_deposited_base);
						else if (cls == "undeposite_penalty")
							$(this).parent().parent().find("input[type=number]").val(undeposite_penalty_base);
					}
				});


				$(".undeposite_penalty").on("change", function() {
					var penalty_amount = parseInt($(".penalty_amount").val());
					var undep_penalty_amount = parseInt($(".undep_penalty_amount").val());

					var penalty_deposited = parseInt($(".penalty_deposited").val());
					var undeposite_penalty = parseInt($(".undeposite_penalty").val());

					var un_amount = (((penalty_amount + undep_penalty_amount) - (penalty_deposited + undeposite_penalty)));
					if (un_amount > 0)
						$(".undeposite_penalty_deposited").val(un_amount);
					else
						$(".undeposite_penalty_deposited").val(0);
					undeposite_penalty_base = $(this).val();
					return false;
				});

				$(".undeposite_penalty_deposited").on("change", function() {
					var penalty_amount = parseInt($(".penalty_amount").val());
					var undep_penalty_amount = parseInt($(".undep_penalty_amount").val());

					var penalty_deposited = parseInt($(".penalty_deposited").val());
					var undeposite_penalty_deposited = parseInt($(".undeposite_penalty_deposited").val());

					var un_amount = (((penalty_amount + undep_penalty_amount) - (penalty_deposited + undeposite_penalty_deposited)));
					if (un_amount > 0)
						$(".undeposite_penalty").val(un_amount);
					else
						$(".undeposite_penalty").val(0);
					undeposite_penalty_deposited_base = $(this).val();
					return false;
				});

			});
		</script>
<?php
	}

	public function open_pay_now_model_reducing_emi_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($loan_id);

		$data1 = $this->Common_model->commonQuery("
				select * from loans 
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loans.loan_id = $decId");
		$loan_detail = $data1->row();

		$data2 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $decId and deposit_amount > 0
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
		$emi_type_text = '';
		if ($emi_type == 'flat_emi') {
			$emi_type_text = mlx_get_lang("Flat EMI");
		} else if ($emi_type == 'reducing_emi') {
			$emi_type_text = mlx_get_lang("Reducing Balance EMI");
		}

		$total_undeposited_emi_amount_count = 0;
		$total_emi_count_amount = 0;
		$total_emi_deposite_count_amount = 0;
		$data4 = $this->Common_model->commonQuery("
				select sum(emi_amount) as total_emi_amount,sum(deposit_amount) as total_deposit_amount from loan_payments 
				where loan_payments.loan_id = $decId and deposit_amount > 0
				");
		if ($data4->num_rows() > 0) {
			$ud_emi_row = $data4->row();
			$ud_emi_row->total_emi_amount;
			$total_undeposited_emi_amount_count += ($ud_emi_row->total_emi_amount - $ud_emi_row->total_deposit_amount);
		}

		$total_loan_payment_count = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $decId and deposit_amount > 0");

		$paid_emi_count = $total_loan_payment_count->num_rows();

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
				where loan_payments.loan_id = $decId
				order by payment_id DESC 
				limit 1");
		if ($data3->num_rows() > 0) {
			$loan_payment_last_rows = $data3->row();
			$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
		} else {

			$undeposite_penalty = '0';
		}

		if (($loan_detail->time_periods) == $total_loan_payment_count->num_rows()) {
			$loan_detail->emi_amount = 0;
			$due_months = 0;
		}
		if ($loan_detail->loan_type == 'personal')
			$l_type = 'ploan';
		else if ($loan_detail->loan_type == 'vehicle')
			$l_type = 'vloan';
		else if ($loan_detail->loan_type == 'education')
			$l_type = 'eloan';
		else if ($loan_detail->loan_type == 'festival')
			$l_type = 'floan';

		$l_id = $this->EncryptClientId($loan_detail->loan_id);

		$segments1 = array('ajax', 'loan_payment_callback_func');
		$segments2 = array('ajax', 'change_payment_date_callback_func');

		$due_months = 1;

		$default_date_format = $this->global_lib->get_default_date_format();

		echo '<div class="example-modal">
				<div class="modal payment-modal-shell">
				  <div class="modal-dialog payment-dialog">
					<div class="modal-content payment-modal">
					  <form method="POST" name="loan_payment_form" id="loan_payment_form" class="loan_payment_form">
					  <div class="modal-header payment-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title">' . mlx_get_lang("Payment Option") . '</h4>
					  </div>
					  <div class="modal-body payment-body">
					    
						<div class="row">
							<div class="col-md-6">
								<label>' . mlx_get_lang("Customer Account No.") . ' &nbsp;:&nbsp;</label><span>' . $loan_detail->customer_acc_no . '</span>
								<input type="hidden" name="customer_acc_no" value="' . $loan_detail->customer_acc_no . '">								
								<input type="hidden" name="nombre_cte" value="' . $loan_detail->customer_name . '">
								<input type="hidden" name="loan_type" value="' . $loan_detail->loan_type . '">
								<input type="hidden" name="time_periods" value="' . $loan_detail->time_periods . '">
								<input type="hidden" name="loan_date" value="' . $loan_detail->loan_date . '">
								<input type="hidden" name="comp_cheque_no" value="' . $loan_detail->comp_cheque_no . '">
								<input type="hidden" name="comp_bank_name" value="' . $loan_detail->comp_bank_name . '">
								<input type="hidden" name="emi_type" value="' . $emi_type . '">

								<input type="hidden" name="porcentaje_principal" id="porcentaje_principal" value="' . $loan_detail->porcentaje_principal . '">
								<input type="hidden" name="porcentaje_interes" id="porcentaje_interes" value="' . $loan_detail->porcentaje_interes . '">
								<input type="hidden" name="porcentaje_seguro" id="porcentaje_seguro" value="' . $loan_detail->porcentaje_seguro . '">
								<input type="hidden" name="porcentaje_mv" id="porcentaje_mv" value="' . $loan_detail->porcentaje_mv . '">
							</div>
							<div class="col-md-6">
								<label>' . mlx_get_lang("Customer Name") . ' &nbsp;:&nbsp;</label><span>' . $loan_detail->customer_name . '</span><br>
							</div>
						</div>
						
						<hr style="margin-top:10px; margin-bottom:10px;">
						
						<div class="row">
						    <div class="col-md-6">
								<label>' . mlx_get_lang("Principal Amount") . ' (' . $this->site_currency_symbol . ')&nbsp;:&nbsp;</label><span>' . $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->principal_amount) . '</span><br>
							</div>
							
							<div class="col-md-6">
								<input type="hidden" name="customer_id" value="' . $loan_detail->customer_ID . '">
								<input type="hidden" name="loan_id" value="' . $loan_detail->loan_id . '">
								<label>' . mlx_get_lang("EMI Type") . '&nbsp;:&nbsp;</label><span>' . $emi_type_text . '</span><br>
							</div>
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("Due Date") . '&nbsp;:&nbsp;</label><span>' . $next_due_date . '</span>
								<input type="hidden" name="due_date" value="' . $next_due_date . '"><br>
							</div>
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("EMI To Deposite") . ' (' . $this->site_currency_symbol . ')&nbsp;:&nbsp;</label><span>' . $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->emi_amount) . ' X ' . $due_months . ' = ' . $this->global_lib->moneyFormaterWithoutSymbol($loan_detail->emi_amount * $due_months) . '</span>
								<input type="hidden" name="emi_amount" value="' . $loan_detail->emi_amount . '">
								<input type="hidden" name="emi_to_deposite" class="emi_to_deposite" value="' . ($loan_detail->emi_amount * $due_months) . '"><br>
							</div>
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("Penalty Amount") . ' (' . $this->site_currency_symbol . ')&nbsp;:&nbsp;</label><span>' . $this->global_lib->moneyFormaterWithoutSymbol($due_days * $penalty_per_day) . ' (' . $due_days . ' * ' . $loan_detail->penalty . '% )</span>
								<input type="hidden" class="form-control penalty_amount" id="penalty_amount" name="penalty_amount" placeholder="Penalty Amount" value="' . round($due_days * $penalty_per_day) . '"><br>
							</div>
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("Undeposited Penalty Amount") . ' (' . $this->site_currency_symbol . ')&nbsp;:&nbsp;</label><span>' . $this->global_lib->moneyFormaterWithoutSymbol($undeposite_penalty) . '</span>
								<input type="hidden" class="form-control undep_penalty_amount" id="undep_penalty_amount" name="undep_penalty_amount"  value="' . round($undeposite_penalty) . '"><br>
							</div>
							
						</div>
						
						<hr style="margin-top:10px; margin-bottom:10px;">
						
						<div class="row">
							<div class="col-md-6">
								<label>' . mlx_get_lang("Total Amount") . ' (' . $this->site_currency_symbol . ')&nbsp;:</label>
							
								<span class="total_amount_span ">' . $this->global_lib->moneyFormaterWithoutSymbol(($loan_detail->emi_amount * $due_months) + ($due_days * $penalty_per_day)) . '</span>
							</div>
						
							<div class="col-md-6">
								<label>' . mlx_get_lang("Total Remaining EMI Amount") . ' (' . $this->site_currency_symbol . ')&nbsp;:</label>
							
								<span class="">' . $this->global_lib->moneyFormaterWithoutSymbol($total_undeposited_emi_amount_count) . '</span>
							</div>
						</div>
						
						<hr style="margin-top:10px; margin-bottom:10px;">
						
						<div class="row" style="margin-bottom:10px;">
						
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("Payment Date") . '&nbsp;:&nbsp;</label>
								<input type="text" class="form-control payment_date" required="required" id="payment_date" name="payment_date"  data-inputmask="alias: ' . $default_date_format . '" data-mask value="' . $this->global_lib->get_default_date('', time()) . '">
								<input type="hidden" class="form-control p_p_date" name="p_p_date"  data-inputmask="alias: ' . $default_date_format . '" data-mask value="' . $this->global_lib->get_default_date('', time()) . '">
							</div>
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("EMI Amount") . ' (' . $this->site_currency_symbol . ')&nbsp;:&nbsp;</label><br>';

		/*echo  '<input type="text" class="form-control deposit_amount" id="deposit_amount" readonly name="deposit_amount" placeholder="Enter EMI Amount" value="'.($loan_detail->emi_amount).'" required >
								<input type="hidden" name="due_montn_count" class="due_montn_count" value="'.$due_months.'">';*/

		echo  '
								<div class="input-group">
									<span class="input-group-addon">
									  <input type="checkbox" class="reset " title="Reset to 0" data-toggle="tooltip"   name="deposit_amount" data-cls="deposit_amount" placeholder="Enter EMI Amount"  id="deposit_amount_reset"  >
									</span>
									<input type="number" min="0" class="form-control deposit_amount" id="deposit_amount"  readonly name="deposit_amount" placeholder="Enter EMI Amount" value="' . ($loan_detail->emi_amount) . '" required>
							    </div>';


		echo '</div>
									</div>
								<div class="row">';


		echo '<div class="col-md-6">
								<label>' . mlx_get_lang("Pre-Payment") . ' (' . $this->site_currency_symbol . ')&nbsp;:&nbsp;</label>
								<div class="input-group">
									<span class="input-group-addon">
									  <input type="checkbox" class="reset" title="Reset to 0" data-toggle="tooltip" data-cls="pre_payment" id="pre_payment_reset">
									</span>
									<input type="number" min="0" class="form-control pre_payment" id="pre_payment" name="pre_payment" placeholder="Enter Pre-Payment Amount" value="0">
							    </div>
							</div>';

		echo '<div class="col-md-6">
								<label>' . mlx_get_lang("Penalty Amount") . ' (' . $this->site_currency_symbol . ')&nbsp;:&nbsp;</label>
								<div class="input-group">
									<span class="input-group-addon">
									  <input type="checkbox" class="reset" title="Reset to 0" data-toggle="tooltip" data-cls="penalty_deposited" id="penalty_deposited_reset">
									</span>
									<input type="number" min="0" class="form-control penalty_deposited" id="penalty_deposited" name="penalty_deposited" placeholder="Enter Penalty Amount" value="' . round(($due_days * $penalty_per_day)) . '">
							    </div>
							</div>
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("Undeposited Penalty Deposited") . ' (' . $this->site_currency_symbol . ') &nbsp;:&nbsp;</label>
								<div class="input-group">
									<span class="input-group-addon">
									  <input type="checkbox" class="reset" title="Reset to 0" data-toggle="tooltip" data-cls="undeposite_penalty_deposited" id="undeposite_penalty_deposited_reset">
									</span>
									<input type="number" min="0" class="form-control undeposite_penalty_deposited" id="undeposite_penalty_deposited" name="undeposite_penalty_deposited" placeholder="Enter Undeposited Penalty Deposited Amount" value="0">
							    </div>
							</div>
							
							<div class="col-md-6">
								<label>' . mlx_get_lang("Undeposited Penalty Amount") . ' (' . $this->site_currency_symbol . ') &nbsp;:&nbsp;</label>
								<div class="input-group">
									<span class="input-group-addon">
									  <input type="checkbox" class="reset" title="Reset to 0" data-toggle="tooltip" data-cls="undeposite_penalty" id="undeposite_penalty_reset">
									</span>
									<input type="number" min="0" class="form-control undeposite_penalty" id="undeposite_penalty" name="undeposite_penalty" placeholder="Enter Undeposited Penalty Amount" value="' . $undeposite_penalty . '">
							    </div>
							</div>
							<div class="col-md-6" style="margin-bottom:10px;">
								<label>' . mlx_get_lang("Payment Mode") . ' &nbsp;:&nbsp;</label>
								<select class=""  name="payment_mode" style="display: inline-block; width: 100%;padding:7px 12px;">
									<option value="cash">Cash</option>
									
								</select>
							</div>
							
						</div>
						</div>
						
					   <div class="modal-footer payment-footer">
						<button type="button" class="btn btn-default pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
						<button type="submit" name="submit" class="btn btn-primary" id="pay-amount">' . mlx_get_lang("Pay Amount") . '</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
			  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  
			  function change_date()
			  {
				 var emi_count_change = 0;
				 var emi_count_limit = 0;
				 if(parseInt($(".emi_install").val()) < parseInt($(".due_montn_count").val()))
				 {
					 emi_count_change = parseInt($(".emi_install").val());
					 emi_count_limit = parseInt($(".due_montn_count").val());
					 
				 }
				 $(".undeposite_penalty").val($(".undep_penalty_amount").val());
				 //alert(emi_count_change);
				  $(".modal .overlay").show();
					  var payment_date = $(".payment_date").val();
					  var emi_to_deposite = $(".emi_to_deposite").val();
					  $.ajax({
						  url: "' . site_url($segments2) . '",
						  type: "POST",
						  data:{payment_date:payment_date,decId:' . $decId . ',emi_count_change:emi_count_change,emi_count_limit:emi_count_limit},
						  cache: false,
						  success: function(data){
							  //alert(data);
							  //alert(parseInt(data.penalty_amount));  
							  /*if(data.error)
							  {
								$(".payment_date").val($(".p_p_date").val());
								alert(data.error);  
							  }
							  else
							  {*/
								$(".p_p_date").val(payment_date);
								$(".total_amount_span").text(parseInt(emi_to_deposite)+parseInt(data.penalty_amount));
								$(".penalty_deposited").val(data.penalty_amount);
								$(".penalty_amount").val(data.penalty_amount);
								$(".penalty_amount").parent().find("span").text(data.penalty_amount_text);
							  //}
							  $(".modal .overlay").hide();
						  }
						});
			  }
			  
			  
			  
			  $(document).ready(function() {
				 

					$(".emi_install").change(function() {
						change_date();
						var emi_amount = $("input[type=hidden][name=emi_amount]").val();
						var install = $(this).val();
						$("input.deposit_amount").val(emi_amount*install);
						
						$("#penalty_deposited_reset, #undeposite_penalty_reset, #undeposite_penalty_deposited_reset").removeAttr("checked");
					});
				 
				  $(".payment_date").datepicker({
					  format: "' . $default_date_format . '",
					  autoclose: "true"
				  }).on("changeDate", function(e) {
						 change_date();
						  
					 }).on("show", function (e) {
						if (e.date) {
							$(this).data("stickyDate", e.date);
						}
						else {
							$(this).data("stickyDate", null);
						}
					}).on("hide", function (e) {
						var stickyDate = $(this).data("stickyDate");

						if (!e.date && stickyDate) {
							$(this).datepicker("setDate", stickyDate);
							$(this).data("stickyDate", null);
						}
					});
				  
				   var pre_payment = ($(".pre_payment").val());
				   var penalty_deposited_base = ($(".penalty_amount").val());
				   var undeposite_penalty_deposited_base = $(".undeposite_penalty_deposited").val();
				   var undeposite_penalty_base = $(".undeposite_penalty").val();
				   
				   var deposit_amount = ($(".deposit_amount").val());
				   
				   
				   /* var checkin  = $(".payment_date").datepicker({
					  format: "dd/mm/yyyy"
					 }).on("changeDate", function(ev) {
						 checkin.hide();
					 }).data("datepicker");*/
				  
				  /*
				  $(".payment_date").on("change",function() {
					  
					  $(".modal .overlay").show();
					  var payment_date = $(this).val();
					  
					  $.ajax({
						  url: "' . site_url($segments2) . '",
						  type: "POST",
						  data:{payment_date:payment_date,decId:' . $decId . '},
						  cache: false,
						  success: function(data){
							  
							  if(data.error)
							  {
								$(".payment_date").val($(".p_p_date").val());
								alert(data.error);  
							  }
							  else
							  {
								$(".p_p_date").val(payment_date);
								
								$(".penalty_deposited").val(data.penalty_amount);
								$(".penalty_amount").val(data.penalty_amount);
								$(".penalty_amount").parent().find("span").text(data.penalty_amount_text);
							  }
							  $(".modal .overlay").hide();
						  }
						});
						return false;
				  });
				  */
				  
				  $(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				  });
				  
				  $(".loan_payment_form").on("submit",function() {
					  
					  var thiss = $(this);
						
						if($(".deposit_amount").val() == 0 && 
						$(".penalty_deposited").val() == 0 && 
						$(".undeposite_penalty_deposited").val() == 0)
						{
							$(".undeposite_penalty_deposited").focus();
							alert("Please Enter Undeposited Penalty Amount into Undeposited Penalty Deposited");
						}
						else
						{
							$(".modal .overlay").show();
							$.ajax({
							  url: "' . site_url($segments1) . '",
							  type: "POST",
							  data:thiss.serialize(),
							  cache: false,
							  success: function(data){
								  //alert(data);
								  $(".modal .overlay").hide();
								  $(".model_wrapper").html("");
								  alert("Pago realizado con exito.");
								  window.location.href = "' . site_url() . 'report/emi_receipt/' . $l_id . '/?ed="+data.entry_time;
							  }
							});
							
						}
						return false;
				});
				
				/*
				$(".deposit_amount").on("change",function() {
					var emi = $("input[type=hidden][name=emi_amount]").val();
					var depo = $(this).val();
					if(depo % emi != 0)
					{	
						alert("Enter Amount Multiply of EMI.");
						$(this).focus();
						return false;
					}
				});
				*/
				/*
				$(".deposit_amount").on("change",function() {
					
					var emi_to_deposite = $("input[type=hidden][name=emi_to_deposite]").val();
					//var emi = $("input[type=hidden][name=emi_amount]").val();
					var depo = $(this).val();
					$(".undeposite_penalty").val(emi_to_deposite-depo);
				});
				*/
				$(".penalty_deposited").on("change",function() {
					var penalty_amount = parseInt($(".penalty_amount").val());
					var undep_penalty_amount = parseInt($(".undep_penalty_amount").val());
					var pen_depo = parseInt($(this).val());
					var undeposite_penalty_deposited = parseInt($(".undeposite_penalty_deposited").val());
					var un_amount = (((penalty_amount+undep_penalty_amount)-(pen_depo+undeposite_penalty_deposited)));
					if(un_amount > 0)
						$(".undeposite_penalty").val(un_amount);
					else
						$(".undeposite_penalty").val(0);
					penalty_deposited_base = $(this).val();
					return false;
				});
				
				$(".reset").on("change",function() {
					
					var cls = $(this).attr("data-cls");
					if($(this).is(":checked"))
					{	
						
						if(cls == "penalty_deposited") 
							penalty_deposited_base = $(".penalty_deposited").val();
						else if(cls == "undeposite_penalty_deposited") 
							undeposite_penalty_deposited_base = $(".undeposite_penalty_deposited").val();
						else if(cls == "undeposite_penalty") 
							undeposite_penalty_base = $(".undeposite_penalty").val();
						else if (cls == "pre_payment")
							pre_payment = $(".pre_payment").val();
						else if (cls == "deposit_amount")
							deposit_amount = $(".deposit_amount").val();	
						$(this).parent().parent().find("input[type=number]").val("0");
						
					}
					else
					{
						if(cls == "penalty_deposited") 
							$(this).parent().parent().find("input[type=number]").val(penalty_deposited_base);
						else if(cls == "undeposite_penalty_deposited") 
							$(this).parent().parent().find("input[type=number]").val(undeposite_penalty_deposited_base);
						else if(cls == "undeposite_penalty") 
							$(this).parent().parent().find("input[type=number]").val(undeposite_penalty_base);
						else if (cls == "pre_payment")
							$(this).parent().parent().find("input[type=number]").val(pre_payment);
						else if (cls == "deposit_amount")
							$(this).parent().parent().find("input[type=number]").val(deposit_amount);	
					}
				});
				
				
				$(".undeposite_penalty").on("change",function() {
					var penalty_amount = parseInt($(".penalty_amount").val());
					var undep_penalty_amount = parseInt($(".undep_penalty_amount").val());
					
					var penalty_deposited = parseInt($(".penalty_deposited").val());
					var undeposite_penalty = parseInt($(".undeposite_penalty").val());
					
					var un_amount = (((penalty_amount+undep_penalty_amount)- (penalty_deposited+undeposite_penalty)));
					if(un_amount > 0)
						$(".undeposite_penalty_deposited").val(un_amount);
					else
						$(".undeposite_penalty_deposited").val(0);
					undeposite_penalty_base = $(this).val();
					return false;
				});
				
				$(".undeposite_penalty_deposited").on("change",function() {
					var penalty_amount = parseInt($(".penalty_amount").val());
					var undep_penalty_amount = parseInt($(".undep_penalty_amount").val());
					
					var penalty_deposited = parseInt($(".penalty_deposited").val());
					var undeposite_penalty_deposited = parseInt($(".undeposite_penalty_deposited").val());
					
					var un_amount = (((penalty_amount+undep_penalty_amount)- (penalty_deposited+undeposite_penalty_deposited)));
					if(un_amount > 0)
						$(".undeposite_penalty").val(un_amount);
					else
						$(".undeposite_penalty").val(0);
					undeposite_penalty_deposited_base = $(this).val();
					return false;
				});
				
			});
			  </script>
			  ';
	}

	public function loan_payment_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->model('Caja_model');
        $this->load->model('Transaccion_model');
		$this->load->helper('text');
		$entry_time = '';
		if($loan_type == "personal")
			$l_type = 'ploan';
		else
			$l_type = '';

		$conver_time = $this->global_lib->get_default_date('', time());

		$entry_time = $this->global_lib->get_timestamp_from_date($conver_time);
		$hora = time();
		$txt_recuperacion ='';


		$payment_date = $this->global_lib->get_timestamp_from_date($payment_date, 'start');
		$payment_date_string = $this->global_lib->get_default_date($payment_date);

		$DatosFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");

		//campos de NC
		if(isset($nc)){
			$ch_nc = $nc;
			$comentarios = $comentario_NC;
		}else{
		 	$ch_nc = 'N';
			$comentarios = "";
		}
		//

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

			if (isset($deposit_amount) && !empty($deposit_amount)) {

				$total_emi_deposite = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0");

				$total_emi_depo = ceil(round($deposit_amount) / $emi_amount);

				//Calcular total de cuota depositada
				$diasatraso = 0;
				$rc = $this->Common_model->commonQuery("select * from loans where loan_id = '$loan_id'");
				if ($rc->num_rows() > 0) {
					$m_row = $rc->row();
					$saldo_actual_prestamo = max(0, $m_row->total_monto_pagar - $m_row->total_amount_deposite);
					if ($deposit_amount > $saldo_actual_prestamo) {
						$deposit_amount = $saldo_actual_prestamo;
					}
					$cuota_depositadas = floor($m_row->total_amount_deposite / $m_row->casignada);
					$fr5 = $m_row->frecuencia;
					//CAlculo estado forma de recuperacion	
					if ($fr5 == 1) {
						$pl = $m_row->time_periods * 28;
						$sumarsemana = 1;
						$plazosuma = 'days';
						$dias_cuota = 1;					
					} else 	if ($fr5 == 7) {
						$pl = $m_row->time_periods * 4;
						$sumarsemana = 1;
						$plazosuma = 'week';
						$dias_cuota = 7;					
					} else if ($fr5 == 15) {
						$pl = $m_row->time_periods * 2;
						$sumarsemana = 2;
						$plazosuma = 'week';
						$dias_cuota = 14;					
					} else {
						$pl = $m_row->time_periods;
						$sumarsemana = 4;
						$plazosuma = 'week';
						$dias_cuota = 28;					
					}
					$cuota_pagada = $m_row->total_amount_deposite / $m_row->casignada;


					

			/*		$recu_mora = "N";
					//seleccion de mora
					if($diferenciaCuotas == 0)
					{
						//Si tiene dias de atraso, sera recuperacion en mora
						/*$recu_mora = "N";
						if($diasatraso > 0)
							$recu_mora = "Y";
					//fin recuperacion en mora
						$recu_mora = "Y";

						$recup = "Paga toas las cuotas atrasadas, todo el dinero es recuperacion de mora";
					}

					if($diferenciaCuotas < 0)
					{
						$c = $i+1;

						if($c <= $cuota_atrasada)
							$recu_mora = "Y";

						$recup = "Paga cuotas atrasada que es mora y el restante es dinero sin mora";
					}
					if($diferenciaCuotas > 0)
					{
						$recu_mora = "Y";
						$recup = "queda con cuotas atrasada pendientes, todo el dinero es recuperacion mora";
					}*/

					//fin seleccion mora





					//fin caculo mora

					if (floor($cuota_pagada) == 0) {
						$sc = 1 * $sumarsemana;
					} else {
						$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
					}
				//	$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $m_row->loan_date)) / (60 * 60 * 24));
					//Calculo de pagos diarios
					$diasValidosAtrasados = 0;
					$dias_noCuentan = 0;
					if($fr5 == 1){
						//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota)) / (60 * 60 * 24));
						$fechaCuota =strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $m_row->fecha_primer_cuota); 
						$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
						//Validar dias atrasado de acuerdo al campo cobranza
						$cobranza = $m_row->cobranza;											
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
						/*$cuota_al_dia = $diasValidosAtrasados / $dias_cuota;
						$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
						$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
						$diasatraso = $diasValidosAtrasados - $cuota_pagada;*/
						$diasatraso = $diasValidosAtrasados - $cuota_pagada;
						//fin calculo pagos diarios
					}else{
						$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $m_row->loan_date)) / (60 * 60 * 24));
						$ContadorPagos = 1;
											
						$fechaPaga = $m_row->loan_date;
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
				} else {
					$idc = "-";
				}
				//Fin calcular total de cuota depositada

				
					//codigo para caculo dd mora
					$saldo_mora = 0;
					if($diasatraso > 0){

						$montoIngresado = $deposit_amount;
						$transcurrido = time() - $m_row->loan_date;
						$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));					
						$cuota_al_dia = $ptranscurridodias / $dias_cuota;
						$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;

						$cuotasAPagar = $montoIngresado / $m_row->casignada;

						if($cuota_atrasada > 0)
							$diferenciaCuotas = $cuota_atrasada - $cuotasAPagar;
						else
							$diferenciaCuotas = $cuotasAPagar * (-1);


						//$saldo_mora = 0;
						
						if($diferenciaCuotas == 0)
						{
							//$cuotaSinMora = $diferenciaCuotas;
							$saldo_mora = $montoIngresado;
							$recup = "valor 0 Paga toas las cuotas atrasadas, todo el dinero es recuperacion de mora";
						}else if($diferenciaCuotas < 0)
						{
							$saldoSinMora = ($diferenciaCuotas * -1);
							//$cuotaSinMora = $diferenciaCuotas;
							$saldo_mora = $montoIngresado - ($m_row->casignada * $saldoSinMora);
							$recup = "Paga cuotas atrasada que es mora y el restante es dinero sin mora";
						}else if($diferenciaCuotas > 0)
						{
							//$cuotaSinMora = $diferenciaCuotas;
							$saldo_mora = $montoIngresado;
							$recup = "queda con cuotas atrasada pendientes, todo el dinero es recuperacion mora";
						}
					}

				//Calcular Periodo

				if ($fr5 == 7) {
					$periodo = floatval($time_periods) * 4;
				} else if ($fr5 == 15) {
					$periodo = $time_periods * 2;
				} else if ($fr5 == 30){
					$periodo = $time_periods * 1;
				}else if($fr5 == 1)
					$periodo = $time_periods * 28;
				//Fin Calcular Periodo


				///Tengo que calcular el periodo por semana
				if (($periodo - $cuota_depositadas) < $total_emi_depo) {
					$total_emi_depo = ($periodo - $cuota_depositadas);
				}


				$user_id = $this->session->userdata('user_id');

				//Validar Numero de Recibo 
				$datorecibo = array(
					'fecha' => $entry_time,
					'id_loan' => $loan_id, 
					'id_customer' => $customer_id,					
					'comentario_nc' => $comentarios,
					'saldo_mora' => $saldo_mora
				);
				$id_recibo = $this->Common_model->commonInsert('recibos', $datorecibo);

				//Registro en caja
				if($ch_nc != 'Y'){
					$caja_abierta = $this->Caja_model->validar_caja_abierta();
					if($caja_abierta) {
						$idUser = $this->session->userdata('user_id');
						$idCajaAbierta = $this->Caja_model->obtener_caja_abierta($idUser);
						$monto = $deposit_amount;
						$tipo = 'INGRESOS';
						$descripcion = "Pago de Cliente: ".$nombre_cte." / No. Transaccion: ".$id_recibo." / No. Prestamo: ".$customer_acc_no;
						$id_trans = $this->Transaccion_model->registrar_transaccion($monto, $tipo, $descripcion, $idCajaAbierta, $idUser, "CORDOBA");
						$this->Transaccion_model->registrar_denominacion($id_trans, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,0);
					}
				 }
				//Fin Registro en Caja

				//Fin Validar Numero de Recibo 


				for ($i = 0; $i < $total_emi_depo; $i++) {
					$recu_mora = "N";
					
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
							'entry_date' => $payment_date_string,
							'user_id' => $this->session->userdata('user_id'),
							'payment_mode' => $payment_mode,
							//'principal' => $principal,
							'hora' => $hora,
							'porcentaje_principal' => $porcentaje_principal,
							'porcentaje_interes' => $porcentaje_interes,
							'id_recibo' => $id_recibo,
							'porcentaje_seguro' => $porcentaje_seguro,
							'porcentaje_mv' => $porcentaje_mv,
							'medio' => "WEB",
							'nota_credi' => $ch_nc,
							'recu_mora' => $recu_mora
							
							
						);

						if ($payment_mode == 'cash') {
							$datai1 = array(
								'loan_id' => $loan_id,
								'payment_in' => $deposit_amount,
								'payment_out' => 0,
								'payment_log' => 'Cuota Recibida de No. Prestamo. ' . $customer_acc_no,
								'payment_date' => $entry_time,
								'trans_type' => $l_type,
								'transaction' => 'emi',
								'user_id' => $this->session->userdata('user_id')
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
									'payment_log' => 'Mora Recibida de No. Prestamo. ' . $customer_acc_no,
									'payment_date' => $entry_time,
									'trans_type' => $l_type,
									'transaction' => 'penalty',
									'user_id' => $this->session->userdata('user_id')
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
									'payment_log' => 'Mora Pendiente Recibida de No. Prestamo. ' . $customer_acc_no,
									'payment_date' => $entry_time,
									'trans_type' => $l_type,
									'transaction' => 'penalty',
									'user_id' => $this->session->userdata('user_id')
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
							'entry_date' => $payment_date_string,
							'user_id' => $this->session->userdata('user_id'),
							'payment_mode' => $payment_mode,
							//'principal' => $principal,
							'hora' => $hora,
							'porcentaje_principal' => $porcentaje_principal,
							'porcentaje_interes' => $porcentaje_interes,
							'id_recibo' => $id_recibo,
							'porcentaje_seguro' => $porcentaje_seguro,
							'porcentaje_mv' => $porcentaje_mv,
							'medio' => "WEB",
							'nota_credi' => $ch_nc,
							'recu_mora' => $recu_mora
						);


						if ($payment_mode == 'cash') {
							$datai1 = array(
								'loan_id' => $loan_id,
								'payment_in' => $emi_amount,
								'payment_out' => 0,
								'payment_log' => 'Cuota Recibda de No. Prestamo. ' . $customer_acc_no,
								'payment_date' => $entry_time,
								'trans_type' => $l_type,
								'transaction' => 'emi',
								'user_id' => $this->session->userdata('user_id')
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
					'entry_date' => $payment_date_string,
					'user_id' => $this->session->userdata('user_id'),
					'payment_mode' => $payment_mode,
					//'principal' => $principal,
					'hora' => $hora,
					'porcentaje_principal' => $porcentaje_principal,
					'porcentaje_interes' => $porcentaje_interes,
					'id_recibo' => $id_recibo,
					'porcentaje_seguro' => $porcentaje_seguro,
					'porcentaje_mv' => $porcentaje_mv,
					'medio' => "WEB",
					'nota_credi' => $ch_nc,
					'recu_mora' => $recu_mora
				);

				$lp_id = $this->Common_model->commonInsert('loan_payments', $datai);

				if (round($penalty_deposited) > 0) {

					if ($payment_mode == 'cash') {
						$datai1 = array(
							'loan_id' => $loan_id,
							'payment_in' => $emi_amount,
							'payment_out' => 0,
							'payment_log' => 'Mora Recibida de No. Prestamo. ' . $customer_acc_no,
							'payment_date' => $entry_time,
							'trans_type' => $l_type,
							'transaction' => 'penalty',
							'user_id' => $this->session->userdata('user_id')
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
							'payment_log' => 'Mora pendiente recibida de No. Prestamo. ' . $customer_acc_no,
							'payment_date' => $entry_time,
							'trans_type' => $l_type,
							'transaction' => 'penalty',
							'user_id' => $this->session->userdata('user_id')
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
					//'fecha_cancelacion' => 'pendiente',
				//);
				//$this->Common_model->commonUpdate('loans', $datai3, 'loan_id', $loan_id);
			}else{
				$datai3 = array(
					'fecha_cancelacion' => $entry_time,
					'estado_recuperacion' => $txt_recuperacion
				);
				$this->Common_model->commonUpdate('loans', $datai3, 'loan_id', $loan_id);
			}
			//Fin calcular si ya cancelo
		} else if ($emi_type == 'reducing_emi') {
		}

		header('Content-type: application/json');
		echo json_encode(array('entry_time' => $entry_time));
		exit;
	}

	public function change_payment_date_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$data1 = $this->Common_model->commonQuery("
				select * from loans 
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loans.loan_id = $decId");
		$loan_detail = $data1->row();

		$data2 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $decId 
				order by payment_id DESC 
				limit 1");
		$loan_payment_last_row = $data2->row();
		$e_date_explode = explode('/', $payment_date);
		//$p_date = $loan_payment_last_row->due_date;
		if ($data2->num_rows() > 0) {
			$loan_payment_last_row = $data2->row();
			$due_date = $p_date = $loan_payment_last_row->due_date;
			$entry_date = $loan_payment_last_row->entry_date;
		} else {
			$due_date = $loan_detail->loan_date;
			$entry_date = $loan_detail->entry_date;
		}


		/* $e_date = mktime(0,0,0,$e_date_explode[1],$e_date_explode[0],$e_date_explode[2]);
		 $p_date = $due_date;
		 $datediff = ($e_date - $p_date);
		 $due_months = floor($datediff/(60*60*24*30));
		 if($due_months == 0 || $due_months < 0)
			$due_months = 1;
		 
		$next_month = $due_date;
		$next_due_date = date("d/m/Y", strtotime('+'.$due_months.' month', $next_month));
		*/

		//$next_month = $loan_payment_last_row->due_date;

		if ($data2->num_rows() > 0) {
			$next_month = strtotime('+1 month', $due_date);
		} else {
			$next_month = $due_date;
		}


		//$next_month = strtotime('+1 month', $next_month);

		/*
		 if($emi_count_change == 0)
		 {
			$p_date = $next_month;
		 }
		 else
		 {
			 $payment_date_new = strtotime('+'.(($emi_count_limit-1) - ($emi_count_change)).' month', $next_month);
			 $p_date = $payment_date_new;
		 }
		 */
		if ($emi_count_change == 0) {
			/*
			$e_date_explode = explode('/',$payment_date);
			$e_date = mktime(0,0,0,$e_date_explode[1],$e_date_explode[0],$e_date_explode[2]);
			*/
			$e_date = $this->global_lib->get_timestamp_from_date($payment_date, 'start');
		} else {
			if (($emi_count_limit) == $emi_count_change) {
				/*
				$e_date_explode = explode('/',$payment_date);
				$e_date = mktime(0,0,0,$e_date_explode[1],$e_date_explode[0],$e_date_explode[2]);
				*/
				$e_date = $this->global_lib->get_timestamp_from_date($payment_date, 'start');
				$e_date = strtotime('-' . (($emi_count_limit - 1) - ($emi_count_change)) . ' month', $e_date);
			} else {
				$e_date = strtotime('+' . $emi_count_change . ' month', $next_month);
			}
		}

		$p_date = $next_month;
		//$e_date_explode = explode('/',$payment_date);
		//$e_date = mktime(0,0,0,$e_date_explode[1],$e_date_explode[0],$e_date_explode[2]);

		//echo date('d/M/Y',$p_date).' '.date('d/M/Y',$e_date);

		$datediff = ($e_date - $p_date);

		$due_days = floor($datediff / (60 * 60 * 24));
		if ($emi_count_change == 0) {
			$due_days = $due_days - 3;
		} else {
			if (($emi_count_limit) == $emi_count_change) {
				$due_days = $due_days - 3;
			}
		}
		/*
		 if($due_date > $entry_date)
			 $due_days = 0;
		 else
		*/
		if ($due_days < 0)
			$due_days = 0;
		else if ($due_days != 0 || $due_days > 0)
			$due_days = $due_days;

		// die;
		/*
		 for($i=1;$i<=$due_months;$i++)
		 {
			$l_date = $next_due_date_after_one;
			$e_date_explode = explode('/',$l_date);
			$next_month = mktime(0,0,0,$e_date_explode[1],$e_date_explode[0],$e_date_explode[2]);
			$next_due_date_after_two = date("d/m/Y", strtotime('+'.$i.' month', $next_month));
			
			 $p_date_explode = explode('/',$next_due_date_after_two);
			 $e_date_explode = explode('/',$payment_date);
			 $p_date = mktime(0,0,0,$p_date_explode[1],$p_date_explode[0],$p_date_explode[2]);
			 $e_date = mktime(0,0,0,$e_date_explode[1],$e_date_explode[0],$e_date_explode[2]);
			 
			 $datediff = ($e_date - $p_date);
			 
			 $nxtdue_days = floor($datediff/(60*60*24));
			 if($nxtdue_days < 0)
				 $due_days += 0;
			 else if($nxtdue_days != 0 || $nxtdue_days > 0)
				 $due_days += $nxtdue_days;
		 }
		 */

		$penalty_per_day = (($loan_detail->casignada * $loan_detail->penalty) / 100);

		header('Content-type: application/json');
		echo json_encode(array(
			'penalty_amount' => round($due_days * $penalty_per_day),
			'penalty_amount_text' => round($due_days * $penalty_per_day) . ' (' . $due_days . ' * ' . $loan_detail->penalty . '%)',
			'due_date' => $this->global_lib->get_default_date('', $p_date)
		));
		return;
	}


	public function fetch_capital_transection_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($id);
		$cap_acc_list = $this->Common_model->commonQuery("
			select capital_account.*,cm1.meta_value as person_name,
			cm2.meta_value as capital_date, cm3.meta_value as remarks,
			u.user_name as branch_name,cm4.meta_value as branch_id,
			cm5.meta_value as return_date
			from capital_account
			
			left join capital_meta cm1 on cm1.cap_acc_id = capital_account.cap_acc_id
			and cm1.meta_key = 'person_name'
			
			left join capital_meta cm2 on cm2.cap_acc_id = capital_account.cap_acc_id
			and cm2.meta_key = 'received_date'
			
			left join capital_meta cm3 on cm3.cap_acc_id = capital_account.cap_acc_id
			and cm3.meta_key = 'remarks'
			
			left join capital_meta cm4 on cm4.cap_acc_id = capital_account.cap_acc_id
			and cm4.meta_key = 'branch'
			
			left join capital_meta cm5 on cm5.cap_acc_id = capital_account.cap_acc_id
			and cm5.meta_key = 'return_date'
			
			left join users as u on u.user_id = cm4.meta_value
			
			where capital_account.cap_acc_id = $decId");

		$received_date = '';
		$branch_id = '';
		$capital_in = 0;
		$capital_out = 0;
		$person_name = '';
		$remarks = '';
		$return_date = '';

		if ($cap_acc_list->num_rows() > 0) {
			$row = $cap_acc_list->row();
			$received_date = $row->capital_date;
			$branch_id = $row->branch_id;
			$capital_in = $row->payment_in;
			$capital_out = $row->payment_out;
			$person_name = $row->person_name;
			$remarks = $row->remarks;
			$return_date = $row->return_date;
		}
		header('Content-type: application/json');
		echo json_encode(array(
			'received_date' => $this->global_lib->get_default_date('', $received_date), 'branch_id' => $this->EncryptClientId($branch_id),
			'capital_in' => $capital_in, 'capital_out' => $capital_out, 'person_name' => $person_name,
			'remarks' => $remarks, 'return_date' => $this->global_lib->get_default_date('', $return_date)
		));
	}

	public function fetch_bank_entry_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($id);
		$cap_acc_list = $this->Common_model->commonQuery("
			select *
			
			from bank_book
			
			
			where bank_book.bb_id = $decId");

		$branch_id = '';
		$transaction_mode = 0;
		$account_no = '';
		$cheque_no = '';
		$pay_date = '';
		$amount = '';
		$bank_name = '';
		$remarks = '';
		$bb_id = '';
		if ($cap_acc_list->num_rows() > 0) {
			$row = $cap_acc_list->row();
			$bb_id = $row->bb_id;
			$branch_id = $row->branch;
			$transaction_mode = $row->transaction_mode;
			$account_no = $row->account_no;
			$cheque_no = $row->cheque_no;
			$pay_date = $this->global_lib->get_default_date('', $row->pay_date);
			$amount = $row->amount;
			$bank_name = $row->bank_name;
			$remarks = $row->remarks;
		}
		header('Content-type: application/json');
		echo json_encode(array(
			'id' => $bb_id,
			'branch_id' => $this->EncryptClientId($branch_id),
			'transaction_mode' => $transaction_mode,
			'account_no' => $account_no,
			'cheque_no' => $cheque_no,
			'pay_date' => $pay_date,
			'amount' => $amount,
			'bank_name' => $bank_name,
			'remarks' => $remarks,
		));
	}


	public function EncryptClientId($id)
	{
		return substr(md5($id), 0, 8) . dechex($id);
	}

	public function DecryptClientId($id)
	{
		$md5_8 = substr($id, 0, 8);
		$real_id = hexdec(substr($id, 8));
		return ($md5_8 == substr(md5($real_id), 0, 8)) ? $real_id : 0;
	}

	public function print_sql()
	{
		$CI = &get_instance();
		$this->load->model('Common_model');
		date_default_timezone_set('Asia/Kolkata');


		$qry = "select * from capital_account cap
				inner join capital_meta cm on cap.cap_acc_id = cm.cap_acc_id
				and cm.meta_key = 'exp_id' and cm.meta_value = 1
		";



		$result = $this->Common_model->commonQuery($qry);
		if ($result->num_rows() > 0) {
			foreach ($result->result() as $row) {
				echo '<pre>';
				print_r($row);
				echo '</pre>';
			}
		}
	}

	public function import_lang_keyword_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->model('Common_model');

		$file_content = $this->global_lib->get_include_contents(FCPATH . 'application/language/import-language-files/' . $lang_file);

		$myarray = $this->global_lib->strtoarray(trim($file_content));

		/*echo "<pre>";
		print_r($myarray);
		echo "</pre>";*/

		$sql = "select * from languages where lang_for = '$lang_for'";
		$result = $this->Common_model->commonQuery($sql);
		if ($result->num_rows() > 0 && !empty($myarray)) {
			/*echo "<pre>";*/
			foreach ($result->result() as $row) {
				$keyword = trim($row->keyword);
				if (array_key_exists($keyword, $myarray)) {
					/*echo "keyword=[".$keyword."]<br>";*/
					/*echo "[".$keyword."] and val = [".$myarray[$keyword]."]".$row->lang_id;*/
					//if($overright_keyword == 'Y' && !empty($myarray[$row->keyword]))
					if ($overright_keyword == 'Y' || empty($row->$lang)) {
						$datai = array(
							$lang => $myarray[$keyword]
						);
						/*print_r($datai); echo "<br>";*/
						$this->Common_model->commonUpdate('languages', $datai, 'lang_id', $row->lang_id);
					}
					unset($myarray[$keyword]);
				}
			}
		}


		if (!empty($myarray)) {
			/*echo "<pre>";
		print_r($myarray);
		echo "</pre>"; exit;*/
			foreach ($myarray as $k => $v) {
				$datai = array('keyword' => trim($k), 'lang_for' => $lang_for, $lang => $v);
				$this->Common_model->commonInsert('languages', $datai);
			}
		}

		$site_language = $this->global_lib->get_option('site_language');
		$site_language_array = json_decode($site_language, true);
		foreach ($site_language_array as $k => $v) {
			$lang_exp = explode('~', $v['language']);
			$lang_name = $lang_exp[0];
			$lang_code = $lang_exp[1];
			$lang_slug = $this->global_lib->get_slug($lang_name, '_');


			/*back*/
			if (!is_dir("application/language")) {
				mkdir("application/language", 0777);
			}

			if (!is_dir("application/language/$lang_slug")) {
				mkdir("application/language/$lang_slug", 0777);
			}
			if (file_exists("application/language/$lang_slug/" . $lang_slug . "_lang.php")) {
				if ($lang_slug != 'english')
					unlink("application/language/$lang_slug/" . $lang_slug . "_lang.php");
			}

			$fp = fopen("application/language/$lang_slug/" . $lang_slug . "_lang.php", "wb");
			if ($fp) {
				$output = "<?php \n\n";
				$keyword_result = $this->Common_model->commonQuery("select keyword,$lang_slug from languages where lang_for = 'back'
									order by lang_id DESC");
				if ($keyword_result->num_rows() > 0) {
					foreach ($keyword_result->result() as $row) {
						//$output .= '$lang["'.$row->keyword.'"] = "'.$row->$lang_slug.'";'."\n";
						$output .= '$lang' . "['" . $row->keyword . "'] = '" . addslashes($row->$lang_slug) . "';\n";
					}
				}
				fwrite($fp, $output);
				fclose($fp);
			}
		}

		echo 'success';
	}

	public function export_lang_keyword_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->model('Common_model');

		$output = "";
		$sql = "select * from languages where lang_for = '$lang_for'";
		$result = $this->Common_model->commonQuery($sql);
		if ($result->num_rows() > 0) {
			foreach ($result->result() as $row) {
				$output .= '$lang' . "['" . $row->keyword . "'] = '" . addslashes($row->$lang) . "';\n";
			}
		}
		$time_stamp = time();
		$file_name = '';
		$file_path = '';

		if ($lang_for == 'back' && $export_type == 'save') {
			if (!is_dir("application/language/import-language-files")) {
				mkdir("application/language/import-language-files", 0777);
			}

			$fp = fopen("application/language/import-language-files/" . $lang . "-$time_stamp.lang", "wb");
			$file_name = $lang . "-$time_stamp.lang";
			$file_path = base_url("application/language/import-language-files/");
			if ($fp) {
				fwrite($fp, $output);
				fclose($fp);
			}
		} else if ($export_type == 'download') {
			$file_name = $lang . "-$time_stamp.lang";

			header('Content-type: application/json');
			echo json_encode(array('file_name' => $file_name, 'file_content' => $output));
		} else {
			echo 'success';
		}
	}

	function open_model_Solicitud()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($loan_id);

		$data1 = $this->Common_model->commonQuery("
				select * from loans 
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loans.loan_id = $decId");
		$loan_detail = $data1->row();
		$datan = $this->Common_model->commonQuery("SELECT nombres FROM users WHERE user_id = $loan_detail->user_id");
		$dataUser = $datan->row();
		$rc = $this->Common_model->commonQuery("select * from users where user_id = "."'".$loan_detail->user_id."'");
		if ($rc->num_rows() > 0) {
			$rowUsr = $rc->row();
		}
		//
		$query = $this->Common_model->commonQuery("select * from users");
		$t = '';
		if($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$t =  $t.'<option value="'. $this->EncryptClientId($row->user_id).'">'.$row->codigo.' '.$row->nombres.' '.$row->apellidos.'</option>';
			}
		}
		$g = '';
		if($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				if($loan_detail->asignado == $row->user_id)
					$g =  $g.'<option value="'. $this->EncryptClientId($row->user_id).'" Selected>'.$row->codigo.' '.$row->nombres.' '.$row->apellidos.'</option>';
				else
				$g =  $g.'<option value="'. $this->EncryptClientId($row->user_id).'">'.$row->codigo.' '.$row->nombres.' '.$row->apellidos.'</option>';
			}
		}
		//

		$total_undeposited_emi_amount_count = 0;
		$total_emi_count_amount = 0;
		$total_emi_deposite_count_amount = 0;

		//$l_id = $this->EncryptClientId($loan_detail->loan_id);
		$c_id = $this->EncryptClientId($loan_detail->customer_ID);

		$segments1 = array('ajax', 'loan_payment_callback_func');
		$segments2 = array('ajax', 'change_payment_date_callback_func');

		$due_months = 1;

		//////////
		if (isset($loan_detail->frecuencia) && !empty($loan_detail->frecuencia)) {
			if ($loan_detail->frecuencia == 1) {
				$plz = $loan_detail->time_periods * 30;
				$fr = 'dias';
			}else if ($loan_detail->frecuencia == 7) {
				$plz = $loan_detail->time_periods * 4;
				$fr = 'semanas';
			} else if ($loan_detail->frecuencia == 15) {
				$plz = $loan_detail->time_periods * 2;
				$fr = 'quincenas';
			} else {
				$plz = $loan_detail->time_periods;
				$fr = 'meses';
			}
		} else
			$plz = '-';

		$dia = mlx_get_lang(date('l', $loan_detail->fecha_primer_cuota));
		/////////
		$idPRestamoVig = 0;
		//Id si hay prestamos pendiente de cancelar
		if($loan_detail->saldo_pendiente > 0){
			$query_prestamoVigente = $this->Common_model->commonQuery("
			SELECT l.loan_id, c.num_identificacion, l.loan_status FROM customers as c INNER JOIN loans as l on c.customer_ID = l.customer_ID  WHERE c.num_identificacion = '".$loan_detail->num_identificacion."' and l.loan_status='open' ORDER BY l.loan_id DESC limit 1");
			if($query_prestamoVigente->num_rows() > 0){
				$qpv = $query_prestamoVigente->row();
				$idPRestamoVig = $this->EncryptClientId($qpv->loan_id);

			}
			
		}
		$txtSaldos = "";
		if($loan_detail->saldo_pendiente  > 0){
			$txtSaldos = '<h4 class="text-red bg-info text-center">Se deduciran monto de '.$this->global_lib->moneyFormater($loan_detail->saldo_pendiente ).' para cancelar prestamo vigente</h4>';
		}
			//Fin validacion

		//

		//$fecha_primer_pago =  strtotime('+' . $sumar_primer_cuota . ' ' . $plazosuma, $loan_detail->loan_date);
		//$mfecha_primer_pago = $myHelpers->global_lib->get_default_date("", $fecha_primer_pago);

		$default_date_format = $this->global_lib->get_default_date_format();
		$attributes = array("name" => "add_form_prestamo", "class" => "form");
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">
						
							
							 ' . form_open_multipart("ploan/add_prestamo", $attributes) . '				
					  <div class="modal-header">
					  <input type="hidden" name="user_id" class="user_id" value="' . $u_id . '">
					  <input type="hidden" name="frecuencia" class="frecuencia" value="' . $loan_detail->frecuencia . '">
						<button type="button " class="close " data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title">Resolucion de Comite de Credito</h4>
					  </div>
					  <div class="modal-body">
							<div class="row">
							
								<div class="col-md-4">
									<label>Creada el &nbsp;:&nbsp;</label><span>' . $this->global_lib->get_default_date('', $row->loan_date) . '</span><br>									
								</div>
								<div class="col-md-4">
									<label> Promotor &nbsp;:&nbsp;</label><span>' . $rowUsr->codigo . '</span><br>
								</div>
								<div class="col-md-4">
									<label>' . mlx_get_lang("No. Prestamo.") . ' &nbsp;:&nbsp;</label><span>' . $loan_detail->customer_acc_no . '</span>
								</div>
							</div>    
							<hr style="margin-top:10px; margin-bottom:10px;">
					<div class="row">
					
							<div class="col-md-6">								
								<input type="hidden" name="customer_acc_no" value="' . $loan_detail->customer_acc_no . '">								
								<input type="hidden" name="nombre_cte" value="' . $loan_detail->customer_name . '">
								<input type="hidden" name="customer_ID" value="' . $c_id . '">
								<input type="hidden" name="num_identif" value="' . $loan_detail->num_identificacion . '">
								<input type="hidden" name="lo_id" value="' . $loan_id . '">
								<input type="hidden" name="saldoPrestamoAnt" value="' . $loan_detail->saldo_pendiente . '">
								<input type="hidden" name="loan_vigente" value="' . $idPRestamoVig . '">
								<input type="number" name="principalAmt" value="' . $loan_detail->principal_amount . '" hidden>
								<input type="hidden" name="payment_mode" value="' . $loan_detail->loan_mode . '">
								<input type="number" name="fileCharge" value="' . $loan_detail->file_charge . '" hidden>
								<input type="hidden" name="loan_type" value="' . $loan_detail->loan_type . '">
								<input type="hidden" name="time_periods" id="time_periods" value="' . $loan_detail->time_periods . '">
								<input type="hidden" name="loanDate" value="' . $loan_detail->loan_date . '">
								<input type="hidden" name="comp_cheque_no" value="' . $loan_detail->comp_cheque_no . '">
								<input type="hidden" name="comp_bank_name" value="' . $loan_detail->comp_bank_name . '">
								<input type="hidden" name="emi_type" value="' . $loan_detail->emi_type . '">
								<input type="hidden" name="cobranza" id="cobranza" value="' . $loan_detail->cobranza . '">
								<!--<input type="hidden" name="estadoP" value="Cerro">-->
							</div>
							<div class="col-md-12">
								<label>Cliente &nbsp;:&nbsp;</label><span>' . $loan_detail->customer_name . '</span><br>
								'.$txtSaldos.'
							</div>
						</div>
						
						<hr style="margin-top:10px; margin-bottom:10px;">
						
						<div class="row">
						<div class="col-sm-6">
							<label>Monto Solicitado &nbsp;:&nbsp;</label><span>' . $this->global_lib->moneyFormater($loan_detail->principal_amount) . '</span><br>
						</div>
						<div class="col-sm-6" >
								<label>Cuota &nbsp;:&nbsp;</label><span>' . $this->global_lib->moneyFormater($loan_detail->casignada). '</span><br>
						</div>						
						<div class="col-md-12">						
						    
							<div class="col-sm-4">
								<label>Tasa &nbsp;:&nbsp;</label><span>' . $loan_detail->interest_rate . ' %</span><br>
							</div>							
							<div class="col-md-4">
								<label>Plazo &nbsp;:&nbsp;</label><span>' . $plz . ' ' . $fr . '</span><br>
							</div>
							<div class="col-md-4">
								<label>Garantia &nbsp;:&nbsp;</label><span>' . $loan_detail->tipo_garantia . '</span><br>
							</div>
						</div>
							<div class="col-md-6">
								<label>Intereses a pagar &nbsp;:&nbsp;</label><span> ' . $this->global_lib->moneyFormater($loan_detail->interest_per_month * $loan_detail->time_periods) . '</span><br>									
							</div>
								
							<div class="col-md-6">
							<label>Total (<small>Principal + Intereses</small>) &nbsp;:&nbsp;</label><span>' . $this->global_lib->moneyFormater($loan_detail->emi_amount * $loan_detail->time_periods) . '</span><br>	
							</div>
							
							
							<!--<div class="col-md-6">
							 <label>Observacion &nbsp;:&nbsp;</label><span>' . $loan_detail->observaciones . '</span><br>
							</div>-->
							
							
							<div class="col-md-6">
								<input type="hidden" name="customer_id" value="' . $loan_detail->customer_ID . '">
								<input type="hidden" name="loan_id" value="' . $loan_detail->loan_id . '">
								<!--<label>' . mlx_get_lang("EMI Type") . '&nbsp;:&nbsp;</label><span>' . $emi_type_text . '</span><br>-->
							</div>								
							
						</div>					
						
						<hr style="margin-top:10px; margin-bottom:10px;">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
								<label for="customer_list">Desembolsador</label>
										<select class="form-control select2 usr_list" style="width: 100%;" name="usr_list" id="usr_list" data-id="Usuarios" data-type="att">
											<option value="0">Seleccionar --</option>'.$t.										
										'</select>
								</div>
								<label for="customer_list">Gestor Asignado</label>
										<select class="form-control select2 gestor_list" style="width: 100%;" name="gestor_list" id="gestor_list" data-id="Usuarios" data-type="att">
											<option value="0">Seleccionar --</option>'.$g.
										'</select>								
							
							</div>
							<div class="col-md-6">
  								<div class="form-group">
  									<label for="payment_date">Dia de Pago Acordado ('.$dia.')</label>
  									<div class="input-group">
  										<div class="input-group-addon">
  											<i class="fa fa-calendar"></i>
  										</div>
										  <input type="text" class="form-control payment_date" required="required" id="payment_date" name="payment_date"  data-inputmask="alias: ' . $default_date_format . '" data-mask value="' . $this->global_lib->get_default_date('',  $loan_detail->fecha_primer_cuota) . '">
  									</div><!-- /.input group -->
  								</div><!-- /.form group -->
  							</div>
							  <div class="col-md-6">
  								<div class="form-group">
  									<label for="payment_date">Fecha de Aprobacion </label>
  									<div class="input-group">
  										<div class="input-group-addon">
  											<i class="fa fa-calendar"></i>
  										</div>
										  <input type="text" class="form-control payment_date2" required="required" id="payment_date2" name="payment_date2"  data-inputmask="alias: ' . $default_date_format . '" data-mask value="' . $this->global_lib->get_default_date('',  time()) . '">
  									</div><!-- /.input group -->
  								</div><!-- /.form group -->
  							</div>
						</div>
						<div class="row">
						
						<div class="col-md-6">
							<div class="radio">
								<label>
									<input type="radio" name="opc" id="opc_1" value="Aprobado" checked>
									Aprobar y Desembolsar
								</label>
							</div>
							<div class="radio">
								<label>
									<input type="radio" name="opc" id="opc_2" value="Rechazado">
									Denegar
								</label>
							</div>
							<div class="radio">
								<label>
									<input type="radio" name="opc" id="opc_3" value="Falta">
									Falta Informacion
								</label>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group" id="coment">
							<label for="observaciones">Agregar comentario a Observacion:</label>
							<textarea class="form-control" rows="4"  id="observaciones" name="observaciones" value="" placeholder="Agregar Comentario">'.$loan_detail->observaciones."/".'</textarea>
							</div>
						</div>
						</div>
								
						</div>
						
					   <div class="modal-footer">
						<button type="button" class="btn btn-primary pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
						<!--<button type="submit" name="submit" class="btn btn-primary guardar" id="">Guardar</button>-->
						<button type="submit" name="submit" class="btn btn-primary " id="">Guardar</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
			  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {
			  	
				$(".payment_date").datepicker({
					format: "' . $default_date_format . '",
					autoclose: "true"
				}).on("changeDate", function(e) {
					   change_date();
						
				   }).on("show", function (e) {
					  if (e.date) {
						  $(this).data("stickyDate", e.date);
					  }
					  else {
						  $(this).data("stickyDate", null);
					  }
				  }).on("hide", function (e) {
					  var stickyDate = $(this).data("stickyDate");

					  if (!e.date && stickyDate) {
						  $(this).datepicker("setDate", stickyDate);
						  $(this).data("stickyDate", null);
					  }
				  });
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});

				$(".payment_date2").datepicker({
					format: "' . $default_date_format . '",
					autoclose: "true"
				}).on("changeDate", function(e) {
					   change_date();
						
				   }).on("show", function (e) {
					  if (e.date) {
						  $(this).data("stickyDate", e.date);
					  }
					  else {
						  $(this).data("stickyDate", null);
					  }
				  }).on("hide", function (e) {
					  var stickyDate = $(this).data("stickyDate");

					  if (!e.date && stickyDate) {
						  $(this).datepicker("setDate", stickyDate);
						  $(this).data("stickyDate", null);
					  }
				  });
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}


	///// Codigo Nuevo Modal
	public function agregar_nueva_garantia_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');


		$decId = $customer_id;

		$query = $this->Common_model->commonQuery("SELECT * FROM customers WHERE customer_id = $decId ");
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$nom_deudor = $row->customer_name;
				$ced_deudor = $row->num_identificacion;
				$dirnego_deudor = $row->customer_address;
				$dirdomi_deudor = $row->direccion_neg;
			}
		}


		$attributes = array("name" => "add_form_garantia", "class" => "form");
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">
						
							
							 ' . form_open_multipart("ploan/add_garantia", $attributes) . '				
					  <div class="modal-header">
					  <input type="hidden" name="user_id" class="user_id" value="' . $u_id . '">
					  <input type="hidden" name="fun" class="fun" value="' . $func . '">
					  <input type="hidden" name="c_id" class="c_id" value="' . $customer_id . '">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title">Agregar Bienes en Garantias Mobiliarias</h4>
					  </div>
					  <div class="modal-body">
							<div class="row">
								<div class="col-md-6">
									<label>Nombre del Deudor &nbsp;:&nbsp;</label><span>' . $nom_deudor . '</span><br>
									<input type="hidden" name="nom_deudor" id="nom_deudor" value="' . $nom_deudor . '">
								</div>
								<div class="col-md-6">
									<label> Cedula del Deudor &nbsp;:&nbsp;</label><span>' . $ced_deudor . '</span><br>
									<input type="hidden" name="decId" id="decId" value="' . $decId . '">
									<input type="hidden"  name="mid_ver" id="mid_ver" value="' . $id_ver . '">
								</div>
							</div>    
							<hr style="margin-top:10px; margin-bottom:10px;">
						<div class="row">
					
							<div class="col-md-4">
								<label>Nombre del Fiador &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="nom_fiador" id="nom_fiador" placeholder="Escribir Nombre de Fiador">
							</div>
							<div class="col-md-4">
								<label>Cedula del Fiador &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="ced_fiador" id="ced_fiador" placeholder="Ej. 0810101890001E">
							</div>
							<div class="col-md-4">
								<label>Celular del Fiador &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="cel_fiador" id="cel_fiador" placeholder="Escribir Celular de Fiador">
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<label>Ocupacion del Fiador &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="ocup_fiador" id="ocup_fiador" placeholder="Escribir Ocupacion de Fiador">
							</div>
							<div class="col-md-8">
								<label>Direccion del Fiador &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="dir_fiador" id="dir_fiador" placeholder="Direccion del Fiador">
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<label>Propietario &nbsp;:&nbsp;</label>
								<div class="form-group">
									<select class="form-control " style="width: 100%;" name="propietario_list" id="propietario_list" data-id="zona" data-type="att">
										<option value="Fiador">Fiador</option>
										<option value="Deudor">Deudor</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<label>Observacion &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="observacion" id="observacion" placeholder="Esc. Observacion">
							</div>	
						</div>
						
						<hr style="margin-top:10px; margin-bottom:10px;">
						
						<div class="row">							
							<div class="col-md-4">
								<label>Bienes y Articulos &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="bien_art" id="bien_art" placeholder="Describir Bien y Art">
							</div>
							<div class="col-md-4">
								<label>Ano &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="anio" id="anio" placeholder="Ej. 2021">
							</div>
							<div class="col-md-4">
								<label>Marca &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="marca" id="marca" placeholder="Escribir Marca">
							</div>
							<div class="col-md-4">
								<label>Modelo &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="modelo" id="modelo" placeholder="Escribir el Modelo">
							</div>
							<div class="col-md-4">
								<label>Serie &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="serie" id="serie" placeholder="Escribir Serie">
							</div>
							<div class="col-md-4">
								<label>Color &nbsp;:&nbsp;</label>
								<input type="text" class="form-control input-sm" name="color" id="color" placeholder="Escribir el Color">
							</div>	
							<div class="col-md-6">
								<label>Direccion Negocio &nbsp;:&nbsp;</label>
								<textarea class="form-control" rows="2"  id="dir_negocio" name="dir_negocio" value="" placeholder="Agregar Direccion del Negocio">' . $dirnego_deudor . '</textarea>
							</div>
							<div class="col-md-6">
								<label>Direccion Domicilio &nbsp;:&nbsp;</label>
								<textarea class="form-control" rows="2"  id="dir_domicilio" name="dir_domicilio" value="" placeholder="Agregar Direccion del Domicilio">' . $dirdomi_deudor . '</textarea>
							</div>	
							<div class="col-md-4">
								<label>Valor &nbsp;:&nbsp;</label>
								<input type="number" class="form-control input-sm" name="valor" id="valor">
							</div>				
							
						</div>
								
						</div>
						
					   <div class="modal-footer">
						<button type="button" class="btn btn-default pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
						<!--<button type="submit" name="submit" class="btn btn-primary guardar" id="">Guardar</button>-->
						<button type="submit" name="submit" class="btn btn-primary " id="">Guardar</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
			  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 100%;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {
				  					 			  				  
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}
	//// Fin Codigo Nuevo Modal

	function open_model_DatosUser()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($u_id);

		$dataU = $this->Common_model->commonQuery("SELECT  * FROM users WHERE user_id = $decId");
		$dataUser = $dataU->row();
		$datoSu = $this->Common_model->commonQuery("select * from branch where  id_sucursal = '" . $dataUser->id_sucursal . "'");
		if ($datoSu->num_rows() > 0) {
			$rowS = $datoSu->row();
			$nombre_S = $rowS->nombre;
		} else
			$nombre_S = "";




		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">					
										
					  <div class="modal-header">					  
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><label>Informacion del Usuario</label></h4>
					  </div>
					  <div class="modal-body">
							<div class="row">
								<div class="col-md-4">
									<label>Creado el &nbsp;:&nbsp;</label><span>' . $this->global_lib->get_default_date('', $dataUser->user_registered_date) . '</span><br>
								</div>
								<div class="col-md-4">
									<label> Codigo &nbsp;:&nbsp;</label><span>' . $dataUser->codigo . '</span><br>
								</div>
								<div class="col-md-4">
								<label> Estado &nbsp;:&nbsp;</label><span>' . $dataUser->estado . '</span><br>								
								</div>
							</div>
							
							<hr style="margin-top:10px; margin-bottom:10px;">
							<div class="row">
							<div class="col-md-6">
								<label> Usuario &nbsp;:&nbsp;</label><span>' . $dataUser->user_name . '</span><br>
							</div>
							<div class="col-md-6">
								<label> Tipo de Usuario &nbsp;:&nbsp;</label><span>' . $dataUser->user_type . '</span><br>
							</div>
							<div class="col-md-6">
								<label> Nombres &nbsp;:&nbsp;</label><span>' . $dataUser->nombres . ' ' . $dataUser->apellidos . '</span><br>
							</div>							
							<div class="col-md-6">
								<label> Celular &nbsp;:&nbsp;</label><span>' . $dataUser->celular . '</span><br>
							</div>
							<div class="col-md-6">
								<label> Correo &nbsp;:&nbsp;</label><span>' . $dataUser->user_email . '</span><br>								
							</div>
							
							<div class="col-md-6">
								<label> Ubicado en Sucursal &nbsp;:&nbsp;</label><span>' . $nombre_S . '</span><br>
							</div>
							
						
							</div>
														
						</div>
						
					   <div class="modal-footer">
						<button type="button" class="btn  btn-primary pull-right hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
						
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
				  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {
				  					 			  				  
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}

	function open_model_Comentario()
	{
		extract($_POST);
		//$CI = &get_instance();
		$this->load->library('Global_lib');
		//$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($loan_id);
		//$hoy = time();

		$dataLoan = $this->Common_model->commonQuery("SELECT  * FROM loans WHERE loan_id = $decId");
		$dataL = $dataLoan->row();
		//$fechaEd = $dataL->fe_edicion;
		if($tipo_com == 'inactivo'){
			$comentario = $dataL->comentario;			
			if($dataL->aplica == 'Y'){
				$opc1= 'checked="checked"';
				$opc2= "";
			}else{
				$opc2= 'checked="checked"';
				$opc1="";
			}

		}
		if($tipo_com == 'car_vencida'){
			$comentario = $dataL->comentario_cart_ven;
		}
		if($tipo_com == 'car_corr'){
			$comentario = $dataL->comentario_cart_corr;
		}
		
		//if($fechaEd == ""){$fechaEd = $this->global_lib->get_default_date($hoy);}else $fechaEd = $this->global_lib->get_default_date($fechaEd);
		//$fe_act = $hoy;
		$attributes = array("name" => "Form_comentario", "class" => "form");						
								
								 
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">					
					' . form_open_multipart("ploan/add_comentario", $attributes) . '
					  <div class="modal-header">					  
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><label>Editando Comentario...</label></h4>
					  </div>
					  <div class="modal-body">
							<div class="row">
								<div class="col-md-12">								
								<input type="radio" name="aplica" value="Y" id="inp_aplica"'.$opc1.'><label for="aplica">&nbsp;&nbsp;Aplica</label><br>
								<input type="radio" name="aplica" value="N" id="inp_aplica"'.$opc2.'><label for="aplica">&nbsp;&nbsp;No Aplica</label>
								
								</div>
								<div class="col-md-12">
									<input type="hidden" name="t_com" id="t_com" value="' . $tipo_com. '">
									<input type="hidden" name="id_l" id="id_l" value="' . $loan_id. '">									
									<textarea class="form-control" rows="5" id="comentario" name="comentario" placeholder="Escribir Fecha y Comentario...">'.$comentario.'</textarea>
								</div>
							</div>
																					
						</div>						
					   <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-primary " id="">Guardar</button>
						<button type="button" class="btn  btn-primary pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>						
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
				  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {
				$(".add_comentario").on("submit", function() {

					var thiss = $(this);
					//alert("Proceso para guardar");

					/*if ($(".deposit_amount").val() == 0 &&
						$(".penalty_deposited").val() == 0 &&
						$(".undeposite_penalty_deposited").val() == 0) {
						$(".undeposite_penalty_deposited").focus();
						alert("Please Enter Undeposited Penalty Amount into Undeposited Penalty Deposited");
					} else {//
					//	$(".modal .overlay").show();
					/*	$.ajax({
							url: "' . site_url('/ajax/actualizarCome') . '",
							type: "POST",
							data: thiss.serialize(),
							cache: false,
							//dataType:"json",
							success: function(data) {
								$(".modal .overlay").hide();
								$(".model_wrapper").html("");
								//alert("Pago realizado con exito.");
								//window.location.href = "<?php echo site_url(); ?>report/emi_receipt/<?php echo $l_id; ?>/?ed=" + data.entry_time;
							},
							error: function(par1, par2, par3) {
								alert("Error");
							}
						});*/
						$.ajax({
							url: "' . site_url('/ajax/actualizarCome') . '",
							type: "POST",
							success: function(res) {
								//$(".content-wrapper").append(res);
								$(".model_wrapper").html(res);
								$(".modal").show();
								$(".full_sreeen_overlay").hide();
							},
							data: {
								"loan_id": 0
							},
							cache: false
						});

					//}
					return false;
				});
				  					 			  				  
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}

	function open_model_usr_desem()
	{
		extract($_POST);
		//$CI = &get_instance();
		$this->load->library('Global_lib');
		//$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		//$decId = $this->DecryptClientId($cst_id);
		$decId = $cst_id;		

		$query = $this->Common_model->commonQuery("select * from users");
		$t = '';
		if($query->num_rows() > 0) {
			foreach ($query->result() as $row) {				
				$t =  $t.'<option value="'. $this->EncryptClientId($row->user_id).'">'.$row->codigo.' '.$row->nombres.' '.$row->apellidos.'</option>';
			}
		}
		$attributes = array("name" => "Form_comentario", "class" => "form");								
								 
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">					
					' . form_open_multipart("customer/cambiarUserPromo", $attributes) . '
					  <div class="modal-header">					  
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><label>Cambiando usuario Promotor</label></h4>
					  </div>
					  <div class="modal-body">
					  <input type="hidden" name="cst_id" class="cst_id" id="cst_id" value="'.$decId.'">
							<div class="row">
							<div class = "col-md-12">
							<label for="customer_list">Lista de Usuarios</label>
									<select class="form-control select2 usr_list" style="width: 100%;" name="usr_list" id="usr_list" data-id="Usuarios" data-type="att">
										<option value="0">Seleccionar --</option>'.$t.										
									'</select>
							</div>
								
							</div>
																					
						</div>						
					   <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-primary " id="user_de">Actualizar</button>
						<button type="button" class="btn  btn-primary pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
				  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {		  					 			  				  
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}
	function open_model_usr_gestor()
	{
		extract($_POST);
		//$CI = &get_instance();
		$this->load->library('Global_lib');
		//$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		//$decId = $this->DecryptClientId($cst_id);
		$decId = $cst_id;		

		$query = $this->Common_model->commonQuery("select * from users");
		$t = '';
		if($query->num_rows() > 0) {
			foreach ($query->result() as $row) {				
				$t =  $t.'<option value="'. $this->EncryptClientId($row->user_id).'">'.$row->codigo.' '.$row->nombres.' '.$row->apellidos.'</option>';
			}
		}
		$attributes = array("name" => "Form_comentario", "class" => "form");								
								 
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">					
					' . form_open_multipart("customer/cambiarGestor", $attributes) . '
					  <div class="modal-header">					  
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><label>Cambiando usuario Gestor</label></h4>
					  </div>
					  <div class="modal-body">
					  <input type="hidden" name="cst_id" class="cst_id" id="cst_id" value="'.$decId.'">
							<div class="row">
							<div class = "col-md-12">
							<label for="customer_list">Lista de Usuarios</label>
									<select class="form-control select2 usr_list" style="width: 100%;" name="usr_list" id="usr_list" data-id="Usuarios" data-type="att">
										<option value="0">Seleccionar --</option>'.$t.										
									'</select>
							</div>
								
							</div>
																					
						</div>						
					   <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-primary " id="user_de">Actualizar</button>
						<button type="button" class="btn  btn-primary pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
				  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {		  					 			  				  
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}

	function open_model_usr_desem2()
	{
		extract($_POST);
		//$CI = &get_instance();
		$this->load->library('Global_lib');
		//$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		//$decId = $this->DecryptClientId($cst_id);
		$decId = $cst_id;

		$query = $this->Common_model->commonQuery("select * from users");
		$t = '';
		if($query->num_rows() > 0) {
			foreach ($query->result() as $row) {				
				$t =  $t.'<option value="'. $this->EncryptClientId($row->user_id).'">'.$row->codigo.' '.$row->nombres.' '.$row->apellidos.'</option>';
			}
		}
		$attributes = array("name" => "Form_comentario", "class" => "form");								
								 
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">					
					' . form_open_multipart("ploan/cambiarUserDesem", $attributes) . '
					  <div class="modal-header">					  
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><label>Cambiando usuario que desembolso</label></h4>
					  </div>
					  <div class="modal-body">
					  <input type="hidden" name="loan_id" class="loan_id" id="loan_id" value="'.$decId.'">
							<div class="row">
							<div class = "col-md-12">
							<label for="customer_list">Lista de Usuarios</label>
									<select class="form-control select2 usr_list" style="width: 100%;" name="usr_list" id="usr_list" data-id="Usuarios" data-type="att">
										<option value="0">Seleccionar --</option>'.$t.										
									'</select>
							</div>
								
							</div>
																					
						</div>						
					   <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-primary " id="user_de">Actualizar</button>
						<button type="button" class="btn  btn-primary pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
				  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {		  					 			  				  
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}

	function open_model_move_sucu()
	{
		extract($_POST);
		//$CI = &get_instance();
		$this->load->library('Global_lib');
		//$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		//$decId = $this->DecryptClientId($cst_id);
		$num_identidad = $num_id;
		$t = '';
		$db_actual = $this->db->database;
		if($db_actual == 'credi138_sistema_produccion'){
			$t = '<option value="chinandega">Chinandega</option>' .'<option value="leon">Leon</option>';
		}else if($db_actual == 'credi138_ch.crediseguro'){
			$t = '<option value="sauce">El Sauce</option>'.'<option value="leon">Leon</option>';
		}else if($db_actual == 'credi138_leon'){
			$t = '<option value="sauce">El Sauce</option>'.'<option value="chinandega">Chinandega</option>';
		}
		
		//$t = '<option value="1">Chinandega</option><option value="2">El Sauce</option>';
		$attributes = array("name" => "Form_comentario", "class" => "form");								
								 
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">					
					' . form_open_multipart("customer/moverRegistro", $attributes) . '
					  <div class="modal-header">					  
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><label>Moviendo registros del cliente</label></h4>
					  </div>
					  <div class="modal-body">
					  <input type="hidden" name="num_id" class="num_id" id="num_id" value="'.$num_identidad.'">
							<div class="row">
							<div class = "col-md-12">
							<label for="sucu_list">Lista de sucursales</label>
									<select class="form-control select2 sucu_list" style="width: 100%;" name="sucu_list" id="sucu_list" data-id="Usuarios" data-type="att">
										<option value="su">Seleccionar --</option>'.$t.
									'</select>
							</div>								
							</div>
							
																					
						</div>						
					   <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-primary " id="user_de">Mover</button>
						<button type="button" class="btn  btn-primary pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
				  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  <script>
			  	  
			  
			  $(document).ready(function() {		  					 			  				  
				  
				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}

	public function add_fiador_callback_func()
	{
		extract($_POST);
		$CI = &get_instance();
		$this->load->library('Global_lib');
		$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$datai = array(
			'nombres' => trim($nombre),
			'cedula' => trim($cedula),
			'genero' => trim($genero),
			'celular' => $celular,
			'direccion' => trim($direccion),
			'creado_por' => $user_id
		);

		$fiador_id = $this->Common_model->commonInsert('fiadores', $datai);
		$encId = $this->EncryptClientId($fiador_id);
		header('Content-type: application/json');
		echo json_encode(array('fiador_id' => $encId, 'fiador_nombre' => trim($nombre)));
	}

	function open_model_transferencia()
	{
		extract($_POST);
		//$CI = &get_instance();
		$this->load->library('Global_lib');
		//$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$datosSelect = " ";
		//Seleccionar Sucursal Detino
		$db_ut = $this->load->database($sucursal_dest,TRUE);
		/*if($sucursal_dest == "sucursal2"){
			$db_ut = $this->load->database('sucursal2',TRUE);
			$dest = "sucu 2";			
					
		}else if($sucursal_dest == "sucursal1"){
			$db_ut = $this->load->database('sucursal1',TRUE);
			$dest = "sucu 1";		
		}*/
		$UserDest = $this->DecryptClientId($usr_origen);
		if($sucu_origen == $sucursal_dest)			
			$query = $db_ut->query("select * from users where user_id != $UserDest");
		else			
			$query = $db_ut->query("select * from users ");

		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$datosUsuario = ' Caja de '.$row->codigo." ".$row->nombres;

		//	echo "<option value='" . $row->user_id . "' $m> $row->codigo $row->nombres</option>";
		$datosSelect = $datosSelect. "<option value='" .  $this->EncryptClientId($row->user_id) . "'> $datosUsuario</option>";
			}
		}
		
		//if($fechaEd == ""){$fechaEd = $this->global_lib->get_default_date($hoy);}else $fechaEd = $this->global_lib->get_default_date($fechaEd);
		//$fe_act = $hoy;
		$attributes = array("name" => "Form_transferencia", "class" => "form transferir");						
								
								 
		echo '<div class="example-modal">
				<div class="modal">
				  <div class="modal-dialog">
					<div class="modal-content">					
					' . form_open_multipart("caja/transferir_entre_sucu", $attributes) . '
					  <div class="modal-header">					  
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title"><label>Realizando Tranferencia...</label></h4>

						<input type="hidden" name="usr_origen" id="usr_origen" value="'.$usr_origen.'">
						<input type="hidden" name="sucu_origen" id="sucu_origen" value="'.$sucu_origen.'">						
						<input type="hidden" name="sucu_dest" id="sucu_dest" value="'.$sucursal_dest.'">
						
					  </div>
					  <div class="modal-body">
							<div class="row">
								<div class="col-md-12">	
								<label for="monto">Moneda:</label>
									<select class="form-control" name="tipo_deno" id="tipo_deno" required>					
									<option  value="CORDOBA">' . mlx_get_lang("CORDOBAS") . '</option>
									<option  value="DOLAR">DOLARES</option>
								</select>
								<label for="monto">Monto a Tranferir:</label>
								<input class="form-control" type="number" name="monto_transferir" step="0.01" min="0" id="monto_transferir" placeholder="Ingresar monto a transferir" required>
								<label for="customer_list">Usuario Destino:</label>
								<select class="form-control" style="width: 100%;" name="usr_destino" id="usr_destino" data-id="destino" data-type="att">
									'.$datosSelect.'
								</select>
								</div>
								
							</div>
																					
						</div>						
					   <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-primary " id="transferir">Transferir</button>
						<button type="button" class="btn  btn-primary pull-left hide-model" data-dismiss="modal">' . mlx_get_lang("Close") . '</button>						
					  </div>
					  <div class="overlay" style="display:none;">
						  <i class="fa fa-refresh fa-spin"></i>
						</div>
					  </form>
					</div>
				  </div>
				</div>
			  </div>
			  
				  <style>
				.modal .overlay {
					background: rgba(255, 255, 255, 0.7) none repeat scroll 0 0;
					border-radius: 3px;
					z-index: 50;
					height: 100%;
					left: 0;
					position: absolute;
					top: 0;
					width: 100%;
				}
				.modal .overlay > .fa {
					color: #000;
					font-size: 30px;
					left: 50%;
					margin-left: -15px;
					margin-top: -15px;
					position: absolute;
					top: 50%;
				}
				.modal-dialog {
					overflow-y: initial !important;
				}
				.modal-body{
					height: auto;
					overflow-y: auto;
					max-height: 450px;	
				}
				.reset{
					cursor:pointer;
					margin-top:2px !important;
				}
			  </style>
			  

			  <script>
			  	  
			  
			  $(document).ready(function() {
				
				
				/*	$(".transferir").on("submit", function() {
						var thiss = $(this);
						var tipo = $("#tipo_deno").val();
						var monto = $("#monto_transferir").val();
						var destino = $("#usr_destino").val()
						alert(tipo+" - "+monto+" - "+destino);		 			  				  
						$.ajax({
							url: "' . site_url('/ajax') . '",
							type: "POST",
							success: function(res) {
								//$(".content-wrapper").append(res);
								$(".model_wrapper").html(res);
								$(".modal").show();
								$(".full_sreeen_overlay").hide();
							},
							data: {
								"loan_id": 0
							},
							cache: false
						});

					
					return false;
					});*/


				$(".close,.hide-model").click(function() {
					  $(".model_wrapper").html("");
				});
				
				  
				});
			</script>
			  ';
	}

	/*function cambiar_bd_sucursal()
	{
		extract($_POST);
		//$CI = &get_instance();
		$this->load->library('Global_lib');
		//$CI->load->library('simpleimage');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$sucursal = $sucu_selec;
		//$this->load->database('sucursal1');
		//$this->load->database($sucursal_dest,TRUE);
		try {
			//$this->db->close();
			$this->load->database($sucursal);
			$e = 1;
		} catch (Exception $e) {
			// Manejo de la excepcion
			$e = 0;
		}
		echo $e;
	}*/

	function cambiar_bd_sucursal()
	{
		extract($_POST);
		$data['myHelpers'] = $this;
		$this->load->library('Global_lib');
		$this->load->model('Common_model');
		$this->load->helper('text');
		$ms = "";
		try {
			$sucursal =  $sucu_selec;
			include(APPPATH.'config/database.php');
			if(!isset($db[$sucursal]))
				throw new Exception('Sucursal no valida');
			$this->session->set_userdata('base_datos', $sucursal);
			$this->session->set_userdata('base_datos_nombre', $sucursal);
			$ms = "exito";
		} catch (Exception $e) {
			// Maneja cualquier excepcion que pueda ocurrir
			$ms = $e->getMessage();
		}
		
		echo  $ms; 
	}

}
