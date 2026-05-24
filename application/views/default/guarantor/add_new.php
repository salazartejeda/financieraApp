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
						user_type: user_type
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
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1> <?php echo mlx_get_lang('Add New Guarantor'); ?> </h1>

	</section>

	<!-- Main content -->
	<section class="content">

		<!-- form start -->
		<!--<form role="form">-->
		<?php
		/* echo '<pre>';
			 print_r($_SESSION);
			 echo '</pre>';*/
		$attributes = array('name' => 'add_form_post', 'class' => 'form', 'id' => 'guarantor_form');
		echo form_open_multipart('guarantor/add_new', $attributes); ?>

		<input type="hidden" name="user_id" class="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">

		<div class="row">
			<div class="col-md-8">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Guarantor Details'); ?></h3>
					</div><!-- /.box-header -->


					<div class="box-body">

						<div class="form-group">
							<label for="GuarantorName"><?php echo mlx_get_lang('Guarantor Name'); ?></label>
							<input type="text" class="form-control" id="GuarantorName" name="GuarantorName" placeholder="Enter Name of Guarantor " required>
						</div>

						<div class="form-group">
							<label for="GuarantorMobile"><?php echo mlx_get_lang('Guarantor Mobile No.'); ?></label>
							<input type="text" class="form-control" id="GuarantorMobile" name="GuarantorMobile" placeholder="Enter Mobile of Guarantor " required>

						</div>
						<div class="form-group">
							<label for="GuarantorTconocerlo">T. Conocerlo (Años)</label>
							<input type="text" class="form-control" id="GuarantorTconocerlo" name="GuarantorTconocerlo" placeholder="Ej. 2" required >

						</div>

						<div class="form-group">
							<label for="GuarantorAddress"><?php echo mlx_get_lang('Guarantor Address'); ?></label>
							<textarea class="form-control" rows="3" id="GuarantorAddress" name="GuarantorAddress" placeholder="Enter Address of Guarantor" required></textarea>
						</div>

						<div class="box-header" style="padding-left:0px; padding-right:0px;">
							<h3 class="box-title"><?php echo mlx_get_lang('Attachments'); ?></h3>
						</div><!-- /.box-header -->

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Photo Attached'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="att_photo" name="attachments" data-type="photo" data-user-type="guarantor" required />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_photo_progress" value="0" max="100" style="display:none;"></progress>
									<a id="att_photo_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_photo_proof" value="" id="att_photo_hidden">

								</div>

							</div>

							<div class="col-md-6">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('ID Attached'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="att_id" name="attachments" data-type="id" data-user-type="guarantor" required />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_id_progress" value="0" max="100" style="display:none;"></progress>
									<a id="att_id_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_id_proof" value="" id="att_id_hidden">
								</div>
							</div>

						</div>


					</div><!-- /.box-body -->



				</div><!-- /.box -->



			</div><!-- end col-md-8-->

			<div class="col-md-4">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"> <?php echo mlx_get_lang('Status'); ?></h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<span> <?php echo mlx_get_lang('Current Status :'); ?> </span> <?php echo mlx_get_lang('Draft'); ?>
					</div>
					<div class="box-footer">
						<button type="button" class="btn btn-draft btn-default"><?php echo mlx_get_lang('Save Draft'); ?></button>
						<button type="submit" name="submit" class="btn btn-primary pull-right"><?php echo mlx_get_lang('Save Publish'); ?></button>
					</div>
				</div><!-- /.box -->
			</div><!-- end col-md-4-->


		</div><!-- end row-->

		</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->