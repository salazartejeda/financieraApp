<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manual extends MY_Controller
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
		$data['theme'] = $theme;
		$data['branding'] = $this->global_lib->get_branding();
		$data['content'] = "$theme/manual/index";
		$data['page_title'] = 'Manual de usuario';

		$this->load->view("$theme/header", $data);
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
