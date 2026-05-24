
      <?php $this->load->view("default/header-top");?>
      
	  <?php $this->load->view("default/sidebar-left");?>
      
<script>
 $(function() {
    $('.alert').delay(5000).fadeOut('slow');
	var currencyNames = {
		'NIO': 'Cordobas',
		'HNL': 'Lempiras',
		'USD': 'Dolares'
	};
	$('#currency').on('change', function() {
		var selected = $(this).find(':selected');
		var symbol = $('<textarea/>').html(selected.data('symbol') || '').text();
		if (symbol) {
			$('#currency_symbol').val(symbol);
		}
		if (currencyNames[this.value]) {
			$('#currency_name').val(currencyNames[this.value]);
		}
	});
});
</script> 
<?php 
	if(isset($options_list) && $options_list->num_rows()>0)
	{
		
		foreach($options_list->result() as $row)
		{
			${$row->option_key} = $row->option_value;
		}
	}
	$branding = $this->global_lib->get_branding();
	$currency_symbols = $this->config->item('currency_symbols');
?>
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1> <?php echo mlx_get_lang("General Settings"); ?> </h1>
          
        </section>

        <!-- Main content -->
        <section class="content">
			<!-- form start -->
               <!-- <form role="form">-->
             <?php 
			$attributes = array('name' => 'add_form_post','class' => 'form', 'autocomplete' => 'off');		 			
			echo form_open_multipart('settings/general_settings',$attributes); 
			
			?>
			<input type="hidden" name="user_id" class="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">	
			<div class="row">
			<div class="col-md-8">   
			   
			<div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php echo mlx_get_lang("General Settings"); ?></h3>
				  <div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					</div>
                </div><!-- /.box-header -->
				
				
                  <div class="box-body">
                    
					<?php echo validation_errors(); 
					if(isset($_SESSION['msg']) && !empty($_SESSION['msg']))
					{
						echo $_SESSION['msg'];
						unset($_SESSION['msg']);
					}
					?>
					
					<div class="form-group">
                      <label for="company_title"><?php echo mlx_get_lang("Company Title"); ?></label>
                      <input type="text" class="form-control" required="required" 
					  name="options[company_title]" id="company_title" placeholder="Enter Company Title" value="<?php if(isset($company_title)) echo $company_title; ?>">
                    </div>

					<div class="form-group">
                      <label for="company_trade_name">Nombre Comercial</label>
                      <input type="text" class="form-control"
					  name="options[company_trade_name]" id="company_trade_name" placeholder="Nombre visible del negocio" value="<?php echo $branding['company_trade_name']; ?>">
                    </div>

					<div class="form-group">
                      <label for="company_legal_name">Razón Social / Nombre Legal</label>
                      <input type="text" class="form-control"
					  name="options[company_legal_name]" id="company_legal_name" placeholder="Nombre legal para contratos" value="<?php echo $branding['company_legal_name']; ?>">
                    </div>

					<div class="form-group">
                      <label for="company_ruc">Identificación Fiscal / RUC / RTN</label>
                      <input type="text" class="form-control"
					  name="options[company_ruc]" id="company_ruc" placeholder="Número fiscal del negocio" value="<?php echo $branding['company_ruc']; ?>">
                    </div>
					
					<div class="form-group">
                      <label for="company_address"><?php echo mlx_get_lang("Company Address"); ?></label>
                      <textarea id="company_address" class="form-control" 
					  placeholder="Enter Company Address" name="options[company_address]" 
					  rows="3"><?php if(isset($company_address)) echo $company_address; ?></textarea>
					</div>
					
					<div class="form-group">
                      <label for="company_mob"><?php echo mlx_get_lang("Mobile No."); ?></label>
                      <input type="text" class="form-control" 
					  name="options[company_mob]" id="company_mob" placeholder="Enter Mobile No." 
					  value="<?php if(isset($company_mob)) echo $company_mob; ?>">
                    </div>
					
					<div class="form-group">
                      <label for="company_tel"><?php echo mlx_get_lang("Company Telephone No."); ?></label>
                      <input type="text" class="form-control"  
					  name="options[company_tel]" id="company_tel" placeholder="Enter Company Telephone No." 
					  value="<?php if(isset($company_tel)) echo $company_tel; ?>">
                    </div>
					
					<div class="form-group">
                      <label for="company_website"><?php echo mlx_get_lang("Company Website"); ?></label>
                      <input type="text" class="form-control" 
					  name="options[company_website]" id="company_website" placeholder="Enter Company Website" 
					  value="<?php if(isset($company_website)) echo $company_website; ?>">
                    </div>
					 
					<div class="form-group">
                      <label for="company_email"><?php echo mlx_get_lang("Company E-mail"); ?></label>
                      <input type="text" class="form-control" 
					  name="options[company_email]" id="company_email" placeholder="Enter Company E-mail" 
					  value="<?php if(isset($company_email)) echo $company_email; ?>">
                    </div>

					<div class="form-group">
                      <label for="company_city">Ciudad para documentos</label>
                      <input type="text" class="form-control"
					  name="options[company_city]" id="company_city" placeholder="Ciudad donde se firman documentos" value="<?php echo $branding['company_city']; ?>">
                    </div>

					<div class="form-group">
                      <label for="company_country">País</label>
                      <input type="text" class="form-control"
					  name="options[company_country]" id="company_country" placeholder="País" value="<?php echo $branding['company_country']; ?>">
                    </div>

					<div class="form-group">
                      <label for="company_representative">Representante Legal</label>
                      <input type="text" class="form-control"
					  name="options[company_representative]" id="company_representative" placeholder="Nombre del representante legal" value="<?php echo $branding['company_representative']; ?>">
                    </div>

					<div class="form-group">
                      <label for="company_representative_title">Cargo del Representante</label>
                      <input type="text" class="form-control"
					  name="options[company_representative_title]" id="company_representative_title" placeholder="Ej. Gerente General" value="<?php echo $branding['company_representative_title']; ?>">
                    </div>
					
                  </div>

              </div>
			  
			  <div class="box box-primary">
				  <div class="box-header with-border">
					  <h3 class="box-title"><?php echo mlx_get_lang('Site Settings'); ?></h3>
					  <div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
						</div>
				  </div>
				  <div class="box-body">
					<div class="form-group">
                      <label for="default_date_format"><?php echo mlx_get_lang('Date Format'); ?></label>
                      <select class="form-control select2" name="options[default_date_format]" id="default_date_format" >
						<option value="mm/dd/yyyy" 
						<?php if(isset($default_date_format) && 'mm/dd/yyyy' == $default_date_format) echo "selected=selected";?>>MM/DD/YYYY</option>
						<option value="dd/mm/yyyy" 
						<?php if(isset($default_date_format) && 'dd/mm/yyyy' == $default_date_format) echo "selected=selected";?>>DD/MM/YYYY</option>
					  </select>
					</div>

					<div class="form-group">
                      <label for="app_display_name">Nombre del Sistema</label>
                      <input type="text" class="form-control" name="options[app_display_name]" id="app_display_name" value="<?php echo $branding['app_display_name']; ?>">
                    </div>

					<div class="form-group">
                      <label for="app_short_name">Nombre Corto</label>
                      <input type="text" class="form-control" name="options[app_short_name]" id="app_short_name" value="<?php echo $branding['app_short_name']; ?>">
                    </div>
				  </div>
			</div>

			<div class="box box-primary">
				  <div class="box-header with-border">
					  <h3 class="box-title">Moneda y Formato</h3>
					  <div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					  </div>
				  </div>
				  <div class="box-body">
					<div class="form-group">
                      <label for="currency">Moneda</label>
                      <select class="form-control select2" name="options[currency]" id="currency">
						<?php foreach($currency_symbols as $code => $symbol){ ?>
							<option value="<?php echo $code; ?>" data-symbol="<?php echo htmlspecialchars($symbol); ?>" <?php if($branding['currency'] == $code) echo "selected=selected"; ?>><?php echo $code.' ('.$symbol.')'; ?></option>
						<?php } ?>
					  </select>
                    </div>
					<div class="form-group">
                      <label for="currency_symbol">Símbolo personalizado</label>
                      <input type="text" class="form-control" name="options[currency_symbol]" id="currency_symbol" value="<?php echo $branding['currency_symbol']; ?>" placeholder="Ej. C$, L, $">
                    </div>
					<div class="form-group">
                      <label for="currency_name">Nombre de la moneda en documentos</label>
                      <input type="text" class="form-control" name="options[currency_name]" id="currency_name" value="<?php echo $branding['currency_name']; ?>" placeholder="Ej. Córdobas, Lempiras, Dólares">
                    </div>
					<div class="form-group">
                      <label for="currency_pos">Posición del símbolo</label>
                      <select class="form-control" name="options[currency_pos]" id="currency_pos">
						<option value="left" <?php if($branding['currency_pos'] == 'left') echo "selected=selected"; ?>>Antes del monto</option>
						<option value="left_space" <?php if($branding['currency_pos'] == 'left_space') echo "selected=selected"; ?>>Antes con espacio</option>
						<option value="right" <?php if($branding['currency_pos'] == 'right') echo "selected=selected"; ?>>Después del monto</option>
						<option value="right_space" <?php if($branding['currency_pos'] == 'right_space') echo "selected=selected"; ?>>Después con espacio</option>
					  </select>
                    </div>
					<div class="row">
					  <div class="col-sm-4">
						<div class="form-group">
						  <label for="thousand_sep">Separador de miles</label>
						  <input type="text" class="form-control" name="options[thousand_sep]" id="thousand_sep" value="<?php echo $branding['thousand_sep']; ?>">
						</div>
					  </div>
					  <div class="col-sm-4">
						<div class="form-group">
						  <label for="decimal_sep">Separador decimal</label>
						  <input type="text" class="form-control" name="options[decimal_sep]" id="decimal_sep" value="<?php echo $branding['decimal_sep']; ?>">
						</div>
					  </div>
					  <div class="col-sm-4">
						<div class="form-group">
						  <label for="num_decimals">Decimales</label>
						  <input type="number" min="0" max="4" class="form-control" name="options[num_decimals]" id="num_decimals" value="<?php echo $branding['num_decimals']; ?>">
						</div>
					  </div>
					</div>
				  </div>
			</div>

			<div class="box box-primary">
				  <div class="box-header with-border">
					  <h3 class="box-title">Logotipos</h3>
					  <div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					  </div>
				  </div>
				  <div class="box-body">
					<div class="form-group">
                      <label>Logo principal actual</label><br>
					  <img src="<?php echo $branding['company_logo_url']; ?>" style="max-width:180px; max-height:90px; background:#f7f7f7; padding:8px; border:1px solid #ddd;">
					  <input type="file" class="form-control" name="company_logo_file" accept=".jpg,.jpeg,.png,.gif,.webp">
                    </div>
					<div class="form-group">
                      <label>Logo de inicio de sesión actual</label><br>
					  <img src="<?php echo $branding['company_logo_login_url']; ?>" style="max-width:180px; max-height:90px; background:#f7f7f7; padding:8px; border:1px solid #ddd;">
					  <input type="file" class="form-control" name="company_logo_login_file" accept=".jpg,.jpeg,.png,.gif,.webp">
                    </div>
					<div class="form-group">
                      <label>Logo para documentos actual</label><br>
					  <img src="<?php echo $branding['document_logo_url']; ?>" style="max-width:180px; max-height:90px; background:#f7f7f7; padding:8px; border:1px solid #ddd;">
					  <input type="file" class="form-control" name="document_logo_file" accept=".jpg,.jpeg,.png,.gif,.webp">
                    </div>
					<div class="form-group">
                      <label>Icono del navegador actual</label><br>
					  <img src="<?php echo $branding['company_favicon_url']; ?>" style="max-width:40px; max-height:40px; background:#f7f7f7; padding:4px; border:1px solid #ddd;">
					  <input type="file" class="form-control" name="company_favicon_file" accept=".ico,.png,.jpg,.jpeg">
                    </div>
				  </div>
			</div>

			<div class="box box-primary">
				  <div class="box-header with-border">
					  <h3 class="box-title">Textos de Documentos</h3>
					  <div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
					  </div>
				  </div>
				  <div class="box-body">
					<div class="form-group">
                      <label for="document_footer_text">Pie de página / nota legal</label>
                      <textarea class="form-control" name="options[document_footer_text]" id="document_footer_text" rows="3"><?php echo $branding['document_footer_text']; ?></textarea>
                    </div>
					<div class="form-group">
                      <label for="contract_intro_text">Texto introductorio de contratos</label>
                      <textarea class="form-control" name="options[contract_intro_text]" id="contract_intro_text" rows="4"><?php echo $branding['contract_intro_text']; ?></textarea>
                    </div>
					<div class="form-group">
                      <label for="contract_collection_text">Texto de cobranza / mora</label>
                      <textarea class="form-control" name="options[contract_collection_text]" id="contract_collection_text" rows="4"><?php echo $branding['contract_collection_text']; ?></textarea>
                    </div>
				  </div>
			</div>
			  
		  </div>
		  
		  <div class="col-md-4">
		  <div class="box box-primary">
			  <div class="box-header with-border">
                  <h3 class="box-title"> <?php echo mlx_get_lang("Status"); ?></h3>
				  <div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
				  </div>
                </div>
				 
			  	 <div class="box-footer">
					<button name="submit" type="submit" class="btn btn-primary pull-right" id="save_publish"><?php echo mlx_get_lang("Save Changes"); ?></button>
                  </div>
			  </div>
		  </div>
		  
		  
		  </div>
		  
			</form>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      
