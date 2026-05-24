<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Guarantor extends MY_Controller {

	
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
		
		if($this->session->userdata('user_type') != 'admin')
			$where = " where guarantors.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$data['query'] = $this->Common_model->commonQuery("select * from guarantors $where order by guarantor_name asc");	
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/guarantor/manage";
		
		$data['page_title']= 'Manage Guarantor';
		
		$this->load->view("$theme/header",$data);
		//$data['sidebar'] = 'sidebar-left';		

		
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
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if(isset($_POST['submit']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");
			
				
			$this->form_validation->set_rules('GuarantorName', 'Guarantor Name', 'trim|required');
			$this->form_validation->set_rules('GuarantorMobile', 'Guarantor Mobile', 'trim|required');
			
			//$this->form_validation->set_rules('post_meta[menu_pos]', 'Menu Position', 'trim|required');

			if ($this->form_validation->run() != FALSE)
			{
				//$post_slug = $page_title; 
				//$post_type = "page";					
				extract($_POST,EXTR_OVERWRITE);
				
				if(empty($user_id) || $user_id == 0)
				{	
					$_SESSION['msg'] = '<p class="error_msg">Session Expired.</p>';
					$_SESSION['logged_in'] = false;	
					$this->session->set_userdata('logged_in', false);
					redirect('/logins','location');
				}
				
				$datai = array( 
								'guarantor_name' => trim($GuarantorName),	
								'guarantor_mobile' => trim($GuarantorMobile),
								'guarantor_tconocerlo' => trim($GuarantorTconocerlo),		
								'guarantor_address' => trim($GuarantorAddress),	
								//'guarantor_acc_no' => '1729',//$page_desc,
								'entry_date' => time(),
								'current_status' => 'publish',//$page_status,
								'user_id' => $user_id,
								'guarantor_photo_proof' => $guarantor_photo_proof,
								'guarantor_id_proof' => $guarantor_id_proof
								);
							
				//print_r($datai);		
				
				$post_id=$this->Common_model->commonInsert('guarantors',$datai);
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Guarantor Added Successfully.
							</div>
							';
				redirect('/guarantor/manage','location');	
			
			
			}else
				redirect('/main','location');	
		
		}
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/guarantor/add_new";
		
		$data['page_title']= 'Add New Guarantor';
		
		$this->load->view("$theme/header",$data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}
	
	public function edit($g_id = NULL)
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
			
				
			$this->form_validation->set_rules('GuarantorName', 'Guarantor Name', 'trim|required');
			$this->form_validation->set_rules('GuarantorMobile', 'Guarantor Mobile', 'trim|required');
			
			//$this->form_validation->set_rules('post_meta[menu_pos]', 'Menu Position', 'trim|required');

			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				
				if(isset($_POST['submit']))
					$page_status = 'publish';
				else if(isset($_POST['draft']))
					$page_status = 'draft';
				else
					$page_status = 'draft';
				
				$gId = $this->DecryptClientId($guarantor_id);
				
				$datai = array( 
								'guarantor_name' => trim($GuarantorName),	
								'guarantor_mobile' => trim($GuarantorMobile),
								'guarantor_tconocerlo' => trim($GuarantorTconocerlo),		
								'guarantor_address' => trim($GuarantorAddress),	
								//'guarantor_acc_no' => '1729',//$page_desc,
								//'entry_date' => time(),
								'current_status' => $page_status,
								//'user_id' => $_SESSION['user_id'],
								'guarantor_photo_proof' => $guarantor_photo_proof,
								'guarantor_id_proof' => $guarantor_id_proof
								);
							
				//print_r($datai);		
				
				$post_id = $this->Common_model->commonUpdate('guarantors',$datai,'guarantor_ID',$gId);
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Guarantor Updated Successfully.
							</div>
							';
				redirect('/guarantor/manage','location');	
			
			
			}else
				redirect('/main','location');	
		
		}
		
		$data['guarantor_id'] = $g_id;
		$decId = $this->DecryptClientId($g_id);
		$cur_row = $data['query'] = $this->Common_model->commonQuery("select * from guarantors where guarantor_ID = $decId");	
		if($cur_row->num_rows() > 0)
		{
			$c_row = $cur_row->row();
			if($c_row->user_id != $this->session->userdata('user_id') &&
			$this->session->userdata('user_type') != 'admin')
			{
				redirect('/guarantor/manage','location');
			}
		}
		$data['theme']=$theme;
		
		$data['content'] = "$theme/guarantor/edit";
		
		$data['page_title']= 'Edit Guarantor';
		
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
			
		$tbl='guarantors';
		$pid='guarantor_ID';
		$url='/guarantor/manage/';	 	
		$fld='Guarantor';
		
		$options=array('where'=>array('guarantor_ID'=>$rowid));
		$data_result = $this->Common_model->commonSelect('guarantors',$options );	
		if($data_result->num_rows()>0)
		{
			foreach($data_result->result() as $row)
			{
				$photo_name = $row->guarantor_photo_proof;
				if(isset($photo_name) && !empty($photo_name))
				{
					if(file_exists('uploads/guarantor/'.$photo_name))
						unlink('uploads/guarantor/'.$photo_name);
				}
				$id_name = $row->guarantor_id_proof;
				if(isset($id_name) && !empty($id_name))
				{
					if(file_exists('uploads/guarantor/'.$id_name))
					unlink('uploads/guarantor/'.$id_name);
				}
			}					
		}

		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid );			
		
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								'.$rows.' '.$fld.' Deleted Successfully.
							</div>';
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
	
	
}
