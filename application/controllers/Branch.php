<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Branch extends MY_Controller {

	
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
		
		$data['query'] = $this->Common_model->commonQuery("
				select * from users where user_name != 'admin'
				order by user_name asc");	
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/branch/manage";
		
		$data['page_title']= 'Manage Branches';
		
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
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		date_default_timezone_set('Asia/Kolkata');
		/*$this->load->library('breadcrumbs');*/
		
		//print_r($_POST);
		
		if(isset($_POST['submit']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('UserName', 'User Name', 'trim|required|callback_user_name_check');
			$this->form_validation->set_rules('UserEmail', 'User Email', 'trim|required|valid_email|callback_user_email_check');
			$this->form_validation->set_rules('UserPassword', 'Password', 'trim|required');
			$this->form_validation->set_rules('UserRepeatPassword', 'Repeat Password', 'trim|required|matches[UserPassword]');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				
				$data = explode(' ',$UserName);
				$UserName = implode('_',$data);
				$datai = array( 
								'user_name' => trim($UserName),	
								'user_email' => trim($UserEmail),	
								'user_pass' => md5($UserPassword),
								'user_type' => 'user',
								'user_registered_date' => time(),
								'user_verified' => 'Y',
								'user_status' => 'Y',
								);
				
				$post_id=$this->Common_model->commonInsert('users',$datai);
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								User added Successfully.
							</div>
							';
				redirect('/branch/manage','location');	
			
			
			}
		
		}
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/branch/add_new";
		
		$data['page_title']= 'Add New Branch';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function edit($c_id = NULL)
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
			
				
			$this->form_validation->set_rules('CustomerName', 'Customer Name', 'trim|required');
			$this->form_validation->set_rules('CustomerMobile', 'Customer Mobile', 'trim|required');
			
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
				
				$cId = $this->DecryptClientId($customer_id);
				
				$datai = array( 
								'customer_name' => trim($CustomerName),	
								'customer_mobile' => trim($CustomerMobile),	
								'customer_address' => trim($CustomerAddress),	
								'current_status' => $page_status,
								'customer_photo_proof' => $customer_photo_proof,
								'customer_id_proof' => $customer_id_proof,
								'guarantor1' => $this->DecryptClientId($guarantor_1),
								'guarantor2' => $this->DecryptClientId($guarantor_2),
								);
				
				$post_id = $this->Common_model->commonUpdate('customers',$datai,'customer_ID',$cId);
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Customer Updated Successfully.
						  </div>
							';
				redirect('/customer/manage','location');	
			
			
			}else
				redirect('/main','location');	
		
		}
		
		$data['customer_id'] = $c_id;
		$decId = $this->DecryptClientId($c_id);
		$data['query'] = $this->Common_model->commonQuery("select * from customers where customer_ID = $decId");	
		$data['guarantors_list'] = $this->Common_model->commonQuery("select * from guarantors ");
		$data['theme']=$theme;
		
		$data['content'] = "$theme/customer/edit";
		
		$data['page_title']= 'Edit Branch';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function view($c_id = NULL)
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
		
		$data['theme']=$theme;
		$decId = $this->DecryptClientId($c_id);
		
		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID  
					where cst.customer_ID = $decId");	
		
		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					inner join customers cst on cst.customer_ID=loan_payments.customer_ID  
					where cst.customer_ID = $decId");
		
		$data['content'] = "$theme/customer/view";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function print_report($c_id = NULL)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		$this->load->library('Global_lib');
		
		$data['theme']=$theme;
		$decId = $this->DecryptClientId($c_id);
		
		$data['customer_detail'] = $this->Common_model->commonQuery("
					select * from customers 
					where customer_ID = $decId");
		
		$data['p_loan_list'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID  
					where loan_type='personal' and cst.customer_ID = $decId");	
		$data['total_loan'] = $data['p_loan_list']->num_rows();
		$this->load->view("$theme/customer/report_by_customer",$data);
		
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

		if($this->session->userdata('user_type') != 'admin')
		{	
			redirect('/','location');
		}
		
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
