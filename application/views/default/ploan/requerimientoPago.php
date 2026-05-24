<!DOCTYPE html>
<html>
<head>
  <title>REQUERIMIENTO P.</title>
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
  .subrayado {
    text-decoration: underline; /* Subrayar el texto */
    /* Opciones adicionales de estilo */
    /* text-decoration-color: blue; */ /* Cambiar el color del subrayado */
    /* text-decoration-style: dotted; */ /* Cambiar el estilo del subrayado (punteado, discontinuo, etc.) */
    /* text-decoration-line: overline; */ /* Agregar una línea sobre el texto en lugar de subrayarlo */
  }
  p{
    font-size: 21px;
    text-align: justify;
  }
</style>

<style>
  @media print {
    .row {
      display: flex;
      flex-wrap: wrap;
    }
    .col-6 {
      width: 50%;
      flex: 0 0 50%;
    }
  }
</style>
</head>
<?php
//carga directa de la vista estado de cuenta
if ($customer_loan_detail->num_rows() > 0) {
	$row = $customer_loan_detail->row();
  $row_f = $myHelpers->Common_model->commonQuery("select * from fiadores where id_fiador = '$row->fiador'");
  $periodo = $row->time_periods." MESES";
  $frecuencia = $row->frecuencia;

  if ($frecuencia == 1) {
    $frec = 'diariamente';
  }
  else if ($frecuencia == 7) {
    $frec = 'semanalmente';
  } else if ($frecuencia == 15) {
    $frec = 'quincenalmente';
  } else {
    $frec = 'mensualmente';
  }

  if ($row_f->num_rows() > 0) {
    $row_fiador = $row_f->row();
    $nombreFiador = $row_fiador->nombres;
    $cedulaFiador = $row_fiador->cedula;
    $direccionFiador = $row_fiador->direccion;
    $numeroFiador =  $row_fiador->celular;
  } else {
    $nombreFiador = "";
    $cedulaFiador = "";
    $direccionFiador = "";    
  }
} else {
}

?>
<?php 
function dividir_cadena($cadena, $longitud)
{
    $partes = str_split($cadena, $longitud);
    return $partes;
}
function numero_a_letras2($numero)
{
    $unidades = array('cero', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve');

    $numero_en_letras = '';

    for ($i = 0; $i < strlen($numero); $i++) {
        $digito = intval($numero[$i]);
        $numero_en_letras .= $unidades[$digito] . ' ';
    }

    return trim($numero_en_letras);
}
function mesEnLetras($numeroMes) {
  $meses = array(
      1 => 'Enero',
      2 => 'Febrero',
      3 => 'Marzo',
      4 => 'Abril',
      5 => 'Mayo',
      6 => 'Junio',
      7 => 'Julio',
      8 => 'Agosto',
      9 => 'Septiembre',
      10 => 'Octubre',
      11 => 'Noviembre',
      12 => 'Diciembre'
  );

  return isset($meses[$numeroMes]) ? $meses[$numeroMes] : 'Mes no válido';
}
function separarFecha($fecha) {
  // Separar la fecha en día, mes y año usando la función explode
  list($dia, $mes, $ano) = explode('/', $fecha);

  // Convertir cada parte en números enteros (opcional, dependiendo de cómo planees usar los valores)
  $dia = intval($dia);
  $mes = intval($mes);
  $ano = intval($ano);

  // Devolver los valores separados como un array
  return array(
      'dia' => $dia,
      'mes' => $mes,
      'ano' => $ano
  );
}

function quitar_guiones($cadena)
{
    $cadena_sin_guiones = str_replace('-', '', $cadena);
    return $cadena_sin_guiones;
}
function quitar_letras($cadena)
{
    $cadena_sin_letras = preg_replace('/[a-zA-Z]/', '', $cadena);
    return $cadena_sin_letras;
}
function quitar_numeros($cadena)
{
    $cadena_sin_numeros = preg_replace('/\d/', '', $cadena);
    return $cadena_sin_numeros;
}
function cantidadEnLetras($cantidad) {
  $unidades = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve'];
  $especiales = ['diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve'];
  $decenas = ['veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
  $centenas = ['cien', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];
  $miles = ['', 'mil', 'millón', 'mil millones', 'billón']; // Puedes agregar más si necesitas números mayores

  if ($cantidad >= 1 && $cantidad <= 999) {
      if ($cantidad <= 9) {
          return $unidades[$cantidad];
      } elseif ($cantidad >= 10 && $cantidad <= 19) {
          return $especiales[$cantidad - 10];
      } elseif ($cantidad >= 20 && $cantidad <= 99) {
          $decena = floor($cantidad / 10);
          $unidad = $cantidad % 10;
          return $decenas[$decena - 2] . ($unidad !== 0 ? ' y ' . $unidades[$unidad] : '');
      } elseif ($cantidad >= 100 && $cantidad <= 999) {
          $centena = floor($cantidad / 100);
          $decenaRestante = $cantidad % 100;
          return $centenas[$centena - 1] . ($decenaRestante !== 0 ? ' ' . cantidadEnLetras($decenaRestante) : '');
      }
  } else {
      for ($i = count($miles) - 1; $i >= 0; $i--) {
          $base = pow(1000, $i);
          if ($cantidad >= $base) {
              $parteEntera = floor($cantidad / $base);
              $parteRestante = $cantidad % $base;
              return cantidadEnLetras($parteEntera) . ' ' . $miles[$i] . ($parteRestante !== 0 ? ' ' . cantidadEnLetras($parteRestante) : '');
          }
      }
  }

  return 'Cantidad no soportada';
}


$CedulaSinGuion = quitar_guiones($row->num_identificacion );
$CedulaSinLetra = quitar_letras($CedulaSinGuion);
$cedulaUltimaLetra = quitar_numeros($CedulaSinGuion);
$cedula_deudor = numero_a_letras2($CedulaSinLetra);
$dividirCedula = dividir_cadena($cedula_deudor, 2);

$montoPrincipal = $row->principal_amount;
$totalPagar = $row->total_monto_pagar;
$montoDolar = round($montoPrincipal / 32.6243, 2);//Tasa Oficial
$parteEnteraDolar = intval($montoDolar);
$parteDecimalDolar = fmod($montoDolar, 1) * 100;

$parteEnteraTotal = intval($totalPagar);
$parteDecimalTotal = fmod($totalPagar, 1) * 100;
// Obtener la parte entera del número
$parteEntera = intval($montoPrincipal);

// Obtener la parte decimal del número
$parteDecimal = fmod($montoPrincipal, 1) * 100;

$montoEnLetras = cantidadEnLetras($parteEntera);
$montoEnLetrasDolar = cantidadEnLetras($parteEnteraDolar);
$montoEnLetrasTotalPa = cantidadEnLetras($parteEnteraTotal);
$fecha_aprobacion =  $myHelpers->global_lib->get_default_date('',$row->fe_aprobacion);
$fecha_vencimiento = $myHelpers->global_lib->get_default_date('',$row->fecha_vencimiento);
$fechaSeparada = separarFecha($fecha_aprobacion);
$fechaVencSeparada = separarFecha($fecha_vencimiento);

$fechaHoy = separarFecha( $myHelpers->global_lib->get_default_date('',time()));


$nombreNegrita = '<strong>'. strtoupper($row->customer_name).' </strong>';
$branding = $this->global_lib->get_branding();
?>
<body onload="window.print();">
  <div class="container">
    
    <p class="text-left" >
            <img src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>" style="width:100px; height: 80px;">
        </p>
    
    <div class="row">
      <div class="col-md-12">
        <h1 class="text-center"><?php echo strtoupper($branding['company_legal_name']); ?></h1>
        <h2 class="text-center">REQUIRIMIENTO DE PAGO</h2>
      
      </div>
      
    </div>
    <!-- Nuevos datos -->
    <?php 
    $query2 = $this->Common_model->commonQuery("SELECT id_feriado, fecha FROM feriado");

            if ($frecuencia == 1) {
              $frec = 'diario';
            }
            else if ($frecuencia == 7) {
              $frec = 'semanales';
            } else if ($frecuencia == 15) {
              $frec = 'quincenales';
            } else {
              $frec = 'mensuales';
            }
              
            ?>

            <?php 
            $fr5 = $row->frecuencia;
            $time_periods = $row->time_periods;
            if ($fr5 == 1) {
              $CantPagos = floatval($time_periods) * 28;
              $sumarsemana = 1;
              $plazosuma = 'days';
              $dias_cuota = 1;
            }else if ($fr5 == 7) {
              $CantPagos = floatval($time_periods) * 4;
              $sumarsemana = 1;
              $plazosuma = 'week';
              $dias_cuota = 7;
            } else if ($fr5 == 15) {
              $CantPagos = floatval($time_periods) * 2;
              $sumarsemana = 2;
              $plazosuma = 'week';
              $dias_cuota = 14;
            } else {
              $CantPagos = $time_periods;
              $sumarsemana = 4;
              $plazosuma = 'week';
              $dias_cuota = 28;
            }
            ////////////////////////////
            $cuota_pagada = $row->total_amount_deposite / $row->casignada;

            if (floor($cuota_pagada) == 0) {
              $sc = 1 * $sumarsemana;
            } else {
              $sc = (floor($cuota_pagada) + 1) * $sumarsemana;
            }
            //Calcular Saldo Pendiente
            //Calcular Fecha de Pago
            //$simularFEcha = "1679292000";
            $transcurrido = time() - $row->loan_date;
            $ptranscurridodias = floor($transcurrido / (60 * 60 * 24));										
            
            //$saldo_pendiente = $cuota_atrasada * $row->casignada;
            
            //Fin calcular si cartera esta vencida el saldo
            $diasValidosAtrasados = 0;
            $dias_noCuentan = 0;
            if($fr5 == 1){											
              $fechaCuota = strtotime('-' . $dias_cuota . ' ' . $plazosuma . '', $row->fecha_primer_cuota);
              $diasatraso = floor((time() - strtotime('+' . $dias_cuota . ' ' . $plazosuma . '', $fechaCuota)) / (60 * 60 * 24));
              //Validar dias atrasado de acuerdo al campo cobranza
              $cobranza = $row->cobranza;											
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
                  if($row->cobranza == "Lunes a Viernes"){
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
              //$diasatraso = $diasValidosAtrasados;
              $diasatraso = $diasValidosAtrasados - $cuota_pagada;
              //Fin validar
              
            }else{
              $diasatraso = floor((time() - strtotime('+' . $sc . ' ' . $plazosuma . '', $row->loan_date)) / (60 * 60 * 24));
              $ContadorPagos = 1;											
              $fechaPaga = $row->loan_date;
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
              $diasatraso = $diasatraso - $dias_noCuentan;
            
            }

            if($fr5 == 1 ){
             
              $cuota_atrasada = round($diasatraso,2);
            }else{
              $ptranscurridodias = $ptranscurridodias - $dias_noCuentan;
              $cuota_al_dia = $ptranscurridodias / $dias_cuota;
            
              $cuota_atrasada = round(floor($cuota_al_dia) - $cuota_pagada, 2);
            }
           
            //calcular si cartera esta vencida el saldo										
            $fe_hoy_f = $this->global_lib->get_default_date("", time());
            $fe_hoy = $this->global_lib->get_timestamp_from_date($fe_hoy_f);
            
            if ($row->fecha_vencimiento < $fe_hoy)
              $saldo_pendiente = $row->total_monto_pagar - $row->total_amount_deposite;
            else
              $saldo_pendiente = $cuota_atrasada * $row->casignada;

            if($diasatraso > 0)
              $diasatraso = ceil($diasatraso);// redondear al entero superior
            ?>

<br><br>
<p >
Señor(a) <u><?php echo strtoupper($row->customer_name)?></u> en su condición de cliente de un préstamo #<u><?php echo $row->customer_ID //No. Prestamo ?></u> otorgado por <?php echo strtoupper($branding['company_legal_name']); ?>. 
acto que costa en el PAGARE respectivo; me permite comunicarle que su estado de cuenta refleja que 
el crédito esta vencido por la cantidad de <?php echo $branding['currency_symbol']; ?> <u><?php if ($saldo_pendiente < 0) echo 0.00; else echo $this->global_lib->moneyFormaterWithoutSymbol($saldo_pendiente); ?></u> 
a la fecha dicha deuda tiene <u><?php if ($diasatraso < 0 ) echo 0; else echo $diasatraso;?></u> días de atraso. 
Debido a que  el plazo de común acuerdo para cancelar su obligación  expiro, considero conveniente hacer de su 
conocimiento que nuestro reglamento de crédito nos autoriza para exigir el cumplimento total de la obligación al 
vencimiento  de dos cuotas  consecutivas  o de forma alterna; por lo de no cancelar la totalidad  del crédito, 
de forma inmediata una vez que se le entregue dicho <strong>Requerimiento de pago nos veremos en la obligación de proceder 
jurídicamente contra usted y sus avales solidarios, procediendo a embargo de  bienes muebles o inmuebles y de salarios o vehículos, 
según sea el caso.</strong>
</p>
<p>
En caso de suceder así se le sumara a la obligación los costó procesales Honorarios profesionales y cualquier otro gasto que origine el juicio. Recuerde que el crédito es un beneficio al que no todos tienen acceso cuide el suyo y permítanos atender a más personas de la mejor manera posible.
</p>

<p>
<?php echo $branding['company_city']; ?> a los _______ días del mes de ____________del año________.
</p>

   
<br><br><br>
<table style="width: 100%; text-align: center; margin-top: 20px;">
  <tr>
    <td style="width: 33%;">
      <div style="border-bottom: 1px solid black; display: inline-block; width: 50%;"></div>
    </td>
    <td style="width: 33%;">
      <div style="border-bottom: 1px solid black; display: inline-block; width: 50%;"></div>
    </td>
    <td style="width: 33%;">
      <div style="border-bottom: 1px solid black; display: inline-block; width: 50%;"></div>
    </td>
  </tr>
  <tr>
    <td style="padding-top: 5px;">DEUDOR</td>
    <td style="padding-top: 5px;">ASESOR</td>
    <td style="padding-top: 5px;">GERENTE GENERAL</td>
  </tr>
  <tr>
    <td></td>
    <td></td>
    <td style="padding-top: 5px;"><?php echo strtoupper($branding['company_representative']); ?></td>
  </tr>
</table>




  
   
  <br><br><br>
   <br>

    <!-- Fin nuevos datos -->
    

   
  

<p hidden>
QUINTA: LUGAR, PLAZO y FORMA DE PAGO: EL DEUDOR se obliga a pagar a EL ACREEDOR en la sucursal de Alquimia JRS ubicada en CHINANDEGA,  en  un  plazo  de 

<?php
$frec = $row->frecuencia; 
$periodo = $row->time_periods;
$diasPAgo = $periodo *30;

echo $diasPAgo

?>  días,  los  que comenzarán a contar a partir del  día <?php echo $fechaSeparada['dia'].' de '.mesEnLetras($fechaSeparada['mes']).'  del año '.$fechaSeparada['ano'];?>, siendo su vencimiento el día <?php echo $fechaVencSeparada['dia'].' de '.mesEnLetras($fechaVencSeparada['mes']).'  del año '.$fechaVencSeparada['ano'];?>, la cantidad de <?php echo strtoupper($montoEnLetrasTotalPa); ?> C$ con <?php echo $parteDecimalTotal; ?> / 100, mediante una sola cuota. Los pagos podrán realizarse en dinero en efectivo en las oficinas de Alquimia JRS- Sucursal MATAGALPA, o en cualquiera de las sucursales de Alquimia JRS a nivel nacional o bien pagando directamente a los colectores de Alquimia JRS debidamente autorizados. Los pagos deberán de realizarse en dinero en efectivo ya sea en córdobas o en dólares al tipo de cambio oficial del día de pago. 
</p>


<br>


</body>
</html>
