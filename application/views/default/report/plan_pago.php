<!DOCTYPE html>
<html>
  <head>
	<?php $branding = $this->global_lib->get_branding(); ?>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Plan de pago | <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
	<?php 
		echo link_tag("themes/$theme/bootstrap/css/bootstrap.min.css");
		echo link_tag("themes/$theme/css/AdminLTE.min.css");
        
echo '<link href="'.$branding['company_favicon_url'].'" rel="shortcut icon" type="image/ico" />';
	?>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	<style>
.mentor_info,.mentor_info h3, .mentor_info address{ text-align:center;}
.mentor_info h3 {
    background-color: #000;
    color: #fff;
    font-weight: bold;
    margin-bottom: 0;
    margin-top: 0;
    padding-bottom: 5px;
}
.mentor_info address {
    font-size: 16px;
    font-weight: bold;
}
.mentor_info .menter_info_inner_block {
    border: 2px solid #000;
    padding-bottom: 10px;
}
.termination_block {
    text-align: center;
}
.termination_block span {
    font-size: 20px;
    font-weight: bold;
    text-decoration: underline;
    text-transform: uppercase;
}

.subject_block {
    text-align: center;
	font-size: 18px;
}
.subject_block span {
    font-size: 18px;
    font-weight: bold;
    text-decoration: underline;
	font-style: oblique;
}
.table thead tr th {
    text-transform: uppercase;
}
.note {
    font-size: 18px;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
}
.head_note {
    font-weight: bold;
    margin-bottom: 0;
    margin-top: 0;
    text-align: center;
    text-transform: uppercase;
}
.block_footer {
    border-bottom: 1px dashed #333;
    padding-bottom: 10px;
}
body{font-size:14px;}
.text-align-right {text-align:right;}
.text-align-center {text-align:center;}
.margin_0 {margin:0;}
.tc-no {
    border: 2px solid #000;
    font-size: 18px;
    font-weight: bold;
    padding: 5px;
}
.office_use_block
{
	font-weight: bold;
    text-align: center;
    text-transform: uppercase;
}
.note_itlic{
	font-style: oblique;
}

.invoice {
    margin: 30px auto;
    width: 70%;
	min-height:800px;
}
@media print{
	.mentor_info h3 {
		background-color: #000;
		color: #fff;
	}
	.invoice {
		margin: auto;
		width: 100%;
	}
}

	</style>
<style type="text/css">
	

	@media print {
		.off_cus_copy_text {
			color: red;
		}

		.content-wrapper {
			width: 100%;
			font-size: 75%;
		}

		p {
			margin-bottom: 0px;
		}

		h3 {
			font-size: 100%;
		}

		.block_footer {
			margin-bottom: 1px;
			padding-bottom: 1px;
		}

		.invoice {
			margin: auto;
			width: 100%;
		}

		.fecha {
			font-size: 9px;
		}
		div table {
			font-size: 75%;
		}
	}
</style>
  </head>
  <body onload="window.print();">
    <div class="wrapper">
      <!-- Main content -->
      <section class="invoice">
        <?php if(isset($customer_detail) && $customer_detail->num_rows() > 0){
				$customer_row = $customer_detail->row();
                $ciclo_cte = $customer_row->ci;
				$customer_name = $customer_row->customer_name;
                $fechaprestamo = $customer_row->loan_date;
                $fechaprestamo2 = $customer_row->fe_aprobacion;
                $monto = $customer_row->principal_amount;
                $saldo_pendiente = $customer_row->saldo_pendiente;
                $n_cliente = $customer_row->customer_ID;
                $frecuencia = $customer_row->frecuencia;
                $cobranza = $customer_row->cobranza;
                $t_periodo = $customer_row->time_periods;
                $cedula = $customer_row->num_identificacion;
                $interes = $customer_row->interest_rate;
                $cuota_asig = $customer_row->casignada;
                $n_prestamo = $customer_row->customer_acc_no;
                $total_pago = $customer_row->total_amount_deposite;
                $cobradorID = $customer_row->asignado;
				$customer_address = $customer_row->customer_address;
				$customer_acc_no = $customer_row->customer_acc_no;
                $por_seguro = $customer_row->porcentaje_seguro;
                $por_mv = $customer_row->porcentaje_mv;
                $total_monto_pagar = $customer_row->total_monto_pagar;
                $interes_mensual = $customer_row->interest_per_month;
                $por_capital = $customer_row->porcentaje_principal;
                $por_interes = $customer_row->porcentaje_interes;

                $fecha_venc = $customer_row->fecha_vencimiento;
                $fe_pri_cuota = $customer_row->fecha_primer_cuota;
                $direccion_negocio = $customer_row->direccion_neg;
                $tipo_negocio = $customer_row->tipo_negocio;
                $act_econo = $customer_row->act_economica;


                $dataCobrador = $this->Common_model->commonQuery("select * from users where  user_id = '".$cobradorID."'");
                if($dataCobrador->num_rows() > 0)
                {
                    $rowC = $dataCobrador->row();
                }
            ///////// Validar si cliente existe en tabla customers
            $rc = $myHelpers->Common_model->commonQuery("select customer_ID from clientes where num_identificacion = '$cedula'");
            if ($rc->num_rows() > 0) {
                $acc_row = $rc->row();
                $NoCliente = $acc_row->customer_ID;
            } else {
                $NoCliente = "Pendiente por resolución";
            }
										//////// Fin Validar si cliente existe
           $dataFeriado = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");
				
		}?>
        <p class="text-left" >
            <img src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>" style="width:80px">
        </p>
		<p class="note"><?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></p>
        <h3 class="text-center">Plan de pago</h3>
		<div class="row">
			<div class="col-xs-8" >
				<p><strong>Nombre del Cliente</strong> : <?php if(isset($customer_name) && !empty($customer_name)) echo $customer_name;?><br>
                <p><strong>Negocio</strong> : <?php if(isset($act_econo) && !empty($act_econo)) echo $tipo_negocio.' / '.$act_econo;?><br>
                <p><strong>Direccion</strong> : <?php if(isset($direccion_negocio) && !empty($direccion_negocio)) echo $direccion_negocio;?><br>
                <p><strong>Fecha Aprobacion</strong> : <?php if($fechaprestamo2 == 0) echo $myHelpers->global_lib->get_default_date('', $fechaprestamo); else echo $myHelpers->global_lib->get_default_date('', $fechaprestamo2); //if(isset($fechaprestamo) && !empty($fechaprestamo)) echo $myHelpers->global_lib->get_default_date('', $fechaprestamo);?><br>
                <p><strong>Monto de Prestamo</strong> : <?php if(isset($monto) && !empty($monto)) echo $this->global_lib->moneyFormater($monto);?><br>
                <?php if($saldo_pendiente > 0){?>
                    <p><strong>NC prestamo anterior</strong> : <?php if(isset($saldo_pendiente) && !empty($saldo_pendiente)) echo $this->global_lib->moneyFormater($saldo_pendiente);?><br>
                    <p><strong>Monto Entregado</strong> : <?php echo $this->global_lib->moneyFormater($monto - $saldo_pendiente);?><br>
                 <?php }?>
               <!--<strong>Dirección</strong> :- <?php if(isset($customer_address) && !empty($customer_address)) echo $customer_address;?></p>-->
			</div>	
			<div class="col-xs-4 text-align-right" >
                 <p><strong>Cedula del solicitante</strong> : <?php if(isset($cedula) && !empty($cedula)) echo $cedula;?><br>
                <p><strong>No. Cliente</strong> : <?php echo $NoCliente; ?><br>
                <p><strong>No. Prestamo</strong> : <?php echo $n_cliente; ?><br>
                <p><strong>No. Ciclo</strong> : <?php echo $ciclo_cte; ?><br>
                <p><strong>Fecha de vencimiento</strong> : <?php // $next_due_date = $myHelpers->global_lib->get_default_date("", strtotime('+'.$t_periodo.' month', $fechaprestamo));
											//echo $next_due_date; 
                                            echo $myHelpers->global_lib->get_default_date('',$fecha_venc);?><br>
				<!--<p><strong>Fecha</strong> :- <?php //echo $myHelpers->global_lib->get_default_date('',time()); ?><br>-->
                <p><strong>Frecuencia de pago</strong> : <?php if($frecuencia == 1) echo 'Diario '.'/ De '.$cobranza;elseif($frecuencia == 7) echo 'Semanal';else if($frecuencia == 15) echo 'Quincenal'; else echo 'Mensual'; ?><br>
                <!--<p><strong>Tasa Mns</strong> : <?php echo $interes.' %'; ?><br>-->
				<!--<strong>No. Prést.</strong> :- <?php if(isset($customer_acc_no) && !empty($customer_acc_no)) echo $customer_acc_no;?></p>-->
		   </div>
		</div>
		
		<hr style="margin-top:0px;margin-bottom:10px;">
		<div class="row">
			<div class="col-xs-12 text-center">Conserve  buen record crediticio y su  linea de credito pagando sus cuotas al dia.</div>
			<br><br>
			
		</div>

        <table id="example2" class="table table-bordered">
					<thead>
						<tr>
							<th>No.</th>
							<th>Dia</th>
							<th>Fecha</th>
							<th>Amortizacion de capital</th>
							<th>Intereses</th>
							<!--<th>Comision por desembolso</th>-->
                            <th>Seguro</th>
							<th>MV</th>
							<th>Cuota a pagar</th>
							<th>Saldo Total</th>							
						</tr>
					</thead>
					<tbody>
                    <?php 
                        if($frecuencia == 7){
                            $CantPagos = $t_periodo * 4;
                            $fpago = '1';
                        }
                        if($frecuencia == 15){
                            $CantPagos = $t_periodo * 2;
                            $fpago = '2';
                        }
                        if($frecuencia == 30){
                            $CantPagos = $t_periodo;
                            $fpago = '4';
                        }
                        if($frecuencia == 1){
                            $CantPagos =  $total_monto_pagar/$cuota_asig;
                            $fpago = '1';
                        }
                            
                        
                        //$amrotizacion = $monto / $CantPagos;
                        $interss = ($monto * ($interes/100)) / 4;
                        //$interss = $interes_mensual;
                        //$cuota = $amrotizacion + $interss;
                        //$cuota = $cuota_asig;                        
                        //$Totalpago = $cuota * $CantPagos;
                        $total_pago = $total_monto_pagar;
                        //$totalInter = $interss * $CantPagos;
                        $totalInter = $total_pago * $por_interes;
                        //$saldoRestante = $Totalpago;
                        $saldoRestante = $total_pago;
                        //$fechapago = $fechaprestamo;
                        if($frecuencia == 1){
                            $fechapago = $fe_pri_cuota;
                            $fechapago = strtotime('-'.$fpago.' days', $fechapago);
                        }else{
                            $fechapago = $fechaprestamo;                            
                        }
                        
                        //$fechapago = strtotime('-'."1".' days', $fechapago);

                        //new cod
                        $cant_cap = $cuota_asig * $por_capital;
                        $cant_int = $cuota_asig * $por_interes;
                        $cant_seguro = $cuota_asig * $por_seguro;
                        $cant_mv = $cuota_asig * $por_mv;
                        $cuota = $cant_cap + $cant_int + $cant_seguro + $cant_mv;            
                        //
                        $totalSeguro = 0;
                        $totalMV = 0;
                        
                        //$cobranza = "Lunes a Viernes";
                        $print =0;
                        $ContadorPagos = 1;                        
                        $notarFeriado = 0;
                        for($s = 0; $ContadorPagos <= $CantPagos; $s++){
                            $fer = 0;
                            if($frecuencia == 1){                                
                                $fechapago = strtotime('+'.$fpago.' days', $fechapago);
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
                                        $saldoRestante = $saldoRestante;
                                        $print = 0;
                                        }else{                            
                                            $ContadorPagos = $ContadorPagos + 1;
                                            $saldoRestante = $saldoRestante - $cuota;
                                            $print  = 1;
                                            $totalSeguro = $totalSeguro + $cant_seguro;
                                            $totalMV = $totalMV + $cant_mv;
                                        }
                                    }else if($cobranza == "Lunes a Sabados"){
                                        if($dia_val == 'Domingo'){                        
                                        $saldoRestante = $saldoRestante;
                                        $print = 0;
                                        }else{                            
                                            $ContadorPagos = $ContadorPagos + 1;
                                            $saldoRestante = $saldoRestante - $cuota;
                                            $print  = 1;
                                            $totalSeguro = $totalSeguro + $cant_seguro;
                                            $totalMV = $totalMV + $cant_mv;
                                        }
                                    }else if($cobranza == "Lunes a Domingo"){
                                            $ContadorPagos = $ContadorPagos + 1;
                                            $saldoRestante = $saldoRestante - $cuota;
                                            $print  = 1;
                                            $totalSeguro = $totalSeguro + $cant_seguro;
                                            $totalMV = $totalMV + $cant_mv;                                    
                                    }

                                }else{
                                    $print = 0;
                                }

                                
                            }else {                                
                                $fechapago = strtotime('+'.$fpago.' week', $fechapago);
                                foreach ($dataFeriado->result() as $row2) {
                                    //A partir de fecha de proximo pago
                                    if($row2->fecha == $fechapago){
                                        $fer = 1;
                                    }

                                }                                
                                if($fer == 1){
                                   $notarFeriado = 1;
                                }else{
                                    $notarFeriado = 0;
                                    $saldoRestante = $saldoRestante - $cuota;                                
                                    $print = 1;
                                    $totalSeguro = $totalSeguro + $cant_seguro;
                                    $totalMV = $totalMV + $cant_mv;
                                    $ContadorPagos = $ContadorPagos + 1;
                                }
                                
                            }                           
                            
                            if($print == 1 and $notarFeriado == 0){
                                ?>
                            <tr>
                            
                                <td><?php echo $ContadorPagos -1; ?></td>
                             
                                <td><?php echo mlx_get_lang(date('l', $fechapago)); ?></td>
                            
                                <td><?php echo $myHelpers->global_lib->get_default_date('', $fechapago); ?></td>
                            
                                <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($cant_cap); //$amrotizacion ?></td>
                            
                                <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($cant_int); //$interss?></td>
                            
                                <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($cant_seguro); ?></td>
                            
                                <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($cant_mv); ?></td>
                            
                                <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($cuota_asig); //$cuota?></td>

                                <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($saldoRestante); ?></td>

                                
                            </tr>

                       <?php  }
                       }
                    ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Totales</th>
                        <th><?php echo  $this->global_lib->moneyFormater($monto);?></th>
                        <th><?php echo  $this->global_lib->moneyFormater($totalInter);?></th>
                        <th><?php echo  $this->global_lib->moneyFormater($totalSeguro);?></th>
                        <th><?php echo  $this->global_lib->moneyFormater($totalMV);?></th>
                        <th><?php echo  $this->global_lib->moneyFormater($total_pago);?></th>
                        <th></th>
                    </tr>
                </tfoot>
        </table> 
        <div class="row">
            <div class="col-xs-6">
            <p><strong>Cobrador Asignado: </strong><?php echo $rowC->codigo; ?></p>
            <strong>Numero de Cobrador: </strong><?php echo $rowC->celular; ?></p>
            <p><strong><?php echo $customer_name ?> </strong></p>
            </div>
                <div class="col-xs-6">
                <p class="text-muted well well-sm no-shadow" style="text-align:center;">                    
                    <?php if(isset($company_address) && !empty($company_address)) 
                    echo $company_address; ?>
                </span><br>
                <span>
                    <?php if(isset($company_tel) && !empty($company_tel)) 
                    echo 'Tel. : '.$company_tel; ?>
                </span><br>
                <span>
                    <?php if(isset($company_mob) && !empty($company_mob)) 
                    echo 'Cel. : '.$company_mob; ?>
                </span><br>                
                <span>
                    <?php if(isset($company_email) && !empty($company_email)) 
                    echo 'Email : '.$company_email; ?>
                </span>
                </p>
            
            </div>
        </div>
		 
		<!-- <div class="col-xs-12">
		 <hr style="margin-top:0px;margin-bottom:10px;">
			<div class="col-xs-6" style="text-align:right;">
				<!--
				<img style="width:100px;" src="<?php echo $branding['document_logo_url']; ?>" alt="" width="" height="">
				-->
				&nbsp;
			<!--</div>
			<div class="col-xs-6" >
				<strong><?php if(isset($company_title) && !empty($company_title)) echo $company_title; ?><br>
					<?php if(isset($company_address) && !empty($company_address)) echo $company_address; ?><br>
					No. Tél. - <?php if(isset($company_tel) && !empty($company_tel)) echo $company_tel; ?><br>
					No. Cel. - <?php if(isset($company_mob) && !empty($company_mob)) echo $company_mob; ?><br>
					<?php if(isset($company_website) && !empty($company_website)) echo $company_website; ?>
				</strong>
			</div>
			
		 </div>-->
         
		</div>
		 
      </section><!-- /.content -->
	  
	  
	  
    </div><!-- ./wrapper -->

    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
