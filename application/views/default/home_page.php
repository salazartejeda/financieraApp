<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>

<?php
	include(APPPATH.'config/database.php');
	$branding = isset($branding) ? $branding : $this->global_lib->get_branding();
	$money = function($amount) use ($myHelpers) {
		return $myHelpers->global_lib->moneyFormater((float)$amount);
	};
	$percent = function($amount) {
		$value = max(0, min(100, (float)$amount));
		return rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.');
	};
	$formatDate = function($timestamp) use ($myHelpers) {
		if (empty($timestamp)) {
			return 'Sin fecha';
		}
		return $myHelpers->global_lib->get_default_date('', $timestamp);
	};
	$overdue_percent_value = isset($overdue_percent) ? (float)$overdue_percent : 0;
	$recovery_rate_value = isset($recovery_rate_month) ? (float)$recovery_rate_month : 0;
	$health_label = 'Estable';
	$health_class = 'good';
	if ($overdue_percent_value >= 35) {
		$health_label = 'Revisar mora';
		$health_class = 'risk';
	} elseif ($overdue_percent_value >= 18) {
		$health_label = 'Atención';
		$health_class = 'watch';
	}
	$recovery_label = ($recovery_rate_value >= 75) ? 'Buen ritmo' : (($recovery_rate_value >= 45) ? 'En seguimiento' : 'Bajo ritmo');
?>

<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');

		$("#sucu_list").on("change", function() {
			var sucu = $("#sucu_list").val();
			if (sucu == "vacio") {
				alert("Debe seleccionar una Sucursal.");
				return false;
			}

			$.ajax({
				url: '<?php echo site_url(); ?>ajax/cambiar_bd_sucursal',
				type: 'POST',
				success: function(res) {
					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
					if (res == "exito") {
						window.location.href = '<?php echo site_url(); ?>main';
					} else {
						alert("Error :: " + res);
					}
				},
				data: { 'sucu_selec': sucu },
				cache: false
			});
			return false;
		});
	});
</script>

<div class="content-wrapper">
	<section class="content">
		<div class="neo-dashboard">
			<div class="neo-hero">
				<div>
					<span class="neo-eyebrow"><?php echo date('d/m/Y'); ?></span>
					<h1>Panel financiero</h1>
					<p><?php echo $branding['company_trade_name']; ?> tiene <?php echo isset($prestamo_activo_count) ? (int)$prestamo_activo_count : 0; ?> pr&eacute;stamos activos y una cartera pendiente de <?php echo $money(isset($total_cartera_pendiente) ? $total_cartera_pendiente : 0); ?>.</p>
					<div class="neo-hero-actions">
						<a class="neo-btn neo-btn-primary" href="<?php echo site_url(array('customer','add_new')); ?>">
							<i class="fa fa-plus"></i> Nueva solicitud
						</a>
						<a class="neo-btn neo-btn-ghost" href="<?php echo site_url(array('ploan','pagar_cuota')); ?>">
							<i class="fa fa-credit-card"></i> Pagar cuota
						</a>
						<a class="neo-btn neo-btn-ghost" href="<?php echo site_url(array('report','detalle_indicadores')); ?>">
							<i class="fa fa-line-chart"></i> Indicadores
						</a>
					</div>
				</div>
				<div class="neo-hero-summary">
					<span class="neo-summary-label">Recuperado este mes</span>
					<strong class="neo-summary-value"><?php echo $money(isset($loan_payment_for_current_month) ? $loan_payment_for_current_month : 0); ?></strong>
					<div class="neo-summary-grid">
						<div>
							<span>Hoy cobrado</span>
							<strong><?php echo $money(isset($today_payment_total) ? $today_payment_total : 0); ?></strong>
						</div>
						<div>
							<span>Hoy desembolsado</span>
							<strong><?php echo $money(isset($today_disbursement_total) ? $today_disbursement_total : 0); ?></strong>
						</div>
					</div>
				</div>
			</div>

			<div class="neo-owner-strip">
				<div class="neo-owner-signal <?php echo $health_class; ?>">
					<span>Estado de cartera</span>
					<strong><?php echo $health_label; ?></strong>
					<small><?php echo $percent($overdue_percent_value); ?>% vencido sobre cartera pendiente</small>
				</div>
				<div class="neo-owner-signal">
					<span>Ritmo de recuperación</span>
					<strong><?php echo $recovery_label; ?></strong>
					<small><?php echo $percent($recovery_rate_value); ?>% recuperado contra desembolso mensual</small>
				</div>
				<div class="neo-owner-signal">
					<span>Prioridad de hoy</span>
					<strong><?php echo ((isset($overdue_count) ? (int)$overdue_count : 0) > 0) ? 'Seguimiento a mora' : 'Mantener colocación'; ?></strong>
					<small><?php echo isset($overdue_count) ? (int)$overdue_count : 0; ?> créditos vencidos registrados</small>
				</div>
			</div>

			<div class="neo-kpi-grid">
				<div class="neo-kpi">
					<div class="neo-kpi-head">
						<span class="neo-kpi-title">Cartera pendiente</span>
						<span class="neo-kpi-icon"><i class="fa fa-briefcase"></i></span>
					</div>
					<strong class="neo-kpi-value"><?php echo $money(isset($total_cartera_pendiente) ? $total_cartera_pendiente : 0); ?></strong>
					<span class="neo-kpi-foot"><?php echo isset($prestamo_activo_count) ? (int)$prestamo_activo_count : 0; ?> pr&eacute;stamos en curso</span>
				</div>

				<div class="neo-kpi">
					<div class="neo-kpi-head">
						<span class="neo-kpi-title">Saldo cartera</span>
						<span class="neo-kpi-icon sky"><i class="fa fa-bank"></i></span>
					</div>
					<strong class="neo-kpi-value"><?php echo $money(isset($total_saldo_cartera) ? $total_saldo_cartera : 0); ?></strong>
					<span class="neo-kpi-foot">Principal activo: <?php echo $money(isset($principal_activo) ? $principal_activo : 0); ?></span>
				</div>

				<div class="neo-kpi">
					<div class="neo-kpi-head">
						<span class="neo-kpi-title">Cartera vencida</span>
						<span class="neo-kpi-icon rose"><i class="fa fa-warning"></i></span>
					</div>
					<strong class="neo-kpi-value"><?php echo $money(isset($overdue_amount) ? $overdue_amount : 0); ?></strong>
					<span class="neo-kpi-foot"><?php echo isset($overdue_count) ? (int)$overdue_count : 0; ?> casos vencidos</span>
				</div>

				<div class="neo-kpi">
					<div class="neo-kpi-head">
						<span class="neo-kpi-title">Clientes</span>
						<span class="neo-kpi-icon amber"><i class="fa fa-users"></i></span>
					</div>
					<strong class="neo-kpi-value"><?php echo isset($total_cliente_count) ? (int)$total_cliente_count : 0; ?></strong>
					<span class="neo-kpi-foot"><?php echo isset($total_customer_count) ? (int)$total_customer_count : 0; ?> con cr&eacute;dito aprobado</span>
				</div>
			</div>

			<div class="neo-dashboard-grid">
				<div class="neo-panel">
					<h2>Pulso del mes</h2>
					<div class="neo-progress-row">
						<div class="neo-progress-meta">
							<span>Recuperaci&oacute;n contra desembolso mensual</span>
							<strong><?php echo $percent(isset($recovery_rate_month) ? $recovery_rate_month : 0); ?>%</strong>
						</div>
						<div class="neo-progress"><span style="width: <?php echo $percent(isset($recovery_rate_month) ? $recovery_rate_month : 0); ?>%;"></span></div>
					</div>
					<div class="neo-progress-row">
						<div class="neo-progress-meta">
							<span>Clientes activos en cartera</span>
							<strong><?php echo $percent(isset($active_client_percent) ? $active_client_percent : 0); ?>%</strong>
						</div>
						<div class="neo-progress"><span class="sky" style="width: <?php echo $percent(isset($active_client_percent) ? $active_client_percent : 0); ?>%;"></span></div>
					</div>
					<div class="neo-progress-row">
						<div class="neo-progress-meta">
							<span>Riesgo vencido sobre cartera</span>
							<strong><?php echo $percent(isset($overdue_percent) ? $overdue_percent : 0); ?>%</strong>
						</div>
						<div class="neo-progress"><span class="amber" style="width: <?php echo $percent(isset($overdue_percent) ? $overdue_percent : 0); ?>%;"></span></div>
					</div>
				</div>

				<div class="neo-panel">
					<h2>Accesos r&aacute;pidos</h2>
					<div class="neo-quick-grid">
						<a class="neo-quick" href="<?php echo site_url(array('customer','list_clientes','A')); ?>">
							<i class="fa fa-book"></i>
							<span><strong>Clientes</strong><span>Base general</span></span>
						</a>
						<a class="neo-quick" href="<?php echo site_url(array('customer','activo')); ?>">
							<i class="fa fa-user-plus"></i>
							<span><strong>Activos</strong><span>Cartera vigente</span></span>
						</a>
						<a class="neo-quick" href="<?php echo site_url(array('cartera','cartera_vencida')); ?>">
							<i class="fa fa-exclamation-circle"></i>
							<span><strong>Vencida</strong><span>Seguimiento</span></span>
						</a>
						<a class="neo-quick" href="<?php echo site_url(array('ploan','manage')); ?>">
							<i class="fa fa-list"></i>
							<span><strong>Pr&eacute;stamos</strong><span>Listado</span></span>
						</a>
						<a class="neo-quick" href="<?php echo site_url(array('report','detalle_Abo_cte')); ?>">
							<i class="fa fa-refresh"></i>
							<span><strong>Recuperaci&oacute;n</strong><span>Cartera</span></span>
						</a>
						<a class="neo-quick" href="<?php echo site_url(array('report','detalle_proyeccion')); ?>">
							<i class="fa fa-area-chart"></i>
							<span><strong>Proyecciones</strong><span>Escenarios</span></span>
						</a>
					</div>
				</div>
			</div>

			<div class="neo-dashboard-grid">
				<div class="neo-panel">
					<h2>Pr&eacute;stamos recientes</h2>
					<?php if (isset($recent_loans) && $recent_loans->num_rows() > 0) { ?>
						<ul class="neo-list">
							<?php foreach ($recent_loans->result() as $row) { ?>
								<li>
									<div>
										<strong><?php echo html_escape($row->customer_name); ?></strong>
										<span><?php echo $formatDate(!empty($row->fe_aprobacion) ? $row->fe_aprobacion : $row->loan_date); ?></span>
									</div>
									<span class="neo-list-value"><?php echo $money($row->principal_amount); ?></span>
								</li>
							<?php } ?>
						</ul>
					<?php } else { ?>
						<p class="neo-empty">Sin movimientos recientes.</p>
					<?php } ?>
				</div>

				<div class="neo-panel">
					<h2>Pagos recientes</h2>
					<?php if (isset($recent_payments) && $recent_payments->num_rows() > 0) { ?>
						<ul class="neo-list">
							<?php foreach ($recent_payments->result() as $row) { ?>
								<li>
									<div>
										<strong><?php echo html_escape($row->customer_name); ?></strong>
										<span><?php echo $formatDate($row->payment_date); ?></span>
									</div>
									<span class="neo-list-value"><?php echo $money($row->deposit_amount); ?></span>
								</li>
							<?php } ?>
						</ul>
					<?php } else { ?>
						<p class="neo-empty">Sin pagos recientes.</p>
					<?php } ?>
				</div>
			</div>

			<?php if ($this->session->userdata('user_id') == 1) { ?>
				<div class="neo-kpi-grid">
					<div class="neo-kpi">
						<div class="neo-kpi-head">
							<span class="neo-kpi-title">Usuarios</span>
							<span class="neo-kpi-icon sky"><i class="fa fa-user"></i></span>
						</div>
						<strong class="neo-kpi-value"><?php echo isset($total_branch_count) ? (int)$total_branch_count : 0; ?></strong>
						<span class="neo-kpi-foot"><a href="<?php echo site_url(array('users','manage')); ?>">Administrar usuarios</a></span>
					</div>
					<div class="neo-kpi">
						<div class="neo-kpi-head">
							<span class="neo-kpi-title">Sucursales</span>
							<span class="neo-kpi-icon"><i class="fa fa-sitemap"></i></span>
						</div>
						<strong class="neo-kpi-value"><?php echo isset($total_sucursales_count) ? (int)$total_sucursales_count : 0; ?></strong>
						<span class="neo-kpi-foot"><a href="<?php echo site_url(array('branch_','manage')); ?>">Ver sucursales</a></span>
					</div>
					<div class="neo-kpi">
						<div class="neo-kpi-head">
							<span class="neo-kpi-title">Desembolsado a&ntilde;o</span>
							<span class="neo-kpi-icon amber"><i class="fa fa-upload"></i></span>
						</div>
						<strong class="neo-kpi-value"><?php echo $money(isset($loan_for_current_year) ? $loan_for_current_year : 0); ?></strong>
						<span class="neo-kpi-foot">Mes: <?php echo $money(isset($loan_for_current_month) ? $loan_for_current_month : 0); ?></span>
					</div>
					<div class="neo-kpi">
						<div class="neo-kpi-head">
							<span class="neo-kpi-title">Recuperado a&ntilde;o</span>
							<span class="neo-kpi-icon"><i class="fa fa-download"></i></span>
						</div>
						<strong class="neo-kpi-value"><?php echo $money(isset($loan_payment_for_current_year) ? $loan_payment_for_current_year : 0); ?></strong>
						<span class="neo-kpi-foot">Ritmo anual: <?php echo $percent(isset($recovery_rate_year) ? $recovery_rate_year : 0); ?>%</span>
					</div>
				</div>
			<?php } ?>

			<?php if($this->session->userdata('user_type') == 'admin' && $this->session->userdata('user_regional') == 'Y') { ?>
				<div class="neo-panel neo-branch-card">
					<h2>Sucursal activa</h2>
					<select class="form-control select2 sucu_list" name="sucu_list" id="sucu_list" data-id="Usuarios" data-type="att">
						<?php
							$t = '<option value="vacio">Seleccionar Sucursal</option>';
							if (isset($db) && is_array($db)) {
								foreach ($db as $database => $config) {
									$m = "";
									if ($this->db->database == $config['database']) {
										$m = "Selected";
									}
									$t .= '<option value="'.$database.'" '.$m.'>'.$database.'</option>';
								}
							}
							echo $t;
						?>
					</select>
				</div>
			<?php } ?>
		</div>
	</section>
</div>
