<!-- title row -->
<?php if($this->session->userdata('repor_exp') == 'Y'){ ?>
 <a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
<?php } ?>
<!--<div class="row no-print">
            <div class="col-xs-12">
			
			  <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right">Imprimir <i class="fa fa-print"></i> </a>
</div>
</div>-->
<div class="row">
				<div class="col-xs-12">
				
				<h2 class="page-header" style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);">Recuperacion diaria de la suma de recibos</h2>
				
				  <h2 class="page-header">
					<?php if(isset($compnay_title) && !empty($compnay_title)) echo $compnay_title; else echo '&nbsp;'; ?>
					<!--<small class="pull-right">Fecha: <?php echo $myHelpers->global_lib->get_default_date('',time()); ?></small>-->
				  </h2>
				  
				   
				</div><!-- /.col -->
			  </div>			
		<div class="row" >
          <div class="col-xs-12 table-responsive">
            <table id="example abonos" class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>Fecha</th>
				  <th>Abono de Credito</th>
				  <th>Principal</th>
				  <th>Intereses</th>
				  <!--<th>Mantenimiento Valor</th>
				  <th>Seguro</th>-->
				  <th>Saldo Mora</th>
				  <th>Total Ingreso del dia</th>
				  <!--<th class="no-print"></th>-->
				
                </tr>
              </thead>
              <tbody>
			  
	<?php

	 if ($this->session->userdata('user_type') != 'admin') 
	 		$where = " and lp.user_id = ".$this->session->userdata('user_id')." ";
	 else
	 	$where = "";
		
		$diaBB = $this->global_lib->get_timestamp_from_date($primerdia);
		$totaldepo = 0;
		$totalprinc = 0;
		$totalInte = 0;
		$totalMv = 0;
		$totalSeguro = 0;
		$total_saldo_mora = 0;


		for($c = 0; $c <= $cantDia; $c++)
		{
			$total_mora = 0;
			if($c == 0)
				$diaBB = $diaBB;
			else
				$diaBB = strtotime("+1 days",$diaBB);	

			if(isset($ck_fi_nc) && $ck_fi_nc == 'Y'){
				$SumDia = $this->Common_model->commonQuery("
				select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(lp.interes) as TotalI, SUM(lp.mv) as Tmv, SUM(lp.seguro) as Tseguro from loan_payments as lp
				
				where lp.nota_credi = 'Y' and lp.payment_date = ".$diaBB."
											
				$where");
				$totales = $this->Common_model->commonQuery("
				select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(interes) as TotalI,SUM(lp.mv) as Tmv, SUM(lp.seguro) as Tseguro from loan_payments as lp

				where lp.nota_credi = 'Y' and lp.payment_date = ".$diaBB."
				$where");

				if($totales->num_rows() > 0)
				{
				$Tabonos = $totales->row();
				$totaldepo = $totaldepo + $Tabonos->TotalAbono;
				$totalprinc = $totalprinc + $Tabonos->TotalP;
				$totalInte = $totalInte + $Tabonos->TotalI;
				//$totalMv = $totalMv + $Tabonos->Tmv;
				//$totalSeguro = $totalSeguro + $Tabonos->Tseguro;

				}

			}else{

			/*	if(isset($ck_fi_mora) && $ck_fi_mora == 'Y'){
					$SumDia = $this->Common_model->commonQuery("
					select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(lp.interes) as TotalI, SUM(lp.mv) as Tmv, SUM(lp.seguro) as Tseguro from loan_payments as lp
					
					where lp.recu_mora = 'Y' and lp.payment_date = ".$diaBB."
												
					$where");
					$totales = $this->Common_model->commonQuery("
					select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(interes) as TotalI,SUM(lp.mv) as Tmv, SUM(lp.seguro) as Tseguro from loan_payments as lp
	
					where lp.recu_mora = 'Y' and lp.payment_date = ".$diaBB."
					$where");
	
					if($totales->num_rows() > 0)
					{
					$Tabonos = $totales->row();
					$totaldepo = $totaldepo + $Tabonos->TotalAbono;
					$totalprinc = $totalprinc + $Tabonos->TotalP;
					$totalInte = $totalInte + $Tabonos->TotalI;
					$totalMv = $totalMv + $Tabonos->Tmv;
					$totalSeguro = $totalSeguro + $Tabonos->Tseguro;
	
					}
				}else{*/
					
					$SumDia = $this->Common_model->commonQuery("
										select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(lp.interes) as TotalI, SUM(lp.mv) as Tmv, SUM(lp.seguro) as Tseguro from loan_payments as lp
										
										where lp.nota_credi <> 'Y' and lp.payment_date = ".$diaBB."
																	
										$where");
					$totales = $this->Common_model->commonQuery("
					select SUM(lp.deposit_amount)as TotalAbono, SUM(lp.principal) as TotalP, SUM(interes) as TotalI,SUM(lp.mv) as Tmv, SUM(lp.seguro) as Tseguro from loan_payments as lp
					
					where lp.nota_credi <> 'Y' and lp.payment_date = ".$diaBB."
					$where");

					if($totales->num_rows() > 0)
					{
						$Tabonos = $totales->row();
						$totaldepo = $totaldepo + $Tabonos->TotalAbono;
						$totalprinc = $totalprinc + $Tabonos->TotalP;
						$totalInte = $totalInte + $Tabonos->TotalI;
						$totalMv = $totalMv + $Tabonos->Tmv;
						$totalSeguro = $totalSeguro + $Tabonos->Tseguro;

					}

					
					$sumMora = $this->Common_model->commonQuery("
					select r.saldo_mora, r.id, r.id_loan from recibos r LEFT join loan_payments lp on r.id = lp.id_recibo where lp.nota_credi <> 'Y' and r.saldo_mora > 0 and lp.payment_date = ".$diaBB." $where GROUP by lp.id_recibo");
						if ($sumMora->num_rows() > 0) {
																							
							foreach($sumMora->result() as $rowM){
								$total_mora = $total_mora + $rowM->saldo_mora;													

							}
						}
						$total_saldo_mora =  $total_saldo_mora + $total_mora;



				//}
			}



			if($SumDia->num_rows() > 0)
			{
				$sum = $SumDia->row();		
	?>
			 
                <tr>
				  <td><?php 
				  echo $myHelpers->global_lib->get_default_date("",$diaBB); ?></td>
				  <td><?php  echo $this->global_lib->moneyFormaterWithoutSymbol($sum->TotalAbono);?></td>
				  <td><?php  echo $this->global_lib->moneyFormaterWithoutSymbol($sum->TotalP);?></td>
				  <td><?php  echo $this->global_lib->moneyFormaterWithoutSymbol($sum->TotalI);?></td>
				<!--  <td><?php //echo $this->global_lib->moneyFormaterWithoutSymbol($sum->Tmv); ?></td>
				  <td><?php // echo $this->global_lib->moneyFormaterWithoutSymbol($sum->Tseguro); ?></td>-->
				  <td><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_mora); ?></td>				  
				  <td><?php  echo $this->global_lib->moneyFormaterWithoutSymbol($Tabonos->TotalAbono);?></td>
				  				 
                </tr>
	<?php }
		}
		?>	
              
			  <tfoot>
                    <tr>                     
                        <th>Totales</th>
                        <th><?php echo  $this->global_lib->moneyFormater($totaldepo);?></th>
                        <th><?php echo  $this->global_lib->moneyFormater($totalprinc);?></th>
						<th><?php echo  $this->global_lib->moneyFormater($totalInte);?></th>
                        <!--<th><?php //echo  $this->global_lib->moneyFormater($totalMv);?></th>
						<th><?php //echo  $this->global_lib->moneyFormater($totalSeguro);?></th>-->
                        <th><?php echo $this->global_lib->moneyFormaterWithoutSymbol($total_saldo_mora); ?></th>
						<th><?php echo  $this->global_lib->moneyFormater($totaldepo);?></th>
                    </tr>
                </tfoot>
				</tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->