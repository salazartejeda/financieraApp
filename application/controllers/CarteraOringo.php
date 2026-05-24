<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Cartera extends MY_Controller
{


	public function index()
	{
		$this->cartera_dia();
	}

	public function cartera_dia($u_id = null)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) { $id_filtro_user = 'and cst.asignado = '. $_POST['usuario_list']; $data['idusuario'] = $_POST['usuario_list']; }
		else {$id_filtro_user =  ''; $data['idusuario'] = 0;}

		$dia_hoy = mlx_get_lang(date('l', time()));
		
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if (!empty($_POST['usuario_list']) && ($_POST['usuario_list'] > 0)) {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento >= '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " $id_filtro_user and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento >= '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.emi_amount, l.time_periods,l.cobranza, l.fe_prox_pago, l.frecuencia, l.fe_aprobacion, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento,l.fecha_primer_cuota, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		} else {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento >= '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento >= '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.emi_amount, l.time_periods,l.cobranza, l.fe_prox_pago,l.fe_aprobacion, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento,l.fecha_primer_cuota, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}



		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_dia";

		$data['page_title'] = 'Cartera del Día';

		$this->load->view("$theme/header", $data);
	}

	public function cartera_corriente()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) { $id_filtro_user = 'and cst.asignado = '. $_POST['usuario_list']; $data['idusuario'] = $_POST['usuario_list']; }
		else {$id_filtro_user =  ''; $data['idusuario'] = 0;}
		
		$dia_hoy = mlx_get_lang(date('l', time()));
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if (!empty($_POST['usuario_list']) && ($_POST['usuario_list'] > 0)) {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " $id_filtro_user and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount,l.cobranza, l.fe_aprobacion, l.time_periods, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id,l.fecha_primer_cuota,  l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		} else {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount,l.cobranza, l.time_periods,l.fe_aprobacion, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas,l.fecha_primer_cuota, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}


		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_corriente";

		$data['page_title'] = 'Cartera corriente';

		$this->load->view("$theme/header", $data);
	}

	public function cartera_corriente_print($u_id = null)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) $id_filtro_user = $_POST['usuario_list'];
		else $id_filtro_user = 0;

		$data['idusuario'] = $u_id;
		
		$dia_hoy = mlx_get_lang(date('l', time()));
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if($u_id==0){
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount,l.cobranza, l.time_periods, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento,l.fecha_primer_cuota, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);			
		}else{
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and cst.asignado = '$u_id' and loan_status = 'open' and l.fecha_vencimiento >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount, l.cobranza, l.time_periods, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion,l.fecha_primer_cuota, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}


		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_corriente_print";

		$data['page_title'] = 'Cartera corriente';

		$this->load->view("$theme/header", $data);
	}

	public function cartera_vencida_print($u_id = null)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) $id_filtro_user = $_POST['usuario_list'];
		else $id_filtro_user = 0;

		$data['idusuario'] = $u_id;
		
		$dia_hoy = mlx_get_lang(date('l', time()));
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if($u_id==0){
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount, l.time_periods, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id,l.fecha_primer_cuota, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);			
		}else{
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and cst.asignado = '$u_id' and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount, l.time_periods, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id,l.fecha_primer_cuota, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}


		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_vencida_print";

		$data['page_title'] = 'Cartera Vencida';

		$this->load->view("$theme/header", $data);
	}

	public function cartera_dia_print($u_id = null)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) $id_filtro_user = $_POST['usuario_list'];
		else $id_filtro_user = 0;

		$data['idusuario'] = $u_id;
		
		$dia_hoy = mlx_get_lang(date('l', time()));
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if($u_id==0){
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.emi_amount, l.time_periods, l.fe_prox_pago,l.cobranza, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion,l.fecha_primer_cuota, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);		
		}else{
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and cst.asignado = '$u_id' and loan_status = 'open' and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.emi_amount, l.time_periods, l.fe_prox_pago,l.cobranza, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion,l.fecha_primer_cuota, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}


		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_dia_print";

		$data['page_title'] = 'Cartera del día';

		$this->load->view("$theme/header", $data);
	}
	public function cartera_pago_diario_print($u_id = null)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) $id_filtro_user = $_POST['usuario_list'];
		else $id_filtro_user = 0;

		$data['idusuario'] = $u_id;
		
		$dia_hoy = mlx_get_lang(date('l', time()));
		//$dia_hoy = "Domingo";
		if($dia_hoy == "Sabado"){
			$Dia_cobranza1 = "Lunes a Sabados";
			$Dia_cobranza2 = "Lunes a Domingo";
		}else if($dia_hoy == "Domingo"){
			$Dia_cobranza1 = "Lunes a Domingo";
		}else{
			$Dia_cobranza1 = "Lunes a Viernes";
		}
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if($u_id==0){
			if ($this->session->userdata('user_type') != 'admin'){
				if($dia_hoy == "Sabado"){
					$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.frecuencia = '1' and (l.cobranza = '$Dia_cobranza1' or l.cobranza = '$Dia_cobranza2') and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else if($dia_hoy == "Domingo"){
					$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.frecuencia = '1' and l.cobranza = '$Dia_cobranza1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else{
					$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.frecuencia = '1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}

			}else
				if($dia_hoy == "Sabado"){
					$where = " and loan_status = 'open' and l.frecuencia = '1' and (l.cobranza = '$Dia_cobranza1' or l.cobranza = '$Dia_cobranza2') and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else if($dia_hoy == "Domingo"){
					$where = " and loan_status = 'open' and l.frecuencia = '1' and l.cobranza = '$Dia_cobranza1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else{
					$where = " and loan_status = 'open' and l.frecuencia = '1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}
				//$where = " and loan_status = 'open' and l.frecuencia = '1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.emi_amount, l.time_periods, l.fe_prox_pago,l.cobranza, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion,l.fecha_primer_cuota, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);		
		}else{
			if ($this->session->userdata('user_type') != 'admin'){
				if($dia_hoy == "Sabado"){
					$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.frecuencia = '1' and (l.cobranza = '$Dia_cobranza1'or l.cobranza = '$Dia_cobranza2') and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else if($dia_hoy == "Domingo"){
					$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.frecuencia = '1' and l.cobranza = '$Dia_cobranza1' and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else{
					$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.frecuencia = '1' and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}
				//$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.frecuencia = 1 and l.fecha_vencimiento > '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			}else
				if($dia_hoy == "Sabado"){
					$where = " and cst.asignado = '$u_id' and loan_status = 'open' and l.frecuencia = '1' and (l.cobranza = '$Dia_cobranza1' or l.cobranza = '$Dia_cobranza2') and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else if($dia_hoy == "Domingo"){
					$where = " and cst.asignado = '$u_id' and loan_status = 'open' and l.frecuencia = '1' and l.cobranza = '$Dia_cobranza1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}else{
					$where = " and cst.asignado = '$u_id' and loan_status = 'open' and l.frecuencia = '1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
				}
				//$where = " and cst.asignado = '$u_id' and loan_status = 'open' and l.frecuencia = '1' and l.fecha_vencimiento > '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.emi_amount, l.time_periods, l.fe_prox_pago,l.cobranza, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion,l.fecha_primer_cuota, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}


		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_pago_diario";

		$data['page_title'] = 'Cartera Pago Diario';

		$this->load->view("$theme/header", $data);
	}

	public function cartera_consolidado_print($u_id = null, $fe_dia)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) $id_filtro_user = $_POST['usuario_list'];
		else $id_filtro_user = 0;

		$data['idusuario'] = $u_id;
		$data['dia_val'] = $fe_dia;
		
		$dia_hoy = mlx_get_lang(date('l', time()));
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if($u_id==0){
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.fe_aprobacion, l.entry_date, l.tipo_cartera,l.fecha_primer_cuota, l.cobranza, l.dia_pago, l.cometario_cart_corr, l.emi_amount, l.time_periods,l.fecha_primer_cuota, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.tipo_cartera asc";
			$data['query'] = $this->Common_model->commonQuery($query);			
		}else{
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and cst.asignado = $u_id and loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.fe_aprobacion, l.entry_date, l.tipo_cartera, l.cobranza,l.fecha_primer_cuota, l.dia_pago, l.cometario_cart_corr, l.emi_amount, l.time_periods, l.fe_prox_pago,l.fecha_primer_cuota, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.tipo_cartera asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}


		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_consolidado_print";

		$data['page_title'] = 'Consolidado de Cartera';

		$this->load->view("$theme/header", $data);
	}

	public function cartera_vencida()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) { $id_filtro_user = 'and cst.asignado = '. $_POST['usuario_list']; $data['idusuario'] = $_POST['usuario_list']; }
		else {$id_filtro_user =  ''; $data['idusuario'] = 0;}

		$dia_hoy = mlx_get_lang(date('l', time()));
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		if (!empty($_POST['usuario_list']) && ($_POST['usuario_list'] > 0)) {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " $id_filtro_user and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount, l.time_periods, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id,l.fecha_primer_cuota, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		} else {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and l.fecha_vencimiento < '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.cometario_cart_corr, l.emi_amount, l.time_periods, l.fe_prox_pago, l.frecuencia, l.fecha_primer_cuota, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.loan_id asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_vencida";

		$data['page_title'] = 'Cartera Vencida';

		$this->load->view("$theme/header", $data);
	}


	public function lista_negra()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if ($this->session->userdata('user_type') != 'admin')
			$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'rechazado' ";
		else
			$where = " and loan_status = 'rechazado' ";

		$query = "select loans.*,cst.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loan_type='personal' $where 
				order by cst.customer_name asc";
		$data['query'] = $this->Common_model->commonQuery($query);

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/lista_negra";

		$data['page_title'] = 'Lista Negra';

		$this->load->view("$theme/header", $data);
	}

	public function cartera_gestion()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) { 
			$id_filtro_user = 'and cst.asignado = '. $_POST['usuario_list']; 
			$data['idusuario'] = $_POST['usuario_list']; 
		}else {
			$id_filtro_user =  ''; 
			$data['idusuario'] = 0;
		}

		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		if(!empty($_POST['fe_dia'])) {
			$data['dia_val'] = $diaB = $this->global_lib->get_timestamp_from_date($_POST['fe_dia']);
		} else {
			$data['dia_val'] = $diaB = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
		}

		if (!empty($_POST['usuario_list']) && ($_POST['usuario_list'] > 0)) {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and l.loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " $id_filtro_user and l.loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.fe_aprobacion, l.cobranza, l.entry_date, l.dia_pago, l.cometario_cart_corr, l.emi_amount,l.fecha_primer_cuota, l.time_periods, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.tipo_cartera asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		} else {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and l.loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";
			else
				$where = " and l.loan_status = 'open' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) ";

				$query = "select cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion, cst.customer_ID, cst.customer_name, cst.ciclo,  cst.direccion_neg, cst.customer_mobile, cst.act_economica, 
				l.fe_aprobacion, l.cobranza, l.entry_date, l.dia_pago, l.cometario_cart_corr, l.emi_amount, l.time_periods, l.fecha_primer_cuota, l.fe_prox_pago, l.frecuencia, l.principal_amount, l.total_amount_deposite, l.total_cuotas, l.loan_id, l.fecha_vencimiento, l.fecha_cancelacion, l.total_monto_pagar, l.casignada, l.loan_date
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID
				where l.loan_status ='open' $where
				order by l.tipo_cartera asc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}



		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/cartera/cartera_gestion";

		$data['page_title'] = 'Consolidado cartera';

		$this->load->view("$theme/header", $data);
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
	
	public function uri_check()
	{

		$str = uri_string();
		$strs = explode("/", $str);
		//		print_r($strs);
		$data['class'] = 'main';
		//echo $strs[1];
		if (isset($strs[1])) {
			$data['func'] = $strs[1];
			switch ($strs[1]) {
				case 'home':
					$data['class'] = 'home';
					break;
			}
		} else {
			$data['func'] = 'home';
			$data['class'] = 'home';
		}



		//$data1=$this->getSEOfields();
		//$data = array_merge($data,$data1);

		return $data;
	}


	public function user_name_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options = array('where' => array('user_name' => $val));
		$user_exsist = $this->Common_model->commonSelect('users', $options);
		//echo $user_exsist->num_rows();die;
		if ($user_exsist->num_rows() > 0) {
			$this->form_validation->set_message('user_name_check', ' %s already exsist');
			return FALSE;
		} else {
			return TRUE;
		}
	}

	public function user_email_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options = array('where' => array('user_email' => $val));
		$user_exsist = $this->Common_model->commonSelect('users', $options);
		//echo $user_exsist->num_rows();die;
		if ($user_exsist->num_rows() > 0) {
			$this->form_validation->set_message('user_email_check', ' %s already exsist');
			return FALSE;
		} else {
			return TRUE;
		}
	}

	public function isLogin()
	{
		$site_url = site_url();
		/*if(
		isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == TRUE 
		&& isset($_SESSION['site_url']) 
		&& $_SESSION['site_url'] == $site_url 
		)*/
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		if (
			isset($logged_in) && $logged_in == TRUE
			&& isset($sess_site_url) && $sess_site_url == $site_url
		) {
			return true;
		} else {
			$_SESSION['msg'] = '<p class="error_msg">Primero tienes que iniciar sesión para proceder.</p>';
			return false;
		}
	}

}
