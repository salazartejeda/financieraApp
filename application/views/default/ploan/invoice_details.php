<style type="text/css">


@media print{
	
	.content-wrapper {width:100%;}
	.content ,.invoice .row .col-xs-12{padding:0;}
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
	
	.table a:link:after,
    .table a:visited:after {
        content: "" !important;
    }
}
</style>
  <?php $this->load->view("default/header-top");?>
  
  <?php $this->load->view("default/sidebar-left");?>

<?php 
	if($customer_loan_detail->num_rows() > 0)
	{
		$row = $customer_loan_detail->row();
		
		//echo "<pre>";
		//print_r($row);
		//echo "</pre>";
		
		$loan_id = $row->loan_id;
		$customer_ID  =  $row->customer_ID;
		$customer_name = $row->customer_name;
		$customer_address = $row->customer_address;
		$customer_mobile = $row->customer_mobile;
		$customer_acc_no = $row->customer_acc_no;
		$principal_amount = $row->principal_amount;
		$file_charge = $row->file_charge;
		$penalty = $row->penalty;
		$interest_rate = $row->interest_rate;
		$net_amount = $row->net_amount;
		$time_periods = ($row->time_periods);
		$loan_type = $row->loan_type;
		$loan_date = $row->loan_date;
		$emi_amount = $row->emi_amount;
		$guarantor1 = $row->guarantor1;
		$guarantor2 = $row->guarantor2;
		$photo_url = $row->customer_photo_proof;
		$total_amount_deposite = $row->total_amount_deposite;
		if($row->emi_type == 'flat_emi')
			$emi_type = 'Flat';
		else if($row->emi_type == 'reducing_emi')
			$emi_type = 'Reducing';
		else
			$emi_type = 'Flat';
	}
	else
	{
		$customer_name = '';
		$customer_address = '';
		$customer_mobile = '';
		$customer_acc_no = '';
		$principal_amount = '';
		$file_charge = '';
		$penalty = '';
		$interest_rate = '';
		$net_amount = '';
		$time_periods = '';
		$loan_type = '';
		$emi_amount = '';
		$loan_date = '';
		$emi_type = 'Flat';
		$total_amount_deposite = 0;
	}
	
	if(isset($guarantor1) && !empty($guarantor1) && $guarantor1 != 0)
	{
		$guarantor1_data = $myHelpers->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor1");
		if($guarantor1_data->num_rows() > 0)
		{
			$guarantor1_row = $guarantor1_data->row();
		}
	}
	
	if(isset($guarantor2) && !empty($guarantor2) && $guarantor2 != 0)
	{
		$guarantor2_data = $myHelpers->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor2");
		if($guarantor2_data->num_rows() > 0)
		{
			$guarantor2_row = $guarantor2_data->row();
		}
	}
if(isset($guarantor3) && !empty($guarantor3) && $guarantor3 != 0)
	{
		$guarantor3_data = $myHelpers->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor3");
		if($guarantor3_data->num_rows() > 0)
		{
			$guarantor3_row = $guarantor3_data->row();
		}
	}
				if($emi_type == 'Flat')
				{
					$interestYearly = (( $principal_amount  * $interest_rate) / 100);
					$interestMonthly = ($interestYearly / 12);
				}
				else
				{
					$interestYearly = $emi_amount * 12;
					$interestMonthly = $emi_amount;
				}
				//$totalInterest	 = (($time_periods + 1 ) * $interestMonthly );
				
				//$total_amount = $principal_amount + $totalInterest;
				$total_amount = ($time_periods * $emi_amount);
				$totalInterest	 = ($total_amount - $principal_amount );
				$file_charge_amount = (($principal_amount * $file_charge) /100);
				//$netAmt = $principal_amount  -  ($file_charge_amount + (1*$emi_amount));
				$netAmt = $net_amount;
				$outstanding_amount = ($time_periods * $emi_amount)  - $total_amount_deposite ;
				//$outstanding_amount = ($totalInterest + $principal_amount)  - $total_amount_deposite ;
	$deposited_amount = 0;
	$sql = "select * from loan_payments 
			where loan_id = $loan_id";
	
	$loan_payments_data = $myHelpers->Common_model->commonQuery("$sql");
	if($loan_payments_data->num_rows() > 0)
	{
		foreach($loan_payments_data->result() as $loan_payments_row)
		{
			
			$deposited_amount += round($loan_payments_row->deposit_amount);
		}	
	}
	
	$data2 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0
				order by payment_id DESC 
				limit 1");
		if($data2->num_rows() > 0)
		{
			$loan_payment_last_row = $data2->row();
			$due_date = $loan_payment_last_row->due_date;
			$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+1 month', $due_date));
		}
		else
		{
			$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+0 month', $loan_date));
		}
	
	$total_loan_payment_count = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0");
		 
	     $paid_emi_count = $total_loan_payment_count->num_rows();
	
	?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
	  <h1> <?php echo mlx_get_lang("Transaction Invoice"); ?> </h1>
	  
	</section>

	<!-- Main content -->
        <section class="content">
			<div class="invoice">
          <!-- title row -->
          <div class="row">
            <div class="col-xs-12">
			  
			   <h2 style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);"
			  class="page-header">
			  <?php 
				if(isset($_GET['ed']) && !empty($_GET['ed']))
					echo 'Personal Loan EMI Invoice';
				else
					echo 'Personal Loan Transaction Invoice';
			  ?></h2>
			
              <h2 class="page-header">
                <?php if(isset($company_title) && !empty($company_title)) echo $company_title; else echo '&nbsp;'; ?>
                <small class="pull-right"><?php echo mlx_get_lang("Date:"); ?> <?php echo $myHelpers->global_lib->get_default_date('',time()); ?></small>
              </h2>
            </div><!-- /.col -->
          </div>
          <!-- info row -->
          <div class="row invoice-info">
            
			 <div class="col-xs-12 table-responsive">
				<table class="table ">
				  <thead>
					<tr>
					  <th><?php echo mlx_get_lang("Customer Details"); ?> </th>
					  <th><?php echo mlx_get_lang("Guarantor 1"); ?> </th>
					  <th><?php echo mlx_get_lang("Guarantor 2"); ?></th>
					  <th><?php echo mlx_get_lang("Guarantor 3"); ?></th>
					  <th><?php echo mlx_get_lang("Account Details"); ?> </th>
					</tr>
				  </thead>
				  <tbody>
					<tr>
						<td>
							<address>
								<?php if(isset($photo_url) && !empty($photo_url)) { ?>
									<img src="<?php echo base_url().'uploads/customer/'.$photo_url; ?>" height="150" width="150"><br>
								<?php } ?>
								<strong><?php echo $customer_name; ?></strong><br>
								<?php echo $customer_address; ?><br>
								<?php echo mlx_get_lang("Phone: (+91)"); ?> <?php echo $customer_mobile; ?><br>
								
							  </address>
						</td>
						
						<td>
							 <?php 
							  if(isset($guarantor1_data) && $guarantor1_data->num_rows() > 0)
								{
							  ?>
							  <address>
								<strong><?php echo $guarantor1_row->guarantor_name; ?></strong><br>
								<?php echo $guarantor1_row->guarantor_address; ?><br>
								<?php echo mlx_get_lang("Phone: (+91)"); ?> <?php echo $guarantor1_row->guarantor_mobile; ?><br>
								
							  </address>
							  <?php } ?>
						</td>
						
						<td>
							<?php 
							  if(isset($guarantor2_data) && $guarantor2_data->num_rows() > 0)
								{
							?>
							  <address>
								<strong><?php echo $guarantor2_row->guarantor_name; ?></strong><br>
								<?php echo $guarantor2_row->guarantor_address; ?><br>
								<?php echo mlx_get_lang("Phone: (+91)"); ?> <?php echo $guarantor2_row->guarantor_mobile; ?><br>
								
							  </address>
								<?php } ?>
						</td>
						
						<td>
							<?php 
							  if(isset($guarantor3_data) && $guarantor3_data->num_rows() > 0)
								{
							?>
							  <address>
								<strong><?php echo $guarantor3_row->guarantor_name; ?></strong><br>
								<?php echo $guarantor3_row->guarantor_address; ?><br>
								<?php echo mlx_get_lang("Phone: (+91)"); ?> <?php echo $guarantor3_row->guarantor_mobile; ?><br>
								
							  </address>
								<?php } ?>
						</td>
						<td>
							<b><?php echo mlx_get_lang("Account No."); ?>:</b> <?php echo $customer_acc_no; ?><br>
							  <b><?php echo mlx_get_lang("Account Opening Date:"); ?></b> <?php echo $myHelpers->global_lib->get_default_date('',$loan_date); ?><br>
							  <b><?php echo mlx_get_lang("Account End Date:"); ?></b> 
							  <?php  
								echo $end_date = $myHelpers->global_lib->get_default_date("", strtotime('+'.$time_periods.' month', $loan_date));
							  ?><br>
							  <b><?php echo mlx_get_lang("Loan Type:"); ?></b> <?php echo ucfirst($loan_type); ?><br>
							  <b><?php echo mlx_get_lang("EMI Type:"); ?></b> <?php echo ucfirst($emi_type); ?><br>
							  
							  <?php if($paid_emi_count != $time_periods) { ?>
							  <b><?php echo mlx_get_lang("Next Due Date:"); ?></b> <?php echo $next_due_date; ?><br>
							   <?php } ?>
						</td>
					</tr>
				  </tbody>
				</table>
			</div>
			
			
            
			
            
          </div><!-- /.row -->

          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  
				  <th><?php echo mlx_get_lang("S. No."); ?></th>
				  <th><?php echo mlx_get_lang("Payment Date"); ?></th>
				  <th><?php echo mlx_get_lang("Due Date"); ?></th>
				  <th><?php echo mlx_get_lang("EMI"); ?> (<?php echo $this->site_currency_symbol; ?>) </th>
				  <th><?php echo mlx_get_lang("Deposited EMI"); ?> (<?php echo $this->site_currency_symbol; ?>) </th>
				  <th><?php echo mlx_get_lang("Penalty"); ?> (<?php echo $this->site_currency_symbol; ?>) </th>
				  <th><?php echo mlx_get_lang("Deposited Penalty"); ?> (<?php echo $this->site_currency_symbol; ?>) </th>
				  <th><?php echo mlx_get_lang("Dued"); ?> (<?php echo $this->site_currency_symbol; ?>) </th>
				  <th><?php echo mlx_get_lang("Deposited"); ?> (<?php echo $this->site_currency_symbol; ?>) </th>
				  <th><?php echo mlx_get_lang("Undeposited"); ?> (<?php echo $this->site_currency_symbol; ?>) </th>
                </tr>
              </thead>
              <tbody>
			 <?php 
			  $i=0;
			  $total_deposited = 0;
			  $total_penalty_deposited = 0;
			  $total_emi = 0;
			  $total_penalty = 0;
			  $total_amount_due = 0;
			  $total_amount_deposited = 0;
			  $total_undeposited = 0;
				if(isset($loan_payment_detail) && $loan_payment_detail->num_rows() > 0) { 
				
				foreach($loan_payment_detail->result() as $loan_payment_detail_row) {$i++;
				 $total_undeposited_row = 0; 
				 $total_emi += $loan_payment_detail_row->emi_amount;
				 $total_deposited += $loan_payment_detail_row->deposit_amount;
				 $total_penalty += $loan_payment_detail_row->penalty_amount;
				 $total_penalty_deposited += $loan_payment_detail_row->penalty_deposited;
				 $amount_due = ($loan_payment_detail_row->emi_amount + $loan_payment_detail_row->penalty_amount);
				 $total_amount_due += ($loan_payment_detail_row->emi_amount + $loan_payment_detail_row->penalty_amount);
				 $amount_deposited = ($loan_payment_detail_row->deposit_amount + $loan_payment_detail_row->penalty_deposited);
				 $total_amount_deposited += ($loan_payment_detail_row->deposit_amount + $loan_payment_detail_row->penalty_deposited);
			 
				if($loan_payment_detail_row->due_date > $loan_payment_detail_row->entry_date)
						$advance_payment_month = ' (<span style="color:green;">Advanced</span>)';
					else
						$advance_payment_month = "";
				
			 ?>
                <tr id="row-<?php echo $loan_payment_detail_row->payment_id; ?>">
                  
				  <td><?php echo $i; ?></td>
				  <td><?php echo '<a href="'.site_url(array('report','emi_receipt',$myHelpers->EncryptClientId($loan_id)."?ed=".$loan_payment_detail_row->entry_date)).'" target="_blank">'.$myHelpers->global_lib->get_default_date('',$loan_payment_detail_row->payment_date).'</a>'; ?></td>
				  <td><?php echo $myHelpers->global_lib->get_default_date('',$loan_payment_detail_row->due_date); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_payment_detail_row->emi_amount); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_payment_detail_row->deposit_amount); 
						echo $advance_payment_month; ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_payment_detail_row->penalty_amount); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_payment_detail_row->penalty_deposited); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_payment_detail_row->emi_amount + $loan_payment_detail_row->penalty_amount); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($loan_payment_detail_row->deposit_amount + $loan_payment_detail_row->penalty_deposited); ?></td>
				  <td><?php 
					$total_undeposited_row = ($amount_due - $amount_deposited);
					$total_undeposited += $total_undeposited_row;
				  echo $this->global_lib->moneyFormaterWithoutSymbol($total_undeposited_row); 
						 ?></td>
				</tr>
				<?php } ?>
				
				<tr>
                  <td colspan=2>&nbsp;</td>
				  <td><strong><?php echo mlx_get_lang("Total"); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_emi); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_deposited); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_penalty); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_penalty_deposited); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_amount_due); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_amount_deposited); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_undeposited); ?></strong></td>
				</tr>
				
				<tr>
                  <td colspan="3" style="text-align:right;"><strong><?php echo mlx_get_lang("Remaining EMI Amount"); ?></strong></td>
				  <td></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_emi - $total_deposited); ?></strong></td>
				  <td><strong><?php echo mlx_get_lang("Remaining Penalty"); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_penalty - $total_penalty_deposited); ?></strong></td>
				  <td colspan="2"><strong><?php echo mlx_get_lang("Total Amount Remaining"); ?></strong></td>
				  <td><strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_undeposited); ?></strong></td>
				</tr>
				
				<?php }
				else{
				  echo ' <tr><td colspan="10">'.mlx_get_lang("No data available in table").'</td></tr>';
				}?>
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->

          <div class="row">
            <!-- accepted payments column -->
            <div class="col-xs-6">
              <p class="lead"><?php echo mlx_get_lang("About Company"); ?></p>
               <?php if((isset($company_title) && !empty($company_title)) || 
					(isset($company_address) && !empty($company_address)) ||
					(isset($company_tel) && !empty($company_tel)) || 
					(isset($company_email) && !empty($company_email))
					) { 
			  ?>
              <p class="text-muted well well-sm no-shadow" style="margin-top: 10px; text-align:center;">
				 <strong>
					<?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></strong><br><br>
				 <span>
					<?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?>
				 </span><br>
				  <span>
					<?php if(isset($company_tel) && !empty($company_tel)) 
					echo 'Tel. : '.$company_tel; ?>
				 </span><br>
				 <span>
					<?php if(isset($company_email) && !empty($company_email)) 
					echo 'Email : '.$company_email; ?>
				 </span>
				
				 
              </p>
			  <?php } ?>
            </div><!-- /.col -->
			
			
            <div class="col-xs-6">
              <p class="lead"><?php echo mlx_get_lang("Loan Details"); ?></p>
              <div class="table-responsive">
                <table class="table">
                  <tr>
                    <th style="width:70%"><?php echo mlx_get_lang("Principal Amount"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($principal_amount); ?></td>
				  </tr>
                  <tr>
                    <th><?php echo mlx_get_lang("File Charge"); ?> (<?php echo $file_charge; ?>%)</th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($file_charge_amount); ?></td>
                  </tr>
				   <tr>
                    <th><?php echo mlx_get_lang("Net Amount"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($netAmt); ?></td>
                  </tr>
                  <tr>
                    <th><?php echo mlx_get_lang("Penalty"); ?> (<?php echo $penalty; ?>%)</th>
                    <td align="right"><?php  echo $this->global_lib->moneyFormaterWithoutSymbol(($penalty * $emi_amount )/100); ?></td>
                  </tr>
				  <tr>
                    <th><?php echo mlx_get_lang("Interest"); ?> (<?php echo $interest_rate; ?>%)</th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($totalInterest); ?></td>
                  </tr>
				   <tr>
                    <th><?php echo mlx_get_lang("Interest Amount per Month"); ?> </th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($interestMonthly); ?></td>
                  </tr>
				   <!--<tr>
                    <th>Interest Amount per Year </th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($interestYearly); ?></td>
                  </tr>-->
                  <tr>
                    <th><?php echo mlx_get_lang("Total Amount"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_amount); ?></td>
                  </tr>
				  <tr>
                    <th><?php echo mlx_get_lang("Outstanding Amount"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
                    <td align="right"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); ?></td>
                  </tr>
                </table>
              </div>
            </div><!-- /.col -->
          </div><!-- /.row -->

          <!-- this row will not appear when printing -->
          <div class="row no-print">
            <div class="col-xs-12">
			
			  <!--invoice-print.html-->
			  
              <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right"><?php echo mlx_get_lang("Print"); ?> <i class="fa fa-print"></i> </a>
              
            </div>
          </div>
		  </div>
        </section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  