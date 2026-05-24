<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>

<?php
$customer = (isset($customer_detail) && $customer_detail->num_rows() > 0) ? $customer_detail->row() : null;
$loans = (isset($customer_loan_detail) && $customer_loan_detail->num_rows() > 0) ? $customer_loan_detail->result() : array();
$payments = (isset($loan_payment_detail) && $loan_payment_detail->num_rows() > 0) ? $loan_payment_detail->result() : array();
$CI = &get_instance();
$globalLib = $CI->global_lib;

$money = function ($amount) use ($globalLib) {
	return $globalLib->moneyFormater((float) $amount);
};
$parseDateValue = function ($value) use ($globalLib) {
	$value = trim((string) $value);
	if ($value === '' || $value === '0') {
		return 0;
	}
	if (is_numeric($value)) {
		return (int) $value;
	}
	$timestamp = $globalLib->get_timestamp_from_date($value);
	if (!empty($timestamp)) {
		return (int) $timestamp;
	}
	$timestamp = strtotime($value);
	return $timestamp ? $timestamp : 0;
};
$dateValue = function ($value) use ($globalLib, $parseDateValue) {
	$timestamp = $parseDateValue($value);
	return $timestamp > 0 ? $globalLib->get_default_date('', $timestamp) : '-';
};
$loanSummary = function ($loan) use ($parseDateValue) {
	$total = (float) $loan->total_monto_pagar;
	$paid = (float) $loan->total_amount_deposite;
	$quota = max((float) $loan->casignada, 0.01);
	$balance = max(0, $total - $paid);
	$dueDate = $parseDateValue($loan->fecha_vencimiento);
	$paidInstallments = $paid / $quota;
	$remainingInstallments = max(0, $balance / $quota);
	$status = $balance <= 0 ? 'Cancelado' : (($dueDate > 0 && $dueDate < time()) ? 'Vencido' : 'Activo');

	$nextPayment = $parseDateValue($loan->fe_prox_pago);
	if ($nextPayment <= 0) {
		$nextPayment = $parseDateValue($loan->fecha_primer_cuota);
	}

	return array(
		'principal' => (float) $loan->principal_amount,
		'balance' => $balance,
		'paid_installments' => $paidInstallments,
		'remaining_installments' => $remainingInstallments,
		'next_payment_date' => $nextPayment,
		'status' => $status,
	);
};
$safe = function ($value) {
	return html_escape((string) $value);
};
$field = function ($row, $name, $fallback = '-') {
	if (is_object($row) && isset($row->$name) && $row->$name !== '') {
		return $row->$name;
	}
	return $fallback;
};

$totalPrestado = 0;
$saldoActual = 0;
$saldoVencido = 0;
$prestamosActivos = 0;
$prestamosCancelados = 0;
$prestamosVencidos = 0;

foreach ($loans as $loan) {
	$resumenPrestamo = $loanSummary($loan);
	$totalPrestado += $resumenPrestamo['principal'];
	$saldoActual += $resumenPrestamo['balance'];
	if ($resumenPrestamo['status'] !== 'Cancelado') {
		$prestamosActivos++;
	} else {
		$prestamosCancelados++;
	}
	if ($resumenPrestamo['status'] === 'Vencido') {
		$prestamosVencidos++;
		$saldoVencido += $resumenPrestamo['balance'];
	}
}

$totalPagado = 0;
$totalMora = 0;
$ultimoPago = null;
foreach ($payments as $payment) {
	$totalPagado += (float) $payment->deposit_amount;
	$totalMora += (float) $payment->penalty_deposited + (float) $payment->undeposite_penalty_deposited;
	if ($ultimoPago === null) {
		$ultimoPago = $payment;
	}
}

$comportamiento = 'Sin historial suficiente';
if (count($payments) > 0 && $prestamosVencidos === 0 && $saldoVencido <= 0) {
	$comportamiento = 'Al dia';
} elseif ($prestamosVencidos > 0) {
	$comportamiento = 'Revisar atrasos';
} elseif ($prestamosActivos > 0) {
	$comportamiento = 'En seguimiento';
}
?>

<div class="content-wrapper neo-client-profile">
	<section class="content-header">
		<h1>Perfil del Cliente</h1>
	</section>

	<section class="content">
		<?php if (!$customer) { ?>
			<div class="alert alert-warning">No se encontro informacion para este cliente.</div>
		<?php } else { ?>
			<div class="neo-profile-hero">
				<div>
					<span class="neo-profile-label">Cliente</span>
					<h2><?php echo $safe($customer->customer_name); ?></h2>
					<p><?php echo $safe($field($customer, 'act_economica')); ?> - <?php echo $safe($field($customer, 'customer_mobile')); ?></p>
				</div>
				<div class="neo-profile-actions no-print">
					<a class="btn btn-default" href="javascript:history.back()"><i class="fa fa-arrow-left"></i> Volver</a>
					<a class="btn btn-primary" href="<?php echo site_url(array('customer', 'edit', $myHelpers->EncryptClientId($customer->customer_ID))); ?>"><i class="fa fa-pencil"></i> Editar</a>
					<a class="btn btn-success" href="<?php echo site_url(array('ploan', 'historial', $myHelpers->EncryptClientId($customer->customer_ID))); ?>"><i class="fa fa-history"></i> Historial</a>
				</div>
			</div>

			<div class="neo-profile-grid">
				<div class="neo-profile-card">
					<span>Total prestado</span>
					<strong><?php echo $money($totalPrestado); ?></strong>
				</div>
				<div class="neo-profile-card">
					<span>Total pagado</span>
					<strong><?php echo $money($totalPagado); ?></strong>
				</div>
				<div class="neo-profile-card">
					<span>Saldo actual</span>
					<strong><?php echo $money($saldoActual); ?></strong>
				</div>
				<div class="neo-profile-card">
					<span>Comportamiento</span>
					<strong><?php echo $safe($comportamiento); ?></strong>
				</div>
			</div>

			<div class="row">
				<div class="col-md-4">
					<div class="box box-primary neo-profile-panel">
						<div class="box-header with-border">
							<h3 class="box-title">Informacion</h3>
						</div>
						<div class="box-body">
							<div class="neo-info-row"><span>No. cliente</span><strong><?php echo $safe($field($customer, 'customer_ID')); ?></strong></div>
							<div class="neo-info-row"><span>Identificacion</span><strong><?php echo $safe($field($customer, 'num_identificacion')); ?></strong></div>
							<div class="neo-info-row"><span>Telefono</span><strong><?php echo $safe($field($customer, 'customer_mobile')); ?></strong></div>
							<div class="neo-info-row"><span>Direccion</span><strong><?php echo $safe($field($customer, 'customer_address')); ?></strong></div>
							<div class="neo-info-row"><span>Negocio</span><strong><?php echo $safe($field($customer, 'direccion_neg')); ?></strong></div>
							<div class="neo-info-row"><span>Barrio/Zona</span><strong><?php echo $safe(trim($field($customer, 'barrio', '') . ' ' . $field($customer, 'zona', '')) ?: '-'); ?></strong></div>
							<div class="neo-info-row"><span>Estado</span><strong><?php echo $safe(mlx_get_lang($field($customer, 'current_status', $field($customer, 'estado_cte')))); ?></strong></div>
						</div>
					</div>

					<div class="box box-primary neo-profile-panel">
						<div class="box-header with-border">
							<h3 class="box-title">Resumen</h3>
						</div>
						<div class="box-body">
							<div class="neo-info-row"><span>Prestamos</span><strong><?php echo count($loans); ?></strong></div>
							<div class="neo-info-row"><span>Activos</span><strong><?php echo $prestamosActivos; ?></strong></div>
							<div class="neo-info-row"><span>Cancelados</span><strong><?php echo $prestamosCancelados; ?></strong></div>
							<div class="neo-info-row"><span>Vencidos</span><strong><?php echo $prestamosVencidos; ?></strong></div>
							<div class="neo-info-row"><span>Saldo vencido</span><strong><?php echo $money($saldoVencido); ?></strong></div>
							<div class="neo-info-row"><span>Mora pagada</span><strong><?php echo $money($totalMora); ?></strong></div>
							<div class="neo-info-row"><span>Ultimo pago</span><strong><?php echo $ultimoPago ? $dateValue($ultimoPago->payment_date) : '-'; ?></strong></div>
						</div>
					</div>
				</div>

				<div class="col-md-8">
					<div class="box box-primary neo-profile-panel">
						<div class="box-header with-border">
							<h3 class="box-title">Prestamos</h3>
						</div>
						<div class="box-body table-responsive">
							<table class="table table-hover">
								<thead>
									<tr>
										<th>Ciclo</th>
										<th>Desembolso</th>
										<th>Vence</th>
										<th>Monto</th>
										<th>Detalle cuota</th>
										<th>Proximo pago</th>
										<th>Saldo</th>
										<th>Estado</th>
									</tr>
								</thead>
								<tbody>
									<?php if (count($loans) === 0) { ?>
										<tr><td colspan="8">Sin prestamos registrados.</td></tr>
									<?php } ?>
									<?php foreach ($loans as $loan) {
										$resumenPrestamo = $loanSummary($loan);
										$estado = $resumenPrestamo['status'];
									?>
										<tr>
											<td><?php echo $safe($loan->ciclo); ?></td>
											<td><?php echo $dateValue(!empty($loan->fe_aprobacion) ? $loan->fe_aprobacion : $loan->loan_date); ?></td>
											<td><?php echo $dateValue($loan->fecha_vencimiento); ?></td>
											<td><?php echo $money($loan->principal_amount); ?></td>
											<td>
												<strong><?php echo $money($loan->casignada); ?></strong><br>
												<small><?php echo $safe($globalLib->moneyFormaterWithoutSymbol($resumenPrestamo['paid_installments'])); ?> pagadas / <?php echo $safe($globalLib->moneyFormaterWithoutSymbol($resumenPrestamo['remaining_installments'])); ?> pendientes</small>
											</td>
											<td><?php echo $dateValue($resumenPrestamo['next_payment_date']); ?></td>
											<td><?php echo $money($resumenPrestamo['balance']); ?></td>
											<td><span class="neo-status-pill neo-status-<?php echo strtolower($estado); ?>"><?php echo $estado; ?></span></td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
					</div>

					<div class="box box-primary neo-profile-panel">
						<div class="box-header with-border">
							<h3 class="box-title">Pagos recientes</h3>
						</div>
						<div class="box-body table-responsive">
							<table class="table table-hover">
								<thead>
									<tr>
										<th>Fecha</th>
										<th>Recibo</th>
										<th>Prestamo</th>
										<th>Pago</th>
										<th>Mora</th>
										<th>Gestor</th>
									</tr>
								</thead>
								<tbody>
									<?php if (count($payments) === 0) { ?>
										<tr><td colspan="6">Sin pagos registrados.</td></tr>
									<?php } ?>
									<?php foreach (array_slice($payments, 0, 12) as $payment) { ?>
										<tr>
											<td><?php echo $dateValue($payment->payment_date); ?></td>
											<td><?php echo $safe($payment->id_recibo); ?></td>
											<td><?php echo $safe($payment->ciclo); ?></td>
											<td><?php echo $money($payment->deposit_amount); ?></td>
											<td><?php echo $money((float) $payment->penalty_deposited + (float) $payment->undeposite_penalty_deposited); ?></td>
											<td><?php echo $safe($payment->gestor_codigo); ?></td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		<?php } ?>
	</section>
</div>
