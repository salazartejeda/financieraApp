<?php $default_date_format = $myHelpers->global_lib->get_default_date_format();
?>
<script>
	var id;

	$(document).ready(function() {
		$('#fe_feriado').datepicker({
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
			$fun = 'add_feriado';
		else
			$fun = 'edit';

		$attributes = array('name' => 'add_form_post', 'class' => 'form');
		echo form_open_multipart('settings/' . $fun, $attributes); ?>
		<input type="hidden" name="user" id="user" value="<?php echo $this->session->userdata('user_id'); ?>">
		<input type="hidden" name="cambios" id="cambios" value="N">

		<!-- Datos de Control-->

		<!-- Fin Datos de Control -->

		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">

						<div class="row">
							
							<div class="col-md-4">
								<div class="form-group">
									<label for="fecha_feriado">Fecha</label>
									<input type="text" class="form-control" value="<?php echo $myHelpers->global_lib->get_default_date('', time()); ?>" required="required" name="fe_feriado" id="fe_feriado" placeholder="Ingresar Fecha">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="Comentario">Comentarios</label>
									<input type="text" class="form-control" <?php if ($accion == "editar")  echo 'value="' . $u_nombres . '"'; ?> required="required" name="comentario" id="comentario" placeholder="Ingresar Comentarios">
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