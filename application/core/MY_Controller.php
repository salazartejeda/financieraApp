<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
	
	var $theme;
	var $site_users;
	var $site_user_access;
	var $site_user_settings;
	var $site_user_active_settings  = false;	 
	function __construct()
	{
		parent::__construct();
		
		$CI =& get_instance();
		$this->theme = $CI->config->item('theme');
		$this->load->model('Common_model');
		$this->site_users = $CI->config->item('site_users');
		$this->site_user_access = $CI->config->item('site_user_access');
		$this->site_user_settings = $CI->config->item('settings');
		
		$this->set_default_timezone();
		
		$this->load->library('Global_lib');
		
		$this->load->helper('mlxlang_helper');
		
		
		$is_user_login = $this->is_user_login();
		
		$uri_string = $this->uri->uri_string();
		if(!$is_user_login && isset($_SESSION) && !preg_match("/^logins(\/|$)/", $uri_string))
		{
			$is_expired = $this->session->userdata('is_expired');
			if(!$is_expired)
			{
				$newdata = array('username', 
								'user_name',
								'user_email', 
								'user_id', 
								'user_type',  
								'site_url',
								);
				foreach($newdata as $k=>$v)
				{
					unset($_SESSION[$v]);
				}
				
				$this->session->unset_userdata($newdata);
				$this->session->set_userdata('logged_in', false);
				$_SESSION['logged_in'] = false;		
				
				$this->session->set_userdata('is_expired', true);
				$_SESSION['is_expired'] = true;		
				
				$_SESSION['msg'] = '<p class="success_msg">Su Sesión a Expirado.</p>';
				
				redirect('/logins','location');
			}
			
		}
		
		
		$user_type = $this->session->userdata('user_type'); 
		$user_id = $this->session->userdata('user_id');
		$wedding_id = 0;
		$this->current_user_type = $user_type;
		$this->current_user_id = $user_id;
		
		
		$default_language = $CI->global_lib->get_option('default_language');
		$this->default_language = 'en';
		$this->default_lang_code = 'en';
		$this->default_language_title = 'English';
		$this->enable_multi_lang = true ;
		$this->lang->load('english', 'english');
		$this->site_direction = 'ltr';
		$this->site_currency = 'USD';
		$this->site_currency_symbol = '$';
		$this->currency_pos = 'left';
		$this->thousand_sep = ',';
		$this->decimal_sep = '.';
		$this->num_decimals = '2';
		$this->set_default_timezone();
		
		$site_language = $CI->global_lib->get_option('site_language');
		
		if(!empty($default_language) && !empty($site_language))
		{
		
			$lang_exp = explode('~',$default_language);
			$lang_code = $lang_exp[1];
			$lang_title = $lang_exp[0];
			$site_language_array = json_decode($site_language,true);
			$is_lang_exists = false;
			foreach($site_language_array as $slak=>$slav)
			{
				if($slav['language'] == $lang_title.'~'.$lang_code)
				{
					$this->set_default_timezone($slav['timezone']);
					$is_lang_exists = true;
					$this->site_direction = $slav['direction'];
					//echo " 3-".
					$this->site_currency = $slav['currency'];
					
					if(isset($slav['currency_pos']))
						$this->currency_pos = $slav['currency_pos'];
					
					if(isset($slav['thousand_sep']))
						$this->thousand_sep = $slav['thousand_sep'];
					
					if(isset($slav['decimal_sep']))
						$this->decimal_sep = $slav['decimal_sep'];
					
					if(isset($slav['num_decimals']))	
						$this->num_decimals = $slav['num_decimals'];
					
					$lang_exp = explode('~',$slav['language']);
					
					/*$lang_code = $lang_exp[1];*/
					$lang_code_combi = $lang_exp[1];
					$lang_code_exp = explode('-',$lang_code_combi);
					
					/*$flag_code = $lang_code = $lang_code_title = $lang_exp[1];*/
					if(isset($lang_code_exp[1]))
					{
						$lang_code = strtolower( $lang_code_exp[1]);
						
					}else
						$lang_code = $lang_code_exp[0];
					$lang_title = $lang_exp[0];
					$lang_slug = $CI->global_lib->get_slug($lang_title);
					
					$this->default_language = $lang_exp[1];
					$this->default_lang_code = $lang_code; 
					break;
				}
			}
			if($is_lang_exists)
			{
				
				$lang_slug = $CI->global_lib->get_slug($lang_title);
				$this->default_language = $lang_code;
				$this->default_language_title = $lang_title;
				$this->lang->load($lang_slug, $lang_slug);
			}
		}
		
		
		$currency_symbols = $CI->config->item('currency_symbols');
		if(array_key_exists($this->site_currency,$currency_symbols))
			$this->site_currency_symbol =  $currency_symbols[$this->site_currency];	

		$currency = $CI->global_lib->option('currency', '');
		if(!empty($currency))
			$this->site_currency = $currency;

		$currency_symbol = $CI->global_lib->option('currency_symbol', '');
		if(!empty($currency_symbol))
			$this->site_currency_symbol = $currency_symbol;
		else if(array_key_exists($this->site_currency,$currency_symbols))
			$this->site_currency_symbol =  $currency_symbols[$this->site_currency];

		$currency_pos = $CI->global_lib->option('currency_pos', '');
		if(!empty($currency_pos))
			$this->currency_pos = $currency_pos;

		$thousand_sep = $CI->global_lib->option('thousand_sep', '');
		if($thousand_sep !== '')
			$this->thousand_sep = $thousand_sep;

		$decimal_sep = $CI->global_lib->option('decimal_sep', '');
		if($decimal_sep !== '')
			$this->decimal_sep = $decimal_sep;

		$num_decimals = $CI->global_lib->option('num_decimals', '');
		if($num_decimals !== '')
			$this->num_decimals = $num_decimals;
		
    }
	
	
	
	public function is_site_demo($args = array()){
		
		extract($args);
		
		$mode = $CI->config->item('running_mode') ;
		
			
		$user_type = $this->session->userdata('user_type');				
		$username = $this->session->userdata('username');		
		$uri_string =  $this->uri->uri_string(); 				
		
		if($username == 'adminaziz' || $user_type != 'admin')			
			$mode = 'working';		
		
		
		if($mode == 'demo' && 
			(!preg_match("/logins/", $uri_string)) && 
			( $_SERVER['REQUEST_METHOD'] == 'POST' || preg_match("/delete/", $uri_string) 
			
			) ){
			
				$_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">	
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">x</button>		
				'.mlx_get_lang("Add/Edit/Delete is not allowed in Demo Version").'</div>';	

				$redirect_uri = "main";
			
				if(preg_match("/edit/", $uri_string) || preg_match("/add_new/", $uri_string) 
				|| preg_match("/delete/", $uri_string) )
				{
					if(preg_match("/page/", $uri_string))
					{
						$redirect_uri = "page/manage";
					}
					if(preg_match("/property/", $uri_string))
					{
						$redirect_uri = "property/manage";
					}
					if(preg_match("/banner/", $uri_string))
					{
						$redirect_uri = "banner/manage";
					}
					if(preg_match("/user/", $uri_string))
					{
						$redirect_uri = "user/manage";
					}
				}
				
				if(preg_match("/settings/", $uri_string) )
				{
					$redirect_uri = $uri_string;
				}
			
			redirect($redirect_uri,'location');
		
		}
		
	}
	
	
	public function is_user_login()
	{
		$this->load->model('Common_model');	
		
		$site_url = site_url();
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		$user_type = $this->session->userdata('user_type');
		$user_id = $this->session->userdata('user_id');
		
		return ($logged_in == TRUE && $sess_site_url == $site_url && $user_type !== FALSE && $user_id !== FALSE);
	}

	protected function require_session_permission($permission, $redirect = 'main')
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}

		if($this->session->userdata('user_type') == 'admin' || $this->session->userdata($permission) == 'Y')
		{
			return true;
		}

		$_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
			<button aria-hidden="true" data-dismiss="alert" class="close" type="button">x</button>
			No tiene permiso para realizar esta accion.</div>';
		redirect($redirect, 'location');
	}
	
	public function set_default_timezone()
	{
		
		$this->load->model('Common_model');	
		
		$options = $this->Common_model->commonQuery("select * from options where option_key  = 'default_timezone'");	
	
		if(isset($options) && $options->num_rows()>0)
		{

				foreach($options->result() as $row)
				{
					 $default_timezone = $row->option_value;
				}

			date_default_timezone_set($default_timezone);
		}
		else
		{
			 date_default_timezone_set('America/Managua');
		}
	}
	
	public function has_menu_access($menu_item = null, $user_type = null )
	{
		if(array_key_exists($user_type, $this->site_users ))
		{
			$menu_access = $this->site_user_access [$user_type]['menu']	 ;
			if($menu_access['has_access'] == 'access_all')
			{
				return true;
			}
			else if($menu_access['has_access'] == 'exclude'){
				$menu_items = $menu_access['menu_items'];
				
				if(!in_array($menu_item, $menu_items ))
					return true;
			}	
			else if($menu_access['has_access'] == 'limited'){
				
				$menu_items = $menu_access['menu_items'];
				
				if(in_array($menu_item, $menu_items ))
				{
					return true;
				}
			}
		}
		return false;
	}
	
	public function has_class_access($class_item = "", $user_type = "" )
	{
		
		if($class_item == "")
		{
			$class_item =  $this->router->fetch_class();
		}
		
		$user_type = $this->session->userdata('user_type');
		
		if(isset($this->site_user_settings[$user_type]))
			$user_settings = $this->site_user_settings[$user_type];
		else
			$user_settings = array();
		
		
		if(in_array($user_type, $this->site_users ))
		{
			$class_access = $this->site_user_access [$user_type]['controller']	 ;
			
			if($class_access['has_access'] == 'access_all')
			{
				return true;
			}
			
			else if($class_access['has_access'] == 'limited'){
				
				$class_items = $class_access['all_items'];
				if(in_array($class_item, $class_items ))
					return true;
			}
		}
		
		return false;
		
	}
	
	public function has_method_access($method_item = "", $user_type = "" )
	{
		$class_item =  $this->router->fetch_class();
		$method_item =  $this->router->fetch_method();
		
		$user_type = $this->session->userdata('user_type');
		
		if(isset($this->site_user_settings[$user_type]))
			$user_settings = $this->site_user_settings[$user_type];
		else
			$user_settings = array();
		
		if(array_key_exists($user_type, $this->site_users ))
		{
			$method_access = $this->site_user_access [$user_type]['view']	 ;
			
			if($method_access['has_access'] == 'access_all')
			{
				return true;
			}
			else if($method_access['has_access'] == 'exclude'){
				if(!array_key_exists($class_item, $method_access ['all_items']) )
				{
					return true;
				}
			}
			else if($method_access['has_access'] == 'limited'){
				
				if(array_key_exists($class_item, $method_access ['all_items']) )
				{
					$method_items = $method_access['all_items'][$class_item];
					if(in_array($method_item, $method_items ))
						return true;
				}		
			}
		}
		return false;
		
	}
	
	public function has_widget_access($widget_item = "", $user_type = "" )
	{
		
		if($widget_item == "")
		{
			return false;
		}
		
		
		$user_type = $this->session->userdata('user_type');
		if(in_array($user_type, $this->site_users ))
		{
			if(isset($this->site_user_access [$user_type]['widget']	))
				$widget_access = $this->site_user_access [$user_type]['widget']	 ;
			else
				return false;
				
				
			if($widget_access['has_access'] == 'access_all')
			{
				return true;
			}else if($widget_access['has_access'] == 'limited'){
				
				if(in_array($widget_item, $widget_access ['all_items']))
				{
						return true;
				}		
			}
		}
		
		return false;
		
	}
	
	public function has_permission($item = "", $task = "", $user_type = "" )
	{
		
		
		$user_type = $this->session->userdata('user_type');
		if(in_array($user_type, $this->site_users ))
		{
			$access = $this->site_user_access [$user_type]['content']	 ;
			
			if($access['has_access'] == 'access_all')
			{
				return true;
			}else if($access['has_access'] == 'limited'){
				
				$all_items = $access['all_items'];
				if(array_key_exists($item,$all_items))
				{
					$current = $all_items[$item];
					if(in_array($task, $current))
						return true;
				}	
			}
		}
		
		return false;
		
	}
	
	public function get_default_status($item = "", $user_type = "" )
	{
		
		
		$user_type = $this->session->userdata('user_type');
		if(in_array($user_type, $this->site_users ))
		{
			$access = $this->site_user_access [$user_type]['content']	 ;
			
			if($access['default_status'] == 'publish_all')
			{
				return 'publish';
			}else if($access['default_status'] == 'limited'){
				
				$all_items = $access['statuses'];
				if(array_key_exists($item,$all_items))
				{
					$status = $all_items[$item];
					return $status;	
				}	
			}
		}
		
		return "draft";
		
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
	
	public function isLogin()	{
		$site_url = site_url();		
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		if(isset($logged_in) && $logged_in == TRUE 
		&& isset($sess_site_url) && $sess_site_url == $site_url)
		{
			
			return true;		

		}		
		else
		{
			$_SESSION['msg'] = '<p class="error_msg">Primero tienes que iniciar sesi�n para proceder.</p>';
			return false;
		}
	}
	
}
