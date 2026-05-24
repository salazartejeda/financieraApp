<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>
<script>
	var id;
	$(document).ready(function() {

		$('#att_photo,#att_id,#att_id2,#guarantor_1_photo, #guarantor_1_id, #guarantor_2_photo, #guarantor_2_id').on('change', function() {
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

		$("#guarantor_1, #guarantor_2").on('change', function(e) {
			e.preventDefault();
			var rev_elem = $(this).attr('data-rev-elem');
			var id = $(this).attr('id');
			var thiss = $(this).val();
			var rev_elem_array = new Array();
			rev_elem_array = rev_elem.split(',');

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
					$('#' + rev_elem).find('option[disabled="true"]â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹â€‹').prop('disabled', false);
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
			return false;
		});


		$("#fiador").on('change', function() {
			var id = $(this).attr('id');
			var type = $(this).attr('data-type');
			var thiss = $(this).val();

			if (thiss == "0") {
				$('#' + id + '_nombre').val('');
				$('#' + id + '_cedula').val('');
				$('#' + id + '_genero_list').selectedIndex = 0;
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
						$('#' + id + '_genero_list').selectedIndex = 0;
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

		$("#customer_list").on('change', function() {
			var id = $(this).attr('data-id');
			var type = $(this).attr('data-type');
			var thiss = $(this).val();

			if (thiss == "0") {
				$('#' + id + 'Name').val('');
				$('#' + id + 'Mobile').val('');
				$('#' + id + 'Address').val('');
				//codigo nuevo
				$('#nacionalidad').val('');
					$('#clx').val('1');
					$('#ciclo').val('0');
					$('#genero_list').selectedIndex = 0; //revisar
					$('#usuario_list').selectedIndex = 0;
					$('#identif_list').selectedIndex = 0;
					$('#otra_identif').val('');
					$('#num_identif').val('');
					$('#fe_emi').val('');
					$('#fe_venc').val('');
					$('#fe_nac').val('');
					$('#edad').val(0);
					$('#escol_list').selectedIndex = 0;
					$('#profesion').val('');
					$('#oficio').val('');
					$('#e_civil_list').selectedIndex = 0;
					$('#cel_tigo').val('');
					$('#cel_claro').val('');
					$('#depart').val('');
					$('#municip').val('');
					$('#barrio').val('');
					//$('#dir_domi').val(res.customer_detail.direccion);
					$('#zona_list').selectedIndex = 0;
					$('#vivienda_list').selectedIndex = 0;
					$('#nom_dueno').val('');
					$('#t_residir').val(0);
					$('#nom_conyuge').val('');
					$('#ape_conyuge').val('');
					$('#oficio_cony').val('');
					$('#salario_cony').val(0);
					$('#num_m_familia').val(0);
					$('#num_depe_solici').val(0);
					$('#tipo_neg').selectedIndex = 0;
					$('#act_econo_prim').val('');
					$('#act_econo_sec').val('');
					$('#experiencia').val('');
					$('#ori_fondo_neg').val('');
					$('#t_operar').val(0);
					$('#otros_ingresos_list').selectedIndex = 0;
					$('#otrs_ingre').val(0);
					$('#venta_dia_list').selectedIndex = 0;
					$('#dir_negocio').val('');
					$('#monto_oingresos').val(0);

					$('#i_buenos').val(0);
					$('#i_regular').val(0);
					$('#i_bajos').val(0);
					$('#d_bueno').val(0);
					$('#i_promedio').val(0);
				//Fin codigo Nuevo

				$('#' + type + '_photo_hidden').val('');

				$('#' + type + '_photo_hidden').val('');
				$('a#' + type + '_photo_link').attr('href', '').attr('download', '');
				$('a#' + type + '_photo_link img').attr('src', '');
				$('a#' + type + '_photo_link').hide();
				$('#' + type + '_photo').parent().show();

				$('#' + type + '_id_hidden').val('');
				$('a#' + type + '_id_link').attr('href', '').attr('download', '');
				$('a#' + type + '_id_link img').attr('src', '');
				$('a#' + type + '_id_link').hide();
				$('#' + type + '_id').parent().show();

				$('#' + type + '_id2_hidden').val('');
				$('a#' + type + '_id2_link').attr('href', '').attr('download', '');
				$('a#' + type + '_id2_link img').attr('src', '');
				$('a#' + type + '_id2_link').hide();
				$('#' + type + '_id2').parent().show();

				return false;
			}
			$('.full_sreeen_overlay').show();
			$.ajax({
				url: '<?php echo site_url(); ?>ajax/fetch_customer_details',
				type: 'POST',
				success: function(res) {
					$('a#' + type + '_photo_link').removeAttr('href').removeAttr('download');
					$('a#' + type + '_photo_link img').removeAttr('src');
					$('#' + type + '_photo_link').hide();
					$('a#' + type + '_id_link').removeAttr('href').removeAttr('download');
					$('a#' + type + '_id_link img').removeAttr('src');
					$('#' + type + '_id_link').hide();
					$('#' + type + '_photo_hidden').val('');
					$('#' + type + '_id_hidden').val('');

					if (res.customer_detail == "") {
						$('#' + id + 'Name').val('');
						$('#' + id + 'Mobile').val('');
						$('#' + id + 'Address').val('');
						$('#' + type + '_photo_hidden').val('');

						//codigo nuevo
						$('#nacionalidad').val('');
					$('#clx').val('1');
					$('#ciclo').val('0');
					$('#genero_list').selectedIndex = 0; //revisar
					$('#usuario_list').selectedIndex = 0;
					$('#identif_list').selectedIndex = 0;
					$('#otra_identif').val('');
					$('#num_identif').val('');
					$('#fe_emi').val('');
					$('#fe_venc').val('');
					$('#fe_nac').val('');
					$('#edad').val(0);
					$('#escol_list').selectedIndex = 0;
					$('#profesion').val('');
					$('#oficio').val('');
					$('#e_civil_list').selectedIndex = 0;
					$('#cel_tigo').val('');
					$('#cel_claro').val('');
					$('#depart').val('');
					$('#municip').val('');
					$('#barrio').val('');
					//$('#dir_domi').val(res.customer_detail.direccion);
					$('#zona_list').selectedIndex = 0;
					$('#vivienda_list').selectedIndex = 0;
					$('#nom_dueno').val('');
					$('#t_residir').val(0);
					$('#nom_conyuge').val('');
					$('#ape_conyuge').val('');
					$('#oficio_cony').val('');
					$('#salario_cony').val(0);
					$('#num_m_familia').val(0);
					$('#num_depe_solici').val(0);
					$('#tipo_neg').selectedIndex = 0;
					$('#act_econo_prim').val('');
					$('#act_econo_sec').val('');
					$('#experiencia').val('');
					$('#ori_fondo_neg').val('');
					$('#t_operar').val(0);
					$('#otros_ingresos_list').selectedIndex = 0;
					$('#otrs_ingre').val(0);
					$('#venta_dia_list').selectedIndex = 0;
					$('#dir_negocio').val('');
					$('#monto_oingresos').val(0);

					$('#i_buenos').val(0);
					$('#i_regular').val(0);
					$('#i_bajos').val(0);
					$('#d_bueno').val(0);
					$('#i_promedio').val(0);
						//Fin codigo Nuevo

						$('#' + type + '_id_hidden').val('');
						$('#' + type + '_id').parent().show();
						$('#' + type + '_photo').parent().show();
					} else {
						$('#' + id + 'Name').val(res.customer_detail.name);
						$('#CustomerMobile').val(res.customer_detail.mobile);
						$('#' + id + 'Address').val(res.customer_detail.address);
					

						//codigo nuevo
						//$('#nacionalidad').val(res.customer_detail.nacionalidad);

						//$('#nombres').val(res.customer_detail.nombres);
						$('#ciclo').val(res.customer_detail.ciclo);
						$('#clx').val(Number(res.customer_detail.ciclo) + 1);
						$('#CustomerAccountNo').val(res.customer_detail.CustomerAccountNo);
						$('#nacionalidad').val(res.customer_detail.nacionalidad);
						$('#genero_list').val(res.customer_detail.genero); //revisar
						$('#usuario_list').val(res.customer_detail.asignado);
						$('#prueba').val(res.customer_detail.asignado);
						$('#identif_list').val(res.customer_detail.identif_list);
						$('#otra_identif').val(res.customer_detail.o_t_idetif);
						$('#num_identif').val(res.customer_detail.num_identi);
						$('#fe_emi').val(res.customer_detail.fe_emi);
						$('#fe_venc').val(res.customer_detail.fe_ven);
						$('#fe_nac').val(res.customer_detail.fe_nac);
						$('#edad').val(res.customer_detail.edad);
						$('#escol_list').val(res.customer_detail.escol);
						$('#profesion').val(res.customer_detail.profesion);
						$('#oficio').val(res.customer_detail.oficio);
						$('#e_civil_list').val(res.customer_detail.e_civil);
						$('#cel_tigo').val(res.customer_detail.cel_tigo);
						$('#cel_claro').val(res.customer_detail.cel_claro);
						$('#depart').val(res.customer_detail.depart);
						$('#municip').val(res.customer_detail.municipio);
						$('#barrio').val(res.customer_detail.barrio);
						//$('#dir_domi').val(res.customer_detail.direccion);
						$('#zona_list').val(res.customer_detail.zona);
						$('#vivienda_list').val(res.customer_detail.vivienda);
						$('#nom_dueno').val(res.customer_detail.nom_dueno);
						$('#t_residir').val(res.customer_detail.t_residir);
						$('#nom_conyuge').val(res.customer_detail.nom_cony);
						$('#ape_conyuge').val(res.customer_detail.ape_cony);
						$('#oficio_cony').val(res.customer_detail.oficio_con);
						$('#salario_cony').val(res.customer_detail.salario);
						$('#num_m_familia').val(res.customer_detail.n_m_fami);
						$('#num_depe_solici').val(res.customer_detail.n_depen);
						$('#tipo_neg').val(res.customer_detail.tip_neg);
						$('#act_econo_prim').val(res.customer_detail.act_econo);
						$('#act_econo_sec').val(res.customer_detail.act_seg_econo);
						$('#experiencia').val(res.customer_detail.exper);
						$('#ori_fondo_neg').val(res.customer_detail.orig_fonds);
						$('#t_operar').val(res.customer_detail.t_operar);
						$('#otros_ingresos_list').val(res.customer_detail.o_ingre);
						$('#otrs_ingre').val(res.customer_detail.otr_t_ingre);
						$('#venta_dia_list').val(res.customer_detail.ingredia);
						$('#dir_negocio').val(res.customer_detail.dir_neg);
						$('#monto_oingresos').val(res.customer_detail.monto_oingresos);

						$('#i_buenos').val(res.customer_detail.i_buenos);
						$('#i_regular').val(res.customer_detail.i_regular);
						$('#i_bajos').val(res.customer_detail.i_bajos);
						$('#d_bueno').val(res.customer_detail.d_bueno);
						$('#i_promedio').val(res.customer_detail.i_promedio);
						//Fin codigo Nuevo

						if (res.customer_detail.photo_proof != "") {
							$('#' + type + '_photo').parent().hide();
							$('#' + type + '_photo_hidden').val(res.customer_detail.photo_proof);
							$('a#' + type + '_photo_link').attr('href', res.customer_detail.photo_proof_url).attr('download', res.customer_detail.photo_proof);
							$('a#' + type + '_photo_link img').attr('src', res.customer_detail.photo_proof_url);
							$('a#' + type + '_photo_link').show();
						}
						if (res.customer_detail.id_proof != "") {
							$('#' + type + '_id').parent().hide();
							$('#' + type + '_id_hidden').val(res.customer_detail.id_proof);
							$('a#' + type + '_id_link').attr('href', res.customer_detail.id_proof_url).attr('download', res.customer_detail.id_proof);
							$('a#' + type + '_id_link img').attr('src', res.customer_detail.id_proof_url);
							$('a#' + type + '_id_link').show();
						}
						if (res.customer_detail.id2_proof != "") {
							$('#' + type + '_id2').parent().hide();
							$('#' + type + '_id2_hidden').val(res.customer_detail.id2_proof);
							$('a#' + type + '_id2_link').attr('href', res.customer_detail.id2_proof_url).attr('download', res.customer_detail.id2_proof);
							$('a#' + type + '_id2_link img').attr('src', res.customer_detail.id2_proof_url);
							$('a#' + type + '_id2_link').show();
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

		$('#guarantor_1_save_btn, #guarantor_2_save_btn').on('click', function() {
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
						alert('Referencia agregada con exito.');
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

		$('#fiador_save_btn').on('click', function() {
			//$('#guarantor_1_save_btn, #guarantor_2_save_btn, #save_draft, #save_publish').attr('disabled','disabled');
			$('.full_sreeen_overlay').show();
			var id = $(this).attr('data-name');
			var nombre = $('#' + id + '_nombre').val();
			var cedula = $('#' + id + '_cedula').val();
			var genero = $('#' + id + '_genero_list').selectedIndex = 0;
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
						alert('Datos del fiador agregados con exito.');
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

		$('#entry_date, #fe_emi, #fe_venc, #fe_nac').datepicker({
			autoclose: true,
			format: '<?php echo $default_date_format; ?>',
			useCurrent: false
		}); //.datepicker("setDate", new Date());

		//Eventos Cambio Select
		$("#identif_list, #otros_ingresos_list, #vivienda_list, #tcliente_list").on('change', function() {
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
			if (id == "tcliente_list") {
				if (thiss == "Recurrente") {
					$('.ocultar_lcliente').show();
				} else {

					$('#CustomerName').val('');
					$('#CustomerMobile').val('');
					$('#CustomerAddress').val('');
					$('#' + type + '_photo_hidden').val('');
					//$('#ciclo').val(res.customer_detail.ciclo);
					//codigo nuevo
					$('#nacionalidad').val('');
					$('#clx').val('1');
					$('#ciclo').val('0');
					$('#genero_list').selectedIndex = 0; //revisar
					$('#usuario_list').selectedIndex = 0;
					$('#identif_list').selectedIndex = 0;
					$('#otra_identif').val('');
					$('#num_identif').val('');
					$('#fe_emi').val('');
					$('#fe_venc').val('');
					$('#fe_nac').val('');
					$('#edad').val(0);
					$('#escol_list').selectedIndex = 0;
					$('#profesion').val('');
					$('#oficio').val('');
					$('#e_civil_list').selectedIndex = 0;
					$('#cel_tigo').val('');
					$('#cel_claro').val('');
					$('#depart').val('');
					$('#municip').val('');
					$('#barrio').val('');
					//$('#dir_domi').val(res.customer_detail.direccion);
					$('#zona_list').selectedIndex = 0;
					$('#vivienda_list').selectedIndex = 0;
					$('#nom_dueno').val('');
					$('#t_residir').val(0);
					$('#nom_conyuge').val('');
					$('#ape_conyuge').val('');
					$('#oficio_cony').val('');
					$('#salario_cony').val(0);
					$('#num_m_familia').val(0);
					$('#num_depe_solici').val(0);
					$('#tipo_neg').selectedIndex = 0;
					$('#act_econo_prim').val('');
					$('#act_econo_sec').val('');
					$('#experiencia').val('');
					$('#ori_fondo_neg').val('');
					$('#t_operar').val(0);
					$('#otros_ingresos_list').selectedIndex = 0;
					$('#otrs_ingre').val(0);
					$('#venta_dia_list').selectedIndex = 0;
					$('#dir_negocio').val('');
					$('#monto_oingresos').val(0);

					$('#i_buenos').val(0);
					$('#i_regular').val(0);
					$('#i_bajos').val(0);
					$('#d_bueno').val(0);
					$('#i_promedio').val(0);
					//Fin codigo Nuevo

					$('#' + type + '_id_hidden').val('');
					$('#' + type + '_id').parent().show();
					$('#' + type + '_photo').parent().show();
					$('.ocultar_lcliente').hide();
				}
			}
		});

		$("#fe_nac").on('change', function() {
			var x = ($('#fe_nac').val());
			var age = calculateAge(x);
			$('#edad').val(age);
			//alert( age );

		});

		$("#i_buenos, #i_regular, #i_bajos").on('change', function() {

			var x = $('#i_promedio').val(( (parseInt($('#i_buenos').val()) + parseInt($('#i_regular').val()) + parseInt($('#i_bajos').val()))) / 3).toFixed(2);

		});

	});

	function calculateAge(birthday) {
		var birthday_arr = birthday.split("/");
		var birthday_date = new Date(birthday_arr[2], birthday_arr[1] - 1, birthday_arr[0]);
		var ageDifMs = Date.now() - birthday_date.getTime();
		var ageDate = new Date(ageDifMs);
		return Math.abs(ageDate.getUTCFullYear() - 1970);
	}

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
	#guarantor_2_id {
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


<div class="content-wrapper neo-application-form">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>Solicitud de cliente <small>Nuevos y recurrentes</small></h1>

	</section>

	<!-- Main content -->
	<section class="content">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		}
		?>
		<?php

		$attributes = array('name' => 'add_form_post', 'class' => 'form neo-wizard-form');
		echo form_open_multipart('customer/add_new', $attributes); ?>
		<input type="hidden" name="user_id" id="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"> Datos de Control</h3>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-2">
								<div class="form-group">
									<label for="entry_date"><?php echo mlx_get_lang('Entry Date'); ?></label>
									<input type="text" class="form-control" value="<?php echo $myHelpers->global_lib->get_default_date(); ?>" required="required" name="entry_date" id="entry_date" placeholder="Enter Customer Entry Date">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group">
									<label for="CustomerAccountNo"><?php echo mlx_get_lang('No. Prestamo'); ?></label>
									<input id="CustomerAccountNo" class="form-control" name="CustomerAccountNo" value="<?php if (isset($account_no)) echo $account_no; ?>" placeholder="Ciclo: 1001.1" type="text" readonly>
								</div>
							</div>

							<div class="col-md-2">
								<div class="form-group">
									<label for="gestor">Ciclo</label>
									<?php if (isset($row->ciclo) && !empty($row->ciclo)) { ?>
										<input class="form-control" name="clx" id="clx" placeholder="clx2" readonly="readonly">
									<?php } else { ?>
										<input class="form-control" value="1" name="clx" id="clx" placeholder="clx1" readonly="readonly">
									<?php }
									?>
								</div>
							</div>
							<div class="col-md-2">
								<label for="gestor">Promotor</label>
								<select class="form-control" style="width: 100%;" name="gestor" id="gestor" data-id="gestor" data-type="att">
									
									<?php
									if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
										foreach ($usuarios_list->result() as $row) {
											if ($usuario_list == $row->user_id) {
												$m = "Selected";
											} else {
												$m = "";
											}
											echo "<option value='" . $row->user_id . "' $m> $row->codigo $row->nombres</option>";
										}
									}
									?>

								</select>
							</div>
							<div class="col-md-2">
								<label for="usuario_list">Asignar Gestor</label>
								<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att" required>
									<option value=""><?php echo mlx_get_lang('Seleccione un gestor'); ?></option>
									<?php
									if (isset($usuarios_list) && $usuarios_list->num_rows() > 0) {
										foreach ($usuarios_list->result() as $row) {
											if ($usuario_list == $row->user_id) {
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
							<div class="col-md-2">
								<div class="form-group">
									<label for="tcliente_list">Tipo de Cliente</label>
									<select class="form-control " style="width: 100%;" name="tcliente_list" id="tcliente_list" data-id="tcliente_list" data-type="att" required="required">
										<option value="Nuevo">Nuevo</option>
										<option value="Recurrente">Recurrente</option>
									</select>
								</div>
							</div>
						</div>
					</div>
				</div><!-- /.box -->
			</div><!-- end col-md-4-->
		</div>

		<div class="row">
			<div class="col-md-12">

				<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos del Solicitante</h3>

					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="form-group ocultar_lcliente" hidden>
							<div class="row">
								<div class="col-md-3">
									<label for="customer_list"><?php echo mlx_get_lang('Seleccionar de la Lista de Clientes'); ?></label>
									<select class="form-control select2" style="width: 100%;" name="customer" id="customer_list" data-id="Customer" data-type="att">
										<option value="0"><?php echo mlx_get_lang('Escribe el nombre para buscar'); ?></option>
										<?php
										if (isset($customers_list) && $customers_list->num_rows() > 0) {
											foreach ($customers_list->result() as $row) {
												echo "<option value='" . $myHelpers->EncryptClientId($row->customer_ID) . "'>$row->customer_name</option>";
											}
										}
										?>

									</select>
								</div>
							</div>

						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="CustomerName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
									<input type="text" class="form-control" required="required" name="CustomerName" id="CustomerName" placeholder="Ingresar Nombre Completo ">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="nacionalidad">Nacionalidad</label>
									<?php if (isset($row->ciclo) && !empty($row->ciclo)) { ?>
										<input type='hidden' class="form-control" value="0" name="ciclo" id="ciclo" placeholder="ciclo">
									<?php } else { ?>
										<input type='hidden' class="form-control" name="ciclo" id="ciclo" placeholder="ciclo">
									<?php }
									?>
									<input type="text" class="form-control" required="require" name="nacionalidad" id="nacionalidad" placeholder="Nacionalidad">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="genero">Genero</label>
									<select class="form-control" required="require" style="width: 100%;" name="genero_list" id="genero_list" data-id="genero" data-type="att">
										<option value="0">Selecionar Genero</option>
										<option value="Masculino">Masculino</option>
										<option value="Femenino">Femenino</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="CustomerMobile"><?php echo mlx_get_lang('Tel. o Celular'); ?></label>
									<input type="text" class="form-control" required="required" id="CustomerMobile" name="CustomerMobile" placeholder="Ingresar Celular o Tel.">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="priNom">Tipo de Identificacion</label>
									<select class="form-control " style="width: 100%;" required="require" name="identif_list" id="identif_list" data-id="identificacion" data-type="att">
										<option value="Cedula">DNI</option>
									</select>
									<input type="hidden" name="otra_identif" id="otra_identif" value="">
								</div>
							</div>
						<div class="col-md-3">
    <div class="form-group">
        <label for="numero_id">DNI</label>
        <input type="text" class="form-control" name="num_identif" id="num_identif" placeholder="Numero de DNI (13 digitos)" required autofocus pattern="\d{13}" title="Este campo debe contener exactamente 13 digitos numericos sin espacio. Ejemplo: 1234567890123">
    </div>
</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="emision">Fecha Emision DNI</label>
									<input type="text" class="form-control" value="<?php echo $myHelpers->global_lib->get_default_date(); ?>" required="required" name="fe_emi" id="fe_emi" placeholder="Fecha de Emision">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="num_rec">Fecha Vencimiento DNI</label>
									<input type="text" class="form-control" value="<?php echo $myHelpers->global_lib->get_default_date(); ?>"  required="required"  name="fe_venc" id="fe_venc" placeholder="Fecha de Vencimiento">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="f_nac">Fecha Nacimiento</label>
									<input type="text" class="form-control" value="<?php echo $myHelpers->global_lib->get_default_date(); ?>"  required="required" name="fe_nac" id="fe_nac" placeholder="Fecha de Nacimiento">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="edad">Edad</label>
									<input readonly type="text" class="form-control" value="0" name="edad" id="edad" placeholder="Edad">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="escol">Escolaridad</label>
									<select class="form-control " style="width: 100%;" name="escol_list" id="escol_list" data-id="escol" data-type="att">
										<option value="0">Selecionar Escolaridad</option>
										<option value="Primaria">Primaria</option>
										<option value="Bachillerato">Bachillerato</option>
										<option value="Universidad">Universidad</option>
										<option value="Superior">Superior</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="profesion">Profesion</label>
									<input type="text" class="form-control" id="profesion" name="profesion" placeholder="Profesion">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="oficio">Oficio</label>
									<input type="text" class="form-control" id="oficio" name="oficio" placeholder="Oficio">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="e_civil">Estado Civil</label>
									<select class="form-control " style="width: 100%;" name="e_civil_list" id="e_civil_list" data-id="e_civil" data-type="att">
										<option value="0">Selecionar Estado Civil</option>
										<option value="Soltero">Soltero</option>
										<option value="Viudo">Viudo</option>
										<option value="Union Libre">Union Libre</option>
										<option value="Casado">Casado(a)</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="cel_tigo">Celular Tigo</label>
									<input type="text" class="form-control" id="cel_tigo" name="cel_tigo" placeholder="Celular Tigo">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="cel_Claro">Celular Claro</label>
									<input type="text" class="form-control" id="cel_claro" name="cel_claro" placeholder="Celular Claro">
								</div>
							</div>
						</div>

					</div>

				</div>
			</div><!-- end col-md-8-->


		</div><!-- end row 1-->

		<div class="row">
			<div class="col-md-12">
				<!-- Datos dek Domicilio -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos de Domicilio</h3>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="departamento">Departamento</label>
									<input type="text" class="form-control" id="depart" name="depart" placeholder="Departamento">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="Municipio">Municipio</label>
									<input type="text" class="form-control" id="municip" name="municip" placeholder="Municipio">

								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Barrio</label>
									<input type="text" class="form-control" id="barrio" name="barrio" placeholder="Barrio">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorMobile">Zona</label>
									<select class="form-control " style="width: 100%;" name="zona_list" id="zona_list" data-id="zona" data-type="att">
										<option value="0">Selecionar Zona</option>
										<option value="Urbana">Urbana</option>
										<option value="Rural">Rural</option>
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
										<option value="Propia">Propia</option>
										<option value="Familiar">Familiar</option>
										<option value="Alquilada">Alquilada</option>
									</select>
								</div>
							</div>
							<div class="col-md-3" id="campo_dueno" hidden>
								<div class="form-group">
									<label for="GuarantorName">Nombre del dueno</label>
									<input type="text" class="form-control" id="nom_dueno" name="nom_dueno" placeholder="Nombre del dueno de la vivienda">
								</div>
							</div>
							<div class="col-md-3" id="campo_tiempo_res" hidden>
								<div class="form-group">
									<label for="GuarantorName">Tiempo de Residir</label>
									<input type="text" class="form-control" id="t_residir" name="t_residir" placeholder="Tiempo de residir">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="CustomerAddress"><?php echo mlx_get_lang('Customer Address'); ?></label>
									<textarea class="form-control" rows="3" id="CustomerAddress" name="CustomerAddress" placeholder="Ingresar Direccion de Domicilio"></textarea>
								</div>
							</div>
						</div>

						<!-- Fin Datos del Domicilio -->
					</div>
				</div>
			</div>
		</div>
		<!-- Datos del Conyugue-->
		<div class="row">
			<div class="col-md-12">
				<!-- Datos dek Domicilio -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos de la Familia o Conyugue</h3>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="nombres">Nombres del Conyuge</label>
									<input type="text" class="form-control" id="nom_conyuge" name="nom_conyuge" placeholder="Nombres del Conyuge">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Apellidos del Conyuge</label>
									<input type="text" class="form-control" id="ape_conyuge" name="ape_conyuge" placeholder="Apellidos del Conyuge">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorMobile">Oficio</label>
									<input type="text" class="form-control" id="oficio_cony" name="oficio_cony" placeholder="Oficio">

								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Monto de Salario</label>
									<input type="text" class="form-control" id="salario_cony" name="salario_cony" value="0" placeholder="Monto de Salario">
								</div>
							</div>
							<!--Fin datos fami -->
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorAddress">No. de miembros de la familia</label>
									<input class="form-control" value="0" id="num_m_familia" name="num_m_familia" placeholder="No de miembros">
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorName">Cuantos dependen del solicitante</label>
									<input type="text" class="form-control" value="0" id="num_depe_solici" name="num_depe_solici" placeholder="Cuantos dependen del solicitante">
								</div>
							</div>
						</div>

						<!-- Fin Datos del Domicilio -->
					</div>
				</div>
			</div>
		</div>
		<!-- Fin Datos del Conyugue-->

		<!-- Datos del Negocio-->
		<div class="row">
			<div class="col-md-12">
				<!-- Datos del Negocio -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Datos del Negocio</h3>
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
												<option value="Fijo">Fijo</option>
												<option value="Ambulante">Ambulante</option>
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorMobile">Actividad Economica Primaria</label>
											<input type="text" class="form-control" id="act_econo_prim" name="act_econo_prim" placeholder="Actividad Primaria">

										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Actividad Secundaria</label>
											<input type="text" class="form-control" id="act_econo_sec" name="act_econo_sec" placeholder="Actividad Secundaria">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Experiencia</label>
											<input type="text" class="form-control" id="experiencia" name="experiencia" placeholder="Experiencia">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Fondos de Origen de Neg.?</label>
											<input type="text" class="form-control" id="ori_fondo_neg" name="ori_fondo_neg" placeholder="Origen de los 	fondos del negocio">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="GuarantorName">Tiempo de operar</label>
											<input type="text" class="form-control" id="t_operar" name="t_operar" placeholder="Tiempo de operar">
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
												<h3 class="box-title">Ingresos por Ventas por Dias</h3>
											</div><!-- /.box-header -->
											<div class="box-body">
												<div class="row">

													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Buenos</label>
															<input type="text" class="form-control" id="i_buenos" name="i_buenos" value="0">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Regular</label>
															<input type="text" class="form-control" id="i_regular" name="i_regular" value="0">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Bajos</label>
															<input type="text" class="form-control" id="i_bajos" name="i_bajos" value="0">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Promedio</label>
															<input readonly type="text" class="form-control" id="i_promedio" name="i_promedio" value="0">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="GuarantorName">Dia Bueno</label>
															<input type="text" class="form-control" id="d_bueno" name="d_bueno" placeholder="Lunes - Domingo">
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
									<textarea class="form-control" rows="3" id="dir_negocio" name="dir_negocio" placeholder="Ingrese direccion del Negocio"></textarea>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="GuarantorMobile">Otros Ingresos</label>
									<select class="form-control " style="width: 100%;" name="otros_ingresos_list" id="otros_ingresos_list" data-id="otros_ingresos" data-type="att">
										<option value="0">Selecionar otros ingresos</option>
										<option value="Salarios">Salarios</option>
										<option value="Remesas">Remesas</option>
										<option value="Pensiones">Pensiones</option>
										<option value="Alquiler">Alquiler</option>
										<option value="Ninguno">Ninguno</option>
										<option value="Otros">Otros</option>
									</select>
								</div>
							</div>
							<div class="col-md-3" id="esp_negocio" hidden>
								<div class="form-group">
									<label for="GuarantorAddress">Especifique</label>
									<input class="form-control" rows="3" id="otrs_ingre" name="otrs_ingre" placeholder="Especifique que otros ingresos recibe">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Monto Otros Ingresos</label>
									<input type="text" class="form-control" id="monto_oingresos" name="monto_oingresos" value="0">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<!-- Documentos Adjuntos -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Documentos Adjuntos</h3>
					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Foto'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="att_photo" name="attachments" data-type="photo" data-user-type="customer" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_photo_progress" value="0" max="100" style="display:none;"></progress>
									<a id="att_photo_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="att_photo_remove_img" data-name="att_photo" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="customer_photo_proof" value="" id="att_photo_hidden">
									<!--<p class="help-block">Attach Recent Photo</p>-->
								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Documento de Identidad'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="att_id" name="attachments" data-type="id" data-user-type="customer" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_id_progress" value="0" max="100" style="display:none;"></progress>
									<a id="att_id_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="att_id_remove_img" title="Remove Image" data-name="att_id" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="customer_id_proof" value="" id="att_id_hidden">
									<!-- <p class="help-block">Attach Updated ID Proof</p>-->
								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label for="exampleInputFile" style="display: block;"><?php echo mlx_get_lang('Otro Documento'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="att_id2" name="attachments" data-type="id2" data-user-type="customer" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="att_id2_progress" value="0" max="100" style="display:none;"></progress>
									<a id="att_id2_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="att_id2_remove_img" title="Remove Image" data-name="att_id2" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="customer_id2_proof" value="" id="att_id2_hidden">
									<!-- <p class="help-block">Attach Updated ID Proof</p>-->
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Fin Documentos adjuntos -->

		<div class="row">
			<div class="col-md-6">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Referencia No. 1'); ?></h3>

					</div><!-- /.box-header -->

					<div class="box-body">
						<div class="form-group col-md-12">
							<label><?php echo mlx_get_lang('Seleccionar Referencia'); ?></label>
							<select class="form-control select2" style="width: 100%;" name="guarantor_1" id="guarantor_1" data-rev-elem="guarantor_2">
								<option value="0"><?php echo mlx_get_lang('Seleccionar...'); ?></option>
								<?php
								if (isset($guarantors_list) && $guarantors_list->num_rows() > 0) {
									foreach ($guarantors_list->result() as $row) {
										echo "<option value='" . $myHelpers->EncryptClientId($row->guarantor_ID) . "'>$row->guarantor_name</option>";
									}
								}
								?>

							</select>
						</div><!-- /.form-group -->

						<div class="form-group col-md-6">
							<label for="GuarantorName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
							<input type="text" class="form-control" id="guarantor_1_name" placeholder="Ingresar Nombre ">
						</div>

						<div class="form-group col-md-3">
							<label for="GuarantorMobile"><?php echo mlx_get_lang('Celular'); ?></label>
							<input type="text" class="form-control" id="guarantor_1_mobile" name="GuarantorMobile" placeholder="Ej. 88888888">

						</div>
						<div class="form-group col-md-3">
							<label for="GuarantorTconocerlo">T. Conocerlo</label>
							<input type="text" class="form-control" id="guarantor_1_tconocerlo" name="GuarantorTconocerlo" placeholder="Ej. 5 (anos)">
						</div>

						<div class="form-group col-md-12">
							<label for="GuarantorAddress"><?php echo mlx_get_lang('Direccion'); ?></label>
							<textarea class="form-control" rows="3" id="guarantor_1_address" name="GuarantorAddress" placeholder="Ingresar Direccion de la Referencia"></textarea>
						</div>

						<div class="row" hidden>
							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Foto'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="guarantor_1_photo" name="attachments" data-type="photo" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_1_photo_progress" value="0" max="100" style="display:none;"></progress>
									<a id="guarantor_1_photo_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="guarantor_1_photo_remove_img" data-name="guarantor_1_photo" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_1_photo_proof" value="" id="guarantor_1_photo_hidden">
									<!--<p class="help-block">Attach Recent Photo</p>-->
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Doc. de Identidad'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="guarantor_1_id" name="attachments" data-type="id" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_1_id_progress" value="0" max="100" style="display:none;"></progress>
									<a id="guarantor_1_id_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="guarantor_1_id_remove_img" data-name="guarantor_1_id" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_1_id_proof" value="" id="guarantor_1_id_hidden">
									<!--<p class="help-block">Attach Updated ID Proof</p>-->
								</div>
							</div>
						</div>

						<div class="form-group">
							<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_1_error_msg"><?php echo mlx_get_lang('Por favor llenar todos los campos.'); ?></p>
							<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_1_success_msg"><?php echo mlx_get_lang('Referencia agregada con exito.'); ?></p>
							<button class="btn btn-primary pull-right" type="button" name="guarantor_1_save_btn" id="guarantor_1_save_btn" data-name="guarantor_1">Agregar referencia</button>
						</div>



					</div><!-- /.box-body -->
				</div><!-- /.box-default -->


			</div>

			<div class="col-md-6">

				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><?php echo mlx_get_lang('Refernecia No. 2'); ?></h3>

					</div><!-- /.box-header -->
					<div class="box-body">
						<div class="form-group col-md-12">
							<label><?php echo mlx_get_lang('Seleccionar Referencia'); ?></label>
							<select class="form-control select2" style="width: 100%;" name="guarantor_2" id="guarantor_2" data-rev-elem="guarantor_1">
								<option value="0"><?php echo mlx_get_lang('Seleccionar...'); ?></option>
								<?php
								if (isset($guarantors_list) && $guarantors_list->num_rows() > 0) {
									foreach ($guarantors_list->result() as $row) {
										echo "<option value='" . $myHelpers->EncryptClientId($row->guarantor_ID) . "'>$row->guarantor_name</option>";
									}
								}
								?>
							</select>
						</div>

						<div class="form-group col-md-6">
							<label for="GuarantorName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
							<input type="text" class="form-control" id="guarantor_2_name" placeholder="Ingresar Nombre">
						</div>

						<div class="form-group col-md-3">
							<label for="GuarantorMobile"><?php echo mlx_get_lang('Celular'); ?></label>
							<input type="text" class="form-control" id="guarantor_2_mobile" name="GuarantorMobile" placeholder="Ej. 88888888">

						</div>
						<div class="form-group col-md-3">
							<label for="GuarantorTconocerlo">T. Conocerlo</label>
							<input type="text" class="form-control" id="guarantor_2_tconocerlo" name="GuarantorTconocerlo" placeholder="Ej. 5 (anos)">
						</div>

						<div class="form-group col-md-12">
							<label for="GuarantorAddress"><?php echo mlx_get_lang('Direccion'); ?></label>
							<textarea class="form-control" rows="3" id="guarantor_2_address" name="GuarantorAddress" placeholder="Ingresar Direccion de la Referencia"></textarea>
						</div>

						<div class="row" hidden>
							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Foto'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="guarantor_2_photo" name="attachments" data-type="photo" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_2_photo_progress" value="0" max="100" style="display:none;"></progress>
									<a id="guarantor_2_photo_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="guarantor_2_photo_remove_img" data-name="guarantor_2_photo" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_2_photo_proof" value="" id="guarantor_2_photo_hidden">
									<!--<p class="help-block">Attach Recent Photo</p>-->
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group">
									<label for="exampleInputFile" style="display:block;"><?php echo mlx_get_lang('Doc. de Identidad'); ?></label>
									<label class="custom-file-upload">
										<input type="file" accept="image/*" id="guarantor_2_id" name="attachments" data-type="id" data-user-type="guarantor" />
										<i class="fa fa-cloud-upload"></i> <?php echo mlx_get_lang('Upload Image'); ?>
									</label>
									<progress id="guarantor_2_id_progress" value="0" max="100" style="display:none;"></progress>
									<a id="guarantor_2_id_link" href="" download="" style="display:none;">
										<img src="">
									</a>
									<a class="remove_img" id="guarantor_2_id_remove_img" data-name="guarantor_2_id" title="Remove Image" href="#" style="display:none;"><i class="fa fa-remove"></i></a>
									<input type="hidden" name="guarantor_2_id_proof" value="" id="guarantor_2_id_hidden">
									<!--<p class="help-block">Attach Updated ID Proof</p>-->
								</div>
							</div>
						</div>

						<div class="form-group">
							<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_2_error_msg"><?php echo mlx_get_lang('Por favor llenar todos los campos.'); ?></p>
							<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_2_success_msg"><?php echo mlx_get_lang('Referencia agregada con exito.'); ?></p>
							<button class="btn btn-primary pull-right" type="button" name="guarantor_2_save_btn" id="guarantor_2_save_btn" data-name="guarantor_2">Agregar referencia</button>
						</div>



					</div>
				</div>

			</div>

			<input type="hidden" name="guarantor_3" id="guarantor_3" value="0">

		<!-- Datos del fiador -->
		<div class="row">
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
										echo "<option value='" . $myHelpers->EncryptClientId($row->id_fiador) . "'>$row->nombres</option>";
									}
								}
								?>

							</select>
						</div><!-- /.form-group -->

						<div class="form-group col-md-4">
							<label for="FiadorName"><?php echo mlx_get_lang('Nombre Completo'); ?></label>
							<input type="text" class="form-control" id="fiador_nombre" placeholder="Ingresar Nombres y Apellidos ">
						</div>
						<div class="form-group col-md-3">
							<label for="CedulaFiador">DNI</label>
							<input type="text" class="form-control" id="fiador_cedula" name="fiador_cedula" placeholder="Numero de DNI">
						</div>
						<div class="form-group col-md-3">
								<div class="form-group">
									<label for="genero">Genero</label>
									<select class="form-control " required="require" style="width: 100%;" name="fiador_genero_list" id="fiador_genero_list" data-id="genero_fiador_list" data-type="att">
										<option value="No definido">Selecionar Genero</option>
										<option value="Masculino">Masculino</option>
										<option value="Femenino">Femenino</option>
									</select>
								</div>
							</div>
						<div class="form-group col-md-2">
							<label for="CelularFiador"><?php echo mlx_get_lang('Celular'); ?></label>
							<input type="text" class="form-control" id="fiador_celular" name="fiador_celular" placeholder="Ej. 88888888">
						</div>
						<div class="form-group col-md-12">
							<label for="DireccionFiador"><?php echo mlx_get_lang('Direccion'); ?></label>
							<textarea class="form-control" rows="2" id="fiador_direccion" name="direccion_fiador" placeholder="Ingresar Direccion del Fiador"></textarea>
						</div>						

						<div class="form-group">
							<p style="color: rgb(255, 0, 0); display:none;float:left;" id="guarantor_1_error_msg"><?php echo mlx_get_lang('Por favor llenar todos los campos.'); ?></p>
							<p style="color: rgb(0,255, 0); display:none;float:left;" id="guarantor_1_success_msg"><?php echo mlx_get_lang('Datos del fiador agregados con exito.'); ?></p>
							<button class="btn btn-primary pull-right" type="button" name="fiador_save_btn" id="fiador_save_btn" data-name="fiador">Agregar fiador</button>
						</div>



					</div><!-- /.box-body -->
				</div><!-- /.box-default -->
			</div>
		</div>
		<!-- Fin datos fiador -->

		<div class="box-footer">
			<button name="submit" type="submit" class="btn btn-primary pull-left" id="save_publish">Guardar solicitud</button>
		</div>

		</form>
	</section>
</div>

<script type="text/javascript">
	$(function() {
		// Divide la solicitud larga en pasos visuales sin cambiar el envío original del formulario.
		setTimeout(function() {
		var form = $('.neo-wizard-form');
		if (!form.length) {
			return;
		}

		var steps = form.find('> .row .box').filter(function() {
			return $(this).is(':visible');
		});

		if (steps.length <= 1) {
			return;
		}

		var stepTitles = [];
		steps.each(function(index) {
			var title = $.trim($(this).find('.box-title').first().text()) || ('Paso ' + (index + 1));
			stepTitles.push(title);
			$(this).addClass('neo-wizard-step').attr('data-step', index);
		});

		var wizardHead = $('<div class="neo-wizard-head no-print"></div>');
		var progress = $('<div class="neo-wizard-progress"></div>');
		var progressBar = $('<span></span>');
		var meta = $('<div class="neo-wizard-meta"><span></span><strong></strong></div>');
		var rail = $('<div class="neo-wizard-rail"></div>');

		progress.append(progressBar);
		wizardHead.append(meta).append(progress).append(rail);
		form.prepend(wizardHead);

		for (var i = 0; i < stepTitles.length; i++) {
			rail.append('<button type="button" data-step="' + i + '"><span>' + (i + 1) + '</span>' + stepTitles[i] + '</button>');
		}

		var footer = form.find('.box-footer').last().addClass('neo-wizard-actions no-print');
		var saveButton = footer.find('#save_publish').removeClass('pull-left').addClass('neo-wizard-save');
		var prevButton = $('<button type="button" class="btn btn-default neo-wizard-prev"><i class="fa fa-arrow-left"></i> Atras</button>');
		var nextButton = $('<button type="button" class="btn btn-primary neo-wizard-next">Siguiente <i class="fa fa-arrow-right"></i></button>');
		footer.prepend(prevButton);
		footer.append(nextButton);

		var current = 0;

		function currentStepIsValid() {
			var valid = true;
			steps.eq(current).find(':input[required]:visible').each(function() {
				if (this.checkValidity && !this.checkValidity()) {
					this.reportValidity();
					valid = false;
					return false;
				}
			});
			return valid;
		}

		function showStep(index) {
			current = Math.max(0, Math.min(index, steps.length - 1));
			steps.hide().eq(current).fadeIn(120);
			meta.find('span').text('Paso ' + (current + 1) + ' de ' + steps.length);
			meta.find('strong').text(stepTitles[current]);
			progressBar.css('width', (((current + 1) / steps.length) * 100) + '%');
			rail.find('button').removeClass('active done').each(function(i) {
				if (i < current) {
					$(this).addClass('done');
				}
				if (i === current) {
					$(this).addClass('active');
				}
			});
			prevButton.prop('disabled', current === 0);
			nextButton.toggle(current < steps.length - 1);
			saveButton.toggle(current === steps.length - 1);
			$('html, body').animate({ scrollTop: $('.neo-application-form .content-header').offset().top - 74 }, 120);
		}

		nextButton.on('click', function() {
			if (currentStepIsValid()) {
				showStep(current + 1);
			}
		});

		prevButton.on('click', function() {
			showStep(current - 1);
		});

		rail.on('click', 'button', function() {
			var target = parseInt($(this).attr('data-step'), 10);
			if (target <= current || currentStepIsValid()) {
				showStep(target);
			}
		});

		showStep(0);
		}, 80);
	});

	$("#timePeriods").on("change", function() {
		$("#casignada").val(RemoveRougeChar((EMI / 4).toFixed(2)));
		calculateEMI();
	});
</script>

