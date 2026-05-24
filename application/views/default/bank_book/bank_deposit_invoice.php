<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>')<?php echo mlx_get_lang('Bank Deposit Invoice'); ?> | <?php if(isset($company_title) && !empty($company_title)) 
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
	.table-bordered > thead > tr > th, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > tbody > tr > td, .table-bordered > tfoot > tr > td {
		border: 1px solid #999;
	}
}

.table-bordered > thead > tr > th, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > tbody > tr > td, .table-bordered > tfoot > tr > td {
    border: 1px solid #999;
}
	</style>
  </head>
  <body onload="window.print();">
    <div class="wrapper">
      <!-- Main content -->
      <section class="invoice">
        
        <div class="row">
          <div class="col-xs-12" >
				<p style="display: inline;
    font-size: 22px;
    font-weight: bold;
    text-transform: uppercase;"><?php echo mlx_get_lang('Bank Deposite Invoice'); ?> </p>
				<small style="float:right;margin-top:10px;"><?php echo mlx_get_lang('Print Date'); ?> : <?php echo $myHelpers->global_lib->get_default_date('',time()); ?></small>
		  </div>
		</div>
		<br>
        
		
		 <div class="row">
         
			<div class="col-xs-12 table-responsive">
				<table class="table table-striped table-bordered" style="border:1px solid #999;">
				  <thead>
					<tr>
					  <th><?php echo mlx_get_lang('Date'); ?></th>
					  <th><?php echo mlx_get_lang('Particulars'); ?></th>
					  <th><?php echo mlx_get_lang('Debit Amt'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					  <th><?php echo mlx_get_lang('Credit Amt'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					  <th><?php echo mlx_get_lang('Mode'); ?></th>
					  <th><?php echo mlx_get_lang('Cheque/DD Details'); ?></th>
					  <th><?php echo mlx_get_lang('Type'); ?></th>
					</tr>
				  </thead>
				  <tbody>
					<tr>
					  <td><?php if(isset($query->pay_date) && 
					  !empty($query->pay_date)) 
						echo $myHelpers->global_lib->get_default_date('',$query->pay_date); ?></td>
					
					  <td><?php if(isset($query->bb_mode) && 
					  !empty($query->bb_mode)) 
						echo ucfirst($query->bb_mode); ?></td>
						
					  <td style="text-align:right;"><?php if(isset($query->amount) && 
					  !empty($query->amount))
					  {
						echo $this->global_lib->moneyFormaterWithoutSymbol($query->amount); 
					  }?></td>
					
					  <td style="text-align:right;">0</td>
					  
					  <td><?php if(isset($query->transaction_mode) && 
					  !empty($query->transaction_mode)) 
						echo ucfirst($query->transaction_mode); ?></td>
					  
					  <td >
					  <?php if(isset($query->cheque_no) && 
					  !empty($query->cheque_no)) 
						echo $query->cheque_no;
						echo ' - ';
						if(isset($query->bank_name) && 
					  !empty($query->bank_name)) 
						echo $query->bank_name;
						?></td>
					  
					  <td><?php echo mlx_get_lang('Bank Transaction'); ?></td>
					  
					</tr>
					<tr>
					<td style="text-align:right;" colspan="2"><strong><?php echo mlx_get_lang('Grand Total'); ?></strong></td>
					<td style="text-align:right;"><strong><?php if(isset($query->amount) && 
					  !empty($query->amount))
					  {
						echo $this->global_lib->moneyFormaterWithoutSymbol($query->amount); 
					  }
					  else echo '0';?></strong></td>
					
					  <td style="text-align:right;"><strong>0</strong></td>
						<td colspan="3"></td>
					</tr>
					
				  </tbody>
				</table>
          </div>
			
		 
        </div><!-- /.row -->
		 
		<br>
		
		
		 
      </section><!-- /.content -->
	  
	  
	  
    </div><!-- ./wrapper -->

    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
