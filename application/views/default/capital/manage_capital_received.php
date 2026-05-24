
<?php 
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
$default_date_format = $myHelpers->global_lib->get_default_date_format();
?>
<script>
function RemoveRougeChar(convertString){
		var n = convertString.toString();
        var newvalue = n.replace(/,/g, ''); 
		var valuewithcomma = Number(newvalue).toLocaleString('en-IN');
        return valuewithcomma; 
		
    }
 $(function() {
    $('.alert').delay(5000).fadeOut('slow');
	
	$('#recDate').datepicker({
		autoclose : true,
		format : '<?php echo $default_date_format; ?>',
	});
	
	$("#capAmount").on("change",function(){
		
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
table thead th, table tbody td {
    white-space: nowrap;
}
</style>
      <?php $this->load->view("default/header-top");?>
      
	  <?php $this->load->view("default/sidebar-left");?>
      

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1> <?php echo mlx_get_lang('Manage Capital Received'); ?> </h1>
          
        </section>

        <!-- Main content -->
        <section class="content">
			<!-- form start -->
               <!-- <form role="form">-->
             <?php 
			$attributes = array('name' => 'add_form_post','class' => 'form');		 			
			echo form_open_multipart('capital/manage_capital_received',$attributes); ?>
			   
			<div class="row">
			<div class="col-md-12">   
			   
			<!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang('Add Capital Received'); ?></h3>
				  <div class="box-tools pull-right">
					
				  </div>
                </div><!-- /.box-header -->
				
				  <?php echo validation_errors(); ?>
				<?php if(isset($_SESSION['add_msg']) && !empty($_SESSION['add_msg']))
					{
						echo '<div class="box-body">';
						echo $_SESSION['add_msg'];
						unset($_SESSION['add_msg']);
						echo '</div>';
					}
					?> 
                  <div class="box-body">
					
					
				  
					<div class="row">
						
						
						<div class="col-md-6">
						<div class="form-group">
						  <label for="recDate"><?php echo mlx_get_lang('Received Date'); ?></label>
						  <div class="input-group">
							  <div class="input-group-addon">
								<i class="fa fa-calendar"></i>
							  </div>
						  <input type="text" class="form-control input-sm" required="required" id="recDate" name="cap_meta[received_date]"  value="<?php echo $myHelpers->global_lib->get_default_date('',time()); ?>" >					  
						
						  </div>
						</div>
						</div>
						<div class="col-md-6">
						<div class="form-group">
						  <label for="branchName"><?php echo mlx_get_lang('Branch Name'); ?></label>
						  <select class="form-control input-sm select2" required="required" id="branchName" name="cap_meta[branch]">					  
								<?php if($this->session->userdata('user_type') == 'admin') { ?>
								<option value="0"><?php echo mlx_get_lang('Select Branch'); ?></option>
								<?php } ?>
								<?php 
								if(isset($branch_list) && $branch_list->num_rows() > 0)
								{
									foreach ($branch_list->result() as $row)
									{
										echo '<option value="'.$myHelpers->EncryptClientId($row->user_id).'">'.ucfirst($row->user_name).'</option>';
									}
								}
								?>
						  </select>
						</div>
						</div>
						<div class="col-md-6">
						<div class="form-group">
						  <label for="capAmount"><?php echo mlx_get_lang('Capital Amount'); ?></label>
						  <input type="text" class="form-control input-sm" required="required" id="capAmount" name="capital_amount">					  
						</div>
						</div>
						<div class="col-md-6">
						<div class="form-group">
						  <label for="personName"><?php echo mlx_get_lang('Person Name'); ?></label>
						  <input type="text" class="form-control input-sm" required="required" id="personName" name="cap_meta[person_name]">					  
						</div>
						</div>
						<div class="col-md-6">
						<div class="form-group">
						  <label for="remarks"><?php echo mlx_get_lang('Remarks'); ?></label>
						  <textarea class="form-control input-sm" required="required" id="remarks" name="cap_meta[remarks]"></textarea>					  
						</div>
						</div>
						<div class="col-md-12">
						<input type="hidden" name="capital_account_id" class="capital_account_id" value="">
						<button name="add_capital" type="submit" class="btn btn-primary pull-right" id="save_publish"><?php echo mlx_get_lang('Save'); ?></button>
						</div>
					</div>
				</div>	
					
                    
                  </div>
                
              </div>
			 
		  </div>
		  
			<div class="row">
				<div class="col-md-12">  
					<div class="box box-primary">
						<div class="box-header with-border">
						  <h3 class="box-title"><?php echo mlx_get_lang('Manage Capital Received'); ?></h3>
						  
						</div><!-- /.box-header -->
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
									
									<th width="25px" class="pad-right-5" ><?php echo mlx_get_lang('S.No.'); ?></th>
									<th width="65px" class="pad-right-5"><?php echo mlx_get_lang('Capital Date'); ?></th>
									<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Branch Name'); ?></th>
									<th width="88px" class="pad-right-5" ><?php echo mlx_get_lang('Capital'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
									<th width="88px" class="pad-right-5" ><?php echo mlx_get_lang('Person Name'); ?></th>
									<th width="88px" class="pad-right-5" ><?php echo mlx_get_lang('Entry Date'); ?></th>
									<th width="88px" class="pad-right-5" ><?php echo mlx_get_lang('Remarks'); ?></th>
									<th width="100px" class="pad-right-5" ><?php echo mlx_get_lang('Action'); ?></th>
								  </tr>
								</thead>
								<tbody>
			<?php  if (isset($cap_acc_list) && $cap_acc_list->num_rows() > 0)
				   {		
					$i = 0;
					foreach ($cap_acc_list->result() as $row)
					{ 
						$i++;
			?>						
								  <tr>
									
									<td><?php echo  $i; ?></td>
									<td> <?php echo  $myHelpers->global_lib->get_default_date('',$row->capital_date); ?></td>
									<td><?php echo  $row->branch_name; ?></td>
									<td> <?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->payment_in); ?></td>
									<td> <?php echo  $row->person_name; ?></td>
									<td> <?php echo  $myHelpers->global_lib->get_default_date('',$row->payment_date); ?></td>
									<td> <?php echo  $row->remarks; ?></td>
									<td class="action_block">
										<a href="#" title="Edit" class="edit_trans btn btn-sm btn-warning" data-toggle="tooltip"  
										data-id="<?php echo $myHelpers->EncryptClientId($row->cap_acc_id); ?>"><i class="fa fa-edit"></i></a>
										<?php if($this->session->userdata('user_type') == 'admin') { ?>
										<a href="<?php $segments = array('capital','delete','manage_capital_received',$myHelpers->EncryptClientId($row->cap_acc_id)); 
										echo site_url($segments);?>" title="Delete" class="delete-record btn btn-sm btn-danger" data-toggle="tooltip"><i class="fa fa-remove"></i></a>
										<?php } ?>
									</td>
								  </tr>
			<?php 	}
				}	?>                      
								  
								 
								 
								 
								</tbody>
								
							  </table>
							</div>
					  </div>
				</div>
			</div>
			
		    </form>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
        <!-- DataTables -->
<?php 
	echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
	echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>	  
    
  
	   <script>
      $(function () {
        //$("#example1").DataTable();
        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": true,
          "ordering": false,
          "info": true,
		  "scrollX": true,
          "autoWidth": false
        });
		
		
		$('.content-box .select-all').click(function () {
			//alert($(this).is(':checked'));
			if ($(this).is(':checked'))
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', true);
			else
			{
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', false); 
				$(this).parent().parent().parent().parent().find(':checkbox').removeAttr('checked'); 
			}	
		});
		
		$('.edit_trans').click(function() {
			$('.full_sreeen_overlay').show();
			var id = $(this).attr('data-id');
			$.ajax({
			  url: "<?php echo site_url(array('ajax','fetch_capital_transection_callback_func')); ?>",
			  type: "POST",
			  data:{id: id},
			  cache: false,
			  success: function(data){
				  
				   
				  $("#recDate").datepicker("setDate", data.received_date); 
				  
				  $('#branchName').val('');
				  $('#branchName').find('option[value="'+data.branch_id+'"]').attr("selected",true);
				  $('#branchName').trigger('change');
				  
				  $('#capAmount').val(RemoveRougeChar(data.capital_in));//.attr('readonly',true);
				  $('#personName').val(data.person_name);
				  
				  $('#remarks').val(data.remarks);
				  $('#save_publish').attr('name','edit_capital');
				  $('.capital_account_id').val(id);
				  $('.full_sreeen_overlay').hide();
				  $('.edit_cap_rec').find('h3').html('Edit Capital Received');
				  $("html, body").animate({ scrollTop: 0 }, "slow");
			  }
			});
			return false;
		});
		
      });
    </script>