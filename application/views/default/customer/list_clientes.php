<!-- DataTables -->
<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {

		$('.alert').delay(5000).fadeOut('slow');
		$("input[name=estado_cte]").change(function () {			 
			//alert("Bien!!!, seleccionada es: " + $(this).val());
			window.location.href = '<?php echo site_url(); ?>/customer/list_clientes/'+$(this).val();
						
		});

		$('.add_loan_model').click(function() {
			$('.full_sreeen_overlay').show();
			var customer_id = $(this).attr('data-customer-id');
			$.ajax({
				url: '<?php echo site_url(); ?>ajax/open_add_loan_model_callback_func',
				type: 'POST',
				success: function(res) {
					//$('.content-wrapper').append(res);
					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'customer_id': customer_id
				},
				cache: false

			});
			return false;
		});

		$('.pay_now_model').click(function() {
			$('.full_sreeen_overlay').show();
			var loan_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id'); ?>";
			if (user_id && user_id == 0) {
				window.location.href = '<?php echo site_url(); ?>logins';
			}
			var emi_type = $(this).attr('data-emi_type');
			var url = '';
			if (emi_type == 'flat_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_flat_emi_callback_func';
			else if (emi_type == 'reducing_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_reducing_emi_callback_func';

			$.ajax({
				url: url,
				type: 'POST',
				success: function(res) {
					//$('.content-wrapper').append(res);

					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'loan_id': loan_id
				},
				cache: false

			});
			return false;
		});

		$('.move_sucu').click(function(){
			var num_identidad = $(this).attr('data-id');
			
			//alert("id:"+cst_id);
			$('.full_sreeen_overlay').show();
			var url = '<?php echo site_url(); ?>ajax/open_model_move_sucu';
			$.ajax({
				url: url,
				type: 'POST',
				success: function(res) {
					//$('.content-wrapper').append(res);

					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'num_id': num_identidad
				},
				cache: false

			});
			return false;

		});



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

  .clase {
		white-space: nowrap;
		overflow-x: auto;
	}
</style>
<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1> <?php echo mlx_get_lang('Base de Clientes'); ?> </h1>
	</section>

	<!-- Main content -->
	<section class="content">
		<!-- SELECT2 EXAMPLE -->
		<div class="box box-primary">
			<div class="box-body content-box">
				<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>
				<div class="col-md-12" hidden>
					<input  type="radio" name="estado_cte" <?php if($tipo_lis == 'A') echo 'checked="checked"'; ?> value="A" id="estado_cte"><label for="estado_cte"> &nbsp;&nbsp;Cte. Activos </label>
					<input  type="radio" name="estado_cte" <?php if($tipo_lis == 'E') echo 'checked="checked"'; ?> value="E" id="estado_cte"><label for="estado_cte"> &nbsp;&nbsp;Cte. Eliminados</label>
				</div>
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>No. Cliente</th>
							<th>No. Prestamo</th>
							<th>Ciclo</th>
							<th>Identificación</th>
							<th class="clase">Nombre Completo</th>
							<th class="clase">Dirección del Negocio</th>
							<th>Telefono</th>
							<th>Negocio</th>
							<th>Promotor</th>
							<th>Gestor</th>
							<th style="display: none;">Estado</th>
							<th class="pad-right-5"><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {
						?>
								<tr>

									<td><?php echo  $row->customer_ID; ?></td>
									<td><?php echo  $row->customer_acc_no; ?></td>
									<td><?php echo  $row->ciclo; ?></td>
									<td> <?php echo  ucfirst($row->num_identificacion); ?></td>
									<td> <?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo  $row->direccion_neg; ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<td><?php echo  $row->act_economica; ?></td>
									<?php $pu = !empty($row->promotor_codigo) ? $row->promotor_codigo : '-'; ?>
									<td><?php echo $pu; ?></td>
									<?php $idc = !empty($row->gestor_codigo) ? $row->gestor_codigo : '-'; ?>
									<td><?php echo $idc; ?></td>
									<td style="display: none;"><?php echo mlx_get_lang($row->current_status); ?></td>
									<td class="action_block clase">
										<a href="<?php $segments = array('customer', 'view', $myHelpers->EncryptClientId($row->customer_ID));
													echo site_url($segments); ?>" title="Perfil del cliente" data-toggle="tooltip" class="btn btn-sm btn-default"><i class="fa fa-user fa-2x"></i></a>
										<a href="<?php $segments = array('customer', 'edit', $myHelpers->EncryptClientId($row->customer_ID));
													echo site_url($segments); ?>" title="Editar o Ver Datos del Cliente" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-eye fa-2x"></i></a>
									    <a href="<?php $segments = array('ploan', 'historial', $myHelpers->EncryptClientId($row->customer_ID));
													echo site_url($segments); ?>" title="Historial de credito" data-toggle="tooltip" class="btn btn-sm btn-success"><i class="fa fa-history fa-2x"></i></a>
										<a class="move_sucu btn btn-sm btn-primary" data-toggle="tooltip" data-id="<?php echo $row->num_identificacion; ?>" href="#" title="<?php echo "Mover Cliente"; ?>"><i class="fa fa-share-square-o fa-2x"></i></a>
										<a href="<?php $segments = array('customer', 'delete_cte_mov', $row->num_identificacion);
															echo site_url($segments); ?>" title="<?php echo mlx_get_lang("Delete"); ?>" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>


										<?php if ($this->session->userdata('user_type') == 'admin') { ?>
											<a style="display:none" href="<?php $segments = array('customer', 'delete_cliente', $myHelpers->EncryptClientId($row->customer_ID));
														echo site_url($segments); ?>" title="Eliminar Cliente" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
										<?php } ?>

										<?php if ($row->total_loans > 0) {
											if (isset($l_type) && !empty($l_type)) {
												$segments = array($l_type, 'invoice', $myHelpers->EncryptClientId($row->loan_id));
												echo '<a href="#" style="display:none" class="add_loan_model btn btn-sm btn-default" title="Agregar Prestamo" data-toggle="tooltip" data-customer-id="' . $myHelpers->EncryptClientId($row->customer_ID) . '"><i class="fa fa-plus fa-2x"></i></a>';
											} else {
												echo '<a href="#" style="display:none" class="add_loan_model btn btn-sm btn-default" title="Agregar Prestamo" data-toggle="tooltip" data-customer-id="' . $myHelpers->EncryptClientId($row->customer_ID) . '"><i class="fa fa-plus fa-2x"></i></a>';
											}
										} else
												echo '<a href="#" style="display:none" class="add_loan_model btn btn-sm btn-default" title="Agregar Prestamo" data-toggle="tooltip" data-customer-id="' . $myHelpers->EncryptClientId($row->customer_ID) . '"><i class="fa fa-plus fa-2x"></i></a>';
										?>
									</td>
								</tr>
						<?php
							}
						} ?>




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
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"scrollX": true,
			"columnDefs": [{
					"orderable": false,
					"targets": 2
				},
				{
					"orderable": false,
					"targets": 3
				}, {
					"orderable": false,
					"targets": 4
				}, {
					"orderable": false,
					"targets": 5
				},
				{
					"orderable": false,
					"targets": 6
				}, 
				{
					"orderable": false,
					"targets": 7
				}
				, 
				{
					"orderable": false,
					"targets": 8
				}
			]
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
