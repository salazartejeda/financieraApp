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

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>

<?php 

if (isset($datos) && $datos->num_rows() > 0) {
	$row = $datos->row();
	$idTran = $row->id;
	$monto = $row->monto;
	$descripcion = $row->descripcion;
	$tipo = $row->tipo_transaccion;
	$tipo_moneda = $row->moneda;

}else{
	$idTran = 0;
	$monto = 0;
	$descripcion = "";
	$tipo = "";
	$tipo_moneda = "";
	
}

if (isset($datos2) && $datos2->num_rows() > 0) {
	$row2 = $datos2->row();
	$deno_1000_ = $row2->deno_1000;
	$deno_500_ = $row2->deno_500;
	$deno_200_ = $row2->deno_200;
	$deno_100_ = $row2->deno_100;
	$deno_50_ = $row2->deno_50;
	$deno_20_ = $row2->deno_20;
	$deno_10_ = $row2->deno_10;
	$deno_5_ = $row2->deno_5;
	$deno_1_ = $row2->deno_1;
	$deno_0_50_ = $row2->deno_0_5;
	$deno_0_25_ = $row2->deno_0_25;
	$deno_0_10_ = $row2->deno_0_10;
	$deno_0_05_ = $row2->deno_0_05;


}else{	

	$deno_1000_ = 0;
	$deno_500_ = 0;
	$deno_200_ = 0;
	$deno_100_ = 0;
	$deno_50_ = 0;
	$deno_20_ = 0;
	$deno_10_ = 0;
	$deno_5_ = 0;
	$deno_1_ = 0;
	$deno_0_50_ = 0;
	$deno_0_25_ = 0;
	$deno_0_10_ = 0;
	$deno_0_05_ = 0;
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Detalle de Transaccion #Ref. <strong><?php echo $idTran?></strong></h1>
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
			/*if ($accion == "crear")
				$fun = 'registrar_transaccion';
			else{			
				if(isset($id_caja)){
					$DecId = $myHelpers->DecryptClientId($id_caja);
					if($DecId > 0)
						$fun = 'editar_transaccionSUP';
					else
						$fun = 'editar_transaccion';

				}else
					$fun = 'editar_transaccion';
					
			}*/
			$fun = 'Visualizar';
			
			echo form_open('caja/'.$fun.''); ?>

			<div class="form-group col-md-12">
				<?php 
				/*if(isset($id_caja))
				{ 
					$id_CCaja = $id_caja;

				}else{
					$id_CCaja = 0;
				}*/
				?>

				<div class="col-md-4">
				<label for="monto">Denominacion:</label>
				<input class="form-control" value="<?php if ($accion == "editar") echo $tipo_moneda; ?>" required readonly="readonly">
				<label for="monto">Monto:</label>
				<input type= "hidden" class="form-control"   name="monto" id="monto" value="<?php if ($accion == "editar") echo $monto; ?>" required>				
				<input class="form-control"  placeholder="0.00" name="monto1" id="monto1" value="<?php if ($accion == "editar") echo $monto; ?>" required readonly="readonly">
				<label for="descripcion">Descripción:</label>
				<textarea rows="3" class="form-control" type="text" name="descripcion" id="descripcion" required readonly="readonly"><?php if ($accion == "editar") echo $descripcion; ?></textarea>
				<label for="tipo">Tipo:</label>
				<input class="form-control" value="<?php if ($accion == "editar") echo $tipo; ?>" required readonly="readonly">
				<br>
				<?php 
				/*	if($accion == "editar"){
						$id = $myHelpers->EncryptClientId($idTran);
						echo '<input type="hidden" name="id_transaccion" id="id_transaccion" value="'.$id.'">';
						echo '<p><button class="btn btn-primary" type="submit" name="submit">Actualizar transacción</button></p>';
					}else
						echo '<p><button class="btn btn-primary" type="submit" name="submit">Registrar transacción</button></p>';	
						
					*/
				?>

				</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="input" >1000:</label>
					<input class="form-control" placeholder="0.00" type="number" step="1" min="0" name="deno_1000" id="deno_1000" value="<?php if ($accion == "editar") echo $deno_1000_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >500:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_500" id="deno_500"  value="<?php if ($accion == "editar") echo $deno_500_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >200:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_200" id="deno_200"  value="<?php if ($accion == "editar") echo $deno_200_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >100:</label>
					<input class="form-control" placeholder="0.00" 	 type="number" step="1" min="0" name="deno_100" id="deno_100"  value="<?php if ($accion == "editar") echo $deno_100_; ?>">
				</div>
				
				
			</div>
			<div class="col-md-2">
						<div class="form-group">
					<label for="input" >50:</label>
					<input class="form-control"  placeholder="0.00" type="number" step="1" min="0" name="deno_50" id="deno_50"  value="<?php if ($accion == "editar") echo $deno_50_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >20:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_20" id="deno_20" value="<?php if ($accion == "editar") echo $deno_20_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >10:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_10" id="deno_10" value="<?php if ($accion == "editar") echo $deno_10_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >5:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_5" id="deno_5"  value="<?php if ($accion == "editar") echo $deno_5_; ?>">
				</div>
				
			</div>
			<div class="col-md-2">
			<div class="form-group">
					<label for="input" >1:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_1" id="deno_1" value="<?php if ($accion == "editar") echo $deno_1_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >0.50:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_0_50" id="deno_0_50" value="<?php if ($accion == "editar") echo $deno_0_50_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >0.25:</label>
					<input class="form-control"  placeholder="0.00"  type="number" step="1" min="0" name="deno_0_25" id="deno_0_25"  value="<?php if ($accion == "editar") echo $deno_0_25_; ?>">
				</div>

			</div>

			<div class="col-md-2">
			<div class="form-group">
					<label for="input" >0.10:</label>
					<input class="form-control" placeholder="0.00"   type="number" step="1" min="0" name="deno_0_10" id="deno_0_10"  value="<?php if ($accion == "editar") echo $deno_0_10_; ?>">
				</div>
				<div class="form-group">
					<label for="input" >0.05:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_0_05" id="deno_0_05" value="<?php if ($accion == "editar") echo $deno_0_05_; ?>">
				</div>	
			</div>
				
					<?php
						/*	$denominaciones = array(
								0.01, // 1 centavo
								0.05, // 5 centavos
								0.10, // 10 centavos
								0.25, // 25 centavos
								0.50, // 50 centavos
								1.00, // 1 dólar
								5.00, // 5 dólares
								10.00, // 10 dólares
								20.00, // 20 dólares
								// Agrega más denominaciones según tus necesidades
							);

							// Genera los campos de entrada para cada denominación
							foreach ($denominaciones as $denominacion) {
								echo '<label>'.$denominacion.' dólar:</label>';
								echo '<input type="number" step="0.01" min="0" name="denominacion_'.$denominacion.'" />';
								echo '<br>';
							}*/

					?>
					
				</div>
				
			</div>
			<?php echo form_close(); ?>
		
		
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

<script type="text/javascript">
	$(document).ready(function() {
		var deno_1000 = 0; 
		var deno_500 = 0;
		var deno_200 = 0;
		var deno_100 = 0;
		var deno_50 = 0;
		var deno_20 = 0;
		var deno_10 = 0;
		var deno_5 = 0;
		var deno_1 = 0;
		var deno_0_50 = 0;
		var deno_0_25 = 0;
		var deno_0_10= 0;
		var deno_0_05 = 0;
		var totalMonto = 0;

		
		$("#tipo_deno").on("change", function() {
			var deno = ($(this).val());
			if(deno == "dolar"){
				$("#deno_1000").prop("readonly", true);
				$("#deno_500").prop("readonly", true);
				$("#deno_200").prop("readonly", true);
				$("#deno_0_50").prop("readonly", true);
				$("#deno_0_25").prop("readonly", true);
				$("#deno_0_10").prop("readonly", true);
				$("#deno_0_05").prop("readonly", true);

				$("#deno_1000").val("0");
				$("#deno_500").val("0");
				$("#deno_200").val("0");
				$("#deno_0_50").val("0");
				$("#deno_0_25").val("0");
				$("#deno_0_10").val("0");
				$("#deno_0_05").val("0");
				
			}
			if(deno == "cordoba"){
				$("#deno_1000").prop("readonly", false);
				$("#deno_500").prop("readonly", false);
				$("#deno_200").prop("readonly", false);
				$("#deno_0_50").prop("readonly", false);
				$("#deno_0_25").prop("readonly", false);
				$("#deno_0_10").prop("readonly", false);
				$("#deno_0_05").prop("readonly", false);
			}
			
		});
		$("#deno_1000, #deno_500, #deno_200, #deno_100, #deno_50, #deno_20, #deno_10, #deno_5, #deno_1, #deno_0_50, #deno_0_25, #deno_0_10, #deno_0_05").on("change", function() {
			deno_1000 = $("#deno_1000").val() * 1000;
			deno_500 = ($("#deno_500").val()) * 500;
			deno_200 = ($("#deno_200").val()) * 200;
			deno_100 = ($("#deno_100").val()) * 100;
			deno_50 = ($("#deno_50").val()) * 50;
			deno_20 = ($("#deno_20").val()) * 20;
			deno_10 = ($("#deno_10").val()) * 10;
			deno_5 = ($("#deno_5").val()) * 5;
			deno_1 = ($("#deno_1").val()) * 1;
			deno_0_50 = ($("#deno_0_50").val()) * 0.50;
			deno_0_25 = ($("#deno_0_25").val()) * 0.25;
			deno_0_10 = ($("#deno_0_10").val()) * 0.10;
			deno_0_05 = ($("#deno_0_05").val()) * 0.05;
			sumarDinero();
			
		});

	/*	$("#deno_1000").on("change", function() {
			deno_1000 = ($(this).val()) * 1000;
			sumarDinero();
			
		});
		$("#deno_500").on("change", function() {
			deno_500 = ($(this).val()) * 500;
			sumarDinero();
			
		});
		$("#deno_200").on("change", function() {
			deno_200 = ($(this).val()) * 200;
			sumarDinero();
			
		});
		$("#deno_100").on("change", function() {
			deno_100 = ($(this).val()) * 100;
			sumarDinero();
			
		});
		$("#deno_50").on("change", function() {
			deno_50 = ($(this).val()) * 50;
			sumarDinero();
			
		});
		$("#deno_20").on("change", function() {
			deno_20 = ($(this).val()) * 20;
			sumarDinero();
			
		});
		$("#deno_10").on("change", function() {
			deno_10 = ($(this).val()) * 10;
			sumarDinero();
			
		});
		$("#deno_5").on("change", function() {
			deno_5 = ($(this).val()) * 5;
			sumarDinero();
			
		});
		$("#deno_1").on("change", function() {
			deno_1 = ($(this).val()) * 1;
			sumarDinero();
			
		});
		$("#deno_0_50").on("change", function() {
			deno_0_50 = ($(this).val()) * 0.50;
			sumarDinero();
			
		});
		$("#deno_0_25").on("change", function() {
			deno_0_25 = ($(this).val()) * 0.25;
			sumarDinero();
			
		});
		$("#deno_0_10").on("change", function() {
			deno_0_10 = ($(this).val()) * 0.10;
			sumarDinero();
			
		});
		$("#deno_0_05").on("change", function() {
			deno_0_05 = ($(this).val()) * 0.05;
			sumarDinero();
			
		});*/
		function sumarDinero(){
			//var monto = $("#monto").val();
			totalMonto = deno_1000 + deno_500 + deno_200 + deno_100 + deno_50 + deno_20 + deno_10 + deno_5 + deno_1 + deno_0_50 + deno_0_25 + deno_0_10 + deno_0_05;
			//montoReal = parseInt(monto) + parseInt(totalMonto);
			formateada = parseFloat(totalMonto);
			//totalMonto = totalMonto.toLocaleString("en-US");
			$("#monto").val(totalMonto);
			$("#monto1").val((formateada.toLocaleString()));
		}

	});
</script>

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