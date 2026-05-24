<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ploan extends MY_Controller
{
	public function index()
	{
		$this->manage();
	}

	public function manage()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$usr_ = 0;

		/////Validar Rango de Fecha
		

		if (!empty($_POST['loan_dates'])) {
			//$data['fil'] = $_POST['filtro'];
			$rango = " ";
			$flt = $_POST['filtro'];
			$dia = $_POST['semana_list'];
			$user = $_POST['usr_list'];
			$data['ges_pro'] = $user;
			if($flt == "fe_cancelacion"){
				$data['filt'] = "fecha";
				$data['valor'] = "fe";
			}else{
				$data['filt'] = "dia";
				$data['valor'] = $dia;
			}

			$date_range = $_POST['loan_dates'];
			$date_explode = explode('-', $date_range);
			$s_date = trim($date_explode[0]);

			$start_date = $this->global_lib->get_timestamp_from_date($s_date);
			$e_date = trim($date_explode[1]);

			$end_date = $this->global_lib->get_timestamp_from_date($e_date, 'end');

			$numdias = floor(($end_date - $start_date) / (60 * 60 * 24));


			$data['cantDia'] = $numdias;
			$data['primerdia'] = $s_date;
			$data['ultimodia'] = $e_date;

			if($_POST['usr_list'] > 0 && $flt == "fe_cancelacion"){
				$id_usr = $_POST['usr_list'];
				$usr_ = $id_usr;
				$rango = " and cst.asignado = $id_usr and fecha_vencimiento between $start_date and $end_date ";
			}else
				$rango = "and fecha_vencimiento between $start_date and $end_date ";

			if($_POST['usr_list'] > 0 && $flt == "dia_semana" && $dia != "0"){
				$id_usr = $_POST['usr_list'];
				$usr_ = $id_usr;
				$rango = " and cst.asignado = $id_usr and dia_pago = '$dia' ";
			}else{
				if($_POST['usr_list'] == 0 && $flt == "dia_semana" && $dia != "0"){					
					$rango = "and dia_pago = '$dia' ";
				}
				if($_POST['usr_list'] == 0 && $flt == "dia_semana" && $dia == "0"){					
					$rango = "";
				}

			}
				
			
			if($dia == "0" && $flt == "dia_semana"){	
				$_SESSION['msg'] = '<div class="alert alert-info alert-dismissable">
					<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
					No selecciono dia de la semana.Se cargo toda la lista de prestamos.
				</div>
				';
			}
			


			//$rango = " and loan_date between $start_date and $end_date ";
		} else {
			$rango = " ";
		}
		////Fin validar Rango de Fecha

		//select loans.id_entrega, loans.fe_aprobacion, loans.entry_date, loans.loan_date, loans.frecuencia, loans.total_monto_pagar, loans.total_amount_deposite, loans.casignada, cst.num_identificacion, cst.customer_ID, cst.ciclo, cst.customer_name, cst.direccion_neg, cst.customer_mobile, cst.act_economica from loans inner join customers cst on cst.customer_ID=loans.customer_ID where loan_type='personal' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) order by cst.customer_name asc;
		

		if ($this->session->userdata('user_type') != 'admin')
			$where = " $rango and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and ROUND(loans.total_monto_pagar) > ROUND(loans.total_amount_deposite) ";
		else
			$where = " $rango and loan_status = 'open' and ROUND(loans.total_monto_pagar) > ROUND(loans.total_amount_deposite) ";

		$data['usr_'] = $usr_;
		$data['lista'] =$this->Common_model->commonQuery("select u.user_id,u.nombres, u.apellidos, u.codigo from users as u");

		//$query = "select loans.*,cst.* from loans
				//inner join customers cst on cst.customer_ID=loans.customer_ID  
				//where loan_type='personal' $where 
				//order by cst.customer_name asc";

		$query = "select loans.total_cuotas, loans.dia_pago, loans.time_periods, loans.cobranza, loans.emi_amount, loans.penalty, loans.fecha_vencimiento, loans.principal_amount, 
		loans.interest_rate, loans.id_entrega,loans.fecha_primer_cuota, loans.fe_aprobacion,loans.fe_prox_pago, loans.entry_date, loans.loan_date, loans.frecuencia, loans.total_monto_pagar, 
		loans.total_amount_deposite,loans.cobranza, loans.casignada, loans.loan_id, loans.emi_type, cli.customer_ID as cliente_ID, cst.customer_ID as customer_record_ID, cst.num_identificacion, cst.customer_ID, cst.ciclo, 
		cst.customer_name, cst.direccion_neg, cst.customer_address, cst.departamento, cst.municipio, cst.customer_mobile, cst.act_economica, cst.asignado, cst.user_id, cst.fe_nacimiento, cst.estado_civil, cst.genero,
		promotor.codigo as promotor_codigo, gestor.codigo as gestor_codigo, entrega.codigo as entrega_codigo, rb.undeposite_penalty as last_undeposite_penalty
		from loans inner join customers cst on cst.customer_ID=loans.customer_ID 
		left join clientes cli on cli.num_identificacion = cst.num_identificacion
		left join users promotor on promotor.user_id = cst.user_id
		left join users gestor on gestor.user_id = cst.asignado
		left join users entrega on entrega.user_id = loans.id_entrega
		left join (
			select rblp.loan_id, rblp.undeposite_penalty
			from reducing_balance_loan_payments rblp
			inner join (
				select loan_id, max(rblp_id) as max_id
				from reducing_balance_loan_payments
				group by loan_id
			) last_rblp on last_rblp.max_id = rblp.rblp_id
		) rb on rb.loan_id = loans.loan_id
		where loan_type='personal' $where
		order by cst.customer_name asc";

		//Consulta Fechas
		$query2 = "SELECT id_feriado, fecha FROM feriado";
		
		
		//Cod temporal Para llenar campo dia_pago en tabla
		//$consulta = $this->Common_model->commonQuery($query);
		/*if ($consulta->num_rows() > 0) {
			foreach ($consulta->result() as $row) {
				$dia = mlx_get_lang(date('l', $row->loan_date));
				$nDato = array(
					'dia_pago' => $dia
				);

				$post_id = $this->Common_model->commonUpdate('loans', $nDato, 'loan_id', $row->loan_id);
			}
		}*/

		//fin cod temp
		$data['query'] = $this->Common_model->commonQuery($query);
		$data['query2'] = $this->Common_model->commonQuery($query2);
		$data['theme'] = $theme;

		$data['content'] = "$theme/ploan/manage";

		$data['page_title'] = 'Lista de Préstamos';

		$this->load->view("$theme/header", $data);
	}

	public function fiadores()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');

		//$this->output->cache(30);

		$data = $this->global_lib->uri_check();

		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		$usr_ = 0;

		/////Validar Rango de Fecha
		

		if (!empty($_POST['loan_dates'])) {
			//$data['fil'] = $_POST['filtro'];
			$rango = " ";
			$flt = $_POST['filtro'];
			$dia = $_POST['semana_list'];
			$user = $_POST['usr_list'];
			$data['ges_pro'] = $user;
			if($flt == "fe_cancelacion"){
				$data['filt'] = "fecha";
				$data['valor'] = "fe";
			}else{
				$data['filt'] = "dia";
				$data['valor'] = $dia;
			}

			$date_range = $_POST['loan_dates'];
			$date_explode = explode('-', $date_range);
			$s_date = trim($date_explode[0]);

			$start_date = $this->global_lib->get_timestamp_from_date($s_date);
			$e_date = trim($date_explode[1]);

			$end_date = $this->global_lib->get_timestamp_from_date($e_date, 'end');

			$numdias = floor(($end_date - $start_date) / (60 * 60 * 24));


			$data['cantDia'] = $numdias;
			$data['primerdia'] = $s_date;
			$data['ultimodia'] = $e_date;

			if($_POST['usr_list'] > 0 && $flt == "fe_cancelacion"){
				$id_usr = $_POST['usr_list'];
				$usr_ = $id_usr;
				$rango = " and cst.asignado = $id_usr and fecha_vencimiento between $start_date and $end_date ";
			}else
				$rango = "and fecha_vencimiento between $start_date and $end_date ";

			if($_POST['usr_list'] > 0 && $flt == "dia_semana" && $dia != "0"){
				$id_usr = $_POST['usr_list'];
				$usr_ = $id_usr;
				$rango = " and cst.asignado = $id_usr and dia_pago = '$dia' ";
			}else{
				if($_POST['usr_list'] == 0 && $flt == "dia_semana" && $dia != "0"){					
					$rango = "and dia_pago = '$dia' ";
				}
				if($_POST['usr_list'] == 0 && $flt == "dia_semana" && $dia == "0"){					
					$rango = "";
				}

			}
				
			
			if($dia == "0" && $flt == "dia_semana"){	
				$_SESSION['msg'] = '<div class="alert alert-info alert-dismissable">
					<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
					No selecciono dia de la semana.Se cargo toda la lista de prestamos.
				</div>
				';
			}
			


			//$rango = " and loan_date between $start_date and $end_date ";
		} else {
			$rango = " ";
		}
		////Fin validar Rango de Fecha

		//select loans.id_entrega, loans.fe_aprobacion, loans.entry_date, loans.loan_date, loans.frecuencia, loans.total_monto_pagar, loans.total_amount_deposite, loans.casignada, cst.num_identificacion, cst.customer_ID, cst.ciclo, cst.customer_name, cst.direccion_neg, cst.customer_mobile, cst.act_economica from loans inner join customers cst on cst.customer_ID=loans.customer_ID where loan_type='personal' and loan_status = 'open' and ROUND(total_monto_pagar) > ROUND(total_amount_deposite) order by cst.customer_name asc;
		

		if ($this->session->userdata('user_type') != 'admin')
			$where = " $rango and cst.asignado = " . $this->session->userdata('user_id') . " and loan_status = 'open' and ROUND(loans.total_monto_pagar) > ROUND(loans.total_amount_deposite) ";
		else
			$where = " $rango and loan_status = 'open' and ROUND(loans.total_monto_pagar) > ROUND(loans.total_amount_deposite) ";

		$data['usr_'] = $usr_;
		$data['lista'] =$this->Common_model->commonQuery("select u.user_id,u.nombres, u.apellidos, u.codigo from users as u");

		$query = "select cst.fiador, loans.total_cuotas, loans.dia_pago, loans.time_periods, loans.cobranza, loans.emi_amount, loans.penalty, loans.fecha_vencimiento, loans.principal_amount, 
		loans.interest_rate, loans.id_entrega, loans.fe_aprobacion, loans.entry_date, loans.loan_date, loans.frecuencia, loans.total_monto_pagar, 
		loans.total_amount_deposite, loans.casignada, loans.loan_id, loans.emi_type,  cst.num_identificacion, cst.customer_ID, cst.ciclo, 
		cst.customer_name, cst.direccion_neg, cst.customer_address, cst.departamento, cst.municipio, cst.customer_mobile, cst.act_economica, cst.asignado, cst.user_id, cst.fe_nacimiento, cst.estado_civil, cst.genero 
		from loans inner join customers cst on cst.customer_ID=loans.customer_ID 
		where cst.fiador !=0 and loan_type='personal' $where
		order by cst.customer_name asc";
		
		
		//Cod temporal Para llenar campo dia_pago en tabla
		//$consulta = $this->Common_model->commonQuery($query);
		/*if ($consulta->num_rows() > 0) {
			foreach ($consulta->result() as $row) {
				$dia = mlx_get_lang(date('l', $row->loan_date));
				$nDato = array(
					'dia_pago' => $dia
				);

				$post_id = $this->Common_model->commonUpdate('loans', $nDato, 'loan_id', $row->loan_id);
			}
		}*/

		//fin cod temp
		$data['query'] = $this->Common_model->commonQuery($query);
		$data['theme'] = $theme;

		$data['content'] = "$theme/ploan/fiadores";

		$data['page_title'] = 'Lista de Fiadores';

		$this->load->view("$theme/header", $data);
	}

	public function pagar_cuota()
	{
		if (!$this->isLogin()) {
			redirect('/logins', 'location');
		}

		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$this->load->library('login');
		$this->load->model('Common_model');
		$this->load->helper('text');

		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;

		$id_filtro_user = !empty($_POST['usuario_list']) ? trim($_POST['usuario_list']) : 0;
		$is_admin = $this->session->userdata('user_type') == 'admin';
		$user_id = (int) $this->session->userdata('user_id');
		$data['idusuario'] = $id_filtro_user;

		$where = " and cst.num_identificacion = '0' and loan_status = 'open' and ROUND(loans.total_monto_pagar) > ROUND(loans.total_amount_deposite) ";
		$data['mensaje'] = 'Busca cliente por: Nombre o cedula';

		if ($id_filtro_user !== 0 && $id_filtro_user !== '0') {
			$identificacion = $this->db->escape($id_filtro_user);
			$where = " and cst.num_identificacion = $identificacion and loan_status = 'open' and ROUND(loans.total_monto_pagar) > ROUND(loans.total_amount_deposite) ";
			$data['mensaje'] = '';
		}

		if (!$is_admin) {
			$where .= " and cst.asignado = $user_id ";
		}

		$query = "select loans.*, cst.*, cli.customer_ID as cliente_ID, gestor.codigo as gestor_codigo
			from loans
			inner join customers cst on cst.customer_ID = loans.customer_ID
			left join clientes cli on cli.num_identificacion = cst.num_identificacion
			left join users gestor on gestor.user_id = cst.asignado
			where loan_type = 'personal' $where
			order by cst.customer_name asc";

		$data['query'] = $this->Common_model->commonQuery($query);
		if ($id_filtro_user !== 0 && $id_filtro_user !== '0' && $data['query']->num_rows() == 0) {
			$data['mensaje'] = 'Este cliente no tiene prestamos activos.';
		}

		$where_user = $is_admin ? '' : " and cli.asignado = $user_id ";
		$data['usuarios_list'] = $this->Common_model->commonQuery("
			select cli.customer_ID, cli.num_identificacion, cli.customer_name, cli.customer_mobile
			from clientes cli
			where cli.num_identificacion is not null
				and cli.num_identificacion <> ''
				$where_user
				and exists (
					select 1
					from customers cst
					inner join loans l on l.customer_ID = cst.customer_ID
					where cst.num_identificacion = cli.num_identificacion
						and l.loan_type = 'personal'
						and l.loan_status = 'open'
						and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
				)
			order by cli.customer_name asc
		");

		$data['theme'] = $theme;
		$data['content'] = "$theme/ploan/pagar_cuota";
		$data['page_title'] = 'Pagar Cuota';
		$this->load->view("$theme/header", $data);
	}
	public function cancelaciones()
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

		/////Validar Rango de Fecha

		if (!empty($_POST['loan_dates'])) {
			$date_range = $_POST['loan_dates'];
			$date_explode = explode('-', $date_range);
			$s_date = trim($date_explode[0]);

			$start_date = $this->global_lib->get_timestamp_from_date($s_date);
			$e_date = trim($date_explode[1]);

			$end_date = $this->global_lib->get_timestamp_from_date($e_date, 'end');

			$numdias = floor(($end_date - $start_date) / (60 * 60 * 24));


			$data['cantDia'] = $numdias;
			$data['primerdia'] = $s_date;
			$data['ultimodia'] = $e_date;

			$rango = " and l.fecha_cancelacion between $start_date and $end_date ";
		} else {
			$mes_actual = date('n',time());
			$anio_actual = date('Y',time());			
			if($mes_actual < 10)
				$mes_actuaL = '0'.$mes_actual;
			else
				$mes_actuaL = $mes_actual;
		
			$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
			$star1 = $this->global_lib->get_timestamp_from_date($start_date);
			$rango = "and l.fecha_cancelacion >= $star1 ";
		}
		////Fin validar Rango de Fecha

		if ($this->session->userdata('user_type') != 'admin')
			$where = " $rango and cst.asignado = " . $this->session->userdata('user_id') . " and l.loan_status = 'open' and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";
		else
			$where = " $rango and l.loan_status = 'open' and ROUND(l.total_monto_pagar) <=  ROUND(l.total_amount_deposite) ";

		$query = "select l.time_periods, l.cobranza,
		l.loan_id, l.emi_amount, l.penalty, l.loan_date, l.frecuencia, l.principal_amount, l.interest_rate, l.total_amount_deposite, l.fecha_vencimiento, l.total_monto_pagar, l.casignada, l.total_cuotas,l.user_id, l.id_entrega,l.fe_aprobacion,l.entry_date,l.estado_recuperacion,
				cst.num_identificacion, cst.customer_acc_no, cst.ciclo,cst.fe_nacimiento,cst.estado_civil,cst.genero, cst.customer_name,cst.departamento,cst.municipio, cst.customer_mobile,  cst.direccion_neg,cst.customer_address, cst.act_economica,cst.asignado
		from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
		where l.loan_type='personal' $where 
		order by l.fecha_cancelacion asc";
		/*$query = "select l.*, cst.*		
		from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
		where loan_type='personal' $where 
		order by cst.customer_name asc";*/
		$data['query'] = $this->Common_model->commonQuery($query);

		$data['theme'] = $theme;

		$data['content'] = "$theme/ploan/cancelaciones";

		$data['page_title'] = 'Lista de Préstamos Cancelados';

		$this->load->view("$theme/header", $data);
	}

	public function desembolsado()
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

		/////Validar Rango de Fecha
		$usr_ = 0;

		if (!empty($_POST['loan_dates'])) {
			$date_range = $_POST['loan_dates'];	
			
			$date_explode = explode('-', $date_range);
			$s_date = trim($date_explode[0]);

			$start_date = $this->global_lib->get_timestamp_from_date($s_date, 'start');
			$e_date = trim($date_explode[1]);

			$end_date = $this->global_lib->get_timestamp_from_date($e_date, 'end');

			$numdias = floor(($end_date - $start_date) / (60 * 60 * 24));


			$data['cantDia'] = $numdias;
			$data['primerdia'] = $s_date;
			$data['ultimodia'] = $e_date;

			if($_POST['usr_list'] > 0){
				$id_usr = $_POST['usr_list'];
				$usr_ = $id_usr;
				//$rango = " and cst.asignado = $id_usr and ((l.fe_aprobacion >= $start_date) and (l.fe_aprobacion <= $end_date))";
				$rango = " and cst.asignado = $id_usr and l.fe_aprobacion between $start_date and $end_date ";
			}
			else
				//$rango = "and ((l.fe_aprobacion >= $start_date and l.fe_aprobacion <= $end_date))";
				$rango = "and l.fe_aprobacion between $start_date and $end_date ";

		} else {
			$rango = " ";
		}
		////Fin validar Rango de Fecha
		$data['usr_'] = $usr_;

		if ($this->session->userdata('user_type') != 'admin')
			$where = " $rango and cst.asignado = " . $this->session->userdata('user_id') . " and l.loan_status = 'open' ";
		else
			$where = " $rango and l.loan_status = 'open' ";
		
		$data['lista'] =$this->Common_model->commonQuery("select u.user_id, u.nombres, u.apellidos, u.codigo from users u");
		
		/*$query = "select l.loan_id,l.id_entrega, l.loan_date, l.fe_aprobacion, l.entry_date, l.fecha_vencimiento, l.fecha_cancelacion, l.frecuencia, l.time_periods, l.casignada, l.total_monto_pagar, l.total_amount_deposite, l.principal_amount, l.interest_rate, l.emi_type, l.penalty, l.emi_amount, cst.num_identificacion, cst.customer_ID, cst.ciclo, cst.customer_name, cst.customer_mobile, cst.user_id, cst.asignado 
				 from loans l inner join customers cst on cst.customer_ID=l.customer_ID
					where l.loan_type='personal' $where
				and round(l.total_monto_pagar) > round(l.total_amount_deposite) and cst.estado_cte = 'aprobado'";*/


		$query = "select l.tipo_prestamo,l.loan_id,l.id_entrega,l.total_cuotas, l.saldo_pendiente, l.loan_date, l.fe_aprobacion,fecha_primer_cuota, l.entry_date, l.fecha_vencimiento, l.fecha_cancelacion, l.frecuencia, l.time_periods, l.cobranza, l.casignada, l.total_monto_pagar, l.total_amount_deposite, l.principal_amount, l.interest_rate, l.emi_type, l.penalty, l.emi_amount, cst.num_identificacion, cst.customer_ID, cst.ciclo, cst.customer_name, cst.customer_mobile, cst.user_id, cst.asignado  
				from loans l inner join customers cst on cst.customer_ID=l.customer_ID  
				where round(l.total_monto_pagar) > round(l.total_amount_deposite) and l.loan_type='personal' $where  order by cst.customer_name asc";
		$data['query'] = $this->Common_model->commonQuery($query);

		$data['theme'] = $theme;

		$data['content'] = "$theme/ploan/desembolsado";

		$data['page_title'] = 'Lista de Préstamos Desembolsados';

		$this->load->view("$theme/header", $data);
	}

	public function ListaPpendiente($tipo = "")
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

		if ($this->session->userdata('user_type') != 'admin'){
			$where1 = " and cst.asignado = " . $this->session->userdata('user_id') . " ";			
			if ($tipo == "P")
				$where = " and l.loan_status = 'pendiente'";
			if ($tipo == "R")
				$where = " and l.loan_status = 'rechazado'";
		}else {
			$where1 = "";
			if ($tipo == "P")
				$where = " and l.loan_status = 'pendiente'";
			if ($tipo == "R")
				$where = " and l.loan_status = 'rechazado'";
		}

		$query = "select l.*,cst.* from loans as l
				inner join customers cst on cst.customer_ID=l.customer_ID  
				where l.loan_type='personal' $where $where1 
				order by cst.customer_name asc";
		$data['query'] = $this->Common_model->commonQuery($query);
		$data['Tlista'] = $tipo;

		$data['theme'] = $theme;

		$data['content'] = "$theme/ploan/manageNP";

		$data['page_title'] = 'Solicitudes de Préstamos';

		$this->load->view("$theme/header", $data);
	}

	public function add_new($c_id = NULL)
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

		if(isset($_GET["cid"]))
		{
			$data['id_ver'] = $_GET["cid"];
		}else{
			$data['id_ver'] = '';
		}

		if (isset($_POST['submit'])) {
			extract($_POST);
			if($saldo_pendiente > $principalAmt){
				$_SESSION['msg'] = '
								<div class="alert alert-error alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									
									El monto solicitado debe ser mayor que saldos pendientes.
								</div>
								';
					//redirect('/customer/manage','location');
					redirect('ploan/add_new/' . $this->EncryptClientId($customer_id), 'location');
			}else{
				$this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
				<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>', "</div>");


				$this->form_validation->set_rules('principalAmt', 'Principal Amount', 'trim|required');

				if ($this->form_validation->run() != FALSE) {
					extract($_POST, EXTR_OVERWRITE);

					foreach ($_POST as $k => $v) {
						${$k} = str_replace(',', '', $v);
					}


					$enc_cus_id = $customer_ID;
					$customer_ID = $this->DecryptClientId($customer_ID);
					if (empty($user_id) || $user_id == 0) {
						$_SESSION['msg'] = '<p class="error_msg">Sesión Expirada.</p>';
						$this->session->set_userdata('logged_in', false);
						$_SESSION['logged_in'] = false;
						redirect('/logins', 'location');
					}

					$customer_result = $this->Common_model->commonQuery("
					select * from customers where customers.customer_ID =  $customer_ID
					");
					$customer_row = $customer_result->row();

					$total_loans_of_customer = $this->Common_model->commonQuery("
					select * from customers 
					inner join loans loan on customers.customer_ID=loan.customer_ID  
					where customers.customer_ID =  $customer_ID
					");
					if ($total_loans_of_customer->num_rows() > 0) {
						//redirect('/ploan/manage','location');
					}

					$loanDate = $this->global_lib->get_timestamp_from_date($loanDate);
					$fecha_primer_cuota = $this->global_lib->get_timestamp_from_date($fecha_primer_cuota);
					$entry_time = time();

					if (isset($advance_emi) && $advance_emi == 'yes') {
						$total_amount_deposite = $emiAmt;
					} else {
						$total_amount_deposite = 0;
					}

					if ($emi_type == 'reducing_emi') {
						$interestAmtPerMonth = 0;
						$interestAmtPeryear = 0;
					}

					$total_monto_pagar = $totalAmt;

					$porcentaje_principal = ($principalAmt / $total_monto_pagar);
					$porcentaje_interes = $interestAmt / $total_monto_pagar;

					$porcentaje_seguro = ($fileCharge / $total_monto_pagar);
					$porcentaje_mv = $mvalor / $total_monto_pagar;

					//// Validar Fecha Vencimiento
					$dataFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
					
					//$cobranza = "Lunes a Viernes";
					$fr5 = $frecuencia_list;
					if ($fr5 == 1) {
						$fechapago = $fecha_primer_cuota;
						$fechapago = strtotime('-'.'1'.' days', $fechapago);
						if($cobranza == "Lunes a Viernes")
							$capagar = $timePeriods * 20;
						if($cobranza == "Lunes a Sabados")
							$capagar = $timePeriods * 24;
						if($cobranza == "Lunes a Domingo")
							$capagar = $timePeriods * 28;

						$sumarsemana = 1;					
						//$CantPagos = $timePeriods * 30;
						$CantPagos = $capagar;		
						//$ContadordiasPagos = 1;					
						//$fechaVEncimiento = $fecha_primer_cuota;
						$ContadordiasPagos = 0;					
						$fechaVEncimiento = $fechapago;
						for($s = 1; $ContadordiasPagos < $CantPagos; $s++){                      
							$fechapago = strtotime('+'.$sumarsemana.' days', $fechapago);
							$fer = 0;
							foreach ($dataFeriado->result() as $row2) {
								//A partir de fecha de proximo pago
								if($row2->fecha == $fechapago){
									$fer = 1;
								}

							} 
							if($fer == 0){
								$dia_val = mlx_get_lang(date('l', $fechapago));							
								if($cobranza == "Lunes a Viernes"){
									if($dia_val == 'Sabado' || $dia_val == 'Domingo'){
										
									}else{
										$ContadordiasPagos = $ContadordiasPagos + 1;
										$fechaVEncimiento = $fechapago;
									}
								}else if($cobranza == "Lunes a Sabados"){
									if($dia_val == 'Domingo'){                        
										
									}else{
										$ContadordiasPagos = $ContadordiasPagos + 1;
										$fechaVEncimiento = $fechapago;
									}
								}else if($cobranza == "Lunes a Domingo"){
										$ContadordiasPagos = $ContadordiasPagos + 1;
										$fechaVEncimiento = $fechapago;
									}
							}
								
						}
						$feVenc = $fechaVEncimiento;
						
					}else if ($fr5 == 7) {
						$sumarsemana = 1;
						$plazosuma = 'week';
						$sumar_periodo_vencimiento = ($timePeriods * 4) * $sumarsemana;
					}else if( $fr5 == 15 ){
						$sumarsemana = 2;
						$plazosuma = 'week';
						$sumar_periodo_vencimiento = ($timePeriods * 2) * $sumarsemana;
					}else {
						$sumarsemana = 4;
						$plazosuma = 'week';
						$sumar_periodo_vencimiento = ($timePeriods * 4);
					}
					
					if($fr5 == 1){
						$fecha_vence = $feVenc;

					}else{
						//$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $loanDate);
						$fechapagoCuota = strtotime('-'.$sumarsemana.' week', $fecha_primer_cuota);
						$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $fechapagoCuota);
					
					}
					
					//$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);

					/// Fin Validar Fecha Vencimiento				

					$datai = array(
						'loan_type' => 'personal',
						'customer_ID' => $customer_ID,
						'loan_date' => $loanDate,
						'principal_amount' => $principalAmt,
						'saldo_pendiente' => $saldo_pendiente,
						'file_charge' => $fileCharge,
						'penalty' => $penalty,
						'time_periods' => $timePeriods,
						'cobranza' => $cobranza,
						'interest_rate' => $interestRate,
						'emi_amount' => $emiAmt,
						'emi_type' => $emi_type,//por def
						'net_amount' => $netAmt,
						'comp_cheque_no' => $comp_cheque_no,
						'comp_bank_name' => $comp_bank_name,
						'party_bank_name' => $party_bank_name,
						'user_id' => $user_id,
						//'entry_date' => date('d/m/Y',time()),
						'entry_date' => $entry_time,
						//'total_amount_deposite' => $total_amount_deposite,
						'total_amount_deposite' => 0,
						'total_penalty_deposite' => 0,
						'total_penalty_undeposite' => 0,
						//'advanced_emi' => $advance_emi,	
						'interest_per_month' => $interestAmtPerMonth,
						'interest_per_year' => $interestAmtPeryear,
						'loan_mode' => $payment_mode,
						'frecuencia' => $frecuencia_list,
						'tipo_garantia' => $garantia_list,
						'tipo_garantia' => $garantia_list,
						'asms' => $asms_list,
						'accredit' => $accredit_list,
						'observaciones' => $observaciones,
						'casignada' => $casignada,
						'mvalor' => $mvalor,
						//'tipo_prestamo' => $tipo_prestamo,

						//'loan_status' => 'open'
						'loan_status' => 'pendiente',
						'total_monto_pagar' => $total_monto_pagar,
						'porcentaje_principal' => $porcentaje_principal,
						'porcentaje_interes' => $porcentaje_interes,
						'fecha_primer_cuota' => $fecha_primer_cuota,
						'fecha_vencimiento' => $fecha_vence,
						'porcentaje_seguro' => $porcentaje_seguro,
						'porcentaje_mv' => $porcentaje_mv,
					);

					$loan_id = $this->Common_model->commonInsert('loans', $datai);


					/*
					if($payment_mode == 'cash')
					{
						$dataii = array( 
									'bb_mode' => 'withdrawl',	
									'branch' => $user_id,	
									'transaction_mode' => 'cheque',	
									'account_no' => $customer_row->customer_acc_no,	
									'cheque_no' => $comp_cheque_no,	
									'pay_date' => $loanDate,	
									'amount' => $principalAmt,	
									'bank_name' => $comp_bank_name,	
									'remarks' => 'Préstamo Otorgado, No. Préstamo: '.$customer_row->customer_acc_no,
									'entry_date' => $entry_time,
									'user_id' => $user_id,
									'loan_id' =>$loan_id,
									'trans_id' =>0,
									);
					
						$this->Common_model->commonInsert('bank_book',$dataii);
					}
					else if($payment_mode == 'cheque')
					{
						$dataii = array( 
									'bb_mode' => 'withdrawl',	
									'branch' => $user_id,	
									'transaction_mode' => 'cheque',	
									'account_no' => $customer_row->customer_acc_no,	
									'cheque_no' => $comp_cheque_no,	
									'pay_date' => $loanDate,	
									'amount' => $netAmt,	
									'bank_name' => $comp_bank_name,	
									'remarks' => 'Personal Loan Given to Account No. '.$customer_row->customer_acc_no,
									'entry_date' => $entry_time,
									'user_id' => $user_id,
									'loan_id' =>$loan_id,
									'trans_id' =>0,
									);
					
						$this->Common_model->commonInsert('bank_book',$dataii);
					}
					
					if($payment_mode == 'cash')
					{	
						
					$datai = array( 
								'loan_id' => $loan_id,
								'payment_in' => round(($principalAmt*$fileCharge)/100),
								'payment_out' => 0,
								'payment_log' => 'Cargo por Seguro Recibido, Préstamo No. '.$customer_row->customer_acc_no,
								'payment_date' => $entry_time,
								'trans_type' => 'ploan',
								'transaction' => 'file_charge',
								'user_id' => $user_id
						);
						$this->Common_model->commonInsert('capital_account',$datai);
					}
						if($emi_type == 'reducing_emi')
						{
							
							$beginning_outstanding = 0;
							$interest_payment = 0;
							$principal_payment = 0;
							$pre_payment = 0;
							$end_month_outstanding = $principalAmt;
							
							$datai = array( 
							'customer_id' => $customer_ID,	
							'loan_id' => $loan_id,	
							'emi_amount' => $emiAmt,	
							'deposit_amount' => 0,
							'beginning_outstanding' => $beginning_outstanding,
							'interest_payment' => $interest_payment,
							'principal_payment' => $principal_payment,
							'pre_payment' => $pre_payment,
							'end_month_outstanding' => $end_month_outstanding,
							'penalty_amount' => 0,
							'penalty_deposited' => 0,
							'undeposite_penalty' => 0,
							'undeposite_penalty_deposited' => 0,
							'due_date' => $loanDate,
							'payment_date' => $entry_time ,
							'user_id' => $user_id,
							'entry_date' => $entry_time,
							'payment_mode' => $payment_mode,
							'advanced_emi' => 'no'
							);
							$this->Common_model->commonInsert('reducing_balance_loan_payments',$datai);
						}
					/*	
					}
					*/
					/*	$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									Préstamo Agregado con Éxito.
								</div>
								';*/
				if($this->session->userdata('sbm_ResCom') == 'Y'){

					$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								Se agrega a lista pendiente de aprobacion.
							</div>
							';
						redirect('/ploan/ListaPpendiente/P', 'location');
					}else{
						$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								Solicitud agregada a lista pendiente de aprobacion.
							</div>
							';
						redirect('/ploan/ListaPpendiente/P', 'location');
					}
					//redirect('/ploan/manage','location');
					//redirect('/report/welcome_letter/'.$enc_cus_id,'location');	

				} else
					redirect('/main', 'location');
				
			 }
		}

		if ($c_id == NULL) {
			redirect('/ploan/manage', 'location');
		}
		$dec_c_id = $this->DecryptClientId($c_id);
		$total_loans_of_customer = $this->Common_model->commonQuery("
				select * from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				where customers.customer_ID =  $dec_c_id
				");
		if ($total_loans_of_customer->num_rows() > 0) {
			//redirect('/customer/view/'.$c_id);
			//redirect('/ploan/manage','location');
		}
		
		$data['theme'] = $theme;
		$customer_row = $this->Common_model->commonQuery("
			select * from customers where customer_ID = $dec_c_id");
		if ($customer_row->num_rows() > 0) {
			$c_row = $data['customer_detail'] = $customer_row->row();

			//Validcion Prestamo Vigente Y NC
			$query_prestamoVigente = $this->Common_model->commonQuery("
			SELECT * FROM customers as c INNER JOIN loans as l on c.customer_ID = l.customer_ID  WHERE c.num_identificacion = '".$c_row->num_identificacion."' and l.loan_status='open' ORDER BY l.loan_id DESC limit 1");
			if($query_prestamoVigente->num_rows() > 0){
				$data['prestamoVigente'] = $query_prestamoVigente->row();
			}
			//Fin validacion

			if ($c_row->user_id != $this->session->userdata('user_id') &&$this->session->userdata('user_type') != 'admin') {
				redirect('/ploan/manage', 'location');
			}
		}
		$data['content'] = "$theme/ploan/add_new";
		$data['customer_ID'] = $c_id;

		$data['page_title'] = 'Add New Personal Loan';

		$this->load->view("$theme/header", $data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}

	public function calculadora($c_id = NULL)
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

		if(isset($_GET["cid"]))
		{
			$data['id_ver'] = $_GET["cid"];
		}else{
			$data['id_ver'] = '';
		}

		if (isset($_POST['submit'])) {
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
			<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>', "</div>");


			$this->form_validation->set_rules('principalAmt', 'Principal Amount', 'trim|required');

			if ($this->form_validation->run() != FALSE) {
				extract($_POST, EXTR_OVERWRITE);

				foreach ($_POST as $k => $v) {
					${$k} = str_replace(',', '', $v);
				}


				$enc_cus_id = $customer_ID;
				$customer_ID = $this->DecryptClientId($customer_ID);
				if (empty($user_id) || $user_id == 0) {
					$_SESSION['msg'] = '<p class="error_msg">Sesión Expirada.</p>';
					$this->session->set_userdata('logged_in', false);
					$_SESSION['logged_in'] = false;
					redirect('/logins', 'location');
				}

				$customer_result = $this->Common_model->commonQuery("
				select * from customers where customers.customer_ID =  $customer_ID
				");
				$customer_row = $customer_result->row();

				$total_loans_of_customer = $this->Common_model->commonQuery("
				select * from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				where customers.customer_ID =  $customer_ID
				");
				if ($total_loans_of_customer->num_rows() > 0) {
					//redirect('/ploan/manage','location');
				}

				$loanDate = $this->global_lib->get_timestamp_from_date($loanDate);
				$fecha_primer_cuota = $this->global_lib->get_timestamp_from_date($fecha_primer_cuota);
				$entry_time = time();

				if (isset($advance_emi) && $advance_emi == 'yes') {
					$total_amount_deposite = $emiAmt;
				} else {
					$total_amount_deposite = 0;
				}

				if ($emi_type == 'reducing_emi') {
					$interestAmtPerMonth = 0;
					$interestAmtPeryear = 0;
				}

				$total_monto_pagar = $totalAmt;

				$porcentaje_principal = ($principalAmt / $total_monto_pagar);
				$porcentaje_interes = $interestAmt / $total_monto_pagar;

				$porcentaje_seguro = ($fileCharge / $total_monto_pagar);
				$porcentaje_mv = $mvalor / $total_monto_pagar;

				//// Validar Fecha Vencimiento
				$fr5 = $frecuencia_list;
				if ($fr5 == 7) {
					$sumarsemana = 1;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 4) * $sumarsemana;
				}else if( $fr5 == 15 ){
					$sumarsemana = 2;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 2) * $sumarsemana;
				}else {
					$sumarsemana = 4;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 4);
				}

				//} else ($fr5 == 15) {

					//$sumarsemana = 1;
					//$plazosuma = 'week';
					//$sumar_periodo_vencimiento = ($timePeriods * 2) * $sumarsemana;
				//} else {
					//$sumarsemana = 4;
					//$plazosuma = 'week';
					//$sumar_periodo_vencimiento = ($timePeriods * 4);
				//}


				$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $loanDate);
				//$mfecha_vence = $myHelpers->global_lib->get_default_date("", $fecha_vence);

				/// Fin Validar Fecha Vencimiento

				$datai = array(
					'loan_type' => 'personal',
					'customer_ID' => $customer_ID,
					'loan_date' => $loanDate,
					'principal_amount' => $principalAmt,
					'file_charge' => $fileCharge,
					'penalty' => $penalty,
					'time_periods' => $timePeriods,
					'cobranza' => $cobranza,
					'interest_rate' => $interestRate,
					'emi_amount' => $emiAmt,
					'emi_type' => $emi_type,//por def
					'net_amount' => $netAmt,
					'comp_cheque_no' => $comp_cheque_no,
					'comp_bank_name' => $comp_bank_name,
					'party_bank_name' => $party_bank_name,
					'user_id' => $user_id,
					//'entry_date' => date('d/m/Y',time()),
					'entry_date' => $entry_time,
					//'total_amount_deposite' => $total_amount_deposite,
					'total_amount_deposite' => 0,
					'total_penalty_deposite' => 0,
					'total_penalty_undeposite' => 0,
					//'advanced_emi' => $advance_emi,	
					'interest_per_month' => $interestAmtPerMonth,
					'interest_per_year' => $interestAmtPeryear,
					'loan_mode' => $payment_mode,
					'frecuencia' => $frecuencia_list,
					'tipo_garantia' => $garantia_list,
					'tipo_garantia' => $garantia_list,
					'asms' => $asms_list,
					'accredit' => $accredit_list,
					'observaciones' => $observaciones,
					'casignada' => $casignada,
					'mvalor' => $mvalor,

					//'loan_status' => 'open'
					'loan_status' => 'pendiente',
					'total_monto_pagar' => $total_monto_pagar,
					'porcentaje_principal' => $porcentaje_principal,
					'porcentaje_interes' => $porcentaje_interes,
					'fecha_primer_cuota' => $fecha_primer_cuota,
					'fecha_vencimiento' => $fecha_vence,
					'porcentaje_seguro' => $porcentaje_seguro,
					'porcentaje_mv' => $porcentaje_mv,
				);

				$loan_id = $this->Common_model->commonInsert('loans', $datai);
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
							<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
							Solicitud agregada a lista pendiente de aprobacion.
						</div>
						';
				redirect('/ploan/ListaPpendiente/P', 'location');	

			} else
				redirect('/main', 'location');
		}

		if ($c_id == NULL) {
			//redirect('/ploan/manage', 'location');
		}
		$dec_c_id = $this->DecryptClientId($c_id);
		$total_loans_of_customer = $this->Common_model->commonQuery("
				select * from customers 
				inner join loans loan on customers.customer_ID=loan.customer_ID  
				where customers.customer_ID =  $dec_c_id
				");
		if ($total_loans_of_customer->num_rows() > 0) {
			//redirect('/customer/view/'.$c_id);
			//redirect('/ploan/manage','location');
		}

		$data['theme'] = $theme;
		$customer_row = $this->Common_model->commonQuery("
			select * from customers where customer_ID = $dec_c_id");
		if ($customer_row->num_rows() > 0) {
			$c_row = $data['customer_detail'] = $customer_row->row();
			if (
				$c_row->user_id != $this->session->userdata('user_id') &&
				$this->session->userdata('user_type') != 'admin'
			) {
				//redirect('/ploan/manage', 'location');
			}
		}
		$data['content'] = "$theme/ploan/calculadora";
		$data['customer_ID'] = $c_id;

		$data['page_title'] = 'Calculadora';

		$this->load->view("$theme/header", $data);
		//$data['sidebar'] = 'sidebar-left';		

		
	}

	public function edit($l_id = NULL, $c_id = NULL)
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
		if(isset($_GET["cid"]))
		{
			$data['id_ver'] = $_GET["cid"];
		}else{
			$data['id_ver'] = '';
		}


		if (isset($_POST['submit'])) {
			
			//datos igual q add
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
			<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>', "</div>");


			$this->form_validation->set_rules('principalAmt', 'Principal Amount', 'trim|required');

			if ($this->form_validation->run() != FALSE) {
				extract($_POST, EXTR_OVERWRITE);

				foreach ($_POST as $k => $v) {
					${$k} = str_replace(',', '', $v);
				}


				$enc_cus_id = $customer_ID;
				$customer_ID = $this->DecryptClientId($customer_ID);
				//$lo_id = $this->DecryptClientId($l_id);
				if (empty($user_id) || $user_id == 0) {
					$_SESSION['msg'] = '<p class="error_msg">Sesión Expirada.</p>';
					$this->session->set_userdata('logged_in', false);
					$_SESSION['logged_in'] = false;
					redirect('/logins', 'location');
				}


				$loanDate = $this->global_lib->get_timestamp_from_date($loanDate);
				$fecha_primer_cuota = $this->global_lib->get_timestamp_from_date($fecha_primer_cuota);
				$entry_time = time();

				if (isset($advance_emi) && $advance_emi == 'yes') {
					$total_amount_deposite = $emiAmt;
				} else {
					$total_amount_deposite = 0;
				}

				if ($emi_type == 'reducing_emi') {
					$interestAmtPerMonth = 0;
					$interestAmtPeryear = 0;
				}
				//// Validar Fecha Vencimiento
				$dataFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
				
				$fr5 = $frecuencia_list;
				if ($fr5 == 1) {
					$fechapago = $fecha_primer_cuota;
					$fechapago = strtotime('-'.'1'.' days', $fechapago);
					if($cobranza == "Lunes a Viernes")
						$capagar = $timePeriods * 20;
					if($cobranza == "Lunes a Sabados")
						$capagar = $timePeriods * 24;
					if($cobranza == "Lunes a Domingo")
						$capagar = $timePeriods * 28;
					//$cobranza = "Lunes a Viernes";
					$sumarsemana = 1;					
					$CantPagos = $capagar;					
					$ContadordiasPagos = 0;					
					$fechaVEncimiento = $fechapago;
                    for($s = 1; $ContadordiasPagos < $CantPagos; $s++){                      
						$fechapago = strtotime('+'.$sumarsemana.' days', $fechapago);
						$fer = 0;
						foreach ($dataFeriado->result() as $row2) {
							//A partir de fecha de proximo pago
							if($row2->fecha == $fechapago){
								$fer = 1;
							}

						} 
						if($fer == 0){
							$dia_val = mlx_get_lang(date('l', $fechapago));
							
							if($cobranza == "Lunes a Viernes"){
								if($dia_val == 'Sabado' || $dia_val == 'Domingo'){
									
								}else{
									$ContadordiasPagos = $ContadordiasPagos + 1;
									$fechaVEncimiento = $fechapago;
								}
							}else if($cobranza == "Lunes a Sabados"){
								if($dia_val == 'Domingo'){                        
									
								}else{
									$ContadordiasPagos = $ContadordiasPagos + 1;
									$fechaVEncimiento = $fechapago;
								}
							}else if($cobranza == "Lunes a Domingo"){
									$ContadordiasPagos = $ContadordiasPagos + 1;
									$fechaVEncimiento = $fechapago;
								}
						}
							
					}
					$feVenc = $fechaVEncimiento;
				} else if ($fr5 == 7) {
					$sumarsemana = 1;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 4) * $sumarsemana;
				} else if ($fr5 == 15) {
					$sumarsemana = 2;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 2) * $sumarsemana;
				} else {
					$sumarsemana = 4;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 4);
				}
				if($fr5 == 1){
					$fecha_vence = $feVenc;
				}else{
					//$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $fecha_primer_cuota);
					$fechapagoCuota = strtotime('-'.$sumarsemana.' week', $fecha_primer_cuota);
					$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $fechapagoCuota);
				
				}		

				/// Fin Validar Fecha Vencimiento
				//$total_monto_pagar = ($timePeriods * $interestAmtPerMonth) + $principalAmt;
				$total_monto_pagar = $totalAmt;

				$porcentaje_principal = ($principalAmt / $total_monto_pagar);
				$porcentaje_interes = $interestAmt / $total_monto_pagar;
				//cod para editar
				$porcentaje_seguro = ($fileCharge / $total_monto_pagar);
				$porcentaje_mv = $mvalor / $total_monto_pagar;
				$datai = array(					
					'loan_type' => 'personal',
					//'customer_ID' => $customer_ID,
					'loan_date' => $loanDate,
					'principal_amount' => $principalAmt,
					'file_charge' => $fileCharge,
					'penalty' => $penalty,
					'time_periods' => $timePeriods,
					'cobranza' => $cobranza,
					'interest_rate' => $interestRate,
					'emi_amount' => $emiAmt,
					'emi_type' => $emi_type,//por def
					'net_amount' => $netAmt,
					'comp_cheque_no' => $comp_cheque_no,
					'comp_bank_name' => $comp_bank_name,
					'party_bank_name' => $party_bank_name,
					'user_id' => $user_id,
					//'entry_date' => date('d/m/Y',time()),
					'entry_date' => $entry_time,
					//'total_amount_deposite' => $total_amount_deposite,
				//	'total_amount_deposite' => 0,
				//	'total_penalty_deposite' => 0,
				//	'total_penalty_undeposite' => 0,
					//'advanced_emi' => $advance_emi,	
					'interest_per_month' => $interestAmtPerMonth,
					'interest_per_year' => $interestAmtPeryear,
					'loan_mode' => $payment_mode,
					'frecuencia' => $frecuencia_list,
					'tipo_garantia' => $garantia_list,
					'asms' => $asms_list,
					'accredit' => $accredit_list,
					'observaciones' => $observaciones,
					'casignada' => $casignada,
					'mvalor' => $mvalor,

					//'loan_status' => 'open'
				//	'loan_status' => 'pendiente',
					'total_monto_pagar' => $total_monto_pagar,
					'porcentaje_principal' => $porcentaje_principal,
					'porcentaje_interes' => $porcentaje_interes,
					'fecha_primer_cuota' => $fecha_primer_cuota,
					'fecha_vencimiento' => $fecha_vence,
					
					'porcentaje_seguro' => $porcentaje_seguro,
					'porcentaje_mv' => $porcentaje_mv
				);
				//fin cod


				$post_id = $this->Common_model->commonUpdate('loans', $datai, 'loan_id', $l_id);

				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" >
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								Se actualizo condiciones de prestamo
						  </div>
							';
				redirect('/ploan/manage', 'location');
				//redirect('/ploan/ListaPpendiente/P', 'location');
				//redirect('/main', 'location');
			} else
				redirect('/main', 'location');
		}
		if ($c_id == NULL && $l_id == NULL) {
			redirect('/ploan/manage', 'location');
		}
		$dec_c_id = $this->DecryptClientId($c_id);

		$customer_row = $this->Common_model->commonQuery("
			select * from customers where customer_ID = $dec_c_id");
		if ($customer_row->num_rows() > 0) {
			$c_row = $data['customer_detail'] = $customer_row->row();
			if (
				$c_row->user_id != $this->session->userdata('user_id') &&
				$this->session->userdata('user_type') != 'admin'
			) {
				redirect('/ploan/manage', 'location');
			}
		}	


		$data['loan_id'] = $l_id;
		$data['theme'] = $theme;
		$data['customers'] = $this->Common_model->commonQuery("select * from customers ");
		$data['content'] = "$theme/ploan/editLoans";

		$data['page_title'] = 'Editar condiciones de prestamo';

		$this->load->view("$theme/header", $data);
	}

	public function editAprobados($l_id = NULL, $c_id = NULL)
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
		if(isset($_GET["cid"]))
		{
			$data['id_ver'] = $_GET["cid"];
		}else{
			$data['id_ver'] = '';
		}


		if (isset($_POST['submit'])) {
			
			//datos igual q add
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
			<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>', "</div>");


			$this->form_validation->set_rules('principalAmt', 'Principal Amount', 'trim|required');

			if ($this->form_validation->run() != FALSE) {
				extract($_POST, EXTR_OVERWRITE);

				foreach ($_POST as $k => $v) {
					${$k} = str_replace(',', '', $v);
				}

				


				$enc_cus_id = $customer_ID;
				$customer_ID = $this->DecryptClientId($customer_ID);
				//$lo_id = $this->DecryptClientId($l_id);
				if (empty($user_id) || $user_id == 0) {
					$_SESSION['msg'] = '<p class="error_msg">Sesión Expirada.</p>';
					$this->session->set_userdata('logged_in', false);
					$_SESSION['logged_in'] = false;
					redirect('/logins', 'location');
				}


				$loanDate = $this->global_lib->get_timestamp_from_date($loanDate);
				$fecha_primer_cuota = $this->global_lib->get_timestamp_from_date($fecha_primer_cuota);
				$entry_time = time();

				if (isset($advance_emi) && $advance_emi == 'yes') {
					$total_amount_deposite = $emiAmt;
				} else {
					$total_amount_deposite = 0;
				}

				if ($emi_type == 'reducing_emi') {
					$interestAmtPerMonth = 0;
					$interestAmtPeryear = 0;
				}
				//// Validar Fecha Vencimiento
				$dataFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
				
				$fr5 = $frecuencia_list;
				if ($fr5 == 1) {
					$fechapago = $fecha_primer_cuota;
					$fechapago = strtotime('-'.'1'.' days', $fechapago);
					if($cobranza == "Lunes a Viernes")
						$capagar = $timePeriods * 20;
					if($cobranza == "Lunes a Sabados")
						$capagar = $timePeriods * 24;
					if($cobranza == "Lunes a Domingo")
						$capagar = $timePeriods * 28;
					//$cobranza = "Lunes a Viernes";
					$sumarsemana = 1;					
					$CantPagos = $capagar;					
					$ContadordiasPagos = 0;					
					$fechaVEncimiento = $fechapago;
                    for($s = 1; $ContadordiasPagos < $CantPagos; $s++){                      
						$fechapago = strtotime('+'.$sumarsemana.' days', $fechapago);
						$fer = 0;
						foreach ($dataFeriado->result() as $row2) {
							//A partir de fecha de proximo pago
							if($row2->fecha == $fechapago){
								$fer = 1;
							}

						} 
						if($fer == 0){
							$dia_val = mlx_get_lang(date('l', $fechapago));
							
							if($cobranza == "Lunes a Viernes"){
								if($dia_val == 'Sabado' || $dia_val == 'Domingo'){
									
								}else{
									$ContadordiasPagos = $ContadordiasPagos + 1;
									$fechaVEncimiento = $fechapago;
								}
							}else if($cobranza == "Lunes a Sabados"){
								if($dia_val == 'Domingo'){                        
									
								}else{
									$ContadordiasPagos = $ContadordiasPagos + 1;
									$fechaVEncimiento = $fechapago;
								}
							}else if($cobranza == "Lunes a Domingo"){
									$ContadordiasPagos = $ContadordiasPagos + 1;
									$fechaVEncimiento = $fechapago;
								}
						}
							
					}
					$feVenc = $fechaVEncimiento;
				} else if ($fr5 == 7) {
					$sumarsemana = 1;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 4) * $sumarsemana;
				} else if ($fr5 == 15) {
					$sumarsemana = 2;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 2) * $sumarsemana;
				} else {
					$sumarsemana = 4;
					$plazosuma = 'week';
					$sumar_periodo_vencimiento = ($timePeriods * 4);
				}


				$ValorLoan_Date =  strtotime('-' . $sumarsemana . ' ' . $plazosuma, $fecha_primer_cuota);//LoanDate guarda 1 periodo antes de la primer cuota


				if($fr5 == 1){
					$fecha_vence = $feVenc;
				}else{
					//$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $fecha_primer_cuota);
					//$fechapagoCuota = strtotime('-'.$sumarsemana.' week', $fecha_primer_cuota);
					$fecha_vence = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $ValorLoan_Date);
				
				}		

				/// Fin Validar Fecha Vencimiento
				//$total_monto_pagar = ($timePeriods * $interestAmtPerMonth) + $principalAmt;
				$diaSemana = mlx_get_lang(date('l', $fecha_primer_cuota));
				$total_monto_pagar = $totalAmt;

				$porcentaje_principal = ($principalAmt / $total_monto_pagar);
				$porcentaje_interes = $interestAmt / $total_monto_pagar;
				//cod para editar
				$porcentaje_seguro = ($fileCharge / $total_monto_pagar);
				$porcentaje_mv = $mvalor / $total_monto_pagar;
				$datai = array(					
					'loan_type' => 'personal',
					//'customer_ID' => $customer_ID,
					//'loan_date' => $loanDate,
					'loan_date' => $ValorLoan_Date,
					'principal_amount' => $principalAmt,
					'file_charge' => $fileCharge,
					'penalty' => $penalty,
					'time_periods' => $timePeriods,
					'cobranza' => $cobranza,
					'interest_rate' => $interestRate,
					'emi_amount' => $emiAmt,
					'emi_type' => $emi_type,//por def
					'net_amount' => $netAmt,
					'comp_cheque_no' => $comp_cheque_no,
					'comp_bank_name' => $comp_bank_name,
					'party_bank_name' => $party_bank_name,
					'user_id' => $user_id,
					//'entry_date' => date('d/m/Y',time()),
					'entry_date' => $entry_time,
					//'total_amount_deposite' => $total_amount_deposite,
				//	'total_amount_deposite' => 0,
				//	'total_penalty_deposite' => 0,
				//	'total_penalty_undeposite' => 0,
					//'advanced_emi' => $advance_emi,	
					'interest_per_month' => $interestAmtPerMonth,
					'interest_per_year' => $interestAmtPeryear,
					'loan_mode' => $payment_mode,
					'frecuencia' => $frecuencia_list,
					'tipo_garantia' => $garantia_list,
					'asms' => $asms_list,
					'accredit' => $accredit_list,
					'observaciones' => $observaciones,
					'casignada' => $casignada,
					'mvalor' => $mvalor,
					'dia_pago' => $diaSemana,

					//'loan_status' => 'open'
				//	'loan_status' => 'pendiente',
					'total_monto_pagar' => $total_monto_pagar,
					'porcentaje_principal' => $porcentaje_principal,
					'porcentaje_interes' => $porcentaje_interes,
					'fecha_primer_cuota' => $fecha_primer_cuota,
					'fecha_vencimiento' => $fecha_vence,
					
					'porcentaje_seguro' => $porcentaje_seguro,
					'porcentaje_mv' => $porcentaje_mv
				);
				//fin cod

			//	$id_Loan = $this->DecryptClientId($l_id);
				$id_Loan = $l_id;
				$queryLoan = $this->Common_model->commonQuery("select * from loans where loan_id = $id_Loan");
				if(isset($queryLoan) && $queryLoan->num_rows() > 0) {
					$rowLoan = $queryLoan->row();
				}
				$comentariosPres = 'Préstamo Editado por:'.$this->session->userdata('user_name').' Id:'.$this->session->userdata('user_id').
				' Monto Anterior: '.$rowLoan->principal_amount.
				' Monto Actual: '.$principalAmt.
				' time_periods Anterior: '.$rowLoan->time_periods.
				' time_periods Actual: '.$timePeriods.
				' interest_rate Anterior: '.$rowLoan->interest_rate.
				' interest_rate Actual: '.$interestRate.
				' cobranza Anterior: '.$rowLoan->cobranza.
				' cobranza Actual: '.$cobranza.
				' frecuencia Anterior: '.$rowLoan->frecuencia.
				' frecuencia actual: '.$frecuencia_list.
				' casignada anterior: '.$rowLoan->casignada.
				' casignada actual: '.$casignada.
				' mvalor anterior: '.$rowLoan->mvalor.
				' mvalor actual: '.$mvalor.
				' total_monto_pagar anterior: '.$rowLoan->total_monto_pagar.
				' total_monto_pagar actual: '.$total_monto_pagar.
				' file_charge anterior: '.$rowLoan->file_charge.
				' file_charge actual: '.$fileCharge.
				' penalty anterior: '.$rowLoan->penalty.
				' penalty actual: '.$penalty.
				' Id Loan: '.$id_Loan.'Fecha Pri. Cuota Ant.: '.$this->global_lib->get_default_date('', $rowLoan->fecha_primer_cuota).' Fecha Pri. Cuota Actual:'.$this->global_lib->get_default_date('', $fecha_primer_cuota);

				$dataii = array(
					'bb_mode' => 'Registro de Cambios',
					'branch' => $user_id,
					'transaction_mode' => 'Cambios',
					'account_no' => $id_Loan,
					'cheque_no' => $id_Loan,
					'pay_date' => $entry_time,
					'amount' => $principalAmt,
					'bank_name' => "Prestamo Editado",
					'remarks' => $comentariosPres,
					'entry_date' => $entry_time,
					'user_id' => $user_id,
					'loan_id' => $id_Loan,
					'trans_id' => 0,
				);

				$this->Common_model->commonInsert('bank_book', $dataii);


				$post_id = $this->Common_model->commonUpdate('loans', $datai, 'loan_id', $l_id);



				$_SESSION['msg'] = '
							<div class="alert alert-success alert-dismissable" >
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								Se actualizo condiciones de prestamo
						  </div>
							';
				redirect('/ploan/manage', 'location');
				//redirect('/ploan/ListaPpendiente/P', 'location');
				//redirect('/main', 'location');
			} else
				redirect('/main', 'location');
		}
		if ($c_id == NULL && $l_id == NULL) {
			redirect('/ploan/manage', 'location');
		}
		$dec_c_id = $this->DecryptClientId($c_id);

		$customer_row = $this->Common_model->commonQuery("
			select * from customers where customer_ID = $dec_c_id");
		if ($customer_row->num_rows() > 0) {
			$c_row = $data['customer_detail'] = $customer_row->row();
			if (
				$c_row->user_id != $this->session->userdata('user_id') &&
				$this->session->userdata('user_type') != 'admin'
			) {
				redirect('/ploan/manage', 'location');
			}
		}	


		$data['loan_id'] = $l_id;
		$data['theme'] = $theme;
		$data['customers'] = $this->Common_model->commonQuery("select * from customers ");
		$data['content'] = "$theme/ploan/editAprobados";

		$data['page_title'] = 'Editar condiciones de prestamo';

		$this->load->view("$theme/header", $data);
	}

	public function invoice($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_id = $decId");
		
		$data['query2'] = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		$data['content'] = "$theme/ploan/estado_cuenta";

		$data['page_title'] = 'Personal Loan Invoice';

		$this->load->view("$theme/header", $data);
	}

	public function invoice_details($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					
					where loans.loan_id = $decId");

		if (isset($_GET['ed']) && !empty($_GET['ed']))
			$where = ' and loan_payments.entry_date = ' . $_GET['ed'];
		else
			$where = '';

		$data['loan_payment_detail'] = $this->Common_model->commonQuery("
					select loan_payments.* from loan_payments 
					where loan_payments.loan_id = $decId $where
					order by loan_payments.payment_id DESC");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}

		$data['content'] = "$theme/ploan/invoice_details";

		$data['page_title'] = 'Personal Loan Invoice Details';

		$this->load->view("$theme/header", $data);
	}

	public function EncryptClientId($id)
	{
		return substr(md5($id), 0, 8) . dechex($id);
	}

	public function DecryptClientId($id)
	{
		$md5_8 = substr($id, 0, 8);
		$real_id = hexdec(substr($id, 8));
		return ($md5_8 == substr(md5($real_id), 0, 8)) ? $real_id : 0;
	}



	public function uri_check()
	{

		$str = uri_string();
		$strs = explode("/", $str);
		//		print_r($strs);
		$data['class'] = 'main';
		//echo $strs[1];
		if (isset($strs[1])) {
			$data['func'] = $strs[1];
			switch ($strs[1]) {
				case 'home':
					$data['class'] = 'home';
					break;
			}
		} else {
			$data['func'] = 'home';
			$data['class'] = 'home';
		}



		//$data1=$this->getSEOfields();
		//$data = array_merge($data,$data1);

		return $data;
	}

	public function delete($rowid = NULL,$id_C = NULL)
	{
		$this->require_session_permission('prest_eliminar', '/ploan/manage');

		$CI = &get_instance();
		$this->load->library('Global_lib');
		//if (!is_array($rowid))
		$id_loan = $this->global_lib->DecryptClientId($rowid);
		$id_cst = $this->global_lib->DecryptClientId($id_C);
		$this->load->model('Common_model');

		
		$lid = 'loan_id';
		$cid = 'customer_ID';
		$url = '/ploan/ListaPpendiente/P';
		$fld = 'Personal Loan';

		$this->Common_model->commonDelete('capital_account', $id_loan, $lid);
		$this->Common_model->commonDelete('bank_book', $id_loan, $lid);
		$this->Common_model->commonDelete('loans', $id_loan, $lid);
		$this->Common_model->commonDelete('customers', $id_cst, $cid);

		//$this->Common_model->commonDelete('loan_payments', $rowid, $pid);
		//$this->Common_model->commonDelete('reducing_balance_loan_payments', $rowid, $pid);

	/*	$loan_data = $this->Common_model->commonQuery("select bank_book.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID
				inner join bank_book on bank_book.account_no = cst.customer_acc_no
				where loans.loan_id = $rowid");


		if ($loan_data->num_rows() > 0) {
			foreach ($loan_data->result() as $loan_row) {
				$this->Common_model->commonDelete('bank_book', $loan_row->bb_id, 'bb_id');
			}
		}

		$rows = $this->Common_model->commonDelete($tbl, $rowid, $pid);*/

		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" >
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								 Solicitud eliminada
							</div>
							';
		redirect($url, 'location', '301');
	}
	public function delete_loan($rowid = NULL,$id_C = NULL)
	{
		$this->require_session_permission('prest_eliminar', '/ploan/manage');

		$CI = &get_instance();
		$this->load->library('Global_lib');
		//if (!is_array($rowid))
		$id_loan = $this->global_lib->DecryptClientId($rowid);
		$id_cst = $this->global_lib->DecryptClientId($id_C);
		$this->load->model('Common_model');

		
		$lid = 'loan_id';
		$cid = 'customer_ID';
		$url = '/ploan/manage';
		$fld = 'Personal Loan';

		$this->Common_model->commonDelete('capital_account', $id_loan, $lid);
		$this->Common_model->commonDelete('bank_book', $id_loan, $lid);
		$this->Common_model->commonDelete('loan_payments', $id_loan, $lid);
		$this->Common_model->commonDelete('recibos', $id_loan, 'id_loan');
		$this->Common_model->commonDelete('loans', $id_loan, $lid);
		$this->Common_model->commonDelete('customers', $id_cst, $cid);

		//$this->Common_model->commonDelete('loan_payments', $rowid, $pid);
		//$this->Common_model->commonDelete('reducing_balance_loan_payments', $rowid, $pid);

	/*	$loan_data = $this->Common_model->commonQuery("select bank_book.* from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID
				inner join bank_book on bank_book.account_no = cst.customer_acc_no
				where loans.loan_id = $rowid");


		if ($loan_data->num_rows() > 0) {
			foreach ($loan_data->result() as $loan_row) {
				$this->Common_model->commonDelete('bank_book', $loan_row->bb_id, 'bb_id');
			}
		}

		$rows = $this->Common_model->commonDelete($tbl, $rowid, $pid);*/

		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" >
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								 Prestamo eliminado.
							</div>
							';
		redirect($url, 'location', '301');
	}

	public function user_name_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options = array('where' => array('user_name' => $val));
		$user_exsist = $this->Common_model->commonSelect('users', $options);
		//echo $user_exsist->num_rows();die;
		if ($user_exsist->num_rows() > 0) {
			$this->form_validation->set_message('user_name_check', ' %s already exsist');
			return FALSE;
		} else {
			return TRUE;
		}
	}

	public function user_email_check($val)
	{
		$this->load->model('Common_model');
		//echo $val;
		$options = array('where' => array('user_email' => $val));
		$user_exsist = $this->Common_model->commonSelect('users', $options);
		//echo $user_exsist->num_rows();die;
		if ($user_exsist->num_rows() > 0) {
			$this->form_validation->set_message('user_email_check', ' %s already exsist');
			return FALSE;
		} else {
			return TRUE;
		}
	}

	public function isLogin()
	{
		$site_url = site_url();
		/*if(
		isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == TRUE 
		&& isset($_SESSION['site_url']) 
		&& $_SESSION['site_url'] == $site_url 
		)*/
		$logged_in = $this->session->userdata('logged_in');
		$sess_site_url = $this->session->userdata('site_url');
		if (
			isset($logged_in) && $logged_in == TRUE
			&& isset($sess_site_url) && $sess_site_url == $site_url
		) {
			return true;
		} else {
			$_SESSION['msg'] = '<p class="error_msg">Primero tienes que iniciar sesión para proceder.</p>';
			return false;
		}
	}

	public function add_prestamo($c_id = NULL)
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
		$this->load->model('Caja_model');
        $this->load->model('Transaccion_model');
		$this->load->helper('text');

		if (isset($_POST['submit'])) {
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
			<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>', "</div>");

			$this->form_validation->set_rules('lo_id', 'loan id', 'trim|required');

			if ($this->form_validation->run() != FALSE) {
				extract($_POST, EXTR_OVERWRITE);

				foreach ($_POST as $k => $v) {
					${$k} = str_replace(',', '', $v);
				}

				$customer_ID = $this->DecryptClientId($customer_ID);
				$id_gestor = $this->DecryptClientId($gestor_list);//Codigo Original
				$id_desembolsar = $this->DecryptClientId($usr_list);
				$l_id = $this->DecryptClientId($lo_id);
				if (empty($user_id) || $user_id == 0) {
					$_SESSION['msg'] = '<p class="error_msg">Sesión Expirada.</p>';
					$this->session->set_userdata('logged_in', false);
					$_SESSION['logged_in'] = false;
					redirect('/logins', 'location');
				}


				$entry_time = time();

				if ($opc == "Aprobado") {
					//Registro en caja
				
						//$idUser = $id_gestor;//codigo original
						$idUser = $id_desembolsar;//se cambio de gestor a usuario q entrega dinero como caja desembolsador
						$idCajaAbierta = $this->Caja_model->obtener_caja_abierta($idUser);
						if($idCajaAbierta != False){
							$reporteCaja = $this->Caja_model->obtener_reporte_cajaAdmin($idCajaAbierta);
							$saldoCaja = $reporteCaja["saldo_actual"];
						}

						

					if($idCajaAbierta != False && $principalAmt <= $saldoCaja){
								$monto = $principalAmt;
								$tipo = 'EGRESOS';
								$descripcion = "Desembolso a Cliente: ".$nombre_cte." / ID: ". $num_identif." / No. Prestamo: ".$customer_acc_no;
								$id_trans = $this->Transaccion_model->registrar_transaccion($monto, $tipo, $descripcion, $idCajaAbierta, $idUser, "CORDOBA");
								$this->Transaccion_model->registrar_denominacion($id_trans, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,0);
						

							//Fin Registro en Caja

							//Aplicacion de NC para saldos pendientes
							
							//Fin aplicacion NC


								$dataii = array(
									'bb_mode' => 'withdrawl',
									'branch' => $user_id,
									'transaction_mode' => 'cheque',
									'account_no' => $customer_acc_no,
									'cheque_no' => $comp_cheque_no,
									'pay_date' => $loanDate,
									'amount' => $principalAmt,
									'bank_name' => $comp_bank_name,
									'remarks' => 'Préstamo Otorgado, No. Préstamo: ' . $customer_acc_no,
									'entry_date' => $entry_time,
									'user_id' => $user_id,
									'loan_id' => $l_id,
									'trans_id' => 0,
								);

								$this->Common_model->commonInsert('bank_book', $dataii);


								$datai = array(
									'loan_id' => $l_id,
									'payment_in' => round(($principalAmt * $fileCharge) / 100),
									//'payment_in' => 0,
									'payment_out' => 0,
									'payment_log' => 'Cargo por Seguro Recibido, Préstamo No. ' . $customer_acc_no,
									'payment_date' => $entry_time,
									'trans_type' => 'ploan',
									'transaction' => 'file_charge',
									'user_id' => $user_id,
								);
								$this->Common_model->commonInsert('capital_account', $datai);
								$dataFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
								//////////
								if (isset($frecuencia) && !empty($frecuencia)) {
									//$cobranza = "Lunes a Viernes";
									$fechaPrimerCuot = $this->global_lib->get_timestamp_from_date($payment_date);
								//	$fechapago = $fechaPrimerCuot;

									if ($frecuencia == 1) {		
										$fechapago = $fechaPrimerCuot;
										$fechapago = strtotime('-'.'1'.' days', $fechapago);
										if($cobranza == "Lunes a Viernes")
											$capagar = $time_periods * 20;
										if($cobranza == "Lunes a Sabados")
											$capagar = $time_periods * 24;
										if($cobranza == "Lunes a Domingo")
											$capagar = $time_periods * 28;

										$sumarsemana = 1;					
										$CantPagos = $capagar;					
										$ContadordiasPagos = 0;					
										$fechaVEncimiento = $fechapago;
										for($s = 1; $ContadordiasPagos <= $CantPagos; $s++){                      
											$fechapago = strtotime('+'.$sumarsemana.' days', $fechapago);
											$fer = 0;
											foreach ($dataFeriado->result() as $row2) {
												//A partir de fecha de proximo pago
												if($row2->fecha == $fechapago){
													$fer = 1;
												}

											} 
											if($fer == 0){
												$dia_val = mlx_get_lang(date('l', $fechapago));
												
												if($cobranza == "Lunes a Viernes"){
													if($dia_val == 'Sabado' || $dia_val == 'Domingo'){
														
													}else{
														$ContadordiasPagos = $ContadordiasPagos + 1;
														$fechaVEncimiento = $fechapago;
													}
												}else if($cobranza == "Lunes a Sabados"){
													if($dia_val == 'Domingo'){                        
														
													}else{
														$ContadordiasPagos = $ContadordiasPagos + 1;
														$fechaVEncimiento = $fechapago;
													}
												}else if($cobranza == "Lunes a Domingo"){
														$ContadordiasPagos = $ContadordiasPagos + 1;
														$fechaVEncimiento = $fechapago;
													}
											}
												
										}
										$feVenc = $fechaVEncimiento;
										
									}else if($frecuencia == 7) {
										$plazosuma = 'week';
										$sumar_primer_cuota = 1;
										$sumarsemana = 1;
										$sumar_periodo_vencimiento = ($time_periods * 4) * $sumarsemana;
									} else if ($frecuencia == 15) {
										$plazosuma = 'week';
										$sumar_primer_cuota = 2;
										$sumarsemana = 2;
										$sumar_periodo_vencimiento = ($time_periods * 2) * $sumarsemana;
									} else {
										$plazosuma = 'week';
										$sumar_primer_cuota = 4;
										$sumarsemana = 4;
										$sumar_periodo_vencimiento = ($time_periods * 4);
									}
								} else
									$plz = '-';
								/////////
								//$nueva_fe_desembolso = $fecha_primer_cuota = $this->global_lib->get_timestamp_from_date($payment_date2);
								$nueva_fe_desembolso = $this->global_lib->get_timestamp_from_date($payment_date2);
								$fecha_primer_cuota = $this->global_lib->get_timestamp_from_date($payment_date);

								$fecha_primer_pago =  strtotime('-' . $sumar_primer_cuota . ' ' . $plazosuma, $fecha_primer_cuota);
								//// Validar Fecha Vencimiento
								if($frecuencia == 1){
									$fecha_vencimiento = $feVenc;

								}else{
									$fecha_vencimiento = strtotime('+' . $sumar_periodo_vencimiento . ' ' . $plazosuma, $fecha_primer_pago);
								}
								
								//usuario desembolsador
								$id_desem = $this->DecryptClientId($usr_list);
								$diaSemana = mlx_get_lang(date('l', $fecha_primer_pago));

								//Caraterizar segun tipo de prestamo: Nuevo, Renovacion, Reactivacion
								$numCedula = $this->Common_model->commonQuery('SELECT num_identificacion FROM customers WHERE customer_ID ="'.$customer_ID.'"');
								$row_numCed = $numCedula->row();
								$num_identi = $row_numCed->num_identificacion;
								$query_fechaCancelacion = $this->Common_model->commonQuery('SELECT l.loan_id,cst.customer_ID,cst.ciclo,l.fecha_cancelacion FROM customers cst INNER JOIN loans l on cst.customer_ID = l.customer_ID WHERE cst.num_identificacion = "'.$num_identi.'" and l.fecha_cancelacion IS NOT NULL ORDER BY cst.ciclo DESC LIMIT 1');
									if ($query_fechaCancelacion->num_rows() > 0) {
										$row_customer = $query_fechaCancelacion->row();
										$fecha_Cancelo = $row_customer->fecha_cancelacion;
										$tiempo = time() - $fecha_Cancelo;
										$diasTrancurridos = floor($tiempo / (60 * 60 * 24));
										if($diasTrancurridos < 30)
											$tipo_prestamo = "Renovacion";//segun solicitud es renovacion menor a 30 dias
										elseif($diasTrancurridos > 30)
											$tipo_prestamo = "Reactivacion";

									} else {
										$tipo_prestamo = "Nuevo";
									}
							//Fin validar tipo de prestamo
								$campo = array(
									'loan_status' => 'open',
									'dia_pago' => $diaSemana,
									'id_entrega' => $id_desem,
									'loan_date' => $fecha_primer_pago, // Sera la fecha de primer cuota - el primer plazo
									//'fecha_primer_cuota' => $loanDate, 
									'fecha_primer_cuota' => $fecha_primer_cuota, 
									'fecha_vencimiento' => $fecha_vencimiento,
									'fe_aprobacion' => $nueva_fe_desembolso, //Fecha de aprobacion y desembolso
									'fe_prox_pago' => $fecha_primer_cuota,
									'observaciones' => $observaciones,
									'tipo_prestamo' => $tipo_prestamo
								);
								$this->Common_model->commonUpdate('loans', $campo, 'loan_id', $l_id);
								//Cambiar estado tabla customer y clientes a open

								$result_cliente = $this->Common_model->commonQuery("select * from clientes where num_identificacion = '$num_identif'");
								$result_cust = $this->Common_model->commonQuery("select * from customers where customer_ID = '$customer_ID'");
								$rowCus = $result_cust->row();
								$datai = array(
									'customer_name' => $rowCus->customer_name,
									'customer_mobile' => $rowCus->customer_mobile,
									'customer_address' => $rowCus->customer_address,
									'customer_acc_no' => $rowCus->customer_acc_no,
									'gestor' => $rowCus->gestor,
									'tcliente' => $rowCus->tcliente,
									'entry_date' => $rowCus->entry_date,//rev fecha
									'current_status' => $rowCus->current_status,
									//'membership_fee' => $membership_fee,
									'membership_fee' => 0,
									//'user_id' => $rowCus->user_id,
									'customer_photo_proof' => $rowCus->customer_photo_proof,
									'customer_id_proof' => $rowCus->customer_id_proof,
									'customer_id2_proof' => $rowCus->customer_id2_proof,
									'guarantor1' => $rowCus->guarantor1,
									'guarantor2' => $rowCus->guarantor2,
									'guarantor3' => $rowCus->guarantor3,
									/////nuevo codigo
									//'apellidos' => trim($apellidos),
									'nacionalidad' => $rowCus->nacionalidad,
									'genero' => $rowCus->genero,
									'tipo_identificacion' => $rowCus->tipo_identificacion,
									//'otro_tipo_identif'=> trim($otra_identif),
									'otro_tipo_identif' => $rowCus->otro_tipo_identif,
									'num_identificacion' => $rowCus->num_identificacion,
									'fecha_emision' => $rowCus->fecha_emision,
									'fe_vencimiento' => $rowCus->fe_vencimiento,
									'fe_nacimiento' => $rowCus->fe_nacimiento,
									'edad' => $rowCus->edad,
									'escolaridad' => $rowCus->escolaridad,
									'profesion' => $rowCus->profesion,
									'oficio' => $rowCus->oficio,
									'estado_civil' => $rowCus->estado_civil,
									'cel_claro' => $rowCus->cel_claro,
									'departamento' => $rowCus->departamento,
									'municipio' => $rowCus->municipio,
									'barrio' => $rowCus->barrio,
									'zona' => $rowCus->zona,
									'vivienda' => $rowCus->vivienda,
									'nom_dueno' => $rowCus->nom_dueno,
									't_residir' => $rowCus->t_residir,
									'nom_conyuge' => $rowCus->nom_conyuge,
									'ape_conyuge' => $rowCus->ape_conyuge,
									'oficio_con' => $rowCus->oficio_con,
									'salario' => $rowCus->salario,
									'num_miembro_fami' => $rowCus->num_miembro_fami,
									'num_dependen' => $rowCus->num_dependen,
									'tipo_negocio' => $rowCus->tipo_negocio,
									'act_economica' => $rowCus->act_economica,
									'act_secun_econo' => $rowCus->act_secun_econo,
									'experiencia' => $rowCus->experiencia,
									'origen_fondos' => $rowCus->origen_fondos,
									'tiempo_ope' => $rowCus->tiempo_ope,
									'otros_ingresos' => $rowCus->otros_ingresos,
									'otros_ingreso_recib' => $rowCus->otros_ingreso_recib,
									'monto_oingresos' => $rowCus->monto_oingresos,
									'ingreso_x_dia' => $rowCus->ingreso_x_dia,
									'direccion_neg' => $rowCus->direccion_neg,
									'cel_tigo' => $rowCus->cel_tigo,
									'cel_claro' => $rowCus->cel_claro,
									'i_buenos' => $rowCus->i_buenos,
									'i_regular' => $rowCus->i_regular,
									'i_bajos' => $rowCus->i_bajos,
									'd_bueno' => $rowCus->d_bueno,
									'i_promedio' => $rowCus->i_promedio,
									'ciclo' => $rowCus->ciclo,
									'asignado' => $id_gestor,
									'fiador' => $rowCus->fiador,
									'estado_cte' => 'Activo'
									
				
									////Fin Nuevo Codigo
								);

								$datoCust = array(
									'estado_cte' => 'aprobado',
									'asignado' => $id_gestor

								);
								$this->Common_model->commonUpdate('customers', $datoCust, 'customer_ID', $customer_ID);


								if ($result_cliente->num_rows() > 0) {
									$acc_row = $result_cliente->row();
									$id = $acc_row->customer_ID;
									$this->Common_model->commonUpdate('clientes', $datai, 'customer_ID', $id);
								} else {
									$this->Common_model->commonInsert('clientes', $datai);
								}
								
								//Si el campo saldo_pendiente es mayor a cero aplicar NC al plan anterior para cancelar
								if($saldoPrestamoAnt > 0){///falta obtener el id loan donde aplicar nc,obtner el id cuando prestamo esta aprobado
									$idPrestamoVigente = $this->DecryptClientId($loan_vigente);
									$this->aplicarNC($idPrestamoVigente, $saldoPrestamoAnt, 1);
								}
								//
								$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									Prestamo Aprobado.
									</div>
									';

					}else{
						if($idCajaAbierta == False){
							$_SESSION['msg'] = '<div class="alert alert-warning alert-dismissable">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									Error. Caja del solicitante debe estar abierta.
									</div>
									';
						}else if($principalAmt > $saldoCaja){
							$_SESSION['msg'] = '<div class="alert alert-warning alert-dismissable">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									Error. Caja del solicitante no tiene fondos suficientes.
									</div>
									';

						}
					}
				}
				if ($opc == "Rechazado" || $opc == "Falta") {

					if ($observaciones == "") {
						$campo = array(
							'loan_status' => 'rechazado'

						);
					} else {
						$campo = array(
							'loan_status' => 'rechazado',
							'observaciones' => $observaciones
						);
					}

					$datoCust = array(
						'estado_cte' => 'rechazado'

					);
					$this->Common_model->commonUpdate('customers', $datoCust, 'customer_ID', $customer_ID);

					$this->Common_model->commonUpdate('loans', $campo, 'loan_id', $l_id);

					$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
						<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
						Agregado lista Rechazados.
						</div>
						';
				}

				/*			
				
				
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
						<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
						Prestamo Aprobado.
						</div>
						';
				*/
				redirect('/ploan/ListaPpendiente/P', 'location');
				//redirect('/report/welcome_letter/'.$enc_cus_id,'location');	

			} else
				redirect('/main', 'location');
		}
		$this->ListaPpendiente("P");
	}

	//////Agregar Garrantia
	public function add_garantia($c_id = NULL)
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

		if (isset($_POST['submit'])) {
			extract($_POST);
			$this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissable" style="margin-bottom:0px;">
			<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>', "</div>");

			$this->form_validation->set_rules('decID', 'decID', 'trim|required');

			//if ($this->form_validation->run() != FALSE) {
			extract($_POST, EXTR_OVERWRITE);

			$id_cliente = $decId;
			//$l_id = $this->DecryptClientId($lo_id);
			if (empty($user_id) || $user_id == 0) {
				$_SESSION['msg'] = '<p class="error_msg">Sesión Expirada.</p>';
				$this->session->set_userdata('logged_in', false);
				$_SESSION['logged_in'] = false;
				redirect('/logins', 'location');
			}
			$dataii = array(
				'customer_id' => $decId,
				'nombre_fiador' => $nom_fiador,
				'cedula_fiador' => $ced_fiador,
				'cel_fiador' => $cel_fiador,
				'dir_fiador' => $dir_fiador,
				'ocup_fiador' => $ocup_fiador,
				'bien_articulo' => $bien_art,
				'anio' => $anio,
				'marca' => $marca,
				'modelo' => $modelo,
				'serie' => $serie,
				'color' => $color,
				'dir_negocio' => $dir_negocio,
				'dir_domicilio' => $dir_domicilio,
				'valor' => $valor,
				'observacion' => $observacion,
				'propietario' => $propietario_list,
			);

			$this->Common_model->commonInsert('garantias', $dataii);
			$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable">
						<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
						Se agregaron nuevos datos de garantia.
						</div>
						';
			if($mid_ver == 'ver') $rl = '?cid=ver'; else $rl = '';
			if($fun == 'add')
				redirect('/ploan/add_new/' . $this->EncryptClientId($decId) . $rl .'', 'location');
			if($fun == 'edit')
				redirect('/ploan/edit/' . $this->EncryptClientId($decId).'/'.$this->EncryptClientId($c_id). ''. $rl .'', 'location');

			//} else
			//redirect('/main', 'location');
		}
	}
	/////Fin Agregar garantia

	public function edit_garantia($g_id = NULL, $fun =NULL)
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


		if (isset($_POST['submit'])) {
			extract($_POST);
			$this->form_validation->set_error_delimiters("<div class='notification note-error'>	
			<a href='#' class='close' title='Close'>
			<span>close</span></a> 	<span class='icon'></span>	<p><strong>Error :</strong>", "</p></div>");

			extract($_POST, EXTR_OVERWRITE);

			$datai = array(
				'nombre_fiador' => trim($nom_fiador),
				'cedula_fiador' => trim($ced_fiador),
				'cel_fiador' => $cel_fiador,
				'dir_fiador' => $dir_fiador,
				'ocup_fiador' => $ocup_fiador,
				'bien_articulo' => trim($bien_art),
				'anio' => trim($anio),
				'marca' => $marca,
				'modelo' => $modelo,
				'serie' => $serie,
				'color' => $color,
				'dir_negocio' => $dir_negocio,
				'dir_domicilio' => $dir_domicilio,
				'valor' => $valor,
			);

			$post_id = $this->Common_model->commonUpdate('garantias', $datai, 'id', $garantia_id);
			$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								Garantia Actualizada Con Exito.
							</div>
							';
			//redirect('/ploan/add_new/' . $this->EncryptClientId($idcliente) . '', 'location');
			if($fun == 'add')
				redirect('/ploan/add_new/' . $this->EncryptClientId($idcliente));
			if($fun == 'edit'){

				$idLoan = $this->Common_model->commonQuery("select loan_id from loans where customer_ID = $C_id");
				$rowL = $idLoan->row();
				redirect('/ploan/edit/' . $this->EncryptClientId($rowL->loan_id).'/'.$this->EncryptClientId($C_id));
			}
			
		}

		$decId = $this->DecryptClientId($g_id);
		$cur_row = $data['query'] = $this->Common_model->commonQuery("select * from garantias where id = $decId");

		$data['theme'] = $theme;
		$data['funcion'] = $fun;

		$data['content'] = "$theme/ploan/edit_garantia";

		$data['page_title'] = 'Editar Garantia';

		$this->load->view("$theme/header", $data);
	}

	public function delete_garantia($rowid,$c_p = NULL,$id_c = NULL, $fun = "add")
	{
		$CI = &get_instance();
		$this->load->library('Global_lib');
		if (!is_array($rowid))
			$rowid	= $this->global_lib->DecryptClientId($rowid);
		$this->load->model('Common_model');

		/// ID del cliente
		$options = array('where' => array('id' => $rowid));
		$data_result = $this->Common_model->commonSelect('garantias', $options);
		if ($data_result->num_rows() > 0) {
			foreach ($data_result->result() as $row) {
				$id_cliente = $row->customer_id;
			}
		}
		/// Fin ID del cliente

		$tbl = 'garantias';
		$pid = 'id';
		$url = '/ploan/add_new/' . $this->EncryptClientId($id_cliente);
		$fld = 'Garantia';

		$rows = $this->Common_model->commonDelete($tbl, $rowid, $pid);

		$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
								<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
								
								' . $rows . ' ' . $fld . ' Eliminada Con Exito.
							</div>';
		//redirect($url, 'location', '301');

		if($fun == 'add')
				redirect('/ploan/add_new/' . $this->EncryptClientId($id_cliente));
			if($fun == 'edit')
				redirect('/ploan/edit/' . $c_p.'/'.$id_c);
	
	}

	public function add_comentario($lo_id = NULL)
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

		if (isset($_POST['submit'])) {
			extract($_POST);
			$id = $id_l;
			$cId = $this->DecryptClientId($id);
			
			if($t_com == 'inactivo'){
				$datai = array(					
					'comentario' => $comentario,
					'aplica' => $aplica
				);
				$url = '/customer/inactivo';
			}
			if($t_com == 'car_vencida'){
				$datai = array(					
					'comentario_cart_ven' => $comentario
				);
				$url = '/cartera/cartera_vencida';
			}
			if($t_com == 'car_corr'){
				$datai = array(					
					'cometario_cart_corr' => $comentario
				);
				$url = '/cartera/cartera_corriente';
			}

			$act = $this->Common_model->commonUpdate('loans', $datai, 'loan_id', $cId);
			redirect($url, 'location', '301');
		}
	}

	public function cambiarUserDesem($cst = NULL, $usr = NULL)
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
		
		if (isset($_POST['submit'])) {
			extract($_POST);
			$u_id = $this->DecryptClientId($usr_list);
			$l_id = $this->DecryptClientId($loan_id);
			if($u_id == 0){
				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
									<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
									No selecciono usuario, vuelve intentarlo
								</div>
								';
				redirect('/ploan/desembolsado', 'location');

			}else{
				$datai = array(
					'id_entrega' => $u_id
				);
				$this->Common_model->commonUpdate('loans', $datai, 'loan_id', $l_id);

				$_SESSION['msg'] = '<div class="alert alert-success alert-dismissable" style="margin-bottom:0px;">
										<button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
										Usuario Desembolsador Actualizado 
									</div>
									';
				redirect('/ploan/desembolsado', 'location');
			}
		}

	}
	public function historial($c_id = NULL)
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
		$decId = $this->DecryptClientId($c_id);

		$data['detalle_cliente'] = $this->Common_model->commonQuery("select num_identificacion, customer_name from clientes where customer_ID = '$decId' limit 1");
		$data['historial_loans'] = $this->Common_model->commonQuery("
					select l.*
					from clientes base
					inner join customers cst on cst.num_identificacion = base.num_identificacion
					inner join loans l on l.customer_ID = cst.customer_ID
					where base.customer_ID = '$decId'
					order by l.loan_id desc");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		$data['content'] = "$theme/ploan/historial";

		$data['page_title'] = 'Personal Loan Invoice';

		$this->load->view("$theme/header", $data);
	}
	
	public function aplicarNC($loan_id = 0, $deposit_amount = 0, $user = 1)
	{	
		$CI = &get_instance();
		$theme = $CI->config->item('theme');
		$this->load->library('Global_lib');
		$data = $this->global_lib->uri_check();
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->model('Caja_model');
        $this->load->model('Transaccion_model');
		$this->load->helper('text');
		
		
		//extract($_POST);
		$data = $this->global_lib->uri_check();
		//$CI->load->library('simpleimage');
		//$entry_time = time();
		//$entry_time = $fe_pagado;

		$hora = time();
		$txt_recuperacion ='';

	/*	$headers = $this->input->request_headers();
		$validacion = $this->getDatosTok($headers);
		if($validacion == 0){
			$todo = array(
				'estado'=> 2,
				'datos' => "Error de Acceso",
			);

		}else{*/



		//Calculos en el Ajax
		$data1 = $this->Common_model->commonQuery("
				select * from loans 
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loans.loan_id = $loan_id");
		$loan_detail = $data1->row();

		$data2 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0
				order by payment_id DESC 
				limit 1");

		if ($data2->num_rows() > 0) {
			$loan_payment_last_row = $data2->row();
			$due_date = $loan_payment_last_row->due_date;

			$entry_date = $loan_payment_last_row->entry_date;
			$advance_emi = 1;
		} else {
			$due_date = $loan_detail->loan_date;
			$entry_date = $loan_detail->entry_date;
			$advance_emi = 0;
		}
		$emi_type = $loan_detail->emi_type;
		$emi_type_text = 'Flat EMI';


		$total_undeposited_emi_amount_count = 0;
		$total_emi_count_amount = 0;
		$total_emi_deposite_count_amount = 0;
		$data4 = $this->Common_model->commonQuery("
				select sum(emi_amount) as total_emi_amount,sum(deposit_amount) as total_deposit_amount from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0
				");
		if ($data4->num_rows() > 0) {
			$ud_emi_row = $data4->row();
			$ud_emi_row->total_emi_amount;
			$total_undeposited_emi_amount_count += ($ud_emi_row->total_emi_amount - $ud_emi_row->total_deposit_amount);
		}

		$total_loan_payment_count = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0");

		$paid_emi_count = $total_loan_payment_count->num_rows();
		$cuota_depositadas = floor($ud_emi_row->total_deposit_amount / $loan_detail->casignada);

		$p_date = $due_date;

		$e_date = time();
		$datediff = ($e_date - $p_date);
		$due_months = floor($datediff / (60 * 60 * 24 * 30));
		if ($due_months == 0 || $due_months < 0)
			$due_months = 1;

		$next_month = $due_date;

		if ($next_month > time() && $data2->num_rows() > 0)
			$due_months = 1;
		else if ($next_month > time() && $data2->num_rows() == 0)
			$due_months = 0;

		$next_due_date = $this->global_lib->get_default_date("", strtotime('+' . $due_months . ' month', $next_month));


		/*
		if(!$advance_emi)
			$due_months = $due_months + 1;
		*/

		if ($data2->num_rows() > 0) {
			$next_month = strtotime('+1 month', $due_date);
		} else {
			$next_month = $due_date;
		}
		$next_due_date_after_one = $next_month;

		$p_date = $next_due_date_after_one;
		$e_date = time();
		$datediff = ($e_date - $p_date);

		$due_days = floor($datediff / (60 * 60 * 24));
		$due_days = $due_days - 3;

		if ($due_days < 0) {
			$due_days = 0;
		} else if ($due_days != 0 || $due_days > 0) {
			$due_days = $due_days;
		}


		$penalty_per_day = (($loan_detail->casignada * $loan_detail->penalty) / 100);

		$data3 = $this->Common_model->commonQuery("
				select * from loan_payments 
				where loan_payments.loan_id = $loan_id
				order by payment_id DESC 
				limit 1");
		if ($data3->num_rows() > 0) {
			$loan_payment_last_rows = $data3->row();
			$undeposite_penalty = $loan_payment_last_rows->undeposite_penalty;
		} else {

			$undeposite_penalty = '0';
		}

		////////
		$fr = $loan_detail->frecuencia;
		if ($fr == 1) {
			$pl = $loan_detail->time_periods * 28;
			$sumarsemana = 1;
			$plazosuma = 'days';
			$dias_cuota = 1;
		} else if ($fr == 7) {
			$pl = $loan_detail->time_periods * 4;
			$sumarsemana = 1;
			$plazosuma = 'week';
			$dias_cuota = 7;
		} else if ($fr == 15) {
			$pl = $loan_detail->time_periods * 2;
			$sumarsemana = 2;
			$plazosuma = 'week';
			$dias_cuota = 14;
		} else {
			$pl = $loan_detail->time_periods;
			$sumarsemana = 4;
			$plazosuma = 'week';
			$dias_cuota = 28;
		}
		////////////////////////////
		//Calcular Fecha de Pago
		$transcurrido = time() - $loan_detail->loan_date;
		$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
		$cuota_al_dia = $ptranscurridodias / $dias_cuota;		
		$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
		$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
		$saldo_pendiente = $cuota_atrasada * $loan_detail->casignada;
		
		if (floor($cuota_pagada) == 0) {
			$sc = 1 * $sumarsemana;
		} else {
			$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
		}
		$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));

		//Calculo de pagos diarios
		$diasValidosAtrasados = 0;
		if($fr == 1){
			//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota)) / (60 * 60 * 24));
			$fechaCuota =strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota); 
			$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
			//Validar dias atrasado de acuerdo al campo cobranza
			$cobranza = $loan_detail->cobranza;											
			$fechapago1 = $fechaCuota;
			for($s = 1; $s <= $diasatraso; $s++){
				$fechapago1 = strtotime('+'.$dias_cuota.' days', $fechapago1);
				$dia_val = date('l', $fechapago1);
				if($cobranza == "Lunes a Viernes"){
					if($dia_val == 'Sunday' || $dia_val == 'Saturday'){	
						//
					}else{                            
						$diasValidosAtrasados = $diasValidosAtrasados +1;
					}
				}else if($cobranza == "Lunes a Sabados"){
					if($dia_val == 'Sunday'){
						//
					}else{                            
						$diasValidosAtrasados = $diasValidosAtrasados +1;
					}
				}else if($cobranza == "Lunes a Domingo"){
					$diasValidosAtrasados = $diasValidosAtrasados +1;
				}
			}
			$cuota_al_dia = $diasValidosAtrasados / $dias_cuota;
			$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
			$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
			$diasatraso = $diasValidosAtrasados - $cuota_pagada;
		}
		//fin calculo pagos diarios

		$fechapago = $this->global_lib->get_default_date("", strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date));
		
		//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));
		//FinCalcular Fecha de Pago
		///////

		if (($pl) == $cuota_depositadas) {
			$loan_detail->emi_amount = 0;
			$due_months = 0;
		}
		if ($loan_detail->loan_type == 'personal')
			$l_type = 'ploan';
		else if ($loan_detail->loan_type == 'vehicle')
			$l_type = 'vloan';

		//$l_id = $this->EncryptClientId($loan_detail->loan_id);

		//Fin calculos ajax

		//Datos del formulario
		$customer_acc_no = $loan_detail->customer_acc_no;
		$nombre_cte = $loan_detail->customer_name;
		$loan_type = $loan_detail->loan_type;
		$time_periods = $loan_detail->time_periods;
		$loan_date = $loan_detail->loan_date;
		$comp_cheque_no = $loan_detail->comp_cheque_no;
		$comp_bank_name = $loan_detail->comp_bank_name;
		$emi_type = $loan_detail->emi_type;
		$porcentaje_principal = $loan_detail->porcentaje_principal;
		$porcentaje_interes = $loan_detail->porcentaje_interes;
		$porcentaje_seguro = $loan_detail->porcentaje_seguro;
		$porcentaje_mv =  $loan_detail->porcentaje_mv;

		$emi_amount = $loan_detail->casignada;
		$customer_id = $loan_detail->customer_ID;

		$payment_mode = "cash";

		//Calculados en el formulario
		$penalty_amount = round($due_days * $penalty_per_day);
		$penalty_deposited = round(($due_days * $penalty_per_day));
		$undeposite_penalty_deposited = 0;

		//Fin datos del formulario

		if ($loan_type == 'personal')
			$l_type = 'ploan';
		else
			$l_type = '';		
		//$payment_date = time();

        $tod = $this->global_lib->get_default_date('',time());
		//$payment_date = $this->global_lib->get_timestamp_from_date($tod, 'end');
		$payment_date = $this->global_lib->get_timestamp_from_date($tod, 'start');
		//$entry_time = $tod;
		//$entry_time = $this->global_lib->get_default_date(time(), 'start');
		$entry_time = $this->global_lib->get_default_date($payment_date);


		//$payment_date = $this->global_lib->get_timestamp_from_date($payment_date, 'start');
		//$payment_date = $this->global_lib->get_timestamp_from_date('15/09/2021','start');
        //$this->load->library('Calculo');
		//$c = new Calculo();
		//$payment_date = $this->calculo->getFecha("hola");
		
		//$payment_date = time();

		$id_recibo = 0;

		if ($emi_type == 'flat_emi') {
			$data = $this->Common_model->commonQuery("	select * from loan_payments 
				where loan_payments.loan_id = $loan_id 	order by payment_id DESC limit 1");


			if ($data->num_rows() > 0) {
				$loan_payment_last_row = $data->row();
				$next_month = $loan_payment_last_row->due_date;
				$next_month = strtotime('+1 month', $next_month);
			} else {
				$next_month = $loan_date;
			}

			if ($deposit_amount > 0){
				/*$total_emi_deposite = $this->Common_model->commonQuery("select * from loan_payments 
				where loan_payments.loan_id = $loan_id and deposit_amount > 0");*/

				$total_emi_depo = ceil(round($deposit_amount) / $emi_amount);

				//Calcular total de cuota depositada
				$rc = $this->Common_model->commonQuery("select * from loans where loan_id = '$loan_id'");
				if ($rc->num_rows() > 0) {
					$m_row = $rc->row();
					$cuota_depositadas = floor($m_row->total_amount_deposite / $m_row->casignada);
					$fr5 = $m_row->frecuencia;
					//CAlculo estado forma de recuperacion					
					if ($fr5 == 1) {
						$sumarsemana = 1;
						$plazosuma = 'days';
					} else if ($fr5 == 7) {
						$sumarsemana = 1;
						$plazosuma = 'week';						
					} else if ($fr5 == 15) {
						$sumarsemana = 2;
						$plazosuma = 'week';						
					} else {
						$sumarsemana = 4;
						$plazosuma = 'week';						
					}
					$cuota_pagada = $m_row->total_amount_deposite / $m_row->casignada;

					if (floor($cuota_pagada) == 0) {
						$sc = 1 * $sumarsemana;
					} else {
						$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
					}

					$diasValidosAtrasados = 0;
					if($fr == 1){
						//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota)) / (60 * 60 * 24));
						$fechaCuota =strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $loan_detail->fecha_primer_cuota); 
						$diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
						//Validar dias atrasado de acuerdo al campo cobranza
						$cobranza = $loan_detail->cobranza;											
						$fechapago1 = $fechaCuota;
						for($s = 1; $s <= $diasatraso; $s++){
							$fechapago1 = strtotime('+'.$dias_cuota.' days', $fechapago1);
							$dia_val = date('l', $fechapago1);
							if($cobranza == "Lunes a Viernes"){
								if($dia_val == 'Sunday' || $dia_val == 'Saturday'){	
									//
								}else{                            
									$diasValidosAtrasados = $diasValidosAtrasados +1;
								}
							}else if($cobranza == "Lunes a Sabados"){
								if($dia_val == 'Sunday'){
									//
								}else{                            
									$diasValidosAtrasados = $diasValidosAtrasados +1;
								}
							}else if($cobranza == "Lunes a Domingo"){
								$diasValidosAtrasados = $diasValidosAtrasados +1;
							}
						}						
						$cuota_pagada = $loan_detail->total_amount_deposite / $loan_detail->casignada;
						//$cuota_atrasada = $diasValidosAtrasados - $cuota_pagada;
						$diasatraso = $diasValidosAtrasados - $cuota_pagada;
					}else{
						$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $loan_detail->loan_date)) / (60 * 60 * 24));
						
					}
					//$diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $m_row->loan_date)) / (60 * 60 * 24));
					
					if($diasatraso <= 0) 
						$txt_recuperacion = 'Normal';
					if($diasatraso >= 1 && $diasatraso <=30) 
						$txt_recuperacion = 'Arreglo de pago';
					if($diasatraso >= 31 && $diasatraso <= 90) 
						$txt_recuperacion = 'Cobro Administrativo';
					if($diasatraso >= 91 && $diasatraso <= 300)
						$txt_recuperacion = 'Cobro Extra Judicial';
					if($diasatraso >= 301)
						$txt_recuperacion = 'Saneado';				
					
					//Fin calculo
				} else {
					$idc = "-";
				}
				//Fin calcular total de cuota depositada

				//Calcular Periodo				

				if ($fr5 == 1) {
					$periodo = $time_periods * 30;
				} else if ($fr5 == 7) {
					$periodo = $time_periods * 4;
				} else if ($fr5 == 15) {
					$periodo = $time_periods * 2;
				} else {
					$periodo = $time_periods * 1;
				}
				//Fin Calcular Periodo


				///Tengo que calcular el periodo por semana
				if (($periodo - $cuota_depositadas) < $total_emi_depo) {
					$total_emi_depo = ($periodo - $cuota_depositadas);
				}


				$user_id = 1;
				$ch_nc = 'Y';
				$comentarios = "Pago de saldos pendientes con nuevo prestamo";
				//Validar Numero de Recibo 
				$datorecibo = array(
					'fecha' => $entry_time,
					'id_loan' => $loan_id, 
					'id_customer' => $customer_id,
					'comentario_nc' => $comentarios
				);

				$id_recibo = $this->Common_model->commonInsert('recibos', $datorecibo);
				//Fin Validar Numero de Recibo 
				//Registro en caja
				/*$idUser = $user;
				$caja_abierta = $this->Caja_model->obtener_caja_abierta($idUser);
				if($caja_abierta != false) {					
					$idCajaAbierta = $caja_abierta;
					$monto = $deposit_amount;
					$tipo = 'INGRESOS';
					$descripcion = "Pago de Cliente: ".$nombre_cte." / No. Transaccion: ".$id_recibo." / No. Prestamo: ".$customer_acc_no;
					$this->Transaccion_model->registrar_transaccion($monto, $tipo, $descripcion, $idCajaAbierta, $idUser, "CORDOBA");
				}*/				
				//Fin Registro en Caja


				for ($i = 0; $i < $total_emi_depo; $i++) {
					/*
					$next_due_date = date("d/m/Y", strtotime('+'.$i.' month', $next_month));
					$date_explode = explode('/',$next_due_date);
					$next_due_date = mktime(0,0,0,$date_explode[1],$date_explode[0],$date_explode[2]);
					*/
					$next_due_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('', strtotime('+' . $i . ' month', $next_month)), 'start');

					if (($total_emi_depo - 1) == $i) {
						if (($emi_amount * $i) > $deposit_amount)
							$undeposite_penalty += (($emi_amount * $i) - $deposit_amount);

						$deposit_amount = $deposit_amount - ($emi_amount * ($i));

						//$principal = $porcentaje_principal * $deposit_amount;
						//$interes = $porcentaje_interes * $deposit_amount;
						// veniraqui


						$datai = array(
							'customer_id' => $customer_id,
							'loan_id' => $loan_id,
							'emi_amount' => $emi_amount,
							'deposit_amount' => $deposit_amount,
							'penalty_amount' => round($penalty_amount),
							'penalty_deposited' => round($penalty_deposited),
							'undeposite_penalty' => $undeposite_penalty,
							'undeposite_penalty_deposited' => $undeposite_penalty_deposited,
							'due_date' => $next_due_date,
							'payment_date' => $payment_date,
							'entry_date' => $entry_time,
							'user_id' => $user,
							'payment_mode' => $payment_mode,
							//'principal' => $principal,
							//'interes' => $interes,
							'porcentaje_principal' => $porcentaje_principal,
							'porcentaje_interes' => $porcentaje_interes,
							'id_recibo' => $id_recibo,
							'porcentaje_seguro' => $porcentaje_seguro,
							'porcentaje_mv' => $porcentaje_mv,
							'medio' => "WEB",
							'hora' => $hora,
							'nota_credi' => $ch_nc
							
						);

						if ($payment_mode == 'cash') {
							$datai1 = array(
								'loan_id' => $loan_id,
								'payment_in' => $deposit_amount,
								'payment_out' => 0,
								'payment_log' => 'Cuota Recibida de No. Préstamo. ' . $customer_acc_no,
								'payment_date' => time(),
								'trans_type' => $l_type,
								'transaction' => 'emi',
								'user_id' => $user
							);
							$this->Common_model->commonInsert('capital_account', $datai1);
						} else {
						}

						if (round($penalty_deposited) > 0) {
							if ($payment_mode == 'cash') {
								$datai2 = array(
									'loan_id' => $loan_id,
									'payment_in' => round($penalty_deposited),
									'payment_out' => 0,
									'payment_log' => 'Mora Recibida de No. Préstamo. ' . $customer_acc_no,
									'payment_date' => time(),
									'trans_type' => $l_type,
									'transaction' => 'penalty',
									'user_id' => $user
								);
								$this->Common_model->commonInsert('capital_account', $datai2);
							} else {
							}
						}

						//undeposite penalty deposited
						if ($undeposite_penalty_deposited > 0) {
							if ($payment_mode == 'cash') {
								$datai2 = array(
									'loan_id' => $loan_id,
									'payment_in' => $undeposite_penalty_deposited,
									'payment_out' => 0,
									'payment_log' => 'Mora Pendiente Recibida de No. Préstamo. ' . $customer_acc_no,
									'payment_date' => time(),
									'trans_type' => $l_type,
									'transaction' => 'penalty',
									'user_id' => $user
								);
								$this->Common_model->commonInsert('capital_account', $datai2);
							} else {
							}
						}
					} else {

						//$principal = $porcentaje_principal * $deposit_amount;
						//$interes = $porcentaje_interes * $deposit_amount;

						$datai = array(
							'customer_id' => $customer_id,
							'loan_id' => $loan_id,
							'emi_amount' => $emi_amount,
							'deposit_amount' => $emi_amount,
							'penalty_amount' => 0,
							'penalty_deposited' => 0,
							'undeposite_penalty' => $undeposite_penalty,
							'undeposite_penalty_deposited' => 0,
							'due_date' => $next_due_date,
							'payment_date' => $payment_date,
							'entry_date' => $entry_time,
							'user_id' => $user,
							'payment_mode' => $payment_mode,
							//'principal' => $principal,
							//'interes' => $interes,
							'porcentaje_principal' => $porcentaje_principal,
							'porcentaje_interes' => $porcentaje_interes,
							'id_recibo' => $id_recibo,
							'porcentaje_seguro' => $porcentaje_seguro,
							'porcentaje_mv' => $porcentaje_mv,
							'medio' => "WEB",
							'hora' => $hora,
							'nota_credi' => $ch_nc
						);


						if ($payment_mode == 'cash') {
							$datai1 = array(
								'loan_id' => $loan_id,
								'payment_in' => $emi_amount,
								'payment_out' => 0,
								'payment_log' => 'Cuota Recibda de No. Préstamo. ' . $customer_acc_no,
								'payment_date' => time(),
								'trans_type' => $l_type,
								'transaction' => 'emi',
								'user_id' => $user
							);
							$this->Common_model->commonInsert('capital_account', $datai1);
						} else {
						}
					}

					$lp_id = $this->Common_model->commonInsert('loan_payments', $datai);

					$sql = "select sum(deposit_amount) as total_amount_deposite,
							sum(penalty_deposited) as total_penalty_deposite
							from loan_payments 
							where loan_id = $loan_id";
					$data = $this->Common_model->commonQuery($sql);
					if ($data->num_rows() > 0) {
						$row = $data->row();
						$total_amount_deposite = $row->total_amount_deposite;
						$total_penalty_deposite = $row->total_penalty_deposite;
					} else {
						$total_amount_deposite = 0;
						$total_penalty_deposite = 0;
					}

					$datai = array(
						'total_amount_deposite' => $total_amount_deposite,
						'total_penalty_deposite' => $total_penalty_deposite,
						'total_penalty_undeposite' => $undeposite_penalty
					);
					
					$this->Common_model->commonUpdate('loans', $datai, 'loan_id', $loan_id);
				}
			} else {
				$next_due_date = $this->global_lib->get_timestamp_from_date($this->global_lib->get_default_date('', strtotime('+1 month', $next_month)), 'start');

				$datai = array(
					'customer_id' => $customer_id,
					'loan_id' => $loan_id,
					'emi_amount' => $emi_amount,
					'deposit_amount' => 0,
					'penalty_amount' => round($penalty_amount),
					'penalty_deposited' => round($penalty_deposited),
					'undeposite_penalty' => $undeposite_penalty,
					'undeposite_penalty_deposited' => $undeposite_penalty_deposited,
					'due_date' => $next_due_date,
					'payment_date' => $payment_date,
					'entry_date' => $entry_time,
					'user_id' => $user,
					'payment_mode' => $payment_mode,
					//'principal' => $principal,
					//'interes' => $interes,
					'porcentaje_principal' => $porcentaje_principal,
					'porcentaje_interes' => $porcentaje_interes,
					'id_recibo' => $id_recibo,
					'porcentaje_seguro' => $porcentaje_seguro,
					'porcentaje_mv' => $porcentaje_mv,
					'medio' => "WEB",
					'hora' => $hora,
					'nota_credi' => $ch_nc
				);

				$lp_id = $this->Common_model->commonInsert('loan_payments', $datai);

				if (round($penalty_deposited) > 0) {

					if ($payment_mode == 'cash') {
						$datai1 = array(
							'loan_id' => $loan_id,
							'payment_in' => $emi_amount,
							'payment_out' => 0,
							'payment_log' => 'Mora Recibida de No. Préstamo. ' . $customer_acc_no,
							'payment_date' => time(),
							'trans_type' => $l_type,
							'transaction' => 'penalty',
							'user_id' => $user
						);
						$this->Common_model->commonInsert('capital_account', $datai1);
					} else {
					}
				}

				if ($undeposite_penalty_deposited > 0) {

					if ($payment_mode == 'cash') {
						$datai1 = array(
							'loan_id' => $loan_id,
							'payment_in' => $undeposite_penalty_deposited,
							'payment_out' => 0,
							'payment_log' => 'Mora pendiente recibida de No. Préstamo. ' . $customer_acc_no,
							'payment_date' => time(),
							'trans_type' => $l_type,
							'transaction' => 'penalty',
							'user_id' => $user
						);
						$this->Common_model->commonInsert('capital_account', $datai1);
					} else {
					}
				}

				$sql = "select sum(deposit_amount) as total_amount_deposite,
						sum(penalty_deposited) as total_penalty_deposite
						from loan_payments 
						where loan_id = $loan_id";
				$data = $this->Common_model->commonQuery($sql);
				if ($data->num_rows() > 0) {
					$row = $data->row();
					$total_amount_deposite = $row->total_amount_deposite;
					$total_penalty_deposite = $row->total_penalty_deposite;
				} else {
					$total_amount_deposite = 0;
					$total_penalty_deposite = 0;
				}

				$datai = array(
					'total_amount_deposite' => $total_amount_deposite,
					'total_penalty_deposite' => $total_penalty_deposite,
					'total_penalty_undeposite' => $undeposite_penalty
				);
				$this->Common_model->commonUpdate('loans', $datai, 'loan_id', $loan_id);
			}
			//Calcular si ya cancelo 
			$rc1 = $this->Common_model->commonQuery("select * from loans where loan_id = '$loan_id'");
			if ($rc->num_rows() > 0) {
				$m_row1 = $rc1->row();
				$total_pagado = $m_row1->total_amount_deposite;
				$total_a_pagar = $m_row1->total_monto_pagar;
			} else {
				$idc = "-";
			}
			if ($total_a_pagar > $total_pagado){
				//$datai3 = array(
				//	'fecha_cancelacion' => 'pendiente',
				//);
				//$this->Common_model->commonUpdate('loans', $datai3, 'loan_id', $loan_id);
			}else{
				$conver_time = $this->global_lib->get_default_date('', time());
				$hoy1 = $this->global_lib->get_timestamp_from_date($conver_time );
				$datai3 = array(
					'fecha_cancelacion' => $hoy1,
					'estado_recuperacion' =>$txt_recuperacion
				);
				$this->Common_model->commonUpdate('loans', $datai3, 'loan_id', $loan_id);
			}
			//Fin calcular si ya cancelo
		} else if ($emi_type == 'reducing_emi') {
		}



	if($id_recibo > 0){
	/*	$todo = array(
			'estado'=> 1,
			'id_recibo' => $id_recibo,
			'datos' => "Pago realizado"
	
		);*/
		$todo = true;
	}else{
		/*$todo = array(
			'estado'=> 2,
			'id_recibo' => $id_recibo,
			'datos' => "Error al procesar el pago, intentelo de nuevo"
	
		);*/
		$todo = false;
	}
	//}
		
	//$this->response($todo);
	return $todo;

/*		header('Content-type: application/json');
		echo json_encode(array('entry_time' => $entry_time));
		exit;*/
	}


	public function generar_contrato($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_id = $decId");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		/*$data['content'] = "$theme/ploan/contrato2";

		$data['page_title'] = 'Contrato';

		$this->load->view("$theme/header", $data);*/
		$this->load->view("$theme/ploan/contrato",$data);
	}
	public function generar_repoSolitud($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_id = $decId");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		/*$data['content'] = "$theme/ploan/contrato2";

		$data['page_title'] = 'Contrato';

		$this->load->view("$theme/header", $data);*/
		$this->load->view("$theme/ploan/reporte_solicitud_prestamo",$data);
	}
	public function generar_repoGlobal($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_id = $decId");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		/*$data['content'] = "$theme/ploan/contrato2";

		$data['page_title'] = 'Contrato';

		$this->load->view("$theme/header", $data);*/
		$this->load->view("$theme/ploan/reporte_global_cte",$data);
	}

	public function generar_repoGlobal_2($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_id = $decId");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		/*$data['content'] = "$theme/ploan/contrato2";

		$data['page_title'] = 'Contrato';

		$this->load->view("$theme/header", $data);*/
		$this->load->view("$theme/ploan/reporte_global_cte2",$data);
	}

	public function generar_compromiso($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_id = $decId");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		/*$data['content'] = "$theme/ploan/contrato2";

		$data['page_title'] = 'Contrato';

		$this->load->view("$theme/header", $data);*/
		$this->load->view("$theme/ploan/compromisoPago",$data);
	}
	public function generar_requerimiento($l_id = NULL)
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
		$decId = $this->DecryptClientId($l_id);

		$data['customer_loan_detail'] = $this->Common_model->commonQuery("
					select * from loans 
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loans.loan_id = $decId");

		$option_meta = $this->Common_model->commonQuery("select * from options");
		if ($option_meta->num_rows() > 0) {
			foreach ($option_meta->result() as $row) {
				$data["$row->option_key"] = $row->option_value;
			}
		}
		//$data['content'] = "$theme/ploan/invoice";
		/*$data['content'] = "$theme/ploan/contrato2";

		$data['page_title'] = 'Contrato';

		$this->load->view("$theme/header", $data);*/
		$this->load->view("$theme/ploan/requerimientoPago",$data);
	}

}
