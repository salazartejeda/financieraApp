<style type="text/css">
	

	@media print {
		.off_cus_copy_text {
			color: red;
		}

		.content-wrapper {
			width: 100%;
			font-size: 75%;
		}

		p {
			margin-bottom: 0px;
		}

		h3 {
			font-size: 100%;
		}

		.block_footer {
			margin-bottom: 1px;
			padding-bottom: 1px;
		}

		.invoice {
			margin: auto;
			width: 100%;
		}

		.fecha {
			font-size: 9px;
		}
		div table {
			font-size: 75%;
		}
	}
</style>
<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>



<?php
$cedula = '';
$nombre = '';
if ($detalle_cliente->num_rows() > 0) {
	$row = $detalle_cliente->row();
	$cedula = $row->num_identificacion;
	$nombre = $row->customer_name;
}
?>
<?php

if (!isset($page_header)) $page_header = 'Cliente: '.$nombre;
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<!-- <h1> <?php echo mlx_get_lang("Invoice"); ?> </h1>-->
		<!--<h1>Estado de Cuenta</h1>-->
	</section>

	<!-- Main content -->
	<section class="content">
		<div class="invoice">
			<!-- title row -->
			<div class="row">
				<div class="col-xs-12">
					<h2 style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);" class="page-header"><?php if (isset($company_title) && !empty($company_title)) echo $company_title;
																														else echo '&nbsp;'; ?></h2>

					<h5 class="page-header">
						<?php echo $page_header; ?>
						<small class="pull-right"><?php echo mlx_get_lang("Date"); ?>: <?php echo $myHelpers->global_lib->get_default_date('', time()); ?></small>
					</h5>
				</div><!-- /.col -->
			</div>
			<!-- info row -->
			<div class="row invoice-info">	
			<!-- Table row -->
			<div class="row">
				<div class="box-body content-box table-responsive">
					<table class="table table-bordered table-hover">
						<thead>
							<tr>
								<th>No.</th>
								<th>Desembolsado</th>
								<th>F. Aprobacion</th>
								<th>F. Cancelacion</th>
								<th>Frecuencia</th>
								<th>Plazo</th>
								<th>Tasa</th>
								<th>Recuperacion</th>
								<th>Dias mora %</th>
							</tr>
						</thead>
						<tbody>
			<?php   
			$dateValue = function ($value) use ($myHelpers) {
				$value = trim((string) $value);
				if ($value === '' || $value === '0') {
					return '-';
				}
				$timestamp = is_numeric($value) ? (int) $value : strtotime($value);
				return $timestamp ? $myHelpers->global_lib->get_default_date('', $timestamp) : '-';
			};
			$rc = isset($historial_loans) ? $historial_loans : $myHelpers->Common_model->commonQuery("select l.* from loans l inner join customers cst on cst.customer_ID=l.customer_ID where cst.num_identificacion = '$cedula'");
					if ($rc->num_rows() > 0) {
						$contador = 0;
						$total_desembolsado = 0;
				        foreach ($rc->result() as $fila) {
							$contador++;
							$total_desembolsado = $total_desembolsado + $fila->principal_amount;
							if ($fila->frecuencia == 7){$frecuencia = 'Semanal'; $dias = 7; $fpago = 1;}								
							elseif ($fila->frecuencia == 15){$frecuencia = 'Quincenal'; $dias = 14;$fpago = 2;}								
							elseif ($fila->frecuencia == 30){$frecuencia = 'Mensual'; $dias = 30; $fpago = 4;}								
							elseif ($fila->frecuencia == 1){$frecuencia = 'Diario';$dias = 1;$fpago = 0;}
							else{$frecuencia = 'Mensual';$dias = 30;$fpago = 4;}

								$proximoPago = !empty($fila->fe_prox_pago) ? (int) $fila->fe_prox_pago : (int) $fila->fecha_primer_cuota;
								$saldo = max(0, (float) $fila->total_monto_pagar - (float) $fila->total_amount_deposite);
								$diasatraso = ($saldo > 0 && $proximoPago > 0) ? max(0, (int) floor((time() - $proximoPago) / 86400)) : 0;
								if($diasatraso <= 0) 
									$txt = '<span class="label label-default">Normal</span>';
								if($diasatraso >= 1 && $diasatraso <=30) 
									$txt = '<span class="label label-success">Arreglo de pago</span>';
								if($diasatraso >= 31 && $diasatraso <= 90) 
									$txt = '<span class="label label-info">Cobro Administrativo</span>';
								if($diasatraso >= 91 && $diasatraso <= 300)
									$txt = '<span class="label label-warning">Cobro Extra Judicial</span>';
								if($diasatraso >= 301)
								    $txt = '<span class="label label-danger">Saneado</span>';
								
							?>
							<tr>
								<td><?= $contador ?></td>
								<td><?= $myHelpers->global_lib->moneyFormaterWithoutSymbol($fila->principal_amount) ?></td>
								<td><?= $dateValue($fila->fe_aprobacion ?: $fila->loan_date) ?></td>
								<td><?php if ($fila->fecha_cancelacion == 0) echo 'Activo'; else echo $dateValue($fila->fecha_cancelacion); ?></td>
								<td><?= $frecuencia ?></td>
								<td><?= $fila->time_periods ?></td>
								<td><?= $fila->interest_rate ?></td>
								<td><?= $txt ?></td>
								<td><?= $diasatraso ?></td>
							</tr>
			<?php       }?>
							<tfoot>
							<tr>						
								<th></th>
								<th><?= $myHelpers->global_lib->moneyFormaterWithoutSymbol($total_desembolsado) ?></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
							</tr>
						</tfoot>
			<?php   }?>
						</tbody>
					</table>
				</div><!-- /.col -->
			</div><!-- /.row -->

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
								<?php if (isset($company_email) && !empty($company_email))
									echo 'Email : ' . $company_email; ?>
							</span>
						</p>
					<?php } ?>
				</div><!-- /.col -->

			</div><!-- /.row -->

			<!-- this row will not appear when printing -->
			<div class="row no-print">
				<div class="col-xs-12">
					<a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right">Print <i class="fa fa-print"></i> </a>

				</div>
			</div>
		</div>
	</section>
</div>
