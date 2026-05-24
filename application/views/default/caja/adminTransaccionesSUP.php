	<!-- DataTables -->
    <?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {

		$('.alert').delay(5000).fadeOut('slow');
		$('.void-record').click(function() {
			return confirm("Deseas anular esta transaccion? Se registrara un movimiento inverso en caja.");
		});
		$('#ch_editarCierre').on( 'click', function() {
			var id = $(this).attr('id');

			if( $(this).is(':checked') ){				
					$('#divFormulario').show('slow');
			}else{
				$('#divFormulario').hide('slow');
			}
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
	.neo-void-row td {
		background: #fff1f2 !important;
		color: #991b1b;
	}
	.neo-void-pill {
		display: inline-block;
		padding: 2px 8px;
		border-radius: 999px;
		background: #ffe4e6;
		color: #991b1b;
		font-size: 11px;
		font-weight: 700;
		margin-left: 6px;
		text-transform: uppercase;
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
		<h1>Administrar Transacciones</h1>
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
		
		<div class="col-md-12 no-print">
			<div class="col-md-6">
				<?php 
				if($this->session->userdata('sbm_CerrarCaja') == 'Y' || $this->session->userdata('perAdminCajas') == 'Y' ){ ?>
				<div class="form-group">
				<?php 

				if(isset($detalle_caja['estado']) && $detalle_caja['estado'] == 1)
					echo '<span class="label label-info">Caja Abierta</span>';
				
				if(isset($detalle_caja['estado']) && $detalle_caja['estado'] == 0){
					echo '<span class="label label-success">Caja Cerrada</span>
					
					<div class="checkbox">
						<label>
						<input type="checkbox" id="ch_editarCierre" name="ch_editarCierre">
					<strong>	Modificar Cierre Caja</strong>
						</label>
					</div>';
				
				
				}				
								
				if($this->session->userdata('perAdminCajas') == 'Y'){
					if($detalle_caja['estado'] == 0){
						$fun = "modificar_cerrar_cajaSUP";
					}else{
						$fun = "cerrar_cajaSUP";
					}
				}else{
					$fun = "cerrar_caja";
				}

				if(isset($idCaja))
				{ 
					$id_CCaja = $idCaja;

				}else{
					$id_CCaja = 0;
				}


				if(isset($Caja) && $Caja=="open"){
				?>
				
				
				<div id="divFormulario" <?php if(isset($detalle_caja['estado']) && $detalle_caja['estado'] == 0) echo " hidden"; ?>>

				
				<?php
				$attributes = array('name' => 'add_form_post', 'class' => 'form');
				echo form_open_multipart('caja/'.$fun, $attributes); ?>
				<?php // echo form_open('caja/cerrar_caja'); ?>
				<?php 
				
				if($this->session->userdata('perAdminCajas') == 'Y'){ 
					$query = $this->Common_model->commonQuery("select * from users");

					?>
				

				<input type="hidden" name="id_Caja" id="id_Caja" value="<?php echo $id_CCaja; ?>">
				<label for="customer_list">Asignar Usuario Cierre</label>
				<select class="form-control" style="width: 100%;" name="usr_list" id="usr_list" data-id="gestor" data-type="att">
								
								<?php
								if (isset($query) && $query->num_rows() > 0) {
									foreach ($query->result() as $row) {
										if ($user_apertura == $row->user_id) {
											$m = "Selected";
										} else {
											$m = "";
										}
										echo "<option value='" . $row->user_id . "' $m> $row->codigo $row->nombres</option>";
									}
								}
								?>

							</select>


				<?php } ?>

				
				<label for="monto">Monto de cierre:</label>
				<input  class="form-control" type="number" name="monto_cierre" id="monto" placeholder="Ingresar monto de cierre" required>
				<br>
				<button  class="btn btn-primary pull-left" type="submit" name="submit">Cerrar Caja</button>
				<?php echo form_close(); ?>				
				</div>
				<?php 
					} }?>

				</div>

			<br>	
			<div class="form-group text-right">
				<?php 
					if($this->session->userdata('perExportarTran') == 'Y' || $this->session->userdata('perAdminCajas') == 'Y'){
				
				?>
				<p class="text no-print"><a title="Reporte de Caja" href="<?php 
				
				if(isset($idCaja)){$id = $idCaja;}
				else{ 
					$id = 0;
				}
				$segments = array('Caja', 'reporteCaja', $id);
												echo site_url($segments); ?>" class="btn btn-success" role="button"> <i class=""></i>Reporte de Caja</a>
				</p>
				<?php }?>
				<?php if (isset($Caja) && $Caja == "open"){ ?>
				<p class="text no-print"><a title="Ingresar Transaccion" href="<?php
				if(isset($idCaja)){$id = $idCaja;}else $id = 0;
				$segments = array('Caja', 'form_transaccion', $id);
												echo site_url($segments); ?>" class="btn btn-primary" role="button"> <i class=""></i>Ingresar Transaccion</a>
				<?php } ?>
				
				<?php if($this->session->userdata('perExportarTran') == 'Y' || $this->session->userdata('perAdminCajas') == 'Y'){echo '<a  id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>';}?>
				</p>
			</div>

			</div>
			<div class="col-md-6 text-center">
				<?php		
				
				if(isset($detalle_caja)){?>
				<div class="form-group">
				<h3 class="text-center">Detalle de la caja</h3>
				<p><strong>Ingresos:</strong>  <?php echo $myHelpers->global_lib->moneyFormater($detalle_caja['ingresos']); ?></p>
				<p><strong>Gastos:</strong> <?php echo $myHelpers->global_lib->moneyFormater($detalle_caja['gastos']); ?></p>
				<!-- <p><strong>Último cierre:</strong> <?php //echo $detalle_caja['ultimo_cierre']; ?></p>-->
				<p><strong>Saldo actual:</strong> <?php echo $myHelpers->global_lib->moneyFormater($detalle_caja['saldo_actual']); ?></p>
				</div>
				<?php } ?>

			</div>
		
			
		<br>

		<div class="no-print">
				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
                            <th>Fecha</th>
							<th>Hora</th>
                            <th>Usuario</th>
                            <th>Tipo</th>
                            <th>Monto</th>
							<th>Descripcion</th>	
							<th class="no-print"><?php echo mlx_get_lang('Action'); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php 
					
						if (isset($transacciones) && $transacciones->num_rows() > 0) {
							foreach ($transacciones->result() as $row) {
								$tipoTransaccion = strtoupper($row->tipo_transaccion);
								$esAnulacion = stripos($row->descripcion, 'ANULACION') !== false;

						?>
								<tr class="<?php echo $esAnulacion ? 'neo-void-row' : ''; ?>">
										<td><?php echo date('d/m/Y', strtotime($row->fecha_transaccion)); ?></td>
									  <td><?php echo date('g:i a', strtotime($row->hora_transaccion)); ?></td>
                                       <td><?php 
											$usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$row->usuario' limit 1");
											if ($usc->num_rows() > 0) {
												$usc_row = $usc->row();
												$gestor = $usc_row->codigo;
											} else {
												$gestor = "-";
											}  
									 
									 		echo $gestor; ?></td>
                                       <td><?php echo $row->tipo_transaccion; if($esAnulacion) echo '<span class="neo-void-pill">Anulado</span>'; ?></td>
                                       <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto); ?></td>
									   <td><?php echo $row->descripcion; ?></td>
											
									<td class="action_block clase no-print">

										<?php

										
										
											if(isset($idCaja)){$id = $idCaja;}else $id = 0;
											?>
											<a href="<?php $segments = array('report', 'print_recibos', $myHelpers->EncryptClientId($row->id),$id);
														echo site_url($segments); ?>" title="Reimprimir" data-toggle="tooltip" class="btn btn-sm btn-info" target="_blank"><i class="fa fa-print fa-2x"></i></a>
										<?php
										
										if(($this->session->userdata('perEditarTran') == 'Y' || $this->session->userdata('perAdminCajas') == 'Y') && !$esAnulacion && $tipoTransaccion != "APERTURA" && $tipoTransaccion != "CIERRE"){ 
											?>
											
											<a href="<?php $segments = array('Caja', 'edit_transaccion', $myHelpers->EncryptClientId($row->id),$id);
														echo site_url($segments); ?>" title="Edit" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>
										<?php  }?>

										<?php if(($this->session->userdata('perElimTran') == 'Y' || $this->session->userdata('perAdminCajas') == 'Y') && !$esAnulacion && $tipoTransaccion != "APERTURA" && $tipoTransaccion != "CIERRE"){ ?>
											

											<a href="<?php 
											if(isset($idCaja)){$id = $idCaja;}else $id = 0;
											$segments = array('Caja', 'borrar_transaccion', $myHelpers->EncryptClientId($row->id), $id);
														echo site_url($segments); ?>" title="Anular" data-toggle="tooltip" class="btn btn-sm btn-danger void-record"><i class="fa fa-ban fa-2x"></i></a>
										<?php } ?>
										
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

		<div class="invoice" id="CampoPrint" hidden>
	<table id="example2" class="table table-responsive">
					<thead>
						<tr>
                            <th>Fecha</th>
							<th>Hora</th>
                            <th>Usuario</th>
                            <th>Tipo</th>
                            <th>Monto</th>
							<th>Descripcion</th>
						</tr>
					</thead>
					<tbody>
					<?php if (isset($transacciones) && $transacciones->num_rows() > 0) {
							foreach ($transacciones->result() as $row) {

						?>
								<tr>
								<td><?php echo date('d/m/Y', strtotime($row->fecha_transaccion)); ?></td>
									  <td><?php echo date('g:i a', strtotime($row->hora_transaccion)); ?></td>
									  <td><?php 
											$usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$row->usuario' limit 1");
											if ($usc->num_rows() > 0) {
												$usc_row = $usc->row();
												echo $gestor = $usc_row->codigo;
											} else {
												echo $gestor = "-";
											}  
									 
									 		echo $gestor; ?></td>
                                       <td><?php echo $row->tipo_transaccion; ?></td>
                                       <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto); ?></td>
									   <td><?php echo $row->descripcion; ?></td>										
									
								</tr>
						<?php 	}
						}	?>

					</tbody>

				</table>

	</div>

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
