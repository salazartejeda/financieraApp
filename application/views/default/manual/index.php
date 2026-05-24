<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>

<div class="content-wrapper">
	<section class="content-header">
		<div class="manual-hero">
			<div>
				<span class="neo-eyebrow">Centro de ayuda</span>
				<h1>Manual de usuario</h1>
				<p>Guia practica para operar clientes, solicitudes, cobros, caja, reportes y configuracion diaria del sistema.</p>
			</div>
			<div class="manual-install">
				<span>App para gestores</span>
				<strong>Instalar en el celular</strong>
				<p>En Android abre el menu del navegador y toca Instalar app o Agregar a pantalla de inicio. En iPhone usa Compartir y Agregar a inicio.</p>
			</div>
		</div>
	</section>

	<section class="content manual-page">
		<div class="manual-tabs no-print">
			<button type="button" class="active" data-manual-filter="all">Todo</button>
			<button type="button" data-manual-filter="gestor">Gestores</button>
			<button type="button" data-manual-filter="admin">Administracion</button>
			<button type="button" data-manual-filter="caja">Caja</button>
			<button type="button" data-manual-filter="reportes">Reportes</button>
		</div>

		<div class="manual-grid">
			<div class="manual-card" data-manual-section="admin gestor">
				<div class="manual-thumb">
					<div class="manual-thumb-bar"></div>
					<div class="manual-thumb-grid">
						<div class="manual-thumb-line teal"></div>
						<div class="manual-thumb-line"></div>
						<div class="manual-thumb-line amber"></div>
						<div class="manual-thumb-line rose"></div>
					</div>
					<div class="manual-thumb-pill"></div>
					<div class="manual-thumb-pill"></div>
				</div>
				<h3>Dashboard</h3>
				<p>Revisa saldo activo, cobros del dia, vencidos, recuperacion y alertas principales antes de iniciar operaciones.</p>
			</div>

			<div class="manual-card" data-manual-section="admin">
				<div class="manual-thumb">
					<div class="manual-thumb-bar"></div>
					<div class="manual-thumb-pill"></div>
					<div class="manual-thumb-pill"></div>
					<div class="manual-thumb-grid">
						<div class="manual-thumb-line teal"></div>
						<div class="manual-thumb-line"></div>
					</div>
				</div>
				<h3>Nueva solicitud</h3>
				<p>Completa los datos por pasos, selecciona gestor obligatorio, revisa condiciones del prestamo y guarda al final.</p>
			</div>

			<div class="manual-card" data-manual-section="gestor admin">
				<div class="manual-thumb">
					<div class="manual-thumb-bar"></div>
					<div class="manual-thumb-grid">
						<div class="manual-thumb-line"></div>
						<div class="manual-thumb-line teal"></div>
						<div class="manual-thumb-line"></div>
						<div class="manual-thumb-line amber"></div>
					</div>
				</div>
				<h3>Pagar cuota</h3>
				<p>Busca por nombre o identificacion, confirma cliente y prestamo, registra el monto sugerido o un abono menor y confirma el recibo.</p>
			</div>

			<div class="manual-card" data-manual-section="gestor admin">
				<div class="manual-thumb">
					<div class="manual-thumb-bar"></div>
					<div class="manual-thumb-pill"></div>
					<div class="manual-thumb-grid">
						<div class="manual-thumb-line teal"></div>
						<div class="manual-thumb-line rose"></div>
						<div class="manual-thumb-line amber"></div>
						<div class="manual-thumb-line"></div>
					</div>
				</div>
				<h3>Cartera y cobros</h3>
				<p>Cobros de hoy muestra las cuotas programadas. La cartera vencida separa clientes fuera de plazo y cartera corriente muestra saldos incompletos.</p>
			</div>

			<div class="manual-card" data-manual-section="caja admin">
				<div class="manual-thumb">
					<div class="manual-thumb-bar"></div>
					<div class="manual-thumb-grid">
						<div class="manual-thumb-line teal"></div>
						<div class="manual-thumb-line amber"></div>
					</div>
					<div class="manual-thumb-pill"></div>
					<div class="manual-thumb-pill"></div>
				</div>
				<h3>Caja</h3>
				<p>Abre caja, registra movimientos, revisa transacciones, reimprime comprobantes y anula solo cuando corresponda.</p>
			</div>

			<div class="manual-card" data-manual-section="reportes admin">
				<div class="manual-thumb">
					<div class="manual-thumb-bar"></div>
					<div class="manual-thumb-grid">
						<div class="manual-thumb-line"></div>
						<div class="manual-thumb-line teal"></div>
						<div class="manual-thumb-line amber"></div>
						<div class="manual-thumb-line"></div>
					</div>
					<div class="manual-thumb-pill"></div>
				</div>
				<h3>Reportes y Excel</h3>
				<p>Aplica filtros primero y luego exporta. El archivo debe reflejar exactamente la informacion filtrada en pantalla.</p>
			</div>
		</div>

		<div class="manual-panel" data-manual-section="gestor admin">
			<h2>Flujo recomendado para registrar un pago</h2>
			<div class="manual-step">
				<div class="manual-step-number">1</div>
				<div>
					<strong>Entrar a Prestamos / Pagar cuota</strong>
					<p>Usa el buscador para localizar al cliente por nombre o numero de identificacion. Si eres gestor, solo veras tus clientes asignados.</p>
				</div>
			</div>
			<div class="manual-step">
				<div class="manual-step-number">2</div>
				<div>
					<strong>Confirmar el prestamo correcto</strong>
					<p>Antes de pagar revisa saldo total, cuota sugerida, frecuencia, gestor y estado. Si el cliente tiene mas de un prestamo, elige el correcto.</p>
				</div>
			</div>
			<div class="manual-step">
				<div class="manual-step-number">3</div>
				<div>
					<strong>Registrar monto y guardar</strong>
					<p>El sistema propone la cuota actual y bloquea montos mayores al saldo pendiente. Al guardar, se genera el recibo para imprimir o volver atras.</p>
				</div>
			</div>
		</div>

		<div class="manual-panel" data-manual-section="admin">
			<h2>Configuracion para otro cliente</h2>
			<div class="manual-step">
				<div class="manual-step-number">1</div>
				<div>
					<strong>Ajustes generales</strong>
					<p>Cambia nombre comercial, nombre legal, moneda, telefonos, direccion, logotipos, textos legales y datos que salen en documentos.</p>
				</div>
			</div>
			<div class="manual-step">
				<div class="manual-step-number">2</div>
				<div>
					<strong>Usuarios y roles</strong>
					<p>Crea administradores, cajeros y gestores. A cada gestor asignale clientes para que vea solo su cartera y sus cobros.</p>
				</div>
			</div>
			<div class="manual-step">
				<div class="manual-step-number">3</div>
				<div>
					<strong>Importar cartera inicial</strong>
					<p>Si el negocio ya tiene clientes activos, usa Importar cartera para cargar clientes, prestamos, saldos, cuotas pagadas y fechas de cobro.</p>
				</div>
			</div>
		</div>

		<div class="manual-panel manual-faq">
			<h2>Preguntas frecuentes</h2>
			<button type="button">No veo todos los clientes</button>
			<div class="answer">Los gestores solo ven los clientes asignados. Un administrador puede revisar o cambiar el gestor desde clientes o cartera.</div>
			<button type="button">El pago no permite guardar un monto mayor</button>
			<div class="answer">Es correcto. El sistema limita el pago al saldo pendiente para evitar sobrepagos y saldos negativos.</div>
			<button type="button">Como instalo la app en el celular</button>
			<div class="answer">Abre el sistema desde Chrome o Safari, entra al menu del navegador y elige Instalar app o Agregar a pantalla de inicio.</div>
			<button type="button">Que hago antes de exportar a Excel</button>
			<div class="answer">Aplica los filtros que necesitas y luego descarga. La exportacion toma la misma informacion filtrada de la vista.</div>
		</div>
	</section>
</div>

<script>
	$(function () {
		$('[data-manual-filter]').on('click', function () {
			var filter = $(this).data('manual-filter');
			$('[data-manual-filter]').removeClass('active');
			$(this).addClass('active');

			$('[data-manual-section]').each(function () {
				var sections = String($(this).data('manual-section'));
				$(this).toggle(filter === 'all' || sections.indexOf(filter) !== -1);
			});
		});

		$('.manual-faq button').on('click', function () {
			$(this).toggleClass('open');
		});
	});
</script>
