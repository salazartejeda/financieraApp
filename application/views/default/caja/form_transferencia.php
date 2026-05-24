	<!-- DataTables -->
	
    <?php
	include(APPPATH.'config/database.php');
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {

		$('.alert').delay(5000).fadeOut('slow');
		
	});
	$(document).ready(function() {


		$("#sucu_list").on("change", function() {
			 //frecuencia = $(this).val();
			var sucu = $("#sucu_list").val();
			var usr = $("#usr_origen").val();
			var sucu_origen = $("#sucu_origen").val();
			//alert(sucu);
			url = '<?php echo site_url(); ?>ajax/open_model_transferencia';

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
					'sucursal_dest': sucu,
					'usr_origen' : usr,
					'sucu_origen': sucu_origen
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
	.clase {
		white-space: nowrap;
		overflow-x: auto;
	}

	@media print{
		.content-wrapper {width:100%;}
		.content, .invoice .row .col-xs-12{padding:0;}
		.invoice{
			padding:0;
		}
		.invoice .row{
			margin-left:0;
			margin-right:0;
		}
		.content-wrapper{
			margin-left:0px;
		}
		.table{
			table-layout: fixed;
			font-size:10px;
		}
		.table th, td {
			white-space: normal;
			word-wrap: break-word;
		}
	}

</style>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Tranferencias</h1>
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
				
		
		<div class="row">
			<div class="col-md-3">
			<div class="form-group">
				<?php $attributes = array('name' => 'add_form_post', 'class' => 'form');
				echo form_open_multipart('caja/abrir_formTransf', $attributes); ?>
				<!--<label for="monto">Moneda:</label>
				<select class="form-control" name="tipo_deno" id="tipo_deno" required>					
				<option  value="CORDOBA">CORDOBAS</option>
				<option  value="DOLAR">DOLARES</option>
				</select>
				<label for="monto">Monto a Tranferir:</label>
				<input class="form-control" type="number" name="monto_transferir" step="0.01" min="0" id="monto_tranferir" placeholder="Ingresar monto a transferir" required>
			-->
			
			<input type="hidden" name="usr_origen" id="usr_origen" value="<?php echo $myHelpers->EncryptClientId($this->session->userdata('user_id'));?>">
			<input type="hidden" name="sucu_origen" id="sucu_origen" value="<?php echo $active_group ;?>">
				<label for="sucu_list">Lista de sucursales</label>

									<select class="form-control select2 sucu_list" style="width: 100%;" name="sucu_list" id="sucu_list" data-id="Usuarios" data-type="att">
										<?php
										$t ='<option value="vacio">Seleccionar Sucursal Destino</option>';
										if (isset($db) && is_array($db)) {
											// Iterar sobre cada configuración de base de datos
											foreach ($db as $database => $config) {
												// Hacer algo con el nombre de la configuración de la base de datos
												$t =$t. '<option value="'.$database.'">'.$database.'</option>';
												// Para acceder a los detalles de configuración individuales, puedes hacer lo siguiente:
												// echo "Nombre de la base de datos: " . $config['database'] . "<br>";
												// echo "Hostname: " . $config['hostname'] . "<br>";
												// ... y así sucesivamente para otros detalles de configuración que desees acceder.
											}
										} 
										
										echo $t; ?>
									</select>
				<!--<label for="customer_list">Destino:</label>
				<select class="form-control" style="width: 100%;" name="usr_destino" id="usr_destino" data-id="destino" data-type="att">
					
					<?php
					if (isset($query) && $query->num_rows() > 0) {
						foreach ($query->result() as $row) {
								$datosUsuario = 'Caja de '.$row->codigo." ".$row->nombres;
		
						//	echo "<option value='" . $row->user_id . "' $m> $row->codigo $row->nombres</option>";
						echo "<option value='" . $row->user_id . "'> $datosUsuario</option>";
						}
					}
					?>

				</select>-->
				<br>
					<div>
						<?php					
							//echo '<button class="btn btn-primary pull-left" type="submit" name="submit" id="bt_abrir">Transferir</button>';
						?>
					
					</div>
				<?php echo form_close(); ?>		
			</div>
			

		</div>
		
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
