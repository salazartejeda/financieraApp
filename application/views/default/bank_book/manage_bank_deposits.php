<?php 
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>	
<script>
function RemoveRougeChar(convertString){
		var n = convertString.toString();
        var newvalue = n.replace(/,/g, ''); 
		var valuewithcomma = Number(newvalue).toLocaleString('en-IN');
        return valuewithcomma; 
		
    }
$(document).ready(function () {
	$('#date_picker').datepicker({
		format: "<?php echo $default_date_format; ?>",
		Default: true,
		pickDate: true,
		autoclose : true
   });
   $('.alert').delay(5000).fadeOut('slow');
   $("#amount").on("change",function(){
		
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
	
	
   
   $('.edit_entry').click(function() {
			$('.full_sreeen_overlay').show();
			var id = $(this).attr('data-id');
			$.ajax({
			  url: "<?php echo site_url(array('ajax','fetch_bank_entry_callback_func')); ?>",
			  type: "POST",
			  data:{id: id},
			  cache: false,
			  success: function(data){
				  
				  //$('#branch').find('option[value="'+data.branch_id+'"]').attr("selected",true);
				  //$('#transaction_mode').find('option[value="'+data.transaction_mode+'"]').attr("selected",true);
				  
				  $('#branch').val('');
				  $('#branch').find('option[value="'+data.branch_id+'"]').attr("selected",true);
				  $('#branch').trigger('change');
				  
				  $('#transaction_mode').val('');
				  $('#transaction_mode').find('option[value="'+data.transaction_mode+'"]').attr("selected",true);
				  $('#transaction_mode').trigger('change');
				  
				  $('#account_no').val(data.account_no);
				  $('#cheque_no').val(data.cheque_no);
				  //$('#date_picker').val(data.pay_date);
				  $("#date_picker").datepicker("setDate", data.pay_date); 
				  $('#amount').val(RemoveRougeChar(data.amount));
				  $('#bank_name').val(data.bank_name);
				  $('#remarks').val(data.remarks);
				  
				  $('#save_publish').attr('name','edit_entry').text('Save Entry');
				  $('.bank_book_id').val(id);
				  $('.full_sreeen_overlay').hide();
				  $("html, body").animate({ scrollTop: 0 }, "slow");
			  }
			});
			return false;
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
          <h1> <?php echo mlx_get_lang('Add New Bank Deposit Entry'); ?> </h1>
          
        </section>

        <!-- Main content -->
        <section class="content">
			<!-- form start -->
               <!-- <form role="form">-->
             <?php 
			$attributes = array('name' => 'add_form_post','class' => 'form');		 			
			echo form_open_multipart('bank_book/manage_bank_deposits',$attributes); ?>
			   <input type="hidden" name="bank_book_id" class="bank_book_id" value="">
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
							  <label for="branch"><?php echo mlx_get_lang('Branch'); ?></label>
							  <select class="form-control select2" id="branch" name="branch"  >
							  <option value="0" ><?php echo mlx_get_lang('Select Branch'); ?></option>
							  <?php  if ( isset($branches) && $branches->num_rows() > 0)  {		
										foreach ($branches->result() as $row)
										{ 
								  ?>	
							  <option value="<?php echo $myHelpers->EncryptClientId($row->user_id);?>" ><?php echo ucfirst($row->user_name);?></option>
							  <?php 	}
							  		}
							  ?>
							  
							  </select>
							  
							</div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
							  <label for="transaction_mode"><?php echo mlx_get_lang('Transaction Mode'); ?></label>
							  <select class="form-control select2" id="transaction_mode" name="transaction_mode"  >
							  <option value="cash" ><?php echo mlx_get_lang('Cash'); ?></option>
							  <option value="cheque" ><?php echo mlx_get_lang('Cheque'); ?></option>
							  </select>
							</div>
						</div>


					</div>	
					
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
							  <label for="account_no"><?php echo mlx_get_lang('A/C No.'); ?></label>
							  <input type="text" class="form-control" required="required" value="<?php if(isset($_POST['account_no'])) echo $_POST['account_no']; ?>" id="account_no" name="account_no" placeholder="Enter A/C No.">
							  </div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
							  <label for="cheque_no"><?php echo mlx_get_lang('Cheque/DD No.'); ?></label>
							  <input type="text" class="form-control" value="<?php if(isset($_POST['cheque_no'])) echo $_POST['cheque_no']; ?>" id="cheque_no" name="cheque_no" placeholder="Enter Cheque/DD No.">
							</div>
						</div>
					</div>	
					
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
							  <label for="date_picker"><?php echo mlx_get_lang('Date'); ?></label>
							  <input type="text" class="form-control" required="required"  id="date_picker" name="pay_date" placeholder="Enter Date"  value="<?php if(isset($_POST['pay_date'])) echo $_POST['pay_date']; else { echo $myHelpers->global_lib->get_default_date('',time()); } ?>">
							</div>
						</div>
						
						<div class="col-md-6">
							<div class="form-group">
							  <label for="amount"><?php echo mlx_get_lang('Amount'); ?></label>
							  <input type="text" class="form-control" required="required" value="<?php if(isset($_POST['amount'])) echo $_POST['amount']; ?>" id="amount" name="amount" placeholder="Enter Amount">
							</div>
						</div>


					</div>	
					
					
					
					<div class="form-group">
                      <label for="bank_name"><?php echo mlx_get_lang('Bank Name'); ?></label>
                      <input type="text" class="form-control" required="required" value="<?php if(isset($_POST['bank_name'])) echo $_POST['bank_name']; ?>" id="bank_name" name="bank_name" placeholder="Enter Bank Name">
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
					<button name="submit" type="submit" class="btn btn-primary pull-right" id="save_publish"><?php echo mlx_get_lang('Add Entry'); ?></button>
                  </div>
			  </div><!-- /.box -->	  
		  </div><!-- end col-md-4-->
		  </div>
		    </form>
			
			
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
                        
                        <th width="75px" class="pad-right-5" ><?php echo mlx_get_lang('A/C.No.'); ?></th>
                        <th width="65px" class="pad-right-5"><?php echo mlx_get_lang('Bank Name'); ?></th>
                        <th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Branch'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Date'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Deposit'); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Mode'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Cheque/DD No.'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Remarks'); ?></th>
						<th width="65px" class="pad-right-5" ><?php echo mlx_get_lang('Entry By'); ?></th>
						<th width="130px" class="pad-right-5" ><?php echo mlx_get_lang('Action'); ?></th>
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
                        
						<!--<td><?php //echo  $i; ?></td>-->
                        <td> <?php echo  $row->account_no; ?></td>
                        <td><?php echo  $row->bank_name; ?></td>
						<td><?php echo  ucfirst($row->branch_name); ?></td>
						<td><?php echo  $myHelpers->global_lib->get_default_date('',$row->pay_date); ?></td>
						<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->amount); ?></td>
						<td><?php echo  $row->transaction_mode; ?></td>
						<td><?php echo  $row->cheque_no; ?></td>
						<td><?php echo  $row->remarks; ?></td>
						<td><?php echo  ucfirst($row->entry_by); ?></td>
						
						
						<td class="action_block">
							<a href="<?php $segments = array('bank_book','invoice',$myHelpers->EncryptClientId($row->bb_id)); 
							echo site_url($segments);?>" data-toggle="tooltip" class="btn btn-sm btn-primary" title="Invoice"><i class="fa fa-print"></i></a>
							
							<a href="#" title="Edit" class="edit_entry btn btn-sm btn-warning" data-id="<?php echo $myHelpers->EncryptClientId($row->bb_id); ?>"
							data-toggle="tooltip"><i class="fa fa-edit"></i></a>
							
							<a href="<?php $segments = array('bank_book','delete','manage_bank_deposits',$myHelpers->EncryptClientId($row->bb_id)); 
							echo site_url($segments);?>" title="Delete" class="delete-record btn btn-sm btn-danger" data-toggle="tooltip"><i class="fa fa-remove"></i></a>
						</td>
                      </tr>
<?php 	}
	}	?>                      
                      
                     
                     
					 
                    </tbody>
                    
                  </table>
                </div>
          </div><!-- /.box -->
			
			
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
      });
    </script>     