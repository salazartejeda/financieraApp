<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Form 34 | <?php if(isset($company_title) && !empty($company_title)) 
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
.mentor_info h3 {
    background-color: #000;
    color: #fff;
    font-weight: bold;
    margin-bottom: 0;
    margin-top: 0;
    padding-bottom: 5px;
}
.mentor_info address {
    font-size: 16px;
    font-weight: bold;
}
.mentor_info .menter_info_inner_block {
    border: 2px solid #000;
    padding-bottom: 10px;
}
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
.head_note {
    font-weight: bold;
    margin-bottom: 0;
    margin-top: 0;
    text-align: center;
    text-transform: uppercase;
}
.block_footer {
    border-bottom: 1px dashed #333;
    padding-bottom: 10px;
}
body{font-size:14px;}
.text-align-right {text-align:right;}
.text-align-center {text-align:center;}
.margin_0 {margin:0;}
.tc-no {
    border: 2px solid #000;
    font-size: 18px;
    font-weight: bold;
    padding: 5px;
}
.office_use_block
{
	font-weight: bold;
    text-align: center;
    text-transform: uppercase;
}
.note_itlic{
	font-style: oblique;
}
.invoice {
    margin: 30px auto;
    width: 70%;
	min-height:800px;
}
@media print{
	.mentor_info h3 {
		background-color: #000;
		color: #fff;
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
          
          <div class="col-xs-12 mentor_info">
			 <div class="menter_info_inner_block">
				<h3>Form 34</h3>
				<address class="margin_0">
					(See rule 60 <br>To be sumiitted in duplicate)<br>
					APPLICATION FOR MAKING ENTRY OF AN AGREEMENT OF HIRE<BR>
					PURCHASE/LEASE/HYPOTHECATE SUBSEQENT TO REGISTRATION
				</address>
			  </div>
          </div>
          
        </div><!-- /.row -->
		<br>
		<div class="row">
			<div class="col-sm-6" >
				To,<br>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The Registering Authority,<br>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;...................................................
			</div>	
			<div class="col-sm-6 text-align-right" >
				<span class="tc-no" style="width:250px; float:right;">
					&nbsp;
				</span>
		   </div>
		</div>
		
		<br>
		<div class="row">
          <div class="col-xs-12" >
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			The Motor vehicle bearing registration number ............................................................. is the
			subject of an agreement of hire purchase/lease/hypothecation beetween .....................................
			the registered own/person to be registered as owner* and <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?>
		  </div>
		</div>
			<br>
			
		<div class="row">
          <div class="col-xs-12" >
				<h1 class="head_note"><?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></h1>
				<p class="note"><?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?><br>
				<?php if(isset($company_mob) && !empty($company_mob)) 
					echo 'Mob. '.$company_mob; ?></p>
				<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				We request that on entry of the agreement be made in the Certificate of registration and the relevan records your office,
				 The Certificate of registration together with appropriate fee is enclosed.</p>
				 <h2 style="font-weight: bold; text-transform: uppercase;">
					<?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></h2>
		  </div>
		</div>
		<br>
        <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-12">
            <p>Authorized Signature<br>Signature of Financier<span class="pull-right"><strong>Signature of the Registered Owner</strong></span></p>
			<p>Date..................................................</p>
			<p>* Strike out whichever is not applicable</p>
          </div><!-- /.col -->
          
        </div><!-- /.row -->
		
		 <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-12">
			<h2 class="office_use_block">For Office use only <br> form of intimation the financier</h2>
            <p>N.R.No.<span class="pull-right">Date..................................................<span></p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The entry of the agreement of hire purchase/lease/hypothecation as requested above 
			is recorded in the office registration record in form 23 and vertificate of Registration
			on .................................................. (Date)</p>
			<br>
			<p>Date..................................................<span class="pull-right">Sign of Registering Authority<span></p>
			<br>
			<p class="note_itlic">Note: The duplication form with the form of intimation to the
			Financier duly completed and signed by the Registering Authority shall be send to the
			Financier either by registered post or shall be delivered to the Financier under proper
			ackowledgment.</p>
		  </div><!-- /.col -->
          
        </div><!-- /.row -->
		 
		 
      </section><!-- /.content -->
	  
	  
	  
    </div><!-- ./wrapper -->

    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
