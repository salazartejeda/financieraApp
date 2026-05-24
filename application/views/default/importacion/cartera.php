<?php $this->load->view("default/sidebar-left"); ?>

<?php
$preview = isset($preview) && is_array($preview) ? $preview : null;
$has_errors = $preview && !empty($preview['errors']);
$rows = $preview && !empty($preview['rows']) ? $preview['rows'] : array();
$totals = $preview && !empty($preview['totals']) ? $preview['totals'] : array();
$money = function($value) {
	return number_format((float) $value, 2, '.', ',');
};
$date = function($value) {
	return !empty($value) ? date('d/m/Y', (int) $value) : '';
};
?>

<div class="content-wrapper neo-import-page">
	<section class="content-header">
		<h1><?php echo $page_title; ?></h1>
	</section>

	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-body">
						<div class="neo-import-hero">
							<div>
								<span class="neo-import-kicker">Implementacion inicial</span>
								<h2>Cargar cartera activa desde Excel</h2>
								<p>Suba los clientes y prestamos que ya existen antes de empezar a operar en el sistema. Primero se revisa la informacion y despues se guarda.</p>
							</div>
							<div class="neo-import-actions">
								<a class="btn btn-default" href="<?php echo site_url(array('importacion','plantilla_cartera')); ?>">
									<i class="fa fa-download"></i> Descargar plantilla
								</a>
								<?php if ($preview) { ?>
									<a class="btn btn-link" href="<?php echo site_url(array('importacion','limpiar_cartera')); ?>">Limpiar vista previa</a>
								<?php } ?>
							</div>
						</div>

						<?php echo form_open_multipart('importacion/previsualizar_cartera', array('class' => 'neo-import-upload')); ?>
							<div class="neo-file-zone">
								<i class="fa fa-file-excel-o"></i>
								<div>
									<label for="cartera_file">Archivo de cartera</label>
									<p>Formato aceptado: .xlsx o .csv. Use la plantilla para evitar errores.</p>
								</div>
								<input type="file" name="cartera_file" id="cartera_file" accept=".xlsx,.csv" required>
							</div>
							<button type="submit" class="btn btn-primary">
								<i class="fa fa-search"></i> Revisar archivo
							</button>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>

		<?php if ($preview) { ?>
			<div class="row">
				<div class="col-md-3 col-sm-6">
					<div class="neo-import-stat">
						<span>Clientes</span>
						<strong><?php echo (int) $totals['clientes']; ?></strong>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="neo-import-stat">
						<span>Monto desembolsado</span>
						<strong><?php echo $money($totals['monto_desembolsado']); ?></strong>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="neo-import-stat">
						<span>Total pagado</span>
						<strong><?php echo $money($totals['total_pagado']); ?></strong>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="neo-import-stat">
						<span>Saldo pendiente</span>
						<strong><?php echo $money($totals['saldo_pendiente']); ?></strong>
					</div>
				</div>
			</div>

			<?php if ($has_errors) { ?>
				<div class="box box-danger">
					<div class="box-header with-border">
						<h3 class="box-title">Datos por corregir</h3>
					</div>
					<div class="box-body">
						<ul class="neo-import-errors">
							<?php foreach ($preview['errors'] as $error) { ?>
								<li><?php echo htmlspecialchars($error); ?></li>
							<?php } ?>
						</ul>
					</div>
				</div>
			<?php } ?>

			<div class="box box-success">
				<div class="box-header with-border">
					<h3 class="box-title">Vista previa</h3>
					<div class="box-tools">
						<?php if (!$has_errors && count($rows) > 0) { ?>
							<?php echo form_open('importacion/guardar_cartera', array('style' => 'display:inline;', 'onsubmit' => "return confirm('Esta accion guardara la cartera inicial. Desea continuar?');")); ?>
							<button type="submit" class="btn btn-success">
								<i class="fa fa-check"></i> Guardar cartera
							</button>
							<?php echo form_close(); ?>
						<?php } ?>
					</div>
				</div>
				<div class="box-body table-responsive">
					<table class="table table-striped table-hover">
						<thead>
							<tr>
								<th>Linea</th>
								<th>Identificacion</th>
								<th>Cliente</th>
								<th>Gestor</th>
								<th>Frecuencia</th>
								<th>Monto</th>
								<th>Pagado</th>
								<th>Saldo</th>
								<th>Proximo pago</th>
								<th>Estado</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach (array_slice($rows, 0, 50) as $row) { ?>
								<tr class="<?php echo !empty($row['errores']) ? 'danger' : ''; ?>">
									<td><?php echo (int) $row['linea']; ?></td>
									<td><?php echo htmlspecialchars($row['identificacion']); ?></td>
									<td><?php echo htmlspecialchars(trim($row['nombres'].' '.$row['apellidos'])); ?></td>
									<td><?php echo htmlspecialchars($row['gestor_codigo']); ?></td>
									<td><?php echo (int) $row['frecuencia']; ?></td>
									<td><?php echo $money($row['monto_desembolsado']); ?></td>
									<td><?php echo $money($row['total_pagado']); ?></td>
									<td><?php echo $money($row['saldo_pendiente']); ?></td>
									<td><?php echo $date($row['proximo_pago']); ?></td>
									<td><?php echo !empty($row['errores']) ? 'Con errores' : 'Listo'; ?></td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
					<?php if (count($rows) > 50) { ?>
						<p class="text-muted">Se muestran las primeras 50 filas. Al guardar se procesa toda la vista previa validada.</p>
					<?php } ?>
				</div>
			</div>
		<?php } ?>
	</section>
</div>

<style>
.neo-import-page .box { border-radius: 8px; border-top: 0; box-shadow: 0 12px 30px rgba(15,23,42,.06); }
.neo-import-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
.neo-import-kicker { color: #0f766e; font-weight: 700; text-transform: uppercase; font-size: 12px; letter-spacing: .04em; }
.neo-import-hero h2 { margin: 6px 0; font-weight: 800; color: #0f172a; }
.neo-import-hero p { margin: 0; color: #64748b; max-width: 680px; }
.neo-import-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.neo-import-upload { display: flex; align-items: center; gap: 14px; margin-top: 22px; flex-wrap: wrap; }
.neo-file-zone { display: flex; align-items: center; gap: 14px; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 16px; min-width: min(100%, 560px); background: #f8fafc; }
.neo-file-zone i { font-size: 28px; color: #0f766e; }
.neo-file-zone label { display: block; margin: 0; font-weight: 800; color: #0f172a; }
.neo-file-zone p { margin: 2px 0 8px; color: #64748b; }
.neo-file-zone input { max-width: 100%; }
.neo-import-stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 16px; min-height: 88px; }
.neo-import-stat span { color: #64748b; font-weight: 700; display: block; }
.neo-import-stat strong { display: block; margin-top: 8px; color: #0f172a; font-size: 22px; }
.neo-import-errors { margin: 0; padding-left: 18px; }
.neo-import-errors li { margin-bottom: 6px; }
@media (max-width: 767px) {
	.neo-import-hero { align-items: flex-start; flex-direction: column; }
	.neo-import-upload { align-items: stretch; flex-direction: column; }
	.neo-import-upload .btn { width: 100%; }
}
</style>
