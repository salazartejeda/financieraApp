<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!class_exists('Cartera_array_result')) {
	class Cartera_array_result {
		private $rows;

		public function __construct($rows)
		{
			$this->rows = array_values($rows);
		}

		public function num_rows()
		{
			return count($this->rows);
		}

		public function result()
		{
			return $this->rows;
		}

		public function row()
		{
			return isset($this->rows[0]) ? $this->rows[0] : null;
		}
	}
}

class Cartera_model extends CI_Model
{
	private $holiday_map = null;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Common_model');
		$this->Common_model->cargar_base_de_datos($this->Common_model->grupo_base_datos_activo());
	}

	public function result($tipo, $gestor_id = 0, $fecha = null)
	{
		return new Cartera_array_result($this->get_rows($tipo, $gestor_id, $fecha));
	}

	public function get_rows($tipo = 'gestion', $gestor_id = 0, $fecha = null)
	{
		$today = $this->day_start($fecha ? $fecha : time());
		$rows = array();
		$base_rows = $this->base_query($gestor_id)->result();

		foreach ($base_rows as $row) {
			$row = $this->apply_metrics($row, $today);
			if ($this->matches_type($row, $tipo)) {
				$rows[] = $row;
			}
		}

		usort($rows, array($this, 'sort_rows'));
		return $rows;
	}

	public function resumen($gestor_id = 0, $fecha = null)
	{
		$today = $this->day_start($fecha ? $fecha : time());
		$resumen = array(
			'gestion' => array('clientes' => 0, 'saldo' => 0),
			'dia' => array('clientes' => 0, 'saldo' => 0),
			'cobros_hoy' => array('clientes' => 0, 'saldo' => 0),
			'corriente' => array('clientes' => 0, 'saldo' => 0),
			'vencida' => array('clientes' => 0, 'saldo' => 0),
		);

		foreach ($this->base_query($gestor_id)->result() as $row) {
			$row = $this->apply_metrics($row, $today);
			foreach ($resumen as $tipo => $values) {
				if ($this->matches_type($row, $tipo)) {
					$resumen[$tipo]['clientes']++;
					$resumen[$tipo]['saldo'] += (float) $row->saldo_total;
				}
			}
		}

		return $resumen;
	}

	private function base_query($gestor_id = 0)
	{
		$is_admin = $this->session->userdata('user_type') == 'admin';
		$user_id = (int) $this->session->userdata('user_id');

		$this->db->select("
			l.loan_id, l.customer_ID, l.loan_type, l.loan_status, l.loan_date, l.fe_aprobacion,
			l.principal_amount, l.total_monto_pagar, l.total_amount_deposite, l.casignada,
			l.emi_amount, l.emi_type, l.time_periods, l.total_cuotas, l.frecuencia, l.cobranza, l.dia_pago,
			l.fecha_primer_cuota, l.fecha_vencimiento, l.fecha_cancelacion, l.fe_prox_pago,
			l.tipo_cartera, l.estado_recuperacion, l.cometario_cart_corr,
			cst.asignado, cst.tipo_negocio, cst.customer_mobile, cst.num_identificacion,
			cst.customer_name, cst.ciclo, cst.direccion_neg, cst.act_economica, cst.estado_cte,
			cl.customer_ID as cliente_numero,
			u.codigo as gestor_codigo, u.nombres as gestor_nombre, u.apellidos as gestor_apellidos
		", false);
		$this->db->from('loans l');
		$this->db->join('customers cst', 'cst.customer_ID = l.customer_ID', 'inner');
		$this->db->join('clientes cl', 'cl.num_identificacion = cst.num_identificacion', 'left');
		$this->db->join('users u', 'u.user_id = cst.asignado', 'left');
		$this->db->where('l.loan_status', 'open');
		$this->db->where('l.loan_type', 'personal');
		$this->db->where('l.customer_ID >', 0);
		$this->db->where('ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)', null, false);

		if (!$is_admin) {
			$this->db->where('cst.asignado', $user_id);
		} elseif ((int) $gestor_id > 0) {
			$this->db->where('cst.asignado', (int) $gestor_id);
		}

		return $this->db->get();
	}

	private function apply_metrics($row, $today)
	{
		$total = $this->amount($row->total_monto_pagar);
		$paid = $this->amount($row->total_amount_deposite);
		$quota = max($this->amount($row->casignada), 0.01);
		$principal = $this->amount($row->principal_amount);
		$maturity = $this->day_start($row->fecha_vencimiento);
		$before_today = strtotime('-1 day', $today);

		$paid_installments = $paid / $quota;
		$scheduled_before = $this->count_due_dates($row, $before_today);
		$scheduled_today = $this->is_due_date($row, $today);
		$scheduled_to_today = $scheduled_before + ($scheduled_today ? 1 : 0);
		$previous_overdue_installments = max(0, $scheduled_before - $paid_installments);
		$current_overdue_installments = max(0, $scheduled_to_today - $paid_installments);

		$row->saldo_total = max(0, $total - $paid);
		$row->saldo_actual = $row->saldo_total;
		$row->saldo_pendiente = min($row->saldo_total, $previous_overdue_installments * $quota);
		$row->saldo_programado_hoy = $scheduled_today ? min($row->saldo_total, $quota) : 0;
		$row->saldo_vencido = ($maturity > 0 && $today > $maturity) ? $row->saldo_total : 0;
		$row->cuota_principal = $total > 0 ? ($principal / $total) * $quota : 0;
		$row->cuotas_pagadas = $paid_installments;
		$row->cuotas_programadas = $scheduled_to_today;
		$row->cuotas_atrasadas = $previous_overdue_installments;
		$row->cuotas_atrasadas_hoy = $current_overdue_installments;
		$row->programado_hoy = $scheduled_today ? 1 : 0;
		$row->esta_vencido = ($maturity > 0 && $today > $maturity && $row->saldo_total > 0) ? 1 : 0;
		$row->fecha_base_pago = $this->payment_start($row);
		$row->proxima_fecha_pago = $this->next_due_date($row, $today);
		$row->frecuencia_nombre = $this->frequency_name($row);
		$row->gestor_display = trim((string) $row->gestor_codigo) !== '' ? $row->gestor_codigo : trim($row->gestor_nombre . ' ' . $row->gestor_apellidos);
		$row->cliente_numero = $row->cliente_numero ? $row->cliente_numero : $row->customer_ID;

		if ($row->esta_vencido) {
			$row->cartera_estado = 'Vencida';
		} elseif ($row->programado_hoy && $row->saldo_pendiente <= 0.009) {
			$row->cartera_estado = 'Del dia';
		} elseif ($row->saldo_pendiente > 0.009) {
			$row->cartera_estado = 'Corriente con atraso';
		} else {
			$row->cartera_estado = 'Al dia';
		}

		return $row;
	}

	private function matches_type($row, $tipo)
	{
		if ($row->saldo_total <= 0.009) {
			return false;
		}

		switch ($tipo) {
			case 'dia':
			case 'cartera_dia':
				return !$row->esta_vencido && $row->programado_hoy && $row->saldo_pendiente <= 0.009 && $row->cuotas_atrasadas_hoy > 0.009;
			case 'cobros_hoy':
			case 'programados_hoy':
				return !$row->esta_vencido && $row->programado_hoy && $row->cuotas_atrasadas_hoy > 0.009;
			case 'corriente':
			case 'cartera_corriente':
				return !$row->esta_vencido && $row->saldo_pendiente > 0.009;
			case 'vencida':
			case 'cartera_vencida':
				return $row->esta_vencido;
			case 'pago_diario':
				return !$row->esta_vencido && (int) $row->frecuencia == 1 && $row->programado_hoy && $row->cuotas_atrasadas_hoy > 0.009;
			case 'gestion':
			default:
				return true;
		}
	}

	private function count_due_dates($row, $until)
	{
		$until = $this->day_start($until);
		$start = $this->payment_start($row);
		if ($start <= 0 || $until < $start) {
			return 0;
		}

		$count = 0;
		foreach ($this->due_dates($row, $until) as $date) {
			if ($date <= $until) {
				$count++;
			}
		}
		return $count;
	}

	private function is_due_date($row, $date)
	{
		$date = $this->day_start($date);
		foreach ($this->due_dates($row, $date) as $due_date) {
			if ($due_date == $date) {
				return true;
			}
		}
		return false;
	}

	private function next_due_date($row, $from)
	{
		$from = $this->day_start($from);
		$limit = strtotime('+2 years', $from);
		foreach ($this->due_dates($row, $limit) as $date) {
			if ($date >= $from) {
				return $date;
			}
		}
		return 0;
	}

	private function due_dates($row, $until)
	{
		$start = $this->payment_start($row);
		$until = $this->day_start($until);
		$maturity = $this->day_start($row->fecha_vencimiento);
		$hard_stop = $maturity > 0 ? min($until, $maturity) : $until;
		$dates = array();

		if ($start <= 0 || $start > $hard_stop) {
			return $dates;
		}

		$frequency = (int) trim((string) $row->frecuencia);
		if ($frequency == 1) {
			for ($date = $start; $date <= $hard_stop; $date = strtotime('+1 day', $date)) {
				if (!$this->is_holiday($date) && $this->daily_day_allowed($row->cobranza, $date)) {
					$dates[] = $date;
				}
			}
			return $dates;
		}

		if ($frequency == 7 || $frequency == 15 || ($frequency > 1 && $frequency < 30)) {
			$step_days = $frequency == 15 ? 14 : $frequency;
			for ($date = $start; $date <= $hard_stop; $date = strtotime('+' . $step_days . ' days', $date)) {
				if (!$this->is_holiday($date)) {
					$dates[] = $date;
				}
			}
			return $dates;
		}

		$interval = ($frequency >= 360 || $frequency == 365) ? 'P1Y' : 'P1M';
		$current = new DateTime(date('Y-m-d', $start));
		$end = new DateTime(date('Y-m-d', $hard_stop));
		$step = new DateInterval($interval);
		while ($current <= $end) {
			$date = strtotime($current->format('Y-m-d'));
			if (!$this->is_holiday($date)) {
				$dates[] = $date;
			}
			$current->add($step);
		}

		return $dates;
	}

	private function payment_start($row)
	{
		$first = $this->day_start($row->fecha_primer_cuota);
		if ($first > 0) {
			return $first;
		}

		$loan_date = $this->day_start($row->loan_date);
		if ($loan_date > 0) {
			return $loan_date;
		}

		return $this->day_start($row->fe_aprobacion);
	}

	private function daily_day_allowed($cobranza, $date)
	{
		$day = (int) date('N', $date);
		$value = $this->normalize_text($cobranza);

		if (strpos($value, 'domingo') !== false) {
			return $day >= 1 && $day <= 7;
		}
		if (strpos($value, 'sabado') !== false || strpos($value, 'sabados') !== false) {
			return $day >= 1 && $day <= 6;
		}
		return $day >= 1 && $day <= 5;
	}

	private function is_holiday($date)
	{
		if ($this->holiday_map === null) {
			$this->holiday_map = array();
			$query = $this->db->get('feriado');
			foreach ($query->result() as $row) {
				$this->holiday_map[$this->day_start($row->fecha)] = true;
			}
		}

		return isset($this->holiday_map[$this->day_start($date)]);
	}

	private function frequency_name($row)
	{
		$frequency = (int) trim((string) $row->frecuencia);
		if ($frequency == 1) {
			return 'Diario / ' . $row->cobranza;
		}
		if ($frequency == 7) {
			return 'Semanal';
		}
		if ($frequency == 15) {
			return 'Quincenal';
		}
		if ($frequency >= 360 || $frequency == 365) {
			return 'Anual';
		}
		return 'Mensual';
	}

	private function sort_rows($a, $b)
	{
		if ($a->asignado == $b->asignado) {
			if ($a->proxima_fecha_pago == $b->proxima_fecha_pago) {
				return $a->loan_id - $b->loan_id;
			}
			return $a->proxima_fecha_pago - $b->proxima_fecha_pago;
		}
		return (int) $a->asignado - (int) $b->asignado;
	}

	private function amount($value)
	{
		return (float) str_replace(',', '', (string) $value);
	}

	private function day_start($value)
	{
		$value = (int) $value;
		if ($value <= 0) {
			return 0;
		}
		return strtotime(date('Y-m-d', $value));
	}

	private function normalize_text($value)
	{
		$value = strtolower(trim((string) $value));
		$search = array('á', 'é', 'í', 'ó', 'ú', 'ñ');
		$replace = array('a', 'e', 'i', 'o', 'u', 'n');
		return str_replace($search, $replace, $value);
	}
}
