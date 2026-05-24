<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');


	});
</script>
<style type="text/css">

/*.tabla-contenedor {
	display: flex;
	width: 100%;
}*/
.tabla {
    width: 50%;
  }
.neo-report-actions {
	display: flex;
	justify-content: flex-end;
	gap: 8px;
	margin-bottom: 12px;
}
.neo-void-row td {
	background: #fff1f2 !important;
	color: #991b1b;
}
.neo-report-card {
	border: 1px solid #e5e7eb;
	border-radius: 10px;
	padding: 12px;
	margin-bottom: 12px;
	background: #fff;
}

@media print {
	

  .tabla {
    width: 100%;
  }
  .no-print { display: none !important; }
  .box, .neo-report-card { border: 0; box-shadow: none; }
}


</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Reporte de Caja
		</h1>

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
			<div class="row">
				<?php 
					if(isset($datos_caja) && $datos_caja->num_rows() > 0) {
						$caja = $datos_caja->row();
					}
				
				?>
			<div class="col-xs-12 no-print">
				<div class="neo-report-actions">
					<a href="javascript:history.back()" class="btn btn-default"><i class="fa fa-arrow-left"></i> Volver</a>
					<a href="#" onclick="window.print();return false;" class="btn btn-primary">Imprimir <i class="fa fa-print"></i></a>
				</div>
			</div>
						

			<div class="col-md-4 neo-report-card">
			<h5><strong>Fecha/Hora Apertura: </strong> <?php echo date('d/m/Y', strtotime($caja->fecha_apertura))." ".date('g:i a', strtotime($caja->hora_apertura)); ?></h5>
			<h5><strong>Usuario Apertura: </strong><?php  $usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$caja->usuario_apertura' limit 1");
											if ($usc->num_rows() > 0) {
												$usc_row = $usc->row();
												echo $gestor = $usc_row->codigo;
											} else {
												echo $gestor = "-";
											}  
									 
									 		echo $gestor; ?></h5>
			<h5><strong>Monto Apertura Lempiras: </strong><?php echo $myHelpers->global_lib->moneyFormater($caja->monto_apertura); ?></h5>
			
			<h5><strong>Monto Apertura Dolares: </strong><?php echo '$'.$myHelpers->global_lib->moneyFormaterWithoutSymbol($caja->monto_apertura_dolar); ?></h5>
			</div>
		
			<?php if($detalle_caja['estado'] == 0){ ?>
			<div class="col-md-4 neo-report-card">
				<h5><strong>Fecha/Hora Cierre: </strong><?php if($caja->fecha_cierre != Null && $detalle_caja['estado'] == 0) echo date('d/m/Y', strtotime($caja->fecha_cierre))." ".date('g:i a', strtotime($caja->hora_cierre));else echo "-"; ?></h5>
				<h5><strong>Usuario Cierre: </strong><?php 
				if($caja->usuario_cierre != Null && $detalle_caja['estado'] == 0){
				$usc = $this->Common_model->commonQuery("select codigo from users where user_id = '$caja->usuario_cierre' limit 1");
												if ($usc->num_rows() > 0) {
													$usc_row = $usc->row();
													echo $gestor = $usc_row->codigo;
												} else {
													echo $gestor = "-";
												}  
										
												echo $gestor;}else echo "-"; ?></h5>
				<h5><strong>Monto Cierre Lempiras: </strong><?php if($caja->monto_cierre != Null && $detalle_caja['estado'] == 0){ 
					echo $myHelpers->global_lib->moneyFormater($caja->monto_cierre);?>
			
				<!--<a href="<?php // $segments = array('Caja', 'Desglose', $myHelpers->EncryptClientId($id_cierre_c));
														//	echo site_url($segments); ?>" title="Ver Desglose" data-toggle="tooltip" class="btn btn-sm btn-success no-print" style="font-size: 5px;"><i class="fa fa-eye fa-2x"></i></a>
					-->
					<?php	}else echo "-";?></h5>
				<h5><strong>Monto Cierre Dolares: </strong><?php if($caja->monto_cierre_dolar != Null && $detalle_caja['estado'] == 0){ 
					echo '$'.$myHelpers->global_lib->moneyFormaterWithoutSymbol($caja->monto_cierre_dolar); ?>
				<!--	<a href="<?php //$segments = array('Caja', 'Desglose', $myHelpers->EncryptClientId($id_cierre_d));
					//echo site_url($segments); ?>" title="Ver Desglose" data-toggle="tooltip" class="btn btn-sm btn-success no-print" style="font-size: 5px;"><i class="fa fa-eye fa-2x"></i></a>
				--><?php	}else echo "-";?></h5>
			</div>	
			<?php } ?>			
			<div class="col-md-4 neo-report-card">
					<h5><strong>Saldo Actual Lempiras: </strong><?php echo $myHelpers->global_lib->moneyFormater($detalle_caja['saldo_actual']); ?></h5>
					<h5><strong>Saldo Actual Dolares: </strong><?php echo '$ '. $myHelpers->global_lib->moneyFormaterWithoutSymbol($detalle_caja_dolar['saldo_actual']); ?></h5>
					<h5><strong>Estado de Caja: </strong><?php 
					if($detalle_caja['estado'] == 1)
						echo '<span class="label label-info">Caja Abierta</span>';
					else
						echo '<span class="label label-success">Caja Cerrada</span>';
					?></h5>
					<p>
					<?php 
						$id_LastCierre = $this->Transaccion_model->get_idCierre($caja->id);
						$id_lastEncr = $myHelpers->EncryptClientId($id_LastCierre["id"]);

						if($caja->abierto == 0){
					?>
					<a href="<?php								
									
									$segments = array('Caja', 'reporteCajaTotal', $myHelpers->EncryptClientId($caja->id), $id_lastEncr);
														echo site_url($segments); ?>" title="Ver Desglose Cierre" data-toggle="tooltip" class="btn btn-sm btn-info no-print"><i class="fa fa-eye fa-1x"></i></a>
					<?php  }?>
						</p>
				</div>
		</div>
			
			<div class="row">
				
			
			<table class="col-md-6 tabla table table-bordered">
				
					<thead>
						<tr>
							<th colspan="5" class="text-center">Ingresos <?php echo $myHelpers->global_lib->moneyFormater($detalle_caja['ingresos']).' / $ '.$myHelpers->global_lib->moneyFormaterWithoutSymbol($detalle_caja_dolar['ingresos']); ?></th>
						</tr>
						<tr>
							<th>#Ref.</th>
                            <th>Fecha/Hora</th>     
                            <th>Monto</th>
							<th>Moneda</th>
							<th>Concepto</th>
						</tr>
					</thead>
					<tbody>
					<?php if (isset($recuperaciones) && $recuperaciones->num_rows() > 0) {
							foreach ($recuperaciones->result() as $row) {
								$esAnulacion = stripos($row->descripcion, 'ANULACION') !== false;

						?>
								<tr class="<?php echo $esAnulacion ? 'neo-void-row' : ''; ?>">
								<td><?php echo $row->id; ?></td>
								<td><?php echo date('d/m/Y', strtotime($row->fecha_transaccion))." ".date('g:i a', strtotime($row->hora_transaccion)); ?></td>
                                       <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto).' ';?><!--<a href="<?php //$segments = array('Caja', 'Desglose', $myHelpers->EncryptClientId($row->id));
														echo site_url($segments); ?>" title="Ver Desglose" data-toggle="tooltip" class="btn btn-sm btn-success no-print" style="font-size: 5px;"><i class="fa fa-eye fa-2x"></i></a>--></td>
									  <td><?php echo mlx_get_lang($row->moneda); ?></td>
									   <td><?php echo $row->descripcion; ?></td>									
									
								</tr>
						<?php 	}
						}	?>

					</tbody>

				</table>
				
				

			<table id="examp" class="col-md-6 tabla table table-bordered">
					<thead>
						<tr>
							<th colspan="5" class="text-center">Gastos <?php echo $myHelpers->global_lib->moneyFormater($detalle_caja['gastos']).' / $ '.$myHelpers->global_lib->moneyFormaterWithoutSymbol($detalle_caja_dolar['gastos']); ?></th>
						</tr>
						<tr>
							<th>#Ref.</th>
							<th>Fecha/Hora</th>     
                            <th>Monto</th>
							<th>Moneda</th>
							<th>Concepto</th>
						</tr>
					</thead>
					<tbody>
					<?php if (isset($gastos) && $gastos->num_rows() > 0) {
							foreach ($gastos->result() as $row) {
								$esAnulacion = stripos($row->descripcion, 'ANULACION') !== false;

						?>
								<tr class="<?php echo $esAnulacion ? 'neo-void-row' : ''; ?>">
								<td><?php echo $row->id;?></td>
								<td><?php echo date('d/m/Y', strtotime($row->fecha_transaccion))." ".date('g:i a', strtotime($row->hora_transaccion)); ?></td>
                                       <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->monto).' '; ?><!--<a hidden href="<?php //$segments = array('Caja', 'Desglose', $myHelpers->EncryptClientId($row->id));
														echo site_url($segments); ?>" title="Ver Desglose" data-toggle="tooltip" class="btn btn-sm btn-success no-print" style="font-size: 5px;"><i class="fa fa-eye fa-2x"></i></a>--></td>
									   <td><?php echo mlx_get_lang($row->moneda); ?></td>
									   <td><?php echo $row->descripcion; ?></td>
								</tr>
						<?php 	}
						}	?>

					</tbody>

				</table>
				</div>

			
			</div>	

			<div class="row">
				<!-- accepted payments column -->
				<div class="col-xs-12">

					<?php if ((isset($company_title) && !empty($company_title)) ||
						(isset($company_address) && !empty($company_address)) ||
						(isset($company_tel) && !empty($company_tel)) ||
						(isset($company_email) && !empty($company_email))
					) {



					?>
						<!-- <p class="lead"><?php echo mlx_get_lang("About Company"); ?></p>-->
						<p class="text-muted well well-sm no-shadow" style="margin-top: 10px; text-align:center;">
							<strong>
								<?php if (isset($company_title) && !empty($company_title))
									echo $company_title; ?></strong><br><br>
							<span>
								<?php if (isset($company_address) && !empty($company_address))
									echo $company_address; ?>
							</span><br>
							<span>
								<?php if (isset($company_tel) && !empty($company_tel))
									echo 'Tel. : ' . $company_tel; ?>
							</span><br>
							<span>
								<?php if (isset($company_email) && 	!empty($company_email))
									echo 'Email : ' . $company_email; ?>
							</span>
						</p>
					<?php } ?>
				</div><!-- /.col -->

			</div><!-- /.row -->

			<div class="row no-print">
				<div class="col-xs-12">					
					<a href="javascript:history.back()" class="btn btn-default pull-left"><i class="fa fa-arrow-left"></i> Volver</a>
					<a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right">Imprimir <i class="fa fa-print"></i> </a>
				</div>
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
				}, {
					"orderable": false,
					"targets": 7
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
