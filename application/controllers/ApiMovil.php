<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';

class ApiMovil extends REST_Controller {

    public function __construct()
    {
        parent::__construct();

        // CORS Headers para app móvil
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, PATCH, DELETE');
        header('Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With');
        header('Access-Control-Max-Age: 3600');

        // Preflight OPTIONS
        if ($this->input->method() === 'options') {
            $this->response(null, 200);
            return;
        }

        $this->load->database();
        $this->load->library('Authorization_Token');
        $this->load->library('Global_lib');
        $this->load->model('Common_model');
        $this->load->model('AppMovil_model');
        $this->load->model('Caja_model');
        $this->load->model('Transaccion_model');
        $this->load->helper('text');
    }

    // ---- Helper: validar token y retornar user_id ----
    private function _validate_token()
    {
        $headers = $this->input->request_headers();
        if (!isset($headers['Authorization'])) {
            return false;
        }
        $datos = $this->authorization_token->validateToken($headers['Authorization']);
        if ($datos['status'] == true) {
            $id_usr = $datos['data']->id;
            $sql = "select ac_app from roles where id_user = " . intval($id_usr);
            $roles = $this->Common_model->commonQuery($sql);
            if ($roles->num_rows() > 0) {
                $r = $roles->row();
                if ($r->ac_app == "Y") {
                    return $id_usr;
                }
            }
        }
        return false;
    }

    private function _error_response($msg, $code = 2)
    {
        $this->response(array('estado' => $code, 'datos' => $msg));
    }

    // =================================================================
    // POST /apimovil/login
    // =================================================================
    public function login_post()
    {
        $usr = $this->post('username');
        $pass = $this->post('password');
        $device = $this->post('device');

        if (empty($usr) || empty($pass)) {
            return $this->_error_response('Usuario y contraseña requeridos');
        }

        $sql = "select user_id, nombres, apellidos, codigo from users where user_name='" . $this->db->escape_str($usr) . "' and user_pass = '" . md5($pass) . "'";
        $detail = $this->Common_model->commonQuery($sql);

        if ($detail->num_rows() == 0) {
            return $this->_error_response('Datos incorrectos validar Usuario-Password');
        }

        $data = $detail->row();
        $sql2 = "select ac_app from roles where id_user= " . $data->user_id;
        $roles = $this->Common_model->commonQuery($sql2);

        if ($roles->num_rows() == 0 || $roles->row()->ac_app != "Y") {
            return $this->_error_response('No tiene permisos, Contactar al admin.');
        }

        // Registrar acceso
        $this->Common_model->commonInsert('acceso', array(
            'id_user' => $data->user_id,
            'fecha'   => time(),
            'medio'   => "APP"
        ));

        // Generar token
        $token = $this->authorization_token->generateToken(array(
            'id'     => $data->user_id,
            'nombre' => $data->nombres . " " . $data->apellidos
        ));

        // Registrar dispositivo si viene
        if (!empty($device) && is_array($device) && !empty($device['device_uuid'])) {
            $this->AppMovil_model->register_device($data->user_id, $device);
        }

        // Log auditoría
        $this->AppMovil_model->log_audit(array(
            'user_id'     => $data->user_id,
            'action'      => 'login',
            'entity_type' => 'user',
            'entity_id'   => $data->user_id,
            'device_uuid' => isset($device['device_uuid']) ? $device['device_uuid'] : null,
            'latitude'    => $this->post('latitude'),
            'longitude'   => $this->post('longitude')
        ));

        // Obtener permisos
        $permisos = $this->Common_model->commonQuery("select * from roles where id_user = " . $data->user_id);
        $perms = array();
        if ($permisos->num_rows() > 0) {
            $perms = (array) $permisos->row();
        }

        $this->response(array(
            'estado'   => 1,
            'id'       => $data->user_id,
            'nombre'   => $data->nombres . " " . $data->apellidos,
            'codigo'   => $data->codigo,
            'token'    => $token,
            'permisos' => $perms
        ));
    }

    // =================================================================
    // POST /apimovil/refresh_token
    // =================================================================
    public function refresh_token_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $usr = $this->Common_model->commonQuery("select user_id, nombres, apellidos from users where user_id = " . intval($user_id));
        if ($usr->num_rows() == 0) return $this->_error_response('Usuario no encontrado');

        $data = $usr->row();
        $token = $this->authorization_token->generateToken(array(
            'id'     => $data->user_id,
            'nombre' => $data->nombres . " " . $data->apellidos
        ));

        $this->response(array('estado' => 1, 'token' => $token));
    }

    // =================================================================
    // GET /apimovil/config
    // =================================================================
    public function config_get()
    {
        $config = $this->AppMovil_model->get_config();
        $min_version = isset($config['app_min_version']) ? $config['app_min_version'] : '1.0.0';

        // Obtener opciones del sistema
        $options = $this->Common_model->commonQuery("select * from options");
        $sys = array();
        if ($options->num_rows() > 0) {
            foreach ($options->result() as $row) {
                $sys[$row->option_key] = $row->option_value;
            }
        }

        $this->response(array(
            'estado'      => 1,
            'config'      => $config,
            'system'      => $sys,
            'min_version' => $min_version
        ));
    }

    // =================================================================
    // GET /apimovil/permissions
    // =================================================================
    public function permissions_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $permisos = $this->Common_model->commonQuery("select * from roles where id_user = " . intval($user_id));
        $perms = array();
        if ($permisos->num_rows() > 0) {
            $perms = (array) $permisos->row();
        }
        $this->response(array('estado' => 1, 'permisos' => $perms));
    }

    // =================================================================
    // GET /apimovil/portfolio
    // =================================================================
    public function portfolio_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $fe_hoy_f = $this->global_lib->get_default_date("", time());
        $fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

        // Verificar si es admin (ad_cartera = 'Y') para ver toda la cartera
        $is_admin = false;
        $roles_q = $this->Common_model->commonQuery("SELECT ad_cartera FROM roles WHERE id_user = " . intval($user_id));
        if ($roles_q->num_rows() > 0 && $roles_q->row()->ad_cartera == 'Y') {
            $is_admin = true;
        }

        $where_asignado = $is_admin ? "" : "and cst.asignado = '$user_id'";

        $query = $this->Common_model->commonQuery("
            select loans.*, cst.*
            from loans
            inner join customers cst on cst.customer_ID = loans.customer_ID
            where 1=1
              $where_asignado
              and loan_type = 'personal'
              and loan_status = 'open'
              and ROUND(total_monto_pagar) > ROUND(total_amount_deposite)
            order by cst.customer_name asc
        ");

        $portfolio = array();
        if ($query->num_rows() > 0) {
            $fechaHoy = date('d/m/Y');
            foreach ($query->result() as $row) {
                $contactos = trim(
                    ($row->customer_mobile != '' && $row->customer_mobile != '0' ? ' ' . $row->customer_mobile : '') .
                    ($row->cel_tigo != '' && $row->cel_tigo != '0' ? ' ' . $row->cel_tigo : '') .
                    ($row->cel_claro != '' && $row->cel_claro != '0' ? ' ' . $row->cel_claro : '')
                );

                $estado_pago = "No";
                $q2 = $this->Common_model->commonQuery("SELECT lp.deposit_amount FROM loan_payments lp WHERE lp.entry_date = '$fechaHoy' and lp.nota_credi <> 'Y' and deposit_amount > 0 and lp.loan_id = $row->loan_id");
                if ($q2->num_rows() > 0) $estado_pago = "Si";

                $saldo = $row->total_monto_pagar - $row->total_amount_deposite;
                $cuotas_pagadas = $row->casignada > 0 ? floor($row->total_amount_deposite / $row->casignada) : 0;

                $u = array(
                    'loan_id'       => $row->loan_id,
                    'id_prestamo'   => $row->customer_acc_no,
                    'customer_id'   => $row->customer_ID,
                    'cedula'        => $row->num_identificacion,
                    'name'          => strtoupper($row->customer_name),
                    'monto'         => $row->principal_amount,
                    'cuota'         => $row->casignada,
                    'depositado'    => $row->total_amount_deposite,
                    'total_pagar'   => $row->total_monto_pagar,
                    'saldo'         => round($saldo, 2),
                    'cuotas_pagadas'=> $cuotas_pagadas,
                    'frecuencia'    => $row->frecuencia,
                    'dia'           => $row->frecuencia == 1 ? $row->cobranza : $row->dia_pago,
                    'direccion'     => $row->customer_address,
                    'telefonos'     => $contactos,
                    'estado_pago'   => $estado_pago,
                    'vencido'       => $row->fecha_vencimiento < $fe_hoy ? 1 : 0,
                    'fecha_vence'   => $row->fecha_vencimiento
                );
                $portfolio[] = $u;
            }
        }

        $this->response(array('estado' => 1, 'datos' => $portfolio, 'total' => count($portfolio)));
    }

    // =================================================================
    // GET /apimovil/customer/{id}
    // =================================================================
    public function customer_get($id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$id) return $this->_error_response('ID de cliente requerido');

        // Verificar si es admin para ver cualquier cliente
        $is_admin = false;
        $roles_q = $this->Common_model->commonQuery("SELECT ad_cartera FROM roles WHERE id_user = " . intval($user_id));
        if ($roles_q->num_rows() > 0 && $roles_q->row()->ad_cartera == 'Y') {
            $is_admin = true;
        }
        $where_asignado = $is_admin ? "" : "and asignado = '$user_id'";

        $q = $this->Common_model->commonQuery("select * from customers where customer_ID = " . intval($id) . " $where_asignado");
        if ($q->num_rows() == 0) return $this->_error_response('Cliente no encontrado');

        $cst = $q->row();
        $loans_q = $this->Common_model->commonQuery("
            select * from loans where customer_ID = " . intval($id) . " and loan_type = 'personal' and loan_status = 'open'
            and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) order by loan_id desc
        ");

        $loans = array();
        if ($loans_q->num_rows() > 0) {
            foreach ($loans_q->result() as $l) {
                $payments_q = $this->Common_model->commonQuery("select payment_id, deposit_amount, entry_date, id_recibo, hora from loan_payments where loan_id = " . $l->loan_id . " and deposit_amount > 0 and nota_credi <> 'Y' order by payment_id desc limit 10");
                $payments = array();
                if ($payments_q->num_rows() > 0) {
                    foreach ($payments_q->result() as $p) {
                        $payments[] = (array) $p;
                    }
                }
                $loan_data = (array) $l;
                $loan_data['recent_payments'] = $payments;
                $loans[] = $loan_data;
            }
        }

        $this->response(array(
            'estado'  => 1,
            'cliente' => (array) $cst,
            'loans'   => $loans
        ));
    }

    // =================================================================
    // POST /apimovil/locations
    // =================================================================
    public function locations_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $locations = $this->post('locations');
        if (!empty($locations) && is_array($locations)) {
            foreach ($locations as &$loc) { $loc['user_id'] = $user_id; }
            $results = $this->AppMovil_model->register_locations_batch($locations);
            return $this->response(array('estado' => 1, 'results' => $results));
        }

        $data = array(
            'user_id'     => $user_id,
            'event_type'  => $this->post('event_type'),
            'latitude'    => $this->post('latitude'),
            'longitude'   => $this->post('longitude'),
            'accuracy'    => $this->post('accuracy'),
            'ref_id'      => $this->post('ref_id'),
            'ref_type'    => $this->post('ref_type'),
            'device_uuid' => $this->post('device_uuid'),
            'notes'       => $this->post('notes'),
            'local_uuid'  => $this->post('local_uuid')
        );
        $id = $this->AppMovil_model->register_location($data);
        $this->response(array('estado' => 1, 'id' => $id));
    }

    // =================================================================
    // POST /apimovil/expenses
    // =================================================================
    public function expenses_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $data = array(
            'user_id'     => $user_id,
            'amount'      => $this->post('amount'),
            'concept'     => $this->post('concept'),
            'category'    => $this->post('category'),
            'latitude'    => $this->post('latitude'),
            'longitude'   => $this->post('longitude'),
            'device_uuid' => $this->post('device_uuid'),
            'local_uuid'  => $this->post('local_uuid')
        );

        if (empty($data['amount']) || empty($data['concept']) || empty($data['local_uuid'])) {
            return $this->_error_response('Monto, concepto y local_uuid son requeridos');
        }

        // Registrar en caja si hay caja abierta
        $caja_abierta = $this->Caja_model->obtener_caja_abierta($user_id);
        if ($caja_abierta) {
            $data['caja_id'] = $caja_abierta;
            $this->Transaccion_model->registrar_transaccion(
                $data['amount'], 'EGRESOS',
                'Gasto operativo APP: ' . $data['concept'],
                $caja_abierta, $user_id, 'CORDOBA'
            );
        }

        $result = $this->AppMovil_model->register_expense($data);

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'expense_created',
            'entity_type' => 'expense', 'entity_id' => $result['id'],
            'new_value' => json_encode($data), 'device_uuid' => $data['device_uuid']
        ));

        $this->response(array('estado' => 1, 'id' => $result['id'], 'duplicated' => $result['duplicated']));
    }

    // =================================================================
    // POST /apimovil/schedules
    // =================================================================
    public function schedules_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $items = $this->post('items');
        if (!empty($items) && is_array($items)) {
            $results = array();
            foreach ($items as $item) {
                $item['user_id'] = $user_id;
                $results[] = $this->AppMovil_model->create_schedule($item);
            }
            return $this->response(array('estado' => 1, 'results' => $results));
        }

        $data = array(
            'user_id'       => $user_id,
            'customer_id'   => $this->post('customer_id'),
            'loan_id'       => $this->post('loan_id'),
            'schedule_date' => $this->post('schedule_date'),
            'priority'      => $this->post('priority'),
            'notes'         => $this->post('notes'),
            'local_uuid'    => $this->post('local_uuid')
        );
        $result = $this->AppMovil_model->create_schedule($data);
        $this->response(array('estado' => 1, 'id' => $result['id'], 'duplicated' => $result['duplicated']));
    }

    // =================================================================
    // GET /apimovil/cashbox
    // =================================================================
    public function cashbox_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $tod = $this->global_lib->get_default_date('', time());
        $caja_abierta = $this->Caja_model->obtener_caja_abierta($user_id);

        // Cobros del día
        $cobros = $this->Common_model->commonQuery("
            select sum(lp.deposit_amount) as total_cobrado, count(distinct lp.id_recibo) as num_recibos
            from loan_payments lp
            where lp.entry_date = '$tod' and lp.user_id = '$user_id'
              and lp.nota_credi <> 'Y' and lp.deposit_amount > 0
        ");
        $total_cobrado = 0; $num_recibos = 0;
        if ($cobros->num_rows() > 0) {
            $r = $cobros->row();
            $total_cobrado = $r->total_cobrado ? $r->total_cobrado : 0;
            $num_recibos = $r->num_recibos ? $r->num_recibos : 0;
        }

        // Gastos del día
        $gastos = $this->AppMovil_model->get_expenses_by_user_date($user_id, date('Y-m-d'));
        $total_gastos = 0;
        if ($gastos->num_rows() > 0) {
            foreach ($gastos->result() as $g) { $total_gastos += $g->amount; }
        }

        $this->response(array(
            'estado' => 1,
            'datos' => array(
                'total_cobrado'  => round($total_cobrado, 2),
                'total_gastos'   => round($total_gastos, 2),
                'num_recibos'    => $num_recibos,
                'efectivo_neto'  => round($total_cobrado - $total_gastos, 2),
                'caja_abierta'   => $caja_abierta ? true : false,
                'caja_id'        => $caja_abierta
            )
        ));
    }

    // =================================================================
    // POST /apimovil/cashbox_close
    // =================================================================
    public function cashbox_close_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $data = array(
            'user_id'            => $user_id,
            'closing_date'       => date('Y-m-d'),
            'total_collected'    => $this->post('total_collected'),
            'total_expenses'     => $this->post('total_expenses'),
            'total_disbursements'=> $this->post('total_disbursements'),
            'expected_cash'      => $this->post('expected_cash'),
            'declared_cash'      => $this->post('declared_cash'),
            'difference'         => $this->post('difference'),
            'receipts_count'     => $this->post('receipts_count'),
            'clients_visited'    => $this->post('clients_visited'),
            'latitude'           => $this->post('latitude'),
            'longitude'          => $this->post('longitude'),
            'device_uuid'        => $this->post('device_uuid'),
            'local_uuid'         => $this->post('local_uuid'),
            'notes'              => $this->post('notes')
        );

        $result = $this->AppMovil_model->register_daily_closing($data);

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'close_day',
            'entity_type' => 'daily_closing', 'entity_id' => $result['id'],
            'device_uuid' => $data['device_uuid'],
            'latitude' => $data['latitude'], 'longitude' => $data['longitude']
        ));

        $this->response(array('estado' => 1, 'id' => $result['id'], 'duplicated' => $result['duplicated']));
    }

    // =================================================================
    // POST /apimovil/sync_push
    // =================================================================
    public function sync_push_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $operations = $this->post('operations');
        if (empty($operations) || !is_array($operations)) {
            return $this->_error_response('Se requiere un array de operaciones');
        }

        $results = $this->AppMovil_model->process_sync_push($user_id, $operations);

        if ($this->post('device_uuid')) {
            $this->AppMovil_model->update_device_sync($this->post('device_uuid'));
        }

        $this->response(array('estado' => 1, 'results' => $results));
    }

    // =================================================================
    // GET /apimovil/sync_pull
    // =================================================================
    public function sync_pull_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $last_sync = $this->get('last_sync');
        $data = $this->AppMovil_model->get_sync_pull_data($user_id, $last_sync);
        $data['server_time'] = date('Y-m-d H:i:s');

        $this->response(array('estado' => 1, 'datos' => $data));
    }

    // =================================================================
    // POST /apimovil/audit_events
    // =================================================================
    public function audit_events_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $events = $this->post('events');
        if (!empty($events) && is_array($events)) {
            foreach ($events as &$e) { $e['user_id'] = $user_id; }
            $ids = $this->AppMovil_model->log_audit_batch($events);
            return $this->response(array('estado' => 1, 'ids' => $ids));
        }

        $data = array(
            'user_id'     => $user_id,
            'action'      => $this->post('action'),
            'entity_type' => $this->post('entity_type'),
            'entity_id'   => $this->post('entity_id'),
            'old_value'   => $this->post('old_value'),
            'new_value'   => $this->post('new_value'),
            'reason'      => $this->post('reason'),
            'device_uuid' => $this->post('device_uuid'),
            'latitude'    => $this->post('latitude'),
            'longitude'   => $this->post('longitude'),
            'metadata'    => $this->post('metadata')
        );
        $id = $this->AppMovil_model->log_audit($data);
        $this->response(array('estado' => 1, 'id' => $id));
    }

    // =================================================================
    // POST /apimovil/route_order
    // =================================================================
    public function route_order_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $route_date = $this->post('route_date');
        $items = $this->post('items');

        if (empty($route_date) || empty($items)) {
            return $this->_error_response('Fecha de ruta e items requeridos');
        }

        $this->AppMovil_model->save_route_order($user_id, $route_date, $items);
        $this->response(array('estado' => 1, 'datos' => 'Orden de ruta guardado'));
    }

    // =================================================================
    // GET /apimovil/route_order/{date}
    // =================================================================
    public function route_order_get($date = null)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        if (!$date) $date = date('Y-m-d');
        $order = $this->AppMovil_model->get_route_order($user_id, $date);
        $items = array();
        if ($order->num_rows() > 0) {
            foreach ($order->result() as $row) {
                $items[] = (array) $row;
            }
        }
        $this->response(array('estado' => 1, 'datos' => $items));
    }

    // =================================================================
    // GET /apimovil/branches
    // =================================================================
    public function branches_get()
    {
        $branches = array();
        $q = $this->Common_model->commonQuery("SELECT id_sucursal, nombre, url, telefono FROM branch");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                $branches[] = array(
                    'id' => $row->id_sucursal, 'nombre' => $row->nombre,
                    'telefono' => $row->telefono, 'url' => $row->url
                );
            }
        }
        $this->response(array('estado' => 1, 'datos' => $branches));
    }

    // =================================================================
    // FASE 2 - COBRANZA OPERATIVA
    // =================================================================

    // =================================================================
    // POST /apimovil/payments - Registrar pago desde app
    // =================================================================
    public function payments_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $loan_id        = $this->post('loan_id');
        $deposit_amount = floatval($this->post('deposit_amount'));
        $local_uuid     = $this->post('local_uuid');
        $device_uuid    = $this->post('device_uuid');
        $latitude       = $this->post('latitude');
        $longitude      = $this->post('longitude');

        if (!$loan_id || $deposit_amount <= 0) {
            return $this->_error_response('loan_id y deposit_amount son requeridos');
        }
        if (empty($local_uuid)) {
            return $this->_error_response('local_uuid es requerido para anti-duplicados');
        }

        // Anti-duplicados: verificar si local_uuid ya fue procesado
        $dup = $this->Common_model->commonQuery(
            "SELECT payment_id, id_recibo FROM loan_payments WHERE local_uuid = '"
            . $this->db->escape_str($local_uuid) . "' LIMIT 1"
        );
        if ($dup->num_rows() > 0) {
            $d = $dup->row();
            return $this->response(array(
                'estado' => 1, 'id_recibo' => $d->id_recibo,
                'payment_id' => $d->payment_id, 'duplicated' => true,
                'datos' => 'Pago ya registrado anteriormente'
            ));
        }

        // Obtener datos del préstamo
        $loan_q = $this->Common_model->commonQuery(
            "SELECT l.*, cst.customer_name, cst.customer_acc_no as acc_no
             FROM loans l INNER JOIN customers cst ON cst.customer_ID = l.customer_ID
             WHERE l.loan_id = " . intval($loan_id)
        );
        if ($loan_q->num_rows() == 0) {
            return $this->_error_response('Préstamo no encontrado');
        }
        $loan = $loan_q->row();

        $emi_amount = $loan->casignada;
        $customer_id = $loan->customer_ID;
        $customer_acc_no = $loan->acc_no;
        $tod = $this->global_lib->get_default_date('', time());
        $payment_date = $this->global_lib->get_timestamp_from_date($tod, 'start');
        $entry_time = $this->global_lib->get_default_date($payment_date);
        $hora = time();
        $txt_recuperacion = '';

        // Calcular cuotas a depositar
        $total_emi_depo = ceil(round($deposit_amount) / $emi_amount);
        $cuota_depositadas = floor($loan->total_amount_deposite / $emi_amount);

        // Calcular periodo total y frecuencia
        $fr = $loan->frecuencia;
        if ($fr == 1) { $periodo = $loan->time_periods * 28; $sumarsemana = 1; $plazosuma = 'days'; $dias_cuota = 1; }
        else if ($fr == 7) { $periodo = $loan->time_periods * 4; $sumarsemana = 1; $plazosuma = 'week'; $dias_cuota = 7; }
        else if ($fr == 15) { $periodo = $loan->time_periods * 2; $sumarsemana = 2; $plazosuma = 'week'; $dias_cuota = 14; }
        else { $periodo = $loan->time_periods; $sumarsemana = 4; $plazosuma = 'week'; $dias_cuota = 28; }

        if (($periodo - $cuota_depositadas) < $total_emi_depo) {
            $total_emi_depo = ($periodo - $cuota_depositadas);
        }

        // ---- Calcular días de atraso y estado_recuperacion ----
        $cuota_pagada = $loan->total_amount_deposite / $emi_amount;
        if (floor($cuota_pagada) == 0) { $sc = 1 * $sumarsemana; }
        else { $sc = (floor($cuota_pagada) + 1) * $sumarsemana; }

        $diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma, $loan->loan_date)) / (60 * 60 * 24));

        // Para préstamos diarios, calcular con días hábiles según tipo de cobranza
        if ($fr == 1 && isset($loan->fecha_primer_cuota) && $loan->fecha_primer_cuota > 0) {
            $fechaCuota = strtotime('-' . $dias_cuota . ' days', $loan->fecha_primer_cuota);
            $diasatraso_raw = floor((time() - strtotime('+' . $dias_cuota . ' days', $fechaCuota)) / (60 * 60 * 24));
            $cobranza = $loan->cobranza;
            $diasValidosAtrasados = 0;
            $fechapago1 = $fechaCuota;
            for ($s = 1; $s <= $diasatraso_raw; $s++) {
                $fechapago1 = strtotime('+' . $dias_cuota . ' days', $fechapago1);
                $dia_val = date('l', $fechapago1);
                if ($cobranza == "Lunes a Viernes") {
                    if ($dia_val != 'Sunday' && $dia_val != 'Saturday') $diasValidosAtrasados++;
                } else if ($cobranza == "Lunes a Sabados") {
                    if ($dia_val != 'Sunday') $diasValidosAtrasados++;
                } else { $diasValidosAtrasados++; }
            }
            $diasatraso = $diasValidosAtrasados - $cuota_pagada;
        }

        // Clasificar estado de recuperación
        if ($diasatraso <= 0) $txt_recuperacion = 'Normal';
        else if ($diasatraso >= 1 && $diasatraso <= 30) $txt_recuperacion = 'Arreglo de pago';
        else if ($diasatraso >= 31 && $diasatraso <= 90) $txt_recuperacion = 'Cobro Administrativo';
        else if ($diasatraso >= 91 && $diasatraso <= 300) $txt_recuperacion = 'Cobro Extra Judicial';
        else $txt_recuperacion = 'Saneado';

        // ---- Calcular saldo_mora y penalty ----
        $saldo_mora = 0;
        $penalty_per_day = (($emi_amount * $loan->penalty) / 100);
        $due_days = ($diasatraso > 3) ? ($diasatraso - 3) : 0;
        $penalty_amount = round($due_days * $penalty_per_day);
        $penalty_deposited = $penalty_amount;

        if ($diasatraso > 0) {
            $cuotasAPagar = $deposit_amount / $emi_amount;
            $transcurrido = time() - $loan->loan_date;
            $ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
            $cuota_al_dia = $ptranscurridodias / $dias_cuota;
            $cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
            if ($cuota_atrasada > 0) $diferenciaCuotas = $cuota_atrasada - $cuotasAPagar;
            else $diferenciaCuotas = $cuotasAPagar * (-1);

            if ($diferenciaCuotas == 0) {
                $saldo_mora = $deposit_amount;
            } else if ($diferenciaCuotas < 0) {
                $saldoSinMora = ($diferenciaCuotas * -1);
                $saldo_mora = $deposit_amount - ($emi_amount * $saldoSinMora);
            } else {
                $saldo_mora = $deposit_amount;
            }
        }

        // Obtener due_date del último pago
        $last_pay = $this->Common_model->commonQuery(
            "SELECT due_date FROM loan_payments WHERE loan_id = $loan_id AND deposit_amount > 0
             ORDER BY payment_id DESC LIMIT 1"
        );
        if ($last_pay->num_rows() > 0) {
            $next_month = strtotime('+1 month', $last_pay->row()->due_date);
        } else {
            $next_month = $loan->loan_date;
        }

        // Obtener undeposite_penalty anterior
        $last_pay_any = $this->Common_model->commonQuery(
            "SELECT undeposite_penalty FROM loan_payments WHERE loan_id = $loan_id ORDER BY payment_id DESC LIMIT 1"
        );
        $undeposite_penalty = ($last_pay_any->num_rows() > 0) ? $last_pay_any->row()->undeposite_penalty : 0;

        // Crear recibo con saldo_mora calculado
        $id_recibo = $this->Common_model->commonInsert('recibos', array(
            'fecha' => $entry_time, 'id_loan' => $loan_id,
            'id_customer' => $customer_id, 'saldo_mora' => $saldo_mora
        ));

        // Registrar en caja (transacciones_caja)
        $caja_abierta = $this->Caja_model->obtener_caja_abierta($user_id);
        if ($caja_abierta) {
            $this->Transaccion_model->registrar_transaccion(
                $deposit_amount, 'INGRESOS',
                "Pago de Cliente: " . $loan->customer_name . " / No. Transaccion: " . $id_recibo . " / No. Prestamo: " . $customer_acc_no,
                $caja_abierta, $user_id, "CORDOBA"
            );
        }

        // Insertar pagos por cuota
        $remaining = $deposit_amount;
        $first_payment_id = 0;
        $recu_mora = 'N';
        for ($i = 0; $i < $total_emi_depo; $i++) {
            $next_due = $this->global_lib->get_timestamp_from_date(
                $this->global_lib->get_default_date('', strtotime('+' . $i . ' month', $next_month)), 'start'
            );

            if (($total_emi_depo - 1) == $i) {
                // Última cuota: depositar el restante
                $dep = $remaining;
                if (($emi_amount * $i) > $deposit_amount) {
                    $undeposite_penalty += (($emi_amount * $i) - $deposit_amount);
                }
            } else {
                $dep = $emi_amount;
            }
            if ($dep > $remaining) $dep = $remaining;
            $remaining -= $dep;

            $pay_data = array(
                'customer_id' => $customer_id, 'loan_id' => $loan_id,
                'emi_amount' => $emi_amount, 'deposit_amount' => $dep,
                'penalty_amount' => ($i == 0 ? round($penalty_amount) : 0),
                'penalty_deposited' => ($i == 0 ? round($penalty_deposited) : 0),
                'undeposite_penalty' => $undeposite_penalty,
                'undeposite_penalty_deposited' => 0,
                'due_date' => $next_due, 'payment_date' => $payment_date,
                'entry_date' => $entry_time, 'user_id' => $user_id,
                'payment_mode' => 'cash',
                'porcentaje_principal' => $loan->porcentaje_principal,
                'porcentaje_interes' => $loan->porcentaje_interes,
                'id_recibo' => $id_recibo,
                'porcentaje_seguro' => $loan->porcentaje_seguro,
                'porcentaje_mv' => $loan->porcentaje_mv,
                'medio' => 'APP', 'hora' => $hora, 'recu_mora' => $recu_mora,
                'local_uuid' => $local_uuid, 'device_uuid' => $device_uuid,
                'latitude' => $latitude, 'longitude' => $longitude,
                'sync_status' => 'synced'
            );
            $lp_id = $this->Common_model->commonInsert('loan_payments', $pay_data);
            if ($i == 0) $first_payment_id = $lp_id;

            // Capital account - cuota
            $this->Common_model->commonInsert('capital_account', array(
                'loan_id' => $loan_id, 'payment_in' => $dep, 'payment_out' => 0,
                'payment_log' => 'Cuota Recibida APP No. Préstamo. ' . $customer_acc_no,
                'payment_date' => time(), 'trans_type' => 'ploan',
                'transaction' => 'emi', 'user_id' => $user_id
            ));

            // Capital account - penalty (mora)
            if ($i == 0 && round($penalty_deposited) > 0) {
                $this->Common_model->commonInsert('capital_account', array(
                    'loan_id' => $loan_id, 'payment_in' => round($penalty_deposited), 'payment_out' => 0,
                    'payment_log' => 'Mora Recibida APP No. Préstamo. ' . $customer_acc_no,
                    'payment_date' => time(), 'trans_type' => 'ploan',
                    'transaction' => 'penalty', 'user_id' => $user_id
                ));
            }
        }

        // Actualizar totales del préstamo
        $totals = $this->Common_model->commonQuery(
            "SELECT SUM(deposit_amount) as tad, SUM(penalty_deposited) as tpd
             FROM loan_payments WHERE loan_id = $loan_id AND (nota_credi <> 'Y' OR nota_credi IS NULL)"
        )->row();
        $this->Common_model->commonUpdate('loans', array(
            'total_amount_deposite' => $totals->tad ? $totals->tad : 0,
            'total_penalty_deposite' => $totals->tpd ? $totals->tpd : 0
        ), 'loan_id', $loan_id);

        // Verificar si ya canceló
        $loan_updated = $this->Common_model->commonQuery("SELECT * FROM loans WHERE loan_id = $loan_id")->row();
        if ($loan_updated->total_monto_pagar <= $loan_updated->total_amount_deposite) {
            $hoy1 = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('', time()));
            $this->Common_model->commonUpdate('loans', array(
                'fecha_cancelacion' => $hoy1, 'estado_recuperacion' => $txt_recuperacion
            ), 'loan_id', $loan_id);
        }

        // GPS del pago
        $this->AppMovil_model->register_location(array(
            'user_id' => $user_id, 'event_type' => 'PAYMENT',
            'latitude' => $latitude, 'longitude' => $longitude,
            'ref_id' => $id_recibo, 'ref_type' => 'payment',
            'device_uuid' => $device_uuid, 'local_uuid' => $local_uuid . '_gps'
        ));

        // Auditoría
        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'payment_created',
            'entity_type' => 'loan_payment', 'entity_id' => $first_payment_id,
            'new_value' => json_encode(array('loan_id'=>$loan_id,'amount'=>$deposit_amount,'recibo'=>$id_recibo)),
            'device_uuid' => $device_uuid, 'latitude' => $latitude, 'longitude' => $longitude
        ));

        $this->response(array(
            'estado' => 1, 'id_recibo' => $id_recibo,
            'payment_id' => $first_payment_id, 'duplicated' => false,
            'datos' => 'Pago realizado exitosamente'
        ));
    }

    // =================================================================
    // POST /apimovil/payments/void/{id_recibo} - Anular pago
    // =================================================================
    public function payment_void_post($id_recibo = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$id_recibo) return $this->_error_response('ID de recibo requerido');

        $reason = $this->post('reason');
        if (empty($reason)) return $this->_error_response('Motivo de anulación obligatorio');

        $result = $this->Caja_model->anular_pago_recuperacion($id_recibo, $user_id);

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'payment_voided',
            'entity_type' => 'recibo', 'entity_id' => $id_recibo,
            'reason' => $reason, 'device_uuid' => $this->post('device_uuid'),
            'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')
        ));

        if ($result['ok']) {
            $this->response(array('estado' => 1, 'datos' => 'Pago anulado correctamente'));
        } else {
            $this->_error_response($result['message']);
        }
    }

    // =================================================================
    // PATCH /apimovil/payments/{id} - Editar/corregir pago
    // =================================================================
    public function payment_edit_post($payment_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$payment_id) return $this->_error_response('ID de pago requerido');

        $reason = $this->post('reason');
        if (empty($reason)) return $this->_error_response('Motivo de corrección obligatorio');

        $pay_q = $this->Common_model->commonQuery("SELECT * FROM loan_payments WHERE payment_id = " . intval($payment_id));
        if ($pay_q->num_rows() == 0) return $this->_error_response('Pago no encontrado');

        $old_pay = $pay_q->row();
        $new_amount = $this->post('deposit_amount');
        $old_value = json_encode(array('deposit_amount' => $old_pay->deposit_amount));

        $update = array();
        if ($new_amount !== null) $update['deposit_amount'] = floatval($new_amount);
        if (empty($update)) return $this->_error_response('Nada que actualizar');

        $this->Common_model->commonUpdate('loan_payments', $update, 'payment_id', $payment_id);

        // Recalcular totales
        $loan_id = $old_pay->loan_id;
        $totals = $this->Common_model->commonQuery(
            "SELECT SUM(deposit_amount) as tad, SUM(penalty_deposited) as tpd
             FROM loan_payments WHERE loan_id = $loan_id AND (nota_credi <> 'Y' OR nota_credi IS NULL)"
        )->row();
        $this->Common_model->commonUpdate('loans', array(
            'total_amount_deposite' => $totals->tad ? $totals->tad : 0,
            'total_penalty_deposite' => $totals->tpd ? $totals->tpd : 0
        ), 'loan_id', $loan_id);

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'payment_edited',
            'entity_type' => 'loan_payment', 'entity_id' => $payment_id,
            'old_value' => $old_value,
            'new_value' => json_encode($update),
            'reason' => $reason, 'device_uuid' => $this->post('device_uuid'),
            'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')
        ));

        $this->response(array('estado' => 1, 'datos' => 'Pago corregido exitosamente'));
    }

    // =================================================================
    // GET /apimovil/receipts/{id_recibo} - Consultar recibo
    // =================================================================
    public function receipts_get($id_recibo = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$id_recibo) return $this->_error_response('ID de recibo requerido');

        $recibo_q = $this->Common_model->commonQuery("SELECT * FROM recibos WHERE id = " . intval($id_recibo));
        if ($recibo_q->num_rows() == 0) return $this->_error_response('Recibo no encontrado');
        $recibo = $recibo_q->row();

        $payments = $this->Common_model->commonQuery(
            "SELECT lp.*, c.customer_acc_no, c.customer_name, c.num_identificacion, c.ciclo,
                    l.principal_amount, l.total_monto_pagar, l.total_amount_deposite, l.casignada,
                    l.frecuencia, l.fecha_vencimiento, l.fe_aprobacion, l.loan_date, l.time_periods
             FROM loan_payments lp
             INNER JOIN loans l ON l.loan_id = lp.loan_id
             INNER JOIN customers c ON c.customer_ID = lp.customer_id
             WHERE lp.id_recibo = " . intval($id_recibo) . " ORDER BY lp.payment_id ASC"
        );

        $items = array();
        $total_deposited = 0;
        $total_penalty = 0;
        $loan_info = null;
        if ($payments->num_rows() > 0) {
            foreach ($payments->result() as $p) {
                $items[] = (array) $p;
                $total_deposited += $p->deposit_amount;
                $total_penalty += $p->penalty_deposited;
                if (!$loan_info) $loan_info = $p;
            }
        }

        // Calcular datos del recibo como en el sistema web
        $loan_detail = array();
        if ($loan_info) {
            $saldo_actual = $loan_info->total_monto_pagar - $loan_info->total_amount_deposite;
            $saldo_anterior = $saldo_actual + $total_deposited;
            $cuota = $loan_info->casignada;
            $cuotas_pagadas = $cuota > 0 ? floor($loan_info->total_amount_deposite / $cuota) : 0;
            $dias_vencido = $loan_info->fecha_vencimiento < time() ? floor((time() - $loan_info->fecha_vencimiento) / 86400) : 0;

            // Dias atraso simplificado
            $transcurrido_dias = floor((time() - $loan_info->loan_date) / 86400);
            $freq = $loan_info->frecuencia;
            $dias_cuota = $freq == 1 ? 1 : ($freq == 7 ? 7 : ($freq == 15 ? 14 : 28));
            $cuota_al_dia = $dias_cuota > 0 ? $transcurrido_dias / $dias_cuota : 0;
            $cuota_atrasada = max(0, floor($cuota_al_dia) - ($cuota > 0 ? $loan_info->total_amount_deposite / $cuota : 0));
            $saldo_pendiente = $loan_info->fecha_vencimiento < time() ? $saldo_actual : $cuota_atrasada * $cuota;
            $dias_atraso = max(0, floor($cuota_al_dia - ($cuota > 0 ? $loan_info->total_amount_deposite / $cuota : 0)) * $dias_cuota);

            // Gestor info
            $user_q = $this->Common_model->commonQuery("SELECT codigo, id_sucursal FROM users WHERE user_id = " . intval($loan_info->user_id));
            $gestor_code = '';
            $sucursal_name = '';
            if ($user_q->num_rows() > 0) {
                $u_row = $user_q->row();
                $gestor_code = $u_row->codigo;
                $suc_q = $this->Common_model->commonQuery("SELECT nombre, telefono FROM branch WHERE id_sucursal = " . intval($u_row->id_sucursal));
                if ($suc_q->num_rows() > 0) { $s_row = $suc_q->row(); $sucursal_name = $s_row->nombre; }
            }

            $loan_detail = array(
                'saldo_anterior'    => round($saldo_anterior, 2),
                'saldo_actual'      => round($saldo_actual, 2),
                'saldo_pendiente'   => round(max(0, $saldo_pendiente), 2),
                'dias_atraso'       => max(0, $dias_atraso),
                'cuotas_atrasadas'  => $saldo_pendiente > 0 && $cuota > 0 ? round($saldo_pendiente / $cuota, 2) : 0,
                'dias_vencido'      => $dias_vencido,
                'monto_desembolsado'=> $loan_info->principal_amount,
                'fecha_desembolso'  => $loan_info->fe_aprobacion > 0 ? date('d/m/Y', $loan_info->fe_aprobacion) : date('d/m/Y', $loan_info->loan_date),
                'fecha_vencimiento' => date('d/m/Y', $loan_info->fecha_vencimiento),
                'ciclo'             => $loan_info->ciclo,
                'cuota'             => $cuota,
                'gestor_code'       => $gestor_code,
                'sucursal'          => $sucursal_name,
                'total_penalty'     => round($total_penalty, 2)
            );
        }

        // Opciones para formato de recibo
        $opts = $this->Common_model->commonQuery("SELECT * FROM options");
        $options = array();
        if ($opts->num_rows() > 0) {
            foreach ($opts->result() as $o) { $options[$o->option_key] = $o->option_value; }
        }

        $this->response(array(
            'estado' => 1,
            'recibo' => (array) $recibo,
            'items' => $items,
            'total' => round($total_deposited, 2),
            'loan_detail' => $loan_detail,
            'options' => $options
        ));
    }

    // =================================================================
    // GET /apimovil/receipts_today - Recibos del día del gestor
    // =================================================================
    public function receipts_today_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $tod = $this->global_lib->get_default_date('', time());
        $q = $this->Common_model->commonQuery("
            SELECT lp.id_recibo, SUM(lp.deposit_amount) as total, lp.hora,
                   c.customer_name, c.customer_acc_no
            FROM loan_payments lp
            INNER JOIN loans l ON l.loan_id = lp.loan_id
            INNER JOIN customers c ON c.customer_ID = lp.customer_id
            WHERE lp.entry_date = '$tod' AND lp.user_id = '$user_id'
              AND lp.nota_credi <> 'Y' AND lp.deposit_amount > 0
            GROUP BY lp.id_recibo ORDER BY lp.id_recibo DESC
        ");

        $recibos = array();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) { $recibos[] = (array) $r; }
        }
        $this->response(array('estado' => 1, 'datos' => $recibos));
    }

    // =================================================================
    // GET /apimovil/statement/{customer_id} - Estado de cuenta
    // =================================================================
    public function statement_get_no_uso($customer_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$customer_id) return $this->_error_response('ID de cliente requerido');

        $cst = $this->Common_model->commonQuery("SELECT * FROM customers WHERE customer_ID = " . intval($customer_id));
        if ($cst->num_rows() == 0) return $this->_error_response('Cliente no encontrado');

        $loans = $this->Common_model->commonQuery(
            "SELECT * FROM loans WHERE customer_ID = " . intval($customer_id)
            . " AND loan_type = 'personal' AND loan_status = 'open'"
            . " AND ROUND(total_monto_pagar) > ROUND(total_amount_deposite) ORDER BY loan_id DESC"
        );

        $statement = array();
        if ($loans->num_rows() > 0) {
            foreach ($loans->result() as $loan) {
                $pays = $this->Common_model->commonQuery(
                    "SELECT payment_id, deposit_amount, entry_date, id_recibo, hora, penalty_deposited
                     FROM loan_payments WHERE loan_id = " . $loan->loan_id
                    . " AND deposit_amount > 0 AND nota_credi <> 'Y' ORDER BY payment_id ASC"
                );
                $pay_list = array();
                if ($pays->num_rows() > 0) {
                    foreach ($pays->result() as $p) { $pay_list[] = (array) $p; }
                }
                $statement[] = array(
                    'loan' => (array) $loan,
                    'payments' => $pay_list,
                    'saldo' => round($loan->total_monto_pagar - $loan->total_amount_deposite, 2),
                    'cuotas_pagadas' => $loan->casignada > 0 ? floor($loan->total_amount_deposite / $loan->casignada) : 0
                );
            }
        }

        $this->response(array(
            'estado' => 1,
            'cliente' => (array) $cst->row(),
            'estado_cuenta' => $statement
        ));
    }

    // =================================================================
    // GET /apimovil/loan/{loan_id} - Detalle de préstamo para app
    // =================================================================
    public function loan_detail_get($loan_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$loan_id) return $this->_error_response('ID de préstamo requerido');

        $q = $this->Common_model->commonQuery(
            "SELECT l.*, c.customer_name, c.customer_acc_no, c.num_identificacion, c.customer_address,
                    c.customer_mobile, c.cel_tigo, c.cel_claro
             FROM loans l INNER JOIN customers c ON c.customer_ID = l.customer_ID
             WHERE l.loan_id = " . intval($loan_id)
        );
        if ($q->num_rows() == 0) return $this->_error_response('Préstamo no encontrado');

        $loan = $q->row();
        $saldo = $loan->total_monto_pagar - $loan->total_amount_deposite;
        $cuotas_pagadas = $loan->casignada > 0 ? floor($loan->total_amount_deposite / $loan->casignada) : 0;

        $fr = $loan->frecuencia;
        if ($fr == 1) $total_cuotas = $loan->time_periods * 28;
        else if ($fr == 7) $total_cuotas = $loan->time_periods * 4;
        else if ($fr == 15) $total_cuotas = $loan->time_periods * 2;
        else $total_cuotas = $loan->time_periods;

        $cuotas_restantes = $total_cuotas - $cuotas_pagadas;
        if ($cuotas_restantes < 0) $cuotas_restantes = 0;

        $this->response(array(
            'estado' => 1,
            'datos' => array(
                'loan_id' => $loan->loan_id,
                'customer_acc_no' => $loan->customer_acc_no,
                'customer_name' => $loan->customer_name,
                'cedula' => $loan->num_identificacion,
                'direccion' => $loan->customer_address,
                'principal' => $loan->principal_amount,
                'total_pagar' => $loan->total_monto_pagar,
                'depositado' => $loan->total_amount_deposite,
                'saldo' => round($saldo, 2),
                'cuota' => $loan->casignada,
                'frecuencia' => $fr,
                'cuotas_pagadas' => $cuotas_pagadas,
                'cuotas_restantes' => $cuotas_restantes,
                'total_cuotas' => $total_cuotas,
                'fecha_prestamo' => $loan->loan_date,
                'fecha_vencimiento' => $loan->fecha_vencimiento,
                'dia_pago' => $fr == 1 ? $loan->cobranza : $loan->dia_pago
            )
        ));
    }

    // =================================================================
    // FASE 3 - SINCRONIZACIÓN ROBUSTA Y OFFLINE COMPLETO
    // =================================================================

    // =================================================================
    // POST /apimovil/sync/process - Procesar toda la cola pendiente
    // =================================================================
    public function sync_process_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $results = $this->AppMovil_model->process_all_pending($user_id);

        // Para pagos que necesitan controller, procesarlos aquí
        foreach ($results as &$r) {
            if (isset($r['result']['needs_controller']) && $r['result']['needs_controller']) {
                $payload = $r['result']['payload'];
                $payload['local_uuid'] = $r['local_uuid'];
                // Simular POST para el pago
                $_POST = $payload;
                // Reutilizar lógica de payments_post internamente
                $pay_result = $this->_process_payment_internal($user_id, $payload);
                $r['result'] = $pay_result;

                // Actualizar cola
                if ($pay_result['ok']) {
                    $this->AppMovil_model->update_sync_status(
                        $r['queue_id'], 'completed',
                        isset($pay_result['id_recibo']) ? $pay_result['id_recibo'] : null
                    );
                    // Mapear recibo temporal
                    if (isset($payload['temp_receipt'])) {
                        $this->AppMovil_model->map_temp_to_official(
                            $payload['temp_receipt'],
                            $pay_result['id_recibo'],
                            $r['queue_id']
                        );
                    }
                } else {
                    $this->AppMovil_model->update_sync_status(
                        $r['queue_id'], 'failed', null,
                        isset($pay_result['error']) ? $pay_result['error'] : 'Error procesando pago'
                    );
                }
            }
        }

        if ($this->post('device_uuid')) {
            $this->AppMovil_model->update_device_sync($this->post('device_uuid'));
        }

        $this->response(array('estado' => 1, 'results' => $results));
    }

    /**
     * Procesa un pago internamente (usado por sync_process)
     */
    private function _process_payment_internal($user_id, $payload)
    {
        $loan_id = isset($payload['loan_id']) ? intval($payload['loan_id']) : 0;
        $deposit_amount = isset($payload['deposit_amount']) ? floatval($payload['deposit_amount']) : 0;
        $local_uuid = isset($payload['local_uuid']) ? $payload['local_uuid'] : '';
        $device_uuid = isset($payload['device_uuid']) ? $payload['device_uuid'] : null;
        $latitude = isset($payload['latitude']) ? $payload['latitude'] : null;
        $longitude = isset($payload['longitude']) ? $payload['longitude'] : null;

        if (!$loan_id || $deposit_amount <= 0 || !$local_uuid) {
            return array('ok' => false, 'error' => 'Datos incompletos');
        }

        // Anti-duplicados
        $dup = $this->Common_model->commonQuery(
            "SELECT payment_id, id_recibo FROM loan_payments WHERE local_uuid = '"
            . $this->db->escape_str($local_uuid) . "' LIMIT 1"
        );
        if ($dup->num_rows() > 0) {
            $d = $dup->row();
            return array('ok' => true, 'id_recibo' => $d->id_recibo, 'payment_id' => $d->payment_id, 'duplicated' => true);
        }

        $loan_q = $this->Common_model->commonQuery(
            "SELECT l.*, cst.customer_name, cst.customer_acc_no as acc_no
             FROM loans l INNER JOIN customers cst ON cst.customer_ID = l.customer_ID
             WHERE l.loan_id = " . $loan_id
        );
        if ($loan_q->num_rows() == 0) {
            return array('ok' => false, 'error' => 'Préstamo no encontrado');
        }
        $loan = $loan_q->row();

        $emi_amount = $loan->casignada;
        $customer_id = $loan->customer_ID;
        $tod = $this->global_lib->get_default_date('', time());
        $payment_date = $this->global_lib->get_timestamp_from_date($tod, 'start');
        $entry_time = isset($payload['entry_date']) ? $payload['entry_date'] : $this->global_lib->get_default_date($payment_date);
        $hora = time();

        $total_emi_depo = max(1, ceil(round($deposit_amount) / max(1, $emi_amount)));
        $cuota_depositadas = $emi_amount > 0 ? floor($loan->total_amount_deposite / $emi_amount) : 0;

        $fr = $loan->frecuencia;
        if ($fr == 1) $periodo = $loan->time_periods * 28;
        else if ($fr == 7) $periodo = $loan->time_periods * 4;
        else if ($fr == 15) $periodo = $loan->time_periods * 2;
        else $periodo = $loan->time_periods;

        if (($periodo - $cuota_depositadas) < $total_emi_depo) {
            $total_emi_depo = max(1, $periodo - $cuota_depositadas);
        }

        $last_pay = $this->Common_model->commonQuery(
            "SELECT due_date FROM loan_payments WHERE loan_id = $loan_id AND deposit_amount > 0 ORDER BY payment_id DESC LIMIT 1"
        );
        $next_month = ($last_pay->num_rows() > 0) ? strtotime('+1 month', $last_pay->row()->due_date) : $loan->loan_date;

        $id_recibo = $this->Common_model->commonInsert('recibos', array(
            'fecha' => $entry_time, 'id_loan' => $loan_id,
            'id_customer' => $customer_id, 'saldo_mora' => 0
        ));

        $caja_abierta = $this->Caja_model->obtener_caja_abierta($user_id);
        if ($caja_abierta) {
            $this->Transaccion_model->registrar_transaccion(
                $deposit_amount, 'INGRESOS',
                "Pago APP Offline: " . $loan->customer_name . " / No. Transaccion: " . $id_recibo . " / No. Prestamo: " . $loan->acc_no,
                $caja_abierta, $user_id, "CORDOBA"
            );
        }

        $remaining = $deposit_amount;
        $first_payment_id = 0;
        for ($i = 0; $i < $total_emi_depo; $i++) {
            $next_due = $this->global_lib->get_timestamp_from_date(
                $this->global_lib->get_default_date('', strtotime('+' . $i . ' month', $next_month)), 'start'
            );
            $dep = ($i == $total_emi_depo - 1) ? $remaining : $emi_amount;
            if ($dep > $remaining) $dep = $remaining;
            $remaining -= $dep;

            $lp_id = $this->Common_model->commonInsert('loan_payments', array(
                'customer_id' => $customer_id, 'loan_id' => $loan_id,
                'emi_amount' => $emi_amount, 'deposit_amount' => $dep,
                'penalty_amount' => 0, 'penalty_deposited' => 0,
                'undeposite_penalty' => 0, 'undeposite_penalty_deposited' => 0,
                'due_date' => $next_due, 'payment_date' => $payment_date,
                'entry_date' => $entry_time, 'user_id' => $user_id,
                'payment_mode' => 'cash',
                'porcentaje_principal' => $loan->porcentaje_principal,
                'porcentaje_interes' => $loan->porcentaje_interes,
                'id_recibo' => $id_recibo,
                'porcentaje_seguro' => $loan->porcentaje_seguro,
                'porcentaje_mv' => $loan->porcentaje_mv,
                'medio' => 'APP_OFFLINE', 'hora' => $hora, 'recu_mora' => 'N',
                'local_uuid' => $local_uuid, 'device_uuid' => $device_uuid,
                'latitude' => $latitude, 'longitude' => $longitude,
                'sync_status' => 'synced'
            ));
            if ($i == 0) $first_payment_id = $lp_id;

            $this->Common_model->commonInsert('capital_account', array(
                'loan_id' => $loan_id, 'payment_in' => $dep, 'payment_out' => 0,
                'payment_log' => 'Cuota APP Offline No. Préstamo. ' . $loan->acc_no,
                'payment_date' => time(), 'trans_type' => 'ploan',
                'transaction' => 'emi', 'user_id' => $user_id
            ));
        }

        // Actualizar totales
        $totals = $this->Common_model->commonQuery(
            "SELECT SUM(deposit_amount) as tad, SUM(penalty_deposited) as tpd
             FROM loan_payments WHERE loan_id = $loan_id AND (nota_credi <> 'Y' OR nota_credi IS NULL)"
        )->row();
        $this->Common_model->commonUpdate('loans', array(
            'total_amount_deposite' => $totals->tad ? $totals->tad : 0,
            'total_penalty_deposite' => $totals->tpd ? $totals->tpd : 0
        ), 'loan_id', $loan_id);

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'offline_payment_synced',
            'entity_type' => 'loan_payment', 'entity_id' => $first_payment_id,
            'new_value' => json_encode(array('loan_id' => $loan_id, 'amount' => $deposit_amount, 'recibo' => $id_recibo)),
            'device_uuid' => $device_uuid, 'latitude' => $latitude, 'longitude' => $longitude
        ));

        return array('ok' => true, 'id_recibo' => $id_recibo, 'payment_id' => $first_payment_id, 'duplicated' => false);
    }

    // =================================================================
    // GET /apimovil/sync/status - Estado de la cola de sincronización
    // =================================================================
    public function sync_status_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $device_uuid = $this->get('device_uuid');
        $status = $this->AppMovil_model->get_sync_status($user_id, $device_uuid);

        $this->response(array('estado' => 1, 'datos' => $status));
    }

    // =================================================================
    // GET /apimovil/sync/conflicts - Listar conflictos pendientes
    // =================================================================
    public function sync_conflicts_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'conflict');
        $this->db->order_by('created_at', 'DESC');
        $conflicts = $this->db->get('app_sync_queue');

        $items = array();
        if ($conflicts->num_rows() > 0) {
            foreach ($conflicts->result() as $c) {
                $item = (array) $c;
                $item['payload'] = json_decode($c->payload, true);
                $items[] = $item;
            }
        }

        $this->response(array('estado' => 1, 'datos' => $items));
    }

    // =================================================================
    // POST /apimovil/sync/resolve/{id} - Resolver conflicto
    // =================================================================
    public function sync_resolve_post($queue_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$queue_id) return $this->_error_response('ID de cola requerido');

        $resolution = $this->post('resolution'); // retry | discard | force
        if (empty($resolution)) return $this->_error_response('resolution requerido: retry, discard o force');

        $result = $this->AppMovil_model->resolve_conflict($queue_id, $resolution, $user_id);

        if ($result['ok']) {
            $this->response(array('estado' => 1, 'datos' => $result));
        } else {
            $this->_error_response(isset($result['error']) ? $result['error'] : 'Error al resolver conflicto');
        }
    }

    // =================================================================
    // GET /apimovil/temp_receipt - Generar número de recibo temporal
    // =================================================================
    public function temp_receipt_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $device_uuid = $this->get('device_uuid');
        $temp_number = $this->AppMovil_model->generate_temp_receipt_number($user_id, $device_uuid);

        $this->response(array('estado' => 1, 'temp_receipt' => $temp_number));
    }

    // =================================================================
    // POST /apimovil/sync/retry_failed - Reintentar fallidos
    // =================================================================
    public function sync_retry_failed_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        // Resetear todos los failed a pending
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'failed');
        $this->db->where('attempts <', 5); // Máximo 5 reintentos
        $this->db->update('app_sync_queue', array('status' => 'pending'));
        $affected = $this->db->affected_rows();

        $this->response(array('estado' => 1, 'datos' => 'Reintentando ' . $affected . ' operaciones'));
    }

    // =================================================================
    // FASE 4 - GASTOS CON EVIDENCIA, CAJA COMPLETA Y REPORTES
    // =================================================================

    // =================================================================
    // POST /apimovil/expenses/upload/{id} - Subir evidencia de gasto
    // =================================================================
    public function expense_upload_post($expense_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$expense_id) return $this->_error_response('ID de gasto requerido');

        // Verificar que el gasto pertenece al usuario
        $exp = $this->Common_model->commonQuery(
            "SELECT * FROM app_expenses WHERE id = " . intval($expense_id) . " AND user_id = '$user_id'"
        );
        if ($exp->num_rows() == 0) return $this->_error_response('Gasto no encontrado');

        // Configurar upload
        $upload_path = FCPATH . 'uploads/expenses/' . date('Y/m/');
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $config = array(
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|gif|pdf',
            'max_size'      => 5120, // 5MB
            'file_name'     => 'exp_' . $expense_id . '_' . time()
        );

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('evidence')) {
            return $this->_error_response('Error al subir archivo: ' . $this->upload->display_errors('', ''));
        }

        $upload_data = $this->upload->data();
        $relative_path = 'uploads/expenses/' . date('Y/m/') . $upload_data['file_name'];

        $this->AppMovil_model->update_expense_evidence($expense_id, $relative_path);

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'expense_evidence_uploaded',
            'entity_type' => 'expense', 'entity_id' => $expense_id,
            'new_value' => $relative_path
        ));

        $this->response(array('estado' => 1, 'datos' => 'Evidencia subida', 'path' => $relative_path));
    }

    // =================================================================
    // GET /apimovil/expenses - Listar gastos del gestor
    // =================================================================
    public function expenses_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $date = $this->get('date') ? $this->get('date') : date('Y-m-d');
        $gastos = $this->AppMovil_model->get_expenses_by_user_date($user_id, $date);

        $items = array();
        $total = 0;
        if ($gastos->num_rows() > 0) {
            foreach ($gastos->result() as $g) {
                $items[] = (array) $g;
                $total += $g->amount;
            }
        }

        $this->response(array('estado' => 1, 'datos' => $items, 'total' => round($total, 2)));
    }

    // =================================================================
    // DELETE /apimovil/expenses/{id} - Eliminar/anular gasto
    // =================================================================
    public function expense_delete_post($expense_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$expense_id) return $this->_error_response('ID de gasto requerido');

        $reason = $this->post('reason');
        if (empty($reason)) return $this->_error_response('Motivo de anulación obligatorio');

        $exp = $this->Common_model->commonQuery(
            "SELECT * FROM app_expenses WHERE id = " . intval($expense_id) . " AND user_id = '$user_id'"
        );
        if ($exp->num_rows() == 0) return $this->_error_response('Gasto no encontrado');

        $old = $exp->row();

        // Marcar como anulado
        $this->db->where('id', $expense_id);
        $this->db->update('app_expenses', array('sync_status' => 'voided'));

        // Revertir en caja si tiene caja_id
        if ($old->caja_id) {
            $this->Transaccion_model->registrar_transaccion(
                $old->amount, 'INGRESOS',
                'ANULACIÓN Gasto APP: ' . $old->concept . ' (Motivo: ' . $reason . ')',
                $old->caja_id, $user_id, 'CORDOBA'
            );
        }

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'expense_voided',
            'entity_type' => 'expense', 'entity_id' => $expense_id,
            'old_value' => json_encode((array)$old), 'reason' => $reason,
            'device_uuid' => $this->post('device_uuid')
        ));

        $this->response(array('estado' => 1, 'datos' => 'Gasto anulado correctamente'));
    }

    // =================================================================
    // POST /apimovil/cashbox/open - Abrir caja desde app
    // =================================================================
    public function cashbox_open_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $monto = floatval($this->post('monto'));
        $monto_dolar = floatval($this->post('monto_dolar'));

        // Verificar si ya tiene caja abierta
        $caja_abierta = $this->Caja_model->obtener_caja_abierta($user_id);
        if ($caja_abierta) {
            return $this->response(array('estado' => 1, 'caja_id' => $caja_abierta, 'datos' => 'Caja ya está abierta'));
        }

        // Setear sesión para compatibilidad con Caja_model
        $this->session->set_userdata('user_id', $user_id);

        // Obtener última caja o crear nueva
        $ultima = $this->Caja_model->get_UltimaCaja($user_id);
        if ($ultima) {
            $estado = $ultima['abierto'];
            $idCaja = $ultima['id'];
            $result = $this->Caja_model->abrirCaja($monto, $idCaja, $monto_dolar, $estado, $user_id);
        } else {
            $result = $this->Caja_model->crearCajaUser($monto, $user_id, $monto_dolar);
            if ($result) {
                $ultima = $this->Caja_model->get_UltimaCaja($user_id);
                $idCaja = $ultima['id'];
                $result = $this->Caja_model->abrirCaja($monto, $idCaja, $monto_dolar, 2, $user_id);
            }
        }

        if ($result) {
            $caja_id = $this->Caja_model->obtener_caja_abierta($user_id);
            $this->AppMovil_model->log_audit(array(
                'user_id' => $user_id, 'action' => 'cashbox_opened',
                'entity_type' => 'caja', 'entity_id' => $caja_id,
                'new_value' => json_encode(array('monto' => $monto, 'monto_dolar' => $monto_dolar)),
                'device_uuid' => $this->post('device_uuid'),
                'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')
            ));
            $this->response(array('estado' => 1, 'caja_id' => $caja_id, 'datos' => 'Caja abierta exitosamente'));
        } else {
            $this->_error_response('No se pudo abrir la caja');
        }
    }

    // =================================================================
    // POST /apimovil/cashbox/close_full - Cierre completo con denominaciones
    // =================================================================
    public function cashbox_close_full_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $monto = floatval($this->post('monto'));
        $monto_dolar = floatval($this->post('monto_dolar'));

        // Denominaciones córdobas
        $d1000 = $this->post('deno_1000') ? $this->post('deno_1000') : 0;
        $d500 = $this->post('deno_500') ? $this->post('deno_500') : 0;
        $d200 = $this->post('deno_200') ? $this->post('deno_200') : 0;
        $d100 = $this->post('deno_100') ? $this->post('deno_100') : 0;
        $d50 = $this->post('deno_50') ? $this->post('deno_50') : 0;
        $d20 = $this->post('deno_20') ? $this->post('deno_20') : 0;
        $d10 = $this->post('deno_10') ? $this->post('deno_10') : 0;
        $d5 = $this->post('deno_5') ? $this->post('deno_5') : 0;
        $d1 = $this->post('deno_1') ? $this->post('deno_1') : 0;
        $d050 = $this->post('deno_0_50') ? $this->post('deno_0_50') : 0;
        $d025 = $this->post('deno_0_25') ? $this->post('deno_0_25') : 0;
        $d010 = $this->post('deno_0_10') ? $this->post('deno_0_10') : 0;
        $d005 = $this->post('deno_0_05') ? $this->post('deno_0_05') : 0;
        $d001 = $this->post('deno_0_01') ? $this->post('deno_0_01') : 0;

        // Denominaciones dólares
        $dd100 = $this->post('deno_100_d') ? $this->post('deno_100_d') : 0;
        $dd50 = $this->post('deno_50_d') ? $this->post('deno_50_d') : 0;
        $dd20 = $this->post('deno_20_d') ? $this->post('deno_20_d') : 0;
        $dd10 = $this->post('deno_10_d') ? $this->post('deno_10_d') : 0;
        $dd5 = $this->post('deno_5_d') ? $this->post('deno_5_d') : 0;
        $dd1 = $this->post('deno_1_d') ? $this->post('deno_1_d') : 0;

        // Setear sesión para que Caja_model funcione (usa session internamente)
        $this->session->set_userdata('user_id', $user_id);

        $result = $this->Caja_model->close_caja(
            $monto, $monto_dolar,
            $d1000, $d500, $d200, $d100, $d50, $d20, $d10, $d5, $d1,
            $d050, $d025, $d010, $d005, $d001,
            $dd100, $dd50, $dd20, $dd10, $dd5, $dd1
        );

        if ($result) {
            // También registrar cierre diario de la app
            $this->AppMovil_model->register_daily_closing(array(
                'user_id' => $user_id,
                'closing_date' => date('Y-m-d'),
                'total_collected' => $this->post('total_collected') ? $this->post('total_collected') : 0,
                'total_expenses' => $this->post('total_expenses') ? $this->post('total_expenses') : 0,
                'declared_cash' => $monto,
                'receipts_count' => $this->post('receipts_count') ? $this->post('receipts_count') : 0,
                'clients_visited' => $this->post('clients_visited') ? $this->post('clients_visited') : 0,
                'latitude' => $this->post('latitude'),
                'longitude' => $this->post('longitude'),
                'device_uuid' => $this->post('device_uuid'),
                'local_uuid' => $this->post('local_uuid'),
                'notes' => $this->post('notes')
            ));

            $this->AppMovil_model->log_audit(array(
                'user_id' => $user_id, 'action' => 'cashbox_closed_full',
                'entity_type' => 'caja',
                'new_value' => json_encode(array('monto' => $monto, 'monto_dolar' => $monto_dolar)),
                'device_uuid' => $this->post('device_uuid'),
                'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')
            ));

            $this->response(array('estado' => 1, 'datos' => 'Caja cerrada exitosamente'));
        } else {
            $this->_error_response('No se pudo cerrar la caja. Verifique que esté abierta.');
        }
    }

    // =================================================================
    // GET /apimovil/cashbox/transactions - Transacciones de caja
    // =================================================================
    public function cashbox_transactions_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $caja_id = $this->get('caja_id');
        if (!$caja_id) {
            $caja_id = $this->Caja_model->obtener_caja_abierta($user_id);
        }
        if (!$caja_id) return $this->_error_response('No hay caja abierta');

        $trans = $this->Transaccion_model->transacciones($caja_id);
        $items = array();
        if ($trans && $trans->num_rows() > 0) {
            foreach ($trans->result() as $t) {
                $items[] = (array) $t;
            }
        }

        $this->response(array('estado' => 1, 'datos' => $items, 'caja_id' => $caja_id));
    }

    // =================================================================
    // GET /apimovil/report/daily - Reporte diario del gestor
    // =================================================================
    public function report_daily_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $date = $this->get('date') ? $this->get('date') : date('Y-m-d');
        $tod = $this->global_lib->get_default_date('', strtotime($date));

        // Verificar si es admin
        $is_admin = false;
        $roles_q = $this->Common_model->commonQuery("SELECT ad_cartera FROM roles WHERE id_user = " . intval($user_id));
        if ($roles_q->num_rows() > 0 && $roles_q->row()->ad_cartera == 'Y') {
            $is_admin = true;
        }

        // Filtro de usuario: admin ve todo, gestor solo lo suyo
        $where_user_lp = $is_admin ? "" : "AND lp.user_id = '$user_id'";
        $where_user_c  = $is_admin ? "" : "AND c.asignado = '$user_id'";

        // Cobros del día
        $cobros = $this->Common_model->commonQuery("
            SELECT SUM(lp.deposit_amount) as total_cobrado,
                   COUNT(DISTINCT lp.id_recibo) as num_recibos,
                   COUNT(DISTINCT lp.loan_id) as prestamos_cobrados
            FROM loan_payments lp
            WHERE lp.entry_date = '$tod' $where_user_lp
              AND lp.nota_credi <> 'Y' AND lp.deposit_amount > 0
        ");
        $cobro_data = $cobros->row();

        // Detalle de cobros por cliente
        $detalle_cobros = $this->Common_model->commonQuery("
            SELECT lp.id_recibo, SUM(lp.deposit_amount) as total,
                   c.customer_name, c.customer_acc_no, lp.hora
            FROM loan_payments lp
            INNER JOIN loans l ON l.loan_id = lp.loan_id
            INNER JOIN customers c ON c.customer_ID = lp.customer_id
            WHERE lp.entry_date = '$tod' $where_user_lp
              AND lp.nota_credi <> 'Y' AND lp.deposit_amount > 0
            GROUP BY lp.id_recibo ORDER BY lp.id_recibo DESC
        ");
        $cobros_list = array();
        if ($detalle_cobros->num_rows() > 0) {
            foreach ($detalle_cobros->result() as $r) { $cobros_list[] = (array) $r; }
        }

        // Gastos del día
        if ($is_admin) {
            // Admin: todos los gastos
            $gastos = $this->Common_model->commonQuery("
                SELECT * FROM app_expenses WHERE DATE(created_at) = '$date' AND sync_status <> 'voided'
            ");
        } else {
            $gastos = $this->AppMovil_model->get_expenses_by_user_date($user_id, $date);
        }
        $gastos_list = array();
        $total_gastos = 0;
        if ($gastos->num_rows() > 0) {
            foreach ($gastos->result() as $g) {
                if (!isset($g->sync_status) || $g->sync_status !== 'voided') {
                    $gastos_list[] = (array) $g;
                    $total_gastos += $g->amount;
                }
            }
        }

        // Cartera total
        $cartera = $this->Common_model->commonQuery("
            SELECT COUNT(*) as total_prestamos,
                   SUM(ROUND(total_monto_pagar) - ROUND(total_amount_deposite)) as saldo_cartera
            FROM loans l
            INNER JOIN customers c ON c.customer_ID = l.customer_ID
            WHERE 1=1 $where_user_c AND l.loan_type = 'personal'
              AND l.loan_status = 'open'
              AND ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
        ");
        $cartera_data = $cartera->row();

        // Clientes pendientes hoy (sin pago)
        $clientes_sin_pago = $this->Common_model->commonQuery("
            SELECT COUNT(DISTINCT l.loan_id) as pendientes
            FROM loans l
            INNER JOIN customers c ON c.customer_ID = l.customer_ID
            WHERE 1=1 $where_user_c AND l.loan_type = 'personal'
              AND l.loan_status = 'open'
              AND ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
              AND l.loan_id NOT IN (
                  SELECT loan_id FROM loan_payments
                  WHERE entry_date = '$tod' AND nota_credi <> 'Y' AND deposit_amount > 0
              )
        ");

        // Cierre diario si existe
        $cierre = $this->AppMovil_model->get_daily_closing($user_id, $date);
        $cierre_data = null;
        if ($cierre->num_rows() > 0) {
            $cierre_data = (array) $cierre->row();
        }

        $total_cobrado = $cobro_data->total_cobrado ? $cobro_data->total_cobrado : 0;

        $this->response(array(
            'estado' => 1,
            'datos' => array(
                'fecha' => $date,
                'is_admin' => $is_admin,
                'cobros' => array(
                    'total' => round($total_cobrado, 2),
                    'num_recibos' => $cobro_data->num_recibos ? $cobro_data->num_recibos : 0,
                    'prestamos_cobrados' => $cobro_data->prestamos_cobrados ? $cobro_data->prestamos_cobrados : 0,
                    'detalle' => $cobros_list
                ),
                'gastos' => array(
                    'total' => round($total_gastos, 2),
                    'detalle' => $gastos_list
                ),
                'efectivo_neto' => round($total_cobrado - $total_gastos, 2),
                'cartera' => array(
                    'total_prestamos' => $cartera_data->total_prestamos ? $cartera_data->total_prestamos : 0,
                    'saldo_total' => $cartera_data->saldo_cartera ? round($cartera_data->saldo_cartera, 2) : 0,
                    'pendientes_hoy' => $clientes_sin_pago->row()->pendientes ? $clientes_sin_pago->row()->pendientes : 0
                ),
                'cierre_diario' => $cierre_data
            )
        ));
    }

    // =================================================================
    // GET /apimovil/report/collections - Historial de cobros por rango
    // =================================================================
    public function report_collections_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $from = $this->get('from') ? $this->get('from') : date('d/m/Y');
        $to = $this->get('to') ? $this->get('to') : date('d/m/Y');

        $q = $this->Common_model->commonQuery("
            SELECT lp.payment_id, lp.loan_id, lp.deposit_amount, lp.entry_date,
                   lp.id_recibo, lp.hora, lp.medio,
                   c.customer_name, c.customer_acc_no
            FROM loan_payments lp
            INNER JOIN loans l ON l.loan_id = lp.loan_id
            INNER JOIN customers c ON c.customer_ID = lp.customer_id
            WHERE lp.user_id = '$user_id'
              AND lp.entry_date >= '$from' AND lp.entry_date <= '$to'
              AND lp.nota_credi <> 'Y' AND lp.deposit_amount > 0
            ORDER BY lp.payment_id DESC
        ");

        $items = array();
        $total = 0;
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) {
                $items[] = (array) $r;
                $total += $r->deposit_amount;
            }
        }

        $this->response(array('estado' => 1, 'datos' => $items, 'total' => round($total, 2)));
    }

    // =================================================================
    // GET /apimovil/report/cashbox_history - Historial de cajas
    // =================================================================
    public function report_cashbox_history_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $limit = $this->get('limit') ? intval($this->get('limit')) : 10;

        $q = $this->Common_model->commonQuery("
            SELECT id, fecha_apertura, hora_apertura, fecha_cierre, hora_cierre,
                   monto_apertura, monto_cierre, monto_apertura_dolar, monto_cierre_dolar, abierto
            FROM cajas WHERE usuario_apertura = '$user_id'
            ORDER BY id DESC LIMIT $limit
        ");

        $items = array();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) { $items[] = (array) $r; }
        }

        $this->response(array('estado' => 1, 'datos' => $items));
    }

    // =================================================================
    // FASE 5 - PROGRAMACIÓN, GPS, BITÁCORA Y SUPERVISIÓN
    // =================================================================

    // =================================================================
    // GET /apimovil/schedules/{date} - Programaciones del día
    // =================================================================
    public function schedules_get($date = null)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        if (!$date) $date = date('Y-m-d');
        $schedules = $this->AppMovil_model->get_schedules($user_id, $date);

        $items = array();
        if ($schedules->num_rows() > 0) {
            foreach ($schedules->result() as $s) {
                $sch = (array) $s;
                // Agregar datos del cliente
                $cst = $this->Common_model->commonQuery(
                    "SELECT customer_name, customer_address, customer_mobile FROM customers WHERE customer_ID = " . intval($s->customer_id)
                );
                if ($cst->num_rows() > 0) {
                    $c = $cst->row();
                    $sch['customer_name'] = $c->customer_name;
                    $sch['customer_address'] = $c->customer_address;
                    $sch['customer_mobile'] = $c->customer_mobile;
                }
                $items[] = $sch;
            }
        }

        $this->response(array('estado' => 1, 'datos' => $items));
    }

    // =================================================================
    // POST /apimovil/schedules/update/{id} - Actualizar programación
    // =================================================================
    public function schedule_update_post($schedule_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$schedule_id) return $this->_error_response('ID requerido');

        $status = $this->post('status'); // approved, rejected, completed, no_contact
        $notes = $this->post('notes');

        $valid_status = array('approved', 'rejected', 'completed', 'no_contact', 'rescheduled');
        if (!in_array($status, $valid_status)) {
            return $this->_error_response('Estado no válido. Use: ' . implode(', ', $valid_status));
        }

        $update = array('status' => $status);
        if ($notes) $update['notes'] = $notes;
        if ($status === 'completed') {
            $update['visited_at'] = date('Y-m-d H:i:s');
        }

        $this->db->where('id', $schedule_id);
        $this->db->where('user_id', $user_id);
        $this->db->update('app_schedules', $update);

        if ($this->db->affected_rows() == 0) {
            return $this->_error_response('Programación no encontrada');
        }

        // Si se reprograma, crear nueva
        if ($status === 'rescheduled' && $this->post('new_date')) {
            $old = $this->db->where('id', $schedule_id)->get('app_schedules')->row();
            $this->AppMovil_model->create_schedule(array(
                'user_id' => $user_id,
                'customer_id' => $old->customer_id,
                'loan_id' => $old->loan_id,
                'schedule_date' => $this->post('new_date'),
                'priority' => $old->priority,
                'notes' => 'Reprogramado: ' . ($notes ? $notes : ''),
                'local_uuid' => $this->post('local_uuid')
            ));
        }

        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'schedule_' . $status,
            'entity_type' => 'schedule', 'entity_id' => $schedule_id,
            'new_value' => json_encode($update),
            'device_uuid' => $this->post('device_uuid'),
            'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')
        ));

        $this->response(array('estado' => 1, 'datos' => 'Programación actualizada'));
    }

    // =================================================================
    // GET /apimovil/report/gps - Reporte GPS del gestor
    // =================================================================
    public function report_gps_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $date = $this->get('date') ? $this->get('date') : date('Y-m-d');
        $target_user = $this->get('user_id') ? $this->get('user_id') : $user_id;

        // Verificar permisos de supervisión
        if ($target_user != $user_id) {
            $roles = $this->Common_model->commonQuery("SELECT ac_supervision FROM roles WHERE id_user = " . intval($user_id));
            if ($roles->num_rows() == 0 || $roles->row()->ac_supervision != 'Y') {
                return $this->_error_response('Sin permisos de supervisión');
            }
        }

        $q = $this->Common_model->commonQuery("
            SELECT id, event_type, latitude, longitude, accuracy,
                   ref_id, ref_type, notes, created_at
            FROM app_gps_locations
            WHERE user_id = '$target_user' AND DATE(created_at) = '$date'
            ORDER BY created_at ASC
        ");

        $locations = array();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) { $locations[] = (array) $r; }
        }

        // Resumen
        $first = !empty($locations) ? $locations[0]['created_at'] : null;
        $last = !empty($locations) ? $locations[count($locations)-1]['created_at'] : null;
        $payments_count = 0;
        foreach ($locations as $l) {
            if ($l['event_type'] === 'PAYMENT') $payments_count++;
        }

        $this->response(array(
            'estado' => 1,
            'datos' => array(
                'locations' => $locations,
                'total_points' => count($locations),
                'first_activity' => $first,
                'last_activity' => $last,
                'payments_tracked' => $payments_count
            )
        ));
    }

    // =================================================================
    // GET /apimovil/report/audit - Bitácora de auditoría
    // =================================================================
    public function report_audit_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $target_user = $this->get('user_id') ? $this->get('user_id') : $user_id;
        $date = $this->get('date') ? $this->get('date') : date('Y-m-d');
        $action = $this->get('action');
        $limit = $this->get('limit') ? intval($this->get('limit')) : 50;

        // Verificar permisos si consulta otro usuario
        if ($target_user != $user_id) {
            $roles = $this->Common_model->commonQuery("SELECT ac_supervision FROM roles WHERE id_user = " . intval($user_id));
            if ($roles->num_rows() == 0 || $roles->row()->ac_supervision != 'Y') {
                return $this->_error_response('Sin permisos de supervisión');
            }
        }

        $this->db->where('user_id', $target_user);
        $this->db->where('DATE(created_at)', $date);
        if ($action) $this->db->where('action', $action);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $q = $this->db->get('app_audit_log');

        $items = array();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) { $items[] = (array) $r; }
        }

        $this->response(array('estado' => 1, 'datos' => $items, 'total' => count($items)));
    }

    // =================================================================
    // GET /apimovil/admin/collectors - Dashboard de supervisión
    // =================================================================
    public function admin_collectors_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        // Verificar permisos de supervisión
        $roles = $this->Common_model->commonQuery("SELECT ac_supervision FROM roles WHERE id_user = " . intval($user_id));
        if ($roles->num_rows() == 0 || $roles->row()->ac_supervision != 'Y') {
            return $this->_error_response('Sin permisos de supervisión');
        }

        $tod = $this->global_lib->get_default_date('', time());

        // Obtener gestores con acceso a app
        $collectors = $this->Common_model->commonQuery("
            SELECT u.user_id, u.nombres, u.apellidos, u.codigo
            FROM users u
            INNER JOIN roles r ON r.id_user = u.user_id
            WHERE r.ac_app = 'Y'
            ORDER BY u.nombres ASC
        ");

        $data = array();
        if ($collectors->num_rows() > 0) {
            foreach ($collectors->result() as $col) {
                $uid = $col->user_id;

                // Cobros hoy
                $cobros = $this->Common_model->commonQuery("
                    SELECT SUM(deposit_amount) as total, COUNT(DISTINCT id_recibo) as recibos
                    FROM loan_payments WHERE user_id = '$uid' AND entry_date = '$tod'
                      AND nota_credi <> 'Y' AND deposit_amount > 0
                ")->row();

                // Última ubicación
                $last_gps = $this->Common_model->commonQuery("
                    SELECT latitude, longitude, created_at FROM app_gps_locations
                    WHERE user_id = '$uid' ORDER BY id DESC LIMIT 1
                ");
                $gps = null;
                if ($last_gps->num_rows() > 0) {
                    $gps = (array) $last_gps->row();
                }

                // Último dispositivo
                $device = $this->Common_model->commonQuery("
                    SELECT device_model, last_login, last_sync FROM app_devices
                    WHERE user_id = '$uid' AND is_active = 1 ORDER BY last_login DESC LIMIT 1
                ");
                $dev = null;
                if ($device->num_rows() > 0) {
                    $dev = (array) $device->row();
                }

                // Cartera
                $cartera = $this->Common_model->commonQuery("
                    SELECT COUNT(*) as prestamos FROM loans l
                    INNER JOIN customers c ON c.customer_ID = l.customer_ID
                    WHERE c.asignado = '$uid' AND l.loan_type = 'personal'
                      AND l.loan_status = 'open'
                      AND ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
                ")->row();

                // Sync pendientes
                $pending = $this->db->where('user_id', $uid)
                    ->where_in('status', array('pending', 'failed'))
                    ->count_all_results('app_sync_queue');

                $data[] = array(
                    'user_id' => $uid,
                    'nombre' => $col->nombres . ' ' . $col->apellidos,
                    'codigo' => $col->codigo,
                    'cobrado_hoy' => $cobros->total ? round($cobros->total, 2) : 0,
                    'recibos_hoy' => $cobros->recibos ? $cobros->recibos : 0,
                    'prestamos_activos' => $cartera->prestamos,
                    'ultima_ubicacion' => $gps,
                    'dispositivo' => $dev,
                    'sync_pendientes' => $pending
                );
            }
        }

        $this->response(array('estado' => 1, 'datos' => $data));
    }

    // =================================================================
    // GET /apimovil/admin/collector/{id}/detail - Detalle de gestor
    // =================================================================
    public function admin_collector_detail_get($collector_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$collector_id) return $this->_error_response('ID de gestor requerido');

        // Verificar permisos
        $roles = $this->Common_model->commonQuery("SELECT ac_supervision FROM roles WHERE id_user = " . intval($user_id));
        if ($roles->num_rows() == 0 || $roles->row()->ac_supervision != 'Y') {
            return $this->_error_response('Sin permisos de supervisión');
        }

        $date = $this->get('date') ? $this->get('date') : date('Y-m-d');
        $tod = $this->global_lib->get_default_date('', strtotime($date));
        $cid = intval($collector_id);

        // Info del gestor
        $usr = $this->Common_model->commonQuery("SELECT user_id, nombres, apellidos, codigo FROM users WHERE user_id = $cid");
        if ($usr->num_rows() == 0) return $this->_error_response('Gestor no encontrado');

        // Cobros detalle
        $cobros = $this->Common_model->commonQuery("
            SELECT lp.id_recibo, SUM(lp.deposit_amount) as total, c.customer_name, lp.hora
            FROM loan_payments lp
            INNER JOIN loans l ON l.loan_id = lp.loan_id
            INNER JOIN customers c ON c.customer_ID = lp.customer_id
            WHERE lp.user_id = '$cid' AND lp.entry_date = '$tod'
              AND lp.nota_credi <> 'Y' AND lp.deposit_amount > 0
            GROUP BY lp.id_recibo ORDER BY lp.id_recibo DESC
        ");
        $cobros_list = array();
        if ($cobros->num_rows() > 0) {
            foreach ($cobros->result() as $r) { $cobros_list[] = (array) $r; }
        }

        // Gastos
        $gastos = $this->AppMovil_model->get_expenses_by_user_date($cid, $date);
        $gastos_list = array();
        if ($gastos->num_rows() > 0) {
            foreach ($gastos->result() as $g) { $gastos_list[] = (array) $g; }
        }

        // GPS timeline
        $gps = $this->Common_model->commonQuery("
            SELECT event_type, latitude, longitude, ref_type, notes, created_at
            FROM app_gps_locations WHERE user_id = '$cid' AND DATE(created_at) = '$date'
            ORDER BY created_at ASC
        ");
        $gps_list = array();
        if ($gps->num_rows() > 0) {
            foreach ($gps->result() as $g) { $gps_list[] = (array) $g; }
        }

        // Auditoría del día
        $this->db->where('user_id', $cid);
        $this->db->where('DATE(created_at)', $date);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(50);
        $audit = $this->db->get('app_audit_log');
        $audit_list = array();
        if ($audit->num_rows() > 0) {
            foreach ($audit->result() as $a) { $audit_list[] = (array) $a; }
        }

        // Cierre diario
        $cierre = $this->AppMovil_model->get_daily_closing($cid, $date);
        $cierre_data = null;
        if ($cierre->num_rows() > 0) { $cierre_data = (array) $cierre->row(); }

        $this->response(array(
            'estado' => 1,
            'datos' => array(
                'gestor' => (array) $usr->row(),
                'fecha' => $date,
                'cobros' => $cobros_list,
                'gastos' => $gastos_list,
                'gps_timeline' => $gps_list,
                'auditoria' => $audit_list,
                'cierre_diario' => $cierre_data
            )
        ));
    }

    // =================================================================
    // GET /apimovil/report/overdue - Préstamos vencidos
    // =================================================================
    public function report_overdue_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $fe_hoy = $this->global_lib->get_timestamp_from_date(
            $this->global_lib->get_default_date('', time())
        );

        $q = $this->Common_model->commonQuery("
            SELECT l.loan_id, c.customer_acc_no, l.principal_amount, l.total_monto_pagar,
                   l.total_amount_deposite, l.casignada, l.fecha_vencimiento, l.frecuencia,
                   c.customer_name, c.customer_mobile, c.customer_address
            FROM loans l
            INNER JOIN customers c ON c.customer_ID = l.customer_ID
            WHERE c.asignado = '$user_id' AND l.loan_type = 'personal'
              AND l.loan_status = 'open'
              AND ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
              AND l.fecha_vencimiento < $fe_hoy
            ORDER BY l.fecha_vencimiento ASC
        ");

        $items = array();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) {
                $row = (array) $r;
                $row['saldo'] = round($r->total_monto_pagar - $r->total_amount_deposite, 2);
                $row['dias_vencido'] = floor(($fe_hoy - $r->fecha_vencimiento) / 86400);
                $items[] = $row;
            }
        }

        $this->response(array('estado' => 1, 'datos' => $items, 'total' => count($items)));
    }

    // =================================================================
    // GET /apimovil/report/performance - KPIs del gestor
    // =================================================================
    public function report_performance_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $target = $this->get('user_id') ? $this->get('user_id') : $user_id;
        $month = $this->get('month') ? $this->get('month') : date('m');
        $year = $this->get('year') ? $this->get('year') : date('Y');

        $first_day = "$year-$month-01";
        $last_day = date('Y-m-t', strtotime($first_day));
        $tod_f = $this->global_lib->get_default_date('', strtotime($first_day));
        $tod_l = $this->global_lib->get_default_date('', strtotime($last_day));

        // Total cobrado en el mes
        $cobrado = $this->Common_model->commonQuery("
            SELECT SUM(deposit_amount) as total, COUNT(DISTINCT id_recibo) as recibos,
                   COUNT(DISTINCT loan_id) as prestamos
            FROM loan_payments WHERE user_id = '$target'
              AND entry_date >= '$tod_f' AND entry_date <= '$tod_l'
              AND nota_credi <> 'Y' AND deposit_amount > 0
        ")->row();

        // Cartera activa
        $cartera = $this->Common_model->commonQuery("
            SELECT COUNT(*) as total, SUM(ROUND(total_monto_pagar) - ROUND(total_amount_deposite)) as saldo
            FROM loans l INNER JOIN customers c ON c.customer_ID = l.customer_ID
            WHERE c.asignado = '$target' AND l.loan_type = 'personal' AND l.loan_status = 'open'
              AND ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
        ")->row();

        // Días trabajados (con al menos 1 cobro)
        $dias = $this->Common_model->commonQuery("
            SELECT COUNT(DISTINCT entry_date) as dias
            FROM loan_payments WHERE user_id = '$target'
              AND entry_date >= '$tod_f' AND entry_date <= '$tod_l'
              AND nota_credi <> 'Y' AND deposit_amount > 0
        ")->row();

        // Gastos del mes
        $gastos = $this->Common_model->commonQuery("
            SELECT SUM(amount) as total FROM app_expenses
            WHERE user_id = '$target' AND DATE(expense_date) >= '$first_day'
              AND DATE(expense_date) <= '$last_day' AND sync_status <> 'voided'
        ")->row();

        $total_cobrado = $cobrado->total ? $cobrado->total : 0;
        $total_gastos = $gastos->total ? $gastos->total : 0;
        $dias_trab = $dias->dias ? $dias->dias : 0;

        $this->response(array(
            'estado' => 1,
            'datos' => array(
                'periodo' => $year . '-' . $month,
                'total_cobrado' => round($total_cobrado, 2),
                'total_recibos' => $cobrado->recibos ? $cobrado->recibos : 0,
                'prestamos_cobrados' => $cobrado->prestamos ? $cobrado->prestamos : 0,
                'dias_trabajados' => $dias_trab,
                'promedio_diario' => $dias_trab > 0 ? round($total_cobrado / $dias_trab, 2) : 0,
                'total_gastos' => round($total_gastos, 2),
                'neto_mes' => round($total_cobrado - $total_gastos, 2),
                'cartera_activa' => $cartera->total ? $cartera->total : 0,
                'saldo_cartera' => $cartera->saldo ? round($cartera->saldo, 2) : 0,
                'eficiencia' => ($cartera->saldo && $cartera->saldo > 0)
                    ? round(($total_cobrado / $cartera->saldo) * 100, 2) : 0
            )
        ));
    }

    // =================================================================
    // POST /apimovil/client_request - Solicitud de cliente nuevo
    // Sigue la misma lógica de Customer.php -> add_new() + Ploan.php -> add_new()
    // Crea customer con estado_cte='pendiente' y loan con loan_status='pendiente'
    // para que aparezca en la pantalla de Comité (ListaPpendiente)
    // =================================================================
    public function client_request_post()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $nombre = $this->post('nombre_completo');
        if (empty($nombre)) return $this->_error_response('Nombre completo requerido');

        $cedula = $this->post('cedula') ? trim($this->post('cedula')) : '';
        if (empty($cedula)) return $this->_error_response('No. de cédula/identificación requerido');
        $telefono = $this->post('telefono') ? trim($this->post('telefono')) : '';
        $monto = floatval($this->post('monto_solicitado'));
        $local_uuid = $this->post('local_uuid');

        // Anti-duplicados
        if (!empty($local_uuid)) {
            $dup = $this->Common_model->commonQuery(
                "SELECT id FROM app_client_requests WHERE local_uuid = '" . $this->db->escape_str($local_uuid) . "' LIMIT 1"
            );
            if ($dup->num_rows() > 0) {
                $d = $dup->row();
                return $this->response(array('estado' => 1, 'id' => $d->id, 'duplicated' => true, 'datos' => 'Solicitud ya enviada'));
            }
        }

        // 1. Generar No. de cuenta desde dyna_keys (igual que Customer.php)
        $result = $this->Common_model->commonQuery("SELECT * FROM dyna_keys LIMIT 1");
        if ($result->num_rows() > 0) {
            $acc_row = $result->row();
            $cus_acc = $acc_row->customer_acc_no;
            $key_id = $acc_row->key_id;
            $this->Common_model->commonUpdate('dyna_keys', array('customer_acc_no' => ($cus_acc + 1)), 'key_id', $key_id);
        } else {
            $cus_acc = '0';
        }

        $entry_time = time();

        // 2. Crear customer en tabla customers con estado_cte = 'pendiente'
        $customer_data = array(
            'customer_name' => trim($nombre),
            'customer_mobile' => $telefono,
            'customer_address' => $this->post('direccion_domicilio') ? trim($this->post('direccion_domicilio')) : '',
            'customer_acc_no' => $cus_acc,
            'entry_date' => $entry_time,
            'current_status' => 'publish',
            'membership_fee' => 0,
            'num_identificacion' => $cedula,
            'tipo_negocio' => $this->post('tipo_negocio') ? $this->post('tipo_negocio') : '',
            'act_economica' => $this->post('nombre_negocio') ? trim($this->post('nombre_negocio')) : '',
            'direccion_neg' => $this->post('direccion_negocio') ? trim($this->post('direccion_negocio')) : '',
            'cel_claro' => $telefono,
            'cel_tigo' => $this->post('telefono2') ? trim($this->post('telefono2')) : '',
            'ciclo' => 1,
            'asignado' => $user_id,
            'estado_cte' => 'pendiente',
            'customer_photo_proof' => '',
            'customer_id_proof' => '',
            'customer_id2_proof' => ''
        );

        $customer_id = $this->Common_model->commonInsert('customers', $customer_data);
        if (!$customer_id) return $this->_error_response('Error al crear el cliente');

        // 3. Crear loan en tabla loans con loan_status = 'pendiente' para Comité
        $plazo = intval($this->post('plazo_sugerido'));
        if ($plazo < 1) $plazo = 1;
        $freq_map = array('diario' => 1, 'semanal' => 7, 'quincenal' => 15, 'mensual' => 30);
        $freq_text = $this->post('frecuencia_sugerida') ? $this->post('frecuencia_sugerida') : 'mensual';
        $frecuencia = isset($freq_map[$freq_text]) ? $freq_map[$freq_text] : 30;

        $loan_data = array(
            'loan_type' => 'personal',
            'customer_ID' => $customer_id,
            'loan_date' => $entry_time,
            'principal_amount' => $monto,
            'saldo_pendiente' => 0,
            'file_charge' => 0,
            'penalty' => 0,
            'time_periods' => $plazo,
            'interest_rate' => 0,
            'interest_per_month' => 0,
            'interest_per_year' => 0,
            'emi_amount' => 0,
            'emi_type' => 'flat_emi',
            'net_amount' => $monto,
            'total_amount_deposite' => 0,
            'total_penalty_deposite' => 0,
            'total_penalty_undeposite' => 0,
            'comp_cheque_no' => '',
            'comp_bank_name' => '',
            'party_bank_name' => '',
            'frecuencia' => $frecuencia,
            'loan_status' => 'pendiente',
            'total_monto_pagar' => $monto,
            'entry_date' => $entry_time,
            'user_id' => $user_id,
            'loan_mode' => 'cash',
            'observaciones' => $this->post('observaciones') ? trim($this->post('observaciones')) : 'Solicitud desde App Móvil',
            'casignada' => 0,
            'mvalor' => 0,
            'fecha_primer_cuota' => $entry_time
        );

        $loan_id = $this->Common_model->commonInsert('loans', $loan_data);

        // 4. Guardar registro en app_client_requests como referencia/tracking
        $req_data = array(
            'user_id' => $user_id,
            'nombre_completo' => $nombre,
            'cedula' => $cedula,
            'telefono' => $telefono,
            'telefono2' => $this->post('telefono2'),
            'direccion_domicilio' => $this->post('direccion_domicilio'),
            'nombre_negocio' => $this->post('nombre_negocio'),
            'tipo_negocio' => $this->post('tipo_negocio'),
            'direccion_negocio' => $this->post('direccion_negocio'),
            'monto_solicitado' => $monto,
            'plazo_sugerido' => $plazo,
            'frecuencia_sugerida' => $freq_text,
            'observaciones' => $this->post('observaciones'),
            'latitude' => $this->post('latitude'),
            'longitude' => $this->post('longitude'),
            'device_uuid' => $this->post('device_uuid'),
            'local_uuid' => $local_uuid,
            'status' => 'pendiente'
        );
        $req_id = $this->Common_model->commonInsert('app_client_requests', $req_data);

        // 5. Auditoría
        $this->AppMovil_model->log_audit(array(
            'user_id' => $user_id, 'action' => 'client_request_created',
            'entity_type' => 'customers', 'entity_id' => $customer_id,
            'new_value' => json_encode(array('nombre' => $nombre, 'monto' => $monto, 'loan_id' => $loan_id, 'acc_no' => $cus_acc)),
            'device_uuid' => $this->post('device_uuid'),
            'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')
        ));

        $this->response(array(
            'estado' => 1,
            'datos' => 'Solicitud enviada a Comité exitosamente',
            'customer_id' => $customer_id,
            'loan_id' => $loan_id,
            'acc_no' => $cus_acc,
            'id' => $req_id
        ));
    }

    // =================================================================
    // POST /apimovil/client_request/upload/{id} - Subir foto a solicitud
    // =================================================================
    public function client_request_upload_post($request_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');
        if (!$request_id) return $this->_error_response('ID de solicitud requerido');

        $req = $this->Common_model->commonQuery("SELECT * FROM app_client_requests WHERE id = " . intval($request_id) . " AND user_id = '$user_id'");
        if ($req->num_rows() == 0) return $this->_error_response('Solicitud no encontrada');

        $photo_type = $this->post('photo_type'); // cedula, negocio, extra
        if (!in_array($photo_type, array('cedula', 'negocio', 'extra'))) {
            return $this->_error_response('Tipo de foto inválido (cedula, negocio, extra)');
        }

        $upload_dir = FCPATH . 'uploads/client_requests/' . $request_id . '/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $config['upload_path'] = $upload_dir;
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
        $config['max_size'] = 5120;
        $config['file_name'] = $photo_type . '_' . time();

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('photo')) {
            return $this->_error_response($this->upload->display_errors('', ''));
        }

        $upload_data = $this->upload->data();
        $file_path = 'uploads/client_requests/' . $request_id . '/' . $upload_data['file_name'];
        $field = 'foto_' . $photo_type;

        $this->Common_model->commonUpdate('app_client_requests', array($field => $file_path), 'id', $request_id);

        // También actualizar la tabla customers con la foto
        $req_row = $req->row();
        $customer_q = $this->Common_model->commonQuery(
            "SELECT c.customer_ID FROM customers c 
             INNER JOIN app_client_requests r ON r.nombre_completo = c.customer_name AND r.cedula = c.num_identificacion
             WHERE r.id = " . intval($request_id) . " LIMIT 1"
        );
        if ($customer_q->num_rows() > 0) {
            $cid = $customer_q->row()->customer_ID;
            $customer_field = ($photo_type == 'cedula') ? 'customer_id_proof' : 
                             (($photo_type == 'negocio') ? 'customer_photo_proof' : 'customer_id2_proof');
            $this->Common_model->commonUpdate('customers', array($customer_field => $file_path), 'customer_ID', $cid);
        }

        $this->response(array('estado' => 1, 'datos' => 'Foto subida correctamente', 'path' => $file_path));
    }

    // =================================================================
    // GET /apimovil/client_requests - Listar solicitudes del gestor
    // =================================================================
    public function client_requests_get()
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $status = $this->get('status');
        $where = "WHERE user_id = '$user_id'";
        if ($status) $where .= " AND status = '" . $this->db->escape_str($status) . "'";

        $q = $this->Common_model->commonQuery("SELECT * FROM app_client_requests $where ORDER BY created_at DESC LIMIT 50");
        $items = array();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) { $items[] = (array) $r; }
        }
        $this->response(array('estado' => 1, 'datos' => $items));
    }

    // =================================================================
    // GET /apimovil/statement/{loan_id} - Estado de Cuenta
    // =================================================================
    public function statement_get($loan_id = 0)
    {
        $user_id = $this->_validate_token();
        if (!$user_id) return $this->_error_response('Error de Acceso');

        $loan_id = intval($loan_id);
        if ($loan_id <= 0) return $this->_error_response('ID de préstamo inválido');

        // Datos del préstamo + cliente
        $loan_q = $this->Common_model->commonQuery("
            SELECT l.*, c.customer_name, c.customer_acc_no, c.customer_mobile,
                   c.customer_address, c.direccion_neg AS customer_work_address
            FROM loans l
            INNER JOIN customers c ON c.customer_ID = l.customer_ID
            WHERE l.loan_id = $loan_id
        ");

        if ($loan_q->num_rows() == 0) {
            return $this->_error_response('Préstamo no encontrado');
        }

        $loan = $loan_q->row();
        $saldo = round($loan->total_monto_pagar - $loan->total_amount_deposite, 2);

        // Pagos del préstamo
        $payments_q = $this->Common_model->commonQuery("
            SELECT lp.payment_id, lp.deposit_amount, lp.entry_date, lp.hora,
                   lp.nota_credi, lp.id_recibo
            FROM loan_payments lp
            WHERE lp.loan_id = $loan_id 
            AND (lp.nota_credi <> 'Y' OR lp.nota_credi IS NULL OR lp.nota_credi = '')
            AND lp.deposit_amount > 0
            ORDER BY lp.payment_id DESC
        ");

        $payments = array();
        $total_pagado = 0;
        if ($payments_q->num_rows() > 0) {
            foreach ($payments_q->result() as $p) {
                $fecha = is_numeric($p->entry_date) ? date('d/m/Y', $p->entry_date) : $p->entry_date;
                $hora = is_numeric($p->hora) ? date('H:i', $p->hora) : ($p->hora ? $p->hora : '');
                $payments[] = array(
                    'payment_id' => $p->payment_id,
                    'id_recibo' => $p->id_recibo,
                    'amount' => round($p->deposit_amount, 2),
                    'fecha' => $fecha,
                    'hora' => $hora
                );
                $total_pagado += $p->deposit_amount;
            }
        }

        $fecha_desembolso = is_numeric($loan->loan_date) ? date('d/m/Y', $loan->loan_date) : $loan->loan_date;

        $this->response(array(
            'estado' => 1,
            'datos' => array(
                'loan' => array(
                    'loan_id' => $loan->loan_id,
                    'customer_acc_no' => $loan->customer_acc_no,
                    'loan_amount' => round($loan->principal_amount, 2),
                    'total_a_pagar' => round($loan->total_monto_pagar, 2),
                    'emi_amount' => round($loan->emi_amount, 2),
                    'paid_amount' => round($total_pagado, 2),
                    'saldo' => $saldo,
                    'interest_rate' => $loan->interest_rate,
                    'time_periods' => $loan->time_periods,
                    'frecuencia' => $loan->frecuencia,
                    'fecha_desembolso' => $fecha_desembolso,
                    'loan_status' => $loan->loan_status
                ),
                'customer' => array(
                    'customer_name' => $loan->customer_name,
                    'customer_mobile' => $loan->customer_mobile,
                    'customer_address' => $loan->customer_address
                ),
                'payments' => $payments,
                'total_pagado' => round($total_pagado, 2),
                'num_pagos' => count($payments)
            )
        ));
    }
}
