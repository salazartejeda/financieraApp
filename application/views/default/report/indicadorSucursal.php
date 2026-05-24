<?php
	include(APPPATH.'config/database.php');
?>
<style type="text/css">


@media print{
	
	.content-wrapper {width:100%;}
	.content, .invoice .row .col-xs-12{padding:0;}
	.invoice{
		padding:0;
	}
	.invoice .row{
		margin-left:0;
		margin-right:0;
	}
	.content-wrapper{
		margin-left:0px;
	}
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
  <div class="content-wrapper">  
	<section class="content-header">
	  <h1>Indicadores</h1>	  
	</section>
	<section class="content no-print" style="min-height:auto;padding-bottom:0px;">
		<?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
				}
				?>
		<!--
		<div class="row no-print">
			<div class="col-md-6">
				<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'add_form_post','class' => 'form');		 			
					echo form_open_multipart('report/detalle_indicadores_Reg',$attributes); ?>
							<div class="row">
								<div class="col-md-12">
									<div class="row">
										<div class="col-sm-4">											
											<div class="form-group container_gestor" >											
											<label>Filtro por Gestor</label>
											<select class="form-control" style="width: 100%;" name="usuario_list" id="usuario_list" data-id="usuario_list" data-type="att">
												<option value="0">Todos</option>
												<?php
												if (isset($usuarios_lista2) && $usuarios_lista2->num_rows() > 0) {
													foreach ($usuarios_lista2->result() as $row) {
														if ($tipo_f == $row->user_id) {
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
		<div class="col-md-6">
			<div class="box box-primary">
					 <div class="box-body">
						<?php 
					$attributes = array('name' => 'transf_form_post','class' => 'form');		 			
					echo form_open_multipart('report/transferir',$attributes); ?>
							<div class="row">
								<div class="col-sm-12">
									<div class="row">
										<div class="col-sm-12">
											<div class="form-group container_gestor">
											<div>
											<label>Transferir Cartera</label>
											</div>
											<div>
											<div class="col-sm-6">
											<label>DE: </label>
											<select class="form-control" style="width: 100%;" name="usuario_list1" id="usuario_list1" data-id="usuario_list1" data-type="att">
												<option value="0">Seleccionar</option>
												<?php
												if (isset($usuarios_lista2) && $usuarios_lista2->num_rows() > 0) {
													foreach ($usuarios_lista2->result() as $row) {
														/*if ($tipo_f == $row->user_id) {
															$m = "Selected";
														} else {
															$m = "";
														}*/
														echo "<option value='" . $row->user_id . "' >$row->codigo $row->nombres</option>";
													}
												}
												?>
											</select></div>
											<div class="col-sm-6">
											<label>HACIA: </label>
											<select class="form-control" style="width: 100%;" name="usuario_list2" id="usuario_list2" data-id="usuario_list2" data-type="att">											
											<option value="0">Seleccionar</option>
												<?php
												if (isset($usuarios_lista) && $usuarios_lista->num_rows() > 0) {
													foreach ($usuarios_lista->result() as $row) {
														echo "<option value='" . $row->user_id . "' >$row->codigo $row->nombres</option>";
													}
												}
												?>
											</select></div>

											</div>
											</div>
										</div>
									</div>				
								</div>								
							 </div>
							 <br>
							 <div class="row">
							 <div class="col-sm-12">
									<div>
									<input type="submit" class="btn btn-primary" name="submit" value="Transferir" >
									</div>
																	  
							  </div>
							 </div>
						</form>
			</div>
			</div>
		</div>
			
		</div> -->
		<div class="row no-print">
			<div class="col-md-12">
			<?php if($this->session->userdata('repor_exp') == 'Y'){ ?>
			<a id="downloadLink" onclick="exportF(this)" title="Exportar a Excel" data-toggle="tooltip" class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"> Excel</i></a>
			<?php } ?>
			<?php if($this->session->userdata('repor_imprimir') == 'Y'){ ?>
			<a href="#" onclick="window.print();return false;" class="btn btn-primary">Print <i class="fa fa-print"></i> </a>
			<?php } ?>
			</div>
		</div>
	</section>	
	<!-- Main content -->
        <section class="content">
			<div class="invoice" id="CampoPrint">
          <!-- title row -->
			  <div class="row">			  
				<div class="col-xs-12">				
				<h2 class="page-header" style="text-align: center; border-bottom: 1px dashed rgb(238, 238, 238);">Indicadores Regional</h2>				
				  <h2 class="page-header">				  	
					<small class="pull-right">Fecha: <?php echo $myHelpers->global_lib->get_default_date('',time()); ?></small>
					<p>Sucursal: <?php echo "Todas las Sucursales"; ?></p>					
				  </h2>
				   
				</div><!-- /.col -->
			  </div>
          <!-- Table row -->
         <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Sucursal</th>
				  <th>Saldo de Cartera</th>
				  <th>Saldo de cartera principal</th>
				  <th>Total Desembolsado</th>				  
				  <th># de clientes</th>
				  <th># de clientes en mora corriente</th>
				  <th>Saldo de mora corriente</th>
				  <th>% de cartera en mora corriente</th>
				  <th># de clientes vencidos</th>
				  <th>Saldo de cartera vencida</th>				  
				  <th>% de cartera vencida</th>
				  <th>Total % Mora</th>
				  <th>Total cartera en exposicion</th>
				  <th>Total clientes en mora</th>
				  <th>Cliente nuevos colocados</th>
				  <th>Cliente cancelados en el mes</th>
				  <th>Cliente renovados en el mes</th>
				  <th>% de retencion</th>
				  <th>Recuperacion principal en mes</th>
                </tr>
              </thead>
              <tbody>
	<?php
?>
<?php
if (isset($db) && is_array($db)) {

	$SumaTotalSaldoCartera = 0;
	$TotalCarteraPrincipal = 0;
	$TotalDesembolsos = 0;
	$TotalClientes = 0;
	$TotalClientesMoraCorriente = 0;
	$TotalSaldoMoraCorriente = 0;
	$TotalClientesVencidos = 0;
	$TotalSaldoCarteraVencida = 0;
	$TotalCarteraExposicion = 0;

	$TotalClientesNuevos = 0;
	$TotalClientesCancelados = 0;
	$TotalClientesRenovados = 0;
	$TotalRecuperacionMes = 0;

	//$this->output->cache(30);
	$this->output->delete_cache();
	$this->output->delete_cache("/report/indicadorSucursal");	
	foreach ($db as $database => $config) {
		/*	$id = $row->user_id;
			$cod = $row->codigo;			
			$nom_asin = explode(" ", $row->nombres);
			$ape_asin = explode(" ", $row->apellidos);*/
			$Sucursal = $database;

			//Clientes Asignados
			$sumClientesAsig = $this->Common_model->get_CteAsignadosSucu($Sucursal);
			$ClientesAsignados = $sumClientesAsig["sumCteAsignados"];
			

			if($ClientesAsignados > 0){
				$TotalClientes = $TotalClientes + $ClientesAsignados;
			//Saldo de Cartera
			$ArraySaldoCartera = $this->Common_model->get_SaldoCarteraSucu($Sucursal);
			$saldoCartera = $ArraySaldoCartera["sumSaldoCartera"];
			$SumaTotalSaldoCartera = $SumaTotalSaldoCartera + $saldoCartera;
			//Saldo de cartera Principal			
			$ArraySaldoCarteraPrincipal = $this->Common_model->get_saldoCarteraPrincipalSucu($Sucursal);
			$SaldoCarteraPrincipal = $ArraySaldoCarteraPrincipal["sumCarteraPrincipal"];
			$TotalCarteraPrincipal = $TotalCarteraPrincipal + $SaldoCarteraPrincipal;
			//Desembolsos del mes en curso
			$ArraydesembolsadosMes = $this->Common_model->get_DesembolsoMesSucu($Sucursal);
			$Desembolsos = $ArraydesembolsadosMes["sumDesembolsosMes"];
			$TotalDesembolsos = $TotalDesembolsos + $Desembolsos;
			
			//Saldo mora corriente
			$MoraCorriente = $this->Common_model->get_carteraMoraCorrienteSucu($Sucursal);
			$CtesMoraCorriente = $MoraCorriente["CteMoraCorriente"];
			$SaldoMoraCorriente = $MoraCorriente["SaldoPendienteCorriente"];
			$TotalClientesMoraCorriente = $TotalClientesMoraCorriente + $CtesMoraCorriente;
			$TotalSaldoMoraCorriente = $TotalSaldoMoraCorriente + $SaldoMoraCorriente;
			//Saldos Cartera Vencida
			$carteraVencida = $this->Common_model->get_carteraVencidaSucu($Sucursal); 
			$CteCarteraVencida = $carteraVencida["CteCarterVencida"];
			$SaldoCarteraVencida = $carteraVencida["sumCarteraVencida"];
			$TotalClientesVencidos = $TotalClientesVencidos + $CteCarteraVencida;
			$TotalSaldoCarteraVencida = $TotalSaldoCarteraVencida + $SaldoCarteraVencida;
			//Total Cartera Exposicion
			$CarteraExposicion = $SaldoMoraCorriente + $SaldoCarteraVencida;
			 $TotalCarteraExposicion = $TotalCarteraExposicion + $CarteraExposicion;
			//Total Cliente Mora
			$TotalCtesMora = $CtesMoraCorriente + $CteCarteraVencida;
			//Clientes Nuevos
			 $CteNuevos = $MoraCorriente["SumCteNuevos"];
			 $TotalClientesNuevos = $TotalClientesNuevos + $CteNuevos;
			 //Clientes Cancelados			 
			 $Cancelados = $this->Common_model->get_ClientesCanceladosSucu($Sucursal);
			 $CtesCancelados = $Cancelados["CteCancelados"];
			 $TotalClientesCancelados = $TotalClientesCancelados + $CtesCancelados;
			 // Clientes Renovados
			 $CtesRenovados = $MoraCorriente["SumCteRenovados"];
			 $TotalClientesRenovados = $TotalClientesRenovados + $CtesRenovados;
			 //Recuperacion del monto principal o saldo principal mes actual
			 $recuperacionMesActual = $this->Common_model->get_recuperacionPrincipalMesSucu($Sucursal);
			 $RecuperacionDelPrincipal = $recuperacionMesActual["SumaPrincipal"];
			 $TotalRecuperacionMes = $TotalRecuperacionMes + $RecuperacionDelPrincipal;


			// Calculos de %

			if($saldoCartera > 0){
				//$por_mora_c = ($SaldoMoraCorriente/$SaldoCarteraPrincipal) * 100;
				$por_mora_c = ($SaldoMoraCorriente/$saldoCartera) * 100;
			}else 
				$por_mora_c = 0;

			if($saldoCartera > 0){
				//$por_c_ven = ($SaldoCarteraVencida/$SaldoCarteraPrincipal) * 100;
				$por_c_ven = ($SaldoCarteraVencida/$saldoCartera) * 100;
			}else 
				$por_c_ven = 0;
			//Calculo total % mora
			if($saldoCartera > 0){
				//$por_c_ven = ($SaldoCarteraVencida/$SaldoCarteraPrincipal) * 100;
				$total_por_mora = ($CarteraExposicion/$saldoCartera) * 100;
			}else 
				$total_por_mora = 0;


			if($CtesCancelados > 0)
				$porRetencion = ($CtesRenovados/$CtesCancelados) * 100;
			else
				$porRetencion = 0;

?>
			<tr
			<?php 
				//if($tipo_f > 0 && $tipo_f != $id)
				//	echo "hidden";			
			?>
			>
				  <td><?php echo $Sucursal;?></td>
				  <td><?php
					echo $myHelpers->global_lib->moneyFormater($saldoCartera);
					?></td>
				  <td><?php 
					echo $myHelpers->global_lib->moneyFormater($SaldoCarteraPrincipal);?></td>
				 <td><?php					
					echo $myHelpers->global_lib->moneyFormater($Desembolsos); ?>
					</td>
				  <td><?php 
				  echo $ClientesAsignados;
				 ?></td>
				  <td><?php
				   echo $CtesMoraCorriente;
				 ?></td>
				  <td><?php
				  		echo $myHelpers->global_lib->moneyFormater($SaldoMoraCorriente);
					?>
					</td>
				  <td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($por_mora_c);?></td>
				  <td><?php
				  echo $CteCarteraVencida;
				 ?></td>
				  <td><?php
				  echo $myHelpers->global_lib->moneyFormater($SaldoCarteraVencida); 
				  ?></td>
				  <td><?php echo  $this->global_lib->moneyFormaterWithoutSymbol($por_c_ven);?></td>
				  <td><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($total_por_mora); //echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($por_mora_c + $por_c_ven); ?></td>
				  <td><?php echo $myHelpers->global_lib->moneyFormater($CarteraExposicion); ?></td>
				  <td><?php echo $TotalCtesMora; ?></td>
				  <td><?php 
				  echo $CteNuevos ?></td>
				  <td><?php 
				   
					echo  $CtesCancelados;
					?></td>
				  <td><?php
				echo  $CtesRenovados;
				  ?></td>
				  <td><?php 
					 echo  $this->global_lib->moneyFormaterWithoutSymbol($porRetencion);?></td>
				  <td><?php 				
				  echo $myHelpers->global_lib->moneyFormater($RecuperacionDelPrincipal);
				   ?></td>
            </tr>
<?php 
			}//cierre del if
	}//fin foreach

	$TotalClientesMora = $TotalClientesMoraCorriente + $TotalClientesVencidos;
	/*if($TotalCarteraPrincipal > 0)
		$Total_porcentaje_MoraC = ($TotalSaldoMoraCorriente / $TotalCarteraPrincipal) *100;
	else
		$Total_porcentaje_MoraC = 0;
	
	if($TotalCarteraPrincipal > 0)
		$Total_porcentaje_CarteraV = ($TotalSaldoCarteraVencida / $TotalCarteraPrincipal) * 100;
	else
		$Total_porcentaje_CarteraV = 0;*/
	if($SumaTotalSaldoCartera > 0)
		$Total_porcentaje_MoraC = ($TotalSaldoMoraCorriente / $SumaTotalSaldoCartera) *100;
	else
		$Total_porcentaje_MoraC = 0;
	
	if($SumaTotalSaldoCartera > 0)
		$Total_porcentaje_CarteraV = ($TotalSaldoCarteraVencida / $SumaTotalSaldoCartera) * 100;
	else
		$Total_porcentaje_CarteraV = 0;

	//nuevo calculo
	if($SumaTotalSaldoCartera > 0)
		$Total_porcentaje_mora = ($TotalCarteraExposicion / $SumaTotalSaldoCartera) * 100;
	else
		$Total_porcentaje_mora = 0;

	if($TotalClientesCancelados > 0)
		$Total_por_retencion = ($TotalClientesRenovados/$TotalClientesCancelados) * 100;
	else
	 	$Total_por_retencion = 0;


//$this->session->set_userdata('base_datos', 'Rio Blanco');
?>               	
              </tbody>
			  <tfoot>
                    <tr
					<?php 
						//if($tipo_f != 0 )
						//	echo "hidden";
							?>
					>
                        <th>Totales</th>
						<th><?php echo  $myHelpers->global_lib->moneyFormater($SumaTotalSaldoCartera);?></th>
						<th><?php echo  $myHelpers->global_lib->moneyFormater($TotalCarteraPrincipal);?></th>
                        <th><?php echo  $myHelpers->global_lib->moneyFormater($TotalDesembolsos);?></th>
						<th><?php echo $TotalClientes?></th>
						<th><?php echo  $TotalClientesMoraCorriente;?></th>
						<th><?php echo  $myHelpers->global_lib->moneyFormater($TotalSaldoMoraCorriente);?></th>
						<th><?php if($TotalClientes > 0) echo   $this->global_lib->moneyFormaterWithoutSymbol($Total_porcentaje_MoraC); else echo '0';?></th>
                        <th><?php echo $TotalClientesVencidos?></th>
						<th><?php echo  $myHelpers->global_lib->moneyFormater($TotalSaldoCarteraVencida);?></th>
                        <th><?php if($TotalSaldoCarteraVencida > 0 && $TotalCarteraPrincipal > 0) echo  $this->global_lib->moneyFormaterWithoutSymbol($Total_porcentaje_CarteraV); else echo '0';?></th>
						<th><?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($Total_porcentaje_mora);// $myHelpers->global_lib->moneyFormaterWithoutSymbol($Total_porcentaje_MoraC + $Total_porcentaje_CarteraV);?></th>
                        <th><?php echo  $myHelpers->global_lib->moneyFormater($TotalCarteraExposicion);?></th>
                        <th><?php echo $TotalClientesMora;?></th>
						<th><?php echo $TotalClientesNuevos;?></th>
						<th><?php echo $TotalClientesCancelados;?></th>
                        <th><?php  echo $TotalClientesRenovados;?></th>
                        <th><?php echo  $myHelpers->global_lib->moneyFormaterWithoutSymbol($Total_por_retencion);?></th>
                        <th><?php echo  $myHelpers->global_lib->moneyFormater($TotalRecuperacionMes); ?></th>
                    </tr>
         
<?php		}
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
		var nombre = 'Indicadores_Sucursales_';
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