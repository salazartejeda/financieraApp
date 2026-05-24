<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bank_book extends MY_Controller {

	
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
	
	
	
	
	public function manage_bank_deposits()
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
			
			$this->form_validation->set_rules('account_no', 'Account No.', 'trim|required');
			//$this->form_validation->set_rules('cheque_no', 'Cheque/DD No.', 'trim|required');
			$this->form_validation->set_rules('amount', 'Amount', 'trim|required');
			$this->form_validation->set_rules('bank_name', 'Bank Name', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				//$data = explode(' ',$UserName);
				//$UserName = implode('_',$data);
				$entry_time = time();
				/*
				$date_explode = explode('/',$pay_date);
				$pay_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$pay_date = $this->global_lib->get_timestamp_from_date($pay_date);
				
				$datai = array( 
								'bb_mode' => 'deposit',	
								'branch' => $this->DecryptClientId($branch),	
								'transaction_mode' => $transaction_mode,	
								'account_no' => $account_no,	
								'cheque_no' => $cheque_no,	
								'pay_date' => $pay_date,	
								'amount' => $amount,	
								'bank_name' => $bank_name,	
								'remarks' => $remarks,
								'entry_date' => $entry_time ,
								'user_id' => $this->session->userdata('user_id'),
								'loan_id' => 0,
								'trans_id' => 0
								);
				
				$post_id=$this->Common_model->commonInsert('bank_book',$datai);
				
				/*
					when deposite money to bank, deduct  from cash [capital_account]
				*/
				
				
				/*if($transaction_mode == 'cash' )
				{
				 $datai = array( 
							'loan_id' => 0,
							'payment_in' => $amount,
							'payment_out' => 0,
							'payment_log' => 'Bank Deposited',
							'payment_date' => $entry_time,
							'trans_type' => 'capital',
							'transaction' => '',
							'user_id' => $this->session->userdata('user_id')
					);
					$this->Common_model->commonInsert('capital_account',$datai);
				}*/
				
				
				
				
				
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								'.mlx_get_lang("Deposit Entry Added Successfully").'
							</div>
							';
				redirect('/bank_book/manage_bank_deposits','location');	
			
			
			}
		
		}
		
		if(isset($_POST['edit_entry']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('account_no', 'Account No.', 'trim|required');
			//$this->form_validation->set_rules('cheque_no', 'Cheque/DD No.', 'trim|required');
			$this->form_validation->set_rules('amount', 'Amount', 'trim|required');
			$this->form_validation->set_rules('bank_name', 'Bank Name', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				$bank_book_id = $this->DecryptClientId($bank_book_id);
				
				/*
				$date_explode = explode('/',$pay_date);
				$pay_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$pay_date = $this->global_lib->get_timestamp_from_date($pay_date);
				
				$datai = array( 
								'branch' => $this->DecryptClientId($branch),	
								'transaction_mode' => $transaction_mode,	
								'account_no' => $account_no,	
								'cheque_no' => $cheque_no,	
								'pay_date' => $pay_date,	
								'amount' => $amount,	
								'bank_name' => $bank_name,	
								'remarks' => $remarks,
								);
				
				$this->Common_model->commonUpdate('bank_book',$datai,'bb_id',$bank_book_id);
				
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								'.mlx_get_lang("Deposit Entry Updated Successfully").'
							</div>
							';
				redirect('/bank_book/manage_bank_deposits','location');	
			
			
			}
		
		}
		
		if($this->session->userdata('user_type') != 'admin')
			$query = "select * from users where user_type = 'user' and user_id = ".$this->session->userdata('user_id')." ";
		else
			$query = "select * from users where user_type = 'user' ";
		$data['branches'] = $this->Common_model->commonQuery($query);
		
		if($this->session->userdata('user_type') != 'admin')
			$where = " and bb.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$query = "select bb.* , users.user_name as branch_name , u2.user_name as entry_by from bank_book as bb
		inner join users on users.user_id = bb.branch
		inner join users u2 on u2.user_id = bb.user_id
		where bb_mode='deposit' $where
		order by bb.bb_id DESC";
		$data['query'] = $this->Common_model->commonQuery($query);
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/bank_book/manage_bank_deposits";
		
		$data['page_title']= mlx_get_lang("Manage Bank Deposits");
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function manage_bank_withdrawls()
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
			
			$this->form_validation->set_rules('account_no', 'Account No.', 'trim|required');
			//$this->form_validation->set_rules('cheque_no', 'Cheque/DD No.', 'trim|required');
			$this->form_validation->set_rules('amount', 'Amount', 'trim|required');
			$this->form_validation->set_rules('bank_name', 'Bank Name', 'trim|required');
			
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				$entry_time = time();
				/*
				$date_explode = explode('/',$pay_date);
				$pay_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$pay_date = $this->global_lib->get_timestamp_from_date($pay_date);
				$datai = array( 
								'bb_mode' => 'withdrawl',	
								'branch' => $this->DecryptClientId($branch),	
								'transaction_mode' => $transaction_mode,	
								'account_no' => $account_no,	
								'cheque_no' => $cheque_no,	
								'pay_date' => $pay_date,	
								'amount' => $amount,	
								'bank_name' => $bank_name,	
								'remarks' => $remarks,
								'entry_date' => $entry_time,
								'user_id' => $this->session->userdata('user_id'),
								'loan_id' => 0,
								'trans_id' => 0
								);
				
				$post_id=$this->Common_model->commonInsert('bank_book',$datai);
				
				if($transaction_mode == 'cash' )
				{
				 $datai = array( 
							'loan_id' => 0,
							'payment_in' => $amount,
							'payment_out' => 0,
							'payment_log' => 'Bank Withdrawl',
							'payment_date' => $entry_time,
							'trans_type' => 'capital',
							'transaction' => '',
							'user_id' => $this->session->userdata('user_id')
					);
					$this->Common_model->commonInsert('capital_account',$datai);
				}
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								'.mlx_get_lang("Withdrawl Entry Added Successfully").'
							</div>
							';
				redirect('/bank_book/manage_bank_withdrawls','location');	
			}
		}
		
		if(isset($_POST['edit_entry']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="box-body"><div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				', "</div></div>");
			
			$this->form_validation->set_rules('account_no', 'Account No.', 'trim|required');
			//$this->form_validation->set_rules('cheque_no', 'Cheque/DD No.', 'trim|required');
			$this->form_validation->set_rules('amount', 'Amount', 'trim|required');
			$this->form_validation->set_rules('bank_name', 'Bank Name', 'trim|required');
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				$bank_book_id = $this->DecryptClientId($bank_book_id);
				/*
				$date_explode = explode('/',$pay_date);
				$pay_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$pay_date = $this->global_lib->get_timestamp_from_date($pay_date);
				
				$datai = array( 
								'branch' => $this->DecryptClientId($branch),	
								'transaction_mode' => $transaction_mode,	
								'account_no' => $account_no,	
								'cheque_no' => $cheque_no,	
								'pay_date' => $pay_date,	
								'amount' => $amount,	
								'bank_name' => $bank_name,	
								'remarks' => $remarks,
								);
				
				$this->Common_model->commonUpdate('bank_book',$datai,'bb_id',$bank_book_id);
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								'.mlx_get_lang("Deposit Entry Updated Successfully").'
							</div>
							';
				redirect('/bank_book/manage_bank_withdrawls','location');	
			
			
			}
		
		}
		
		if($this->session->userdata('user_type') != 'admin')
			$query = "select * from users where user_type = 'user' and user_id = ".$this->session->userdata('user_id')." ";
		else
			$query = "select * from users where user_type = 'user' ";
		
		$data['branches'] = $this->Common_model->commonQuery($query);
		
		if($this->session->userdata('user_type') != 'admin')
			$where = " and bb.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$query = "select bb.* , users.user_name as branch_name , u2.user_name as entry_by from bank_book as bb
				left join users on users.user_id = bb.branch
				left join users u2 on u2.user_id = bb.user_id
				where bb_mode='withdrawl' $where
				order by bb.bb_id DESC";
		$data['query'] = $this->Common_model->commonQuery($query);
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/bank_book/manage_bank_withdrawls";
		
		$data['page_title']= mlx_get_lang("Manage Bank Withdrawls");
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function invoice($e_id = NULL)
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
		
		$data['bank_deposit_id'] = $e_id;
		$decId = $this->DecryptClientId($e_id);
		
		if($this->session->userdata('user_type') != 'admin')
			$where = " and bb.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		
		$bank_data = $this->Common_model->commonQuery("select bb.* , users.user_name as branch_name , u2.user_name as entry_by from bank_book as bb
		inner join users on users.user_id = bb.branch
		inner join users u2 on u2.user_id = bb.user_id
		where bb_mode='deposit' and bb_id = $decId $where
		");	
		
		if($bank_data->num_rows() > 0)
		{
			$data['query'] = $bank_data->row();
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
		
		$this->load->view("$theme/bank_book/bank_deposit_invoice",$data);
		
	}
	
	public function ledger()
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
		
		$has_default_state = false;
		
		if(isset($_POST['submit']))
		{
			$data['current_date'] = $_POST['date_range'];
			$date_range = $_POST['date_range'];
			$date_explode = explode('-',$date_range);
			
			$s_date = trim($date_explode[0]);
			/*
			$s_date_explode = explode('/',$s_date);
			$start_date = mktime(0,0,0,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
			*/
			$start_date = $this->global_lib->get_timestamp_from_date($s_date);
			
			$e_date = trim($date_explode[1]);
			/*
			$e_date_explode = explode('/',$e_date);
			$end_date = mktime(23,59,59,$e_date_explode[0],$e_date_explode[1],$e_date_explode[2]);
			*/
			$end_date = $this->global_lib->get_timestamp_from_date($e_date);
			
			if($this->session->userdata('user_type') != 'admin')
				$where = " and user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
			
			if(isset($_POST['account_no']) && $_POST['account_no'] != 0)
			{
				$where2 = " and account_no = '".$_POST['account_no']."' ";
				$account_result = $this->Common_model->commonQuery("
					select *
					from bank_book where account_no = '".$_POST['account_no']."'
				");
				$data['account_detail'] = $account_result->row();
			}
			else
				$where2 = "";
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as deposite
				from bank_book 
				where entry_date < $start_date $where  and bb_mode = 'deposit'");
			$total_deposite = $capital_amount_row->row();
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as withdrawl
				from bank_book 
				where entry_date < $start_date $where  and bb_mode = 'withdrawl'");
			$total_withdrawl = $capital_amount_row->row();
			
			$data['opening_balance'] = ($total_deposite->deposite - $total_withdrawl->withdrawl);
			
			$data['bank_entries'] = $this->Common_model->commonQuery("
				select *
				from bank_book
				where entry_date between '".$start_date."' and '".$end_date."'
				$where $where2
			");
			
		}
		else
		{
			/*
			$s_date_explode = explode('/',date('d/m/Y',time()));
			$start_date = mktime(00,00,00,$s_date_explode[1],$s_date_explode[0],$s_date_explode[2]);
			$end_date = mktime(23,59,59,$s_date_explode[1],$s_date_explode[0],$s_date_explode[2]);
			*/
			
			$start_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('',time()),'start');
			$end_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('',time()),'end');
			
			if($this->session->userdata('user_type') != 'admin')
				$where = " and user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as deposite
				from bank_book 
				where entry_date < $start_date $where and bb_mode = 'deposit'");
			$total_deposite = $capital_amount_row->row();
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as withdrawl
				from bank_book 
				where entry_date < $start_date $where and bb_mode = 'withdrawl'");
			$total_withdrawl = $capital_amount_row->row();
			
			$data['opening_balance'] = ($total_deposite->deposite - $total_withdrawl->withdrawl);
			
			$data['bank_entries'] = $this->Common_model->commonQuery("
				select *
				from bank_book
				where entry_date between '".$start_date."' and '".$end_date."'
				$where
			");
			
			
			
		}
		
		
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/bank_book/ledger";
		
		$query = "select distinct(account_no) from bank_book";
		$data['account_no'] = $this->Common_model->commonQuery($query);
		
		$data['page_title']= mlx_get_lang("Bank Book Ledger");
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function bank_sheet()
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
		//$decId = $this->DecryptClientId($l_id);
		//where loans.loan_id = $decId
		
		$has_default_state = false;
		
		if(isset($_POST['submit']))
		{
			$data['current_date'] = $_POST['date_range'];
			$date_range = $_POST['date_range'];
			$date_explode = explode('-',$date_range);
			
			$s_date = trim($date_explode[0]);
			/*
			$s_date_explode = explode('/',$s_date);
			$start_date = mktime(0,0,0,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
			*/
			$start_date = $this->global_lib->get_timestamp_from_date($s_date);
			
			$e_date = trim($date_explode[1]);
			/*
			$e_date_explode = explode('/',$e_date);
			$end_date = mktime(23,59,59,$e_date_explode[0],$e_date_explode[1],$e_date_explode[2]);
			*/
			$end_date = $this->global_lib->get_timestamp_from_date($e_date,'end');
			
			if($this->session->userdata('user_type') != 'admin')
				$where = " and user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
			
			if(isset($_POST['account_no']) && $_POST['account_no'] != 0)
			{
				$where2 = " and account_no = '".$_POST['account_no']."' ";
			}
			else
				$where2 = "";
			
			if(isset($_POST['branch']) && $_POST['branch'] != 0)
			{
				$where3 = " and branch = '".$_POST['branch']."' ";
			}
			else
				$where3 = "";
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as deposite
				from bank_book 
				where pay_date < $start_date $where  and bb_mode = 'deposit'");
			$total_deposite = $capital_amount_row->row();
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as withdrawl
				from bank_book 
				where pay_date < $start_date $where  and bb_mode = 'withdrawl'");
			$total_withdrawl = $capital_amount_row->row();
			
			$data['opening_balance'] = ($total_deposite->deposite - $total_withdrawl->withdrawl);
			
			$data['bank_entries'] = $this->Common_model->commonQuery("
				select *
				from bank_book
				where pay_date between '".$start_date."' and '".$end_date."'
				$where $where2 $where3
			");
			
		}
		else
		{
			/*
			$s_date_explode = explode('/',date('d/m/Y',time()));
			$start_date = mktime(00,00,00,$s_date_explode[1],$s_date_explode[0],$s_date_explode[2]);
			$end_date = mktime(23,59,59,$s_date_explode[1],$s_date_explode[0],$s_date_explode[2]);
			*/
			
			$start_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('',time()),'start');
			$end_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('',time()),'end');
			
			if($this->session->userdata('user_type') != 'admin')
				$where = " and user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as deposite
				from bank_book 
				where pay_date < $start_date $where and bb_mode = 'deposit'");
			$total_deposite = $capital_amount_row->row();
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(amount) as withdrawl
				from bank_book 
				where pay_date < $start_date $where and bb_mode = 'withdrawl'");
			$total_withdrawl = $capital_amount_row->row();
			
			$data['opening_balance'] = ($total_deposite->deposite - $total_withdrawl->withdrawl);
			
			$data['bank_entries'] = $this->Common_model->commonQuery("
				select *
				from bank_book
				where pay_date between '".$start_date."' and '".$end_date."'
				$where
			");
			
			
			
		}
		
		$query = "select * from users where user_type = 'user' ";
		$data['branches'] = $this->Common_model->commonQuery($query);
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/bank_book/bank_sheet";
		
		$query = "select distinct(account_no) from bank_book";
		$data['account_no'] = $this->Common_model->commonQuery($query);
		
		$data['page_title']= mlx_get_lang("Bank Sheet");
		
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
								'.mlx_get_lang("User added Successfully").'
							</div>
							';
				redirect('/branch/manage','location');	
			
			
			}
		
		}
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/branch/add_new";
		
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
								'.mlx_get_lang("Customer Updated Successfully").'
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
	
	public function delete($slug,$rowid)
	{
		
		
		
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='bank_book';
		$pid='bb_id';
		$url='/bank_book/'.$slug;	 	
		$fld='Bank Entry';
		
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
		if($this->session->userdata('user_id') != 1)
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
