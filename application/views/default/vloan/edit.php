<?php $this->load->view("default/header-top");?>

<?php $this->load->view("default/sidebar-left");?>

<?php 
	if(isset($query) && $query->num_rows() > 0 
	&& isset($vehicle_info) && $vehicle_info->num_rows() > 0)
	{
		$row = $query->row();
		$row1 = $vehicle_info->row();
		
		$customer_ID = $row->customer_ID;	
		$loan_date = $row->loan_date;
		$loan_no = $row->loan_no;
		$principal_amount = $row->principal_amount;	
		$file_charge = $row->file_charge;	
		$penalty = $row->penalty;	
		$time_periods = $row->time_periods;	
		$interest_rate = $row->interest_rate;	
		$emi_amount = $row->emi_amount;
		
		$registration_no = $row1->registration_no;	
		$engine_no = $row1->engine_no;	
		$chesis_no = $row1->chesis_no;	
		$modal = $row1->modal;	
		$validity = $row1->validity;	
		$policy_company_name = $row1->policy_company_name;	
		$policy_no = $row1->policy_no;	
		$policy_grade = $row1->policy_grade;	
		
	}
	else
	{
		$customer_ID = '';	
		$loan_date = '';
		$loan_no = '';	
		$principal_amount = '';
		$file_charge = '';	
		$penalty = '';
		$time_periods = '';	
		$emi_amount = '';
		$interest_rate = '';

		$registration_no = '';	
		$engine_no = '';	
		$chesis_no = '';	
		$modal = '';	
		$validity = '';	
		$policy_company_name = '';	
		$policy_grade = '';	
		$policy_no = '';	
	}
?>	

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
	  <h1> <?php echo mlx_get_lang("Edit Vehicle Loan"); ?> </h1>
	  
	</section>

	<!-- Main content -->
	<section class="content">
		<!-- form start -->
		   <!-- <form role="form">-->
		 <?php 
		$attributes = array('name' => 'add_form_post','class' => 'form');		 			
		echo form_open_multipart('vloan/edit',$attributes); ?>
		   
		<div class="row">
		<div class="col-md-8">   
		   
		<!-- general form elements -->
		  <div class="box box-primary">
			<div class="box-header with-border">
			  <h3 class="box-title"><?php echo mlx_get_lang("Loan Details"); ?></h3>
			  <div class="box-tools pull-right">
				<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
				<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
			  </div>
			</div><!-- /.box-header -->
			  <div class="box-body">
				
				<!--<div class="form-group">
				  <label >Account No.</label>
				  <input type="text" class="form-control" value="1729" disabled="disabled">
				</div>-->
				
				<div class="form-group">
				  <label for="customer_ID"><?php echo mlx_get_lang("Customer ID"); ?></label>
				  <select id="customer_ID" name="customer_ID" class="form-control select2" >
				<?php  if ($customers->num_rows() > 0)
					{					
						foreach ($customers->result() as $row)
						{ 
					?><option value="<?php echo $row->customer_ID;?>" 
						<?php if($customer_ID == $row->customer_ID) 
							echo 'selected="selected"';?>
					>
					<?php echo $row->customer_name . " - " . $row->customer_acc_no; ?></option><?php 	
						}
					}	?>
				  </select>
				</div>
				
				<div class="row">
				<div class="col-md-6">
				<div class="form-group">
				  <label for="loanDate"><?php echo mlx_get_lang("Loan Date"); ?></label>
				  <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
				  <input type="text" class="form-control" required="required" id="loanDate" name="loanDate"  data-inputmask="'alias': 'dd/mm/yyyy'" data-mask value="<?php echo $loan_date; ?>">					  
				</div><!-- /.input group -->
                  </div><!-- /.form group -->
				</div>
				
				<div class="col-md-6">
				<div class="form-group">
				  <label for="loanNo"><?php echo mlx_get_lang("Loan No."); ?></label>
				  <input type="text" class="form-control" id="loanNo" name="loanNo" placeholder="Enter Loan No." value="<?php echo $loan_no; ?>">					  
				</div>
				</div>
				</div>
				
				
				
				
				<div class="form-group">
				  <label for="principalAmt"><?php echo mlx_get_lang("Principal Amount"); ?></label>
				  <input type="text" class="form-control" required="required" id="principalAmt" name="principalAmt" placeholder="Enter Principal Amount" value="<?php echo $principal_amount; ?>">					  
				</div>
				
				<div class="row">
				
				<div class="col-md-6">
					<div class="form-group">
					  <label for="fileCharge"><?php echo mlx_get_lang("File Charge"); ?></label>
					  <input type="text" class="form-control" required="required" id="fileCharge" name="fileCharge" placeholder="Enter File Charge" value="<?php echo $file_charge; ?>">					  
					</div>
				</div>
				
				<div class="col-md-6">
				<div class="form-group">
				  <label for="penalty"><?php echo mlx_get_lang("Penalty"); ?>(%)</label>
				  <input type="text" class="form-control" required="required" id="penalty" name="penalty" placeholder="Enter Penalty" value="<?php echo $penalty; ?>">					  
				</div>
				</div>
				
				</div>
				
				<div class="row">
				<div class="col-md-6">
				<div class="form-group">
				  <label for="timePeriods"><?php echo mlx_get_lang("Time Period (i.e. in months)"); ?></label>
				  <input type="text" class="form-control" required="required" id="timePeriods" name="timePeriods" placeholder="Enter Time Period, 20 or so" value="<?php echo $time_periods; ?>">					  
				</div>
				</div>
				
				<div class="col-md-6">
				<div class="form-group">
				  <label for="interestRate"><?php echo mlx_get_lang("Interest Rate ( % per year)"); ?></label>
				  <input type="text" class="form-control" required="required" id="interestRate" name="interestRate" placeholder="Enter Interest Rate, 18 per year" value="<?php echo $interest_rate; ?>">					  
				</div>
				</div>
				</div>
				
				<div class="row">
				<div class="col-md-4">
				<div class="form-group">
				  <label for="interestAmt"><?php echo mlx_get_lang("Interest Amount"); ?></label>
				  <input type="text" class="form-control" required="required" id="interestAmt" name="interestAmt" 
				  readonly="readonly">					  
				</div>
				</div>
				
				<div class="col-md-4">
				<div class="form-group">
				  <label for="totalAmt"><?php echo mlx_get_lang("Total Amount"); ?></label>
				  <input type="text" class="form-control" required="required" id="totalAmt" name="totalAmt" 
				  readonly="readonly">					  
				</div>
				</div>
				
				<div class="col-md-4">
				<div class="form-group">
				  <label for="emiAmt"><?php echo mlx_get_lang("EMI Amount"); ?></label>
				  <input type="text" class="form-control" required="required" id="emiAmt" name="emiAmt" 
				  readonly="readonly" value="<?php echo $emi_amount;?>">					  
				</div>
				</div>
				</div>
				
				
				
			  </div><!-- /.box-body -->

		  </div><!-- /.box -->
		  
			<div class="box box-default">	  
		  	<div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang("Vehicle Information"); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
		   <div class="box-body">
                  
				  
				  <div class="row">
				  <div class="col-md-6">
					  <div class="form-group">
						  <label for=""><?php echo mlx_get_lang("Registration No."); ?></label>
						  <input type="text" class="form-control" id="" name="registration_no" placeholder="Enter Registration No." value="<?php echo $registration_no; ?>">
					  </div>
				  </div>
				  
				  <div class="col-md-6">
					  <div class="form-group">
						  <label for=""><?php echo mlx_get_lang("Engine No."); ?></label>
						  <input type="text" class="form-control" id="" name="engine_no" placeholder="Enter Engine No." value="<?php echo $engine_no; ?>">
					  </div>
				  </div>
				  </div>
				  
				  <div class="row">
				  <div class="col-md-6">
				  <div class="form-group">
                      <label for=""><?php echo mlx_get_lang("Chessis No."); ?></label>
                      <input type="text" class="form-control" id="" name="chesis_no" placeholder="Enter Chessis No." value="<?php echo $chesis_no; ?>">
                  </div>
				  </div>
				  
				  
				  <div class="col-md-6">
				  <div class="form-group">
                      <label for=""><?php echo mlx_get_lang("Make (Modal)"); ?></label>
                      <input type="text" class="form-control" id="" name="modal" placeholder="Enter Make (Modal)" value="<?php echo $modal; ?>">
                  </div>
				  </div>
				  </div>
				  
				  <div class="row">
				  <div class="col-md-6">
				  <div class="form-group">
                      <label for=""><?php echo mlx_get_lang("Validity"); ?></label>
                      <input type="text" class="form-control" id="" name="validity" placeholder="Enter Validity" value="<?php echo $validity; ?>">
                  </div>
				  </div>
				  
				  
				  <div class="col-md-6">
				  <div class="form-group">
                      <label for=""><?php echo mlx_get_lang("Policy Company Name"); ?></label>
                      <input type="text" class="form-control" id="" name="policy_company_name" placeholder="Enter Policy Company Name" value="<?php echo $policy_company_name; ?>">
                  </div>
				  </div>
				  </div>
				  
				  <div class="row">
				  <div class="col-md-6">
				  <div class="form-group">
                      <label for=""><?php echo mlx_get_lang("Policy No."); ?></label>
                      <input type="text" class="form-control" id="" name="policy_no" placeholder="Enter Policy No." value="<?php echo $policy_no; ?>">
                  </div>
				  </div>
				  
				  <div class="col-md-6">
				  <div class="form-group">
                      <label for=""><?php echo mlx_get_lang("Policy Grade"); ?></label>
                      <select name="policy_grade" id="" class="form-control" >
					  <option value="party_1" 
					  <?php if($policy_grade == 'party_1')
							echo 'selected="selected"'; ?>><?php echo mlx_get_lang("I Party"); ?></option>
					  <option value="party_2" 
					  <?php if($policy_grade == 'party_2')
							echo 'selected="selected"'; ?>><?php echo mlx_get_lang("II Party"); ?></option>
					  <option value="party_3" 
					  <?php if($policy_grade == 'party_3')
							echo 'selected="selected"'; ?>><?php echo mlx_get_lang("III Party"); ?></option>
					  </select>
				  </div>
				  </div>
				  </div>
				  
				  
				  
				  
				  
			 </div><!-- /.box-body -->  
		  </div><!-- /.box-default --> 	  
		  
	  </div><!-- end col-md-8-->
	  
	  <div class="col-md-4">
	  <div class="box box-primary">
		  <div class="box-header with-border">
			  <h3 class="box-title"> <?php echo mlx_get_lang("Status"); ?></h3>
			  <div class="box-tools pull-right">
				<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
				<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
			  </div>
			</div><!-- /.box-header -->
			 <div class="box-footer">
				<input type="hidden" name="loan_id" value="<?php echo $loan_id; ?>">
				<button name="submit" type="submit" class="btn btn-primary pull-right"><?php echo mlx_get_lang("Save Publish"); ?></button>
			  </div>
		  </div><!-- /.box -->	  
	  </div><!-- end col-md-4-->
	  
	  
	  </div><!-- end row-->	  
		  
		  </form>
	</section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  
  
  
  
  
<script type="text/javascript">

$(document).ready(function(){
	
	//Datemask dd/mm/yyyy
	$("#loanDate").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

	
	
	
	var principalAmt;
	var timePeriods;
	var interestRate;
	
	principalAmt = $("#principalAmt").val();
	timePeriods = $("#timePeriods").val();
	interestRate = $("#interestRate").val();
	
	calculateEMI();
	
	
	
	$("#principalAmt").on("change",function(){
		principalAmt = $(this).val();
		calculateEMI();
	});	
	
	$("#timePeriods").on("change",function(){
		timePeriods = $(this).val();
		calculateEMI();
	});
	
	$("#interestRate").on("change",function(){
		interestRate = $(this).val();
		calculateEMI();
	});
	
	
	function calculateEMI(){
		//alert($(this).val());
		//alert(principalAmt);
		var interestYearly = ( principalAmt  * interestRate) / 100;
		var interestMonthly = interestYearly / 12;
			
		var totalInterest	 = (timePeriods * interestMonthly );
		var totalAmount = parseInt(totalInterest) + parseInt(principalAmt);
		var EMI = parseInt(totalAmount / (timePeriods - 1));
		
		 //alert(interestMonthly);
		if(!isNaN(interestMonthly))
		{
			$("#emiAmt").val(EMI);
			$("#interestAmt").val(totalInterest);
			$("#totalAmt").val(totalAmount);
		}
		else
		{
			$("#emiAmt").val('');
			$("#interestAmt").val('');	
			$("#totalAmt").val('');
		}	
			
	}
	
});

</script>	  
  