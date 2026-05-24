<?php $this->load->view("default/header-top");?>

<?php $this->load->view("default/sidebar-left");?>

<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>	
	
	<script>
	
	$(document).ready(function () {
		
		$('#date_picker').datepicker({
			format: "<?php echo $default_date_format; ?>",
			Default: true,
			pickDate: true,
			autoclose : true
	   });
		
		$('#branches').change(function() {
			$('#account_no').find('option[value="0"]').attr("selected","selected");
			$('#account_no').val(0);
		});
		
		$('#account_no').change(function() {
			$('#branches').find('option[value="0"]').attr("selected","selected");
			$('#branches').val(0);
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
</style>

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
}
</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
	  <h1> <?php echo mlx_get_lang('Bank Sheet'); ?></h1>
	  
	</section>

	
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('bank_book/bank_sheet',$attributes); ?>
							
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group">
									  <label for="branches"><?php echo mlx_get_lang('Branch'); ?></label>
									  <select class="form-control select2" id="branches" name="branch"  >
									  <option value="0" ><?php echo mlx_get_lang('Select Branch'); ?></option>
										 <?php  if ( isset($branches) && $branches->num_rows() > 0)  {		
													foreach ($branches->result() as $row)
													{ 
										 ?>	
									  <option value="<?php echo $myHelpers->EncryptClientId($row->user_id);?>" 
									  <?php if(isset($_POST['branch']) && $_POST['branch'] == $myHelpers->EncryptClientId($row->user_id)) 
									  echo " selected='selected' "; ?>
									  
									  ><?php echo ucfirst($row->user_name);?></option>
									  <?php 	}
											}
									  ?>
									  </select>
									  
									  </div>
								</div>
								
								<div class="col-md-4">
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
								
								<div class="col-md-4">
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
						</div>		
							
								
							 
						</form>
				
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
				
			  <h2 class="page-header" style="text-align: center; 
			  border-bottom: 1px dashed rgb(238, 238, 238);"><?php echo mlx_get_lang('Bank Sheet'); ?></h2>
			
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
              <?php echo mlx_get_lang('Date Between'); ?> : <?php if(isset($_POST['date_range'])) 
								{
									$date_range = $_POST['date_range'];
									$date_explode = explode('-',$date_range);
									echo $date_explode[0].' To '.$date_explode[1]; 
								}else echo $myHelpers->global_lib->get_default_date('',time()).' '.$myHelpers->global_lib->get_default_date('',time());?><br>
            </div><!-- /.col -->
          </div>
          

			
			
          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
					  <th><?php echo mlx_get_lang('Account Head'); ?></th>
                      <th><?php echo mlx_get_lang('Type'); ?></th>
					  <th><?php echo mlx_get_lang('NOS'); ?></th>
					  <th><?php echo mlx_get_lang('Income Amount'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					  <th><?php echo mlx_get_lang('Exp.Amount'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					  <th><?php echo mlx_get_lang('Balanace');?> (<?php echo $this->site_currency_symbol; ?>)</th>
                </tr>
              </thead>
              <tbody>
					<tr> 
						
						<td><?php echo mlx_get_lang('Opening Balance'); ?></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>0</td>
						<td>0</td>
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
							  <td><?php echo $row->remarks; ?></td>
							  <td><?php echo ucfirst($row->bb_mode); ?></td>
							  <td><?php echo 1; ?></td> 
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
					<tr style="border-top:1px solid; border-bottom:1px solid;">
						<td><?php echo mlx_get_lang('Closing Balance'); ?></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_deposite); ?></td>
						<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_withdrawl); ?></td>
						<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol(($opening_balance + $total_deposite) - $total_withdrawl); ?></td>
					</tr>
              </tbody>
            </table>
          </div>
		  
		  <div class="col-xs-12">
					<div class="col-xs-3">
						<strong><?php echo mlx_get_lang('Income Between Date');?> (<?php echo $this->site_currency_symbol; ?>)</strong>
					</div>
					<div class="col-xs-3">
						<?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_deposite); ?>
					</div>
				
					<div class="col-xs-3">
						<strong<?php echo mlx_get_lang('Balance in Hand'); ?> (<?php echo $this->site_currency_symbol; ?>)</strong>
					</div>
					<div class="col-xs-3">
						<?php echo $this->global_lib->moneyFormaterWithoutSymbol(($opening_balance + $total_deposite) - $total_withdrawl); ?>
					</div>
				
					<div class="col-xs-3">
						<strong><?php echo mlx_get_lang('EXP. Between Date'); ?> (<?php echo $this->site_currency_symbol; ?>)</strong>
					</div>
					<div class="col-xs-3">
						<?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_withdrawl); ?>
					</div>
				
		  </div>
		  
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
  