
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
          <h1> <?php echo mlx_get_lang('Add New Bank Deposit Entry'); ?> </h1>
          
        </section>

        <!-- Main content -->
        <section class="content">
			<!-- form start -->
               <!-- <form role="form">-->
             <?php 
			$attributes = array('name' => 'add_form_post','class' => 'form');		 			
			echo form_open_multipart('bank_book/add_deposit',$attributes); ?>
			   
			<div class="row">
			<div class="col-md-8">   
			   
			<!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang('Bank Details Information'); ?></h3>
				  <div class="box-tools pull-right">
					<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
				  </div>
                </div><!-- /.box-header -->
				
					<?php echo validation_errors(); ?>
				
                  <div class="box-body">
                    <div class="row">
						<div class="col-md-6">
							<div class="form-group">
							  <label for="UserEmail"><?php echo mlx_get_lang('Branch'); ?></label>
							  <select class="form-control" id="branch" name="branch"  >
							  <option value="1" >branch 1</option>
							  <option value="1" >branch 1</option>
							  <option value="1" >branch 1</option>
							  </select>
							  
							</div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
							  <label for="UserEmail"><?php echo mlx_get_lang('Transaction Mode'); ?></label>
							  <select class="form-control" id="transaction_mode" name="transaction_mode"  >
							  <option value="1" >transaction_mode 1</option>
							  <option value="1" >transaction_mode 1</option>
							  <option value="1" >transaction_mode 1</option>
							  </select>
							</div>
						</div>


					</div>	
					
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
							  <label for="UserEmail"><?php echo mlx_get_lang('A/C No.'); ?></label>
							  <select class="form-control" id="account_no" name="account_no"  >
							  <option value="1" >account_no 1</option>
							  <option value="1" >account_no 1</option>
							  <option value="1" >account_no 1</option>
							  </select>
							</div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
							  <label for="UserEmail"><?php echo mlx_get_lang('Cheque/DD No.'); ?></label>
							  <input type="email" class="form-control" required="required" value="<?php if(isset($_POST['UserEmail'])) echo $_POST['UserEmail']; ?>" id="UserEmail" name="UserEmail" placeholder="Enter Email of User ">
							</div>
						</div>
					</div>	
					
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
							  <label for="UserEmail"><?php echo mlx_get_lang('Date'); ?></label>
							  <input type="email" class="form-control" required="required" value="<?php if(isset($_POST['UserEmail'])) echo $_POST['UserEmail']; ?>" id="UserEmail" name="UserEmail" placeholder="Enter Email of User ">
							</div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
							  <label for="UserEmail"><?php echo mlx_get_lang('Amount'); ?></label>
							  <input type="email" class="form-control" required="required" value="<?php if(isset($_POST['UserEmail'])) echo $_POST['UserEmail']; ?>" id="UserEmail" name="UserEmail" placeholder="Enter Email of User ">
							</div>
						</div>


					</div>	
					
					
					
					<div class="form-group">
                      <label for="UserEmail"><?php echo mlx_get_lang('Bank Name'); ?></label>
                      <input type="email" class="form-control" required="required" value="<?php if(isset($_POST['UserEmail'])) echo $_POST['UserEmail']; ?>" id="UserEmail" name="UserEmail" placeholder="Enter Email of User ">
					</div>
					
					<div class="form-group">
                      <label for="remarks"><?php echo mlx_get_lang('Remarks'); ?></label>
                      <textarea id="remarks" class="form-control"  name="remarks" placeholder="Enter Remarks"><?php if(isset($_POST['UserEmail'])) echo $_POST['UserEmail']; ?></textarea>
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
		
		
		
		 <!-- SELECT2 EXAMPLE -->
          <div class="box box-primary">
            
			
           <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg']))
				{
					echo '<div class="box-body">';
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
					echo '</div>';
				}
			?> 
            <div class="box-body content-box">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        
                        <th width="75px" class="pad-right-5" ><?php echo mlx_get_lang('S.No.'); ?></th>
                        <th width="65px" class="pad-right-5"><?php echo mlx_get_lang('User Name'); ?></th>
                        <th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Email'); ?></th>
						<th width="88px" class="pad-right-5" ><?php echo mlx_get_lang('Action'); ?></th>
                      </tr>
                    </thead>
                    <tbody>
<?php  if ( isset($query) && $query->num_rows() > 0)
	   {		
		$i = 0;
		foreach ($query->result() as $row)
		{ 
			$i++;
?>						
                      <tr>
                        
						<td><?php echo  $i; ?></td>
                        <td> <?php echo  $row->user_name; ?></td>
                        <td><?php echo  $row->user_email; ?></td>
						
						<td class="action_block">
							<a href="<?php $segments = array('branch','delete',$myHelpers->EncryptClientId($row->user_id)); 
							echo site_url($segments);?>" title="Delete" ><i class="fa fa-remove fa-2x"></i></a>
						</td>
                      </tr>
<?php 	}
	}	?>                      
                      
                     
                     
					 
                    </tbody>
                    
                  </table>
                </div>
          </div><!-- /.box -->
		
		
		
		
      </div><!-- /.content-wrapper -->
      