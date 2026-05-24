  <?php $this->load->view("default/header-top");?>

  

  <?php $this->load->view("default/sidebar-left");?>

  

<?php 
	
	$default_date_format = $myHelpers->global_lib->get_default_date_format();
	
	if(isset($customer_detail))

	{

		$customer_id = $customer_detail->customer_ID;

		$account_no = $customer_detail->customer_acc_no;

		$name = $customer_detail->customer_name;

		$address = $customer_detail->customer_address;

		$mobile_no = $customer_detail->customer_mobile;

	}

	else

	{

		$customer_id = "";

		$account_no = "";

		$name="";

		$address = "";

		$mobile_no = "";

	}

?>



  <div class="content-wrapper">

	<!-- Content Header (Page header) -->

	<section class="content-header">

	  <h1> <?php echo mlx_get_lang("Add New Vehicle Loan"); ?> </h1>

	  

	</section>



	<!-- Main content -->

	<section class="content"> 

		<!-- form start -->

		   <!-- <form role="form">-->

		 <?php 

		$attributes = array('name' => 'add_form_post','class' => 'form');		 			

		echo form_open_multipart('vloan/add_new',$attributes); ?>

		

		<input type="hidden" name="user_id" class="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">

		

		<div class="row">

		<div class="col-md-8">   

		   

		<!-- general form elements -->

		  <div class="box box-primary">

			<div class="box-header with-border">

			  <h3 class="box-title"><?php echo mlx_get_lang("Loan Details"); ?></h3>

			  

			</div>

			  <div class="box-body">

				

				<input type="hidden" name="customer_ID" class="form-control input-sm" value="<?php echo $customer_ID; ?>" >

				<div class="row">

					<div class="col-md-6">

						<div class="form-group">

						  <label for="loanDate"><?php echo mlx_get_lang("Loan Date"); ?></label>

						  <div class="input-group">

							  <div class="input-group-addon">

								<i class="fa fa-calendar"></i>

							  </div>

						  <input type="text" value="<?php echo $myHelpers->global_lib->get_default_date(); ?>" class="form-control input-sm" required="required" id="loanDate" name="loanDate" >					  

						</div>

						  </div>

					</div>

				

					<div class="col-md-6">

						<div class="form-group">

				  <label for="principalAmt"><?php echo mlx_get_lang("Principal Amount"); ?></label>

				  <input type="number" class="form-control input-sm" required="required" id="principalAmt" name="principalAmt" placeholder="Enter Principal Amount">					  

				</div>		

					</div>

				</div>

				
				<div class="row">
				<div class="col-md-6">
					<div class="form-group">
					  <label for="fileCharge"><?php echo mlx_get_lang("File Charge"); ?></label>
					  <input type="number" value="" class="form-control input-sm" required="required" id="fileCharge" name="fileCharge" placeholder="Enter File Charge">					  

					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
					  <label for="interestRate"><?php echo mlx_get_lang("Interest Rate ( % per year)"); ?></label>
					  <input type="number" class="form-control input-sm" required="required" id="interestRate" 
					  step="any"
					  name="interestRate" placeholder="Enter Interest Rate, 18 per year">					  
					</div>
				</div>

				</div>

				<div class="row">
				<div class="col-md-6">
				<div class="form-group">
				  <label for="timePeriods"><?php echo mlx_get_lang("Time Period (i.e. in months)"); ?></label>
				  <input type="number" class="form-control input-sm" required="required" id="timePeriods" name="timePeriods" placeholder="Enter Time Period, 20 or so">					  
				</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
					  <label for="penalty"><?php echo mlx_get_lang("Penalty"); ?>(%)</label>
					  <input type="number" value="0" class="form-control input-sm" required="required" id="penalty" name="penalty" placeholder="Enter Penalty">					  

					</div>
				</div>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
						  <label for="timePeriods"><?php echo mlx_get_lang("EMI Type"); ?></label><br />
						  <input type="radio" class="minimal" id="emi_type_flat" name="emi_type" value="flat_emi" checked="checked" >
						  <label for="emi_type_flat"><?php echo mlx_get_lang("Flat EMI"); ?> </label><br  />
						  <input type="radio" class="minimal" id="emi_type_reducing" name="emi_type" value="reducing_emi" >	  
						  <label for="emi_type_reducing"><?php echo mlx_get_lang("Reducing Balance EMI"); ?></label>
						</div>
					</div>
					
					<div class="col-md-6">

						<div class="form-group">

						  <label for=""><?php echo mlx_get_lang("Payment Mode"); ?></label> <br />

						  <input type="radio" class="minimal" id="cheque" name="payment_mode" value="cheque" >	  

						  <label for="cheque"><?php echo mlx_get_lang("Cheque"); ?></label><br  />

						  <input type="radio" class="minimal" id="cash" name="payment_mode" value="cash" checked="checked" >

						  <label for="cash"><?php echo mlx_get_lang("Cash"); ?> </label>

						  

						</div>

					</div>

				</div>

				

				<div class="row flat-emi-block">

					<div class="col-md-6">

						<div class="form-group">

						  <label for="interestAmtperMonth"><?php echo mlx_get_lang("Interest Amount per Month"); ?></label>

						  <input type="text" class="form-control input-sm" required="required" id="interestAmtperMonth" name="interestAmtPerMonth" 

						  readonly="readonly">					  

						</div>

					</div>

					

					<div class="col-md-6">

						<div class="form-group">

						  <label for="interestAmtperYear"><?php echo mlx_get_lang("Interest Amount per Year"); ?></label>

						  <input type="text" class="form-control input-sm" required="required" id="interestAmtperYear" name="interestAmtPeryear" 

						  readonly="readonly">					  

						</div>

					</div>

				</div>

				

				<div class="row">

					<div class="col-md-6">

						<div class="form-group">

						  <label for="emiAmt"><?php echo mlx_get_lang("EMI Amount"); ?></label>

						  <input type="text" class="form-control input-sm" required="required" id="emiAmt" name="emiAmt" 

						  readonly="readonly">					  

						</div>

					</div>

					

					

					<div class="col-md-6">

						<div class="form-group">

						  <label for="totalAmt"><?php echo mlx_get_lang("Total Amount"); ?></label> <small>(<?php echo mlx_get_lang("Principal"); ?> + <?php echo mlx_get_lang("Interest"); ?>)</small>

						  <input type="text" class="form-control input-sm" required="required" id="totalAmt" name="totalAmt" 

						  readonly="readonly">					  

						</div>

					</div>

				</div>

				

				<div class="row">

					

					<div class="col-md-6">

						<div class="form-group">

						  <label for="interestAmt"><?php echo mlx_get_lang("Total Interest Amount of Time Period"); ?></label>

						  <input type="text" class="form-control input-sm" required="required" id="interestAmt" name="interestAmt" 

						  readonly="readonly">					  

						</div>

					</div>

					

					<div class="col-md-6">

						<div class="form-group">

						  <label for="netAmt"><?php echo mlx_get_lang("Net Amount"); ?></label> <small>(<?php echo mlx_get_lang("Principal"); ?> - <?php echo mlx_get_lang("File Charge"); ?>)</small> 

						  <input type="text" class="form-control input-sm" required="required" id="netAmt" name="netAmt" 

						  readonly="readonly">					  

						</div>

					</div>

				</div>

				

				

			  </div><!-- /.box-body -->



		  </div><!-- /.box -->

		  

		  <div class="box box-primary emi-detail-box" style="display:none;">

			  <div class="box-header with-border">

				  <h3 class="box-title"><?php echo mlx_get_lang("EMI Details"); ?></h3>

				  

				</div>

				

				<div class="box-body">

					<div class="table-responsive">

						<table class="table table-bordered table-striped emi-detail-table">

							<thead>

								<tr>

									<th>#</th>

									<th><?php echo mlx_get_lang("Date"); ?></th>

									<th><?php echo mlx_get_lang("Begin Month Oustanding"); ?></th>

									<th><?php echo mlx_get_lang("EMI"); ?></th>

									<th><?php echo mlx_get_lang("Interest Payment"); ?></th>

									<th><?php echo mlx_get_lang("Principal Repayment"); ?></th>

									<th><?php echo mlx_get_lang("Pre-Payment"); ?></th>

									<th><?php echo mlx_get_lang("End Month Outstanding"); ?></th>

								</tr>

							</thead>

							<tbody>

								<tr>

									<td colspan="8" align="center"><?php echo mlx_get_lang("No Data Available"); ?></td>

								</tr>

							</tbody>

							<tfoot>

								<tr>

									<th>#</th>

									<th><?php echo mlx_get_lang("Date"); ?></th>

									<th><?php echo mlx_get_lang("Begin Month Oustanding"); ?></th>

									<th><?php echo mlx_get_lang("EMI"); ?></th>

									<th><?php echo mlx_get_lang("Interest Payment"); ?></th>

									<th><?php echo mlx_get_lang("Principal Repayment"); ?></th>

									<th><?php echo mlx_get_lang("Pre-Payment"); ?></th>

									<th><?php echo mlx_get_lang("End Month Outstanding"); ?></th>

								</tr>

							</tfoot>

						</table>

					</div>

			    </div>  

		  </div>

		

		<div class="box box-primary">	  

		  	<div class="box-header with-border">

                  <h3 class="box-title"><?php echo mlx_get_lang("Vehicle Information"); ?></h3>

				  

                </div><!-- /.box-header -->

		   <div class="box-body">

                  

				  

				  <div class="row">

				  <div class="col-md-6">

					  <div class="form-group">

						  <label for=""><?php echo mlx_get_lang("Registration No."); ?></label>

						  <input type="text" class="form-control input-sm" id="" name="registration_no" placeholder="Enter Registration No.">

					  </div>

				  </div>

				  

				  <div class="col-md-6">

					  <div class="form-group">

						  <label for=""><?php echo mlx_get_lang("Engine No."); ?></label>

						  <input type="text" class="form-control input-sm" id="" name="engine_no" placeholder="Enter Engine No.">

					  </div>

				  </div>

				  </div>

				  

				  <div class="row">

				  <div class="col-md-6">

				  <div class="form-group">

                      <label for=""><?php echo mlx_get_lang("Chessis No."); ?></label>

                      <input type="text" class="form-control input-sm" id="" name="chesis_no" placeholder="Enter Chessis No.">

                  </div>

				  </div>

				  

				  

				  <div class="col-md-6">

				  <div class="form-group">

                      <label for=""><?php echo mlx_get_lang("Make (Modal)"); ?></label>

                      <input type="text" class="form-control input-sm" id="" name="modal" placeholder="Enter Make (Modal)">

                  </div>

				  </div>

				  </div>

				  

				  <div class="row">

				  <div class="col-md-6">

				  <div class="form-group">

                      <label for=""><?php echo mlx_get_lang("Validity"); ?></label>

                      <input type="text" class="form-control input-sm" id="" name="validity" placeholder="Enter Validity">

                  </div>

				  </div>

				  

				  

				  <div class="col-md-6">

				  <div class="form-group">

                      <label for=""><?php echo mlx_get_lang("Policy Company Name"); ?></label>

                      <input type="text" class="form-control input-sm" id="" name="policy_company_name" placeholder="Enter Policy Company Name">

                  </div>

				  </div>

				  </div>

				  

				  <div class="row">

				  <div class="col-md-6">

				  <div class="form-group">

                      <label for=""><?php echo mlx_get_lang("Policy No."); ?></label>

                      <input type="text" class="form-control input-sm" id="" name="policy_no" placeholder="Enter Policy No.">

                  </div>

				  </div>

				  

				  <div class="col-md-6">

				  <div class="form-group">

                      <label for=""><?php echo mlx_get_lang("Policy Grade"); ?></label>

                      <select name="policy_grade" id="" class="form-control input-sm" >

					  <option value="party_1"><?php echo mlx_get_lang("I Party"); ?></option>

					  <option value="party_2"><?php echo mlx_get_lang("II Party"); ?></option>

					  <option value="party_3"><?php echo mlx_get_lang("III Party"); ?></option>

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

				  

				</div>

				

				<div class="box-body">

					<div class="form-group">

					  <label for=""><?php echo mlx_get_lang("Customer Name"); ?></label>

					  <input type="text" class="form-control input-sm" value="<?php echo $name; ?>" disabled="disabled">				  

					  

						

					</div>

					<div class="form-group">

					  <label for=""><?php echo mlx_get_lang("Customer Account No."); ?></label>

					  <input type="text" class="form-control input-sm" value="<?php echo $account_no; ?>" disabled="disabled">				  

					</div>

					<div class="form-group">

					  <label for=""><?php echo mlx_get_lang("Customer Mobile No."); ?></label>

					  <input type="text" class="form-control input-sm" value="<?php echo $mobile_no; ?>" disabled="disabled">	

					</div>

					<div class="form-group">

					  <label for=""><?php echo mlx_get_lang("Customer Address"); ?></label>

					  <textarea style="width:100%;" disabled="disabled"><?php echo $address; ?></textarea>

					</div>

				 </div>

				

				 <div class="box-footer">

					<button name="submit" type="submit" class="btn btn-primary pull-right"><?php echo mlx_get_lang("Save Publish"); ?></button>

				  </div>

			  </div><!-- /.box -->	  

			  

			  <div class="box box-primary">

					  <div class="box-header with-border">

						  <h3 class="box-title"> <?php echo mlx_get_lang("Cheque Information"); ?></h3>

						  

						</div><!-- /.box-header -->

						

						<div class="box-body">

							<div class="form-group">

							  <label for=""><?php echo mlx_get_lang("Company Cheque No."); ?></label>

							  <input type="text" class="form-control input-sm" name="comp_cheque_no" placeholder="Enter Company Cheque No.">				  

							  

								

							</div>

							

							<div class="form-group">

							  <label for=""><?php echo mlx_get_lang("Company Bank Name"); ?></label>

							  <input type="text" class="form-control input-sm" name="comp_bank_name" placeholder="Enter Company Bank Name">				  

							</div>

							

							<div class="form-group">

							  <label for=""><?php echo mlx_get_lang("Party Bank Name"); ?></label>

							  <input type="text" class="form-control input-sm"  name="party_bank_name" placeholder="Enter Party Bank Name">				  

							</div>

							

							

						 </div>

				

				

			  </div>

			  

	  </div><!-- end col-md-4-->

	  

	  

	  </div><!-- end row-->	  

		  

		  </form>

	</section><!-- /.content -->

  </div><!-- /.content-wrapper -->

  

<script type="text/javascript">



$(document).ready(function(){

	

	$('#loanDate').datepicker({

			autoclose : true,

			format : '<?php echo $default_date_format; ?>',

			useCurrent: false

		});

		

	var principalAmt;

	var timePeriods;

	var interestRate;

	var netAmt;

	var fileCharge; 

	var advanceEmi = 'no';

	

	$("#principalAmt").on("change",function(){
		principalAmt = $(this).val().replace(/,/g,"");
		calculateEMI();
	}).on("focus",function(e){
		var $this = $(this);
		var num = $this.val().replace(/,/g,"");
		$this.val(num);
	}).on("blur", function(e){
		var $this = $(this);
		var num = $this.val();	
		var num2 = RemoveRougeChar(num);
		$this.val(num2);
	});


	function RemoveRougeChar(convertString){
		return convertString;
		
		/*var n = convertString.toString();
        var newvalue = n.replace(/,/g, ''); 
		var valuewithcomma = Number(newvalue).toLocaleString('en-IN');
        return valuewithcomma; */

    }

	$("#timePeriods").on("change",function(){
		timePeriods = $(this).val();
		calculateEMI();
	});

	$("#interestRate").on("change",function(){
		interestRate = $(this).val();
		calculateEMI();
	});

	$("#fileCharge").on("change",function(){
		//fileCharge = $(this).val();
		calculateEMI();
	});
	
	$('input[name=emi_type]:radio').on('ifChanged', function (event) { $(event.target).trigger('change'); });
	
	$("input[name=emi_type]:radio").on("change",function (){

		if($("input[name=emi_type]:radio:checked").val() == 'flat_emi')
		{
			$('.flat-emi-block').show();
		}
		else
		{
			$('.flat-emi-block').hide();
		}
		calculateEMI();
	});

	function getDateByFormat(loanDate)
	{
		<?php if($default_date_format == 'dd/mm/yyyy') { ?>
			var res = loanDate.split("/");
			loanDate = res[1]+'/'+res[0]+'/'+res[2];
		<?php } ?>
		return loanDate;
	}
	
	function calculateEMI(){
		var interestYearly ; //= ( principalAmt  * interestRate) / 100;
		var interestMonthly ;//= interestYearly / 12;
		
		var totalInterest ;//	 = (timePeriods * interestMonthly );
		var totalAmount ;//= parseInt(totalInterest) + parseInt(principalAmt);
		
		var emi_type = $("input[name=emi_type]:radio:checked").val();
		//alert(emi_type);
		var EMI ;
		if(emi_type == 'flat_emi')
		{
			interestYearly = (( principalAmt  * interestRate) / 100);
			interestMonthly = (interestYearly / 12);
			totalInterest	 = (timePeriods * interestMonthly );
			totalAmount = (totalInterest) + Math.round(principalAmt);
			if(advanceEmi == 'yes')
				EMI = (totalAmount / (timePeriods - 1));
			else
				EMI = (totalAmount / (timePeriods ));

		}
		else

		{

			var i = interestRate;    

			if (i > 1.0)

			{

				i = i / 100.0;

				i=i/12;

			}

			//i /= 12;

			var pow = 1;

			//numpayment*12

			for (var j = 0; j < timePeriods ; j++)

				pow = pow * (1 + i);

				

			EMI =   (( (principalAmt) * pow * i) / (pow - 1) );

			

			interestYearly = EMI *  12 ;

			interestMonthly = EMI;

			

			var actutalPrincipalAmt = principalAmt;

			var overallInt = 0;

			for(var n=1;n<=timePeriods;n++)

			{

				var perMonthInt = ((( actutalPrincipalAmt  * interestRate) / 100)/12);

				var actualEMiAmt = EMI - perMonthInt;

				overallInt += Math.round(perMonthInt);

				actutalPrincipalAmt = actutalPrincipalAmt - actualEMiAmt;

			}

			

			

			//totalInterest	 = (timePeriods * interestMonthly );

			totalInterest = overallInt;

			totalAmount = (totalInterest) + Math.round(principalAmt);

			

		}

		

		if(!isNaN(interestMonthly) && !isNaN(EMI))

		{

			fileCharge = $("#fileCharge").val();

			

			/*if(advanceEmi == 'yes')
				netAmt = principalAmt  -  ( ( (principalAmt * fileCharge) /100) + (1 * EMI));
			else
				netAmt = principalAmt  -  ( ( (principalAmt * fileCharge) /100));*/

			if(advanceEmi == 'yes')
				netAmt = (principalAmt  -  (   fileCharge  + (1 * EMI)));
			else
				netAmt = (principalAmt  -  (   fileCharge ));
			

			$("#emiAmt").val(RemoveRougeChar(Math.round(EMI)));

			$("#interestAmt").val(RemoveRougeChar(Math.round(totalInterest)));

			$("#totalAmt").val(RemoveRougeChar(Math.round(totalAmount)));

			$("#netAmt").val(RemoveRougeChar(Math.round(netAmt)));

			$("#interestAmtperMonth").val(RemoveRougeChar(Math.round(interestMonthly)));

			$("#interestAmtperYear").val(RemoveRougeChar(Math.round(interestYearly)));

			

			var output = '';

			var bmo = principalAmt;

			var ip = 0;

			var pr = 0;

			var pp = 0;

			var emo = 0;

			var start_date = $('#loanDate').val();

			

			for (var j = 1; j <= timePeriods ; j++)

			{

				var d = new Date(getDateByFormat(start_date)); // January 1, 2000
				d.setMonth(d.getMonth() + 1);
				<?php if($default_date_format == 'dd/mm/yyyy') { ?>
					start_date = d.getDate()+'/'+(d.getMonth() + 1)+'/'+d.getFullYear();
				<?php }else{ ?>
					start_date = (d.getMonth() + 1)+'/'+d.getDate()+'/'+d.getFullYear();
				<?php } ?>

				if(j > 1)

				{

					bmo = Math.round(emo);

				}

				if(j == 1 && advanceEmi != 'yes')

				{

					ip = 0;

					pr = 0;

					emo = Math.round(bmo - pr);

				}

				else

				{

					ip = Math.round((Math.round(bmo)*interestRate)/(12*100));

					pr = Math.round(Math.round(EMI) - ip);

					emo = Math.round(bmo - pr);

				}

				if(emo < 0)

				{

					emo = 0;

				}

				output += '<tr>'+

								'<td>'+(j)+'</td>'+

								'<td>'+start_date+'</td>'+

								'<td>'+RemoveRougeChar(bmo)+'</td>'+

								'<td>'+RemoveRougeChar(Math.round(EMI))+'</td>'+

								'<td>'+RemoveRougeChar(ip)+'</td>'+

								'<td>'+RemoveRougeChar(pr)+'</td>'+

								'<td>'+RemoveRougeChar(pp)+'</td>'+

								'<td>'+RemoveRougeChar(emo)+'</td>'+

						  ' </tr>';

				if(emo == 0)

				{

					break;

				}

			}

			$('.emi-detail-table tbody').html(output);

			if(emi_type == 'flat_emi')

			{

				$('.emi-detail-box').hide();

			}

			else

			{

				$('.emi-detail-box').show();

			}

		}

		else

		{

			$("#emiAmt").val('');

			$("#interestAmt").val('');	

			$("#totalAmt").val('');

			$("#netAmt").val('');

			$("#interestAmtperMonth").val('');

			$("#interestAmtperYear").val('');

			

			$('.emi-detail-box').hide();

			$('.emi-detail-table tbody').html('');

		}	

			

	}

	

});



</script>	  

  