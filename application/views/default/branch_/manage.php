<!-- DataTables -->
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
</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Administrar Sucursales</h1>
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
				<a title="AgregarSucursal" href="<?php $segments = array('branch_', 'add_new');
										echo site_url($segments); ?>" class="btn btn-primary btn-medium" role="button"> <i class="fa fa-bank fa-2x"></i> Agregar Sucursal</a>
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>							
							<th>Nombre</th>
							<th>Telefono</th>
							<th>Responsable</th>
							<th>Direccion</th>							
							<th><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

						?>
								<tr>
									<td><?php echo  $row->nombre; ?></td>
									<td><?php echo  $row->telefono; ?></td>
									<?php $datoResp = $this->Common_model->commonQuery("select * from users where  user_id = '".$row->id_responsable."'");
									if($datoResp->num_rows() > 0)
									{
										$rowR = $datoResp->row();                    
									}?>
									<td><?php echo  $rowR->codigo.' '.$rowR->nombres; ?></td>
									<td><?php echo  $row->direccion; ?></td>

									<td class="action_block">
										<?php if ($this->session->userdata('user_type') == 'admin') { ?>
											<a href="<?php $segments = array('branch_', 'edit', $myHelpers->EncryptClientId($row->id_sucursal));
														echo site_url($segments); ?>" title="Edit" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>

											<a href="<?php $segments = array('branch_', 'delete', $myHelpers->EncryptClientId($row->id_sucursal));
														echo site_url($segments); ?>" title="Delete" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
										<?php } ?>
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

<script>
	$(function() {
		//$("#example1").DataTable();
		$('#example2').DataTable({
			//new cod
			"language": {
				"emptyTable": "No hay datos disponibles en la tabla.",
				"info": "Del _START_ al _END_ de _TOTAL_ ",
				"infoEmpty": "Mostrando 0 registros de un total de 0.",
				"infoFiltered": "(filtrados de un total de _MAX_ registros)",
				"infoPostFix": "(actualizados)",
				"lengthMenu": "Mostrar _MENU_ registros",
				"loadingRecords": "Cargando...",
				"processing": "Procesando...",
				"search": "Buscar:",
				"searchPlaceholder": "Dato para buscar",
				"zeroRecords": "No se han encontrado coincidencias.",
				"paginate": {
					"first": "Primera",
					"last": "Última",
					"next": "Siguiente",
					"previous": "Anterior"
				}
			}, //fin new cod
			"paging": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"scrollX": true,
			"columnDefs": [{
					"orderable": false,
					"targets": 1
				},
				{
					"orderable": false,
					"targets": 4
				}
				
			]
		});


		
	});
</script>