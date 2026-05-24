<!-- DataTables -->
<?php 
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	 $(function() {
		$('.alert').delay(5000).fadeOut('slow');
		
		
		$('.pay_now_model').click(function() {
			$('.full_sreeen_overlay').show();
			var loan_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id');?>";
			if(user_id && user_id == 0)
			{
				window.location.href = '<?php echo site_url(); ?>logins';
			}
			var emi_type = $(this).attr('data-emi_type');
			var url = '';
			if(emi_type == 'flat_emi')
				 url = '<?php echo site_url();?>ajax/open_pay_now_model_flat_emi_callback_func';
			else if(emi_type == 'reducing_emi')
				 url = '<?php echo site_url();?>ajax/open_pay_now_model_reducing_emi_callback_func';
			 
			$.ajax({
				url: url,
				type: 'POST',
				success: function (res) {
					//$('.content-wrapper').append(res);
					
					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {'loan_id' : loan_id},
				cache: false
				
			});
			return false;
		});
	});
	
	
</script> 
<style>
.fa-2x {
    font-size: 1.2em;
}
.w62 { width:62px;}
.pad-right-5 { padding-right:5px!important;}
table thead th, table tbody td {
    white-space: nowrap;
}
</style>
      <?php $this->load->view("default/header-top");?>
      
	  <?php $this->load->view("default/sidebar-left");?>
      

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            <?php echo mlx_get_lang("Manage Vehicle Loans"); ?>
         </h1>
        </section>

        <!-- Main content -->
        <section class="content">

          <!-- SELECT2 EXAMPLE -->
          <div class="box box-primary">
            
             
            <div class="box-body content-box">
				  <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg']))
					{
						echo $_SESSION['msg'];
						unset($_SESSION['msg']);
					}
				?> 
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th width="70px" class="pad-right-5" ><?php echo mlx_get_lang("Account No."); ?></th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Customer Name"); ?></th>
                        <th class="pad-right-5"><?php echo mlx_get_lang("Loan Date"); ?></th>
						<th class="pad-right-5"><?php echo mlx_get_lang("End Date"); ?></th>
                        <th class="pad-right-5"><?php echo mlx_get_lang("Principal"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("File Charge"); ?> (%)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Interest"); ?> (%)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Time period"); ?></th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Penalty"); ?> (%)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("EMI"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Due"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Penalty Charge"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Undeposite"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Outstanding"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th class="pad-right-5" ><?php echo mlx_get_lang("Pay EMI"); ?></th>
						<th class="pad-right-5"><?php echo mlx_get_lang("Actions"); ?></th>
                      </tr>
                    </thead>
                    <tbody>
<?php  if ($query->num_rows() > 0)
	   {		
		
		foreach ($query->result() as $row)
		{ 
			
			if($row->emi_type == 'reducing_emi')
			{
			
				//$time_periods = ($row->time_periods - 1);
				$time_periods = $row->time_periods ;
				/**	and deposit_amount > 0	*/
				$data2 = $myHelpers->Common_model->commonQuery("
						select * from reducing_balance_loan_payments rblp
						where rblp.loan_id = $row->loan_id 
						order by rblp_id DESC 
						limit 1");
				
				if($data2->num_rows() > 0)
				{
					
					$loan_payment_last_row = $data2->row();
					$due_date = $loan_payment_last_row->due_date;
					/*
					if($loan_payment_last_row->advanced_emi == 'yes')
						$time_periods = ($row->time_periods - 1);	
					*/
				}
				else
				{
					$due_date = $row->loan_date;
				}
				
				/***	and deposit_amount > 0	**/
				$total_loan_payment_count = $myHelpers->Common_model->commonQuery("
						select * from reducing_balance_loan_payments rblp 
						where rblp.loan_id = $row->loan_id ");
				 
				 $emi_paid = $total_loan_payment_count->num_rows();
				 
				 $p_date = $due_date;
				 
				 $e_date = time();
				 $datediff = ($e_date - $p_date);
				 $due_months = floor($datediff/(60*60*24*30));
				 if($due_months == 0 || $due_months < 0)
					$due_months = 1;
				 
				$next_month = $due_date;
				
				if($next_month > time() && $data2->num_rows() > 0)
					$due_months = 1;
				else if($next_month > time() && $data2->num_rows() == 0)
					$due_months = 0;
				
				$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+'.$due_months.' month', $next_month));
				
				
				//$next_month = $due_date;
				if($data2->num_rows() > 0)
				{
					$next_month = strtotime('+1 month', $due_date);
				}
				else
				{
					$next_month = $due_date;
				}
				
				$next_due_date_after_one = $next_month;
				
				$p_date = $next_due_date_after_one;
				 $e_date = time();
				 $datediff = ($e_date - $p_date);
				 
				 $due_days = floor($datediff/(60*60*24));
				 $due_days = $due_days - 3;
				 if($due_days < 0)
					 $due_days = 0;
				 else if($due_days != 0 || $due_days > 0)
					 $due_days = $due_days;
				 
				
				$EMI = $row->emi_amount;
				$penalty_per_day = (($EMI * $row->penalty)/100);
				
				$data3 = $this->Common_model->commonQuery("
						select * from reducing_balance_loan_payments rblp 
						where rblp.loan_id = $row->loan_id
						order by rblp_id DESC 
						limit 1");	
				if($data3->num_rows() > 0)
				{
					$loan_payment_last_rows = $data3->row();
					$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
					$outstanding_amount = $loan_payment_last_rows->end_month_outstanding ;	
				}
				else
				{
					
					$undeposite_penalty = '0';
				}	
				
				if($time_periods == $total_loan_payment_count->num_rows())
				 {
					 $EMI = $due_months = 0;
				 }
				
				
				$today_date = $myHelpers->global_lib->get_default_date('end_date',time());
				
				$sql = "select * from reducing_balance_loan_payments rblp  
						where loan_id = $row->loan_id and due_date > $today_date";
				$advance_payment_month = 0;
				$advance_payment_date = 0;				
				$advance_loan_payments_data = $myHelpers->Common_model->commonQuery("$sql");
				if($advance_loan_payments_data->num_rows() > 0)
				{
					$advance_payment_month = $advance_loan_payments_data->num_rows();
					foreach($advance_loan_payments_data->result() as $advance_row)
					{
						$advance_payment_date = $advance_row->due_date;
					}
				}
				
				$end_date = $myHelpers->global_lib->get_default_date("", strtotime('+'.$time_periods.' month', $row->loan_date));
				
				/*if($row->emi_type == 'flat_emi')
				{
					$interestYearly = (( $row->principal_amount  * $row->interest_rate) / 100);
					$interestMonthly = ($interestYearly / 12);
				}
				else
				{*/
					/*$interestYearly = $row->emi_amount * 12;
					$interestMonthly = $row->emi_amount;*/
				/*}*/	
				/*$totalInterest	 = (($row->time_periods ) * $interestMonthly );
				$total_amount = $row->principal_amount + $totalInterest;
				$total_amount_deposite  = $row->total_amount_deposite;
				
				
				$total_amount_to_be_paid = (($row->time_periods - 1) * $row->emi_amount );
				
				$outstanding_amount = round(($total_amount_to_be_paid)  - $total_amount_deposite) ;*/
				
				//$outstanding_amount = $row->end_month_outstanding ;	
				/*****/
				/**		principal * interest% / tenure = interest **/
				
			
			}
			else if($row->emi_type == 'flat_emi')
			{
			
			/*$time_periods = ($row->time_periods - 1);*/
			$time_periods = $row->time_periods ;
			
			$data2 = $myHelpers->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $row->loan_id and deposit_amount > 0
				order by payment_id DESC 
				limit 1");
		
			 if($data2->num_rows() > 0)
				{
					$loan_payment_last_row = $data2->row();
					$due_date = $loan_payment_last_row->due_date;
				}
				else
				{
					$due_date = $row->loan_date;
				}
			 $total_loan_payment_count = $myHelpers->Common_model->commonQuery("
					select * from loan_payments 
					where loan_payments.loan_id = $row->loan_id and deposit_amount > 0");
			 
			 $emi_paid = $total_loan_payment_count->num_rows();
			 
			 $p_date = $due_date;
			 
			 $e_date = time();
			 $datediff = ($e_date - $p_date);
			 $due_months = floor($datediff/(60*60*24*30));
			 if($due_months == 0 || $due_months < 0)
				$due_months = 1;
			 
			$next_month = $due_date;
			
			if($next_month > time() && $data2->num_rows() > 0)
					$due_months = 1;
				else if($next_month > time() && $data2->num_rows() == 0)
					$due_months = 0;
				
			$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+'.$due_months.' month', $next_month));
			
			
			//$next_month = $due_date;
			
			if($data2->num_rows() > 0)
				{
					$next_month = strtotime('+1 month', $due_date);
				}
				else
				{
					$next_month = $due_date;
				}
			
			$next_due_date_after_one = $next_month;
			
			$p_date = $next_due_date_after_one;
			 $e_date = time();
			 $datediff = ($e_date - $p_date);
			 
			 $due_days = floor($datediff/(60*60*24));
			 $due_days = $due_days - 3;
			 if($due_days < 0)
				 $due_days = 0;
			 else if($due_days != 0 || $due_days > 0)
				 $due_days = $due_days;
			 
			 /*
			 for($i=1;$i<=$due_months;$i++)
			 {
				$next_due_date_after_two = strtotime('+'.$i.' month', $next_due_date_after_one);
				
				$p_date = $next_due_date_after_two;
				 $e_date = time();
				 
				 $datediff = ($e_date - $p_date);
				 
				 $nxtdue_days = floor($datediff/(60*60*24));
				 $nxtdue_days = $nxtdue_days-3;
				 if($nxtdue_days < 0)
					 $due_days += 0;
				 else if($nxtdue_days != 0 || $nxtdue_days > 0)
					 $due_days += $nxtdue_days;
			 }
			 */
			 $EMI = $row->emi_amount;
			$penalty_per_day = (($EMI * $row->penalty)/100);
			
			$data3 = $this->Common_model->commonQuery("
					select * from loan_payments 
					where loan_payments.loan_id = $row->loan_id
					order by payment_id DESC 
					limit 1");	
			if($data3->num_rows() > 0)
			{
				$loan_payment_last_rows = $data3->row();
				$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
			}
			else
			{
				
				$undeposite_penalty = '0';
			}
				
			if($time_periods == $total_loan_payment_count->num_rows())
			 {
				 $EMI = $due_months = 0;
			 }
			
			$today_date = $myHelpers->global_lib->get_default_date('end_date',time());
			$sql = "select * from loan_payments 
					where loan_id = $row->loan_id and due_date > $today_date";
			$advance_payment_month = 0;
			$advance_payment_date = 0;				
			$advance_loan_payments_data = $myHelpers->Common_model->commonQuery("$sql");
			if($advance_loan_payments_data->num_rows() > 0)
			{
				$advance_payment_month = $advance_loan_payments_data->num_rows();
				foreach($advance_loan_payments_data->result() as $advance_row)
				{
					$advance_payment_date = $advance_row->due_date;
				}
			}
			
			$end_date = $myHelpers->global_lib->get_default_date("", strtotime('+'.$time_periods.' month', $row->loan_date));
			
			
		
			if($row->emi_type == 'flat_emi')
			{
				$interestYearly = (( $row->principal_amount  * $row->interest_rate) / 100);
				$interestMonthly = ($interestYearly / 12);
			}
			else
			{
				$interestYearly = $row->emi_amount * 12;
				$interestMonthly = $row->emi_amount;
			}	
			$totalInterest	 = (($row->time_periods ) * $interestMonthly );
			$total_amount = $row->principal_amount + $totalInterest;
			$total_amount_deposite  = $row->total_amount_deposite;
			
			$total_amount_to_be_paid = (($row->time_periods ) * $row->emi_amount );
			
			//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;
			$outstanding_amount = round(($total_amount_to_be_paid)  - $total_amount_deposite) ;
			
		}	
		
?>						
                      
					  <tr>
						
                        <td><?php echo  $row->customer_acc_no; ?></td>
						<td><?php echo  ucfirst($row->customer_name); ?></td>
                        <td><?php echo  $myHelpers->global_lib->get_default_date('',$row->loan_date); ?></td>
						<td><?php echo  $end_date; ?></td>
						<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
						<td><?php echo  $row->file_charge; ?></td>
						<td><?php echo  $row->interest_rate; ?></td>
						<td><?php echo  $time_periods; ?></td>
						<td><?php echo  $row->penalty; ?></td>
						<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->emi_amount); ?></td>
						<td><?php 
						if($advance_payment_month > 0 && $time_periods != $total_loan_payment_count->num_rows())
							echo '<span style="color:green;">'.mlx_get_lang("Advance payment paid up to").' '.$myHelpers->global_lib->get_default_date('',$advance_payment_date).'</span>';
						else if($time_periods == $total_loan_payment_count->num_rows())
							echo '0';
						else
						{
							echo $this->global_lib->moneyFormaterWithoutSymbol(($EMI * $due_months));							
						} ?></td>
						<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($penalty_per_day*$due_days);?></td>
						<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($undeposite_penalty); ?></td>
						<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); ?></td>
						<td> 
							<?php 
								if((($time_periods  - $emi_paid) > 0) || $undeposite_penalty > 0)
								{
							?>
								<a class="pay_now_model btn bg-olive btn-sm" data-toggle="tooltip" 
								 data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" 
								data-emi_type="<?php echo $row->emi_type; ?>"
								href="#" title="<?php echo mlx_get_lang("Pay Now"); ?>" ><i class="fa fa-credit-card fa-2x"></i></a>
							<?php }else if(((($time_periods ) - $emi_paid) == 0 && $undeposite_penalty == 0)){
								echo '<span style="color:red;">'.mlx_get_lang("Closed").'</span>';
							}?>
						 </td>
						<td class="action_block">
							<!--<a href="<?php $segments = array('vloan','edit',$myHelpers->EncryptClientId($row->loan_id)); 
							echo site_url($segments);?>" title="Edit"><i class="fa fa-edit fa-2x"></i></a>
							<a class="pay_now_model" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" 
							data-customer-name="<?php echo $row->customer_name; ?>"
							href="#" title="Pay Now" ><i class="fa fa-credit-card fa-2x"></i></a>-->
							
							<a href="<?php $segments = array('vloan','invoice',$myHelpers->EncryptClientId($row->loan_id)); 
							echo site_url($segments);?>" title="<?php echo mlx_get_lang("Invoice"); ?>" data-toggle="tooltip" class="btn btn-sm btn-primary"><i class="fa fa-print"></i></a> 
							<?php if($this->session->userdata('user_type') == 'admin') { ?>
							<a href="<?php $segments = array('vloan','delete',$myHelpers->EncryptClientId($row->loan_id)); 
							echo site_url($segments);?>" title="<?php echo mlx_get_lang("Delete"); ?>" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
							<?php } ?>
						</td>
                      </tr>
					  
<?php 	}
	}	?>                      
                      
                     
                     
					 
                    </tbody>
                    
                  </table>
                </div>
          </div><!-- /.box -->

          <!-- /.row -->

        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->

	  <!-- DataTables -->
<?php 
	echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
	echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>	  

	   <script>
      $(function () {
        //$("#example1").DataTable();
        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": true,
          "ordering": true,
          "info": true,
          "autoWidth": false,
		  "scrollX": true,
		  "columnDefs": [{ "orderable": false, "targets": 2 },
			{ "orderable": false, "targets": 3 },{ "orderable": false, "targets": 4 },{ "orderable": false, "targets": 5 },
			{ "orderable": false, "targets": 6 },{ "orderable": false, "targets": 7 },{ "orderable": false, "targets": 8 },
			{ "orderable": false, "targets": 9 },{ "orderable": false, "targets": 10 },{ "orderable": false, "targets": 11 },
			{ "orderable": false, "targets": 12 },{ "orderable": false, "targets": 13 },{ "orderable": false, "targets": 14 },
			{ "orderable": false, "targets": 15 }
		  ]
        });
		
		
		$('.content-box .select-all').click(function () {
			//alert($(this).is(':checked'));
			if ($(this).is(':checked'))
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', true);
			else
			{
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', false); 
				$(this).parent().parent().parent().parent().find(':checkbox').removeAttr('checked'); 
			}	
		});
      });
    </script>