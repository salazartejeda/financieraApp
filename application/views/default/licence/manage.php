<!-- DataTables -->
<?php 
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
 <script>
 $(function() {
    $('.alert').delay(5000).fadeOut('slow');
	
	$('.add_loan_model').click(function() {
		var customer_id = $(this).attr('data-customer-id');
		$.ajax({
			url: '<?php echo site_url();?>ajax/open_add_loan_model_callback_func',
			type: 'POST',
			success: function (res) {
				$('.content-wrapper').append(res);
				$('.modal').show();
			},
			data: {'customer_id' : customer_id},
			cache: false
			
		});
		return false;
	});
});



</script>   

      <?php $this->load->view("default/header-top");?>
      
	  <?php $this->load->view("default/sidebar-left");?>
      

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            <?php echo mlx_get_lang("Manage Customers"); ?>
            <small><?php echo mlx_get_lang("Preview"); ?></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> <?php echo mlx_get_lang("Home"); ?></a></li>
            <li><a href="#"><?php echo mlx_get_lang("Forms"); ?></a></li>
            <li class="active"><?php echo mlx_get_lang("Advanced Elements"); ?></li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">

          <!-- SELECT2 EXAMPLE -->
          <div class="box box-default">
            <div class="box-header with-border">
              <h3 class="box-title"></h3>
              
            </div><!-- /.box-header -->
            <div class="box-body">
               <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg']))
					{
						echo $_SESSION['msg'];
						unset($_SESSION['msg']);
					}
			?> 
            </div><!-- /.box-body -->
            <div class="box-body content-box">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <!--
						<th width="10px" class="bSortable"><input type="checkbox" class="checkbox select-all" /></th>
                        -->
						
                        <th width="80px"><?php echo mlx_get_lang("Account No."); ?></th>
                        <th><?php echo mlx_get_lang("Name"); ?></th>
                        <th width="100px"><?php echo mlx_get_lang("Mobile No."); ?></th>
						<th><?php echo mlx_get_lang("Loans"); ?></th>
						<th><?php echo mlx_get_lang("Action"); ?></th>
                      </tr>
                    </thead>
                    <tbody>
<?php  if ($query->num_rows() > 0)
	   {					
		foreach ($query->result() as $row)
		{ 
?>						
                      <tr>
                        <!--
						<td><input type="checkbox" class="checkbox" name="rowid[]" value="<?php echo  $row->customer_ID; ?>" /></td>						<td><?php echo  $row->customer_ID; ?></td>
						-->
						
						<td><?php echo  $row->customer_acc_no; ?></td>
                        <td> <?php echo  $row->customer_name; ?></td>
                        <td><?php echo  $row->customer_mobile; ?></td>
						
						<td><?php if($row->total_loans > 0)
								{
									$segments = array('customer','view',$myHelpers->EncryptClientId($row->customer_ID)); 
									echo '<a href="'.site_url($segments).'" target="_blank">View Loan</a>';
								}
								 else
									 echo '<a href="#" class="add_loan_model" data-customer-id="'.$myHelpers->EncryptClientId($row->customer_ID).'">Add Loan</a>';
						?></td>
						<td class="action_block">
							<a href="<?php $segments = array('customer','edit',$myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Edit"><i class="fa fa-edit"></i></a>
							<a href="<?php $segments = array('customer','print_report',$myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Print Report" target="_blank"><i class="fa fa-print"></i></a>
							<a href="<?php $segments = array('customer','delete',$myHelpers->EncryptClientId($row->customer_ID)); 
							echo site_url($segments);?>" title="Delete" ><i class="fa fa-remove"></i></a>
						</td>
                      </tr>
<?php 	}
	}	?>                      
                      
                     
                     
					 
                    </tbody>
                    
                  </table>
                </div>
          </div><!-- /.box -->

          <!-- /.row -->

        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->

	  <!-- DataTables -->
<?php 
	echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
	echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>	  
    <!-- SlimScroll -->
<?php 
	echo script_tag("themes/$theme/plugins/slimScroll/jquery.slimscroll.min.js");
?>
	<!-- FastClick -->
<?php 
	echo script_tag("themes/$theme/plugins/fastclick/fastclick.min.js");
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