<?php $default_date_format = $myHelpers->global_lib->get_default_date_format();
?>
<script>
	$(document).ready(function() {

		$('#usuario_list').on('change', function() {
			$('#cambios').val("Y");
		});

		$('#name_s, #tel_s, #nom_resp , #dir_s').on('input', function() {
			$('#cambios').val("Y");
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

</script>

<?php $this->load->view("default/header-top"); ?>

<?php $this->load->view("default/sidebar-left"); ?>
<?php

if (isset($query) && $query->num_rows() > 0) {
	$row = $query->row();
	$name_s = $row->nombre;
	$telefono_s = $row->telefono;
	$id_reponsab = $row->id_responsable;
	$dir_s = $row->direccion;
} else {
	$name_s = "";
	$telefono_s = "";
	$nom_reponsab = "";
	$dir_s = "";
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
		echo form_open_multipart('branch_/' . $fun, $attributes); ?>
		<input type="hidden" name="user_id" id="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">
		<input type="hidden" name="cambios" id="cambios" value="N">

		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos de la Sucursal</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>							
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">

						<div class="row ">
							<div class="col-md-6">
								<div class="form-group">
									<label for="name">Nombre</label>
									<input type="text" class="form-control" <?php if ($accion == "editar")  echo 'value="' . $name_s . '"'; ?> required="required" name="name_s" id="name_s" placeholder="Ingresar Nombre">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="telefono">Telefono</label>
									<input type="text" class="form-control" <?php if ($accion == "editar")  echo 'value="' . $telefono_s . '"'; ?> required="required" name="tel_s" id="tel_s" placeholder="Ingresar Telefono ">
								</div>
							</div>
							
							<div class="col-md-6">
								<label for="usuario_list">Asignar Responsable</label>
								<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
									<option value="0"><?php echo mlx_get_lang('Escribe el nombre para buscar'); ?></option>
									<?php
									if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
										foreach ($usuarios_list->result() as $row) {
											if ($id_reponsab == $row->user_id) {
												$m = "Selected";
											} else {
												$m = "";
											}
											
											echo "<option value='" . $row->user_id . "' $m>$row->codigo $row->nombres</option>";
										}
									}
									?>

								</select>
							</div>

							<div class="col-md-6">
								<div class="form-group">
									<label for="User_mobi">Direccion</label>
									<input type="text" class="form-control" <?php if ($accion == "editar") echo 'value="' . $dir_s . '"'; ?> required="required" id="dir_s" name="dir_s" placeholder="Ingresar direccion">
								</div>
							</div>
						</div>

					</div>
					<div class="box-footer">
						<input type="hidden" name="s_id" id="s_id" value="<?php if (isset($s_id) && !empty($s_id)) echo $s_id; ?>">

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