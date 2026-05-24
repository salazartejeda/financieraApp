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

<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>	
	
	<script>
	
	$(document).ready(function () {
		
		
		$('#date_picker').datepicker({
			format: "<?php echo $default_date_format; ?>",
			Default: true,
			pickDate: true,
			autoclose : true
	   }).on("show", function (e) {
			if (e.date) { 
				$(this).data("stickyDate", e.date);
			}
			else {
				$(this).data("stickyDate", null);
			}
		}).on("hide", function (e) {
			var stickyDate = $(this).data("stickyDate");

			if (!e.date && stickyDate) {
				$(this).datepicker("setDate", stickyDate);
				$(this).data("stickyDate", null);
			}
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
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
	  <h1><?php echo mlx_get_lang("Expenses"); ?> </h1>
	  
	</section>

	
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/expenses',$attributes); ?>
							
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group specific_date_container" >

										<div class="input-group">

										  <div class="input-group-addon">

											<i class="fa fa-calendar"></i>

										  </div>

										  <input type="text" class="form-control pull-right" id="date_picker" name="loan_dates" value="<?php if(isset($_POST['loan_dates'])) echo $_POST['loan_dates']; else { echo $myHelpers->global_lib->get_default_date('',time()); } ?>">

										</div>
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
				
			  <h2 class="page-header" style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);"><?php echo mlx_get_lang("Expenses"); ?></h2>
			
              <h2 class="page-header">
                <?php if(isset($compnay_title) && !empty($compnay_title)) echo $compnay_title; else echo '&nbsp;'; ?>
                <small class="pull-right"><?php echo mlx_get_lang("Date"); ?>: 
				<?php 
					if(isset($current_date) && !empty($current_date)) 
						echo $current_date;
					else
						echo $myHelpers->global_lib->get_default_date('',time()); ?></small>
              </h2>
            </div><!-- /.col -->
          </div>
		  
		  

         	
			  <!-- title row -->
          <div class="row">
            <div class="col-xs-12 box-header">
              <h3 class="box-title">
               <?php echo mlx_get_lang("Total Expenses"); ?>
              </h3>
            </div><!-- /.col -->
          </div>
          

          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
					  <th><?php echo mlx_get_lang("S.No."); ?></th>
                      <th><?php echo mlx_get_lang("Account Head"); ?></th>
					  <th><?php echo mlx_get_lang("Expenses Date"); ?></th>
					  <th><?php echo mlx_get_lang("Description"); ?></th>
					  <th><?php echo mlx_get_lang("Expenses Amount"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					  
                </tr>
              </thead>
              <tbody>
	<?php
					if (isset($today_expenses_detail) && $today_expenses_detail->num_rows() > 0)
					{		
						$i=0;
						$grand_total = 0;
						$acc_head = '';
						$n=0;
						foreach ($today_expenses_detail->result() as $row)
						{ 
							$n++;
							$grand_total += $row->payment_out; 
							$i++;
							
							if($user_name != $acc_head)
							{
								$u_name = ucfirst($user_name);
								if($i > 1)
								{
									echo '<tr class="devider"><td colspan="5" style="border: 1px solid #999;height: 1px;padding: 0;"></td></tr>';
									$n = 1;
								}
							?>
								<tr>
								  <td>&nbsp;</td>
								  <td><strong><?php echo $u_name; ?></strong></td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td> 
								  <td>&nbsp;</td>
								</tr>
								<tr>
								  <td><?php echo $n; ?></td>
								  <td>&nbsp;</td>
								  <td><?php echo $myHelpers->global_lib->get_default_date('',$row->expenses_date); ?></td>
								  <td><?php echo $row->description; ?></td> 
								  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->payment_out); ?></td>
								</tr>
							<?php
							}
							else
							{
									$u_name = '';
							?>
								<tr>
								  <td><?php echo $n; ?></td>
								  <td><strong><?php echo $u_name; ?></strong></td>
								  <td><?php echo $myHelpers->global_lib->get_default_date('',$row->expenses_date); ?></td>
								  <td><?php echo $row->description; ?></td> 
								  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->payment_out); ?></td>
								</tr>
							<?php
							}
							
							
				?>

						 
							
				<?php	$acc_head = $user_name; 
						
				}
						echo '
							 <tr>
							  <td colspan="3"></th>
							  <th>'.mlx_get_lang("Grand Total").'</th>
							  <th>'.$this->global_lib->moneyFormaterWithoutSymbol($grand_total).'</th>
							</tr>
						';
					}
					else
					{
						echo '<tr><td colspan="6">'.mlx_get_lang("There is no record found.").'</td></tr>';
					}
					
					
				?>
			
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
			
			 <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right"><?php echo mlx_get_lang("Print"); ?> <i class="fa fa-print"></i> </a>
             
            </div>
          </div>
		</section>
		
  </div><!-- /.content-wrapper -->
  