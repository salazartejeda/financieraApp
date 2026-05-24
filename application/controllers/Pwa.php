<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pwa extends CI_Controller
{
	public function manifest()
	{
		$this->load->helper('url');
		$this->load->library('Global_lib');
		$branding = $this->global_lib->get_branding();
		$name = !empty($branding['company_trade_name']) ? $branding['company_trade_name'] : 'Sistema de Prestamos';
		$short_name = !empty($branding['app_short_name']) ? $branding['app_short_name'] : 'Prestamos';
		$icon = !empty($branding['company_logo_url']) ? $branding['company_logo_url'] : base_url('assets/pwa/icon.svg');

		$manifest = array(
			'name' => $name,
			'short_name' => $short_name,
			'description' => 'Sistema de gestion de cartera, prestamos y caja.',
			'start_url' => site_url(array('main')),
			'scope' => base_url(),
			'display' => 'standalone',
			'orientation' => 'portrait',
			'background_color' => '#f5f7fb',
			'theme_color' => '#0f172a',
			'icons' => array(
				array(
					'src' => $icon,
					'sizes' => '192x192',
					'type' => 'image/png',
					'purpose' => 'any maskable'
				),
				array(
					'src' => base_url('assets/pwa/icon.svg'),
					'sizes' => 'any',
					'type' => 'image/svg+xml',
					'purpose' => 'any maskable'
				)
			),
			'shortcuts' => array(
				array(
					'name' => 'Pagar cuota',
					'short_name' => 'Pagar',
					'url' => site_url(array('ploan', 'pagar_cuota')),
					'icons' => array(array('src' => base_url('assets/pwa/icon.svg'), 'sizes' => 'any'))
				),
				array(
					'name' => 'Cobros de hoy',
					'short_name' => 'Cobros',
					'url' => site_url(array('cartera', 'cobros_hoy')),
					'icons' => array(array('src' => base_url('assets/pwa/icon.svg'), 'sizes' => 'any'))
				)
			)
		);

		$this->output
			->set_content_type('application/manifest+json')
			->set_output(json_encode($manifest, JSON_UNESCAPED_SLASHES));
	}
}
