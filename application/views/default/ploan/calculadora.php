<!-- DataTables -->
<?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {

		$('.alert').delay(5000).fadeOut('slow');

		$('.agregar_nueva_garantia_model').click(function() {
			$('.full_sreeen_overlay').show();
			var customer_id = $(this).attr('data-id');
			var user_id = "<?php echo $this->session->userdata('user_id'); ?>";
			var id_ver = "<?php echo $id_ver ?>";
			if (user_id && user_id == 0) {
				window.location.href = '<?php echo site_url(); ?>logins';
			}
			var func = "add";

			url = '<?php echo site_url(); ?>ajax/agregar_nueva_garantia_callback_func';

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
					'customer_id': customer_id,
					'u_id': user_id,
					'id_ver': id_ver,
					'func': func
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

	@media print {
		.off_cus_copy_text {
			color: red;
		}

		.content-wrapper {
			width: 100%;
			font-size: 75%;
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
		div table {
			font-size: 85%;
			padding: 0;
		}
		
	}
</style>

<?php $this->load->view("default/header-top"); ?>
<?php $this->load->view("default/sidebar-left"); ?>

<?php

$default_date_format = $myHelpers->global_lib->get_default_date_format();
if (isset($customer_detail)) {
	$customer_id = $idc = $customer_detail->customer_ID;
	$account_no = $customer_detail->customer_acc_no;
	$name = $customer_detail->customer_name;
	$address = $customer_detail->customer_address;
	$mobile_no = $customer_detail->customer_mobile;
	$cedula_d = $customer_detail->num_identificacion;
} else {
	$customer_id = "";
	$account_no = "";
	$name = "";
	$address = "";
	$mobile_no = "";
	$cedula_d = "";
	$idc = "0";
}
?>
<div class="content-wrapper">
	<section class="content-header">
		<h1> Calculadora de Préstamos </h1>
	</section>

	<section class="content">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		}
		?>
		<?php
		$attributes = array('name' => 'add_form_post', 'class' => 'form');
		echo form_open_multipart('ploan/add_new', $attributes); ?>

		<input type="hidden" name="user_id" class="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">

		<?php if ($id_ver == 'ver') $mostrar = 'hidden';
		else $mostrar = ''; ?>

		<div class="row">
			<div class="col-md-12 no-print" <?php echo $mostrar ?>>

				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Calculadora de Préstamos</h3>

					</div>
					<div class="box-body">

						<div class="row">

							<div class="col-md-3">
								<div class="form-group">
									<label for="principalAmt">Monto Solicitado</label>
									<input type="number" class="form-control input-sm" required="required" id="principalAmt" name="principalAmt" placeholder="Monto Solicitado">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="interestRate">Tasa (% Mensual)</label>
									<input type="number" class="form-control input-sm" required="required" id="interestRate" step="any" name="interestRate" placeholder="Tasa, % Mensual">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="timePeriods"><?php echo mlx_get_lang("Time Period (i.e. in months)"); ?></label>
									<input class="form-control input-sm" required="required" id="timePeriods" name="timePeriods" placeholder="Plazo. Eje: 3 o mas">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="frecuencia_list">Frecuencia </label>
									<select class="form-control " style="width: 100%;" name="frecuencia_list" id="frecuencia_list" data-id="frecuencia_list" data-type="att" required="required">
										<option value="7">Semanal</option>
										<option value="15">Quincenal</option>
										<option value="30">Mensual</option>
										<option value="365">Anual</option>
									</select>

								</div>
							</div>


						</div>
						<div class="row">
							

							<div class="col-md-3">
								<div class="form-group">
									<label for="fileCharge"><?php echo mlx_get_lang("Seguro %"); ?> </label>
									<input type="number" value="0" class="form-control input-sm" required="required" id="fileCharge" name="fileCharge" placeholder="Enter File Charge">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="fileCharge"><?php echo mlx_get_lang("M.V (Ej. 99.99)"); ?> </label>
									<input type="number" value="0" class="form-control input-sm" required="required" id="mvalor" name="mvalor">
								</div>
							</div>
						</div>
						<div class="row">
							

							<div class="col-md-2" hidden>
								<div class="form-group">
									<label for="timePeriods"><?php echo mlx_get_lang("EMI Type"); ?></label><br />
									<input type="radio" class="minimal" id="emi_type_flat" name="emi_type" value="flat_emi" checked="checked">
									<label for="emi_type_flat"><?php echo mlx_get_lang("Flat EMI"); ?> </label><br />
									<!--<input type="radio" class="minimal" id="emi_type_reducing" name="emi_type" value="reducing_emi">
									<label for="emi_type_reducing"><?php echo mlx_get_lang("Reducing Balance EMI"); ?></label>-->
								</div>
							</div>

							<div class="col-md-2" hidden>
								<div class="form-group">
									<label for=""><?php echo mlx_get_lang("Payment Mode"); ?></label> <br />
									<!--<input type="radio" class="minimal" id="cheque" name="payment_mode" value="cheque">
									<label for="cheque"><?php echo mlx_get_lang("Cheque"); ?></label><br />-->
									<input type="radio" class="minimal" id="cash" name="payment_mode" value="cash" checked="checked">
									<label for="cash"><?php echo mlx_get_lang("Cash"); ?> </label>

								</div>
							</div>
						</div>

						<hr style="margin-top:10px; margin-bottom:10px;">

						<div class="row flat-emi-block">
							<div class="col-md-3">
								<div class="form-group">
									<label for="netAmt"><?php echo mlx_get_lang("Net Amount"); ?></label> <small><?php echo mlx_get_lang("(Principal - File Charge)"); ?></small>
									<input type="text" class="form-control input-sm" required="required" id="netAmt" name="netAmt" readonly="readonly">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="interestAmtperMonth"><?php echo mlx_get_lang("Interes por Mes"); ?></label>
									<input type="text" class="form-control input-sm" required="required" id="interestAmtperMonth" name="interestAmtPerMonth" readonly="readonly">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="emiAmt"><?php echo mlx_get_lang("Cuota Mensual"); ?></label>
									<input type="text" class="form-control input-sm" required="required" id="emiAmt" name="emiAmt" readonly="readonly">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="xasig">Cuota del Préstamo</label><input type="text" value="Cuota Semanal" id="xasig" readonly="readonly" hidden>
									<input type="text" class="form-control input-sm" required="required" id="casignada" name="casignada" readonly="readonly">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="interestAmt"><?php echo mlx_get_lang("Total Intereses a Pagar"); ?></label>
									<input type="text" class="form-control input-sm" required="required" id="interestAmt" name="interestAmt" readonly="readonly">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="totalAmt"><?php echo mlx_get_lang("Total Amount"); ?></label> <small><?php echo mlx_get_lang("(Principal + Interest)"); ?></small>
									<input type="text" class="form-control input-sm" required="required" id="totalAmt" name="totalAmt" readonly="readonly">
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div><!-- end row-->

		</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->





<script type="text/javascript">
	$(document).ready(function() {

		$('#loanDate, #fecha_primer_cuota').datepicker({
			autoclose: true,
			format: '<?php echo $default_date_format; ?>',
			useCurrent: false
		});

		var principalAmt;
		var timePeriods;
		var interestRate;
		var netAmt;
		var fileCharge;
		var advanceEmi = 'no';

		$("#principalAmt").on("change", function() {
			principalAmt = $(this).val().replace(/,/g, "");
			calculateEMI();
		}).on("focus", function(e) {
			var $this = $(this);
			var num = $this.val().replace(/,/g, "");
			$this.val(num);
		}).on("blur", function(e) {
			var $this = $(this);
			var num = $this.val();
			var num2 = RemoveRougeChar(num);
			$this.val(num2);
		});

		function RemoveRougeChar(convertString) {
			return convertString;
			/*var n = convertString.toString();
        var newvalue = n.replace(/,/g, ''); 
		var valuewithcomma = Number(newvalue).toLocaleString('en-IN');
        return valuewithcomma; */

		}

		$("#timePeriods").on("change", function() {
			timePeriods = $(this).val();
			calculateEMI();
		});
		$("#frecuencia_list").on("change", function() {
			frecuencia = $(this).val();
			calculateEMI();
		});

		$("#interestRate").on("change", function() {
			interestRate = ($(this).val()) * 12;
			calculateEMI();
		});

		$("#fileCharge").on("change", function() {
			fileCharge = $(this).val();
			calculateEMI();

		});
		$("#mvalor").on("change", function() {
			mvalor = $(this).val();
			calculateEMI();

		});

		$('input[name=emi_type]:radio').on('ifChanged', function(event) {
			$(event.target).trigger('change');
		});

		$("input[name=emi_type]:radio").on("change", function() {
			if ($("input[name=emi_type]:radio:checked").val() == 'flat_emi') {
				$('.flat-emi-block').show();
			} else {
				$('.flat-emi-block').hide();
			}
			calculateEMI();
		});

		function getDateByFormat(loanDate) {
			<?php if ($default_date_format == 'dd/mm/yyyy') { ?>
				var res = loanDate.split("/");
				loanDate = res[1] + '/' + res[0] + '/' + res[2];
			<?php } ?>
			return loanDate;
		}

		function calculateEMI() {
			var interestYearly; //= ( principalAmt  * interestRate) / 100;
			var interestMonthly; //= interestYearly / 12;

			var totalInterest; //	 = (timePeriods * interestMonthly );
			var totalAmount; //= parseInt(totalInterest) + parseInt(principalAmt);

			var emi_type = $("input[name=emi_type]:radio:checked").val();
			//alert(emi_type);
			var EMI;
			if (emi_type == 'flat_emi') {
				interestYearly = ((principalAmt * interestRate) / 100);
				interestMonthly = (interestYearly / 12);
				totalInterest = (timePeriods * interestMonthly);
				totalAmount = (totalInterest) + Math.round(principalAmt);
				if (advanceEmi == 'yes')
					EMI = (totalAmount / (timePeriods - 1));
				else
					EMI = (( totalAmount - (-$("#fileCharge").val()-$("#mvalor").val()) ) / (timePeriods));

			} else {
				var i = interestRate;
				if (i > 1.0) {
					i = i / 100.0;
					i = i / 12;
				}
				//i /= 12;
				var pow = 1;
				//numpayment*12
				for (var j = 0; j < timePeriods; j++)
					pow = pow * (1 + i);

				EMI = (((principalAmt) * pow * i) / (pow - 1));

				interestYearly = EMI * 12;
				interestMonthly = EMI;

				var actutalPrincipalAmt = principalAmt;
				var overallInt = 0;
				for (var n = 1; n <= timePeriods; n++) {
					var perMonthInt = (((actutalPrincipalAmt * interestRate) / 100) / 12);
					var actualEMiAmt = EMI - perMonthInt;
					overallInt += Math.round(perMonthInt);
					actutalPrincipalAmt = actutalPrincipalAmt - actualEMiAmt;
				}


				//totalInterest	 = (timePeriods * interestMonthly );
				totalInterest = overallInt;
				totalAmount = (totalInterest) + Math.round(principalAmt);

			}

			if (!isNaN(interestMonthly) && !isNaN(EMI)) {
				fileCharge = $("#fileCharge").val();
				mvalor = $("#mvalor").val();

				/*if(advanceEmi == 'yes')
					netAmt = principalAmt  -  ( ( (principalAmt * fileCharge) /100) + (1 * EMI));
				else
					netAmt = principalAmt  -  ( ( (principalAmt * fileCharge) /100));*/

				if (advanceEmi == 'yes')
					//netAmt = principalAmt - (fileCharge + (1 * EMI));
					netAmt = principalAmt - ( + (1 * EMI));
				else
					netAmt = principalAmt - (0);
					//netAmt = principalAmt;

				$("#emiAmt").val(RemoveRougeChar(EMI.toFixed(2)));

				var frec = $("#frecuencia_list").val();
				if (frec == 7) {
					$("#casignada").val(RemoveRougeChar((EMI / 4).toFixed(2)));
					$("#xasig").val('Cuota Semanal');

				} else
				if (frec == 15) {
					$("#casignada").val(RemoveRougeChar((EMI / 2).toFixed(2)));
					$("#xasig").val('Cuota Quincenal');
				} else
				if (frec == 30) {
					$("#casignada").val(RemoveRougeChar((EMI).toFixed(2)));
					$("#xasig").val('Cuota Mensual');
				} else
				if (frec == 365) {
					$("#casignada").val(RemoveRougeChar((EMI * 12).toFixed(2)));
					$("#xasig").val('Cuota Anual');
				}

				var seguromvalor = - (-$("#fileCharge").val()-$("#mvalor").val());

				$("#interestAmt").val(RemoveRougeChar(totalInterest.toFixed(2)));
				$("#totalAmt").val(RemoveRougeChar(totalAmount.toFixed(2)) - (-seguromvalor) );
				$("#netAmt").val(RemoveRougeChar(netAmt.toFixed(2)));
				$("#interestAmtperMonth").val(RemoveRougeChar(interestMonthly.toFixed(2)));
				$("#interestAmtperYear").val(RemoveRougeChar(interestYearly.toFixed(2)));

				var output = '';
				var bmo = principalAmt;
				var ip = 0;
				var pr = 0;
				var pp = 0;
				var emo = 0;
				var start_date = $('#loanDate').val();

				for (var j = 1; j <= timePeriods; j++) {

					var d = new Date(getDateByFormat(start_date)); // January 1, 2000
					d.setMonth(d.getMonth() + 1);
					<?php if ($default_date_format == 'dd/mm/yyyy') { ?>
						start_date = d.getDate() + '/' + (d.getMonth() + 1) + '/' + d.getFullYear();
					<?php } else { ?>
						start_date = (d.getMonth() + 1) + '/' + d.getDate() + '/' + d.getFullYear();
					<?php } ?>

					if (j > 1) {
						bmo = emo.toFixed(2);
					}
					if (j == 1 && advanceEmi != 'yes') {
						ip = 0;
						pr = 0;
						emo = (bmo - pr).toFixed(2);
					} else {
						ip = ((bmo * interestRate) / (12 * 100)).toFixed(2);
						pr = (EMI - ip).toFixed(2);
						emo = (bmo - pr).toFixed(2);
					}
					if (emo < 0) {
						emo = 0;
					}
					output += '<tr>' +
						'<td>' + (j) + '</td>' +
						'<td>' + start_date + '</td>' +
						'<td>' + RemoveRougeChar(bmo) + '</td>' +
						'<td>' + RemoveRougeChar(EMI.toFixed(2)) + '</td>' +
						'<td>' + RemoveRougeChar(ip) + '</td>' +
						'<td>' + RemoveRougeChar(pr) + '</td>' +
						'<td>' + RemoveRougeChar(pp) + '</td>' +
						'<td>' + RemoveRougeChar(emo) + '</td>' +
						' </tr>';
					if (emo == 0) {
						break;
					}
				}
				$('.emi-detail-table tbody').html(output);
				if (emi_type == 'flat_emi') {
					$('.emi-detail-box').hide();
				} else {
					$('.emi-detail-box').show();
				}
			} else {
				/*$("#emiAmt").val('');
				$("#interestAmt").val('');	
				$("#totalAmt").val('');
				$("#netAmt").val('');
				$("#interestAmtperMonth").val('');
				$("#interestAmtperYear").val('');*/

				$('.emi-detail-box').hide();
				$('.emi-detail-table tbody').html('');
			}

		}

	});
</script>

<!-- DataTables -->
<?php
echo script_tag("themes/$theme/plugins/datatables/jquery.dataTables.min.js");
echo script_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.min.js");
?>

<script>
	$(function() {
		//$("#example1").DataTable();
		$('#example2').DataTable({
			//new cod
			"language": {
				"emptyTable": "No hay datos disponibles en la tabla.",
				"info": "Del _START_ al _END_ de _TOTAL_ ",
				"infoEmpty": "Mostrando 0 registros de un total de 0.",
				"infoFiltered": "(filtrados de un total de _MAX_ registros)",
				"infoPostFix": "(actualizados)",
				"lengthMenu": "Mostrar _MENU_ registros",
				"loadingRecords": "Cargando...",
				"processing": "Procesando...",
				"search": "Buscar:",
				"searchPlaceholder": "Dato para buscar",
				"zeroRecords": "No se han encontrado coincidencias.",
				"paginate": {
					"first": "Primera",
					"last": "Última",
					"next": "Siguiente",
					"previous": "Anterior"
				}
			}, //fin new cod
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
				}, {
					"orderable": false,
					"targets": 6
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