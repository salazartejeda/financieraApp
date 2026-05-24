	<!-- DataTables -->
    <?php
echo link_tag("themes/$theme/plugins/datatables/dataTables.bootstrap.css");
?>
<script>
	$(function() {

		$('.alert').delay(5000).fadeOut('slow');
		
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
<?php 
if (isset($datos) && $datos->num_rows() > 0) {
	$row = $datos->row();
	$idcaja = $row->id;
	$monto = $row->monto_apertura;
	$monto_dolar = $row->monto_apertura_dolar;
	$user_apertura = $row->usuario_apertura;	
}else{
	$idcaja = 0;
	$monto = 0;
	$monto_dolar = 0;
	$user_apertura = 0;	
}

?>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Apertura Caja</h1>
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
				
			<?php 
			
			if ($accion == "crear"){

				if($this->session->userdata('perAdminCajas') == 'Y' && $this->session->userdata('user_type') == 'admin'){
					$fun = 'abrir_cajaSUP';
				}else{				
					$fun = 'abrir_caja';
				}
			}else{				
				$fun = 'editar_caja';
					
			} ?>
		
		<div class="row">
			<div class="col-md-3">
			<div class="form-group">
				<?php $attributes = array('name' => 'add_form_post', 'class' => 'form');
				echo form_open_multipart('caja/'.$fun, $attributes); ?>
				<?php //echo form_open('caja/abrir_caja'); ?>

				<?php if($this->session->userdata('perAdminCajas') == 'Y' && $this->session->userdata('user_type') == 'admin'){ 

				?>

					<label for="customer_list">Asignar Usuario</label>
					<select class="form-control" style="width: 100%;" name="usr_list" id="usr_list" data-id="gestor" data-type="att">
									
									<?php
									if (isset($query) && $query->num_rows() > 0) {
										foreach ($query->result() as $row) {
											$usc = $this->Common_model->commonQuery("select codigo, nombres from users where user_id = '$row->user_id' limit 1");
											if ($usc->num_rows() > 0) {
												$usc_row = $usc->row();
												$datosUsuario = $usc_row->codigo." ".$usc_row->nombres;
											} else {
												$datosUsuario = "-";
											}  
						
										//	echo "<option value='" . $row->user_id . "' $m> $row->codigo $row->nombres</option>";
										echo "<option value='" . $row->user_id . "'> $datosUsuario</option>";
										}
									}
									?>

								</select>


				<?php }else{
										

				}
				
				
				
				?>
				<?php 
				if(isset($id_caja))
				{ 
					$id_CCaja = $id_caja;

				}else{
					$id_CCaja = 0;
				}

				?>
				<input type="hidden" name="id_Caja" id="id_Caja" value="<?php echo $id_CCaja; ?>">
					
					<?php if($this->session->userdata('perAdminCajas') == 'Y'){ ?>
						<label for="monto">Monto de apertura Lempiras:</label>
						<input class="form-control" type="number" name="monto_apertura" step="0.01" min="0" id="monto_apertura" value="<?php echo $this->global_lib->moneyFormaterWithoutSymbol($monto); ?>" placeholder="Ingresar monto" required>
						<label for="monto">Monto de apertura Dolares:</label>
						<input class="form-control" type="number" name="monto_apertura_dolar" step="0.01" min="0" id="monto_apertura_dolar" value="<?php echo $this->global_lib->moneyFormaterWithoutSymbol($monto_dolar); ?>" placeholder="Ingresar monto" required>
					

				<?php	}

				if(isset($blockInput) && $blockInput == 0){
					?>
					<?php } ?>
					<br>
					<div>
						<?php 
							if($accion == "crear"){
								 if($this->session->userdata('perAdminCajas') == 'Y')
								 	echo '<button class="btn btn-primary pull-left" type="submit" name="submit" id="bt_abrir">Crear caja</button>';
								 else{
									
									if(isset($blockInput) && $blockInput == 0)
										echo '<button class="btn btn-primary pull-left" type="submit" name="submit" id="bt_abrir">Abrir caja</button>';
								 }
							}else							
								echo '<button class="btn btn-primary pull-left" type="submit" name="submit" id="bt_abrir">Actualizar caja</button>';
						?>
					
					</div>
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
					"targets": 1
				},
				{
					"orderable": false,
					"targets": 3
				},
				{
					"orderable": false,
					"targets": 4
				},
				{
					"orderable": false,
					"targets": 5
				},
				{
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

<script>
	function exportF(elem) {
		var hoy = new Date();
		var nombre = 'Operaciones_';
		var extension = 'xls';
		var exportar = nombre;
		
		var table = document.getElementById("CampoPrint");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
		elem.setAttribute("href", url);
		elem.setAttribute("download", exportar); // Choose the file name
		return false;
	}

</script>
