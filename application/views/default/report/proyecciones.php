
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
												if (isset($usuarios_lista2) && $usuarios_lista2->num_rows() > 0) {
													foreach ($usuarios_lista2->result() as $row) {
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
$Total_CobrosDia = 0;
$Total_PagosHoy = 0;
$Tota_ClientesAnteriores = 0;
$Total_metas = 0;
$Total_ClientesActuales = 0;
$Total_Clientes_CC_CV_MesAnt = 0;
$Total_Clientes_CC_CV_MesActual = 0;
$Total_Recuperacion = 0;
$Total_ClientesCanceladosActual = 0;
foreach ($usuarios_lista->result() as $row) {
			$id = $row->user_id;	
			$sumClientesAsig = $this->Common_model->get_CteAsignados($id);
			$ClientesAsignados = $sumClientesAsig["sumCteAsignados"];

			if($ClientesAsignados > 0){

			$cod = $row->codigo;
			$nom_asin = explode(" ", $row->nombres);
			$ape_asin = explode(" ", $row->apellidos);
			$meta = $row->meta;
			$Total_metas = $Total_metas + $meta;
			//$tt_suma_recuperacion = $tt_suma_recuperacion + $suma_recuperacion;

			?>
<tr 
<?php

//if(isset($tipo_b) && $tipo_b != $id && $tipo_b >0)
	//echo "hidden";
/*if($totales_cte_hoy <= 0)
	echo "hidden";*/
?>
>
				<?php 
				
				$cobrosDia = $this->Common_model->get_cobrosDelDia($id);
				$cobrosHoy =  $cobrosDia["CobrosDelDia"]; 
				$Total_CobrosDia = $Total_CobrosDia + $cobrosHoy;

				$pagosIngresados = $this->Common_model->get_pagosIngresadosHoy($id);
				$pagoHoy = $pagosIngresados["pagosIngresadosHoy"];
				$Total_PagosHoy = $Total_PagosHoy + $pagoHoy;

				
				$Total_ClientesActuales = $Total_ClientesActuales + $ClientesAsignados;

				$clientesMesAnterior = $this->Common_model->get_clienteMesAnterior($id);
				$cteMesAnt = $clientesMesAnterior["ClientesAnte"];
				$Tota_ClientesAnteriores = $Tota_ClientesAnteriores + $cteMesAnt;

				$clientesCanceladosEsteMes = $this->Common_model->get_ClientesCancelados($id);
				$cteCanceladosMesActual = $clientesCanceladosEsteMes["CteCancelados"];
				$Total_ClientesCanceladosActual = $Total_ClientesCanceladosActual + $cteCanceladosMesActual;
				
				
				$clientesMesActual = $this->Common_model->get_clientesMesActual($id);
				$cteMesActual = $clientesMesActual["cteMesActual"];

				$cteMesAnterior = $cteMesAnt + $cteCanceladosMesActual;

				$corrienteVencidoAnterior = $this->Common_model->get_Mora_Corriente_Vencidos_MesAnterior($id);
				$Clientes_CC_CV_mesAnterior = $corrienteVencidoAnterior["total_Mora_Corriente_Ven"];
				$Total_Clientes_CC_CV_MesAnt = $Total_Clientes_CC_CV_MesAnt + $Clientes_CC_CV_mesAnterior;


				//Mes en curso
				$MoraCorriente = $this->Common_model->get_carteraMoraCorriente($id);
				$CtesMoraCorriente = $MoraCorriente["CteMoraCorriente"];

				$carteraVencida = $this->Common_model->get_carteraVencida($id); 
				$CteCarteraVencida = $carteraVencida["CteCarterVencida"];

				$Clientes_CC_CV_mesActual = $CtesMoraCorriente + $CteCarteraVencida;
				$Total_Clientes_CC_CV_MesActual = $Total_Clientes_CC_CV_MesActual + $Clientes_CC_CV_mesActual;

				//Diferencia
				$MasMenosCTE = $Clientes_CC_CV_mesAnterior - $Clientes_CC_CV_mesActual;
				if($MasMenosCTE < 0)
					$DifMasMenosCte = $MasMenosCTE * (-1);
				else
					$DifMasMenosCte = $MasMenosCTE;

				//Calculo porcentaje

				if($Clientes_CC_CV_mesActual > 0)
					$Porc = $this->global_lib->moneyFormaterWithoutSymbol(($Clientes_CC_CV_mesActual/($cteMesActual + $cteMesAnterior))*100);
				else
					$Porc = '-';

				//Recuperacoin del mes
				$recuperacionMesActual = $this->Common_model->get_recuperacionPrincipalMes($id);
				 $RecuperacionDelPrincipal = $recuperacionMesActual["SumaPrincipal"];
				 $Total_Recuperacion = $Total_Recuperacion + $RecuperacionDelPrincipal;


				$metaGlobal = $meta;
				$desfaceExcedente = $ClientesAsignados - $metaGlobal;
				if($ClientesAsignados == 0)
					$CrescimientoClientes = 0;
				else{
					if($ClientesAsignados < $cteMesAnterior)
						$CrescimientoClientes = 0;
					else
						$CrescimientoClientes = $ClientesAsignados - $cteMesAnterior;
				}
				
				?>
			  <td><?php echo $nom_asin[0].' '.$ape_asin[0];?></td>	
				<td><?php
				echo $cobrosHoy;
				?></td>
				<td><?php
				echo $pagoHoy;
				?></td>
				<td><?php 
				echo $cteMesAnterior;				
				?></td>
				<td><?php echo $metaGlobal;?></td>
				<td><?php
				echo $ClientesAsignados; ?></td>
				<td><?php
				echo $desfaceExcedente;
				 //echo $desface;?></td>
				<td><?php echo $CrescimientoClientes;?></td>
				<td><?php
				 echo $Clientes_CC_CV_mesAnterior; 
				//echo ($suma_mora_cc + $suma_vencidos);//echo $num_cte_mora_mesAnt;
				?></td>
				<td><?php
				echo $Clientes_CC_CV_mesActual; 
				//echo ($suma_mora_cc_actual+$suma_vencidos_actual);?></td>
				<td><?php echo $DifMasMenosCte;?></td>
				<td><?php
				echo $Porc; 
				//echo  $porcentaje;?></td>
				<td><?php
				echo $myHelpers->global_lib->moneyFormater($RecuperacionDelPrincipal); 
				//echo  $this->global_lib->moneyFormaterWithoutSymbol($sumDepo);?></td>

            </tr>
<?php		
		

		$Totlal_desfaceExcedente = $Total_ClientesActuales - $Total_metas;
		
		//SE muestran los clientes anteriores que aun no habian cancelado al iniciar el mes
		$Total_Anteriores = $Tota_ClientesAnteriores + $Total_ClientesCanceladosActual;

		if($Total_ClientesActuales == 0)
			$Total_CrescimientoClientes = 0;
		else{
			if($Total_ClientesActuales < $Total_Anteriores)
				$Total_CrescimientoClientes = 0;
			else
				$Total_CrescimientoClientes = $Total_ClientesActuales - $Total_Anteriores;
		}


		$Total_MasMenosCTE = $Total_Clientes_CC_CV_MesAnt - $Total_Clientes_CC_CV_MesActual;
		if($Total_MasMenosCTE < 0)
			$Total_DifMasMenosCte = $Total_MasMenosCTE * (-1);
		else
			$Total_DifMasMenosCte = $Total_MasMenosCTE;

		
		if($Total_Clientes_CC_CV_MesActual > 0)
			$Total_Porc = $this->global_lib->moneyFormaterWithoutSymbol(($Total_Clientes_CC_CV_MesActual/($Total_ClientesActuales + $Tota_ClientesAnteriores))*100);
		else
			$Total_Porc = '-';


		
?>
<?php 
			}
}//fin foreach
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
                        <th><?php echo  $Total_CobrosDia;?></th>
						<th><?php echo  $Total_PagosHoy;?></th>
						<!--SE muestran los clientes anteriores que aun no habian cancelado al iniciar el mes-->						
						<th><?php echo  $Total_Anteriores?></th>
						<th><?php echo  $Total_metas;?></th>
						<th><?php echo  $Total_ClientesActuales;?></th>
						<th><?php echo  $Totlal_desfaceExcedente;?></th>
						<th><?php echo  $Total_CrescimientoClientes;?></th>
						<th><?php echo  $Total_Clientes_CC_CV_MesAnt;?></th>
						<th><?php echo  $Total_Clientes_CC_CV_MesActual;?></th>
						<th><?php echo  $Total_DifMasMenosCte;?></th>
						<th><?php echo  $Total_Porc;?></th>
						<th><?php echo  $this->global_lib->moneyFormater($Total_Recuperacion);?></th>
                    </tr>
<?php	
}	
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