<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
  $(function() {
    $('.alert').delay(5000).fadeOut('slow');

  });
</script>
<style type="text/css">
  .fa-2x {
    font-size: 1.2em;
  }

  .w62 {
    width: 62px;
  }

  .pad-right-5 {
    padding-right: 5px !important;
  }

  table thead th,
  table tbody td {
    white-space: nowrap;
  }
</style>
<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1> <?php echo mlx_get_lang('Manage Branches'); ?> </h1>
    <!--<ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">Advanced Elements</li>
          </ol>-->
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

              <th width="20px" class="pad-right-5"><?php echo mlx_get_lang('S.No.'); ?></th>
              <th width="200px" class="pad-right-5"><?php echo mlx_get_lang('User Name'); ?></th>
              <th class="pad-right-5"><?php echo mlx_get_lang('Email'); ?></th>
              <th width="100px" class="pad-right-5"><?php echo mlx_get_lang('Action'); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php if ($query->num_rows() > 0) {
              $i = 0;
              foreach ($query->result() as $row) {
                $i++;
            ?>
                <tr>

                  <td><?php echo  $i; ?></td>
                  <td> <?php echo  ucfirst($row->user_name); ?></td>
                  <td><?php echo  $row->user_email; ?></td>

                  <td class="action_block">
                    <a href="<?php $segments = array('branch', 'delete', $myHelpers->EncryptClientId($row->user_id));
                              echo site_url($segments); ?>" title="Delete" class="delete-record btn btn-sm btn-danger" data-toggle="tooltip"><i class="fa fa-remove"></i></a>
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