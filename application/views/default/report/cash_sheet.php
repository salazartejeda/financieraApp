<style type="text/css">


@media print{
	
	.content-wrapper {width:100%;}
	.content, .invoice .row .col-xs-12{padding:0;}
	.invoice{
		padding:0;
		/*border:1px solid #ccc;*/
		/*margin-left:-230px;*/
	}
	.invoice .row{
		margin-left:0;
		margin-right:0;
	}
	.content-wrapper{
		margin-left:0px;
	}
	
}
</style>
<?php $this->load->view("default/header-top");?>

<?php $this->load->view("default/sidebar-left");?>

	
<style>
.grand_total {
    border-bottom: 1px dashed;
    border-top: 1px dashed;
    margin-top: 5px;
    padding-bottom: 10px;
    padding-top: 10px;
}
@media print{
	.cash_book_detail .col-md-12{
		padding:0px;
	}
}
</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
	  <h1> <?php echo mlx_get_lang("Cash Book"); ?> </h1>
	  
	</section>

	
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/cash_sheet',$attributes); ?>
							
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group specific_date_container" >
										<label><?php echo mlx_get_lang("Date"); ?></label>
										<div class="input-group">

										  <div class="input-group-addon">

											<i class="fa fa-calendar"></i>

										  </div>
										  
										  <input type="text" class="form-control pull-right" id="reservation" name="loan_dates" value="<?php if(isset($_POST['loan_dates'])) echo $_POST['loan_dates']; else { echo $myHelpers->global_lib->get_default_date('',time()).' - '.$myHelpers->global_lib->get_default_date('',time()); } ?>">
										  
										</div><!-- /.input group -->
									</div>
								</div>
								
								<?php 
								if($this->session->userdata('user_type') == 'admin')
								{
								?>
									<div class="col-md-4">
										<div class="form-group">
											<label><?php echo mlx_get_lang("Branch"); ?></label>
											<select name="branch" class="form-control select2">
												<option value="all"><?php echo mlx_get_lang("All Branches"); ?></option>
												<?php 
												if(isset($branch_list) && $branch_list->num_rows() > 0)
												{
													foreach($branch_list->result() as $branch_row)
													{
														echo '<option value="'.$myHelpers->EncryptClientId($branch_row->user_id).'"';
														if(isset($_POST['branch']) && $_POST['branch'] == $myHelpers->EncryptClientId($branch_row->user_id)) 
																echo " selected='selected' ";
														echo '>'.ucfirst($branch_row->user_name).'</option>';
													}
												}
												?>
											</select>
										</div>
									 </div>
								<?php } ?>
									
								<div class="col-md-12">
									<div class="">
									  <input type="submit" class="btn btn-primary" name="submit" >					  
									</div>
								</div>
							 </div>
						</form>
				</div>
			</div>
			</div>
		</div>
	</section>
	
	<!-- Main content -->
        <section class="content">
			<div class="invoice">
          <!-- title row -->
          
		  <div class="row">
            <div class="col-xs-12">
				
			  
              <h2 class="page-header">
                <?php echo mlx_get_lang("Cash Sheet"); ?> <small style="display:inline;">&nbsp;&nbsp;<?php echo mlx_get_lang("DATE BETWEN"); ?>
				<?php
					if(isset($current_date) && !empty($current_date)) 
					{
						$date_explode = explode('-',$current_date);
						echo '<strong>'.trim($date_explode[0]).'</strong> '.mlx_get_lang("TO").' <strong>'.trim($date_explode[1]).'</strong>';
					}
					else if(isset($_POST['loan_dates']) && !empty($_POST['loan_dates']))
					{	
						$date_explode = explode('-',$_POST['loan_dates']);
						echo '<strong>'.trim($date_explode[0]).'</strong> '.mlx_get_lang("TO").' <strong>'.trim($date_explode[1]).'</strong>';
					}
					else
					{	
						echo '<strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong> '.mlx_get_lang("TO").' <strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong>';
						
					}
						
				?>
				</small>
                <small class="pull-right">
				<?php 
					echo mlx_get_lang("Print Date").' :- '.$myHelpers->global_lib->get_default_date('',time()); ?></small>
              </h2>
            </div><!-- /.col -->
          </div>
		  
	<?php 
	if(isset($branch_list) && $branch_list->num_rows() > 0)
	{
		
		foreach($branch_list->result() as $branch_row)
		{
			$today_total_vehicle_loan_count = 0;
			$today_total_personal_loan_count = 0;
			$today_vehicle_loan_emi_amount_count = 0;
			$today_personal_loan_emi_amount_count = 0;
			$today_vehicle_loan_penlty_amount_count = 0;
			$today_personal_loan_penlty_amount_count = 0;
			$advance_emi_count = 0;
			$total_received = 0;
			$total_payment = 0;
			$closing_balance = 0;
			$total_file_charge = 0;
			
			if(isset($_POST['branch']) && $_POST['branch'] != 'all')
			{
				if($branch_row->user_id != $myHelpers->DecryptClientId($_POST['branch']))
				{
					continue;
				}
			}
			else if($this->session->userdata('user_type') != 'admin')
			{
				if($branch_row->user_id != $this->session->userdata('user_id'))
				{
					continue;
				}
			}
			
			if(isset($_POST['submit']))
			{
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
					$branch_type = $myHelpers->DecryptClientId($_POST['branch']);
				}
				
				
				
				if($this->session->userdata('user_type') != 'admin')
				{
					$where1 = " and loans.user_id = ".$this->session->userdata('user_id')." ";
					$where2 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
				}
				else
				{
					
					if($branch_type == 'all')
					{
						$where1 = " and loans.user_id = ".$branch_row->user_id." ";
						$where2 = " and loan_payments.user_id = ".$branch_row->user_id." ";
					}
					else
					{
						$where1 = " and loans.user_id = ".$branch_type." ";
						$where2 = " and loan_payments.user_id = ".$branch_type." ";
					}
				}
				
				if($this->session->userdata('user_type') != 'admin')
				{
					$where = " and user_id = ".$this->session->userdata('user_id')." ";
					$where3 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
				}
				else
				{
					if($branch_type == 'all')
					{
						//$where = "";
						$where = " and user_id = ".$branch_row->user_id." ";
						$where3 = " and loan_payments.user_id = ".$branch_row->user_id." ";
					}
					else
					{
						$where = " and user_id = ".$branch_type." ";
						$where3 = " and loan_payments.user_id = ".$branch_type." ";
					}
					
				}
			}
			else
			{
				
				$start_date = $myHelpers->global_lib->get_timestamp_from_date($myHelpers->global_lib->get_default_date('',time()));
				$end_date = $myHelpers->global_lib->get_timestamp_from_date($myHelpers->global_lib->get_default_date('',time()),'end');
				
				
				if($this->session->userdata('user_type') != 'admin')
				{
					$where1 = " and loans.user_id = ".$this->session->userdata('user_id')." ";
					$where2 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
				}
				else
				{
					//$where1 = "";
					//$where2 = "";
					$where1 = " and loans.user_id = ".$branch_row->user_id." ";
					$where2 = " and loan_payments.user_id = ".$branch_row->user_id." ";
				}
				
				if($this->session->userdata('user_type') != 'admin')
				{
					$where = " and user_id = ".$this->session->userdata('user_id')." ";
					$where3 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
				}
				else
				{
					$where = " and user_id = ".$branch_row->user_id." ";
					$where3 = " and loan_payments.user_id = ".$branch_row->user_id." ";
				}	//$where = "";
			}
			
			
			/*
			$capital_account_query = "select distinct (loan_id) from capital_account where payment_date between '".$start_date."' and '".$end_date."' and payment_out != '0'";
			$personal_loan_payment_out_query = "select sum(principal_amount) as total_principal_amount from loans
			
			where  loans.entry_date between '".$start_date."' and '".$end_date."'
			and loans.loan_id in ($capital_account_query)
			and loans.loan_type = 'personal' $where1
			order by loans.loan_id desc";
			*/
			
			$personal_loan_payment_out_query = "select sum(payment_out) as total_principal_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'ploan' and transaction = 'loan' $where";
			
			$today_loan_detail = $this->Common_model->commonQuery($personal_loan_payment_out_query);
			
			if($today_loan_detail->num_rows() > 0)
			{
				$t_l_d_row = $today_loan_detail->row();
				$today_total_personal_loan_count += $t_l_d_row->total_principal_amount;
			}
			
			/*
			$vehicle_loan_payment_out_query = "select sum(principal_amount) as total_principal_amount from loans
			
			where  loans.entry_date between '".$start_date."' and '".$end_date."'
			and loans.loan_id in ($capital_account_query)
			and loans.loan_type = 'vehicle' $where1
			order by loans.loan_id desc";
			*/
			
			$vehicle_loan_payment_out_query = "select sum(payment_out) as total_principal_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'vloan' and transaction = 'loan' $where";
			
			$today_loan_detail = $this->Common_model->commonQuery($vehicle_loan_payment_out_query);
			
			if($today_loan_detail->num_rows() > 0)
			{
				$t_l_d_row = $today_loan_detail->row();
				$today_total_vehicle_loan_count += $t_l_d_row->total_principal_amount;
			}
			
			
			/*
			$query = "select sum(deposit_amount) as total_deposit_amount , sum(penalty_amount) as total_penalty_amount,
			sum(undeposite_penalty_deposited) as total_undeposite_penalty_amount
			from loan_payments 
			
			inner join loans on loans.loan_id = loan_payments.loan_id 
			where loan_payments.entry_date between '".$start_date."' and '".$end_date."'
			$where2 $where1
			and loans.loan_type = 'personal' and loan_payments.advanced_emi = 'no'
			order by loan_payments.payment_id desc ";
			*/
			
			$query = "select sum(payment_in) as total_deposit_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'ploan' and transaction = 'emi' $where";
			
			
			$query = "select sum(loan_payments.deposit_amount) as total_deposit_amount from loan_payments
			where loan_payments.loan_id in 
			( select distinct (loan_id) from capital_account where trans_type = 'ploan' and transaction = 'emi' $where  )
			and payment_date between '".$start_date."' and '".$end_date."' and payment_mode='cash'";
			
			
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$today_personal_loan_emi_amount_count += $t_c_r_d_row->total_deposit_amount;
				
			}
			
			$query = "select sum(payment_in) as total_penalty_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'ploan' and transaction = 'penalty' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$today_personal_loan_penlty_amount_count += $t_c_r_d_row->total_penalty_amount;
				
			}
			
			/*
			$query = "select sum(deposit_amount) as total_advance_amount 
			from loan_payments 
			inner join loans on loans.loan_id = loan_payments.loan_id 
			where loan_payments.entry_date between '".$start_date."' and '".$end_date."'
			$where2 $where1
			and loans.loan_type = 'personal' and loan_payments.advanced_emi = 'yes'
			order by loan_payments.payment_id desc ";*/
			
			$query = "select sum(payment_in) as total_advance_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'ploan' and transaction = 'emi_advance' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$advance_emi_count += $t_c_r_d_row->total_advance_amount;
				
			}
			
			/*
			$query = "select sum(deposit_amount) as total_deposit_amount , sum(penalty_amount) as total_penalty_amount,
			sum(undeposite_penalty_deposited) as total_undeposite_penalty_amount
			from loan_payments 
			inner join loans on loans.loan_id = loan_payments.loan_id 
			where loan_payments.entry_date between '".$start_date."' and '".$end_date."'
			$where2 $where1
			and loans.loan_type = 'vehicle' and loan_payments.advanced_emi = 'no'
			order by loan_payments.payment_id desc ";
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$today_vehicle_loan_emi_amount_count += $t_c_r_d_row->total_deposit_amount;
				$today_vehicle_loan_penlty_amount_count += $t_c_r_d_row->total_penalty_amount;
				$today_vehicle_loan_penlty_amount_count += $t_c_r_d_row->total_undeposite_penalty_amount;	
			}
			
			$query = "select sum(deposit_amount) as total_advance_amount 
			from loan_payments 
			inner join loans on loans.loan_id = loan_payments.loan_id 
			where loan_payments.entry_date between '".$start_date."' and '".$end_date."'
			$where2 $where1
			and loans.loan_type = 'vehicle' and loan_payments.advanced_emi = 'yes'
			order by loan_payments.payment_id desc ";
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$advance_emi_count += $t_c_r_d_row->total_advance_amount;
				
			}
			*/
			
			$query = "select sum(payment_in) as total_deposit_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'vloan' and transaction = 'emi' $where";
			
			
			$query = "select sum(loan_payments.deposit_amount) as total_deposit_amount from loan_payments
			where loan_payments.loan_id in 
			( select distinct (loan_id) from capital_account where trans_type = 'vloan' and transaction = 'emi' 
			  $where  )
			and payment_date between '".$start_date."' and '".$end_date."' and payment_mode = 'cash'";
			
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$today_vehicle_loan_emi_amount_count += $t_c_r_d_row->total_deposit_amount;
				
			}
			
			$query = "select sum(payment_in) as total_penalty_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'vloan' and transaction = 'penalty' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$today_vehicle_loan_penlty_amount_count += $t_c_r_d_row->total_penalty_amount;
				
			}
			
			$query = "select sum(payment_in) as total_advance_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'vloan' and transaction = 'emi_advance' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$advance_emi_count += $t_c_r_d_row->total_advance_amount;
				
			}
			
			/*$capital_amount_query = "select sum(payment_in) as payment_in,	sum(payment_out) as payment_out
										from capital_account 
										where payment_date < $start_date $where";
										
			$capital_amount_row = $this->Common_model->commonQuery($capital_amount_query);
			
			$cur_row = $capital_amount_row->row();
			
			$capital_account = ($cur_row->payment_in - $cur_row->payment_out);							
										*/
			
			
			
			$capital_amount_payment_in_query = "select sum(payment_in) as payment_in,	sum(payment_out) as payment_out
										from capital_account 
										where payment_date < $start_date $where";
										
										
			$capital_amount_row = $this->Common_model->commonQuery($capital_amount_payment_in_query);
			
			$cur_row = $capital_amount_row->row();
			
			$cur_payment_in = 	$cur_row->payment_in;	
			
			/**		2	*/
			$capital_amount_payment_in_query = "select sum(payment_in) as payment_in,	sum(payment_out) as payment_out
										from capital_account 
										where payment_date > $start_date and payment_date < $end_date and trans_type = 'capital' $where  ";
										
										
			$capital_amount_row = $this->Common_model->commonQuery($capital_amount_payment_in_query);
			
			$cur_row = $capital_amount_row->row();
			
			
			$cur_payment_in  += 	$cur_row->payment_in;	
			$cur_payment_in  -= 	$cur_row->payment_out;	
			
			/**		3		**/
			
			
			$capital_amount_payment_out_query = "select sum(payment_in) as payment_in,	sum(payment_out) as payment_out
										from capital_account 
										where payment_date < $start_date $where";	


			$capital_amount_row = $this->Common_model->commonQuery($capital_amount_payment_out_query);
			
			$cur_row = $capital_amount_row->row();
			
			$cur_payment_out = 	$cur_row->payment_out;												
		
			
			$capital_account = ($cur_payment_in - $cur_payment_out);
			
			/*** 	4	**/
			
			
			$query = "select sum(amount) as total_bank_deposit_amount from bank_book
			where pay_date < '".$start_date."'
			and bb_mode = 'deposit' and transaction_mode = 'cash' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$prev_bank_deposit_amount = $t_c_r_d_row->total_bank_deposit_amount;
				$capital_account = $capital_account - $prev_bank_deposit_amount;
			}
			
			/*	5	*/
			
			/*$sql = "select sum(principal_amount * file_charge / 100) as total_file_charge from loans 
					where loans.entry_date < '".$start_date."' and loan_mode='cheque'
					$where";
			$total_file_charge_result = $myHelpers->Common_model->commonQuery("$sql");
			$total_file_charge = 0;
			if($total_file_charge_result->num_rows() > 0)
			{
				$total_file_charge_row = $total_file_charge_result->row();
				//$capital_account += round($total_file_charge_row->total_file_charge);
			}
			*/
			
			$sql = "select sum(principal_amount * file_charge / 100) as total_file_charge from loans 
					where loans.entry_date between '".$start_date."' and '".$end_date."' and loan_mode='cash'
					$where";
			$total_file_charge_result = $myHelpers->Common_model->commonQuery("$sql");
			$total_file_charge = 0;
			if($total_file_charge_result->num_rows() > 0)
			{
				$total_file_charge_row = $total_file_charge_result->row();
				$total_file_charge += round($total_file_charge_row->total_file_charge);
			}
			
			$query = "select sum(payment_in) as total_file_charage_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and transaction = 'file_charge' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$total_file_charge += $t_c_r_d_row->total_file_charage_amount;
				
			}
			
			
			$query = "select sum(amount) as total_bank_deposit_amount from bank_book
			where pay_date between '".$start_date."' and '".$end_date."'
			and bb_mode = 'deposit' and transaction_mode = 'cash' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$total_bank_deposit_amount = $t_c_r_d_row->total_bank_deposit_amount;
				
			}else{
			
				$total_bank_deposit_amount  = 0;
			}
			
			$query = "select sum(payment_out) as total_expenses_amount from capital_account
			where payment_date between '".$start_date."' and '".$end_date."'
			and trans_type = 'expenses' $where";
			
			$today_cash_received_detail = $this->Common_model->commonQuery($query);
			if($today_cash_received_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_cash_received_detail->row();
				$total_expenses_amount = $t_c_r_d_row->total_expenses_amount;
				
			}
			else $total_expenses_amount = 0;

		?>	  
		  <div class="row">
            <div class="col-xs-12 box-header">
              <h3 class="box-title" style="text-align:center; display:block;">
                <?php echo ucfirst($branch_row->user_name).' '.mlx_get_lang("Branch"); ?>
              </h3>
            </div>
          </div>
          

         
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th><?php echo mlx_get_lang("Particulars"); ?></th>
				  <th style="text-align: right"><?php echo mlx_get_lang("Received"); ?></th>
				  <th style="text-align: right"><?php echo mlx_get_lang("Payment"); ?></th>
				  
                </tr>
              </thead>
              <tbody>
			  
				<tr>
					<td><?php echo mlx_get_lang("Opening Balance"); ?></td>
					<td style="text-align: right">
						<?php 
							if(isset($capital_account) && !empty($capital_account))
							{	
								echo $this->global_lib->moneyFormaterWithoutSymbol($capital_account);
								$total_received += $capital_account;
							}
							else
							{								
								echo $this->global_lib->moneyFormaterWithoutSymbol(0);
							}
						?>
					</td>
					<td style="text-align: right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol(0); ?></td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Personal Loan (EMI)"); ?></td>
					<td style="text-align: right">
						<?php 
						if(isset($today_personal_loan_emi_amount_count)) 
						{	
							echo $this->global_lib->moneyFormaterWithoutSymbol($today_personal_loan_emi_amount_count); 
							$total_received += $today_personal_loan_emi_amount_count;
						}
						else 
							echo $this->global_lib->moneyFormaterWithoutSymbol(0);
						?>
					</td>
					<td style="text-align: right">
						<?php 
							/*if(isset($today_total_personal_loan_count)) 
							{	
								echo $today_total_personal_loan_count; 
								$total_payment += $today_total_personal_loan_count;
							}
							else */echo $this->global_lib->moneyFormaterWithoutSymbol(0);
						?></td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Vehicle Loan (EMI)"); ?></td>
					<td style="text-align: right">
						<?php 
						if(isset($today_vehicle_loan_emi_amount_count)) 
						{	
							echo $this->global_lib->moneyFormaterWithoutSymbol($today_vehicle_loan_emi_amount_count); 
							$total_received += $today_vehicle_loan_emi_amount_count;
						}
						else 
							echo $this->global_lib->moneyFormaterWithoutSymbol(0);
						?>
					</td>
					<td style="text-align: right">
						<?php 
							/*if(isset($today_total_vehicle_loan_count)) 
							{	
								echo $today_total_vehicle_loan_count; 
								$total_payment += $today_total_vehicle_loan_count;
							}
							else */echo $this->global_lib->moneyFormaterWithoutSymbol(0);?></td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Personal Loan Penalty"); ?></td>
					<td style="text-align: right">
						<?php 
						if(isset($today_personal_loan_penlty_amount_count)) 
						{
							echo $this->global_lib->moneyFormaterWithoutSymbol($today_personal_loan_penlty_amount_count); 
							$total_received += $today_personal_loan_penlty_amount_count;
						}
						else 
							echo $this->global_lib->moneyFormaterWithoutSymbol(0);
						?>
					</td>
					<td style="text-align: right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol(0); ?></td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Vehicle Loan Penalty"); ?></td>
					<td style="text-align: right">
						<?php 
						if(isset($today_vehicle_loan_penlty_amount_count)) 
						{
							echo $this->global_lib->moneyFormaterWithoutSymbol($today_vehicle_loan_penlty_amount_count); 
							$total_received += $today_vehicle_loan_penlty_amount_count;
						}
						else 
							echo $this->global_lib->moneyFormaterWithoutSymbol(0);
						?>
					</td>
					<td style="text-align: right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol(0); ?></td>
				</tr>
				
				
				<tr>
					<td><?php echo mlx_get_lang("File Charge"); ?></td>
					
					<td style="text-align: right">
						<?php 
							if(isset($total_file_charge) && !empty($total_file_charge))
							{	
								echo $this->global_lib->moneyFormaterWithoutSymbol($total_file_charge);
								$total_received += $total_file_charge;
								
								//echo  "-". $total_file_charge;
								//$total_payment -=  $total_file_charge;
								
							}
							else 
								echo $this->global_lib->moneyFormaterWithoutSymbol(0);
						?>
					</td>
					<td style="text-align: right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol(0); ?></td>
				</tr>
				
				
				<tr>
					<td><?php echo mlx_get_lang("Advance EMI"); ?></td>
					
					<td style="text-align: right">
					
						<?php 
							if(isset($advance_emi_count) && !empty($advance_emi_count))
							{	
								echo $this->global_lib->moneyFormaterWithoutSymbol($advance_emi_count);
								$total_received += $advance_emi_count;
								
								//echo "-".$advance_emi_count;
								//$total_payment -= $advance_emi_count;
							}
							else 
								echo $this->global_lib->moneyFormaterWithoutSymbol(0);
						?>
					</td>
					<td style="text-align: right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol(0); ?></td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Bank Deposited"); ?></td>
					<td style="text-align: right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol(0); ?></td>
					<td style="text-align: right">
					
						<?php 
							if(isset($total_bank_deposit_amount) && !empty($total_bank_deposit_amount))
							{	
								echo $this->global_lib->moneyFormaterWithoutSymbol($total_bank_deposit_amount);
								$total_payment += $total_bank_deposit_amount;
								
							}
							else 
								echo $this->global_lib->moneyFormaterWithoutSymbol(0);
							
						?>
					</td>
					
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Expenses"); ?></td>
					<td style="text-align: right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol(0); ?></td>
					<td style="text-align: right">
					
						<?php 
							if(isset($total_expenses_amount) && !empty($total_expenses_amount))
							{	
								echo $this->global_lib->moneyFormaterWithoutSymbol($total_expenses_amount);
								$total_payment += $total_expenses_amount;
								
							}
							else 
								echo $this->global_lib->moneyFormaterWithoutSymbol(0);
							
						?>
					</td>
					
				</tr>
				
				<tr>
					<td><strong><?php echo mlx_get_lang("Total"); ?></strong></td>
					<td style="text-align: right">
					<strong>
						<?php 
							
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_received);
						?>
					</td></strong>
					<td style="text-align: right">
						<strong>
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_payment);
						?>
						</strong>
					</td>
				</tr>
				
				<tr>
					<td><strong><?php echo mlx_get_lang("Closing Balance"); ?></strong></td>
					<td style="text-align: right">
						<strong>
						<?php 
							//echo ($capital_account + $total_received) - ($total_payment);
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_received - ($total_payment));
						?>
						</strong>
					</td>
					<td style="text-align: right">
						<strong>
						&nbsp;
						</strong>
					</td>
				</tr>
			
              </tbody>
            </table>
          </div>
        </div>
		
	<?php } }?>		
	
        </div>
		</section><!-- /.content -->
		
		
		
		<section class="content">
			 <!-- this row will not appear when printing -->
          <div class="row no-print">
            <div class="col-xs-12">
			
			 <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right"><?php echo mlx_get_lang("Print"); ?> <i class="fa fa-print"></i> </a>
             
            </div>
          </div>
		</section>
		
  </div><!-- /.content-wrapper -->
  