<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Common_model extends CI_Model {

    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
		//$this->load->database('sucursal2');
    }
	public function cargar_base_de_datos($nombre_bd) {
        $this->load->database($nombre_bd);
    }

	public function grupo_base_datos_activo()
	{
		include(APPPATH.'config/database.php');
		$grupo = isset($_SESSION['base_datos']) ? $_SESSION['base_datos'] : 'INV_PRINS';
		return isset($db[$grupo]) ? $grupo : 'INV_PRINS';
	}

	function commonSelect($tbl ,$options = NULL)
    {
		$sql = "select * from ".$tbl;
		if($options != NULL)
		{ 
			if(array_key_exists('where',$options))
			{
				$where = array($options['where']);
				//print_r($options['where']);
				//exit;
				if(count($where) > 0)
				{
					$where = current($where);
					$sql .= " where ";
					$once=1;
					foreach($where as $k =>$v)
					{
						$sql .= ($once) ?  " $k = '$v'" : " and $k = '$v'";	
						$once=0;
					}	
				}
			}
	
	
			if(array_key_exists('orderby',$options))
			{
				$orderby = array($options['orderby']);
				//print_r($options['where']);//exit;
				if(count($orderby) > 0)
				{
					$orderby = current($orderby);
					$sql .= " order by ";
					$once=1;
					foreach($orderby as $k =>$v)
					{
						$sql .= ($once) ?  " $k $v" : " , $k  $v ";	
						$once=0;
					}	
				}
			}
		}
		//echo $sql;exit;
		$query = $this->db->query($sql);
//		echo $this->db->last_query();
		return $query; 
    }
	
	function commonSelect2($options)
    {

		//$options['from']='news';
		//$where =array('quest_status'=>'Y','quest_author'=>'1','visibility'=>'1');
		//$array = array('name' => $name, 'title' => $title, 'status' => $status);
		//$options['where']=$where;
		//$orderby =array('quest_status'=>'asc','quest_author'=>'desc','visibility'=>'asc');
		//$options['orderby'] = $orderby;
		if(array_key_exists('from',$options))
			$this->db->from($options['from']);
		
		if(array_key_exists('where',$options))
			$this->db->where($options['where']);
			
		if(array_key_exists('orderby',$options))
			$this->db->order_by($options['orderby']);
		
		$query = $this->db->get();
//		echo $this->db->last_query();
		return $query; 
    }
	
	function commonSelect1($tbl ,$options = NULL)
    {
		$sql = "select * from ".$tbl;
		if($options != NULL)
		{ 
			if(array_key_exists('where',$options))
			{
				$where = array($options['where']);
				//print_r($options['where']);
				//exit;
				if(count($where) > 0)
				{
					$where = current($where);
					$sql .= " where ";
					$once=1;
					foreach($where as $k =>$v)
					{
						$sql .= ($once) ?  " $k = '$v'" : " and $k = '$v'";	
						$once=0;
					}	
				}
			}
	
	
			if(array_key_exists('orderby',$options))
			{
				$orderby = array($options['orderby']);
				//print_r($options['where']);//exit;
				if(count($orderby) > 0)
				{
					$orderby = current($orderby);
					$sql .= " order by ";
					$once=1;
					foreach($orderby as $k =>$v)
					{
						$sql .= ($once) ?  " $k $v" : " , $k  $v ";	
						$once=0;
					}	
				}
			}
		}
		//echo $sql;exit;
		$query = $this->db->query($sql);
//		echo $this->db->last_query();
		return $query; 
    }

	function commonQuery($sql)
    {
		$this->Common_model->cargar_base_de_datos($this->grupo_base_datos_activo());
		//$this->Common_model->cargar_base_de_datos('sucursal1');
		$query = $this->db->query($sql);	
	    return $query; 
    }

    function add_question()
    {
		$user_id =1;
       $data = array(
	   'subject_id' => $_POST['subject'],'quest_title' => $_POST['question'],'quest_date' => time(),  
	   'quest_status' => 'Y','visibility' => $_POST['visibility'],'quest_author' => $user_id  );
		$this->db->insert('questions', $data); 
		
		$quest_id=$this->db->insert_id();
		
		$data = array( 'quest_id' => $quest_id,  'ans_desc' => $_POST['answer1'], 'ans_status' => 'Y', 'is_correct' => 'Y' );
		$this->db->insert('answers', $data); 
		
		$data = array( 'quest_id' => $quest_id,  'ans_desc' => $_POST['answer2'], 'ans_status' => 'Y', 'is_correct' => 'N' );
		$this->db->insert('answers', $data); 
		
		$data = array( 'quest_id' => $quest_id,  'ans_desc' => $_POST['answer3'], 'ans_status' => 'Y', 'is_correct' => 'N' );
		$this->db->insert('answers', $data); 
		
		$data = array( 'quest_id' => $quest_id,  'ans_desc' => $_POST['answer4'], 'ans_status' => 'Y', 'is_correct' => 'N' );
		$this->db->insert('answers', $data); 
		
    }

	function commonInsert($tbl,$data)
    {
        //$data = array(  'subject_id' => $_POST['subject'],'quest_title' => $_POST['question']);
		$this->db->insert($tbl, $data); 
		return $this->db->insert_id();
    }
	function commonUpdate($tbl,$data,$fld,$id)
    {
        //$data = array(  'subject_id' => $_POST['subject'],'quest_title' => $_POST['question']);
		$this->db->where($fld, $id);
		$this->db->update($tbl, $data); 
		return $this->db->affected_rows();
    }

	function commonDelete($tbl,$rowid,$fld)
	{
		//$data = array('quest_status' => $task);
		//echo $fld;	
		$this->db->where_in($fld , $rowid);
		$this->db->delete($tbl);
		return $this->db->affected_rows();
	}
	function commonbulkstatus($tbl,$rowid,$fld,$status)
	{
		$data = array('status' => $status);
		$this->db->where_in($fld , $rowid);
		$this->db->update($tbl, $data );
		return $this->db->affected_rows();
	}

	

	function show_all_questions($whr = NULL,$pager = false)
    {
		$sql = "select qs.*,cat.cat_name as subject ,users.user_name author	from questions qs
				inner join category cat on cat.cat_id=qs.subject_id
				inner join users on users.user_id = qs.quest_author	";
		if($whr != NULL)
		{ 
			if(count($whr) > 0)
			{
				$sql .= " where ";
				$once=1;
				foreach($whr as $k =>$v)
				{
					$sql .= ($once) ?  " $k = '$v'" : " and $k = '$v'";	
					$once=0;
				}	
			}
		}
		$query = $this->db->query($sql);
//		echo $this->db->last_query();
		return $query; 
    }

	function show_quest_subjects()
    {
		$sql = "select cat.cat_id, cat.cat_name as subject from questions qs
				inner join category cat on cat.cat_id=qs.subject_id
				group by cat.cat_id ";
		$query = $this->db->query($sql);	
	    return $query; 
    }

	function show_quest_dates()
    {
		$sql = "select qs.quest_date,from_unixtime(qs.quest_date,'%d/%m/%Y') as newdate
				from questions qs
				inner join category cat on cat.cat_id=qs.subject_id
				group by newdate ";
		$query = $this->db->query($sql);	
	    return $query; 
    }

	function show_quest_authors()
    {
		$sql = "select qs.quest_author	,users.user_name author
				from questions qs
				inner join users on users.user_id = qs.quest_author
				group by qs.quest_author ";
		$query = $this->db->query($sql);	
	    return $query; 
    }
	function set_status($qid,$task)
	{
		$data = array('quest_status' => $task);
		$this->db->where('quest_id' , $qid);
		$this->db->update('questions', $data );
		return $this->db->affected_rows();
	}
	function set_bulkstatus($qid,$task)
	{
		$data = array('quest_status' => $task);
		$this->db->where_in('quest_id' , $qid);
		$this->db->update('questions', $data );
		return $this->db->affected_rows();
	}
	public function desactivarUsuariosExceptoAdmin() {
		$this->db->where('user_id !=', 1); // Excluye al usuario con id = 1, que es el administrador
		$this->db->update('users', array('estado' => 'Inactivo')); // Actualiza el campo 'estado' a 'Inactivo' para desactivar los usuarios
		$secondaryDb = $this->load->database('chinandega', TRUE);
		$secondaryDb->where('user_id !=', 1); // Excluye al usuario con id = 1, que es el administrador
		$secondaryDb->update('users', array('estado' => 'Inactivo')); // Actualiza el campo 'user_status' a 'N' para desactivar los usuarios
		$secondaryDb = $this->load->database('chinandega', FALSE);
	}
	
	public function activarDesactivarUsuariosExceptoAdmin($estado) {
		$this->db->where('user_id !=', 1); // Excluye al usuario con id = 1, que es el administrador
		$this->db->update('users', array('estado' => $estado)); // Actualiza el campo 'estado' según el valor recibido
		$secondaryDb = $this->load->database('chinandega', TRUE);
		$secondaryDb->where('user_id !=', 1); // Excluye al usuario con id = 1, que es el administrador
		$secondaryDb->update('users', array('estado' => $estado)); // Actualiza el campo 'user_status' según el valor recibido
		$secondaryDb = $this->load->database('chinandega', FALSE);
	}

	//Consultas de Carteras
	function get_dias_atraso($id_prestamo){
		
		$fe_hoy_f = $this->global_lib->get_default_date("", time());////////
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);////////
		$sql1= "SELECT l.loan_id,l.time_periods, l.loan_date as fec_pago, l.cobranza, l.frecuencia as frec, l.fecha_primer_cuota as fe_pricuota, l.total_amount_deposite as CantDepositada, casignada as cuota 
		FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and l.loan_id = $id_prestamo";
		$diasatrasoT = 0;
		$query1 = $this->db->query($sql1);

		$sql2 = "SELECT id_feriado, fecha FROM feriado";
		$query2 = $this->db->query($sql2);

		if ($query1->num_rows() > 0) {
			$rowCC = $query1->row();
			$frecuencia = $rowCC->frec;
			//$periodoMeses = $rowCC->tp;
			$fecha_primerCuota = $rowCC->fe_pricuota;
			$cobranza = $rowCC->cobranza;
			$fechaPagoNoSemanal = $rowCC->fec_pago;
			$time_periods = $rowCC->time_periods;
			if($frecuencia == 7) {
				$CantPagos = floatval($time_periods) * 4;
				$sumarsemana = 1;
				$plazosuma = 'week';
				$dias_cuota = 7;
			}else if($frecuencia == 15) {
				$CantPagos = floatval($time_periods) * 2;
					$sumarsemana = 2;
					$plazosuma = 'week';
					$dias_cuota = 14;
			}else if ($frecuencia == 30	){				
				$CantPagos = floatval($time_periods);	
				$sumarsemana = 4;
				$plazosuma = 'week';
				$dias_cuota = 28;
			}else if ($frecuencia == 1){			
				$CantPagos = floatval($time_periods) * 28;		
				$sumarsemana = 1;
				$plazosuma = 'days';
				$dias_cuota = 1;
			}

			$cuota_pagada = $rowCC->CantDepositada / $rowCC->cuota;
					///////////////		
			if (floor($cuota_pagada) == 0) {
				$sc = 1 * $sumarsemana;
			} else {
				$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
			}
			//Calculos segun frecuencia diaria
			$diasValidosAtrasados = 0;
			$dias_noCuentan = 0;
			if($frecuencia == 1){											
				$fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $fecha_primerCuota);
				$diasatraso = floor(($fe_hoy - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
				//Validar dias atrasado de acuerdo al campo cobranza															
				$fechapago = $fechaCuota;
				//$fechapago = strtotime('-'.$sumarsemana.' days', $fechapago);
				$diasFeriado = 0 ;
				for($s = 1; $s <= $diasatraso; $s++){
					$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
					$dia_val = mlx_get_lang(date('l', $fechapago));
					$fer = 0;
					foreach ($query2->result() as $row2) {
						//A partir de fecha de proximo pago
						if($row2->fecha == $fechapago){
							$fer = 1;
							$diasFeriado = $diasFeriado +1;
						}
					}
					if($fer == 0){
						if($cobranza == "Lunes a Viernes"){
							if($dia_val == 'Sabado' || $dia_val == 'Domingo'){														
								//
							}else{                            
								$diasValidosAtrasados = $diasValidosAtrasados +1;
							}
						}else if($cobranza == "Lunes a Sabados"){
							if($dia_val == 'Domingo'){                        
								//
							}else{                            
								$diasValidosAtrasados = $diasValidosAtrasados +1;
							}
						}else if($cobranza == "Lunes a Domingo"){
							$diasValidosAtrasados = $diasValidosAtrasados +1;
						}
					}
				}
			//	$diasatrasoT = $diasValidosAtrasados;
			
				$diasatrasoT = $diasValidosAtrasados - $cuota_pagada;
				//Fin validar
				
			}else{
				$diasatrasoT = floor(($fe_hoy - strtotime('+' . $sc . ' ' . $plazosuma . '', $fechaPagoNoSemanal)) / (60 * 60 * 24));
				$ContadorPagos = 1;
											
				$fechaPaga =  $fechaPagoNoSemanal;
				//Se valida dias feriados
				for($s = 0; $ContadorPagos <= $CantPagos; $s++){
					$fer = 0;
					$fechaPaga = strtotime('+'.$sumarsemana.' week', $fechaPaga);
					foreach ($query2->result() as $row2) {
						//A partir de fecha de proximo pago
						if($row2->fecha == $fechaPaga){
							$fer = 1;
						}

					}  
					if($fer == 1)
						$dias_noCuentan = $dias_noCuentan + $dias_cuota;
					
					$ContadorPagos = $ContadorPagos + 1;
				}
				$diasatrasoT = $diasatrasoT - $dias_noCuentan;
			}

			return $diasatrasoT;

		}

	}

	function get_dias_atrasoSucu($id_prestamo, $sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		
		$fe_hoy_f = $this->global_lib->get_default_date("", time());////////
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);////////
		$sql1= "SELECT l.loan_id,l.time_periods, l.loan_date as fec_pago, l.cobranza, l.frecuencia as frec, l.fecha_primer_cuota as fe_pricuota, l.total_amount_deposite as CantDepositada, casignada as cuota 
		FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and l.loan_id = $id_prestamo";
		$diasatrasoT = 0;
		$query1 = $db_Select->query($sql1);

		$sql2 = "SELECT id_feriado, fecha FROM feriado";
		$query2 = $db_Select->query($sql2);

		if ($query1->num_rows() > 0) {
			$rowCC = $query1->row();
			$frecuencia = $rowCC->frec;
			//$periodoMeses = $rowCC->tp;
			$fecha_primerCuota = $rowCC->fe_pricuota;
			$cobranza = $rowCC->cobranza;
			$fechaPagoNoSemanal = $rowCC->fec_pago;
			$time_periods = $rowCC->time_periods;
			if($frecuencia == 7) {
				$CantPagos = floatval($time_periods) * 4;
				$sumarsemana = 1;
				$plazosuma = 'week';
				$dias_cuota = 7;
			}else if($frecuencia == 15) {
				$CantPagos = floatval($time_periods) * 2;
					$sumarsemana = 2;
					$plazosuma = 'week';
					$dias_cuota = 14;
			}else if ($frecuencia == 30	){				
				$CantPagos = floatval($time_periods);	
				$sumarsemana = 4;
				$plazosuma = 'week';
				$dias_cuota = 28;
			}else if ($frecuencia == 1){			
				$CantPagos = floatval($time_periods) * 28;		
				$sumarsemana = 1;
				$plazosuma = 'days';
				$dias_cuota = 1;
			}

			$cuota_pagada = $rowCC->CantDepositada / $rowCC->cuota;
					///////////////		
			if (floor($cuota_pagada) == 0) {
				$sc = 1 * $sumarsemana;
			} else {
				$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
			}
			//Calculos segun frecuencia diaria
			$diasValidosAtrasados = 0;
			$dias_noCuentan = 0;
			if($frecuencia == 1){											
				$fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $fecha_primerCuota);
				$diasatraso = floor(($fe_hoy - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
				//Validar dias atrasado de acuerdo al campo cobranza															
				$fechapago = $fechaCuota;
				//$fechapago = strtotime('-'.$sumarsemana.' days', $fechapago);
				$diasFeriado = 0 ;
				for($s = 1; $s <= $diasatraso; $s++){
					$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
					$dia_val = mlx_get_lang(date('l', $fechapago));
					$fer = 0;
					foreach ($query2->result() as $row2) {
						//A partir de fecha de proximo pago
						if($row2->fecha == $fechapago){
							$fer = 1;
							$diasFeriado = $diasFeriado +1;
						}
					}
					if($fer == 0){
						if($cobranza == "Lunes a Viernes"){
							if($dia_val == 'Sabado' || $dia_val == 'Domingo'){														
								//
							}else{                            
								$diasValidosAtrasados = $diasValidosAtrasados +1;
							}
						}else if($cobranza == "Lunes a Sabados"){
							if($dia_val == 'Domingo'){                        
								//
							}else{                            
								$diasValidosAtrasados = $diasValidosAtrasados +1;
							}
						}else if($cobranza == "Lunes a Domingo"){
							$diasValidosAtrasados = $diasValidosAtrasados +1;
						}
					}
				}
			//	$diasatrasoT = $diasValidosAtrasados;
			
				$diasatrasoT = $diasValidosAtrasados - $cuota_pagada;
				//Fin validar
				
			}else{
				$diasatrasoT = floor(($fe_hoy - strtotime('+' . $sc . ' ' . $plazosuma . '', $fechaPagoNoSemanal)) / (60 * 60 * 24));
				$ContadorPagos = 1;
											
				$fechaPaga =  $fechaPagoNoSemanal;
				//Se valida dias feriados
				for($s = 0; $ContadorPagos <= $CantPagos; $s++){
					$fer = 0;
					$fechaPaga = strtotime('+'.$sumarsemana.' week', $fechaPaga);
					foreach ($query2->result() as $row2) {
						//A partir de fecha de proximo pago
						if($row2->fecha == $fechaPaga){
							$fer = 1;
						}

					}  
					if($fer == 1)
						$dias_noCuentan = $dias_noCuentan + $dias_cuota;
					
					$ContadorPagos = $ContadorPagos + 1;
				}
				$diasatrasoT = $diasatrasoT - $dias_noCuentan;
			}

			return $diasatrasoT;

		}

	}

	function get_carteraMoraCorriente($id_user){
		$this->load->model('Cartera_model');
		$rows = $this->Cartera_model->get_rows('corriente', $id_user);
		$numeroClientes = 0;
		$saldoPendientes = 0;
		$sumCteNuevo = 0;
		$sumRenovados = 0;
		$mes_actual = date('m', time());
		$anio_actual = date('Y', time());

		foreach ($rows as $row) {
			$numeroClientes++;
			$saldoPendientes += (float) $row->saldo_pendiente;
			$mes_loan = date('m', (int) $row->fe_aprobacion);
			$anio_loan = date('Y', (int) $row->fe_aprobacion);
			if ($mes_actual == $mes_loan && $anio_actual == $anio_loan && (int) $row->ciclo == 1) {
				$sumCteNuevo++;
			}
			if ($mes_actual == $mes_loan && $anio_actual == $anio_loan && (int) $row->ciclo > 1) {
				$sumRenovados++;
			}
		}

		return array(
			'CteMoraCorriente' => $numeroClientes,
			'SaldoPendienteCorriente' => $saldoPendientes,
			'SumCteNuevos' => $sumCteNuevo,
			'SumCteRenovados' => $sumRenovados
		);

		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		$sql= "select loan_id, cst.ciclo, frecuencia as frec,fe_aprobacion,loan_date as fec_pago, fecha_primer_cuota as fe_pricuota,casignada as cuota, total_amount_deposite as CantDepositada from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento >= $fe_hoy and cst.asignado = $id_user";
		$query = $this->db->query($sql);

		$numeroClientes = 0;
		$saldoPendientes = 0;
		$sumCteNuevo = 0;
		$sumRenovados = 0;
		
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$diasAtrasados = $this->get_dias_atraso($row->loan_id);
				if($diasAtrasados > 0)
				{
					$numeroClientes = $numeroClientes + 1;
					$frecuencia = $row->frec;
					if($frecuencia == 7) {
						$dias_cuota = 7;
					}else if($frecuencia == 15) {
							$dias_cuota = 14;
						}
						else if ($frecuencia == 30	){
							$dias_cuota = 28;
						}else if ($frecuencia == 1){
							$dias_cuota = 1;
						}
					//Queda pendienta analizar saldos principales, al momento esta agregado el interes, no solo es principal
					$cuota_pagada = $row->CantDepositada / $row->cuota;

					
					
					if($frecuencia == 1)
						$transcurrido = floor((time() - $row->fe_pricuota));
					else
						$transcurrido = floor((time() - $row->fec_pago));
						

					$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
					$cuota_al_dia = $ptranscurridodias / $dias_cuota;
					$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
					$saldo_mora = $cuota_atrasada * $row->cuota;
					$saldoPendientes = $saldoPendientes + $saldo_mora;
				}

				$mes_actual = date('m',time());
				$anio_actual = date('Y',time());

				$mes_loan = date('m',$row->fe_aprobacion);
				$anio_loan = date('Y',$row->fe_aprobacion);

				if($mes_actual == $mes_loan && $anio_actual == $anio_loan && $row->ciclo == 1)
					$sumCteNuevo = $sumCteNuevo + 1;

				if($mes_actual == $mes_loan && $anio_actual == $anio_loan && $row->ciclo > 1)
					$sumRenovados = $sumRenovados + 1;



			}
		}

		return array(
			'CteMoraCorriente' => $numeroClientes,
			'SaldoPendienteCorriente' => $saldoPendientes,
			'SumCteNuevos' => $sumCteNuevo,
			'SumCteRenovados' => $sumRenovados

		);
	}

	function get_carteraMoraCorrienteSucu($sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

		$sql= "select loan_id, cst.ciclo, frecuencia as frec,fe_aprobacion,loan_date as fec_pago, fecha_primer_cuota as fe_pricuota,casignada as cuota, total_amount_deposite as CantDepositada from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento >= $fe_hoy";
		$query = $db_Select->query($sql);

		$numeroClientes = 0;
		$saldoPendientes = 0;
		$sumCteNuevo = 0;
		$sumRenovados = 0;
		
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$diasAtrasados = $this->get_dias_atrasoSucu($row->loan_id,$sucursal);
				if($diasAtrasados > 0)
				{
					$numeroClientes = $numeroClientes + 1;
					$frecuencia = $row->frec;
					if($frecuencia == 7) {
						$dias_cuota = 7;
					}else if($frecuencia == 15) {
							$dias_cuota = 14;
						}
						else if ($frecuencia == 30	){
							$dias_cuota = 28;
						}else if ($frecuencia == 1){
							$dias_cuota = 1;
						}
					//Queda pendienta analizar saldos principales, al momento esta agregado el interes, no solo es principal
					$cuota_pagada = $row->CantDepositada / $row->cuota;

					
					
					if($frecuencia == 1)
						$transcurrido = floor((time() - $row->fe_pricuota));
					else
						$transcurrido = floor((time() - $row->fec_pago));
						

					$ptranscurridodias = floor($transcurrido / (60 * 60 * 24));
					$cuota_al_dia = $ptranscurridodias / $dias_cuota;
					$cuota_atrasada = floor($cuota_al_dia) - $cuota_pagada;
					$saldo_mora = $cuota_atrasada * $row->cuota;
					$saldoPendientes = $saldoPendientes + $saldo_mora;
				}

				$mes_actual = date('m',time());
				$anio_actual = date('Y',time());

				$mes_loan = date('m',$row->fe_aprobacion);
				$anio_loan = date('Y',$row->fe_aprobacion);

				if($mes_actual == $mes_loan && $anio_actual == $anio_loan && $row->ciclo == 1)
					$sumCteNuevo = $sumCteNuevo + 1;

				if($mes_actual == $mes_loan && $anio_actual == $anio_loan && $row->ciclo > 1)
					$sumRenovados = $sumRenovados + 1;



			}
		}

		return array(
			'CteMoraCorriente' => $numeroClientes,
			'SaldoPendienteCorriente' => $saldoPendientes,
			'SumCteNuevos' => $sumCteNuevo,
			'SumCteRenovados' => $sumRenovados

		);
	}


	function get_carteraVencida($id_user){
		$this->load->model('Cartera_model');
		$rows = $this->Cartera_model->get_rows('vencida', $id_user);
		$cteVencidos = 0;
		$sumCarteraVen = 0;
		foreach ($rows as $row) {
			$cteVencidos++;
			$sumCarteraVen += (float) $row->saldo_total;
		}
		return array(
			'CteCarterVencida' => $cteVencidos,
			'sumCarteraVencida' => $sumCarteraVen
		);

		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

	/*	$sql= "select count(*) as sumVencidos, sum(principal_amount - (total_amount_deposite - (total_amount_deposite * porcentaje_interes))) as sumCarteraVencida from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento < $fe_hoy and cst.asignado = $id_user";
		*/
		//Peticion por mymtfinanci de cartera vencida muestre capital + interes
		$sql= "select count(*) as sumVencidos, sum( total_monto_pagar - total_amount_deposite) as sumCarteraVencida from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento < $fe_hoy and cst.asignado = $id_user";
		
		$query = $this->db->query($sql);
		$cteVencidos = 0;
		$sumCarteraVen = 0;
		if ($query->num_rows() > 0) {
			$rowCV = $query->row();
			$cteVencidos = $rowCV->sumVencidos;
			$sumCarteraVen = $rowCV->sumCarteraVencida; 		
		
		}
		return array(
			'CteCarterVencida' => $cteVencidos,
			'sumCarteraVencida' => $sumCarteraVen
		);

	}

	function get_carteraVencidaSucu($sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);

	/*	$sql= "select count(*) as sumVencidos, sum(principal_amount - (total_amount_deposite - (total_amount_deposite * porcentaje_interes))) as sumCarteraVencida from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento < $fe_hoy and cst.asignado = $id_user";
		*/
		//Peticion por mymtfinanci de cartera vencida muestre capital + interes
		$sql= "select count(*) as sumVencidos, sum( total_monto_pagar - total_amount_deposite) as sumCarteraVencida from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento < $fe_hoy";
		
		$query = $db_Select->query($sql);
		$cteVencidos = 0;
		$sumCarteraVen = 0;
		if ($query->num_rows() > 0) {
			$rowCV = $query->row();
			$cteVencidos = $rowCV->sumVencidos;
			$sumCarteraVen = $rowCV->sumCarteraVencida; 		
		
		}
		return array(
			'CteCarterVencida' => $cteVencidos,
			'sumCarteraVencida' => $sumCarteraVen
		);

	}


	function get_ClientesCancelados($id_user){

		//Calculos del mes en curso	
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		
		$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date, 'start');
		$sql= "select count(*) as sumCancelados from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) <= round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_cancelacion >= $star and cst.asignado = $id_user";
		$query = $this->db->query($sql);
		$cteCancelados = 0;
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$cteCancelados = $row->sumCancelados;
		
		}
		return array(
			'CteCancelados' => $cteCancelados,
		);

	}
	function get_ClientesCanceladosSucu($sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		//Calculos del mes en curso	
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		
		$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date, 'start');
		$sql= "select count(*) as sumCancelados from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) <= round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_cancelacion >= $star";
		$query = $db_Select->query($sql);
		$cteCancelados = 0;
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$cteCancelados = $row->sumCancelados;
		
		}
		return array(
			'CteCancelados' => $cteCancelados,
		);

	}

	function get_recuperacionPrincipalMes($id_user){
		//Calculos del mes en curso	
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		//$mes_anterior = $mes_actual -1;
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		
		$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date, 'start');
		$sumPrincipal = 0;

		//$sql= "SELECT sum(principal) as sumaPri from loan_payments where nota_credi <> 'Y' and payment_date >= $star and user_id = $id_user";
    	//$sql= "SELECT sum(lp.principal) as sumaPri FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID  inner join loan_payments as lp on l.loan_id = lp.loan_id where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and cst.asignado = $id_user and lp.nota_credi <> 'Y' and lp.payment_date >= $star";
		//Peticion solicitada por mymtfincia mostra interes + capital de recuperacion mes	
		$sql= "SELECT sum(lp.deposit_amount) as sumaPri FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID  inner join loan_payments as lp on l.loan_id = lp.loan_id where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and cst.asignado = $id_user and lp.nota_credi <> 'Y' and lp.payment_date >= $star";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$sumPrincipal = $row->sumaPri;		
		}
		
		return array(
			'SumaPrincipal' => $sumPrincipal
		);

	}
	function get_recuperacionPrincipalMesSucu($sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		//Calculos del mes en curso	
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		//$mes_anterior = $mes_actual -1;
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		
		$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date, 'start');
		$sumPrincipal = 0;

		//$sql= "SELECT sum(principal) as sumaPri from loan_payments where nota_credi <> 'Y' and payment_date >= $star and user_id = $id_user";
    	//$sql= "SELECT sum(lp.principal) as sumaPri FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID  inner join loan_payments as lp on l.loan_id = lp.loan_id where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and cst.asignado = $id_user and lp.nota_credi <> 'Y' and lp.payment_date >= $star";
		//Peticion solicitada por mymtfincia mostra interes + capital de recuperacion mes	
		$sql= "SELECT sum(lp.deposit_amount) as sumaPri FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID  inner join loan_payments as lp on l.loan_id = lp.loan_id where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and lp.nota_credi <> 'Y' and lp.payment_date >= $star";
		
		$query = $db_Select->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$sumPrincipal = $row->sumaPri;		
		}
		
		return array(
			'SumaPrincipal' => $sumPrincipal
		);

	}
	function get_CteAsignados($id_user){
		$sumClientesAsig = 0;

		$sqlPrestamos = ("SELECT count(*) as sumCte FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and cst.asignado = $id_user and (round(total_monto_pagar) > round(total_amount_deposite))");
		$queryPrestamos = $this->db->query($sqlPrestamos);
		if ($queryPrestamos->num_rows() > 0) {
			$row = $queryPrestamos->row();
			$sumClientesAsig = $row->sumCte;
		}
		
		return array(
			'sumCteAsignados' => $sumClientesAsig
		);

	}
	function get_CteAsignadosSucu($sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		$sqlPrestamos = ("SELECT count(*) as sumCte FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and (round(total_monto_pagar) > round(total_amount_deposite))");
		$queryPrestamos = $db_Select->query($sqlPrestamos);
	//	$queryPrestamos = $this->Common_model->commonQuery("SELECT count(*) as sumCte FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and (round(total_monto_pagar) > round(total_amount_deposite))");
		
		if ($queryPrestamos->num_rows() > 0) {
			$row = $queryPrestamos->row();
			$sumClientesAsig = $row->sumCte;
		}
		
		return array(
			'sumCteAsignados' => $sumClientesAsig
		);

	}
	function get_SaldoCartera($id_user){
		$sumSaldoCartera = 0;

		$sqlPrestamos = ("SELECT sum(total_monto_pagar - total_amount_deposite) as sumSaldos FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and cst.asignado = $id_user and (round(total_monto_pagar) > round(total_amount_deposite))");
		$queryPrestamos = $this->db->query($sqlPrestamos);
		if ($queryPrestamos->num_rows() > 0) {
			$row = $queryPrestamos->row();
			$sumSaldoCartera = $row->sumSaldos;
		}
		
		return array(
			'sumSaldoCartera' => $sumSaldoCartera
		);

	}
	function get_SaldoCarteraSucu($sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		$sumSaldoCartera = 0;

		$sqlPrestamos = ("SELECT sum(total_monto_pagar - total_amount_deposite) as sumSaldos FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and (round(total_monto_pagar) > round(total_amount_deposite))");
		$queryPrestamos = $db_Select->query($sqlPrestamos);
		if ($queryPrestamos->num_rows() > 0) {
			$row = $queryPrestamos->row();
			$sumSaldoCartera = $row->sumSaldos;
		}
		
		return array(
			'sumSaldoCartera' => $sumSaldoCartera
		);

	}
	function get_saldoCarteraPrincipal($id_user){
		$saldoCarteraPrincipal = 0;

		/*$sql= "select sum(principal_amount - (total_amount_deposite - (total_amount_deposite * porcentaje_interes))) as sumSaldoPrin from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and cst.asignado = $id_user";
*/		$sql= "select sum(principal_amount - (principal_amount / total_monto_pagar * total_amount_deposite)) as sumSaldoPrin from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loan_type='personal'
			and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and cst.asignado = $id_user";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$rowCP = $query->row();
			$saldoCarteraPrincipal = $rowCP->sumSaldoPrin;		
		
		}
		return array(
			'sumCarteraPrincipal' => $saldoCarteraPrincipal
		);

	}
	function get_saldoCarteraPrincipalSucu($sucursal){

		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		$saldoCarteraPrincipal = 0;

		$sql= "select sum(principal_amount - (principal_amount / total_monto_pagar * total_amount_deposite)) as sumSaldoPrin from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID
				where loan_type='personal'
			and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open'";
		$query = $db_Select->query($sql);
		if ($query->num_rows() > 0) {
			$rowCP = $query->row();
			$saldoCarteraPrincipal = $rowCP->sumSaldoPrin;		
		
		}
		return array(
			'sumCarteraPrincipal' => $saldoCarteraPrincipal
		);

	}
	function get_DesembolsoMes($id_user){
		//Calculos del mes en curso	
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		//$mes_anterior = $mes_actual -1;
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		
		$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date, 'start');
		$sumDesem = 0;

		$sql= "select sum(principal_amount) as sumDesembolso from loans
		inner join customers cst on cst.customer_ID=loans.customer_ID
		where loan_type='personal' and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and cst.asignado = $id_user and fe_aprobacion >= $star";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$sumDesem = $row->sumDesembolso;		
		}
		
		return array(
			'sumDesembolsosMes' => $sumDesem
		);

	}
	function get_DesembolsoMesSucu($sucursal){
		
		$this->load->library('Global_lib');
		$data['myHelpers'] = $this;
		$this->load->model('Common_model');
		$this->load->helper('text');
		
		$db_Select = $this->load->database($sucursal,TRUE);

		//Calculos del mes en curso	
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		//$mes_anterior = $mes_actual -1;
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		
		$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date, 'start');
		$sumDesem = 0;

		$sql= "select sum(principal_amount) as sumDesembolso from loans
		inner join customers cst on cst.customer_ID=loans.customer_ID
		where loan_type='personal' and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fe_aprobacion >= $star";
		$query = $db_Select->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$sumDesem = $row->sumDesembolso;		
		}
		
		return array(
			'sumDesembolsosMes' => $sumDesem
		);

	}
	//Funciones para el detalle de proyeciones
	function get_cobrosDelDia($id){
		$this->load->model('Cartera_model');
		$rows = $this->Cartera_model->get_rows('cobros_hoy', $id);
		return array(
			'CobrosDelDia' => count($rows)
		);

		$fe_hoy_f = $this->global_lib->get_default_date("", time());////////
		$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);////////
		$dia_hoy = mlx_get_lang(date('l', time()));

		$CuentasCobrarHoy = 0;
		$sql = "select count(*) as total_cobro
			from loans l inner join customers cst on cst.customer_ID=l.customer_ID
			where l.loan_status = 'open' and cst.asignado = $id and (l.dia_pago = '$dia_hoy' || l.frecuencia = 1) and l.fecha_vencimiento >= '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
			order by l.loan_id asc";

			$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$CuentasCobrarHoy = $row->total_cobro;	
		}
		
		return array(
			'CobrosDelDia' => $CuentasCobrarHoy
		);
	}
	function get_pagosIngresadosHoy($id){
		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$PagosIngresados = 0;
		/*$sql = "select count(*) as totalPagosHoy
		from loan_payments lp
		where lp.nota_credi <> 'Y' and lp.user_id = $id and lp.entry_date = '$fe_hoy_f' and lp.deposit_amount > 0 group by lp.id_recibo
		";*/
		$sql = "select lp.loan_id
		from loan_payments lp inner join customers cst on cst.customer_ID=lp.customer_ID
		where lp.nota_credi <> 'Y' and cst.asignado = $id and lp.entry_date = '$fe_hoy_f' and lp.deposit_amount > 0 group by lp.id_recibo
		";

			$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$PagosIngresados = $query->num_rows();
			//$PagosIngresados = $row->totalPagosHoy;	
		}
		
		return array(
			'pagosIngresadosHoy' => $PagosIngresados
		);
	}

	function get_clienteMesAnterior($id){
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		

		$fe_temp2 = '01/'.$mes_actuaL.'/'.$anio_actual;
		$fe_start2 = $this->global_lib->get_timestamp_from_date($fe_temp2);

		$fe_hoy_f = $this->global_lib->get_default_date("", time());
		$ClienteAnte = 0;
		$sql = "select count(*) as sum_cte_ante from loans as l inner join customers as cst on l.customer_ID = cst.customer_ID and cst.asignado = $id and l.fe_aprobacion < $fe_start2 and cst.estado_cte = 'aprobado' and l.loan_status='open' and round(l.total_amount_deposite) < round(l.total_monto_pagar)";

			$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$ClienteAnte = $row->sum_cte_ante;	
		}
		
		return array(
			'ClientesAnte' => $ClienteAnte
		);
	}
	function get_clientesMesActual($id){
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
		

		$fe_temp2 = '01/'.$mes_actuaL.'/'.$anio_actual;
		$fe_start2 = $this->global_lib->get_timestamp_from_date($fe_temp2);
		$CteMes = 0;
		$sql = "select count(*) as sumCteMes from loans as l inner join customers as cst on l.customer_ID = cst.customer_ID and cst.asignado = $id and cst.estado_cte = 'aprobado' and l.loan_status='open' and l.fe_aprobacion >= $fe_start2 and round(l.total_amount_deposite) < round(l.total_monto_pagar)";

			$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$CteMes = $row->sumCteMes;	
		}
		
		return array(
			'cteMesActual' => $CteMes
		);
	}

	function get_dias_atrasoMesAnterior($id_prestamo){
		//verificar dado de alta mes anterior
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		$mes_anterior = $mes_actual -1;
		if($mes_anterior == 0){
			$mes = '12';
			$anio_actual = $anio_actual -1;
		}
		if($mes_anterior < 10)
			$mes = '0'.$mes_anterior;
		else
			$mes = $mes_anterior;

		$fe_temp = '01/'.$mes.'/'.$anio_actual;
		$fe_t = $this->global_lib->get_timestamp_from_date($fe_temp);
		$num_dias_mes_ante = date('t', $fe_t);//num de dias en el mes
		$start_date = '01/'.$mes.'/'.$anio_actual;
		$end_date = $num_dias_mes_ante.'/'.$mes.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date);
		$end = $this->global_lib->get_timestamp_from_date($end_date);


		$sql1= "SELECT l.loan_id, l.loan_date as fec_pago, l.cobranza, l.frecuencia as frec, l.fecha_primer_cuota as fe_pricuota, l.total_amount_deposite as CantDepositada, casignada as cuota 
		FROM customers as cst inner join loans as l on cst.customer_ID = l.customer_ID where l.loan_status = 'open' and cst.estado_cte = 'aprobado' and l.loan_id = $id_prestamo";

		$query1 = $this->db->query($sql1);
		if ($query1->num_rows() > 0) {
			$rowCC = $query1->row();
			$frecuencia = $rowCC->frec;
			//$periodoMeses = $rowCC->tp;
			$fecha_primerCuota = $rowCC->fe_pricuota;
			$cobranza = $rowCC->cobranza;
			$fechaPagoNoSemanal = $rowCC->fec_pago;
			if($frecuencia == 7) {		
				$sumarsemana = 1;
				$plazosuma = 'week';
				$dias_cuota = 7;
			}else if($frecuencia == 15) {
					$sumarsemana = 2;
					$plazosuma = 'week';
					$dias_cuota = 14;
			}else if ($frecuencia == 30	){				
				$sumarsemana = 4;
				$plazosuma = 'week';
				$dias_cuota = 28;
			}else if ($frecuencia == 1){				
				$sumarsemana = 1;
				$plazosuma = 'days';
				$dias_cuota = 1;
			}

			$cuota_pagada = $rowCC->CantDepositada / $rowCC->cuota;
					///////////////		
			if (floor($cuota_pagada) == 0) {
				$sc = 1 * $sumarsemana;
			} else {
				$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
			}
			//Calculos segun frecuencia diaria
			$diasValidosAtrasados = 0;
			if($frecuencia == 1){											
				$fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $fecha_primerCuota);
				$diasatraso = floor(($end - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
				//Validar dias atrasado de acuerdo al campo cobranza															
				$fechapago = $fechaCuota;
				//$fechapago = strtotime('-'.$sumarsemana.' days', $fechapago);
				for($s = 1; $s <= $diasatraso; $s++){
					$fechapago = strtotime('+'.$dias_cuota.' days', $fechapago);
					$dia_val = mlx_get_lang(date('l', $fechapago));
					if($cobranza == "Lunes a Viernes"){
						if($dia_val == 'Sabado' || $dia_val == 'Domingo'){														
							//
						}else{                            
							$diasValidosAtrasados = $diasValidosAtrasados +1;
						}
					}else if($cobranza == "Lunes a Sabados"){
						if($dia_val == 'Domingo'){                        
							//
						}else{                            
							$diasValidosAtrasados = $diasValidosAtrasados +1;
						}
					}else if($cobranza == "Lunes a Domingo"){
						$diasValidosAtrasados = $diasValidosAtrasados +1;
					}
				}
				$diasatrasoT = $diasValidosAtrasados;
				//Fin validar
				
			}else{
				$diasatrasoT = floor(($end - strtotime('+' . $sc . ' ' . $plazosuma . '', $fechaPagoNoSemanal)) / (60 * 60 * 24));
			}

			return $diasatrasoT;

		}

	}
	
	function get_Mora_Corriente_Vencidos_MesAnterior($id_user){

		//verificar dado de alta mes anterior
		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());
		$mes_anterior = $mes_actual -1;
		if($mes_anterior == 0){
			$mes = '12';
			$anio_actual = $anio_actual -1;
		}
		if($mes_anterior < 10)
			$mes = '0'.$mes_anterior;
		else
			$mes = $mes_anterior;

		$fe_temp = '01/'.$mes.'/'.$anio_actual;
		$fe_t = $this->global_lib->get_timestamp_from_date($fe_temp);
		$num_dias_mes_ante = date('t', $fe_t);//num de dias en el mes
		$start_date = '01/'.$mes.'/'.$anio_actual;
		$end_date = $num_dias_mes_ante.'/'.$mes.'/'.$anio_actual;
		$star = $this->global_lib->get_timestamp_from_date($start_date);
		$end = $this->global_lib->get_timestamp_from_date($end_date);

		$sql= "select loan_id, cst.ciclo, frecuencia as frec,fe_aprobacion, fecha_primer_cuota as fe_pricuota,casignada as cuota, total_amount_deposite as CantDepositada from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento > $end and cst.asignado = $id_user";
		$query = $this->db->query($sql);
		

		$numCte_moraC_mesAnterior = 0;
		$numCte_vencidos_mesAnterior = 0;
		
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$diasAtrasados = $this->get_dias_atrasoMesAnterior($row->loan_id);
				if($diasAtrasados > 0)
				{
					$numCte_moraC_mesAnterior = $numCte_moraC_mesAnterior + 1;
					
				}
			}
		}
		$sql2= "select count(*) as sumVencidos from loans
					inner join customers cst on cst.customer_ID=loans.customer_ID
					where loan_type='personal'
				and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open' and fecha_vencimiento < $end and cst.asignado = $id_user";
		$query2 = $this->db->query($sql2);
		if ($query2->num_rows() > 0) {
			$rowCV = $query2->row();
			$numCte_vencidos_mesAnterior = $rowCV->sumVencidos;	
		}

		$totales = $numCte_moraC_mesAnterior + $numCte_vencidos_mesAnterior;
		return array(
			'total_Mora_Corriente_Ven' => $totales

		);
	}


}
