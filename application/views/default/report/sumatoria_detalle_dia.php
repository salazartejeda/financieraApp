<!-- title row -->
<div class="row">
				<div class="col-xs-12">
				
				<h2 class="page-header" style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);">Detalle y desglose de abonos de clientes</h2>
				
				  <h2 class="page-header">
					<?php if(isset($compnay_title) && !empty($compnay_title)) echo $compnay_title; else echo '&nbsp;'; ?>
					<!--<small class="pull-right">Fecha: <?php echo $myHelpers->global_lib->get_default_date('',time()); ?></small>-->
				  </h2>
				  
				   
				</div><!-- /.col -->
			  </div>       
          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-bordered table-hover" id="example abonos">
              <thead>
                <tr>
                  <th>No</th>
				  <th>Gestor</th>
				  <th>Aplica pago</th>
				  <th>Fecha de Pago</th>
				  <th>Hora</th>
				  <th>Nom. del Cte</th>
				  <th>No. de Transaccion</th>				  
				  <th>Total abono (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Principal (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Interes (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Saldo Mora</th>				  
				<!--  <th>Deslizamiento </th>
				  <th>Seguro</th>-->
				  <th>Medio</th>
				  <th class="pad-right-5 no-print"><?php echo mlx_get_lang("Actions"); ?></th>	  
				  <!--<th class="no-print"></th>-->
                </tr>
              </thead>
              <tbody>
			  
	<?php

		if($detail_payments_today->num_rows() > 0){
			
			$num = 0;
			$total_abono = 0;
			$total_principal = 0;
			$total_interes = 0;
			$total_mora = 0;
			$total_mv = 0;
			$total_seguro = 0;
			$total_saldo_mora = 0;

			$total_abono2 = 0;
			$total_principal2 = 0;
			$total_interes2 = 0;
			$total_mora2 = 0;
			$total_mv2 = 0;
			$total_seguro2 = 0;
			//$total_saldoMora = 0;
			foreach ($detail_payments_today->result() as $rowCP)
			{ 
			
				if($rowCP->nota_credi != 'Y')
					$num = $num +1;

			/*if($rowCP->frecuencia == 7) {
				$CantPagos = $rowCP->time_periods * 4;
					  
			}else if($rowCP->frecuencia == 15) {
					  $CantPagos = $rowCP->time_periods * 2;
					}
					else{
						  $CantPagos = $rowCP->time_periods;
  					  }

			$Totalinterss = (($rowCP->principal_amount * ($rowCP->interest_rate/100)) / 4) * $CantPagos;
			$totalPAGO = $rowCP->principal_amount + $Totalinterss;

			
			$abonoP = ($rowCP->principal_amount / $totalPAGO) * $rowCP->deposit_amount;
			$abonoI = ($Totalinterss / $totalPAGO) * $rowCP->deposit_amount;*/
			
			$rcte = $this->Common_model->commonQuery("select * from customers where customer_ID = "."'".$rowCP->cte."'");
							if ($rcte->num_rows() > 0) {
								$rowcte = $rcte->row();
							}
			$rc = $this->Common_model->commonQuery("select * from users where user_id = "."'".$rowcte->asignado."'");
							if ($rc->num_rows() > 0) {
								$rowUsr = $rc->row();
							}
			$rc2 = $this->Common_model->commonQuery("select * from users where user_id = "."'".$rowCP->idrecibe."'");
							if ($rc2->num_rows() > 0) {
								$rowUsr2 = $rc2->row();
							}
							
			$qryMora = $this->Common_model->commonQuery("select * from recibos where id = ".$rowCP->id_recibo."");
							if ($qryMora->num_rows() > 0) {
								$rowMora = $qryMora->row();
							}

						
	?>

			 
                <tr
				<?php 
				//	if($id_ge2 > 0 && $id_ge2 == $rowcte->asignado && $rowUsr2->caja != "Y"){
					/*if($id_ge2 > 0 && $id_ge2 == $rowcte->asignado){
						$total_abono2 = $total_abono2 + $rowCP->abono;
						$total_principal2 = $total_principal2 + $rowCP->principal;
						$total_interes2 = $total_interes2 + $rowCP->interes;
						$total_mora2 = 0;
						$total_mv2 = $total_mv2 + $rowCP->mv;
						$total_seguro2 = $total_seguro2 + $rowCP->seguro;
					}elseif($id_ge2 == 0){
						
						$total_abono = $total_abono + $rowCP->abono;
						$total_principal = $total_principal + $rowCP->principal;
						$total_interes = $total_interes + $rowCP->interes;
						$total_mora = 0;
						$total_mv = $total_mv + $rowCP->mv;
						$total_seguro = $total_seguro + $rowCP->seguro;
					}else
						echo 'hidden';*/
						/*$total_abono = $total_abono + $rowCP->abono;
						$total_principal = $total_principal + $rowCP->principal;
						$total_interes = $total_interes + $rowCP->interes;
						$total_mora = 0;
						$total_mv = $total_mv + $rowCP->mv;
						$total_seguro = $total_seguro + $rowCP->seguro;*/
						
					
						
						
				?>
				>
				  <td><?php 
				  if($rowCP->nota_credi != 'Y'){
				  		echo $num;
						  $total_abono = $total_abono + $rowCP->abono;
						  $total_principal = $total_principal + $rowCP->principal;
						  $total_interes = $total_interes + $rowCP->interes;
						  $total_mora = 0;
						  $total_mv = $total_mv + $rowCP->mv;
						  $total_seguro = $total_seguro + $rowCP->seguro;
						  $total_saldo_mora = $total_saldo_mora + $rowMora->saldo_mora;
				  }else {
						$total_abono2 = $total_abono2 + $rowCP->abono;
						$total_principal2 = $total_principal2 + $rowCP->principal;
						$total_interes2 = $total_interes2 + $rowCP->interes;
						$total_mora2 = 0;
						$total_mv2 = $total_mv2 + $rowCP->mv;
						$total_seguro2 = $total_seguro2 + $rowCP->seguro;
						echo '<p><strong>NC</strong></p>';
				  }
				  ?></td>
				  <td><?php echo $rowUsr->codigo; ?></td>
				  <td><?php echo $rowUsr2->codigo; ?></td>
				  <td><?php echo $myHelpers->global_lib->get_default_date("",$rowCP->payment_date); ?></td>
				  <td><?php if($rowCP->hora == null)echo "0:00"; else echo  date('h:i a',$rowCP->hora); ?></td>
				  <td><?php echo $rowcte->customer_name; ?></td>
				  <td><?php echo $rowCP->id_recibo; ?></td>
				  <td><?php 
				
				  	echo $this->global_lib->moneyFormaterWithoutSymbol($rowCP->abono); 
				  
				  ?></td>
				  <td><?php //echo $this->global_lib->moneyFormaterWithoutSymbol($abonoP); 
				  	echo $this->global_lib->moneyFormaterWithoutSymbol($rowCP->principal); 
				  ?></td>
				 <td><?php //echo $this->global_lib->moneyFormaterWithoutSymbol($abonoI);
				 echo $this->global_lib->moneyFormaterWithoutSymbol($rowCP->interes); 
				  ?></td>
				  <td><?php				
				    if($rowCP->nota_credi != 'Y')
						echo $this->global_lib->moneyFormaterWithoutSymbol($rowMora->saldo_mora); 
					else
						echo '0.00'; ?></td>
				 <!-- <td><?php //echo $this->global_lib->moneyFormaterWithoutSymbol($rowCP->mv);; ?></td>
				  <td><?php //echo $this->global_lib->moneyFormaterWithoutSymbol($rowCP->seguro);; ?></td>-->
				  <td><?php echo $rowCP->medio;?></td>
				  <td class="action_block no-print" style="white-space: nowrap; overflow-x: auto;">
					<?php if ($this->session->userdata('user_type') == 'admin') { ?>
						<?php if($rowCP->nota_credi != 'Y'){ ?>
							<?php if($this->session->userdata('repor_imprimir') == 'Y'){ ?>
							<a href="<?php echo site_url(); ?>report/emi_receipt/<?php echo $myHelpers->EncryptClientId($rowCP->loan_id); ?>/<?php echo $myHelpers->EncryptClientId($rowCP->idrecibe); ?>/?ed=<?php echo $rowCP->hora;?>" title="Imprimir recibo" data-toggle="tooltip" class="btn btn-sm btn-primary" target="_blank"><i class="fa fa-print"></i></a><br>
						<?php }
							}else{
							if($this->session->userdata('repor_imprimir') == 'Y'){ ?>
								<a href="<?php echo site_url(); ?>report/print_notaCred/<?php echo $myHelpers->EncryptClientId($rowCP->loan_id); ?>/<?php echo $myHelpers->EncryptClientId($rowCP->idrecibe); ?>/?ed=<?php echo $rowCP->hora;?>" title="Imprimir recibo" data-toggle="tooltip" class="btn btn-sm btn-primary" target="_blank"><i class="fa fa-print"></i></a><br>
							<?php
							}
							}
					 }?>
						<?php if($this->session->userdata('repor_eliminar') == 'Y'){ ?>
							<?php if($rowCP->nota_credi != 'Y'){ ?>
							<a  href="<?php $segments = array('report', 'delete_pago', $myHelpers->EncryptClientId($rowCP->id_recibo));
									echo site_url($segments); ?>" title="Anular Pago" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
						<?php }else{ ?>
							<a  href="<?php $segments = array('report', 'delete_notaCr', $myHelpers->EncryptClientId($rowCP->id_recibo));
									echo site_url($segments); ?>" title="Anular NC" data-toggle="tooltip" class="btn btn-sm btn-danger delete-record"><i class="fa fa-remove fa-2x"></i></a>
							<?php }
								
								}?>
					<?php } ?>											
					</td>
                </tr>
	<?php	}
		
		/*else
		{
			echo '<tr><td colspan="12">No se ha encontrado ningún resultado.</td></tr>';
		}*/

	/*	if($totales->num_rows() > 0)
		{
			$sum = $totales->row();*/
	?>
			
              
			  <tfoot class="no-print">
                    <tr>
                        <th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
                        <th>Totales</th>
                       <th><?php 	if(isset($ck_fi_nc) && $ck_fi_nc == "Y") echo $this->global_lib->moneyFormater($total_abono2); else echo  $this->global_lib->moneyFormater($total_abono);?></th>
                        <th><?php 	if(isset($ck_fi_nc) && $ck_fi_nc == "Y") echo $this->global_lib->moneyFormater($total_principal2); else echo  $this->global_lib->moneyFormater($total_principal);?></th>
						<th><?php 	if(isset($ck_fi_nc) && $ck_fi_nc == "Y") echo $this->global_lib->moneyFormater($total_interes2); else echo  $this->global_lib->moneyFormater($total_interes);?></th>
                        <th><?php 	if(isset($ck_fi_nc) && $ck_fi_nc == "Y") echo "0.00"; else echo  $this->global_lib->moneyFormater($total_saldo_mora);?></th>
                        <!--<th><?php //	if(isset($ck_fi_nc) && $ck_fi_nc == "Y") echo $this->global_lib->moneyFormater($total_mv2); else echo  $this->global_lib->moneyFormater($total_mv);//if (isset($sum->mv) && !empty($sum->mv)) echo  $this->global_lib->moneyFormater($sum->mv); else echo 0.00;?></th>
						<th><?php //	if(isset($ck_fi_nc) && $ck_fi_nc == "Y") echo $this->global_lib->moneyFormater($total_seguro2); else echo  $this->global_lib->moneyFormater($total_seguro);//if (isset($sum->seguro) && !empty($sum->seguro)) echo  $this->global_lib->moneyFormater($sum->seguro); else echo 0.00;?></th>
							-->
					</tr>
                </tfoot>
		<?php //} ?>
		</tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->
  