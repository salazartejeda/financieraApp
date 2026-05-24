<?php 
/*jcrop styles/scripts*/
echo link_tag("themes/default/css/jcrop/style.css");
echo link_tag("themes/default/css/jcrop/style-example.css");
echo link_tag("themes/default/css/jcrop/jquery.Jcrop.css");
echo script_tag("themes/default/js/jcrop/jquery.Jcrop.js");
echo script_tag("themes/default/js/jcrop/jquery.SimpleCropper.js");
?>
<script>
var id;
 $(document).ready(function () { 
		
		$('#att_photo,#att_id, #guarantor_1_photo, #guarantor_1_id, #guarantor_2_photo, #guarantor_2_id').on('change',function(){
			$('.full_sreeen_overlay').show();
			id = $(this).attr('id');
			var user_type = $(this).attr('data-user-type');
			$('#'+id+'_progress').show();
			var data = new FormData();
			data.append('img', $('#'+id).prop('files')[0]);
			data.append('user_type',user_type);
			$.ajax({
				url: '<?php echo site_url();?>ajax/upload_images_callback_func',
				type: 'POST',
				xhr: function() {
					var myXhr = $.ajaxSettings.xhr();
					if(myXhr.upload){
						myXhr.upload.addEventListener('progress',progress, false);
					}
					return myXhr;
				},
				success: function (res) {
					$('#'+id).parent().hide();
					$('#'+id+'_progress').hide();
					$('#'+id+'_hidden').val(res.img_name);
					$('a#'+id+'_link').attr('href',res.img_url).attr('download',res.img_name).text(res.img_name);
					$('a#'+id+'_link').show();
					$('a#'+id+'_remove_img').show();
					$('.full_sreeen_overlay').hide();
				},
				data: data,
				cache: false,
				contentType: false,
				processData: false,
			});
				
		 });
		
		$("#guarantor_1, #guarantor_2").on('change',function() {
			var rev_elem = $(this).attr('data-rev-elem');
			var id = $(this).attr('id');
			var thiss = $(this).val();
			
			if(thiss != "0")
			{
				$('#'+rev_elem).find('option').removeAttr('disabled');
				$('#'+rev_elem).find('option[value='+thiss+']').attr('disabled','disabled');
				$('#'+id+'_photo').parent().hide();
				$('#'+id+'_id').parent().hide();
			}
			else
			{
				$('#'+rev_elem).find('option').removeAttr('disabled');
				$('#'+id+'_photo').parent().show();
				$('#'+id+'_id').parent().show();
			}
			
			$('#'+id+'_error_msg').hide();
			$('.full_sreeen_overlay').show();
			$.ajax({
				url: '<?php echo site_url();?>ajax/fetch_guarantor_details',
				type: 'POST',
				success: function (res) {
					$('a#'+id+'_photo_link').removeAttr('href').removeAttr('download').text("");
					$('#'+id+'_photo_link').hide();
					$('a#'+id+'_id_link').removeAttr('href').removeAttr('download').text("");
					$('#'+id+'_id_link').hide();
					
					if(res.guarantor_detail == "")
					{
						$('#'+id+'_save_btn').show();
						$('#'+id+'_name').val('');
						$('#'+id+'_mobile').val('');
						$('#'+id+'_address').val('');
						$('#'+id+'_photo_hidden').val('');
						
						$('#'+id+'_id_hidden').val('');
						
						$('#'+id+'_id').parent().show();
						$('#'+id+'_photo').parent().show();
					}
					else
					{
						
						$('#'+id+'_save_btn').hide();
						$('#'+id+'_name').val(res.guarantor_detail.name);
						$('#'+id+'_mobile').val(res.guarantor_detail.mobile);
						$('#'+id+'_address').val(res.guarantor_detail.address);
						if(res.guarantor_detail.photo_proof != "")
						{
							$('#'+id+'_photo_hidden').val(res.guarantor_detail.photo_proof);
							$('a#'+id+'_photo_link').attr('href',res.guarantor_detail.photo_proof_url).attr('download',res.guarantor_detail.photo_proof).text(res.guarantor_detail.photo_proof);
							$('a#'+id+'_photo_link').show();
						}
						if(res.guarantor_detail.id_proof != "")
						{
							
							$('#'+id+'_id_hidden').val(res.guarantor_detail.id_proof);
							$('a#'+id+'_id_link').attr('href',res.guarantor_detail.id_proof_url).attr('download',res.guarantor_detail.id_proof).text(res.guarantor_detail.id_proof);
							$('a#'+id+'_id_link').show();
						}
					}
					$('.full_sreeen_overlay').hide();
				},
				data: {'id': thiss},
				cache: false,
			});
			
		});
		
		$('#guarantor_1_save_btn, #guarantor_2_save_btn').on('click',function() {
			$('#guarantor_1_save_btn, #guarantor_2_save_btn, #save_draft, #save_publish').attr('distabled','distabled');
			var id = $(this).attr('data-name');
			var name = $('#'+id+'_name').val();
			var mobile = $('#'+id+'_mobile').val();
			var address = $('#'+id+'_address').val();
			var photo_proof = $('#'+id+'_photo_hidden').val();
			var id_proof = $('#'+id+'_id_hidden').val();
			if( name == "" || mobile == "" ||  address == "" || photo_proof == "" || id_proof == "" )
			{
				$(this).parent().find('p#'+id+'_error_msg').show();
			}
			else
			{
				$.ajax({
				url: '<?php echo site_url();?>ajax/add_guarantor_callback_func',
				type: 'POST',
				success: function (res) {
						$('select#'+id).append('<option value="'+res.guarantor_id+'" selected="selected">'+res.guarantor_name+'</option>');
						var rev_elem = $('select#'+id).attr('data-rev-elem');
						$('#'+rev_elem).append('<option value="'+res.guarantor_id+'">'+res.guarantor_name+'</option>');
						$('#'+rev_elem).find('option').removeAttr('disabled');
						$('#'+rev_elem).find('option[value='+res.guarantor_id+']').attr('disabled','disabled');
						
						$('#guarantor_1_save_btn, #guarantor_2_save_btn, #save_draft, #save_publish').removeAttr('distabled');
						alert('Guarantor Added Successfully.');
					},
					data: {'guarantor_name': name,'guarantor_mobile': mobile,'guarantor_address': address,
							'guarantor_photo_proof': photo_proof,'guarantor_id_proof': id_proof},
					cache: false,
				});
			}
			return false;
		});
		
		$('a.remove_img').click(function() {
			var id = $(this).attr('data-name');
			var thiss = $(this);
			var img_name = $('#'+id+'_hidden').val();
			var user_type =  $('#'+id).attr('data-user-type');
			
			var strconfirm = confirm("Are you sure you want to delete?");
			if (strconfirm == true)
			{
				if(id == 'att_photo' || id == 'att_id')
				{
					var customer_id = $('input[type="hidden"][name="customer_id"]').val();
					var field_name = $('#'+id+'_hidden').attr('name');
					$('.full_sreeen_overlay').show();
					$.ajax({
						url: '<?php echo site_url();?>/ajax/delete_images_callback_func',
						type: 'POST',
						success: function (res) {
							if(res == 'success')
							{
								$('a#'+id+'_link').removeAttr('href').removeAttr('download').text("");
								$('#'+id+'_link').hide();
								$('#'+id).parent().show();
								thiss.hide();
								$('#'+id+'_hidden').val('');
							}
							$('.full_sreeen_overlay').hide();
						},
						data: {img_name : img_name,user_type : user_type,customer_id : customer_id,field_name : field_name},
						cache: false
					});
				}
				else
				{
					$('.full_sreeen_overlay').show();
					$.ajax({
						url: '<?php echo site_url();?>/ajax/delete_images_callback_func',
						type: 'POST',
						success: function (res) {
							if(res == 'success')
							{
								$('a#'+id+'_link').removeAttr('href').removeAttr('download').text("");
								$('#'+id+'_link').hide();
								$('#'+id).parent().show();
								thiss.hide();
								$('#'+id+'_hidden').val('');
							}
							$('.full_sreeen_overlay').hide();
						},
						data: {img_name : img_name,user_type : user_type},
						cache: false
					});
				}
			}
			return false;
		});
		
    }); 
   
    function progress(e){
        if(e.lengthComputable){
           $('#'+id+'_progress').show();
            $('progress').attr({value:e.loaded,max:e.total});
        }
    }
	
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
		
		$customer_name = $row->customer_name;
		$customer_mobile = $row->customer_mobile;
		$customer_address = $row->customer_address;
		$current_status = $row->current_status;
		$customer_photo_proof = $row->customer_photo_proof;
		$customer_id_proof = $row->customer_id_proof;
		$guarantor1 = $row->guarantor1;
		$guarantor2 = $row->guarantor2;
		$customer_acc_no = $row->customer_acc_no;
		
	}
	else
	{
		$customer_name = "";
		$customer_mobile = "";
		$customer_address = "";
		$current_status = "Draft";
		$customer_photo_proof = "";
		$customer_id_proof = "";
		$guarantor1 = "";
		$guarantor2 = "";
		$customer_acc_no = "";
	}
	
	$result = $this->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor1");
	if($result->num_rows() > 0 && $guarantor1 != "")
	{
		foreach($result->result() as $row)
		{
			$guarantor_1_name = $row->guarantor_name;
			$guarantor_1_mobile = $row->guarantor_mobile;
			$guarantor_1_address = $row->guarantor_address;
			$guarantor_1_photo_proof = $row->guarantor_photo_proof;
			$guarantor_1_id_proof = $row->guarantor_id_proof;
			
		}
	}
	else
	{
		$guarantor_1_name = "";
		$guarantor_1_mobile = "";
		$guarantor_1_address = "";
		$guarantor_1_photo_proof = "";
		$guarantor_1_id_proof = "";
	}
	
	$result = $this->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor2");
	if($result->num_rows() > 0 && $guarantor2 != "")
	{
		foreach($result->result() as $row)
		{
			$guarantor_2_name = $row->guarantor_name;
			$guarantor_2_mobile = $row->guarantor_mobile;
			$guarantor_2_address = $row->guarantor_address;
			$guarantor_2_photo_proof = $row->guarantor_photo_proof;
			$guarantor_2_id_proof = $row->guarantor_id_proof;
			
		}
	}
	else
	{
		$guarantor_2_name = "";
		$guarantor_2_mobile = "";
		$guarantor_2_address = "";
		$guarantor_2_photo_proof = "";
		$guarantor_2_id_proof = "";
	}
	
	
	
?>	  
	  
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1> <?php echo mlx_get_lang("Edit Customer"); ?> </h1>
          
        </section>

        <!-- Main content -->
        <section class="content">
			<!-- form start -->
               <!-- <form role="form">-->
             <?php 
			$attributes = array('name' => 'add_form_post','class' => 'form');		 			
			echo form_open_multipart('customer/edit',$attributes); ?>
			   
			<div class="row">
			<div class="col-md-8">   
			   
			<!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang("Customer Details"); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
                  <div class="box-body">
                    
					<div class="form-group">
                      <label for="CustomerName"><?php echo mlx_get_lang("Customer Name"); ?></label>
                      <input type="text" class="form-control" required="required" name="CustomerName" id="CustomerName" placeholder="Enter Name of Customer " value="<?php echo $customer_name; ?>">
                    </div>
					
					<div class="form-group">
                      <label for="CustomerMobile"><?php echo mlx_get_lang("Customer Mobile No."); ?></label>
                      <input type="text" class="form-control" required="required" id="CustomerMobile" name="CustomerMobile" placeholder="Enter Mobile of Customer " value="<?php echo $customer_mobile; ?>">
					  
                    </div>
					
					<div class="form-group">
                      <label for="CustomerAddress"><?php echo mlx_get_lang("Customer Address"); ?></label>
                      <textarea class="form-control" rows="3" id="CustomerAddress" name="CustomerAddress" placeholder="Enter Address of Customer"><?php echo $customer_address; ?></textarea>
                    </div>
					
					<div class="box-header with-border">
					  <h3 class="box-title"<?php echo mlx_get_lang("Attachments"); ?></h3>
	                </div>
					<div class="row">
					
        			<div class="col-md-6">
						<div class="form-group">
						  <label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang("Photo Attached"); ?></label>
							<label class="custom-file-upload" <?php if(isset($customer_photo_proof) && !empty($customer_photo_proof)) { echo 'style="display:none;"';}?>>
								<input type="file" accept="image/*" id="att_photo" name="attachments" data-type="photo" data-user-type="customer"/>
								<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang("Upload Image"); ?>
							</label>
							<progress id="att_photo_progress" value="0" max="100" style="display:none;"></progress>
							<?php if(isset($customer_photo_proof) && !empty($customer_photo_proof)) { ?>
								<a id="att_photo_link" href="<?php echo base_url().'uploads/customer/'.$customer_photo_proof; ?>" download="<?php echo $customer_photo_proof; ?>" style=""><?php echo $customer_photo_proof; ?></a>
								<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#"><i class="fa fa-remove"></i></a>
							<?php }else{ ?>
								<a id="att_photo_link" href="" download="" style="display:none;"></a>
								<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
							<?php } ?>
							<input type="hidden" name="customer_photo_proof" value="<?php echo $customer_photo_proof; ?>" id="att_photo_hidden">
						  <p class="help-block"><?php echo mlx_get_lang("Attach Recent Photo"); ?></p>
						</div>
					</div>
					
					<div class="col-md-6">
						<div class="form-group">
						  <label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang("ID Attached"); ?></label>
						   <label class="custom-file-upload" 
						   <?php if(isset($customer_id_proof) && !empty($customer_id_proof)) { echo 'style="display:none;"';}?>>
								<input type="file" accept="image/*" id="att_id" name="attachments" data-type="id" data-user-type="customer"/>
								<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang("Upload Image"); ?>
							</label>
							<progress id="att_id_progress" value="0" max="100" style="display:none;"></progress>
							<?php if(isset($customer_id_proof) && !empty($customer_id_proof)) { ?>
								<a id="att_id_link" href="<?php echo base_url().'uploads/customer/'.$customer_id_proof; ?>" download="<?php echo $customer_id_proof; ?>" style=""><?php echo $customer_id_proof; ?></a>
								<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#" style=""><i class="fa fa-remove"></i></a>
							<?php }else{ ?>
								<a id="att_id_link" href="" download="" style="display:none;"></a>
								<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
							<?php } ?>
							<input type="hidden" name="customer_id_proof" value="<?php echo $customer_id_proof; ?>" id="att_id_hidden">
						  <p class="help-block"><?php echo mlx_get_lang("Attach Updated ID Proof"); ?></p>
						</div>
					</div>
					
					</div>	
					
                    
                  </div>
                
              </div><!-- /.box -->
			  
			  
		  <div class="box box-default">	  
		  	<div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang("Guarantor I Detail"); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
				
		   <div class="box-body">
                  <div class="form-group">
                    <label><?php echo mlx_get_lang("Guarantor 1"); ?></label>
                    <select class="form-control" style="width: 100%;"  name="guarantor_1" id="guarantor_1" data-rev-elem="guarantor_2">
                      <option value="0"><?php echo mlx_get_lang("Add New Guarantor"); ?></option>
					  <?php 
						if(isset($guarantors_list) && $guarantors_list->num_rows() > 0)
						{
							foreach($guarantors_list->result() as $row)
							{
								echo "<option value='".$myHelpers->EncryptClientId($row->guarantor_ID)."'";
								if($guarantor1 == $row->guarantor_ID)
									echo ' selected="selected" ';
								if($guarantor2 == $row->guarantor_ID)
									echo ' disabled="disabled" ';
								echo ">$row->guarantor_name</option>";
							}
						}
						?>
					  
                    </select>
                  </div><!-- /.form-group -->
				  
				  <div class="form-group">
                      <label for="GuarantorName"><?php echo mlx_get_lang("Guarantor Name"); ?></label>
                      <input type="text" class="form-control" id="guarantor_1_name" placeholder="Enter Name of Guarantor " 
					  value="<?php echo $guarantor_1_name; ?>">
                    </div>
					
					<div class="form-group">
                      <label for="GuarantorMobile"><?php echo mlx_get_lang("Guarantor Mobile No"); ?></label>
                      <input type="text" class="form-control" id="guarantor_1_mobile" name="GuarantorMobile" placeholder="Enter Mobile of Guarantor " 
					  value="<?php echo $guarantor_1_mobile; ?>">
					  
                    </div>
					
					<div class="form-group">
                      <label for="GuarantorAddress"><?php echo mlx_get_lang("Guarantor Address"); ?></label>
                      <textarea class="form-control" rows="3" id="guarantor_1_address" name="GuarantorAddress" placeholder="Enter Address of Guarantor"><?php echo $guarantor_1_address; ?></textarea>
                    </div>
					
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								  <label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang("Photo Attached"); ?></label>
								  <label class="custom-file-upload" 
								   <?php if(isset($guarantor_1_photo_proof) && !empty($guarantor_1_photo_proof)) { echo 'style="display:none;"';}?>>
										<input type="file" accept="image/*" id="guarantor_1_photo" name="attachments" data-type="photo" data-user-type="guarantor"/>
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang("Upload Image"); ?>
									</label>
									<progress id="guarantor_1_photo_progress" value="0" max="100" style="display:none;"></progress>
									<?php if(isset($guarantor_1_photo_proof) && !empty($guarantor_1_photo_proof)) { ?>
										<a id="guarantor_1_photo_link" href="<?php echo base_url().'uploads/guarantor/'.$guarantor_1_photo_proof; ?>" download="<?php echo $guarantor_1_photo_proof; ?>" style=""><?php echo $guarantor_1_photo_proof; ?></a>
										
									<?php }else{ ?>
										<a id="guarantor_1_photo_link" href="" download="" style="display:none;"></a>
										
									<?php } ?>
									<a class="remove_img" id="guarantor_1_photo_remove_img" data-name="guarantor_1_photo" 
										title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_1_photo_proof" value="<?php echo $guarantor_1_photo_proof; ?>" id="guarantor_1_photo_hidden">
								  <p class="help-block"><?php echo mlx_get_lang("Attach Recent Photo"); ?></p>
							</div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
								  <label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang("ID Attached"); ?></label>
							   <label class="custom-file-upload" 
							   <?php if(isset($guarantor_1_id_proof) && !empty($guarantor_1_id_proof)) { echo 'style="display:none;"';}?>>
									<input type="file" accept="image/*" id="guarantor_1_id" name="attachments" data-type="id" data-user-type="guarantor"/>
									<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang("Upload Image"); ?>
								</label>
								<progress id="guarantor_1_id_progress" value="0" max="100" style="display:none;"></progress>
								<?php if(isset($guarantor_1_id_proof) && !empty($guarantor_1_id_proof)) { ?>
										<a id="guarantor_1_id_link" href="<?php echo base_url().'uploads/guarantor/'.$guarantor_1_id_proof; ?>" download="<?php echo $guarantor_1_id_proof; ?>" style=""><?php echo $guarantor_1_id_proof; ?></a>
										
									<?php }else{ ?>
										<a id="guarantor_1_id_link" href="" download="" style="display:none;"></a>
										
									<?php } ?>
								<a class="remove_img" id="guarantor_1_id_remove_img" data-name="guarantor_1_id" 
										title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
								<input type="hidden" name="guarantor_1_id_proof" value="<?php echo $guarantor_1_id_proof; ?>" id="guarantor_1_id_hidden">
								  <p class="help-block"><?php echo mlx_get_lang("Attach Updated ID Proof"); ?></p>
							</div>
						</div>
					</div>
					
					<div class="form-group">
						<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_1_error_msg"><?php echo mlx_get_lang("Please fill all fields."); ?></p>
						<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_1_success_msg"><?php echo mlx_get_lang("Guarantor Added Successfully."); ?></p>
						<button class="btn btn-primary pull-right" type="button" name="guarantor_1_save_btn" id="guarantor_1_save_btn" data-name="guarantor_1" 
						style="<?php if(isset($guarantor1) && $guarantor1 != "0") echo 'display:none;';?>"><?php echo mlx_get_lang("Save"); ?></button>
					</div>
				  
				  
				
			</div><!-- /.box-body -->  
		  </div><!-- /.box-default --> 
		  
		   <div class="box box-default">	  
		  	<div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang("Guarantor II Detail"); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
		   <div class="box-body">
              
				
				
                  <div class="form-group">
                    <label><?php echo mlx_get_lang("Guarantor 2"); ?></label>
                    <select class="form-control " style="width: 100%;" name="guarantor_2" id="guarantor_2" data-rev-elem="guarantor_1">
					  <option value="0"><?php echo mlx_get_lang("Add New  Guarantor"); ?></option>
                       <?php 
						if(isset($guarantors_list) && $guarantors_list->num_rows() > 0)
						{
							foreach($guarantors_list->result() as $row)
							{
								echo "<option value='".$myHelpers->EncryptClientId($row->guarantor_ID)."'";
								if($guarantor2 == $row->guarantor_ID)
									echo ' selected="selected" ';
								if($guarantor1 == $row->guarantor_ID)
									echo ' disabled="disabled" ';
								echo ">$row->guarantor_name</option>";
							}
						}
						?>
                    </select>
                  </div><!-- /.form-group -->
				  
				  <div class="form-group">
                      <label for="GuarantorName"><?php echo mlx_get_lang("Guarantor Name"); ?></label>
                      <input type="text" class="form-control" id="guarantor_2_name" placeholder="Enter Name of Guarantor " 
					  value="<?php echo $guarantor_2_name; ?>">
                    </div>
					
					<div class="form-group">
                      <label for="GuarantorMobile"><?php echo mlx_get_lang("Guarantor Mobile No."); ?></label>
                      <input type="text" class="form-control" id="guarantor_2_mobile" name="GuarantorMobile" placeholder="Enter Mobile of Guarantor " 
					  value="<?php echo $guarantor_2_mobile; ?>">
					  
                    </div>
					
					<div class="form-group">
                      <label for="GuarantorAddress"><?php echo mlx_get_lang("Guarantor Address"); ?></label>
                      <textarea class="form-control" rows="3" id="guarantor_2_address" name="GuarantorAddress" placeholder="Enter Address of Guarantor"><?php echo $guarantor_2_address; ?></textarea>
                    </div>
					
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								  <label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang("Photo Attached"); ?></label>
								 <label class="custom-file-upload" 
								 <?php if(isset($guarantor_2_photo_proof) && !empty($guarantor_2_photo_proof) ) { echo 'style="display:none;"';}?>>
										<input type="file" accept="image/*" id="guarantor_2_photo" name="attachments" data-type="photo" data-user-type="guarantor"/>
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang("Upload Image"); ?>
									</label>
									<progress id="guarantor_2_photo_progress" value="0" max="100" style="display:none;"></progress>
									<?php if(isset($guarantor_2_photo_proof) && !empty($guarantor_2_photo_proof)) { ?>
										<a id="guarantor_2_photo_link" href="<?php echo base_url().'uploads/guarantor/'.$guarantor_2_photo_proof; ?>" download="<?php echo $guarantor_2_photo_proof; ?>" style=""><?php echo $guarantor_2_photo_proof; ?></a>
										
									<?php }else{ ?>
										<a id="guarantor_2_photo_link" href="" download="" style="display:none;"></a>
										
									<?php } ?>
									<a class="remove_img" id="guarantor_2_photo_remove_img" data-name="guarantor_2_photo" 
										title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_2_photo_proof" value="<?php echo $guarantor_2_photo_proof; ?>" id="guarantor_2_photo_hidden">
								  <p class="help-block"><?php echo mlx_get_lang("Attach Recent Photo"); ?></p>
							</div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
								  <label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang("ID Attached"); ?></label>
								  <label class="custom-file-upload" 
								  <?php if(isset($guarantor_2_id_proof) && !empty($guarantor_2_id_proof)) { echo 'style="display:none;"';}?>>
										<input type="file" accept="image/*" id="guarantor_2_id" name="attachments" data-type="id" data-user-type="guarantor"/>
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang("Upload Image"); ?>
									</label>
									<progress id="guarantor_2_id_progress" value="0" max="100" style="display:none;"></progress>
									<?php if(isset($guarantor_2_id_proof) && !empty($guarantor_2_id_proof)) { ?>
										<a id="guarantor_2_id_link" href="<?php echo base_url().'uploads/guarantor/'.$guarantor_2_id_proof; ?>" download="<?php echo $guarantor_2_id_proof; ?>" style=""><?php echo $guarantor_2_id_proof; ?></a>
										
									<?php }else{ ?>
										<a id="guarantor_2_id_link" href="" download="" style="display:none;"></a>
										
									<?php } ?>
									<a class="remove_img" id="guarantor_2_id_remove_img" data-name="guarantor_2_id" 
										title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_2_id_proof" value="<?php echo $guarantor_2_id_proof; ?>" id="guarantor_2_id_hidden">
								  <p class="help-block"><?php echo mlx_get_lang("Attach Updated ID Proof"); ?></p>
							</div>
						</div>
					</div>
				   
					<div class="form-group">
						<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_2_error_msg"><?php echo mlx_get_lang("Please fill all fields."); ?></p>
						<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_2_success_msg"><?php echo mlx_get_lang("Guarantor Added Successfully."); ?></p>
						<button class="btn btn-primary pull-right" type="button" name="guarantor_2_save_btn" id="guarantor_2_save_btn"  data-name="guarantor_2" 
						style="<?php if(isset($guarantor2) && $guarantor2 != "0") echo 'display:none;';?>"><?php echo mlx_get_lang("Save"); ?></button>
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
				 <div class="box-body">
					<span > <?php echo mlx_get_lang("Account No. :"); ?> </span> <?php if(isset($customer_acc_no)) echo $customer_acc_no; ?><br>
				 	<span > <?php echo mlx_get_lang("Current Status :"); ?> </span> <?php echo ucfirst($current_status); ?>
				 </div>
			  	 <div class="box-footer">
					<input type="hidden" name="customer_id" value="<?php if(isset($customer_id) && !empty($customer_id)) echo $customer_id; ?>">
					<button type="submit" name="draft" class="btn btn-draft btn-default" id="save_draft"><?php echo mlx_get_lang("Save Draft"); ?></button>
                    <button name="submit" type="submit" class="btn btn-primary pull-right" id="save_publish"><?php echo mlx_get_lang("Save Publish"); ?></button>
                  </div>
			  </div><!-- /.box -->	  
		  </div><!-- end col-md-4-->
		  
		  
		  </div><!-- end row-->	  
			  
			  </form>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      