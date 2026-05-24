<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Caja_model extends CI_Model {

    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
        $this->load->model('Transaccion_model');
    }
    public function get_UltimaCaja($usuario) {

        $this->db->select('id, abierto');
        $this->db->from('cajas');
        $this->db->where('usuario_apertura', $usuario);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->row_array();            
            return $result;
        } else {
            return false;
        }
        
    }
    public function get_Caja($usuario, $caja) {
        
        //$usuario = $this->session->userdata('user_id');
        $this->db->where('usuario_apertura', $usuario);
        $this->db->where('id', $caja);
        $query = $this->db->get('cajas');
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }
       // return $query->row();
    }
    public function get_estadoCaja($caja) {
        
        $this->db->select('abierto');
        $this->db->from('cajas');
        $this->db->where('id', $caja);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->abierto;
        } else {
            return 2;//error
        }

    }
    public function montoAperturaCaja($iduser, $idCaja){
        //$iduser = $this->session->userdata('user_id');
        $montoAperturar = 0;
        $Micaja = $this->get_Caja($iduser, $idCaja);
        if($Micaja != false){
            $datos = $Micaja->row();
            if($datos->abierto == 0 && $datos->monto_cierre != null)
                $montoAperturar = $datos->monto_cierre;
            else
                $montoAperturar = $datos->monto_apertura;
        }
        return $montoAperturar;

    }
    public function montoAperturaCajaDolar($iduser, $idCaja){
        //$iduser = $this->session->userdata('user_id');
        $montoAperturar = 0;
        $Micaja = $this->get_Caja($iduser , $idCaja);
        if($Micaja != false){
            $datos = $Micaja->row();
            if($datos->abierto == 0 && $datos->monto_cierre_dolar != null)
                $montoAperturar = $datos->monto_cierre_dolar;
            else
                $montoAperturar = $datos->monto_apertura_dolar;
        }
        return $montoAperturar;

    }
    public function validar_caja_abierta() {
        $usuario = $this->session->userdata('user_id');
        $this->db->where('usuario_apertura', $usuario);
        $this->db->where('abierto', 1);
        $query = $this->db->get('cajas');
        if ($query->num_rows() > 0) {
            //$row = $query->row();
           //return $row->id;
          // return $query->row();
          return true;
        } else {
            return false;
        }
      //  return $query->row();
    }
    public function obtener_caja_abierta($usuario)
    {
        $this->db->select('id');
        $this->db->from('cajas');
        $this->db->where('usuario_apertura', $usuario);
        $this->db->where('abierto', 1);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->id;
        } else {
            return false;
        }
    }
    public function obtener_Idcaja($usuario)
    {
        $this->db->select('id');
        $this->db->from('cajas');
        $this->db->where('usuario_apertura', $usuario);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->id;
        } else {
            return false;
        }
    }
    public function obtener_caja_abierta_sucu_destino($usuario, $sucursal)
    {
        $db_ut = $this->load->database($sucursal,TRUE);
        $db_ut->select('id');
        $db_ut->from('cajas');
        $db_ut->where('usuario_apertura', $usuario);
        $db_ut->where('abierto', 1);
        $query = $db_ut->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->id;
        } else {
            return false;
        }
    }
    public function abrirCaja($monto, $idCaja, $monto_dolar, $estado, $user)
    {
        if((int)$estado === 1){
            return false;
        }

        $DataCaja = array(
            'usuario_apertura' => $user,
            'fecha_apertura' => date('Y-m-d'),
            'hora_apertura' => date('Y-m-d H:i:s'),
            'abierto' => 1,
            'monto_apertura' => $monto,
            'monto_apertura_dolar' => $monto_dolar        
        );
        $this->db->where('id', $idCaja);
        //$this->db->update('cajas', $DataCaja);
       // if(!$this->db->update('cajas', $DataCaja)){
        $this->db->trans_begin();

        if($estado == 2){
            $resultado = $this->db->update('cajas', $DataCaja);
            $Caja = $idCaja;
        }else{
            $resultado = $this->db->insert('cajas', $DataCaja);
            $Caja = $this->db->insert_id();
        }

        if(!$resultado){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            $this->db->trans_rollback();
            return false;
        }else{
            
            if($monto >= 0){
                $data = array(
                    'caja_id' => $Caja,
                    'tipo_transaccion' => 'APERTURA',
                    'fecha_transaccion' => date('Y-m-d'),
                    'hora_transaccion' => date('Y-m-d H:i:s'),
                    'usuario' => $this->session->userdata('user_id'),
                    'monto' => $monto,
                    'moneda' => "CORDOBA",
                    'descripcion' => 'Apertura de caja saldo Cordobas'
                );
                if(!$this->db->insert('transacciones_caja', $data)){
                    $error = $this->db->error();
                    log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                    $this->db->trans_rollback();
                    return false;
                }

            }

            if($monto_dolar >= 0){
                $data = array(
                    'caja_id' => $Caja,
                    'tipo_transaccion' => 'APERTURA',
                    'fecha_transaccion' => date('Y-m-d'),
                    'hora_transaccion' => date('Y-m-d H:i:s'),
                    'usuario' => $this->session->userdata('user_id'),
                    'monto' => $monto_dolar,
                    'moneda' => 'DOLAR',
                    'descripcion' => 'Apertura de caja saldo Dolares '
                );
                if(!$this->db->insert('transacciones_caja', $data)){
                    $error = $this->db->error();
                    log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                    $this->db->trans_rollback();
                    return false;
                }

            }

            if($this->db->trans_status() === false){
                $this->db->trans_rollback();
                return false;
            }

            $this->db->trans_commit();
            return true;
        }        
        
    }

    public function open_caja($monto)
    {
        $DataCaja = array(
            'fecha_apertura' => date('Y-m-d'),
            'hora_apertura' => date('Y-m-d H:i:s'),
            'usuario_apertura' => $this->session->userdata('user_id'),
            'monto_apertura' => $monto,
            'abierto' => 1            
        );        

        if(!$this->db->insert('cajas', $DataCaja)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{
            $id_Caja = $this->db->insert_id(); //Obtenemos el ID de la fila insertada
            $data = array(
                'caja_id' => $id_Caja,
                'tipo_transaccion' => 'APERTURA',
                'fecha_transaccion' => date('Y-m-d'),
                'hora_transaccion' => date('Y-m-d H:i:s'),
                'usuario' => $this->session->userdata('user_id'),
                'monto' => $monto,
                'descripcion' => 'Apertura de caja'
            );
            if(!$this->db->insert('transacciones_caja', $data)){
                $error = $this->db->error();
                log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                return false;
            }
            return true;
        }            
        
    }
    public function open_cajaSUP($monto, $id_user)
    {
        $DataCaja = array(
            'fecha_apertura' => date('Y-m-d'),
            'hora_apertura' => date('Y-m-d H:i:s'),
            'usuario_apertura' => $id_user,
            'monto_apertura' => $monto,
            'abierto' => 1            
        );        

        if(!$this->db->insert('cajas', $DataCaja)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{
            $id_Caja = $this->db->insert_id(); //Obtenemos el ID de la fila insertada
            $data = array(
                'caja_id' => $id_Caja,
                'tipo_transaccion' => 'APERTURA',
                'fecha_transaccion' => date('Y-m-d'),
                'hora_transaccion' => date('Y-m-d H:i:s'),
                'usuario' => $id_user,
                'monto' => $monto,
                'descripcion' => 'Apertura de caja'
            );
            if(!$this->db->insert('transacciones_caja', $data)){
                $error = $this->db->error();
                log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                return false;
            }
            return true;
        }            
        
    }
    public function crearCajaUser($monto, $id_user, $monto_dolar)
    {
        $DataCaja = array(
            'fecha_apertura' => date('Y-m-d'),
            'hora_apertura' => date('Y-m-d H:i:s'),
            'usuario_apertura' => $id_user,
            'monto_apertura' => $monto,
            'monto_apertura_dolar' => $monto_dolar,
            'abierto' => 2            
        );        

        if(!$this->db->insert('cajas', $DataCaja)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{
            return true;
        }            
        
    }
    public function ingresarTransaccion($monto, $tipo, $descripcion, $tipo_deno)
    {
        $idUser = $this->session->userdata('user_id');
        $idCaja = $this->obtener_caja_abierta($idUser);
        if($idCaja == false){
            return false;

        }else{
            $tran = $this->Transaccion_model->registrar_transaccion($monto, $tipo, $descripcion, $idCaja, $idUser, $tipo_deno);
            return $tran;

        }        

    }
    public function ingresarTransaccionSUP($monto, $tipo, $descripcion, $id_Caja, $tipo_deno)
    {
        $idUser = $this->session->userdata('user_id');
        $idCaja = $id_Caja;
        if($idCaja == false){
            return false;

        }else{
            $tran = $this->Transaccion_model->registrar_transaccion($monto, $tipo, $descripcion, $idCaja, $idUser, $tipo_deno);
            return $tran;

        }        

    }
    public function actualizarTransaccion($idTRan,$monto, $tipo, $descripcion, $tipo_deno)
    {
        $idUser = $this->session->userdata('user_id');
        $idCaja = $this->obtener_caja_abierta($idUser);
        if($idCaja == false){
            return false;
        }else{
            return $this->Transaccion_model->actualizar_transaccion($idTRan, $monto, $tipo, $descripcion, $idCaja, $idUser, $tipo_deno);

        }        

    }
    public function actualizarTransaccionSUP($idTRan,$monto, $tipo, $descripcion, $idCaja, $tipo_deno)
    {
        $idUser = $this->session->userdata('user_id');
        $idCaja = $idCaja;
        if($idCaja == false){
            return false;
        }else{
            return $this->Transaccion_model->actualizar_transaccion($idTRan, $monto, $tipo, $descripcion, $idCaja, $idUser, $tipo_deno);

        }        

    }

    public function anular_transaccion($idTran, $idUsuario)
    {
        $transaccion = $this->Transaccion_model->get_transaccion($idTran);
        if($transaccion == false){
            return array('ok' => false, 'message' => 'No se encontro la transaccion.');
        }

        $row = $transaccion->row();
        $tipo = strtoupper($row->tipo_transaccion);
        if(in_array($tipo, array('APERTURA', 'CIERRE')) || stripos($row->descripcion, 'ANULACION') !== false){
            return array('ok' => false, 'message' => 'Esta transaccion no se puede anular.');
        }

        if($this->Transaccion_model->existe_anulacion($row->id)){
            return array('ok' => false, 'message' => 'Esta transaccion ya tiene una anulacion registrada.');
        }

        $this->db->trans_begin();
        $idAnulacion = $this->Transaccion_model->registrar_anulacion($row, $idUsuario, null, 'Anulado desde caja');
        if($idAnulacion == false){
            $this->db->trans_rollback();
            return array('ok' => false, 'message' => 'No se pudo registrar la anulacion en caja.');
        }

        $idRecibo = $this->extraer_recibo_desde_descripcion($row->descripcion);
        if($idRecibo){
            $this->marcar_recibo_anulado($idRecibo, $idUsuario, 'Anulado desde caja, ref. caja '.$row->id);
        }

        if($this->db->trans_status() === false){
            $this->db->trans_rollback();
            return array('ok' => false, 'message' => 'No se pudo completar la anulacion.');
        }

        $this->db->trans_commit();
        return array('ok' => true, 'id_anulacion' => $idAnulacion, 'id_recibo' => $idRecibo);
    }

    public function anular_pago_recuperacion($idRecibo, $idUsuario)
    {
        $pagos = $this->obtener_pagos_activos_por_recibo($idRecibo);
        if(empty($pagos)){
            return array('ok' => false, 'message' => 'No se encontro un pago activo para anular.');
        }

        $this->db->trans_begin();
        $this->marcar_recibo_anulado($idRecibo, $idUsuario, 'Anulado desde recuperacion');
        $cajaRegistrada = $this->registrar_anulacion_recuperacion($idRecibo, $idUsuario);
        if(!$cajaRegistrada){
            $this->db->trans_rollback();
            return array('ok' => false, 'message' => 'No se pudo registrar la anulacion en caja. Verifique que exista una caja abierta.');
        }

        if($this->db->trans_status() === false){
            $this->db->trans_rollback();
            return array('ok' => false, 'message' => 'No se pudo completar la anulacion.');
        }

        $this->db->trans_commit();
        return array('ok' => true);
    }

    public function registrar_anulacion_recuperacion($idRecibo, $idUsuario)
    {
        $like = $this->db->escape_like_str('No. Transaccion: '.$idRecibo);
        $original = $this->db
            ->where("descripcion LIKE '%".$like."%'", null, false)
            ->where("descripcion NOT LIKE '%ANULACION%'", null, false)
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('transacciones_caja');

        if($original->num_rows() > 0){
            $row = $original->row();
            if($this->Transaccion_model->existe_anulacion($row->id)){
                return true;
            }
            $cajaAbierta = $this->obtener_caja_abierta($idUsuario);
            $cajaDestino = $cajaAbierta ? $cajaAbierta : $row->caja_id;
            return $this->Transaccion_model->registrar_anulacion($row, $idUsuario, $cajaDestino, 'Anulado desde recuperacion');
        }

        $duplicado = $this->db
            ->where('descripcion', 'ANULACION RECUPERACION No. Transaccion: '.$idRecibo)
            ->count_all_results('transacciones_caja');
        if($duplicado > 0){
            return true;
        }

        $cajaAbierta = $this->obtener_caja_abierta($idUsuario);
        if(!$cajaAbierta){
            return false;
        }

        $total = $this->db
            ->select_sum('deposit_amount', 'monto')
            ->where('id_recibo', $idRecibo)
            ->get('loan_payments')
            ->row()
            ->monto;

        return $this->Transaccion_model->registrar_transaccion(
            (float)$total,
            'EGRESOS',
            'ANULACION RECUPERACION No. Transaccion: '.$idRecibo,
            $cajaAbierta,
            $idUsuario,
            'CORDOBA'
        );
    }

    private function extraer_recibo_desde_descripcion($descripcion)
    {
        if(preg_match('/No\.\s*Transaccion:\s*([0-9]+)/i', $descripcion, $matches)){
            return $matches[1];
        }
        return false;
    }

    private function obtener_pagos_activos_por_recibo($idRecibo)
    {
        $query = $this->db
            ->select('loan_id, customer_ID, SUM(deposit_amount) as total_dep')
            ->where('id_recibo', $idRecibo)
            ->where("(nota_credi <> 'Y' OR nota_credi IS NULL)", null, false)
            ->group_by(array('loan_id', 'customer_ID'))
            ->get('loan_payments');

        return $query->num_rows() > 0 ? $query->result() : array();
    }

    private function marcar_recibo_anulado($idRecibo, $idUsuario, $comentario)
    {
        $pagos = $this->obtener_pagos_activos_por_recibo($idRecibo);
        if(empty($pagos)){
            return true;
        }

        $this->db->where('id_recibo', $idRecibo);
        $this->db->where("(nota_credi <> 'Y' OR nota_credi IS NULL)", null, false);
        $this->db->update('loan_payments', array('nota_credi' => 'Y'));

        foreach($pagos as $pago){
            $this->db->insert('capital_account', array(
                'loan_id' => $pago->loan_id,
                'payment_in' => 0,
                'payment_out' => $pago->total_dep,
                'payment_log' => $comentario.' / No. Transaccion: '.$idRecibo,
                'payment_date' => time(),
                'trans_type' => 'ploan',
                'transaction' => 'anular',
                'user_id' => $idUsuario
            ));
            $this->recalcular_totales_prestamo($pago->loan_id);
        }

        $recibo = $this->db->where('id', $idRecibo)->get('recibos');
        if($recibo->num_rows() > 0){
            $row = $recibo->row();
            $nota = trim((string)$row->comentario_nc);
            $nota .= ($nota !== '' ? "\n" : '').$comentario.' el '.date('d/m/Y H:i');
            $this->db->where('id', $idRecibo)->update('recibos', array('comentario_nc' => $nota));
        }

        return true;
    }

    private function recalcular_totales_prestamo($loanId)
    {
        $row = $this->db
            ->select('SUM(deposit_amount) as total_amount_deposite, SUM(penalty_deposited) as total_penalty_deposite, SUM(undeposite_penalty) as total_penalty_undeposite')
            ->where('loan_id', $loanId)
            ->where("(nota_credi <> 'Y' OR nota_credi IS NULL)", null, false)
            ->get('loan_payments')
            ->row();

        $this->db->where('loan_id', $loanId)->update('loans', array(
            'total_amount_deposite' => $row && $row->total_amount_deposite !== null ? $row->total_amount_deposite : 0,
            'total_penalty_deposite' => $row && $row->total_penalty_deposite !== null ? $row->total_penalty_deposite : 0,
            'total_penalty_undeposite' => $row && $row->total_penalty_undeposite !== null ? $row->total_penalty_undeposite : 0
        ));
    }

    public function close_caja($monto, $monto_dolar,$deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05, $deno_0_01, $deno_100_d, $deno_50_d, $deno_20_d, $deno_10_d, $deno_5_d, $deno_1_d)
    {
        $idCaja = $this->obtener_caja_abierta($this->session->userdata('user_id'));
        if($idCaja == false){
            return false;

        }else{
            $this->db->trans_begin();
            $DataCaja = array(
                'fecha_cierre' => date('Y-m-d'),
                'hora_cierre' => date('Y-m-d H:i:s'),
                'usuario_cierre' => $this->session->userdata('user_id'),
                'monto_cierre' => $monto,
                'monto_cierre_dolar' => $monto_dolar,                
                'abierto' => 0            
            );
            $this->db->where('id', $idCaja);
            //$this->db->update('cajas', $DataCaja);
            if(!$this->db->update('cajas', $DataCaja)){
                $error = $this->db->error();
                log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                $this->db->trans_rollback();
                return false;
            }else{
                $data1 = array(
                    'caja_id' => $idCaja,
                    'tipo_transaccion' => 'CIERRE',
                    'fecha_transaccion' => date('Y-m-d'),
                    'hora_transaccion' => date('Y-m-d H:i:s'),
                    'usuario' => $this->session->userdata('user_id'),
                    'monto' => $monto,
                    'moneda' => 'CORDOBA',
                    'descripcion' => 'Cierre de caja en Cordobas'
                );
                if(!$this->db->insert('transacciones_caja', $data1)){
                    $error = $this->db->error();
                    log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                    $this->db->trans_rollback();
                    return false;
                }else{
                    $id_trans = $this->db->insert_id();
                    $id_deno = $this->Transaccion_model->registrar_denominacion($id_trans, $deno_1000, $deno_500, $deno_200, $deno_100, $deno_50, $deno_20, $deno_10, $deno_5, $deno_1, $deno_0_50, $deno_0_25, $deno_0_10, $deno_0_05, $deno_0_01);
                    if($id_deno != false){
                        $data2 = array(
                            'caja_id' => $idCaja,
                            'tipo_transaccion' => 'CIERRE',
                            'fecha_transaccion' => date('Y-m-d'),
                            'hora_transaccion' => date('Y-m-d H:i:s'),
                            'usuario' => $this->session->userdata('user_id'),
                            'monto' => $monto_dolar,
                            'moneda' => 'DOLAR',
                            'descripcion' => 'Cierre de caja en Dolares'
                        );
                        if(!$this->db->insert('transacciones_caja', $data2)){
                            $error = $this->db->error();
                            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                            $this->db->trans_rollback();
                            return false;
                        }else{
                            $id_trans2 = $this->db->insert_id();
                            $id_deno2 = $this->Transaccion_model->registrar_denominacion($id_trans2, "", "", "", $deno_100_d, $deno_50_d, $deno_20_d, $deno_10_d, $deno_5_d, $deno_1_d, "", "", "", "","");
                            if($id_deno2 != false){
                                if($this->db->trans_status() === false){
                                    $this->db->trans_rollback();
                                    return false;
                                }
                                $this->db->trans_commit();
                                return true;
                            }
                            else{
                                $this->db->trans_rollback();
                                return false;
                            }
                        }
                        
                     }else{
                        $this->db->trans_rollback();
                        return false;
                     }
                }

                
             }
               // return true;

      }
        //    return true;
        

    }
    public function close_cajaSUP($monto, $user_cierre, $id_Caja)
    {
        
        $DataCaja = array(
            'fecha_cierre' => date('Y-m-d'),
            'hora_cierre' => date('Y-m-d H:i:s'),
            'usuario_cierre' => $user_cierre,
            'monto_cierre' => $monto,
            'abierto' => 0            
        );
        $this->db->where('id', $id_Caja);
        //$this->db->update('cajas', $DataCaja);
        if(!$this->db->update('cajas', $DataCaja)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{
            $data = array(
                'caja_id' => $id_Caja,
                'tipo_transaccion' => 'CIERRE',
                'fecha_transaccion' => date('Y-m-d'),
                'hora_transaccion' => date('Y-m-d H:i:s'),
                'usuario' => $this->session->userdata('user_id'),
                'monto' => $monto,
                'descripcion' => 'Cierre de caja'
            );
            if(!$this->db->insert('transacciones_caja', $data)){
                $error = $this->db->error();
                log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                return false;
            }
            return true;

        }
        //    return true;
    }
    
    public function edit_close_cajaSUP($monto, $user_cierre, $id_Caja)
    {
        
        $DataCaja = array(            
            'usuario_cierre' => $user_cierre,
            'monto_cierre' => $monto            
        );
        $this->db->where('id', $id_Caja);
        //$this->db->update('cajas', $DataCaja);
        if(!$this->db->update('cajas', $DataCaja)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{
            $data = array(
                'usuario' => $user_cierre,
                'monto' => $monto                
            );
            $this->db->where('caja_id', $id_Caja);
            $this->db->where('descripcion', "Cierre de caja");
            if(!$this->db->update('transacciones_caja', $data)){
                $error = $this->db->error();
                log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                return false;
            }else
              return true;
        }
        //    return true;
    }

    /*public function registrar_transaccion($monto, $descripcion)
    {
        $data = array(
            'fecha' => date('Y-m-d'),
            'hora' => date('H:i:s'),
            'usuario' => $this->session->userdata('username'),
            'monto' => $monto,
            'descripcion' => $descripcion
        );
        $this->db->insert('transacciones_caja', $data);
    }*/
    
    public function get_transaccionesCajaAbierta()
    {
       $idCaja = $this->obtener_caja_abierta($this->session->userdata('user_id'));
       //$idCaja = $this->obtener_Idcaja($this->session->userdata('user_id'));
       //return $this->Transaccion_model->transacciones(1);
      //  $idCaja = $this->obtener_caja_abierta($this->session->userdata('user_id'));
        if($idCaja == false){
            return false;
        }else{            
            return $this->Transaccion_model->transacciones($idCaja);
        }
    }
    public function get_transacciones($idCaja)
    {        
      return $this->Transaccion_model->transaccionesCajaAbierta($idCaja);     
    }

    public function obtener_reporte_caja()
    {
        $ingresos = 0;
        $gastos = 0;
        $idCaja = $this->obtener_caja_abierta($this->session->userdata('user_id'));
        if($idCaja != False){
            $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);
            if($id_LastCierre != False)
            {
                $id = $id_LastCierre["id"];
                if($id_LastCierre["consulta"] == "cierre")
                    $q = "id >  $id ";
                else if ($id_LastCierre["consulta"] == "apertura")
                     $q = "id >= $id";

                $ingresos = $this->db->select_sum('monto')
                            ->from('transacciones_caja')
                            ->where('caja_id', $idCaja)
                           // ->where('id > ', $id_LastCierre)
                           ->where($q)
                            ->where('moneda', "CORDOBA")
                            ->where_in('tipo_transaccion', array('OTROS INGRESOS','INGRESOS', 'Apertura', 'APERTURA'))
                            ->get()
                            ->row()
                            ->monto;
                $gastos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                                ->where($q)
                               // ->where('id >', $id_LastCierre)
                                ->where('moneda', "CORDOBA")
                                ->where_in('tipo_transaccion', array('OTROS EGRESOS','EGRESOS', 'Cierre', 'CIERRE'))
                                ->get()
                                ->row()
                                ->monto;
            }

        }
        $saldo_actual = $ingresos - $gastos;
        return array(
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'saldo_actual' => $saldo_actual
        );
    }
    public function obtener_reporte_caja_dolar($idCaja)
    {
       // $idCaja = $this->obtener_caja_abierta($this->session->userdata('user_id'));
       
      /* $ingresos = 0;
       $gastos = 0;
       $idCaja = $this->obtener_caja_abierta($this->session->userdata('user_id'));
       if($idCaja != False){
           $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);
           
           $id = $id_LastCierre["id"];
           if($id_LastCierre["consulta"] == "cierre")
               $q = "id >  $id ";
           else if ($id_LastCierre["consulta"] == "apertura")
                $q = "id >= $id";

           if($id_LastCierre != False)
           {
                $ingresos = $this->db->select_sum('monto')
                                    ->from('transacciones_caja')
                                    ->where('caja_id', $idCaja)
                                    //->where('id > ', $id_LastCierre)
                                    ->where($q)
                                    ->where('moneda', 'DOLAR')
                                    ->where_in('tipo_transaccion', array('INGRESOS','OTROS INGRESOS', 'Apertura', 'APERTURA'))
                                    ->get()
                                    ->row()
                                    ->monto;
                $gastos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                                //->where('id > ', $id_LastCierre)
                                ->where($q)
                                ->where('moneda', 'DOLAR')
                                ->where_in('tipo_transaccion', array('EGRESOS','OTROS EGRESOS', 'Cierre', 'CIERRE'))
                                ->get()
                                ->row()
                                ->monto;
           }
        }
        $saldo_actual = $ingresos - $gastos;
        return array(
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'saldo_actual' => $saldo_actual
        );*/

             
        $this->db->select('abierto');
        $this->db->from('cajas');
        $this->db->where('id', $idCaja); 
        $estado = 0;
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
             $estado = $row->abierto;
        } 
        $ingresos = 0;
        $gastos = 0;

        $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);


            $id = $id_LastCierre["id"];
            if($id_LastCierre["consulta"] == "cierre")
                $q = "id >  $id ";
            else if ($id_LastCierre["consulta"] == "apertura")
                    $q = "id >= $id";



            if($id_LastCierre != False){
                $ingresos = $this->db->select_sum('monto')
                                    ->from('transacciones_caja')
                                    ->where('caja_id', $idCaja)
                                    //->where('id >', $id_LastCierre)
                                    ->where($q)
                                    ->where('moneda', "DOLAR")
                                    ->where_in('tipo_transaccion', array('INGRESOS','OTROS INGRESOS', 'Apertura', 'APERTURA'))
                                    ->get()
                                    ->row()
                                    ->monto;
                $gastos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                            // ->where('id >', $id_LastCierre)
                            ->where($q)
                                ->where('moneda', "DOLAR")
                                ->where_in('tipo_transaccion', array('EGRESOS','OTROS EGRESOS', 'Cierre', 'CIERRE'))
                                ->get()
                                ->row()
                                ->monto;
            }
            $saldo_actual = $ingresos - $gastos;
            return array(
                'estado' => $estado,
                'ingresos' => $ingresos,
                'gastos' => $gastos,
                'saldo_actual' => $saldo_actual
            );
        
    }
    public function obtener_reporte_caja_dolarCerrada($idCaja)
    {
           
        $this->db->select('abierto');
        $this->db->from('cajas');
        $this->db->where('id', $idCaja); 
        $estado = 0;
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
             $estado = $row->abierto;
        } 
        $ingresos = 0;
        $gastos = 0;
        $saldo_actual = 0;

        $estadoCAJA =  $this->Caja_model->get_estadoCaja($idCaja);
        if($estadoCAJA != 2){
            if($estadoCAJA == 0)
            $id_LastCierre = $this->Transaccion_model->get_idCierreAdminDolar($idCaja);//obtiene desde la ultima pertura estando la caja cerrada
         else
            $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);//obtiene el ultimo cierre estando la caja abierta

          //  $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);


            $id = $id_LastCierre["id"];
            if($id_LastCierre["consulta"] == "cierre")
                $q = "id >  $id ";
            else if ($id_LastCierre["consulta"] == "apertura")
                $q = "id >= $id";



            if($id_LastCierre != False){
                $ingresos = $this->db->select_sum('monto')
                                    ->from('transacciones_caja')
                                    ->where('caja_id', $idCaja)
                                    //->where('id >', $id_LastCierre)
                                    ->where($q)
                                    ->where('moneda', "DOLAR")
                                    ->where_in('tipo_transaccion', array('INGRESOS','OTROS INGRESOS', 'Apertura', 'APERTURA'))
                                    ->get()
                                    ->row()
                                    ->monto;
                $gastos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                            // ->where('id >', $id_LastCierre)
                            ->where($q)
                                ->where('moneda', "DOLAR")
                                ->where_in('tipo_transaccion', array('EGRESOS','OTROS EGRESOS','Cierre', 'CIERRE'))
                                ->get()
                                ->row()
                                ->monto;
            }
            $saldo_actual = $ingresos - $gastos;
           
        }
        return array(
            'estado' => $estado,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'saldo_actual' => $saldo_actual
        );
    }
    public function obtener_reporte_cajaCierreDol($idCaja, $idLast)
    {
        $this->db->select('abierto');
            $this->db->from('cajas');
            $this->db->where('id', $idCaja); 
            $estado = 0;
            $query = $this->db->get();
            if ($query->num_rows() > 0) {
                $row = $query->row();
                 $estado = $row->abierto;
            } 
            $ingresos = 0;
            $gastos = 0;
            $id_LastCierre = $idLast;
            if($id_LastCierre != False){
                $ingresos = $this->db->select_sum('monto')
                                    ->from('transacciones_caja')
                                    ->where('caja_id', $idCaja)
                                    ->where('id >', $id_LastCierre)
                                    ->where('moneda', "DOLAR")
                                    ->where_in('tipo_transaccion', array('OTROS INGRESOS','INGRESOS', 'Apertura', 'APERTURA'))
                                    ->get()
                                    ->row()
                                    ->monto;
                $gastos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                                ->where('id >', $id_LastCierre)
                                ->where('moneda', "DOLAR")
                                ->where_in('tipo_transaccion', array('EGRESOS','OTROS EGRESOS', 'Cierre', 'CIERRE'))
                                ->get()
                                ->row()
                                ->monto;
            }
            $saldo_actual = $ingresos - $gastos;
            return array(
                'estado' => $estado,
                'ingresos' => $ingresos,
                'gastos' => $gastos,
                'saldo_actual' => $saldo_actual
            );
        
    }
    public function obtener_reporte_cajaAdminCerrada($idCaja)
    {        
        $this->db->select('abierto');
        $this->db->from('cajas');
        $this->db->where('id', $idCaja); 
        $estado = 0;
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
             $estado = $row->abierto;
        } 
        $ingresos = 0;
        $gastos = 0;

        $estadoCAJA =  $this->Caja_model->get_estadoCaja($idCaja);
        if($estadoCAJA != 2){
            if($estadoCAJA == 0)
            $id_LastCierre = $this->Transaccion_model->get_idCierreAdmin($idCaja);//obtiene desde la ultima pertura estando la caja cerrada
         else
            $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);//obtiene el ultimo cierre estando la caja abierta

          //  $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);


            $id = $id_LastCierre["id"];
            if($id_LastCierre["consulta"] == "cierre")
                $q = "id >  $id ";
            else if ($id_LastCierre["consulta"] == "apertura")
                $q = "id >= $id";



            if($id_LastCierre != False){
                $ingresos = $this->db->select_sum('monto')
                                    ->from('transacciones_caja')
                                    ->where('caja_id', $idCaja)
                                    //->where('id >', $id_LastCierre)
                                    ->where($q)
                                    ->where('moneda', "CORDOBA")
                                    ->where_in('tipo_transaccion', array('INGRESOS','OTROS INGRESOS', 'Apertura', 'APERTURA'))
                                    ->get()
                                    ->row()
                                    ->monto;
                $gastos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                            // ->where('id >', $id_LastCierre)
                            ->where($q)
                                ->where('moneda', "CORDOBA")
                                ->where_in('tipo_transaccion', array('EGRESOS','OTROS EGRESOS', 'Cierre', 'CIERRE'))
                                ->get()
                                ->row()
                                ->monto;
            }
            $saldo_actual = $ingresos - $gastos;
            return array(
                'estado' => $estado,
                'ingresos' => $ingresos,
                'gastos' => $gastos,
                'saldo_actual' => $saldo_actual
            );
        }
    }
    public function obtener_reporte_cajaAdmin($idCaja)
    {        
        $this->db->select('abierto');
        $this->db->from('cajas');
        $this->db->where('id', $idCaja); 
        $estado = 0;
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
             $estado = $row->abierto;
        } 
        $ingresos = 0;
        $gastos = 0;

        $id_LastCierre = $this->Transaccion_model->get_idCierre($idCaja);


            $id = $id_LastCierre["id"];
            if($id_LastCierre["consulta"] == "cierre")
                $q = "id >  $id ";
            else if ($id_LastCierre["consulta"] == "apertura")
                    $q = "id >= $id";



            if($id_LastCierre != False){
                $ingresos = $this->db->select_sum('monto')
                                    ->from('transacciones_caja')
                                    ->where('caja_id', $idCaja)
                                    //->where('id >', $id_LastCierre)
                                    ->where($q)
                                    ->where('moneda', "CORDOBA")
                                    ->where_in('tipo_transaccion', array('INGRESOS','OTROS INGRESOS', 'Apertura', 'APERTURA'))
                                    ->get()
                                    ->row()
                                    ->monto;
                $gastos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                            // ->where('id >', $id_LastCierre)
                            ->where($q)
                                ->where('moneda', "CORDOBA")
                                ->where_in('tipo_transaccion', array('EGRESOS','OTROS EGRESOS', 'Cierre', 'CIERRE'))
                                ->get()
                                ->row()
                                ->monto;
            }
            $saldo_actual = $ingresos - $gastos;
            return array(
                'estado' => $estado,
                'ingresos' => $ingresos,
                'gastos' => $gastos,
                'saldo_actual' => $saldo_actual
            );
        
    }
    public function obtener_reporte_cajaCierreCor($idCaja, $idLast)
    {        
        $this->db->select('abierto');
        $this->db->from('cajas');
        $this->db->where('id', $idCaja); 
        $estado = 0;
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
             $estado = $row->abierto;
        } 
        $ingresos = 0;
        $gastos = 0;
        $id_LastCierre = $idLast;
        if($id_LastCierre != False){
            $ingresos = $this->db->select_sum('monto')
                                ->from('transacciones_caja')
                                ->where('caja_id', $idCaja)
                                ->where('id >', $id_LastCierre)
                                ->where('moneda', "CORDOBA")
                                ->where_in('tipo_transaccion', array('INGRESOS','OTROS INGRESOS', 'Apertura', 'APERTURA'))
                                ->get()
                                ->row()
                                ->monto;
            $gastos = $this->db->select_sum('monto')
                            ->from('transacciones_caja')
                            ->where('caja_id', $idCaja)
                            ->where('id >', $id_LastCierre)
                            ->where('moneda', "CORDOBA")
                            ->where_in('tipo_transaccion', array('OTROS EGRESOS','EGRESOS', 'Cierre', 'CIERRE'))
                            ->get()
                            ->row()
                            ->monto;
        }
        $saldo_actual = $ingresos - $gastos;
        return array(
            'estado' => $estado,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'saldo_actual' => $saldo_actual
        );
    }
    public function get_datosCaja($id){
        //$usuario = $this->session->userdata('user_id');
        $this->db->where('id', $id);
        //$this->db->where('usuario', $usuario);
        $query = $this->db->get('cajas');
        if ($query->num_rows() > 0) {
          return $query;
        }else{
          return false;
        }
    }
    public function actualizar_caja($monto, $id_caja, $id_usuario)
    {
        $DataCaja = array(
          //  'fecha_apertura' => date('Y-m-d'),
           // 'hora_apertura' => date('Y-m-d H:i:s'),
            'usuario_apertura' => $id_usuario,
            'monto_apertura' => $monto,
            //'abierto' => 1            
        );        
        $this->db->where('id', $id_caja);
        if(!$this->db->update('cajas', $DataCaja)){
            $error = $this->db->error();
            log_message('error', 'Error al insertar en la tabla: '.$error['message']);
            return false;
        }else{

            $data = array(
                'usuario' => $id_usuario,
                'monto' => $monto                
            );
            $this->db->where('caja_id', $id_caja);
            $this->db->where('tipo_transaccion', "APERTURA");
            if(!$this->db->update('transacciones_caja', $data)){
                $error = $this->db->error();
                log_message('error', 'Error al insertar en la tabla: '.$error['message']);
                return false;
            }else
              return true;
        }

      }
    public function get_Cajas()
    {        
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('cajas');
        //return $query->result_array();

        //$this->db->where('abierto', 1);
        //$query = $this->db->get();
        if ($query->num_rows() > 0) {
          //  $row = $query->row();
            //return //$row->id;
            return $query;
        } else {
            return false;
        }

    }
    public function get_CajasUser($user)
    {   $this->db->select('*');
        $this->db->from('cajas');
        $this->db->where('usuario_apertura', $user);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get();
        //return $query->result_array();

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return false;
        }

    }
    public function delete_caja($id){
        $this->db->trans_start();
        $this->db->where('caja_id', $id);
        $this->db->delete('transacciones_caja');
        $this->db->where('id', $id);
        $this->db->delete('cajas');
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            $error = $this->db->error();
            log_message('error', 'Error al eliminar : '.$error['message']);
            return false;
        } else {
            return true;
        }
    }
      
}
