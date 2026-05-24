<?php echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css"); ?>
<script>
	$(function() {
		$(document).on('click', '.pay_now_model', function() {
			$('.full_sreeen_overlay').show();
			var loan_id = $(this).attr('data-id');
			var emi_type = $(this).attr('data-emi_type');
			var url = '';
			if (emi_type == 'flat_emi') {
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_flat_emi_callback_func';
			} else if (emi_type == 'reducing_emi') {
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_reducing_emi_callback_func';
			}
			$.ajax({
				url: url,
				type: 'POST',
				data: { loan_id: loan_id },
				cache: false,
				success: function(res) {
					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				}
			});
			return false;
		});
	});
</script>
<?php $compact_cobros = isset($tipo_cartera) && $tipo_cartera == 'cobros_hoy'; ?>

<style>
	.cartera-toolbar {
		display: flex;
		gap: 12px;
		align-items: center;
		justify-content: space-between;
		flex-wrap: wrap;
		margin-bottom: 16px;
	}
	.cartera-title h1 {
		margin: 0;
		font-size: 26px;
		font-weight: 700;
	}
	.cartera-title p {
		margin: 4px 0 0;
		color: #657083;
	}
	.cartera-actions {
		display: flex;
		gap: 8px;
		flex-wrap: wrap;
		align-items: center;
	}
	.cartera-summary {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
		gap: 12px;
		margin-bottom: 16px;
	}
	.cartera-card {
		background: #fff;
		border: 1px solid #e7ecf3;
		border-radius: 8px;
		padding: 14px 16px;
	}
	.cartera-card small {
		display: block;
		color: #718096;
		font-size: 12px;
		text-transform: uppercase;
		letter-spacing: .04em;
	}
	.cartera-card strong {
		display: block;
		margin-top: 6px;
		font-size: 20px;
		color: #162033;
	}
	.status-pill {
		display: inline-block;
		padding: 5px 10px;
		border-radius: 999px;
		font-weight: 700;
		font-size: 12px;
	}
	.status-dia { background: #e9f8ef; color: #1f7a3a; }
	.status-corriente { background: #fff6df; color: #8a5a00; }
	.status-vencida { background: #fdecec; color: #a32222; }
	.status-normal { background: #eef4ff; color: #315fba; }
	.table-cartera td,
	.table-cartera th {
		white-space: nowrap;
		vertical-align: middle !important;
	}
	.table-cartera .client-cell {
		white-space: normal;
		min-width: 220px;
	}
	.table-cartera .muted {
		color: #697386;
		font-size: 12px;
	}
	@media print {
		.main-sidebar,
		.main-header,
		.no-print,
		.content-header {
			display: none !important;
		}
		.content-wrapper {
			margin-left: 0 !important;
		}
		.table-cartera {
			font-size: 11px;
		}
	}
</style>

<?php if (empty($print_mode)) { ?>
	<?php $this->load->view("default/header-top"); ?>
	<?php $this->load->view("default/sidebar-left"); ?>
<?php } ?>

<div class="content-wrapper">
	<section class="content-header">
		<div class="cartera-toolbar">
			<div class="cartera-title">
				<h1><?php echo $titulo_cartera; ?></h1>
				<p><?php echo $subtitulo_cartera; ?></p>
			</div>
			<div class="cartera-actions no-print">
				<?php
				$attributes = array('name' => 'filtro_cartera', 'class' => 'form-inline');
				echo form_open_multipart('cartera/' . $func, $attributes);
				?>
					<select class="form-control select2" name="usuario_list" id="usuario_list">
						<option value="0">Todos los gestores</option>
						<?php
						if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
							foreach ($usuarios_list->result() as $user) {
								$selected = ((int) $user->user_id == (int) $idusuario) ? 'selected' : '';
								echo "<option value='" . $user->user_id . "' $selected>" . $user->codigo . " " . $user->nombres . "</option>";
							}
						}
						?>
					</select>
					<button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filtrar</button>
				</form>
				<a id="downloadLink" onclick="exportCartera(this)" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Excel</a>
				<a href="<?php echo site_url(array('cartera', $func . '_print', $idusuario)); ?>" target="_blank" class="btn btn-default"><i class="fa fa-print"></i> Imprimir</a>
			</div>
		</div>
	</section>

	<section class="content">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		} ?>

		<div class="cartera-summary no-print">
			<div class="cartera-card">
				<small>Total activos</small>
				<strong><?php echo $resumen_cartera['gestion']['clientes']; ?></strong>
			</div>
			<div class="cartera-card">
				<small>Programados hoy</small>
				<strong><?php echo $resumen_cartera['cobros_hoy']['clientes']; ?></strong>
			</div>
			<div class="cartera-card">
				<small>Corrientes con atraso</small>
				<strong><?php echo $resumen_cartera['corriente']['clientes']; ?></strong>
			</div>
			<div class="cartera-card">
				<small>Vencidos</small>
				<strong><?php echo $resumen_cartera['vencida']['clientes']; ?></strong>
			</div>
			<div class="cartera-card">
				<small>Saldo filtrado</small>
				<strong>
					<?php
					$saldo_filtrado = 0;
					if ($query->num_rows() > 0) {
						foreach ($query->result() as $row_saldo) {
							$saldo_filtrado += (float) $row_saldo->saldo_total;
						}
					}
					echo $this->global_lib->moneyFormater($saldo_filtrado);
					?>
				</strong>
			</div>
		</div>

		<div class="box box-primary">
			<div class="box-body">
				<table id="carteraTable" class="table table-striped table-bordered table-cartera">
					<thead>
						<tr>
							<th>No.</th>
							<?php if (!$compact_cobros) { ?>
								<th>No. Cliente</th>
								<th>Prestamo</th>
							<?php } ?>
							<th>Cliente</th>
							<th>Gestor</th>
							<th>Frecuencia</th>
							<?php if (!$compact_cobros) { ?>
								<th>Prox. pago</th>
								<th>Vencimiento</th>
							<?php } ?>
							<th>Cuota</th>
							<th>Pagado</th>
							<th>Saldo actual</th>
							<th>Saldo pendiente</th>
							<?php if (!$compact_cobros) { ?>
								<th>Cuotas atraso</th>
							<?php } ?>
							<th>Estado</th>
							<?php if ($compact_cobros) { ?>
								<th class="no-export">Pagar</th>
							<?php } ?>
						</tr>
					</thead>
					<tbody>
						<?php
						$cont = 0;
						$total_cuota = 0;
						$total_pagado = 0;
						$total_saldo = 0;
						$total_pendiente = 0;
						if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {
								$cont++;
								$total_cuota += (float) $row->casignada;
								$total_pagado += (float) str_replace(',', '', $row->total_amount_deposite);
								$total_saldo += (float) $row->saldo_total;
								$total_pendiente += (float) $row->saldo_pendiente;
								$status_class = 'status-normal';
								if ($row->esta_vencido) {
									$status_class = 'status-vencida';
								} elseif ($row->saldo_pendiente > 0) {
									$status_class = 'status-corriente';
								} elseif ($row->programado_hoy) {
									$status_class = 'status-dia';
								}
								$cliente_url = site_url(array('customer', 'view', $myHelpers->EncryptClientId($row->cliente_numero)));
						?>
							<tr>
								<td><?php echo $cont; ?></td>
								<?php if (!$compact_cobros) { ?>
									<td><?php echo $row->cliente_numero; ?></td>
									<td><?php echo $row->loan_id; ?></td>
								<?php } ?>
								<td class="client-cell">
									<a href="<?php echo $cliente_url; ?>"><?php echo $row->customer_name; ?></a>
									<div class="muted"><?php echo $row->num_identificacion; ?> - <?php echo $row->customer_mobile; ?></div>
									<div class="muted"><?php echo $row->direccion_neg; ?></div>
								</td>
								<td><?php echo $row->gestor_display ? $row->gestor_display : '-'; ?></td>
								<td><?php echo $row->frecuencia_nombre; ?></td>
								<?php if (!$compact_cobros) { ?>
									<td><?php echo $row->proxima_fecha_pago ? $this->global_lib->get_default_date('', $row->proxima_fecha_pago) : '-'; ?></td>
									<td><?php echo $row->fecha_vencimiento ? $this->global_lib->get_default_date('', $row->fecha_vencimiento) : '-'; ?></td>
								<?php } ?>
								<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>
								<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->total_amount_deposite); ?></td>
								<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->saldo_total); ?></td>
								<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->saldo_pendiente); ?></td>
								<?php if (!$compact_cobros) { ?>
									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($row->cuotas_atrasadas); ?></td>
								<?php } ?>
								<td><span class="status-pill <?php echo $status_class; ?>"><?php echo $row->cartera_estado; ?></span></td>
								<?php if ($compact_cobros) { ?>
									<td class="no-export">
										<a class="pay_now_model btn btn-primary btn-sm" href="#" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-emi_type="<?php echo $row->emi_type; ?>">
											<i class="fa fa-credit-card"></i> Pagar
										</a>
									</td>
								<?php } ?>
							</tr>
						<?php
							}
						}
						?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="<?php echo $compact_cobros ? 4 : 8; ?>">Totales</th>
							<th><?php echo $this->global_lib->moneyFormater($total_cuota); ?></th>
							<th><?php echo $this->global_lib->moneyFormater($total_pagado); ?></th>
							<th><?php echo $this->global_lib->moneyFormater($total_saldo); ?></th>
							<th><?php echo $this->global_lib->moneyFormater($total_pendiente); ?></th>
							<th colspan="<?php echo $compact_cobros ? 2 : 2; ?>"></th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</section>
</div>

<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>

<script>
	function exportCartera(elem) {
		var table = document.getElementById("carteraTable");
		var nombre = <?php echo json_encode($titulo_cartera); ?>;
		if (window.exportF) {
			return window.exportF(elem, "#carteraTable", nombre);
		}
		var html = table.outerHTML;
		elem.setAttribute("href", "data:application/vnd.ms-excel;charset=utf-8," + encodeURIComponent(html));
		elem.setAttribute("download", nombre.replace(/\s+/g, "_").toLowerCase() + ".xls");
		return false;
	}

	$(function() {
		$('#carteraTable').DataTable({
			paging: true,
			lengthChange: true,
			searching: true,
			ordering: true,
			info: true,
			autoWidth: false,
			scrollX: true,
			language: {
				search: "Buscar:",
				lengthMenu: "Mostrar _MENU_ registros",
				info: "Mostrando _START_ a _END_ de _TOTAL_",
				zeroRecords: "No hay registros para mostrar",
				paginate: { next: "Siguiente", previous: "Anterior" }
			}
		});
	});
</script>
