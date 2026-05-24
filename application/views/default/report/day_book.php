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
	  <h1> <?php echo mlx_get_lang("Day Book"); ?> </h1>
	  
	</section>

	
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/day_book',$attributes); ?>
							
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
                <?php echo mlx_get_lang("Day Book"); ?> <small style="display:inline;">&nbsp;&nbsp;<?php echo mlx_get_lang("DATE BETWEN "); ?>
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
						echo '<strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong> TO <strong>'.$myHelpers->global_lib->get_default_date('',time()).'</strong>';
						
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
		$i = 0;
		$branch_debit_total = 0;
		$branch_credit_total = 0;
		foreach($branch_list->result() as $branch_row)
		{
			$i++;
			$today_total_vehicle_loan_count = 0;
			$today_total_personal_loan_count = 0;
			$today_vehicle_loan_emi_amount_count = 0;
			$today_personal_loan_emi_amount_count = 0;
			$today_vehicle_loan_penlty_amount_count = 0;
			$today_personal_loan_penlty_amount_count = 0;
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
					$where = " and user_id = ".$this->session->userdata('user_id')." ";
				else
				{
					if($branch_type == 'all')
					{
						$where = " and user_id = ".$branch_row->user_id." ";
						$where_cap_user = " and ca.user_id = ".$branch_row->user_id." ";
					}
					else
					{
						$where = " and user_id = ".$branch_type." ";
						$where_cap_user = " and ca.user_id = ".$branch_type." ";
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
					$where_cap_user = " and ca.user_id = ".$this->session->userdata('user_id')." ";
					
				}
				else
				{
					$where = " and user_id = ".$branch_row->user_id." ";
					$where_cap_user = " and ca.user_id = ".$branch_row->user_id." ";
					
				}
			}
			
		$query  = " select * from capital_account 
		where payment_date between '".$start_date."' and '".$end_date."'
		$where 		order by cap_acc_id desc ";
		
		$query  = " select *,sum(payment_in) as total_payment from capital_account 
		where payment_date between '".$start_date."' and '".$end_date."'
		$where 		
		group by payment_date
		order by cap_acc_id desc ";
		
		
		//$today_capita_cash_detail = $this->Common_model->commonQuery($query); 
		
		/*
		$query = "SELECT * FROM capital_account ca
inner join loan_payments lp on lp.entry_date = ca.payment_date
WHERE ca.payment_date between '".$start_date."' and '".$end_date."' 
		$where_cap_user 		
		group by lp.payment_id		
		order by cap_acc_id desc ";
		*/
		$today_capita_cash_detail = $this->Common_model->commonQuery($query); 
		
		
		$today_bank_detail = $this->Common_model->commonQuery("
		select * from bank_book 
		where entry_date between '".$start_date."' and '".$end_date."'
		$where
		order by bb_id desc "); 
		
		$total_debit_account = 0;
		$total_credit_account = 0;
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
				  <th><?php echo mlx_get_lang("Date"); ?></th>
				  <th><?php echo mlx_get_lang("Particulars"); ?></th>
				  <th style="text-align: right"><?php echo mlx_get_lang("Received Amt"); ?></th>
				  <th style="text-align: right"><?php echo mlx_get_lang("Credit Amt"); ?></th>
				  <th><?php echo mlx_get_lang("Mode"); ?></th>
				  <th><?php echo mlx_get_lang("Cheque/DD Details"); ?></th>
				  <!--<th>Account No.</th>-->
                </tr>
              </thead>
              <tbody>
			  
			  <?php if($today_capita_cash_detail->num_rows() > 0)
			  {
				  
				  foreach($today_capita_cash_detail->result() as $cap_row)
				  {
					    
			  ?>
				<tr>
					<td><?php echo $myHelpers->global_lib->get_default_date('',$cap_row->payment_date); ?></td>
					
					<td><?php echo $cap_row->payment_log; 
							
						$customer_detail = $myHelpers->Common_model->commonQuery("select * from loans
						inner join customers on customers.customer_ID = loans.customer_ID
						where loans.loan_id = $cap_row->loan_id");
						if($customer_detail->num_rows() > 0)
						{
							$l_d_row = $customer_detail->row();
							echo ' - '.ucfirst($l_d_row->customer_name);
						}
					
					?></td>
					<td style="text-align: right">
						<?php 
						
						echo $this->global_lib->moneyFormaterWithoutSymbol($cap_row->total_payment); 
						$total_debit_account += $cap_row->total_payment;
						
						
						//echo $cap_row->deposit_amount; 
						//$total_debit_account += $cap_row->deposit_amount;
						?>
					</td>
					<td style="text-align: right">
						<?php echo $this->global_lib->moneyFormaterWithoutSymbol($cap_row->payment_out);
						$total_credit_account += $cap_row->payment_out;						
						?>
					</td>
					<td><?php echo mlx_get_lang("Cash"); ?></td>
					<td>-</td>
					<!--<td>-</td>-->
				</tr>
			  <?php } }?>
				
				<?php if($today_bank_detail->num_rows() > 0)
			  {
				  foreach($today_bank_detail->result() as $bank_row)
				  {
					  
			  ?>
				<tr class="something">
					<td><?php echo $myHelpers->global_lib->get_default_date('',$bank_row->entry_date); ?></td>
					
					<td><?php echo $bank_row->remarks; 
						$customer_detail = $myHelpers->Common_model->commonQuery("select * from loans
						inner join customers on customers.customer_ID = loans.customer_ID
						where loans.loan_id = $bank_row->loan_id");
						if($customer_detail->num_rows() > 0)
						{
							$l_d_row = $customer_detail->row();
							echo ' - '.ucfirst($l_d_row->customer_name);
						}?></td>
					<td style="text-align: right">
						<?php 
						//if($bank_row->bb_mode == 'deposit')
						if($bank_row->bb_mode == 'withdrawl')
						{
							echo $this->global_lib->moneyFormaterWithoutSymbol($bank_row->amount); 
							//$total_debit_account += $bank_row->amount;
							$total_debit_account += $bank_row->amount;
						}	
						else
							echo 0;?>
					</td>
					<td style="text-align: right">
						<?php 
						//if($bank_row->bb_mode == 'withdrawl')
						if($bank_row->bb_mode == 'deposit')
						{	
							echo $this->global_lib->moneyFormaterWithoutSymbol($bank_row->amount);
							//$total_credit_account += $bank_row->amount;	
							$total_credit_account += $bank_row->amount;	
						}
						else
							echo 0;?>
					</td>
					<td><?php echo ucfirst($bank_row->transaction_mode); ?></td>
					<td><?php echo $bank_row->cheque_no.' - '.$bank_row->bank_name; ?></td>
					<!--<td>-</td>-->
				</tr>
			  <?php } }?>
				
				<tr>
					<td>&nbsp;</td>
					<td><strong><?php echo mlx_get_lang("Branch Total"); ?></strong></td>
					<td style="text-align: right">
					<strong>
						<?php 
							$branch_debit_total += $total_debit_account;
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_debit_account);
						?>
						</strong>
					</td>
					<td style="text-align: right">
					<strong>
						<?php 
							$branch_credit_total += $total_credit_account;
							echo $this->global_lib->moneyFormaterWithoutSymbol($total_credit_account);
						?>
						</strong>
					</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<!--<td>&nbsp;</td>-->
				</tr>
				<?php if($branch_list->num_rows() == $i && $this->session->userdata('user_type') == 'admin') { ?>
				<tr>
					<td>&nbsp;</td>
					<td><strong><?php echo mlx_get_lang("Grand Total"); ?></strong></td>
					<td style="text-align: right">
					<strong>
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($branch_debit_total);
							
						?>
						</strong>
					</td>
					<td style="text-align: right">
					<strong>
						<?php 
							echo $this->global_lib->moneyFormaterWithoutSymbol($branch_credit_total);
						?>
						</strong>
					</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<!--<td>&nbsp;</td>-->
				</tr>
				<?php } ?>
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
  