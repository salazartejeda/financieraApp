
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
	
	/*.table-responsive ,.table{
		overflow-x: inherit;
	}*/
	.table{
		table-layout: fixed;
		font-size:10px;
	}
	.table th, td {
		white-space: normal;
		word-wrap: break-word;
	}
}
</style>
<?php $this->load->view("default/header-top");?>

<?php $this->load->view("default/sidebar-left");?>

	<?php 
	
		$loan_type = 'all';
		$loan_date = 'all';
		if(isset($_POST['submit']))
		{
			$loan_type = $_POST['loan_type'];
			$loan_date = $_POST['loan_date'];
		}
		
	?>
	
	<script>
	
	$(document).ready(function () {
		$('input[type="radio"][name="loan_date"]').change(function() {
			if($(this).val() == 'specific')
			{
				$('.specific_date_container').show('slow');
			}
			else
			{
				/*$('#reservation').val('');*/
				$('.specific_date_container').hide('slow');
			}
		});
		
	});
	
	</script>
	
  <div class="content-wrapper">
  
	<section class="content-header">
	  <h1> Préstamos Activos </h1>
	  
	</section>

	
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/running_loans',$attributes); ?>
							<div class="row">
								<div class="col-md-12">
									<input type="radio" name="loan_type" <?php if($loan_type == 'all') echo 'checked="checked"'; ?> value="all" id="all_loans"><label for="all_loans">&nbsp;&nbsp;Todos los Préstamos</label>
									<input hidden type="radio" name="loan_type" <?php if($loan_type == 'personal') echo 'checked="checked"'; ?> value="personal" id="personal_loans"><label hidden for="personal_loans"> &nbsp;&nbsp;Préstamos Personales</label>
									<input hidden type="radio" name="loan_type" <?php if($loan_type == 'vehicle') echo 'checked="checked"'; ?> value="vehicle" id="vehicle_loans"><label hidden for="vehicle_loans"> &nbsp;&nbsp;Préstamos de Vehículos</label>
								</div>
								
								<div class="col-md-12">
									<input type="radio" name="loan_date" <?php if($loan_date == 'all') echo 'checked="checked"'; ?> value="all" id="all_dates"><label for="all_dates">&nbsp;&nbsp;Todas las Fechas</label>
									<input type="radio" name="loan_date" <?php if($loan_date == 'specific') echo 'checked="checked"'; ?> value="specific" id="specific_dates"><label for="specific_dates"> &nbsp;&nbsp;Rango de Fechas</label>
									
									<div class="form-group specific_date_container" style="<?php if($loan_date != 'specific') echo 'display:none;'; ?> width:50%;">

										<div class="input-group">

										  <div class="input-group-addon">

											<i class="fa fa-calendar"></i>

										  </div>

										  <input type="text" class="form-control pull-right" id="reservation" name="loan_dates" value="<?php if(isset($_POST['loan_dates'])) echo $_POST['loan_dates']; else { echo $myHelpers->global_lib->get_default_date('',time()).' - '.$myHelpers->global_lib->get_default_date('',time()); }?>">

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
		</div>
		</div>
	</section>
	
	<!-- Main content -->
        <section class="content">
			<div class="invoice">
          <!-- title row -->
			  <div class="row">
				<div class="col-xs-12">
				
				<h2 class="page-header" style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);">Préstamos Activos</h2>
				
				  <h2 class="page-header">
					<?php if(isset($compnay_title) && !empty($compnay_title)) echo $compnay_title; else echo '&nbsp;'; ?>
					<small class="pull-right">Fecha: <?php echo $myHelpers->global_lib->get_default_date('',time()); ?></small>
				  </h2>
				   
				</div><!-- /.col -->
			  </div>
         
		 

          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>No. Cuenta</th>
				  <th>Nombre de Cliente</th>
				  <th>Tipo de Préstamo</th>
				  <th>Fecha de Préstamo</th>
				  <th>Fin de Préstamo</th>
				  <th>Principal (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Cuota (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Mora(%)</th>
				  
				  <th>Pagado (<?php echo $this->site_currency_symbol; ?>)</th>
				  
				  <th>Pendiente (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Mora Pagada (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Mora Pendiente (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th class="no-print"></th>
				
                </tr>
              </thead>
              <tbody>
			  
	<?php
		if ($customer_loan_detail->num_rows() > 0)
		{					
			foreach ($customer_loan_detail->result() as $row)
			{ 
			
			$date = $row->loan_date;
			$time_periods = ($row->time_periods);
			
			$total_loan_payment_count = $this->Common_model->commonQuery("
			select * from loan_payments 
			where loan_payments.loan_id = $row->loan_id and deposit_amount > 0");
			if($time_periods == $total_loan_payment_count->num_rows())
			{
				continue;
			}
			
			$end_date = strtotime("+".$time_periods." months" , $date);
			
			$total_amount_deposite  = $row->total_amount_deposite;
			$principal_amount  = $row->principal_amount;
			
			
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
			//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;
			$outstanding_amount = round(($time_periods * $row->emi_amount)  - $total_amount_deposite) ;
	?>

			 
                <tr>
				  <td><?php echo $row->customer_acc_no; ?></td>
				  <td><?php echo $row->customer_name; ?></td>
				  <td><?php echo ucfirst($row->loan_type); ?></td>
				  <td><?php echo $myHelpers->global_lib->get_default_date("",$row->loan_date); ?></td>
				  <td><?php echo $myHelpers->global_lib->get_default_date("",$end_date); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
				  
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->emi_amount); ?></td>
				  <td><?php echo $row->penalty; ?></td>
				  
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_penalty_deposite); ?></td>
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_penalty_undeposite); ?></td>
				  <td class="no-print">
					<?php if($row->loan_type == 'personal') {?>
						<a href="<?php $segments = array('ploan','invoice',$myHelpers->EncryptClientId($row->loan_id)); 
						echo site_url($segments);?>" title="Invoice" data-toggle="tooltip" target="_blank" class="btn btn-sm btn-warning"><i class="fa fa-print"></i></a>
					<?php }else if($row->loan_type == 'vehicle') { ?>
						<a href="<?php $segments = array('vloan','invoice',$myHelpers->EncryptClientId($row->loan_id)); 
						echo site_url($segments);?>" title="Invoice" data-toggle="tooltip" target="_blank" class="btn btn-sm btn-warning"><i class="fa fa-print"></i></a>
					<?php }else if($row->loan_type == 'education') { ?>
						<a href="<?php $segments = array('eloan','invoice',$myHelpers->EncryptClientId($row->loan_id)); 
						echo site_url($segments);?>" title="Invoice" data-toggle="tooltip" target="_blank" class="btn btn-sm btn-warning"><i class="fa fa-print"></i></a>
					<?php }else if($row->loan_type == 'festival') { ?>
						<a href="<?php $segments = array('floan','invoice',$myHelpers->EncryptClientId($row->loan_id)); 
						echo site_url($segments);?>" title="Invoice" data-toggle="tooltip" target="_blank" class="btn btn-sm btn-warning"><i class="fa fa-print"></i></a>
					<?php } ?>
				  </td>
				  <!--<td><?php //echo $row->net_amount; ?></td>
				  <td><?php //echo $row->interest_rate; ?></td>
				  <td><?php //echo $row->time_periods; ?></td>
				  
				  <td><?php //if($deposited_amount != 0) echo $deposited_amount; else echo 'NILL';?></td>
				  <td><?php //echo ($principal_amount-$deposited_amount); ?></td>-->
                </tr>
	<?php	}
		}
		else
		{
			echo '<tr><td colspan="12">No se ha encontrado ningún resultado.</td></tr>';
		}
	?>
			
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->

          
           
          <div class="row no-print">
            <div class="col-xs-12">
			
			  <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right">Imprimir <i class="fa fa-print"></i> </a>
             
            </div>
          </div>
		    
		  </div>
        </section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  