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
	.clase {
		white-space: nowrap;
		overflow-x: auto;
	}

	@media print{
		.content-wrapper {width:100%;}
		.content, .invoice .row .col-xs-12{padding:0;}
		.invoice{
			padding:0;
		}
		.invoice .row{
			margin-left:0;
			margin-right:0;
		}
		.content-wrapper{
			margin-left:0px;
		}
		.table{
			table-layout: fixed;
			font-size:10px;
		}
		.table th, td {
			white-space: normal;
			word-wrap: break-word;
		}
	}

</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Administrar Operaciones</h1>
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
		<div class="row no-print">
			<div class="col-md-12 ">			
					<div class="box-body">
						<?php
						$attributes = array('name' => 'add_form_post', 'class' => 'form');
						echo form_open_multipart('operaciones/manage', $attributes); ?>
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									<div class="col-sm-4">		

										<div class="form-group container_gestorFe" >

											<label for="usuario_list">Tipo de Operacion</label>
											<select class="form-control operacion_list" style="width: 100%;" name="operacion_list" id="operacion_list" data-id="operacion_list" data-type="att" required="required">
												<option value="0"><?php echo mlx_get_lang('Seleccionar --'); ?></option>
												<option value="PAGO" <?php if(isset($operacion) && $operacion == "PAGO") echo  "Selected"; ?>>Pago</option>
												<option value="GASTO" <?php if(isset($operacion) && $operacion == "GASTO") echo  "Selected"; ?>>Gasto</option>
												<option value="INGRESO" <?php if(isset($operacion) && $operacion == "INGRESO") echo  "Selected"; ?>>Ingreso</option>
												<option value="INVERSION" <?php if(isset($operacion) && $operacion == "INVERSION") echo  "Selected"; ?>>Inversion</option>
												<option value="EGRESO" <?php if(isset($operacion) && $operacion == "EGRESO") echo  "Selected"; ?>>Egresos</option>
											</select>
											<!--<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
												<option value="0"><?php echo mlx_get_lang('Todos los gestores'); ?></option>
												<?php
											/*	if (isset($usuarios_lista) && $usuarios_lista->num_rows() > 0) {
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
												}*/
												?>

											</select>-->
											<br>
											<input type="submit" class="btn btn-info" name="submit" value="Generar">
											<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
											
										</div>
									</div>
								<div class="col-sm-4">
								<label for="fechas">Fechas </label>

								<div class="input-group">

									<div class="input-group-addon">

										<i class="fa fa-calendar"></i>

									</div>

									<input type="text" class="form-control pull-right" id="reservation2" name="loan_datesG" value="<?php if (isset($rango_fe)) echo $rango_fe;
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
				<div class="text-center no-print"><a title="RegistrarGasto" href="<?php $segments = array('operaciones', 'add_new');
										echo site_url($segments); ?>" class="btn btn-primary btn-medium" role="button"> <i class="fa fa-money fa-2x"></i> Registrar Operaciones</a></div>
		<div class="invoice" id="CampoPrint">
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>No. Recibo</th>
							<th>Operacion</th>
							<th>Concepto</th>							
							<th>Importe (C$)</th>
							<th>Deducciones(C$)</th>
							<th>Neto recibido(C$)</th>
							<th>Recibe</th>
							<th>Registrado por</th>
							<th>Fecha Registro</th>
							<th>Ventanilla</th>														
							<th class="no-print"><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

						?>
								<tr>
									<?php
											if ($row->moneda == 'CORDOBA') $simbolo_moneda = 'C$';
											elseif ($row->moneda == 'DOLAR') $simbolo_moneda = '$';
											else $simbolo_moneda = '-';
									?>
									<td><?php if($row->serie == NULL ) echo  $row->id_gasto; else echo $row->serie; ?></td>
									<td><?php echo  $row->operacion; ?></td>
									<td><?php echo $row->concepto; ?></td>
									<td><?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($row->importe); ?></td>
									<td><?php echo $simbolo_moneda.' '.  $this->global_lib->moneyFormaterWithoutSymbol($row->total_deducciones); ?></td>
									<td><?php echo $simbolo_moneda.' '.  $this->global_lib->moneyFormaterWithoutSymbol($row->net_recibir); ?></td>
									<td><?php echo  $row->nombre; ?></td>
									<?php 
										$rs = $this->Common_model->commonQuery("select * from branch where id_sucursal ="."'".$row->ventanilla."'");
											if ($rs->num_rows() > 0) {
												$sucu_row = $rs->row();
												$nom_sucursal = $sucu_row->nombre;
										}
										$rc = $this->Common_model->commonQuery("select * from users where user_id ="."'".$row->id_user."'");
											if ($rc->num_rows() > 0) {
												$user_row = $rc->row();
												$nom_user = $user_row->user_name;
										}
										
									?>
									<td><?php echo  $nom_user; ?></td>
									<td><?php echo $myHelpers->global_lib->get_default_date('', $row->fecha) ;?></td>
									<td><?php echo  $nom_sucursal; ?></td>					
									
									<?php /*$datoSu = $this->Common_model->commonQuery("select * from branch where  id_sucursal = '".$row->id_sucursal."'");
									if($datoSu->num_rows() > 0)
									{
										$rowS = $datoSu->row();
										$nombre_S = $rowS->nombre;
									}else
										$nombre_S = "";

									
									*/?>
									<td class="action_block clase no-print">
										<?php //if ($this->session->userdata('user_type') == 'admin') { ?>											
											<a href="<?php $segments = array('operaciones', 'edit', $myHelpers->EncryptClientId($row->id_gasto));
														echo site_url($segments); ?>" title="Editar" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>
											<b <?php if ($row->operacion != "PAGO") echo "hidden"; ?>><a href="<?php $segments = array('operaciones', 'comprobante', $row->id_gasto);
													echo site_url($segments); ?>" title="Comprobante de Pago" data-toggle="tooltip" class="btn btn-sm btn-default" target="_blank">CP</a></b>

											<a href="<?php $segments = array('operaciones', 'delete', $myHelpers->EncryptClientId($row->id_gasto));
														echo site_url($segments); ?>" title="Eliminar" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
										<?php //} ?>
									</td>
								</tr>
						<?php 	}
						}	?>

					</tbody>

				</table>
		</div>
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
					"targets": 3
				},
				{
					"orderable": false,
					"targets": 4
				},
				{
					"orderable": false,
					"targets": 5
				},
				{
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

<script>
	function exportF(elem) {
		var hoy = new Date();
		var nombre = 'Operaciones_';
		var extension = 'xls';
		var exportar = nombre;
		
		var table = document.getElementById("CampoPrint");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
		elem.setAttribute("href", url);
		elem.setAttribute("download", exportar); // Choose the file name
		return false;
	}

</script>