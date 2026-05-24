<?php if($this->session->userdata('repor_exp') == 'Y'){ ?>
	<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
<?php } ?>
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
            <table class="table table-bordered table-hover" id="abonos">
              <thead>
                <tr>
				  <th> Gestor(es)</th>
				  <th>Fecha(s) de Pago</th>				
				  <th>Total abono (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Principal (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Interes (<?php echo $this->site_currency_symbol; ?>)</th>
				  <th>Saldo Mora</th>				  
				<!--  <th>Deslizamiento </th>
				  <th>Seguro</th>	-->		  
                </tr>
              </thead>
              <tbody>
			  
	<?php
			if($id_ge == 0){
				$nombre = 'Todos los Gestores';
			}else{
				$rc = $this->Common_model->commonQuery("select * from users where user_id = "."'".$id_ge."'");
							if ($rc->num_rows() > 0) {
								$rowUsr = $rc->row();
							}
				$nom_asin = explode(" ", $rowUsr->nombres);
				$ape_asin = explode(" ", $rowUsr->apellidos);
				$nombre = $rowUsr->codigo.' '.$nom_asin[0].' '.$ape_asin[0];
				
			}

	?>

			 
                <tr>				  
				  <td><?php echo $nombre; ?></td>
				  <td><?php echo $rango_fe; ?></td>
				  <td><?php echo  $this->global_lib->moneyFormater($total_abo);?></td>
                  <td><?php echo  $this->global_lib->moneyFormater($total_princiapl);?></td>
				  <td><?php echo  $this->global_lib->moneyFormater($total_interes);?></td>
				  <td><?php echo $this->global_lib->moneyFormater($Saldo_mora); ?></td>
				 <!-- <td><?php //echo  $this->global_lib->moneyFormater($total_mv);?></td>
				  <td><?php //echo  $this->global_lib->moneyFormater($total_seguro);?></td>-->
                </tr>
	
			
              </tbody>
		<?php // }?>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->
  
  