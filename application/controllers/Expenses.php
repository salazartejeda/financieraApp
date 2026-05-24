<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Expenses extends MY_Controller {

	
	public function index()
	{
		if(!$this->isLogin())
		{
			
			redirect('/logins','location');
		}
		
		$data = $this->manage();
			

		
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
				$where = " where expenses.user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
		$data['query'] = $this->Common_model->commonQuery("
				select *
				
				from expenses
				
				
				$where
				
				order by exp_id DESC
				");	
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/expenses/manage";
		
		$data['page_title']= 'Manage Expenses';
		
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
		
		
		if(isset($_POST['submit']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('expenses_amount', 'Expenses Amount', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				$entry_time = time();
				/*
				$date_explode = explode('/',$cap_meta['expenses_date']);
				$pay_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$pay_date = $this->global_lib->get_timestamp_from_date($cap_meta['expenses_date']);
				
				$datai = array( 
								'pay_date' => $pay_date,
								'amount' => $expenses_amount,
								'entry_date' => $entry_time,
								'payment_mode' => $cap_meta['payment_mode'],
								'remarks' => $cap_meta['description'],
								'user_id' => $this->session->userdata('user_id')
								);
				$exp_id = $this->Common_model->commonInsert('expenses',$datai);
				
				
				if($cap_meta['payment_mode'] == 'cash')
				{
					$datai = array( 
									'payment_in' => 0,
									'payment_out' => $expenses_amount,
									'payment_log' => 'Expenses Return.',
									'payment_date' => $entry_time,
									'trans_type' => 'expenses',
									'user_id' => $this->session->userdata('user_id')
								);
					$cap_acc_id = $this->Common_model->commonInsert('capital_account',$datai);
					
					foreach($cap_meta as $k=>$v)
					{
						if($k == 'expenses_date')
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
					$datai = array( 
									'cap_acc_id' => $cap_acc_id,
									'meta_key' => 'exp_id',
									'meta_value' => $exp_id
									);
					$this->Common_model->commonInsert('capital_meta',$datai);
				}
				else
				{
					
					
					$datai = array( 
								'bb_mode' => 'withdrawl',	
								'branch' => '',	
								'transaction_mode' => $cap_meta['payment_mode'],	
								'account_no' => '',	
								'cheque_no' => '',	
								'pay_date' => $pay_date,	
								'amount' => $expenses_amount,	
								'bank_name' => '',	
								'remarks' => $cap_meta['description'],
								'entry_date' => $entry_time ,
								'user_id' => $this->session->userdata('user_id'),
								'trans_id' => $exp_id
								);
				
					$post_id=$this->Common_model->commonInsert('bank_book',$datai);
				}
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Expenses Added Successfully.
							</div>
							';
				redirect('/expenses/manage','location');	
			
			
			}
		
		}
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/expenses/add_new";
		$data['page_title']= 'Add New Expense';
		$this->load->view("$theme/header",$data);
		
	}
	
	public function edit($e_id = NULL)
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
			
				
			$this->form_validation->set_rules('expenses_amount', 'Expenses Amount', 'trim|required');
			
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				/*
				$date_explode = explode('/',$cap_meta['expenses_date']);
				$pay_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$pay_date = $this->global_lib->get_timestamp_from_date($cap_meta['expenses_date']);
				
				$cId = $this->DecryptClientId($cap_acc_id);
				
				$query = $this->Common_model->commonQuery("
					select * from expenses where exp_id = $cId
				");	
			   if($query->num_rows() > 0)
				{
					$row = $query->row();
					$payment_mode = $row->payment_mode;
					
					$datai = array( 
								'pay_date' => $pay_date,
								'amount' => $expenses_amount,
								'remarks' => $cap_meta['description'],
								);
					$this->Common_model->commonUpdate('expenses',$datai,'exp_id',$cId);
					
					if($payment_mode == 'cash')
					{
						$query1 = $this->Common_model->commonQuery("
							select * from capital_account cap
						inner join capital_meta cm on cap.cap_acc_id = cm.cap_acc_id
						and cm.meta_key = 'exp_id' and cm.meta_value = $cId
						");	
						if($query1->num_rows() > 0)
						{
							$row1 = $query1->row();
							$cap_acc_id = $row1->cap_acc_id;
							
							$datai = array( 
											'payment_out' => $expenses_amount
											);
							$this->Common_model->commonUpdate('capital_account',$datai,'cap_acc_id',$cap_acc_id);
							
							
							foreach($cap_meta as $k=>$v)
							{
								if($k == 'expenses_date')
								{
									/*
									$date_explode = explode('/',$v);
									$v = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
									*/
									$v = $this->global_lib->get_timestamp_from_date($v);
								}
								
								$this->global_lib->update_capital_meta($cap_acc_id,$k,$v);
								
							}
						}
						
					}
					else
					{
						$datai = array( 
								'pay_date' => $pay_date,	
								'amount' => $expenses_amount,	
								'remarks' => $cap_meta['description'],
								);
				
						$this->Common_model->commonUpdate('bank_book',$datai,'trans_id',$cId);
					}
				}
				
				
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Expences Updated Successfully.
						  </div>
							';
				redirect('/expenses/manage','location');	
			
			
			}else
				redirect('/main','location');	
		
		}
		
		$data['expenses_id'] = $e_id;
		$decId = $this->DecryptClientId($e_id);
		
		 $data['query'] = $this->Common_model->commonQuery("
			select amount as payment_out,exp_id as cap_acc_id,
						pay_date as expenses_date, 	remarks as description,
						payment_mode as payment_mode
						from expenses where exp_id = $decId
		");	
	   
		$data['theme']=$theme;
		
		$data['content'] = "$theme/expenses/edit";
		
		$data['page_title']= 'Edit Expense';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function invoice($e_id = NULL)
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
		
		$data['expenses_id'] = $e_id;
		$decId = $this->DecryptClientId($e_id);
		$expense_data = $this->Common_model->commonQuery("
				
				select amount as payment_out,
						pay_date as expenses_date, 	remarks as description,
						payment_mode as payment_mode
						from expenses where exp_id = $decId
		");	
		
		if($expense_data->num_rows() > 0)
		{
			$data['query'] = $expense_data->row();
		}
		
		$option_meta = $this->Common_model->commonQuery("select * from options ");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		$data['theme']=$theme;
		
		$data['page_title']= 'Expense Invoice';
		
		$this->load->view("$theme/expenses/invoice",$data);
		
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
			
		$tbl='expenses';
		$pid='exp_id';
		$url='/expenses/manage';
		$fld='Expences';
			
			   $query = $this->Common_model->commonQuery("
					select * from $tbl where $pid = $rowid
				");	
			   if($query->num_rows() > 0)
				{
					$row = $query->row();
					$payment_mode = $row->payment_mode;
					if($payment_mode == 'cash')
					{
						$query1 = $this->Common_model->commonQuery("
							select * from capital_account cap
						inner join capital_meta cm on cap.cap_acc_id = cm.cap_acc_id
						and cm.meta_key = 'exp_id' and cm.meta_value = $rowid
						");	
						if($query1->num_rows() > 0)
						{
							$row1 = $query1->row();
							$cap_acc_id = $row1->cap_acc_id;
							$this->Common_model->commonDelete('capital_account',$cap_acc_id,'cap_acc_id' );
							$this->Common_model->commonDelete('capital_meta',$cap_acc_id,'cap_acc_id' );
						}
						
					}
					else
					{
						$this->Common_model->commonDelete('bank_book',$rowid,'trans_id' );
					}
				}
			   
			   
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
		
		/*
		$user_id = $this->session->userdata('user_id');
		if($user_id != 1)
		{
			redirect('/','location');
		}*/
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
