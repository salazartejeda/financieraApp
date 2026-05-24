<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Users extends MY_Controller {

	
	public function index()
	{
		if(!$this->isLogin())
		{
			
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/home_page";
		
		$this->load->view("$theme/header",$data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}
	
	public function manage()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		//$data = $this->uri_check();
		$data = $this->global_lib->uri_check();
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		/*$this->load->library('breadcrumbs');*/
		
		/*if($this->session->userdata('user_type') != 'admin')
			$where = " where customers.asignado = ".$this->session->userdata('user_id')." ";
		else
			$where = "";*/
		
		$data['query'] = $this->Common_model->commonQuery("SELECT * FROM users ORDER by `user_id` asc");	
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/users/manage";
		
		$data['page_title']= 'Administrar Usuario';
		
		$this->load->view("$theme/header",$data);
		

	}
	public function controlAcc()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		if(isset($_POST['submit']))
		{
			if(!empty($_POST['loan_datesG'] ))
			{							
				$date_range = $_POST['loan_datesG'];
				$date_explode = explode('-',$date_range);
				$s_date = trim($date_explode[0]);

				$start_date = $this->global_lib->get_timestamp_from_date($s_date);
				$e_date = trim($date_explode[1]);			

				$end_date = $this->global_lib->get_timestamp_from_date($e_date,'end');
											
				$id_ge = $_POST['usuario_list'];
				if($s_date == $e_date)
					$data['rango_fe'] = $s_date;
				else
					$data['rango_fe'] = $date_range;
				$data['id_ge'] = $id_ge;

				if($id_ge == 0){
					$data['query'] = $this->Common_model->commonQuery("SELECT * FROM acceso where fecha between $start_date and $end_date ORDER by `id_acceso` desc");
					
				}else{
					$data['query'] = $this->Common_model->commonQuery("SELECT * FROM acceso where id_user = $id_ge and fecha between $start_date and $end_date ORDER by `id_acceso` desc");
					
				}
			}else{
				$_SESSION['msg'] = '
					<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
						<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
						
						Especificar Fecha
					</div>
					';
					$hoy = time();
					$dia = $this->global_lib->get_default_date('',$hoy);
					$buscar_dia = $this->global_lib->get_timestamp_from_date($dia,'star');
					$data['query'] = $this->Common_model->commonQuery("SELECT * FROM acceso where fecha >= $buscar_dia ORDER BY id_acceso desc");
			}


			
		}else{
			$hoy = time();
			$dia = $this->global_lib->get_default_date('',$hoy);
			$buscar_dia = $this->global_lib->get_timestamp_from_date($dia,'star');
			$data['query'] = $this->Common_model->commonQuery("SELECT * FROM acceso where fecha >= $buscar_dia ORDER BY id_acceso desc");
		}

		$data['usuarios_lista'] = $this->Common_model->commonQuery("SELECT * FROM users ORDER by `user_id` asc");		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/users/control_acceso";
		
		$data['page_title']= 'Administrar Accesos';
		
		$this->load->view("$theme/header",$data);
		

	}
	
	public function add_new()
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');	
		$data = $this->global_lib->uri_check();
		
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		
		if(isset($_POST['submit']) || isset($_POST['draft']))
		{
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");
			
			$this->form_validation->set_rules('U_name', 'Customer Name', 'trim|required');		
			$this->form_validation->set_rules('User_name', 'Customer Name', 'trim|required');	
            //$this->form_validation->set_rules('User_email', 'Customer Email', 'trim|required');
			$this->form_validation->set_rules('User_p', 'Customer Pass', 'trim|required');
			
			
			if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
				  
				/*if(empty($user_id) || $user_id == 0)
				{	
					$_SESSION['msg'] = '<p class="error_msg">Session Expired.</p>';
					$_SESSION['logged_in'] = false;	
					$this->session->set_userdata('logged_in', false);
					redirect('/logins','location');
				}*/
				
				/*if(isset($_POST['submit']))
					$page_status = 'publish';
				else if(isset($_POST['draft']))
					$page_status = 'draft';
				else
					$page_status = 'draft';*/
				if(isset($caja)){$u_caja = $caja;}else $u_caja = 'N';
				$entry_time = $this->global_lib->get_default_date();				
			
				$entry_date = $this->global_lib->get_timestamp_from_date($entry_time);

				if($this->session->userdata('base_datos') == 'Rio Blanco') { 
					
					if(isset($regional)){$u_regional = $regional;}else $u_regional = 'N';

					$datai = array( 
						'user_name' => trim($U_name),
						'nombres' => trim($User_name),
						'apellidos' => trim($User_ape),
						'user_pass' => md5($User_p),
						'user_email' => trim($User_email),	
						'celular' => trim($User_mobi),
						'estado' => trim($User_state_list),
						'user_type' => trim($User_t_list),
						'id_sucursal' => $sucursal_list,
						'cargo' => trim($User_cargo),
						'user_registered_date' => $entry_date,
						'meta' => $meta,
						'caja' => $u_caja,
						'regional' => $u_regional

						);
				
				}else{
					$datai = array( 
						'user_name' => trim($U_name),
						'nombres' => trim($User_name),
						'apellidos' => trim($User_ape),
						'user_pass' => md5($User_p),
						'user_email' => trim($User_email),	
						'celular' => trim($User_mobi),
						'estado' => trim($User_state_list),
						'user_type' => trim($User_t_list),
						'id_sucursal' => $sucursal_list,
						'cargo' => trim($User_cargo),
						'user_registered_date' => $entry_date,
						'meta' => $meta,
						'caja' => $u_caja
						);
				}
				
				
							
				$idCod = $this->Common_model->commonInsert('users',$datai);
				//asignar cod conse
				$dataC = array(
					'codigo' =>  ucfirst($User_name[0]).ucfirst($User_ape[0]).($idCod),
				);
				$this->Common_model->commonUpdate('users',$dataC,'user_id',$idCod);

				//verifica chec
				if(isset($ad_loans)){$ch_ad_loans = $ad_loans;}else $ch_ad_loans = 'N';
				if(isset($ad_cartera)){$ch_ad_cartera = $ad_cartera;}else $ch_ad_cartera = 'N';
				if(isset($rec_cartera)){$ch_rec_cartera = $rec_cartera;}else $ch_rec_cartera = 'N';
				if(isset($reporte)){$ch_reporte = $reporte;}else $ch_reporte = 'N';
				if(isset($ad_usr)){$ch_ad_usr = $ad_usr;}else $ch_ad_usr = 'N';
				if(isset($desactivar_usr)){$ch_desactivar_usr = $desactivar_usr;}else $ch_desactivar_usr = 'N';
				if(isset($ad_gasto)){$ch_ad_gasto = $ad_gasto;}else $ch_ad_gasto = 'N';
				if(isset($ad_operaciones)){$ch_ad_operaciones = $ad_operaciones;}else $ch_ad_operaciones = 'N';
				if(isset($ad_sucursal)){$ch_ad_sucursal = $ad_sucursal;}else $ch_ad_sucursal = 'N';
				if(isset($ad_ajuste)){$ch_ad_ajuste = $ad_ajuste;}else $ch_ad_ajuste = 'N';
				if(isset($ac_app)){$ch_ac_app = $ac_app;}else $ch_ac_app = 'N';
				if(isset($sbm_basecte)){$ch_sbm_basecte = $sbm_basecte;}else $ch_sbm_basecte = 'N';
				if(isset($sbm_cteAct)){$ch_sbm_cteAct = $sbm_cteAct;}else $ch_sbm_cteAct = 'N';
				if(isset($sbm_cteIna)){$ch_sbm_cteIna = $sbm_cteIna;}else $ch_sbm_cteIna = 'N';
				if(isset($sbm_hacerSP)){$ch_sbm_hacerSP = $sbm_hacerSP;}else $ch_sbm_hacerSP = 'N';
				if(isset($sbm_hitoCreI)){$ch_sbm_hitoCreI = $sbm_hitoCreI;}else $ch_sbm_hitoCreI = 'N';
				if(isset($sbm_listaPre)){$ch_sbm_listaPre = $sbm_listaPre;}else $ch_sbm_listaPre = 'N';
				if(isset($sbm_PresDesem)){$ch_sbm_PresDesem = $sbm_PresDesem;}else $ch_sbm_PresDesem = 'N';
				if(isset($sbm_PresCan)){$ch_sbm_PresCan = $sbm_PresCan;}else $ch_sbm_PresCan = 'N';
				if(isset($sbm_ResCom)){$ch_sbm_ResCom = $sbm_ResCom;}else $ch_sbm_ResCom = 'N';
				if(isset($sbm_GeCart)){$ch_sbm_GeCart = $sbm_GeCart;}else $ch_sbm_GeCart = 'N';
				if(isset($sbm_Cartdia)){$ch_sbm_Cartdia = $sbm_Cartdia;}else $ch_sbm_Cartdia = 'N';
				if(isset($sbm_CartCo)){$ch_sbm_CartCo = $sbm_CartCo;}else $ch_sbm_CartCo = 'N';
				if(isset($sbm_CartVe)){$ch_sbm_CartVe = $sbm_CartVe;}else $ch_sbm_CartVe = 'N';
				if(isset($sbm_ListaNe)){$ch_sbm_ListaNe = $sbm_ListaNe;}else $ch_sbm_ListaNe = 'N';
				if(isset($sbm_indi)){$ch_sbm_indi = $sbm_indi;}else $ch_sbm_indi = 'N';
				if(isset($sbm_proye)){$ch_sbm_proye = $sbm_proye;}else $ch_sbm_proye = 'N';
				if(isset($sbm_DetalleA)){$ch_sbm_DetalleA = $sbm_DetalleA;}else $ch_sbm_DetalleA = 'N';
				if(isset($sbm_pagar_C)){$ch_sbm_pagar_C = $sbm_pagar_C;}else $ch_sbm_pagar_C = 'N';

				if(isset($perImpCte)){$ch_perImpCte = $perImpCte;}else $ch_perImpCte = 'N';
				if(isset($perExCte)){$ch_perExCte = $perExCte;}else $ch_perExCte = 'N';
				if(isset($perImpPres)){$ch_perImpPres = $perImpPres;}else $ch_perImpPres = 'N';
				if(isset($perExPres)){$ch_perExPres = $perExPres;}else $ch_perExPres = 'N';
				if(isset($perElimPres)){$ch_perElimPres = $perElimPres;}else $ch_perElimPres = 'N';
				if(isset($perImpCar)){$ch_perImpCar = $perImpCar;}else $ch_perImpCar = 'N';
				if(isset($perExCar)){$ch_perExCar = $perExCar;}else $ch_perExCar = 'N';
				if(isset($perImpRepo)){$ch_perImpRepo = $perImpRepo;}else $ch_perImpRepo = 'N';
				if(isset($perEXRepo)){$ch_perEXRepo = $perEXRepo;}else $ch_perEXRepo = 'N';
				if(isset($perElimRepo)){$ch_perElimRepo = $perElimRepo;}else $ch_perElimRepo = 'N';

				//validacion cajas
				if(isset($ad_cajas)){$ch_ad_cajas = $ad_cajas;}else $ch_ad_cajas = 'N';
				if(isset($sbm_AbrirCaja)){$ch_sbm_AbrirCaja = $sbm_AbrirCaja;}else $ch_sbm_AbrirCaja = 'N';
				if(isset($sbm_CerrarCaja)){$ch_sbm_CerrarCaja = $sbm_CerrarCaja;}else $ch_sbm_CerrarCaja = 'N';
				if(isset($perAdminCajas)){$ch_perAdminCajas = $perAdminCajas;}else $ch_perAdminCajas = 'N';
				if(isset($perEditarTran)){$ch_perEditarTran = $perEditarTran;}else $ch_perEditarTran = 'N';
				if(isset($perElimTran)){$ch_perElimTran = $perElimTran;}else $ch_perElimTran = 'N';
				if(isset($perExportarTran)){$ch_perExportarTran = $perExportarTran;}else $ch_perExportarTran = 'N';


				$datarol = array(
					'id_user' => $idCod,			
					'ad_cte' => $ad_cte,
					'ad_loans' => $ch_ad_loans,					
					'ad_cartera' => $ch_ad_cartera,
					'ac_app' => $ch_ac_app,
					'rec_catera' => $ch_rec_cartera,
					'reporte' =>  $ch_reporte,
					'ad_usr' => $ch_ad_usr,
					'desactivar_usr' => $ch_desactivar_usr,
					'ad_gasto' => $ch_ad_gasto,
					'operaciones' => $ch_ad_operaciones,
					'ad_sucursal' => $ch_ad_sucursal,
					'ad_ajuste' => $ch_ad_ajuste,
					'sbm_basecte' => $ch_sbm_basecte,
					'sbm_cteAct' => $ch_sbm_cteAct,
					'sbm_cteIna' => $ch_sbm_cteIna,
					'sbm_hacerSP' => $ch_sbm_hacerSP,
					'sbm_hitoCreI' => $ch_sbm_hitoCreI,
					'sbm_listaPre' => $ch_sbm_listaPre,
					'sbm_PresDesem' => $ch_sbm_PresDesem,
					'sbm_PresCan' => $ch_sbm_PresCan,
					'sbm_ResCom' => $ch_sbm_ResCom,
					'sbm_GeCart' => $ch_sbm_GeCart,
					'sbm_Cartdia' => $ch_sbm_Cartdia,
					'sbm_CartCo' => $ch_sbm_CartCo,
					'sbm_CartVe' => $ch_sbm_CartVe,
					'sbm_ListaNe' => $ch_sbm_ListaNe,
					'sbm_indi' => $ch_sbm_indi,
					'sbm_proye' => $ch_sbm_proye,
					'sbm_DetalleA' => $ch_sbm_DetalleA,
					'sbm_pagar_C' => $ch_sbm_pagar_C,
					'cte_imprimir'=>$ch_perImpCte,
					'cte_exportar'=>$ch_perExCte,
					'prest_imprimir'=>$ch_perImpPres,
					'prest_exp'=>$ch_perExPres,
					'prest_eliminar'=>$ch_perElimPres,
					'cart_imprimir'=>$ch_perImpCar,
					'cart_exp'=>$ch_perExCar,
					'repor_imprimir'=>$ch_perImpRepo,
					'repor_exp'=>$ch_perEXRepo,
					'repor_eliminar'=>$ch_perElimRepo,
					'ad_cajas' => $ch_ad_cajas,
					'sbm_AbrirCaja' => $ch_sbm_AbrirCaja,
					'sbm_CerrarCaja' => $ch_sbm_CerrarCaja,
					'perAdminCajas' => $ch_perAdminCajas,
					'perEditarTran' => $ch_perEditarTran,
					'perElimTran' => $ch_perElimTran,
					'perExportarTran' => $ch_perExportarTran

				);
				$idCod = $this->Common_model->commonInsert('roles',$datarol);

				
				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Nuevo Usuario Agregado.
							</div>
							';
				redirect('/Users/manage','location');	
			
			
			}else
				redirect('/main','location');	
		
		}

		if($this->session->userdata('user_type') != 'admin')
			$where = " where clientes.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$data['sucursal_list'] = $this->Common_model->commonQuery("select * from branch $where");
				
		$data['theme']=$theme;
		$data['accion'] = "crear";
		
		$data['content'] = "$theme/users/form_user";
		
		$data['page_title']= 'Crear Usuario';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function edit($u_id = NULL)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
			
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		
		if(isset($_POST['submit']) || isset($_POST['draft']))
		{
			extract($_POST);
			if($cambios == "Y")
			{
				$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
				<a href='#' class='close' title='Close'>
				<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");
				
				$this->form_validation->set_rules('User_name', 'User Name', 'trim|required');
				$this->form_validation->set_rules('U_name', 'User Name', 'trim|required');
				$this->form_validation->set_rules('User_email', 'User Email', 'trim|required');
				//$this->form_validation->set_rules('User_p', 'User Pass', 'trim|required');
				//$p_encri = $this->encryption->encrypt($User_p);

				$entry_time = $this->global_lib->get_default_date();
				if ($this->form_validation->run() != FALSE)
				{
					extract($_POST,EXTR_OVERWRITE);
					
					/*if(isset($_POST['submit']))
						$page_status = 'publish';
					else if(isset($_POST['draft']))
						$page_status = 'draft';
					else
						$page_status = 'draft';*/
					if(isset($caja)){$u_caja = $caja;}else $u_caja = 'N';

					if($User_p == "")
					$us_pass = $m_pass;
					else
					$us_pass = md5($User_p);
					
					$cId = $this->DecryptClientId($user_id);
					$entry_date = $this->global_lib->get_timestamp_from_date($entry_time);
					
					if($this->session->userdata('base_datos') == 'Rio Blanco') {
						
						if(isset($regional)){$u_regional = $regional;}else $u_regional = 'N';

						$datai = array( 
							'user_name' => trim($U_name),
							'codigo' =>  ucfirst($User_name[0]). ucfirst($User_ape[0]).($cId+1),
							//'codigo' => trim($U_codigo),
							'nombres' => trim($User_name),
							'apellidos' => trim($User_ape),
							'user_pass' => $us_pass,
							'user_email' => trim($User_email),	
							'celular' => trim($User_mobi),
							'estado' => trim($User_state_list),
							'user_type' => trim($User_t_list),
							'id_sucursal' => $sucursal_list,
							'cargo' => trim($User_cargo),
							'user_update_date' => $entry_date,
							'meta' => $meta,
							'caja' => $u_caja,
							'regional' => $u_regional																		
							);

					}else{

						$datai = array( 
							'user_name' => trim($U_name),
							'codigo' =>  ucfirst($User_name[0]). ucfirst($User_ape[0]).($cId+1),
							//'codigo' => trim($U_codigo),
							'nombres' => trim($User_name),
							'apellidos' => trim($User_ape),
							'user_pass' => $us_pass,
							'user_email' => trim($User_email),	
							'celular' => trim($User_mobi),
							'estado' => trim($User_state_list),
							'user_type' => trim($User_t_list),
							'id_sucursal' => $sucursal_list,
							'cargo' => trim($User_cargo),
							'user_update_date' => $entry_date,
							'meta' => $meta,
							'caja' => $u_caja																		
							);

					}



					
					
					$result= $this->Common_model->commonUpdate('users',$datai,'user_id',$cId);
					//verifica chec
				if(isset($ad_loans)){$ch_ad_loans = $ad_loans;}else $ch_ad_loans = 'N';
				if(isset($ad_cartera)){$ch_ad_cartera = $ad_cartera;}else $ch_ad_cartera = 'N';
				if(isset($rec_cartera)){$ch_rec_cartera = $rec_cartera;}else $ch_rec_cartera = 'N';
				if(isset($reporte)){$ch_reporte = $reporte;}else $ch_reporte = 'N';
				if(isset($ad_usr)){$ch_ad_usr = $ad_usr;}else $ch_ad_usr = 'N';
				if(isset($desactivar_usr)){$ch_desactivar_usr = $desactivar_usr;}else $ch_desactivar_usr = 'N';
				if(isset($ad_gasto)){$ch_ad_gasto = $ad_gasto;}else $ch_ad_gasto = 'N';
				if(isset($ad_operaciones)){$ch_ad_operaciones = $ad_operaciones;}else $ch_ad_operaciones = 'N';
				if(isset($ad_sucursal)){$ch_ad_sucursal = $ad_sucursal;}else $ch_ad_sucursal = 'N';
				if(isset($ad_ajuste)){$ch_ad_ajuste = $ad_ajuste;}else $ch_ad_ajuste = 'N';
				if(isset($ac_app)){$ch_ac_app = $ac_app;}else $ch_ac_app = 'N';
				if(isset($sbm_basecte)){$ch_sbm_basecte = $sbm_basecte;}else $ch_sbm_basecte = 'N';
				if(isset($sbm_cteAct)){$ch_sbm_cteAct = $sbm_cteAct;}else $ch_sbm_cteAct = 'N';
				if(isset($sbm_cteIna)){$ch_sbm_cteIna = $sbm_cteIna;}else $ch_sbm_cteIna = 'N';
				if(isset($sbm_hacerSP)){$ch_sbm_hacerSP = $sbm_hacerSP;}else $ch_sbm_hacerSP = 'N';
				if(isset($sbm_hitoCreI)){$ch_sbm_hitoCreI = $sbm_hitoCreI;}else $ch_sbm_hitoCreI = 'N';
				if(isset($sbm_listaPre)){$ch_sbm_listaPre = $sbm_listaPre;}else $ch_sbm_listaPre = 'N';
				if(isset($sbm_PresDesem)){$ch_sbm_PresDesem = $sbm_PresDesem;}else $ch_sbm_PresDesem = 'N';
				if(isset($sbm_PresCan)){$ch_sbm_PresCan = $sbm_PresCan;}else $ch_sbm_PresCan = 'N';
				if(isset($sbm_ResCom)){$ch_sbm_ResCom = $sbm_ResCom;}else $ch_sbm_ResCom = 'N';
				if(isset($sbm_GeCart)){$ch_sbm_GeCart = $sbm_GeCart;}else $ch_sbm_GeCart = 'N';
				if(isset($sbm_Cartdia)){$ch_sbm_Cartdia = $sbm_Cartdia;}else $ch_sbm_Cartdia = 'N';
				if(isset($sbm_CartCo)){$ch_sbm_CartCo = $sbm_CartCo;}else $ch_sbm_CartCo = 'N';
				if(isset($sbm_CartVe)){$ch_sbm_CartVe = $sbm_CartVe;}else $ch_sbm_CartVe = 'N';
				if(isset($sbm_ListaNe)){$ch_sbm_ListaNe = $sbm_ListaNe;}else $ch_sbm_ListaNe = 'N';
				if(isset($sbm_indi)){$ch_sbm_indi = $sbm_indi;}else $ch_sbm_indi = 'N';
				if(isset($sbm_proye)){$ch_sbm_proye = $sbm_proye;}else $ch_sbm_proye = 'N';
				if(isset($sbm_DetalleA)){$ch_sbm_DetalleA = $sbm_DetalleA;}else $ch_sbm_DetalleA = 'N';
				if(isset($sbm_pagar_C)){$ch_sbm_pagar_C = $sbm_pagar_C;}else $ch_sbm_pagar_C = 'N';

				if(isset($perImpCte)){$ch_perImpCte = $perImpCte;}else $ch_perImpCte = 'N';
				if(isset($perExCte)){$ch_perExCte = $perExCte;}else $ch_perExCte = 'N';
				if(isset($perImpPres)){$ch_perImpPres = $perImpPres;}else $ch_perImpPres = 'N';
				if(isset($perExPres)){$ch_perExPres = $perExPres;}else $ch_perExPres = 'N';
				if(isset($perElimPres)){$ch_perElimPres = $perElimPres;}else $ch_perElimPres = 'N';
				if(isset($perImpCar)){$ch_perImpCar = $perImpCar;}else $ch_perImpCar = 'N';
				if(isset($perExCar)){$ch_perExCar = $perExCar;}else $ch_perExCar = 'N';
				if(isset($perImpRepo)){$ch_perImpRepo = $perImpRepo;}else $ch_perImpRepo = 'N';
				if(isset($perEXRepo)){$ch_perEXRepo = $perEXRepo;}else $ch_perEXRepo = 'N';
				if(isset($perElimRepo)){$ch_perElimRepo = $perElimRepo;}else $ch_perElimRepo = 'N';

				
				//validacion cajas
				if(isset($ad_cajas)){$ch_ad_cajas = $ad_cajas;}else $ch_ad_cajas = 'N';
				if(isset($sbm_AbrirCaja)){$ch_sbm_AbrirCaja = $sbm_AbrirCaja;}else $ch_sbm_AbrirCaja = 'N';
				if(isset($sbm_CerrarCaja)){$ch_sbm_CerrarCaja = $sbm_CerrarCaja;}else $ch_sbm_CerrarCaja = 'N';
				if(isset($perAdminCajas)){$ch_perAdminCajas = $perAdminCajas;}else $ch_perAdminCajas = 'N';
				if(isset($perEditarTran)){$ch_perEditarTran = $perEditarTran;}else $ch_perEditarTran = 'N';
				if(isset($perElimTran)){$ch_perElimTran = $perElimTran;}else $ch_perElimTran = 'N';
				if(isset($perExportarTran)){$ch_perExportarTran = $perExportarTran;}else $ch_perExportarTran = 'N';

					$datarol = array(
					'id_user' => $cId,
					'ad_cte' => $ad_cte,
					'ad_loans' => $ch_ad_loans,					
					'ad_cartera' => $ch_ad_cartera,
					'rec_catera' => $ch_rec_cartera,
					'reporte' =>  $ch_reporte,
					'ad_usr' => $ch_ad_usr,
					'desactivar_usr' => $ch_desactivar_usr,
					'ac_app' => $ch_ac_app,
					'ad_gasto' => $ch_ad_gasto,
					'operaciones' => $ch_ad_operaciones,
					'ad_sucursal' => $ch_ad_sucursal,
					'ad_ajuste' => $ch_ad_ajuste,
					'sbm_basecte' => $ch_sbm_basecte,
					'sbm_cteAct' => $ch_sbm_cteAct,
					'sbm_cteIna' => $ch_sbm_cteIna,
					'sbm_hacerSP' => $ch_sbm_hacerSP,
					'sbm_hitoCreI' => $ch_sbm_hitoCreI,
					'sbm_listaPre' => $ch_sbm_listaPre,
					'sbm_PresDesem' => $ch_sbm_PresDesem,
					'sbm_PresCan' => $ch_sbm_PresCan,
					'sbm_ResCom' => $ch_sbm_ResCom,
					'sbm_GeCart' => $ch_sbm_GeCart,
					'sbm_Cartdia' => $ch_sbm_Cartdia,
					'sbm_CartCo' => $ch_sbm_CartCo,
					'sbm_CartVe' => $ch_sbm_CartVe,
					'sbm_ListaNe' => $ch_sbm_ListaNe,
					'sbm_indi' => $ch_sbm_indi,
					'sbm_proye' => $ch_sbm_proye,
					'sbm_DetalleA' => $ch_sbm_DetalleA,
					'sbm_pagar_C' => $ch_sbm_pagar_C,
					'cte_imprimir'=>$ch_perImpCte,
					'cte_exportar'=>$ch_perExCte,
					'prest_imprimir'=>$ch_perImpPres,
					'prest_exp'=>$ch_perExPres,
					'prest_eliminar'=>$ch_perElimPres,
					'cart_imprimir'=>$ch_perImpCar,
					'cart_exp'=>$ch_perExCar,
					'repor_imprimir'=>$ch_perImpRepo,
					'repor_exp'=>$ch_perEXRepo,
					'repor_eliminar'=>$ch_perElimRepo,
					'ad_cajas' => $ch_ad_cajas,
					'sbm_AbrirCaja' => $ch_sbm_AbrirCaja,
					'sbm_CerrarCaja' => $ch_sbm_CerrarCaja,
					'perAdminCajas' => $ch_perAdminCajas,
					'perEditarTran' => $ch_perEditarTran,
					'perElimTran' => $ch_perElimTran,
					'perExportarTran' => $ch_perExportarTran
					);
					$idCod = $this->Common_model->commonUpdate('roles',$datarol, 'id_user',$cId);
					
					$_SESSION['msg'] = '
								<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									
									Datos de '.$User_name.' se han actualizado.
							</div>
								';
					redirect('/users/manage','location');	
				
					
				}else
					redirect('/main','location');	
			}else{
					$_SESSION['msg'] = '
								<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									
									No hubo modificaciones del usuario : '.$User_name.'
							</div>
								';
					redirect('/users/manage','location');

				}
		
		}

		if($this->session->userdata('user_type') != 'admin')
			$where = " where clientes.user_id = ".$this->session->userdata('user_id')." ";
		else
			$where = "";
		
		$data['sucursal_list'] = $this->Common_model->commonQuery("select * from branch $where");
		
		$data['user_id'] = $u_id;
		$decId = $this->DecryptClientId($u_id);
		$cur_row = $data['query'] = $this->Common_model->commonQuery("
				select * from users where user_id = $decId");
		
		$data['qRol'] = $this->Common_model->commonQuery("
		select * from roles where id_user = $decId");

		if($cur_row->num_rows() > 0)
		{
			$c_row = $cur_row->row();
			if($c_row->user_id != $this->session->userdata('user_id') &&
			$this->session->userdata('user_type') != 'admin')
			{
				redirect('/users/manage','location');
			}
		}

		
		$data['theme']=$theme;
		$data['accion'] = "editar";
		
		$data['content'] = "$theme/users/form_user";
		
		$data['page_title']= 'Editar Usuario';
		
		$this->load->view("$theme/header",$data);
	}
	
	
	public function EncryptClientId($id)
	{
		return substr(md5($id), 0, 8).dechex($id);
	}

	public function DecryptClientId($id)
	{
		$md5_8 = substr($id, 0, 8);
		$real_id = hexdec(substr($id, 8));
		return ($md5_8==substr(md5($real_id), 0, 8)) ? $real_id : 0;
	}
	
	
	public function uri_check()
	{
		
		$str=uri_string();
		$strs=explode("/",$str);
//		print_r($strs);
		$data['class']='main';
		//echo $strs[1];
		if( isset($strs[1]))   
		{
			$data['func']=$strs[1]; 
			switch ($strs[1])
			{
				case 'home': 
				$data['class']='home';break;
				
			}	
		}
		else {
			$data['func']='home';
			$data['class']='home';
		}	
			
		
		
		//$data1=$this->getSEOfields();
		//$data = array_merge($data,$data1);
		
		return $data;
	}
	
	public function delete($rowid)
	{
			
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='users';
		$pid='user_id';
		$url='/users/manage/';
		$fld='Usuario';	

		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid );
		$rows= $this->Common_model->commonDelete('roles',$rowid,'id_user' );
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
											Usuario Eliminado					
							</div>
							';
		redirect($url,'location','301');
	}
	
	public function user_name_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options=array('where'=>array('user_name'=>$val));
		$user_exsist=$this->Common_model->commonSelect('users',$options);
		//echo $user_exsist->num_rows();die;
		if($user_exsist->num_rows() > 0 )
		{
			$this->form_validation->set_message('user_name_check', ' %s already exsist');
			return FALSE;
		}	
		else
		{	return TRUE;		}
	}
	
	public function user_email_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options=array('where'=>array('user_email'=>$val));
		$user_exsist=$this->Common_model->commonSelect('users',$options);
		//echo $user_exsist->num_rows();die;
		if($user_exsist->num_rows() > 0 )
		{
			$this->form_validation->set_message('user_email_check', ' %s already exsist');
			return FALSE;
		}	
		else
		{	return TRUE;		}
	}	
	
	public function isLogin()	{
		$site_url = site_url();		
		/*if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == TRUE 
		&& isset($_SESSION['site_url']) && $_SESSION['site_url'] == $site_url 
		)*/
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		if(isset($logged_in) && $logged_in == TRUE 
		&& isset($sess_site_url) && $sess_site_url == $site_url)
		{
			return true;		
		}		
		else
		{
			$_SESSION['msg'] = '<p class="error_msg">Primero tienes que iniciar sesión para proceder.</p>';
			return false;
		}
	}

	public function updateState($id_u = Null, $estado = Null) // nw funct
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		$data = $this->global_lib->uri_check();
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
				
		/*if($this->session->userdata('user_type') != 'admin')
			$where = " where customers.asignado = ".$this->session->userdata('user_id')." ";
		else $where = "";*/
		$D_id = $this->global_lib->DecryptClientId($id_u);
		$this->Common_model->commonQuery("UPDATE users SET estado = '".$estado."' WHERE user_id = ".$D_id);

		redirect('/users/manage/','location','301');	

	}
	
	public function desactivarUsuarios() {
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}

		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		$data = $this->global_lib->uri_check();
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$this->Common_model->desactivarUsuariosExceptoAdmin();
		// Asegúrate de llamar al método correspondiente en tu modelo de usuarios para desactivar a los usuarios necesarios.
		// Reemplaza 'user_model' con el nombre de tu modelo de usuarios.

		redirect('/users/manage/','location','301');	
	}
	
	public function ActivarDesactivarUsuarios($estado) {
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
	
		$CI =& get_instance();
		$theme = $CI->config->item('theme');
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
	
		$this->Common_model->activarDesactivarUsuariosExceptoAdmin($estado); // Llama a la función actualizada en el modelo
		redirect('/users/manage/', 'location', '301');    
	}
	
}