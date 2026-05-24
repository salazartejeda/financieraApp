<?php echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css"); ?>

<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');
		$(document).on('click', '.pay_now_model', function() {
			$('.full_sreeen_overlay').show();
			var loan_id = $(this).attr('data-id');
			var emi_type = $(this).attr('data-emi_type');
			var url = emi_type == 'reducing_emi'
				? '<?php echo site_url(); ?>ajax/open_pay_now_model_reducing_emi_callback_func'
				: '<?php echo site_url(); ?>ajax/open_pay_now_model_flat_emi_callback_func';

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

<style>
	.payment-hero {
		display: flex;
		justify-content: space-between;
		gap: 16px;
		align-items: flex-end;
		flex-wrap: wrap;
		margin-bottom: 18px;
	}
	.payment-hero h1 {
		margin: 0;
		font-size: 26px;
		font-weight: 700;
	}
	.payment-hero p {
		margin: 4px 0 0;
		color: #667085;
	}
	.payment-search {
		background: #fff;
		border: 1px solid #e6ebf2;
		border-radius: 8px;
		padding: 14px;
		margin-bottom: 16px;
	}
	.loan-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
		gap: 14px;
	}
	.loan-card {
		background: #fff;
		border: 1px solid #e6ebf2;
		border-radius: 8px;
		padding: 16px;
		box-shadow: 0 10px 28px rgba(15, 23, 42, .04);
	}
	.loan-card-head {
		display: flex;
		justify-content: space-between;
		gap: 12px;
		align-items: flex-start;
		margin-bottom: 12px;
	}
	.loan-card h3 {
		margin: 0;
		font-size: 18px;
		font-weight: 700;
	}
	.loan-card .muted {
		color: #667085;
		font-size: 12px;
		margin-top: 3px;
	}
	.loan-status {
		border-radius: 999px;
		padding: 5px 10px;
		font-weight: 700;
		font-size: 12px;
		white-space: nowrap;
	}
	.loan-status.ok { background: #e9f8ef; color: #1f7a3a; }
	.loan-status.warn { background: #fff6df; color: #8a5a00; }
	.loan-status.danger { background: #fdecec; color: #a32222; }
	.loan-metrics {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 10px;
		margin: 14px 0;
	}
	.loan-metric {
		background: #f7f9fc;
		border-radius: 8px;
		padding: 10px;
	}
	.loan-metric span {
		display: block;
		color: #667085;
		font-size: 12px;
	}
	.loan-metric strong {
		display: block;
		margin-top: 3px;
		font-size: 17px;
		color: #182230;
	}
	.loan-progress {
		height: 8px;
		background: #edf2f7;
		border-radius: 999px;
		overflow: hidden;
		margin: 12px 0 8px;
	}
	.loan-progress-bar {
		height: 100%;
		background: #2f80ed;
		border-radius: inherit;
	}
	.loan-actions {
		display: flex;
		gap: 8px;
		justify-content: flex-end;
		margin-top: 14px;
	}
	.empty-state {
		background: #fff;
		border: 1px dashed #cfd7e6;
		border-radius: 8px;
		padding: 24px;
		text-align: center;
		color: #667085;
	}
	@media (max-width: 640px) {
		.loan-grid {
			grid-template-columns: 1fr;
		}
		.loan-metrics {
			grid-template-columns: 1fr;
		}
		.payment-hero {
			align-items: stretch;
		}
	}
</style>

<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>

<div class="content-wrapper">
	<section class="content-header">
		<div class="payment-hero">
			<div>
				<h1>Pagar cuota</h1>
				<p>Busca el cliente y registra el abono sobre el prestamo activo correcto.</p>
			</div>
		</div>
	</section>

	<section class="content">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		} ?>

		<div class="payment-search no-print">
			<?php
			$attributes = array('name' => 'add_form_post', 'class' => 'form');
			echo form_open_multipart('ploan/pagar_cuota?id=' . $idusuario, $attributes);
			?>
				<div class="row">
					<div class="col-md-7">
						<select class="form-control select2" name="usuario_list" id="usuario_list" style="width: 100%;">
							<option value="0">Buscar cliente por nombre o cedula</option>
							<?php
							if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
								foreach ($usuarios_list->result() as $row) {
									$selected = ($row->num_identificacion == $idusuario) ? 'selected' : '';
									echo "<option value='" . $row->num_identificacion . "' $selected>" . $row->num_identificacion . " / " . $row->customer_name . "</option>";
								}
							}
							?>
						</select>
					</div>
					<div class="col-md-5">
						<button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
						<span class="text-warning" style="margin-left:10px;"><?php echo $mensaje; ?></span>
					</div>
				</div>
			</form>
		</div>

		<?php if ($query->num_rows() > 0) { ?>
			<div class="loan-grid">
				<?php foreach ($query->result() as $row) {
					$total = (float) str_replace(',', '', $row->total_monto_pagar);
					$paid = (float) str_replace(',', '', $row->total_amount_deposite);
					$quota = max((float) str_replace(',', '', $row->casignada), 0.01);
					$principal = (float) str_replace(',', '', $row->principal_amount);
					$balance = max(0, $total - $paid);
					$suggested = min($quota, $balance);
					$principal_balance = $total > 0 ? max(0, $principal - (($principal / $total) * $paid)) : $principal;
					$paid_percent = $total > 0 ? min(100, ($paid / $total) * 100) : 0;
					$paid_installments = $paid / $quota;
					$remaining_installments = $balance / $quota;
					$is_due = !empty($row->fecha_vencimiento) && (int) $row->fecha_vencimiento < strtotime(date('Y-m-d'));
					$status_class = $is_due ? 'danger' : ($balance <= $quota ? 'warn' : 'ok');
					$status_text = $is_due ? 'Vencido' : ($balance <= $quota ? 'Ultima cuota' : 'Activo');
					$cliente_id = !empty($row->cliente_ID) ? $row->cliente_ID : $row->customer_ID;
					$frequency = 'Mensual';
					if ((int) $row->frecuencia == 1) {
						$frequency = 'Diario / ' . $row->cobranza;
					} elseif ((int) $row->frecuencia == 7) {
						$frequency = 'Semanal';
					} elseif ((int) $row->frecuencia == 15) {
						$frequency = 'Quincenal';
					} elseif ((int) $row->frecuencia >= 360) {
						$frequency = 'Anual';
					}
				?>
					<div class="loan-card">
						<div class="loan-card-head">
							<div>
								<h3><?php echo ucfirst($row->customer_name); ?></h3>
								<div class="muted">Cliente <?php echo $cliente_id; ?> - Prestamo <?php echo $row->loan_id; ?> - <?php echo $row->num_identificacion; ?></div>
								<div class="muted">Gestor <?php echo !empty($row->gestor_codigo) ? $row->gestor_codigo : '-'; ?> - <?php echo $frequency; ?></div>
							</div>
							<span class="loan-status <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
						</div>

						<div class="loan-progress">
							<div class="loan-progress-bar" style="width: <?php echo $paid_percent; ?>%;"></div>
						</div>
						<div class="muted"><?php echo $this->global_lib->moneyFormaterWithoutSymbol($paid); ?> pagado de <?php echo $this->global_lib->moneyFormaterWithoutSymbol($total); ?></div>

						<div class="loan-metrics">
							<div class="loan-metric">
								<span>Cuota sugerida</span>
								<strong><?php echo $this->global_lib->moneyFormater($suggested); ?></strong>
							</div>
							<div class="loan-metric">
								<span>Saldo total</span>
								<strong><?php echo $this->global_lib->moneyFormater($balance); ?></strong>
							</div>
							<div class="loan-metric">
								<span>Saldo principal</span>
								<strong><?php echo $this->global_lib->moneyFormater($principal_balance); ?></strong>
							</div>
							<div class="loan-metric">
								<span>Cuotas</span>
								<strong><?php echo $this->global_lib->moneyFormaterWithoutSymbol($paid_installments); ?> / <?php echo $this->global_lib->moneyFormaterWithoutSymbol($remaining_installments); ?></strong>
							</div>
						</div>

						<div class="muted">
							Desembolso: <?php echo !empty($row->fe_aprobacion) ? $this->global_lib->get_default_date('', $row->fe_aprobacion) : '-'; ?>
							- Vence: <?php echo !empty($row->fecha_vencimiento) ? $this->global_lib->get_default_date('', $row->fecha_vencimiento) : '-'; ?>
						</div>

						<div class="loan-actions">
							<a href="<?php echo site_url(array('customer', 'view', $myHelpers->EncryptClientId($cliente_id))); ?>" class="btn btn-default btn-sm">
								<i class="fa fa-user"></i> Perfil
							</a>
							<a class="pay_now_model btn btn-primary btn-sm" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-emi_type="<?php echo $row->emi_type; ?>" href="#">
								<i class="fa fa-credit-card"></i> Pagar
							</a>
						</div>
					</div>
				<?php } ?>
			</div>
		<?php } else { ?>
			<div class="empty-state">
				<i class="fa fa-search fa-2x"></i>
				<p><?php echo $mensaje; ?></p>
			</div>
		<?php } ?>
	</section>
</div>

<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>
