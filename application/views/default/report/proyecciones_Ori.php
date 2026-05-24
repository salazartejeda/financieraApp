
<style type="text/css">

@media print{
	
	.content-wrapper {width:100%;}
	.content, .invoice .row .col-xs-12{padding:0;}
	.invoice{
		padding:0;
		/*border:1px solid #ccc;*/
		/*margin-left:-230px;*/
	}
	.invoice .row{
		margin-left:0;
		margin-right:0;
	}
	.content-wrapper{
		margin-left:0px;
	}
	
	/*.table-responsive ,.table{
		overflow-x: inherit;
	}*/
	.table{
		table-layout: fixed;
		font-size:10px;
	}
	.table th, td {
		white-space: normal;
		word-wrap: break-word;
	}
}
</style>
<?php $this->load->view("default/header-top");?>

<?php $this->load->view("default/sidebar-left");?>

	<?php 
	
		//$loan_type = 'all';
		$loan_date = 'all';
		if(isset($_POST['submit']))
		{
		//	$loan_type = $_POST['loan_type'];
			$loan_date = $_POST['loan_date'];
		}
		
	?>
	
  <div class="content-wrapper">
  
	<section class="content-header">
	  <h1>Proyecciones</h1>
	  
	</section>
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>
		<div class="row">
			<div class="col-md-12">
			<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/detalle_proyeccion',$attributes); ?>
							<div class="row">
								<div class="col-md-12">
									<div class="row">
										<div class="col-sm-4">
											<input type="radio" name="loan_date" <?php if($loan_date == 'all') echo 'checked="checked"'; ?> value="all" id="all"><label for="dia">&nbsp;&nbsp;Todos:</label>
											<div class="form-group all_container" style="width:50%;">												

											</div>
										</div>
										<div class="col-sm-4">
										<input type="radio" name="loan_date" <?php if($loan_date == 'b_gestor') echo 'checked="checked"'; ?> value="b_gestor" id="b_gestor"><label for="dia">&nbsp;&nbsp;Gestores:</label>
											
											<div class="form-group container_gestor" style="width:70%;">
											<!--<label for="usuario_list">Seleccionar Gestor</label>-->
											<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
												<option value="0"><?php echo mlx_get_lang('seleccionar gestor'); ?></option>
												<?php
												if (isset($usuarios_lista) && $usuarios_lista->num_rows() > 0) {
													foreach ($usuarios_lista->result() as $row) {
														if ($tipo_b == $row->user_id) {
															$m = "Selected";
														} else {
															$m = "";
														}
														echo "<option value='" . $row->user_id . "' $m>$row->codigo $row->nombres</option>";
													}
												}
												?>

											</select>		

											</div>
										</div>
									</div>									
								</div>
								<div class="col-md-12">
									<div class="">
									  <input type="submit" class="btn btn-primary" name="submit" value="Generar" >
									  <?php if($this->session->userdata('repor_exp') == 'Y'){ ?> 
									  	<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
									<?php } ?>
									<?php if($this->session->userdata('repor_imprimir') == 'Y'){ ?>
									  <a href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
									<?php } ?>

									</div>
									
								</div>
							 </div>
						</form>
				</div>				
			</div>
			</div>
		</div>
	</section>
						
	<!-- Main content -->
        <section class="content" id="CampoPrint">		
			<div class="invoice">			
          <!-- title row -->
			  <div class="row">
				<div class="col-xs-12">
								
				<h2 class="page-header" style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);">Proyeccion de meta y comparativos</h2>
				
				  <h2 class="page-header">				  	
					<small class="pull-right">Fecha: <?php echo $myHelpers->global_lib->get_default_date('',time()); ?></small>
					<p>Sucursal: <?php echo $nom_sucursal ?></p>
					
				  </h2>
				   
				</div><!-- /.col -->
			  </div>
         
          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Gestor</th>
				  <th>Cuentas del dia</th>
				  <th>Pagos Ingresados</th>
				  <th>Clientes mes anterior</th>
				  <th>Meta Global</th>
				  <th>Clientes Actuales</th>
				  <th>Desface o excedente</th>
				  <th>Crecimiento</th>
				  <th>Clientes en mora/vencidos mes anterior</th>
				  <th>Clientes en mora/vencidos actual</th>
				  <th>Mas/Menos clientes</th>
				  <th>Porcentaje</th>
				  <th>Recuperacion principal (C$)</th>
                </tr>
              </thead>
              <tbody>

<?php
//$this->output->cache(30);
$this->output->delete_cache();
if (isset($usuarios_lista) && $usuarios_lista->num_rows() > 0) {	
$tt_cuentas_dia = 0;
$tt_cuentas_cobradas = 0;
$tt_cte_mes_ant = 0;
$Mescte_anterior = 0;
$tt_global = 0;
$tt_cte_actuales = 0;
$tt_cte_cancelados_actuales = 0;
$tt_desface = 0;
$tt_crecimiento = 0;
//$tt_mora_mes_ante = 0;
//$tt_mora_mes_act = 0;
$tt_mas_menos_cte = 0;
$tt_porcentaje = 0;

$tt_mora_cc = 0;
$tt_mora_cc_actual = 0;
$tt_vencidos = 0;
$tt_vencidos_actual = 0;

$tt_suma_recuperacion = 0;

		$mes_actual = date('n',time());
		$anio_actual = date('Y',time());			
		if($mes_actual < 10)
			$mes_actuaL = '0'.$mes_actual;
		else
			$mes_actuaL = $mes_actual;
	
	$start_date = '01/'.$mes_actuaL.'/'.$anio_actual;
	$star1 = $this->global_lib->get_timestamp_from_date($start_date);

	$Todos_pagos = $this->Common_model->commonQuery("SELECT principal,loan_id,payment_date,deposit_amount from loan_payments where nota_credi <> 'Y'");

	$fe_hoy_f = $this->global_lib->get_default_date("", time());////////
	$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);////////
	$dia_hoy = mlx_get_lang(date('l', time()));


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
	
	//$mes_loan = date('n',$rowLA->loan_date);
	$start_date = '01/'.$mes.'/'.$anio_actual;
	$end_date = $num_dias_mes_ante.'/'.$mes.'/'.$anio_actual;

	$star = $this->global_lib->get_timestamp_from_date($start_date);
	$end = $this->global_lib->get_timestamp_from_date($end_date);
	//calculo mes actual
	$fe_temp2 = '01/'.$mes_actual.'/'.$anio_actual;
	//$fe_tt = $fe_t = $this->global_lib->get_timestamp_from_date($fe_temp2);
	$fe_tt  = $this->global_lib->get_timestamp_from_date($fe_temp2);
	$num_dias_mes_actual = date('t',$fe_tt);
	$fe_end = $num_dias_mes_actual.'/'.$mes_actual.'/'.$anio_actual;
	$fe_start2 = $this->global_lib->get_timestamp_from_date($fe_temp2);
	$fe_end2 = $this->global_lib->get_timestamp_from_date($fe_end,'end');
	//
	

	foreach ($usuarios_lista->result() as $row) {
	    if(isset($tipo_b) && $tipo_b == $row->user_id || $tipo_b == 0){
			$id = $row->user_id;
			$cod = $row->codigo;
			$nom_asin = explode(" ", $row->nombres);
			$ape_asin = explode(" ", $row->apellidos);
				
			$loans_asig = $this->Common_model->commonQuery("select loan_id,loan_date,fecha_vencimiento,casignada,frecuencia,time_periods,total_amount_deposite,total_monto_pagar from customers 
				inner join loans as loan on customers.customer_ID=loan.customer_ID  
				where customers.asignado =  $id and customers.estado_cte = 'aprobado' and loan.loan_status='open'");
			$num_asig = $loans_asig->num_rows();

			//SE toman todos los cte que no han pagado el total de prestamo
			$Cte_pendiente_pago = $this->Common_model->commonQuery("
			select dia_pago,loan_id,total_amount_deposite,total_monto_pagar,fecha_vencimiento,principal_amount,cst.asignado,loan_date from loans
				inner join customers cst on cst.customer_ID=loans.customer_ID  
				where loan_type='personal'
                and cst.asignado = $id
			and round(total_monto_pagar) > round(total_amount_deposite) and cst.estado_cte = 'aprobado' and loan_status = 'open'");
			
			$query = $this->Common_model->commonQuery("select count(*) as total_cobro
			from loans l inner join customers cst on cst.customer_ID=l.customer_ID
			where l.loan_status ='open' and loan_status = 'open' and cst.asignado = $id and l.dia_pago = '$dia_hoy' and l.fecha_vencimiento >= '$fe_hoy' and l.fe_prox_pago >= '$fe_hoy' and ROUND(l.total_monto_pagar) > ROUND(l.total_amount_deposite)
			order by l.loan_id asc");
			$row_cuenta = $query->row();
			$sum_loan_cobrar = $row_cuenta->total_cobro;
			$query2 = $this->Common_model->commonQuery("select lp.loan_id
			from loan_payments lp inner join customers cst on cst.customer_ID=lp.customer_ID
			where lp.nota_credi <> 'Y' and cst.asignado = $id and lp.entry_date = '$fe_hoy_f' and lp.deposit_amount > 0 group by lp.id_recibo
			");
			$row_cuenta_cobrado = $query2->row();
			//$sum_loan_cobrado = $row_cuenta_cobrado->total;
			$sum_loan_cobrado = $query2->num_rows();

			$sumDepo = 0;
			//$sum_loan_cobrar = 0;
			
			$suma_vencidos = 0;
			$suma_vencidos_actual = 0;

			//$todos_pend = $Cte_pendiente_pago->rows();
			if($Cte_pendiente_pago->num_rows() > 0)
			{
				$dia_Semana = mlx_get_lang(date('l', time()));
				foreach ($Cte_pendiente_pago->result() as $rowMant) {
					/*if($Todos_pagos->num_rows() > 0){
						foreach($Todos_pagos->result() as $rowPago){
							if($rowPago->loan_id == $rowMant->loan_id && $rowPago->payment_date >= $star){
								$sumDepo = $sumDepo + $rowPago->principal;
							}
						}
					}*/
					$depositado = round($rowMant->total_amount_deposite,2);
					$monto_a_pagar = round($rowMant->total_monto_pagar,2);				
					if($fe_hoy > $rowMant->fecha_vencimiento && $depositado < $monto_a_pagar){
						$suma_vencidos_actual = $suma_vencidos_actual +1;
						//$num_cte_vencidosT = $num_cte_vencidosT +1;
						/*if($Pagos_vencidos->num_rows() > 0)
						{
							foreach ($Pagos_vencidos->result() as $rowPaVe) {
								if($rowPaVe->loan_id == $rowMant->loan_id && $rowPaVe->asignado == $id){
									$sum_pagos = $sum_pagos + $rowPaVe->principal;
								}
							}
							$saldo_C_vencida = $saldo_C_vencida + ($rowMant->principal_amount - $sum_pagos);									
						}*/			
					}
					if($end > $rowMant->fecha_vencimiento && $depositado < $monto_a_pagar){
						$suma_vencidos = $suma_vencidos +1;
						//$num_cte_vencidosT = $num_cte_vencidosT +1;		
					}
					
					/*if($dia_Semana == $rowMant->dia_pago)
						$sum_loan_cobrar = $sum_loan_cobrar +1;*/
				}
			}
			$num_cte_meses_anterioriores = 0;
			$num_cte_mes_Anterior = 0;
			$num_cte_mes_actual = 0;
			$totales_cte_hoy = 0;
			$num_cte_cancel_mes_actual = 0;

			$suma_mora_cc = 0;
			$suma_mora_cc_actual = 0;

			$suma_recuperacion = 0;

			if($num_asig > 0 ){
				
				$consulta_cte_anterior = $this->Common_model->commonQuery("select count(l.customer_ID) as sum_cte_ante from loans as l inner join customers as cst on l.customer_ID = cst.customer_ID and cst.asignado = $id and l.fe_aprobacion < $fe_start2 and cst.estado_cte = 'aprobado' and l.loan_status='open' and round(l.total_amount_deposite) < round(l.total_monto_pagar)");
				$row_cte_ante = $consulta_cte_anterior->row();
				$num_cte_meses_anterioriores = $row_cte_ante->sum_cte_ante;

				$consulta_mes_anterior = $this->Common_model->commonQuery("select count(l.customer_ID) as sum_cte_ante from loans as l inner join customers as cst on l.customer_ID = cst.customer_ID and cst.asignado = $id and l.fe_aprobacion between $star and $end and cst.estado_cte = 'aprobado' and l.loan_status='open' and round(l.total_amount_deposite) < round(l.total_monto_pagar)");
				$row_mes_ante = $consulta_mes_anterior->row();
				$num_cte_mes_Anterior = $row_mes_ante->sum_cte_ante;

				//$consulta_cte_actual = $this->Common_model->commonQuery("select count(*) as sum_cte_ante from loans as l inner join customers as cst on l.customer_ID = cst.customer_ID and cst.asignado = $id WHERE l.loan_date BETWEEN $fe_start2 and $fe_end2");
				$consulta_cte_actual = $this->Common_model->commonQuery("select count(l.customer_ID) as sum_cte_act from loans as l inner join customers as cst on l.customer_ID = cst.customer_ID and cst.asignado = $id and cst.estado_cte = 'aprobado' and l.loan_status='open' and l.fe_aprobacion >= $fe_start2 and round(l.total_amount_deposite) < round(l.total_monto_pagar)");
				$row_cte_actual = $consulta_cte_actual->row();		
				$num_cte_mes_actual = $row_cte_actual->sum_cte_act;

				$consulta_cte_cancel_mes_actual = $this->Common_model->commonQuery("select count(l.customer_ID) as sum_cte_cancel_act from loans as l inner join customers as cst on l.customer_ID = cst.customer_ID and cst.asignado = $id and l.fecha_cancelacion >= $fe_start2 and round(l.total_amount_deposite) >= round(l.total_monto_pagar)");
				$row_cte_cancel_actual = $consulta_cte_cancel_mes_actual->row();		
				$num_cte_cancel_mes_actual = $row_cte_cancel_actual->sum_cte_cancel_act;

				foreach ($loans_asig->result() as $rowLA) { //recorre cada prestamo asig al gestor
					$frec = $rowLA->frecuencia;
					$t_periodo = floatval($rowLA->time_periods);
					$depositado = round($rowLA->total_amount_deposite,2);
					$monto_a_pagar = round($rowLA->total_monto_pagar,2);
					$count_asigg = 0;

					if($Todos_pagos->num_rows() > 0){
						foreach($Todos_pagos->result() as $rowPago){
							if($rowPago->loan_id == $rowLA->loan_id && $rowPago->deposit_amount > 0){
								$count_asigg = $count_asigg +1;
							}

							//foreach($Todos_pagos->result() as $rowPago){
								//Codigo anterior solo tomaba los vigentes y pueda q haiga cte q cancelaron
								if($rowPago->loan_id == $rowLA->loan_id && $rowPago->payment_date >= $star1){
									$sumDepo = $sumDepo + $rowPago->principal;
								}
						//	}
						}
					}
					if($frec == 7){
						$sumarsemana = 1;
						$plazosuma = 'week';
						$CantPagos = floatval($t_periodo) * 4;
						$fpago = '1';
					}
					if($frec == 15){
						$sumarsemana = 2;
						$plazosuma = 'week';
						$CantPagos = floatval($t_periodo) * 2;
						$fpago = '2';
					}
					if($frec == 30){
						$sumarsemana = 1;
						$plazosuma = 'month';
						$CantPagos = floatval($t_periodo);
						$fpago = '4';
					}

					//new cod
					$cuota_pagada = $rowLA->total_amount_deposite / $rowLA->casignada;
					
					if (floor($cuota_pagada) == 0) {
						$sc = 1 * $sumarsemana;
					} else {
						$sc = (floor($cuota_pagada) + 1) * $sumarsemana;
					}
					
					//$diasatrasoT2 = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $rowLA->loan_date)) / (60 * 60 * 24));
					//calculo mora corriente hasta ultimo dia mes anterior
					$diasatraso_MES_ANT = floor(($end - strtotime('+' . $sc . ' ' . $plazosuma . '', $rowLA->loan_date)) / (60 * 60 * 24));
					$diasatraso_MES_ACTUAL = floor(($fe_hoy - strtotime('+' . $sc . ' ' . $plazosuma . '', $rowLA->loan_date)) / (60 * 60 * 24));

					//$fe_hoy_f = $this->global_lib->get_default_date("", time());////////
					//$fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);////////

					if($diasatraso_MES_ANT > 0){										
						if($depositado < $monto_a_pagar && $rowLA->fecha_vencimiento > $end){							
							$suma_mora_cc = $suma_mora_cc +1;	
						}
					}
					if($diasatraso_MES_ACTUAL > 0){										
						if($depositado < $monto_a_pagar && $rowLA->fecha_vencimiento > $fe_hoy){
							$suma_mora_cc_actual = $suma_mora_cc_actual +1;	
						}
					}
					

					//Calculos de Vencidos
					/*if($end > $rowLA->fecha_vencimiento && $depositado < $monto_a_pagar){
						$suma_vencidos = $suma_vencidos +1;
					}else{
					if($fe_hoy > $rowLA->fecha_vencimiento && $depositado < $monto_a_pagar){
						$suma_vencidos_actual = $suma_vencidos_actual +1;
					}}*/

					//fin cod		
				}
			}else{
				$msgg = "No tiene asigando";
			}			

			

			
			

			//$tt_suma_recuperacion = $tt_suma_recuperacion + $suma_recuperacion;
			
			if($num_asig > 0){

				$tt_cte_actuales = $tt_cte_actuales + $num_cte_mes_actual;
				$tt_cte_cancelados_actuales = $tt_cte_cancelados_actuales + $num_cte_cancel_mes_actual;

				if($row->meta == null)
					$meta = 0;
				else
					$meta = $row->meta;

				$metaGlobal = $meta;
				$desface = ($num_cte_mes_actual + $num_cte_meses_anterioriores) - $metaGlobal;
				if($num_cte_mes_actual == 0)
					$crecimiento = 0;
				else{
					if($num_cte_mes_actual < $num_cte_meses_anterioriores)
						$crecimiento = ($num_cte_meses_anterioriores + $num_cte_mes_actual) - $num_cte_meses_anterioriores;
					else
						$crecimiento = $num_cte_mes_actual - $num_cte_meses_anterioriores;
				}

				$tt_global = $tt_global + $metaGlobal;
				$tt_desface = $tt_desface + $desface;
				//
				$totales_cte_hoy = $num_cte_meses_anterioriores + $num_cte_mes_actual;
			
			$tt_mora_cc = $tt_mora_cc + $suma_mora_cc;
			$tt_mora_cc_actual = $tt_mora_cc_actual + $suma_mora_cc_actual;
			$tt_vencidos = $tt_vencidos + $suma_vencidos;
			$tt_vencidos_actual = $tt_vencidos_actual + $suma_vencidos_actual;
			$total_CC_Ven = $suma_mora_cc + $suma_vencidos;			
			$total_CC_Ven_actual = $suma_mora_cc_actual + $suma_vencidos_actual;
			if($total_CC_Ven_actual > 0)
				$porcentaje = $this->global_lib->moneyFormaterWithoutSymbol(($total_CC_Ven_actual/$totales_cte_hoy)*100);
			else
				$porcentaje = '-';

			//$mas_menos = $num_cte_mora_mesAct - $num_cte_mora_mesAnt;
			$mas_menos = $total_CC_Ven - $total_CC_Ven_actual;
			if($mas_menos < 0)
				$dif_cc_ve = $mas_menos * (-1);
			else
				$dif_cc_ve = $mas_menos;

			$tt_cuentas_dia =  $tt_cuentas_dia + $sum_loan_cobrar;
			$tt_cuentas_cobradas =  $tt_cuentas_cobradas + $sum_loan_cobrado;
			//$tt_cte_mes_ant = $tt_cte_mes_ant + $num_cte_meses_anterioriores;
			//$tt_cte_mes_ant = $tt_cte_mes_ant + $num_cte_meses_anterioriores + $num_cte_cancel_mes_actual;
			$tt_cte_mes_ant = $tt_cte_mes_ant + $num_cte_meses_anterioriores;
			$Mescte_anterior = $Mescte_anterior + $num_cte_mes_Anterior;

			$tt_suma_recuperacion = $tt_suma_recuperacion + $sumDepo;
				//



			?>
<tr 
<?php
if(isset($tipo_b) && $tipo_b != $id && $tipo_b >0 && $sum_loan_cobrar >= 0 || $totales_cte_hoy <= 0)
	echo "hidden";
//if($totales_cte_hoy <= 0)
//	echo "hidden";
?>
>
			  <td><?php echo $nom_asin[0].' '.$ape_asin[0];?></td>	
				<td><?php echo $sum_loan_cobrar;?></td>
				<td><?php echo $sum_loan_cobrado;?></td>
				<td><?php echo $num_cte_meses_anterioriores + $num_cte_cancel_mes_actual; //echo $num_cte_mes_Anterior;// ?></td>
				<td><?php echo $metaGlobal;?></td>
				<td><?php echo $totales_cte_hoy;?></td>
				<td><?php echo $desface;?></td>
				<td><?php echo $crecimiento;?></td>
				<td><?php echo ($suma_mora_cc + $suma_vencidos);//echo $num_cte_mora_mesAnt;?></td>
				<td><?php echo ($suma_mora_cc_actual+$suma_vencidos_actual);?></td>
				<td><?php echo $dif_cc_ve;?></td>
				<td><?php echo  $porcentaje;?></td>
				<td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($sumDepo);?></td>

            </tr>
<?php		}
		}
		//Suma de cte anteriores activos mas cte actuales activos
		$totales_clientes = $tt_cte_mes_ant + $tt_cte_actuales;
		//$totales_clientes = $tt_cte_mes_ant + $totales_cte_hoy;
		$dif_cliente_crecimiento = $totales_clientes - $tt_cte_mes_ant;

		if($dif_cliente_crecimiento < 0)
			$tt_crecimiento = $dif_cliente_crecimiento * (-1);
		else
			$tt_crecimiento = $dif_cliente_crecimiento;

		$tt_todos_cc_ve = $tt_vencidos + $tt_mora_cc;
		$tt_todos_cc_ve_actual = $tt_vencidos_actual + $tt_mora_cc_actual;

		$tt_mas_menos = $tt_todos_cc_ve - $tt_todos_cc_ve_actual;
			if($tt_mas_menos < 0)
				$tt_dif_cc_ve = $tt_mas_menos * (-1);
			else
				$tt_dif_cc_ve = $tt_mas_menos;
		
		
		if($tt_todos_cc_ve_actual > 0)
				$porcentaje_tt = $this->global_lib->moneyFormaterWithoutSymbol(($tt_todos_cc_ve_actual/$totales_clientes)*100);
			else
				$porcentaje_tt = '-';

		
?>
<?php 
}	}//fin foreach
?>               	
              </tbody>
			  <tfoot
			  <?php
				if(isset($tipo_b) && $tipo_b > 0)
					echo "hidden";
				?>
			  >
                    <tr>
                        <th>Totales</th>
                        <th><?php echo  $tt_cuentas_dia;?></th>
						<th><?php echo  $tt_cuentas_cobradas;?></th>
						<!--SE muestran los clientes anteriores que aun no habian cancelado al iniciar el mes-->						
						<th><?php echo  $tt_cte_mes_ant + $tt_cte_cancelados_actuales;?></th>
						<th><?php echo  $tt_global;?></th>
						<th><?php echo  $totales_clientes;?></th>
						<th><?php echo  $tt_desface;?></th>
						<th><?php echo  $tt_crecimiento;?></th>
						<th><?php echo  $tt_todos_cc_ve;?></th>
						<th><?php echo  $tt_todos_cc_ve_actual;?></th>
						<th><?php echo  $tt_dif_cc_ve;?></th>
						<th><?php echo  $porcentaje_tt;?></th>
						<th><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($tt_suma_recuperacion);?></th>
                    </tr>
<?php		
?>			
		 </div><!-- /.col -->
            </table>
        </div><!-- /.row -->		    
		  </div>
        </section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  <script>
	function exportF(elem) {
		var hoy = new Date();
		var nombre = 'Proyecciones_';
		var extension = 'xls';
		var exportar = nombre;
		
		var table = document.getElementById("CampoPrint");
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
		elem.setAttribute("href", url);
		elem.setAttribute("download", exportar); // Choose the file name
		return false;
	}

</script>