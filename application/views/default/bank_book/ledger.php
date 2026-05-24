<?php $this->load->view("default/header-top");?>

<?php $this->load->view("default/sidebar-left");?>

<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>	
	
	<script>
	
	$(document).ready(function () {
		
		
		/*$('#date_picker').datepicker({});*/
		
		
		
		$('#date_picker').datepicker({
			format: "<?php echo $default_date_format; ?>",
			Default: true,
			pickDate: true,
			autoclose : true
	   });
		
		
		
	});
	
	</script>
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
}
</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
	  <h1> <?php echo mlx_get_lang('Bank Book Ledger'); ?></h1>
	  
	</section>

	
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('bank_book/ledger',$attributes); ?>
							
							<div class="row">
								
								<div class="col-md-6">
									<div class="form-group">
									  <label for="account_no"><?php echo mlx_get_lang('A/C No.'); ?></label>
									  <select class="form-control select2" id="account_no" name="account_no"  >
									  <option value="0" ><?php echo mlx_get_lang('Select Account No'); ?></option>
									 <?php  if ( isset($account_no) && $account_no->num_rows() > 0)  {		
												foreach ($account_no->result() as $row)
												{ 
										  ?>	
									  <option value="<?php echo $row->account_no;?>" 
									  <?php if(isset($_POST['account_no']) && $_POST['account_no'] == $row->account_no) 
									  echo " selected='selected' "; ?>
									  
									  ><?php echo $row->account_no;?></option>
									  <?php 	}
											}
									  ?>
									  </select>
									  
									  </div>
								</div>
						
								<div class="col-md-6">
									<div class="form-group specific_date_container" >
										<label for="account_no"><?php echo mlx_get_lang('Date'); ?></label>

										  <div class="input-group">

										  <div class="input-group-addon">

											<i class="fa fa-calendar"></i>

										  </div>

										  <input type="text" class="form-control pull-right" id="reservation" name="date_range" value="<?php if(isset($_POST['date_range'])) echo $_POST['date_range'];  else echo $myHelpers->global_lib->get_default_date('',time()).' - '.$myHelpers->global_lib->get_default_date('',time());?>">

										</div><!-- /.input group -->

									  </div>
								</div>
								
								
								<div class="col-md-12">
									<div class="">
									  <input type="submit" class="btn btn-primary" name="submit" >					  
									</div>
								</div>
							 </div>
						</form>
				</div>
			</div>
	</section>
	
	<!-- Main content -->
        <section class="content">
			<div class="invoice">
          <!-- title row -->
          
		  <div class="row">
            <div class="col-xs-12">
				
			  <h2 class="page-header" style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);"><?php echo mlx_get_lang('Bank Account Ledger'); ?></h2>
			
              <h2 class="page-header">
                <?php if(isset($compnay_title) && !empty($compnay_title)) echo $compnay_title; else echo '&nbsp;';?>
                <small class="pull-right"><?php echo mlx_get_lang('Date:'); ?> 
				<?php 
					
						echo $myHelpers->global_lib->get_default_date('',time()); ?></small>
              </h2>
            </div><!-- /.col -->
          </div>
		  
		  <div class="row">
            <div class="col-xs-12 box-header">
              <?php echo mlx_get_lang('Account No.'); ?> : <?php if(isset($account_detail)) echo $account_detail->account_no; ?><br>
			  <?php echo mlx_get_lang('Bank Name'); ?> : <?php if(isset($account_detail)) echo $account_detail->bank_name; ?><br>
			  <?php echo mlx_get_lang('Period From'); ?> : <?php if(isset($_POST['date_range'])) 
								{
									$date_range = $_POST['date_range'];
									$date_explode = explode('-',$date_range);
									echo $date_explode[0].' To '.$date_explode[1]; 
								}else echo $myHelpers->global_lib->get_default_date('',time()).' - '.$myHelpers->global_lib->get_default_date('',time());?><br>
            </div><!-- /.col -->
          </div>
          

			
			
          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
					  <th><?php echo mlx_get_lang('Date'); ?></th>
                      <th><?php echo mlx_get_lang('Particulars'); ?></th>
					  <th><?php echo mlx_get_lang('Ref.No.(CHQ)'); ?></th>
					  <th><?php echo mlx_get_lang('Deposit'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					  <th><?php echo mlx_get_lang('Withdrawal'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					  <th><?php echo mlx_get_lang('Balanace'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
                </tr>
              </thead>
              <tbody>
					<tr>
						<td>&nbsp;</td>
						<td><?php echo mlx_get_lang('Opening Balance as on'); ?> 
							<?php if(isset($_POST['date_range'])) 
									{
										$date_range = $_POST['date_range'];
										$date_explode = explode('-',$date_range);
										echo $date_explode[0];  
									}	
								  else echo $myHelpers->global_lib->get_default_date('',time());?></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td><?php if(isset($opening_balance) && !empty($opening_balance)) echo $this->global_lib->moneyFormaterWithoutSymbol($opening_balance); else echo $this->global_lib->moneyFormaterWithoutSymbol(0);?></td>
					</tr>
	<?php 
					$total_deposite = 0;
					$total_withdrawl = 0;
					if (isset($bank_entries) && $bank_entries->num_rows() > 0)
					{		
						
						foreach ($bank_entries->result() as $row)
						{ 
							
							
				?>

						 
							<tr>
							  <td><?php echo $myHelpers->global_lib->get_default_date('',$row->pay_date); ?></td>
							  <td><?php echo ucfirst($row->bb_mode); ?></td>
							  <td><?php echo $row->cheque_no; ?></td> 
							  <td><?php 
							  if($row->bb_mode == 'deposit')
							  {
								  echo $this->global_lib->moneyFormaterWithoutSymbol($row->amount);
								  $total_deposite += $row->amount;
							  }
							  else echo $this->global_lib->moneyFormaterWithoutSymbol(0);?></td>
							  <td><?php 
							  if($row->bb_mode == 'withdrawl')
							  {
									echo $this->global_lib->moneyFormaterWithoutSymbol($row->amount);
									$total_withdrawl += $row->amount;
							  }
							  else echo $this->global_lib->moneyFormaterWithoutSymbol(0);?></td>
							  <td>&nbsp;</td>
							</tr>
				<?php	}
						
					}
					
					
				?>
					<tr>
						<td>&nbsp;</td>
						<td><?php echo mlx_get_lang('Closing Balance as on'); ?> 
								<?php if(isset($_POST['date_range'])) 
									{
										$date_range = $_POST['date_range'];
										$date_explode = explode('-',$date_range);
										echo $date_explode[1];  
									}	
								  else echo $myHelpers->global_lib->get_default_date('',time());?></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol(($opening_balance + $total_deposite) - $total_withdrawl);?></td>
					</tr>
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->

		 
		 
        </div>
		</section><!-- /.content -->
		
		
		
		<section class="content">
			 <!-- this row will not appear when printing -->
          <div class="row no-print">
            <div class="col-xs-12">
			
			 <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right"><?php echo mlx_get_lang('Print'); ?> <i class="fa fa-print"></i> </a>
             
            </div>
          </div>
		</section>
		
  </div><!-- /.content-wrapper -->
  