<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>
<script>
 $(function() {
    $('.alert').parent().delay(5000).fadeOut('slow');
	$('#expensesDate').datepicker({
		autoclose : true,
		format : '<?php echo $default_date_format; ?>',
		useCurrent: false
	});
	
	$("#expensesAmount").on("change",function(){
		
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
		var n = convertString.toString();
        var newvalue = n.replace(/,/g, ''); 
		var valuewithcomma = Number(newvalue).toLocaleString('en-IN');
        return valuewithcomma; 
		
    } 
	
});
</script>  
<style>
#att_photo,#att_id,#guarantor_1_photo, #guarantor_1_id, #guarantor_2_photo, #guarantor_2_id {
    display: none;
}
.custom-file-upload {
    border: 1px solid #ccc;
    display: inline-block;
    padding: 6px 12px;
    cursor: pointer;
	font-weight: 500;
}
a.remove_img {
	background-color: #f2f2f2;
    border: 1px solid #ddd;
    color: #999;
    padding: 0 3px;
    position: relative;
    top: -5px;
	
	-webkit-transition:  0.4s ease-out;
    -moz-transition: 0.4s ease-out ;
    -o-transition: 0.4s ease-out ;
    transition: 0.4s ease-out;
}
a.remove_img:hover {
    background-color: #ddd;
}
</style>
      <?php $this->load->view("default/header-top");?>
      
	  <?php $this->load->view("default/sidebar-left");?>
      
<?php 
	if(isset($query) && $query->num_rows() > 0)
	{
		$row = $query->row();
		$capital_acc_id = $myHelpers->EncryptClientId($row->cap_acc_id);
		$expenses_date = $row->expenses_date;
		$expenses_amount = $row->payment_out;
		$description = $row->description;
		$payment_mode = $row->payment_mode;
	}
	else
	{
		$capital_acc_id = '';
		$expenses_date = time();
		$expenses_amount = '';
		$description = '';
		$payment_mode = '';
	}
	
?>
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1> <?php echo mlx_get_lang('Edit Expenses'); ?> </h1>
          
        </section>

        <!-- Main content -->
        <section class="content">
			<!-- form start -->
               <!-- <form role="form">-->
             <?php 
			$attributes = array('name' => 'add_form_post','class' => 'form edit_cap_rec');		 			
			echo form_open_multipart('expenses/edit',$attributes); ?>
			   <input type="hidden" name="cap_acc_id" value="<?php echo $capital_acc_id; ?>">
			<div class="row">
			<div class="col-md-8">   
			   
			<!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang('Expenses Details'); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
				
					<?php echo validation_errors(); ?>
				
                  <div class="box-body">
                    
					<div class="form-group">
					  <label for="expensesDate"><?php echo mlx_get_lang('Date'); ?></label>
					  <div class="input-group">
						  <div class="input-group-addon">
							<i class="fa fa-calendar"></i>
						  </div>
					  <input type="text" class="form-control input-sm" required="required" id="expensesDate" name="cap_meta[expenses_date]"  value="<?php echo $myHelpers->global_lib->get_default_date('',$expenses_date); ?>">					  
					
					  </div>
					</div>
					
					<div class="form-group">
					  <label for="expensesAmount"><?php echo mlx_get_lang('Amount'); ?></label>
					  <input type="text" class="form-control input-sm" required="required" id="expensesAmount" name="expenses_amount" value="<?php echo moneyFormatIndia($expenses_amount); ?>">					  
					</div>
					
					<div class="form-group">
					  <label for=""><?php echo mlx_get_lang('Payment Mode'); ?></label><br />
					  <input type="radio" id="cash" name="payment_mode" value="cash" 
					  <?php if(empty($payment_mode) || $payment_mode == 'cash') echo 'checked="checked"'; ?> disabled>
					  <label for="cash"><?php echo mlx_get_lang('Cash'); ?> </label>
					  <input type="radio" id="cheque" name="payment_mode" value="cheque"  
					  <?php if($payment_mode == 'cheque') echo 'checked="checked"'; ?> disabled>	  
					  <label for="cheque"><?php echo mlx_get_lang('Cheque'); ?></label><br  />
					</div>
					
					<div class="form-group">
					  <label for="expensesDesc"><?php echo mlx_get_lang('Description'); ?></label>
					  <textarea class="form-control input-sm" required="required" id="expensesDesc" name="cap_meta[description]"><?php echo $description; ?></textarea>					  
					</div>
					
				</div>	
					
                    
                  </div>
                
              </div>
			  
		  
		  
		  <div class="col-md-4">
		  <div class="box box-primary">
			  <div class="box-header with-border">
                  <h3 class="box-title"> <?php echo mlx_get_lang('Status'); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
				 <!--<div class="box-body">
					<span > Current Status : </span> Draft
				 </div>-->
			  	 <div class="box-footer">
					
					<button name="submit" type="submit" class="btn btn-primary pull-right" id="save_publish"><?php echo mlx_get_lang('Save Expenses'); ?></button>
                  </div>
			  </div><!-- /.box -->	  
		  </div><!-- end col-md-4-->
		  </div>
		  
		 
		    </form>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      