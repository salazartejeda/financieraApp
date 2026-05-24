<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Main extends MY_Controller
{

	public function index()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('Login');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$data['page_title'] = 'Dashboard';
		$data['theme'] = $theme;

		if ($this->session->userdata('user_type') != 'admin') {
			$data['content'] = "$theme/home_pageUser";
			$this->load->view("$theme/header", $data);
			return;
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where = " and cst.asignado = " . $this->session->userdata('user_id') . " ";
		else
			$where = "";

		if ($this->session->userdata('user_type') != 'admin')
			$where1 = " and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) ";
		else
			$where1 = " and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) ";

		$prestamo_activo_result = $this->Common_model->commonQuery("select count(*) as total from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where loan_type='personal' $where1");
		$data['prestamo_activo_count'] = ($prestamo_activo_result->num_rows() > 0) ? (int)$prestamo_activo_result->row()->total : 0;

		$total_saldo_cartera_result = $this->Common_model->commonQuery("
			select COALESCE(sum(l.principal_amount), 0) as totalSaldoC
			from loans l
			inner join customers cst on l.customer_ID = cst.customer_ID
			where l.total_amount_deposite != l.total_monto_pagar
			and cst.estado_cte = 'aprobado'");
		$data['total_saldo_cartera'] = ($total_saldo_cartera_result->num_rows() > 0) ? $total_saldo_cartera_result->row()->totalSaldoC : 0;

		$start_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('', time()), 'start');
		$end_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('', time()), 'end');

		if ($this->session->userdata('user_type') != 'admin') {
			$where2 = " and cst.asignado = " . $this->session->userdata('user_id') . " ";
			$where3 = " and loan_payments.user_id = " . $this->session->userdata('user_id') . " ";
		} else {
			$where2 = "";
			$where3 = "";
		}

		if ($this->session->userdata('user_type') != 'admin')
			$where = " where customers.estado_cte = 'aprobado' and customers.asignado = " . $this->session->userdata('user_id') . " ";
		else
			$where = " where customers.estado_cte = 'aprobado' ";

		$total_customer_result = $this->Common_model->commonQuery("select count(*) as total from customers $where");
		$data['total_customer_count'] = ($total_customer_result->num_rows() > 0) ? (int)$total_customer_result->row()->total : 0;

		$total_cliente_result = $this->Common_model->commonQuery("select count(*) as total from clientes");
		$data['total_cliente_count'] = ($total_cliente_result->num_rows() > 0) ? (int)$total_cliente_result->row()->total : 0;

		$total_branch_result = $this->Common_model->commonQuery("select count(*) as total from users where user_name != 'admin'");
		$data['total_branch_count'] = ($total_branch_result->num_rows() > 0) ? (int)$total_branch_result->row()->total : 0;

		$total_sucursales_result = $this->Common_model->commonQuery("select count(*) as total from branch");
		$data['total_sucursales_count'] = ($total_sucursales_result->num_rows() > 0) ? (int)$total_sucursales_result->row()->total : 0;

		if ($this->session->userdata('user_type') != 'admin')
			$where1 = " where guarantors.user_id = " . $this->session->userdata('user_id') . " ";
		else
			$where1 = "";

		$total_guarantors_result = $this->Common_model->commonQuery("select count(*) as total from guarantors $where1");
		$data['total_guarantors_count'] = ($total_guarantors_result->num_rows() > 0) ? (int)$total_guarantors_result->row()->total : 0;


		$s_date_explode = explode('/', date('m/01/Y', time()));
		$e_date_explode = explode('/', date('m/t/Y', time()));
		$month_start_date = mktime(00, 00, 00, $s_date_explode[0], $s_date_explode[1], $s_date_explode[2]);
		$month_end_date = mktime(23, 59, 59, $e_date_explode[0], $e_date_explode[1], $e_date_explode[2]);

		$loan_for_current_month_result = $this->Common_model->commonQuery("select sum(loans.principal_amount) as pa from loans
						inner join customers on customers.customer_ID = loans.customer_ID
						where customers.estado_cte = 'aprobado' and loans.fe_aprobacion between $month_start_date and $month_end_date");
		if ($loan_for_current_month_result->num_rows() > 0) {
			$lrcm_row = $loan_for_current_month_result->row();
			$data['loan_for_current_month'] = $lrcm_row->pa;
		}

		$s_date_explode = explode('/', date('m/01/Y', time()));
		$e_date_explode = explode('/', date('m/t/Y', time()));
		$month_start_date = mktime(00, 00, 00, $s_date_explode[0], $s_date_explode[1], $s_date_explode[2]);
		$month_end_date = mktime(23, 59, 59, $e_date_explode[0], $e_date_explode[1], $e_date_explode[2]);
		$loan_payment_for_current_month_result = $this->Common_model->commonQuery("select sum(lp.deposit_amount) as da from loan_payments as lp
						where lp.nota_credi <> 'Y' and lp.payment_date between $month_start_date and $month_end_date");
		if ($loan_payment_for_current_month_result->num_rows() > 0) {
			$lrcm_row = $loan_payment_for_current_month_result->row();
			$data['loan_payment_for_current_month'] = $lrcm_row->da;
		}

		$year = date('Y');
		$year_start_date = mktime(00, 00, 00, 1, 1, $year);
		$year_end_date = mktime(23, 59, 59, 12, 31, $year);

		$loan_for_current_year_result = $this->Common_model->commonQuery("select sum(loans.principal_amount) as pa  from loans
						inner join customers on customers.customer_ID = loans.customer_ID
						where customers.estado_cte = 'aprobado' and loans.loan_date between $year_start_date and $year_end_date");
		if ($loan_for_current_year_result->num_rows() > 0) {
			$lrcy_row = $loan_for_current_year_result->row();
			$data['loan_for_current_year'] = $lrcy_row->pa;
		}

		$year = date('Y');
		$year_start_date = mktime(00, 00, 00, 1, 1, $year);
		$year_end_date = mktime(23, 59, 59, 12, 31, $year);

		$loan_payment_for_current_year_result = $this->Common_model->commonQuery("select sum(lp.deposit_amount) as da  from loan_payments as lp
						where lp.nota_credi <> 'Y'and lp.payment_date between $year_start_date and $year_end_date");
		if ($loan_payment_for_current_year_result->num_rows() > 0) {
			$lrcy_row = $loan_payment_for_current_year_result->row();
			$data['loan_payment_for_current_year'] = $lrcy_row->da;
		}

		$today_start = $start_date;
		$today_end = $end_date;
		$today_timestamp = time();
		$user_id = (int)$this->session->userdata('user_id');
		$user_filter = ($this->session->userdata('user_type') != 'admin') ? " and cst.asignado = $user_id " : "";
		$payment_user_filter = ($this->session->userdata('user_type') != 'admin') ? " and lp.user_id = $user_id " : "";

		$active_portfolio_result = $this->Common_model->commonQuery("
			select
				COALESCE(sum(CAST(l.total_monto_pagar as decimal(15,2)) - CAST(l.total_amount_deposite as decimal(15,2))), 0) as saldo_pendiente,
				COALESCE(sum(CAST(l.principal_amount as decimal(15,2))), 0) as principal_activo
			from loans l
			inner join customers cst on cst.customer_ID = l.customer_ID
			where l.loan_type = 'personal'
			and l.loan_status = 'open'
			and cst.estado_cte = 'aprobado'
			and round(l.total_monto_pagar) > round(l.total_amount_deposite)
			$user_filter");
		$data['total_cartera_pendiente'] = ($active_portfolio_result->num_rows() > 0) ? (float)$active_portfolio_result->row()->saldo_pendiente : 0;
		$data['principal_activo'] = ($active_portfolio_result->num_rows() > 0) ? (float)$active_portfolio_result->row()->principal_activo : 0;

		$overdue_result = $this->Common_model->commonQuery("
			select
				count(*) as total_vencidos,
				COALESCE(sum(CAST(l.total_monto_pagar as decimal(15,2)) - CAST(l.total_amount_deposite as decimal(15,2))), 0) as monto_vencido
			from loans l
			inner join customers cst on cst.customer_ID = l.customer_ID
			where l.loan_type = 'personal'
			and l.loan_status = 'open'
			and cst.estado_cte = 'aprobado'
			and round(l.total_monto_pagar) > round(l.total_amount_deposite)
			and l.fecha_vencimiento < $today_timestamp
			$user_filter");
		$data['overdue_count'] = ($overdue_result->num_rows() > 0) ? (int)$overdue_result->row()->total_vencidos : 0;
		$data['overdue_amount'] = ($overdue_result->num_rows() > 0) ? (float)$overdue_result->row()->monto_vencido : 0;

		$today_disbursement_result = $this->Common_model->commonQuery("
			select COALESCE(sum(CAST(l.principal_amount as decimal(15,2))), 0) as total
			from loans l
			inner join customers cst on cst.customer_ID = l.customer_ID
			where cst.estado_cte = 'aprobado'
			and l.fe_aprobacion between $today_start and $today_end
			$user_filter");
		$data['today_disbursement_total'] = ($today_disbursement_result->num_rows() > 0) ? (float)$today_disbursement_result->row()->total : 0;

		$today_payment_result = $this->Common_model->commonQuery("
			select COALESCE(sum(CAST(lp.deposit_amount as decimal(15,2))), 0) as total
			from loan_payments lp
			where (lp.nota_credi <> 'Y' or lp.nota_credi is null)
			and lp.deposit_amount > 0
			and lp.payment_date between $today_start and $today_end
			$payment_user_filter");
		$data['today_payment_total'] = ($today_payment_result->num_rows() > 0) ? (float)$today_payment_result->row()->total : 0;

		$month_disbursement = isset($data['loan_for_current_month']) ? (float)$data['loan_for_current_month'] : 0;
		$month_recovery = isset($data['loan_payment_for_current_month']) ? (float)$data['loan_payment_for_current_month'] : 0;
		$year_disbursement = isset($data['loan_for_current_year']) ? (float)$data['loan_for_current_year'] : 0;
		$year_recovery = isset($data['loan_payment_for_current_year']) ? (float)$data['loan_payment_for_current_year'] : 0;
		$data['recovery_rate_month'] = ($month_disbursement > 0) ? min(100, round(($month_recovery / $month_disbursement) * 100, 1)) : 0;
		$data['recovery_rate_year'] = ($year_disbursement > 0) ? min(100, round(($year_recovery / $year_disbursement) * 100, 1)) : 0;
		$data['active_client_percent'] = ($data['total_cliente_count'] > 0) ? min(100, round(($data['total_customer_count'] / $data['total_cliente_count']) * 100, 1)) : 0;
		$data['overdue_percent'] = ($data['total_cartera_pendiente'] > 0) ? min(100, round(($data['overdue_amount'] / $data['total_cartera_pendiente']) * 100, 1)) : 0;

		$data['recent_loans'] = $this->Common_model->commonQuery("
			select l.loan_id, l.principal_amount, l.fe_aprobacion, l.loan_date, cst.customer_name
			from loans l
			inner join customers cst on cst.customer_ID = l.customer_ID
			where cst.estado_cte = 'aprobado'
			$user_filter
			order by COALESCE(l.fe_aprobacion, l.loan_date) desc, l.loan_id desc
			limit 5");

		$data['recent_payments'] = $this->Common_model->commonQuery("
			select lp.payment_id, lp.deposit_amount, lp.payment_date, cst.customer_name
			from loan_payments lp
			inner join customers cst on cst.customer_ID = lp.customer_ID
			where (lp.nota_credi <> 'Y' or lp.nota_credi is null)
			and lp.deposit_amount > 0
			$payment_user_filter
			order by lp.payment_date desc, lp.payment_id desc
			limit 5");

		$data['content'] = "$theme/home_page";
			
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

		$data['class'] = 'main';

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

		return $data;
	}
	public function user_name_check($val)
	{
		$this->load->model('Common_model');
		$options = array('where' => array('user_name' => $val));
		$user_exsist = $this->Common_model->commonSelect('users', $options);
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
		$options = array('where' => array('user_email' => $val));
		$user_exsist = $this->Common_model->commonSelect('users', $options);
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
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		if (
			isset($logged_in) && $logged_in == TRUE
			&& isset($sess_site_url) && $sess_site_url == $site_url
		) {

			return true;
		} else {
			$_SESSION['msg'] = '<p class="error_msg">Primero tienes que iniciar sesion para proceder.</p>';
			return false;
		}
	}
}
