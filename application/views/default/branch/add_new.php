
<script>
 $(function() {
    $('.alert').parent().delay(5000).fadeOut('slow');
	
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
      

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1> <?php echo mlx_get_lang('Add New Branch'); ?> </h1>
          
        </section>

        <!-- Main content -->
        <section class="content">
			<!-- form start -->
               <!-- <form role="form">-->
             <?php 
			$attributes = array('name' => 'add_form_post','class' => 'form');		 			
			echo form_open_multipart('branch/add_new',$attributes); ?>
			   
			<div class="row">
			<div class="col-md-8">   
			   
			<!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang('Branch Details'); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
				
					<?php echo validation_errors(); ?>
				
                  <div class="box-body">
                    
					<div class="form-group">
                      <label for="UserEmail"><?php echo mlx_get_lang('Email'); ?></label>
                      <input type="email" class="form-control" required="required" value="<?php if(isset($_POST['UserEmail'])) echo $_POST['UserEmail']; ?>" id="UserEmail" name="UserEmail" placeholder="Enter Email of User ">
					</div>
					
					<div class="form-group">
                      <label for="UserName"><?php echo mlx_get_lang('Username'); ?></label>
                      <input type="text" class="form-control" required="required" value="<?php if(isset($_POST['UserName'])) echo $_POST['UserName']; ?>" name="UserName" id="UserName" placeholder="Enter Name of User ">
					  <span style="margin-top:5px; color:red;"><?php echo mlx_get_lang('This field contain only Aplhabet(a-z/A-Z), Digits(0-9) and Underscrore(_).'); ?></span>
                    </div>
					
					
					
					<div class="form-group">
                      <label for="UserPassword"><?php echo mlx_get_lang('Password'); ?></label>
                      <input type="password" class="form-control" required="required" id="UserPassword" name="UserPassword" placeholder="Enter Password ">
					</div>
					
					<div class="form-group">
                      <label for="UserRepeatPassword"><?php echo mlx_get_lang('Repeat Password'); ?></label>
                      <input type="password" class="form-control" required="required" id="UserRepeatPassword" name="UserRepeatPassword" placeholder="Enter Repeat Password ">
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
					<button name="submit" type="submit" class="btn btn-primary pull-right" id="save_publish"><?php echo mlx_get_lang('Add Branch'); ?></button>
                  </div>
			  </div><!-- /.box -->	  
		  </div><!-- end col-md-4-->
		  </div>
		  
		 
		    </form>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      