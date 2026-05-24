<!-- DataTables -->
<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
  $(function() {
    $('.alert').delay(5000).fadeOut('slow');

  });
</script>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <?php echo mlx_get_lang('Manage Guarantors'); ?>
    </h1>

  </section>

  <!-- Main content -->
  <section class="content">

    <!-- SELECT2 EXAMPLE -->
    <div class="box box-primary">


      <?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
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
              <!--
						<th width="10px" class="bSortable"><input type="checkbox" class="checkbox select-all" /></th>
                        -->
              <th width="20px">No. Ref</th>

              <th><?php echo mlx_get_lang('Name'); ?></th>
              <th width="100px"><?php echo mlx_get_lang('Mobile No.'); ?></th>
              <th width="100px">T. Conocerlo</th>
              <th><?php echo mlx_get_lang('Address'); ?></th>
              <th width="100px"><?php echo mlx_get_lang('Action'); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php if ($query->num_rows() > 0) {
              $i = 0;
              foreach ($query->result() as $row) {
                $i++;
            ?>
                <tr>
                  <!--
                        <td><input type="checkbox" class="checkbox" name="rowid[]" value="<?php echo  $row->guarantor_ID; ?>" /></td>						<td><?php //echo  $row->guarantor_ID; 
                                                                                                                                                      ?></td>
						-->
                  <td><?php echo  $i; ?></td>
                  <td> <?php echo  ucfirst($row->guarantor_name); ?></td>
                  <td><?php echo  $row->guarantor_mobile; ?></td>
                  <td><?php echo  $row->guarantor_tconocerlo; ?></td>
                  <td><?php echo  $row->guarantor_address; ?></td>
                  <td class="action_block">
                    <a href="<?php $segments = array('guarantor', 'edit', $myHelpers->EncryptClientId($row->guarantor_ID));
                              echo site_url($segments); ?>" title="Edit"><i class="fa fa-edit"></i></a>
                    <?php if ($this->session->userdata('user_type') == 'admin') { ?>
                      <a href="<?php $segments = array('guarantor', 'delete', $myHelpers->EncryptClientId($row->guarantor_ID));
                                echo site_url($segments); ?>" title="Delete" class="delete-record"><i class="fa fa-remove"></i></a>
                    <?php } ?>
                  </td>
                </tr>
            <?php   }
            }  ?>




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

<script>
  $(function() {
    //$("#example1").DataTable();
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": false,
      "info": true,
      "autoWidth": false,
      "scrollX": true,
    });


    $('.content-box .select-all').click(function() {
      //alert($(this).is(':checked'));
      if ($(this).is(':checked'))
        $(this).parent().parent().parent().parent().find(':checkbox').attr('checked', true);
      else {
        $(this).parent().parent().parent().parent().find(':checkbox').attr('checked', false);
        $(this).parent().parent().parent().parent().find(':checkbox').removeAttr('checked');
      }
    });
  });
</script>