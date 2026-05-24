<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>
<script>
	var id;
	$(document).ready(function() {

		$('#att_photo,#att_id,#att_id2,#guarantor_1_photo, #guarantor_1_id, #fphoto, #guarantor_2_id, #guarantor_3_photo, #guarantor_3_id').on('change', function() {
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

		$("#guarantor_1, #guarantor_2, #guarantor_3").on('change', function() {
			var rev_elem = $(this).attr('data-rev-elem');
			var id = $(this).attr('id');
			var thiss = $(this).val();

			var rev_elem_array = rev_elem.split(',');

			if (thiss != "0") {
				if (rev_elem_array.length > 1) {
					for (var i = 0; i < rev_elem_array.length; i++) {
						var selected_guarantor_ids = new Array();
						selected_guarantor_ids.push(thiss);
						if (i == 0) {
							var sel_val = $('#' + rev_elem_array[1] + ' option:selected').val();
							if (sel_val != 0) {
								selected_guarantor_ids.push(sel_val);
							}
						} else {
							var sel_val = $('#' + rev_elem_array[0] + ' option:selected').val();
							if (sel_val != 0) {
								selected_guarantor_ids.push(sel_val);
							}
						}

						var options = $('#' + rev_elem_array[i] + ' option');

						var values = $.map(options, function(option) {
							$(option).attr('disabled', false);
						});

						var values = $.map(options, function(option) {
							//$(option).attr('disabled',false);
							if ($.inArray($(option).val(), selected_guarantor_ids) != -1) {
								$(option).attr('disabled', true);
							}
						});
						$('#' + rev_elem_array[i]).select2("destroy");
						$('#' + rev_elem_array[i]).select2();
						//$('#'+rev_elem_array[i]).find('option[value='+thiss+']').attr('disabled',true);
					}
				} else {
					$('#' + rev_elem).find('option[disabled="true"]​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​').prop('disabled', false);
					$('#' + rev_elem).find('option[value=' + thiss + ']').attr('disabled', true);
				}
				$('#' + id + '_photo').parent().hide();
				$('#' + id + '_id').parent().hide();
			} else {
				if (rev_elem_array.length > 1) {
					for (var i = 0; i < rev_elem_array.length; i++) {
						var selected_guarantor_ids = new Array();
						if (i == 0) {
							var sel_val = $('#' + rev_elem_array[1] + ' option:selected').val();
							if (sel_val != 0) {
								selected_guarantor_ids.push(sel_val);
							}
						} else {
							var sel_val = $('#' + rev_elem_array[0] + ' option:selected').val();
							if (sel_val != 0) {
								selected_guarantor_ids.push(sel_val);
							}
						}

						var options = $('#' + rev_elem_array[i] + ' option');

						var values = $.map(options, function(option) {
							$(option).attr('disabled', false);
						});

						var values = $.map(options, function(option) {
							//$(option).attr('disabled',false);
							if ($.inArray($(option).val(), selected_guarantor_ids) != -1) {
								$(option).attr('disabled', true);
							}
						});
						$('#' + rev_elem_array[i]).select2("destroy");
						$('#' + rev_elem_array[i]).select2();
					}
				} else {
					$('#' + rev_elem).find('option').prop('disabled', false);
					//$('#'+rev_elem).select2("destroy");
					//$('#'+rev_elem).select2();
				}

				$('#' + id + '_photo').parent().show();
				$('#' + id + '_id').parent().show();
			}

			$('#' + id + '_error_msg').hide();
			$('.full_sreeen_overlay').show();
			$.ajax({
				url: '<?php echo site_url(); ?>ajax/fetch_guarantor_details',
				type: 'POST',
				success: function(res) {
					$('a#' + id + '_photo_link').removeAttr('href').removeAttr('download');
					$('a#' + id + '_photo_link img').removeAttr('src');
					$('#' + id + '_photo_link').hide();
					$('a#' + id + '_id_link').removeAttr('href').removeAttr('download');
					$('a#' + id + '_id_link img').removeAttr('src');
					$('#' + id + '_id_link').hide();

					if (res.guarantor_detail == "") {
						$('#' + id + '_save_btn').show();
						$('#' + id + '_name').val('');
						$('#' + id + '_mobile').val('');
						$('#' + id + '_tconocerlo').val('');
						$('#' + id + '_address').val('');
						$('#' + id + '_photo_hidden').val('');

						$('#' + id + '_id_hidden').val('');
						$('#' + id + '_id').parent().show();
						$('#' + id + '_photo').parent().show();
					} else {
						$('#' + id + '_save_btn').hide();
						$('#' + id + '_name').val(res.guarantor_detail.name);
						$('#' + id + '_mobile').val(res.guarantor_detail.mobile);
						$('#' + id + '_tconocerlo').val(res.guarantor_detail.tconocerlo);
						$('#' + id + '_address').val(res.guarantor_detail.address);
						if (res.guarantor_detail.photo_proof != "") {
							$('#' + id + '_photo').parent().hide();
							$('#' + id + '_photo_hidden').val(res.guarantor_detail.photo_proof);
							$('a#' + id + '_photo_link').attr('href', res.guarantor_detail.photo_proof_url).attr('download', res.guarantor_detail.photo_proof);
							$('a#' + id + '_photo_link img').attr('src', res.guarantor_detail.photo_proof_url);
							$('a#' + id + '_photo_link').show();
						}
						if (res.guarantor_detail.id_proof != "") {
							$('#' + id + '_id').parent().hide();
							$('#' + id + '_id_hidden').val(res.guarantor_detail.id_proof);
							$('a#' + id + '_id_link').attr('href', res.guarantor_detail.id_proof_url).attr('download', res.guarantor_detail.id_proof);
							$('a#' + id + '_id_link img').attr('src', res.guarantor_detail.id_proof_url);
							$('a#' + id + '_id_link').show();
						}
					}
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'id': thiss
				},
				cache: false,
			});

		});

		$('#guarantor_1_save_btn, #guarantor_2_save_btn, #guarantor_3_save_btn').on('click', function() {
			//$('#guarantor_1_save_btn, #guarantor_2_save_btn, #save_draft, #save_publish').attr('disabled','disabled');
			$('.full_sreeen_overlay').show();
			var id = $(this).attr('data-name');
			var name = $('#' + id + '_name').val();
			var mobile = $('#' + id + '_mobile').val();
			var tconocerlo = $('#' + id + '_tconocerlo').val();
			var address = $('#' + id + '_address').val();
			var photo_proof = $('#' + id + '_photo_hidden').val();
			var id_proof = $('#' + id + '_id_hidden').val();
			var user_id = $('#user_id').val();
			var thiss = $(this);
			//if (name == "" || mobile == "" || address == "" || photo_proof == "" || id_proof == "" || user_id == "") {
			if (name == "" || mobile == "" || address == "" || user_id == "" || tconocerlo == "") {
				$(this).parent().find('p#' + id + '_error_msg').show();
				$('.full_sreeen_overlay').hide();
			} else {
				$.ajax({
					url: '<?php echo site_url(); ?>ajax/add_guarantor_callback_func',
					type: 'POST',
					success: function(res) {
						$('select#' + id).append('<option value="' + res.guarantor_id + '" selected="selected">' + res.guarantor_name + '</option>');
						var rev_elem = $('select#' + id).attr('data-rev-elem');
						$('#' + rev_elem).append('<option value="' + res.guarantor_id + '">' + res.guarantor_name + '</option>');
						$('#' + rev_elem).find('option').removeAttr('disabled');
						$('#' + rev_elem).find('option[value=' + res.guarantor_id + ']').attr('disabled', 'disabled');
						thiss.parent().find('p#' + id + '_error_msg').hide();
						//$('#guarantor_1_save_btn, #guarantor_2_save_btn, #save_draft, #save_publish').removeAttr('disabled');
						thiss.hide();
						$('.full_sreeen_overlay').hide();
						alert('Referencia Agregada con Éxito.');
					},
					data: {
						'guarantor_name': name,
						'guarantor_mobile': mobile,
						'guarantor_tconocerlo': tconocerlo,
						'guarantor_address': address,
						'user_id': user_id,
						'guarantor_photo_proof': photo_proof,
						'guarantor_id_proof': id_proof
					},
					cache: false,
				});
			}
			return false;
		});


		$('a.remove_img').click(function() {
			var id = $(this).attr('data-name');
			var thiss = $(this);
			var img_name = $('#' + id + '_hidden').val();
			var user_type = $('#' + id).attr('data-user-type');

			var strconfirm = confirm("Are you sure you want to delete?");
			if (strconfirm == true) {
				if (id == 'att_photo' || id == 'att_id' || id == 'att_id2') {
					var customer_id = $('input[type="hidden"][name="customer_id"]').val();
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
							customer_id: customer_id,
							field_name: field_name
						},
						cache: false
					});
				} else {
					$('.full_sreeen_overlay').show();
					$.ajax({
						url: '<?php echo site_url(); ?>/ajax/delete_images_callback_func',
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
			}
			return false;
		});

		$('#entry_date, #fe_emi, #fe_venc, #fe_nac').datepicker({
			autoclose: true,
			format: '<?php echo $default_date_format; ?>'
		});
		$("#fiador").on('change', function() {
			var id = $(this).attr('id');
			var type = $(this).attr('data-type');
			var thiss = $(this).val();

			if (thiss == "0") {
				$('#' + id + '_nombre').val('');
				$('#' + id + '_cedula').val('');
				$('#' + id + '_genero_list').val('');
				$('#' + id + '_celular').val('');
				$('#' + id + '_direccion').val('');
				$('#' + id + '_save_btn').show();
				return false;
			}
			$('.full_sreeen_overlay').show();
			$.ajax({
				url: '<?php echo site_url(); ?>ajax/fetch_fiador_details',
				type: 'POST',
				success: function(res) {
					if (res.fiador_detail == "") {
						$('#' + id + '_nombre').val('');
						$('#' + id + '_cedula').val('');
						$('#' + id + '_genero_list').val('');
						$('#' + id + '_celular').val('');
						$('#' + id + '_direccion').val('');
						
					} else {
						$('#' + id + '_save_btn').hide();
						$('#' + id + '_nombre').val(res.fiador_detail.nombres);
						$('#' + id + '_cedula').val(res.fiador_detail.cedula);
						$('#' + id + '_genero_list').val(res.fiador_detail.genero);
						$('#' + id + '_celular').val(res.fiador_detail.celular);
						$('#' + id + '_direccion').val(res.fiador_detail.direccion);
					}
					$('.full_sreeen_overlay').hide();
				},
				data: {
					'id': thiss
				},
				cache: false,
			});
		});
		$('#fiador_save_btn').on('click', function() {
			//$('#guarantor_1_save_btn, #guarantor_2_save_btn, #save_draft, #save_publish').attr('disabled','disabled');
			$('.full_sreeen_overlay').show();
			var id = $(this).attr('data-name');
			var nombre = $('#' + id + '_nombre').val();
			var cedula = $('#' + id + '_cedula').val();
			var genero = $('#' + id + '_genero_list').val();
			var celular = $('#' + id + '_celular').val();
			var direccion = $('#' + id + '_direccion').val();
			var user_id = $('#user_id').val();
			var thiss = $(this);
			//if (name == "" || mobile == "" || address == "" || photo_proof == "" || id_proof == "" || user_id == "") {
			if (nombre == "" || cedula == "" || genero == "" || user_id == "" || celular == "" || direccion == "") {
				$(this).parent().find('p#' + id + '_error_msg').show();
				$('.full_sreeen_overlay').hide();
			} else {
				$.ajax({
					url: '<?php echo site_url(); ?>ajax/add_fiador_callback_func',
					type: 'POST',
					success: function(res) {
						$('select#' + id).append('<option value="' + res.fiador_id + '" selected="selected">' + res.fiador_nombre + '</option>');

						//$('#' + id +" option[value="+ res.fiador_id +"]").attr("selected",true);
						//$('select[name="'+id +'"] option[value="'+ res.fiador_id +"]").prop("selected",true);
						$('#' + id +'').val(res.fiador_id);
						/*var rev_elem = $('select#' + id).attr('data-rev-elem');
						$('#' + rev_elem).append('<option value="' + res.guarantor_id + '">' + res.guarantor_name + '</option>');
						$('#' + rev_elem).find('option').removeAttr('disabled');
						$('#' + rev_elem).find('option[value=' + res.guarantor_id + ']').attr('disabled', 'disabled');*/
						thiss.parent().find('p#' + id + '_error_msg').hide();
						//$('#guarantor_1_save_btn, #guarantor_2_save_btn, #save_draft, #save_publish').removeAttr('disabled');
						thiss.hide();
						$('.full_sreeen_overlay').hide();
						alert('Datos del Fiador Agregado con Éxito.');
					},
					data: {
						'nombre': nombre,
						'cedula': cedula,
						'genero': genero,
						'celular': celular,
						'user_id': user_id,
						'direccion': direccion						
					},
					cache: false,
				});
			}
			return false;
		});

		//Eventos Cambio Select
		$("#identif_list, #otros_ingresos_list, #vivienda_list").on('change', function() {
			var id = $(this).attr('data-id');
			var type = $(this).attr('data-type');
			var thiss = $(this).val();
			if (id == "identificacion") {
				if (thiss == "Otro") {
					$("#otra_doc_ident").show();
				} else
					$("#otra_doc_ident").hide();
			}
			if (id == "otros_ingresos") {
				if (thiss == "Otros") {
					$("#esp_negocio").show();
				} else
					$("#esp_negocio").hide();
			}
			if (id == "vivienda_list") {
				if (thiss == "Alquilada") {
					$("#campo_tiempo_res").show();
					$("#campo_dueno").show();
				} else {
					$("#campo_tiempo_res").hide();
					$("#campo_dueno").hide();
				}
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

	$customer_name = $row->customer_name;
	$customer_mobile = $row->customer_mobile;
	$customer_address = $row->customer_address;
	$current_status = $row->current_status;
	$customer_photo_proof = $row->customer_photo_proof;
	$customer_id_proof = $row->customer_id_proof;
	$customer_id2_proof = $row->customer_id2_proof;
	$guarantor1 = $row->guarantor1;
	$guarantor2 = $row->guarantor2;
	$guarantor3 = $row->guarantor3;
	$customer_acc_no = $row->customer_acc_no;
	$membership_fee = $row->membership_fee;
	$entry_date = $myHelpers->global_lib->get_default_date('', $row->entry_date);

	//Codigo Nuevo
	
	$customer_ID = $row->customer_ID;
	$ciclo = $row->ciclo;

	$nacionalidad = $row->nacionalidad;
	$genero_list = $row->genero;
	$identif_list = $row->tipo_identificacion;
	$otra_identif = $row->otro_tipo_identif;
	$num_identif = $row->num_identificacion;
	$fe_emi = $myHelpers->global_lib->get_default_date('', $row->fecha_emision);
	$fe_venc = $myHelpers->global_lib->get_default_date('', $row->fe_vencimiento);
	$fe_nac = $myHelpers->global_lib->get_default_date('', $row->fe_nacimiento);
	$edad = $row->edad;
	$escol_list = $row->escolaridad;
	$profesion = $row->profesion;
	$oficio = $row->oficio;
	$e_civil_list = $row->estado_civil;
	$cel_tigo = $row->cel_tigo;
	$cel_claro = $row->cel_claro;
	$depart = $row->departamento;
	$municip = $row->municipio;
	$barrio = $row->barrio;
	$zona_list = $row->zona;
	$usuario_list = $row->asignado;
	$gestor = $row->gestor;
	$vivienda_list = $row->vivienda;
	$nom_dueno = $row->nom_dueno;
	$t_residir = $row->t_residir;
	$nom_conyuge = $row->nom_conyuge;
	$ape_conyuge = $row->ape_conyuge;
	$oficio_cony = $row->oficio_con;
	$salario_cony = $row->salario;
	$num_m_familia = $row->num_miembro_fami;
	$num_depe_solici = $row->num_dependen;
	$tipo_neg = $row->tipo_negocio;
	$act_econo_prim = $row->act_economica;
	$act_econo_sec = $row->act_secun_econo;
	$experiencia = $row->experiencia;
	$ori_fondo_neg = $row->origen_fondos;
	$t_operar = $row->tiempo_ope;
	$otros_ingresos_list = $row->otros_ingresos;
	$otrs_ingre = $row->otros_ingreso_recib;
	$venta_dia_list = $row->ingreso_x_dia;
	$dir_negocio = $row->direccion_neg;
	$monto_oingresos = $row->monto_oingresos;

	$i_buenos = $row->i_buenos;
	$i_regular = $row->i_regular;
	$i_bajos = $row->i_bajos;
	$d_bueno = $row->d_bueno;
	$i_promedio = $row->i_promedio;
	$fiador_id = $row->fiador;
	//Fin Codigo Nuevo
} else {
	$customer_name = "";
	$customer_mobile = "";
	$customer_address = "";
	$current_status = "Draft";
	$customer_photo_proof = "";
	$customer_id_proof = "";
	$customer_id2_proof = "";
	$guarantor1 = "";
	$guarantor2 = "";
	$guarantor3 = "";
	$customer_acc_no = "";
	$membership_fee = "";
	$entry_date = $myHelpers->global_lib->get_default_date('', time());

	//Codigo Nuevo
	$customer_ID = "";
	$nacionalidad = "";
	$genero_list = "";
	//$u_list = "";
	$identif_list = "";
	$otra_identif = "";
	$num_identif = "";
	$fe_emi = "";
	$fe_venc = "";
	$fe_nac = "";
	$edad = "";
	$escol_list = "";
	$profesion = "";
	$oficio = "";
	$e_civil_list = "";
	$cel_tigo = "";
	$cel_claro = "";
	$depart = "";
	$municip = "";
	$barrio = "";
	$zona_list = "";
	$usuario_list = "";
	$gestor = "";
	$vivienda_list = "";
	$nom_dueno = "";
	$t_residir = "";
	$nom_conyuge = "";
	$ape_conyuge = "";
	$oficio_cony = "";
	$salario_cony = "";
	$num_m_familia = "";
	$num_depe_solici = "";
	$tipo_neg = "";
	$act_econo_prim = "";
	$act_econo_sec = "";
	$experiencia = "";
	$ori_fondo_neg = "";
	$t_operar = "";
	$otros_ingresos_list = "";
	$otrs_ingre = "";
	$venta_dia_list = "";
	$dir_negocio = "";
	$monto_oingresos = "";

	$i_buenos = "";
	$i_regular = "";
	$i_bajos = "";
	$d_bueno = "";
	$i_promedio = "";
	$fiador_id = "";
	//Fin Codigo Nuevo
}

$result = $this->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor1");
if ($result->num_rows() > 0 && $guarantor1 != "") {
	foreach ($result->result() as $row) {
		$guarantor_1_name = $row->guarantor_name;
		$guarantor_1_mobile = $row->guarantor_mobile;
		$guarantor_1_tconocerlo = $row->guarantor_tconocerlo;
		$guarantor_1_address = $row->guarantor_address;
		$guarantor_1_photo_proof = $row->guarantor_photo_proof;
		$guarantor_1_id_proof = $row->guarantor_id_proof;
	}
} else {
	$guarantor_1_name = "";
	$guarantor_1_mobile = "";
	$guarantor_1_tconocerlo = "";
	$guarantor_1_address = "";
	$guarantor_1_photo_proof = "";
	$guarantor_1_id_proof = "";
}

$result = $this->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor2");
if ($result->num_rows() > 0 && $guarantor2 != "") {
	foreach ($result->result() as $row) {
		$guarantor_2_name = $row->guarantor_name;
		$guarantor_2_mobile = $row->guarantor_mobile;
		$guarantor_2_tconocerlo = $row->guarantor_tconocerlo;
		$guarantor_2_address = $row->guarantor_address;
		$guarantor_2_photo_proof = $row->guarantor_photo_proof;
		$guarantor_2_id_proof = $row->guarantor_id_proof;
	}
} else {
	$guarantor_2_name = "";
	$guarantor_2_mobile = "";
	$guarantor_2_tconocerlo = "";
	$guarantor_2_address = "";
	$guarantor_2_photo_proof = "";
	$guarantor_2_id_proof = "";
}

$result = $this->Common_model->commonQuery("select * from guarantors where guarantor_ID = $guarantor3");
if ($result->num_rows() > 0 && $guarantor3 != "") {
	foreach ($result->result() as $row) {
		$guarantor_3_name = $row->guarantor_name;
		$guarantor_3_mobile = $row->guarantor_mobile;
		$guarantor_3_tconocerlo = $row->guarantor_tconocerlo;
		$guarantor_3_address = $row->guarantor_address;
		$guarantor_3_photo_proof = $row->guarantor_photo_proof;
		$guarantor_3_id_proof = $row->guarantor_id_proof;
	}
} else {
	$guarantor_3_name = "";
	$guarantor_3_mobile = "";
	$guarantor_3_tconocerlo = "";
	$guarantor_3_address = "";
	$guarantor_3_photo_proof = "";
	$guarantor_3_id_proof = "";
}

$result = $this->Common_model->commonQuery("select * from fiadores where id_fiador = $fiador_id");
if ($result->num_rows() > 0 && $fiador_id != "") {
	foreach ($result->result() as $row) {		
		$nombre_f = $row->nombres;
		$cedula_f = $row->cedula;
		$genero_f = $row->genero;
		$celular_f = $row->celular;
		$direccion_f = $row->direccion;
		
	}
}else{
	$nombre_f = "";
	$cedula_f = "";
	$genero_f = "";
	$celular_f = "";
	$direccion_f = "";
		
}

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1><?php echo mlx_get_lang('Edit Customer'); ?> </h1>

	</section>

	<!-- Main content -->
	<section class="content">
		<!-- form start -->
		<!-- <form role="form">-->
		<?php
		$attributes = array('name' => 'add_form_post', 'class' => 'form');
		echo form_open_multipart('customer/edit', $attributes); ?>
		<input type="hidden" name="user_id" id="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">

		<!-- Datos de Control-->
		<div class="row">

			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"> Datos de Control</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-2">
								<div class="form-group">
									<label for="entry_date"><?php echo mlx_get_lang('Entry Date'); ?></label>
									<input type="text" class="form-control" name="entry_date" required="required" id="entry_date" placeholder="Enter Customer Enter Date" value="<?php echo $entry_date; ?>">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group">
									<label>Cod. Cliente</label>
									<input type="text" id="customer_ID" name="customer_ID" class="form-control" value="<?php  echo $customer_ID; ?>" readonly="readonly">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group">
									<label>No. Préstamo</label>
									<input type="text" id="noCuenta" name="noCuenta" class="form-control" value="<?php if (isset($customer_acc_no)) echo $customer_acc_no; ?>" readonly>
									<!--<span> <?php echo mlx_get_lang('Account No.'); ?> : </span> <?php if (isset($customer_acc_no)) echo $customer_acc_no; ?><br>
									<span> <?php echo mlx_get_lang('Current Status'); ?> : </span> <?php echo ucfirst($current_status); ?>-->
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group">
									<label>Ciclo</label>
									<input type="text" id="ciclo" name="ciclo" class="form-control" value="<?php  echo $ciclo; ?>" readonly="readonly">
								</div>
							</div>
							
							<div class="col-md-2">
								<label for="gestor">Promotor</label>
								<select class="form-control" style="width: 100%;" name="gestor" id="gestor" data-id="gestor" data-type="att">
									<option value="0"><?php echo mlx_get_lang('Escribe el nombre para buscar'); ?></option>
									<?php
									if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
										foreach ($usuarios_list->result() as $row) {
											if ($gestor==$row->user_id){$m="Selected";}else{$m="";}
											echo "<option value='".$row->user_id."' $m>$row->codigo $row->nombres</option>";											
										}
									}
									?>

								</select>
							</div>
							<div class="col-md-2">
								<label for="usuario_list">Asignar Gestor</label>
								<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
									<option value="0"><?php echo mlx_get_lang('Escribe el nombre para buscar'); ?></option>
									<?php
									if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
										foreach ($usuarios_list->result() as $row) {
											if ($usuario_list==$row->user_id){$m="Selected";}else{$m="";}
											echo "<option value='".$row->user_id."' $m>$row->codigo $row->nombres</option>";											
										}
									}
									?>

								</select>
							</div>
							<div class="col-md-3" style="display: none;">
								<div class="form-group">
									<label for="tcliente_list">Tipo de Cliente</label>
									<select class="form-control " style="width: 100%;" name="tcliente_list" id="tcliente_list" data-id="tcliente_list" data-type="att" required="required" readonly>
										<option value="Recurrente">Recurrente</option>
										<option value="Nuevo">Nuevo</option>
									</select>
								</div>
							</div>
						</div>

					</div>

				</div><!-- /.box -->
			</div><!-- end col-md-4-->
		</div>
		<!-- Fin Datos de Control -->

		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Datos del Solicitante'); ?></h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="CustomerName">Nombre Completo</label>
									<input type="text" class="form-control" required="required" name="CustomerName" id="CustomerName" placeholder="Ingresar Nombre Completo" value="<?php echo $customer_name; ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="nacionalidad">Nacionalidad</label>
									<input type="text" class="form-control" required="require" name="nacionalidad" id="nacionalidad" placeholder="Nacionalidad" value="<?php echo $nacionalidad; ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="genero">Genero</label>
									<select class="form-control " required="require" style="width: 100%;" name="genero_list" id="genero_list" data-id="genero" data-type="att">
										<option value="0">Selecionar Genero</option>
										<option value="Masculino" <?php if ($genero_list == 'Masculino') { echo 'selected'; } ?>>Masculino</option>
										<option value="Femenino" <?php if ($genero_list == 'Femenino') { echo 'selected';} ?>>Femenino</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="CustomerMobile"><?php echo mlx_get_lang('Tel. o Celular'); ?></label>
									<input type="text" class="form-control" required="required" id="CustomerMobile" name="CustomerMobile" placeholder="Ingresar Tel. o Celular" value="<?php echo $customer_mobile; ?>">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="priNom">Tipo de Identificacion</label>
									<select class="form-control " style="width: 100%;" required="require" name="identif_list" id="identif_list" data-id="identificacion" data-type="att">
										<option value="0">Seleccionar...</option>
										<option value="Cedula" <?php if ($identif_list == 'Cedula') {
																	echo 'selected';
																} ?>>Cedula</option>
										<option value="Pasaporte" <?php if ($identif_list == 'Pasaporte') {
																		echo 'selected';
																	} ?>>Pasaporte</option>
										<option value="Cedula de Residencia" <?php if ($identif_list == 'Cedula de Residencia') {
																					echo 'selected';
																				} ?>>Cedula de Residencia</option>
										<option value="Otro" <?php if ($identif_list == 'Otro') {
																	echo 'selected';
																} ?>>Otro</option>
									</select>
								</div>
							</div>
							<div class="col-md-3" id="otra_doc_ident" hidden>
								<div class="form-group">
									<label for="otra_identif">Espefique Identificacion</label>
									<input type="text" class="form-control" name="otra_identif" id="otra_identif" placeholder="Ingrese tipo de identificacion" value="<?php echo $otra_identif ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="numero_id">Numero de ID</label>
									<input type="text" class="form-control" required="require" name="num_identif" id="num_identif" placeholder="Numero de Identificion" value="<?php echo $num_identif ?>">
									<input type="hidden" class="form-control" name="num_identif_prin" id="num_identif_prin" value="<?php echo $num_identif ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="emision">Fecha Emision</label>
									<input type="text" class="form-control" value="<?php echo $fe_emi; ?>" required="required" name="fe_emi" id="fe_emi" placeholder="Fecha de Emision">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="num_rec">Fecha Vencimiento</label>
									<input type="text" class="form-control" value="<?php echo $fe_venc; ?>" name="fe_venc" id="fe_venc" placeholder="Fecha de Vencimiento">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="f_nac">Fecha Nacimiento</label>
									<input type="text" class="form-control" value="<?php echo $fe_nac; ?>" name="fe_nac" id="fe_nac" placeholder="Fecha de Nacimiento">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="edad">Edad</label>
									<input type="text" class="form-control" name="edad" id="edad" placeholder="Edad" value="<?php echo $edad; ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="escol">Escolaridad</label>
									<select class="form-control " style="width: 100%;" name="escol_list" id="escol_list" data-id="escol" data-type="att">
										<option value="0">Selecionar Escolaridad</option>
										<option value="Primaria" <?php if ($escol_list == 'Primaria') {
																		echo 'selected';
																	} ?>>Primaria</option>
										<option value="Bachillerato" <?php if ($escol_list == 'Bachillerato') {
																			echo 'selected';
																		} ?>>Bachillerato</option>
										<option value="Universidad" <?php if ($escol_list == 'Universidad') {
																		echo 'selected';
																	} ?>>Universidad</option>
										<option value="Superior" <?php if ($escol_list == 'Superior') {
																		echo 'selected';
																	} ?>>Superior</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="profesion">Profesion</label>
									<input type="text" class="form-control" id="profesion" name="profesion" placeholder="Profesion" value="<?php echo $profesion; ?>">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="oficio">Oficio</label>
									<input type="text" class="form-control" id="oficio" name="oficio" placeholder="Oficio" value="<?php echo $oficio; ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="e_civil">Estado Civil</label>
									<select class="form-control " style="width: 100%;" name="e_civil_list" id="e_civil_list" data-id="e_civil" data-type="att">
										<option value="0">Selecionar Estado Civil</option>
										<option value="Soltero" <?php if ($e_civil_list == 'Soltero') {
																	echo 'selected';
																} ?>>Soltero</option>
										<option value="Viudo" <?php if ($e_civil_list == 'Viudo') {
																	echo 'selected';
																} ?>>Viudo</option>
										<option value="Union Libre" <?php if ($e_civil_list == 'Union Libre') {
																		echo 'selected';
																	} ?>>Union Libre</option>
										<option value="Casado" <?php if ($e_civil_list == 'Casado') {
																	echo 'selected';
																} ?>>Casado(a)</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="cel_tigo">Celular Tigo</label>
									<input type="text" class="form-control" id="cel_tigo" name="cel_tigo" placeholder="Celular Tigo" value="<?php echo $cel_tigo; ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="cel_Claro">Celular Claro</label>
									<input type="text" class="form-control" id="cel_claro" name="cel_claro" placeholder="Celular Claro" value="<?php echo $cel_claro; ?>">
								</div>
							</div>
						</div>
						<div class="row" hidden>
							<div class="col-md-6">
								<div class="form-group">
									<label for="membership_fee"><?php echo mlx_get_lang('Membership Fee'); ?></label>
									<input type="number" class="form-control" min="0" step="1" required="required" id="membership_fee" name="membership_fee" placeholder="Enter Membership Fee " value="<?php echo $membership_fee; ?>">
								</div>
							</div>
						</div>

					</div>

				</div><!-- /.box -->

				<!-- Datos del Domicilio-->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos del Domicilio</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="departamento">Departamento</label>
									<input type="text" class="form-control" id="depart" name="depart" placeholder="Departamento" value="<?php echo $depart ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="Municipio">Municipio</label>
									<input type="text" class="form-control" id="municip" name="municip" placeholder="Municipio" value="<?php echo $municip ?>">

								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Barrio</label>
									<input type="text" class="form-control" id="barrio" name="barrio" placeholder="Barrio" value="<?php echo $barrio ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorMobile">Zona</label>
									<select class="form-control " style="width: 100%;" name="zona_list" id="zona_list" data-id="zona" data-type="att">
										<option value="0">Selecionar Zona</option>
										<option value="Urbana" <?php if ($zona_list == 'Urbana') {
																	echo 'selected';
																} ?>>Urbana</option>
										<option value="Rural" <?php if ($zona_list == 'Rural') {
																	echo 'selected';
																} ?>>Rural</option>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label>Tipo de Vivienda</label>
									<select class="form-control " style="width: 100%;" name="vivienda_list" id="vivienda_list" data-id="vivienda_list" data-type="att">
										<option value="0">Selecionar</option>
										<option value="Propia" <?php if ($vivienda_list == 'Propia') {
																	echo 'selected';
																} ?>>Propia</option>
										<option value="Familiar" <?php if ($vivienda_list == 'Familiar') {
																		echo 'selected';
																	} ?>>Familiar</option>
										<option value="Alquilada" <?php if ($vivienda_list == 'Alquilada') {
																		echo 'selected';
																	} ?>>Alquilada</option>
									</select>
								</div>
							</div>
							<div class="col-md-3" id="campo_dueno" hidden>
								<div class="form-group">
									<label for="GuarantorName">Nombre del dueño</label>
									<input type="text" class="form-control" id="nom_dueno" name="nom_dueno" placeholder="Nombre del dueño de la vivienda" value="<?php echo $nom_dueno ?>">
								</div>
							</div>
							<div class="col-md-3" id="campo_tiempo_res" hidden>
								<div class="form-group">
									<label for="GuarantorName">Tiempo de Residir</label>
									<input type="text" class="form-control" id="t_residir" name="t_residir" placeholder="Tiempo de residir" value="<?php echo $t_residir ?>">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="CustomerAddress"><?php echo mlx_get_lang('Customer Address'); ?></label>
									<textarea class="form-control" rows="3" id="CustomerAddress" name="CustomerAddress" placeholder="Enter Address of Customer"><?php echo $customer_address; ?></textarea>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Fin Datos del Domicilio-->
				<!-- Datos de Familia o Conyuge-->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos de la Familia o Conyugue</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="nombres">Nombres del Conyuge</label>
									<input type="text" class="form-control" id="nom_conyuge" name="nom_conyuge" placeholder="Nombres del Conyuge" value="<?php echo $nom_conyuge ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Apellidos del Conyuge</label>
									<input type="text" class="form-control" id="ape_conyuge" name="ape_conyuge" placeholder="Apellidos del Conyuge" value="<?php echo $ape_conyuge ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorMobile">Oficio</label>
									<input type="text" class="form-control" id="oficio_cony" name="oficio_cony" placeholder="Oficio" value="<?php echo $oficio_cony ?>">

								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Monto de Salario</label>
									<input type="text" class="form-control" id="salario_cony" name="salario_co" placeholder="Monto de Salario" value="<?php echo $salario_cony ?>">
								</div>
							</div>
							<!--Fin datos fami -->
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorAddress">No. de miembros de la familia</label>
									<input class="form-control" rows="3" id="num_m_familia" name="num_m_familia" placeholder="No de miembros" value="<?php echo $num_m_familia ?>">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Cuantos dependen del solicitante</label>
									<input type="text" class="form-control" id="num_depe_solici" name="num_depe_solici" placeholder="Cuantos dependen del solicitante" value="<?php echo $num_depe_solici ?>">
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Fin Dato de Familia o Conyugue-->
				<!-- Datos del Negocio-->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos del Negocio</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Tipo de Negocio</label>
											<select class="form-control " style="width: 100%;" name="tipo_neg" id="tipo_neg" data-id="zona" data-type="att">
												<option value="0">Selecionar tipo de negocio</option>
												<option value="Fijo" <?php if ($tipo_neg == 'Fijo') {
																			echo 'selected';
																		} ?>>Fijo</option>
												<option value="Ambulante" <?php if ($tipo_neg == 'Ambulante') {
																				echo 'selected';
																			} ?>>Ambulante</option>
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorMobile">Actividad Economica Primaria</label>
											<input type="text" class="form-control" id="act_econo_prim" name="act_econo_prim" placeholder="Actividad Primaria" value="<?php echo $act_econo_prim ?>">

										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Actividad Secundaria</label>
											<input type="text" class="form-control" id="act_econo_sec" name="act_econo_sec" placeholder="Actividad Secundaria" value="<?php echo $act_econo_sec ?>">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Experiencia</label>
											<input type="text" class="form-control" id="experiencia" name="experiencia" placeholder="Experiencia" value="<?php echo $experiencia ?>">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Fondos de Origen de Neg.?</label>
											<input type="text" class="form-control" id="ori_fondo_neg" name="ori_fondo_neg" placeholder="Origen de los 	fondos del negocio" value="<?php echo $ori_fondo_neg ?>">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Tiempo de operar</label>
											<input type="text" class="form-control" id="t_operar" name="t_operar" placeholder="Tiempo de operar" value="<?php echo $t_operar ?>">
										</div>
									</div>

									<div class="col-md-6" hidden>

										<div class="form-group">

											<select class="form-control " style="width: 100%;" name="venta_dia_list" id="venta_dia_list" data-id="zona" data-type="att">
												<option value="0">Selecionar ventas por dia </option>
												<option value="Buenos">Buenos</option>
												<option value="Regular">Regular</option>
												<option value="Bajo">Bajo</option>
												<option value="Promedio">Promedio</option>
												<option value="Dia bueno">Dia bueno</option>

											</select>
										</div>
									</div>
								</div>

							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-12">
										<!-- Datos del Negocio -->
										<div style="border: solid 1px;border-radius: 15px;">
											<div class="box-header with-border">
												<h3 class="box-title">Ingresos por Ventas por Días</h3>
											</div><!-- /.box-header -->
											<div class="box-body">
												<div class="row">

													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Buenos</label>
															<input type="text" class="form-control" id="i_buenos" name="i_buenos" value="<?php echo $i_buenos ?>">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Regular</label>
															<input type="text" class="form-control" id="i_regular" name="i_regular" value="<?php echo $i_regular ?>">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Bajos</label>
															<input type="text" class="form-control" id="i_bajos" name="i_bajos" value="<?php echo $i_bajos ?>">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Promedio</label>
															<input type="text" class="form-control" id="i_promedio" name="i_promedio" value="<?php echo $i_promedio ?>">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Día Bueno</label>
															<input type="text" class="form-control" id="d_bueno" name="d_bueno" placeholder="Lunes - Domingo" value="<?php echo $d_bueno ?>">
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>


						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="GuarantorAddress">Direccion del Negocio</label>
									<textarea class="form-control" rows="3" id="dir_negocio" name="dir_negocio" placeholder="Ingrese direccion del Negocio"><?php echo $dir_negocio ?></textarea>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorMobile">Otros Ingresos</label>
									<select class="form-control " style="width: 100%;" name="otros_ingresos_list" id="otros_ingresos_list" data-id="otros_ingresos" data-type="att">
										<option value="0">Selecionar otros ingresos</option>
										<option value="Salarios" <?php if ($otros_ingresos_list == 'Salarios') {
																		echo 'selected';
																	} ?>>Salarios</option>
										<option value="Remesas" <?php if ($otros_ingresos_list == 'Remesas') {
																	echo 'selected';
																} ?>>Remesas</option>
										<option value="Pensiones" <?php if ($otros_ingresos_list == 'Pensiones') {
																		echo 'selected';
																	} ?>>Pensiones</option>
										<option value="Alquiler" <?php if ($otros_ingresos_list == 'Alquiler') {
																		echo 'selected';
																	} ?>>Alquiler</option>
										<option value="Ninguno" <?php if ($otros_ingresos_list == 'Ninguno') {
																	echo 'selected';
																} ?>>Ninguno</option>
										<option value="Otros" <?php if ($otros_ingresos_list == 'Otros') {
																	echo 'selected';
																} ?>>Otros</option>
									</select>
								</div>
							</div>
							<div class="col-md-3" id="esp_negocio" hidden>
								<div class="form-group">
									<label for="GuarantorAddress">Especifique</label>
									<input class="form-control" rows="3" id="otrs_ingre" name="otrs_ingre" placeholder="Especifique que otros ingresos recibe" value="<?php echo $otrs_ingre ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Monto Otros Ingresos</label>
									<input type="text" class="form-control" id="monto_oingresos" name="monto_oingresos" value="<?php echo $monto_oingresos ?>">
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Fin Datos del Negocio -->
				<!-- Documentos Adjunto-->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Documentos Adjuntos</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">

							<div class="col-md-4">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Foto'); ?></label>
									<label class="custom-file-upload" <?php if (isset($customer_photo_proof) && !empty($customer_photo_proof)) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="att_photo" name="attachments" data-type="photo" data-user-type="customer" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_photo_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($customer_photo_proof) && !empty($customer_photo_proof)) { ?>
										<a id="att_photo_link" href="<?php echo base_url() . 'uploads/customer/' . $customer_photo_proof; ?>" download="<?php echo $customer_photo_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/customer/' . $customer_photo_proof; ?>">
										</a>
										<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#"><i class="fa fa-remove"></i></a>
									<?php } else { ?>
										<a id="att_photo_link" href="" download="" style="display:none;">
											<img src="">
										</a>
										<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<?php } ?>
									<input type="hidden" name="customer_photo_proof" value="<?php echo $customer_photo_proof; ?>" id="att_photo_hidden">

								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Documento de Identidad'); ?></label>
									<label class="custom-file-upload" <?php if (isset($customer_id_proof) && !empty($customer_id_proof)) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="att_id" name="attachments" data-type="id" data-user-type="customer" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_id_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($customer_id_proof) && !empty($customer_id_proof)) { ?>
										<a id="att_id_link" href="<?php echo base_url() . 'uploads/customer/' . $customer_id_proof; ?>" download="<?php echo $customer_id_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/customer/' . $customer_id_proof; ?>">
										</a>
										<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#"><i class="fa fa-remove"></i></a>
									<?php } else { ?>
										<a id="att_id_link" href="" download="" style="display:none;">
											<img src="">
										</a>
										<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<?php } ?>
									<input type="hidden" name="customer_id_proof" value="<?php echo $customer_id_proof; ?>" id="att_id_hidden">

								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Otro Documento'); ?></label>
									<label class="custom-file-upload" <?php if (isset($customer_id2_proof) && !empty($customer_id2_proof)) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="att_id2" name="attachments" data-type="id2" data-user-type="customer" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_id2_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($customer_id2_proof) && !empty($customer_id2_proof)) { ?>
										<a id="att_id2_link" href="<?php echo base_url() . 'uploads/customer/' . $customer_id2_proof; ?>" download="<?php echo $customer_id2_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/customer/' . $customer_id2_proof; ?>">
										</a>
										<a class="remove_img" id="att_id2_remove_img" title="Remove Image" data-name="att_id2" href="#"><i class="fa fa-remove"></i></a>
									<?php } else { ?>
										<a id="att_id2_link" href="" download="" style="display:none;">
											<img src="">
										</a>
										<a class="remove_img" id="att_id2_remove_img" title="Remove Image" data-name="att_id2" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<?php } ?>
									<input type="hidden" name="customer_id2_proof" value="<?php echo $customer_id2_proof; ?>" id="att_id2_hidden">

								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Fin Documento Adjunto-->

			</div><!-- end col-md-12-->

		</div><!-- end row-->

		<div class="row">
			<div class="col-md-6">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Referencia No. 1'); ?></h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->

					<div class="box-body">
						<div class="form-group col-md-12">
							<label><?php echo mlx_get_lang('Seleccionar Referencia'); ?></label>
							<select class="form-control " style="width: 100%;" name="guarantor_1" id="guarantor_1" data-rev-elem="guarantor_2,guarantor_3">
								<option value="0"><?php echo mlx_get_lang('Seleccionar...'); ?></option>
								<?php
								if (isset($guarantors_list) && $guarantors_list->num_rows() > 0) {
									foreach ($guarantors_list->result() as $row) {
										echo "<option value='" . $myHelpers->EncryptClientId($row->guarantor_ID) . "'";
										if ($guarantor1 == $row->guarantor_ID)
											echo ' selected="selected" ';
										else if ($guarantor2 == $row->guarantor_ID)
											echo ' disabled="disabled" ';
										else if ($guarantor3 == $row->guarantor_ID)
											echo ' disabled="disabled" ';
										echo ">$row->guarantor_name</option>";
									}
								}
								?>

							</select>
						</div><!-- /.form-group -->

						<div class="form-group col-md-6">
							<label for="GuarantorName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
							<input type="text" class="form-control" id="guarantor_1_name" placeholder="Ingresar Nombre Completo" value="<?php echo $guarantor_1_name; ?>">
						</div>

						<div class="form-group col-md-3">
							<label for="GuarantorMobile"><?php echo mlx_get_lang('Celular'); ?></label>
							<input type="text" class="form-control" id="guarantor_1_mobile" name="GuarantorMobile" placeholder="Ej.88888888" value="<?php echo $guarantor_1_mobile; ?>">

						</div>
						<div class="form-group col-md-3">
							<label for="GuarantorTconocerlo">T. Conocerlo</label>
							<input type="text" class="form-control" id="guarantor_1_tconocerlo" name="GuarantorTconocerlo" placeholder="Ej. 5 (años)" value="<?php echo $guarantor_1_tconocerlo; ?>">

						</div>

						<div class="form-group col-md-12">
							<label for="GuarantorAddress"><?php echo mlx_get_lang('Dirección'); ?></label>
							<textarea class="form-control" rows="3" id="guarantor_1_address" name="GuarantorAddress" placeholder="Ingresar Dirección"><?php echo $guarantor_1_address; ?></textarea>
						</div>



						<div class="row" hidden>
							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Foto'); ?></label>
									<label class="custom-file-upload" <?php if ((isset($guarantor_1_photo_proof) && !empty($guarantor_1_photo_proof))) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="guarantor_1_photo" name="attachments" data-type="photo" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_1_photo_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_1_photo_proof) && !empty($guarantor_1_photo_proof)) { ?>
										<a id="guarantor_1_photo_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_1_photo_proof; ?>" download="<?php echo $guarantor_1_photo_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_1_photo_proof; ?>">
										</a>

									<?php } else { ?>
										<a id="guarantor_1_photo_link" href="" download="" style="display:none;">
											<img src="">
										</a>

									<?php } ?>
									<a class="remove_img" id="guarantor_1_photo_remove_img" data-name="guarantor_1_photo" title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_1_photo_proof" value="<?php echo $guarantor_1_photo_proof; ?>" id="guarantor_1_photo_hidden">
									<!--<p class="help-block">Attach Recent Photo</p>-->
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Doc. de Identidad'); ?></label>
									<label class="custom-file-upload" <?php if ((isset($guarantor_1_id_proof) && !empty($guarantor_1_id_proof))) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="guarantor_1_id" name="attachments" data-type="id" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_1_id_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_1_id_proof) && !empty($guarantor_1_id_proof)) { ?>
										<a id="guarantor_1_id_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_1_id_proof; ?>" download="<?php echo $guarantor_1_id_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_1_id_proof; ?>">
										</a>

									<?php } else { ?>
										<a id="guarantor_1_id_link" href="" download="" style="display:none;">
											<img src="">
										</a>

									<?php } ?>
									<a class="remove_img" id="guarantor_1_id_remove_img" data-name="guarantor_1_id" title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_1_id_proof" value="<?php echo $guarantor_1_id_proof; ?>" id="guarantor_1_id_hidden">
									<!-- <p class="help-block">Attach Updated ID Proof</p>-->
								</div>
							</div>
						</div>

						<div class="form-group">
							<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_1_error_msg"><?php echo mlx_get_lang('Porfavor llenar todos los campos.'); ?></p>
							<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_1_success_msg"><?php echo mlx_get_lang('Referencia Agregada con Éxito.'); ?></p>
							<button class="btn btn-primary pull-right" type="button" name="guarantor_1_save_btn" id="guarantor_1_save_btn" data-name="guarantor_1" style="<?php if (isset($guarantor1) && $guarantor1 != "0") echo 'display:none;'; ?>"><?php echo mlx_get_lang('Save'); ?></button>
						</div>



					</div><!-- /.box-body -->
				</div><!-- /.box-default -->
			</div>

			<div class="col-md-6">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Rerencia No. 2'); ?></h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
							<!--<button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>-->
						</div>
					</div><!-- /.box-header -->
					<div class="box-body">



						<div class="form-group col-md-12">
							<label><?php echo mlx_get_lang('Seleccionar Referencia'); ?></label>
							<select class="form-control " style="width: 100%;" name="guarantor_2" id="guarantor_2" data-rev-elem="guarantor_1,guarantor_3">
								<option value="0"><?php echo mlx_get_lang('Seleccionar...'); ?></option>
								<?php
								if (isset($guarantors_list) && $guarantors_list->num_rows() > 0) {
									foreach ($guarantors_list->result() as $row) {
										echo "<option value='" . $myHelpers->EncryptClientId($row->guarantor_ID) . "'";
										if ($guarantor2 == $row->guarantor_ID)
											echo ' selected="selected" ';
										else if ($guarantor1 == $row->guarantor_ID)
											echo ' disabled="disabled" ';
										else if ($guarantor3 == $row->guarantor_ID)
											echo ' disabled="disabled" ';
										echo ">$row->guarantor_name</option>";
									}
								}
								?>
							</select>
						</div><!-- /.form-group -->

						<div class="form-group col-md-6">
							<label for="GuarantorName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
							<input type="text" class="form-control" id="guarantor_2_name" placeholder="Ingresar Nombre Completo" value="<?php echo $guarantor_2_name; ?>">
						</div>

						<div class="form-group col-md-3">
							<label for="GuarantorMobile"><?php echo mlx_get_lang('Celular'); ?></label>
							<input type="text" class="form-control" id="guarantor_2_mobile" name="GuarantorMobile" placeholder="Ej. 88888888" value="<?php echo $guarantor_2_mobile; ?>">

						</div>
						<div class="form-group col-md-3">
							<label for="GuarantorTconocerlo">T. Conocerlo</label>
							<input type="text" class="form-control" id="guarantor_2_tconocerlo" name="GuarantorTconocerlo" placeholder="Ej. 5 (años)" value="<?php echo $guarantor_2_tconocerlo; ?>">
						</div>

						<div class="form-group col-md-12">
							<label for="GuarantorAddress"><?php echo mlx_get_lang('Dirección'); ?></label>
							<textarea class="form-control" rows="3" id="guarantor_2_address" name="GuarantorAddress" placeholder="Ingresar Dirección"><?php echo $guarantor_2_address; ?></textarea>
						</div>

						<div class="row" hidden>
							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Foto'); ?></label>
									<label class="custom-file-upload" <?php if ((isset($guarantor_2_photo_proof) && !empty($guarantor_2_photo_proof))) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="guarantor_2_photo" name="attachments" data-type="photo" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_2_photo_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_2_photo_proof) && !empty($guarantor_2_photo_proof)) { ?>
										<a id="guarantor_2_photo_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_2_photo_proof; ?>" download="<?php echo $guarantor_2_photo_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_2_photo_proof; ?>">
										</a>

									<?php } else { ?>
										<a id="guarantor_2_photo_link" href="" download="" style="display:none;">
											<img src="">
										</a>

									<?php } ?>
									<a class="remove_img" id="guarantor_2_photo_remove_img" data-name="guarantor_2_photo" title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_2_photo_proof" value="<?php echo $guarantor_2_photo_proof; ?>" id="guarantor_2_photo_hidden">
									<!--<p class="help-block">Attach Recent Photo</p>-->
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Doc. de Identidad'); ?></label>
									<label class="custom-file-upload" <?php if ((isset($guarantor_2_id_proof) && !empty($guarantor_2_id_proof))) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="guarantor_2_id" name="attachments" data-type="id" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_2_id_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_2_id_proof) && !empty($guarantor_2_id_proof)) { ?>
										<a id="guarantor_2_id_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_2_id_proof; ?>" download="<?php echo $guarantor_2_id_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_2_id_proof; ?>">
										</a>

									<?php } else { ?>
										<a id="guarantor_2_id_link" href="" download="" style="display:none;">
											<img src="">
										</a>

									<?php } ?>
									<a class="remove_img" id="guarantor_2_id_remove_img" data-name="guarantor_2_id" title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_2_id_proof" value="<?php echo $guarantor_2_id_proof; ?>" id="guarantor_2_id_hidden">
									<!-- <p class="help-block">Attach Updated ID Proof</p>-->
								</div>
							</div>
						</div>

						<div class="form-group">
							<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_2_error_msg"><?php echo mlx_get_lang('Porfavor llenar todos los campos.'); ?></p>
							<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_2_success_msg"><?php echo mlx_get_lang('Referencia Agregada con Éxito.'); ?></p>
							<button class="btn btn-primary pull-right" type="button" name="guarantor_2_save_btn" id="guarantor_2_save_btn" data-name="guarantor_2" style="<?php if (isset($guarantor2) && $guarantor2 != "0") echo 'display:none;'; ?>"><?php echo mlx_get_lang('Save'); ?></button>
						</div>



					</div><!-- /.box-body -->
				</div><!-- /.box-default -->
			</div>

			<div class="col-md-4" hidden>
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Referencia No. 3'); ?></h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
						</div>
					</div>
					<div class="box-body">



						<div class="form-group">
							<label><?php echo mlx_get_lang('Seleccionar Referencia'); ?></label>
							<select class="form-control " style="width: 100%;" name="guarantor_3" id="guarantor_3" data-rev-elem="guarantor_1,guarantor_2">
								<option value="0"><?php echo mlx_get_lang('Seleccionar...'); ?></option>
								<?php
								if (isset($guarantors_list) && $guarantors_list->num_rows() > 0) {
									foreach ($guarantors_list->result() as $row) {
										echo "<option value='" . $myHelpers->EncryptClientId($row->guarantor_ID) . "'";
										if ($guarantor3 == $row->guarantor_ID)
											echo ' selected="selected" ';
										else if ($guarantor1 == $row->guarantor_ID)
											echo ' disabled="disabled" ';
										else if ($guarantor2 == $row->guarantor_ID)
											echo ' disabled="disabled" ';
										echo ">$row->guarantor_name</option>";
									}
								}
								?>
							</select>
						</div><!-- /.form-group -->

						<div class="form-group">
							<label for="GuarantorName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
							<input type="text" class="form-control" id="guarantor_3_name" placeholder="Ingresar Nombre Completo" value="<?php echo $guarantor_3_name; ?>">
						</div>

						<div class="form-group">
							<label for="GuarantorMobile"><?php echo mlx_get_lang('No. Cel o Tel.'); ?></label>
							<input type="text" class="form-control" id="guarantor_3_mobile" name="GuarantorMobile" placeholder="Ingresar Cel o Tel." value="<?php echo $guarantor_3_mobile; ?>">

						</div>

						<div class="form-group">
							<label for="GuarantorAddress"><?php echo mlx_get_lang('Dirección'); ?></label>
							<textarea class="form-control" rows="3" id="guarantor_3_address" name="GuarantorAddress" placeholder="Ingresar Dirección"><?php echo $guarantor_3_address; ?></textarea>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Foto'); ?></label>
									<label class="custom-file-upload" <?php if ((isset($guarantor_3_photo_proof) && !empty($guarantor_3_photo_proof))) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="guarantor_3_photo" name="attachments" data-type="photo" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_3_photo_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_3_photo_proof) && !empty($guarantor_3_photo_proof)) { ?>
										<a id="guarantor_3_photo_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_3_photo_proof; ?>" download="<?php echo $guarantor_3_photo_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_3_photo_proof; ?>">
										</a>

									<?php } else { ?>
										<a id="guarantor_3_photo_link" href="" download="" style="display:none;">
											<img src="">
										</a>

									<?php } ?>
									<a class="remove_img" id="guarantor_3_photo_remove_img" data-name="guarantor_3_photo" title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_3_photo_proof" value="<?php echo $guarantor_3_photo_proof; ?>" id="guarantor_3_photo_hidden">
									<!--<p class="help-block">Attach Recent Photo</p>-->
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Doc. de Identidad'); ?></label>
									<label class="custom-file-upload" <?php if ((isset($guarantor_3_id_proof) && !empty($guarantor_3_id_proof))) {
																			echo 'style="display:none;"';
																		} ?>>
										<input type="file" accept="image/*" id="guarantor_3_id" name="attachments" data-type="id" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_3_id_progress" value="0" max="100" style="display:none;"></progress>
									<?php if (isset($guarantor_3_id_proof) && !empty($guarantor_3_id_proof)) { ?>
										<a id="guarantor_3_id_link" href="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_3_id_proof; ?>" download="<?php echo $guarantor_3_id_proof; ?>" style="">
											<img src="<?php echo base_url() . 'uploads/guarantor/' . $guarantor_3_id_proof; ?>">
										</a>

									<?php } else { ?>
										<a id="guarantor_3_id_link" href="" download="" style="display:none;">
											<img src="">
										</a>

									<?php } ?>
									<a class="remove_img" id="guarantor_3_id_remove_img" data-name="guarantor_3_id" title="Remove Image" href="#" style="display:none;"></><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_3_id_proof" value="<?php echo $guarantor_3_id_proof; ?>" id="guarantor_3_id_hidden">
									<!-- <p class="help-block">Attach Updated ID Proof</p>-->
								</div>
							</div>
						</div>

						<div class="form-group">
							<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_3_error_msg"><?php echo mlx_get_lang('Por favor llenar todos los campos.'); ?></p>
							<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_3_success_msg"><?php echo mlx_get_lang('Referencia Agregada con Éxito.'); ?></p>
							<button class="btn btn-primary pull-right" type="button" name="guarantor_3_save_btn" id="guarantor_3_save_btn" data-name="guarantor_3" style="<?php if (isset($guarantor3) && $guarantor3 != "0") echo 'display:none;'; ?>"><?php echo mlx_get_lang('Save'); ?></button>
						</div>



					</div><!-- /.box-body -->
				</div><!-- /.box-default -->
			</div>
			<!-- Datos del fiador -->
		
			<div class="col-md-12">				
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos del Fiador</h3>
					</div><!-- /.box-header -->		
					<div class="box-body">
						<div class="form-group col-md-12">
							<label><?php echo mlx_get_lang('Seleccionar Fiador'); ?></label>
							<select class="form-control select2" style="width: 100%;" name="fiador" id="fiador" data-rev-elem="fiador">
								<option value="0"><?php echo mlx_get_lang('Seleccionar...'); ?></option>								
								<?php
								if (isset($fiadores_list) && $fiadores_list->num_rows() > 0) {
									foreach ($fiadores_list->result() as $row) {
										echo "<option value='" . $myHelpers->EncryptClientId($row->id_fiador) . "'";
										if ($fiador_id == $row->id_fiador)
											echo ' selected="selected" ';										
										echo ">$row->nombres</option>";
									}
								}
								?>

							</select>
						</div><!-- /.form-group -->

						<div class="form-group col-md-4">
							<label for="FiadorName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
							<input type="text" class="form-control" id="fiador_nombre" placeholder="Ingresar Nombres y Apellidos " value="<?php echo $nombre_f; ?>">
						</div>
						<div class="form-group col-md-3">
							<label for="CedulaFiador">Cedula</label>
							<input type="text" class="form-control" id="fiador_cedula" name="fiador_cedula" placeholder="Num. de Identificaciòn" value="<?php echo $cedula_f; ?>">
						</div>
						<div class="form-group col-md-3">
								<div class="form-group">
									<label for="genero">Genero</label>
									<select class="form-control " style="width: 100%;" name="genero_list" id="fiador_genero_list" data-id="genero_fiador_list" data-type="att">
										<option value="No definido">Selecionar Genero</option>
										<option value="Masculino" <?php if ($genero_f == 'Masculino') {
																		echo 'selected';
																	} ?>>Masculino</option>
										<option value="Femenino" <?php if ($genero_f == 'Femenino') {
																		echo 'selected';
																	} ?>>Femenino</option>
									</select>
								</div>
							</div>
						<div class="form-group col-md-2">
							<label for="CelularFiador"><?php echo mlx_get_lang('Celular'); ?></label>
							<input type="text" class="form-control" id="fiador_celular" name="fiador_celular" placeholder="Ej. 88888888" value="<?php echo $celular_f; ?>">
						</div>
						<div class="form-group col-md-12">
							<label for="DireccionFiador"><?php echo mlx_get_lang('Dirección'); ?></label>
							<textarea class="form-control" rows="2" id="fiador_direccion" name="direccion_fiador" placeholder="Ingresar Dirección del Fiador"><?php echo $direccion_f; ?></textarea>
						</div>						

						<div class="form-group">
							<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_1_error_msg"><?php echo mlx_get_lang('Por favor llenar todos los campos.'); ?></p>
							<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_1_success_msg"><?php echo mlx_get_lang('Datos del Fiador Agregada con Éxito.'); ?></p>
							<button class="btn btn-primary pull-right" type="button" name="fiador_save_btn" id="fiador_save_btn" data-name="fiador" style="<?php if (isset($fiador_id) && $fiador_id != 0) echo 'display:none;'; ?>"><?php echo mlx_get_lang('Save'); ?></button>
						</div>



					</div><!-- /.box-body -->
				</div><!-- /.box-default -->
			</div>
		
		<!-- Fin datos fiador -->

		</div>
		<div class="box-footer">
			<input type="hidden" name="customer_id" value="<?php if (isset($customer_id) && !empty($customer_id)) echo $customer_id; ?>">
			<!--<button type="submit" name="draft" class="btn btn-draft btn-default" id="save_draft"><?php echo mlx_get_lang('Save Draft'); ?></button>-->
			<button name="submit" type="submit" class="btn btn-primary pull-left" id="save_publish"><?php echo mlx_get_lang('Editar Datos del Cliente'); ?></button>
		</div>


		</form>
	</section><!-- /.content -->
</div><!-- /.content-wrapper -->