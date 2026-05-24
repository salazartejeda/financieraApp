
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Customer extends MY_Controller
{


	public function index()
	{
		if (!$this->isLogin()) {

			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');

		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/

		$data['theme'] = $theme;

		$data['content'] = "$theme/home_page";

		$this->load->view("$theme/header", $data);
		//$data['sidebar'] = 'sidebar-left';		


	}
	//Codigo Nuevo, lista de cliente
	public function list_clientes($tipo = "")
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}


		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');

		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/

		/*if ($this->session->userdata('user_type') != 'admin')
			$where = " where clientes.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where = "";*/

		//Cod temporal Para llenar campo estado_cte en tabla Clientes
		/*$consulta = $this->Common_model->commonQuery("
		select clientes.*, count(loan.customer_ID) as total_loans , clientes.customer_ID as id_cte,
		loan.loan_id,loan.loan_type, loan.loan_date, loan.principal_amount, loan.emi_type,
		loan.interest_rate, loan.emi_amount ,loan.time_periods as total_emi,
		u.user_name as branch_name
		
		from clientes 
		left join users u on u.user_id = clientes.user_id
		
		left join loans loan on clientes.customer_ID=loan.customer_ID  
		
		group by clientes.customer_ID
		order by clientes.customer_name asc
		");
		if ($consulta->num_rows() > 0) {
			foreach ($consulta->result() as $row) {				
				$nDato = array(
					'estado_cte' => 'Activo'
				);

				$post_id = $this->Common_model->commonUpdate('clientes', $nDato, 'customer_ID', $row->id_cte);
			}
		}
		if ($tipo == "A")
			$where2 = "where clientes.estado_cte = 'Activo'";
		if ($tipo == "E")
			$where2 = "where clientes.estado_cte = 'Eliminado'";
		$where = ""	;*/
		$data['tipo_lis'] = $tipo;
		$where2 = "";

		$data['query'] = $this->Common_model->commonQuery("
				select clientes.*,
				count(distinct loan.loan_id) as total_loans,
				max(loan.loan_id) as loan_id,
				promotor.codigo as promotor_codigo,
				gestor.codigo as gestor_codigo,
				promotor.user_name as branch_name
				from clientes
				left join users promotor on promotor.user_id = clientes.user_id
				left join users gestor on gestor.user_id = clientes.asignado
				left join customers cstloan on cstloan.num_identificacion = clientes.num_identificacion
				left join loans loan on loan.customer_ID = cstloan.customer_ID
				$where2
				group by clientes.customer_ID
				order by clientes.customer_name asc
				");

		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/list_clientes";

		$data['page_title'] = 'Base Global';

		$this->load->view("$theme/header", $data);
	}
	

	public function manage_print()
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
			$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' ";
		else
			$where = " and loan_status = 'open' ";
		
		$query = "select loans.total_cuotas, loans.dia_pago, loans.time_periods, loans.emi_amount, loans.penalty, loans.fecha_vencimiento, loans.principal_amount, 
		loans.interest_rate, loans.id_entrega, loans.fe_aprobacion, loans.entry_date, loans.loan_date, loans.frecuencia, loans.total_monto_pagar, 
		loans.total_amount_deposite, loans.casignada, loans.loan_id, loans.emi_type,  cst.num_identificacion, cst.customer_ID, cst.ciclo, 
		cst.customer_name, cst.direccion_neg, cst.customer_address, cst.departamento, cst.municipio, cst.customer_mobile, cst.act_economica, cst.asignado, cst.user_id, cst.fe_nacimiento, cst.estado_civil, cst.genero,
		cli.customer_ID as no_cliente_base,
		promotor.codigo as promotor_codigo,
		gestor.codigo as gestor_codigo
		from loans inner join customers cst on cst.customer_ID=loans.customer_ID 
		left join clientes cli on cli.num_identificacion = cst.num_identificacion
		left join users promotor on promotor.user_id = cst.user_id
		left join users gestor on gestor.user_id = cst.asignado
		where loan_type='personal' $where
		order by cst.customer_name asc";
		
		$data['query'] = $this->Common_model->commonQuery($query);
		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/manage_print";

		$data['page_title'] = 'Imprimir Historial';

		$this->load->view("$theme/header", $data);

	}

	public function manage()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');	

		if ($this->session->userdata('user_type') != 'admin')
			$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' ";
		else
			$where = " and loan_status = 'open' ";
		
		$query = "select loans.total_cuotas, loans.dia_pago, loans.time_periods, loans.emi_amount, loans.penalty, loans.fecha_vencimiento, loans.principal_amount, 
		loans.interest_rate, loans.id_entrega, loans.fe_aprobacion, loans.entry_date, loans.loan_date, loans.frecuencia, loans.total_monto_pagar, 
		loans.total_amount_deposite, loans.casignada, loans.loan_id, loans.emi_type,  cst.num_identificacion, cst.customer_ID, cst.ciclo, 
		cst.customer_name, cst.direccion_neg, cst.customer_address, cst.departamento, cst.municipio, cst.customer_mobile, cst.act_economica, cst.asignado, cst.user_id, cst.fe_nacimiento, cst.estado_civil, cst.genero,
		cli.customer_ID as no_cliente_base,
		promotor.codigo as promotor_codigo,
		gestor.codigo as gestor_codigo
		from loans inner join customers cst on cst.customer_ID=loans.customer_ID 
		left join clientes cli on cli.num_identificacion = cst.num_identificacion
		left join users promotor on promotor.user_id = cst.user_id
		left join users gestor on gestor.user_id = cst.asignado
		where loan_type='personal' $where
		order by cst.customer_name asc";
		
		$data['query'] = $this->Common_model->commonQuery($query);
		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/manage";

		$data['page_title'] = 'Historial de Credito';

		$this->load->view("$theme/header", $data);
	}

	public function inactivo()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) $id_filtro_user = $_POST['usuario_list'];
		else $id_filtro_user = 0;

		if (!empty($_POST['filtro_ina'])) 
			$filtro_ina = $_POST['filtro_ina'];
		else
			$filtro_ina = "";

		$data['idusuario'] = $id_filtro_user;

		if (!empty($_POST['usuario_list']) && ($_POST['usuario_list'] > 0 ) && $filtro_ina == 'gestor') {
			if ($this->session->userdata('user_type') != 'admin')
			$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and l.fecha_cancelacion != '' ";
				//$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";
			else
				$where = " and cst.asignado = $id_filtro_user and l.fecha_cancelacion != '' ";
				//$where = " and cst.asignado = $id_filtro_user and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";

			$query = "select 
				l.total_monto_pagar, l.interest_rate, l.loan_date, l.fecha_vencimiento, l.loan_id, l.total_amount_deposite, l.casignada, l.time_periods, l.aplica, l.comentario, l.emi_amount, l.penalty, l.frecuencia, l.emi_type, l.principal_amount, 
				cst.num_identificacion, cst.ciclo, cst.user_id, cst.asignado, cst.customer_name, cst.customer_mobile, cst.direccion_neg, cst.act_economica, cst.customer_ID, cst.municipio, cst.zona, cst.barrio 
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
				where l.loan_type='personal' $where
				group by cst.num_identificacion
				order by cst.customer_ID desc";
				
			$data['query'] = $this->Common_model->commonQuery($query);
			//$data['fil_ina'] = "gestor";
		}else if (!empty($_POST['fecha_ven'])  && $filtro_ina == 'fecha') {

			$date_range = $_POST['fecha_ven'];
			$date_explode = explode('-', $date_range);
			$s_date = trim($date_explode[0]);
			$start_date = $this->global_lib->get_timestamp_from_date($s_date);
			$e_date = trim($date_explode[1]);
			$end_date = $this->global_lib->get_timestamp_from_date($e_date, 'end');


			if ($this->session->userdata('user_type') != 'admin')
			$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and l.fecha_cancelacion !='pendiente' and l.fecha_cancelacion between $start_date and $end_date";
				//$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) and l.fecha_cancelacion !='pendiente' and l.fecha_cancelacion between $start_date and $end_date";
			else
				$where = " and l.fecha_cancelacion !='pendiente' and l.fecha_cancelacion between $start_date and $end_date";
				//$where = " and l.fecha_cancelacion !='pendiente' and l.fecha_cancelacion between $start_date and $end_date and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite)";

			$query = "select 
				l.total_monto_pagar, l.interest_rate, l.loan_date, l.fecha_vencimiento, l.loan_id, l.total_amount_deposite, l.casignada, l.time_periods, l.aplica, l.comentario, l.emi_amount, l.penalty, l.frecuencia, l.emi_type, l.principal_amount, 
				cst.num_identificacion, cst.ciclo, cst.user_id, cst.asignado, cst.customer_name, cst.customer_mobile, cst.direccion_neg, cst.act_economica, cst.customer_ID, cst.municipio, cst.zona, cst.barrio 
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
				where l.loan_type='personal' $where
				group by cst.num_identificacion
				order by cst.customer_ID desc";
			$data['query'] = $this->Common_model->commonQuery($query);
			//$data['fil_ina'] = "fecha";
		}else if(!empty($_POST['estado_list']) && ($_POST['estado_list'] != 'C' ) && $filtro_ina == 'estado') {
			$estado = $_POST['estado_list'];
			if ($this->session->userdata('user_type') != 'admin')
				$where = "and cst.asignado = " . $this->session->userdata('user_id') . " and l.fecha_cancelacion != ''";
				//$where = "and cst.asignado = " . $this->session->userdata('user_id') . " and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";
			else
				$where = "and l.fecha_cancelacion != ''";
				//$where = "and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";

			$query = "select 
				l.total_monto_pagar, l.interest_rate, l.loan_date, l.fecha_vencimiento, l.loan_id, l.total_amount_deposite, l.casignada, l.time_periods, l.aplica, l.comentario, l.emi_amount, l.penalty, l.frecuencia, l.emi_type, l.principal_amount, 
				cst.num_identificacion, cst.ciclo, cst.user_id, cst.asignado, cst.customer_name, cst.customer_mobile, cst.direccion_neg, cst.act_economica, cst.customer_ID, cst.municipio, cst.zona, cst.barrio 
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
				where l.loan_type='personal' $where
				group by cst.num_identificacion
				order by cst.customer_ID desc";
			$data['query'] = $this->Common_model->commonQuery($query);
		
		
		}else {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";
			else
				$where = " and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";

			/*$query = "select 
				l.total_monto_pagar, l.interest_rate, l.loan_date, l.fecha_vencimiento, l.loan_id, l.total_amount_deposite, l.casignada, l.time_periods, l.aplica, l.comentario, l.emi_amount, l.penalty, l.frecuencia, l.emi_type, l.principal_amount, 
				cst.num_identificacion, cst.ciclo, cst.user_id, cst.asignado, cst.customer_name, cst.customer_mobile, cst.direccion_neg, cst.act_economica, cst.customer_ID, cst.municipio, cst.zona, cst.barrio 
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
				where l.loan_type='personal' $where
				group by cst.num_identificacion
				order by cst.customer_ID desc";*/
				$query = "select 
				l.total_monto_pagar, l.interest_rate, l.loan_date, l.fecha_vencimiento, l.loan_id, l.total_amount_deposite, l.casignada, l.time_periods, l.aplica, l.comentario, l.emi_amount, l.penalty, l.frecuencia, l.emi_type, l.principal_amount, 
				cst.num_identificacion, cst.ciclo, cst.user_id, cst.asignado, cst.customer_name, cst.customer_mobile, cst.direccion_neg, cst.act_economica, cst.customer_ID, cst.municipio, cst.zona, cst.barrio 
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
				where l.loan_type='personal' and l.fecha_cancelacion != ''
				group by cst.num_identificacion
				order by cst.customer_ID desc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/inactivo";

		$data['page_title'] = 'Clientes Inactivos';

		$this->load->view("$theme/header", $data);
	}

	public function activo()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		if (!empty($_POST['usuario_list'])) $id_filtro_user = $_POST['usuario_list'];
		else $id_filtro_user = 0;

		$data['idusuario'] = $id_filtro_user;

		$payment_stats_join = "
				left join clientes cli on cli.num_identificacion = cst.num_identificacion
				left join (
					select loan_id,
					count(case when deposit_amount > 0 then 1 end) as paid_count,
					max(case when deposit_amount > 0 then payment_id else null end) as last_paid_id,
					max(payment_id) as last_id
					from loan_payments
					group by loan_id
				) flat_stats on flat_stats.loan_id = loans.loan_id
				left join loan_payments flat_paid on flat_paid.payment_id = flat_stats.last_paid_id
				left join loan_payments flat_last on flat_last.payment_id = flat_stats.last_id
				left join (
					select loan_id,
					count(case when deposit_amount > 0 then 1 end) as paid_count,
					max(case when deposit_amount > 0 then rblp_id else null end) as last_paid_id,
					max(rblp_id) as last_id
					from reducing_balance_loan_payments
					group by loan_id
				) rb_stats on rb_stats.loan_id = loans.loan_id
				left join reducing_balance_loan_payments rb_paid on rb_paid.rblp_id = rb_stats.last_paid_id
				left join reducing_balance_loan_payments rb_last on rb_last.rblp_id = rb_stats.last_id";

		$active_select = "select loans.*, cst.*,
				cli.customer_ID as no_cliente_base,
				COALESCE(flat_stats.paid_count, 0) as flat_paid_count,
				flat_paid.due_date as flat_last_paid_due_date,
				flat_last.undeposite_penalty as flat_undeposite_penalty,
				COALESCE(rb_stats.paid_count, 0) as rb_paid_count,
				rb_paid.due_date as rb_last_paid_due_date,
				rb_last.undeposite_penalty as rb_undeposite_penalty,
				rb_last.end_month_outstanding as rb_end_month_outstanding
				from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID
				$payment_stats_join";

		if (!empty($_POST['usuario_list']) && ($_POST['usuario_list'] > 0)) {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) ";
			else
				$where = " and cst.num_identificacion = '$id_filtro_user' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) ";

			$query = "$active_select
				where loan_type='personal' $where
				group by cst.num_identificacion
				order by cst.customer_ID desc";
			$data['query'] = $this->Common_model->commonQuery($query);
		} else {
			if ($this->session->userdata('user_type') != 'admin')
				$where = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) ";
			else
				$where = " and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) ";

			$query = "$active_select
				where loan_type='personal' $where
				group by cst.num_identificacion
				order by cst.customer_ID desc";
			$data['query'] = $this->Common_model->commonQuery($query);
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where_user = " where clientes.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where_user = "";
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from clientes $where_user");

		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/activo";

		$data['page_title'] = 'Clientes Activos';

		$this->load->view("$theme/header", $data);
	}


	public function manage_defaulter()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');

		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/

		if ($this->session->userdata('user_type') != 'admin')
			$where = " where customers.asignado = " . $this->session->userdata('user_id') . " ";
		else
			$where = "";
		/*
		$data['query'] = $this->Common_model->commonQuery("
				
				select x.*,
				customers.*, count(loan.customer_ID) as total_loans , 
				loan.loan_id,loan.loan_type, loan.loan_date, loan.principal_amount,
				loan.interest_rate, loan.emi_amount ,loan.time_periods as total_emi,
				u.user_name as branch_name 
				from 
				(select * from loan_payments order by loan_payments.payment_id DESC )
				as x
				left join loans loan on loan.loan_id = x.loan_id
				left join customers on customers.customer_ID=loan.customer_ID
				left join users u on u.user_id = customers.user_id
				where x.deposit_amount > 0
				group by x.loan_id
				
				");	
		*/
		$data['query'] = $this->Common_model->commonQuery("
				
				select *,u.user_name as branch_name ,1 as total_loans,loan.loan_id,loan.time_periods as total_emi,
				loan.emi_amount
				from loans loan
				left join loan_payments on loan_payments.loan_id = loan.loan_id
				and loan_payments.deposit_amount > 0
				and loan_payments.payment_id in ((select max(loan_payments.payment_id) from loan_payments group by loan_payments.loan_id ))
				left join customers on customers.customer_ID=loan.customer_ID
				left join users u on u.user_id = customers.user_id
				");


		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/manage_defaulter";

		$data['page_title'] = 'Manage Defaulter';

		$this->load->view("$theme/header", $data);
	}


	public function add_new()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');


		if (isset($_POST['submit']) || isset($_POST['draft'])) {
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");


			$this->form_validation->set_rules('CustomerName', 'Customer Name', 'trim|required');
			$this->form_validation->set_rules('CustomerMobile', 'Customer Mobile', 'trim|required');
			$this->form_validation->set_rules('usuario_list', 'Gestor asignado', 'trim|required|callback_gestor_required_check');

			if ($this->form_validation->run() != FALSE) {
				extract($_POST, EXTR_OVERWRITE);


			/*	$result_existe = $this->Common_model->commonQuery("select cst.num_identificacion from loans as l inner join customers cst on cst.customer_ID=l.customer_ID 
				where cst.num_identificacion = '$num_identif'  and l.loan_status <> 'rechazado' 
				and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite) order by cst.customer_name asc");
				if ($result_existe->num_rows() > 0) {
					$_SESSION['msg'] = '
					<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
						<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
						
						Existe una solicitud o un prestamo para este cliente.
					</div>
					';
				} else {*/

					if (empty($user_id) || $user_id == 0) {
						$_SESSION['msg'] = '<p class="error_msg">Session Expired.</p>';
						$_SESSION['logged_in'] = false;
						$this->session->set_userdata('logged_in', false);
						redirect('/logins', 'location');
					}
	
					if (isset($_POST['submit']))
						$page_status = 'publish';
					else if (isset($_POST['draft']))
						$page_status = 'draft';
					else
						$page_status = 'draft';
	
					$entry_time = time();
	
					if (isset($CustomerAccountNo) && !empty($CustomerAccountNo)) {
						$acc_no_result = $this->Common_model->commonQuery("select * from customers where customer_acc_no = '$CustomerAccountNo'");
						//Si existe la cuenta es decir que es cte recurrente el q se guardando
						if ($acc_no_result->num_rows() > 0) {
							$result = $this->Common_model->commonQuery("select * from dyna_keys");
							if ($result->num_rows() > 0) {
								$acc_row = $result->row();
								//al momento de crear un nuevo cte se asigna su numero de cuenta ya generado en sistema
								$cus_acc = $account_no = $acc_row->customer_acc_no;
								$key_id = $acc_row->key_id;							
								$datai = array('customer_acc_no' => ($account_no + 1));
								//se actualiza tabla dyna_keys para el proximo registro
								$this->Common_model->commonUpdate('dyna_keys', $datai, 'key_id', $key_id);
							} else {
								$cus_acc = "0";
							}
						} else {
							//cod 15-07-2022
							$cus_acc = $CustomerAccountNo;							
							$datai = array('customer_acc_no' => ($cus_acc + 1));
							//se actualiza tabla dyna_keys para el proximo registro
							$this->Common_model->commonUpdate('dyna_keys', $datai, 'key_id', 1);						
						}
					} else {
						$result = $this->Common_model->commonQuery("select * from dyna_keys");
						if ($result->num_rows() > 0) {
							$acc_row = $result->row();
							$cus_acc = $account_no = $acc_row->customer_acc_no;
							$key_id = $acc_row->key_id;
							$datai = array('customer_acc_no' => ($account_no + 1));
							$this->Common_model->commonUpdate('dyna_keys', $datai, 'key_id', $key_id);
						} else {
							$cus_acc = "0";
						}
					}
	
					/*
					$date_explode = explode('/',$entry_date);
					$entry_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
					*/
					$entry_date = $this->global_lib->get_timestamp_from_date($entry_date);
	
					$f_emision = $this->global_lib->get_timestamp_from_date($fe_emi);
					$f_venci = $this->global_lib->get_timestamp_from_date($fe_venc);
					$f_naci = $this->global_lib->get_timestamp_from_date($fe_nac);
					//validar el numero de ciclo
					if ($ciclo > 0) {
						$rc = $ciclo + 1;
					} else {
						$rc = 1;
					}
					//Fin validar el numero de ciclo		
	
					$datai = array(
						'customer_name' => trim($CustomerName),
						'customer_mobile' => trim($CustomerMobile),
						'customer_address' => trim($CustomerAddress),
						'customer_acc_no' => $cus_acc,
						'gestor' => trim($gestor),
						'tcliente' => trim($tcliente_list),
						'entry_date' => $entry_date,
						'current_status' => $page_status,
						//'membership_fee' => $membership_fee,
						'membership_fee' => 0,
						//'user_id' => $user_id,
						'customer_photo_proof' => $customer_photo_proof,
						'customer_id_proof' => $customer_id_proof,
						'customer_id2_proof' => $customer_id2_proof,
						'guarantor1' => $this->DecryptClientId($guarantor_1),
						'guarantor2' => $this->DecryptClientId($guarantor_2),
						'guarantor3' => $this->DecryptClientId($guarantor_3),
						/////nuevo codigo
						//'apellidos' => trim($apellidos),
						'nacionalidad' => trim($nacionalidad),
						'genero' => $genero_list,
						'tipo_identificacion' => $identif_list,
						//'otro_tipo_identif'=> trim($otra_identif),
						'otro_tipo_identif' => $otra_identif,
						'num_identificacion' => trim($num_identif),
						'fecha_emision' => $f_emision,
						'fe_vencimiento' => $f_venci,
						'fe_nacimiento' => $f_naci,
						'edad' => trim($edad),
						'escolaridad' => $escol_list,
						'profesion' => trim($profesion),
						'oficio' => trim($oficio),
						'estado_civil' => $e_civil_list,
						'cel_claro' => trim($cel_claro),
						'departamento' => trim($depart),
						'municipio' => trim($municip),
						'barrio' => trim($barrio),
						'zona' => $zona_list,
						'vivienda' => $vivienda_list,
						'nom_dueno' => trim($nom_dueno),
						't_residir' => trim($t_residir),
						'nom_conyuge' => trim($nom_conyuge),
						'ape_conyuge' => trim($ape_conyuge),
						'oficio_con' => trim($oficio_cony),
						'salario' => $salario_cony,
						'num_miembro_fami' => trim($num_m_familia),
						'num_dependen' => trim($num_depe_solici),
						'tipo_negocio' => $tipo_neg,
						'act_economica' => trim($act_econo_prim),
						'act_secun_econo' => trim($act_econo_sec),
						'experiencia' => trim($experiencia),
						'origen_fondos' => trim($ori_fondo_neg),
						'tiempo_ope' => trim($t_operar),
						'otros_ingresos' => $otros_ingresos_list,
						'otros_ingreso_recib' => trim($otrs_ingre),
						'monto_oingresos' => trim($monto_oingresos),
						'ingreso_x_dia' => $venta_dia_list,
						'direccion_neg' => $dir_negocio,
						'cel_tigo' => $cel_tigo,
						'cel_claro' => $cel_claro,
						'i_buenos' => $i_buenos,
						'i_regular' => $i_regular,
						'i_bajos' => $i_bajos,
						'd_bueno' => $d_bueno,
						'i_promedio' => $i_promedio,
						'ciclo' => $rc,
						'asignado' => $usuario_list,
						'fiador' => $this->DecryptClientId($fiador),
						'estado_cte' => 'pendiente' //cte en estado pendiente, en espera de aprobacion de prestamo	
	
						////Fin Nuevo Codigo
					);
	
					$customer_id = $this->Common_model->commonInsert('customers', $datai);
									
	
					///////// Validar si cliente existe
					/*$result_cliente = $this->Common_model->commonQuery("select * from clientes where num_identificacion = '$num_identif'");
					if ($result_cliente->num_rows() > 0) {
						$acc_row = $result_cliente->row();
						$id = $acc_row->customer_ID;
						$this->Common_model->commonUpdate('clientes', $datai, 'customer_ID', $id);
						
					} else {
						$this->Common_model->commonInsert('clientes', $datai);
					}*/
					//////// Fin Validar si cliente existe
	
	
	
					/*if (!empty($membership_fee) && $membership_fee > 0) {
						$datai = array(
							'loan_id' => $customer_id,
							'payment_in' => $membership_fee,
							'payment_out' => 0,
							'payment_log' => 'Membership Fee Received from Account No. ' . $cus_acc,
							'payment_date' => $entry_time,
							'trans_type' => 'new_membership',
							'transaction' => 'membership_fee',
							'user_id' => $user_id
						);
						$this->Common_model->commonInsert('capital_account', $datai);
					}*/
	
					$_SESSION['msg'] = '
								<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									
									Datos del cliente Guardado. Complete datos del prestamo.
								</div>
								';
					//redirect('/customer/manage','location');
					redirect('ploan/add_new/' . $this->EncryptClientId($customer_id), 'location');
						
			//	}	

				
			} else
			{
				$_SESSION['msg'] = '
								<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									
									No se guardaron los datos correctamente, verifique por favor.
								</div>
								';
				redirect('/main', 'location');
			}
				
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where = " where guarantors.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where = "";

		$data['guarantors_list'] = $this->Common_model->commonQuery("select * from guarantors $where");
		$data['fiadores_list'] = $this->Common_model->commonQuery("select * from fiadores");

		if ($this->session->userdata('user_type') != 'admin')
			$where1 = " where users.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where1 = "";

		//$data['customers_list'] = $this->Common_model->commonQuery("select * from customers $where");
		$data['customers_list'] = $this->Common_model->commonQuery("select * from clientes");

		///Lista de usurios
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where1");

		$result = $this->Common_model->commonQuery("select * from dyna_keys");
		if ($result->num_rows() > 0) {
			$acc_row = $result->row();
			$data['account_no'] = $acc_row->customer_acc_no;
		}
		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/add_new";

		$data['page_title'] = 'Agregar Cliente';

		$this->load->view("$theme/header", $data);
	}

	public function edit($c_id = NULL)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');


		if (isset($_POST['submit']) || isset($_POST['draft'])) {
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");


			$this->form_validation->set_rules('CustomerName', 'Customer Name', 'trim|required');
			$this->form_validation->set_rules('CustomerMobile', 'Customer Mobile', 'trim|required');

			//$this->form_validation->set_rules('post_meta[menu_pos]', 'Menu Position', 'trim|required');

			if ($this->form_validation->run() != FALSE) {
				extract($_POST, EXTR_OVERWRITE);

				if (isset($_POST['submit']))
					$page_status = 'publish';
				else if (isset($_POST['draft']))
					$page_status = 'draft';
				else
					$page_status = 'draft';

				$cId = $this->DecryptClientId($customer_id);

				/*
				$date_explode = explode('/',$entry_date);
				$entry_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$entry_date = $this->global_lib->get_timestamp_from_date($entry_date);

				$f_emision = $this->global_lib->get_timestamp_from_date($fe_emi);
				$f_venci = $this->global_lib->get_timestamp_from_date($fe_venc);
				$f_naci = $this->global_lib->get_timestamp_from_date($fe_nac);

				$datai = array(
					'customer_name' => trim($CustomerName),
					'customer_mobile' => trim($CustomerMobile),
					'customer_address' => trim($CustomerAddress),
					//'current_status' => $page_status,
					'gestor' => trim($gestor),
					//'tcliente_list' => trim($tcliente_list),
					//'membership_fee' => $membership_fee,
					'membership_fee' => 0,
					'customer_photo_proof' => $customer_photo_proof,
					'customer_id_proof' => $customer_id_proof,
					'customer_id2_proof' => $customer_id2_proof,
					'entry_date' => $entry_date,
					'guarantor1' => $this->DecryptClientId($guarantor_1),
					'guarantor2' => $this->DecryptClientId($guarantor_2),
					'guarantor3' => $this->DecryptClientId($guarantor_3),

					/////nuevo codigo
					//'apellidos' => trim($apellidos),
					'nacionalidad' => trim($nacionalidad),
					'genero' => $genero_list,
					'tipo_identificacion' => $identif_list,
					//'otro_tipo_identif'=> trim($otra_identif),
					'otro_tipo_identif' => $otra_identif,
					'num_identificacion' => trim($num_identif),
					'fecha_emision' => $f_emision,
					'fe_vencimiento' => $f_venci,
					'fe_nacimiento' => $f_naci,
					'edad' => trim($edad),
					'escolaridad' => $escol_list,
					'profesion' => trim($profesion),
					'oficio' => trim($oficio),
					'estado_civil' => $e_civil_list,
					'cel_claro' => trim($cel_claro),
					'departamento' => trim($depart),
					'municipio' => trim($municip),
					'barrio' => trim($barrio),
					'zona' => $zona_list,
					'vivienda' => $vivienda_list,
					'nom_dueno' => trim($nom_dueno),
					't_residir' => trim($t_residir),
					'nom_conyuge' => trim($nom_conyuge),
					'ape_conyuge' => trim($ape_conyuge),
					'oficio_con' => trim($oficio_cony),
					'salario' => $salario_co,
					'num_miembro_fami' => trim($num_m_familia),
					'num_dependen' => trim($num_depe_solici),
					'tipo_negocio' => $tipo_neg,
					'act_economica' => trim($act_econo_prim),
					'act_secun_econo' => trim($act_econo_sec),
					'experiencia' => trim($experiencia),
					'origen_fondos' => trim($ori_fondo_neg),
					'tiempo_ope' => trim($t_operar),
					'otros_ingresos' => $otros_ingresos_list,
					'otros_ingreso_recib' => trim($otrs_ingre),
					'monto_oingresos' => trim($monto_oingresos),
					'ingreso_x_dia' => $venta_dia_list,
					'direccion_neg' => $dir_negocio,
					'cel_tigo' => $cel_tigo,

					'i_buenos' => $i_buenos,
					'i_regular' => $i_regular,
					'i_bajos' => $i_bajos,
					'd_bueno' => $d_bueno,
					'i_promedio' => $i_promedio,
					'asignado' => $usuario_list,
					'fiador' => $this->DecryptClientId($fiador),
					////Fin Nuevo Codigo
				);

				///////// Validar si cliente existe en tabla customers
	/*			$rc = $this->Common_model->commonQuery("select * from customers where customer_acc_no = '$noCuenta'");
				if ($rc->num_rows() > 0) {
					$acc1_row = $rc->row();
					$id = $acc1_row->customer_ID;
					$post_id = $this->Common_model->commonUpdate('customers', $datai, 'customer_ID', $id);
				} else {
				}
				//////// Fin Validar si cliente existe
				$this->Common_model->commonUpdate('clientes', $datai, 'customer_ID', $cId);*/

				///////// Validar si cliente existe en tabla customers
				$primer_num_id = $num_identif_prin;
				$rc = $this->Common_model->commonQuery("select * from clientes where num_identificacion = '$primer_num_id'");
				if ($rc->num_rows() > 0) {
					$acc1_row = $rc->row();
					$id = $acc1_row->customer_ID;
					$post_id = $this->Common_model->commonUpdate('clientes', $datai, 'customer_ID', $id);
				} else {
				}
				//////// Fin Validar si cliente existe
				$this->Common_model->commonUpdate('customers', $datai, 'num_identificacion', $num_identif_prin);

				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Datos del cliente han sido actualizados.
						  </div>
							';
				redirect('/customer/list_clientes', 'location');
			} else
				redirect('/main', 'location');
		}

		$data['customer_id'] = $c_id;
		$decId = $this->DecryptClientId($c_id);
		$cur_row = $data['query'] = $this->Common_model->commonQuery("
				select * from clientes where customer_ID = $decId");
		if ($cur_row->num_rows() > 0) {
			$c_row = $cur_row->row();
			if (
				$c_row->user_id != $this->session->userdata('user_id') &&
				$this->session->userdata('user_type') != 'admin'
			) {
				redirect('/customer/manage', 'location');
			}
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where = " where guarantors.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where = "";
		$data['guarantors_list'] = $this->Common_model->commonQuery("
				select * from guarantors ");
		$data['fiadores_list'] = $this->Common_model->commonQuery("
				select * from fiadores");
		///Lista de usurios
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where");		

		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/edit";

		$data['page_title'] = 'Editar Cliente';

		$this->load->view("$theme/header", $data);
	}
	//// Edit Customers
	public function edit_cliente($c_id = NULL)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');


		if (isset($_POST['submit']) || isset($_POST['draft'])) {
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");


			$this->form_validation->set_rules('CustomerName', 'Customer Name', 'trim|required');
			$this->form_validation->set_rules('CustomerMobile', 'Customer Mobile', 'trim|required');

			//$this->form_validation->set_rules('post_meta[menu_pos]', 'Menu Position', 'trim|required');

			if ($this->form_validation->run() != FALSE) {
				extract($_POST, EXTR_OVERWRITE);

				if (isset($_POST['submit']))
					$page_status = 'publish';
				else if (isset($_POST['draft']))
					$page_status = 'draft';
				else
					$page_status = 'draft';

				$cId = $this->DecryptClientId($customer_id);

				/*
				$date_explode = explode('/',$entry_date);
				$entry_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$entry_date = $this->global_lib->get_timestamp_from_date($entry_date);

				$f_emision = $this->global_lib->get_timestamp_from_date($fe_emi);
				$f_venci = $this->global_lib->get_timestamp_from_date($fe_venc);
				$f_naci = $this->global_lib->get_timestamp_from_date($fe_nac);

				$datai = array(
					'customer_name' => trim($CustomerName),
					'customer_mobile' => trim($CustomerMobile),
					'customer_address' => trim($CustomerAddress),
					//'current_status' => $page_status,
					//'gestor' => trim($gestor),
					//'tcliente_list' => trim($tcliente_list),
					//'membership_fee' => $membership_fee,
					'membership_fee' => 0,
					'customer_photo_proof' => $customer_photo_proof,
					'customer_id_proof' => $customer_id_proof,
					'customer_id2_proof' => $customer_id2_proof,
					'entry_date' => $entry_date,
					'guarantor1' => $this->DecryptClientId($guarantor_1),
					'guarantor2' => $this->DecryptClientId($guarantor_2),
					'guarantor3' => $this->DecryptClientId($guarantor_3),

					/////nuevo codigo
					//'apellidos' => trim($apellidos),
					'nacionalidad' => trim($nacionalidad),
					'genero' => $genero_list,
					'tipo_identificacion' => $identif_list,
					//'otro_tipo_identif'=> trim($otra_identif),
					'otro_tipo_identif' => $otra_identif,
					'num_identificacion' => trim($num_identif),
					'fecha_emision' => $f_emision,
					'fe_vencimiento' => $f_venci,
					'fe_nacimiento' => $f_naci,
					'edad' => trim($edad),
					'escolaridad' => $escol_list,
					'profesion' => trim($profesion),
					'oficio' => trim($oficio),
					'estado_civil' => $e_civil_list,
					'cel_claro' => trim($cel_claro),
					'departamento' => trim($depart),
					'municipio' => trim($municip),
					'barrio' => trim($barrio),
					'zona' => $zona_list,
					'vivienda' => $vivienda_list,
					'nom_dueno' => trim($nom_dueno),
					't_residir' => trim($t_residir),
					'nom_conyuge' => trim($nom_conyuge),
					'ape_conyuge' => trim($ape_conyuge),
					'oficio_con' => trim($oficio_cony),
					'salario' => $salario_co,
					'num_miembro_fami' => trim($num_m_familia),
					'num_dependen' => trim($num_depe_solici),
					'tipo_negocio' => $tipo_neg,
					'act_economica' => trim($act_econo_prim),
					'act_secun_econo' => trim($act_econo_sec),
					'experiencia' => trim($experiencia),
					'origen_fondos' => trim($ori_fondo_neg),
					'tiempo_ope' => trim($t_operar),
					'otros_ingresos' => $otros_ingresos_list,
					'otros_ingreso_recib' => trim($otrs_ingre),
					'monto_oingresos' => trim($monto_oingresos),
					'ingreso_x_dia' => $venta_dia_list,
					'direccion_neg' => $dir_negocio,
					'cel_tigo' => $cel_tigo,

					'i_buenos' => $i_buenos,
					'i_regular' => $i_regular,
					'i_bajos' => $i_bajos,
					'd_bueno' => $d_bueno,
					'i_promedio' => $i_promedio,
					'asignado' => $usuario_list,

					////Fin Nuevo Codigo
				);

				///////// Validar si cliente existe en tabla customers
				$rc = $this->Common_model->commonQuery("select * from clientes where num_identificacion = '$num_identif'");
				if ($rc->num_rows() > 0) {
					$acc1_row = $rc->row();
					$id = $acc1_row->customer_ID;
					$post_id = $this->Common_model->commonUpdate('clientes', $datai, 'customer_ID', $id);
				} else {
				}
				//////// Fin Validar si cliente existe
				$this->Common_model->commonUpdate('customers', $datai, 'customer_ID', $cId);

				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Customer Updated Successfully.
						  </div>
							';
				redirect('/customer/manage', 'location');
			} else
				redirect('/main', 'location');
		}

		$data['customer_id'] = $c_id;
		$decId = $this->DecryptClientId($c_id);
		$cur_row = $data['query'] = $this->Common_model->commonQuery("
				select * from customers where customer_ID = $decId");
		if ($cur_row->num_rows() > 0) {
			$c_row = $cur_row->row();
			if (
				$c_row->user_id != $this->session->userdata('user_id') &&
				$this->session->userdata('user_type') != 'admin'
			) {
				redirect('/customer/manage', 'location');
			}
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where = " where guarantors.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where = "";
		$data['guarantors_list'] = $this->Common_model->commonQuery("
				select * from guarantors ");
		///Lista de usurios
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where");

		$data['theme'] = $theme;

		$data['content'] = "$theme/customer/edit_cliente";

		$data['page_title'] = 'Editar Clientes';

		$this->load->view("$theme/header", $data);
	}
	//// Fin Edit Customer

	public function view($c_id = NULL)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$data['theme'] = $theme;
		$decId = $this->DecryptClientId($c_id);

		$data['customer_detail'] = $this->Common_model->commonQuery("
					select * from clientes
					where customer_ID = $decId");

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select loans.*,
						base.customer_ID as cliente_ID,
						base.customer_acc_no as cliente_acc_no,
						cst.customer_ID as customer_record_ID,
						cst.customer_name,
						cst.num_identificacion,
						cst.customer_acc_no,
						cst.ciclo,
						cst.asignado,
						cst.user_id
					from clientes base
					inner join customers cst on cst.num_identificacion = base.num_identificacion
					inner join loans on loans.customer_ID = cst.customer_ID
					where base.customer_ID = $decId
					order by loans.loan_id desc");

		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.*,
						loans.ciclo,
						loans.loan_id,
						cst.customer_acc_no,
						users.codigo as gestor_codigo
					from clientes base
					inner join customers cst on cst.num_identificacion = base.num_identificacion
					inner join loans on loans.customer_ID = cst.customer_ID
					inner join loan_payments on loan_payments.loan_id = loans.loan_id
					left join users on users.user_id = loan_payments.user_id
					where base.customer_ID = $decId
					and (loan_payments.nota_credi <> 'Y' or loan_payments.nota_credi is null)
					order by loan_payments.payment_id desc");

		$data['content'] = "$theme/customer/view";
		$data['page_title'] = 'Perfil del Cliente';

		$this->load->view("$theme/header", $data);
	}

	public function print_report($c_id = NULL)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');

		$data['theme'] = $theme;
		$decId = $this->DecryptClientId($c_id);

		$data['customer_detail'] = $this->Common_model->commonQuery("
					select * from customers 
					where customer_ID = $decId");

		$data['p_loan_list'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID  
					where loan_type='personal' and cst.customer_ID = $decId");
		$data['total_loan'] = $data['p_loan_list']->num_rows();
		$this->load->view("$theme/customer/report_by_customer", $data);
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

	public function delete($rowid)
	{
		$this->require_session_permission('acc_cte', '/customer/manage');


		$CI = &get_instance();
		$this->load->library('Global_lib');
		if (!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');

		$tbl = 'customers';
		$pid = 'customer_ID';
		$url = '/customer/manage/';
		$fld = 'Customer';

		$qry = "select * from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				and customers.customer_ID = $rowid";
		$loan_detail = $this->Common_model->commonQuery($qry);
		if ($loan_detail->num_rows() > 0) {
			$loan_row = $loan_detail->row();
			$loan_id = $loan_row->loan_id;
			if ($loan_row->loan_type == 'vehicle') {
				$this->Common_model->commonDelete('vehicle_info', $loan_id, 'loan_id');
			}
			$this->Common_model->commonDelete('capital_account', $loan_id, 'loan_id');
			$this->Common_model->commonDelete('loans', $loan_id, 'loan_id');
			$this->Common_model->commonDelete('loan_payments', $loan_id, 'loan_id');
			$this->Common_model->commonDelete('bank_book', $loan_id, 'loan_id');
		}


		$options = array('where' => array('customer_ID' => $rowid));
		$data_result = $this->Common_model->commonSelect('customers', $options);
		if ($data_result->num_rows() > 0) {
			foreach ($data_result->result() as $row) {
				$photo_name = $row->customer_photo_proof;
				if (isset($photo_name) && !empty($photo_name)) {
					if (file_exists('uploads/customer/' . $photo_name))
						unlink('uploads/customer/' . $photo_name);
				}
				$id_name = $row->customer_id_proof;
				if (isset($id_name) && !empty($id_name)) {
					if (file_exists('uploads/customer/' . $id_name))
						unlink('uploads/customer/' . $id_name);
				}
			}
		}


		$rows = $this->Common_model->commonDelete($tbl, $rowid, $pid);
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								' . $rows . ' ' . $fld . ' Deleted Successfully.
							</div>
							';
		redirect($url, 'location', '301');
	}

	//Eliminar Clintes

	public function delete_cliente($rowid)
	{
		$this->require_session_permission('acc_cte', '/customer/list_clientes');


		$CI = &get_instance();
		$this->load->library('Global_lib');
		if (!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');

		$tbl = 'clientes';
		$pid = 'customer_ID';
		$url = '/customer/list_clientes/';
		$fld = 'Cliente';

		/*$qry = "select * from clientes 
				inner join loans loan on clientes.customer_ID=loan.customer_ID  
				and clientes.customer_ID = $rowid";
		$loan_detail = $this->Common_model->commonQuery($qry);
		if ($loan_detail->num_rows() > 0) {
			$loan_row = $loan_detail->row();
			$loan_id = $loan_row->loan_id;
			if ($loan_row->loan_type == 'vehicle') {
				$this->Common_model->commonDelete('vehicle_info', $loan_id, 'loan_id');
			}
			$this->Common_model->commonDelete('capital_account', $loan_id, 'loan_id');
			$this->Common_model->commonDelete('loans', $loan_id, 'loan_id');
			$this->Common_model->commonDelete('loan_payments', $loan_id, 'loan_id');
			$this->Common_model->commonDelete('bank_book', $loan_id, 'loan_id');
		}*/


		$options = array('where' => array('customer_ID' => $rowid));
		$data_result = $this->Common_model->commonSelect('clientes', $options);
		if ($data_result->num_rows() > 0) {
			foreach ($data_result->result() as $row) {
				$photo_name = $row->customer_photo_proof;
				if (isset($photo_name) && !empty($photo_name)) {
					if (file_exists('uploads/customer/' . $photo_name))
						unlink('uploads/customer/' . $photo_name);
				}
				$id_name = $row->customer_id_proof;
				if (isset($id_name) && !empty($id_name)) {
					if (file_exists('uploads/customer/' . $id_name))
						unlink('uploads/customer/' . $id_name);
				}
			}
		}


		$rows = $this->Common_model->commonDelete($tbl, $rowid, $pid);
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								' . $rows . ' ' . $fld . ' Deleted Successfully.
							</div>
							';
		redirect($url, 'location', '301');
	}

	//Eliminar CLientes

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

	public function gestor_required_check($val)
	{
		if ((int) $val > 0) {
			return TRUE;
		}

		$this->form_validation->set_message('gestor_required_check', 'Debe seleccionar un gestor antes de guardar la solicitud.');
		return FALSE;
	}



	public function isLogin()
	{
		$site_url = site_url();
		/*if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == TRUE 
		&& isset($_SESSION['site_url']) && $_SESSION['site_url'] == $site_url 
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

	public function cambiarUserPromo($cst = NULL, $usr = NULL)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if (isset($_POST['submit'])) {
			extract($_POST);
			$u_id = $this->DecryptClientId($usr_list);
			$c_id = $this->DecryptClientId($cst_id);
			if($u_id == 0){
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									No selecciono usuario, vuelve intentarlo
								</div>
								';
				redirect('/ploan/desembolsado', 'location');

			}else{
				$datai = array(
					'gestor' => $u_id
				);
				$this->Common_model->commonUpdate('customers', $datai, 'customer_ID', $c_id);

				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
										<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
										Usuario Promotor Actualizado
									</div>
									';
				redirect('/ploan/desembolsado', 'location');
			}
		}

	}
	public function cambiarGestor($cst = NULL, $usr = NULL)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if (isset($_POST['submit'])) {
			extract($_POST);
			$u_id = $this->DecryptClientId($usr_list);
			$c_id = $this->DecryptClientId($cst_id);
			if($u_id == 0){
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									No selecciono usuario, vuelve intentarlo
								</div>
								';
				redirect('/ploan/desembolsado', 'location');

			}else{
				$datai = array(
					'asignado' => $u_id
				);
				$this->Common_model->commonUpdate('customers', $datai, 'customer_ID', $c_id);

				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
										<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
										Usuario Gestor Actualizado
									</div>
									';
				redirect('/ploan/desembolsado', 'location');
			}
		}

	}
	public function moverRegistro(){
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if (isset($_POST['submit'])) {
			extract($_POST);
			if($sucu_list == "su" || ($sucu_list != "sauce" && $sucu_list != "chinandega")){
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									No selecciono Sucursal, vuelve intentarlo.
								</div>
								';
				redirect('/customer/list_clientes/A', 'location');
			}else{
				
				if($sucu_list == "sauce")
				{
					$db2 = $this->load->database('sauce',TRUE);
				}
				if($sucu_list == "chinandega"){
					$db2 = $this->load->database('chinandega',TRUE);
				}
				if($sucu_list == "leon"){
					$db2 = $this->load->database('leon',TRUE);
				}
				
				//$this->another_DB = $CI->load->database('another_DB',TRUE);
				$qry = 'SELECT customer_ID, customer_acc_no, customer_name, customer_mobile, customer_address, entry_date, current_status, membership_fee, customer_photo_proof, customer_id_proof, customer_id2_proof, guarantor1, guarantor2, guarantor3,gestor, tcliente, apellidos, nacionalidad, genero, tipo_identificacion, otro_tipo_identif, num_identificacion, edad, escolaridad, profesion, oficio, estado_civil, cel_claro, departamento, municipio, barrio, zona, vivienda, nom_dueno, t_residir, nom_conyuge, ape_conyuge, oficio_con, salario, num_miembro_fami, num_dependen, tipo_negocio, act_economica, act_secun_econo, experiencia, origen_fondos, tiempo_ope, otros_ingresos, otros_ingreso_recib, ingreso_x_dia, direccion_neg, cel_tigo, monto_oingresos, fe_nacimiento, fecha_emision, fe_vencimiento, i_buenos, i_regular, i_bajos, d_bueno, i_promedio, ciclo, asignado, estado_cte, antes_asig FROM customers WHERE num_identificacion = '.'"'.$num_id.'"';
				$customers = $this->Common_model->commonQuery($qry);
				if ($customers->num_rows() > 0) {
					foreach ($customers->result() as $row_customer) {
						//creando nuevo array ya que se ocupa el customer_ID para otras consultas
						$datos1 = array(
							'customer_name' => $row_customer->customer_name,
							'customer_mobile' => $row_customer->customer_mobile,
							'customer_address' => $row_customer->customer_address,
							'customer_acc_no' => $row_customer->customer_acc_no,
							//'gestor' => $row_customer->gestor,
							'gestor' => 1,
							'tcliente' => $row_customer->tcliente,
							'entry_date' => $row_customer->entry_date,
							'current_status' => $row_customer->current_status,							
							'membership_fee' => 0,
							//'user_id' => $row_customer->user_id,
							'customer_photo_proof' => $row_customer->customer_photo_proof,
							'customer_id_proof' => $row_customer->customer_id_proof,
							'customer_id2_proof' => $row_customer->customer_id2_proof,
							'guarantor1' => $row_customer->guarantor1,
							'guarantor2' => $row_customer->guarantor2,
							'guarantor3' => $row_customer->guarantor3,							
							'nacionalidad' => $row_customer->nacionalidad,
							'genero' => $row_customer->genero,
							'tipo_identificacion' => $row_customer->tipo_identificacion,							
							'otro_tipo_identif' => $row_customer->otro_tipo_identif,
							'num_identificacion' =>$row_customer->num_identificacion,
							'fecha_emision' => $row_customer->fecha_emision,
							'fe_vencimiento' => $row_customer->fe_vencimiento,
							'fe_nacimiento' => $row_customer->fe_nacimiento,
							'edad' => $row_customer->edad,
							'escolaridad' => $row_customer->escolaridad,
							'profesion' => $row_customer->profesion,
							'oficio' => $row_customer->oficio,
							'estado_civil' => $row_customer->estado_civil,
							'cel_claro' => $row_customer->cel_claro,
							'departamento' => $row_customer->departamento,
							'municipio' => $row_customer->municipio,
							'barrio' => $row_customer->barrio,
							'zona' => $row_customer->zona,
							'vivienda' => $row_customer->vivienda,
							'nom_dueno' => $row_customer->nom_dueno,
							't_residir' => $row_customer->t_residir,
							'nom_conyuge' => $row_customer->nom_conyuge,
							'ape_conyuge' => $row_customer->ape_conyuge,
							'oficio_con' => $row_customer->oficio_con,
							'salario' => $row_customer->salario,
							'num_miembro_fami' => $row_customer->num_miembro_fami,
							'num_dependen' => $row_customer->num_dependen,
							'tipo_negocio' => $row_customer->tipo_negocio,
							'act_economica' => $row_customer->act_economica,
							'act_secun_econo' => $row_customer->act_secun_econo,
							'experiencia' => $row_customer->experiencia,
							'origen_fondos' => $row_customer->origen_fondos,
							'tiempo_ope' => $row_customer->tiempo_ope,
							'otros_ingresos' => $row_customer->otros_ingresos,
							'otros_ingreso_recib' => $row_customer->otros_ingreso_recib,
							'monto_oingresos' => $row_customer->monto_oingresos,
							'ingreso_x_dia' => $row_customer->ingreso_x_dia,
							'direccion_neg' => $row_customer->direccion_neg,
							'cel_tigo' => $row_customer->cel_tigo,
							'cel_claro' => $row_customer->cel_claro,
							'i_buenos' => $row_customer->i_buenos,
							'i_regular' => $row_customer->i_regular,
							'i_bajos' => $row_customer->i_bajos,
							'd_bueno' => $row_customer->d_bueno,
							'i_promedio' => $row_customer->i_promedio,
							'ciclo' => $row_customer->ciclo,
							//'asignado' => $row_customer->asignado,
							'asignado' => 1,
							'estado_cte' => $row_customer->estado_cte,
							'antes_asig' => 1
							//'antes_asig' => $row_customer->antes_asig
		
							////Fin Nuevo Codigo
						);
						//Cod nevo jun2022
						//$customer_id = $this->Common_model->commonInsert('customers', $datai);				
						//$nuevo_id_customer = $DB2->insert('customers', $row_customer);
						$db2->insert('customers', $datos1);
						$nuevo_id_customer = $db2->insert_id(); //El customer_ID cambia en la nueva BD
						//echo $nuevo_id_customer;
						$query2 = 'SELECT  customer_id, nombre_fiador, cedula_fiador, numero, bien_articulo, anio, marca, modelo, serie, color, dir_negocio, dir_domicilio, valor, observacion, propietario, cel_fiador, ocup_fiador,dir_fiador FROM garantias WHERE customer_id = '.$row_customer->customer_ID.'';
						$garantias = $this->Common_model->commonQuery($query2);
						if($garantias->num_rows() >0){
							foreach ($garantias->result() as $row_garantia) {
								$datos2 = array(
									'customer_id' => $nuevo_id_customer,
									'nombre_fiador' => $row_garantia->nombre_fiador,
									'cedula_fiador' => $row_garantia->cedula_fiador,
									'numero' => $row_garantia->numero,									
									'cel_fiador' => $row_garantia->cel_fiador,
									'dir_fiador' => $row_garantia->dir_fiador,
									'ocup_fiador' => $row_garantia->ocup_fiador,
									'bien_articulo' => $row_garantia->bien_articulo,
									'anio' => $row_garantia->anio,
									'marca' => $row_garantia->marca,
									'modelo' => $row_garantia->modelo,
									'serie' => $row_garantia->serie,
									'color' => $row_garantia->color,
									'dir_negocio' => $row_garantia->dir_negocio,
									'dir_domicilio' => $row_garantia->dir_domicilio,
									'valor' => $row_garantia->valor,
									'observacion' => $row_garantia->observacion,
									'propietario' => $row_garantia->propietario,
								);
								$db2->insert('garantias', $datos2);
							}
						}						
						$query3 = 'SELECT loan_id, loan_type, customer_ID, loan_date, principal_amount, file_charge, penalty, time_periods, interest_rate, interest_per_month, interest_per_year, emi_amount, emi_type, net_amount, total_amount_deposite, total_penalty_deposite, total_penalty_undeposite, comp_cheque_no, comp_bank_name, party_bank_name, user_id, entry_date, loan_mode, loan_status, frecuencia, tipo_garantia, asms, accredit, observaciones, casignada, ciclo, mvalor, porcentaje_principal, porcentaje_interes, total_monto_pagar, fecha_primer_cuota, fecha_vencimiento, comentario, cometario_cart_corr, comentario_cart_ven, aplica, porcentaje_seguro, porcentaje_mv, total_intereses, fecha_cancelacion, total_cuotas, dia_pago, id_entrega, fe_aprobacion, fe_prox_pago, tipo_cartera FROM loans where customer_ID = '.$row_customer->customer_ID.'';
						$Loans = $this->Common_model->commonQuery($query3);
						if($Loans->num_rows() >0){
							foreach ($Loans->result() as $row_loan) {
								$datos3 = array(
									'loan_type' => $row_loan->loan_type,
									'customer_ID' => $nuevo_id_customer,
									'loan_date' => $row_loan->loan_date,
									'principal_amount' => $row_loan->principal_amount,
									'file_charge' => $row_loan->file_charge,
									'penalty' => $row_loan->penalty,
									'time_periods' => $row_loan->time_periods,
									'interest_rate' => $row_loan->interest_rate,
									'interest_per_month' => $row_loan->interest_per_month,
									'interest_per_year' => $row_loan->interest_per_year,
									'emi_amount' => $row_loan->emi_amount,
									'emi_type' => $row_loan->emi_type,
									'net_amount' => $row_loan->net_amount,
									'comp_cheque_no' => $row_loan->comp_cheque_no,
									'comp_bank_name' => $row_loan->comp_bank_name,
									'party_bank_name' => $row_loan->party_bank_name,
									//'user_id' => $row_loan->user_id,
									'user_id' => 1,
									'entry_date' => $row_loan->entry_date,									
									'total_amount_deposite' => $row_loan->total_amount_deposite,
									'total_penalty_deposite' => $row_loan->total_penalty_deposite,
									'total_penalty_undeposite' => $row_loan->total_penalty_undeposite,									
									'loan_mode' => $row_loan->loan_mode,
									'frecuencia' => $row_loan->frecuencia,									
									'tipo_garantia' => $row_loan->tipo_garantia,
									'asms' => $row_loan->asms,
									'accredit' => $row_loan->accredit,
									'observaciones' => $row_loan->observaciones,
									'casignada' => $row_loan->casignada,
									'mvalor' => $row_loan->mvalor,
									'ciclo' => $row_loan->ciclo,
									'loan_status' => $row_loan->loan_status,
									'total_monto_pagar' => $row_loan->total_monto_pagar,
									'porcentaje_principal' => $row_loan->porcentaje_principal,
									'porcentaje_interes' => $row_loan->porcentaje_interes,
									'fecha_primer_cuota' => $row_loan->fecha_primer_cuota,
									'fecha_vencimiento' => $row_loan->fecha_vencimiento,
									'porcentaje_seguro' => $row_loan->porcentaje_seguro,
									'porcentaje_mv' => $row_loan->porcentaje_mv,
									'comentario' => $row_loan->comentario,
									'cometario_cart_corr' => $row_loan->cometario_cart_corr,
									'comentario_cart_ven' => $row_loan->comentario_cart_ven,
									'aplica' => $row_loan->aplica,
									//'total_intereses' => $row_loan->total_intereses,
									'fecha_cancelacion' => $row_loan->fecha_cancelacion,
									//'total_cuotas' => $row_loan->total_cuotas,
									'dia_pago' => $row_loan->dia_pago,
									'id_entrega' => $row_loan->id_entrega,
									'fe_aprobacion' => $row_loan->fe_aprobacion,
									'fe_prox_pago' => $row_loan->fe_prox_pago,
									'tipo_cartera' => $row_loan->tipo_cartera
								);
								$db2->insert('loans', $datos3);
								$nuevo_id_loan = $db2->insert_id(); //El loan_id cambia en la nueva BD

								$query4 = 'SELECT id, fecha, id_loan, id_customer, comentario_nc FROM recibos where id_customer = '.$row_customer->customer_ID.' and id_loan = '.$row_loan->loan_id.'';
								$Recibos = $this->Common_model->commonQuery($query4);
								if($Recibos->num_rows() >0){
									foreach ($Recibos->result() as $row_recibo) {
										$datos4 = array(
											'fecha' => $row_recibo->fecha,
											'id_loan' => $nuevo_id_loan,
											'id_customer' => $nuevo_id_customer,					
											'comentario_nc' => $row_recibo->comentario_nc
										);
										$db2->insert('recibos', $datos4);
										$nuevo_id_recibo = $db2->insert_id(); //El id en Recibo cambia en la nueva BD

										$query5 = 'SELECT payment_id, customer_ID, loan_id, emi_amount, deposit_amount, penalty_amount, penalty_deposited, undeposite_penalty, undeposite_penalty_deposited, payment_date, due_date, entry_date, user_id, payment_mode, advanced_emi, porcentaje_principal, porcentaje_interes, principal, interes, id_recibo, porcentaje_seguro, porcentaje_mv, seguro, mv, hora, medio, nota_credi FROM loan_payments where customer_ID = '.$row_customer->customer_ID.' and loan_id = '.$row_loan->loan_id.' and id_recibo = '.$row_recibo->id;
										$Payments = $this->Common_model->commonQuery($query5);
										if($Payments->num_rows() >0){
											foreach ($Payments->result() as $row_pay) {
												$datos5 = array(
													'customer_id' => $nuevo_id_customer,
													'loan_id' => $nuevo_id_loan,
													'emi_amount' => $row_pay->emi_amount,
													'deposit_amount' => $row_pay->deposit_amount,
													'penalty_amount' => $row_pay->penalty_amount,
													'penalty_deposited' => $row_pay->penalty_deposited,
													'undeposite_penalty' => $row_pay->undeposite_penalty,
													'undeposite_penalty_deposited' => $row_pay->undeposite_penalty_deposited,
													'due_date' => $row_pay->due_date,
													'payment_date' => $row_pay->payment_date,
													'entry_date' => $row_pay->entry_date,
													//'user_id' => $row_pay->user_id,
													'user_id' => 1,
													'payment_mode' => $row_pay->payment_mode,
													'advanced_emi' => $row_pay->advanced_emi,
													'hora' => $row_pay->hora,
													'porcentaje_principal' => $row_pay->porcentaje_principal,
													'porcentaje_interes' => $row_pay->porcentaje_interes,
													//'principal' => $row_pay->principal,
													//'interes' => $row_pay->interes,
													'id_recibo' => $nuevo_id_recibo,
													'porcentaje_seguro' => $row_pay->porcentaje_seguro,
													'porcentaje_mv' => $row_pay->porcentaje_mv,
													//'seguro' => $row_pay->seguro,
													//'mv' => $row_loan->mv,
													'medio' => $row_pay->medio,
													'nota_credi' => $row_pay->nota_credi
												);
												$db2->insert('loan_payments', $datos5);
											}
										}

									}
								}

							}
						}
					}
					$q= 'SELECT  customer_acc_no, customer_name, customer_mobile, customer_address, entry_date, current_status, membership_fee, customer_photo_proof, customer_id_proof, customer_id2_proof, guarantor1, guarantor2, guarantor3,gestor, tcliente, apellidos, nacionalidad, genero, tipo_identificacion, otro_tipo_identif, num_identificacion, edad, escolaridad, profesion, oficio, estado_civil, cel_claro, departamento, municipio, barrio, zona, vivienda, nom_dueno, t_residir, nom_conyuge, ape_conyuge, oficio_con, salario, num_miembro_fami, num_dependen, tipo_negocio, act_economica, act_secun_econo, experiencia, origen_fondos, tiempo_ope, otros_ingresos, otros_ingreso_recib, ingreso_x_dia, direccion_neg, cel_tigo, monto_oingresos, fe_nacimiento, fecha_emision, fe_vencimiento, i_buenos, i_regular, i_bajos, d_bueno, i_promedio, ciclo, estado_cte FROM clientes WHERE num_identificacion = '.'"'.$num_id.'"';
					$cte = $this->Common_model->commonQuery($q);
					if ($cte->num_rows() > 0) {
						$row_customer = $cte->row();
						$datosCte = array(
							'customer_name' => $row_customer->customer_name,
							'customer_mobile' => $row_customer->customer_mobile,
							'customer_address' => $row_customer->customer_address,
							'customer_acc_no' => $row_customer->customer_acc_no,
							//'gestor' => $row_customer->gestor,
							'gestor' => 1,
							'tcliente' => $row_customer->tcliente,
							'entry_date' => $row_customer->entry_date,
							'current_status' => $row_customer->current_status,							
							'membership_fee' => 0,
							//'user_id' => $row_customer->user_id,
							'customer_photo_proof' => $row_customer->customer_photo_proof,
							'customer_id_proof' => $row_customer->customer_id_proof,
							'customer_id2_proof' => $row_customer->customer_id2_proof,
							'guarantor1' => $row_customer->guarantor1,
							'guarantor2' => $row_customer->guarantor2,
							'guarantor3' => $row_customer->guarantor3,							
							'nacionalidad' => $row_customer->nacionalidad,
							'genero' => $row_customer->genero,
							'tipo_identificacion' => $row_customer->tipo_identificacion,							
							'otro_tipo_identif' => $row_customer->otro_tipo_identif,
							'num_identificacion' =>$row_customer->num_identificacion,
							'fecha_emision' => $row_customer->fecha_emision,
							'fe_vencimiento' => $row_customer->fe_vencimiento,
							'fe_nacimiento' => $row_customer->fe_nacimiento,
							'edad' => $row_customer->edad,
							'escolaridad' => $row_customer->escolaridad,
							'profesion' => $row_customer->profesion,
							'oficio' => $row_customer->oficio,
							'estado_civil' => $row_customer->estado_civil,
							'cel_claro' => $row_customer->cel_claro,
							'departamento' => $row_customer->departamento,
							'municipio' => $row_customer->municipio,
							'barrio' => $row_customer->barrio,
							'zona' => $row_customer->zona,
							'vivienda' => $row_customer->vivienda,
							'nom_dueno' => $row_customer->nom_dueno,
							't_residir' => $row_customer->t_residir,
							'nom_conyuge' => $row_customer->nom_conyuge,
							'ape_conyuge' => $row_customer->ape_conyuge,
							'oficio_con' => $row_customer->oficio_con,
							'salario' => $row_customer->salario,
							'num_miembro_fami' => $row_customer->num_miembro_fami,
							'num_dependen' => $row_customer->num_dependen,
							'tipo_negocio' => $row_customer->tipo_negocio,
							'act_economica' => $row_customer->act_economica,
							'act_secun_econo' => $row_customer->act_secun_econo,
							'experiencia' => $row_customer->experiencia,
							'origen_fondos' => $row_customer->origen_fondos,
							'tiempo_ope' => $row_customer->tiempo_ope,
							'otros_ingresos' => $row_customer->otros_ingresos,
							'otros_ingreso_recib' => $row_customer->otros_ingreso_recib,
							'monto_oingresos' => $row_customer->monto_oingresos,
							'ingreso_x_dia' => $row_customer->ingreso_x_dia,
							'direccion_neg' => $row_customer->direccion_neg,
							'cel_tigo' => $row_customer->cel_tigo,
							'cel_claro' => $row_customer->cel_claro,
							'i_buenos' => $row_customer->i_buenos,
							'i_regular' => $row_customer->i_regular,
							'i_bajos' => $row_customer->i_bajos,
							'd_bueno' => $row_customer->d_bueno,
							'i_promedio' => $row_customer->i_promedio,
							'ciclo' => $row_customer->ciclo,
							//'asignado' => $row_customer->asignado,
							'asignado' => 1,
							'estado_cte' => $row_customer->estado_cte		
							////Fin Nuevo Codigo
						);
						$db2->insert('clientes', $datosCte);
					} else {
					}
					
				}				

				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
										<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
										Se ha movido a sucursal '.strtoupper($sucu_list).', ID: '. $num_id.'
									</div>
									';
				redirect('/customer/list_clientes/A', 'location');				
			}
		}
	}
	public function delete_cte_mov($num_id)
	{
		$this->require_session_permission('acc_cte', '/customer/list_clientes/A');

		$CI = &get_instance();
		$this->load->library('Global_lib');
		$this->load->model('Common_model');

		$url = '/customer/list_clientes/A';

		$qry = 'SELECT customer_ID, num_identificacion FROM customers WHERE num_identificacion = '.'"'.$num_id.'"';
		$customers = $this->Common_model->commonQuery($qry);
		if ($customers->num_rows() > 0) {
			foreach ($customers->result() as $row_customer) {
				$this->Common_model->commonDelete('garantias', $row_customer->customer_ID, 'customer_id');
				$this->Common_model->commonDelete('loans', $row_customer->customer_ID, 'customer_ID');
				$this->Common_model->commonDelete('recibos', $row_customer->customer_ID, 'id_customer');
				$this->Common_model->commonDelete('loan_payments', $row_customer->customer_ID, 'customer_ID');
			}
		}
		$this->Common_model->commonDelete('customers', $num_id, 'num_identificacion');
		$this->Common_model->commonDelete('clientes', $num_id, 'num_identificacion');

		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								ID: '.$num_id.' registro eliminado.
							</div>
							';
		redirect($url, 'location', '301');
	}


}
