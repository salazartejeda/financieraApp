<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Loan_service
{
    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->library('Date_service');
    }

    public function summary($loan, $today = null)
    {
        $today = $today ?: $this->CI->date_service->today();
        $total = $this->amount($loan, 'total_monto_pagar');
        $paid = $this->amount($loan, 'total_amount_deposite');
        $quota = max($this->amount($loan, 'casignada'), 0.01);
        $balance = max(0, $total - $paid);
        $dueDate = $this->CI->date_service->parse($this->field($loan, 'fecha_vencimiento'));
        $paidInstallments = $paid / $quota;
        $remainingInstallments = $balance / $quota;
        $status = $this->statusFromValues($balance, $dueDate, $today);

        return array(
            'principal' => $this->amount($loan, 'principal_amount'),
            'total' => $total,
            'paid' => $paid,
            'balance' => $balance,
            'quota' => $quota,
            'paid_installments' => $paidInstallments,
            'remaining_installments' => max(0, $remainingInstallments),
            'due_date' => $dueDate,
            'next_payment_date' => $this->nextPaymentDate($loan, $paidInstallments),
            'days_late' => $this->daysLate($loan, $today),
            'status' => $status,
            'recovery_status' => $this->recoveryStatus($loan, $today),
        );
    }

    public function schedule($loan)
    {
        $frequency = (int) $this->field($loan, 'frecuencia', 30);
        $periods = max(0, (float) $this->field($loan, 'time_periods', 0));

        if ($frequency === 1) {
            return array('frequency' => 1, 'total_installments' => $periods * 28, 'step' => '+1 day', 'days_per_installment' => 1);
        }
        if ($frequency === 7) {
            return array('frequency' => 7, 'total_installments' => $periods * 4, 'step' => '+1 week', 'days_per_installment' => 7);
        }
        if ($frequency === 15) {
            return array('frequency' => 15, 'total_installments' => $periods * 2, 'step' => '+2 week', 'days_per_installment' => 14);
        }

        return array('frequency' => 30, 'total_installments' => $periods, 'step' => '+4 week', 'days_per_installment' => 28);
    }

    public function nextPaymentDate($loan, $paidInstallments = null)
    {
        $explicit = $this->CI->date_service->parse($this->field($loan, 'fe_prox_pago'));
        if ($explicit > 0) {
            return $explicit;
        }

        $start = $this->CI->date_service->parse($this->field($loan, 'fecha_primer_cuota'));
        if ($start <= 0) {
            $start = $this->CI->date_service->parse($this->field($loan, 'loan_date'));
        }
        if ($start <= 0) {
            return 0;
        }

        $paidInstallments = $paidInstallments === null
            ? $this->amount($loan, 'total_amount_deposite') / max($this->amount($loan, 'casignada'), 0.01)
            : $paidInstallments;

        $steps = max(0, (int) floor($paidInstallments));
        $schedule = $this->schedule($loan);
        $date = $start;
        for ($i = 0; $i < $steps; $i++) {
            $date = strtotime($schedule['step'], $date);
        }

        return $date ?: 0;
    }

    public function daysLate($loan, $today = null)
    {
        $today = $today ?: $this->CI->date_service->today();
        $summaryDate = $this->nextPaymentDate($loan);
        $balance = max(0, $this->amount($loan, 'total_monto_pagar') - $this->amount($loan, 'total_amount_deposite'));
        if ($balance <= 0 || $summaryDate <= 0) {
            return 0;
        }

        $days = (int) floor(($today - $summaryDate) / 86400);
        return max(0, $days);
    }

    public function recoveryStatus($loan, $today = null)
    {
        $stored = trim((string) $this->field($loan, 'estado_recuperacion', ''));
        if ($stored !== '') {
            return $stored;
        }

        $daysLate = $this->daysLate($loan, $today);
        if ($daysLate <= 0) {
            return 'Normal';
        }
        if ($daysLate <= 30) {
            return 'Arreglo de pago';
        }
        if ($daysLate <= 90) {
            return 'Cobro Administrativo';
        }
        if ($daysLate <= 300) {
            return 'Cobro Extra Judicial';
        }
        return 'Saneado';
    }

    private function statusFromValues($balance, $dueDate, $today)
    {
        if ($balance <= 0) {
            return 'Cancelado';
        }
        if ($dueDate > 0 && $dueDate < $today) {
            return 'Vencido';
        }
        return 'Activo';
    }

    private function amount($row, $field)
    {
        return (float) str_replace(',', '', (string) $this->field($row, $field, 0));
    }

    private function field($row, $field, $default = '')
    {
        return is_object($row) && isset($row->$field) ? $row->$field : $default;
    }
}
