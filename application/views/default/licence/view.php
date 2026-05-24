  <?php $this->load->view("default/header-top");?>
  
  <?php $this->load->view("default/sidebar-left");?>

<?php 
	if($customer_loan_detail->num_rows() > 0)
	{
		$row = $customer_loan_detail->row();
		$customer_name = $row->customer_name;
		$customer_address = $row->customer_address;
		$customer_mobile = $row->customer_mobile;
		$customer_acc_no = $row->customer_acc_no;
		$principal_amount = $row->principal_amount;
		$file_charge = $row->file_charge;
		$penalty = $row->penalty;
		$interest_rate = $row->interest_rate;
		$net_amount = $row->net_amount;
		$time_periods = $row->time_periods;
		$loan_no = $row->loan_no;
		$loan_type = $row->loan_type;
		$loan_date = $row->loan_date;
		$emi_amount = $row->emi_amount;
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
		$loan_no = '';
		$loan_type = '';
		$emi_amount = '';
		$loan_date = '';
	}
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
	  <h1> View Personal Loan </h1>
	  
	</section>

	<!-- Main content -->
        <section class="invoice">
          <!-- title row -->
          <div class="row">
            <div class="col-xs-12">
              <h2 class="page-header">
                <i class="fa fa-globe"></i> PLmanager, Inc.
                <small class="pull-right">Date: <?php echo date('d/m/Y',time()); ?></small>
              </h2>
            </div><!-- /.col -->
          </div>
          <!-- info row -->
          <div class="row invoice-info">
            <div class="col-sm-4 invoice-col">
              From
              <address>
                <strong>Admin, Inc.</strong><br>
                795 Folsom Ave, Suite 600<br>
                San Francisco, CA 94107<br>
                Phone: (91) 123-5432<br>
                Email: 
              </address>
            </div><!-- /.col -->
            <div class="col-sm-4 invoice-col">
              To
              <address>
                <strong><?php echo $customer_name; ?></strong><br>
                <?php echo $customer_address; ?><br>
                Phone: (+91) <?php echo $customer_mobile; ?><br>
                Email: 
              </address>
            </div><!-- /.col -->
            <div class="col-sm-4 invoice-col">
              
              <br>
             
              <b>Loan Date:</b> <?php echo $loan_date; ?><br>
              <b>Account No.:</b> <?php echo $customer_acc_no; ?>
            </div><!-- /.col -->
          </div><!-- /.row -->

          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Loan Type</th>
				  <th>EMI</th>
				  <th>Penalty Amount</th>
				  <th>Payment Date</th>
				  <th>EMI Amount Deposite</th>
				  <th>Penalty Amount Deposite</th>
				  <th>Entry Date</th>
				  <th>Total Payment</th>
				  <th>Total Payment Paid</th>
                </tr>
              </thead>
              <tbody>
			 <?php 
				
				if($loan_payment_detail->num_rows()>0) { 
				$i=0;
				foreach($loan_payment_detail->result() as $payment_row)
				{$i++;
			 ?>
                <tr>
                  <td><?php echo $i; ?></td>
				  <td><?php echo ucfirst($loan_type); ?></td>
				  <td><?php echo $payment_row->emi_amount; ?></td>
				  <td><?php 
				    if(isset($payment_row->penalty_amount) && !empty($payment_row->penalty_amount) 
						&& $payment_row->penalty_amount == 0)
						echo 'NILL';
					else if(isset($payment_row->penalty_amount) && !empty($payment_row->penalty_amount))
						echo $payment_row->penalty_amount; 
					else echo 'NILL';

				  ?></td>
				  <td><?php echo $payment_row->payment_date; ?></td>
				  
				  <td><?php echo $payment_row->deposit_amount; ?></td>
				  <td><?php if(isset($payment_row->penalty_deposited) && !empty($payment_row->penalty_deposited))
						echo $payment_row->penalty_deposited; 
					else echo 'NILL';?></td>
                  <td><?php echo $payment_row->entry_date; ?></td>
				  <td><?php echo ($payment_row->emi_amount + $payment_row->penalty_amount); ?></td>
				  <td><?php echo ($payment_row->deposit_amount + $payment_row->penalty_deposited); ?></td>
                </tr>
			 <?php } }else{
				  echo ' <tr><td colspan="10">No data available in table</td></tr>';
			  } ?>
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->

          <div class="row">
            <!-- accepted payments column -->
            <div class="col-xs-6">
              <p class="lead">Payment Methods:</p>
              <img src="../../dist/img/credit/visa.png" alt="Visa">
              <img src="../../dist/img/credit/mastercard.png" alt="Mastercard">
              <img src="../../dist/img/credit/american-express.png" alt="American Express">
              <img src="../../dist/img/credit/paypal2.png" alt="Paypal">
              <p class="text-muted well well-sm no-shadow" style="margin-top: 10px;">
                Etsy doostang zoodles disqus groupon greplin oooj voxy zoodles, weebly ning heekya handango imeem plugg dopplr jibjab, movity jajah plickers sifteo edmodo ifttt zimbra.
              </p>
            </div><!-- /.col -->
			
			<?php 
				$interestYearly = ( $principal_amount  * $interest_rate) / 100;
				$interestMonthly = $interestYearly / 12;
				$totalInterest	 = ($time_periods * $interestMonthly );
				$total_amount = $principal_amount + $totalInterest;
				$file_charge_amount = ($principal_amount * $file_charge) /100;
				$netAmt = $principal_amount  -  $file_charge_amount;
			?>
            <div class="col-xs-6">
              <p class="lead">Amount Due 2/22/2014</p>
              <div class="table-responsive">
                <table class="table">
                  <tr>
                    <th style="width:50%">Principal Amount:</th>
                    <td><?php echo $principal_amount; ?></td>
                  </tr>
                  <tr>
                    <th>File Charge (<?php echo $file_charge; ?>%)</th>
                    <td><?php echo $file_charge_amount; ?></td>
                  </tr>
				   <tr>
                    <th>Net Amount:</th>
                    <td><?php echo $netAmt; ?></td>
                  </tr>
                  <tr>
                    <th>Penalty (<?php echo $penalty; ?>%)</th>
                    <td>00</td>
                  </tr>
				  <tr>
                    <th>Interest (<?php echo $interest_rate; ?>%)</th>
                    <td><?php echo $totalInterest; ?></td>
                  </tr>
				   <tr>
                    <th>Interest Amount per Month </th>
                    <td><?php echo $interestMonthly; ?></td>
                  </tr>
				   <tr>
                    <th>Interest Amount per Year </th>
                    <td><?php echo $interestYearly; ?></td>
                  </tr>
                  <tr>
                    <th>Total Amount:</th>
                    <td><?php echo $total_amount; ?></td>
                  </tr>
				 
                </table>
              </div>
            </div><!-- /.col -->
          </div><!-- /.row -->

          <!-- this row will not appear when printing -->
          <div class="row no-print">
            <div class="col-xs-12">
              <a href="invoice-print.html" target="_blank" class="btn btn-default"><i class="fa fa-print"></i> Print</a>
              <!--<button class="btn btn-success pull-right"><i class="fa fa-credit-card"></i> Submit Payment</button>
              <button class="btn btn-primary pull-right" style="margin-right: 5px;"><i class="fa fa-download"></i> Generate PDF</button>-->
            </div>
          </div>
        </section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  