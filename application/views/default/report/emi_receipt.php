<?php
$branding = $this->global_lib->get_branding();
$hasLoan = isset($customer_loan_detail) && $customer_loan_detail->num_rows() > 0;
$loan = $hasLoan ? $customer_loan_detail->row() : null;
$payments = (isset($loan_payment_detail) && $loan_payment_detail->num_rows() > 0) ? $loan_payment_detail->result() : array();
$lastPayment = count($payments) > 0 ? $payments[0] : null;

$safeText = function ($value) {
	return html_escape((string) $value);
};
$money = function ($value) {
	return $this->global_lib->moneyFormater((float) $value);
};
$dateValue = function ($timestamp) use ($myHelpers) {
	if (empty($timestamp)) {
		return '-';
	}
	return $myHelpers->global_lib->get_default_date('', (int) $timestamp);
};
$toTimestamp = function ($value) {
	if (empty($value)) {
		return time();
	}
	if (is_numeric($value)) {
		return (int) $value;
	}
	$parsed = strtotime($value);
	return $parsed ? $parsed : time();
};

$customerName = $hasLoan ? ucfirst($loan->customer_name) : '';
$receiptNumber = $lastPayment && !empty($lastPayment->id_recibo) ? $lastPayment->id_recibo : '-';
$paymentTimestamp = $lastPayment ? $toTimestamp(!empty($lastPayment->hora) ? $lastPayment->hora : $lastPayment->payment_date) : time();
$cashierCode = '-';
$branchName = !empty($branding['company_trade_name']) ? $branding['company_trade_name'] : 'Sucursal';
$branchPhone = '';
$totalDeposited = 0;
$totalPenalty = 0;
$totalLatePenalty = 0;

foreach ($payments as $payment) {
	$totalDeposited += (float) $payment->deposit_amount;
	$totalPenalty += (float) $payment->penalty_deposited;
	$totalLatePenalty += (float) $payment->undeposite_penalty_deposited;
}

if ($lastPayment && !empty($lastPayment->user_id)) {
	$userQuery = $this->Common_model->commonQuery("select * from users where user_id = '" . (int) $lastPayment->user_id . "'");
	if ($userQuery->num_rows() > 0) {
		$userRow = $userQuery->row();
		$cashierCode = !empty($userRow->codigo) ? $userRow->codigo : $userRow->user_name;
		$branchId = !empty($userRow->id_sucursal) ? (int) $userRow->id_sucursal : 0;
		$branchQuery = $this->Common_model->commonQuery("select * from branch where id_sucursal = '" . $branchId . "'");
		if ($branchQuery->num_rows() > 0) {
			$branchRow = $branchQuery->row();
			$branchName = !empty($branchRow->nombre) ? $branchRow->nombre : $branchName;
			$branchPhone = !empty($branchRow->telefono) ? $branchRow->telefono : '';
		}
	}
}

$saldoActual = 0;
$saldoAnterior = 0;
$saldoPendiente = 0;
$diasAtraso = 0;
$cuotasAtrasadas = 0;
$fechaProximoPago = '-';
$fechaUltimoPago = '-';
$fechaAprobacion = '-';
$fechaVencimiento = '-';
$fechaDesembolso = '-';
$montoDesembolsado = 0;
$cuotaAsignada = 0;

if ($hasLoan) {
	$cuotaAsignada = max((float) $loan->casignada, 0.01);
	$saldoActual = max(0, (float) $loan->total_monto_pagar - (float) $loan->total_amount_deposite);
	$saldoAnterior = $saldoActual + $totalDeposited;
	$montoDesembolsado = (float) $loan->principal_amount;
	$fechaDesembolso = $dateValue(!empty($loan->fe_aprobacion) ? $loan->fe_aprobacion : $loan->loan_date);
	$fechaAprobacion = $dateValue(!empty($loan->fe_aprobacion) ? $loan->fe_aprobacion : $loan->entry_date);
	$fechaVencimiento = $dateValue($loan->fecha_vencimiento);

	$frecuencia = (int) $loan->frecuencia;
	if ($frecuencia === 1) {
		$paso = 1;
		$unidad = 'days';
		$diasCuota = 1;
		$fechaBase = !empty($loan->fecha_primer_cuota) ? (int) $loan->fecha_primer_cuota : (int) $loan->loan_date;
	} elseif ($frecuencia === 7) {
		$paso = 1;
		$unidad = 'week';
		$diasCuota = 7;
		$fechaBase = (int) $loan->loan_date;
	} elseif ($frecuencia === 15) {
		$paso = 2;
		$unidad = 'week';
		$diasCuota = 14;
		$fechaBase = (int) $loan->loan_date;
	} else {
		$paso = 4;
		$unidad = 'week';
		$diasCuota = 28;
		$fechaBase = (int) $loan->loan_date;
	}

	$cuotasPagadas = (float) $loan->total_amount_deposite / $cuotaAsignada;
	$siguienteCuota = (floor($cuotasPagadas) <= 0 ? 1 : floor($cuotasPagadas) + 1) * $paso;
	$proximoTimestamp = strtotime('+' . $siguienteCuota . ' ' . $unidad, $fechaBase);
	$diasTranscurridos = max(0, floor((time() - $fechaBase) / 86400));
	$cuotasEsperadas = floor($diasTranscurridos / $diasCuota);
	$cuotasAtrasadas = max(0, $cuotasEsperadas - $cuotasPagadas);
	$diasAtraso = max(0, floor((time() - $proximoTimestamp) / 86400));

	if ((int) $loan->fecha_vencimiento < time()) {
		$saldoPendiente = $saldoActual;
	} else {
		$saldoPendiente = max(0, $cuotasAtrasadas * $cuotaAsignada);
	}

	if ($saldoActual <= 0) {
		$diasAtraso = 0;
		$cuotasAtrasadas = 0;
		$saldoPendiente = 0;
	}

	if ($saldoPendiente > 0) {
		$fechaProximoPago = $dateValue(strtotime('+1 days', time()));
	} else {
		$fechaProximoPago = $dateValue($proximoTimestamp);
	}

	$this->Common_model->commonUpdate(
		'loans',
		array('fe_prox_pago' => $this->global_lib->get_timestamp_from_date($fechaProximoPago)),
		'loan_id',
		$loan->loan_id
	);

	$lastPaymentQuery = $this->Common_model->commonQuery("select payment_date from loan_payments where loan_id = '" . (int) $loan->loan_id . "' order by payment_id desc limit 1");
	if ($lastPaymentQuery->num_rows() > 0) {
		$fechaUltimoPago = $dateValue($lastPaymentQuery->row()->payment_date);
	}
}

$grandTotal = $totalDeposited + $totalPenalty + $totalLatePenalty;
$paper = isset($_GET['paper']) && $_GET['paper'] === '58' ? 'receipt-58' : 'receipt-80';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Recibo de pago | <?php echo $safeText($branding['company_trade_name']); ?></title>
	<?php echo link_tag($branding['company_favicon_url'], 'shortcut icon', 'image/ico'); ?>
	<style>
		:root {
			--ink: #111827;
			--muted: #64748b;
			--line: #d7dde5;
			--accent: #0f766e;
			--paper-width: 80mm;
		}

		* {
			box-sizing: border-box;
		}

		body {
			background: #eef2f7;
			color: var(--ink);
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
			line-height: 1.35;
			margin: 0;
			padding: 18px;
		}

		body.receipt-58 {
			--paper-width: 58mm;
			font-size: 11px;
		}

		.receipt-toolbar {
			align-items: center;
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
			justify-content: center;
			margin: 0 auto 14px;
			max-width: 720px;
		}

		.receipt-toolbar button,
		.receipt-toolbar a {
			background: #fff;
			border: 1px solid #cbd5e1;
			border-radius: 8px;
			color: #0f172a;
			cursor: pointer;
			font-size: 13px;
			font-weight: 700;
			padding: 9px 12px;
			text-decoration: none;
		}

		.receipt-toolbar .primary {
			background: var(--accent);
			border-color: var(--accent);
			color: #fff;
		}

		.receipt-paper {
			background: #fff;
			border-radius: 8px;
			box-shadow: 0 18px 50px rgba(15, 23, 42, .12);
			margin: 0 auto;
			max-width: 100%;
			padding: 4mm;
			width: var(--paper-width);
		}

		.receipt-logo {
			display: block;
			margin: 0 auto 6px;
			max-height: 18mm;
			max-width: 34mm;
			object-fit: contain;
		}

		.center {
			text-align: center;
		}

		.title {
			font-size: 14px;
			font-weight: 800;
			letter-spacing: 0;
			margin: 2px 0;
			text-transform: uppercase;
		}

		.subtitle {
			color: var(--muted);
			font-size: 11px;
			margin: 0;
		}

		.divider {
			border-top: 1px dashed #94a3b8;
			margin: 9px 0;
		}

		.row {
			align-items: flex-start;
			display: flex;
			gap: 8px;
			justify-content: space-between;
			margin: 4px 0;
		}

		.row span:first-child {
			color: var(--muted);
		}

		.row strong,
		.amount {
			font-weight: 800;
			text-align: right;
		}

		.client-name {
			font-size: 13px;
			font-weight: 800;
			margin-top: 3px;
			text-transform: uppercase;
			word-break: break-word;
		}

		.total-box {
			background: #ecfdf5;
			border: 1px solid #99f6e4;
			border-radius: 6px;
			margin: 9px 0;
			padding: 7px;
		}

		.total-box .row {
			margin: 0;
		}

		.total-box span,
		.total-box strong {
			color: #064e3b !important;
			font-size: 15px;
		}

		.signature {
			margin-top: 16px;
			text-align: center;
		}

		.signature-line {
			border-top: 1px solid #111827;
			margin: 22px auto 4px;
			width: 75%;
		}

		.thanks {
			font-size: 11px;
			margin: 10px 0 0;
		}

		.empty {
			background: #fff7ed;
			border: 1px solid #fed7aa;
			border-radius: 8px;
			color: #9a3412;
			margin: 0 auto;
			max-width: 520px;
			padding: 16px;
			text-align: center;
		}

		@media print {
			@page {
				margin: 2mm;
				size: auto;
			}

			body {
				background: #fff;
				font-family: Arial, Helvetica, sans-serif;
				margin: 0;
				padding: 0;
			}

			.no-print {
				display: none !important;
			}

			.receipt-paper {
				border-radius: 0;
				box-shadow: none;
				margin: 0;
				padding: 0;
				width: 100%;
			}
		}
	</style>
</head>
<body class="<?php echo $paper; ?>">
	<div class="receipt-toolbar no-print">
		<button type="button" onclick="setPaper('58')">58 mm</button>
		<button type="button" onclick="setPaper('80')">80 mm</button>
		<button type="button" class="primary" onclick="window.print()">Imprimir</button>
		<button type="button" onclick="goBack()">Volver</button>
		<a href="<?php echo site_url(array('ploan', 'pagar_cuota')); ?>">Registrar pago</a>
	</div>

	<?php if (!$hasLoan) { ?>
		<div class="empty">No se encontro informacion para este recibo.</div>
	<?php } else { ?>
		<main class="receipt-paper">
			<header class="center">
				<?php if (!empty($branding['document_logo_url'])) { ?>
					<img class="receipt-logo" src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $safeText($branding['company_trade_name']); ?>">
				<?php } ?>
				<div class="title"><?php echo $safeText($branchName); ?></div>
				<?php if (!empty($branchPhone)) { ?>
					<p class="subtitle">Tel. <?php echo $safeText($branchPhone); ?></p>
				<?php } ?>
				<p class="subtitle">Recibo de pago</p>
			</header>

			<div class="divider"></div>

			<section>
				<div class="row"><span>Fecha</span><strong><?php echo date('d/m/Y', $paymentTimestamp); ?></strong></div>
				<div class="row"><span>Hora</span><strong><?php echo date('h:i a', $paymentTimestamp); ?></strong></div>
				<div class="row"><span>Recibo</span><strong><?php echo $safeText($receiptNumber); ?></strong></div>
				<div class="row"><span>Cajero/Gestor</span><strong><?php echo $safeText($cashierCode); ?></strong></div>
				<div class="row"><span>Prestamo</span><strong><?php echo $safeText($loan->ciclo); ?></strong></div>
			</section>

			<div class="divider"></div>

			<section>
				<span class="subtitle">Cliente</span>
				<div class="client-name"><?php echo $safeText($customerName); ?></div>
				<div class="row"><span>Cuenta</span><strong><?php echo $safeText($loan->customer_acc_no); ?></strong></div>
				<div class="row"><span>Identificacion</span><strong><?php echo $safeText($loan->num_identificacion); ?></strong></div>
			</section>

			<div class="total-box">
				<div class="row"><span>Total pagado</span><strong><?php echo $money($grandTotal); ?></strong></div>
			</div>

			<section>
				<div class="row"><span>Cuota recibida</span><strong><?php echo $money($totalDeposited); ?></strong></div>
				<?php if ($totalPenalty > 0) { ?>
					<div class="row"><span>Mora recibida</span><strong><?php echo $money($totalPenalty); ?></strong></div>
				<?php } ?>
				<?php if ($totalLatePenalty > 0) { ?>
					<div class="row"><span>Mora atrasada</span><strong><?php echo $money($totalLatePenalty); ?></strong></div>
				<?php } ?>
			</section>

			<div class="divider"></div>

			<section>
				<div class="row"><span>Saldo anterior</span><strong><?php echo $money($saldoAnterior); ?></strong></div>
				<div class="row"><span>Saldo actual</span><strong><?php echo $money($saldoActual); ?></strong></div>
				<div class="row"><span>Saldo pendiente</span><strong><?php echo $money(max(0, $saldoPendiente)); ?></strong></div>
				<div class="row"><span>Dias atraso</span><strong><?php echo $safeText($diasAtraso); ?></strong></div>
				<div class="row"><span>Cuotas atrasadas</span><strong><?php echo $safeText($this->global_lib->moneyFormaterWithoutSymbol($cuotasAtrasadas)); ?></strong></div>
			</section>

			<div class="divider"></div>

			<section>
				<div class="row"><span>Desembolso</span><strong><?php echo $fechaDesembolso; ?></strong></div>
				<div class="row"><span>Vencimiento</span><strong><?php echo $fechaVencimiento; ?></strong></div>
				<div class="row"><span>Monto desemb.</span><strong><?php echo $money($montoDesembolsado); ?></strong></div>
				<div class="row"><span>Proximo pago</span><strong><?php echo $fechaProximoPago; ?></strong></div>
				<div class="row"><span>Ultimo pago</span><strong><?php echo $fechaUltimoPago; ?></strong></div>
				<div class="row"><span>Aprobado</span><strong><?php echo $fechaAprobacion; ?></strong></div>
			</section>

			<div class="signature">
				<div class="signature-line"></div>
				<div>Firma del depositante</div>
				<p class="thanks">Gracias por su pago. Agradecemos mantener su cuenta al dia.</p>
			</div>
		</main>
	<?php } ?>

	<script>
		function setPaper(size) {
			document.body.classList.remove('receipt-58', 'receipt-80');
			document.body.classList.add(size === '58' ? 'receipt-58' : 'receipt-80');
		}

		function goBack() {
			if (window.history.length > 1) {
				window.history.back();
				return;
			}
			window.location.href = <?php echo json_encode(site_url(array('ploan', 'pagar_cuota'))); ?>;
		}

		window.addEventListener('load', function () {
			setTimeout(function () {
				window.print();
			}, 350);
		});
	</script>
</body>
</html>
