<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Settings extends MY_Controller {

	
	public function index()
	{
		if(!$this->isLogin())
		{
			
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/home_page";
		
		$this->load->view("$theme/header",$data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}
	
	public function general_settings()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		if($this->session->userdata('user_type') != 'admin')
		{	
			redirect('/','location');
		}
		
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/
		
		//print_r($_POST);
		
		if(isset($_POST['submit']))
		{
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('options[company_title]', 'Company Title', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				if($this->session->userdata('user_type') != 'admin')
				{	
					redirect('/','location');
				}

				$options = isset($_POST['options']) && is_array($_POST['options']) ? $_POST['options'] : array();
				$options = $this->sanitize_general_options($options);
				$uploaded_options = $this->save_branding_uploads();
				if(!empty($uploaded_options))
					$options = array_merge($options, $uploaded_options);
				
				foreach($options as $key=>$value)
				{
					$this->global_lib->update_option($key, $value);
				}
				$this->sync_currency_language_options($options);
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								General Settings Update Successfully.
							</div>
							';
				redirect('/settings/general_settings','location');	
			
			
			}
		
		}
		
		$data['options_list'] = $this->Common_model->commonQuery("select * from options");	
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/settings/general_settings";
		
		$this->load->view("$theme/header",$data);
		
	}

	private function sanitize_general_options($options)
	{
		$allowed_keys = array(
			'company_title',
			'company_trade_name',
			'company_legal_name',
			'company_ruc',
			'company_address',
			'company_mob',
			'company_tel',
			'company_website',
			'company_email',
			'company_city',
			'company_country',
			'company_representative',
			'company_representative_title',
			'default_date_format',
			'app_display_name',
			'app_short_name',
			'currency',
			'currency_symbol',
			'currency_name',
			'currency_pos',
			'thousand_sep',
			'decimal_sep',
			'num_decimals',
			'document_footer_text',
			'contract_intro_text',
			'contract_collection_text'
		);

		$clean = array();
		foreach($allowed_keys as $key)
		{
			if(!array_key_exists($key, $options))
				continue;

			$value = $options[$key];
			if(is_array($value))
				continue;

			$clean[$key] = trim((string)$value);
		}

		if(isset($clean['default_date_format']) && !in_array($clean['default_date_format'], array('mm/dd/yyyy', 'dd/mm/yyyy')))
			$clean['default_date_format'] = 'dd/mm/yyyy';

		$currency_symbols = $this->config->item('currency_symbols');
		$current_currency = $this->global_lib->get_option('currency');
		if(empty($current_currency) || !is_array($currency_symbols) || !array_key_exists($current_currency, $currency_symbols))
			$current_currency = 'USD';

		if(!isset($clean['currency']) || !is_array($currency_symbols) || !array_key_exists($clean['currency'], $currency_symbols))
		{
			$posted_currency = isset($clean['currency']) ? strtolower($clean['currency']) : '';
			$clean['currency'] = (strpos($posted_currency, 'cordoba') !== false || strpos($posted_currency, 'córdoba') !== false) ? 'NIO' : $current_currency;
		}

		if(!isset($clean['currency_pos']) || !in_array($clean['currency_pos'], array('left', 'left_space', 'right', 'right_space')))
			$clean['currency_pos'] = 'left';

		if(!isset($clean['thousand_sep']) || strlen($clean['thousand_sep']) > 2)
			$clean['thousand_sep'] = ',';
		if(!isset($clean['decimal_sep']) || strlen($clean['decimal_sep']) > 2)
			$clean['decimal_sep'] = '.';

		$clean['num_decimals'] = isset($clean['num_decimals']) ? (int)$clean['num_decimals'] : 2;
		if($clean['num_decimals'] < 0)
			$clean['num_decimals'] = 0;
		if($clean['num_decimals'] > 4)
			$clean['num_decimals'] = 4;

		if(!isset($clean['currency_name']) || $clean['currency_name'] == '')
			$clean['currency_name'] = $clean['currency'];

		if(!isset($clean['currency_symbol']) || $clean['currency_symbol'] == '' || $clean['currency_symbol'] == $clean['currency_name'] || strlen($clean['currency_symbol']) > 10)
			$clean['currency_symbol'] = isset($currency_symbols[$clean['currency']]) ? html_entity_decode($currency_symbols[$clean['currency']], ENT_QUOTES, 'UTF-8') : '$';

		return $clean;
	}

	private function save_branding_uploads()
	{
		$uploaded_options = array();
		$upload_fields = array(
			'company_logo_file' => 'company_logo',
			'company_logo_login_file' => 'company_logo_login',
			'company_favicon_file' => 'company_favicon',
			'document_logo_file' => 'document_logo'
		);

		$upload_path = FCPATH.'uploads/branding/';
		if(!is_dir($upload_path))
			@mkdir($upload_path, 0755, true);

		foreach($upload_fields as $field => $option_key)
		{
			if(!isset($_FILES[$field]) || empty($_FILES[$field]['name']))
				continue;

			$extension = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
			if(!in_array($extension, array('jpg','jpeg','png','gif','ico','webp')))
				continue;

			$file_name = $option_key.'_'.date('YmdHis').'.'.$extension;
			$destination = $upload_path.$file_name;

			if(move_uploaded_file($_FILES[$field]['tmp_name'], $destination))
				$uploaded_options[$option_key] = 'uploads/branding/'.$file_name;
		}

		return $uploaded_options;
	}

	private function sync_currency_language_options($options)
	{
		if(!isset($options['currency']))
			return;

		$site_language = $this->global_lib->get_option('site_language');
		$site_language_array = json_decode($site_language, true);

		if(!is_array($site_language_array) || empty($site_language_array))
		{
			$site_language_array = array(
				1 => array(
					'language' => 'English~en',
					'timezone' => 'America/Tegucigalpa',
					'direction' => 'ltr',
					'status' => 'enable'
				)
			);
		}

		foreach($site_language_array as $key => $language_settings)
		{
			$site_language_array[$key]['currency'] = isset($options['currency']) ? $options['currency'] : 'USD';
			$site_language_array[$key]['currency_pos'] = isset($options['currency_pos']) ? $options['currency_pos'] : 'left';
			$site_language_array[$key]['thousand_sep'] = isset($options['thousand_sep']) ? $options['thousand_sep'] : ',';
			$site_language_array[$key]['decimal_sep'] = isset($options['decimal_sep']) ? $options['decimal_sep'] : '.';
			$site_language_array[$key]['num_decimals'] = isset($options['num_decimals']) ? $options['num_decimals'] : '2';
			break;
		}

		$this->global_lib->update_option('site_language', json_encode($site_language_array));
	}
	
	
	public function change_password()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/
		
		//print_r($_POST);
		
		if(isset($_POST['submit']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('password', 'Password', 'trim|required');
			$this->form_validation->set_rules('repeat_password', 'Repeat Password', 'trim|required|matches[password]');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				
				
				$datai = array( 
								'user_pass' => md5($password),
								);
				
				
				$this->Common_model->commonUpdate('users',$datai,'user_id',$this->session->userdata('user_id'));
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Password Change Successfully.
							</div>
							';
				redirect('/settings/change_password','location');	
			
			
			}
		
		}
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/settings/change_password";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function site_languages()
	{
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		
		$data = $this->global_lib->uri_check();
		
		$data['languages'] = $CI->config->item('languages') ;
		$data['currency_symbols'] = $CI->config->item('currency_symbols') ;
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if(isset($_POST['submit']))
		{
			
				
				extract($_POST,EXTR_OVERWRITE);
				
				
				$msg_text = '';
				
				foreach($_POST as $k=>$v)
				{
					$_POST[$k] = $this->security->xss_clean($v);
					$_POST[$k] = str_replace('[removed]','',$_POST[$k]);
				}
				
				
				if(isset($options) && isset($options['site_language']) && !empty($options['site_language']))
				{
					$site_language = $this->global_lib->get_option('site_language');
					$site_language_array = json_decode($site_language,true);
					
					
					foreach($options['site_language'] as $k=>$v)
					{
						if(!isset($v['language'])) continue;
						$lang_exp = explode('~',$v['language']);
						$lang_name = $lang_exp[0];
						$lang_code = $lang_exp[1];
						$lang_slug = $this->global_lib->get_slug($lang_name,'_');
						
						if(isset($options['default_language']) && $v['language'] == $options['default_language'] && 
						$v['status'] == 'disable')
						{
							$options['site_language'][$k]['status'] = 'enable';
							$msg_text = '
							<div class="alert alert-danger alert-dismissable"  style="margin-top:10px; margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								'.mlx_get_lang("You cann't Disable Default Language").'
							</div>
							';
						}
						
						foreach($site_language_array as $slak=>$slav)
						{
							if(!isset($slav['language'])) continue;
							if($slav['language'] == $v['language'])
								unset($site_language_array[$slak]);
						}
						
						$sql_result = $this->Common_model->commonQuery("SHOW COLUMNS FROM languages LIKE '$lang_slug'");
						if($sql_result->num_rows() == 0)
						{
							$this->Common_model->commonQuery("ALTER TABLE languages
							ADD COLUMN $lang_slug VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT ''");
						}
						
						if(!is_dir("application/language"))
						{
							mkdir("application/language",0777);
						}
									
						if(!is_dir("application/language/$lang_slug"))
						{
							mkdir("application/language/$lang_slug",0777);
						}
						if(file_exists("application/language/$lang_slug/".$lang_slug."_lang.php"))
						{
							if($lang_slug != 'english' && isset($remove_old_lang) && $remove_old_lang == 'Y')
							{
								unlink("application/language/$lang_slug/".$lang_slug."_lang.php");
							}
						}
						
						$fp = fopen("application/language/$lang_slug/".$lang_slug."_lang.php","wb");
						if($fp)
						{
							$output = "<?php \n\n";
							$keyword_result = $this->Common_model->commonQuery("select keyword,$lang_slug from languages where lang_for = 'back'
												order by lang_id DESC");
						   if($keyword_result->num_rows() > 0) 
						   { 
								foreach($keyword_result->result() as $row)
								{
									$output .= '$lang'."['".addslashes($row->keyword)."'] = '".addslashes($row->$lang_slug)."';\n";
								}
						   }
							fwrite($fp,$output);
							fclose($fp);
						}
						
						if($lang_slug != 'english')
						{
							$eng_lang_slug = 'english';
							$fp = fopen("application/language/$eng_lang_slug/".$eng_lang_slug."_lang.php","wb");
							if($fp)
							{
								$output = "<?php \n\n";
								$keyword_result = $this->Common_model->commonQuery("select keyword,$eng_lang_slug from languages where lang_for = 'back'
													order by lang_id DESC");
							   if($keyword_result->num_rows() > 0) 
							   { 
									foreach($keyword_result->result() as $row)
									{
										$output .= '$lang'."['".addslashes($row->keyword)."'] = '".addslashes($row->$eng_lang_slug)."';\n";
									}
							   }
								fwrite($fp,$output);
								fclose($fp);
							}
						}
					}
					
					
					if(isset($site_language_array) && !empty($site_language_array) && isset($remove_old_lang) && $remove_old_lang == 'Y')
					{
						foreach($site_language_array as $k=>$v)
						{
							if(!isset($v['language'])) continue;
							$lang_exp = explode('~',$v['language']);
							$lang_name = $lang_exp[0];
							$lang_code = $lang_exp[1];
							$lang_slug = $this->global_lib->get_slug($lang_name,'_');
							if($lang_slug != 'english')
							{
								$sql_result = $this->Common_model->commonQuery("SHOW COLUMNS FROM languages LIKE '$lang_slug'");
								if($sql_result->num_rows() > 0)
								{
									$this->Common_model->commonQuery("ALTER TABLE `languages` DROP `$lang_slug`"); 
								}
								$this->Common_model->commonDelete('options_lang_details',$lang_code,'language' );
								
								
								if(is_dir("application/language/$lang_slug") )
								{
									array_map('unlink', glob("application/language/$lang_slug/*.*"));
									rmdir("application/language/$lang_slug");
								}
								
							}
						}
					}
				}
				
				
				foreach($options as $k=>$v)
				{
					if($k == 'site_language')
						$val = json_encode($v);
					else
						$val = $v;
					$this->global_lib->update_option($k,$val);
				}
				
				if($msg_text == '')
				{
					$msg_text = '
					<div class="alert alert-success alert-dismissable"  >
						<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
						'.mlx_get_lang("Site Language Updated Successfully").'
					</div>
					';
				}
				
				$_SESSION['msg'] = $msg_text;
				redirect('/settings/site_languages','location');	
		}
		
		$data['site_language'] = $this->global_lib->get_option('site_language');
		$data['enable_multi_language'] = $this->global_lib->get_option('enable_multi_language');
		$data['default_language'] = $this->global_lib->get_option('default_language');
		$data['theme']=$theme;
		
		$data['content'] = "$theme/settings/site_languages";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function admin_keyword_settings()
	{
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		
		
		$data = $this->global_lib->uri_check();
		
		$data['languages'] = $CI->config->item('languages') ;
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if(isset($_POST['lang_update']))
		{
			extract($_POST);
			foreach($_POST as $k=>$v)
			{
				$_POST[$k] = $this->security->xss_clean($v);
				$_POST[$k] = str_replace('[removed]','',$_POST[$k]);
			}

			if(isset($lang_ids) && !empty($lang_ids))
			{
				foreach($lang_ids as $k=>$v)
				{
					$datai = array($lang_slug => addslashes($v));
					$this->Common_model->commonUpdate('languages',$datai,'lang_id',$k);
				}
			}
			
			$site_language = $this->global_lib->get_option('site_language');
			$site_language_array = json_decode($site_language,true);
			foreach($site_language_array as $k=>$v)
			{
				$lang_exp = explode('~',$v['language']);
				$lang_name = $lang_exp[0];
				$lang_code = $lang_exp[1];
				$lang_slug = $this->global_lib->get_slug($lang_name,'_');
				
				if(!is_dir("application/language"))
				{
					mkdir("application/language",0777);
				}
							
				if(!is_dir("application/language/$lang_slug"))
				{
					mkdir("application/language/$lang_slug",0777);
				}
				
				if(file_exists("application/language/$lang_slug/".$lang_slug."_lang.php"))
				{
					if($lang_slug!='english')
						unlink("application/language/$lang_slug/".$lang_slug."_lang.php");
				}
				
				$fp = fopen("application/language/$lang_slug/".$lang_slug."_lang.php","wb");
				if($fp)
				{
					$output = "<?php \n\n";
					$keyword_result = $this->Common_model->commonQuery("select keyword,$lang_slug from languages where lang_for = 'back'
										order by lang_id DESC");
				   if($keyword_result->num_rows() > 0) 
				   { 
						foreach($keyword_result->result() as $row)
						{
							$output .= '$lang'."['".addslashes($row->keyword)."'] = '".addslashes($row->$lang_slug)."';\n";
						}
				   }
					fwrite($fp,$output);
					fclose($fp);
				}
				
				
			}
			
			$_SESSION['msg'] = '
						<div class="alert alert-success alert-dismissable" >
							<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
							'.mlx_get_lang("Website Language Updated Successfully").'
						</div>
						';
			redirect('/settings/admin_keyword_settings','location');	
		}
		
		$key = 'site_language';
		$data['site_language'] = $this->global_lib->get_option($key);
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/settings/admin_keyword_settings";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function manage_admin_keywords()
	{
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if(isset($_POST['submit']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" >
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('keyword', 'Keyword', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					$_POST[$k] = $this->security->xss_clean($v);
					$_POST[$k] = str_replace('[removed]','',$_POST[$k]);
				}

				
				$query = $this->Common_model->commonQuery("select keyword from languages where keyword = '$keyword' and lang_for = 'back'");			
				if($query->num_rows() > 0)
				{
					$_SESSION['msg'] = '
							<div class="alert alert-danger alert-dismissable" >
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								'.mlx_get_lang("Keyword Already Exists").'
							</div>
							';
					redirect('/settings/manage_admin_keywords','location');		
				}
				else
				{
					$datai = array( 'keyword' => $keyword, 'lang_for' => 'back');
					$this->Common_model->commonInsert('languages',$datai);
				}
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" >
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								'.mlx_get_lang("Website Keyword Updated Successfully").'
							</div>
							';
				redirect('/settings/manage_admin_keywords','location');	
			
			
			}
		
		}
		
		$data['website_keywords'] = $this->Common_model->commonQuery("select keyword,lang_id from languages where lang_for = 'back' order by lang_id DESC ");
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/settings/manage_admin_keywords";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function import_admin_keywords()
	{
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		
		
		$this->load->helper('directory');
		$map = directory_map(FCPATH.'application/language/import-language-files');
		$data['lang_file_list'] = $map;
		$data['theme']=$theme;
		
		$data['site_language'] = $this->global_lib->get_option('site_language');
		
		$data['content'] = "$theme/settings/import_admin_keywords";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function export_admin_keywords()
	{
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		
		$data['theme']=$theme;
		
		$data['site_language'] = $this->global_lib->get_option('site_language');
		
		$data['content'] = "$theme/settings/export_admin_keywords";
		
		$this->load->view("$theme/header",$data);
		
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
	
	

	public function uri_check()
	{
		
		$str=uri_string();
		$strs=explode("/",$str);
//		print_r($strs);
		$data['class']='main';
		//echo $strs[1];
		if( isset($strs[1]))   
		{
			$data['func']=$strs[1]; 
			switch ($strs[1])
			{
				case 'home': 
				$data['class']='home';break;
				
			}	
		}
		else {
			$data['func']='home';
			$data['class']='home';
		}	
			
		
		
		//$data1=$this->getSEOfields();
		//$data = array_merge($data,$data1);
		
		return $data;
	}
	
	public function delete($rowid)
	{
		
		
		
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='users';
		$pid='user_id';
		$url='/branch/manage/';	 	
		$fld='Branch';
		
		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid );			
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								<h4>	<i class="icon fa fa-check"></i> Success!</h4>
								'.$rows.' '.$fld.' Deleted Successfully.
							</div>
							';
		redirect($url,'location','301');	
	}
	
	public function user_name_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options=array('where'=>array('user_name'=>$val));
		$user_exsist=$this->Common_model->commonSelect('users',$options);
		//echo $user_exsist->num_rows();die;
		if($user_exsist->num_rows() > 0 )
		{
			$this->form_validation->set_message('user_name_check', ' %s already exsist');
			return FALSE;
		}	
		else
		{	return TRUE;		}
	}
	
	public function user_email_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options=array('where'=>array('user_email'=>$val));
		$user_exsist=$this->Common_model->commonSelect('users',$options);
		//echo $user_exsist->num_rows();die;
		if($user_exsist->num_rows() > 0 )
		{
			$this->form_validation->set_message('user_email_check', ' %s already exsist');
			return FALSE;
		}	
		else
		{	return TRUE;		}
	}	
	
	public function isLogin()	{
		$site_url = site_url();		
		/*if(
		isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == TRUE 
		&& isset($_SESSION['site_url']) 
		&& $_SESSION['site_url'] == $site_url 
		)*/
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		if(isset($logged_in) && $logged_in == TRUE 
		&& isset($sess_site_url) && $sess_site_url == $site_url)
		{
			
			return true;		

		}		
		else
		{
			$_SESSION['msg'] = '<p class="error_msg">Primero tienes que iniciar sesión para proceder.</p>';
			return false;
		}
	}

	//Codigo validar Feriado
	public function manageferiado()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/
		
		/*if($this->session->userdata('user_type') != 'admin')
			$where = " where customers.asignado = ".$this->session->userdata('user_id')." ";
		else
			$where = "";*/
		
		$data['query'] = $this->Common_model->commonQuery("SELECT * FROM feriado ORDER by `id_feriado` asc");
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/settings/manageFeriado";
		
		$data['page_title']= 'Administrar Feriados';
		
		$this->load->view("$theme/header",$data);
	}

	public function add_feriado()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');	
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		
		if(isset($_POST['submit']) || isset($_POST['draft']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");			
			
			$this->form_validation->set_rules('fe_feriado', 'fe_feriado', 'trim|required');
			
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);				
				
				$entry_time = $this->global_lib->get_default_date();			
				$entry_date = $this->global_lib->get_timestamp_from_date($entry_time);
				$fecha_feriado = $this->global_lib->get_timestamp_from_date($fe_feriado);
				
				$datai = array( 
								'user' => $user,
								'fecha' => $fecha_feriado,
								'comentario' => trim($comentario),
								'fe_registro' => $entry_date
								);
							
				$idCod = $this->Common_model->commonInsert('feriado',$datai);
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Dia Feriado Agregado.
							</div>
							';
				redirect('/settings/manageFeriado','location');	
			
			
			}else
				redirect('/main','location');	
		
		}

		if($this->session->userdata('user_type') != 'admin')
			$where = " where clientes.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$data['sucursal_list'] = $this->Common_model->commonQuery("select * from branch $where");
				
		$data['theme']=$theme;
		$data['accion'] = "crear";
		
		$data['content'] = "$theme/settings/form_feriado";
		
		$data['page_title']= 'Crear Dia Feriado';
		
		$this->load->view("$theme/header",$data);
		
	}
	public function deleteFeriado($rowid)
	{	
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='feriado';		
		$pid='id_feriado';
		$url='/settings/manageFeriado/';		

		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid);		
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
											Dia Feriado Eliminado
							</div>
							';
		redirect($url,'location','301');
	}

}
