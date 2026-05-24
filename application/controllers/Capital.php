<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Capital extends MY_Controller {

	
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
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/home_page";
		
		$this->load->view("$theme/header",$data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}
	
	public function manage_capital_received()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme');
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if(isset($_POST['add_capital']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('capital_amount', 'Capital Amount', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				
				$datai = array( 
								'payment_in' => $capital_amount,
								'payment_out' => 0,
								'payment_log' => 'Capital Amount Received.',
								'payment_date' => time(),
								'trans_type' => 'capital',
								'user_id' => $this->session->userdata('user_id')
								);
				$cap_acc_id = $this->Common_model->commonInsert('capital_account',$datai);
				
				foreach($cap_meta as $k=>$v)
				{
					if($k == 'received_date')
					{
						/*
						$date_explode = explode('/',$v);
						$v = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
						*/
						$v = $this->global_lib->get_timestamp_from_date($v);
					}
					if($k == 'branch')
					{
						$v = $this->DecryptClientId($v);
					}
					$datai = array( 
								'cap_acc_id' => $cap_acc_id,
								'meta_key' => $k,
								'meta_value' => $v
								);
					$this->Common_model->commonInsert('capital_meta',$datai);
				}
				
				$_SESSION['add_msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Capital Received Successfully.
							</div>
							';
				redirect('/capital/manage_capital_received','location');	
			
			
			}
		
		}
		
		if(isset($_POST['edit_capital']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('capital_amount', 'Capital Amount', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				$cap_acc_id = $this->DecryptClientId($capital_account_id);
				
				$datai = array( 
								'payment_in' => $capital_amount
								);
				$this->Common_model->commonUpdate('capital_account',$datai,'cap_acc_id',$cap_acc_id);
				
				
				foreach($cap_meta as $k=>$v)
				{
					
					if($k == 'received_date')
					{
						/*
						$date_explode = explode('/',$v);
						$v = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
						*/
						$v = $this->global_lib->get_timestamp_from_date($v);
					}
					if($k == 'branch')
					{
						$v = $this->DecryptClientId($v);
					}
					$this->global_lib->update_capital_meta($cap_acc_id,$k,$v);
				}
				
				$_SESSION['add_msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Capital Update Successfully.
							</div>
							';
				redirect('/capital/manage_capital_received','location');	
			
			
			}
		
		}
		
		if($this->session->userdata('user_type') != 'admin')
			$where2 = "and user_id = ".$this->session->userdata('user_id')."";
		else
			$where2 = "";
		
		$data['branch_list'] = $this->Common_model->commonQuery("
				select * from users where user_name != 'admin' $where2");
		
		if($this->session->userdata('user_type') != 'admin')
				$where = " and capital_account.user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
			
		$data['cap_acc_list'] = $this->Common_model->commonQuery("
				select capital_account.*,cm1.meta_value as person_name,
				cm2.meta_value as capital_date, cm3.meta_value as remarks,
				u.user_name as branch_name
				from capital_account
				
				left join capital_meta cm1 on cm1.cap_acc_id = capital_account.cap_acc_id
				and cm1.meta_key = 'person_name'
				
				left join capital_meta cm2 on cm2.cap_acc_id = capital_account.cap_acc_id
				and cm2.meta_key = 'received_date'
				
				left join capital_meta cm3 on cm3.cap_acc_id = capital_account.cap_acc_id
				and cm3.meta_key = 'remarks'
				
				left join capital_meta cm4 on cm4.cap_acc_id = capital_account.cap_acc_id
				and cm4.meta_key = 'branch'
				
				left join users as u on u.user_id = cm4.meta_value
				
				
				where capital_account.payment_in != 0 and capital_account.trans_type='capital'
				$where
				group by capital_account.cap_acc_id
				order by capital_account.cap_acc_id DESC");
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/capital/manage_capital_received";
		
		$data['page_title']= 'Manage Capital Received';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function manage_capital_return()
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
		
		if(isset($_POST['add_capital']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('capital_amount', 'Capital Amount', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				$datai = array( 
								'payment_in' => 0,
								'payment_out' => $capital_amount,
								'payment_log' => 'Capital Amount Return.',
								'payment_date' => time(),
								'trans_type' => 'capital',
								'user_id' => $this->session->userdata('user_id')
								);
				$cap_acc_id = $this->Common_model->commonInsert('capital_account',$datai);
				
				foreach($cap_meta as $k=>$v)
				{
					if($k == 'return_date')
					{
						/*
						$date_explode = explode('/',$v);
						$v = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
						*/
						$v = $this->global_lib->get_timestamp_from_date($v);
					}
					
					$datai = array( 
								'cap_acc_id' => $cap_acc_id,
								'meta_key' => $k,
								'meta_value' => $v
								);
					$this->Common_model->commonInsert('capital_meta',$datai);
				}
				
				$_SESSION['add_msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Capital Return Successfully.
							</div>
							';
				redirect('/capital/manage_capital_return','location');	
			
			
			}
		
		}
		
		if(isset($_POST['edit_capital']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('capital_amount', 'Capital Amount', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				$cap_acc_id = $this->DecryptClientId($capital_account_id);
				
				$datai = array( 
								'payment_out' => $capital_amount,
								);
				$this->Common_model->commonUpdate('capital_account',$datai,'cap_acc_id',$cap_acc_id);
				
				
				foreach($cap_meta as $k=>$v)
				{
					
					if($k == 'return_date')
					{
						/*
						$date_explode = explode('/',$v);
						$v = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
						*/
						$v = $this->global_lib->get_timestamp_from_date($v);
					}
					$this->global_lib->update_capital_meta($cap_acc_id,$k,$v);
				}
				
				$_SESSION['add_msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Capital Update Successfully.
							</div>
							';
				redirect('/capital/manage_capital_return','location');	
			
			
			}
		
		}
		
		if($this->session->userdata('user_type') != 'admin')
				$where = " and capital_account.user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
		
		$data['cap_acc_list'] = $this->Common_model->commonQuery("
				select capital_account.*,cm1.meta_value as person_name,
				cm2.meta_value as capital_date, cm3.meta_value as remarks
				
				from capital_account
				
				left join capital_meta cm1 on cm1.cap_acc_id = capital_account.cap_acc_id
				and cm1.meta_key = 'person_name'
				
				left join capital_meta cm2 on cm2.cap_acc_id = capital_account.cap_acc_id
				and cm2.meta_key = 'return_date'
				
				left join capital_meta cm3 on cm3.cap_acc_id = capital_account.cap_acc_id
				and cm3.meta_key = 'remarks'
				 
				where capital_account.payment_out != 0 and capital_account.trans_type='capital'
				$where				
				group by capital_account.cap_acc_id
				order by capital_account.cap_acc_id DESC");
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/capital/manage_capital_return";
		
		$data['page_title']= 'Manage Capital Return';
		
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
	
	public function delete($slug, $rowid)
	{
		
		
		
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='capital_account';
		$pid='cap_acc_id';
		$url='/capital/'.$slug;
		$fld='Capital Amount';
			   $this->Common_model->commonDelete('capital_meta',$rowid,$pid );
		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid );			
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								'.$rows.' '.$fld.' Deleted Successfully.
							</div>
							';
		redirect($url,'location','301');	
	}
	
	
	public function isLogin()	{
		$site_url = site_url();	
		/*
		$user_id = $this->session->userdata('user_id');
		if($user_id != 1)
		{
			redirect('/','location');
		} 
		*/
		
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
