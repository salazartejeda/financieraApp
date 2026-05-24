<?php $this->load->view("default/header-top");?>
<?php $this->load->view("default/sidebar-left");?>

      <div class="content-wrapper">
        <?php 
		$attributes = array('name' => 'add_form_post','class' => 'form site_language_form');		 			
		echo form_open_multipart('settings/site_languages',$attributes); 
		?>
        <section class="content-header">
          <h1 class="page-title"><i class="fa fa-cog"></i>  <?php echo mlx_get_lang('Site Language'); ?> </h1>
		</h4>
          <?php echo validation_errors(); 
			if(isset($_SESSION['msg']) && !empty($_SESSION['msg']))
			{
				echo $_SESSION['msg'];
				unset($_SESSION['msg']);
			}
			?>
        </section>
		
        <section class="content">
			<?php 
			if(isset($site_language) && !empty($site_language)){
				$site_language_array = json_decode($site_language,true);
			}
			
			
			$first_language = array(
									'language' => "English~en" ,
									'currency' => "USD" ,
									'direction' => "ltr" ,
									'timezone' => "Asia/Kolkata" ,
									'status' => "enable", 	
									'currency_pos' => 'left',
									'thousand_sep' => ',',
									'decimal_sep' => '.',
									'num_decimals' => '2',
									
									);
									
			if(isset($site_language_array[1]))
				$first_language = $site_language_array[1];
				
			if(!isset($first_language['currency_pos'])) $first_language['currency_pos'] = 'left'; 
			if(!isset($first_language['thousand_sep'])) $first_language['thousand_sep'] = ','; 
			if(!isset($first_language['decimal_sep'])) $first_language['decimal_sep'] = '.'; 
			if(!isset($first_language['num_decimals'])) $first_language['num_decimals'] = '2'; 		
			
			?>
             
			<input type="hidden" name="user_id" class="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">	
			<div class="row">
			<div class="col-md-12">   
			 
			<div class="box box-<?php echo $myHelpers->global_lib->get_skin_class(); ?>">
					
                  <div class="box-body lang-container">
                    
					<div class="single-lang-block"> 
						<div class="row">
							<div class="col-md-2">
								<div class="row">
									<div class="col-md-12 text-center">
										<label for="default_lang_1" class="">
										  <?php echo mlx_get_lang('Default Language'); ?>
										 </label><br>
										 <input type="radio" class="minimal" id="default_lang_1"  name="options[default_language]" value="<?php echo $first_language['language'];?>" 
						<?php 
							
							echo ' checked="checked" '; 
						?>>
									</div>
								</div>
							</div>
							<div class="col-md-10">
								<div class="row">
									
									<div class="col-md-4 form-group">
										
										  <label for="language_1"><?php echo mlx_get_lang('Language'); ?> <span class="required">*</span></label>
										  
										  <select name="options[site_language][1][language]"  id="language_1" required class=" select2 language_list form-control">
											<?php 
											if(isset($languages) && !empty($languages))
											{
												foreach($languages as $k=>$v)
												{
													
													echo '<option value="'.$v.'~'.$k.'"';
														if($first_language['language'] == $v.'~'.$k )
															echo ' selected="selected" ';
													echo '>'.ucfirst($v).' ('.$k.')</option>';
												}
											}
											?>
										  </select>
									</div>
									
									<div class="col-md-4 form-group">
										  <label for="timezone_1"><?php echo mlx_get_lang('Timezone'); ?></label>
										  <?php $timezones = DateTimeZone::listIdentifiers(DateTimeZone::ALL);
												$timezone_offsets = array();
												foreach( $timezones as $timezone )
												{
													$tz = new DateTimeZone($timezone);
													$timezone_offsets[$timezone] = $tz->getOffset(new DateTime);
												}

												asort($timezone_offsets);
												$timezone_list = array();
												foreach( $timezone_offsets as $timezone => $offset )
												{
													$offset_prefix = $offset < 0 ? '-' : '+';
													$offset_formatted = gmdate( 'H:i', abs($offset) );

													$pretty_offset = "UTC${offset_prefix}${offset_formatted}";

													$timezone_list[$timezone] = "(${pretty_offset}) $timezone";
												}
										  ?>
										<select class="form-control select2" id="timezone_1" name="options[site_language][1][timezone]">
											  <option value="" selected="selected"><?php echo mlx_get_lang('Select Any Timezone'); ?></option>
											  <?php if($timezone_list) { 
													foreach($timezone_list as $timezonekey=>$timezonevalue) {
													 $timezone_selected = "";
													 /*if(isset($site_language_array) && isset($site_language_array[1]['timezone']) && $timezonekey == $site_language_array[1]['timezone'])
														 $timezone_selected = "selected=selected";*/
													if($first_language['timezone'] == $timezonekey  )	
														 $timezone_selected = "selected=selected";
													?>
													<option value="<?php echo $timezonekey; ?>" <?php echo $timezone_selected; ?>><?php echo $timezonevalue; ?></option>
											  <?php } } ?>
										</select>
										  
									</div>
									
									
									
									<div class="col-md-4 form-group">
											<label for="direction_1" style="width:100%;"><?php echo mlx_get_lang('Site Direction'); ?></label>
											 
											 <div class="radio_toggle_wrapper" style="display:inline-block; width:auto;">
												<input type="radio" id="ltr_1" value="ltr" 
												<?php 
												if($first_language['direction'] == 'ltr' )
													echo ' checked="checked" ';
												?> name="options[site_language][1][direction]" 
												class="toggle-radio-button minimal">
												<label for="ltr_1"><?php echo mlx_get_lang('LTR'); ?></label>
												
												<input type="radio" id="rtl_1" 
												<?php 
												if($first_language['direction'] == 'rtl' )
													echo ' checked="checked" ';
												?>
												 value="rtl" name="options[site_language][1][direction]" 
												class="toggle-radio-button minimal">
												<label for="rtl_1"><?php echo mlx_get_lang('RTL'); ?></label>
											</div>
											
											<!--<a class="btn btn-danger pull-right disabled"><i class="fa fa-remove"></i></a>-->
											 
									</div>
									
									<div class="clearfix"></div>
									
									<div class="col-md-4 form-group">
										  <label for="currency_1"><?php echo mlx_get_lang('Currency'); ?> <span class="required">*</span></label>
										  <select class="form-control select2"  name="options[site_language][1][currency]" id="currency_1" >
											<?php if(isset($currency_symbols) && !empty($currency_symbols)) {
												foreach($currency_symbols as $k=>$v)
												{
													
													echo '<option value="'.$k.'"';
													if($first_language['currency'] == $k )
														echo ' selected="selected" ';
													echo '>'.$k.' - '.$v.'</option>';
												}
											}
											?>
										  </select>
									</div>
									
										<?php
										$currency_positions = array();
										$currency_positions ['left'] = "Left";
										$currency_positions ['left_space'] = "Left with Space";
										$currency_positions ['right'] = "Right";
										$currency_positions ['right_space'] = "Right with Space";
										
										?>

									<div class="col-md-4 form-group">
										  <label for="currency_pos_1"><?php echo mlx_get_lang('Currency Position'); ?></label>
										  <select class="form-control select2" name="options[site_language][1][currency_pos]" 
										  id="currency_pos_1" >
											<?php if(isset($currency_positions) && !empty($currency_positions)) {
												foreach($currency_positions as $k=>$v)
												{
													echo '<option value="'.$k.'"';
													if($first_language['currency_pos'] == $k)
														echo ' selected="selected" ';
													echo '>'.mlx_get_lang($v).'</option>';
												}
											}
											?>
										  </select>
										  
									</div>
									
									<div class="col-md-4 form-group" style="display:none;">
											<label for="status_1" style="width:100%;"><?php echo mlx_get_lang('Status'); ?></label>
											 
											<div class="radio_toggle_wrapper" style="display:inline-block; width:auto;">
												<input type="radio" id="status_enable_1" value="enable" 
												<?php 
												/*if((isset($site_language_array) && isset($site_language_array[1]['status']) && 'enable' == $site_language_array[1]['status'])
													|| !isset($site_language_array[1]['status']))
												{
													echo ' checked="checked" ';
												}*/
												if($first_language['status'] == 'enable' )
													echo ' checked="checked" ';
												?> name="options[site_language][1][status]" 
												class="toggle-radio-button minimal">
												<label for="status_enable_1"><?php echo mlx_get_lang('Enable'); ?></label>
												
												<input type="radio" id="status_disable_1" 
												 value="disable" name="options[site_language][1][status]" disabled 
												 <?php 
												/*if(isset($site_language_array) && isset($site_language_array[1]['status']) && 'disable' == $site_language_array[1]['status'])
												{
													echo ' checked="checked" ';
												}*/
												if($first_language['status'] == 'disable' )
													echo ' checked="checked" ';
												?>
												class="toggle-radio-button minimal">
												<label for="status_disable_1"><?php echo mlx_get_lang('Disable'); ?></label>
											</div>
											
											 
									</div>
									
									<div class="clearfix"></div>
									
									<div class="col-md-4 form-group">
									  <label for="thousand_sep_1"><?php echo mlx_get_lang('Thousand Separator for Currecny'); ?></label><br>
									  <input type="text" class="form-control thousand_sep" 
									  name="options[site_language][1][thousand_sep]" id="thousand_sep_1" placeholder="<?php echo mlx_get_lang('Enter Thousand Separator'); ?>" 
									  value="<?php 
									  if(isset($first_language['thousand_sep'])) echo $first_language['thousand_sep']; 
									  else echo ","; ?>">
									  
									</div>
									
									<div class="col-md-4">
									  <label for="decimal_sep_1"><?php echo mlx_get_lang('Decimal separator for Currecny'); ?></label><br>
									  <input type="text" class="form-control decimal_sep" 
									  name="options[site_language][1][decimal_sep]" id="decimal_sep_1" placeholder="<?php echo mlx_get_lang('Enter Decimal Separator'); ?>" 
									  value="<?php 
									  if(isset($first_language['decimal_sep'])) echo $first_language['decimal_sep']; 
									  else echo "."; ?>">
									  
									</div>
									
									<div class="col-md-4 form-group">
									  <label for="num_decimals_1"><?php echo mlx_get_lang('Number of decimals for Currecny'); ?></label><br>
									  <input type="number" class="form-control num_decimals" step="1"
									  name="options[site_language][1][num_decimals]" id="num_decimals_1" placeholder="<?php echo mlx_get_lang('Enter Number of Decimals'); ?>" 
									  value="<?php 
									  if(isset($first_language['num_decimals'])) echo $first_language['num_decimals']; 
									  else echo "2"; ?>">
									  
									</div>
									
									
									
								</div>
							</div>
							
						</div>
					</div>
					
					
                  </div>
				  
				  <div class="box-footer">
						<!--
						<a class="btn btn-default add-lang-btn" ><?php echo mlx_get_lang('Add More Language'); ?></a>
						&nbsp;&nbsp;
						-->
						<label>
							<input type="checkbox" class="minimal" name="remove_old_lang" value="Y">&nbsp;&nbsp;<?php echo mlx_get_lang('Do you want to remove language data/file in case of language change'); ?>.
						</label>
						&nbsp;&nbsp;
						<button name="submit" type="submit" class="btn btn-<?php echo $myHelpers->global_lib->get_skin_class(); ?> pull-right" id="save_publish"><?php echo mlx_get_lang('Save Changes'); ?></button>
				  </div>
				  
              </div>
			  
			  
		  </div>
		  
		  </div>
		  
			
        </section>
		</form>
      </div>

<div class="single-lang-block hide default-lang-block"> 
	<div class="row">
		<div class="col-md-2">
			<div class="row">
				<div class="col-md-12 text-center">
					<label for="default_lang_0" class="">
					  <?php echo mlx_get_lang('Default Language'); ?>
					 </label><br>
					 <input type="radio" class="minimal" id="default_lang_0"  name="options[default_language]" value="" >
				</div>
			</div>
		</div>
		<div class="col-md-10">
			<div class="row">
				
				<div class="col-md-4 form-group">
					
					  <label for="language_0"><?php echo mlx_get_lang('Language'); ?> <span class="required">*</span></label>
					  
					  <select name="options[site_language][0][language]"  id="language_0" required class=" language_list form-control">
						<option value=""><?php echo mlx_get_lang('Select Any Language'); ?></option>
						<?php 
						if(isset($languages) && !empty($languages))
						{
							foreach($languages as $k=>$v)
							{
								echo '<option value="'.$v.'~'.$k.'"';
								echo '>'.ucfirst($v).' ('.$k.')</option>';
							}
						}
						?>
					  </select>
				</div>
				
				<div class="col-md-4 form-group">
					  <label for="timezone_1"><?php echo mlx_get_lang('Timezone'); ?></label>
					  <?php $timezones = DateTimeZone::listIdentifiers(DateTimeZone::ALL);
							$timezone_offsets = array();
							foreach( $timezones as $timezone )
							{
								$tz = new DateTimeZone($timezone);
								$timezone_offsets[$timezone] = $tz->getOffset(new DateTime);
							}

							asort($timezone_offsets);
							$timezone_list = array();
							foreach( $timezone_offsets as $timezone => $offset )
							{
								$offset_prefix = $offset < 0 ? '-' : '+';
								$offset_formatted = gmdate( 'H:i', abs($offset) );

								$pretty_offset = "UTC${offset_prefix}${offset_formatted}";

								$timezone_list[$timezone] = "(${pretty_offset}) $timezone";
							}
					  ?>
					<select class="form-control timezone_list" id="timezone_0" name="options[site_language][0][timezone]">
						  <option value="" selected="selected"><?php echo mlx_get_lang('Select Any Timezone'); ?></option>
						  <?php if($timezone_list) { 
								foreach($timezone_list as $timezonekey=>$timezonevalue) {
								 $timezone_selected = "";
								 ?>
								<option value="<?php echo $timezonekey; ?>" <?php echo $timezone_selected; ?>><?php echo $timezonevalue; ?></option>
						  <?php } } ?>
					</select>
					  
				</div>
				
				
				
				<div class="col-md-4 form-group">
					<label for="direction_0" style="width:100%;"><?php echo mlx_get_lang('Direction'); ?></label>
					 
					 <div class="radio_toggle_wrapper" style="display:inline-block; width:auto;">
						<input type="radio" id="ltr_0" value="ltr" checked="checked"
						name="options[site_language][0][direction]" 
						class="toggle-radio-button">
						<label for="ltr_1"><?php echo mlx_get_lang('LTR'); ?></label>
						
						<input type="radio" id="rtl_0" 
						 value="rtl" name="options[site_language][0][direction]" 
						class="toggle-radio-button">
						<label for="rtl_0"><?php echo mlx_get_lang('RTL'); ?></label>
					</div>
					
					<a class="btn btn-danger pull-right remove-lang-block"><i class="fa fa-remove"></i></a>
						 
				</div>
				
				<div class="clearfix"></div>
				
				<div class="col-md-4 form-group">
					  <label for="currency_0"><?php echo mlx_get_lang('Currency'); ?> <span class="required">*</span></label>
					  <select class="form-control currency_list"  name="options[site_language][0][currency]" id="currency_0" >
						<option value=""><?php echo mlx_get_lang('Select Any Currency'); ?></option>
						<?php if(isset($currency_symbols) && !empty($currency_symbols)) {
							foreach($currency_symbols as $k=>$v)
							{
								echo '<option value="'.$k.'"';
								echo '>'.$k.' - '.$v.'</option>';
							}
						}
						?>
					  </select>
				</div>
				
				
				
				<div class="col-md-4 form-group">
					  <label for="currency_pos_0"><?php echo mlx_get_lang('Currency Position'); ?></label>
					  <select class="form-control currency_pos_list" name="options[site_language][0][currency_pos]" id="currency_pos_0" >
						<?php if(isset($currency_positions) && !empty($currency_positions)) {
							foreach($currency_positions as $k=>$v)
							{
								echo '<option value="'.$k.'"';
								//if(isset($currency_pos) && $currency_pos == $k)
									//echo ' selected="selected" ';
								echo '>'.mlx_get_lang($v).'</option>';
							}
						}
						?>
					  </select>
					  
				</div>
				
				
				<div class="col-md-4 form-group">
						<label for="status_0" style="width:100%;"><?php echo mlx_get_lang('Status'); ?></label>
						 
						<div class="radio_toggle_wrapper" style="display:inline-block; width:auto;">
							<input type="radio" id="status_enable_0" value="enable" 
							checked="checked" name="options[site_language][0][status]" 
							class="toggle-radio-button">
							<label for="status_enable_0"><?php echo mlx_get_lang('Enable'); ?></label>
							
							<input type="radio" id="status_disable_0" 
							 value="disable" name="options[site_language][0][status]" 
							class="toggle-radio-button">
							<label for="status_disable_0"><?php echo mlx_get_lang('Disable'); ?></label>
						</div>
						
						 
				</div>
				
				<div class="clearfix"></div>
				
				<div class="col-md-4 form-group">
				  <label for="thousand_sep_0"><?php echo mlx_get_lang('Thousand Separator for Currecny'); ?></label><br>
				  <input type="text" class="form-control thousand_sep inputtext" 
				  name="options[site_language][0][thousand_sep]" id="thousand_sep_0" placeholder="Enter Thousand Separator" 
				  value="<?php echo ","; ?>">
				  
				</div>
				
				<div class="col-md-4 form-group">
				  <label for="decimal_sep_0"><?php echo mlx_get_lang('Decimal separator for Currecny'); ?></label><br>
				  <input type="text" class="form-control decimal_sep inputtext" 
				  name="options[site_language][0][decimal_sep]" id="decimal_sep_0" placeholder="Enter Decimal separator" 
				  value="<?php echo "."; ?>">
				  
				</div>
				
				<div class="col-md-4 form-group">
				  <label for="num_decimals_0"><?php echo mlx_get_lang('Number of decimals for Currecny'); ?></label><br>
				  <input type="number" class="form-control num_decimals inputtext" step="1"
				  name="options[site_language][0][num_decimals]" id="num_decimals_0" placeholder="Enter Number of decimals" 
				  value="<?php echo "2"; ?>">
				  
				</div>
				
				
				
				
			</div>
		</div>
		
	</div>
</div>