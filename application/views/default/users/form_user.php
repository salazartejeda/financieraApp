<?php $default_date_format = $myHelpers->global_lib->get_default_date_format();
?>
<script>
	var id;

	$(document).ready(function() {

		$('#User_state_list, #User_t_list, #sucursal_list').on('change', function() {
			$('#cambios').val("Y");
		});

		$('#U_name, #U_codigo, #User_name, #User_mobi, #User_email, #User_p, #User_cargo, #meta').on('input', function() {
			$('#cambios').val("Y");
		});

		$('#ad_cte,#ad_gasto, #ad_operaciones, #ad_loans, #ad_cartera,#rec_cartera,#reporte,#ad_usr,#ad_sucursal,#ad_ajuste,#sbm_basecte,#sbm_cteAct,#sbm_cteIna,#sbm_hacerSP,#sbm_hitoCreI,#sbm_listaPre,#sbm_PresDesem,#sbm_PresCan,#sbm_ResCom,#sbm_GeCart,#sbm_Cartdia,#sbm_CartCo,#sbm_CartVe,#sbm_ListaNe,#sbm_indi,#sbm_proye,#sbm_DetalleA,#sbm_pagar_C, #caja, #regional, #ac_app,#perImpCte,#perExCte,#perImpPres,#perExPres,#perElimPres,#perImpCar,#perExCar,#perImpRepo,#perEXRepo,#perElimRepo,#ad_cajas,#sbm_AbrirCaja,#sbm_CerrarCaja,#perAdminCajas,#perEditarTran,#perElimTran,#perExportarTran').on( 'click', function() {

			//new cod
			var id = $(this).attr('id');					
			
			$('#cambios').val("Y");

			if( $(this).is(':checked') ){
				$(this).val("Y");

				if(id == 'ad_cte') 
					$('#subm_ad_cte').show('slow');
				if(id == 'ad_loans') 
					$('#subm_ad_loans').show('slow');
				if(id == 'ad_cartera')
					$('#subm_ad_cartera').show('slow');
				if(id == 'reporte')
					$('#subm_reporte').show('slow');
				if(id == 'ad_cajas')
					$('#subm_ad_cajas').show('slow');
			
			} else {
				$(this).val("N");
				if(id == 'ad_cte') {
					$('#subm_ad_cte').hide('slow');

					$('#perImpCte').prop("checked", false);
					$('#perExCte').prop("checked", false);
					$('#sbm_basecte').prop("checked", false);
					$('#sbm_cteAct').prop("checked", false);
					$('#sbm_cteIna').prop("checked", false);
					$('#sbm_hacerSP').prop("checked", false);
					$('#sbm_hitoCreI').prop("checked", false);

					$('#perImpCte').val("N");
					$('#perExCte').val("N");
					$('#sbm_basecte').val("N");
					$('#sbm_cteAct').val("N");
					$('#sbm_cteIna').val("N");
					$('#sbm_hacerSP').val("N");
					$('#sbm_hitoCreI').val("N");
				}
				if(id == 'ad_loans') {
					$('#subm_ad_loans').hide('slow');

					$('#perImpPres').prop("checked", false);
					$('#perExPres').prop("checked", false);
					$('#perElimPres').prop("checked", false);
					$('#sbm_pagar_C').prop("checked", false);
					$('#sbm_listaPre').prop("checked", false);
					$('#sbm_PresDesem').prop("checked", false);
					$('#sbm_PresCan').prop("checked", false);
					$('#sbm_ResCom').prop("checked", false);
					
					$('#perImpPres').val("N");
					$('#perExPres').val("N");
					$('#perElimPres').val("N");
					$('#sbm_pagar_C').val("N");
				    $('#sbm_listaPre').val("N");
					$('#sbm_PresDesem').val("N");
					$('#sbm_PresCan').val("N");
					$('#sbm_ResCom').val("N");
					
				}
				if(id == 'ad_cartera'){
					$('#subm_ad_cartera').hide('slow');

					$('#perImpCar').prop("checked", false);
					$('#perExCar').prop("checked", false);
					$('#sbm_GeCart').prop("checked", false);
					$('#sbm_Cartdia').prop("checked", false);
					$('#sbm_CartCo').prop("checked", false);
					$('#sbm_CartVe').prop("checked", false);
					$('#sbm_ListaNe').prop("checked", false);

				    $('#perImpCar').val("N");
					$('#perExCar').val("N");
					$('#sbm_GeCart').val("N");
					$('#sbm_Cartdia').val("N");
					$('#sbm_CartCo').val("N");
					$('#sbm_CartVe').val("N");
					$('#sbm_ListaNe').val("N");
				}
				if(id == 'reporte'){
					$('#subm_reporte').hide('slow');

					$('#perImpRepo').prop("checked", false);
					$('#perEXRepo').prop("checked", false);
					$('#perElimRepo').prop("checked", false);
					$('#sbm_indi').prop("checked", false);
					$('#sbm_proye').prop("checked", false);
					$('#sbm_DetalleA').prop("checked", false);
										
				    $('#perImpRepo').val("N");
					$('#perEXRepo').val("N");
					$('#perElimRepo').val("N");
					$('#sbm_indi').val("N");
					$('#sbm_proye').val("N");
					$('#sbm_DetalleA').val("N");					
				}

				if(id == 'ad_cajas'){
					$('#subm_ad_cajas').hide('slow');

					$('#sbm_AbrirCaja').prop("checked", false);
					$('#sbm_CerrarCaja').prop("checked", false);
					$('#perAdminCajas').prop("checked", false);
					$('#perEditarTran').prop("checked", false);
					$('#perElimTran').prop("checked", false);
					$('#perExportarTran').prop("checked", false);
										
				    $('#sbm_AbrirCaja').val("N");
					$('#sbm_CerrarCaja').val("N");
					$('#perAdminCajas').val("N");
					$('#perEditarTran').val("N");
					$('#perElimTran').val("N");
					$('#perExportarTran').val("N");	
				}

				
				// Hacer algo si el checkbox ha sido deseleccionado
			//	alert("El checkbox con valor " + $(this).val() + " ha sido deseleccionado");

		}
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

if (isset($query) && $query->num_rows() > 0) {
	$row = $query->row();

	$userr_name = $row->user_name;
	$userr_codigo = $row->codigo;
	$u_nombres = $row->nombres;
	$u_apellidos = $row->apellidos;
	$u_email = $row->user_email;
	$u_cargo = $row->cargo;
	$u_pass = $row->user_pass;
	$u_type = $row->user_type;
	$u_est = $row->estado;
	$u_cel = $row->celular;
	$su_id = $row->id_sucursal;
	$meta = $row->meta;
	$caja = $row->caja;
	if (isset($row->regional))
		$regional = $row->regional;
	else
		$regional = "";
} else {
	$userr_name = "";
	$userr_codigo = "";
	$u_nombres = "";
	$u_email = "";
	$u_cargo = "";
	$u_pass = "";
	$u_type = "";
	$u_est = "";
	$u_cel = "";
	$u_apellidos = "";
	$meta = 0;
	$caja = "";
	$regional = "";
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
		echo form_open_multipart('users/' . $fun, $attributes); ?>
		<input type="hidden" name="user_id" id="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">
		<input type="hidden" name="cambios" id="cambios" value="N">

		<!-- Datos de Control-->

		<!-- Fin Datos de Control -->

		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos del Usuario</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">

						<div class="row">
							
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_name">Usuario/Alias</label>
									<input type="text" class="form-control" <?php if ($accion == "editar")  echo 'value="' . $userr_name . '"'; ?> required="required" name="U_name" id="U_name" placeholder="Ingresar Alias ">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_name">Nombres</label>
									<input type="text" class="form-control" <?php if ($accion == "editar")  echo 'value="' . $u_nombres . '"'; ?> required="required" name="User_name" id="User_name" placeholder="Ingresar Nombres">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_ape">Apellidos</label>
									<input type="text" class="form-control" <?php if ($accion == "editar")  echo 'value="' . $u_apellidos . '"'; ?> required="required" name="User_ape" id="User_ape" placeholder="Ingresar Apellidos">
								</div>
							</div>


							<div class="col-md-4">
								<div class="form-group">
									<label for="User_mobi">Tel. o Celular</label>
									<input type="text" class="form-control" <?php if ($accion == "editar") echo 'value="' . $u_cel . '"'; ?> required="required" id="User_mobi" name="User_mobi" placeholder="Ingresar Celular o Tel.">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_cargo">Cargo</label>
									<input type="text" class="form-control" <?php if ($accion == "editar") echo 'value="' . $u_cargo . '"'; ?> required="required" id="User_cargo" name="User_cargo" placeholder="Ingresar Cargo">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_email">Correo</label>
									<input type="email" class="form-control" <?php if ($accion == "editar") echo 'value="' . $u_email . '"';	 ?> required="required" id="User_email" name="User_email" placeholder="Ingresar Correo">
								</div>
							</div>


							<div class="col-md-4">
								<div class="form-group">
									<label for="User_p">Contraseña</label>
									<input type="password" class="form-control" value="" <?php if ($accion == "crear") echo 'required="required" placeholder="Ingresar Contraseña"';
																							else echo 'placeholder="Nueva Contraseña"'; ?> name="User_p" id="User_p" placeholder="Ingresar Contraseña">
									<input type="hidden" class="form-control" <?php if ($accion == "editar") echo 'value="' . $u_pass . '"'; ?> name="m_pass" id="m_pass">
								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label for="User_state">Estado</label>
									<select class="form-control " required="require" style="width: 100%;" name="User_state_list" id="User_state_list" data-id="estado" data-type="att">
										<!--	<option value="0">Selecionar estado</option>-->
										<option value="Activo" <?php if ($u_est == 'Activo' && $accion == "editar") {
																	echo 'selected';
																} ?>>Activo</option>
										<option value="Inactivo" <?php if ($u_est == 'Inactivo' && $accion == "editar") {
																		echo 'selected';
																	} ?>>Inactivo</option>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_t">Tipo de Usuario</label>
									<select class="form-control " required="require" style="width: 100%;" name="User_t_list" id="User_t_list" data-id="usuario" data-type="att">
										<option value="0">Seleccionar --</option>
										<option value="admin" <?php if ($u_type == 'admin' && $accion == "editar") {
																	echo 'selected';
																} ?>>Admin</option>
										<option value="gestor" <?php if ($u_type == 'gestor' && $accion == "editar") {
																		echo 'selected';
																	} ?>>Gestor</option>
										<option value="promotor" <?php if ($u_type == 'promotor' && $accion == "editar") {
																		echo 'selected';
																	} ?>>Promotor</option>
										<option value="ge_pro" <?php if ($u_type == 'ge_pro' && $accion == "editar") {
																		echo 'selected';
																	} ?>>Gestor/Promotor</option>
									</select>
								</div>

							</div><!-- /.box -->
							<div class="col-md-4">
								<div class="form-group">
									<label for="User_meta">Meta</label>
									<input type="number" class="form-control" <?php if ($accion == "editar") echo 'value="' . $meta . '"';	 ?> required="required" id="meta" name="meta" placeholder="Ingresar Meta">
								</div>
							</div>
							<div class="col-md-4">
								<label for="sucursal_list">Sucursal</label>
								<select class="form-control" style="width: 100%;" name="sucursal_list" id="sucursal_list" data-id="sucursal_list" data-type="att">
									<option value="0"><?php echo mlx_get_lang('Seleccionar --'); ?></option>
									<?php
									if (isset($sucursal_list) && $sucursal_list->num_rows() > 0) {
										foreach ($sucursal_list->result() as $row) {
											if ($su_id == $row->id_sucursal) {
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
							<div class="col-md-4">
								<div class="form-group">
								<div class="checkbox">
									<label>
									<input type="checkbox" id="caja" name="caja" <?php if($accion == "editar"){if($caja == "Y") echo 'value="Y"'.' '.'checked';else echo 'value="N"';}else  echo 'value="N"';?>>
									<strong>Caja</strong>
									</label>
								</div>	
								</div>
							</div>
							<?php   if($this->session->userdata('base_datos') == 'Rio Blanco') { ?>
							<div class="col-md-4">
								<div class="form-group">
								<div class="checkbox">
									<label>
									<input type="checkbox" id="regional" name="regional" <?php if($accion == "editar"){if($regional == "Y") echo 'value="Y"'.' '.'checked';else echo 'value="N"';}else  echo 'value="N"';?>>
									<strong class="bg-warning">Permiso Regional</strong>
									</label>
								</div>	
								</div>
							</div>
							<?php  } ?>

							<div class="col-md-12" >
								
									<section><h4>Asignar Roles</h4></section> <b4>
									<div class="row">
									<div class="col-xs-3"> 
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_cte" name="ad_cte" <?php if($accion == "editar"){if($rol->ad_cte == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
										<strong>	Admin. Clientes</strong>
											</label>
										</div>
										<div class="form-group" id="subm_ad_cte" <?php if($accion == "editar" && $rol->ad_cte == "Y") echo ""; else echo 'style="display:none;"';?>>
										<div class="checkbox">
											<label class="bg-info">
											<input type="checkbox" class="custom-control-input-dager" id="perImpCte" name="perImpCte" <?php if($accion == "editar"){if($rol->cte_imprimir == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Imprimir
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perExCte" name="perExCte" <?php if($accion == "editar"){if($rol->cte_exportar == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Exportar
											</label>

											<label>
											<input type="checkbox" id="sbm_basecte" name="sbm_basecte" <?php if($accion == "editar"){if($rol->sbm_basecte == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Base de clientes
											</label>
											<label>
											<input type="checkbox" id="sbm_cteAct" name="sbm_cteAct" <?php if($accion == "editar"){if($rol->sbm_cteAct == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Clientes activos
											</label>
											<label>
											<input type="checkbox" id="sbm_cteIna" name="sbm_cteIna" <?php if($accion == "editar"){if($rol->sbm_cteIna == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Clintes inactivos
											</label>
											<label>
											<input type="checkbox" id="sbm_hacerSP" name="sbm_hacerSP" <?php if($accion == "editar"){if($rol->sbm_hacerSP == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Hacer solicitud prest.
											</label>
											<label>
											<input type="checkbox" id="sbm_hitoCreI" name="sbm_hitoCreI" <?php if($accion == "editar"){if($rol->sbm_hitoCreI == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Historial credito Interno
											</label>
										</div>				
										</div>
										</div>

										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_loans" name="ad_loans" <?php if($accion == "editar"){if($rol->ad_loans == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Admin. Prestamos</strong>
											</label>
										</div>
										<div class="form-group" id="subm_ad_loans" <?php if($accion == "editar" && $rol->ad_loans == "Y") echo ""; else echo 'style="display:none;"';?>>
										<div class="checkbox">
											<label class="bg-info">
											<input type="checkbox" class="custom-control-input-dager" id="perImpPres" name="perImpPres" <?php if($accion == "editar"){if($rol->prest_imprimir == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Imprimir
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perExPres" name="perExPres" <?php if($accion == "editar"){if($rol->prest_exp == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Exportar
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perElimPres" name="perElimPres" <?php if($accion == "editar"){if($rol->prest_eliminar == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Eliminar
											</label>

											<label>
											<input type="checkbox" id="sbm_pagar_C" name="sbm_pagar_C" <?php if($accion == "editar"){if($rol->sbm_pagar_C == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Pagar Cuota
											</label>
											<label>
											<input type="checkbox" id="sbm_listaPre" name="sbm_listaPre" <?php if($accion == "editar"){if($rol->sbm_listaPre == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Lista Prest.
											</label>
											<label>
											<input type="checkbox" id="sbm_PresDesem" name="sbm_PresDesem" <?php if($accion == "editar"){if($rol->sbm_PresDesem == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Prest. Desembolsados
											</label>
											<label>
											<input type="checkbox" id="sbm_PresCan" name="sbm_PresCan" <?php if($accion == "editar"){if($rol->sbm_PresCan == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Prest. Cancelados
											</label>
											<label>
											<input type="checkbox" id="sbm_ResCom" name="sbm_ResCom" <?php if($accion == "editar"){if($rol->sbm_ResCom == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Resolucion Comite
											</label>
										</div>				
										</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_cartera" name="ad_cartera" <?php if($accion == "editar"){if($rol->ad_cartera == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Admin. Carteras</strong>
											</label>
										</div>
										<div class="form-group" id="subm_ad_cartera" <?php if($accion == "editar" && $rol->ad_cartera == "Y") echo ""; else echo 'style="display:none;"';?>>
										<div class="checkbox">
											<label class="bg-info">
											<input type="checkbox" class="custom-control-input-dager" id="perImpCar" name="perImpCar" <?php if($accion == "editar"){if($rol->cart_imprimir == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Imprimir
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perExCar" name="perExCar" <?php if($accion == "editar"){if($rol->cart_exp == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Exportar
											</label>
											
											<label>
											<input type="checkbox" id="sbm_GeCart" name="sbm_GeCart" <?php if($accion == "editar"){if($rol->sbm_GeCart == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Gestionar Cartera
											</label>
											<label>
											<input type="checkbox" id="sbm_Cartdia" name="sbm_Cartdia" <?php if($accion == "editar"){if($rol->sbm_Cartdia == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Cartera del dia
											</label>
											<label>
											<input type="checkbox" id="sbm_CartCo" name="sbm_CartCo" <?php if($accion == "editar"){if($rol->sbm_CartCo == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Cartera Corriente
											</label>
											<label>
											<input type="checkbox" id="sbm_CartVe" name="sbm_CartVe" <?php if($accion == "editar"){if($rol->sbm_CartVe == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Cartera Vencida
											</label>
											<label>
											<input type="checkbox" id="sbm_ListaNe" name="sbm_ListaNe" <?php if($accion == "editar"){if($rol->sbm_ListaNe == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Lista Negra
											</label>
										</div>				
										</div>
										</div>
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="rec_cartera" name="rec_cartera" <?php if($accion == "editar"){if($rol->rec_catera == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Recuperacion de Cartera</strong>
											</label>
										</div>
										</div>

										<!-- Cod Cajas-->
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_cajas" name="ad_cajas" <?php if($accion == "editar"){if($rol->ad_cajas == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Cajas</strong>
											</label>
										</div>
										<div class="form-group" id="subm_ad_cajas" <?php if($accion == "editar" && $rol->ad_cajas == "Y") echo ""; else echo 'style="display:none;"';?>>
										<div class="checkbox">
											<label>
											<input type="checkbox" id="sbm_AbrirCaja" name="sbm_AbrirCaja" <?php if($accion == "editar"){if($rol->sbm_AbrirCaja == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Abrir Caja
											</label>
											<label>
											<input type="checkbox" id="sbm_CerrarCaja" name="sbm_CerrarCaja" <?php if($accion == "editar"){if($rol->sbm_CerrarCaja == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Cerrar Caja
											</label>
											<label class="bg-info">
											<input type="checkbox" class="custom-control-input-dager" id="perAdminCajas" name="perAdminCajas" <?php if($accion == "editar"){if($rol->perAdminCajas == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Administrar Cajas
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perEditarTran" name="perEditarTran" <?php if($accion == "editar"){if($rol->perEditarTran == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Editar Transacciones
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perElimTran" name="perElimTran" <?php if($accion == "editar"){if($rol->perElimTran == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Eliminar Transacciones
											</label>

											<label>
											<input type="checkbox" id="perExportarTran" name="perExportarTran" <?php if($accion == "editar"){if($rol->perExportarTran == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Generar Reportes
											</label>
											
										</div>				
										</div>
										</div>
										<!--Fin cajas-->
									</div>
										
									<div class="col-md-3">									
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="reporte" name="reporte" <?php if($accion == "editar"){if($rol->reporte == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
										   <strong> Reportes</strong>
											</label>
										</div>
										<div class="form-group" id="subm_reporte" <?php if($accion == "editar" && $rol->reporte == "Y") echo ""; else echo 'style="display:none;"';?>>
										<div class="checkbox">
										<label class="bg-info">
											<input type="checkbox" class="custom-control-input-dager" id="perImpRepo" name="perImpRepo" <?php if($accion == "editar"){if($rol->repor_imprimir == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Imprimir
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perEXRepo" name="perEXRepo" <?php if($accion == "editar"){if($rol->repor_exp == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Exportar
											</label>
											<label class="bg-info">
											<input type="checkbox" id="perElimRepo" name="perElimRepo" <?php if($accion == "editar"){if($rol->repor_eliminar == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Eliminar
											</label>
											<label>
											<input type="checkbox" id="sbm_indi" name="sbm_indi" <?php if($accion == "editar"){if($rol->sbm_indi == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Indicadores
											</label>
											<label>
											<input type="checkbox" id="sbm_proye" name="sbm_proye" <?php if($accion == "editar"){if($rol->sbm_proye == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Proyecciones
											</label>
											<label>
											<input type="checkbox" id="sbm_DetalleA" name="sbm_DetalleA" <?php if($accion == "editar"){if($rol->sbm_DetalleA == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											Recuperaciòn de Cartera
											</label>
										</div>				
										</div>
										</div>
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_usr" name="ad_usr" <?php if($accion == "editar"){if($rol->ad_usr == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Admin. Usuarios </strong>
											</label>
										</div>
										</div>
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ac_app" name="ac_app" <?php if($accion == "editar"){if($rol->ac_app == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Acceso App movil</strong>
											</label>
										</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_sucursal" name="ad_sucursal" <?php if($accion == "editar"){if($rol->ad_sucursal == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Admin. Sucursales </strong>
											</label>
										</div>
										</div>
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_ajuste" name="ad_ajuste" <?php if($accion == "editar"){if($rol->ad_ajuste == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Ajuste en el Sistema</strong>
											</label>
										</div>
										</div>
										
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_gasto" name="ad_gasto" <?php if($accion == "editar"){if($rol->ad_gasto == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Admin. Gastos </strong>
											</label>
										</div>
										</div>
										<div class="form-group">
										<div class="checkbox">
											<label>
											<input type="checkbox" id="ad_operaciones" name="ad_operaciones" <?php if($accion == "editar"){if($rol->operaciones == "Y") echo 'value="Y"'.' '.'checked';else  echo 'value="N"';}else  echo 'value="N"';?>>
											<strong> Operaciones - Ver todo </strong>
											</label>
										</div>
										</div>
									</div>
								</div>
						</div>

					</div>
					<div class="box-footer">
						<input type="hidden" name="user_id" id="user_id" value="<?php if (isset($user_id) && !empty($user_id)) echo $user_id; ?>">

						<?php if ($accion == "editar")
							echo ' 
            				
			<button name="submit" type="submit" class="btn btn-primary pull-left" id="save_publish">Actualizar</button>';
						else
							echo '<button name="submit" type="submit" class="btn btn-primary pull-left" id="save_publish">Guardar</button>';

						?>
					</div>


					</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->