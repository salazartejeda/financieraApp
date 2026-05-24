<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>
<?php $branding = isset($branding) ? $branding : $this->global_lib->get_branding(); ?>

<div class="content-wrapper">
	<section class="content">
		<div class="neo-dashboard">
			<div class="neo-hero">
				<div>
					<span class="neo-eyebrow"><?php echo date('d/m/Y'); ?></span>
					<h1><?php echo html_escape($branding['company_trade_name']); ?></h1>
					<p>Gestiona clientes, pagos y cartera desde un panel m&aacute;s claro, r&aacute;pido y ordenado.</p>
					<div class="neo-hero-actions">
						<?php if($this->session->userdata('sbm_basecte') == 'Y') { ?>
							<a class="neo-btn neo-btn-primary" href="<?php echo site_url(array('customer','list_clientes','A')); ?>">
								<i class="fa fa-users"></i> Clientes
							</a>
						<?php } ?>
						<?php if($this->session->userdata('sbm_pagar_C') == 'Y') { ?>
							<a class="neo-btn neo-btn-ghost" href="<?php echo site_url(array('ploan','pagar_cuota')); ?>">
								<i class="fa fa-credit-card"></i> Pagar cuota
							</a>
						<?php } ?>
						<?php if($this->session->userdata('sbm_Cartdia') == 'Y') { ?>
							<a class="neo-btn neo-btn-ghost" href="<?php echo site_url(array('cartera','cartera_dia')); ?>">
								<i class="fa fa-calendar"></i> Cartera del d&iacute;a
							</a>
						<?php } ?>
					</div>
				</div>
				<div class="neo-hero-summary">
					<span class="neo-summary-label">Sesi&oacute;n activa</span>
					<strong class="neo-summary-value"><?php echo ucfirst($this->session->userdata('user_name')); ?></strong>
					<div class="neo-summary-grid">
						<div>
							<span>Sistema</span>
							<strong><?php echo html_escape($branding['app_display_name']); ?></strong>
						</div>
						<div>
							<span>Empresa</span>
							<strong><?php echo html_escape($branding['app_short_name']); ?></strong>
						</div>
					</div>
				</div>
			</div>

			<div class="neo-panel">
				<h2>Accesos r&aacute;pidos</h2>
				<div class="neo-quick-grid">
					<?php if($this->session->userdata('sbm_hacerSP') == 'Y') { ?>
						<a class="neo-quick" href="<?php echo site_url(array('customer','add_new')); ?>">
							<i class="fa fa-plus"></i>
							<span><strong>Nueva solicitud</strong><span>Crear expediente</span></span>
						</a>
					<?php } ?>
					<?php if($this->session->userdata('sbm_cteAct') == 'Y') { ?>
						<a class="neo-quick" href="<?php echo site_url(array('customer','activo')); ?>">
							<i class="fa fa-user-plus"></i>
							<span><strong>Clientes activos</strong><span>Seguimiento</span></span>
						</a>
					<?php } ?>
					<?php if($this->session->userdata('sbm_listaPre') == 'Y') { ?>
						<a class="neo-quick" href="<?php echo site_url(array('ploan','manage')); ?>">
							<i class="fa fa-list"></i>
							<span><strong>Pr&eacute;stamos</strong><span>Listado general</span></span>
						</a>
					<?php } ?>
				</div>
			</div>
		</div>
	</section>
</div>

