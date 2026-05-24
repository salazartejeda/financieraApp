<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');

		$("input[name=estado_p]").change(function () {			 
			//alert("Bien!!!, seleccionada es: " + $(this).val());
			window.location.href = '<?php echo site_url(); ?>/ploan/ListaPpendiente/'+$(this).val();
						
		});

		$('.ver_solicitud_model').click(function() {
			$('.full_sreeen_overlay').show();
			var loan_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id'); ?>";
			if (user_id && user_id == 0) {
				window.location.href = '<?php echo site_url(); ?>logins';
			}
			var emi_type = $(this).attr('data-emi_type');
			var url = '<?php echo site_url(); ?>ajax/open_model_Solicitud';
			//var url = '';
			/*if (emi_type == 'flat_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_flat_emi_callback_func';
			else if (emi_type == 'reducing_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_reducing_emi_callback_func';*/

			$.ajax({
				url: url,
				type: 'POST',
				success: function(res) {
					//$('.content-wrapper').append(res);

					$('.model_wrapper').html(res);
					$('.modal').show();
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'loan_id': loan_id,
					'u_id': user_id
				},
				cache: false

			});
			return false;
		});
	});
</script>
<style type="text/css">
	.fa-2x {
		font-size: 1.2em;
	}

	.w62 {
		width: 62px;
	}

	.pad-right-5 {
		padding-right: 5px !important;
	}

	table thead th,
	table tbody td {
		white-space: nowrap;
	}
</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Nuevas Solicitudes
		</h1>

	</section>

	<!-- Main content -->
	<section class="content">

		<!-- SELECT2 EXAMPLE -->
		<div class="box box-primary">




			<div class="box-body content-box">

				<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>

				<div class="col-md-12">
					<input  type="radio" name="estado_p" <?php if($Tlista == 'P') echo 'checked="checked"'; ?> value="P" id="estado_p"><label for="estado_p"> &nbsp;&nbsp;Lista Pendientes</label>
					<input  type="radio" name="estado_p" <?php if($Tlista == 'R') echo 'checked="checked"'; ?> value="R" id="estado_p"><label for="estado_p"> &nbsp;&nbsp;Lista Rechazados</label>
				</div>

				<table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th><?php echo mlx_get_lang("No. Client"); ?></th>
							<th><?php echo mlx_get_lang("No. Prést"); ?></th>
							<th><?php echo mlx_get_lang("Ciclo"); ?></th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Customer Name"); ?></th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Fecha"); ?></th>
							<!--<th class="pad-right-5"><?php echo mlx_get_lang("End Date"); ?></th>-->
							<th class="pad-right-5"><?php echo mlx_get_lang("Principal"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
							<th style="display: none;" class="pad-right-5"><?php echo mlx_get_lang("File Charge"); ?> (%)</th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Interest"); ?> (%)</th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Time period"); ?></th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Estado"); ?></th>
							<!--<th class="pad-right-5"><?php echo mlx_get_lang("Penalty"); ?> (%)</th>-->
							<th style="display: none;" class="pad-right-5"><?php echo mlx_get_lang("EMI"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>

						<!--	<th class="pad-right-5"><?php echo mlx_get_lang("Cuota"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>

							<th class="pad-right-5"><?php echo mlx_get_lang("Próxima"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Penalty Charge"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Undeposite"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Outstanding"); ?> (<?php echo $this->site_currency_symbol; ?>)</th>-->
							<!--<th class="pad-right-5"><?php echo mlx_get_lang("Pay EMI"); ?></th>-->
							<th>Comentarios</th>
							<th class="pad-right-5"><?php echo mlx_get_lang("Actions"); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

								$outstanding_amount = 0;
						
						?>
								<tr>
								<?php
									///////// Validar si cliente existe en tabla Clientes
									$rc = $this->Common_model->commonQuery("select * from clientes where num_identificacion = '$row->num_identificacion'");
									if ($rc->num_rows() > 0) {
										$acc1_row = $rc->row();
										$idc = $acc1_row->customer_ID;
									} else {
										$idc = 0;
									}
									//////// Fin Validar si cliente existe
									?>
									<td><?php echo $idc; ?></td>
									<td><?php echo  $row->customer_acc_no; ?></td>
									<td><?php echo  $row->ciclo; ?></td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo  $myHelpers->global_lib->get_default_date('', $row->loan_date); ?></td>
									<!--<td><?php echo  $end_date; ?></td>-->
									<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></td>
									<td style="display: none;"><?php echo  $row->file_charge; ?></td>
									<td><?php $it = $row->interest_rate;
										echo  $it; ?></td>

									<?php
										if (isset($row->frecuencia) && !empty($row->frecuencia))
										{
											if ($row->frecuencia==1)
											{
												$plz=$row->time_periods*22;
												 $fr = 'dias';
											}else if ($row->frecuencia==7)
											{
												$plz=$row->time_periods*4;
												 $fr = 'semanas';
											} 
											else if ($row->frecuencia==15)
											{
												$plz=$row->time_periods*2;
												$fr = 'quincenas';
											}	 
											else
											{
												$plz=$row->time_periods;
												$fr = 'meses';
											} 
												 
										}
										else
										$plz = '-';
									?>
									<td><?php echo  $plz.' '.$fr; ?></td>
									<td><?php echo  $row->loan_status; ?></td>
									<td><?php echo  $row->observaciones; ?></td>
									<!--<td><?php echo  $row->penalty; ?></td>-->
									<td style="display: none;"><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->emi_amount); ?></td>

									<!--<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?></td>-->

									<!--<td><?php /*
										if ($advance_payment_month > 0 && ($time_periods) != $total_loan_payment_count->num_rows())
											echo '<span style="color:green;">' . mlx_get_lang("Pago Anticipado:") . ' ' . $myHelpers->global_lib->get_default_date('', $advance_payment_date) . '</span>';
										else if (($time_periods) == $total_loan_payment_count->num_rows())
											echo '0';
										else {
											echo $this->global_lib->moneyFormaterWithoutSymbol(($EMI * $due_months));
										} */?></td>

									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($penalty_per_day * $due_days); ?></td>
									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($undeposite_penalty); ?></td>
									<td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($outstanding_amount); ?></td>-->
									<!--<td>
										<?php /*
										if ((($time_periods  - $emi_paid) > 0) || $undeposite_penalty > 0) {
										?>
											<a class="pay_now_model btn bg-olive btn-sm" data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-emi_type="<?php echo $row->emi_type; ?>" href="#" title="<?php echo mlx_get_lang("Pay Now"); ?>"><i class="fa fa-credit-card fa-2x"></i></a>
										<?php } else if (((($time_periods) - $emi_paid) == 0 && $undeposite_penalty == 0)) {
											echo '<span style="color:red;">Closed</span>';
										} */?>
									</td>-->
									<!--<td class="action_block">-->
										<!--<a href="<?php $segments = array('ploan', 'edit', $myHelpers->EncryptClientId($row->loan_id));
														echo site_url($segments); ?>" title="Edit"><i class="fa fa-edit fa-2x"></i></a>
							<a class="pay_now_model" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" 
							data-customer-name="<?php echo $row->customer_name; ?>"
							href="#" title="Pay Now" ><i class="fa fa-credit-card fa-2x"></i></a>-->
								<td class="action_block">
								<a href="<?php $segments = array('report', 'plan_pago', $myHelpers->EncryptClientId($row->customer_ID));
													echo site_url($segments); ?>" title="Plan de Pago" data-toggle="tooltip" class="btn btn-sm btn-default" target="_blank">PP</a>
										<a class="ver_solicitud_model btn bg-olive btn-sm" data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-emi_type="<?php echo $row->emi_type; ?>" href="#" title="<?php echo mlx_get_lang("Ver Solicitud"); ?>"><i class="fa fa-eye fa-2x"></i></a>
										<?php if ($this->session->userdata('user_type') == 'admin') { ?>
												<a href="<?php $segments = array('ploan', 'edit', $myHelpers->EncryptClientId($row->loan_id), $myHelpers->EncryptClientId($row->customer_ID));
															echo site_url($segments); ?>" title="Cambiar Condiciones" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>
											<?php } ?>	

								<!--	<a href="<?php $segments = array('customer', 'edit', $myHelpers->EncryptClientId($row->customer_ID));
														echo site_url($segments); ?>" title="Ver Solicitud" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-eye fa-2x"></i></a>-->


											<?php if ($this->session->userdata('user_type') == 'admin') { ?>
												<a href="<?php $segments = array('ploan', 'delete', $myHelpers->EncryptClientId($row->loan_id), $myHelpers->EncryptClientId($row->customer_ID));
															echo site_url($segments); ?>" title="Eliminar Solicitud" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x" ></i></a>
											<?php } ?>
																					
									</td>
								</tr>
						<?php 	}
						}	?>


					</tbody>

				</table>
			</div>
		</div><!-- /.box -->

		<!-- /.row -->

	</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<!-- DataTables -->
<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>

<script>
	$(function() {
		//$("#example1").DataTable();
		$('#example2').DataTable({
			"paging": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"scrollX": true,
			"columnDefs": [{
					"orderable": false,
					"targets": 2
				},
				{
					"orderable": false,
					"targets": 3
				}, {
					"orderable": false,
					"targets": 4
				}, {
					"orderable": false,
					"targets": 5
				},
				{
					"orderable": false,
					"targets": 6
				}, {
					"orderable": false,
					"targets": 7
				}, {
					"orderable": false,
					"targets": 8
				},
				{
					"orderable": false,
					"targets": 9
				}, {
					"orderable": false,
					"targets": 10
				}, {
					"orderable": false,
					"targets": 11
				}
			]
		});


		$('.content-box .select-all').click(function() {
			//alert($(this).is(':checked'));
			if ($(this).is(':checked'))
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', true);
			else {
				$(this).parent().parent().parent().parent().find(':checkbox').attr('checked', false);
				$(this).parent().parent().parent().parent().find(':checkbox').removeAttr('checked');
			}
		});
		
	});
</script>