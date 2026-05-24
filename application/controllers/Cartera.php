<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Cartera extends MY_Controller
{
	public function index()
	{
		$this->cartera_dia();
	}

	public function cartera_dia($u_id = null)
	{
		$this->render_cartera('dia', 'Cartera del Dia', 'Clientes programados para hoy sin saldo pendiente anterior', $u_id);
	}

	public function cobros_hoy($u_id = null)
	{
		$this->render_cartera('cobros_hoy', 'Cobros programados para hoy', 'Todos los clientes con cuota programada hoy', $u_id);
	}

	public function cartera_corriente($u_id = null)
	{
		$this->render_cartera('corriente', 'Cartera corriente', 'Clientes no vencidos con cuotas pendientes', $u_id);
	}

	public function cartera_vencida($u_id = null)
	{
		$this->render_cartera('vencida', 'Cartera vencida', 'Prestamos con plazo vencido y saldo activo', $u_id);
	}

	public function cartera_gestion($u_id = null)
	{
		$this->render_cartera('gestion', 'Consolidado de cartera', 'Vista general con el mismo saldo usado por las demas listas', $u_id);
	}

	public function cartera_pago_diario_print($u_id = null)
	{
		$this->render_cartera('pago_diario', 'Cartera pago diario', 'Clientes diarios programados para hoy', $u_id, true);
	}

	public function cartera_dia_print($u_id = null)
	{
		$this->render_cartera('dia', 'Cartera del Dia', 'Clientes programados para hoy sin saldo pendiente anterior', $u_id, true);
	}

	public function cobros_hoy_print($u_id = null)
	{
		$this->render_cartera('cobros_hoy', 'Cobros programados para hoy', 'Todos los clientes con cuota programada hoy', $u_id, true);
	}

	public function cartera_corriente_print($u_id = null)
	{
		$this->render_cartera('corriente', 'Cartera corriente', 'Clientes no vencidos con cuotas pendientes', $u_id, true);
	}

	public function cartera_vencida_print($u_id = null)
	{
		$this->render_cartera('vencida', 'Cartera vencida', 'Prestamos con plazo vencido y saldo activo', $u_id, true);
	}

	public function cartera_consolidado_print($u_id = null, $fe_dia = null)
	{
		$this->render_cartera('gestion', 'Consolidado de cartera', 'Vista general con el mismo saldo usado por las demas listas', $u_id, true);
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
		$this->load->model('Common_model');
		$this->load->helper('text');

		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;

		if ($this->session->userdata('user_type') != 'admin') {
			$where = " and cst.asignado = " . (int) $this->session->userdata('user_id') . " and loan_status = 'rechazado' ";
		} else {
			$where = " and loan_status = 'rechazado' ";
		}

		$query = "select loans.*, cst.* from loans
			inner join customers cst on cst.customer_ID = loans.customer_ID
			where loan_type = 'personal' $where
			order by cst.customer_name asc";
		$data['query'] = $this->Common_model->commonQuery($query);
		$data['theme'] = $theme;
		$data['content'] = "$theme/cartera/lista_negra";
		$data['page_title'] = 'Lista Negra';

		$this->load->view("$theme/header", $data);
	}

	private function render_cartera($tipo, $titulo, $subtitulo, $u_id = null, $print_mode = false)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
		$this->load->model('Common_model');
		$this->load->model('Cartera_model');
		$this->load->helper('text');

		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$data['theme'] = $theme;
		$data['tipo_cartera'] = $tipo;
		$data['page_title'] = $titulo;
		$data['titulo_cartera'] = $titulo;
		$data['subtitulo_cartera'] = $subtitulo;
		$data['print_mode'] = $print_mode;
		$data['idusuario'] = $this->selected_gestor($u_id);
		$data['query'] = $this->Cartera_model->result($tipo, $data['idusuario']);
		$data['resumen_cartera'] = $this->Cartera_model->resumen($data['idusuario']);
		$data['usuarios_list'] = $this->usuarios_query();
		$data['content'] = "$theme/cartera/cartera_lista";

		$this->load->view("$theme/header", $data);
	}

	private function selected_gestor($u_id = null)
	{
		if ($this->session->userdata('user_type') != 'admin') {
			return (int) $this->session->userdata('user_id');
		}

		if (!empty($_POST['usuario_list'])) {
			return (int) $_POST['usuario_list'];
		}

		return (int) $u_id;
	}

	private function usuarios_query()
	{
		if ($this->session->userdata('user_type') != 'admin') {
			$where_user = " where users.user_id = " . (int) $this->session->userdata('user_id') . " ";
		} else {
			$where_user = "";
		}

		return $this->Common_model->commonQuery("select * from users $where_user order by codigo asc, nombres asc");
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
		}
		return TRUE;
	}

	public function user_email_check($val)
	{
		$this->load->model('Common_model');
		$options = array('where' => array('user_email' => $val));
		$user_exsist = $this->Common_model->commonSelect('users', $options);
		if ($user_exsist->num_rows() > 0) {
			$this->form_validation->set_message('user_email_check', ' %s already exsist');
			return FALSE;
		}
		return TRUE;
	}

	public function isLogin()
	{
		$site_url = site_url();
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		if (isset($logged_in) && $logged_in == TRUE && isset($sess_site_url) && $sess_site_url == $site_url) {
			return true;
		}

		$_SESSION['msg'] = '<p class="error_msg">Primero tienes que iniciar sesion para proceder.</p>';
		return false;
	}
}
