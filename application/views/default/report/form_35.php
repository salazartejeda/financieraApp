<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo mlx_get_lang("Form 35"); ?> | <?php if(isset($company_title) && !empty($company_title)) 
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
	<style>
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
@media print{
	.invoice {
		margin: auto;
		width: 100%;
	}
}
	</style>
  </head>
  <body onload="window.print();">
    <div class="wrapper">
      <!-- Main content -->
      <section class="invoice">
        
        <div class="row invoice-info">
          
          <div class="col-xs-12 mentor_info">
				<h3><?php echo mlx_get_lang("Form 35"); ?></h3>
				<address class="margin_0">
					<?php echo mlx_get_lang("Notic for termination of agreement of Hire Purchase/ Lease/ Hypothecation"); ?>
				</address>
          </div>
          
        </div><!-- /.row -->
		
		<div class="row">
          <div class="col-xs-12" >
			<?php echo mlx_get_lang("To"); ?><br>
			<?php echo mlx_get_lang("The Registering Authority"); ?><br>
			_________________________________<br><br>
			<?php echo mlx_get_lang("We hereby declare that the agreement of Hire Purchase/ lease/ hypothecation enter into betweeen us has
			been terminated. We therefore, requested that the note endorsed in the Certificate of Registration of
			Vehicle No. (given hereunder) in respect of the said Agreement between us be cancelled."); ?>
		  </div>
		</div>
			
			<br>
		
        <!-- Table row -->
        <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped" border="1">
              <thead>
                <tr>
                  <th><?php echo mlx_get_lang("Borrower"); ?></th>
                  <th><?php echo mlx_get_lang("Regd. No."); ?></th>
                  <th><?php echo mlx_get_lang("Description"); ?></th>
                  <th><?php echo mlx_get_lang("Chassis No."); ?></th>
                  <th><?php echo mlx_get_lang("Engine No."); ?></th>
				  <th><?php echo mlx_get_lang("Date"); ?></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><?php if(isset($customer_detail->customer_name) && 
				  !empty($customer_detail->customer_name)) 
					echo $customer_detail->customer_name; ?></td>
					
                  <td><?php if(isset($customer_detail->registration_no) && 
				  !empty($customer_detail->registration_no)) 
					echo $customer_detail->registration_no; ?></td>
					
                  <td><?php if(isset($customer_detail->modal) && 
				  !empty($customer_detail->modal)) 
					echo $customer_detail->modal; ?></td>
					
                  <td><?php if(isset($customer_detail->chesis_no) && 
				  !empty($customer_detail->chesis_no)) 
					echo $customer_detail->chesis_no; ?></td>
					
                  <td><?php if(isset($customer_detail->engine_no) && 
				  !empty($customer_detail->engine_no)) 
					echo $customer_detail->engine_no; ?></td>
					
				   <td><?php if(isset($customer_detail->loan_date) && 
				  !empty($customer_detail->loan_date))
						echo $myHelpers->global_lib->get_default_date('',$customer_detail->loan_date);?></td>
                </tr>
                
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->

        <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-12">
            <p class="text-align-right"><strong><?php echo mlx_get_lang("For"); ?> <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></strong><br>
				
				</p>
			<p><strong><?php echo mlx_get_lang("Signature of the registered owner"); ?></strong><span class="pull-right"><?php echo mlx_get_lang("Authorised Sign"); ?></span></p>
			
          </div><!-- /.col -->
          
        </div><!-- /.row -->
		
		 <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-12">
            <p class="note"><?php echo mlx_get_lang("Office Endorsement"); ?></p>
			<p><?php echo mlx_get_lang("Number"); ?> ____________ <?php echo mlx_get_lang("dated"); ?> ____________ <?php echo mlx_get_lang("ofice of the"); ?> ____________ <?php echo mlx_get_lang("the cancellation entry as
			requested above is recorded in this office record I form 24 and registration certificate."); ?></p><br>
			<p class="text-align-right"><?php echo mlx_get_lang("Sign of Registering Authority"); ?></p>
			<p class="block_footer"><?php echo mlx_get_lang("To"); ?> <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?> , <?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?></p>
		  </div>
          
        </div>
		 
		 <div class="row invoice-info">
          
          <div class="col-xs-12 mentor_info">
				<h3><?php echo mlx_get_lang("Form 35"); ?></h3>
				<address class="margin_0">
					<?php echo mlx_get_lang("Notic for termination of agreement of Hire Purchase/ Lease/ Hypothecation"); ?>
				</address>
          </div>
          
        </div><!-- /.row -->
		
		<div class="row">
          <div class="col-xs-12" >
			<?php echo mlx_get_lang("To"); ?><br>
			<?php echo mlx_get_lang("The Registering Authority"); ?><br>
			_________________________________<br><br>
			<?php echo mlx_get_lang("We hereby declare that the agreement of Hire Purchase/ lease/ hypothecation enter into betweeen us has
			been terminated. We therefore, requested that the note endorsed in the Certificate of Registration of
			Vehicle No. (given hereunder) in respect of the said Agreement between us be cancelled."); ?>
		  </div>
		</div>
			
			<br>
		
        <!-- Table row -->
        <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped" border="1">
              <thead>
                <tr>
                  <th><?php echo mlx_get_lang("Borrower"); ?></th>
                  <th><?php echo mlx_get_lang("Regd. No."); ?></th>
                  <th><?php echo mlx_get_lang("Description"); ?></th>
                  <th><?php echo mlx_get_lang("Chassis No."); ?></th>
                  <th><?php echo mlx_get_lang("Engine No."); ?></th>
				  <th><?php echo mlx_get_lang("Date"); ?></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><?php if(isset($customer_detail->customer_name) && 
				  !empty($customer_detail->customer_name)) 
					echo $customer_detail->customer_name; ?></td>
					
                  <td><?php if(isset($customer_detail->registration_no) && 
				  !empty($customer_detail->registration_no)) 
					echo $customer_detail->registration_no; ?></td>
					
                  <td><?php if(isset($customer_detail->modal) && 
				  !empty($customer_detail->modal)) 
					echo $customer_detail->modal; ?></td>
					
                  <td><?php if(isset($customer_detail->chesis_no) && 
				  !empty($customer_detail->chesis_no)) 
					echo $customer_detail->chesis_no; ?></td>
					
                  <td><?php if(isset($customer_detail->engine_no) && 
				  !empty($customer_detail->engine_no)) 
					echo $customer_detail->engine_no; ?></td>
					
				  <td><?php if(isset($customer_detail->loan_date) && 
				  !empty($customer_detail->loan_date))
						echo $myHelpers->global_lib->get_default_date('',$customer_detail->loan_date);?></td>
                </tr>
                
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->

        <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-12">
            <p class="text-align-right"><strong><?php echo mlx_get_lang("For"); ?> <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></strong><br>
				
				</p>
			<p><strong><?php echo mlx_get_lang("Signature of the registered owner"); ?></strong><span class="pull-right"><?php echo mlx_get_lang("Authorised Sign"); ?></span></p>
			
          </div><!-- /.col -->
          
        </div><!-- /.row -->
		
		 <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-12">
            <p class="note"><?php echo mlx_get_lang("Office Endorsement"); ?></p>
			<p><?php echo mlx_get_lang("Number"); ?> ____________ <?php echo mlx_get_lang("dated"); ?> ____________ <?php echo mlx_get_lang("office of the"); ?> ____________ <?php echo mlx_get_lang("the cancellation entry as
			requested above is recorded in this office record I form 24 and registration certificate"); ?>.</p><br>
			<p class="text-align-right"><?php echo mlx_get_lang("Sign of Registering Authority"); ?></p>
			<p class="block_footer"><?php echo mlx_get_lang("To"); ?> <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?> , <?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?></p>
		  </div><!-- /.col -->
          
        </div><!-- /.row -->
		
		 
      </section><!-- /.content -->
	  
	  
	  
    </div><!-- ./wrapper -->

    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
