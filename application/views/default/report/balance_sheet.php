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
	  <h1> <?php echo mlx_get_lang("Balance Sheet"); ?> </h1>
	  
	</section>

	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/balance_sheet',$attributes); ?>
							
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group specific_date_container">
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
                <?php echo mlx_get_lang("Balance Sheet"); ?> <small style="display:inline;">&nbsp;&nbsp;<?php echo mlx_get_lang("DATE BETWEN"); ?>
				<?php
					if(isset($current_date) && !empty($current_date)) 
					{
						$date_explode = explode('-',$current_date);
						echo '<strong>'.trim($date_explode[0]).'</strong> '.mlx_get_lang("TO").
						' <strong>'.trim($date_explode[1]).'</strong>';
					}
					else if(isset($_POST['loan_dates']) && !empty($_POST['loan_dates']))
					{	
						$date_explode = explode('-',$_POST['loan_dates']);
						echo '<strong>'.trim($date_explode[0]).'</strong> '.mlx_get_lang("TO").
						' <strong>'.trim($date_explode[1]).'</strong>';
					}
					else
					{	
						echo '<strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong> '.mlx_get_lang("TO").
						' <strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong>';
					}
						
				?>
				</small>
                <small class="pull-right">
				<?php 
					echo mlx_get_lang("Date").' :- '.$myHelpers->global_lib->get_default_date('',time()); ?></small>
              </h2>
            </div><!-- /.col -->
          </div>
		  
	
          <?php 
		  if(isset($branch_list) && $branch_list->num_rows() > 0)
			{
			
			foreach($branch_list->result() as $branch_row)
			{
		  
			$cash_file_charge_amount_count = 0;
			$cheque_file_charge_amount_count = 0;
			$loan_cash_emi_count = 0;
			$loan_cheque_emi_count = 0;
			$loan_cash_penalty_count = 0;
			$loan_cheque_penalty_count = 0;
			$total_loan_count = 0;
			$total_expenses = 0;
			$total_expenses_cheque = 0;
			$total_cash_income = 0;
			$total_cheque_income = 0;
			$total_cash_expenses = 0;
			$total_cheque_expenses = 0;
			$bank_opening_balance = 0;
			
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
					$where = " and user_id = ".$this->session->userdata('user_id')." ";
					$where1 = " and loans.user_id = ".$this->session->userdata('user_id')." ";
					$where2 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
				}
				else
				{
					if($branch_type == 'all')
					{
						$where = " and user_id = ".$branch_row->user_id." ";
						$where1 = " and loans.user_id = ".$branch_row->user_id." ";
						$where2 = " and loan_payments.user_id = ".$branch_row->user_id." ";
					}
					else
					{
						$where = " and user_id = ".$branch_type." ";
						$where1 = " and loans.user_id = ".$branch_type." ";
						$where2 = " and loan_payments.user_id = ".$branch_type." ";
					}
					
				}
				
			}
			else
			{
				
				$start_date = $myHelpers->global_lib->get_timestamp_from_date($myHelpers->global_lib->get_default_date('',time()));
				$end_date = $myHelpers->global_lib->get_timestamp_from_date($myHelpers->global_lib->get_default_date('',time()),'end');
				
				if($this->session->userdata('user_type') != 'admin')
				{
					$where = " and user_id = ".$this->session->userdata('user_id')." ";
					$where1 = " and loans.user_id = ".$this->session->userdata('user_id')." ";
					$where2 = " and loan_payments.user_id = ".$this->session->userdata('user_id')." ";
				}
				else
				{
					$where = " and user_id = ".$branch_row->user_id." ";
					$where1 = " and loans.user_id = ".$branch_row->user_id." ";
					$where2 = " and loan_payments.user_id = ".$branch_row->user_id." ";
				}
				
			}
			
			/*file charge*/
			$loan_penalty_query = "SELECT sum(principal_amount*file_charge/100) as total_file_charge FROM `loans` 
			WHERE loan_mode = 'cash'
			and entry_date between '".$start_date."' and '".$end_date."' $where1";
			
			$today_loan_penalty_detail = $this->Common_model->commonQuery($loan_penalty_query);
			if($today_loan_penalty_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_loan_penalty_detail->row();
				$cash_file_charge_amount_count += $t_c_r_d_row->total_file_charge;
				
			}
			
			$loan_penalty_query = "SELECT sum(principal_amount*file_charge/100) as total_file_charge FROM `loans` 
			WHERE loan_mode = 'cheque'
			and entry_date between '".$start_date."' and '".$end_date."' $where1";
			
			$today_loan_penalty_detail = $this->Common_model->commonQuery($loan_penalty_query);
			if($today_loan_penalty_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_loan_penalty_detail->row();
				$cheque_file_charge_amount_count += $t_c_r_d_row->total_file_charge;
				
			}
			
			/*Emi */
			$loan_emi_query = "SELECT sum(deposit_amount) as total_emi_deposit FROM `loan_payments`
			WHERE payment_mode = 'cash' and deposit_amount > 0
			and entry_date between '".$start_date."' and '".$end_date."' $where";
			
			$loan_emi_cash_detail = $this->Common_model->commonQuery($loan_emi_query);
			if($loan_emi_cash_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $loan_emi_cash_detail->row();
				$loan_cash_emi_count += $t_c_r_d_row->total_emi_deposit;
			}
			
			$loan_emi_query = "SELECT sum(deposit_amount) as total_emi_deposit FROM `loan_payments`
			WHERE payment_mode = 'cheque' and deposit_amount > 0
			and entry_date between '".$start_date."' and '".$end_date."' $where";
			
			$loan_emi_cheque_detail = $this->Common_model->commonQuery($loan_emi_query);
			if($loan_emi_cheque_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $loan_emi_cheque_detail->row();
				$loan_cheque_emi_count += $t_c_r_d_row->total_emi_deposit;
			}
			
			/*Panalty*/
			$loan_penlaty_query = "SELECT sum(penalty_deposited) as total_penalty_deposit FROM `loan_payments`
			WHERE payment_mode = 'cash' and penalty_deposited > 0
			and entry_date between '".$start_date."' and '".$end_date."' $where";
			
			$loan_penalty_cash_detail = $this->Common_model->commonQuery($loan_penlaty_query);
			if($loan_penalty_cash_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $loan_penalty_cash_detail->row();
				$loan_cash_penalty_count += $t_c_r_d_row->total_penalty_deposit;
			}
			
			$loan_penlaty_query = "SELECT sum(penalty_deposited) as total_penalty_deposit FROM `loan_payments`
			WHERE payment_mode = 'cheque' and penalty_deposited > 0
			and entry_date between '".$start_date."' and '".$end_date."' $where";
			
			$loan_penalty_cash_detail = $this->Common_model->commonQuery($loan_penlaty_query);
			if($loan_penalty_cash_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $loan_penalty_cash_detail->row();
				$loan_cheque_penalty_count += $t_c_r_d_row->total_penalty_deposit;
			}
			
			/*Loans*/
			$loan_query = "SELECT sum(principal_amount) as total_principal_amount FROM `loans` 
			where loans.entry_date between '".$start_date."' and '".$end_date."' $where1";
			
			$today_loan_detail = $this->Common_model->commonQuery($loan_query);
			if($today_loan_detail->num_rows() > 0)
			{
				$today_loan_detail_row = $today_loan_detail->row();
				$total_loan_count += $today_loan_detail_row->total_principal_amount;
			}
			
			/*cash expenses*/
			$expenses_query = "SELECT * FROM expenses 
			where entry_date between '".$start_date."' and '".$end_date."' and 	payment_mode = 'cash'
			$where";
			$today_expenses_detail = $this->Common_model->commonQuery($expenses_query);
			if($today_expenses_detail->num_rows() > 0)
			{
				
				foreach($today_expenses_detail->result() as $exps_row)
				{
					$total_expenses += $exps_row->amount;
				}
				
			}
			
			/*cheque expenses*/
			$expenses_query = "SELECT * FROM expenses 
			where entry_date between '".$start_date."' and '".$end_date."' and 	payment_mode = 'cheque'
			$where";
			$today_expenses_detail = $this->Common_model->commonQuery($expenses_query);
			if($today_expenses_detail->num_rows() > 0)
			{
				
				foreach($today_expenses_detail->result() as $exps_row)
				{
					$total_expenses_cheque += $exps_row->amount;
				}
				
			}
			
			/*capital account*/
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
			
			
			/*bank book opening balance*/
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
			
			$bank_opening_balance += ($total_deposite->deposite - $total_withdrawl->withdrawl);
			
			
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
            <table class="table <!--table-striped-->">
              <thead>
                <tr>
                  <th><?php echo mlx_get_lang("Received"); ?></th>
				  <th style="text-align:right;"><?php echo mlx_get_lang("Cash"); ?></th>
				  <th style="text-align:right;"><?php echo mlx_get_lang("Bank"); ?></th>
				  <th><?php echo mlx_get_lang("Payment"); ?></th>
				  <th style="text-align:right;"><?php echo mlx_get_lang("Cash"); ?></th>
				  <th style="text-align:right;"><?php echo mlx_get_lang("Bank"); ?></th>
				</tr>
              </thead>
              <tbody>
			  
				<tr>
					<td><?php echo mlx_get_lang("Opening Balance"); ?></td>
					<td style="text-align:right;"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($capital_account);$total_cash_income += $capital_account; ?></td>
					<td style="text-align:right;"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($bank_opening_balance); $total_cheque_income += $bank_opening_balance;?></td>
					<td><?php echo mlx_get_lang("Loan"); ?></td>
					<td style="text-align:right;"></td>
					<td style="text-align:right;">
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_loan_count); 
							$total_cheque_expenses += $total_loan_count;
						?>
					</td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Panalty"); ?></td>
					<td style="text-align:right;">
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($loan_cash_penalty_count); 
							$total_cash_income += $loan_cash_penalty_count;
						?>
					</td>
					<td style="text-align:right;">
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($loan_cheque_penalty_count); 
							$total_cheque_income += $loan_cheque_penalty_count;
						?>
					</td>
					<td><?php echo mlx_get_lang("Expenses"); ?></td>
					<td style="text-align:right;">
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_expenses); 
							$total_cash_expenses += $total_expenses;
						?>
					</td>
					<td style="text-align:right;">
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_expenses_cheque);
							$total_cheque_expenses += $total_expenses_cheque;
						?>
					</td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Loan File Charge"); ?></td>
					<td style="text-align:right;"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($cash_file_charge_amount_count); 
												$total_cash_income += $cash_file_charge_amount_count;?></td>
					<td style="text-align:right;"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($cheque_file_charge_amount_count); 
											$total_cheque_income += $cheque_file_charge_amount_count; ?></td>
					<td></td>
					<td style="text-align:right;"></td>
					<td style="text-align:right;"></td>
				</tr>
				
				<tr>
					<td><?php echo mlx_get_lang("Loan EMI"); ?></td>
					<td style="text-align:right;"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_cash_emi_count);
											$total_cash_income += $loan_cash_emi_count;?></td>
					<td style="text-align:right;"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_cheque_emi_count); 
											$total_cheque_income += $loan_cheque_emi_count;?></td>
					<td></td>
					<td style="text-align:right;"></td>
					<td style="text-align:right;"></td>
				</tr>
				
              </tbody>
			  <tfoot>
				<tr>
					<td></td>
					<td style="text-align:right;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_cash_income); ?></strong></td>
					<td style="text-align:right;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_cheque_income);?></strong></td>
					<td></td>
					<td style="text-align:right;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_cash_expenses); ?></strong></td>
					<td style="text-align:right;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_cheque_expenses); ?></strong></td>
				</tr>
				<tr>
					<td></td>
					<td></td>
					<td></td>
					<td style="text-align:right;"><strong><?php echo mlx_get_lang("Closing Balance"); ?></strong></td>
					<td style="text-align:right; border-top: 1px solid; border-bottom: 1px solid;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_cash_income - $total_cash_expenses); ?></strong></td>
					<td style="text-align:right; border-top: 1px solid; border-bottom: 1px solid;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_cheque_income - $total_cheque_expenses); ?></strong></td>
				</tr>
			  </tfoot>
            </table>
          </div>
        </div>
		
		<?php } } ?>
	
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
  