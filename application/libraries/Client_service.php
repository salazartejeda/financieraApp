<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Client_service
{
    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->database();
    }

    public function baseClient($clienteId)
    {
        return $this->CI->db
            ->where('customer_ID', (int) $clienteId)
            ->get('clientes');
    }

    public function loanRows($clienteId)
    {
        $clienteId = (int) $clienteId;
        return $this->CI->db->query("
            select loans.*,
                base.customer_ID as cliente_ID,
                base.customer_acc_no as cliente_acc_no,
                cst.customer_ID as customer_record_ID,
                cst.customer_name,
                cst.num_identificacion,
                cst.customer_acc_no,
                cst.ciclo,
                cst.asignado,
                cst.user_id
            from clientes base
            inner join customers cst on cst.num_identificacion = base.num_identificacion
            inner join loans on loans.customer_ID = cst.customer_ID
            where base.customer_ID = ?
            order by loans.loan_id desc
        ", array($clienteId));
    }

    public function paymentRows($clienteId)
    {
        $clienteId = (int) $clienteId;
        return $this->CI->db->query("
            select loan_payments.*,
                loans.ciclo,
                loans.loan_id,
                cst.customer_acc_no,
                users.codigo as gestor_codigo
            from clientes base
            inner join customers cst on cst.num_identificacion = base.num_identificacion
            inner join loans on loans.customer_ID = cst.customer_ID
            inner join loan_payments on loan_payments.loan_id = loans.loan_id
            left join users on users.user_id = loan_payments.user_id
            where base.customer_ID = ?
            and (loan_payments.nota_credi <> 'Y' or loan_payments.nota_credi is null)
            order by loan_payments.payment_id desc
        ", array($clienteId));
    }
}
