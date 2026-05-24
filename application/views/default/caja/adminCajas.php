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
		<h1>Administrar Cajas</h1>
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

		<div class="no-print">
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
                            <th>Fecha Apertura</th>
                            <th>Usuario  Apertura</th>							
                            <th>Monto Apertura Lempiras</th>
							<th>Monto Apertura Dolares</th>
							<th>Usuario Cierre</th>
                            <th>Fecha Cierre</th>					
							<th>Monto Cierre Lempiras</th>					
							<th>Monto Cierre Dolares</th>											
							<th>Estado</th>
							<th class="no-print"><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php
					 if (isset($Cajas) && $Cajas->num_rows() > 0) {
							foreach ($Cajas->result() as $row) {

						?>
								<tr>
										<td><?php echo date('d/m/Y', strtotime($row->fecha_apertura)) . ' '.date('g:i a', strtotime($row->hora_apertura));?></td>
                                       <td><?php 
									   if($row->usuario_apertura != null){
											$usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$row->usuario_apertura' limit 1");
											if ($usc->num_rows() > 0) {
												$usc_row = $usc->row();
												$gestor = $usc_row->codigo;
											} else {
												$gestor = "-";
											}  
										}else
											$gestor = "-";

									 
									 		echo $gestor; ?></td>
                                       <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto_apertura); ?></td>
									   <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto_apertura_dolar); ?></td>
									   <td><?php 
									   if($row->usuario_cierre != null && $row->abierto == 0){
											$usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$row->usuario_cierre' limit 1");
											if ($usc->num_rows() > 0) {
												$usc_row = $usc->row();
												$gestor = $usc_row->codigo;
											} else {
												$gestor = "-";
											}  
										}else
											$gestor = "-";
									 
									 		echo $gestor; ?></td>
                                       <td><?php if($row->fecha_cierre != null && $row->abierto == 0)echo date('d/m/Y', strtotime($row->fecha_cierre)) .' '. date('g:i a', strtotime($row->hora_cierre));else echo "-";?></td>
									   <td><?php if($row->fecha_cierre != null && $row->abierto == 0) echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto_cierre); else echo '-' ?></td>
									   <td><?php if($row->fecha_cierre != null && $row->abierto == 0) echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto_cierre_dolar); else echo '-' ?></td>
									   <td><?php
									   if($row->abierto == 1)
											$mg = '<span class="label label-info">Caja Abierta</span>';
									  elseif($row->abierto == 0)
											$mg = '<span class="label label-success">Caja Cerrada</span>';
										elseif($row->abierto == 2)
											$mg = '<span class="label label-default">Caja Nueva</span>';
										
									    echo $mg; ?></td>
											
									<td class="action_block clase no-print">
										<?php 
											if($row->abierto == 0){
												$id_LastCierre = $this->Transaccion_model->get_idCierre($row->id);
												$id_lastEncr = $myHelpers->EncryptClientId($id_LastCierre["id"]);
										?>
									<a href="<?php								
									
									$segments = array('Caja', 'reporteCajaTotal', $myHelpers->EncryptClientId($row->id), $id_lastEncr);
														echo site_url($segments); ?>" title="Ver Desglose Cierre" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-eye fa-2x"></i></a>
									
									<?php  }?>
									<?php
									if($row->abierto != 2){ 
										$id_LastCierre = $this->Transaccion_model->get_idCierre($row->id);
										$id_lastEncr = $myHelpers->EncryptClientId($id_LastCierre["id"]);
									?>
									<a href="<?php								
																			
									$segments = array('Caja', 'reporteCaja', $myHelpers->EncryptClientId($row->id));
														echo site_url($segments); ?>" title="Ver Transacciones" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-eye fa-2x"></i></a>
									
																							
									<!--<a href="<?php $segments = array('Caja', 'reporteCaja', $myHelpers->EncryptClientId($row->id));
														echo site_url($segments); ?>" title="Ver detalles" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-eye fa-2x"></i></a>
											-->
											<!--<a href="<?php $segments = array('Caja', 'manageTransaccionesSUP', $myHelpers->EncryptClientId($row->id));
														echo '#';//site_url($segments); ?>" title="Ver detalles" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-eye fa-2x"></i></a>-->
										<!--	<a href="<?php $segments = array('Caja', 'edit_Caja', $myHelpers->EncryptClientId($row->id));
														echo '#';//site_url($segments); ?>" title="Edit" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>-->

											<!--<a  href="<?php $segments = array('Caja', 'borrar_caja', $myHelpers->EncryptClientId($row->id));
														echo '#';site_url($segments); ?>" title="Eliminar" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>-->
										<?php //} 
										
									}?>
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
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"scrollX": true,
			"columnDefs": [{
					"orderable": false,
					"targets": 0
				},
				{
					"orderable": false,
					"targets": 2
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
				},
				{
					"orderable": false,
					"targets": 7
				},
				{
					"orderable": false,
					"targets": 8
				},
				{
					"orderable": false,
					"targets": 9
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
		var nombre = 'detalle_transacciones';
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