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
		<h1>Administrar Dias Feriados</h1>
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
				<a title="CrearFeriado" href="<?php $segments = array('settings', 'add_feriado');
										echo site_url($segments); ?>" class="btn btn-primary btn-medium" role="button"> <i class="fa fa-user fa-2x"></i> Agregar Dia Feriado</a>
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>ID</th>
							<th>Usuario Registra</th>
							<th>Fecha Feriado</th>
							<th>Comentario</th>
							<th><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

						?>
								<tr>
									<td><?php echo  $row->id_feriado; ?></td>
									<td><?php 
									$datoSu = $this->Common_model->commonQuery("select * from users where user_id = '".$row->user."'");
									if($datoSu->num_rows() > 0)
									{
										$rowS = $datoSu->row();
										$nombre_S = $rowS->user_name;
									}else
										$nombre_S = "";

									echo $nombre_S;
									
									?></td>
									<td><?php echo  $myHelpers->global_lib->get_default_date("",$row->fecha); ?></td>
									<td><?php echo  $row->comentario; ?></td>	
									<td class="action_block">
										<?php if ($this->session->userdata('user_type') == 'admin') { ?>										

											<a href="<?php $segments = array('settings', 'deleteFeriado', $myHelpers->EncryptClientId($row->id_feriado));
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
				},{
					"orderable": false,
					"targets": 4
				},{
					"orderable": false,
					"targets": 0
				},
				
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