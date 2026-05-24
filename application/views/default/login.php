<!DOCTYPE html>
<html lang="es">
<head>
<?php $branding = isset($branding) ? $branding : $this->global_lib->get_branding(); ?>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<link rel="manifest" href="<?php echo site_url(array('pwa', 'manifest')); ?>">
	<meta name="theme-color" content="#0f172a">
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="<?php echo html_escape($branding['app_short_name']); ?>">
	<link rel="apple-touch-icon" href="<?php echo html_escape($branding['company_logo_url']); ?>">
	<title><?php echo mlx_get_lang('Login'); ?> | <?php echo $branding['company_trade_name']; ?></title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
	<?php
		echo link_tag("themes/$theme/bootstrap/css/bootstrap.min.css");
		echo link_tag("themes/$theme/css/neo-login.css");
		echo '<link href="'.$branding['company_favicon_url'].'" rel="shortcut icon" type="image/ico" />';
	?>
	<style>
		.neo-pwa-install {
			align-items: center;
			background: #0f766e;
			border: 0;
			border-radius: 999px;
			bottom: 18px;
			box-shadow: 0 18px 40px rgba(15,23,42,.20);
			color: #fff;
			display: inline-flex;
			font-weight: 800;
			gap: 8px;
			min-height: 44px;
			padding: 0 16px;
			position: fixed;
			right: 18px;
			z-index: 20;
		}
	</style>
</head>

<body class="neo-login-body">
	<main class="neo-login-page">
		<section class="neo-login-panel">
			<div class="neo-login-brand">
				<img src="<?php echo $branding['company_logo_login_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>">
				<span><?php echo html_escape($branding['app_display_name']); ?></span>
				<h1><?php echo html_escape($branding['company_trade_name']); ?></h1>
			</div>

			<?php
				$attributes = array('name' => 'login_form', 'class' => 'neo-login-form');
				echo form_open('logins/login', $attributes);
			?>
				<?php
					if(isset($_SESSION['msg']) & !empty($_SESSION['msg'])) {
						echo '<div class="neo-login-message">'.$_SESSION['msg'].'</div>';
						unset($_SESSION['msg']);
					}
				?>

				<label for="username">Usuario</label>
				<div class="neo-login-field">
					<i class="fa fa-user"></i>
					<input id="username" type="text" name="username" required autocomplete="username" placeholder="Ingrese su usuario">
				</div>

				<label for="userpass">Contraseña</label>
				<div class="neo-login-field">
					<i class="fa fa-lock"></i>
					<input id="userpass" type="password" name="userpass" required autocomplete="current-password" placeholder="Ingrese su contraseña">
					<button type="button" class="neo-pass-toggle" aria-label="Mostrar contraseña">
						<i class="fa fa-eye"></i>
					</button>
				</div>

				<button type="submit" name="submit" class="neo-login-submit">
					<span>Ingresar</span>
					<i class="fa fa-arrow-right"></i>
				</button>
			</form>
		</section>

		<section class="neo-login-aside" aria-hidden="true">
			<div>
				<span class="neo-login-kicker">Gestión financiera</span>
				<h2>Control claro para decisiones rápidas.</h2>
				<p>Cartera, pagos, clientes y reportes en una experiencia más limpia y enfocada.</p>
			</div>
		</section>
	</main>

<?php
	echo script_tag("themes/$theme/plugins/jQuery/jQuery-2.1.4.min.js");
?>
	<script>
		if ('serviceWorker' in navigator) {
			window.addEventListener('load', function () {
				navigator.serviceWorker.register('<?php echo base_url("service-worker.js"); ?>').catch(function () {});
			});
		}

		var deferredInstallPrompt = null;
		window.addEventListener('beforeinstallprompt', function (event) {
			event.preventDefault();
			deferredInstallPrompt = event;
			if ($('.neo-pwa-install').length === 0) {
				$('body').append('<button type="button" class="neo-pwa-install"><i class="fa fa-mobile"></i> Instalar app</button>');
			}
		});

		$(document).on('click', '.neo-pwa-install', function () {
			if (!deferredInstallPrompt) {
				return;
			}

			deferredInstallPrompt.prompt();
			deferredInstallPrompt.userChoice.finally(function () {
				deferredInstallPrompt = null;
				$('.neo-pwa-install').remove();
			});
		});

		$(function () {
			$('p.error_msg,p.success_msg').delay(5000).fadeOut('slow');
			$('.neo-pass-toggle').on('click', function() {
				var input = $('#userpass');
				var visible = input.attr('type') === 'text';
				input.attr('type', visible ? 'password' : 'text');
				$(this).find('i').toggleClass('fa-eye fa-eye-slash');
			});
		});
	</script>
</body>
</html>
