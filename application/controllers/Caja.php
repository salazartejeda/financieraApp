<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';

class Caja extends MY_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model('Caja_model');
        $this->load->model('Transaccion_model');
                
    }

    public function manageTransacciones(){
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

        $data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
        
        $caja_abierta = $this->Caja_model->validar_caja_abierta();
        if($caja_abierta) {
            $datosTransaciones = $this->Caja_model->get_transaccionesCajaAbierta();
            if($datosTransaciones == false){
                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error para obtener detalles.
            </div>';
            $data['Caja'] ="";

            }else{
                $idCaja = $this->Caja_model->obtener_caja_abierta($this->session->userdata('user_id'));
                $data['transacciones'] = $datosTransaciones;                
                $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_caja();
                $data['detalle_caja_dolar'] =  $this->Caja_model->obtener_reporte_caja_dolar($idCaja);
                if($caja_abierta)
                    $data['Caja'] ="open";
                else
                    $data['Caja'] ="close";
            }
            
            
        }else {
            //$data['transacciones'] = array();
            //$data['detalle_caja'] =  array();    
          //  $IDaCajaUser = $this->Caja_model->obtener_Idcaja($this->session->userdata('user_id')); 
          $estadoCajaUser = 2;       
         $user = $this->session->userdata('user_id');
         $UltimaCaja = $this->Caja_model->get_UltimaCaja($user);
        if($UltimaCaja != false){
              $idcajauser = $UltimaCaja['id'];
              $estadoCajaUser = $UltimaCaja['abierto'];
        }

       //$IDaCajaUser = $this->Caja_model->obtener_Idcaja($this->session->userdata('user_id'));
      //  $estadoDecaja = $this->Caja_model->get_estadoCaja($IDaCajaUser);
       // if($IDaCajaUser != 2 && $caja_abierta != false)
     //  if($caja_abierta == null && $estadoDecaja != 2)
        if($caja_abierta == false && $estadoCajaUser != 2 && $UltimaCaja != false)
        {
            //$id_LastCierre = $this->Transaccion_model->get_idCierre($IDaCajaUser);
			//$id_lastEncr = $this->EncryptClientId($id_LastCierre["id"]);
            redirect('/caja/reporteCaja/'.$this->EncryptClientId($idcajauser),'location');

        }else
        {
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No tiene caja abierta.
        </div>';
        $data['Caja'] ="close";

        }

       

        }
        

        //$data["transacciones"] = $this->Transaccion_model->get_transacciones();

        $data['theme'] = $theme;     

        $data['content'] = "$theme/caja/adminTransacciones";        
		$data['page_title'] = 'Transacciones';
        $theme = $this->theme;
        $this->load->view("$theme/header", $data);
    }
    public function manageTransaccionesSUP($idCaja){
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

        $data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

        $data['transacciones'] = array();                
        $data['detalle_caja'] =  array();

        $DecId = $this->DecryptClientId($idCaja);
        $datosTransaciones = $this->Caja_model->get_transacciones($DecId);
        if($datosTransaciones == false){
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
        Error para obtener detalle.
        </div>';
        }else{
            $data['transacciones'] = $datosTransaciones;                
            $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_cajaAdmin($DecId);
        }       

        //$data["transacciones"] = $this->Transaccion_model->get_transacciones();

        $data['theme'] = $theme;
        $data['Caja'] = "open"; //ES necesario para mostrar todos lo controles
        $data['idCaja'] = $idCaja;
        $data['content'] = "$theme/caja/adminTransaccionesSUP";  
        $data['estadoCaja'] = 1;
		$data['page_title'] = 'Transacciones';
        $theme = $this->theme;
        $this->load->view("$theme/header", $data);
    }
    public function manageCajas(){
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

        $data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

        //SE valida si el usuario tiene permiso para administrar las cajas
        /*$caja_abierta = $this->Caja_model->validar_caja_abierta();
        if($caja_abierta) {
            $datosTransaciones = $this->Caja_model->get_transaccionesCajaAbierta();
            if($datosTransaciones == false){
                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error para obtener detalle.
            </div>';

            }else{
                $data['transacciones'] = $datosTransaciones;
                $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_caja();
            }
            
            
        }else {
            $data['transacciones'] = array();
            $data['detalle_caja'] =  array();
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No tiene caja abierta.
        </div>';
        }*/
        $tipo_user = $this->session->userdata('user_type');
        $idUser = $this->session->userdata('user_id');

        if($tipo_user == 'admin'){
            $query = $this->Caja_model->get_Cajas();
        }else{
            $query = $this->Caja_model->get_CajasUser($idUser);
        }


        //query = $this->Caja_model->get_Cajas();
        if($query ==false){            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No hay Cajas.</div>';
            //$data["Cajas"] = array();
        }else
            $data["Cajas"] = $query;

        $data['theme'] = $theme;     

        $data['content'] = "$theme/caja/adminCajas";
		$data['page_title'] = 'Admin. Cajas';
        $theme = $this->theme;
        $this->load->view("$theme/header", $data);
    }
    public function abrir_cajaSUP()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        if (isset($_POST['submit'])) {
            extract($_POST);            
           
            //Valida si el monto es mayor a cero
           // $this->form_validation->set_rules('monto_apertura', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('monto_apertura', 'Monto', 'required|greater_than_equal_to[0]');
            $this->form_validation->set_rules('monto_apertura_dolar', 'Monto',  'required|greater_than_equal_to[0]');
            if ($this->form_validation->run() != FALSE && ($monto_apertura > 0 || $monto_apertura_dolar > 0))
			{
				    extract($_POST,EXTR_OVERWRITE);                    

                    if($this->Caja_model->crearCajaUser($monto_apertura, $usr_list, $monto_apertura_dolar)){

                        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Se creo caja con monto de  C$'.$monto_apertura.' Cordobas, y $'.$monto_apertura_dolar.' Dolares.
                    </div>';

                    //redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location');
                    
    
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error en la creacion de Caja.
                    </div>';
                    }
                    
       // $data['content'] = "$theme/caja/form_cajaAdmin";
                    redirect('/caja/abrir_formCaja/1','location');
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Datos no validos para el formulario C$'.$monto_apertura.', $'.$monto_apertura_dolar.'...Intente de nuevo
                </div>';
                
                redirect('/caja/abrir_formCaja/1','location');

            }

        
        }
        
        
    }
    public function abrir_formCaja($tipo)
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;

       $montoAperturar = 0;
       $montoAperturarDolar = 0;
       $blockInput = 0; 
       $abierto =0;
     //  $estadoMicaja  = $this->Caja_model->get_Caja($this->session->userdata('user_id'));
     $user = $this->session->userdata('user_id');
     $UltimaCaja = $this->Caja_model->get_UltimaCaja($user);
     if($UltimaCaja != false){
         $idcajauser = $UltimaCaja['id'];
         $estadoCajaUser = $UltimaCaja['abierto'];
     


       //valida si tiene caja
     //  if($estadoCajaUser != false){
        //$montoAperturar = 9999;
         $montoAperturar = $this->Caja_model->montoAperturaCaja($this->session->userdata('user_id'), $idcajauser);
         $montoAperturarDolar = $this->Caja_model->montoAperturaCajaDolar($this->session->userdata('user_id'), $idcajauser);
       //  $datosC = $estadoMicaja->row();
       //  $abierto = $datosC->abierto;
       $abierto = $estadoCajaUser;
       
        //  if($datosC->abierto == 1 && $this->session->userdata('perAdminCajas') != 'Y' ){
       /* if($datosC->abierto == 1){

            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Su caja se encuentra Abierta.
                    </div>';
         $blockInput = 1; 
        }*/
        $data['MontoApertura'] = $montoAperturar;
        $data['MontoAperturaDolar'] = $montoAperturarDolar;


       }else{
        if($tipo == '2'){
            $blockInput = 2;
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Validar estado de su caja con el administrador.
        </div>';
        }
       }
       
       
      
       $data['query'] = $this->Common_model->commonQuery("SELECT user_id from users where user_id NOT IN (SELECT usuario_apertura from cajas)");

      //  $data['query2'] = $this->Common_model->commonQuery("select usuario_apertura from cajas");
      if($tipo == '1'){
        $data['content'] = "$theme/caja/form_caja";       

      }else{
        $data['content'] = "$theme/caja/form_cajaAdmin";
        if($abierto == 1){

            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Su caja se encuentra Abierta.
                    </div>';
         $blockInput = 1; 
        }
      }




         $data['blockInput'] = $blockInput;
		$data['page_title'] = 'Caja';
        $data['accion'] = 'crear';
        $this->load->view("$theme/header", $data);
        
    }
    public function transferir_entre_sucu()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;

        if (isset($_POST['submit'])) {
            extract($_POST);           
            $this->form_validation->set_rules('monto_transferir', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('usr_destino', 'Destino',  'required');
            $this->form_validation->set_rules('tipo_deno', 'Destino',  'required');
            $this->form_validation->set_rules('sucu_dest', 'Destino',  'required');
            $this->form_validation->set_rules('sucu_origen', 'Destino',  'required');


            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                $monto = $monto_transferir;

                $UserDest = $this->DecryptClientId($usr_destino);
                //$id_Caja_destino = $this->Caja_model->obtener_caja_abierta($usr_destino);
                $id_Caja_destino = $this->Caja_model->obtener_caja_abierta_sucu_destino($UserDest, $sucu_dest);
                //$DecId = $this->DecryptClientId($id_Caja);
                $usr_origen = $this->session->userdata('user_id');
                $id_Caja_origen = $this->Caja_model->obtener_caja_abierta($usr_origen);
                if($id_Caja_origen != False){

                    if($id_Caja_destino != False){
                    
                        if($tipo_deno == "CORDOBA"){
                            $Detalle_Caja = $this->Caja_model->obtener_reporte_cajaAdmin($id_Caja_origen);
                        
                        }
                        if($tipo_deno == "DOLAR"){
                            $Detalle_Caja = $this->Caja_model->obtener_reporte_caja_dolar($id_Caja_origen);
                        
                        }

                        if($Detalle_Caja['saldo_actual'] > 0){
                            if($Detalle_Caja['saldo_actual'] < $monto_transferir){
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Caja tiene fondos para tranferir maximo '.$Detalle_Caja['saldo_actual'].' </div>';
                            }else{

                              $id_tranf = $this->Transaccion_model->registrar_transferencia_entre_sucu($monto_transferir, $id_Caja_destino, $id_Caja_origen, $usr_origen, $tipo_deno, $UserDest, $sucu_dest);
                              //  $id_tranf = false;
                               if($id_tranf != false){
                                        $_SESSION['msg'] = '<div class="alert alert-info alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    Transferencia exitosa. </div>';
                                
                               }else{
                                     $_SESSION['msg'] = '<div class="alert alert-info alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    Error durante la tranferencia... </div>';
                                }
                            }
                        }else{
                            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Caja no tiene fondos para tranferir  </div>';
                        }
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error, Caja destino debe estar abierta. </div>';
                    
                    }

                }else{
                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    Error, Su caja debe estar abierta para realizar transferencias. </div>';
                
                }
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Error, Verificar valores del Formulario.
                </div>';

                }
        
        }
        
        $data['query'] = $this->Common_model->commonQuery("select * from users inner join cajas on users.user_id = cajas.usuario_apertura");
        $data['content'] = "$theme/caja/form_transferencia";
        $data['active_group'] = $this->load->database('', TRUE)->database;
		$data['page_title'] = 'Transferencia';
        $data['accion'] = 'crear';
        $this->load->view("$theme/header", $data);
        
    }
    public function abrir_formTransf()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;

        if (isset($_POST['submit'])) {
            extract($_POST);           
            $this->form_validation->set_rules('monto_transferir', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('usr_destino', 'Destino',  'required');
            $this->form_validation->set_rules('tipo_deno', 'Destino',  'required');


            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                $monto = $monto_transferir;
            
                $id_Caja_destino = $this->Caja_model->obtener_caja_abierta($usr_destino);
                $usr_origen = $this->session->userdata('user_id');
                $id_Caja_origen = $this->Caja_model->obtener_caja_abierta($usr_origen);
                if($id_Caja_origen != False){

                    if($id_Caja_destino != False){
                    
                        if($tipo_deno == "CORDOBA"){
                            $Detalle_Caja = $this->Caja_model->obtener_reporte_cajaAdmin($id_Caja_origen);
                        
                        }
                        if($tipo_deno == "DOLAR"){
                            $Detalle_Caja = $this->Caja_model->obtener_reporte_caja_dolar($id_Caja_origen);
                        
                        }

                        if($Detalle_Caja['saldo_actual'] > 0){
                            if($Detalle_Caja['saldo_actual'] < $monto_transferir){
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Caja tiene fondos para tranferir maximo '.$Detalle_Caja['saldo_actual'].' </div>';
                            }else{

                               $id_tranf = $this->Transaccion_model->registrar_transferencia($monto_transferir, $id_Caja_destino, $id_Caja_origen, $usr_origen, $tipo_deno, $usr_destino);

                               if($id_tranf != false){
                                        $_SESSION['msg'] = '<div class="alert alert-info alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    Transferencia exitosa. </div>';
                                
                               }else{
                                     $_SESSION['msg'] = '<div class="alert alert-info alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    Error durante la tranferencia... </div>';
                                }
                            }
                        }else{
                            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Caja no tiene fondos para tranferir  </div>';
                        }
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error, Caja destino debe estar abierta. </div>';
                    
                    }

                }else{
                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    Error, Su caja debe estar abierta para realizar transferencias. </div>';
                
                }
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Error, Verificar valores del Formulario.
                </div>';

                }
        
        }
        
        $data['query'] = $this->Common_model->commonQuery("select * from users inner join cajas on users.user_id = cajas.usuario_apertura");
        $data['content'] = "$theme/caja/form_transferencia";
        $data['active_group'] = $this->load->database('', TRUE)->database;
		$data['page_title'] = 'Transferencia';
        $data['accion'] = 'crear';
        $this->load->view("$theme/header", $data);
        
    }
    public function abrir_caja()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //

        if (isset($_POST['submit'])) {
            extract($_POST);           
           
            //Valida si el monto es mayor a cero
            //$this->form_validation->set_rules('monto_apertura', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('monto_apertura', 'Monto',  'required|greater_than_equal_to[0]');
           // $this->form_validation->set_rules('monto_apertura_dolar', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('monto_apertura_dolar', 'Monto',  'required|greater_than_equal_to[0]');

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                $monto = $monto_apertura;
                $monto_dolar = $monto_apertura_dolar;

               /* $caja_abierta = $this->Caja_model->validar_caja_abierta();
                if ($caja_abierta) {
                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    Error. Debe cerrar caja para abrir nueva.
                </div>';
                } else {*/
                   /* $estadoMicaja  = $this->Caja_model->get_Caja($this->session->userdata('user_id'));
                    $datosC = $estadoMicaja->row();
                    $idcajauser = $datosC->id;*/
                    $user = $this->session->userdata('user_id');
                    $UltimaCaja = $this->Caja_model->get_UltimaCaja($user);
                    if($UltimaCaja != false){
                        $idcajauser = $UltimaCaja['id'];
                        $estadoCajaUser = $UltimaCaja['abierto'];
                        
                        if($this->Caja_model->abrirCaja($monto, $idcajauser, $monto_dolar, $estadoCajaUser,$user)){

                            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Se abre Caja con exito.
                        </div>';
                        redirect('/caja/manageTransacciones/','location');
        
                        }else{
                            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Error. No se abre caja
                        </div>';
                        }  
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error. Consultar con administrador
                    </div>';
                    }  
                                      
               // }
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Error, Verficar monto de Apertura.
                </div>';

                    }
        
        }

        //query'] = $this->Common_model->commonQuery("select * from users");

       /*$montoAperturar = 0;
       $blockInput = 0; 
       $estadoMicaja  = $this->Caja_model->get_Caja($this->session->userdata('user_id'));
       //valida si tiene caja
       if($estadoMicaja != false){
        //$montoAperturar = 9999;
         $montoAperturar = $this->Caja_model->montoAperturaCaja($this->session->userdata('user_id'));
         $datosC = $estadoMicaja->row();
         if($datosC->abierto == 1 && $this->session->userdata('perAdminCajas') != 'Y' ){
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Su caja se encuentra Abierta.
                    </div>';
         $blockInput = 1; 
        }


       }
       
       $data['blockInput'] = $blockInput;
       $data['MontoApertura'] = $montoAperturar;
       $data['query'] = $this->Common_model->commonQuery("SELECT user_id from users where user_id NOT IN (SELECT usuario_apertura from cajas)");

      //  $data['query2'] = $this->Common_model->commonQuery("select usuario_apertura from cajas");
      if($tipo == '1')
        $data['content'] = "$theme/caja/form_caja";        
     else
         $data['content'] = "$theme/caja/form_cajaAdmin";

		$data['page_title'] = 'Caja';
        $data['accion'] = 'crear';
        $this->load->view("$theme/header", $data);*/
        
    }
    public function edit_Caja($id_Caja)
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        $data['id_caja'] = $id_Caja;

        $DecId = $this->DecryptClientId($id_Caja);
        $result = $this->Caja_model->get_datosCaja($DecId);
        if( $result == false){
            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error al obtener la informacion.
        </div>';
            
        }else{
            $data['datos'] = $result;
        }
        $data['query'] = $this->Common_model->commonQuery("select * from users");
        $data['content'] = "$theme/caja/form_caja";        
		$data['page_title'] = 'Caja';
        $data['id_caja'] = $id_Caja;
        $data['accion'] = "editar";
        $this->load->view("$theme/header", $data);        
    }
    public function cerrar_caja()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        $idCajaAbierta = $this->Caja_model->obtener_caja_abierta($this->session->userdata('user_id'));
        $idCAjaEncr = $this->EncryptClientId($idCajaAbierta);
        if (isset($_POST['submit'])) {
            extract($_POST);           
           
            //Valida si el monto es mayor a cero
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required|greater_than[0]');
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required');
            $this->form_validation->set_rules('monto', 'Monto', 'required');
            $this->form_validation->set_rules('monto_d', 'Monto', 'required');

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                $monto = $monto;
                $monto_dolar = $monto_d;

                $caja_abierta = $this->Caja_model->validar_caja_abierta();
                $id_LastCierre = $this->Transaccion_model->get_idCierre($idCajaAbierta);

                $id_lastEncr = $this->EncryptClientId($id_LastCierre["id"]);
                if ($caja_abierta) {
                    if($this->Caja_model->close_caja($monto, $monto_dolar, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05, $deno_0_01, $deno_100_d, $deno_50_d, $deno_20_d, $deno_10_d, $deno_5_d, $deno_1_d)){

                        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Caja cerrada con exito.
                    </div>';
                    redirect('/caja/reporteCajaTotal/'.$idCAjaEncr.'/'.$id_lastEncr,'location');
    
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error al cerrar la caja
                    </div>';
                    }
                    
                }else{
                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    No tiene caja abierta.
                </div>';                    
                                        
                }
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Monto ingresado no es valido.
                </div>';
                redirect('/caja/CierreCajaDeno/'.$idCAjaEncr,'location');

            }
        
        }
      /*  $data['query'] = $this->Common_model->commonQuery("select * from users");
        $data['content'] = "$theme/caja/form_caja";        
        $data['accion'] = 'crear';
		$data['page_title'] = 'Caja';
        $this->load->view("$theme/header", $data);*/
        
    }
    public function cerrar_cajaSUP()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        if (isset($_POST['submit'])) {
            extract($_POST);           
           
            //Valida si el monto es mayor a cero
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('monto_cierre', 'Monto', 'required');

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                $monto = $monto_cierre;
                $DecIdCaja = $this->DecryptClientId($id_Caja);
               
                if($this->Caja_model->close_cajaSUP($monto, $usr_list, $DecIdCaja)){

                    $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    Caja cerrada con exito.
                </div>';

                }else{
                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    Error al cerrar la caja
                </div>';
                }
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Monto ingresado no es valido.
                </div>';

            }
        
        }
        $query = $this->Caja_model->get_Cajas();
        if($query ==false){            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No hay Cajas.</div>';
            //$data["Cajas"] = array();
        }else
            $data["Cajas"] = $query;

        $data['theme'] = $theme;     

        $data['content'] = "$theme/caja/adminCajas";
		$data['page_title'] = 'Admin. Cajas';
        $theme = $this->theme;
        $this->load->view("$theme/header", $data);
        
    }

    public function modificar_cerrar_cajaSUP()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        if (isset($_POST['submit'])) {
            extract($_POST);           
           
            //Valida si el monto es mayor a cero
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('monto_cierre', 'Monto', 'required');

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                $monto = $monto_cierre;
                $DecIdCaja = $this->DecryptClientId($id_Caja);
               
                if($this->Caja_model->edit_close_cajaSUP($monto, $usr_list, $DecIdCaja)){

                    $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    Cierre modificado con exito.
                </div>';

                }else{
                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    Error al cerrar la caja
                </div>';
                }
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Monto ingresado no es valido.
                </div>';

            }
        
        }
        $query = $this->Caja_model->get_Cajas();
        if($query ==false){            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No hay Cajas.</div>';
            //$data["Cajas"] = array();
        }else
            $data["Cajas"] = $query;

        $data['theme'] = $theme;     

        $data['content'] = "$theme/caja/adminCajas";
		$data['page_title'] = 'Admin. Cajas';
        $theme = $this->theme;
        $this->load->view("$theme/header", $data);
        
    }

    public function form_transaccion($idCaja = 0)
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //$data['id_caja'] = $this->DecryptClientId($idCaja);
        $data['id_caja'] = $idCaja;
        
        
        $data['content'] = "$theme/caja/form_transaccion";        
		$data['page_title'] = 'Transaccion';
        $data['accion'] = "crear";
        $this->load->view("$theme/header", $data);
        
    }
    public function edit_transaccion($id, $idCaja)
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        $data['id_caja'] = $idCaja;

        $DecId = $this->DecryptClientId($id);
        $result1 = $this->Transaccion_model->get_transaccion($DecId);
        if( $result1 == false){
            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error al obtener la informacion.
        </div>';
            
        }else{

            $result2 = $this->Transaccion_model->get_denominaciones($DecId);
            if( $result2 == false){
            
                $_SESSION['msg'] = '<div class="alert alert-warning alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                No se especifico desglose de moneda, en el siguiente formulario puede ingresar detalles del desglose.
            </div>';
            $data['datos'] = $result1;
            }else{
                $data['datos'] = $result1;
                $data['datos2'] = $result2;
            }       
        }        
        $data['content'] = "$theme/caja/form_transaccion";        
		$data['page_title'] = 'Transaccion';
        $data['id_caja'] = $idCaja;
        $data['accion'] = "editar";
        $this->load->view("$theme/header", $data);        
    }

    public function borrar_transaccion($id, $id_Caja)
    {
        $this->require_session_permission('perElimTran', '/caja/manageTransacciones');
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;

        $DecId = $this->DecryptClientId($id);
        $result = $this->Caja_model->anular_transaccion($DecId, $this->session->userdata('user_id'));
        if(empty($result['ok'])){            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            '.$result['message'].'
        </div>';
            
        }else{
            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Transaccion anulada correctamente. Se registro el movimiento inverso en caja.
        </div>';

            if($id_Caja != '0')
                redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location');
            else
                redirect('/caja/manageTransacciones','location');
        }
        

        /* $data['content'] = "$theme/caja/adminTransacciones";
		$data['page_title'] = 'Transaccion';
        $data['accion'] = "editar";
        $this->load->view("$theme/header", $data);        */
    }
    public function borrar_caja($id)
    {
        $this->require_session_permission('perAdminCajas', '/caja/manageCajas');
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;

        $DecId = $this->DecryptClientId($id);        
        $result = $this->Caja_model->delete_caja($DecId);
        if($result == false){            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error...intente de nuevo.
        </div>';
            
        }else{
            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Se ha borrado con exito.
        </div>';
       
         redirect('/caja/manageCajas','location');
        }
        /*$query = $this->Caja_model->get_Cajas();
        if($query ==false){            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No hay Cajas.</div>';
            $data["Cajas"] = array();
        }else
            $data["Cajas"] = $query;

        $data['theme'] = $theme;     

        $data['content'] = "$theme/caja/adminCajas";
		$data['page_title'] = 'Admin.Cajas';
        $theme = $this->theme;
        $this->load->view("$theme/header", $data);*/
     
    }

    public function CierreCajaDeno()
    {
        // 
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        /*
        if (isset($_POST['submit'])) {
            extract($_POST);           
           
            //Valida si el monto es mayor a cero
            $this->form_validation->set_rules('monto', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('descripcion', 'Descripcion', 'required');
            $this->form_validation->set_rules('tipo', 'Tipo de transaccion', 'required');
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required');

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);

                $idCaja = $this->DecryptClientId($id_Caja);
                if($idCaja > 0){
                    $id_trans = $this->Caja_model->ingresarTransaccionSUP($monto, $tipo, $descripcion, $idCaja, $tipo_deno);

                    if($id_trans != false){
                        $id_denominacion = $this->Transaccion_model->registrar_denominacion($id_trans, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05);
                        if($id_denominacion != false){
                            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Transaccion ingresada con exito.
                          </div>';

                             redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location');    
                        }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error al ingresar transacion
                         </div>';
                       }
                    }

                }else{

                    $caja_abierta = $this->Caja_model->validar_caja_abierta();
                    if ($caja_abierta) {
                        $id_trans = $this->Caja_model->ingresarTransaccion($monto, $tipo, $descripcion, $tipo_deno);
                        if($id_trans != false){
                           
                            $id_denominacion  = $this->Transaccion_model->registrar_denominacion($id_trans, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05);
                            if($id_denominacion != false){
                                $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Transaccion ingresada con exito.
                            </div>';        
                             redirect('/caja/manageTransacciones','location');                            
                            }else{
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Error al ingresar transacion
                            </div>';
                            }
                        }else{
                            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Error al ingresar transacion
                        </div>';
                        }
                        
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        No tiene caja abierta.
                    </div>';                    
                                            
                    }

                }            
               
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Valide la informacion de los campos.
                </div>';

            }
        
        }*/
        
        $data['content'] = "$theme/caja/form_cierre";
        $data['idCaja'] = 0;
		$data['page_title'] = 'Cierre Caja';
        $this->load->view("$theme/header", $data);
        
    }

    public function registrar_transaccion()
    {
        // 
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        if (isset($_POST['submit'])) {
            extract($_POST);           
           
            //Valida si el monto es mayor a cero
            $this->form_validation->set_rules('monto', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('descripcion', 'Descripcion', 'required');
            $this->form_validation->set_rules('tipo', 'Tipo de transaccion', 'required');
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required');

           /* $this->form_validation->set_rules('deno_1000', 'deno_1000', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_500', 'deno_500', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_200', 'deno_200', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_100', 'deno_100', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_50', 'deno_50', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_20', 'deno_20', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_10', 'deno_10', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_5', 'deno_5', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_1', 'deno_1', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_0_50', 'deno_0_50', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_0_25', 'deno_0_25', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_0_10', 'deno_0_10', 'required|greater_than[0]');
            $this->form_validation->set_rules('deno_0_05', 'deno_0_05', 'required|greater_than[0]');*/

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                if(isset($id_Caja))
                    $idCaja = $this->DecryptClientId($id_Caja);
                else
                    $idCaja = 0;

                if($idCaja > 0){
                    //Validacion si hay fondos para los casos de Egresos
                    if($tipo == "EGRESOS" || $tipo == "OTROS EGRESOS"){
                        $reporteCajaC = $this->Caja_model->obtener_reporte_cajaAdmin($idCaja);
                        $reporteCajaD =  $this->Caja_model->obtener_reporte_caja_dolar($idCaja);
                        $saldoCajaCordoba = $reporteCajaC["saldo_actual"];
                        $saldoCajaDolar = $reporteCajaD["saldo_actual"];

                        if($tipo_deno == "CORDOBA" && $monto > $saldoCajaCordoba){
                            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Error...No tiene fondo.
                          </div>';

                             redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location'); 
                        }
                        if($tipo_deno == "DOLAR" && $monto > $saldoCajaDolar){
                            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Error...No tiene fondo.
                          </div>';

                             redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location'); 
                        }
                    }



                    $id_trans = $this->Caja_model->ingresarTransaccionSUP($monto, $tipo, $descripcion, $idCaja, $tipo_deno);

                    if($id_trans != false){
                        $id_denominacion = $this->Transaccion_model->registrar_denominacion($id_trans, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05,$deno_0_01);
                        if($id_denominacion != false){
                            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Transaccion ingresada con exito.
                          </div>';

                             redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location');    
                        }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error al ingresar transacion
                         </div>';
                       }
                    }

                }else{

                    $caja_abierta = $this->Caja_model->validar_caja_abierta();
                    if ($caja_abierta) {

                         //Validacion si hay fondos para los casos de Egresos
                         $idUser = $this->session->userdata('user_id');
                         $idCaja = $this->Caja_model->obtener_caja_abierta($idUser);
                        if($tipo == "EGRESOS" || $tipo == "OTROS EGRESOS"){
                            $reporteCajaC = $this->Caja_model->obtener_reporte_cajaAdmin($idCaja);
                            $reporteCajaD =  $this->Caja_model->obtener_reporte_caja_dolar($idCaja);
                            $saldoCajaCordoba = $reporteCajaC["saldo_actual"];
                            $saldoCajaDolar = $reporteCajaD["saldo_actual"];

                            if($tipo_deno == "CORDOBA" && $monto > $saldoCajaCordoba){
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Error...No tiene fondos suficientes.
                            </div>';
                            redirect('/caja/manageTransacciones','location');

                            }
                            if($tipo_deno == "DOLAR" && $monto > $saldoCajaDolar){
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Error...No tiene fondos suficientes.
                            </div>';
                            redirect('/caja/manageTransacciones','location');

                            }
                        }


                        $id_trans = $this->Caja_model->ingresarTransaccion($monto, $tipo, $descripcion, $tipo_deno);
                        if($id_trans != false){
                        
                            $id_denominacion  = $this->Transaccion_model->registrar_denominacion($id_trans, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05, $deno_0_01);
                            if($id_denominacion != false){
                                $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Transaccion ingresada con exito.
                            </div>';        
                            $id_re =  $this->EncryptClientId($id_trans);
                            //redirect('/caja/manageTransacciones','location');
                            redirect('/report/print_recibos/'.$id_re,'location');   
                        /* echo '<script type="text/javascript">';
                            echo 'window.open("/report/print_recibos/'.$id_re.'", "_blank");';
                            echo '</script>';         */                
                            }else{
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Error al ingresar transacion
                            </div>';
                            }
                        }else{
                            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Error al ingresar transacion
                        </div>';
                        }
                    
                        
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        No tiene caja abierta.
                    </div>';                    
                                            
                    }

                }            
               
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Valide la informacion de los campos.
                </div>';

            }
        
        }
        
        $data['content'] = "$theme/caja/form_transaccion";        
        $data['accion'] = 'crear';
        $data['idCaja'] = 0;
		$data['page_title'] = 'Transacciones';
        $this->load->view("$theme/header", $data);
        
    }

    public function editar_transaccion()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        if (isset($_POST['submit'])) {
            extract($_POST);           
           
            //Valida si el monto es mayor a cero
            $this->form_validation->set_rules('monto', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('descripcion', 'Descripcion', 'required');
            $this->form_validation->set_rules('tipo', 'Tipo de transaccion', 'required');
            //$this->form_validation->set_rules('tipo_deno', 'Tipo de moneda', 'required');
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required');

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);             

                $caja_abierta = $this->Caja_model->validar_caja_abierta();
                if ($caja_abierta) {
                     //Validacion si hay fondos para los casos de Egresos
                     $idUser = $this->session->userdata('user_id');
                     $idCaja = $this->Caja_model->obtener_caja_abierta($idUser);
                    if($tipo == "EGRESOS" || $tipo == "OTROS EGRESOS" ){
                        
                        $reporteCajaC = $this->Caja_model->obtener_reporte_cajaAdmin($idCaja);
                        $reporteCajaD =  $this->Caja_model->obtener_reporte_caja_dolar($idCaja);
                        $saldoCajaCordoba = $reporteCajaC["saldo_actual"];
                        $saldoCajaDolar = $reporteCajaD["saldo_actual"];
                           if($monto > $Primonto){//valida el monto a editar
                                if($tipo_deno == "CORDOBA" && $monto > $saldoCajaCordoba){
                                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    Error...No tiene fondos suficientes.
                                </div>';
                                redirect('/caja/manageTransacciones','location');

                                }
                                if($tipo_deno == "DOLAR" && $monto > $saldoCajaDolar){
                                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    Error...No tiene fondos suficientes.
                                </div>';
                                redirect('/caja/manageTransacciones','location');

                                }

                            }else{
                                $DecId = $this->DecryptClientId($id_transaccion);
                                $resp1 = $this->Caja_model->actualizarTransaccion($DecId,$monto, $tipo, $descripcion, $tipo_deno);
            
                                if($resp1){
                                        
                                    if($this->Transaccion_model->actualizar_denominacion($DecId, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05, $deno_0_01)){
            
                                        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                        Datos actualizados con exito.
                                    </div>';
                
                                    redirect('/caja/manageTransacciones','location');
                                    
                    
                                    }else{
                                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                        Error al ingresar transacion
                                    </div>';
                                    }
            
                                }else{
                                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    Error al ingresar transacion
                                </div>';
                                }

                            }

                            if($tipo_deno == "CORDOBA" && $monto > $saldoCajaCordoba){
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Error...No tiene fondos suficientes.
                            </div>';
                            redirect('/caja/manageTransacciones','location');

                            }
                            if($tipo_deno == "DOLAR" && $monto > $saldoCajaDolar){
                                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                Error...No tiene fondos suficientes.
                            </div>';
                            redirect('/caja/manageTransacciones','location');

                            }
                            
                    }

                    //
                    $DecId = $this->DecryptClientId($id_transaccion);
                    $resp1 = $this->Caja_model->actualizarTransaccion($DecId,$monto, $tipo, $descripcion, $tipo_deno);

                    if($resp1){
                            
                        if($this->Transaccion_model->actualizar_denominacion($DecId, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05, $deno_0_01)){

                            $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Datos actualizados con exito.
                        </div>';
    
                        redirect('/caja/manageTransacciones','location');
                        
        
                        }else{
                            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            Error al ingresar transacion
                        </div>';
                        }

                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error al ingresar transacion
                    </div>';
                    }

                   
                    
                }else{
                    $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    No tiene caja abierta.
                </div>';                    
                                        
                }
                
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Datos no validos, verificar informacion
                </div>';

            }
        
        }

        $caja_abierta = $this->Caja_model->validar_caja_abierta();
        if($caja_abierta) {
            $datosTransaciones = $this->Caja_model->get_transaccionesCajaAbierta();
            if($datosTransaciones == false){
                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error para obtener detalle.
            </div>';

            }else{
                $data['transacciones'] = $datosTransaciones;
            }
            
            
        }else {
            $data['transacciones'] = array();
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No tiene caja abierta.
        </div>';
        }
        
        $data['content'] = "$theme/caja/adminTransacciones";        
		$data['page_title'] = 'Transacciones';
        $this->load->view("$theme/header", $data);
        
    }
    public function editar_transaccionSUP()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        if (isset($_POST['submit'])) {
            extract($_POST);            
           
            //Valida si el monto es mayor a cero
            $this->form_validation->set_rules('monto', 'Monto', 'required|greater_than[0]');
            $this->form_validation->set_rules('descripcion', 'Descripcion', 'required');
            $this->form_validation->set_rules('tipo', 'Tipo de transaccion', 'required');
            //$this->form_validation->set_rules('monto_cierre', 'Monto', 'required');

            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);               
                    $DecId = $this->DecryptClientId($id_transaccion);
                    $idCaja = $this->DecryptClientId($id_Caja);

                    if($this->Caja_model->actualizarTransaccionSUP($DecId, $monto, $tipo, $descripcion, $idCaja, $tipo_deno)){

                        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Datos actualizados con exito.
                    </div>';

                    //redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location');
                    
    
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error al actualizar transacion
                    </div>';
                    }
                    redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location');
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Datos no validos para el formulario...Intente de nuevo
                </div>';

            }

        
        }
        $data['id_caja'] = $idCaja;
        $data['idTran'] = $id_transaccion;
        

       $DecId = $this->DecryptClientId($id_transaccion);
        $result = $this->Transaccion_model->get_transaccion($DecId);
        if( $result == false){
            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error al obtener la informacion.
        </div>';
            
        }else{
            $data['datos'] = $result;
        }        
        $data['content'] = "$theme/caja/form_transaccion";        
		$data['page_title'] = 'Transaccion';
        $data['accion'] = "editar";
        $this->load->view("$theme/header", $data);        
        
    }
    public function editar_caja()
    {
        //
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;
        //
        if (isset($_POST['submit'])) {
            extract($_POST);            
           
            //Valida si el monto es mayor a cero
            $this->form_validation->set_rules('monto_apertura', 'Monto', 'required|greater_than[0]');
            if ($this->form_validation->run() != FALSE)
			{
				extract($_POST,EXTR_OVERWRITE);
                    
                    $idCaja = $this->DecryptClientId($id_Caja);

                    if($this->Caja_model->actualizar_caja($monto_apertura, $idCaja, $usr_list)){

                        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Datos actualizados con exito.
                    </div>';

                    //redirect('/caja/manageTransaccionesSUP/'.$id_Caja,'location');
                    
    
                    }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        Error al actualizar transacion
                    </div>';
                    }
                    redirect('/caja/manageCajas','location');
            }else{
                        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Datos no validos para el formulario...Intente de nuevo
                </div>';

            }

        
        }
        
        
        $query = $this->Caja_model->get_Cajas();
        if($query ==false){            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            No hay Cajas.</div>';
            //$data["Cajas"] = array();
        }else
            $data["Cajas"] = $query;

        $data['theme'] = $theme;     

        $data['content'] = "$theme/caja/adminCajas";
		$data['page_title'] = 'Admin. Cajas';
        $theme = $this->theme;
        $this->load->view("$theme/header", $data);      
        
    }

    public function reporteCaja($id_Caja)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$data['theme'] = $theme;
		$decId = $this->DecryptClientId($id_Caja);
        if($decId == 0){
            $decId =  $this->Caja_model->obtener_caja_abierta($this->session->userdata('user_id'));
        }
       
            $q =  $this->Transaccion_model->getGastos($decId);
            if($q != false){
                $data['gastos']  = $q;
            }
            $q2 =  $this->Transaccion_model->getRecuperaciones($decId);
            if($q2 != false){   
                $data['recuperaciones']  = $q2;
            }  
            $qry1 = $this->Common_model->commonQuery("select id from transacciones_caja where moneda='CORDOBA' and caja_id = $decId ORDER BY id DESC LIMIT 1");
            if ($qry1->num_rows() > 0) {
                $q_row = $qry1->row();
                $idmc = $q_row->id;
            } else {
                $idmc = 0;
            }  
            $qry2 = $this->Common_model->commonQuery("select id from transacciones_caja where moneda='DOLAR' and caja_id = $decId ORDER BY id DESC LIMIT 1");
            if ($qry2->num_rows() > 0) {
                $q_row2 = $qry2->row();
                $idmc2 = $q_row2->id;
            } else {
                $idmc2 = 0;
            } 
        

        $data['id_cierre_c'] = $idmc;
        $data['id_cierre_d'] = $idmc2;

            
        $estadoCAJA =  $this->Caja_model->get_estadoCaja($decId);
        if($estadoCAJA != 2){//Validacion para obterner el reporte en estado abierto o cerrado
            if($estadoCAJA == 0){
              $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_cajaAdminCerrada($decId);
              $data['detalle_caja_dolar'] =  $this->Caja_model->obtener_reporte_caja_dolarCerrada($decId);
             } else{
             $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_cajaAdmin($decId);
             $data['detalle_caja_dolar'] =  $this->Caja_model->obtener_reporte_caja_dolar($decId);
            }

        }
            
        //$data['detalle_caja'] =  $this->Caja_model->obtener_reporte_cajaAdmin($decId);
       


        $data['datos_caja'] =  $this->Caja_model->get_datosCaja($decId);
        
		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		$data['content'] = "$theme/caja/detalle_caja";

		$data['page_title'] = 'Reporte de Caja';

		$this->load->view("$theme/header", $data);
	}

    public function reporteCajaTotal($id_Caja, $idlast)
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}
		$CI = &get_instance();
		$theme = $CI->config->item('theme');

		$this->load->library('Global_lib');
		$this->load->library('login');
		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');

		$data['theme'] = $theme;
		$decId = $this->DecryptClientId($id_Caja);
        if($decId == 0){
            $decId =  $this->Caja_model->obtener_caja_abierta($this->session->userdata('user_id'));
        }
        //$idLastCierre = $this->Transaccion_model->get_idCierre($decId);
        $idLastCierre = $this->DecryptClientId($idlast);

       if($idLastCierre != False){
            $q =  $this->Transaccion_model->getGastos($decId , $idLastCierre);
            if($q != false){
                $data['gastos']  = $q;
            }
            $q2 =  $this->Transaccion_model->getRecuperaciones($decId, $idLastCierre);
            if($q2 != false){   
                $data['recuperaciones']  = $q2;
            }  
            $qry1 = $this->Common_model->commonQuery("select id from transacciones_caja where moneda='CORDOBA' and caja_id = $decId and tipo_transaccion = 'CIERRE' ORDER BY id DESC LIMIT 1");
            if ($qry1->num_rows() > 0) {
                $q_row = $qry1->row();
                $idmc = $q_row->id;
                $qryDenoC = $this->Common_model->commonQuery("select * from denominacion where id_transaccion = $idmc");

            } else {
                $idmc = 0;
            }  
            $qry2 = $this->Common_model->commonQuery("select id from transacciones_caja where moneda='DOLAR' and caja_id = $decId and tipo_transaccion = 'CIERRE' ORDER BY id DESC LIMIT 1");
            if ($qry2->num_rows() > 0) {
                $q_row2 = $qry2->row();
                $idmc2 = $q_row2->id;
                $qryDenoD = $this->Common_model->commonQuery("select * from denominacion where id_transaccion = $idmc2");
            } else {
                $idmc2 = 0;
            } 
        }

        $data['datosCor'] = $qryDenoC;
        $data['datosDol'] = $qryDenoD;

        $estadoCAJA =  $this->Caja_model->get_estadoCaja($decId);
        if($estadoCAJA != 2){//Validacion para obterner el reporte en estado abierto o cerrado
            if($estadoCAJA == 0){
              $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_cajaAdminCerrada($decId);
              $data['detalle_caja_dolar'] =  $this->Caja_model->obtener_reporte_caja_dolarCerrada($decId);
             } else{
             $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_cajaAdmin($decId);
             $data['detalle_caja_dolar'] =  $this->Caja_model->obtener_reporte_caja_dolar($decId);
            }

        }
        
      //  $data['detalle_caja'] =  $this->Caja_model->obtener_reporte_cajaCierreCor($decId, $idLastCierre);
     //   $data['detalle_caja_dolar'] =  $this->Caja_model->obtener_reporte_cajaCierreDol($decId, $idLastCierre);
        $data['datos_caja'] =  $this->Caja_model->get_datosCaja($decId);
        
		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		$data['content'] = "$theme/caja/detalle_caja_Cerrada";

		$data['page_title'] = 'Reporte de Caja';

		$this->load->view("$theme/header", $data);
	}

    public function desglose($id_transaccion)
	{
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;

        $DecId = $this->DecryptClientId($id_transaccion);
        $result1 = $this->Transaccion_model->get_transaccion($DecId);
        if( $result1 == false){
            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error al obtener la informacion.
        </div>';
            
        }else{

            $result2 = $this->Transaccion_model->get_denominaciones($DecId);
            if( $result2 == false){
            
                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Error al obtener la informacion denominaciones.
            </div>';
            }else{
                $data['datos'] = $result1;
                $data['datos2'] = $result2;
            }       
        }        
       $data['content'] = "$theme/caja/desglose"; 
      
		$data['page_title'] = 'Detalle Transaccion';
        //$data['id_caja'] = $idCaja;
        $data['accion'] = "editar";
        $this->load->view("$theme/header", $data); 
	}
    public function desgloseCierre($id_transaccion)
	{
        if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
        $data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
        $data['theme'] = $theme;

        $DecId = $this->DecryptClientId($id_transaccion);
        $result1 = $this->Transaccion_model->get_transaccion($DecId);
        if( $result1 == false){
            
            $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Error al obtener la informacion.
        </div>';
            
        }else{

            $result2 = $this->Transaccion_model->get_denominaciones($DecId);
            if( $result2 == false){
            
                $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Error al obtener la informacion denominaciones.
            </div>';
            }else{
                $data['datos'] = $result1;
                $data['datos2'] = $result2;
            }       
        }
        $option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
       $data['content'] = "$theme/caja/detalle_caja_Cerrada";    

		$data['page_title'] = 'Detalle Transaccion';
        //$data['id_caja'] = $idCaja;
        $data['accion'] = "editar";
        $this->load->view("$theme/header", $data); 
	}
    
}
