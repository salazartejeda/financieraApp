<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');


	});
</script>
<style type="text/css">
.neo-report-actions {
	display: flex;
	justify-content: flex-end;
	gap: 8px;
	margin-bottom: 12px;
}
.neo-close-summary {
	border: 1px solid #e5e7eb;
	border-radius: 10px;
	padding: 14px;
	background: #fff;
	margin-bottom: 14px;
}


@media print {

	.tabla-container {
                display: flex;
                flex-direction: row;
                gap: 20px;
				
            }

            .tabla {
                border-collapse: collapse;
                width: 100%;
                /*border: 1px solid #ccc;*/
            }

            th, td {
                /*border: 1px solid #ccc;*/
                padding: 8px;
                text-align: left;
            }
		

 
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
			<div class="row tabla-contenedor">
				<?php 
					if(isset($datos_caja) && $datos_caja->num_rows() > 0 && isset($detalle_caja) && isset($detalle_caja_dolar)) {
						$caja = $datos_caja->row();
						$saldoCordoba = $detalle_caja["saldo_actual"];
						$saldoDolar = $detalle_caja_dolar["saldo_actual"];
						$aperturaCor = $caja->monto_apertura;
						$aperturaDol = $caja->monto_apertura_dolar;
						$cierreCor = $caja->monto_cierre;
						$cierreDol = $caja->monto_cierre_dolar;

						$faltanteCordoba = 0;
						$faltanteDolar = 0;
						$sobranteCordoba = 0;
						$sobranteDolar = 0;

						//$saldoCor = $saldoCordoba - $cierreCor;
						if($saldoCordoba > 0)
							$faltanteCordoba = $saldoCordoba;
						if($saldoCordoba < 0)
							$sobranteCordoba = $saldoCordoba * -1;
						
						//$saldoDol = $saldoDolar - $cierreDol;
						if($saldoDolar > 0)
							$faltanteDolar = $saldoDolar;
						if($saldoDolar < 0)
							$sobranteDolar = $saldoDolar * -1;
						

					}
				
				?>
						
			</div>
			<div class="row no-print">
				<div class="col-xs-12">
					<div class="neo-report-actions">
						<a href="javascript:history.back()" class="btn btn-default"><i class="fa fa-arrow-left"></i> Volver</a>
						<a href="#" onclick="window.print();return false;" class="btn btn-primary">Imprimir <i class="fa fa-print"></i></a>
					</div>
				</div>
			</div>
			<p class="text-left" >
            <img src="<?php echo $this->global_lib->get_branding()['document_logo_url']; ?>" alt="<?php echo $this->global_lib->get_branding()['company_trade_name']; ?>" style="width:100px">
       	 </p>
			<div class="row">
				<div class="col-xs-12">
					<h2 style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);" class="page-header"><?php if (isset($company_title) && !empty($company_title)) echo $company_title;
																														else echo '&nbsp;'; ?></h2>
					<h4>
						<?php echo "ARQUEO CIERRE DE CAJA"; ?>
						<small class="pull-right"><?php echo mlx_get_lang("Date"); ?>: <?php echo $myHelpers->global_lib->get_default_date('', time()); ?></small>
					</h4>
				</div><!-- /.col -->
			</div>
			<div class="row tabla-container">
				<div class="col-md-6">			
			
				<table class="table tabla">
					<thead>
						<tr>
							<th>Denominación</th>
							<th>Cantidad Lempiras</th>
							<th>Total Lempiras</th>						
						</tr>
					</thead>
					<?php if(isset($datosCor)){
						$row = $datosCor->row();
						$sumaCordoba = 0;
					?>
					<tbody>
						<tr>
							<?php
								$den = 1000;
								$cant = $row->deno_1000;
								$t = 0;
							?>
							<td>1000</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 500;
								$cant = $row->deno_500;
								$t = 0;
							?>
							<td>500</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 200;
								$cant = $row->deno_200;
								$t = 0;
							?>
							<td>200</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 100;
								$cant = $row->deno_100;
								$t = 0;
							?>
							<td>100</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 50;
								$cant = $row->deno_50;
								$t = 0;
							?>
							<td>50</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 20;
								$cant = $row->deno_20;
								$t = 0;
							?>
							<td>20</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 10;
								$cant = $row->deno_10;
								$t = 0;
							?>
							<td>10</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 5;
								$cant = $row->deno_5;
								$t = 0;
							?>
							<td>5</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 1;
								$cant = $row->deno_1;
								$t = 0;
							?>
							<td>1</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.50;
								$cant = $row->deno_0_5;
								$t = 0;
							?>
							<td>0.50</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.25;
								$cant = $row->deno_0_25;
								$t = 0;
							?>
							<td>0.25</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.10;
								$cant = $row->deno_0_10;
								$t = 0;
							?>
							<td>0.10</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.05;
								$cant = $row->deno_0_05;
								$t = 0;
							?>
							<td>0.05</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.01;
								$cant = $row->deno_0_01;
								$t = 0;
							?>
							<td>0.01</td>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaCordoba = $sumaCordoba + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
					
					<?php
						}?>
						</tbody>
						<tfoot>
						<tr>
							<th></th>
							<th></th>
							<th>
								<p>Total Efectivo: <?php echo $myHelpers->global_lib->moneyFormater($cierreCor); ?> </p>
								<p>Total Sobrantes: <?php echo $myHelpers->global_lib->moneyFormater($sobranteCordoba); ?></p>
								<p>Total Faltante: <?php echo  $myHelpers->global_lib->moneyFormater($faltanteCordoba); ?></p>
							</th>
						</tr>
					</tfoot>
					</table>
				</div>
				<div class="col-md-6">			
			
				<table class="table tabla">
					<thead>
						<tr>
							<th>Cantidad Dolares</th>
							<th>Total Dolares</th>						
						</tr>
					</thead>
					<?php if(isset($datosDol)){
						$row2 = $datosDol->row();
						$sumaDolar = 0;
					?>
					<tbody>
						<tr>
							<?php
								$den = 1000;
								$cant = $row2->deno_1000;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 500;
								$cant = $row2->deno_500;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 200;
								$cant = $row2->deno_200;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php

							//Dolares
								$den = 100;
								$cant = $row2->deno_100;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 50;
								$cant = $row2->deno_50;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 20;
								$cant = $row2->deno_20;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 10;
								$cant = $row2->deno_10;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 5;
								$cant = $row2->deno_5;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 1;
								$cant = $row2->deno_1;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.50;
								$cant = $row2->deno_0_5;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.25;
								$cant = $row2->deno_0_25;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.10;
								$cant = $row2->deno_0_10;
								$t = 0;
							?>
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.05;
								$cant = $row2->deno_0_05;
								$t = 0;
							?>
							
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
						<tr>
							<?php
								$den = 0.01;
								$cant = $row2->deno_0_01;
								$t = 0;
							?>
							
							<td><?php echo $cant;?></td>
							<td>
							<?php
								
								if( $cant > 0){
									$t = $den * $cant;
									$sumaDolar = $sumaDolar + $t;
								}
								echo $t;
							?>
						
							</td>
						</tr>
					
					<?php
						}?>
					</tbody>
					<tfoot>
						<tr>
							<th></th>
							<th>
								<p>Total Efectivo: <?php echo "$".$myHelpers->global_lib->moneyFormaterWithoutSymbol($cierreDol);//echo $myHelpers->global_lib->moneyFormater($sumaDolar); ?> </p>
								<p>Total Sobrantes: <?php echo "$".$myHelpers->global_lib->moneyFormaterWithoutSymbol($sobranteDolar); ?></p>
								<p>Total Faltante: <?php echo  "$".$myHelpers->global_lib->moneyFormaterWithoutSymbol($faltanteDolar); ?></p>
							</th>
						</tr>
						
					</tfoot>
					</table>
				</div>
						
			</div>

			
		</div>	

			<div class="row no-print">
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
