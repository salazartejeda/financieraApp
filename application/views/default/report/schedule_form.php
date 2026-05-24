<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Schedule Form | <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
	<?php 
		echo link_tag("themes/$theme/bootstrap/css/bootstrap.min.css");
		echo link_tag("themes/$theme/css/AdminLTE.min.css");
	?>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	<style type="text/css">
.mentor_info,.mentor_info h3, .mentor_info address{ text-align:center;}
.mentor_info h3 { font-weight:bold; margin-top:0px; margin-bottom:0px;}
.termination_block {
    text-align: center;
}
.termination_block span {
    font-size: 20px;
    font-weight: bold;
    text-decoration: underline;
    text-transform: uppercase;
}

.subject_block {
    text-align: center;
	font-size: 18px;
}
.subject_block span {
    font-size: 18px;
    font-weight: bold;
    text-decoration: underline;
	font-style: oblique;
}
.table thead tr th {
    text-transform: uppercase;
}
.note {
    font-size: 18px;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
}
.block_footer {
    border-bottom: 1px dashed #333;
    padding-bottom: 10px;
}
body{font-size:14px;}
.text-align-right {text-align:right;}
.margin_0 {margin:0;}
.invoice {
    margin: 30px auto;
    width: 70%;
	min-height:800px;
}
	</style>

<style type="text/css">


@media print{
	
	.content-wrapper {width:100%;}
	.content {padding:0;}
	.invoice{
		padding:0;
		border:1px solid #ccc;
		padding-top:20px;
		padding-bottom:20px;
		height: auto;
		max-height: 100%;
		display:block;
	}
	.invoice .row{
		margin-left:0;
		margin-right:0;
	}
	.content-wrapper{
		margin-left:0px;
	}
	.invoice {
		border:none;
	}
	.invoice {
		margin: auto;
		width: 100%;
	}
}
</style>
  </head>
  <body onload="window.print();">
  
  <?php 
  
  if(isset($customer_detail) && $customer_detail->num_rows() > 0)
  {
	  $cus_row = $customer_detail->row();
	  /*
	    echo '<pre>';
		print_r($cus_row); 
		echo '</pre>';
	  */
	  $customer_name = $cus_row->customer_name;
	  $customer_mobile = $cus_row->customer_mobile;
	  $customer_address = $cus_row->customer_address;
	  $loan_type = $cus_row->loan_type;
	  $loan_id = $cus_row->l_id;
	  $principal_amount = $cus_row->principal_amount;
	  $loan_date = $cus_row->loan_date;
	  $registration_no = $cus_row->registration_no;
	  $engine_no = $cus_row->engine_no;
	  $chesis_no = $cus_row->chesis_no;
	  $time_periods = ($cus_row->time_periods);
	  $interest_rate = $cus_row->interest_rate;
	  $emi_amount = $cus_row->emi_amount;
	  $total_amount = ($time_periods * $emi_amount);

	  $no_prestamo = $cus_row->customer_acc_no;
  }
  ?>
    <div class="wrapper">
      <!-- Main content -->
      <section class="invoice">
        
        <div class="row invoice-info">
          
          <div class="col-xs-12 mentor_info">
				<h3><?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></h3>
				<address class="margin_0">
					<?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?><br>
				<?php if(isset($company_tel) && !empty($company_tel)) 
					echo $company_tel; ?>
				</address>
          </div>
          
        </div><!-- /.row -->
		
		<br>
		
		<div class="row">
          <div class="col-xs-12 termination_block" >
			<span>FINIQUITO DE CANCELACIÓN</span>
		  </div>
		</div>
		<br>
		
		<div class="row">
          <div class="col-xs-12" >
				<p><strong>INFORMACIÓN DEL CLIENTE</strong></p>
				<div class="col-xs-6">
					Nombre -: <?php if(isset($customer_name)) echo ucfirst($customer_name); ?>
				</div>
				<div class="col-xs-6">
					Celular -: <?php if(isset($customer_mobile)) echo $customer_mobile; ?>
				</div>
				<div class="col-xs-6">
					Dirección -: <?php if(isset($customer_address)) echo $customer_address; ?>
				</div>
				<div class="col-xs-6"> 
					Total a Pagar -: <?php if(isset($total_amount)) echo $this->site_currency_symbol.' '.$this->global_lib->moneyFormaterWithoutSymbol($total_amount); ?>
				</div>
				<div class="col-xs-6"> 
					No. Préstamo -: <?php echo $no_prestamo?>
				</div>
		  </div>
		  
		</div>
		
		<?php if(isset($loan_type) && $loan_type == 'vehicle') { ?>
		<br>
		<div class="row">
          <div class="col-xs-12" >
				<p><strong>Vehicle Information</strong></p>
				<div class="col-xs-6">
					Chassis Number -: <?php if(isset($registration_no)) echo $registration_no; ?>
				</div>
				<div class="col-xs-6">
					Engine No. -: <?php if(isset($engine_no)) echo $engine_no; ?>
				</div>
				<div class="col-xs-6">
					Registration No. -: <?php if(isset($chesis_no)) echo $chesis_no; ?>
				</div>
		  </div>
		  
		   
		</div>
		<?php } ?>
		
		<br>
		
		<div class="row">
          <div class="col-xs-12 termination_block" >
			<span>Informacion de Fecha de Pagos</span>
		  </div>
		</div>
		<br>
		
        <div class="row">
          <div class="col-xs-6" >
				<div class="col-xs-8">
					<strong>Cuota y Monto Pagado</strong>
				</div>
				<div class="col-xs-4" align="center">
					<strong>F. de Venc.</strong>
				</div>
		  </div>
		  
		  <div class="col-xs-6" >
				<div class="col-xs-8">
					<strong>Cuota y Monto Pagado</strong>
				</div>
				<div class="col-xs-4" align="center">
					<strong>F. de Venc.</strong>
				</div>
		  </div>
		  
		  <div class="col-xs-6" >
		  <?php 
		  $loan_payment_arr = array();
		  $loan_due_date_arr = array();
		  $loan_payment_detail = $myHelpers->Common_model->commonQuery("select * from loan_payments
			where loan_id = $loan_id 
			order by payment_id asc");
			if($loan_payment_detail->num_rows() > 0)
			{
				foreach($loan_payment_detail->result() as $l_d_row)
				{
					$loan_payment_arr[] = $l_d_row->deposit_amount;
					$loan_due_date_arr[] = $l_d_row->due_date;
				}
			}
			
		  if(isset($time_periods)) { 
			for($i=1;$i<=$time_periods;$i++) { 
			
			//$list_count_limit = 11;
			
			/*$paged = ceil($time_periods/10) * 10;
			$list_count_limit = $paged/2;
			$list_count_limit++;
			*/
			$list_count_limit = ceil($time_periods/2);
			$list_count_limit++;
			
			$ends = array('º','º','º','º','º','º','º','º','º','º');
			if (($i %100) >= 11 && ($i%100) <= 13)
			   $abbreviation_text = $i. 'º';
			else
			   $abbreviation_text = $i. $ends[$i % 10];
			
				
			if($i%$list_count_limit == 0)
					echo '</div><div class="col-xs-6" >';
			
			?>
			
				<div class="col-xs-8" style="margin-bottom:5px;">
					<?php echo '<span style="border-bottom:1px dashed;display:block;" >'.$abbreviation_text; ?>&nbsp;&nbsp;Mes Pag. 
					<?php 
					if(count($loan_payment_arr) > 0 && array_key_exists($i-1,$loan_payment_arr) )
							echo $this->global_lib->moneyFormaterWithoutSymbol($loan_payment_arr[$i-1]);
						echo '</span>';
					?>
					
				</div>
				<div class="col-xs-4" align="center"  style="margin-bottom:5px;">
				<?php 
					if(count($loan_due_date_arr) > 0 && array_key_exists($i-1,$loan_due_date_arr) )
							echo '<span style="border-bottom:1px dashed;display:block;" >'.$myHelpers->global_lib->get_default_date('',$loan_due_date_arr[$i-1]).'</span>';
					else
						echo '<span style="border-bottom:1px dashed;display:block;" >&nbsp;</span>';
				?>
				</div>
			
			
		  <?php } } ?>
		  </div>
		</div>
		 
      </section><!-- /.content -->
	  
	  
	  
    </div><!-- ./wrapper -->

    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
