<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {
		$('.alert').delay(5000).fadeOut('slow');

		$('.pay_now_model').click(function() {
			$('.full_sreeen_overlay').show();
			var loan_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id'); ?>";
			if (user_id && user_id == 0) {
				window.location.href = '<?php echo site_url(); ?>logins';
			}
			var emi_type = $(this).attr('data-emi_type');
			var url = '';
			if (emi_type == 'flat_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_flat_emi_callback_func';
			else if (emi_type == 'reducing_emi')
				url = '<?php echo site_url(); ?>ajax/open_pay_now_model_reducing_emi_callback_func';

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
					'loan_id': loan_id
				},
				cache: false

			});
			return false;
		});

		$("#usuario_list").on('change', function() {
			$id_usurio_select = $("#usuario_list").val();
			//$("#usuario_list").val($idusuario)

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

	.clase {
		white-space: nowrap;
		overflow-x: auto;
	}

	@media print {
		.off_cus_copy_text {
			color: red;
		}

		div table {
			font-size: 50%;
		}

		p {
			margin-bottom: 0px;
		}

		h3 {
			font-size: 100%;
		}

		.block_footer {
			margin-bottom: 1px;
			padding-bottom: 1px;
		}

		.invoice {
			margin: auto;
			width: 100%;
		}

		.fecha {
			font-size: 9px;
		}
	}
</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Clientes Activos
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

				<div class="row no-print">
					<?php
					$attributes = array('name' => 'add_form_post', 'class' => 'form');
					echo form_open_multipart('customer/activo?id=' . $idusuario, $attributes); ?>
					<div class="col-md-3">
						<?php //if(!empty($idusuario)) $idusuario = 0; else $idusuario  
						?>
						<select class="form-control select2" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
							<option value="0">Buscar Cliente</option>
							<?php
							$nombre_usurio_selec = 'Todo';
							if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
								foreach ($usuarios_list->result() as $row) {
									if ($row->num_identificacion == $idusuario) {
										$m = "Selected";
										$nombre_usurio_selec = $row->customer_name;
									} else {
										$m = "";
									}
									echo "<option value='" . $row->num_identificacion . "' $m> $row->customer_name</option>";
								}
							}
							?>
						</select>
					</div>
					<div class="col-md-4 no-print">
						<input type="submit" class="btn btn-primary" name="submit" value="Generar">
						<?php if($this->session->userdata('cte_exportar') == 'Y'){ ?>
							<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
						<?php } ?>
						<?php if($this->session->userdata('cte_imprimir') == 'Y'){ ?>
							<a href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
						<?php } ?>
					</div>
					</form>
				</div>

				<table id="example" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>No. Cliente</th>
							<th>Ciclos</th>
							<th>Identificación</th>
							<th>Nombre del Cliente</th>
							<th>Dirección del Negocio</th>
							<th>Télefono</th>
							<th>Negocio</th>
							<th>Estado</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($query->num_rows() > 0) {
							foreach ($query->result() as $row) {

								$outstanding_amount = 0;



								if ($row->emi_type == 'reducing_emi') {

									//$time_periods = ($row->time_periods - 1);
									$time_periods = $row->time_periods;
									$has_paid_payment = !empty($row->rb_last_paid_due_date);
									$due_date = $has_paid_payment ? $row->rb_last_paid_due_date : $row->loan_date;
									$emi_paid = isset($row->rb_paid_count) ? (int)$row->rb_paid_count : 0;

									$p_date = $due_date;

									$e_date = time();
									$datediff = ($e_date - $p_date);
									$due_months = floor($datediff / (60 * 60 * 24 * 30));
									if ($due_months == 0 || $due_months < 0)
										$due_months = 1;

									$next_month = $due_date;

									if ($next_month > time() && $has_paid_payment)
										$due_months = 1;
									else if ($next_month > time() && !$has_paid_payment)
										$due_months = 0;

									$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $due_months . ' month', $next_month));


									//$next_month = $due_date;
									if ($has_paid_payment) {
										$next_month = strtotime('+1 month', $due_date);
									} else {
										$next_month = $due_date;
									}

									$next_due_date_after_one = $next_month;

									$p_date = $next_due_date_after_one;
									$e_date = time();
									$datediff = ($e_date - $p_date);

									$due_days = floor($datediff / (60 * 60 * 24));
									$due_days = $due_days - 3;
									if ($due_days < 0)
										$due_days = 0;
									else if ($due_days != 0 || $due_days > 0)
										$due_days = $due_days;


									$EMI = $row->emi_amount;
									$penalty_per_day = (($EMI * $row->penalty) / 100);

									$undeposite_penalty = !empty($row->rb_undeposite_penalty) ? $row->rb_undeposite_penalty : '0';
									$outstanding_amount = !empty($row->rb_end_month_outstanding) ? $row->rb_end_month_outstanding : 0;

									if ($time_periods == $emi_paid) {
										$EMI = $due_months = 0;
									}


									$advance_payment_month = 0;
									$advance_payment_date = 0;

									$end_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $time_periods . ' month', $row->loan_date));

									/*if($row->emi_type == 'flat_emi')
				{
					$interestYearly = (( $row->principal_amount  * $row->interest_rate) / 100);
					$interestMonthly = ($interestYearly / 12);
				}
				else
				{*/
									/*$interestYearly = $row->emi_amount * 12;
					$interestMonthly = $row->emi_amount;*/
									/*}*/
									/*$totalInterest	 = (($row->time_periods ) * $interestMonthly );
				$total_amount = $row->principal_amount + $totalInterest;
				$total_amount_deposite  = $row->total_amount_deposite;
				
				
				$total_amount_to_be_paid = (($row->time_periods - 1) * $row->emi_amount );
				
				$outstanding_amount = round(($total_amount_to_be_paid)  - $total_amount_deposite) ;*/

									//$outstanding_amount = $row->end_month_outstanding ;	
									/*****/
									/**		principal * interest% / tenure = interest **/
								} else if ($row->emi_type == 'flat_emi') {
									//$time_periods = ($row->time_periods - 1);
									$time_periods = $row->time_periods;
									$has_paid_payment = !empty($row->flat_last_paid_due_date);
									$due_date = $has_paid_payment ? $row->flat_last_paid_due_date : $row->loan_date;
									$emi_paid = isset($row->flat_paid_count) ? (int)$row->flat_paid_count : 0;

									$p_date = $due_date;

									$e_date = time();
									$datediff = ($e_date - $p_date);
									$due_months = floor($datediff / (60 * 60 * 24 * 30));
									if ($due_months == 0 || $due_months < 0)
										$due_months = 1;

									$next_month = $due_date;

									if ($next_month > time() && $has_paid_payment)
										$due_months = 1;
									else if ($next_month > time() && !$has_paid_payment)
										$due_months = 0;

									$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $due_months . ' month', $next_month));


									//$next_month = $due_date;
									if ($has_paid_payment) {
										$next_month = strtotime('+1 month', $due_date);
									} else {
										$next_month = $due_date;
									}

									$next_due_date_after_one = $next_month;

									$p_date = $next_due_date_after_one;
									$e_date = time();
									$datediff = ($e_date - $p_date);

									$due_days = floor($datediff / (60 * 60 * 24));
									$due_days = $due_days - 3;
									if ($due_days < 0)
										$due_days = 0;
									else if ($due_days != 0 || $due_days > 0)
										$due_days = $due_days;

									/*
				 for($i=1;$i<=$due_months;$i++)
				 {
					$next_due_date_after_two = strtotime('+'.$i.' month', $next_due_date_after_one);
					
					$p_date = $next_due_date_after_two;
					 $e_date = time();
					 
					 $datediff = ($e_date - $p_date);
					 
					 $nxtdue_days = floor($datediff/(60*60*24));
					 $nxtdue_days = $nxtdue_days-3;
					 if($nxtdue_days < 0)
						 $due_days += 0;
					 else if($nxtdue_days != 0 || $nxtdue_days > 0)
						 $due_days += $nxtdue_days;
				 }
				 */
									$EMI = $row->emi_amount;
									$penalty_per_day = (($EMI * $row->penalty) / 100);

									$undeposite_penalty = !empty($row->flat_undeposite_penalty) ? $row->flat_undeposite_penalty : '0';

									if ($time_periods == $emi_paid) {
										$EMI = $due_months = 0;
									}


									$advance_payment_month = 0;
									$advance_payment_date = 0;
									$end_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $time_periods . ' month', $row->loan_date));

									////Fecha de Vencimiento
									////////
									$fr5 = $row->frecuencia;
									if ($fr5 == 7) {
										$sumarsemana = 1;
										$plazosuma = 'week';
										$sumar_periodo_vencimiento = (floatval($time_periods) * 4) * $sumarsemana;
									} else if ($fr5 == 15) {
										$sumarsemana = 15;
										$plazosuma = 'day';
										$sumar_periodo_vencimiento = (floatval($time_periods) * 2) * $sumarsemana;
									} else {
										$sumarsemana = 4;
										$plazosuma = 'week';
										$sumar_periodo_vencimiento = (floatval($time_periods) * 4);
									}


									$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $row->loan_date);
									$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);

									if (isset($row->loan_date) && !empty($row->loan_date)) {
										//$next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+' . $row->total_emi . ' month', $row->loan_date));
										//echo $next_due_date;
										$mfecha_vence;
									} else
										$mfecha_vence =  '-';
									////Fin Fecha de Vencimiemto



									if ($row->emi_type == 'flat_emi') {
										$interestYearly = (($row->principal_amount  * $row->interest_rate) / 100);
										$interestMonthly = ($interestYearly / 12);
									} else {
										$interestYearly = $row->emi_amount * 12;
										$interestMonthly = $row->emi_amount;
									}
									$totalInterest	 = (floatval($row->time_periods) * $interestMonthly);
									$total_amount = $row->principal_amount + $totalInterest;
									$total_amount_deposite  = $row->total_amount_deposite;
									//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;

									$total_amount_to_be_paid = (floatval($row->time_periods) * $row->emi_amount);
									//$outstanding_amount = round(($totalInterest + $row->principal_amount)  - $total_amount_deposite) ;
									$outstanding_amount = round(($total_amount_to_be_paid)  - $total_amount_deposite);

									$saldo_principal = round($row->principal_amount - ($row->principal_amount / $total_amount_to_be_paid * $total_amount_deposite));
								}




						?>
								<?php
								if (isset($row->frecuencia) && !empty($row->frecuencia)) {
									if ($row->frecuencia == 7)
										$pl = 4;
									else if ($row->frecuencia == 15)
										$pl = 2;
									else
										$pl = 1;
								} else
									$pl = 0;
								?>
								<!-- Validar Si ya cancelo el prestamo -->
								<?php
								//if (((($time_periods * $pl)  - $emi_paid) > 0) || $undeposite_penalty > 0) {
								//$mostrarfila = '';
								//} else if (((($time_periods * $pl) - $emi_paid) == 0 && $undeposite_penalty == 0)) {
								//$mostrarfila = 'hidden';
								//} 
								?>
								<!-- Fin Validar Si ya cancelo el prestamo -->
								<?php
								$validar_ident = '';
								?>
								<tr <?php //echo $validar_ident 
									?>>
									<?php
									$idc = !empty($row->no_cliente_base) ? $row->no_cliente_base : '';
									?>
									<td><?php echo $idc ?></td>
									<td><?php echo  $row->ciclo; ?></td>
									<td> <?php echo  ucfirst($row->num_identificacion); ?></td>
									<td><?php echo  ucfirst($row->customer_name); ?></td>
									<td><?php echo  $row->direccion_neg; ?></td>
									<td><?php echo  $row->customer_mobile; ?></td>
									<td><?php echo  $row->act_economica; ?></td>
									<td>
										<?php 
										$cuota_pagadas = floor($row->total_amount_deposite / $row->casignada);
										if ((((floatval($time_periods) * $pl)  - $cuota_pagadas) > 0) || $undeposite_penalty > 0) {
										?>
											<a class="pay_now_model btn bg-olive btn-sm" data-toggle="tooltip" data-id="<?php echo $myHelpers->EncryptClientId($row->loan_id); ?>" data-emi_type="<?php echo $row->emi_type; ?>" href="#" title="<?php echo mlx_get_lang("Pay Now"); ?>"><i class="fa fa-credit-card fa-2x"></i></a>
										<?php } else if ((((floatval($time_periods) * $pl) - $cuota_pagadas) == 0 && $undeposite_penalty == 0)) {
											echo '<span style="color:red;">Inactivo</span>';
										} ?>
									</td>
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
<script>
	function exportF(elem) {
		var hoy = new Date();
		var nombre = 'Clientes_Activos_';
		var extension = 'xls';
		var exportar = nombre + hoy + extension;

		var table = document.getElementById("example");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
		elem.setAttribute("href", url);
		elem.setAttribute("download", exportar); // Choose the file name
		return false;
	}
</script>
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
