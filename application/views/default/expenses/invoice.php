<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo mlx_get_lang('Expenses Invoice'); ?> | <?php if(isset($company_title) && !empty($company_title)) 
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
	<?php 
	function moneyFormatIndia($num){
		$explrestunits = "" ;
		if(strlen($num)>3){
			$lastthree = substr($num, strlen($num)-3, strlen($num));
			$restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
			$restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
			$expunit = str_split($restunits, 2);
			for($i=0; $i<sizeof($expunit); $i++){
				// creates each of the 2's group and adds a comma to the end
				if($i==0){
					$explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
				}else{
					$explrestunits .= $expunit[$i].",";
				}
			}
			$thecash = $explrestunits.$lastthree;
		} else {
			$thecash = $num;
		}
		return $thecash; // writes the final format where $currency is the currency symbol.
	}
	?>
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
				<h1 class="head_note"><?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></h1>
				<p class="note"><?php if(isset($company_address) && !empty($company_address)) 
					echo $company_address; ?><br>
				<?php if(isset($company_tel) && !empty($company_tel)) 
					echo 'Phone :- '.$company_tel; ?></p>
				
		  </div>
		</div>
		<br>
        
		
		 <div class="row">
         
			<div class="col-xs-12 table-responsive">
				<table class="table table-striped table-bordered" style="border:1px solid #999;">
				  <thead>
					<tr>
					  <th><?php echo mlx_get_lang('S.No.'); ?></th>
					  <th><?php echo mlx_get_lang('Particulars'); ?></th>
					  <th><?php echo mlx_get_lang('Year'); ?></th>
					  <th><?php echo mlx_get_lang('Amount'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
					</tr>
				  </thead>
				  <tbody>
					<tr>
					  <td>1</td>
						
					  <td><?php if(isset($query->description) && 
					  !empty($query->description)) 
						echo $query->description; ?></td>
						
					  <td><?php if(isset($query->expenses_date) && 
					  !empty($query->expenses_date))
					  {
						echo date('Y',$query->expenses_date); 
					  }?></td>
						
					  <td style="text-align:right;"><?php if(isset($query->payment_out) && 
					  !empty($query->payment_out)) 
						echo $this->global_lib->moneyFormaterWithoutSymbol($query->payment_out); ?></td>
						
					  
					</tr>
					<tr>
					  <td style="text-align:right;" colspan="2"><strong><?php echo mlx_get_lang('Total'); ?></strong></td>
					  <td>&nbsp;</td>
					  <td style="text-align:right;"><strong><?php if(isset($query->payment_out) && 
					  !empty($query->payment_out)) 
						echo $this->global_lib->moneyFormaterWithoutSymbol($query->payment_out); ?></strong></td>
						
					  
					</tr>
				  </tbody>
				</table>
          </div>
			
		 
        </div><!-- /.row -->
		 
		<br>
		
		<div class="row">
          <div class="col-xs-12" >
			<div style="border:1px solid #999;">
			<br><br><br>
				<p style="text-align:right; margin:0 5px"><?php echo mlx_get_lang('for'); ?> <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></p>
			<br><br>
				<p style="text-align:right; margin:0 5px"><?php echo mlx_get_lang('Authorized'); ?></p>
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
