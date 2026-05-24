<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

include(APPPATH.'config/database.php');

class Logins extends MY_Controller {

	public function index()
	{
		$this->login();
	}
	
	
	public function login()
	{
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		$site_url = site_url();	
		$branding = $this->global_lib->get_branding();
		
		if(isset($_POST['submit']))
		{
			
			$username=$_POST['username'];
			$userpass=$_POST['userpass'];
			$this->load->model('Common_model');

			$sql="select * from users where user_name='".$username."' and user_pass = '".md5($userpass)."'";
			$detail = $this->Common_model->commonQuery($sql);
			
			if($detail->num_rows()>0)
			{
				$data=$detail->row();
				if($data->estado == "Inactivo" && $data->user_id !=  1){

					$_SESSION['msg'] = '<p class="error_msg">Cuenta Inactiva, Consulte con su Administrador</p>';
				
				redirect('/logins/','location');

				}else{
					$newdata = array(  
						'username'  => $username, 
						'user_name'     => $data->user_name,
						'user_email'     => $data->user_email, 
						'user_id'     => $data->user_id,
						'user_type'     => $data->user_type, 
						'user_status'     => $data->user_status, 
						'logged_in' => TRUE,
						'is_expired' => false,
						'site_url' => $site_url,
						'estado'=> $data->estado,
						'user_regional' => $data->regional,
						'base_datos' => 'INV_PRINS',
						'base_datos_nombre' => $branding['company_trade_name']
						);
					foreach($newdata as $k=>$v)
					{
						$_SESSION[$k] = $v;
					}

					$datosss = array( 
						'id_user' => $data->user_id,
						'fecha' => time(),
						'medio' => "WEB"
						);
					
					$cu = $this->Common_model->commonInsert('acceso',$datosss);
					$idusr = $data->user_id;
					$sqlrol = $this->Common_model->commonQuery("select * from roles where id_user = $idusr");
					$rowRol = $sqlrol->row();
					$newdataRl = array(  
						'acc_cte'  => $rowRol->ad_cte, 
						'acc_loans'     => $rowRol->ad_loans,
						'acc_cart'     => $rowRol->ad_cartera, 
						'rec_cart'     => $rowRol->rec_catera, 
						'acc_repor'     => $rowRol->reporte, 
						'acc_usr'     => $rowRol->ad_usr,
						'acc_gasto'     => $rowRol->ad_gasto,
						'acc_desactivar_usr'     => $rowRol->desactivar_usr,
						'acc_operaciones'     => $rowRol->operaciones,
						'ad_sucu'     => $rowRol->ad_sucursal,
						'ad_ajust'     => $rowRol->ad_ajuste,
						'sbm_basecte' => $rowRol->sbm_basecte,
						'sbm_cteAct' => $rowRol->sbm_cteAct,
						'sbm_cteIna' => $rowRol->sbm_cteIna,
						'sbm_hacerSP' => $rowRol->sbm_hacerSP,
						'sbm_hitoCreI' => $rowRol->sbm_hitoCreI,
						'sbm_listaPre' => $rowRol->sbm_listaPre,
						'sbm_PresDesem' => $rowRol->sbm_PresDesem,
						'sbm_PresCan' => $rowRol->sbm_PresCan,
						'sbm_ResCom' => $rowRol->sbm_ResCom,
						'sbm_GeCart' => $rowRol->sbm_GeCart,
						'sbm_Cartdia' => $rowRol->sbm_Cartdia,
						'sbm_CartCo' => $rowRol->sbm_CartCo,
						'sbm_CartVe' => $rowRol->sbm_CartVe,
						'sbm_ListaNe' => $rowRol->sbm_ListaNe,
						'sbm_indi' => $rowRol->sbm_indi,
						'sbm_proye' => $rowRol->sbm_proye,
						'sbm_DetalleA' => $rowRol->sbm_DetalleA,
						'sbm_pagar_C' => $rowRol->sbm_pagar_C,
						'cte_imprimir'=> $rowRol->cte_imprimir,
						'cte_exportar'=> $rowRol->cte_exportar,
						'prest_imprimir'=> $rowRol->prest_imprimir,
						'prest_exp'=> $rowRol->prest_exp,
						'prest_eliminar'=> $rowRol->prest_eliminar,
						'cart_imprimir'=> $rowRol->cart_imprimir,
						'cart_exp'=> $rowRol->cart_exp,
						'repor_imprimir'=> $rowRol->repor_imprimir,
						'repor_exp'=> $rowRol->repor_exp,
						'repor_eliminar'=> $rowRol->repor_eliminar,
						'ad_cajas' => $rowRol->ad_cajas,
						'sbm_AbrirCaja' => $rowRol->sbm_AbrirCaja,
						'sbm_CerrarCaja' => $rowRol->sbm_CerrarCaja,
						'perAdminCajas' => $rowRol->perAdminCajas,
						'perEditarTran' => $rowRol->perEditarTran,
						'perElimTran' => $rowRol->perElimTran,
						'perExportarTran' => $rowRol->perExportarTran


						);
					foreach($newdataRl as $k=>$v)
					{
						$_SESSION[$k] = $v;
					}
					$this->session->set_userdata($newdata);
					$this->session->set_userdata($newdataRl);
					
					redirect('/main/','location');
				}
			}
			else
			{	
				 $_SESSION['msg'] = '<p class="error_msg">Usuario o Contraseña Incorrecto</p>';
				 $data['theme'] = $theme;
				 $data['branding'] = $branding;
				 $this->load->view($theme . '/login',$data);
			}

		}
		else{
			
			$data['theme'] = $theme;
			$data['branding'] = $branding;
			$this->load->view($theme . '/login', $data);
			 
		}
	}
	
	public function logout()
	{
		
		$newdata = array(  'username', 
						'user_name',
						'user_email', 
						'user_id', 
						'user_type', 
						'user_status', 
						'site_url',
						'estado',
						'user_regional',
						'base_datos',
						'base_datos_nombre'
						);
		foreach($newdata as $k=>$v)
		{
			unset($_SESSION[$v]);
		}
		$this->session->unset_userdata($newdata);
		$this->session->set_userdata('logged_in', false);
		$_SESSION['logged_in'] = false;		
		$_SESSION['msg'] = '<p class="success_msg">Ha cerrado sesiòn</p>';
		redirect('/logins','location');	
		
	}
}
