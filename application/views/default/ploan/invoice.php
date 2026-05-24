<style type="text/css">


@media print{
	
	.content-wrapper {width:100%;}
	.content ,.invoice .row .col-xs-12{padding:0;}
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
	.letra  {
		font-size: 50%;
	}
}
</style>
  <?php $this->load->view("default/header-top");?>
  
  <?php $this->load->view("default/sidebar-left");?>

<?php 

	if($customer_loan_detail->num_rows() > 0)
	{
		$row = $customer_loan_detail->row();
		if($row->emi_type == 'flat_emi')
		{
			$emi_type = 'flat_emi';
			$emi_label = 'Flat EMI';
		}else if($row->emi_type == 'reducing_emi')
		{	
			$emi_label = 'Reducing Balance EMI';
			$emi_type = 'reducing_emi';
		}else
			$emi_type = 'undefined';
	}else
	{
		$emi_type = 'undefined';
	}
	if($emi_type == 'reducing_emi')	
		$this->load->view("default/ploan/invoice_reducing_balance_emi",$customer_loan_detail);	
	else if($emi_type == 'flat_emi')				
		$this->load->view("default/ploan/invoice_flat_emi",$customer_loan_detail);	
	?>
  