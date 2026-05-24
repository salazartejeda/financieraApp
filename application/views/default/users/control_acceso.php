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
		<h1>Reporte de Accesos</h1>
	</section>
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		}
		?>
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-body">
						<?php
						$attributes = array('name' => 'add_form_post', 'class' => 'form');
						echo form_open_multipart('users/controlAcc', $attributes); ?>
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="col-sm-4">		

										<div class="form-group container_gestorFe" >

											<label for="usuario_list">Seleccionar Gestor</label>
											<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
												<option value="0"><?php echo mlx_get_lang('Todos los gestores'); ?></option>
												<?php
												if (isset($usuarios_lista) && $usuarios_lista->num_rows() > 0) {
													foreach ($usuarios_lista->result() as $row) {
														if ($id_ge == $row->user_id) {
															$m = "Selected";
														} else {
															$m = "";
														}
														$nom_asin = explode(" ", $row->nombres);
														$ape_asin = explode(" ", $row->apellidos);
														$nombres = $nom_asin[0] . ' ' . $ape_asin[0];
														echo "<option value='" . $row->user_id .  "' $m>$row->codigo $nombres </option>";
													}
												}
												?>

											</select>
											<br>
											<input type="submit" class="btn btn-primary" name="submit" value="Generar">
											

										</div>
									</div>
								<div class="col-sm-4">
								<label for="fechas">Fechas </label>

								<div class="input-group">

									<div class="input-group-addon">

										<i class="fa fa-calendar"></i>

									</div>

									<input type="text" class="form-control pull-right" id="reservation2" name="loan_datesG" value="<?php if (isset($_POST['loan_datesG'])) echo $_POST['loan_datesG'];
																																	else {
																																		echo $myHelpers->global_lib->get_default_date('', time()) . ' - ' . $myHelpers->global_lib->get_default_date('', time());
																																	} ?>">
									
								</div><!-- /.input group -->
								</div>
								<div class="col-sm-4">
								<div class="">
									
								</div>
							</div>

								</div>

							</div>

							
						</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>


	<!-- Main content -->
	<section class="content">
		<!-- SELECT2 EXAMPLE -->
		
		<div class="box box-primary">
			<div class="box-body content-box">
				<?php  if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>
				
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>							
							<th>Codigo</th>
							<th>Usuario</th>
							<th>Nombres</th>							
							<th>Fecha</th>
							<!--<th>Tipo de Usuario</th>-->
							<th>Hora</th>
							<th>Sucursal</th>
							<th>Medio</th>
							<!--<th>Estado</th>-->
							<th hidden><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

								$rc = $this->Common_model->commonQuery("select * from users where user_id = "."'".$row->id_user."'");
									if ($rc->num_rows() > 0) {
									$rowUsr = $rc->row();
									}
								
								$rs = $this->Common_model->commonQuery("select * from branch where  id_sucursal = '".$rowUsr->id_sucursal."'");
									if($rs->num_rows() > 0)
									{
										$rowS = $rs->row();
										$nombre_S = $rowS->nombre;
									}else
										$nombre_S = "";

									
									?>
						
								<tr>									
									<td><?php echo  $rowUsr->codigo; ?></td>
									<td><?php echo  $rowUsr->user_name; ?></td>			
									<td><?php echo  $rowUsr->nombres.' '.$rowUsr->apellidos; ?></td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('',$row->fecha); ?></td>
									<td><?php $datestring = 'h:i a'; echo  date($datestring,$row->fecha); ?></td>
									<td><?php echo  $nombre_S; ?></td>
									<td><?php echo  $row->medio; ?></td>
									<td class="action_block" hidden>
										<?php if ($this->session->userdata('user_type') == 'admin') { ?>										
											<a href="<?php $segments = array('users', 'deleteAcceso', $myHelpers->EncryptClientId($row->id_user));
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
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"scrollX": true,
		/*	"columnDefs": [{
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
			]*/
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