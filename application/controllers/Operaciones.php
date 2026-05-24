<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Operaciones extends MY_Controller {	
	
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
			if(isset($_POST['submit']))
			{
				if(!empty($_POST['loan_datesG']))
				{							
					$date_range = $_POST['loan_datesG'];
					$date_explode = explode('-',$date_range);
					$s_date = trim($date_explode[0]);
	
					$start_date = $this->global_lib->get_timestamp_from_date($s_date);
					$e_date = trim($date_explode[1]);
	
					$end_date = $this->global_lib->get_timestamp_from_date($e_date,'end');
												
					$ope = $_POST['operacion_list'];
					$mon = $_POST['moneda_list'];
					/*if($s_date == $e_date)
						$data['rango_fe'] = $s_date;
					else*/
					$data['rango_fe'] = $date_range;
					
					$data['operacion'] = $ope;
					$data['moneda'] = $mon;

					if($this->session->userdata('acc_operaciones') != 'Y')
						$mostrar_para = " id_user = ".$this->session->userdata('user_id')." ";
					else
						$mostrar_para = "";
	
					if($ope == "0"){
						$data['query'] = $this->Common_model->commonQuery("SELECT * FROM gastos where fecha between $start_date and $end_date and $mostrar_para ");
						
					}else{
						$data['query'] = $this->Common_model->commonQuery("SELECT * FROM gastos where operacion = '$ope' and fecha between $start_date and $end_date and $mostrar_para ");
						
					}
				}else{
					$_SESSION['msg'] = '
						<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
							<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
							
							Especificar Fecha
						</div>
						';
						if($this->session->userdata('acc_operaciones') != 'Y')
							$mostrar_para = " where id_user = ".$this->session->userdata('user_id')." ";
						else
							$mostrar_para = "";
						$data['query'] = $this->Common_model->commonQuery("SELECT * FROM gastos $mostrar_para ORDER by `id_gasto` asc");
				}
	
	
				
		}else{
			if($this->session->userdata('acc_operaciones') != 'Y')
				$mostrar_para = " where id_user = ".$this->session->userdata('user_id')." ";
			else
				$mostrar_para = "";
			$data['query'] = $this->Common_model->commonQuery("SELECT * FROM gastos $mostrar_para ORDER by `id_gasto` asc");
		}
		
		
		
		$data['theme']=$theme;
		
		$data['content'] = "$theme/operaciones/manage";
		
		$data['page_title']= 'Administrar Operaciones';
		
		$this->load->view("$theme/header",$data);
		

	}

	public function agregar_det()
	{
		extract($_POST);		
		$this->load->library('Global_lib');		
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$datai = array(
			'id_gasto' => $id_gasto,
			'descripcion' => $descripcion,
			//'unidades' => $unidades,
			'importe' => $importe,
			'deducciones' => $deduccion

		);
		$de_g = $this->Common_model->commonInsert('detalle_gasto', $datai);
		echo $this->EncryptClientId($de_g);
	}
	
	public function delete_det()
	{
		extract($_POST);		
		$this->load->library('Global_lib');		
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$decId = $this->DecryptClientId($id_det);
		
		$ejec= $this->Common_model->commonDelete('detalle_gasto',$decId,'id_det');
		echo $ejec;
	}
	public function sum_total($id_det = null)
	{
		extract($_POST);		
		$this->load->library('Global_lib');		
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$ejec= $this->Common_model->commonQuery("select * from branch $where");
		
		echo $ejec;

	}
	public function add_operacion()
	{
		extract($_POST);		
		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

				//$ID_gasto = 0;
				//Asignacion de id gasto segun operacion
				/*if($operacion == "PAGO")
				{
					$ultimo_gasto= $this->Common_model->commonQuery("SELECT id_gasto, operacion FROM gastos WHERE operacion = 'PAGO' ORDER BY id_gasto DESC limit 1");
					if($ultimo_gasto->num_rows() > 0){
						$row_gasto = $ultimo_gasto->row();
						$u_id_gasto = $row_gasto->id_gasto;
						$ID_gasto = $u_id_gasto + 1;
					}

				}*/
			


				$fecha_pago = $this->global_lib->get_timestamp_from_date($fe_pago);
				//$fecha_ingreso = $this->global_lib->get_timestamp_from_date($fe_ingr);

				$decId = $this->DecryptClientId($user_id);
				$datai = array(	
					
								'fecha' => $fecha_pago,
								'periodo' => $periodo,
								'serie' => $serie,
								'concepto' => trim($concepto),	
								'cedula' => trim($cedula),
								'cargo' => trim($cargo),
								'operacion' => $operacion,
								'moneda' => $moneda,
								'nombre' => trim($nombre),
								'ventanilla' => $sucursal,
								'fecha_ingreso' => time(),
                                'id_user' => $decId
								);

				$idgasto = $this->Common_model->commonInsert('gastos',$datai);
				echo $idgasto;
	}
	public function edit_gasto()
	{
		extract($_POST);
		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$fecha_pago = $this->global_lib->get_timestamp_from_date($fe_pago);
		//$fecha_ingreso = $this->global_lib->get_timestamp_from_date($fe_ingr);

		$decId = $this->DecryptClientId($user_id);
		$id_g = $id_gasto;

		$total_importes = 0;
		$total_deducciones = 0;
		$neto_recibir = 0;

		$q_totales = $this->Common_model->commonQuery("SELECT sum(importe) as total_imp, sum(deducciones) as total_dedu FROM `detalle_gasto` WHERE id_gasto = $id_g");
		if ($q_totales->num_rows() > 0) {
			$totales_row = $q_totales->row();
			if($totales_row->total_imp != NULL)
				$total_importes = $totales_row->total_imp;
			if($totales_row->total_dedu != NULL)
				$total_deducciones =$totales_row->total_dedu;
			$neto_recibir = $total_importes - $total_deducciones;
		} else {
			$total_importes = 0;
			$total_deducciones = 0;
			$neto_recibir = 0;
		}
		
		$datai = array( 								
						//'ini_periodo' => $start_date,
						//'fin_periodo' => $end_date,						
						'fecha' => $fecha_pago,
						'periodo' => $periodo,
						'serie' => $serie,
						'concepto' => trim($concepto),	
						'cedula' => trim($cedula),
						'cargo' => trim($cargo),
						'operacion' => $operacion,
						'moneda' => $moneda,
						'nombre' => trim($nombre),
						'ventanilla' => $sucursal,
						//'fecha_ingreso' => $fecha_ingreso,
						'fecha_ingreso' => time(),
						'id_user' => $decId,
						/*'total_ingresos' => $t_ingreso,
						'importe' => $importe,
						'total_deducciones' => $t_deduccion,
						'net_recibir' => $neto*/
						'total_ingresos' => $total_importes,
						'importe' => $total_importes,
						'total_deducciones' => $total_deducciones,
						'net_recibir' => $neto_recibir

		);								

		$idgasto = $this->Common_model->commonUpdate('gastos',$datai, 'id_gasto', $id_g);
		//$result= $this->Common_model->commonUpdate('users',$datai,'user_id',$cId);
		//echo $idgasto;
		//redirect('/gastos/manage','location');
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
		
		$data['sucursal_list'] = $this->Common_model->commonQuery("select * from branch");
				
		$data['theme']=$theme;
		$data['accion'] = "crear";
		
		$data['content'] = "$theme/operaciones/form_gastos";
		
		$data['page_title']= 'Ingresar Operaciones';
		
		$this->load->view("$theme/header",$data);
		
	}
	
	public function edit($g_id = NULL)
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
		
		$data['sucursal_list'] = $this->Common_model->commonQuery("select * from branch");
		
		$data['ga_id'] = $g_id;
		$deGId = $this->DecryptClientId($g_id);
		$cur_row = $data['gasto'] = $this->Common_model->commonQuery("
				select * from gastos where id_gasto = $deGId");
		
		$det_row = $data['detalles'] = $this->Common_model->commonQuery("
				select * from detalle_gasto where id_gasto = $deGId");
		

		$data['theme']=$theme;
		$data['accion'] = "editar";
		
		$data['content'] = "$theme/operaciones/form_gastos";
		
		$data['page_title']= 'Editar Operaciones';
		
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
		
		return $data;
	}
	
	public function delete($rowid)
	{	
		$CI =& get_instance();
		$this->load->library('Global_lib');
		if(!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');
			
		$tbl='gastos';
		$tbl2='detalle_gasto';
		$pid='id_gasto';
		$url='/operaciones/manage/';
		$fld='Usuario';	

		$rows= $this->Common_model->commonDelete($tbl,$rowid,$pid);
		$rows= $this->Common_model->commonDelete($tbl2,$rowid,$pid);
		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
											Operacion Eliminada
							</div>
							';
		redirect($url,'location','301');
	}

	public function comprobante($c_id = null)
	{
		if(!$this->isLogin())
		{
			redirect('/logins','location');
		}
		if($c_id == NULL)
		{
			redirect('/customer/manage','location');
		}
		
		$CI =& get_instance();
		$theme = $CI->config->item('theme') ;
		
		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();
		$data['myHelpers']=$this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$data['theme']=$theme;
		$deGId = $c_id;		
		$cur_row = $data['gasto'] = $this->Common_model->commonQuery("
				select * from gastos where id_gasto = $deGId");
		
		$det_row = $data['detalles'] = $this->Common_model->commonQuery("
				select * from detalle_gasto where id_gasto = $deGId");		
		
		$option_meta = $this->Common_model->commonQuery("select * from options");	
		if($option_meta->num_rows() > 0)
		{
			foreach($option_meta->result() as $row)
			{
				
				$data["$row->option_key"] = $row->option_value;
			}
		}		
		
		$this->load->view("$theme/operaciones/com_pago",$data);
		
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
}