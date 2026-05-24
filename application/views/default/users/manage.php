	<!-- DataTables -->
<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {

		$('.alert').delay(5000).fadeOut('slow');

		

		$('.ver_datosUSer_model').click(function() {
			//alert("Hola Mundo"); 
			//window.alert("Texto a mostrar");
			$('.full_sreeen_overlay').show();
			var u_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id'); ?>";
			if (user_id && user_id == 0) {
				window.location.href = '<?php echo site_url(); ?>logins';
			}			
			var url = '<?php echo site_url(); ?>ajax/open_model_DatosUser';

			$.ajax({
				url: url,
				type: 'POST',
				success: function(res) {

					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'u_id': u_id,
					'user_id': user_id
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
</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Administrar Usuario</h1>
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
				<a title="CrearUser" href="<?php $segments = array('users', 'add_new');
										echo site_url($segments); ?>" class="btn btn-primary btn-medium" role="button"> <i class="fa fa-user fa-2x"></i> Crear Nuevo Usuario </a>
										
				<a style="display:none" href="<?php echo site_url('Users/desactivarUsuarios'); ?>" class="btn btn-danger">Desactivar Usuarios</a>
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>ID</th>
							<th>Codigo</th>
							<th>Usuario</th>
							<th>Nombres</th>							
							<!--<th>Correo</th>-->
							<th>Tipo de Usuario</th>
							<!--<th>Celuar</th>-->
							<th>Sucursal</th>
							<th>Estado</th>
							<th><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

						?>
								<tr>
									<td><?php echo  $row->user_id; ?></td>
									<td><?php echo  $row->codigo; ?></td>
									<td><?php echo  $row->user_name; ?></td>									
									<td><?php echo  $row->nombres.' '.$row->apellidos; ?></td>									
									<!--<td><?php echo  $row->user_email; ?></td>-->
									<td><?php echo  $row->user_type; ?></td>
									<!--<td>
										<?php echo  $row->celular; ?>
									</td>-->
									<?php $datoSu = $this->Common_model->commonQuery("select * from branch where  id_sucursal = '".$row->id_sucursal."'");
									if($datoSu->num_rows() > 0)
									{
										$rowS = $datoSu->row();
										$nombre_S = $rowS->nombre;
									}else
										$nombre_S = "";

									
									?>
									<td><?php echo  $nombre_S; ?></td>
									<td class="action_block" <?php if ($this->session->userdata('user_type') != 'admin') echo "disabled"?>>
										<div class="btn-group btn-toggle"> 
										<button onclick = "location.href='<?php  if ($this->session->userdata('user_type') != 'admin') echo '#' ;else { if($row->estado == 'Activo') echo '#' ;else { $segments = array('users', 'updateState',$myHelpers->EncryptClientId($row->user_id),'Activo');
										echo site_url($segments); }} ?>'" <?php if($row->estado == "Activo") echo 'class="btn btn-xs btn-primary active"'; else echo 'class="btn btn-xs btn-default"';?> <?php if ($row->user_id == 1) {echo 'disabled';} ?> >Activo</button>
										<button onclick = "location.href='<?php if ($this->session->userdata('user_type') != 'admin') echo '#' ; else { if($row->estado == 'Inactivo') echo '#' ;else { $segments = array('users', 'updateState',$myHelpers->EncryptClientId($row->user_id),'Inactivo');
										echo site_url($segments); }}?>'"<?php if($row->estado == "Inactivo") echo 'class="btn btn-xs btn-primary active"'; else echo 'class="btn btn-xs btn-default"';?> <?php if ($row->user_id == 1) {echo 'disabled';} ?>>Inactivo</button>
										</div>
									</td>
									<td class="action_block">
										<?php if ($this->session->userdata('user_type') == 'admin') { ?>
											<!--<a class="ver_datosUser_model btn bg-olive btn-sm" data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->user_id); ?>" href="#" title="<?php echo mlx_get_lang("Ver Info"); ?>"><i class="fa fa-eye fa-2x"></i></a>-->
											<a href="<?php $segments = array('users', 'edit', $myHelpers->EncryptClientId($row->user_id));
														echo site_url($segments); ?>" title="Edit" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>

											<a href="<?php $segments = array('users', 'delete', $myHelpers->EncryptClientId($row->user_id));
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
				}, {
					"orderable": false,
					"targets": 6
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