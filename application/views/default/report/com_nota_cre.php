<?php
$branding = $this->global_lib->get_branding();
$loan = (isset($customer_loan_detail) && $customer_loan_detail->num_rows() > 0) ? $customer_loan_detail->row() : null;
$payments = (isset($loan_payment_detail) && $loan_payment_detail->num_rows() > 0) ? $loan_payment_detail->result() : array();
$firstPayment = count($payments) > 0 ? $payments[0] : null;

$safeText = function ($value) {
	return html_escape((string) $value);
};
$moneyPlain = function ($value) {
	return $this->global_lib->moneyFormaterWithoutSymbol((float) $value);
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

$customerName = $loan ? ucfirst($loan->customer_name) : '-';
$identification = $loan && !empty($loan->num_identificacion) ? $loan->num_identificacion : '-';
$accountNo = $loan && !empty($loan->customer_acc_no) ? $loan->customer_acc_no : '-';
$receiptNo = $firstPayment && !empty($firstPayment->id_recibo) ? $firstPayment->id_recibo : '-';
$paymentTimestamp = $firstPayment ? $toTimestamp(!empty($firstPayment->hora) ? $firstPayment->hora : $firstPayment->payment_date) : time();
$cashierCode = '-';
$branchName = !empty($branding['company_trade_name']) ? $branding['company_trade_name'] : 'Sucursal';
$branchPhone = '';
$comment = '';
$totalDeposited = 0;
$totalPrincipal = 0;
$totalInterest = 0;
$totalSlip = 0;
$totalInsurance = 0;
$totalPenalty = 0;
$totalLatePenalty = 0;

foreach ($payments as $payment) {
	$totalDeposited += (float) $payment->deposit_amount;
	$totalPrincipal += (float) $payment->principal;
	$totalInterest += (float) $payment->interes;
	$totalSlip += (float) $payment->mv;
	$totalInsurance += (float) $payment->seguro;
	$totalPenalty += (float) $payment->penalty_deposited;
	$totalLatePenalty += (float) $payment->undeposite_penalty_deposited;
}

if ($firstPayment) {
	$userQuery = $this->Common_model->commonQuery("select codigo, user_name, id_sucursal from users where user_id = '" . (int) $firstPayment->user_id . "' limit 1");
	if ($userQuery->num_rows() > 0) {
		$userRow = $userQuery->row();
		$cashierCode = !empty($userRow->codigo) ? $userRow->codigo : $userRow->user_name;
		$branchQuery = $this->Common_model->commonQuery("select nombre, telefono from branch where id_sucursal = '" . (int) $userRow->id_sucursal . "' limit 1");
		if ($branchQuery->num_rows() > 0) {
			$branchRow = $branchQuery->row();
			$branchName = !empty($branchRow->nombre) ? $branchRow->nombre : $branchName;
			$branchPhone = !empty($branchRow->telefono) ? $branchRow->telefono : '';
		}
	}

	$commentQuery = $this->Common_model->commonQuery("select comentario_nc from recibos where id = '" . $this->db->escape_str($firstPayment->id_recibo) . "' limit 1");
	if ($commentQuery->num_rows() > 0) {
		$comment = (string) $commentQuery->row()->comentario_nc;
	}
}

$grandTotal = $totalDeposited + $totalPenalty + $totalLatePenalty;
$backUrl = isset($back_url) && !empty($back_url) ? $back_url : site_url(array('report', 'detalle_Abo_cte'));
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Nota de credito | <?php echo $safeText($branding['company_trade_name']); ?></title>
	<?php echo link_tag($branding['company_favicon_url'], 'shortcut icon', 'image/ico'); ?>
	<style>
		:root {
			--ink: #111827;
			--muted: #64748b;
			--line: #d7dde5;
			--accent: #b45309;
			--danger: #b91c1c;
			--paper-width: 80mm;
		}
		* { box-sizing: border-box; }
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
		.center { text-align: center; }
		.title {
			font-size: 14px;
			font-weight: 900;
			letter-spacing: 0;
			margin: 2px 0;
			text-transform: uppercase;
		}
		.subtitle {
			color: var(--muted);
			font-size: 11px;
			margin: 0;
		}
		.badge {
			background: #fffbeb;
			border-radius: 999px;
			color: #92400e;
			display: inline-block;
			font-size: 10px;
			font-weight: 900;
			margin-top: 6px;
			padding: 3px 8px;
			text-transform: uppercase;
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
		.label {
			color: var(--muted);
			flex: 1;
		}
		.value {
			flex: 1.2;
			font-weight: 700;
			text-align: right;
			word-break: break-word;
		}
		.amount-table {
			border-collapse: collapse;
			margin-top: 8px;
			width: 100%;
		}
		.amount-table td {
			border-bottom: 1px dashed var(--line);
			padding: 4px 0;
		}
		.amount-table td:last-child {
			font-weight: 800;
			text-align: right;
		}
		.total {
			border-bottom: 1px solid var(--ink);
			border-top: 1px solid var(--ink);
			display: flex;
			font-size: 14px;
			font-weight: 900;
			justify-content: space-between;
			margin-top: 8px;
			padding: 7px 0;
		}
		.note-box {
			background: #fff7ed;
			border: 1px solid #fed7aa;
			border-radius: 7px;
			color: #7c2d12;
			font-size: 11px;
			margin-top: 8px;
			padding: 8px;
			word-break: break-word;
		}
		.signatures {
			display: grid;
			gap: 18px;
			grid-template-columns: 1fr;
			margin-top: 24px;
		}
		.signature {
			color: var(--muted);
			text-align: center;
		}
		.signature:before {
			border-top: 1px solid var(--ink);
			content: "";
			display: block;
			margin: 0 auto 5px;
			width: 70%;
		}
		.footer-note {
			color: var(--muted);
			font-size: 10px;
			margin-top: 10px;
			text-align: center;
		}
		@media print {
			@page { margin: 3mm; size: var(--paper-width) auto; }
			body {
				background: #fff;
				padding: 0;
				width: var(--paper-width);
			}
			.receipt-toolbar { display: none; }
			.receipt-paper {
				border-radius: 0;
				box-shadow: none;
				padding: 0;
				width: 100%;
			}
		}
	</style>
</head>
<body class="receipt-80">
	<div class="receipt-toolbar">
		<button class="primary" type="button" onclick="window.print()">Imprimir</button>
		<button type="button" onclick="setPaper('58')">58mm</button>
		<button type="button" onclick="setPaper('80')">80mm</button>
		<a href="<?php echo $backUrl; ?>">Volver</a>
	</div>

	<section class="receipt-paper">
		<?php if (!empty($branding['document_logo_url'])) { ?>
			<img class="receipt-logo" src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $safeText($branding['company_trade_name']); ?>">
		<?php } ?>
		<div class="center">
			<div class="title"><?php echo $safeText($branding['company_trade_name']); ?></div>
			<p class="subtitle"><?php echo $safeText($branchName); ?></p>
			<?php if (!empty($branchPhone)) { ?><p class="subtitle">Tel. <?php echo $safeText($branchPhone); ?></p><?php } ?>
			<span class="badge">Nota de credito</span>
		</div>

		<div class="divider"></div>
		<div class="row"><span class="label">No. nota</span><span class="value"><?php echo $safeText($receiptNo); ?></span></div>
		<div class="row"><span class="label">Fecha</span><span class="value"><?php echo date('d/m/Y g:i a', $paymentTimestamp); ?></span></div>
		<div class="row"><span class="label">Generada por</span><span class="value"><?php echo $safeText($cashierCode); ?></span></div>
		<div class="row"><span class="label">Prestamo</span><span class="value"><?php echo $safeText($accountNo); ?></span></div>
		<div class="row"><span class="label">Cliente</span><span class="value"><?php echo $safeText($customerName); ?></span></div>
		<div class="row"><span class="label">Identificacion</span><span class="value"><?php echo $safeText($identification); ?></span></div>

		<div class="divider"></div>
		<table class="amount-table">
			<tr><td>Principal</td><td>C$ <?php echo $moneyPlain($totalPrincipal); ?></td></tr>
			<tr><td>Interes</td><td>C$ <?php echo $moneyPlain($totalInterest); ?></td></tr>
			<tr><td>Deslizamiento</td><td>C$ <?php echo $moneyPlain($totalSlip); ?></td></tr>
			<?php if ($totalInsurance > 0) { ?><tr><td>Seguro</td><td>C$ <?php echo $moneyPlain($totalInsurance); ?></td></tr><?php } ?>
			<?php if ($totalPenalty > 0) { ?><tr><td>Mora</td><td>C$ <?php echo $moneyPlain($totalPenalty); ?></td></tr><?php } ?>
			<?php if ($totalLatePenalty > 0) { ?><tr><td>Mora pendiente</td><td>C$ <?php echo $moneyPlain($totalLatePenalty); ?></td></tr><?php } ?>
		</table>
		<div class="total">
			<span>Total acreditado</span>
			<span>C$ <?php echo $moneyPlain($grandTotal > 0 ? $grandTotal : $totalDeposited); ?></span>
		</div>

		<?php if (trim($comment) !== '') { ?>
			<div class="note-box">
				<strong>Motivo</strong><br>
				<?php echo nl2br($safeText($comment)); ?>
			</div>
		<?php } ?>

		<div class="signatures">
			<div class="signature">Elaborado por</div>
			<div class="signature">Autorizado por</div>
			<div class="signature">Revisado por</div>
		</div>

		<div class="footer-note">Documento generado por el sistema.</div>
	</section>

	<script>
		function setPaper(size) {
			document.body.classList.remove('receipt-58', 'receipt-80');
			document.body.classList.add(size === '58' ? 'receipt-58' : 'receipt-80');
			try { localStorage.setItem('notaCreditoPaper', size); } catch (e) {}
		}
		(function () {
			try { setPaper(localStorage.getItem('notaCreditoPaper') || '80'); } catch (e) { setPaper('80'); }
		})();
	</script>
</body>
</html>
