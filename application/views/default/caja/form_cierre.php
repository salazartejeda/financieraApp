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
	$deno_0_01_ = $row2->deno_0_01;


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
	$deno_0_01_ = 0;
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Reporte de Cierre de Caja</h1>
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
			$fun= "cerrar_caja";
			$accion = "crear";
			
			//form_open('caja/'.$fun.''); ?>
			<?php
						$attributes = array('name' => 'add_form_post', 'class' => 'form');
						echo form_open_multipart('caja/cerrar_caja', $attributes); ?>
						
	<div class="col-md-12">
			<div class="form-group col-md-6">
			

				<div class="col-md-4">
					<label for="monto">Moneda:</label>
					<input class="form-control" value="CORDOBA" required readonly="readonly">
					<label for="monto">Monto:</label>
					<input type= "hidden" class="form-control" value="0"   name="monto" id="monto" required>				
					<input class="form-control"  placeholder="0.00" name="monto1" id="monto1" required readonly="readonly">
					
					<br>
					<?php 
							//echo '<p><button class="btn btn-primary" type="submit" name="submit">Registrar transacción</button></p>';	
							
						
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
				<div class="form-group">
					<label for="input" >0.01:</label>
					<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_0_01" id="deno_0_01" value="<?php if ($accion == "editar") echo $deno_0_01_; ?>">
				</div>		
			</div>
					
			</div>
				
			<!--2div-->
			<div class="form-group col-md-6">
			

			<div class="col-md-4">
				<label for="monto">Moneda:</label>
				<input class="form-control" value="DOLAR" required readonly="readonly">

				<label for="monto">Monto:</label>
				<input type= "hidden" class="form-control"   name="monto_d" id="monto_d" value="<?php if ($accion == "editar") echo $monto; else echo 0;?>" required>				
				<input class="form-control"  placeholder="0.00" name="monto1_d" id="monto1_d" value="<?php if ($accion == "editar") echo $monto; ?>" required readonly="readonly">
				
				<br>
				

			</div>
		<div class="col-md-2">
						<div class="form-group">
				<label for="input" >100:</label>
				<input class="form-control" placeholder="0.00" 	 type="number" step="1" min="0" name="deno_100_d" id="deno_100_d"  value="<?php if ($accion == "editar") echo $deno_100_; ?>">
			</div>
			<div class="form-group">
				<label for="input" >50:</label>
				<input class="form-control"  placeholder="0.00" type="number" step="1" min="0" name="deno_50_d" id="deno_50_d"  value="<?php if ($accion == "editar") echo $deno_50_; ?>">
			</div>
			
		</div>

		<div class="col-md-2">
			
			<div class="form-group">
				<label for="input" >20:</label>
				<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_20_d" id="deno_20_d" value="<?php if ($accion == "editar") echo $deno_20_; ?>">
			</div>
			
			<div class="form-group">
				<label for="input" >10:</label>
				<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_10_d" id="deno_10_d" value="<?php if ($accion == "editar") echo $deno_10_; ?>">
			</div>
			
			
		</div>
		<div class="col-md-2">
		<div class="form-group">
				<label for="input" >5:</label>
				<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_5_d" id="deno_5_d"  value="<?php if ($accion == "editar") echo $deno_5_; ?>">
			</div>

			<div class="form-group">
				<label for="input" >1:</label>
				<input class="form-control" placeholder="0.00"  type="number" step="1" min="0" name="deno_1_d" id="deno_1_d" value="<?php if ($accion == "editar") echo $deno_1_; ?>">
			</div>

		</div>

		<div class="col-md-2">
			
		</div>
				
		</div>
		</div><!--div col 12-->
			<!--fin 2div-->
			<div class="row col-md-12">
			<button  class="btn btn-warning pull-left" type="submit" name="submit">Registrar Cierre</button>

			<?php 
					
				//	echo // '<p><button class="btn btn-primary" type="submit" name="submit">Registrar Cierre</button></p>';	
					
				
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
		var deno_0_01 = 0;
		var totalMonto = 0;

		//dolar
		var deno_100_d = 0;
		var deno_50_d = 0;
		var deno_20_d = 0;
		var deno_10_d = 0;
		var deno_5_d = 0;
		var deno_1_d = 0;

	
		
		$("#deno_1000, #deno_500, #deno_200, #deno_100, #deno_50, #deno_20, #deno_10, #deno_5, #deno_1, #deno_0_50, #deno_0_25, #deno_0_10, #deno_0_05, #deno_0_01").on("change", function() {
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
			deno_0_01 = ($("#deno_0_01").val()) * 0.01;
			sumarDinero();
			
		});


		function sumarDinero(){
			//var monto = $("#monto").val();
			totalMonto = deno_1000 + deno_500 + deno_200 + deno_100 + deno_50 + deno_20 + deno_10 + deno_5 + deno_1 + deno_0_50 + deno_0_25 + deno_0_10 + deno_0_05 + deno_0_05 + deno_0_01;
			//montoReal = parseInt(monto) + parseInt(totalMonto);
			formateada = parseFloat(totalMonto);
			//totalMonto = totalMonto.toLocaleString("en-US");
			$("#monto").val(totalMonto);
			$("#monto1").val((formateada.toLocaleString()));
		}

		$("#deno_100_d, #deno_50_d, #deno_20_d, #deno_10_d, #deno_5_d, #deno_1_d").on("change", function() {
			deno_100_d = ($("#deno_100_d").val()) * 100;
			deno_50_d = ($("#deno_50_d").val()) * 50;
			deno_20_d = ($("#deno_20_d").val()) * 20;
			deno_10_d = ($("#deno_10_d").val()) * 10;
			deno_5_d = ($("#deno_5_d").val()) * 5;
			deno_1_d = ($("#deno_1_d").val()) * 1;
			sumarDineroDolar();
			
		});
		
		function sumarDineroDolar(){
			//var monto = $("#monto").val();
			totalMontoD = deno_100_d + deno_50_d + deno_20_d + deno_10_d + deno_5_d + deno_1_d;
			//montoReal = parseInt(monto) + parseInt(totalMonto);
			formateada_d = parseFloat(totalMontoD);
			//totalMonto = totalMonto.toLocaleString("en-US");
			$("#monto_d").val(totalMontoD);
			$("#monto1_d").val((formateada_d.toLocaleString()));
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