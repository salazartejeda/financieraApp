<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Branch_ extends MY_Controller {

	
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
	
	public function manage()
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
		
		$data['query'] = $this->Common_model->commonQuery("SELECT * FROM branch");	
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/branch_/manage";
		
		$data['page_title']= 'Administrar Sucursales';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function add_new()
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
			
			$this->form_validation->set_rules('name_s', 'Branch Name', 'trim|required');		
			$this->form_validation->set_rules('dir_s', 'Branch Address', 'trim|required');	
            		
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				
				$entry_time = $this->global_lib->get_default_date();				
			
				$entry_date = $this->global_lib->get_timestamp_from_date($entry_time);
				
				$datai = array( 
								'nombre' => trim($name_s),
								'telefono' => trim($tel_s),								
								'id_responsable' => $usuario_list,
								'direccion' => trim($dir_s),
								//'user_type' => trim($User_t_list),
                                'fecha_registro' => $entry_date,
								'creado_por' => trim($user_id)
								
								);
							
				$this->Common_model->commonInsert('branch',$datai);
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Nueva Sucursal Agregada.
							</div>
							';
				redirect('/Branch_/manage','location');	
			
			
			}else
				redirect('/main','location');	
		
		}

		if($this->session->userdata('user_type') != 'admin')
			$where = " where clientes.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where");
				
		$data['theme']=$theme;
		$data['accion'] = "crear";
		
		$data['content'] = "$theme/branch_/form_branch";
		
		$data['page_title']= 'Nueva Sucursal ';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function edit($s_id = NULL)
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
			if($cambios == "Y")
			{
				$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
				<a href='#' class='close' title='Close'>
				<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");
				
				$this->form_validation->set_rules('name_s', 'Branch Name', 'trim|required');		
				$this->form_validation->set_rules('dir_s', 'Branch Address', 'trim|required');	

				$entry_time = $this->global_lib->get_default_date();
				if ($this->form_validation->run() != FALSE)
				{
					extract($_POST,EXTR_OVERWRITE);
										
										
					$sId = $this->DecryptClientId($s_id);
					//$entry_date = $this->global_lib->get_timestamp_from_date($entry_time);
					
					$datai = array( 
						'nombre' => trim($name_s),
						'telefono' => trim($tel_s),								
						'id_responsable' => $usuario_list,
						'direccion' => trim($dir_s)
						//'user_type' => trim($User_t_list),
						//'fecha_registro' => $entry_date,
						//'creado_por' => $user_id
																	
						);
					
					$result= $this->Common_model->commonUpdate('branch',$datai,'id_sucursal',$sId);
					
					$_SESSION['msg'] = '
								<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									
									Datos de '.$name_s.' se han actualizado.
							</div>
								';
					redirect('/branch_/manage','location');
				
					
				}else
					redirect('/main','location');	
			}else{
					$_SESSION['msg'] = '
								<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									
									No hubo modificaciones sucursal : '.$name_s.'
							</div>
								';
					redirect('/branch_/manage','location');

				}
		
		}
		if($this->session->userdata('user_type') != 'admin')
			$where = " where clientes.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$data['usuarios_list'] = $this->Common_model->commonQuery("select * from users $where");
		
		$data['s_id'] = $s_id;
		$decId = $this->DecryptClientId($s_id);
		$cur_row = $data['query'] = $this->Common_model->commonQuery("
				select * from branch where id_sucursal = $decId");	
		if($cur_row->num_rows() > 0)
		{
			$c_row = $cur_row->row();
			//if($c_row->user_id != $this->session->userdata('user_id') &&
			//$this->session->userdata('user_type') != 'admin')
			//{
				//redirect('/branch_/manage','location');
			//}
		}
		
		$data['theme']=$theme;
		$data['accion'] = "editar";
		
		$data['content'] = "$theme/branch_/form_branch";
		
		$data['page_title']= 'Editar Sucursal';
		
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
			
				
		return $data;
	}
	
	public function delete($rowid)
	{
			
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='branch';
		$pid='id_sucursal';
		$url='/branch_/manage/';
		$fld='Usuario';	

		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid );			
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
											Sucursal Eliminada.
							</div>
							';
		redirect($url,'location','301');
	}
	
	/*public function user_name_check($val)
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
	}*/	
	
	public function isLogin()	{
		$site_url = site_url();		
		/*if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == TRUE 
		&& isset($_SESSION['site_url']) && $_SESSION['site_url'] == $site_url 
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

	
}