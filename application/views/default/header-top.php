<header class="main-header neo-topbar">
<?php $branding = isset($branding) ? $branding : $this->global_lib->get_branding(); ?>
	<a href="<?php echo site_url(array('main')); ?>" class="logo neo-brand">
		<span class="logo-mini"><b><?php echo $branding['app_short_name']; ?></b></span>
		<span class="logo-lg">
			<img src="<?php echo $branding['company_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>">
			<strong><?php echo $branding['app_display_name']; ?></strong>
		</span>
	</a>

	<nav class="navbar navbar-static-top" role="navigation">
		<a href="#" class="sidebar-toggle neo-menu-toggle" data-toggle="offcanvas" role="button">
			<span class="sr-only"><?php echo mlx_get_lang('Toggle navigation'); ?></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</a>

		<div class="neo-context hidden-xs">
			<span class="neo-context-title"><?php echo $branding['company_trade_name']; ?></span>
			<span class="neo-context-subtitle"><?php echo date('d/m/Y'); ?></span>
		</div>

		<div class="navbar-custom-menu">
			<ul class="nav navbar-nav neo-top-actions">
				<?php if($this->session->userdata('sbm_basecte') == 'Y') { ?>
					<li class="hidden-xs">
						<a href="<?php echo site_url(array('customer', 'list_clientes', 'A')); ?>" title="Clientes" data-toggle="tooltip">
							<i class="fa fa-users"></i>
						</a>
					</li>
				<?php } ?>
				<?php if($this->session->userdata('sbm_pagar_C') == 'Y') { ?>
					<li class="hidden-xs">
						<a href="<?php echo site_url(array('ploan', 'pagar_cuota')); ?>" title="Pagar cuota" data-toggle="tooltip">
							<i class="fa fa-credit-card"></i>
						</a>
					</li>
				<?php } ?>
				<?php if($this->session->userdata('sbm_indi') == 'Y') { ?>
					<li class="hidden-xs">
						<a href="<?php echo site_url(array('report', 'detalle_indicadores')); ?>" title="Indicadores" data-toggle="tooltip">
							<i class="fa fa-line-chart"></i>
						</a>
					</li>
				<?php } ?>
				<li class="dropdown user user-menu neo-user">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
						<span class="neo-avatar"><?php echo strtoupper(substr($this->session->userdata('user_name'), 0, 1)); ?></span>
						<span class="hidden-xs"><?php echo ucfirst($this->session->userdata('user_name')); ?></span>
						<i class="fa fa-angle-down hidden-xs"></i>
					</a>
					<ul class="dropdown-menu neo-user-menu">
						<li><a href="<?php echo site_url(array('settings', 'general_settings')); ?>"><i class="fa fa-gear"></i> Ajustes</a></li>
						<li><a href="<?php echo site_url(array('logins', 'logout')); ?>"><i class="fa fa-sign-out"></i> Salir</a></li>
					</ul>
				</li>
			</ul>
		</div>
	</nav>
</header>
