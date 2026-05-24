<script>
	var id;
	$(document).ready(function() {

		$('#att_photo,#att_id').on('change', function() {
			$('.full_sreeen_overlay').show();
			id = $(this).attr('id');
			var user_type = $(this).attr('data-user-type');
			$('#' + id + '_progress').show();
			var data = new FormData();
			data.append('img', $('#' + id).prop('files')[0]);
			data.append('user_type', user_type);
			$.ajax({
				url: '<?php echo site_url(); ?>ajax/upload_images_callback_func',
				type: 'POST',
				xhr: function() {
					var myXhr = $.ajaxSettings.xhr();
					if (myXhr.upload) {
						myXhr.upload.addEventListener('progress', progress, false);
					}
					return myXhr;
				},
				success: function(res) {
					$('#' + id).parent().hide();
					$('#' + id + '_progress').hide();
					$('#' + id + '_hidden').val(res.img_name);
					$('a#' + id + '_link').attr('href', res.img_url).attr('download', res.img_name);
					$('a#' + id + '_link img').attr('src', res.img_url);
					$('a#' + id + '_link').show();
					$('a#' + id + '_remove_img').show();
					$('.full_sreeen_overlay').hide();
				},
				data: data,
				cache: false,
				contentType: false,
				processData: false,
			});

		});

		$('a.remove_img').click(function() {
			var id = $(this).attr('data-name');
			var thiss = $(this);
			var img_name = $('#' + id + '_hidden').val();
			var user_type = $('#' + id).attr('data-user-type');

			var strconfirm = confirm("Are you sure you want to delete?");
			if (strconfirm == true) {
				var guarantor_id = $('input[type="hidden"][name="guarantor_id"]').val();
				var field_name = $('#' + id + '_hidden').attr('name');
				$('.full_sreeen_overlay').show();
				$.ajax({
					url: '<?php echo site_url(); ?>ajax/delete_images_callback_func',
					type: 'POST',
					success: function(res) {
						if (res == 'success') {
							$('a#' + id + '_link').removeAttr('href').removeAttr('download');
							$('a#' + id + '_link img').removeAttr('src');
							$('#' + id + '_link').hide();
							$('#' + id).parent().show();
							thiss.hide();
							$('#' + id + '_hidden').val('');
						}
						$('.full_sreeen_overlay').hide();
					},
					data: {
						img_name: img_name,
						user_type: user_type,
						guarantor_id: guarantor_id,
						field_name: field_name
					},
					cache: false
				});

			}
			return false;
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

<style>
	#att_photo,
	#att_id {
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

<?php
if (isset($query) && $query->num_rows() > 0) {
	$row = $query->row();

	$guarantor_name = $row->guarantor_name;
	$guarantor_mobile = $row->guarantor_mobile;
	$guarantor_tconocerlo = $row->guarantor_tconocerlo;
	$guarantor_address = $row->guarantor_address;
	$guarantor_photo_proof = $row->guarantor_photo_proof;
	$guarantor_id_proof = $row->guarantor_id_proof;
	$current_status = $row->current_status;
} else {
	$guarantor_name = "";
	$guarantor_mobile = "";
	$guarantor_tconocerlo = "";
	$guarantor_address = "";
	$guarantor_photo_proof = "";
	$guarantor_id_proof = "";
	$current_status = "Draft";
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1> <?php echo mlx_get_lang('Edit Guarantor'); ?> </h1>

	</section>

	<!-- Main content -->
	<section class="content">

		<!-- form start -->
		<!--<form role="form">-->
		<?php
		$attributes = array('name' => 'add_form_post', 'class' => 'form', 'id' => 'guarantor_form');
		echo form_open_multipart('guarantor/edit', $attributes); ?>


		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Guarantor Details'); ?></h3>
					</div><!-- /.box-header -->


					<div class="box-body">
						<div class="row">
							<div class="form-group col-md-4">
								<label for="GuarantorName"><?php echo mlx_get_lang('Guarantor Name'); ?></label>
								<input type="text" class="form-control" id="GuarantorName" name="GuarantorName" placeholder="Enter Name of Guarantor " required value="<?php echo $guarantor_name; ?>">
							</div>

							<div class="form-group col-md-4">
								<label for="GuarantorMobile"><?php echo mlx_get_lang('Guarantor Mobile No.'); ?></label>
								<input type="text" class="form-control" id="GuarantorMobile" name="GuarantorMobile" placeholder="Enter Mobile of Guarantor " required value="<?php echo $guarantor_mobile; ?>">

							</div>
							<div class="form-group col-md-4">
								<label for="GuarantorTconocerlo">T. Conocerlo (Años)</label>
								<input type="text" class="form-control" id="GuarantorTconocerlo" name="GuarantorTconocerlo" placeholder="Ej. 2" required value="<?php echo $guarantor_tconocerlo; ?>">

							</div>

							<div class="form-group col-md-8">
								<label for="GuarantorAddress"><?php echo mlx_get_lang('Guarantor Address'); ?></label>
								<textarea class="form-control" rows="3" id="GuarantorAddress" name="GuarantorAddress" placeholder="Enter Address of Guarantor" required><?php echo $guarantor_address; ?></textarea>
							</div>

						</div>

						<div class="box-footer">
							<input type="hidden" name="guarantor_id" value="<?php if (isset($guarantor_id) && !empty($guarantor_id)) echo $guarantor_id; ?>">
							<button type="submit" name="draft" class="btn btn-draft btn-default"><?php echo mlx_get_lang('Save Draft'); ?></button>
							<button type="submit" name="submit" class="btn btn-primary pull-right"><?php echo mlx_get_lang('Save Publish'); ?></button>
						</div>



						<div hidden class="box-header" style="padding-left:0px; padding-right:0px;">
							<h3 hidden class="box-title"><?php //echo mlx_get_lang('Attachments'); ?></h3>
						</div><!-- /.box-header -->

						<div class="row" hidden>

							<div class="col-md-6">

								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Photo Attached'); ?></label>
									<label class="custom-file-upload" <?php if (isset($guarantor_photo_proof) && !empty($guarantor_photo_proof)) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="att_photo" name="attachments" data-type="photo" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i><?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_photo_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_photo_proof) && !empty($guarantor_photo_proof)) { ?>
										<a id="att_photo_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_photo_proof; ?>" download="<?php echo $guarantor_photo_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_photo_proof; ?>">
										</a>
										<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#"><i class="fa fa-remove"></i></a>
									<?php } else { ?>
										<a id="att_photo_link" href="" download="" style="display:none;">
											<img src="">
										</a>
										<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<?php } ?>
									<input type="hidden" name="guarantor_photo_proof" value="<?php echo $guarantor_photo_proof; ?>" id="att_photo_hidden">

								</div>

							</div>

							<div class="col-md-6">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('ID Attached'); ?></label>
									<label class="custom-file-upload" <?php if (isset($guarantor_id_proof) && !empty($guarantor_id_proof)) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="att_id" name="attachments" data-type="id" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_id_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_id_proof) && !empty($guarantor_id_proof)) { ?>
										<a id="att_id_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_id_proof; ?>" download="<?php echo $guarantor_id_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_id_proof; ?>">
										</a>
										<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#" ><i class="fa fa-remove"></i></a>
									<?php } else { ?>
										<a id="att_id_link" href="" download="" style="display:none;">
											<img src="">
										</a>
										<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<?php } ?>
									<input type="hidden" name="guarantor_id_proof" value="<?php echo $guarantor_id_proof; ?>" id="att_id_hidden">
								</div>
							</div>

						</div>


					</div><!-- /.box-body -->



				</div><!-- /.box -->



			</div><!-- end col-md-8-->

			<div class="col-md-4" hidden>
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"> <?php echo mlx_get_lang('Status'); ?></h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<span> <?php echo mlx_get_lang('Current Status :'); ?> </span> <?php echo ucfirst($current_status); ?>
					</div>

				</div><!-- /.box -->
			</div><!-- end col-md-4-->


		</div><!-- end row-->

		</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->