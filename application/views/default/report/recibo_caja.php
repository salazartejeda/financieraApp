<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Recibo de caja<?php if(isset($company_title) && !empty($company_title)) echo ' | '.html_escape($company_title); ?></title>
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<?php echo link_tag('themes/default/img/logo.ico', 'shortcut icon', 'image/ico'); ?>
	<style>
		:root {
			--ink: #111827;
			--muted: #6b7280;
			--line: #d1d5db;
			--soft: #f9fafb;
			--danger: #b91c1c;
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			background: #eef2f7;
			color: var(--ink);
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
		}
		.receipt-shell {
			min-height: 100vh;
			padding: 18px;
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 14px;
		}
		.receipt-toolbar {
			width: min(520px, 100%);
			display: flex;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.receipt-toolbar .group { display: flex; gap: 8px; flex-wrap: wrap; }
		.receipt-btn {
			border: 0;
			border-radius: 8px;
			background: #111827;
			color: #fff;
			font-weight: 700;
			padding: 9px 12px;
			text-decoration: none;
			cursor: pointer;
		}
		.receipt-btn.secondary { background: #e5e7eb; color: #111827; }
		.receipt-paper {
			width: 80mm;
			background: #fff;
			padding: 4mm;
			border-radius: 10px;
			box-shadow: 0 18px 45px rgba(15, 23, 42, .14);
		}
		body.paper-58 .receipt-paper { width: 58mm; padding: 3mm; }
		.logo {
			max-width: 45mm;
			max-height: 22mm;
			object-fit: contain;
			display: block;
			margin: 0 auto 6px;
		}
		body.paper-58 .logo { max-width: 36mm; max-height: 18mm; }
		.center { text-align: center; }
		.company {
			font-size: 13px;
			font-weight: 800;
			text-transform: uppercase;
			margin-bottom: 2px;
		}
		.small { color: var(--muted); font-size: 11px; line-height: 1.35; }
		.divider {
			border-top: 1px dashed var(--line);
			margin: 9px 0;
		}
		.title {
			font-size: 13px;
			font-weight: 900;
			letter-spacing: 0;
			text-align: center;
			text-transform: uppercase;
			margin: 0 0 3px;
		}
		.badge {
			display: inline-block;
			border-radius: 999px;
			background: #ecfdf5;
			color: #047857;
			font-size: 10px;
			font-weight: 800;
			padding: 3px 8px;
			text-transform: uppercase;
		}
		.badge.danger { background: #fee2e2; color: var(--danger); }
		.void-box {
			border: 1px solid #fecaca;
			background: #fff1f2;
			color: #991b1b;
			border-radius: 7px;
			padding: 8px;
			margin-top: 8px;
			font-size: 11px;
			font-weight: 700;
			text-align: center;
			line-height: 1.35;
		}
		.row {
			display: flex;
			justify-content: space-between;
			gap: 10px;
			margin: 5px 0;
		}
		.row .label { color: var(--muted); }
		.row .value {
			font-weight: 700;
			text-align: right;
			word-break: break-word;
		}
		.concept {
			margin-top: 7px;
			padding: 8px;
			background: var(--soft);
			border-radius: 7px;
			line-height: 1.35;
			word-break: break-word;
		}
		.total {
			display: flex;
			justify-content: space-between;
			align-items: center;
			border-top: 1px solid var(--ink);
			border-bottom: 1px solid var(--ink);
			padding: 7px 0;
			margin-top: 8px;
			font-size: 14px;
			font-weight: 900;
		}
		.signature {
			margin-top: 22px;
			text-align: center;
			color: var(--muted);
		}
		.signature:before {
			content: "";
			display: block;
			border-top: 1px solid var(--ink);
			width: 70%;
			margin: 0 auto 5px;
		}
		.footer-note {
			margin-top: 10px;
			text-align: center;
			color: var(--muted);
			font-size: 10px;
		}
		@page { size: 80mm auto; margin: 3mm; }
		body.paper-58 { --page-size: 58mm; }
		@media print {
			body { background: #fff; }
			body.paper-58 { width: 58mm; }
			body.paper-80 { width: 80mm; }
			.receipt-shell { display: block; min-height: 0; padding: 0; }
			.receipt-toolbar { display: none; }
			.receipt-paper {
				width: 100% !important;
				padding: 0;
				border-radius: 0;
				box-shadow: none;
			}
		}
	</style>
</head>
<?php
	$row = false;
	if(isset($detalleRecibo) && $detalleRecibo && $detalleRecibo->num_rows() > 0){
		$row = $detalleRecibo->row();
	}
	$branding = $this->global_lib->get_branding();
	$companyName = isset($branding['company_trade_name']) ? $branding['company_trade_name'] : (isset($company_title) ? $company_title : '');
	$logoUrl = isset($branding['document_logo_url']) ? $branding['document_logo_url'] : '';
	$nombres = '';
	$nombre_sucursal = '';
	$telefono_sucursal = '';
	if($row){
		$query_user = $this->Common_model->commonQuery("select nombres, apellidos, id_sucursal from users where user_id = ".(int)$row->usuario);
		if ($query_user->num_rows() > 0) {
			$u_row = $query_user->row();
			$nom_asin = explode(" ", trim($u_row->nombres));
			$ape_asin = explode(" ", trim($u_row->apellidos));
			$nombres = trim((isset($nom_asin[0]) ? $nom_asin[0] : '').' '.(isset($ape_asin[0]) ? $ape_asin[0] : ''));
			$su = $this->Common_model->commonQuery("select nombre, telefono from branch where id_sucursal = '".(int)$u_row->id_sucursal."' limit 1");
			if ($su->num_rows() > 0) {
				$fila = $su->row();
				$nombre_sucursal = $fila->nombre;
				$telefono_sucursal = $fila->telefono;
			}
		}
	}
	$esAnulacion = $row && stripos($row->descripcion, 'ANULACION') !== false;
	$reciboAnulacionRow = (isset($reciboAnulacion) && $reciboAnulacion && $reciboAnulacion->num_rows() > 0) ? $reciboAnulacion->row() : false;
	$referenciaAnulada = false;
	if($row && preg_match('/ANULACION\s+Ref\.\s*([0-9]+)/i', $row->descripcion, $matches)){
		$referenciaAnulada = $matches[1];
	}
	$moneda = $row ? strtoupper($row->moneda) : 'CORDOBA';
	$simbolo = $moneda == 'DOLAR' ? '$' : 'C$';
	$backUrl = isset($back_url) && !empty($back_url) ? $back_url : site_url(array('caja', 'manageTransacciones'));
?>
<body class="paper-80">
	<div class="receipt-shell">
		<div class="receipt-toolbar">
			<div class="group">
				<button class="receipt-btn" onclick="window.print()">Imprimir</button>
				<button class="receipt-btn secondary" onclick="setPaper('58')">58mm</button>
				<button class="receipt-btn secondary" onclick="setPaper('80')">80mm</button>
			</div>
			<a class="receipt-btn secondary" href="<?php echo $backUrl; ?>">Volver</a>
		</div>

		<section class="receipt-paper">
			<?php if($row){ ?>
				<?php if(!empty($logoUrl)){ ?><img class="logo" src="<?php echo $logoUrl; ?>" alt="<?php echo html_escape($companyName); ?>"><?php } ?>
				<div class="center">
					<div class="company"><?php echo html_escape($companyName); ?></div>
					<?php if(!empty($nombre_sucursal)){ ?><div class="small">Sucursal: <?php echo html_escape($nombre_sucursal); ?></div><?php } ?>
					<?php if(!empty($telefono_sucursal)){ ?><div class="small">Tel. <?php echo html_escape($telefono_sucursal); ?></div><?php } ?>
				</div>

				<div class="divider"></div>
				<h1 class="title">Recibo oficial de caja</h1>
				<div class="center"><span class="badge <?php echo ($esAnulacion || $reciboAnulacionRow) ? 'danger' : ''; ?>"><?php echo ($esAnulacion || $reciboAnulacionRow) ? 'Anulacion' : html_escape($row->tipo_transaccion); ?></span></div>

				<?php if($reciboAnulacionRow){ ?>
					<div class="void-box">
						TRANSACCION ANULADA<br>
						Comprobante de anulacion No. <?php echo (int)$reciboAnulacionRow->id; ?><br>
						<?php echo date('d/m/Y g:i a', strtotime($reciboAnulacionRow->hora_transaccion)); ?>
					</div>
				<?php } ?>

				<?php if($esAnulacion && $referenciaAnulada){ ?>
					<div class="void-box">
						COMPROBANTE DE ANULACION<br>
						Anula el recibo No. <?php echo (int)$referenciaAnulada; ?>
					</div>
				<?php } ?>

				<div class="divider"></div>
				<div class="row"><span class="label">No. recibo</span><span class="value"><?php echo (int)$row->id; ?></span></div>
				<div class="row"><span class="label">Fecha</span><span class="value"><?php echo date('d/m/Y', strtotime($row->fecha_transaccion)); ?></span></div>
				<div class="row"><span class="label">Hora</span><span class="value"><?php echo date('g:i a', strtotime($row->hora_transaccion)); ?></span></div>
				<div class="row"><span class="label">Cajero</span><span class="value"><?php echo html_escape($nombres); ?></span></div>
				<div class="row"><span class="label">Moneda</span><span class="value"><?php echo html_escape($moneda); ?></span></div>

				<div class="concept">
					<strong>Concepto</strong><br>
					<?php echo nl2br(html_escape($row->descripcion)); ?>
				</div>

				<div class="total">
					<span>Total</span>
					<span><?php echo $simbolo.' '.$this->global_lib->moneyFormaterWithoutSymbol($row->monto); ?></span>
				</div>

				<div class="signature">Firma / recibido</div>
				<div class="footer-note">Conserve este comprobante para cualquier revision.</div>
			<?php }else{ ?>
				<div class="center">
					<h1 class="title">Recibo no encontrado</h1>
					<p class="small">No se encontro informacion para imprimir este comprobante.</p>
				</div>
			<?php } ?>
		</section>
	</div>
	<script>
		function setPaper(size) {
			document.body.classList.remove('paper-58', 'paper-80');
			document.body.classList.add(size === '58' ? 'paper-58' : 'paper-80');
			try { localStorage.setItem('cajaReceiptPaper', size); } catch(e) {}
		}
		(function() {
			try { setPaper(localStorage.getItem('cajaReceiptPaper') || '80'); } catch(e) { setPaper('80'); }
		})();
	</script>
</body>
</html>
