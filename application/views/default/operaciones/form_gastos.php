<?php $default_date_format = $myHelpers->global_lib->get_default_date_format();
$num_de = 0;
?>
<script>
	var id;
	
	$(document).ready(function() {
		//var pos = 1;

		//var deducciones = 0;
		//var importe = 0;
		//var neto = 0;
		$("#mostrar_detalles").click(function(){

		});
		$("#add_elem").click(function(){

			var des =  $('#descrip').val();
//			var un = $('#unidades').val();
			var im = parseInt($('#importes').val());
			var de = parseInt($('#deduccion').val());
			var t_importes = parseInt($('#importe').val());
			var t_deduccion =  parseInt($('#t_deduc').val());
			//var salario = parseInt($('#salario').val());

			t_importes = t_importes + im;
			t_deduccion = t_deduccion + de;
			//$('#t_ingreso').val(salario + t_importes);
			$('#t_ingreso').val(t_importes);
			$('#importe').val(t_importes);
			$('#t_deduc').val(t_deduccion);
			//$('#neto').val((salario + t_importes) - t_deduccion);
			$('#neto').val(t_importes - t_deduccion);
			
			var id_g = $('#gasto_id').val();
			var num_detalles = parseInt($('#nun_det').val()) +1;
			
			
		//	if(des != "" && un != "" && im != "" && de != "" && id_g != ""){
			if(des != "" && im != "" && id_g != ""){
			
					url = '<?php echo site_url(); ?>/operaciones/agregar_det';
					var url2 = '<?php echo site_url(); ?>/operaciones/delete_det';				

					//guarda en arry php
					$.ajax({
						url: url,
						type: 'POST',
						success: function(res) {
							//$('.content-wrapper').append(res);
							$('.model_wrapper').html(res);
							$('.modal').show();
							//deducciones = deducciones + de;
							//importe = importe + im;
							
							//$('#t_ingreso').val(salario + importe);
							//$('#importe').val(importe);
							//$('#t_deduc').val(deducciones);
							//$('#neto').val((salario + importe) - deducciones);
							//alert(res);
							//$("#example2").append('<tr data-id="'+pos+'"><td>'+ pos +'</td><td>'+$('#descrip').val()+'</td><td>'+$('#unidades').val()+'</td><td>'+$('#importes').val()+'</td><td>'+$('#deduccion').val()+'</td><td class="action_block"><a href="#" title="Delete" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record delete"><i class="fa fa-remove fa-2x"></i></a></td></tr>');
							$("#example2").append('<tr data-id="'+res+'"><input type="hidden" name="im'+res+'" id="im'+res+'" value ="'+$('#importes').val()+'"><input type="hidden" name="de'+res+'" id="de'+res+'" value ="'+$('#deduccion').val()+'"><td>'+ num_detalles +'</td><td>'+$('#descrip').val()+'</td><td>'+$('#importes').val()+'</td><td>'+$('#deduccion').val()+'</td><td class="action_block"><a href="#" title="Delete" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record delete">Eliminar</a></td></tr>');
							//$("#example2").append('<tr data-id="'+res+'" hidden></tr>');
							$('#nun_det').val(num_detalles);
							//pos = pos +1;
							$('.delete').off().click(function(e) {
								//var id = ($(this).parent('td').parent('tr').attr('data-id')) -1;
								var id = ($(this).parent('td').parent('tr').attr('data-id'));

								var t_importes = parseInt($('#importe').val());
								var t_deduccion =  parseInt($('#t_deduc').val());				
								var im_d = parseInt($('#im'+id+'').val());
								var de_d = parseInt($('#de'+id+'').val());
							//	var salario = parseInt($('#salario').val());								
								t_importes = t_importes - im_d;
								t_deduccion = t_deduccion - de_d;
								//alert(id);
								//elementos.splice(id,1);
								//deducciones = deducciones - de_d;
								//importe = importe - im_d;
								$.ajax({
									url: url2,
									type: 'POST',
									success: function(res) {
										alert("Dato borrado");
										//$('.content-wrapper').append(res);
					/*
										$('.model_wrapper').html(res);
										$('.modal').show();*/
										//alert("guarda");
							//			$('#t_ingreso').val(salario + t_importes);
										$('#t_ingreso').val(t_importes);
										$('#importe').val(t_importes);
										$('#t_deduc').val(t_deduccion);
										//$('#neto').val((salario + t_importes) - t_deduccion);
										$('#neto').val(t_importes - t_deduccion);
										

										//$('.full_sreeen_overlay').hide();
									//	$('#detalles_pagos').show('slow');
									//	$('#gasto_id').val(res);

										
									},
									data: {
										'id_det': id

									},
									cache: false,

								});								
								$(this).parent('td').parent('tr').remove();
												
							});
							$('#descrip').val("");
							//$('#unidades').val("");
							$('#importes').val(0);
							$('#deduccion').val(0);
							$('.full_sreeen_overlay').hide();
						},
						data: {
							'id_gasto' : id_g,
							'descripcion': des,
							//'unidades': un,
							'importe' : im,
							'deduccion' : de
						},
						cache: false

					});
			}else
				alert("Complete campos necesarios");

			//
    	});

		

		$('#guardar_todo').click(function() {
//			$('.full_sreeen_overlay').show();			
			//var periodo = $('#reservation2').val();
			
			var periodo = $('#periodo').val();
			var se = $('#serie').val();
			var fe_pago = $('#fe_pago').val();
			var conc = $('#concepto').val();
			var ced = $('#cedula').val();
			var cargo = $('#cargo').val();
			var ope = $('#operacion_list').val();
			var mon = $('#moneda_list').val();
			var nom = $('#nombre').val();
			var sucu = $('#sucursal_list').val();
			//var fe_in = $('#fe_ingr').val();
			var u_id = $('#user_id').val();
			var t_ing = $('#t_ingreso').val();
			var impo = $('#importe').val();
			var t_dedu = $('#t_deduc').val();
			var neto = $('#neto').val();
			var id_g = $('#gasto_id').val();			
			if(ope != "0" && conc != "" && periodo != "" && fe_pago != "" && ced != "" && cargo != "" && nom != "" && sucu > 0 && t_ing != "" && t_dedu != "" && neto != "" && id_g != "")
			{
					url = '<?php echo site_url(); ?>/operaciones/edit_gasto';
					$.ajax({
						url: url,
						type: 'POST',
						success: function(res) {
							if(res == 0){
								alert("Registro exitoso")
								if(ope == "PAGO")
									window.open('<?php echo site_url(); ?>/operaciones/comprobante/'+id_g+'',"_blank");
								window.location.href = '<?php echo site_url(); ?>/operaciones/manage';
								//window.location.href = '<?php echo site_url(); ?>/gastos/comprobante/'+id_g+'';
								
							}else
								alert("Error al registrar");

		//					$('.full_sreeen_overlay').hide();
							//$('#detalles_pagos').show('slow');
							//$('#btn_siguiente').hide();
							//$('#bt_todos').show('slow');

							//$('#gasto_id').val(res);
							//alert(res);
							
						},
						data: {
							'user_id': u_id,
							'periodo': periodo,
							'serie' : se,
							'fe_pago': fe_pago,
							//'fe_ingr': fe_in,
							'concepto': conc,
							'cedula': ced,
							'cargo' : cargo,
							'operacion' : ope,
							'moneda' : mon,
							'nombre' : nom,
							'sucursal' : sucu,
							't_ingreso': t_ing,
							'importe' : impo,
							't_deduccion' : t_dedu,
							'neto' : neto,
							'id_gasto': id_g
						},
						cache: false,

					});
			}else
				alert("Llenar todos lo campos");
			return false;
		});
		
		$('#guardar_g').click(function() {
			
			//var periodo = $('#reservation2').val();
			var periodo = $('#periodo').val();
			var se = $('#serie').val();
			var fe_pago = $('#fe_pago').val();
			var concepto = $('#concepto').val();
			var ope = $('#operacion_list').val();
			var mon = $('#moneda_list').val();
			var ced = $('#cedula').val();
			var cargo = $('#cargo').val();
			//var salario = $('#salario').val();
			//var salario = "";
			var nom = $('#nombre').val();
			var sucu = $('#sucursal_list').val();
			//var fe_in = $('#fe_ingr').val();
			//var fe_in = "";
			var u_id = $('#user_id').val();

			//if(periodo != "" && fe_pago != "" && casos != "" && ced != "" && cargo != "" && salario != "" && nom != "" && sucu > 0 && fe_in != "")
			if(ope != "0" && concepto != "" && periodo != "" && fe_pago != "" && ced != "" && cargo != "" && nom != "" && sucu > 0)
			{
				
				$('.full_sreeen_overlay').show();		
					//url = '<?php echo site_url(); ?>gastos/add_new';
					//url = '<?php echo site_url(); ?>ajax/ingresardatos';
					url = '<?php echo site_url(); ?>/operaciones/add_operacion';
					
					//alert(elementos[0]['descripcion']);
					$.ajax({
						url: url,
						type: 'POST',
						success: function(res) {
							//$('.content-wrapper').append(res);
		/*
							$('.model_wrapper').html(res);
							$('.modal').show();*/
							$('.full_sreeen_overlay').hide();
							$('#detalles_pagos').show('slow');
							$('#btn_siguiente').hide();
							$('#bt_todos').show('slow');

							$('#gasto_id').val(res);
							alert("Exito al guardar, complete el siguiente formulario: ");

							
							//$('#t_ingreso').val(salario);			
							//$('#t_deduc').val("0");
							//$('#importe').val("0");
							//$('#neto').val(salario);
							
						},
						data: {
							'user_id': u_id,
							'periodo': periodo,
							'serie': se,
							'fe_pago': fe_pago,
							//'fe_ingr': fe_in,
							'concepto': concepto,
							'cedula': ced,
							'cargo' : cargo,
							'operacion' : ope,
							'moneda' : mon,
							'nombre' : nom,
							'sucursal' : sucu

						},
						cache: false,

					});
			}else
				alert("Llenar todos lo campos");

			return false;
		});

		$('.bt_elimnar').bind("click", function() {
				
				var url2 = '<?php echo site_url(); ?>/operaciones/delete_det';
				var id = $(this).attr('data-id');
				var t_importes = parseInt($('#importe').val());
				var t_deduccion =  parseInt($('#t_deduc').val());
				var im_d = parseInt($('#im'+id+'').val());
				var de_d = parseInt($('#de'+id+'').val());
				t_importes = t_importes - im_d;
				t_deduccion = t_deduccion - de_d;

				$.ajax({
					url: url2,
					type: 'POST',
					success: function(res) {
						alert("Dato borrado");	
						$('#t_ingreso').val(t_importes);
						$('#importe').val(t_importes);
						$('#t_deduc').val(t_deduccion);
						$('#neto').val(parseInt(t_importes - t_deduccion));
					//	$('.full_sreeen_overlay').hide();										
					},
					data: {
						'id_det': id

					},
					cache: false,

				});
				//
				$(this).parent('td').parent('tr').remove();

		});

		$('#User_state_list, #User_t_list, #sucursal_list').on('change', function() {
			$('#cambios').val("Y");
		});

		$('#U_name, #U_codigo, #User_name, #User_mobi, #User_email, #User_p, #User_cargo').on('input', function() {
			$('#cambios').val("Y");
		});

		$('#fe_pago, #fe_ing').datepicker({
			autoclose: true,
			format: '<?php echo $default_date_format; ?>',
			useCurrent: false
		});

	});

	function progress(e) {
		if (e.lengthComputable) {
			$('#' + id + '_progress').show();
			$('progress').attr({
				value: e.loaded,
				max: e.total
			});
		}
	}


	/*$('#U_name, #User_name, #User_mobi, #User_email, #User_p').on('input', function() {
		 <?php $cambios = true; ?>
	});*/
</script>
<style>
	#att_photo,
	#att_id,
	#att_id2,
	#guarantor_1_photo,
	#guarantor_1_id,
	#guarantor_2_photo,
	#guarantor_2_id,
	#guarantor_3_photo,
	#guarantor_3_id {
		display: none;
	}

	.custom-file-upload {
		border: 1px solid #ccc;
		display: inline-block;
		padding: 6px 12px;
		cursor: pointer;
		font-weight: 500;
	}

	a.remove_img {
		background-color: #f2f2f2;
		border: 1px solid #ddd;
		color: #999;
		padding: 0 3px;
		position: relative;

		top: -8px;
		left: -12px;
		border-radius: 10px;
		vertical-align: top;

		-webkit-transition: 0.4s ease-out;
		-moz-transition: 0.4s ease-out;
		-o-transition: 0.4s ease-out;
		transition: 0.4s ease-out;
	}

	a.remove_img:hover {
		background-color: #ddd;
	}

	.form-group a img {
		border: 1px solid #f2f2f2;
		max-width: 150px;
		min-width: auto;
	}
</style>
<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>


<?php

if (isset($gasto) && $gasto->num_rows() > 0) {
	$row = $gasto->row();
	$id_gasto = $row->id_gasto;
	$fe_pago = $row->fecha;
	$concepto = $row->concepto;
	$cedula = $row->cedula;
	$cargo = $row->cargo;
	$periodo = $row->periodo;
	$serie  = $row->serie;
	$nombre = $row->nombre;
	$id_ventanilla = $row->ventanilla;
	$fecha_ingreso = $row->fecha_ingreso;
	$importe = $row->importe;
	$total_ingresos = $row->total_ingresos;
	$total_deducciones = $row->total_deducciones;
	$neto = $row->net_recibir;
	$operacion = $row->operacion;
	$moneda = $row->moneda;
	
} else {
	$fe_pago = "";
	$concepto = "";
	$serie  = "";
	$cedula = "";
	$cargo = "";
	$periodo = "";
	$nombre = "";
	$id_ventanilla = 0;
	$fecha_ingreso = "";
	$importe = 0;
	$total_ingresos = "";
	$total_deducciones = "";
	$neto = "";
	$operacion = "";
	$moneda = "";
}

if (isset($qRol) && $qRol->num_rows() > 0) {
	$rol = $qRol->row();
	
	//$rol->ad_cte;
}

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1><?php echo $page_title ?> </h1>

	</section>

	<!-- Main content -->
	<section class="content">
		<!-- form start -->
		<!-- <form role="form">-->
		<?php
		if ($accion == "crear")
			$fun = 'add_new';
		else
			$fun = 'edit';

		$attributes = array('name' => 'add_form_post', 'class' => 'form');
		echo form_open_multipart('operaciones/' . $fun, $attributes); ?>
		<input type="hidden" name="user_id" id="user_id" value="<?php echo $myHelpers->EncryptClientId($this->session->userdata('user_id')); ?>">
		<input type="hidden" name="cambios" id="cambios" value="N">

		<!-- Datos de Control-->

		<!-- Fin Datos de Control -->

		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Detalle de Operacion</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">

						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_name">No. Serie</label>
									<input type="text" class="form-control pull-right" id="serie" name="serie" required="required" value="<?php if ($accion == "editar") echo $serie ?>" placeholder="Ingresar numero de serie">
									
								</div>
							</div>
							
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_name">Periodo</label>
									<input type="text" class="form-control pull-right" id="periodo" name="periodo" required="required" value="<?php if ($accion == "editar") echo $periodo ?>" placeholder="Ingresar periodo a pagar">
									
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_name">Fecha</label>
									<input type="text" class="form-control" value="<?php if($accion == "editar") echo $myHelpers->global_lib->get_default_date('', $fe_pago);
																							else echo $myHelpers->global_lib->get_default_date('', time()); ?>" required="required" name="fe_pago" id="fe_pago" placeholder="Ingresar Fecha">
								</div>
							</div>
							<div class="col-md-4" >
								<div class="form-group">
									<label for="User_ape">En concepto</label>
									<input type="text" class="form-control" <?php if ($accion == "editar")  echo 'value="' . $concepto . '"'; ?> required="required" name="concepto" id="concepto" placeholder="Ingresar concepto">
								</div>
							</div>


							<div class="col-md-4">
								<div class="form-group">
									<label for="User_mobi">Cedula</label>
									<input type="text" class="form-control" <?php if ($accion == "editar") echo 'value="' . $cedula . '"'; ?> required="required" id="cedula" name="cedula" placeholder="Ingresar cedula">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_cargo">Cargo</label>
									<input type="text" class="form-control" <?php if ($accion == "editar") echo 'value="' . $cargo . '"'; ?> required="required" id="cargo" name="cargo" placeholder="Ingresar Cargo">
								</div>
							</div>
						
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_email">Nombre</label>
									<input type="text" class="form-control" <?php if ($accion == "editar") echo 'value="' . $nombre . '"';	 ?> required="required" id="nombre" name="nombre" placeholder="Ingresar nombre completo">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_email">Ventanilla</label>
									
								<select class="form-control" style="width: 100%;" name="sucursal_list" id="sucursal_list" data-id="sucursal_list" data-type="att" required="required">
									<option value="0"><?php echo mlx_get_lang('Seleccionar --'); ?></option>
									<?php
									if (isset($sucursal_list) && $sucursal_list->num_rows() > 0) {
										foreach ($sucursal_list->result() as $row) {
											if ($id_ventanilla == $row->id_sucursal) {
												$m = "Selected";
											} else {
												$m = "";
											}
											
											echo "<option value='" . $row->id_sucursal . "' $m> $row->nombre</option>";
										}
									}
									?>

								</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_email">Tipo de Operacion</label>
									
								<select class="form-control" style="width: 100%;" name="operacion_list" id="operacion_list" data-id="operacion_list" data-type="att" required="required">
									<option value="0"><?php echo mlx_get_lang('Seleccionar --'); ?></option>
									<option value="PAGO" <?php if($operacion == "PAGO") echo  "Selected"; ?>>Pago</option>
									<option value="GASTO" <?php if($operacion == "GASTO") echo  "Selected"; ?>>Gasto</option>
									<option value="INGRESO" <?php if($operacion == "INGRESO") echo  "Selected"; ?>>Ingreso</option>
									<option value="INVERSION" <?php if($operacion == "INVERSION") echo  "Selected"; ?>>Inversion</option>
									<option value="EGRESO" <?php if($operacion == "EGRESO") echo  "Selected"; ?>>Egresos</option>
								</select>
								</div>
							</div>	

							<div class="col-md-4">
								<div class="form-group">
									<label for="User_email">Moneda</label>
									
								<select class="form-control" style="width: 100%;" name="moneda_list" id="moneda_list" data-id="moneda_list" data-type="att" required="required">
									<option value="0"><?php echo mlx_get_lang('Seleccionar --'); ?></option>
									<option value="CORDOBA" <?php if($moneda == "CORDOBA") echo  "Selected"; ?>>Lempira</option>
									<option value="DOLAR" <?php if($moneda == "DOLAR") echo  "Selected"; ?>>Dolar</option>
								</select>
								</div>
							</div>							

					</div>

					<div class="box-footer" id="btn_siguiente" <?php if($accion == "editar") echo "hidden"; ?>>
						<!-- <input type="hidden" name="ga_id" id="ga_id" value="<?php if (isset($ga_id) && !empty($ga_id)) echo $ga_id; ?>"> -->

						<?php if ($accion == "editar")
							echo '             				
							<button name="button" type="button" class="btn btn-primary pull-left" id="save_publish">Actualizar</button>';
						else{
							//echo '<button name="submit" type="submit" class="btn btn-primary pull-left" id="save_publish">Guardar</button>';
							echo '<button name="guardar_g" type="button" class="btn btn-primary pull-left" id="guardar_g">Siguiente</button>';
						}

						?>
					</div>
			<div class="row" id="detalles_pagos" <?php if($accion == "editar") echo ""; else echo "hidden"?>>
				<div class="col-md-12">				
						<input type="hidden" name="gasto_id" id="gasto_id" value="<?php if($accion == "editar") echo $id_gasto; else echo "0"; ?>" >
						<div class="box content" id="tab_deta">
							<div class="box-body">
								<div class="row">
									<div class="col-md-12">
										<h4><strong>Detalles</strong></h4>
									</div>
									<?php //$query = $this->Common_model->commonQuery("SELECT * FROM garantias WHERE customer_id = $idc order by id desc");	?>
									<?php
									/*	$datosJ =' 														
											[{"descripcion": "salario",
											"unidades" : "1",
											"importes" : "2000",
											"deducciones" :"500"
											},
											{"descripcion": "salario2",
												"unidades" : "2",
												"importes" : "3000",
												"deducciones	" :"600"
											}]';
										$arryElem = json_decode($datosJ);*/

									?>
									<div class="row">
									<div class="col-md-12">								
										<div class="col-md-4">
											<div class="form-group">
												<label for="User_ape">Descripcion</label>
												<input type="text" class="form-control"  required="required" name="descrip" id="descrip" placeholder="Ingresar Descripcion">
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="User_ape">Importes</label>
												<input type="number" class="form-control" required="required" name="importes" id="importes" placeholder="Ingresar Importes" value="0">
											</div>										
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="User_ape">Deducciones</label>
												<input type="number" class="form-control" required="required" name="deduccion" id="deduccion" placeholder="Ingresar Deducciones" value="0">
											</div>
										</div>
										<button name="add_elem" id="add_elem" type="button" class="btn btn-info pull-left" >Agregar</button>
										<!--<button name="agregar_detalle" id="agregar_detalle" type="button" class="btn btn-info pull-left" >Add Todos</button>-->
										</div>
										<div class="col-md-12">
											
											<table id="example2" class="table table-bordered table-hover">
											<input type="hidden" name="num_det" id="nun_det" value="<?php if ($accion == "editar") echo $detalles->num_rows();else echo "0" ?>">
												
												<thead>
													<tr>
														<th>No.</th>
														<th>Descripcion</th>
														<!--<th>Unidades</th>-->
														<th>Importes</th>
														<th>Deducciones</th>
														<th><?php echo mlx_get_lang('Action'); ?></th>
													</tr>
												</thead>
												<tbody>

													<?php 
													if (isset($detalles) && $detalles->num_rows() > 0) {
														
														//$n = 0;		
														foreach ($detalles->result() as $det) {
								
													//if ($query->num_rows() > 0) {
													//	$arryElem = json_decode($datosJ);
														
														//foreach ($datosJ as $row) {
															//$n++;
															$num_de++;
													?>
															<tr data-id="<?php echo $myHelpers->EncryptClientId($det->id_det);?>">
															<input type="hidden" name="im<?php echo $myHelpers->EncryptClientId($det->id_det);?>" id="im<?php echo $myHelpers->EncryptClientId($det->id_det);?>" value ="<?php echo  $det->importe; ?>">
															<input type="hidden" name="de<?php echo $myHelpers->EncryptClientId($det->id_det);?>" id="de<?php echo $myHelpers->EncryptClientId($det->id_det);?>" value ="<?php echo  $det->deducciones; ?>">
																<td><?php  echo  $num_de; ?></td>
																<td><?php echo  $det->descripcion; ?></td>
																<!--<td><?php //echo  $det->unidades; ?></td>-->
																<td><?php echo  $det->importe; ?></td>
																<td><?php echo  $det->deducciones; ?></td>
																
																<td class="action_block">
																	<?php // if ($this->session->userdata('user_type') == 'admin') { ?>
																		<!--<a href="<?php $segments = array('ploan', 'edit_garantia', $myHelpers->EncryptClientId(1),"edit");
																					echo site_url($segments); ?>" title="Editar Garantía" data-toggle="tooltip" class="btn btn-sm btn-warning"><i class="fa fa-edit fa-2x"></i></a>-->

																		<!--<a href="#" id="elim_item" title="Delete" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>-->
																		<input type="button" title="Delete" data-id="<?php echo $myHelpers->EncryptClientId($det->id_det);?>" data-toggle="tooltip" class="btn btn-sm btn-danger bt_elimnar" value="Eliminar">
																		
																	<?php // } ?>
																</td>
															</tr>
													<?php }
													}	?>

												</tbody>

											</table>
										</div>
									</div>

								</div>
							</div>
						</div>
						<div class="col-md-4">
								<div class="form-group">
										<label for="User_ape">Total ingresos</label>
										<input type="number" readonly class="form-control" <?php if ($accion == "editar")  echo 'value="' . $total_ingresos . '"';else echo 'value="0"'; ?> required="required" name="t_ingreso" id="t_ingreso" placeholder="Ingresar total ingresos">
										<input type="hidden" readonly class="form-control" <?php if ($accion == "editar") echo 'value="' . $importe . '"';else echo 'value="0"'; ?> required="required" id="importe" name="importe" placeholder="Importe">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="User_ape">Total deducciones</label>
										<input type="number" readonly class="form-control" <?php if ($accion == "editar")  echo 'value="' . $total_deducciones . '"';else echo 'value="0"'; ?> required="required" name="t_deduc" id="t_deduc" placeholder="Ingresar total deducciones">
									</div>
								</div>


								<div class="col-md-4">
									<div class="form-group">
										<label for="User_mobi">Neto recibido</label>
										<input type="number" readonly class="form-control" <?php if ($accion == "editar") echo 'value="' . $neto . '"';else echo 'value="0"'; ?> required="required" id="neto" name="neto" placeholder="Ingresar neto a recibir">
									</div>
								</div>
				</div>
			</div>
					<div class="box-footer" id="bt_todos" <?php if($accion == "editar") echo ""; else echo "hidden"; ?>>
						<input type="hidden" name="ga_id" id="ga_id" value="<?php if ($accion == "editar") echo $id_gasto; ?>">

						<?php if ($accion == "editar")
							echo '<button name="guardar_todo" type="button" class="btn btn-primary pull-left" id="guardar_todo">Modificar</button>';
						else{
							//echo '<button name="submit" type="submit" class="btn btn-primary pull-left" id="save_publish">Guardar</button>';
							echo '<button name="guardar_todo" type="button" class="btn btn-primary pull-left" id="guardar_todo">Registrar</button>';
						}

						?>
					</div>

					</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->