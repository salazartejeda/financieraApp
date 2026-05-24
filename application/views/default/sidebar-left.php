<aside class="main-sidebar">
	<section class="sidebar">
		<?php
			$can = function($permission) {
				return $this->session->userdata($permission) == 'Y';
			};
			$is_admin = $this->session->userdata('user_type') == 'admin';
			$is_owner = (int)$this->session->userdata('user_id') == 1;
			$is_regional = $is_admin && $this->session->userdata('user_regional') == 'Y';
			$is_active = function($menu_class, $menu_func = null) use ($class, $func) {
				if ($menu_func === null) {
					return $class == $menu_class;
				}
				return $class == $menu_class && $func == $menu_func;
			};
			$has_items = function($items) {
				foreach ($items as $item) {
					if (!isset($item['show']) || $item['show']) {
						return true;
					}
				}
				return false;
			};
			$render_items = function($items) {
				foreach ($items as $item) {
					if (isset($item['show']) && !$item['show']) {
						continue;
					}
					$active = isset($item['active']) && $item['active'] ? ' class="active"' : '';
					$url = isset($item['url']) ? $item['url'] : '#';
					$icon = isset($item['icon']) ? $item['icon'] : 'fa-circle-o';
					echo '<li'.$active.'><a href="'.$url.'"><i class="fa '.$icon.'"></i> <span>'.$item['label'].'</span></a></li>';
				}
			};
			$render_group = function($label, $icon, $items, $active_classes) use ($has_items, $render_items, $class) {
				if (!$has_items($items)) {
					return;
				}
				$active = in_array($class, $active_classes) ? ' active' : '';
				echo '<li class="treeview'.$active.'">';
				echo '<a href="#"><i class="fa '.$icon.'"></i> <span>'.$label.'</span><i class="fa fa-angle-left pull-right"></i></a>';
				echo '<ul class="treeview-menu">';
				$render_items($items);
				echo '</ul></li>';
			};

			$clientes = array(
				array('label' => 'Nueva solicitud', 'icon' => 'fa-plus', 'url' => site_url(array('customer','add_new')), 'show' => $can('sbm_hacerSP'), 'active' => $is_active('customer', 'add_new')),
				array('label' => 'Base de clientes', 'icon' => 'fa-users', 'url' => site_url(array('customer','list_clientes','A')), 'show' => $can('sbm_basecte'), 'active' => $is_active('customer', 'list_clientes')),
				array('label' => 'Clientes activos', 'icon' => 'fa-user-plus', 'url' => site_url(array('customer','activo')), 'show' => $can('sbm_cteAct'), 'active' => $is_active('customer', 'activo')),
				array('label' => 'Clientes inactivos', 'icon' => 'fa-user-times', 'url' => site_url(array('customer','inactivo')), 'show' => $can('sbm_cteIna'), 'active' => $is_active('customer', 'inactivo')),
				array('label' => 'Importar cartera', 'icon' => 'fa-file-excel-o', 'url' => site_url(array('importacion','cartera')), 'show' => $is_admin, 'active' => $is_active('importacion', 'cartera')),
				array('label' => 'Historial de credito', 'icon' => 'fa-history', 'url' => site_url(array('customer','manage')), 'show' => $can('sbm_hitoCreI'), 'active' => $is_active('customer', 'manage')),
			);

			$prestamos = array(
				array('label' => 'Pagar cuota', 'icon' => 'fa-credit-card', 'url' => site_url(array('ploan','pagar_cuota')), 'show' => $can('sbm_pagar_C'), 'active' => $is_active('ploan', 'pagar_cuota')),
				array('label' => 'Prestamos', 'icon' => 'fa-list', 'url' => site_url(array('ploan','manage')), 'show' => $can('sbm_listaPre'), 'active' => $is_active('ploan', 'manage')),
				array('label' => 'Fiadores', 'icon' => 'fa-shield', 'url' => site_url(array('ploan','fiadores')), 'show' => $can('sbm_listaPre'), 'active' => $is_active('ploan', 'fiadores')),
				array('label' => 'Desembolsados', 'icon' => 'fa-upload', 'url' => site_url(array('ploan','desembolsado')), 'show' => $can('sbm_PresDesem'), 'active' => $is_active('ploan', 'desembolsado')),
				array('label' => 'Cancelaciones', 'icon' => 'fa-check-circle', 'url' => site_url(array('ploan','cancelaciones')), 'show' => $can('sbm_PresCan'), 'active' => $is_active('ploan', 'cancelaciones')),
				array('label' => 'Comite', 'icon' => 'fa-gavel', 'url' => site_url(array('ploan','ListaPpendiente','P')), 'show' => $can('sbm_ResCom'), 'active' => $is_active('ploan', 'ListaPpendiente')),
			);

			$cajas = array(
				array('label' => 'Cajas', 'icon' => 'fa-money', 'url' => site_url(array('caja','manageCajas')), 'show' => $can('perAdminCajas'), 'active' => $is_active('caja', 'manageCajas')),
				array('label' => 'Transacciones', 'icon' => 'fa-exchange', 'url' => site_url(array('caja','manageTransacciones')), 'show' => $can('ad_cajas'), 'active' => $is_active('caja', 'manageTransacciones')),
				array('label' => 'Abrir caja', 'icon' => 'fa-folder-open', 'url' => site_url(array('caja','abrir_formCaja','1')), 'show' => $can('perAdminCajas') && $is_admin, 'active' => $is_active('caja', 'abrir_formCaja')),
				array('label' => 'Mi caja', 'icon' => 'fa-archive', 'url' => site_url(array('caja','abrir_formCaja','2')), 'show' => $can('sbm_AbrirCaja'), 'active' => $is_active('caja', 'abrir_formCaja')),
				array('label' => 'Transferir', 'icon' => 'fa-random', 'url' => site_url(array('caja','abrir_formTransf')), 'show' => $can('sbm_AbrirCaja'), 'active' => $is_active('caja', 'abrir_formTransf')),
			);

			$cartera = array(
				array('label' => 'Gestionar cartera', 'icon' => 'fa-briefcase', 'url' => site_url(array('cartera','cartera_gestion')), 'show' => $can('sbm_GeCart'), 'active' => $is_active('cartera', 'cartera_gestion')),
				array('label' => 'Cobros de hoy', 'icon' => 'fa-calendar-check-o', 'url' => site_url(array('cartera','cobros_hoy')), 'show' => $can('sbm_Cartdia'), 'active' => $is_active('cartera', 'cobros_hoy')),
				array('label' => 'Cartera del dia', 'icon' => 'fa-calendar', 'url' => site_url(array('cartera','cartera_dia')), 'show' => $can('sbm_Cartdia'), 'active' => $is_active('cartera', 'cartera_dia')),
				array('label' => 'Cartera corriente', 'icon' => 'fa-line-chart', 'url' => site_url(array('cartera','cartera_corriente')), 'show' => $can('sbm_CartCo'), 'active' => $is_active('cartera', 'cartera_corriente')),
				array('label' => 'Cartera vencida', 'icon' => 'fa-warning', 'url' => site_url(array('cartera','cartera_vencida')), 'show' => $can('sbm_CartVe'), 'active' => $is_active('cartera', 'cartera_vencida')),
				array('label' => 'Lista negra', 'icon' => 'fa-ban', 'url' => site_url(array('cartera','lista_negra')), 'show' => $can('sbm_ListaNe'), 'active' => $is_active('cartera', 'lista_negra')),
			);

			$reportes = array(
				array('label' => 'Indicadores regional', 'icon' => 'fa-line-chart', 'url' => site_url(array('report','detalle_indicadores_Reg')), 'show' => $is_regional && $can('sbm_indi'), 'active' => $is_active('report', 'detalle_indicadores_Reg')),
				array('label' => 'Indicadores', 'icon' => 'fa-bar-chart', 'url' => site_url(array('report','detalle_indicadores')), 'show' => $can('sbm_indi'), 'active' => $is_active('report', 'detalle_indicadores')),
				array('label' => 'Proyecciones', 'icon' => 'fa-area-chart', 'url' => site_url(array('report','detalle_proyeccion')), 'show' => $can('sbm_proye'), 'active' => $is_active('report', 'detalle_proyeccion')),
				array('label' => 'Recuperacion de cartera', 'icon' => 'fa-refresh', 'url' => site_url(array('report','detalle_Abo_cte')), 'show' => $can('sbm_DetalleA'), 'active' => $is_active('report', 'detalle_Abo_cte')),
				array('label' => 'Mora / Vencidos', 'icon' => 'fa-exclamation-triangle', 'url' => site_url(array('report','overdue_report')), 'show' => $is_admin, 'active' => $is_active('report', 'overdue_report')),
				array('label' => 'Rendimiento gestores', 'icon' => 'fa-trophy', 'url' => site_url(array('report','performance_report')), 'show' => $is_admin, 'active' => $is_active('report', 'performance_report')),
				array('label' => 'Ubicación GPS', 'icon' => 'fa-map-marker', 'url' => site_url(array('report','gps_tracking')), 'show' => $is_admin, 'active' => $is_active('report', 'gps_tracking')),
				array('label' => 'Bitácora auditoría', 'icon' => 'fa-shield', 'url' => site_url(array('report','audit_log')), 'show' => $is_admin, 'active' => $is_active('report', 'audit_log')),
				array('label' => 'Manual de usuario', 'icon' => 'fa-book', 'url' => site_url(array('manual')), 'show' => true, 'active' => $is_active('manual')),
			);

			$administracion = array(
				array('label' => 'Operaciones', 'icon' => 'fa-cubes', 'url' => site_url(array('operaciones','manage')), 'show' => $can('acc_gasto'), 'active' => $is_active('operaciones', 'manage')),
				array('label' => 'Usuarios', 'icon' => 'fa-users', 'url' => site_url(array('users','manage')), 'show' => $can('acc_usr'), 'active' => $is_active('users', 'manage')),
				array('label' => 'Reporte accesos', 'icon' => 'fa-eye', 'url' => site_url(array('users','controlAcc')), 'show' => $can('acc_usr'), 'active' => $is_active('users', 'controlAcc')),
				array('label' => 'Sucursales', 'icon' => 'fa-sitemap', 'url' => site_url(array('branch_','manage')), 'show' => $can('ad_sucu'), 'active' => $is_active('branch_', 'manage')),
				array('label' => 'Ajustes generales', 'icon' => 'fa-gear', 'url' => site_url(array('settings','general_settings')), 'show' => $can('ad_ajust') && $is_owner, 'active' => $is_active('settings', 'general_settings')),
				array('label' => 'Control feriados', 'icon' => 'fa-calendar', 'url' => site_url(array('settings','manageFeriado')), 'show' => $can('ad_ajust') && $is_owner, 'active' => $is_active('settings', 'manageFeriado')),
				array('label' => 'Cambiar contrasena', 'icon' => 'fa-lock', 'url' => site_url(array('settings','change_password')), 'show' => $can('ad_ajust'), 'active' => $is_active('settings', 'change_password')),
			);
		?>

		<ul class="sidebar-menu neo-main-menu">
			<li <?php if($class == 'main') echo 'class="active"'; ?>>
				<a href="<?php echo site_url(array('main')); ?>">
					<i class="fa fa-dashboard"></i> <span>Dashboard</span>
				</a>
			</li>

			<?php
				$render_group('Clientes', 'fa-users', $clientes, array('customer','importacion'));
				$render_group('Prestamos', 'fa-credit-card', $prestamos, array('ploan'));
				$render_group('Cajas', 'fa-money', $cajas, array('caja'));
				$render_group('Cartera', 'fa-briefcase', $cartera, array('cartera'));
				$render_group('Reportes', 'fa-pie-chart', $reportes, array('report','manual'));
				$render_group('Administracion', 'fa-cogs', $administracion, array('operaciones','users','branch_','settings'));
			?>
		</ul>
	</section>
</aside>
