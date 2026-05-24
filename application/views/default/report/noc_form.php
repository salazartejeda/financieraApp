<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>NOC Form | <?php if(isset($company_title) && !empty($company_title)) 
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
	
.mentor_info{ text-align:center;}
.mentor_info h3 { font-weight:bold; margin-top:0px; margin-bottom:20px;}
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
    font-size: 20px;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
}
footer {
    border-top: 2px solid #000;
    margin: 10px 0px;
    padding-top: 10px;
}
footer p {
    font-size: 16px;
    text-align: center;
}
body{font-size:14px;}

.invoice {
    margin: 30px auto;
    width: 70%;
	min-height:800px;
}

@media print{
	.wrapper {
    position: relative;
	}
	footer {
		bottom: 0;
		left: 0;
		position: fixed;
		right: 0;
	}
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
          <div class="col-sm-2  logo">
            <img style="width:100px;" src="<?php echo $this->global_lib->get_branding()['document_logo_url']; ?>" alt="<?php echo $this->global_lib->get_branding()['company_trade_name']; ?>" width="" height="">
          </div><!-- /.col -->
          <div class="col-sm-8  mentor_info">
				<h3><?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></h3>
				<address>
					<?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?>,<br>
					<?php if(isset($company_email) && !empty($company_email)) 
					echo 'Email : '.$company_email; ?>
					
				</address>
          </div>
          <div class="col-sm-2  pull-right">
            <b><h3>MENTOR</h3></b>
          </div><!-- /.col -->
        </div><!-- /.row -->
			
			<br>
		
		<div class="row">
          <div class="col-xs-12 termination_block" >
			<span>Termination of hpn</span>
		  </div>
		</div>
			
			<br><br>
		
		<div class="row">
          <div class="col-xs-12" >
			Case No :- MSC00073 <br>
			<?php echo $myHelpers->global_lib->get_default_date('',time());?> <br><br>
			To,<br>
			The Registering Authority,<br>
			_______________,<br>
			_______________
		  </div>
		</div>
			
			<br>
			
		<div class="row">
          <div class="col-xs-12 subject_block" >
			SUB : <span>Termination of Hypothecation</span>
		  </div>
		</div>
			
		<br>
		
		<div class="row">
          <div class="col-xs-12" >
			Dear Sir, <br>
			Please refer to the above subject. You are requested to terminate th hypothecation in favour of <?php if(isset($compnay_title) && !empty($compnay_title)) 
					echo $compnay_title; ?> having the following details:
		  </div>
		</div>
			
			<br><br>
		
		<?php if(isset($loan_type) && $loan_type == 'vehicle') { ?>
        <!-- Table row -->
        <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped" border="1">
              <thead>
                <tr>
                  <th>borrower</th>
                  <th>regd. No.</th>
                  <th>description</th>
                  <th>chassis No.</th>
                  <th>Engine No.</th>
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
                </tr>
                
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->
		<?php } ?>
		
		
        <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-12">
            <p>We enclose here with the form no. 35 in duplicate duly signed by us for your necessary action and records.</p>
			
			<p class="note">Note : this noc is valid till april 21, 2014</p>
			
			<p>
				Your Faithfully,<br>
				For <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?><br><br>
				Authrised Signatory
			</p>
          </div><!-- /.col -->
          
        </div><!-- /.row -->
      </section><!-- /.content -->
	  
	  <footer>
			<p>
				<strong>
				<?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></strong>
				, <?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?><br>
					
				<?php if(isset($company_tel) && !empty($company_tel)) 
					echo 'Tel. : '.$company_tel; ?>
				<?php if(isset($company_website) && !empty($company_website)) 
					echo ' * website : '.$company_website; ?>
				<?php if(isset($company_email) && !empty($company_email)) 
					echo ' * Email : '.$company_email; ?>
			</p>
	  </footer>
	  
    </div><!-- ./wrapper -->

    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
