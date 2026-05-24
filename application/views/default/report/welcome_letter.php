<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Welcome Letter | <?php if(isset($company_title) && !empty($company_title)) 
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
        <?php if(isset($customer_detail) && $customer_detail->num_rows() > 0){
				$customer_row = $customer_detail->row();
				$customer_name = $customer_row->customer_name;
				$customer_address = $customer_row->customer_address;
				$customer_acc_no = $customer_row->customer_acc_no;
				
		}?>
		<p class="note">Carta de Bienvenida</p>
		<div class="row">
			<div class="col-xs-6" >
				<p><strong>Nombre del Cliente</strong> :- <?php if(isset($customer_name) && !empty($customer_name)) echo $customer_name;?><br>
				<strong>Dirección</strong> :- <?php if(isset($customer_address) && !empty($customer_address)) echo $customer_address;?></p>
			</div>	
			<div class="col-xs-6 text-align-right" >
				<p><strong>Fecha</strong> :- <?php echo $myHelpers->global_lib->get_default_date('',time()); ?><br>
				<strong>No. Prést.</strong> :- <?php if(isset($customer_acc_no) && !empty($customer_acc_no)) echo $customer_acc_no;?></p>
		   </div>
		</div>
		
		<hr style="margin-top:0px;margin-bottom:10px;">
		<div class="row">
			<div class="col-xs-12 text-center">Aqui se podra agregar cualquier texto de Bienvenida, puede ser el Contrato a Firmar</div>
			<br><br>
			
		 </div>
		 
		 <div class="col-xs-12">
		 <hr style="margin-top:0px;margin-bottom:10px;">
			<div class="col-xs-6" style="text-align:right;">
				<!--
				<img style="width:100px;" src="<?php echo $this->global_lib->get_branding()['document_logo_url']; ?>" alt="" width="" height="">
				-->
				&nbsp;
			</div>
			<div class="col-xs-6" >
				<strong><?php if(isset($company_title) && !empty($company_title)) echo $company_title; ?><br>
					<?php if(isset($company_address) && !empty($company_address)) echo $company_address; ?><br>
					No. Tél. - <?php if(isset($company_tel) && !empty($company_tel)) echo $company_tel; ?><br>
					No. Cel. - <?php if(isset($company_mob) && !empty($company_mob)) echo $company_mob; ?><br>
					<?php if(isset($company_website) && !empty($company_website)) echo $company_website; ?>
				</strong>
			</div>
			
		 </div>
		</div>
		 
      </section><!-- /.content -->
	  
	  
	  
    </div><!-- ./wrapper -->

    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
