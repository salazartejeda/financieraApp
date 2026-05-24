<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Vloan extends MY_Controller {

	
	public function index()
	{
		$this->manage();
	}
	
	public function manage()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		date_default_timezone_set('Asia/Kolkata');
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/
		
		if($this->session->userdata('user_type') != 'admin')
			$where = " and cst.asignado = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$query = "	select loans.*,cst.* from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID  
					where loan_type='vehicle' $where
					order by cst.customer_name asc
					";
		$data['query'] = $this->Common_model->commonQuery($query);	
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/vloan/manage";
		
		$data['page_title']= 'Manage Vehicle Loan';
		
		$this->load->view("$theme/header",$data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}
	
	public function add_new($c_id = NULL)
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
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");
			
				
			$this->form_validation->set_rules('principalAmt', 'Principal Amount', 'trim|required');
			//$this->form_validation->set_rules('CustomerMobile', 'Customer Mobile', 'trim|required');
			
			//$this->form_validation->set_rules('post_meta[menu_pos]', 'Menu Position', 'trim|required');

			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				
				foreach($_POST as $k=>$v)
				{
					${$k} = str_replace(',','',$v);
				}
				
				if(empty($user_id) || $user_id == 0)
				{	
					$_SESSION['msg'] = '<p class="error_msg">Session Expired.</p>';
					$this->session->set_userdata('logged_in', false);
					$_SESSION['logged_in'] = false;	
					redirect('/logins','location');
				}
				$enc_cus_id = $customer_ID;
				$customer_ID = $this->DecryptClientId($customer_ID);
				
				
				
				$total_loans_of_customer = $this->Common_model->commonQuery("
				select * from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				where customers.customer_ID =  $customer_ID
				");	
				if($total_loans_of_customer->num_rows() > 0)
				{
					redirect('/vloan/manage','location');
				}
				
				 if(isset($advance_emi) && $advance_emi == 'yes')
				 {
					 $total_amount_deposite = round($emiAmt);
				 }
				 else
				 {
					 $total_amount_deposite = 0;
				 }
				
				$customer_result = $this->Common_model->commonQuery("
				select * from customers where customers.customer_ID =  $customer_ID
				");	
				$customer_row = $customer_result->row();
				/*
				$date_explode = explode('/',$loanDate);
				$loanDate = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$loanDate = $this->global_lib->get_timestamp_from_date($loanDate);
				$entry_time = time();
				
				if($emi_type == 'reducing_emi')
				 {
					$interestAmtPerMonth = 0;
					$interestAmtPeryear = 0;
				 }
				
				$datai = array( 
								'loan_type' => 'vehicle',	
								'customer_ID' => $customer_ID,	
								'loan_date' => $loanDate,	
								'user_id' => $user_id,
								'principal_amount' => $principalAmt,	
								'file_charge' => $fileCharge,	
								'penalty' => $penalty,	
								'time_periods' => $timePeriods,	
								'interest_rate' => $interestRate,	
								'emi_amount' => $emiAmt,
								'emi_type' => $emi_type,
								'net_amount' => $netAmt,
								'comp_cheque_no' => $comp_cheque_no,
								'comp_bank_name' => $comp_bank_name,
								'party_bank_name' => $party_bank_name,
								'entry_date' => $entry_time,
								'total_amount_deposite' => $total_amount_deposite,
								'total_penalty_deposite' => 0,
								'total_penalty_undeposite' => 0	,
								//'advanced_emi' => $advance_emi,
								'interest_per_month' => $interestAmtPerMonth,
								'interest_per_year' => $interestAmtPeryear,
								'loan_mode' => $payment_mode,
								//'loan_status' => 'open'
								'loan_status' => 'pendiente'
								);
							
				
				$loan_id=$this->Common_model->commonInsert('loans',$datai);
				
				if($payment_mode == 'cash')
				{
					$dataii = array( 
								'bb_mode' => 'withdrawl',	
								'branch' => $user_id,	
								'transaction_mode' => 'cheque',	
								'account_no' => $customer_row->customer_acc_no,	
								'cheque_no' => $comp_cheque_no,	
								'pay_date' => $loanDate,	
								'amount' => $principalAmt,	
								'bank_name' => $comp_bank_name,	
								'remarks' => 'Vehicle Loan Given to Account No. '.$customer_row->customer_acc_no,
								'entry_date' => $entry_time,
								'user_id' => $user_id,
								'loan_id' =>$loan_id,
								'trans_id' =>0,
								);
				
					$this->Common_model->commonInsert('bank_book',$dataii);
				}
				else
				{
					$dataii = array( 
								'bb_mode' => 'withdrawl',	
								'branch' => $user_id,	
								'transaction_mode' => 'cheque',	
								'account_no' => $customer_row->customer_acc_no,	
								'cheque_no' => $comp_cheque_no,	
								'pay_date' => $loanDate,	
								'amount' => $netAmt,	
								'bank_name' => $comp_bank_name,	
								'remarks' => 'Vehicle Loan Given to Account No. '.$customer_row->customer_acc_no,
								'entry_date' => $entry_time,
								'user_id' => $user_id,
								'loan_id' =>$loan_id,
								'trans_id' =>0,
								);
				
					$this->Common_model->commonInsert('bank_book',$dataii);
				}
				
				if($payment_mode == 'cash')
				{
					/*
					$datai = array( 
							'loan_id' => $loan_id,
							'payment_in' => 0,
							'payment_out' => $principalAmt,
							'payment_log' => 'Vehicle Loan Given to Account No. '.$customer_row->customer_acc_no,
							'payment_date' => $entry_time,
							'trans_type' => 'vloan',
							'transaction' => 'loan',
							'user_id' => $user_id
					);
				   $this->Common_model->commonInsert('capital_account',$datai);
				   */
				   
				   $datai = array( 
							'loan_id' => $loan_id,
							'payment_in' => round(($principalAmt*$fileCharge)/100),
							'payment_out' => 0,
							'payment_log' => 'File Charge Received from Account No. '.$customer_row->customer_acc_no,
							'payment_date' => $entry_time,
							'trans_type' => 'vloan',
							'transaction' => 'file_charge',
							'user_id' => $user_id
					);
				   $this->Common_model->commonInsert('capital_account',$datai);
				}
				
				$datai = array( 
								'loan_id' => $loan_id,
								'registration_no' => $registration_no,	
								'engine_no' => $engine_no,	
								'chesis_no' => $chesis_no,	
								'modal' => $modal,	
								'validity' => $validity,	
								'policy_company_name' => $policy_company_name,	
								'policy_no' => $policy_no,	
								'policy_grade' => $policy_grade,	
								);
							
				
				$this->Common_model->commonInsert('vehicle_info',$datai);
				
				/*
				if(isset($advance_emi) && $advance_emi == 'yes')
				{
					/*$datai = array( 
					'customer_id' => $customer_ID,	
					'loan_id' => $loan_id,	
					'emi_amount' => $emiAmt,	
					'deposit_amount' => $emiAmt,
					'penalty_amount' => 0,
					'penalty_deposited' => 0,
					'undeposite_penalty' => 0,
					'undeposite_penalty_deposited' => 0,
					'due_date' => $loanDate,
					'payment_date' => $entry_time,
					'user_id' => $user_id,
					'entry_date' => $entry_time,
					'payment_mode' => $payment_mode,
					'advanced_emi' => 'yes'
					);
					$this->Common_model->commonInsert('loan_payments',$datai);*/
				/*	
					if($emi_type == 'flat_emi')
					{
						$datai = array( 
						'customer_id' => $customer_ID,	
						'loan_id' => $loan_id,	
						'emi_amount' => $emiAmt,	
						'deposit_amount' => $emiAmt,
						'penalty_amount' => 0,
						'penalty_deposited' => 0,
						'undeposite_penalty' => 0,
						'undeposite_penalty_deposited' => 0,
						'due_date' => $loanDate,
						'payment_date' => $entry_time ,
						'user_id' => $user_id,
						'entry_date' => $entry_time,
						'payment_mode' => $payment_mode,
						'advanced_emi' => 'yes'
						);
										
						$this->Common_model->commonInsert('loan_payments',$datai);
					}
					else if($emi_type == 'reducing_emi')
					{
						
						$beginning_outstanding = $principalAmt;
						$interest_payment = round(($beginning_outstanding*$interestRate)/($timePeriods*100));
						$principal_payment = $emiAmt - $interest_payment;
						$pre_payment = 0;
						$end_month_outstanding = $beginning_outstanding-$principal_payment;
						
						$datai = array( 
						'customer_id' => $customer_ID,	
						'loan_id' => $loan_id,	
						'emi_amount' => $emiAmt,	
						'deposit_amount' => $emiAmt,
						'beginning_outstanding' => $beginning_outstanding,
						'interest_payment' => $interest_payment,
						'principal_payment' => $principal_payment,
						'pre_payment' => $pre_payment,
						'end_month_outstanding' => $end_month_outstanding,
						'penalty_amount' => 0,
						'penalty_deposited' => 0,
						'undeposite_penalty' => 0,
						'undeposite_penalty_deposited' => 0,
						'due_date' => $loanDate,
						'payment_date' => $entry_time ,
						'user_id' => $user_id,
						'entry_date' => $entry_time,
						'payment_mode' => $payment_mode,
						'advanced_emi' => 'yes'
						);
						$this->Common_model->commonInsert('reducing_balance_loan_payments',$datai);
					}
				
					if($payment_mode == 'cash')
					{
						$datai = array( 
								'loan_id' => $loan_id,
								'payment_in' => $emiAmt,
								'payment_out' => 0,
								'payment_log' => 'Emi Received From Account No. '.$customer_row->customer_acc_no,
								'payment_date' => $entry_time,
								'trans_type' => 'vloan',
								'transaction' => 'emi_advance',
								'user_id' => $user_id
						);
					   $this->Common_model->commonInsert('capital_account',$datai);
					}
					
					/* advanced emi not to be entered into bankbook
					if($payment_mode == 'cheque')
					{
					   $dataii = array( 
									'bb_mode' => 'deposit',	
									'branch' => $user_id,	
									'transaction_mode' => 'cheque',	
									'account_no' => $customer_row->customer_acc_no,	
									'cheque_no' => $comp_cheque_no,	
									'pay_date' => $loanDate,	
									'amount' => round($emiAmt),	
									'bank_name' => $comp_bank_name,	
									'remarks' => 'Emi Received From Account No. '.$customer_row->customer_acc_no,
									'entry_date' => time(),
									'user_id' => $user_id,
									'loan_id' =>$loan_id
									);
					
						$this->Common_model->commonInsert('bank_book',$dataii);
					}
					*/
				/*}else
				{
				*/	
					if($emi_type == 'reducing_emi')
					{
						
						$beginning_outstanding = 0;
						$interest_payment = 0;
						$principal_payment = 0;
						$pre_payment = 0;
						$end_month_outstanding = $principalAmt;
						
						$datai = array( 
						'customer_id' => $customer_ID,	
						'loan_id' => $loan_id,	
						'emi_amount' => $emiAmt,	
						'deposit_amount' => 0,
						'beginning_outstanding' => $beginning_outstanding,
						'interest_payment' => $interest_payment,
						'principal_payment' => $principal_payment,
						'pre_payment' => $pre_payment,
						'end_month_outstanding' => $end_month_outstanding,
						'penalty_amount' => 0,
						'penalty_deposited' => 0,
						'undeposite_penalty' => 0,
						'undeposite_penalty_deposited' => 0,
						'due_date' => $loanDate,
						'payment_date' => $entry_time ,
						'user_id' => $user_id,
						'entry_date' => $entry_time,
						'payment_mode' => $payment_mode,
						'advanced_emi' => 'no'
						);
						$this->Common_model->commonInsert('reducing_balance_loan_payments',$datai);
					}
				/*	
				}
				*/
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Vehicle Loan Added Successfully.
							</div>
							';
				
				redirect('/vloan/manage','location');	
				//redirect('/report/welcome_letter/'.$enc_cus_id,'location');	
			
			}else
				redirect('/main','location');	
		
		}
		
		if($c_id == NULL)
		{
			redirect('/vloan/manage','location');
		}
		$dec_c_id = $this->DecryptClientId($c_id);
		$total_loans_of_customer = $this->Common_model->commonQuery("
				select * from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				where customers.customer_ID =  $dec_c_id
				");	
		if($total_loans_of_customer->num_rows() > 0)
		{
			//redirect('/customer/view/'.$c_id);
			redirect('/vloan/manage','location');
		}
		$customer_row = $this->Common_model->commonQuery("select * from customers where customer_ID = $dec_c_id");	
		if($customer_row->num_rows() > 0)
		{
			$c_row = $data['customer_detail'] = $customer_row->row();
			if($c_row->user_id != $this->session->userdata('user_id') &&
			$this->session->userdata('user_type') != 'admin')
			{
				redirect('/vloan/manage','location');
			}
		}
		$data['customer_ID']=$c_id;
		$data['theme']=$theme;
		
		$data['content'] = "$theme/vloan/add_new";
		$data['page_title']= 'Add New Vehicle Loan';
		$this->load->view("$theme/header",$data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}
	
	public function edit($l_id = NULL)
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
		
		
		if(isset($_POST['submit']) )
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");
			
				
			$this->form_validation->set_rules('principalAmt', 'Principal Amount', 'trim|required');
			
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				
				
				if(isset($_POST['submit']))
					$page_status = 'publish';
				else
					$page_status = 'draft';
				
				$cId = $this->DecryptClientId($loan_id);
				
				/*
				$date_explode = explode('/',$loanDate);
				$loanDate = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
				*/
				$loanDate = $this->global_lib->get_timestamp_from_date($loanDate);
				
				$datai = array( 
								'customer_ID' => $customer_ID,	
								'loan_date' => $loanDate,	
								'loan_no' => $loanNo,	
								'principal_amount' => $principalAmt,	
								'file_charge' => $fileCharge,	
								'penalty' => $penalty,	
								'time_periods' => $timePeriods,	
								'interest_rate' => $interestRate,	
								'emi_amount' => $emiAmt,	
								
								);
				$this->Common_model->commonUpdate('loans',$datai,'loan_id',$cId);
				
				$datai = array( 
								'registration_no' => $registration_no,	
								'engine_no' => $engine_no,	
								'chesis_no' => $chesis_no,	
								'modal' => $modal,	
								'validity' => $validity,	
								'policy_company_name' => $policy_company_name,	
								'policy_no' => $policy_no,	
								'policy_grade' => $policy_grade,	
								);
							
				$this->Common_model->commonUpdate('vehicle_info',$datai,'loan_id',$cId);
				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" >
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Vehicle Loan Updated Successfully.
						  </div>
							';
				redirect('/vloan/manage','location');	
			
			
			}else
				redirect('/main','location');	
		
		}
		
		$data['loan_id'] = $l_id;
		$decId = $this->DecryptClientId($l_id);
		$data['query'] = $this->Common_model->commonQuery("select * from loans where loan_id = $decId");	
		$data['theme']=$theme;
		$data['customers'] = $this->Common_model->commonQuery("select * from customers ");
		$data['vehicle_info'] = $this->Common_model->commonQuery("select * from vehicle_info where loan_id = $decId");
		$data['content'] = "$theme/vloan/edit";
		$data['page_title']= 'Edit Vehicle Loan';
		$this->load->view("$theme/header",$data);
		
	}
	
	public function invoice($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);
		
		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					
					where loans.loan_id = $decId");	
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		$data["page_header"] = "Vehicle Loan Invoice";
		
		$data['content'] = "$theme/vloan/invoice";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function invoice_details($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);
		
		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					
					where loans.loan_id = $decId");	
		if(isset($_GET['ed']) && !empty($_GET['ed']))
			$where = ' and loan_payments.entry_date = '.$_GET['ed'];
		else
			$where = '';
		
		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.loan_id = $decId $where
					order by loan_payments.payment_id DESC");
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		$data['content'] = "$theme/vloan/invoice_details";
		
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
			
		$tbl='loans';
		$pid='loan_id';
		$url='/vloan/manage/';	 	
		$fld='Vehicle Loan';
		
		$this->Common_model->commonDelete('vehicle_info',$rowid,$pid );
		$this->Common_model->commonDelete('capital_account',$rowid,$pid );
		$this->Common_model->commonDelete('loan_payments',$rowid,$pid );
		$this->Common_model->commonDelete('reducing_balance_loan_payments',$rowid,$pid );
		
		$loan_data = $this->Common_model->commonQuery("select bank_book.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID
				inner join bank_book on bank_book.account_no = cst.customer_acc_no
				where loans.loan_id = $rowid");	
		if($loan_data->num_rows() > 0)
		{
			foreach($loan_data->result() as $loan_row)
			{
				$this->Common_model->commonDelete('bank_book',$loan_row->bb_id,'bb_id' );
			}
		}
		
		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid );			
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" >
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
