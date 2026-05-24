<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Comprobante de pago| <?php if(isset($company_title) && !empty($company_title)) 
					echo $company_title; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
	<?php 
		echo link_tag("themes/$theme/bootstrap/css/bootstrap.min.css");
		echo link_tag("themes/$theme/css/AdminLTE.min.css");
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
        <?php 

if (isset($gasto) && $gasto->num_rows() > 0) {
	$row = $gasto->row();
	$id_gasto = $row->id_gasto;
	//$ini_p = $row->ini_periodo;
	//$fin_p = $row->fin_periodo;
	$fe_pago = $row->fecha;
    $periodo = $row->periodo;
	$concepto = $row->concepto;
	$cedula = $row->cedula;
	$cargo = $row->cargo;
	$operacion = $row->operacion;
    $moneda = $row->moneda;
    if ($row->moneda == 'CORDOBA') $simbolo_moneda = 'C$';
    elseif ($row->moneda == 'DOLAR') $simbolo_moneda = '$';
    else $simbolo_moneda = '-';
	$nombre = $row->nombre;
	$id_ventanilla = $row->ventanilla;
	//$fecha_ingreso = $row->fecha_ingreso;
	$total_ingresos = $row->total_ingresos;
	$total_deducciones = $row->total_deducciones;
	$neto = $row->net_recibir;
	
} else {
	//$ini_p = "";
	//$fin_p = "";
	$fe_pago = "";
    $periodo = "";
    $concepto = "";
	//$casos = "";
	$cedula = "";
	$cargo = "";
	$operacion = "";
    $moneda = "";
    $simbolo_moneda = '-';
	$nombre = "";
	$id_ventanilla = 0;
	//$fecha_ingreso = "";
	$total_ingresos = "";
	$total_deducciones = "";
	$neto = "";
}

	$branding = $this->global_lib->get_branding();
				
		?>
        <p class="text-left" >
            <img src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>" style="width:100px"><br>
            <span><strong>
                    <?php if(isset($company_tel) && !empty($company_tel)) 
                    echo 'Tel. : '.$company_tel; ?>
                </strong></span><br>
        </p>
		<p class="note"><?php echo strtoupper($branding['company_trade_name']); ?></p>
        <h3 class="text-center">COMPROBANTE DE <?php echo $operacion; ?></h3>
        <!--<h3 class="text-center">COMPROBANTE DE SALIDA DE EFECTIVO DE CAJA</h3>-->
        <!--<h3 class="text-center">LEON, EL SAUCE,BO. BARRIO CENTRO, MODULO # 5 CONTIGO AL SUPERMERCADO PALI</h3>-->
        <!--<h3 class="text-center">R.U.C 0812906890002E</h3>-->
        <div class="row">
            <div class="col-xs-2" >
            <p><strong>Recibo #</strong> : <?php if(isset($id_gasto) && !empty($id_gasto)) echo $id_gasto;?><br>            
               			
		    </div>
            <div class="col-xs-5">
                <p><strong>Nombre</strong> : <?php echo $nombre; ?><br>                
            </div>
            <div class="col-xs-5">
                <p><strong>Cedula de identidad</strong> : <?php echo $cedula;?><br>
            </div>

             
        </div>
		<div class="row">
            <div class="col-xs-4" >
            <p><strong>Fecha de pago</strong> : <?php echo $myHelpers->global_lib->get_default_date('', $fe_pago);?>
			</div>
            <div class="col-xs-4" >
            <p><strong>Cargo</strong> : <?php echo $cargo; ?><br>
			</div>
            <div class="col-xs-4" >
            <?php 
                $rs = $this->Common_model->commonQuery("select * from branch where id_sucursal ="."'".$id_ventanilla."'");
                    if ($rs->num_rows() > 0) {
                        $sucu_row = $rs->row();
                        $nom_sucursal = $sucu_row->nombre;
			    } ?>
                <p><strong>Ventanilla</strong> : <?php echo $nom_sucursal; ?><br> 
			</div>
        </div>
       <!-- <div class="row">
			<!--<div class="col-xs-6" >
                <p><strong>Casos colocados</strong> : <?php //echo $casos;?><br>
                
		   </div>           	
			<div class="col-xs-6" >
                <p><strong>Salario mensual</strong> : <?php //echo $this->global_lib->moneyFormater($salario); ?><br>
		   </div>
		</div>-->
        <div class="row">
            <div class="col-xs-6">
            <p><strong>Periodo</strong> : <?php echo $periodo;?>
            </div>
           <div class="col-xs-6">
            <p><strong>En Concepto</strong> : <?php echo $concepto;?>
            </div>
        </div>		
		<hr style="margin-top:0px;margin-bottom:10px;">
		<div class="row" hidden>
			<div class="col-xs-12 text-center">Conserve  buen record crediticio y su  linea de credito pagando sus cuotas al dia.</div>
			<br><br>			
		</div>

        <table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>Descripion</th>
							<!--<th>Unidades</th>-->
							<th>Importes </th>
							<th>Deducciones</th>							
						</tr>
					</thead>
					<tbody>
                    <?php 

                            if (isset($detalles) && $detalles->num_rows() > 0) {
                                foreach ($detalles->result() as $det) {

                                ?>
                                <tr>
                                <!--<td><?php // echo  $num_de; ?></td>-->
                                <td><?php echo  $det->descripcion; ?></td>
                                <!--<td><?php //echo  $det->unidades; ?></td>-->
                                <td><?php echo $simbolo_moneda.' '.  $this->global_lib->moneyFormaterWithoutSymbol($det->importe); ?></td>
                                <td><?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($det->deducciones); ?></td>
                            </tr>

                       <?php  }
                            }
                    ?>
                    </tbody>
        </table>
        <div class="row">
			<div class="col-xs-8 text-center"><p> <strong>Recibi conforme el valor indicado como finiquito a cobrar correspondiente a mi servicio prestado , trabajo en el cargo y el periodo pactado,  declaro no tener  reclamos por ningun concepto.</strong></p></div>			
            <div class="col-xs-4" style="background-color:#f7f7f7;">
            <!--<h4 style="background-color:#f7f7f7; font-size: 18px; text-align: center; padding: 7px 10px; margin-top: 0;">
                            PREMIUM TEMPLATE
                        </h4>-->
                <p><strong>Total  Ingresos</strong> : <?php  echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($total_ingresos); ?><br>
                <p><strong>Total Deducciones</strong> : <?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($total_deducciones); ?><br>
                <p><strong>Neto recibido</strong> : <?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($neto); ?><br>

            </div>
		</div>
        <br>
        <div class="row">
            <div class="col-xs-4">
                <p><?php echo "__________________________";?></p>
                <p><stron>ELABORADO</stron></p>
            </div>
            <div class="col-xs-4">
                <p><?php echo "__________________________";?></p>
                <p><stron>AUTORIZADO</stron></p>
            </div>
            <div class="col-xs-4">
                <p><?php echo "__________________________";?></p>
                <p><stron>RECIBI CONFORME</stron></p>
                <br>
                <p><?php echo "Cedula: ______________________";?></p>
                <p><?php echo "Nombre: ______________________";?></p>
            </div>
        </div>
        <div class="col-xs-12 text-center"><p> <strong>Gracias por sus servicios DIOS le bendiga </strong></p></div>			
       <!-- <div class="row">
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
        </div>-->
		 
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
         
		 

    <p class="text-center"><?php echo "__________________________________________________________________________________________________" ?></p>

    

    <h3 class="text-center">COMPROBANTE DE <?php echo $operacion; ?></h3>
        <!--<h3 class="text-center">COMPROBANTE DE SALIDA DE EFECTIVO DE CAJA</h3>-->
        <!--<h3 class="text-center">LEON, EL SAUCE,BO. BARRIO CENTRO, MODULO # 5 CONTIGO AL SUPERMERCADO PALI</h3>-->
        <!--<h3 class="text-center">R.U.C 0812906890002E</h3>-->
        <div class="row">
            <div class="col-xs-2" >
            <p><strong>Recibo #</strong> : <?php if(isset($id_gasto) && !empty($id_gasto)) echo $id_gasto;?><br>            
               			
		    </div>
            <div class="col-xs-5">
                <p><strong>Nombre</strong> : <?php echo $nombre; ?><br>                
            </div>
            <div class="col-xs-5">
                <p><strong>Cedula de identidad</strong> : <?php echo $cedula;?><br>
            </div>

             
        </div>
		<div class="row">
            <div class="col-xs-4" >
            <p><strong>Fecha de pago</strong> : <?php echo $myHelpers->global_lib->get_default_date('', $fe_pago);?>
			</div>
            <div class="col-xs-4" >
            <p><strong>Cargo</strong> : <?php echo $cargo; ?><br>
			</div>
            <div class="col-xs-4" >
            <?php 
                $rs = $this->Common_model->commonQuery("select * from branch where id_sucursal ="."'".$id_ventanilla."'");
                    if ($rs->num_rows() > 0) {
                        $sucu_row = $rs->row();
                        $nom_sucursal = $sucu_row->nombre;
			    } ?>
                <p><strong>Ventanilla</strong> : <?php echo $nom_sucursal; ?><br> 
			</div>
        </div>
       <!-- <div class="row">
			<!--<div class="col-xs-6" >
                <p><strong>Casos colocados</strong> : <?php //echo $casos;?><br>
                
		   </div>           	
			<div class="col-xs-6" >
                <p><strong>Salario mensual</strong> : <?php //echo $this->global_lib->moneyFormater($salario); ?><br>
		   </div>
		</div>-->
        <div class="row">
            <div class="col-xs-6">
            <p><strong>Periodo</strong> : <?php echo $periodo;?>
            </div>
           <div class="col-xs-6">
            <p><strong>En Concepto</strong> : <?php echo $concepto;?>
            </div>
        </div>		
		<hr style="margin-top:0px;margin-bottom:10px;">
		<div class="row" hidden>
			<div class="col-xs-12 text-center">Conserve  buen record crediticio y su  linea de credito pagando sus cuotas al dia.</div>
			<br><br>			
		</div>

        <table id="example2" class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>Descripion</th>
							<!--<th>Unidades</th>-->
							<th>Importes </th>
							<th>Deducciones</th>							
						</tr>
					</thead>
					<tbody>
                    <?php 

                            if (isset($detalles) && $detalles->num_rows() > 0) {
                                foreach ($detalles->result() as $det) {

                                ?>
                                <tr>
                                <!--<td><?php // echo  $num_de; ?></td>-->
                                <td><?php echo  $det->descripcion; ?></td>
                                <!--<td><?php //echo  $det->unidades; ?></td>-->
                                <td><?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($det->importe); ?></td>
                                <td><?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($det->deducciones); ?></td>
                            </tr>

                       <?php  }
                            }
                    ?>
                    </tbody>
        </table>
        <div class="row">
			<div class="col-xs-8 text-center"><p> <strong>Recibi conforme el valor indicado como finiquito a cobrar correspondiente a mi servicio prestado , trabajo en el cargo y el periodo pactado,  declaro no tener  reclamos por ningun concepto.</strong></p></div>			
            <div class="col-xs-4" style="background-color:#f7f7f7;">
            <!--<h4 style="background-color:#f7f7f7; font-size: 18px; text-align: center; padding: 7px 10px; margin-top: 0;">
                            PREMIUM TEMPLATE
                        </h4>-->
                <p><strong>Total  Ingresos</strong> : <?php  echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($total_ingresos); ?><br>
                <p><strong>Total Deducciones</strong> : <?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($total_deducciones); ?><br>
                <p><strong>Neto recibido</strong> : <?php echo $simbolo_moneda.' '. $this->global_lib->moneyFormaterWithoutSymbol($neto); ?><br>

            </div>
		</div>
        <br>
        <div class="row">
            <div class="col-xs-4">
                <p><?php echo "__________________________";?></p>
                <p><stron>ELABORADO</stron></p>
            </div>
            <div class="col-xs-4">
                <p><?php echo "__________________________";?></p>
                <p><stron>AUTORIZADO</stron></p>
            </div>
            <div class="col-xs-4">
                <p><?php echo "__________________________";?></p>
                <p><stron>RECIBI CONFORME</stron></p>
                <br>
                <p><?php echo "Cedula: ______________________";?></p>
                <p><?php echo "Nombre: ______________________";?></p>
            </div>
        </div>
        <div class="col-xs-12 text-center"><p> <strong>Gracias por sus servicios DIOS le bendiga </strong></p></div>         
	</div>
		 
      </section><!-- /.content -->
	  
	  
	  
    </div><!-- ./wrapper -->


    <?php 
	echo script_tag("themes/$theme/js/app.min.js");
	?>
  </body>
</html>
