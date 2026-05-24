<!-- DataTables -->
<?php 
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
 <script>
 $(function() {
	 
    $('.alert').delay(5000).fadeOut('slow');
	
	$('.add_loan_model').click(function() {
		$('.full_sreeen_overlay').show();
		var customer_id = $(this).attr('data-customer-id');
		$.ajax({
			url: '<?php echo site_url();?>ajax/open_add_loan_model_callback_func',
			type: 'POST',
			success: function (res) {
				//$('.content-wrapper').append(res);
				$('.model_wrapper').html(res);
				$('.modal').show();
				$('.full_sreeen_overlay').hide();
			},
			data: {'customer_id' : customer_id},
			cache: false
			
		});
		return false;
	});
	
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
<style type="text/css">
.fa-2x {
    font-size: 1.2em;
}
.w62 { width:62px;}
.pad-right-5 { padding-right:5px!important; }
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
          <h1> <?php echo mlx_get_lang('Manage Defaulter'); ?> </h1>
          <!--<ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">Advanced Elements</li>
          </ol>-->
        </section>

        <!-- Main content -->
        <section class="content">

          <!-- SELECT2 EXAMPLE -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title"></h3>
              
            </div>
			
             <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg']))
				{
					echo '<div class="box-body">';
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
					echo '</div>';
				}
			?> 
				
            <div class="box-body content-box">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <!--
						<th width="10px" class="bSortable"><input type="checkbox" class="checkbox select-all" /></th>
                        -->
						
                        <th width="75px" class="pad-right-5" ><?php echo mlx_get_lang('Account No.'); ?></th>
                        <th><?php echo mlx_get_lang('Name'); ?></th>
                        <th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Mobile No.'); ?></th>
						<?php if($this->session->userdata('user_type') == 'admin') { ?>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Branch'); ?></th>
						<?php } ?>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Loan Type'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Loan Date'); ?></th>
						<th width="90px" class="pad-right-5" ><?php echo mlx_get_lang('Principle'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Interest'); ?>(%)</th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('EMI'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Remaining EMI'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Loans'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Pay EMI'); ?></th>
						
						<th width="150px" class="pad-right-5" ><?php echo mlx_get_lang('Action'); ?></th>
                      </tr>
                    </thead>
                    <tbody>
<?php  
	
if ($query->num_rows() > 0)
	   {					
		foreach ($query->result() as $row)
		{ 
			
			if(!empty($row->due_date))
				{
					$due_date = $row->due_date;
				}
				else
				{
					$due_date = $row->loan_date;
				}
				
				$next_month = strtotime('+1 month', $due_date);
				$p_date = $next_month;
				$e_date = time();
				$datediff = ($e_date - $p_date);
				$due_days = floor($datediff/(60*60*24));
				$due_days = $due_days - 3;
				if($due_days <= 0)
					continue;
				
				
?>						
			
                      <tr>
                       
						
						<td><?php echo  $row->customer_acc_no; ?></td>
                        <td> <?php echo  ucfirst($row->customer_name); ?></td>
                        <td><?php echo  $row->customer_mobile; ?></td>
						<?php if($this->session->userdata('user_type') == 'admin') { ?>
						<td><?php echo  ucfirst($row->branch_name); ?></td>
						<?php } ?>
						<td><?php if($row->total_loans > 0)
								{ 
									if($row->loan_type == 'personal')
									{	
										echo "Personal";
										$l_type = 'ploan';
									}
									else if($row->loan_type == 'vehicle')
									{	
										echo 'Vehicle';
										$l_type = 'vloan';
									}
									else if($row->loan_type == 'education')
									{	
										echo 'Education';
										$l_type = 'eloan';
									}
									else if($row->loan_type == 'festival')
									{	
										echo 'Festival';
										$l_type = 'floan';
									}
							}
							else
							{
								echo '-';
							}
						?></td>
						<td>
							<?php 
							if(isset($row->loan_date) && !empty($row->loan_date))
								echo $myHelpers->global_lib->get_default_date('',$row->loan_date); 
							else
								echo '-';
						    ?>
						</td>
						<td>
							<?php 
							if(isset($row->principal_amount) && !empty($row->principal_amount))
								echo $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); 
							else
								echo '-';
							?>
						</td>
						<td>
							<?php 
							if(isset($row->interest_rate) && !empty($row->interest_rate))
								echo $row->interest_rate; 
							else
								echo '-';
							?>
						</td>
						<td>
							<?php if(($row->emi_amount) != 0) 
									echo $this->global_lib->moneyFormaterWithoutSymbol($row->emi_amount);
								else echo '-';?>
						</td>
						
						<td>
							<?php 
							$emi_paid = 0;
							if(isset($row->loan_id) && !empty($row->loan_id))
							{
							
								$sql = "select * from loan_payments 
										where loan_id = $row->loan_id and deposit_amount > 0";
								
								$loan_payments_data = $myHelpers->Common_model->commonQuery("$sql");
								if($loan_payments_data->num_rows() > 0)
								{
									foreach($loan_payments_data->result() as $loan_payments_row)
									{
										
										$emi_paid ++;
									}	
								}
							}
							if(isset($row->total_emi) && !empty($row->total_emi) ) 
							{
								//$rem_emi = ($row->total_emi - $emi_paid);
								echo ($row->total_emi - 1).' - '.$emi_paid.' = <strong style="color:red;">'.(($row->total_emi - 1) - $emi_paid).'</strong>';
							}
							else echo '-';
								/*if(isset($row->total_emi) && !empty($row->total_emi) && isset($rem_emi) && $rem_emi != 0)
									echo $row->total_emi.' - '.$emi_paid.' = <strong style="color:red;">'.($row->total_emi - $emi_paid).'</strong>';
								else if(isset($row->total_emi) && !empty($row->total_emi) && isset($rem_emi) && $rem_emi == 0)
									echo '<strong style="color:green;">Closed</strong>';
								else echo '-';*/
							?>
						</td>
						<?php 
								$undepo_panalty_amount = 0;
								if($row->total_loans > 0)
								{
									$sql = "select * from loan_payments 
											where loan_id = $row->loan_id 
											order by payment_id DESC 
											limit 1";
									
									$loan_payments_last_row_data = $myHelpers->Common_model->commonQuery("$sql");
									if($loan_payments_last_row_data->num_rows() > 0)
									{
										$last_payment_row = $loan_payments_last_row_data->row(); 	
										$undepo_panalty_amount = $last_payment_row->undeposite_penalty;
									}
								}
							?>
						
						<td><?php if($row->total_loans > 0)
								{
									
									if(isset($l_type) && !empty($l_type))
									{
										$segments = array($l_type,'invoice',$myHelpers->EncryptClientId($row->loan_id));
										echo '<a href="'.site_url($segments).'" title="View Loan" data-toggle="tooltip" class="btn btn-sm btn-info" target="_blank"><i class="fa fa-eye"></i></a>';
									}
									else
									{
										echo '-';
									}
								}
								 else
									 echo '<a href="#" class="add_loan_model btn btn-sm btn-default" title="Add Loan" data-toggle="tooltip" data-customer-id="'.$myHelpers->EncryptClientId($row->customer_ID).'"><i class="fa fa-plus"></i></a>';
						?></td>
						<td align="center"> 
						<?php 	if($row->total_loans > 0 &&  ((($row->total_emi - 1 ) - $emi_paid) > 0 || $undepo_panalty_amount > 0))
								{
							?>
								<a class="pay_now_model btn bg-olive btn-sm" data-toggle="tooltip"  
								data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" 
								data-emi_type="<?php echo $row->emi_type; ?>" 
								href="#" title="Pay Now" ><i class="fa fa-credit-card"></i></a>
							<?php }else if(((($row->total_emi - 1 ) - $emi_paid) == 0 && $undepo_panalty_amount == 0)){
								echo '<span style="color:green;">Closed</span>';
							}
							else
							{
								echo '-';
							}
							?>
						
						 </td>
						<td class="action_block">
							
							<?php if($row->total_loans > 0 &&  ((($row->total_emi - 1 ) - $emi_paid) > 0 || $undepo_panalty_amount > 0)) { ?>
							<a href="<?php $segments = array('report','schedule_form', $row->loan_type, $myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Print Schedule Form" target="_blank">S</a>
								<?php  }?>
							
							
							
							
							<?php if($row->total_loans > 0 &&  ((($row->total_emi -1 ) - $emi_paid) > 0 || $undepo_panalty_amount > 0) 
								&& $row->loan_type == 'vehicle')
								{ ?>
							
							<a href="<?php $segments = array('report','form_34',$row->loan_type, $myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Print Form 34" target="_blank">34</a>
							<?php  }?>
							
							<?php if($row->loan_type == 'vehicle' && (($row->total_emi -1 ) - $emi_paid) == 0 && $undepo_panalty_amount == 0) { ?>
							<a href="<?php $segments = array('report','form_35', $row->loan_type, $myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Print Form 35" target="_blank">35</a>
							<a href="<?php $segments = array('report','noc_form',$row->loan_type, $myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Print NOC Form" target="_blank">');<?php echo mlx_get_lang('NOC'); ?></a>
								<?php  }?>
							
							<a href="<?php $segments = array('customer','edit',$myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Edit"><i class="fa fa-edit fa-2x"></i></a>
							
							
							<?php if($this->session->userdata('user_type') == 'admin' ) { ?>
							<a href="<?php $segments = array('customer','delete',$myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Delete" class="delete-record"><i class="fa fa-remove fa-2x"></i></a>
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
			{ "orderable": false, "targets": 12 }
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