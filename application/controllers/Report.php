<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Report extends MY_Controller {

	
	public function index()
	{
		$this->running_loans();
	}
	
	public function running_loans()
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
		
		if($this->session->userdata('user_type') != 'admin')
			$where = " and cst.asignado = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		if(isset($_POST['submit']))
		{
			if($_POST['loan_type']=='all')
			{
				if($_POST['loan_date'] == 'specific' && !empty($_POST['loan_dates']))
				{
					$date_range = $_POST['loan_dates'];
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
					
					$data['customer_loan_detail'] = $this->Common_model->commonQuery("
							select * from loans 
							inner join customers cst on cst.customer_ID=loans.customer_ID
							where loans.entry_date between $start_date and $end_date 
							$where
							order by cst.customer_name  asc ");
				}
				else
				{
					$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID 
					$where
					order by cst.customer_name   asc ");	
				}
			}
			else
			{
				if($_POST['loan_date'] == 'specific' && !empty($_POST['loan_dates']))
				{
					$date_range = $_POST['loan_dates'];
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
					$end_date = $this->global_lib->get_timestamp_from_date($e_date.'end');
					
					$data['customer_loan_detail'] = $this->Common_model->commonQuery("
							select * from loans 
							inner join customers cst on cst.customer_ID=loans.customer_ID
							where loans.entry_date between $start_date and $end_date and
							loans.loan_type='".$_POST['loan_type']."' 
							$where
							order by cst.customer_name  asc ");
				}
				else
				{
					$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_type='".$_POST['loan_type']."' 
					$where
					order by cst.customer_name asc ");	
				}
			}		
		
		}
		else
		{
			$data['customer_loan_detail'] = $this->Common_model->commonQuery("
			select * from loans 
			inner join customers cst on cst.customer_ID=loans.customer_ID
			$where
			order by cst.customer_name asc ");
			
		}
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		
		
		
		$data['content'] = "$theme/report/running_loans";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function cash_sheet()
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
		
		/*
		if(isset($_POST['submit']))
		{
			$data['current_date'] = $_POST['loan_dates'];
			$date_range = $_POST['loan_dates'];
			
			$date_explode = explode('-',$date_range);
			$s_date = trim($date_explode[0]);
			$s_date_explode = explode('/',$s_date);
			$start_date = mktime(0,0,0,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
			
			$e_date = trim($date_explode[1]);
			$e_date_explode = explode('/',$e_date);
			$end_date = mktime(23,59,59,$e_date_explode[0],$e_date_explode[1],$e_date_explode[2]);
			
			$branch_type = 'all';
			
			if(isset($_POST['branch']) && !empty($_POST['branch']) && $_POST['branch'] != 'all')
			{
				$branch_type = $this->DecryptClientId($_POST['branch']);
			}
			
			
			
			if($this->session->userdata('user_id') != 1)
			{
				$where1 = " and cst.asignado = ".$this->session->userdata('user_id')." ";
				$where2 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
			}
			else
			{
				
				if($branch_type == 'all')
				{
					$where1 = "";
					$where2 = "";
				}
				else
				{
					$where1 = " and cst.asignado = ".$branch_type." ";
					$where2 = " and loan_payments.user_id = ".$branch_type." ";
				}
			}
			
			$data['today_loan_detail'] = $this->Common_model->commonQuery("
			select * from loans
			inner join customers cst on cst.customer_ID=loans.customer_ID
			$where1
			where loans.entry_date between '".$start_date."' and '".$end_date."'
			order by loans.loan_id  desc");
			
			$data['today_cash_received_detail'] = $this->Common_model->commonQuery("
			select * from loan_payments 
			inner join customers cst on cst.customer_ID=loan_payments.customer_ID
			$where1
			where loan_payments.entry_date between '".$start_date."' and '".$end_date."'
			$where2
			order by loan_payments.payment_id desc");
			
			if($this->session->userdata('user_id') != 1)
				$where = " and user_id = ".$this->session->userdata('user_id')." ";
			else
			{
				if($branch_type == 'all')
				{
					$where = "";
				}
				else
				{
					$where = " and user_id = ".$branch_type." ";
				}
				
			}
				
			
			$capital_amount_row = $this->Common_model->commonQuery("
			select sum(payment_in) as payment_in,
				sum(payment_out) as payment_out
				from capital_account 
			where payment_date < $start_date $where");
			$cur_row = $capital_amount_row->row();
			
			$data['capital_account'] = ($cur_row->payment_in - $cur_row->payment_out);
			
			
			$query = $this->Common_model->commonQuery("
				select sum(payment_in) as payment_in from capital_account
				where capital_account.payment_in != 0 and capital_account.trans_type='capital'
				and capital_account.payment_date between '".$start_date."' and '".$end_date."'
				$where
			");
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['capital_received'] = $row->payment_in;
			}
			
			$query = $this->Common_model->commonQuery("
				select sum(payment_out) as payment_out from capital_account
				where capital_account.payment_out != 0 and capital_account.trans_type='capital'
				and capital_account.payment_date between '".$start_date."' and '".$end_date."'
				$where
			");
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['capital_return'] = $row->payment_out;
			}
			
			$query = $this->Common_model->commonQuery("
				select sum(payment_out) as payment_out from capital_account
				where capital_account.payment_out != 0 and capital_account.trans_type='expenses'
				and capital_account.payment_date between '".$start_date."' and '".$end_date."'
				$where
			");
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['expenses_return'] = $row->payment_out;
			}
			
			$query = "select sum(amount) as total_withdrawl from bank_book
				where entry_date between '".$start_date."' and '".$end_date."'
				and bb_mode = 'withdrawl'";
			$query = $this->Common_model->commonQuery($query);
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['total_withdrawl'] = $row->total_withdrawl;
			}
			
		}
		else
		{
			$s_date_explode = explode('/',date('m/d/Y',time()));
			$start_date = mktime(00,00,00.00,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
			$end_date = mktime(23,59,59.999,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
			
			if($this->session->userdata('user_id') != 1)
			{
				$where1 = " and cst.asignado = ".$this->session->userdata('user_id')." ";
				$where2 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
			}
			else
			{
				$where1 = "";
				$where2 = "";
			}
			
			$data['today_loan_detail'] = $this->Common_model->commonQuery("
			select * from loans
			inner join customers cst on cst.customer_ID=loans.customer_ID
			$where1
			where loans.entry_date between '".$start_date."' and '".$end_date."'
			order by loans.loan_id  desc");
			
			$data['today_cash_received_detail'] = $this->Common_model->commonQuery("
			select * from loan_payments 
			inner join customers cst on cst.customer_ID=loan_payments.customer_ID
			$where1
			where loan_payments.entry_date between '".$start_date."' and '".$end_date."'
			$where2
			order by loan_payments.payment_id desc");
			
			if($this->session->userdata('user_id') != 1)
				$where = " and user_id = ".$this->session->userdata('user_id')." ";
			else
				$where = "";
			
			$capital_amount_row = $this->Common_model->commonQuery("
				select sum(payment_in) as payment_in,
				sum(payment_out) as payment_out
				from capital_account 
				where payment_date < $start_date $where");
			$cur_row = $capital_amount_row->row();
			
			$data['capital_account'] = ($cur_row->payment_in - $cur_row->payment_out);
			
			$query = $this->Common_model->commonQuery("
				select sum(payment_in) as payment_in from capital_account
				where capital_account.payment_in != 0 and capital_account.trans_type='capital'
				and capital_account.payment_date between '".$start_date."' and '".$end_date."'
				$where
			");
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['capital_received'] = $row->payment_in;
			}
			
			$query = $this->Common_model->commonQuery("
				select sum(payment_out) as payment_out from capital_account
				where capital_account.payment_out != 0 and capital_account.trans_type='capital'
				and capital_account.payment_date between '".$start_date."' and '".$end_date."'
				$where
			");
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['capital_return'] = $row->payment_out;
			}
			
			$query = $this->Common_model->commonQuery("
				select sum(payment_out) as payment_out from capital_account
				where capital_account.payment_out != 0 and capital_account.trans_type='expenses'
				and capital_account.payment_date between '".$start_date."' and '".$end_date."'
				$where
			");
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['expenses_return'] = $row->payment_out;
			}
			
			$query = "select sum(amount) as total_withdrawl from bank_book
				where entry_date between '".$start_date."' and '".$end_date."'
				and bb_mode = 'withdrawl'";
			$query = $this->Common_model->commonQuery($query);
			if($query->num_rows() > 0)
			{
					$row = $query->row();
					$data['total_withdrawl'] = $row->total_withdrawl;
			}
		}
		*/
		
		$data['branch_list'] = $this->Common_model->commonQuery("
				select * from users where user_name != 'admin'
				order by user_name asc");	
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		

		
		$data['content'] = "$theme/report/cash_sheet";
		
		$this->load->view("$theme/header",$data);
		
	}

	public function day_book()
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
		
		$data['branch_list'] = $this->Common_model->commonQuery("
				select * from users where user_name != 'admin'
				order by user_name asc");
		
		/*
		if($this->session->userdata('user_id') != 1)
			$where = " and cst.asignado = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
			
		$s_date_explode = explode('/',date('m/d/Y',time()));
		$start_date = mktime(00,00,00.00,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
		$end_date = mktime(23,59,59.999,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
		
		$data['today_loan_detail'] = $this->Common_model->commonQuery("
		select * from loans
		inner join customers cst on cst.customer_ID=loans.customer_ID
		where loans.entry_date between '".$start_date."' and '".$end_date."' 
		$where
		order by loans.loan_id  desc limit 0,10");
		
		
		if($this->session->userdata('user_id') != 1)
		{
			$where2 = " and cst.asignado = ".$this->session->userdata('user_id')." ";
			$where3 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
		}
		else
		{
			$where2 = "";
			$where3 = "";
		}
		$data['today_cash_received_detail'] = $this->Common_model->commonQuery("
		select * from loan_payments 
		inner join customers cst on cst.customer_ID=loan_payments.customer_ID
		$where2
		where loan_payments.entry_date between '".$start_date."' and '".$end_date."'
		$where3
		order by loan_payments.payment_id desc "); 
		 */		
		
		$data['content'] = "$theme/report/day_book";
		
		$this->load->view("$theme/header",$data);
		
	}

	
	public function expenses()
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
			$data['current_date'] = $_POST['loan_dates'];
			$loan_date = $_POST['loan_dates'];
			$s_date = trim($loan_date);
			/*
			$s_date_explode = explode('/',$s_date);
			$start_date = mktime(00,00,00.00,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
			$end_date = mktime(23,59,59.999,$s_date_explode[0],$s_date_explode[1],$s_date_explode[2]);
			*/
			$start_date = $this->global_lib->get_timestamp_from_date($s_date);
			$end_date = $this->global_lib->get_timestamp_from_date($s_date,'end');
			
			if($this->session->userdata('user_type') != 'admin')
			{
				$where1 = " and expenses.user_id = ".$this->session->userdata('user_id')." and";
			}
			else
			{
				$where1 = "";
			}
			
			
		}
		else
		{
			/*
			$s_date_explode = explode('/',date('d/m/Y',time()));
			$start_date = mktime(00,00,00.00,$s_date_explode[1],$s_date_explode[0],$s_date_explode[2]);
			$end_date = mktime(23,59,59.999,$s_date_explode[1],$s_date_explode[0],$s_date_explode[2]);
			*/
			$s_date_explode = $this->global_lib->get_default_date('',time());
			$start_date = $this->global_lib->get_timestamp_from_date($s_date_explode);
			$end_date = $this->global_lib->get_timestamp_from_date($s_date_explode,'end');
			
			if($this->session->userdata('user_type') != 'admin')
			{
				$where1 = " and expenses.user_id = ".$this->session->userdata('user_id')." and";
			}
			else
			{
				$where1 = "";
			}
			
		}
		
		/*
		select capital_account.*,um.user_name as user_name,
			cm2.meta_value as expenses_date, cm3.meta_value as description
			
			from capital_account
			
			left join capital_meta cm1 on cm1.cap_acc_id = capital_account.cap_acc_id
			
			left join capital_meta cm2 on cm2.cap_acc_id = capital_account.cap_acc_id
			and cm2.meta_key = 'expenses_date'
			
			left join capital_meta cm3 on cm3.cap_acc_id = capital_account.cap_acc_id
			and cm3.meta_key = 'description'
			
			left join users um on um.user_id = capital_account.user_id
			
			where capital_account.trans_type='expenses'
			$where1 and capital_account.payment_date between '".$start_date."' and '".$end_date."'
			group by capital_account.cap_acc_id
			order by capital_account.cap_acc_id DESC
		*/
		
		$data['today_expenses_detail'] = $this->Common_model->commonQuery("
			
			select amount as payment_out,
			pay_date as expenses_date, 	remarks as description,
			payment_mode as payment_mode
			from 
			expenses 
			where $where1 expenses.entry_date between '".$start_date."' and '".$end_date."'
			order by expenses.exp_id DESC
			");
		
		$user_detail = $this->Common_model->commonQuery("
			
			select * from 
			users 
			where user_id = ".$this->session->userdata('user_id')."
			");
		if($user_detail->num_rows() > 0)
		{
			$row = $user_detail->row();
			$data['user_name'] = $row->user_name;
		}
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/report/expenses";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function invoice($l_id = NULL)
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
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/ploan/invoice";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function invoice_details($l_id = NULL)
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
		
		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.loan_id = $decId 
					order by loan_payments.payment_id DESC");
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		
		$data['content'] = "$theme/ploan/invoice_details";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function emi_receipt($l_id = NULL, $id_user = NULL)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		
		if($l_id == NULL || (!isset($_GET['ed']) || empty($_GET['ed'])))
		{
			redirect('/customer/manage','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		$this->load->library('Global_lib');
		$this->load->library('amounttowords');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$data['theme']=$theme;
		$decId = $this->DecryptClientId($l_id);
		$id_aplica = $this->DecryptClientId($id_user);
		$data['back_url'] = site_url(array('report', 'detalle_Abo_cte'));
		
		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					
					where loans.loan_id = $decId");	
		
		if(isset($_GET['ed']) && !empty($_GET['ed'])){
			$ed = $this->global_lib->get_default_date('',$_GET['ed']);
			$where = ' and loan_payments.entry_date = "'.$ed.'"';
		}else
			$where = '';
		
		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.nota_credi <> 'Y' and loan_payments.loan_id = $decId and loan_payments.user_id = $id_aplica $where and loan_payments.deposit_amount <> 0
					order by loan_payments.payment_id DESC");
					
		$data['total_loan_paid'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.nota_credi <> 'Y' and loan_payments.loan_id = $decId and loan_payments.deposit_amount <> 0
					order by loan_payments.payment_id DESC");

		$data['query2'] = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
		//echo $lpd->num_rows();
		//exit;
		
		$option_meta = $this->Common_model->commonQuery("select * from options ");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/emi_receipt",$data);
		
	}
	public function print_notaCred($l_id = NULL, $id_user = NULL)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		
		if($l_id == NULL || (!isset($_GET['ed']) || empty($_GET['ed'])))
		{
			redirect('/customer/manage','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		$this->load->library('Global_lib');
		$this->load->library('amounttowords');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$data['theme']=$theme;
		$decId = $this->DecryptClientId($l_id);
		$id_aplica = $this->DecryptClientId($id_user);
		
		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					
					where loans.loan_id = $decId");	
		
		if(isset($_GET['ed']) && !empty($_GET['ed'])){
			$ed = $this->global_lib->get_default_date('',$_GET['ed']);
			$where = ' and loan_payments.entry_date = "'.$ed.'"';
		}else
			$where = '';
		
		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.nota_credi = 'Y' and loan_payments.loan_id = $decId and loan_payments.user_id = $id_aplica $where and loan_payments.deposit_amount <> 0
					order by loan_payments.payment_id DESC");
					
		$data['total_loan_paid'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.nota_credi = 'Y' and loan_payments.loan_id = $decId and loan_payments.deposit_amount <> 0
					order by loan_payments.payment_id DESC");
		//echo $lpd->num_rows();
		//exit;
		
		$option_meta = $this->Common_model->commonQuery("select * from options ");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/com_nota_cre",$data);
		
	}
	
	public function print_recibos($idRecibo = NULL, $idCaja = 0)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
	/*	
		if($l_id == NULL || (!isset($_GET['ed']) || empty($_GET['ed'])))
		{
			redirect('/customer/manage','location');
		}*/
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		$this->load->library('Global_lib');
		$this->load->library('amounttowords');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$data['theme']=$theme;
		$decId = $this->DecryptClientId($idRecibo);
		$data['back_url'] = site_url(array('caja', 'manageTransacciones'));
		if(!empty($idCaja) && $idCaja !== '0'){
			$data['back_url'] = site_url(array('caja', 'manageTransaccionesSUP', $idCaja));
		}
		
		
		$data['detalleRecibo'] = $this->Common_model->commonQuery("SELECT * FROM `transacciones_caja` WHERE id = $decId");
		$data['reciboAnulacion'] = $this->Common_model->commonQuery("SELECT * FROM `transacciones_caja` WHERE descripcion LIKE 'ANULACION Ref. ".$decId.":%' ORDER BY id DESC LIMIT 1");
		$option_meta = $this->Common_model->commonQuery("select * from options");		
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/recibo_caja",$data);
		
	}
	
	public function noc_form($loan_type=null, $customer_id=null)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		if($loan_type == null || $customer_id == null)
		{
			redirect('/customer/manage','location');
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
		
		$data['loan_type'] = $loan_type;
		
		$customer_id = $this->DecryptClientId($customer_id);
		
		$cus_loan_meta = $this->Common_model->commonQuery("select * from customers 
		left join loans on loans.customer_id = customers.customer_ID
		left join vehicle_info on vehicle_info.loan_id = loans.loan_id
		where customers.customer_ID = $customer_id");
		if($cus_loan_meta->num_rows() > 0)
		{
			$data['customer_detail'] = $cus_loan_meta->row();
		}
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		$this->load->view("$theme/report/noc_form",$data);
		
	}
	
	public function form_35($loan_type=null, $customer_id=null)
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
		
		$data['loan_type'] = $loan_type;
		
		$customer_id = $this->DecryptClientId($customer_id);
		
		$cus_loan_meta = $this->Common_model->commonQuery("select * from customers 
		left join loans on loans.customer_id = customers.customer_ID
		left join vehicle_info on vehicle_info.loan_id = loans.loan_id
		where customers.customer_ID = $customer_id");
		if($cus_loan_meta->num_rows() > 0)
		{
			$data['customer_detail'] = $cus_loan_meta->row();
		}
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/form_35",$data);
		
	}
	
	public function form_34()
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
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/form_34",$data);
		
	}
	
	public function schedule_form($loan_type=null, $customer_id=null)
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
		
		$data['loan_type'] = $loan_type;
		
		$customer_id = $this->DecryptClientId($customer_id);
		
		$data['customer_detail'] = $this->Common_model->commonQuery("select *,loans.loan_id as l_id from customers 
		left join loans on loans.customer_id = customers.customer_ID
		left join vehicle_info on vehicle_info.loan_id = loans.loan_id
		where customers.customer_ID = $customer_id");
		
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/schedule_form",$data);
		
	}
	
	public function welcome_letter($c_id = null)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		if($c_id == NULL)
		{
			redirect('/customer/manage','location');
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
		
		$customer_id = $this->DecryptClientId($c_id);
		
		$data['customer_detail'] = $this->Common_model->commonQuery("select * from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				where customers.customer_ID =  $customer_id");
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/welcome_letter",$data);
		
	}
	
	public function balance_sheet()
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
		
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		
		$data['branch_list'] = $this->Common_model->commonQuery("
				select * from users where user_name != 'admin'
				order by user_name asc");
		
		$data['content'] = "$theme/report/balance_sheet";
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function profit_loss_account()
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
		
		
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");	
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		
		$data['branch_list'] = $this->Common_model->commonQuery("
				select * from users where user_name != 'admin'
				order by user_name asc");
		
		$data['content'] = "$theme/report/profit_loss_account";
		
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
		$this->require_session_permission('repor_eliminar', '/report/detalle_Abo_cte');
		
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='loans';
		$pid='loan_id';
		$url='/ploan/manage/';	 	
		$fld='Personal Loan';
		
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

	public function plan_pago($c_id = null)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		if($c_id == NULL)
		{
			redirect('/customer/manage','location');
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
		
		$customer_id = $this->DecryptClientId($c_id);
		
		$data['customer_detail'] = $this->Common_model->commonQuery("select *, customers.ciclo as ci from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				where customers.customer_ID =  $customer_id");
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				
				$data["$row->option_key"] = $row->option_value;
			}
		}
		
		
		$this->load->view("$theme/report/plan_pago",$data);
		
	}

	public function detalle_Abo_cte()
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
		$data['dias'] = 0;
		$today = time();
		
		if($this->session->userdata('user_type') != 'admin'){
			//$where = " and cst.asignado = ".$this->session->userdata('user_id')." ";			
			$where1 = " and lp.user_id = ".$this->session->userdata('user_id')." ";
			$where = " where users.user_id = ".$this->session->userdata('user_id')." ";
		}
		else{
			$where = "";		
			$where1 = "";
		}
		
		if(isset($_POST['submit']))
		{
			
				if($_POST['loan_date'] == 'specific' && !empty($_POST['loan_dates']))
				{
					
					$date_range = $_POST['loan_dates'];
					$date_explode = explode('-',$date_range);
					$s_date = trim($date_explode[0]);

					$start_date = $this->global_lib->get_timestamp_from_date($s_date);
					$e_date = trim($date_explode[1]);			

					$end_date = $this->global_lib->get_timestamp_from_date($e_date,'end');					
					
					$numdias = floor(($end_date - $start_date ) / (60 * 60 * 24));
					

					$data['cantDia'] = $numdias;
					$data['primerdia'] = $s_date;
					$data['ultimodia'] = $e_date;
					if(isset($_POST['fi_nc']) && $_POST['fi_nc'] == 'Y')
						$data['ck_fi_nc'] = "Y";
					else
						$data['ck_fi_nc'] = "N";

					/*if(isset($_POST['fi_mora']) && $_POST['fi_mora'] == 'Y')
						$data['ck_fi_mora'] = "Y";
					else
						$data['ck_fi_mora'] = "N";*/
							
				}else{
					if($_POST['loan_date'] == 'dia' && !empty($_POST['fe_dia']))
					{
												
						$diaB = $_POST['fe_dia'];
						$gestor_id = $_POST['usuario_list2'];
						$data['id_ge2'] = $gestor_id;
						$diaBusc = $this->global_lib->get_timestamp_from_date($diaB, 'start');	

						if($gestor_id == 0){//SIN USUARIO
							//validar por NC
							if(isset($_POST['fi_nc']) && $_POST['fi_nc'] == 'Y'){//filtro NC
								$data['ck_fi_nc'] = "Y";
									$data['detail_payments_today'] = $this->Common_model->commonQuery("
								select  l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
								inner join loans l on l.loan_id=lp.loan_id and lp.entry_date = '".$diaB."'
								where deposit_amount > 0 and lp.nota_credi = 'Y' group by lp.id_recibo order by lp.id_recibo  desc
								$where1");

							/*	$data['totales'] = $this->Common_model->commonQuery("
								select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, sum(seguro) as seguro, sum(mv) as mv from loan_payments 						
								where loan_payments.nota_credi = 'Y' and loan_payments.entry_date = '".$diaB."'");*/
								
								
							}else {

							/*	if(isset($_POST['fi_mora']) && $_POST['fi_mora'] == 'Y'){//filtro de mora
									$data['ck_fi_mora'] = "Y";
										/*$data['detail_payments_today'] = $this->Common_model->commonQuery("
									select  l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
									inner join loans l on l.loan_id=lp.loan_id and lp.entry_date = '".$diaB."'
									where deposit_amount > 0 and lp.recu_mora = 'Y' group by lp.id_recibo order by lp.id_recibo  desc
									$where1");***
									$data['detail_payments_today'] = $this->Common_model->commonQuery("
									select r.cuota_sin_mora, l.casignada as cuota, l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
									inner join loans l on l.loan_id=lp.loan_id inner join recibos r on r.id_loan = l.loan_id and lp.entry_date = '".$diaB."'
									where deposit_amount > 0 and r.cuota_sin_mora <> 0 group by lp.id_recibo order by lp.id_recibo  desc
									$where1");*/
		
																
									
							//	}else {

										$data['detail_payments_today'] = $this->Common_model->commonQuery("
									select l.casignada as cuota, l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
									inner join loans l on l.loan_id=lp.loan_id and lp.entry_date = '".$diaB."'
									where deposit_amount > 0 group by lp.id_recibo order by lp.id_recibo  desc
									$where1");

								/*	$data['totales'] = $this->Common_model->commonQuery("
									select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, sum(seguro) as seguro, sum(mv) as mv from loan_payments 						
									where loan_payments.nota_credi <> 'Y' and loan_payments.entry_date = '".$diaB."'");*/
							//	}

							}
						}else{//validar a seleccionar gestor
							if(isset($_POST['fi_nc']) && $_POST['fi_nc'] == 'Y'){//filtro NC
								$data['ck_fi_nc'] = "Y";
									$data['detail_payments_today'] = $this->Common_model->commonQuery("
								select  l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
								inner join loans l on l.loan_id=lp.loan_id inner join customers cst on cst.customer_ID = l.customer_ID  and lp.entry_date = '".$diaB."'
								where deposit_amount > 0 and lp.nota_credi = 'Y' and cst.asignado = ".$gestor_id." group by lp.id_recibo order by lp.id_recibo  desc
								$where1");

								/*$data['totales'] = $this->Common_model->commonQuery("
								select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, sum(seguro) as seguro, sum(mv) as mv from loan_payments 						
								where loan_payments.nota_credi = 'Y' and loan_payments.entry_date = '".$diaB."'");*/
								
								
							}else {

							/*	if(isset($_POST['fi_mora']) && $_POST['fi_mora'] == 'Y'){//filtro de mora
									$data['ck_fi_mora'] = "Y";
										$data['detail_payments_today'] = $this->Common_model->commonQuery("
									select  l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
									inner join loans l on l.loan_id=lp.loan_id inner join customers cst on cst.customer_ID = l.customer_ID and lp.entry_date = '".$diaB."'
									where deposit_amount > 0 and lp.recu_mora = 'Y' and cst.asignado = ".$gestor_id." group by lp.id_recibo order by lp.id_recibo  desc
									$where1");*/
		
									/*$data['totales'] = $this->Common_model->commonQuery("
									select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, sum(seguro) as seguro, sum(mv) as mv from loan_payments 						
									where loan_payments.recu_mora = 'Y' and loan_payments.entry_date = '".$diaB."'");*/
									
									
							//	}else {

										$data['detail_payments_today'] = $this->Common_model->commonQuery("
									select  l.casignada as cuota, l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
									inner join loans l on l.loan_id=lp.loan_id  inner join customers cst on cst.customer_ID = l.customer_ID and lp.entry_date = '".$diaB."'
									where deposit_amount > 0 and cst.asignado = ".$gestor_id." group by lp.id_recibo order by lp.id_recibo  desc
									$where1");

								/*	$data['totales'] = $this->Common_model->commonQuery("
									select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, sum(seguro) as seguro, sum(mv) as mv from loan_payments 						
									where loan_payments.nota_credi <> 'Y' and loan_payments.entry_date = '".$diaB."'");*/
								//}

							}

						}
						

						//fin

					/*						
						
						$data['detail_payments_today'] = $this->Common_model->commonQuery("
						select  l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv, lp.entry_date, lp.due_date, lp.user_id as idrecibe ,lp.medio, lp.hora, lp.nota_credi  from loan_payments as lp
						inner join loans l on l.loan_id=lp.loan_id and lp.entry_date = '".$diaB."'
						where deposit_amount > 0 group by lp.id_recibo order by lp.id_recibo  desc
						$where1");

						$data['totales'] = $this->Common_model->commonQuery("
						select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, sum(seguro) as seguro, sum(mv) as mv from loan_payments 						
						where loan_payments.nota_credi <> 'Y' and loan_payments.entry_date = '".$diaB."'");*/
					}else if($_POST['loan_date'] == 'gestorFe' && !empty($_POST['loan_datesG'] ))
					{
							
							$date_range = $_POST['loan_datesG'];
							$date_explode = explode('-',$date_range);
							$s_date = trim($date_explode[0]);

							$start_date = $this->global_lib->get_timestamp_from_date($s_date);
							$e_date = trim($date_explode[1]);			

							$end_date = $this->global_lib->get_timestamp_from_date($e_date,'end');					

							$total_abono = 0;
							$total_prin = 0;
							$total_in = 0;
							$total_mv = 0;
							$total_seguro = 0;
							$total_saldo_mora = 0;
														
							$id_ge = $_POST['usuario_list'];
							if($s_date == $e_date)
								$data['rango_fe'] = $s_date;
							else
								$data['rango_fe'] = $date_range;
							
							$data['id_ge'] = $id_ge;


						if($_POST['usuario_list'] == 0){//Accede si no se selecciona gestor

								//validar por NC
							if(isset($_POST['fi_nc']) && $_POST['fi_nc'] == 'Y'){
								$data['ck_fi_nc'] = "Y";
								
								$sumLoan = $this->Common_model->commonQuery("
								select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, SUM(seguro) as Tseguro, SUM(mv) as Tmv from loan_payments 
							
								where loan_payments.nota_credi = 'Y' and loan_payments.payment_date between $start_date and $end_date");

									if($sumLoan->num_rows() > 0)
									{

											$sum = $sumLoan->row();
											$total_abono = $sum->TotalAbono;
											$total_prin = $sum->TotalP;
											$total_in = $sum->TotalI;
										//	$total_mv = $sum->Tmv;
										//	$total_seguro = $sum->Tseguro;
									}

							}else{

							/*	if(isset($_POST['fi_mora']) && $_POST['fi_mora'] == 'Y'){
									$data['ck_fi_mora'] = "Y";
									
									$sumLoan = $this->Common_model->commonQuery("
									select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, SUM(seguro) as Tseguro, SUM(mv) as Tmv from loan_payments 
								
									where loan_payments.recu_mora = 'Y' and loan_payments.payment_date between $start_date and $end_date");
	
										if($sumLoan->num_rows() > 0)
										{
												$sum = $sumLoan->row();
												$total_abono = $sum->TotalAbono;
												$total_prin = $sum->TotalP;
												$total_in = $sum->TotalI;
												$total_mv = $sum->Tmv;
												$total_seguro = $sum->Tseguro;
										}*/
								//}else{

										$sumLoan = $this->Common_model->commonQuery("
										select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI, SUM(seguro) as Tseguro, SUM(mv) as Tmv from loan_payments 
									
										where loan_payments.nota_credi <> 'Y' and loan_payments.payment_date between $start_date and $end_date");

											if($sumLoan->num_rows() > 0)
											{
													$sum = $sumLoan->row();
													$total_abono = $sum->TotalAbono;
													$total_prin = $sum->TotalP;
													$total_in = $sum->TotalI;
										//			$total_mv = $sum->Tmv;
													
											}
										
										$total_mora = 0;
										$sumMora = $this->Common_model->commonQuery("
										select r.saldo_mora, r.id, r.id_loan from recibos r LEFT join loan_payments lp on r.id = lp.id_recibo where lp.nota_credi <> 'Y' and r.saldo_mora > 0 and lp.payment_date between $start_date and $end_date GROUP by lp.id_recibo");
											if ($sumMora->num_rows() > 0) {
																												
												foreach($sumMora->result() as $rowM){
													$total_mora = $total_mora + $rowM->saldo_mora;													

												}
											}
											$total_saldo_mora =  $total_mora;

								//}
							}

						}else{			//accede si selecciona gestor					
							
								if(isset($_POST['fi_nc']) && $_POST['fi_nc'] == 'Y'){
									$data['ck_fi_nc'] = "Y";
									$sumLoan = $this->Common_model->commonQuery("
											select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(lp.interes) as TotalI,SUM(lp.seguro) as Tseguro, SUM(lp.mv) as Tmv from loan_payments lp
											inner join customers cst on lp.customer_ID = cst.customer_ID where lp.nota_credi = 'Y' and cst.asignado = ".$id_ge." and lp.payment_date between $start_date and $end_date");
										if($sumLoan->num_rows() > 0)
										{
											$sum = $sumLoan->row();
											$total_abono = $total_abono + $sum->TotalAbono;
											$total_prin = $total_prin + $sum->TotalP;
											$total_in = $total_in + $sum->TotalI;
										//	$total_mv = $total_mv + $sum->Tmv;
										//	$total_seguro = $total_seguro + $sum->Tseguro;
										}
								}else{
									/*if(isset($_POST['fi_mora']) && $_POST['fi_mora'] == 'Y'){
										$data['ck_fi_mora'] = "Y";
										$sumLoan = $this->Common_model->commonQuery("
												select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(lp.interes) as TotalI,SUM(lp.seguro) as Tseguro, SUM(lp.mv) as Tmv from loan_payments lp 
												inner join customers cst on lp.customer_ID = cst.customer_ID where lp.recu_mora = 'Y' and cst.asignado = ".$id_ge." and lp.payment_date between $start_date and $end_date");
											if($sumLoan->num_rows() > 0)
											{
												$sum = $sumLoan->row();
												$total_abono = $total_abono + $sum->TotalAbono;
												$total_prin = $total_prin + $sum->TotalP;
												$total_in = $total_in + $sum->TotalI;
												$total_mv = $total_mv + $sum->Tmv;
												$total_seguro = $total_seguro + $sum->Tseguro;
											}*/
									
									//}else{
											$sumLoan = $this->Common_model->commonQuery("
													select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(lp.interes) as TotalI,SUM(lp.seguro) as Tseguro, SUM(lp.mv) as Tmv from loan_payments lp
													inner join customers cst on lp.customer_ID = cst.customer_ID where lp.nota_credi <> 'Y' and cst.asignado = ".$id_ge." and lp.payment_date between $start_date and $end_date");
												if($sumLoan->num_rows() > 0)
												{
													$sum = $sumLoan->row();
													$total_abono = $total_abono + $sum->TotalAbono;
													$total_prin = $total_prin + $sum->TotalP;
													$total_in = $total_in + $sum->TotalI;
										//			$total_mv = $total_mv + $sum->Tmv;
										//			$total_seguro = $total_seguro + $sum->Tseguro;
												}

											$total_mora = 0;
										$sumMora = $this->Common_model->commonQuery("
										select r.saldo_mora, r.id, r.id_loan from recibos r LEFT join loan_payments lp on r.id = lp.id_recibo inner join customers cst on lp.customer_ID = cst.customer_ID where lp.nota_credi <> 'Y' and r.saldo_mora > 0 and cst.asignado = ".$id_ge."  and lp.payment_date between $start_date and $end_date GROUP by lp.id_recibo");
											if ($sumMora->num_rows() > 0) {
																												
												foreach($sumMora->result() as $rowM){
													$total_mora = $total_mora + $rowM->saldo_mora;													

												}
											}
											$total_saldo_mora =  $total_mora;
									//}
									
								}

							}

							
							$data['total_abo'] = $total_abono;
							$data['total_princiapl'] = $total_prin;
							$data['total_interes'] = $total_in;
							$data['Saldo_mora'] = $total_saldo_mora;

							//$data['total_mv'] = $total_mv;
						//	$data['total_seguro'] = $total_seguro;

									
						}else{

							$_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
							<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
							No ha seleccionado Gestor.
						</div>';
					
							}

				}
			
		}else
		{
			$data['id_ge2'] = 0;			
			$tod = $this->global_lib->get_default_date('',time());
			$payment_date = $this->global_lib->get_timestamp_from_date($tod, 'start');

			$data['detail_payments_today'] = $this->Common_model->commonQuery("
			select  l.casignada as cuota,l.loan_id,l.customer_ID as cte,sum(lp.deposit_amount) as abono,lp.user_id,lp.payment_date,lp.payment_id, lp.id_recibo,lp.deposit_amount, sum(lp.principal) as principal,sum(lp.interes) as interes, sum(lp.seguro) as seguro, sum(lp.mv) as mv,lp.user_id as idrecibe, lp.hora, lp.medio, lp.nota_credi from loan_payments as lp
			inner join loans l on l.loan_id=lp.loan_id and lp.entry_date = '".$tod."'
			where deposit_amount > 0 group by lp.id_recibo
			$where1 order by lp.id_recibo  desc");
			$data['filtro'] = 1;

			$data['totales'] = $this->Common_model->commonQuery("
			select SUM(deposit_amount)as TotalAbono, SUM(principal) as TotalP, SUM(interes) as TotalI,sum(seguro) as seguro, sum(mv) as mv from loan_payments 
			where nota_credi <> 'Y' and loan_payments.entry_date = '".$tod."'");
			
		}
		$data['usuarios_lista'] = $this->Common_model->commonQuery("select * from users $where");
				
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");
		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/report/detalle_abonos";
		
		$this->load->view("$theme/header",$data);
		
	}


	public function detalle_indicadores()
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
		$data['dias'] = 0;
		$today = time();
		
		if($this->session->userdata('user_type') != 'admin'){
			$where = " and cst.asignado = ".$this->session->userdata('user_id')." ";
		}
		else{
			$where = "";		
			
		}
		
		if(isset($_POST['submit']))
		{
			//$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users");

			if($_POST['usuario_list'] == 0){
				$data['tipo_f'] = 0;
				$where2 = "";

			}else{
				$data['tipo_f'] = $_POST['usuario_list'];
				$where2 = "where user_id = ".$_POST['usuario_list'];
			}
		}else{
			$where2 = "";
			$data['tipo_f'] = 0;
			//$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users");
		}

		
		$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users $where2");
		$data['usuarios_lista2'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users ");

		$id_usuario = $this->session->userdata('user_id');
		//$ru = $this->Common_model->commonQuery("select * from users where user_id = '$id_usuario'");
		$ru = $this->Common_model->commonQuery("select id_sucursal from users where user_id = '$id_usuario' limit 1");
		if ($ru->num_rows() > 0) {
			$au_row = $ru->row();
			$id_sucursal = $au_row->id_sucursal;
		} else {
			$idsucursal = 1;
		}
		//$su = $this->Common_model->commonQuery("select * from branch where id_sucursal = '$id_sucursal'");
		$su = $this->Common_model->commonQuery("select nombre from branch where id_sucursal = '$id_sucursal' limit 1");
		if ($su->num_rows() > 0) {
			$fila = $su->row();
			$nombre_sucursal = $fila->nombre;
		} else {
			$nombre_sucursal = 'Ventanilla El Sauce -';
		}

		$data['nom_sucursal'] = $nombre_sucursal;
			
		$option_meta = $this->Common_model->commonQuery("select option_value from options where option_key = 'company_title' limit 1");

		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/report/indicadores";
		
		$this->load->view("$theme/header",$data);
		
	}
	public function detalle_indicadores_Reg()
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
		$data['dias'] = 0;
		$today = time();
		
		if($this->session->userdata('user_type') != 'admin'){
			$where = " and cst.asignado = ".$this->session->userdata('user_id')." ";
		}
		else{
			$where = "";		
			
		}
		
		if(isset($_POST['submit']))
		{
			//$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users");

			if($_POST['usuario_list'] == 0){
				$data['tipo_f'] = 0;
				$where2 = "";

			}else{
				$data['tipo_f'] = $_POST['usuario_list'];
				$where2 = "where user_id = ".$_POST['usuario_list'];
			}
		}else{
			$where2 = "";
			$data['tipo_f'] = 0;
			//$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users");
		}

		
		$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users $where2");
		$data['usuarios_lista2'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users ");

		$id_usuario = $this->session->userdata('user_id');
		//$ru = $this->Common_model->commonQuery("select * from users where user_id = '$id_usuario'");
		$ru = $this->Common_model->commonQuery("select id_sucursal from users where user_id = '$id_usuario' limit 1");
		if ($ru->num_rows() > 0) {
			$au_row = $ru->row();
			$id_sucursal = $au_row->id_sucursal;
		} else {
			$idsucursal = 1;
		}
		//$su = $this->Common_model->commonQuery("select * from branch where id_sucursal = '$id_sucursal'");
		$su = $this->Common_model->commonQuery("select nombre from branch where id_sucursal = '$id_sucursal' limit 1");
		if ($su->num_rows() > 0) {
			$fila = $su->row();
			$nombre_sucursal = $fila->nombre;
		} else {
			$nombre_sucursal = 'Ventanilla El Sauce -';
		}

		$data['nom_sucursal'] = $nombre_sucursal;
			
		$option_meta = $this->Common_model->commonQuery("select option_value from options where option_key = 'company_title' limit 1");

		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/report/indicadorSucursal";
		
		$this->load->view("$theme/header",$data);
		
	}
	public function detalle_proyeccion()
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
		$data['dias'] = 0;
		$today = time();
		
		if($this->session->userdata('user_type') != 'admin'){
			$where = " where users.user_id = ".$this->session->userdata('user_id')." ";

			if(isset($_POST['submit']))
			{			
				if($_POST['loan_date'] == 'all')
				{
					$data['tipo_b'] = 0;
							
				}else{
					if($_POST['loan_date'] == 'b_gestor' && $_POST['usuario_list'] > 0)
					{
						$data['tipo_b'] = $_POST['usuario_list'];
					}
				}
			}


		}
		else{	
			$where = "";
			if(isset($_POST['submit']))
		{			
			if($_POST['loan_date'] == 'all')
			{
				$data['tipo_b'] = 0;
				//$data['usuarios_lista'] = $this->Common_model->commonQuery("select * from users ");
				$where = "";
						
			}else{
				if($_POST['loan_date'] == 'b_gestor' && $_POST['usuario_list'] > 0)
				{
					$data['tipo_b'] = $_POST['usuario_list'];
					$where = "where user_id =". $_POST['usuario_list'];
				}
			}
		}	
			
		}
		$data['usuarios_lista'] = $this->Common_model->commonQuery("select * from users $where");
		
		$data['usuarios_lista2'] = $this->Common_model->commonQuery("select * from users");

		$id_usuario = $this->session->userdata('user_id');
		$ru = $this->Common_model->commonQuery("select * from users where user_id = '$id_usuario'");
		if ($ru->num_rows() > 0) {
			$au_row = $ru->row();
			$id_sucursal = $au_row->id_sucursal;
		} else {
			$id_sucursal = 1;
		}
		$su = $this->Common_model->commonQuery("select * from branch where id_sucursal = '$id_sucursal'");
		if ($su->num_rows() > 0) {
			$fila = $su->row();
			$nombre_sucursal = $fila->nombre;
		} else {
			$nombre_sucursal = 'MYMTFinancia -';
		}

		$data['nom_sucursal'] = $nombre_sucursal;
			
		$option_meta = $this->Common_model->commonQuery("select * from options where option_key = 'company_title'");

		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/report/proyecciones";
		
		$this->load->view("$theme/header",$data);
		
	}


	public function delete_pago($rowid){
		$this->require_session_permission('repor_eliminar', '/report/detalle_Abo_cte');
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Caja_model');
		$result = $this->Caja_model->anular_pago_recuperacion($rowid, $this->session->userdata('user_id'));
		$tipoMensaje = !empty($result['ok']) ? 'success' : 'danger';
		$textoMensaje = !empty($result['ok'])
			? 'Pago anulado correctamente. La caja recibio el movimiento inverso.'
			: $result['message'];

		$_SESSION['msg'] = '<div class="alert alert-'.$tipoMensaje.' alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">Ã—</button>
										'.$textoMensaje.'					
							</div>';
		redirect('/report/detalle_Abo_cte/','location','301');
		return;
		$this->load->model('Common_model');
		$fecha = time();
		//$detallePago = $this->Common_model->commonQuery("select * from loan_payments where payment_id = '$rowid'");
		$detallePago = $this->Common_model->commonQuery("select sum(deposit_amount) as total_dep, loan_id, entry_date,customer_ID from loan_payments where id_recibo = '$rowid'");
		if ($detallePago->num_rows() > 0) {
			$row = $detallePago->row();
			$totalDeposito = $row->total_dep;
			$l_id = $row->loan_id;
			$fechapago = $row->entry_date;
			$id_customer = $row->customer_ID;
		}

		$detalleCustomer = $this->Common_model->commonQuery("select * from customers where customer_ID = '$id_customer'");
		if ($detalleCustomer->num_rows() > 0) {
			$rowC = $detalleCustomer->row();
			$id_prestamo = $rowC->customer_acc_no;
		}

		//Tabla Capital Account de deja comentarios
		$datai1 = array(
			'loan_id' => $l_id,
			'payment_in' => 0,
			'payment_out' => $totalDeposito,
			'payment_log' => 'Anulacion de Pago, No.Préstamo: ' . $id_prestamo.' No.Transaccion: '.$rowid,
			'payment_date' => $fecha,
			'trans_type' => 'ploan',
			'transaction' => 'anular',
			'user_id' => $this->session->userdata('user_id')
		);
		$this->Common_model->commonInsert('capital_account', $datai1);
		//	
		$tbl='loan_payments';
		//$pid='payment_id';
		$pid = 'id_recibo';
		$url='/report/detalle_Abo_cte/';
		$fld='Usuario';	

		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid);
		$rows2= $this->Common_model->commonDelete('recibos',$rowid,'id');

		//Actualizamos tabla loans
		$total_amount_deposite = 0;
		$total_penalty_deposite = 0;
		$undeposite_penalty = 0;

		$sql = "select sum(deposit_amount) as total_amount_deposite,
							sum(penalty_deposited) as total_penalty_deposite, sum(undeposite_penalty) as undeposite_penalty
							from loan_payments 
							where loan_id = $l_id";
					$data = $this->Common_model->commonQuery($sql);
					if($data->num_rows() > 0) {
						$row = $data->row();
						if($row->total_amount_deposite != NULL)
							$total_amount_deposite = $row->total_amount_deposite;
						if($total_penalty_deposite != NULL)
							$total_penalty_deposite = $row->total_penalty_deposite;							
						if($undeposite_penalty != NULL)
							$undeposite_penalty = $row->undeposite_penalty;
					}

					$datai = array(
						'total_amount_deposite' => $total_amount_deposite,
						'total_penalty_deposite' => $total_penalty_deposite,
						'total_penalty_undeposite' => $undeposite_penalty
					);
					$this->Common_model->commonUpdate('loans', $datai, 'loan_id', $l_id);



		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
										Pago Anulado con exito.					
							</div>
							';
		redirect($url,'location','301');

	}
	public function delete_notaCr($rowid){
		$this->require_session_permission('repor_eliminar', '/report/detalle_Abo_cte');
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
		$fecha = time();
		//$detallePago = $this->Common_model->commonQuery("select * from loan_payments where payment_id = '$rowid'");
		$detallePago = $this->Common_model->commonQuery("select sum(deposit_amount) as total_dep, loan_id, entry_date,customer_ID from loan_payments where id_recibo = '$rowid'");
		if ($detallePago->num_rows() > 0) {
			$row = $detallePago->row();
			$totalDeposito = $row->total_dep;
			$l_id = $row->loan_id;
			$fechapago = $row->entry_date;
			$id_customer = $row->customer_ID;
		}

		$detalleCustomer = $this->Common_model->commonQuery("select * from customers where customer_ID = '$id_customer'");
		if ($detalleCustomer->num_rows() > 0) {
			$rowC = $detalleCustomer->row();
			$id_prestamo = $rowC->customer_acc_no;
		}

		//Tabla Capital Account de deja comentarios
		$datai1 = array(
			'loan_id' => $l_id,
			'payment_in' => 0,
			'payment_out' => $totalDeposito,
			'payment_log' => 'Anulacion de NC, No.Préstamo: ' . $id_prestamo.' No.Transaccion: '.$rowid,
			'payment_date' => $fecha,
			'trans_type' => 'ploan',
			'transaction' => 'anular',
			'user_id' => $this->session->userdata('user_id')
		);
		$this->Common_model->commonInsert('capital_account', $datai1);
		//	
		$tbl='loan_payments';
		//$pid='payment_id';
		$pid = 'id_recibo';
		$url='/report/detalle_Abo_cte/';
		$fld='Usuario';	

		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid);
		$rows2= $this->Common_model->commonDelete('recibos',$rowid,'id');

		//Actualizamos tabla loans
		$total_amount_deposite = 0;
		$total_penalty_deposite = 0;
		$undeposite_penalty = 0;

		$sql = "select sum(deposit_amount) as total_amount_deposite,
							sum(penalty_deposited) as total_penalty_deposite, sum(undeposite_penalty) as undeposite_penalty
							from loan_payments 
							where loan_id = $l_id";
					$data = $this->Common_model->commonQuery($sql);
					if($data->num_rows() > 0) {
						$row = $data->row();
						if($row->total_amount_deposite != NULL)
							$total_amount_deposite = $row->total_amount_deposite;
						if($total_penalty_deposite != NULL)
							$total_penalty_deposite = $row->total_penalty_deposite;							
						if($undeposite_penalty != NULL)
							$undeposite_penalty = $row->undeposite_penalty;
					}

					$datai = array(
						'total_amount_deposite' => $total_amount_deposite,
						'total_penalty_deposite' => $total_penalty_deposite,
						'total_penalty_undeposite' => $undeposite_penalty
					);
					$this->Common_model->commonUpdate('loans', $datai, 'loan_id', $l_id);



		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
										Nota credito anulada con exito.					
							</div>
							';
		redirect($url,'location','301');

	}
	public function transferir(){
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
		$data['dias'] = 0;
		$today = time();
		
		if($this->session->userdata('user_type') != 'admin'){
			$where = " and cst.asignado = ".$this->session->userdata('user_id')." ";
		}
		else{
			$where = "";		
			
		}
		
		if(isset($_POST['submit']))
		{
			$usuario1 = $_POST['usuario_list1'];
			$usuario2 = $_POST['usuario_list2'];
			if($usuario1 == $usuario2 || $usuario1 == 0 || $usuario2 == 0){
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
			<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
			
			 No ha seleccionado usuario de forma correcta.
		</div>
		';

			}else{
				//Trasnf
				$mes_actual = date('n',time());
				$anio_actual = date('Y',time());			
				if($mes_actual < 10)
					$mes_actuaL = '0'.$mes_actual;
				else
					$mes_actuaL = $mes_actual;
			
				$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
				$star1 = $this->global_lib->get_timestamp_from_date($start_date);				
				$loans_asig = $this->Common_model->commonQuery("select cst.asignado,l.total_amount_deposite, l.total_monto_pagar, cst.customer_ID, cst.asignado,l.fecha_cancelacion from customers as cst
					inner join loans as l on cst.customer_ID=l.customer_ID
					where cst.asignado = $usuario1 and cst.estado_cte = 'aprobado' and l.loan_status='open'");
				
				if($loans_asig->num_rows() > 0)
				{
					foreach ($loans_asig->result() as $rowMant) {						
							$depositado = round($rowMant->total_amount_deposite,2);
							$monto_a_pagar = round($rowMant->total_monto_pagar,2);
							$Customer_id = $rowMant->customer_ID;
							$antes = $rowMant->asignado;
							//if($monto_a_pagar > $depositado){
								$datarol1 = array(
									'asignado' => $usuario2,
									'antes_asig' => $antes	
								);
								$idup = $this->Common_model->commonUpdate('customers',$datarol1, 'customer_ID',$Customer_id);
							//}
							/*$fe_ca = (int)$rowMant->fecha_cancelacion;
							if( $fe_ca >= $star1){
								$datarol2 = array(
									'asignado' => $usuario2,
									'antes_asig' => $antes							
								);
								$idup = $this->Common_model->commonUpdate('customers',$datarol2, 'customer_ID',$Customer_id);
							}*/
						
					}
					$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				Transferencia Exitosa.
			
			</div>
			';
				}else{
					$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
				
			Usuario origen sin cartera.
			</div>
			';

				}

			}

		$data['tipo_f'] = 0;
		$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users");
		}else{
			$data['tipo_f'] = 0;
			$data['usuarios_lista'] = $this->Common_model->commonQuery("select user_id, codigo, nombres, apellidos from users");
		}


		$id_usuario = $this->session->userdata('user_id');
		//$ru = $this->Common_model->commonQuery("select * from users where user_id = '$id_usuario'");
		$ru = $this->Common_model->commonQuery("select id_sucursal from users where user_id = '$id_usuario' limit 1");
		if ($ru->num_rows() > 0) {
			$au_row = $ru->row();
			$id_sucursal = $au_row->id_sucursal;
		} else {
			$idsucursal = 1;
		}
		//$su = $this->Common_model->commonQuery("select * from branch where id_sucursal = '$id_sucursal'");
		$su = $this->Common_model->commonQuery("select nombre from branch where id_sucursal = '$id_sucursal' limit 1");
		if ($su->num_rows() > 0) {
			$fila = $su->row();
			$nombre_sucursal = $fila->nombre;
		} else {
			$nombre_sucursal = 'Ventanilla El Sauce -';
		}

		$data['nom_sucursal'] = $nombre_sucursal;
			
		$option_meta = $this->Common_model->commonQuery("select option_value from options where option_key = 'company_title' limit 1");

		if($option_meta->num_rows() > 0)
		{
			$row = $option_meta->row();
			$data['compnay_title'] = $row->option_value;
		}
		$data['content'] = "$theme/report/indicadores";
		
		$this->load->view("$theme/header",$data);
		
	}

	// ============================================================
	// REPORTES APP MÓVIL
	// ============================================================

	/**
	 * Reporte de ubicación GPS de gestores
	 */
	public function gps_tracking()
	{
		if(!$this->isLogin()) { redirect('/logins','location'); }
		if($this->session->userdata('user_type') != 'admin') { redirect('/','location'); }

		$CI =& get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$data['theme'] = $theme;

		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
		$data['filter_date'] = $date;

		$start = strtotime($date . ' 00:00:00');
		$end   = strtotime($date . ' 23:59:59');

		$data['locations'] = $this->Common_model->commonQuery("
			SELECT al.*, u.user_name, u.first_name, u.last_name
			FROM app_locations al
			LEFT JOIN users u ON u.user_id = al.user_id
			WHERE al.created_at BETWEEN '$start' AND '$end'
			ORDER BY al.created_at DESC
			LIMIT 500
		");

		$data['gestores'] = $this->Common_model->commonQuery("
			SELECT DISTINCT u.user_id, u.user_name, u.first_name, u.last_name,
				COUNT(al.id) as total_puntos
			FROM app_locations al
			LEFT JOIN users u ON u.user_id = al.user_id
			WHERE al.created_at BETWEEN '$start' AND '$end'
			GROUP BY al.user_id
			ORDER BY total_puntos DESC
		");

		$data['content'] = "$theme/report/gps_tracking";
		$this->load->view("$theme/header", $data);
	}

	/**
	 * Bitácora / Auditoría de la app móvil
	 */
	public function audit_log()
	{
		if(!$this->isLogin()) { redirect('/logins','location'); }
		if($this->session->userdata('user_type') != 'admin') { redirect('/','location'); }

		$CI =& get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$data['theme'] = $theme;

		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
		$data['filter_date'] = $date;

		$start = strtotime($date . ' 00:00:00');
		$end   = strtotime($date . ' 23:59:59');

		$data['audit_events'] = $this->Common_model->commonQuery("
			SELECT aa.*, u.user_name, u.first_name, u.last_name
			FROM app_audit aa
			LEFT JOIN users u ON u.user_id = aa.user_id
			WHERE aa.created_at BETWEEN '$start' AND '$end'
			ORDER BY aa.created_at DESC
			LIMIT 500
		");

		$data['content'] = "$theme/report/audit_log";
		$this->load->view("$theme/header", $data);
	}

	/**
	 * Reporte de préstamos vencidos (mora)
	 */
	public function overdue_report()
	{
		if(!$this->isLogin()) { redirect('/logins','location'); }
		if($this->session->userdata('user_type') != 'admin') { redirect('/','location'); }

		$CI =& get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$data['theme'] = $theme;

		$data['overdue_loans'] = $this->Common_model->commonQuery("
			SELECT l.*, c.customer_name, c.customer_mobile, c.customer_address,
				u.user_name as gestor_name,
				DATEDIFF(CURDATE(), FROM_UNIXTIME(l.next_payment_date, '%Y-%m-%d')) as dias_atraso
			FROM loans l
			INNER JOIN customers c ON c.customer_ID = l.customer_ID
			LEFT JOIN users u ON u.user_id = c.asignado
			WHERE l.loan_status = 1
			AND l.next_payment_date < UNIX_TIMESTAMP(CURDATE())
			ORDER BY dias_atraso DESC
		");

		$data['content'] = "$theme/report/overdue_report";
		$this->load->view("$theme/header", $data);
	}

	/**
	 * Reporte de rendimiento de gestores
	 */
	public function performance_report()
	{
		if(!$this->isLogin()) { redirect('/logins','location'); }
		if($this->session->userdata('user_type') != 'admin') { redirect('/','location'); }

		$CI =& get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$data['theme'] = $theme;

		$date_from = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01');
		$date_to   = isset($_GET['to'])   ? $_GET['to']   : date('Y-m-d');
		$data['filter_from'] = $date_from;
		$data['filter_to']   = $date_to;

		$start = strtotime($date_from . ' 00:00:00');
		$end   = strtotime($date_to . ' 23:59:59');

		$data['collectors'] = $this->Common_model->commonQuery("
			SELECT u.user_id, u.user_name, u.first_name, u.last_name,
				(SELECT COUNT(*) FROM customers c2 WHERE c2.asignado = u.user_id) as total_clientes,
				(SELECT COUNT(*) FROM loans l2 INNER JOIN customers c3 ON c3.customer_ID = l2.customer_ID WHERE c3.asignado = u.user_id AND l2.loan_status = 1) as prestamos_activos,
				COALESCE((SELECT SUM(lp.deposit_amount) FROM loan_payments lp WHERE lp.user_id = u.user_id AND lp.entry_date BETWEEN '$start' AND '$end'), 0) as total_cobrado,
				COALESCE((SELECT COUNT(*) FROM loan_payments lp2 WHERE lp2.user_id = u.user_id AND lp2.entry_date BETWEEN '$start' AND '$end'), 0) as num_recibos,
				COALESCE((SELECT SUM(ae.amount) FROM app_expenses ae WHERE ae.user_id = u.user_id AND ae.created_at BETWEEN '$start' AND '$end'), 0) as total_gastos
			FROM users u
			WHERE u.user_name != 'admin'
			ORDER BY total_cobrado DESC
		");

		$data['content'] = "$theme/report/performance_report";
		$this->load->view("$theme/header", $data);
	}

		
}
