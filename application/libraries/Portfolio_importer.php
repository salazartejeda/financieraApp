<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Portfolio_importer
{
    private $CI;
    private $columns = array(
        'identificacion' => 'Identificacion',
        'nombres' => 'Nombres',
        'apellidos' => 'Apellidos',
        'telefono' => 'Telefono',
        'direccion_domicilio' => 'Direccion domicilio',
        'direccion_negocio' => 'Direccion negocio',
        'departamento' => 'Departamento',
        'municipio' => 'Municipio',
        'negocio' => 'Negocio',
        'promotor_codigo' => 'Codigo promotor',
        'gestor_codigo' => 'Codigo gestor',
        'ciclo' => 'Ciclo',
        'fecha_desembolso' => 'Fecha desembolso',
        'fecha_primer_cuota' => 'Fecha primera cuota',
        'fecha_vencimiento' => 'Fecha vencimiento',
        'proximo_pago' => 'Proximo pago',
        'frecuencia' => 'Frecuencia',
        'dia_pago' => 'Dia pago',
        'monto_desembolsado' => 'Monto desembolsado',
        'tasa_interes' => 'Tasa interes',
        'plazo_cuotas' => 'Plazo cuotas',
        'cuota' => 'Cuota',
        'total_a_pagar' => 'Total a pagar',
        'total_pagado' => 'Total pagado',
        'saldo_pendiente' => 'Saldo pendiente',
        'fecha_ultimo_pago' => 'Fecha ultimo pago',
        'estado_recuperacion' => 'Estado recuperacion',
        'observaciones' => 'Observaciones',
    );

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model('Common_model');
        $this->CI->load->library('Global_lib');
        $this->CI->load->library('Date_service');
    }

    public function columns()
    {
        return $this->columns;
    }

    public function sampleRows()
    {
        return array(
            array(
                '0801199000001', 'Maria Elena', 'Lopez Cruz', '9999-0001',
                'Barrio central, casa azul', 'Pulperia La Bendicion', 'Comayagua', 'Comayagua',
                'Pulperia', 'HL5', 'HL5', 1, '01/04/2026', '08/04/2026', '24/06/2026',
                '08/05/2026', 'Semanal', 'Viernes', 10000, 12, 12, 1134, 13608, 4536,
                9072, '01/05/2026', 'Normal', 'Cartera inicial importada'
            ),
            array(
                '0801198500002', 'Carlos Alberto', 'Mejia Paz', '9999-0002',
                'Colonia norte, frente al parque', 'Taller Carlos', 'Comayagua', 'Comayagua',
                'Taller mecanico', 'HL5', 'HL5', 2, '15/03/2026', '29/03/2026', '21/06/2026',
                '05/05/2026', 'Quincenal', 'Martes', 15000, 12, 6, 3400, 20400, 6800,
                13600, '21/04/2026', 'Cobro Administrativo', 'Ejemplo de cartera con mora'
            ),
        );
    }

    public function downloadTemplate()
    {
        $headers = array_values($this->columns);
        $rows = $this->sampleRows();
        $xlsx = $this->buildXlsx($headers, $rows);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="plantilla_importacion_cartera.xlsx"');
        header('Cache-Control: max-age=0');
        echo $xlsx;
        exit;
    }

    public function parseUploadedFile($path, $originalName)
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($extension === 'csv') {
            return $this->parseCsv($path);
        }
        if ($extension === 'xlsx') {
            return $this->parseXlsx($path);
        }
        throw new Exception('Solo se aceptan archivos .xlsx o .csv.');
    }

    public function validateRows($rawRows)
    {
        $result = array(
            'rows' => array(),
            'errors' => array(),
            'warnings' => array(),
            'totals' => array(
                'clientes' => 0,
                'prestamos' => 0,
                'monto_desembolsado' => 0,
                'total_pagado' => 0,
                'saldo_pendiente' => 0,
            ),
        );

        if (count($rawRows) < 2) {
            $result['errors'][] = 'El archivo no contiene filas para importar.';
            return $result;
        }

        $header = $this->normalizeHeaderRow($rawRows[0]);
        $seen = array();

        for ($i = 1; $i < count($rawRows); $i++) {
            $line = $i + 1;
            $raw = $rawRows[$i];
            if ($this->isEmptyRow($raw)) {
                continue;
            }

            $row = $this->mapRow($header, $raw);
            $rowErrors = $this->validateRow($row, $line, $seen);
            if (!empty($rowErrors)) {
                foreach ($rowErrors as $error) {
                    $result['errors'][] = $error;
                }
            }

            $row['linea'] = $line;
            $row['errores'] = $rowErrors;
            $result['rows'][] = $row;
            if (empty($rowErrors)) {
                $seen[$row['identificacion']] = true;
                $result['totals']['clientes']++;
                $result['totals']['prestamos']++;
                $result['totals']['monto_desembolsado'] += $row['monto_desembolsado'];
                $result['totals']['total_pagado'] += $row['total_pagado'];
                $result['totals']['saldo_pendiente'] += $row['saldo_pendiente'];
            }
        }

        if (empty($result['rows'])) {
            $result['errors'][] = 'El archivo no contiene filas con datos.';
        }

        return $result;
    }

    public function applyImport($rows, $currentUserId)
    {
        $summary = array('clientes' => 0, 'prestamos' => 0, 'pagos' => 0);
        $this->CI->db->trans_begin();

        try {
            foreach ($rows as $row) {
                if (!empty($row['errores'])) {
                    continue;
                }

                $userIds = $this->resolveUsers($row, $currentUserId);
                $clienteId = $this->upsertClienteBase($row, $userIds, $currentUserId);
                $customerId = $this->createLoanCustomer($row, $userIds, $clienteId);
                $loanId = $this->createLoan($row, $customerId, $userIds, $currentUserId);
                $summary['clientes']++;
                $summary['prestamos']++;

                if ($row['total_pagado'] > 0) {
                    $this->createInitialPayment($row, $customerId, $loanId, $userIds, $currentUserId);
                    $summary['pagos']++;
                }
            }

            if ($this->CI->db->trans_status() === false) {
                throw new Exception('No se pudo guardar la importacion.');
            }

            $this->CI->db->trans_commit();
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            throw $e;
        }

        return $summary;
    }

    private function validateRow(&$row, $line, $seen)
    {
        $errors = array();
        $required = array('identificacion', 'nombres', 'fecha_desembolso', 'fecha_primer_cuota', 'fecha_vencimiento', 'monto_desembolsado', 'plazo_cuotas', 'cuota');

        foreach ($required as $field) {
            if ($this->blank($row[$field])) {
                $errors[] = "Linea $line: falta " . $this->columns[$field] . '.';
            }
        }

        $row['identificacion'] = preg_replace('/\s+/', '', (string) $row['identificacion']);
        if (!$this->blank($row['identificacion']) && isset($seen[$row['identificacion']])) {
            $errors[] = "Linea $line: la identificacion ya aparece en otra fila del archivo.";
        }

        foreach (array('monto_desembolsado', 'tasa_interes', 'plazo_cuotas', 'cuota', 'total_a_pagar', 'total_pagado', 'saldo_pendiente', 'ciclo') as $field) {
            $row[$field] = $this->number($row[$field]);
        }

        foreach (array('fecha_desembolso', 'fecha_primer_cuota', 'fecha_vencimiento', 'proximo_pago', 'fecha_ultimo_pago') as $field) {
            $row[$field] = $this->timestamp($row[$field]);
            if (in_array($field, array('fecha_desembolso', 'fecha_primer_cuota', 'fecha_vencimiento')) && empty($row[$field])) {
                $errors[] = "Linea $line: la fecha " . $this->columns[$field] . ' no es valida.';
            }
        }

        $row['frecuencia'] = $this->frequency($row['frecuencia']);
        if (empty($row['frecuencia'])) {
            $errors[] = "Linea $line: frecuencia invalida. Use Diario, Semanal, Quincenal o Mensual.";
        }

        if ($row['plazo_cuotas'] <= 0 || $row['cuota'] <= 0 || $row['monto_desembolsado'] <= 0) {
            $errors[] = "Linea $line: monto, plazo y cuota deben ser mayores que cero.";
        }

        if ($row['total_a_pagar'] <= 0) {
            $row['total_a_pagar'] = $row['saldo_pendiente'] > 0 ? $row['saldo_pendiente'] + $row['total_pagado'] : $row['cuota'] * $row['plazo_cuotas'];
        }

        if ($row['saldo_pendiente'] <= 0) {
            $row['saldo_pendiente'] = max(0, $row['total_a_pagar'] - $row['total_pagado']);
        }

        if ($row['total_pagado'] < 0 || $row['total_pagado'] > $row['total_a_pagar']) {
            $errors[] = "Linea $line: total pagado no puede ser mayor que el total a pagar.";
        }

        if (!$this->blank($row['identificacion'])) {
            $escaped = $this->CI->db->escape($row['identificacion']);
            $open = $this->CI->db->query("select l.loan_id from customers c inner join loans l on l.customer_ID = c.customer_ID where c.num_identificacion = $escaped and l.loan_status = 'open' limit 1");
            if ($open->num_rows() > 0) {
                $errors[] = "Linea $line: ya existe un prestamo activo para esta identificacion.";
            }
        }

        return $errors;
    }

    private function upsertClienteBase($row, $userIds, $currentUserId)
    {
        $existing = $this->CI->db->where('num_identificacion', $row['identificacion'])->get('clientes');

        if ($existing->num_rows() > 0) {
            $existingRow = $existing->row();
            $id = $existingRow->customer_ID;
            $data = $this->customerData($row, $userIds, $currentUserId, $existingRow->customer_acc_no);
            $this->CI->db->where('customer_ID', $id)->update('clientes', $data);
            return $id;
        }

        $data = $this->customerData($row, $userIds, $currentUserId, $this->nextAccountNumber());
        $this->CI->db->insert('clientes', $data);
        return $this->CI->db->insert_id();
    }

    private function createLoanCustomer($row, $userIds, $clienteId)
    {
        $base = $this->CI->db->where('customer_ID', $clienteId)->get('clientes')->row();
        $data = $this->customerData($row, $userIds, $userIds['promotor'], $base->customer_acc_no);
        $data['ciclo'] = max(1, (int) $row['ciclo']);
        $this->CI->db->insert('customers', $data);
        return $this->CI->db->insert_id();
    }

    private function createLoan($row, $customerId, $userIds, $currentUserId)
    {
        $total = $row['total_a_pagar'];
        $principal = $row['monto_desembolsado'];
        $interest = max(0, $total - $principal);
        $nextPayment = $row['proximo_pago'] ? $row['proximo_pago'] : $row['fecha_primer_cuota'];

        $data = array(
            'loan_type' => 'personal',
            'customer_ID' => $customerId,
            'loan_date' => $row['fecha_desembolso'],
            'principal_amount' => $principal,
            'saldo_pendiente' => $row['saldo_pendiente'],
            'file_charge' => 0,
            'penalty' => 0,
            'time_periods' => (int) $row['plazo_cuotas'],
            'cobranza' => $this->collectionLabel($row['frecuencia']),
            'interest_rate' => $row['tasa_interes'],
            'emi_amount' => $row['cuota'],
            'emi_type' => 'flat_emi',
            'net_amount' => $principal,
            'comp_cheque_no' => '',
            'comp_bank_name' => '',
            'party_bank_name' => '',
            'user_id' => $currentUserId,
            'entry_date' => time(),
            'total_amount_deposite' => $row['total_pagado'],
            'total_penalty_deposite' => 0,
            'total_penalty_undeposite' => 0,
            'interest_per_month' => $interest,
            'interest_per_year' => $interest,
            'loan_mode' => 'cash',
            'frecuencia' => $row['frecuencia'],
            'tipo_garantia' => '',
            'asms' => 'N',
            'accredit' => 'N',
            'observaciones' => $row['observaciones'],
            'casignada' => $row['cuota'],
            'mvalor' => 0,
            'loan_status' => 'open',
            'total_monto_pagar' => $total,
            'porcentaje_principal' => $total > 0 ? $principal / $total : 0,
            'porcentaje_interes' => $total > 0 ? $interest / $total : 0,
            'fecha_primer_cuota' => $row['fecha_primer_cuota'],
            'fecha_vencimiento' => $row['fecha_vencimiento'],
            'porcentaje_seguro' => 0,
            'porcentaje_mv' => 0,
            'dia_pago' => $row['dia_pago'],
            'id_entrega' => $userIds['gestor'],
            'fe_aprobacion' => $row['fecha_desembolso'],
            'fe_prox_pago' => $nextPayment,
            'estado_recuperacion' => $row['estado_recuperacion'],
            'tipo_prestamo' => 'Importado',
        );

        $this->CI->db->insert('loans', $data);
        return $this->CI->db->insert_id();
    }

    private function createInitialPayment($row, $customerId, $loanId, $userIds, $currentUserId)
    {
        $paymentDate = $row['fecha_ultimo_pago'] ? $row['fecha_ultimo_pago'] : $row['fecha_desembolso'];
        $data = array(
            'customer_ID' => $customerId,
            'loan_id' => $loanId,
            'emi_amount' => $row['cuota'],
            'deposit_amount' => $row['total_pagado'],
            'penalty_amount' => 0,
            'penalty_deposited' => 0,
            'undeposite_penalty' => 0,
            'undeposite_penalty_deposited' => 0,
            'payment_date' => $paymentDate,
            'due_date' => $paymentDate,
            'entry_date' => $paymentDate,
            'user_id' => $currentUserId,
            'payment_mode' => 'importado',
            'advanced_emi' => 'no',
            'porcentaje_principal' => 0,
            'porcentaje_interes' => 0,
            'id_recibo' => 'IMP-' . $loanId,
            'porcentaje_seguro' => 0,
            'porcentaje_mv' => 0,
            'hora' => time(),
            'medio' => 'WEB',
            'nota_credi' => 'N',
            'recu_mora' => 'N',
        );
        $this->CI->db->insert('loan_payments', $data);
    }

    private function customerData($row, $userIds, $currentUserId, $accountNo)
    {
        return array(
            'customer_acc_no' => $accountNo ? $accountNo : $this->nextAccountNumber(),
            'customer_name' => trim($row['nombres'] . ' ' . $row['apellidos']),
            'customer_mobile' => $row['telefono'],
            'customer_address' => $row['direccion_domicilio'],
            'entry_date' => time(),
            'current_status' => 'publish',
            'membership_fee' => 0,
            'customer_photo_proof' => '',
            'customer_id_proof' => '',
            'customer_id2_proof' => '',
            'guarantor1' => 0,
            'guarantor2' => 0,
            'guarantor3' => 0,
            'gestor' => $userIds['gestor'],
            'tcliente' => 'Recurrente',
            'apellidos' => $row['apellidos'],
            'nacionalidad' => '',
            'genero' => '',
            'tipo_identificacion' => 'Identidad',
            'otro_tipo_identif' => '',
            'num_identificacion' => $row['identificacion'],
            'edad' => 0,
            'escolaridad' => '',
            'profesion' => '',
            'oficio' => '',
            'estado_civil' => '',
            'cel_claro' => $row['telefono'],
            'departamento' => $row['departamento'],
            'municipio' => $row['municipio'],
            'barrio' => '',
            'zona' => '',
            'vivienda' => '',
            'nom_dueno' => '',
            't_residir' => '',
            'nom_conyuge' => '',
            'ape_conyuge' => '',
            'oficio_con' => '',
            'salario' => 0,
            'num_miembro_fami' => 0,
            'num_dependen' => 0,
            'tipo_negocio' => $row['negocio'],
            'act_economica' => $row['negocio'],
            'act_secun_econo' => '',
            'experiencia' => '',
            'origen_fondos' => '',
            'tiempo_ope' => '',
            'otros_ingresos' => '',
            'otros_ingreso_recib' => '',
            'ingreso_x_dia' => '',
            'direccion_neg' => $row['direccion_negocio'],
            'cel_tigo' => '',
            'monto_oingresos' => '',
            'fe_nacimiento' => 0,
            'fecha_emision' => 0,
            'fe_vencimiento' => 0,
            'i_buenos' => '',
            'i_regular' => '',
            'i_bajos' => '',
            'd_bueno' => '',
            'i_promedio' => '',
            'ciclo' => max(1, (int) $row['ciclo']),
            'asignado' => $userIds['gestor'],
            'estado_cte' => 'aprobado',
            'fiador' => 0,
        );
    }

    private function resolveUsers($row, $fallback)
    {
        return array(
            'promotor' => $this->userIdByCode($row['promotor_codigo'], $fallback),
            'gestor' => $this->userIdByCode($row['gestor_codigo'], $fallback),
        );
    }

    private function userIdByCode($code, $fallback)
    {
        $code = trim((string) $code);
        if ($code === '') {
            return (int) $fallback;
        }
        $query = $this->CI->db->where('codigo', $code)->or_where('user_name', $code)->get('users');
        return $query->num_rows() > 0 ? (int) $query->row()->user_id : (int) $fallback;
    }

    private function nextAccountNumber()
    {
        $row = $this->CI->db->where('key_id', 1)->get('dyna_keys')->row();
        $next = $row ? (int) $row->customer_acc_no : 1;
        if ($row) {
            $this->CI->db->where('key_id', 1)->update('dyna_keys', array('customer_acc_no' => $next + 1));
        }
        return $next;
    }

    private function parseCsv($path)
    {
        $rows = array();
        $handle = fopen($path, 'r');
        if (!$handle) {
            throw new Exception('No se pudo leer el archivo.');
        }
        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            $rows[] = $data;
        }
        fclose($handle);
        return $rows;
    }

    private function parseXlsx($path)
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new Exception('No se pudo abrir el archivo Excel.');
        }

        $strings = array();
        $shared = $zip->getFromName('xl/sharedStrings.xml');
        if ($shared !== false) {
            $xml = simplexml_load_string($shared);
            foreach ($xml->si as $si) {
                $strings[] = $this->sharedStringText($si);
            }
        }

        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheet === false) {
            $zip->close();
            throw new Exception('No se encontro la primera hoja del Excel.');
        }

        $xml = simplexml_load_string($sheet);
        $rows = array();
        foreach ($xml->sheetData->row as $rowNode) {
            $row = array();
            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $index = $this->columnIndex($ref);
                while (count($row) < $index) {
                    $row[] = '';
                }
                $type = (string) $cell['t'];
                $value = isset($cell->v) ? (string) $cell->v : '';
                if ($type === 's') {
                    $value = isset($strings[(int) $value]) ? $strings[(int) $value] : '';
                } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                    $value = (string) $cell->is->t;
                }
                $row[] = $value;
            }
            $rows[] = $row;
        }
        $zip->close();
        return $rows;
    }

    private function sharedStringText($si)
    {
        if (isset($si->t)) {
            return (string) $si->t;
        }
        $text = '';
        if (isset($si->r)) {
            foreach ($si->r as $run) {
                $text .= (string) $run->t;
            }
        }
        return $text;
    }

    private function buildXlsx($headers, $rows)
    {
        $tmp = tempnam(sys_get_temp_dir(), 'cartera');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Cartera" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->worksheetXml(array_merge(array($headers), $rows)));
        $zip->close();
        $content = file_get_contents($tmp);
        unlink($tmp);
        return $content;
    }

    private function worksheetXml($rows)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach ($rows as $r => $row) {
            $rowNum = $r + 1;
            $xml .= '<row r="' . $rowNum . '">';
            foreach ($row as $c => $value) {
                $ref = $this->columnName($c + 1) . $rowNum;
                $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . htmlspecialchars((string) $value, ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</t></is></c>';
            }
            $xml .= '</row>';
        }
        return $xml . '</sheetData></worksheet>';
    }

    private function normalizeHeaderRow($row)
    {
        $header = array();
        foreach ($row as $index => $name) {
            $key = $this->headerKey($name);
            foreach ($this->columns as $field => $label) {
                if ($key === $this->headerKey($label) || $key === $this->headerKey($field)) {
                    $header[$index] = $field;
                    break;
                }
            }
        }
        return $header;
    }

    private function mapRow($header, $raw)
    {
        $row = array_fill_keys(array_keys($this->columns), '');
        foreach ($raw as $index => $value) {
            if (isset($header[$index])) {
                $row[$header[$index]] = trim((string) $value);
            }
        }
        return $row;
    }

    private function headerKey($value)
    {
        $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string) $value);
        $value = strtolower(trim($value));
        return preg_replace('/[^a-z0-9]+/', '_', $value);
    }

    private function timestamp($value)
    {
        return $this->CI->date_service->parse($value);
    }

    private function number($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return 0;
        }
        $value = str_replace(array('C$', 'L', '$', ' '), '', $value);
        if (strpos($value, ',') !== false && strpos($value, '.') !== false) {
            $value = str_replace(',', '', $value);
        } else {
            $value = str_replace(',', '.', $value);
        }
        return (float) $value;
    }

    private function frequency($value)
    {
        $value = strtolower(trim((string) $value));
        if ($value === '1' || strpos($value, 'diario') !== false || strpos($value, 'lunes') !== false) {
            return 1;
        }
        if ($value === '7' || strpos($value, 'semanal') !== false) {
            return 7;
        }
        if ($value === '15' || strpos($value, 'quincenal') !== false) {
            return 15;
        }
        if ($value === '30' || strpos($value, 'mensual') !== false) {
            return 30;
        }
        return 0;
    }

    private function collectionLabel($frequency)
    {
        if ((int) $frequency === 1) {
            return 'Lunes a Viernes';
        }
        if ((int) $frequency === 15) {
            return 'Quincenal';
        }
        if ((int) $frequency === 30) {
            return 'Mensual';
        }
        return 'Semanal';
    }

    private function columnIndex($ref)
    {
        preg_match('/([A-Z]+)/', $ref, $match);
        $letters = isset($match[1]) ? $match[1] : 'A';
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }
        return $index - 1;
    }

    private function columnName($index)
    {
        $name = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $name = chr(65 + $mod) . $name;
            $index = (int) (($index - $mod) / 26);
        }
        return $name;
    }

    private function isEmptyRow($row)
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }
        return true;
    }

    private function blank($value)
    {
        return trim((string) $value) === '';
    }
}
