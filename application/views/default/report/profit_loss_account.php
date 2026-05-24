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
	  <h1> Profit & Loss Account </h1>
	  
	</section>

	
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/profit_loss_account',$attributes); ?>
							
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group specific_date_container" >
										<label>Date</label>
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
											<label>Branch</label>
											<select name="branch" class="form-control select2">
												<option value="all">All Branches</option>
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
                Profit & Loss Account <small style="display:inline;">&nbsp;&nbsp;DATE BETWEN 
				<?php
					if(isset($current_date) && !empty($current_date)) 
					{
						$date_explode = explode('-',$current_date);
						echo '<strong>'.trim($date_explode[0]).'</strong> TO <strong>'.trim($date_explode[1]).'</strong>';
					}
					else if(isset($_POST['loan_dates']) && !empty($_POST['loan_dates']))
					{	
						$date_explode = explode('-',$_POST['loan_dates']);
						echo '<strong>'.trim($date_explode[0]).'</strong> TO <strong>'.trim($date_explode[1]).'</strong>';
					}
					else
					{	
						echo '<strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong> TO <strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong>';
						
					}
						
				?>
				</small>
                <small class="pull-right">
				<?php 
					echo 'Date : '.$myHelpers->global_lib->get_default_date('',time()); ?></small>
              </h2>
            </div><!-- /.col -->
          </div>
		  
	
          <?php 
		  if(isset($branch_list) && $branch_list->num_rows() > 0)
			{
			
			foreach($branch_list->result() as $branch_row)
			{
		  
		  $interest_per_month_count = 0;
		  $today_loan_penlty_amount_count = 0;
		  $total_file_charge = 0;
		  $total_income = 0;
		  $total_expense_count = 0;
		  $total_expenses = 0;
		  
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
			
			/*
		    $personal_loan_payment_out_query = "select * from loans
			where entry_date between '".$start_date."' and '".$end_date."'
			 $where1";
			*/
			$loan_interest_query = "SELECT sum(interest_per_month) as total_interest FROM `loans` 
			inner join loan_payments lp on lp.loan_id = loans.loan_id
			and lp.deposit_amount > 0
			where loans.entry_date between '".$start_date."' and '".$end_date."' $where1";
			
			$today_loan_interest_detail = $this->Common_model->commonQuery($loan_interest_query);
			if($today_loan_interest_detail->num_rows() > 0)
			{
				$today_loan_detail_row = $today_loan_interest_detail->row();
				$interest_per_month_count += $today_loan_detail_row->total_interest;
			}
			
			$loan_penalty_query = "SELECT sum(penalty_deposited) as total_penalty_amount FROM `loans` 
			inner join loan_payments lp on lp.loan_id = loans.loan_id
			and lp.penalty_deposited > 0
			where loans.entry_date between '".$start_date."' and '".$end_date."' $where1";
			
			$today_loan_penalty_detail = $this->Common_model->commonQuery($loan_penalty_query);
			if($today_loan_penalty_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_loan_penalty_detail->row();
				$today_loan_penlty_amount_count += $t_c_r_d_row->total_penalty_amount;
				
			}
			
			
			$file_charge_query = "SELECT sum(principal_amount*file_charge/100) as total_file_charge FROM loans 
			where loans.entry_date between '".$start_date."' and '".$end_date."' $where1";
			
			$today_file_charge_detail = $this->Common_model->commonQuery($file_charge_query);
			if($today_file_charge_detail->num_rows() > 0)
			{
				$t_c_r_d_row = $today_file_charge_detail->row();
				$total_file_charge += $t_c_r_d_row->total_file_charge;
				
			}
			
			$exp_row = '';
			$expenses_query = "SELECT * FROM expenses 
			where entry_date between '".$start_date."' and '".$end_date."' 
			$where 
			order by exp_id DESC";
			$today_expenses_detail = $this->Common_model->commonQuery($expenses_query);
			if($today_expenses_detail->num_rows() > 0)
			{
				
				foreach($today_expenses_detail->result() as $exps_row)
				{
					$total_expenses += $exps_row->amount;
					$exp_row .= '<tr><td style="padding-left:20px;">'.$exps_row->remarks.'</td><td align="right">'.$exps_row->amount.'</td></tr>';
				}
				
			}
		  ?>
		<div class="row">
            <div class="col-xs-12 box-header">
              <h3 class="box-title" style="text-align:center; display:block;">
                <?php echo ucfirst($branch_row->user_name).' Branch'; ?>
              </h3>
            </div>
          </div>
         
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table"><!--table-striped-->
              <thead>
                <tr>
                  <th>S.No.</th>
				  <th>Income</th>
				  <th align="right" style="text-align:right;">Amount</th>
				  <th>S.No.</th>
				  <th>Expenses</th>
				  <th align="right" style="text-align:right;">Amount</th>
				</tr>
              </thead>
              <tbody>
				<tr>
					<td>1</td>
					<td>Interest Loan Received</td>
					<td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($interest_per_month_count); 
						$total_income += $interest_per_month_count;?>
					</td>
					<td>1</td>
					<td>All Expenses
						<table style="width:100%;">
							<?php echo $exp_row; ?>
						</table>
					</td>
					<td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_expenses); 
								$total_expense_count += $total_expenses;
					?></td>
				</tr>
				<tr>
					<td>2</td>
					<td>Panalty</td>
					<td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($today_loan_penlty_amount_count); 
						$total_income += $today_loan_penlty_amount_count;
					?></td>
					<td></td>
					<td></td>
					<td align="right"></td>
				</tr>
				<tr>
					<td>3</td>
					<td>Loan File Charge</td>
					<td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_file_charge); 
						$total_income += $total_file_charge;
					?></td>
					<td></td>
					<td></td>
					<td align="right"></td>
				</tr>
				
			  </tbody>
			  <tfoot>
				<tr>
					<td></td>
					<td style="text-align:right;"><strong>Total Income</strong></td>
					<td align="right"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_income);?></strong></td>
					<td></td>
					<td style="text-align:right;"><strong>Total Expenses</strong></td>
					<td align="right"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_expense_count); ?></strong></td>
				</tr>
				<tr>
					<td></td>
					<td style="text-align:right;"><strong></strong></td>
					<td align="right"><strong><?php //echo $total_income;?></strong></td>
					<td></td>
					<td style="text-align:right;"><strong>Profit</strong></td>
					<td align="right"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_income - $total_expense_count); ?></strong></td>
				</tr>
				<tr>
					<td></td>
					<td></td>
					<td align="right" style="border-top: 1px solid; border-bottom: 1px solid;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_income);?></strong></td>
					<td></td>
					<td></td>
					<td align="right" style="border-top: 1px solid; border-bottom: 1px solid;"><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_income); ?></strong></td>
				</tr>
			  </tfoot>
            </table>
          </div>
        </div>
			<?php } } ?>
	
			
        </div>
		<br>
		<div class="row no-print">
            <div class="col-xs-12">
			
			 <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right">Print <i class="fa fa-print"></i> </a>
             
            </div>
          </div>
		  
		</section><!-- /.content -->
		
		
		
		
          
		
		
  </div><!-- /.content-wrapper -->
  