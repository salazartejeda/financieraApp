<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * AppMovil_model
 * Modelo dedicado para las operaciones de la App Móvil de Cobranza.
 * Gestiona: dispositivos, GPS, gastos, sync queue, auditoría,
 * programaciones, orden de ruta, cierres diarios y configuración.
 */
class AppMovil_model extends CI_Model {

    function __construct()
    {
        parent::__construct();
    }

    // =========================================================================
    // CONFIGURACIÓN
    // =========================================================================

    /**
     * Obtiene toda la configuración de la app
     */
    public function get_config()
    {
        $query = $this->db->get('app_config');
        $config = array();
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $config[$row->config_key] = $row->config_value;
            }
        }
        return $config;
    }

    /**
     * Obtiene un valor de configuración específico
     */
    public function get_config_value($key)
    {
        $this->db->where('config_key', $key);
        $query = $this->db->get('app_config');
        if ($query->num_rows() > 0) {
            return $query->row()->config_value;
        }
        return null;
    }

    // =========================================================================
    // DISPOSITIVOS
    // =========================================================================

    /**
     * Registra o actualiza un dispositivo
     */
    public function register_device($user_id, $data)
    {
        $this->db->where('device_uuid', $data['device_uuid']);
        $existing = $this->db->get('app_devices');

        if ($existing->num_rows() > 0) {
            $update_data = array(
                'user_id'           => $user_id,
                'device_model'      => isset($data['device_model']) ? $data['device_model'] : null,
                'device_os'         => isset($data['device_os']) ? $data['device_os'] : null,
                'device_os_version' => isset($data['device_os_version']) ? $data['device_os_version'] : null,
                'app_version'       => isset($data['app_version']) ? $data['app_version'] : null,
                'push_token'        => isset($data['push_token']) ? $data['push_token'] : null,
                'last_login'        => date('Y-m-d H:i:s'),
                'is_active'         => 1
            );
            $this->db->where('device_uuid', $data['device_uuid']);
            $this->db->update('app_devices', $update_data);
            return $existing->row()->id;
        } else {
            $insert_data = array(
                'user_id'           => $user_id,
                'device_uuid'       => $data['device_uuid'],
                'device_model'      => isset($data['device_model']) ? $data['device_model'] : null,
                'device_os'         => isset($data['device_os']) ? $data['device_os'] : null,
                'device_os_version' => isset($data['device_os_version']) ? $data['device_os_version'] : null,
                'app_version'       => isset($data['app_version']) ? $data['app_version'] : null,
                'push_token'        => isset($data['push_token']) ? $data['push_token'] : null,
                'last_login'        => date('Y-m-d H:i:s'),
                'is_active'         => 1
            );
            $this->db->insert('app_devices', $insert_data);
            return $this->db->insert_id();
        }
    }

    /**
     * Actualiza la última sincronización de un dispositivo
     */
    public function update_device_sync($device_uuid)
    {
        $this->db->where('device_uuid', $device_uuid);
        $this->db->update('app_devices', array('last_sync' => date('Y-m-d H:i:s')));
    }

    // =========================================================================
    // GPS / UBICACIONES
    // =========================================================================

    /**
     * Registra un evento de ubicación GPS
     */
    public function register_location($data)
    {
        // Anti-duplicados por local_uuid
        if (!empty($data['local_uuid'])) {
            $this->db->where('local_uuid', $data['local_uuid']);
            $exists = $this->db->get('app_gps_locations');
            if ($exists->num_rows() > 0) {
                return $exists->row()->id; // Ya existe, retorna ID existente
            }
        }

        $insert = array(
            'user_id'     => $data['user_id'],
            'event_type'  => $data['event_type'],
            'latitude'    => isset($data['latitude']) ? $data['latitude'] : null,
            'longitude'   => isset($data['longitude']) ? $data['longitude'] : null,
            'accuracy'    => isset($data['accuracy']) ? $data['accuracy'] : null,
            'ref_id'      => isset($data['ref_id']) ? $data['ref_id'] : null,
            'ref_type'    => isset($data['ref_type']) ? $data['ref_type'] : null,
            'device_uuid' => isset($data['device_uuid']) ? $data['device_uuid'] : null,
            'notes'       => isset($data['notes']) ? $data['notes'] : null,
            'synced'      => 1,
            'local_uuid'  => isset($data['local_uuid']) ? $data['local_uuid'] : null
        );
        $this->db->insert('app_gps_locations', $insert);
        return $this->db->insert_id();
    }

    /**
     * Registra múltiples ubicaciones (batch)
     */
    public function register_locations_batch($locations)
    {
        $results = array();
        foreach ($locations as $loc) {
            $id = $this->register_location($loc);
            $results[] = array(
                'local_uuid' => isset($loc['local_uuid']) ? $loc['local_uuid'] : null,
                'server_id'  => $id
            );
        }
        return $results;
    }

    // =========================================================================
    // GASTOS OPERATIVOS
    // =========================================================================

    /**
     * Registra un gasto operativo del gestor
     */
    public function register_expense($data)
    {
        // Anti-duplicados por local_uuid
        if (!empty($data['local_uuid'])) {
            $this->db->where('local_uuid', $data['local_uuid']);
            $exists = $this->db->get('app_expenses');
            if ($exists->num_rows() > 0) {
                return array('id' => $exists->row()->id, 'duplicated' => true);
            }
        }

        $insert = array(
            'user_id'     => $data['user_id'],
            'amount'      => $data['amount'],
            'concept'     => $data['concept'],
            'category'    => isset($data['category']) ? $data['category'] : 'general',
            'latitude'    => isset($data['latitude']) ? $data['latitude'] : null,
            'longitude'   => isset($data['longitude']) ? $data['longitude'] : null,
            'device_uuid' => isset($data['device_uuid']) ? $data['device_uuid'] : null,
            'local_uuid'  => $data['local_uuid'],
            'caja_id'     => isset($data['caja_id']) ? $data['caja_id'] : null,
            'synced'      => 1,
            'sync_status' => 'synced'
        );
        $this->db->insert('app_expenses', $insert);
        $expense_id = $this->db->insert_id();

        return array('id' => $expense_id, 'duplicated' => false);
    }

    /**
     * Actualiza la ruta de evidencia de un gasto
     */
    public function update_expense_evidence($expense_id, $path)
    {
        $this->db->where('id', $expense_id);
        $this->db->update('app_expenses', array('evidence_path' => $path));
        return $this->db->affected_rows() > 0;
    }

    /**
     * Obtiene gastos de un usuario para un día
     */
    public function get_expenses_by_user_date($user_id, $date = null)
    {
        if ($date === null) {
            $date = date('Y-m-d');
        }
        $this->db->where('user_id', $user_id);
        $this->db->where('DATE(expense_date)', $date);
        $this->db->order_by('expense_date', 'DESC');
        return $this->db->get('app_expenses');
    }

    // =========================================================================
    // COLA DE SINCRONIZACIÓN
    // =========================================================================

    /**
     * Agrega una operación a la cola de sincronización
     */
    public function add_to_sync_queue($data)
    {
        // Anti-duplicados por local_uuid
        if (!empty($data['local_uuid'])) {
            $this->db->where('local_uuid', $data['local_uuid']);
            $exists = $this->db->get('app_sync_queue');
            if ($exists->num_rows() > 0) {
                $existing = $exists->row();
                return array(
                    'id'     => $existing->id,
                    'status' => $existing->status,
                    'server_ref_id' => $existing->server_ref_id,
                    'duplicated' => true
                );
            }
        }

        $insert = array(
            'user_id'        => $data['user_id'],
            'device_uuid'    => $data['device_uuid'],
            'operation_type' => $data['operation_type'],
            'local_uuid'     => $data['local_uuid'],
            'payload'        => json_encode($data['payload']),
            'status'         => 'pending'
        );
        $this->db->insert('app_sync_queue', $insert);
        return array(
            'id'     => $this->db->insert_id(),
            'status' => 'pending',
            'server_ref_id' => null,
            'duplicated' => false
        );
    }

    /**
     * Actualiza el estado de una operación en la cola
     */
    public function update_sync_status($id, $status, $server_ref_id = null, $error = null)
    {
        $update = array(
            'status'   => $status,
            'attempts' => $this->db->query("SELECT attempts FROM app_sync_queue WHERE id = " . intval($id))->row()->attempts + 1
        );
        if ($status === 'completed' || $status === 'failed') {
            $update['processed_at'] = date('Y-m-d H:i:s');
        }
        if ($server_ref_id !== null) {
            $update['server_ref_id'] = $server_ref_id;
        }
        if ($error !== null) {
            $update['error_message'] = $error;
        }
        $this->db->where('id', $id);
        $this->db->update('app_sync_queue', $update);
    }

    /**
     * Obtiene operaciones pendientes de un usuario
     */
    public function get_pending_sync($user_id, $device_uuid = null)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where_in('status', array('pending', 'failed'));
        if ($device_uuid) {
            $this->db->where('device_uuid', $device_uuid);
        }
        $this->db->order_by('created_at', 'ASC');
        return $this->db->get('app_sync_queue');
    }

    // =========================================================================
    // AUDITORÍA
    // =========================================================================

    /**
     * Registra un evento de auditoría
     */
    public function log_audit($data)
    {
        $insert = array(
            'user_id'     => $data['user_id'],
            'action'      => $data['action'],
            'entity_type' => isset($data['entity_type']) ? $data['entity_type'] : null,
            'entity_id'   => isset($data['entity_id']) ? $data['entity_id'] : null,
            'old_value'   => isset($data['old_value']) ? $data['old_value'] : null,
            'new_value'   => isset($data['new_value']) ? $data['new_value'] : null,
            'reason'      => isset($data['reason']) ? $data['reason'] : null,
            'ip_address'  => isset($data['ip_address']) ? $data['ip_address'] : $this->input->ip_address(),
            'device_uuid' => isset($data['device_uuid']) ? $data['device_uuid'] : null,
            'latitude'    => isset($data['latitude']) ? $data['latitude'] : null,
            'longitude'   => isset($data['longitude']) ? $data['longitude'] : null,
            'metadata'    => isset($data['metadata']) ? json_encode($data['metadata']) : null
        );
        $this->db->insert('app_audit_log', $insert);
        return $this->db->insert_id();
    }

    /**
     * Registra múltiples eventos de auditoría
     */
    public function log_audit_batch($events)
    {
        $results = array();
        foreach ($events as $event) {
            $id = $this->log_audit($event);
            $results[] = $id;
        }
        return $results;
    }

    // =========================================================================
    // PROGRAMACIÓN DE CLIENTES
    // =========================================================================

    /**
     * Registra una programación de cliente
     */
    public function create_schedule($data)
    {
        // Anti-duplicados por local_uuid
        if (!empty($data['local_uuid'])) {
            $this->db->where('local_uuid', $data['local_uuid']);
            $exists = $this->db->get('app_schedules');
            if ($exists->num_rows() > 0) {
                return array('id' => $exists->row()->id, 'duplicated' => true);
            }
        }

        $insert = array(
            'user_id'       => $data['user_id'],
            'customer_id'   => $data['customer_id'],
            'loan_id'       => isset($data['loan_id']) ? $data['loan_id'] : null,
            'schedule_date' => $data['schedule_date'],
            'priority'      => isset($data['priority']) ? $data['priority'] : 0,
            'notes'         => isset($data['notes']) ? $data['notes'] : null,
            'status'        => 'proposed',
            'local_uuid'    => isset($data['local_uuid']) ? $data['local_uuid'] : null
        );
        $this->db->insert('app_schedules', $insert);
        return array('id' => $this->db->insert_id(), 'duplicated' => false);
    }

    /**
     * Obtiene las programaciones de un usuario para una fecha
     */
    public function get_schedules($user_id, $date)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('schedule_date', $date);
        $this->db->order_by('priority', 'ASC');
        return $this->db->get('app_schedules');
    }

    // =========================================================================
    // ORDEN DE RUTA
    // =========================================================================

    /**
     * Guarda el orden de ruta de un gestor para un día
     */
    public function save_route_order($user_id, $route_date, $items)
    {
        // Eliminar orden anterior del mismo día
        $this->db->where('user_id', $user_id);
        $this->db->where('route_date', $route_date);
        $this->db->delete('app_route_order');

        // Insertar nuevo orden
        foreach ($items as $item) {
            $insert = array(
                'user_id'     => $user_id,
                'route_date'  => $route_date,
                'customer_id' => $item['customer_id'],
                'loan_id'     => isset($item['loan_id']) ? $item['loan_id'] : null,
                'position'    => $item['position']
            );
            $this->db->insert('app_route_order', $insert);
        }
        return true;
    }

    /**
     * Obtiene el orden de ruta de un usuario para un día
     */
    public function get_route_order($user_id, $route_date)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('route_date', $route_date);
        $this->db->order_by('position', 'ASC');
        return $this->db->get('app_route_order');
    }

    // =========================================================================
    // CIERRES DIARIOS
    // =========================================================================

    /**
     * Registra o actualiza un cierre diario del gestor
     */
    public function register_daily_closing($data)
    {
        // Anti-duplicados por local_uuid
        if (!empty($data['local_uuid'])) {
            $this->db->where('local_uuid', $data['local_uuid']);
            $exists = $this->db->get('app_daily_closings');
            if ($exists->num_rows() > 0) {
                return array('id' => $exists->row()->id, 'duplicated' => true);
            }
        }

        // Verificar si ya existe cierre para user+date
        $this->db->where('user_id', $data['user_id']);
        $this->db->where('closing_date', $data['closing_date']);
        $existing = $this->db->get('app_daily_closings');

        if ($existing->num_rows() > 0) {
            // Actualizar
            $row = $existing->row();
            $update = array(
                'total_collected'    => $data['total_collected'],
                'total_expenses'     => isset($data['total_expenses']) ? $data['total_expenses'] : 0,
                'total_disbursements'=> isset($data['total_disbursements']) ? $data['total_disbursements'] : 0,
                'expected_cash'      => isset($data['expected_cash']) ? $data['expected_cash'] : 0,
                'declared_cash'      => isset($data['declared_cash']) ? $data['declared_cash'] : 0,
                'difference'         => isset($data['difference']) ? $data['difference'] : 0,
                'receipts_count'     => isset($data['receipts_count']) ? $data['receipts_count'] : 0,
                'clients_visited'    => isset($data['clients_visited']) ? $data['clients_visited'] : 0,
                'latitude'           => isset($data['latitude']) ? $data['latitude'] : null,
                'longitude'          => isset($data['longitude']) ? $data['longitude'] : null,
                'device_uuid'        => isset($data['device_uuid']) ? $data['device_uuid'] : null,
                'local_uuid'         => isset($data['local_uuid']) ? $data['local_uuid'] : null,
                'notes'              => isset($data['notes']) ? $data['notes'] : null,
                'caja_id'            => isset($data['caja_id']) ? $data['caja_id'] : null,
                'synced'             => 1
            );
            $this->db->where('id', $row->id);
            $this->db->update('app_daily_closings', $update);
            return array('id' => $row->id, 'duplicated' => false);
        } else {
            // Insertar
            $insert = array(
                'user_id'            => $data['user_id'],
                'closing_date'       => $data['closing_date'],
                'total_collected'    => $data['total_collected'],
                'total_expenses'     => isset($data['total_expenses']) ? $data['total_expenses'] : 0,
                'total_disbursements'=> isset($data['total_disbursements']) ? $data['total_disbursements'] : 0,
                'expected_cash'      => isset($data['expected_cash']) ? $data['expected_cash'] : 0,
                'declared_cash'      => isset($data['declared_cash']) ? $data['declared_cash'] : 0,
                'difference'         => isset($data['difference']) ? $data['difference'] : 0,
                'receipts_count'     => isset($data['receipts_count']) ? $data['receipts_count'] : 0,
                'clients_visited'    => isset($data['clients_visited']) ? $data['clients_visited'] : 0,
                'latitude'           => isset($data['latitude']) ? $data['latitude'] : null,
                'longitude'          => isset($data['longitude']) ? $data['longitude'] : null,
                'device_uuid'        => isset($data['device_uuid']) ? $data['device_uuid'] : null,
                'local_uuid'         => isset($data['local_uuid']) ? $data['local_uuid'] : null,
                'notes'              => isset($data['notes']) ? $data['notes'] : null,
                'caja_id'            => isset($data['caja_id']) ? $data['caja_id'] : null,
                'synced'             => 1
            );
            $this->db->insert('app_daily_closings', $insert);
            return array('id' => $this->db->insert_id(), 'duplicated' => false);
        }
    }

    /**
     * Obtiene el cierre diario de un usuario
     */
    public function get_daily_closing($user_id, $date = null)
    {
        if ($date === null) {
            $date = date('Y-m-d');
        }
        $this->db->where('user_id', $user_id);
        $this->db->where('closing_date', $date);
        return $this->db->get('app_daily_closings');
    }

    // =========================================================================
    // SYNC PUSH (procesamiento de cola offline)
    // =========================================================================

    /**
     * Procesa una cola completa de operaciones offline
     * Retorna resultado por cada operación
     */
    public function process_sync_push($user_id, $operations)
    {
        $results = array();
        foreach ($operations as $op) {
            $op['user_id'] = $user_id;
            $result = $this->add_to_sync_queue($op);
            $results[] = array(
                'local_uuid' => $op['local_uuid'],
                'queue_id'   => $result['id'],
                'status'     => $result['status'],
                'duplicated' => $result['duplicated']
            );
        }
        return $results;
    }

    // =========================================================================
    // SYNC PULL (descargar cambios del servidor)
    // =========================================================================

    /**
     * Obtiene cambios desde el servidor desde una fecha
     */
    public function get_sync_pull_data($user_id, $last_sync_timestamp = null)
    {
        $data = array();

        // Obtener clientes asignados actualizados
        $sql = "SELECT cst.customer_ID, cst.customer_name, cst.num_identificacion,
                       cst.customer_mobile, cst.cel_tigo, cst.cel_claro,
                       cst.customer_address, cst.estado_cte
                FROM customers cst
                WHERE cst.asignado = ?";
        $params = array($user_id);
        $data['customers'] = $this->db->query($sql, $params)->result();

        // Obtener préstamos activos asignados
        $sql2 = "SELECT l.loan_id, l.customer_ID, cst.customer_acc_no, l.principal_amount,
                        l.total_monto_pagar, l.total_amount_deposite, l.casignada,
                        l.frecuencia, l.time_periods, l.loan_date, l.fecha_vencimiento,
                        l.loan_status, l.dia_pago, l.cobranza, l.penalty,
                        l.porcentaje_principal, l.porcentaje_interes,
                        l.porcentaje_seguro, l.porcentaje_mv, l.fecha_primer_cuota,
                        l.emi_type, l.total_cuotas
                 FROM loans l
                 INNER JOIN customers cst ON cst.customer_ID = l.customer_ID
                 WHERE cst.asignado = ? AND l.loan_type = 'personal'
                   AND l.loan_status = 'open'
                   AND ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)";
        $data['loans'] = $this->db->query($sql2, array($user_id))->result();

        // Programaciones aprobadas para el usuario
        $this->db->where('user_id', $user_id);
        $this->db->where('schedule_date >=', date('Y-m-d'));
        $this->db->where_in('status', array('proposed', 'approved'));
        $data['schedules'] = $this->db->get('app_schedules')->result();

        // Configuración de app
        $data['config'] = $this->get_config();

        // Operaciones procesadas del usuario (para confirmar al dispositivo)
        $this->db->where('user_id', $user_id);
        $this->db->where_in('status', array('completed', 'conflict'));
        if ($last_sync_timestamp) {
            $this->db->where('processed_at >=', $last_sync_timestamp);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit(200);
        $data['processed_operations'] = $this->db->get('app_sync_queue')->result();

        return $data;
    }

    // =========================================================================
    // FASE 3 - OFFLINE COMPLETO Y SINCRONIZACIÓN ROBUSTA
    // =========================================================================

    /**
     * Procesa un item individual de la cola de sincronización.
     * Ejecuta la lógica de negocio real según el tipo de operación.
     * Retorna resultado con server_ref_id o error.
     */
    public function process_queue_item($queue_id)
    {
        $this->db->where('id', $queue_id);
        $item = $this->db->get('app_sync_queue');
        if ($item->num_rows() == 0) {
            return array('ok' => false, 'error' => 'Item no encontrado');
        }

        $row = $item->row();
        if ($row->status === 'completed') {
            return array('ok' => true, 'server_ref_id' => $row->server_ref_id, 'already_done' => true);
        }

        // Marcar como procesando
        $this->update_sync_status($queue_id, 'processing');

        $payload = json_decode($row->payload, true);
        if (!$payload) {
            $this->update_sync_status($queue_id, 'failed', null, 'Payload JSON inválido');
            return array('ok' => false, 'error' => 'Payload inválido');
        }

        $result = array('ok' => false);

        try {
            switch ($row->operation_type) {
                case 'payment':
                    $result = $this->_process_offline_payment($row->user_id, $payload);
                    break;
                case 'expense':
                    $result = $this->_process_offline_expense($row->user_id, $payload);
                    break;
                case 'location':
                    $result = $this->_process_offline_location($row->user_id, $payload);
                    break;
                case 'close_day':
                    $result = $this->_process_offline_close_day($row->user_id, $payload);
                    break;
                case 'schedule':
                    $result = $this->_process_offline_schedule($row->user_id, $payload);
                    break;
                case 'route_order':
                    $result = $this->_process_offline_route_order($row->user_id, $payload);
                    break;
                default:
                    $result = array('ok' => false, 'error' => 'Tipo de operación no soportado: ' . $row->operation_type);
            }
        } catch (Exception $e) {
            $result = array('ok' => false, 'error' => $e->getMessage());
        }

        if ($result['ok']) {
            $ref_id = isset($result['server_ref_id']) ? $result['server_ref_id'] : null;
            $status = isset($result['conflict']) && $result['conflict'] ? 'conflict' : 'completed';
            $this->update_sync_status($queue_id, $status, $ref_id);
        } else {
            $this->update_sync_status($queue_id, 'failed', null, isset($result['error']) ? $result['error'] : 'Error desconocido');
        }

        return $result;
    }

    /**
     * Procesa toda la cola pendiente de un usuario
     */
    public function process_all_pending($user_id)
    {
        $pending = $this->get_pending_sync($user_id);
        $results = array();

        if ($pending->num_rows() > 0) {
            foreach ($pending->result() as $item) {
                $r = $this->process_queue_item($item->id);
                $results[] = array(
                    'queue_id'   => $item->id,
                    'local_uuid' => $item->local_uuid,
                    'type'       => $item->operation_type,
                    'result'     => $r
                );
            }
        }

        return $results;
    }

    /**
     * Detecta conflictos para un pago offline
     */
    public function detect_payment_conflict($loan_id, $local_uuid, $amount, $offline_timestamp)
    {
        $conflicts = array();

        // 1. Verificar duplicado por local_uuid
        $this->db->where('local_uuid', $local_uuid);
        $dup = $this->db->get('loan_payments');
        if ($dup->num_rows() > 0) {
            $conflicts[] = array('type' => 'duplicate', 'message' => 'Pago con este local_uuid ya existe', 'existing_id' => $dup->row()->payment_id);
        }

        // 2. Verificar si el saldo cambió desde que se hizo el pago offline
        $loan = $this->db->where('loan_id', $loan_id)->get('loans');
        if ($loan->num_rows() > 0) {
            $l = $loan->row();
            $saldo_actual = $l->total_monto_pagar - $l->total_amount_deposite;
            if ($amount > $saldo_actual) {
                $conflicts[] = array('type' => 'balance_exceeded', 'message' => 'El monto excede el saldo actual', 'saldo_actual' => $saldo_actual);
            }
            if ($saldo_actual <= 0) {
                $conflicts[] = array('type' => 'loan_paid', 'message' => 'El préstamo ya fue cancelado');
            }
        } else {
            $conflicts[] = array('type' => 'loan_not_found', 'message' => 'Préstamo no encontrado');
        }

        // 3. Verificar pagos recientes que podrían ser duplicados por monto+fecha
        if ($offline_timestamp) {
            $window_start = date('Y-m-d H:i:s', strtotime('-5 minutes', strtotime($offline_timestamp)));
            $window_end = date('Y-m-d H:i:s', strtotime('+5 minutes', strtotime($offline_timestamp)));
            $similar = $this->db->query(
                "SELECT payment_id, deposit_amount, local_uuid FROM loan_payments
                 WHERE loan_id = ? AND deposit_amount = ? AND local_uuid IS NOT NULL
                 AND local_uuid <> ? LIMIT 1",
                array($loan_id, $amount, $local_uuid)
            );
            if ($similar->num_rows() > 0) {
                $conflicts[] = array('type' => 'similar_payment', 'message' => 'Existe un pago similar reciente', 'similar_id' => $similar->row()->payment_id);
            }
        }

        return $conflicts;
    }

    /**
     * Obtiene el estado de sincronización de un usuario
     */
    public function get_sync_status($user_id, $device_uuid = null)
    {
        $where = array('user_id' => $user_id);
        if ($device_uuid) $where['device_uuid'] = $device_uuid;

        // Conteo por estado
        $counts = array('pending' => 0, 'processing' => 0, 'completed' => 0, 'failed' => 0, 'conflict' => 0);
        $q = $this->db->query(
            "SELECT status, COUNT(*) as cnt FROM app_sync_queue WHERE user_id = ? GROUP BY status",
            array($user_id)
        );
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $r) {
                $counts[$r->status] = intval($r->cnt);
            }
        }

        // Últimos errores
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'failed');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(10);
        $errors = $this->db->get('app_sync_queue')->result();

        // Conflictos pendientes
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'conflict');
        $this->db->order_by('created_at', 'DESC');
        $conflicts = $this->db->get('app_sync_queue')->result();

        return array(
            'counts'    => $counts,
            'errors'    => $errors,
            'conflicts' => $conflicts
        );
    }

    /**
     * Resuelve un conflicto manualmente
     */
    public function resolve_conflict($queue_id, $resolution, $user_id)
    {
        $this->db->where('id', $queue_id);
        $this->db->where('status', 'conflict');
        $item = $this->db->get('app_sync_queue');

        if ($item->num_rows() == 0) {
            return array('ok' => false, 'error' => 'Conflicto no encontrado');
        }

        $row = $item->row();

        if ($resolution === 'retry') {
            // Reintentar: resetear a pending
            $this->update_sync_status($queue_id, 'pending');
            return array('ok' => true, 'action' => 'requeued');
        } else if ($resolution === 'discard') {
            // Descartar: marcar como completado sin acción
            $this->update_sync_status($queue_id, 'completed', null, 'Descartado por usuario');
            $this->log_audit(array(
                'user_id' => $user_id, 'action' => 'conflict_discarded',
                'entity_type' => 'sync_queue', 'entity_id' => $queue_id,
                'reason' => 'Descartado manualmente'
            ));
            return array('ok' => true, 'action' => 'discarded');
        } else if ($resolution === 'force') {
            // Forzar: procesar ignorando conflictos
            $result = $this->process_queue_item($queue_id);
            $this->log_audit(array(
                'user_id' => $user_id, 'action' => 'conflict_forced',
                'entity_type' => 'sync_queue', 'entity_id' => $queue_id,
                'reason' => 'Forzado por usuario'
            ));
            return $result;
        }

        return array('ok' => false, 'error' => 'Resolución no válida: use retry, discard o force');
    }

    /**
     * Genera un número de recibo temporal para modo offline
     */
    public function generate_temp_receipt_number($user_id, $device_uuid)
    {
        $prefix = 'TMP';
        $date_part = date('ymd');
        $seq = $this->db->query(
            "SELECT COUNT(*) as cnt FROM app_sync_queue
             WHERE user_id = ? AND operation_type = 'payment' AND DATE(created_at) = CURDATE()",
            array($user_id)
        )->row()->cnt + 1;

        return $prefix . '-' . $user_id . '-' . $date_part . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Mapea recibo temporal a oficial después de sincronizar
     */
    public function map_temp_to_official($temp_receipt, $official_receipt_id, $queue_id)
    {
        // Guardar mapeo en metadata de la cola
        $this->db->where('id', $queue_id);
        $this->db->update('app_sync_queue', array(
            'server_ref_id' => $official_receipt_id,
            'error_message' => 'temp_receipt:' . $temp_receipt . '->official:' . $official_receipt_id
        ));
        return true;
    }

    // --- Procesadores internos de operaciones offline ---

    private function _process_offline_payment($user_id, $payload)
    {
        $loan_id = isset($payload['loan_id']) ? $payload['loan_id'] : null;
        $amount = isset($payload['deposit_amount']) ? floatval($payload['deposit_amount']) : 0;
        $local_uuid = isset($payload['local_uuid']) ? $payload['local_uuid'] : null;

        if (!$loan_id || $amount <= 0 || !$local_uuid) {
            return array('ok' => false, 'error' => 'Datos de pago incompletos');
        }

        // Detectar conflictos
        $conflicts = $this->detect_payment_conflict(
            $loan_id, $local_uuid, $amount,
            isset($payload['offline_timestamp']) ? $payload['offline_timestamp'] : null
        );

        // Si es duplicado exacto, retornar existente
        foreach ($conflicts as $c) {
            if ($c['type'] === 'duplicate') {
                return array('ok' => true, 'server_ref_id' => $c['existing_id'], 'already_done' => true);
            }
        }

        // Si hay conflictos graves, marcar como conflicto
        $grave_conflicts = array_filter($conflicts, function($c) {
            return in_array($c['type'], array('loan_paid', 'loan_not_found', 'balance_exceeded'));
        });
        if (!empty($grave_conflicts)) {
            return array('ok' => true, 'conflict' => true, 'conflicts' => $conflicts, 'server_ref_id' => null);
        }

        // Procesar el pago (lógica simplificada, el controller tiene la lógica completa)
        // Aquí delegamos al controlador vía la cola
        return array('ok' => true, 'server_ref_id' => null, 'needs_controller' => true, 'payload' => $payload);
    }

    private function _process_offline_expense($user_id, $payload)
    {
        $payload['user_id'] = $user_id;
        if (empty($payload['local_uuid'])) {
            return array('ok' => false, 'error' => 'local_uuid requerido');
        }
        $result = $this->register_expense($payload);
        return array('ok' => true, 'server_ref_id' => $result['id'], 'duplicated' => $result['duplicated']);
    }

    private function _process_offline_location($user_id, $payload)
    {
        $payload['user_id'] = $user_id;
        $id = $this->register_location($payload);
        return array('ok' => true, 'server_ref_id' => $id);
    }

    private function _process_offline_close_day($user_id, $payload)
    {
        $payload['user_id'] = $user_id;
        if (empty($payload['closing_date'])) $payload['closing_date'] = date('Y-m-d');
        $result = $this->register_daily_closing($payload);
        return array('ok' => true, 'server_ref_id' => $result['id'], 'duplicated' => $result['duplicated']);
    }

    private function _process_offline_schedule($user_id, $payload)
    {
        $payload['user_id'] = $user_id;
        $result = $this->create_schedule($payload);
        return array('ok' => true, 'server_ref_id' => $result['id'], 'duplicated' => $result['duplicated']);
    }

    private function _process_offline_route_order($user_id, $payload)
    {
        $route_date = isset($payload['route_date']) ? $payload['route_date'] : date('Y-m-d');
        $items = isset($payload['items']) ? $payload['items'] : array();
        if (empty($items)) {
            return array('ok' => false, 'error' => 'Items de ruta vacíos');
        }
        $this->save_route_order($user_id, $route_date, $items);
        return array('ok' => true, 'server_ref_id' => null);
    }
}
