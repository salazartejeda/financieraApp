<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Transaccion_model extends CI_Model {

  public function __construct() {
//    $this->load->database();
    parent::__construct();
    $this->load->model('Caja_model');
  }

  public function transaccionesCajaAbierta($idCaja)
  {
    //  $this->db->where('caja_id', $idCaja);
    // $this->db->order_by('monto', 'asc');
   //  $this->db->order_by('id', 'desc');
     // $query = $this->db->get('transacciones_caja');
      $query = $this->Common_model->commonQuery("SELECT * FROM transacciones_caja where caja_id = $idCaja ORDER BY id DESC");
   
      //$query = $this->db->get();
      if ($query->num_rows() > 0) {          
          return $query;
      } else {
          return false;
      }
  }
  public function get_idCierre($idCaja)
  {
    //  $this->db->where('caja_id', $idCaja);
    // $this->db->order_by('monto', 'asc');
   //  $this->db->order_by('id', 'desc');
     // $query = $this->db->get('transacciones_caja');

     //Sentencia cuando ya han realizado cierre
      $query = $this->Common_model->commonQuery("SELECT id FROM transacciones_caja where tipo_transaccion in ('CIERRE','Cierre') and caja_id = $idCaja ORDER BY id DESC limit 1");
   
      //$query = $this->db->get();
      if ($query->num_rows() > 0) {
          $row = $query->row();          
          return  array(
            'id' => $row->id,
            'consulta' => 'cierre');
      } else {
        //sentencia cuando aun no realizan primer cierre
        $query2 = $this->Common_model->commonQuery("SELECT id FROM transacciones_caja where tipo_transaccion in ('APERTURA','Apertura') and caja_id = $idCaja ORDER BY id ASC limit 1");
        if ($query2->num_rows() > 0) {
            $row2 = $query2->row();          
            return  array(
              'id' => $row2->id,
              'consulta' => 'apertura');
        }else 
            return false;
      }
  }
  public function get_idCierreAdmin($idCaja)
  {
    //  $this->db->where('caja_id', $idCaja);
    // $this->db->order_by('monto', 'asc');
   //  $this->db->order_by('id', 'desc');
     // $query = $this->db->get('transacciones_caja');

     //Sentencia cuando ya han realizado cierre
      $query = $this->Common_model->commonQuery("SELECT id FROM transacciones_caja where tipo_transaccion in ('APERTURA','Apertura') and moneda = 'CORDOBA' and caja_id = $idCaja ORDER BY id DESC limit 1");
   
      //$query = $this->db->get();
      if ($query->num_rows() > 0) {
          $row = $query->row();          
          return  array(
            'id' => $row->id,
            'consulta' => 'apertura');
      } else {

        return false;
        //sentencia cuando aun no realizan primer cierre
       /* $query2 = $this->Common_model->commonQuery("SELECT id FROM transacciones_caja where tipo_transaccion = 'APERTURA' and caja_id = $idCaja ORDER BY id ASC limit 1");
        if ($query2->num_rows() > 0) {
            $row2 = $query2->row();          
            return  array(
              'id' => $row2->id,
              'consulta' => 'apertura');
        }else 
            return false;*/
      }
  }
  public function get_idCierreAdminDolar($idCaja)
  {
    //  $this->db->where('caja_id', $idCaja);
    // $this->db->order_by('monto', 'asc');
   //  $this->db->order_by('id', 'desc');
     // $query = $this->db->get('transacciones_caja');

     //Sentencia cuando ya han realizado cierre
      $query = $this->Common_model->commonQuery("SELECT id FROM transacciones_caja where tipo_transaccion in ('APERTURA','Apertura') and moneda = 'DOLAR' and caja_id = $idCaja ORDER BY id DESC limit 1");
   
      //$query = $this->db->get();
      if ($query->num_rows() > 0) {
          $row = $query->row();          
          return  array(
            'id' => $row->id,
            'consulta' => 'apertura');
      } else {

        return false;
        //sentencia cuando aun no realizan primer cierre
       /* $query2 = $this->Common_model->commonQuery("SELECT id FROM transacciones_caja where tipo_transaccion = 'APERTURA' and caja_id = $idCaja ORDER BY id ASC limit 1");
        if ($query2->num_rows() > 0) {
            $row2 = $query2->row();          
            return  array(
              'id' => $row2->id,
              'consulta' => 'apertura');
        }else 
            return false;*/
      }
  }
  public function transacciones($idCaja)
  {
    //  $this->db->where('caja_id', $idCaja);
    // $this->db->order_by('monto', 'asc');
   //  $this->db->order_by('id', 'desc');
     // $query = $this->db->get('transacciones_caja');
     
     $idLasTran = $this->get_idCierre($idCaja); 
    //$idLasTran = $this->get_idCierreAdmin($idCaja); 
     if($idLasTran != False){
       $id = $idLasTran["id"];
       if($idLasTran["consulta"] == "cierre")
          $q = "id >  $id ";
      else if ($idLasTran["consulta"] == "apertura")
            $q = "id >= $id";
       $query = $this->Common_model->commonQuery("SELECT * FROM transacciones_caja where caja_id = $idCaja and $q ORDER BY id DESC");
    }else
      $query = $this->Common_model->commonQuery("SELECT * FROM transacciones_caja where caja_id = $idCaja ORDER BY id DESC");
    

      //$query = $this->db->get();
      if ($query->num_rows() > 0) {
          return $query;
      } else {
          return false;
      }
  }
  public function getGastos($idCaja)
  {
     /* $this->db->where('caja_id', $idCaja);
      $this->db->where($q);
      $this->db->where('tipo_transaccion', 'EGRESOS', 'OTROS EGRESOS');
      $this->db->order_by('fecha_transaccion', 'asc');
      $this->db->order_by('hora_transaccion', 'asc');
      $query = $this->db->get('transacciones_caja');  */
      
      $estadoCAJA =  $this->Caja_model->get_estadoCaja($idCaja);
      if($estadoCAJA != 2){ //estado 2 hubo error
       
        if($estadoCAJA == 0){
            $idTransac = $this->Transaccion_model->get_idCierreAdmin($idCaja);//obtiene desde la ultima apertura estando la caja cerrada
        }else if($estadoCAJA == 1)
           $idTransac = $this->Transaccion_model->get_idCierre($idCaja);//obtiene el ultimo cierre estando la caja abierta


        if($idTransac != False){
          $idT = $idTransac["id"];
          $tipoCon = $idTransac["consulta"];

          if( $tipoCon == "cierre")
              $validar = "id >  $idT ";
          else if ($tipoCon == "apertura")
               $validar = "id >= $idT";
         }
   
         $query = $this->Common_model->commonQuery("SELECT * FROM transacciones_caja where caja_id = $idCaja and $validar and (tipo_transaccion = 'EGRESOS' OR tipo_transaccion = 'OTROS EGRESOS') ORDER BY id DESC");
         
         if ($query->num_rows() > 0) {
             return $query;
         } else {
             return false;
         }
      }
    //  $idTransac = $this->Transaccion_model->get_idCierre($idCaja);

      
  }
  public function getRecuperaciones($idCaja)
  {
    /*  $this->db->where('caja_id', $idCaja);
      $this->db->where($q);
      $this->db->where('tipo_transaccion', 'INGRESOS','OTROS INGRESOS');
      $this->db->order_by('fecha_transaccion', 'asc');
      $this->db->order_by('hora_transaccion', 'asc');*/
    //  $query = $this->db->get('transacciones_caja');

      
    $estadoCAJA =  $this->Caja_model->get_estadoCaja($idCaja);
    if($estadoCAJA != 2){

          if($estadoCAJA == 0)
              $idTransac = $this->Transaccion_model->get_idCierreAdmin($idCaja);//obtiene desde la ultima pertura estando la caja cerrada
          else
              $idTransac = $this->Transaccion_model->get_idCierre($idCaja);//obtiene el ultimo cierre estando la caja abierta

        //$idTransac = $this->Transaccion_model->get_idCierre($idCaja);


        if($idTransac != False){
          $idT = $idTransac["id"];
          $tipoCon = $idTransac["consulta"];
          if( $tipoCon == "cierre")
              $validar = "id >  $idT ";
        else if ($tipoCon == "apertura")
                  $validar = "id >= $idT";
        }
        $query = $this->Common_model->commonQuery("SELECT * FROM transacciones_caja where caja_id = $idCaja and $validar and (tipo_transaccion = 'INGRESOS' OR tipo_transaccion = 'OTROS INGRESOS') ORDER BY id DESC");
        
          if ($query->num_rows() > 0) {
              return $query;
          } else {
              return false;
          }
    }
  }
  public function registrar_transferencia($monto, $id_caja_destino, $id_caja_origen, $id_user_origen, $tipo_deno, $user_destino)
  {
    $usc = $this->Common_model->commonQuery("select codigo, nombres from users where user_id = '$user_destino' limit 1");
    if ($usc->num_rows() > 0) {
      $usc_row = $usc->row();
      $datosUsuarioDest = $usc_row->codigo." ".$usc_row->nombres;
    } else {
      $datosUsuarioDest = "-";
    }  

    $usc2 = $this->Common_model->commonQuery("select codigo, nombres from users where user_id = '$id_user_origen' limit 1");
    if ($usc2->num_rows() > 0) {
      $usc_row2 = $usc2->row();
      $datosUsuarioOrig = $usc_row2->codigo." ".$usc_row2->nombres;
    } else {
      $datosUsuarioOrig = "-";
    } 

    //Se registra primero transferencia destino
      $data = array(
          'caja_id' => $id_caja_destino,
          'tipo_transaccion' => 'INGRESOS',
          'fecha_transaccion' => date('Y-m-d'),
          'hora_transaccion' => date('Y-m-d H:i:s'),
          'usuario' => $id_user_origen,
          'monto' => $monto,
          'descripcion' => 'Transferencia recibida de caja '.$datosUsuarioOrig ,
          'moneda' => $tipo_deno
      );
      if(!$this->db->insert('transacciones_caja', $data)){
          $error = $this->db->error();
          log_message('error', 'Error al insertar en la tabla: '.$error['message']);
          return false;
      }else{
          $id = $this->db->insert_id();
          //Registra debito destino
          $data2 = array(
            'caja_id' => $id_caja_origen,
            'tipo_transaccion' => 'EGRESOS',
            'fecha_transaccion' => date('Y-m-d'),
            'hora_transaccion' => date('Y-m-d H:i:s'),
            'usuario' => $id_user_origen,
            'monto' => $monto,
            'descripcion' => 'Transferencia enviada a caja '.$datosUsuarioDest,
            'moneda' => $tipo_deno
        );
        if(!$this->db->insert('transacciones_caja', $data2)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{
          return $this->db->insert_id();

        }

      }

    }
    public function registrar_transferencia_entre_sucu($monto, $id_caja_destino, $id_caja_origen, $id_user_origen, $tipo_deno, $user_destino, $sucursal_dest)
  {
    $db_dest = $this->load->database($sucursal_dest,TRUE); 
    $usc = $db_dest->query("select codigo, nombres from users where user_id = '$user_destino' limit 1");
    if ($usc->num_rows() > 0) {
      $usc_row = $usc->row();
      $datosUsuarioDest = $usc_row->codigo." ".$usc_row->nombres;
    } else {
      $datosUsuarioDest = "-";
    }  

    $usc2 = $this->Common_model->commonQuery("select codigo, nombres from users where user_id = '$id_user_origen' limit 1");
    if ($usc2->num_rows() > 0) {
      $usc_row2 = $usc2->row();
      $datosUsuarioOrig = $usc_row2->codigo." ".$usc_row2->nombres;
    } else {
      $datosUsuarioOrig = "-";
    } 

    //Se registra primero transferencia destino
      $data = array(
          'caja_id' => $id_caja_destino,
          'tipo_transaccion' => 'INGRESOS',
          'fecha_transaccion' => date('Y-m-d'),
          'hora_transaccion' => date('Y-m-d H:i:s'),
          'usuario' => $id_user_origen,
          'monto' => $monto,
          'descripcion' => 'Transferencia recibida de caja '.$datosUsuarioOrig ,
          'moneda' => $tipo_deno
      );
      if(!$db_dest->insert('transacciones_caja', $data)){
          $error = $db_dest->error();
          log_message('error', 'Error al insertar en la tabla: '.$error['message']);
          return false;
      }else{
          $id = $db_dest->insert_id();
          //Registra debito destino
          $data2 = array(
            'caja_id' => $id_caja_origen,
            'tipo_transaccion' => 'EGRESOS',
            'fecha_transaccion' => date('Y-m-d'),
            'hora_transaccion' => date('Y-m-d H:i:s'),
            'usuario' => $id_user_origen,
            'monto' => $monto,
            'descripcion' => 'Transferencia enviada a caja '.$datosUsuarioDest,
            'moneda' => $tipo_deno
        );
        if(!$this->db->insert('transacciones_caja', $data2)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{
          return $this->db->insert_id();

        }

      }

    }
  public function registrar_transaccion($monto, $tipo, $descripcion, $id_caja, $id_usuario, $tipo_deno)
    {
      $tipo = strtoupper($tipo);
      $tipo_deno = strtoupper($tipo_deno);
      $data = array(
          'caja_id' => $id_caja,
          'tipo_transaccion' => $tipo,
          'fecha_transaccion' => date('Y-m-d'),
          'hora_transaccion' => date('Y-m-d H:i:s'),
          'usuario' => $id_usuario,
          'monto' => $monto,
          'descripcion' => $descripcion,
          'moneda' => $tipo_deno
      );
      if(!$this->db->insert('transacciones_caja', $data)){
          $error = $this->db->error();
          log_message('error', 'Error al insertar en la tabla: '.$error['message']);
          return false;
      }else
        return $this->db->insert_id();

    }

    public function existe_anulacion($id_transaccion)
    {
      $this->db->from('transacciones_caja');
      $this->db->where('descripcion LIKE', 'ANULACION Ref. '.$id_transaccion.':%');
      return $this->db->count_all_results() > 0;
    }

    public function registrar_anulacion($transaccion, $id_usuario, $caja_id = null, $descripcion_extra = '')
    {
      if(!$transaccion || $this->existe_anulacion($transaccion->id)){
        return false;
      }

      $tipo_original = strtoupper($transaccion->tipo_transaccion);
      $tipo_anulacion = in_array($tipo_original, array('INGRESOS', 'OTROS INGRESOS')) ? 'EGRESOS' : 'INGRESOS';
      $caja_destino = $caja_id ? $caja_id : $transaccion->caja_id;
      $detalle = trim($descripcion_extra);
      $descripcion = 'ANULACION Ref. '.$transaccion->id.': '.$transaccion->descripcion;
      if($detalle !== ''){
        $descripcion .= ' / '.$detalle;
      }

      return $this->registrar_transaccion(
        $transaccion->monto,
        $tipo_anulacion,
        $descripcion,
        $caja_destino,
        $id_usuario,
        $transaccion->moneda
      );
    }
    public function registrar_denominacion($id_tran, $deno_1000 = 0, $deno_500 = 0, $deno_200 = 0, $deno_100 = 0, $deno_50 = 0, $deno_20 = 0, $deno_10 = 0, $deno_5= 0, $deno_1=0, $deno_0_50 = 0, $deno_0_25 = 0, $deno_0_10 = 0, $deno_0_05 = 0, $deno_0_01 = 0 )
    {
        // Verificar y establecer valores predeterminados si los campos están vacíos
    $deno_1000 = $deno_1000 !== '' ? $deno_1000 : 0;
    $deno_500 = $deno_500 !== '' ? $deno_500 : 0;
    $deno_200 = $deno_200 !== '' ? $deno_200 : 0;
    $deno_100 = $deno_100 !== '' ? $deno_100 : 0;
    $deno_50 = $deno_50 !== '' ? $deno_50 : 0;
    $deno_20 = $deno_20 !== '' ? $deno_20 : 0;
    $deno_10 = $deno_10 !== '' ? $deno_10 : 0;
    $deno_5 = $deno_5 !== '' ? $deno_5 : 0;
    $deno_1 = $deno_1 !== '' ? $deno_1 : 0;
    $deno_0_50 = $deno_0_50 !== '' ? $deno_0_50 : 0;
    $deno_0_25 = $deno_0_25 !== '' ? $deno_0_25 : 0;
    $deno_0_10 = $deno_0_10 !== '' ? $deno_0_10 : 0;
    $deno_0_05 = $deno_0_05 !== '' ? $deno_0_05 : 0;
    $deno_0_01 = $deno_0_01 !== '' ? $deno_0_01 : 0;
        $data = array(
            'id_transaccion' => $id_tran,
            'deno_1000' => $deno_1000,
            'deno_500' => $deno_500,
            'deno_200' => $deno_200,
            'deno_100' => $deno_100,
            'deno_50' => $deno_50,
            'deno_20' => $deno_20,
            'deno_10' => $deno_10,
            'deno_5' => $deno_5,
            'deno_1' => $deno_1,
            'deno_0_5' => $deno_0_50,
            'deno_0_25' => $deno_0_25,
            'deno_0_10' => $deno_0_10,
            'deno_0_05' => $deno_0_05,
            'deno_0_01' => $deno_0_01
        );
        if(!$this->db->insert('denominacion', $data)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else
          return $this->db->insert_id();
  
    }

    public function actualizar_denominacion($id_tran, $deno_1000 = 0, $deno_500 = 0, $deno_200 = 0, $deno_100 = 0, $deno_50 = 0, $deno_20 = 0, $deno_10 = 0, $deno_5= 0, $deno_1=0, $deno_0_50 = 0, $deno_0_25 = 0, $deno_0_10 = 0, $deno_0_05 = 0, $deno_0_01 = 0 )
    {
        // Verificar y establecer valores predeterminados si los campos están vacíos
    $deno_1000 = $deno_1000 !== '' ? $deno_1000 : 0;
    $deno_500 = $deno_500 !== '' ? $deno_500 : 0;
    $deno_200 = $deno_200 !== '' ? $deno_200 : 0;
    $deno_100 = $deno_100 !== '' ? $deno_100 : 0;
    $deno_50 = $deno_50 !== '' ? $deno_50 : 0;
    $deno_20 = $deno_20 !== '' ? $deno_20 : 0;
    $deno_10 = $deno_10 !== '' ? $deno_10 : 0;
    $deno_5 = $deno_5 !== '' ? $deno_5 : 0;
    $deno_1 = $deno_1 !== '' ? $deno_1 : 0;
    $deno_0_50 = $deno_0_50 !== '' ? $deno_0_50 : 0;
    $deno_0_25 = $deno_0_25 !== '' ? $deno_0_25 : 0;
    $deno_0_10 = $deno_0_10 !== '' ? $deno_0_10 : 0;
    $deno_0_05 = $deno_0_05 !== '' ? $deno_0_05 : 0;
    $deno_0_01 = $deno_0_01 !== '' ? $deno_0_01 : 0;
        $data = array(
            'id_transaccion' => $id_tran,
            'deno_1000' => $deno_1000,
            'deno_500' => $deno_500,
            'deno_200' => $deno_200,
            'deno_100' => $deno_100,
            'deno_50' => $deno_50,
            'deno_20' => $deno_20,
            'deno_10' => $deno_10,
            'deno_5' => $deno_5,
            'deno_1' => $deno_1,
            'deno_0_5' => $deno_0_50,
            'deno_0_25' => $deno_0_25,
            'deno_0_10' => $deno_0_10,
            'deno_0_05' => $deno_0_05,
            'deno_0_01' => $deno_0_01
        );

        $qry1 = $this->Common_model->commonQuery("select id from denominacion where id_transaccion = $id_tran ORDER BY id DESC LIMIT 1");
        if ($qry1->num_rows() > 0) {
            $q_row = $qry1->row();
             $idmc = $q_row->id;
        } else {
            $idmc = 0;
        }  

        if($idmc == 0){
          if(!$this->db->insert('denominacion', $data)){
              $error = $this->db->error();
              log_message('error', 'Error al insertar en la tabla: '.$error['message']);
              return false;
          }else
            return true;

        }else{
          $this->db->where('id_transaccion', $id_tran);
          if(!$this->db->update('denominacion', $data)){
              $error = $this->db->error();
              log_message('error', 'Error al insertar en la tabla: '.$error['message']);
              return false;
          }else
            return true;

        }
       
  
    }

    public function actualizar_transaccion($idTran, $monto, $tipo, $descripcion, $id_caja, $id_usuario, $tipo_deno)
    {
        $data = array(
            'caja_id' => $id_caja,
            'tipo_transaccion' => $tipo,
            'fecha_transaccion' => date('Y-m-d'),
            'hora_transaccion' => date('Y-m-d H:i:s'),
            'usuario' => $id_usuario,
            'monto' => $monto,
            'descripcion' => $descripcion,
            'moneda' => $tipo_deno
        );
        $this->db->where('id', $idTran);
        if(!$this->db->update('transacciones_caja', $data)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else
          return true;

    }


  public function get_transacciones_por_fecha($fecha_desde, $fecha_hasta) {
    $this->db->where('fecha_hora >=', $fecha_desde);
    $this->db->where('fecha_hora <=', $fecha_hasta);
    $query = $this->db->get('transacciones');
    return $query->result_array();
  }

  public function get_transaccion($id){
        //$usuario = $this->session->userdata('user_id');
        $this->db->where('id', $id);
        //$this->db->where('usuario', $usuario);
        $query = $this->db->get('transacciones_caja');
        if ($query->num_rows() > 0) {
          return $query;
        }else{
          return false;
        }
  }

  public function get_denominaciones($id){
    //$usuario = $this->session->userdata('user_id');
    $this->db->where('id_transaccion', $id);
    //$this->db->where('usuario', $usuario);
    $query = $this->db->get('denominacion');
    if ($query->num_rows() > 0) {
      return $query;
    }else{
      return false;
    }
}

  public function delete_transaccion($id){

    $deno = $this->get_denominaciones($id);
    if($deno == false){ // no tiene denominaciones , solo borrar transaccion
      $this->db->where('id', $id);
      $this->db->delete('transacciones_caja');
      if ($this->db->affected_rows() == 1) {
        return true;     
      }else{  
        $error = $this->db->error();
        log_message('error', 'Error al borrado en la tabla: '.$error['message']);
        return false;
      }

    }else{
      $this->db->where('id_transaccion', $id);
      $this->db->delete('denominacion');
      if ($this->db->affected_rows() == 1) {
          $this->db->where('id', $id);
          $this->db->delete('transacciones_caja');
          if ($this->db->affected_rows() == 1) {
            return true;     
          }else {     
            $error = $this->db->error();
            log_message('error', 'Error al borrado en la tabla: '.$error['message']);
            return false;
          }    

      }else{    
        $error = $this->db->error();
        log_message('error', 'Error al insertar en la tabla: '.$error['message']);
        return false;
      }
    }

  }
 

    

}
