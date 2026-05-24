<!DOCTYPE html>
<html>
<head>
  <title>CONTRATO</title>
  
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
    $nacionalidadFiador = property_exists($row_fiador, 'nacionalidad') ? trim($row_fiador->nacionalidad) : '';
  } else {
    $nombreFiador = "";
    $cedulaFiador = "";
    $direccionFiador = "";
    $nacionalidadFiador = "";
  }
} else {
}

?>
<?php 
$branding = $this->global_lib->get_branding();
$nacionalidadCliente = isset($row->nacionalidad) ? trim($row->nacionalidad) : '';
$nacionalidadCliente = $nacionalidadCliente !== '' ? $nacionalidadCliente : 'nacionalidad no registrada';
$nacionalidadFiador = isset($nacionalidadFiador) && trim($nacionalidadFiador) !== '' ? trim($nacionalidadFiador) : 'nacionalidad no registrada';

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
?>
<body onload="window.print();">
  <div class="container">
    
    <p class="text-left" >
            <img src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>" style="width:100px; height: 80px;">
        </p>
    
    <h5 class="text-center">CONTRATO DE APERTURA DE CREDITO</h5>
</h4>
    <h6 class="text-center" hidden>CRÉDITO NO. <?php echo $row->customer_ID //No. Prestamo ?></h6>
    <h6 class="text-right subrayado" hidden>Alquimia JRS</h6>
    <!-- Nuevos datos -->
    <p>
    Nosotros, <strong><?php echo strtoupper($branding['company_representative']); ?>,</strong> en su condición de <?php echo $branding['company_representative_title']; ?> y representante legal de la empresa <strong><?php echo strtoupper($branding['company_legal_name']); ?>;</strong> <strong><?php echo strtoupper($row->customer_name); ?> </strong>,
mayor de edad, <?php echo html_escape($nacionalidadCliente); ?>, <?php echo strtolower($row->oficio); ?>, portador(a) del documento nacional de identificación número <?php echo strtoupper($CedulaSinGuion); ?> con domicilio <?php echo ($row->customer_address); ?> negocio de <?php echo ($row->act_economica); ?>, actuando en mi condición personal, que en adelante se denominara <strong>EL PRESTATARIO y/o ACREDITADO;</strong> y el/la señor(a) <?php echo strtoupper($nombreFiador); ?> </strong>, mayor de edad, <?php echo html_escape($nacionalidadFiador); ?>, portador del documento nacional de identificación numero <?php echo ($cedulaFiador); ?> y con domicilio <?php echo ($direccionFiador);?> ; actuando en mi condición personal como <strong>AVAL o FIADOR SOLIDARIO;</strong> hemos convenido en celebrar el presente <strong>CONTRATO DE APERTURA DE CREDITO </strong>sujeto a las siguientes estipulaciones: <strong>DECLARACIONES Y CLAUSULAS PREVIAS:</strong> <strong>EL PRESTATARIO y/o ACREDITADO </strong>  el/la señor(a) <strong><?php echo strtoupper($row->customer_name); ?> :</strong>
manifiesta que previo a la celebración del presente Contrato <strong> <?php echo strtoupper($branding['company_legal_name']); ?></strong> Le ha brindado toda la información solicitada y asesoramiento en relación al mismo y de igual manera las declaraciones formuladas e información proporcionada para el otorgamiento del crédito son verídicas en esta fecha y reflejan su situación patrimonial y nivel de endeudamiento; por lo que autoriza a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> a corroborar dicha información; asimismo <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> hizo de su conocimiento, previo a la celebración del presente Contrato el monto de los pagos parcial, la forma y periodicidad para liquidarlos, cargas financieras, accesorias, el monto y detalle de los cargos a realizar, la periodicidad de los mismos, y el derecho que tiene a liquidar anticipadamente la operación y las condiciones para ello, como los intereses ordinarios y moratorios, la forma de calcular los mismos y el tipo de tasa aplicable; <strong>EL AVAL o FIADOR SOLIDARIO</strong> el/la señor(a) <strong><?php echo strtoupper($nombreFiador); ?> :</strong>: Declara que la información y/o documentación proporcionada a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong>
para el otorgamiento del crédito a favor de el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> es sustancialmente correcta y verdadera, y es su voluntad constituirse en <strong>AVAL o FIADOR SOLIDARIO</strong> respecto a todas y cada una de las obligaciones que contrae el/la señor(a) <?php echo $nombreNegrita ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> en virtud del presente Contrato y frente al incumplimiento de el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> responderá como obligado principal ante <strong><?php echo strtoupper($branding['company_legal_name']); ?>.</strong>
<strong>CLAUSULA PRIMERA: DESCRIPCION DEL PRODUCTO Y
DESTINO DEL CREDITO a) </strong>Este préstamo se otorga bajo la política de CREDITO PERSONAL, a través de la suscripción del presente contrato <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> Otorga a el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y /o ACREDITADO</strong> un
crédito simple, denominado en Moneda Nacional por la cantidad de <strong><?php echo strtoupper($montoEnLetras); ?> <?php if($parteDecimal > 0) echo ' con '. round($parteDecimal, 2).' / 100'; ?> <?php echo strtoupper($branding['currency_name']); ?> </strong> <strong>(<?php echo $branding['currency_symbol']; ?> <?php echo number_format($montoPrincipal,2); ?>)</strong> el cual se destinara para: <strong>CAPITAL DE TRABAJO .</strong> 
<strong>.- CLAUSULA SEGUNDA: DISPOSICION Y CONDICIONES DEL CREDITO- </strong>Las partes convienen que el monto total del crédito, no incluye comisiones, intereses ordinarios, accesorios e impuestos y/o gastos que el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> debe pagar a <strong><?php echo strtoupper($branding['company_legal_name']); ?>;</strong> El importe del crédito otorgado por <strong><?php echo strtoupper($branding['company_legal_name']); ?> </strong> a el/la señor(a)  <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> se realizará mediante cualquiera de las siguientes formas: <strong>1)</strong> la entrega de un cheque nominativo a favor de el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> o de la persona legalmente autorizada; <strong>2)</strong> la entrega de efectivo, en la caja de <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> <strong>3)</strong> cualquier otra forma o medio de disposición que <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> establezca, autorice o acepte en el futuro; dichas disposiciones estarán sujetas a las posibilidades y disponibilidad de <strong><?php echo strtoupper($branding['company_legal_name']); ?>;</strong> el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o EL ACREDITADO</strong> será responsable del mal uso que se haga del cheque, dinero en efectivo, o medio de disposición que recibe de parte de <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> en caso de robo, extravío o realización de hechos ilícitos, en su perjuicio, debiendo informar a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> al respecto.- el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> que en este acto dispone de su crédito y recibe de <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> en calidad de préstamo
 la cantidad de <strong><?php echo strtoupper($montoEnLetras); ?> <?php if($parteDecimal > 0) echo ' con '. round($parteDecimal, 2).' / 100'; ?> <?php echo strtoupper($branding['currency_name']); ?> </strong> <strong>(<?php echo $branding['currency_symbol']; ?> <?php echo number_format($montoPrincipal,2); ?>)</strong>, bajo las siguientes condiciones: 
  <strong>a)</strong> El plazo del préstamo es de <?php echo $periodo;?> y en consecuencia vence el <?php echo $fechaVencSeparada['dia'];?> de <?php echo mesEnLetras($fechaVencSeparada['mes']);?> del año <?php echo $fechaVencSeparada['ano'];?>; 
  <strong>b)</strong>El préstamo devengará interés a una tasa <strong>NOMINAL VARIABLE</strong> mensual del <?php echo $row->interest_rate;?> por ciento (<?php echo $row->interest_rate;?>%) sobre el saldo del préstamo, los que serán cancelados <?php echo $frec; ?> junto con el abono al capital, de conformidad con la forma de amortización pactada en este contrato lo cual suma la cantidad de <strong><?php echo $this->global_lib->moneyFormater($totalPagar);?></strong>, calculado mediante el sistema de cuota fija nivelada 
  <strong>b).</strong> En caso de mora, que se producirá por la falta de pago de cualquier cuota de capital y/o interés convenidas, el <strong>PRESTATARIO y/o ACREDITADO</strong> queda obligado a pagar, además de los intereses ordinarios, un interés moratorio adicional del 1% mensual, equivalente a 12% anual, que serán calculados
 
sobre el saldo de capital adeudado o vencido al momento de incurrir en mora y en proporción a los días de atraso.	
<strong>CLAUSULA	TERCERA:	COMISIONES,	HONORARIOS	DEL	CREDITO.-</strong>	<strong>EL PRESTATARIO y/o ACREDITADO</strong> se obliga a pagar: 
<strong>a) TRESCIENTOS <?php echo strtoupper($branding['currency_name']); ?> (<?php echo $branding['currency_symbol']; ?> 300.00)</strong> por una sola vez, por concepto de investigación y referenciación crediticia, en al menos dos centrales de riesgo privadas, del solicitante, su cónyuge y sus avales. 
<strong>b) TRESCIENTOS <?php echo strtoupper($branding['currency_name']); ?> (<?php echo $branding['currency_symbol']; ?> 300.00)</strong> por una sola vez, por concepto de gastos de manejo para cubrir gastos de papelería, trámites administrativos internos, visitas de evaluación y seguimiento administrativo calculado como un 50% del monto solicitado. 
<strong>c)</strong> el valor de cobro por concepto de honorarios legales para efecto de revisión y elaboración en el caso que aplique, de escritura o documento privado, será estipulado por <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> en base a la tabla interna pactada con los Abogados que prestan sus servicios a <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong>
<strong> d)</strong> así como también gastos legales correspondientes de acuerdo a lo que establece la ley que incluye papel sellado, timbres del Colegio de Abogados, derechos registrales y gastos administrativos, será estipulado por <strong><?php echo strtoupper($branding['company_legal_name']); ?>.</strong>
<strong>- CLAUSULA CUARTA: PAGOS.- EL PRESTATARIO y/o
ACREDITADO</strong> se obliga a restituir a <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> el monto del crédito dispuesto. <strong>“EL PRESTATARIO y/o ACREDITADO</strong> en las condiciones pactadas que podrán ser: efectuar el pago en efectivo, realizar el pago en caja de la oficina de <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> y mediante entrega de efectivo al asesor de créditos de <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong>
<strong>- PAGOS EN DIAS HABILES.</strong> Si el día en que <strong>EL PRESTATARIO y/o ACREDITADO</strong> debiere realizar a favor de <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> cualquier pago al amparo del presente contrato, no fuere día hábil, el/la señor(a) <?php echo $nombreNegrita ;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> deberá realizar el pago respectivo el día hábil inmediato posterior a aquel que no lo fuere y en el cual debió hacerse el pago correspondiente sin intereses moratorios o recargos por dicho pago, pues su vencimiento opero en día inhábil.
<strong>- FECHA DE ACREDITAMIENTO DE PAGO:</strong> Los pagos que lleve a cabo el/la señor(a) <?php echo $nombreNegrita;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> se
aplicaran y acreditaran el mismo día que los haya efectuado.
<strong>- PAGOS DE GASTOS, DERECHOS E IMPUESTOS, TARIFAS POR PARTE DEL PRESTATARIO y/o ACREDITADO.-</strong> el/la señor(a) <?php echo $nombreNegrita;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong>
conviene en pagar la totalidad de los gastos, derechos e impuestos en vigor, así como en los que en el futuro pudieran establecerse por cualquier autoridad, respecto a la ejecución y cumplimiento del presente contrato, por lo que desde ahora se conviene en que <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> no deberá efectuar erogación alguna por ningún concepto; si por cualquier causa <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> pagara alguna cantidad derivada de lo estipulado en la presente clausula el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> deberá reintegrársela en cuanto se lo solicite <strong><?php echo strtoupper($branding['company_legal_name']); ?>.</strong>-En el caso de que los mencionados gastos, derechos, impuestos, tarifas y/o honorarios, sufran algún aumento en sus respectivos importes, el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> se obliga a pagar de inmediato a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> la diferencia respectiva.

<strong>-CLAUSULA QUINTA: ESTADOS DE CUENTA.</strong> Mediante el presente Contrato, el/la señor(a) <?php echo $nombreNegrita;?> en	su	condición	de	<strong>PRESTATARIO	y/o	ACREDITADO</strong>	instruye	expresamente a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> para que ésta expida el estado de cuenta de el/la señor(a) <?php echo $nombreNegrita?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> al momento en que éste se lo solicite en cualquier agencia de <strong><?php echo strtoupper($branding['company_legal_name']); ?>;</strong> de tal manera que <strong>EL PRESTATARIO y/o ACREDITADO </strong> podrá solicitar la consulta de su estado de cuenta, en las oficinas y dentro de los horarios de atención al público establecidos por <strong><?php echo strtoupper($branding['company_legal_name']); ?>. </strong>
En el estado de cuenta indicará, entre otros aspectos: <strong>1.-</strong> El monto a pagar en el periodo, en su caso, desglosado en capital, intereses, y cualesquiera otros cargos, así como el saldo pendiente; 
<strong>2.-</strong> Las tasas de interés nominal y moratorio expresadas en términos nominales anuales; <strong>3.-</strong> Fecha del próximo vencimiento; <strong>4.-</strong> Los pagos recibidos en el periodo y los cargos efectuados en el propio periodo indicando el concepto; <strong>5.-</strong> Tratándose de pagos anticipados parciales, la correspondiente reducción del monto de los pagos o del número de pago pendientes; <strong>6.-</strong> Monto del crédito pendiente de pago.
<strong>CLAUSULA SEXTA: DE LA MORA.-</strong> La mora ocasionada por la falta de pago de cualquier cuota de capital o intereses convenidos, por parte de el/la señor(a)	<?php echo $nombreNegrita;?> en	su	condición	de <strong>PRESTATARIO	y/o ACREDITADO,</strong> facultará <strong>A <?php echo strtoupper($branding['company_legal_name']); ?>,</strong> administrativamente, prejudicial o judicialmente a exigir el pago del total de la obligación adeudada, aunque la misma no se encuentre vencida en su totalidad; asimismo <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> queda facultado para exigir el pago total de la obligación: <strong>1)</strong> por falta de pago de comisiones y gastos pactados; <strong>2)</strong> cualquier otra deuda pendiente a favor de la financiera; <strong>3)</strong> por ejecución judicial iniciada por terceros o por la misma financiera en contra del cliente; <strong>4)</strong> por no destinar el presente préstamo para el fin o fines para los cuales ha sido concedido; <strong>5)</strong> por incumplimiento o negativa por parte de el/la señor(a) <?php echo $nombreNegrita; ?> en su condición	de <strong>PRESTATARIO y/o	ACREDITADO</strong>	a		proporcionar	información	requerida		por <strong><?php echo strtoupper($branding['company_legal_name']); ?>;</strong> <strong>6)</strong> por deterioro en los estados financieros o perdidas del <strong>PRESTATARIO y/o ACREDITADO</strong> que afecte el patrimonio de este sin que se restituya el capital con aportes en dinero efectivo. La Certificación del Estado de Cuenta extendida por el contador de <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> junto con los demás documentos que amparan el préstamo constituye
 
título ejecutivo y hará fe en juicio para establecer el saldo resultante a cargo de <strong>EL PRESTATARIO y/o ACREDITADO.</strong>
<strong>CLAUSULA SEPTIMA: MECANISMOS DE COBROS.-</strong> <strong>EL PRESTATARIO y/o
ACREDITADO</strong> conviene, acepta y reconoce que en caso de existir mora en su crédito <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> iniciará las acciones de cobranza establecidas en su manual interno, y podrá requerir, a su sola discreción, de la contratación de los servicios del profesional del derecho para recuperar <strong>prejudicial o judicialmente</strong> la deuda existente. Queda entendido y aceptado por el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> que los mecanismos de las gestiones de cobro <strong>prejudicial y judicial</strong> que se efectúen, y que signifiquen costos, gastos y pago de honorarios serán pagados por el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO.</strong> Se establecen, para este efecto, las siguientes en las gestiones de cobro pre judicial: visitas y emisión de carta de cobro; llamadas telefónicas por cobranza; mensajes electrónicos; citatorio prejudicial; honorarios profesionales por servicios de cobro prejudicial calculado como un porcentaje del valor recuperado; estos cargos se aplicaran a partir de que el cliente <strong>REGISTRE CUALQUIER CUOTA ATRASADA.</strong> En caso de acciones de cobranza judicial, que puede incluir pero no se limita a embargos, remate judicial de las garantías, entre otras acciones; los honorarios legales se establecerán de conformidad a los acuerdos que <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> realice con los Profesionales del Derecho que contrate; quedando por este acto enterado, que el incumplimiento de sus obligaciones le genera mayores costos y deterioro a su historial crediticio contenido en las Centrales de Riesgos Privadas y en la Central de Información Crediticia. Estos cargos se aplican por acciones de <strong>cobranza, prejudicial o judicial, </strong> tanto al cliente como a sus <strong>AVALES o FIADORES SOLIDARIOS.</strong>

<strong>CLAUSULA OCTAVA: OTRAS CONDICIONES.-</strong> <strong> a)</strong> el/la señor(a) <?php echo $nombreNegrita;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO </strong> confiere a <strong><?php echo strtoupper($branding['company_legal_name']); ?> </strong> en el caso que aplique, el derecho de realizar la inspección, avaluó de bienes muebles o inmuebles dados en garantía durante la vigencia de este contrato cada vez que sea requerido a través de las personas naturales o jurídicas acreditadas por <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> con el propósito de asegurarse de que las condiciones patrimoniales que <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> tuvo en cuenta para la aprobación y otorgamiento de este préstamo se mantiene y que los fondos originados por el mismo se han destinado a los propósitos que el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> manifestaron en su oportunidad y que fueron aprobados por <strong><?php echo strtoupper($branding['company_legal_name']); ?>-</strong> <strong>b)</strong> el/la señor(a) <?php echo $nombreNegrita; ?> en su
condición de <strong>PRESTATARIO y/o ACREDITADO,</strong> desde ya, autoriza expresamente a <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> para que debite de sus cuentas de depósitos o inversiones las cantidades que fueran necesarias con el objeto de amortizar a su vencimiento las cuotas pactadas más los intereses correspondientes o cualquier otro gasto relacionado con el crédito o con la institución, o para cancelar la totalidad del préstamo cuando <strong>EL PRESTATARIO y/o ACREDITADO </strong>haya incurrido en mora, si así lo estimare <strong><?php echo strtoupper($branding['company_legal_name']); ?> </strong> <strong>c)</strong> el/la señor(a) <?php echo $nombreNegrita; ?> en su
condición de <strong>PRESTATARIO y/o ACREDITADO</strong> autoriza expresamente a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> para ceder, vender, titularizar o de cualquier forma traspasar o celebrar contratos de descuento en relación directa con el préstamo formalizado en este contrato y pueda emitir obligaciones en forma de bonos, cedulas o cualquier otro título que cuente con la garantía de dicho crédito. <strong>d)</strong> Para todos los efectos de este contrato, el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> renuncia al fuero de su domicilio, sometiéndose expresa e irrevocablemente al que designe <strong><?php echo strtoupper($branding['company_legal_name']); ?> </strong>y especialmente acepta someterse a la jurisdicción y competencia del Juzgado que <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> elija para efectos de la recuperación judicial de este crédito. <strong> e)</strong> Adicionalmente al presente contrato y como un instrumento de garantía colateral de la obligación contraída	por	el/la	señor(a)	<?php echo $nombreNegrita; ?> en	su	condición	de <strong>PRESTATARIO y/o ACREDITADO </strong>se compromete a suscribir un pagare a favor de <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> por el monto del préstamo otorgado. <strong>f)</strong> El prestatario se obliga, en cumplimiento de la normativa de la CNBS, de proporcionar anualmente sus estados financieros de cierre de año, así como, realizar un avalúo de su(s) propiedad(es) cada cuatro años autorizando a <strong><?php echo strtoupper($branding['company_legal_name']); ?> </strong> a contratar dichos servicios en caso necesario. Estos documentos deben de ser entregados por el prestatario el primer trimestre de cada año. 

<strong>CLAUSULA NOVENA: MODIFICACIONES.-</strong> <strong>a) </strong>La tasa de interés <strong>NOMINAL VARIABLE</strong> podrá ser modificada automáticamente de conformidad a las condiciones del sistema financiero nacional y/o de los proveedores de los fondos, aceptando el/la señor(a) <?php echo $nombreNegrita ;?> en su condición de <strong>PRESTATARIO Y/O ACREDITADO</strong> que al efectuarse la referida modificación de la tasa de interés pactada la cuota podrá aumentar de conformidad a dicha modificación, quedando convenido que <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> está autorizado para cobrar y efectuar tales ajustes. <strong> b)</strong> En caso que el préstamo sea redescontado con otra Institución, la tasa de interés nominal se ajustará a las tasas establecidas por dicha institución, por lo que es convenido y aceptado por el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> que la cuota podrá ser modificada, sin necesidad de suscribir ningún tipo de documento y obligándose el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> al pago puntual de la misma. <strong>c)</strong> La tasa por mora podrá, igualmente, ser modificada en función de las condiciones del sistema financiero y/o de los proveedores de fondos. <strong>d)</strong> Cualquier ajuste
 
resultante de la modificación de la tasa de interés nominal, moratoria, así como cualquier modificación de la cuota pactada por razón de corrección monetaria cuando la misma se aplique con el propósito de contrarrestar la inflación, en tal circunstancia los valores que se abonen a la obligación deberán incrementarse con efectivo adicional por parte de el/la señor(a) <?php echo $nombreNegrita ;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO </strong>en una cantidad equivalente al porcentaje de devaluación o corrección monetaria igual al de la fecha en que se otorga el presente crédito; de igual manera <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> queda autorizado para cobrar y efectuar tales ajustes sin necesidad de requerimiento o notificación alguna a el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO.</strong> <strong>e)</strong> Otras condiciones contractuales sujetas a modificación por cambios en la estructura de precios de servicios de terceros; honorarios por servicios de cobranza pre judicial, cargos por servicios de mensajería electrónica, por servicios de referencia crediticia en las Centrales de Riesgo. Las modificaciones antes descritas serán notificadas a el/la señor(a) <?php echo $nombreNegrita;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> por: avisos escritos al domicilio, o a través de comunicados en televisión, radio o periódico, o mensajes por medios electrónicos, o avisos en las agencias y pagina <strong>WEB</strong> de <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> Las notificaciones se comunicaran en forma anticipada no menor a treinta <strong>(30)</strong> días calendario previo a dicha modificación entre en vigencia y en la forma prevista en este contrato <strong>f)</strong> En aquellos casos que las modificaciones contractuales estén relacionadas con tasas de interés, comisiones, y precios, el plazo antes mencionado se reducirá a quince <strong>(15)</strong> días calendario.- Las modificaciones contractuales que impliquen variación en el monto y/o cantidad de las cuotas a pagar requerirán que la Financiera entregue el nuevo Plan de Pagos al <strong>PRESTATARIO y/o ACREDITADO.</strong>

<strong>CLAUSULA DECIMA: EL PRESTATARIO y/o ACREDITADO</strong> tendrá el derecho a la cancelación anticipada de los saldos adeudados sin penalización alguna por parte de <strong><?php echo strtoupper($branding['company_legal_name']); ?>,</strong> al no estar de acuerdo con las modificaciones antes estipuladas con la consiguiente aplicación de los intereses y cargos que le correspondan, siempre y cuando el saldo a cancelar no sea mayor a cien mil dólares americanos (USD 100,000), o su equivalente en Lempiras. 

<strong>CLAUSULA DECIMA PRIMERA:</strong> el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> se obliga al fiel cumplimiento de las condiciones y términos antes relacionados en este contrato, así como las indicadas en la caratula del préstamo, plan de pago, pagare y cualquier otro documento que se genere a raíz de este contrato. En caso de contravención o de incumplimiento de cualesquiera de las estipulaciones contenidas en este contrato de crédito o de cualquier otra obligación a cargo de el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO,</strong> dará derecho a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> para dar por vencida anticipadamente toda obligación a cargo de el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> y de exigir judicial o prejudicialmente el pago de las obligaciones, vencidas o no, con sus intereses, prestaciones, gastos y comisiones que se estipulen o que sean procedentes. 
<strong>CLAUSULA DECIMA SEGUNDA:</strong> Manifiesta el/la señor(a) <strong><?php echo strtoupper($nombreFiador); ?></strong> en su condición personal que por este acto y para garantizar todas las obligaciones que pudieran derivarse del presente contrato a cargo de el/la señor(a) <?php echo $nombreNegrita ;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO,</strong> se constituye en <strong>AVAL o FIADOR SOLIDARIO,</strong> en el crédito relacionado en las Cláusulas anteriores de este documento, renunciando al fuero de su domicilio y sometiéndose a la jurisdicción y competencia del Juzgado que <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> elija.- A su vez renuncia al beneficio de excusión y a cualquier otro beneficio que pudiera corresponderle y se compromete a cancelar todas las obligaciones contraídas por el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO,</strong> con todos sus bienes presentes y futuros, en el entendido que esta fianza se extenderá al pago de la obligación principal así como el pago de sus accesorios, incluso los gastos de juicio, de conformidad con el artículo Dos Mil Veintiséis (2026) del Código Civil, y, autoriza a <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong> a debitar de cualquier cuenta o inversión que tenga con dicha institución, las cantidades necesarias para el pago de estas obligaciones cuando el/la señor(a)	<?php echo $nombreNegrita; ?> en	su	condición	de <strong>PRESTATARIO	y/o ACREDITADO</strong> incurrirá en mora. 
el/la señor(a) <strong><?php echo strtoupper($nombreFiador); ?></strong> queda entendido en su condición de <strong>AVAL o FIADOR SOLIDARIO</strong> que frente al incumplimiento de el/la señor(a) <?php echo $nombreNegrita; ?> en su condición de <strong>PRESTATARIO y/o ACREDITADO</strong> responderá como obligado principal ante <strong><?php echo strtoupper($branding['company_legal_name']); ?></strong>

<strong>DECIMA TERCERA: </strong> Manifiesta el/la señor(a) <strong><?php echo strtoupper($branding['company_representative']); ?></strong> en su condición de <?php echo $branding['company_representative_title']; ?> y representante Legal de <strong><?php echo strtoupper($branding['company_legal_name']); ?>:</strong> Que con instrucciones precisas de su representada declara ser cierto en todas sus partes lo declarado anteriormente por el/la señor(a) <?php echo $nombreNegrita;?> en su condición de <strong>PRESTATARIO y/o ACREDITADO,</strong> y por ser así lo convenido, acepta, en nombre de su representada, las condiciones y términos establecidas en el presente contrato de crédito, así como la constitución del señor en su condición de <strong>AVAL o FIADOR SOLIDARIO</strong> a favor de su representada.- En fe de lo cual se firma este contrato en la ciudad de <?php echo $branding['company_city']; ?> a los <?php echo $fechaHoy['dia']; ?> días del mes de <?php echo mesEnLetras($fechaHoy['mes']); ?> del año <?php echo $fechaHoy['ano']; ?>.


    </p>

    <!-- Fin nuevos datos -->
    <p hidden> Por este pagaré a la orden, Yo : <?php echo strtoupper($row->customer_name); ?>  mayor de edad, estado civil <?php echo strtoupper($row->estado_civil); ?> , profesión <?php echo strtoupper($row->profesion); ?>  del domicilio de: <?php echo strtoupper($row->customer_address); ?>  <?php echo strtoupper($row->municipio ." / ".$row->departamento); ?>,
    portador de la cedula de identidad número N° <?php echo strtoupper($cedula_deudor).' '.$cedulaUltimaLetra;?>, <?php echo $CedulaSinGuion; ?>  actuando en mi propio nombre y representación en calidad de DEUDOR. 
    Por el presente pagaré a la Orden <b>PAGARÉ (Solidariamente)</b> a Alquimia JRS, en cualquiera de sus establecimientos, o a la orden de ella misma, la suma de   
     C$: <?php echo strtoupper($montoEnLetras); ?>  <?php if($parteDecimal > 0) echo ' con '. round($parteDecimal, 2).' / 100'; ?> (C$: <?php echo number_format($montoPrincipal,2); ?>) </p>
   
   <p hidden>
   Por igual valor recibido a mi entera satisfacción y en calidad de mutuo acuerdo el que estaré cancelando en la siguiente forma: 
    Los pagos se realizarán por medio de <?php echo round($row->total_cuotas); ?> cuotas de (C$ <?php echo number_format( $row->casignada,2); ?> ). Durante un periodo de <?php echo $row->time_periods?> meses. 
    Los pagos se realizarán los días <?php echo ($row->dia_pago); ?>, Iniciando la primera cuota el día <?php echo date("d/m/Y",  $row->fecha_primer_cuota); ?>,. 
    Sobre el principal confesando deber o sobre cualquier saldo del mismo, reconoceré un interés del tipo REVISABLE y AJUSTABLE del: <?php echo $row->interest_rate; ?> %. El presente título devengará una comisión por desembolso del 2%. 
   </p>

   <br><br>
   <div class="row">
     <div class="col-md-12">
            <p class="text-center">
            <strong><?php echo strtoupper($branding['company_representative']); ?> </strong>
             </p>
             <p class="text-center">
            <strong>REPRESENTANTE LEGAL <?php echo strtoupper($branding['company_legal_name']); ?></strong>
             </p>
             <p class="text-center">
            <strong>D.N.I.</strong> 0301 1968 00691 
             </p>
             <p class="text-center">
            <strong>RTN</strong> 03011968006910
             </p>
     </div>
   </div>
   <br><br>

   <div class="row">
     <div class="col-md-12">
            <p class="text-center">
            <?php echo $nombreNegrita; ?>
             </p>
             <p class="text-center">
            <strong>EL PRESTATARIO y/o ACREDITADO </strong>
             </p>
             <p class="text-center">
            <strong>D.N.I.</strong> <?php echo strtoupper($CedulaSinGuion); ?>
             </p>
     </div>
   </div>
   <br><br>
   <div class="row">
     <div class="col-md-12">
            <p class="text-center">
            <strong><?php echo strtoupper($nombreFiador); ?></strong>
             </p>
             <p class="text-center">
            <strong>EL AVAL y/o FIADOR SOLIDARIO </strong>
             </p>
             <p class="text-center">
            <strong>D.N.I.</strong> <?php echo ($cedulaFiador); ?> 
             </p>
     </div>
   </div>
   


   <p hidden>
   En caso de faltar al pago en la fecha señalada incurre en mora por el solo hecho de incumplimiento de intimación sin necesidad de requerimiento alguno judicial o extrajudicial y desde esa fecha hasta la solución efectiva de la deuda reconoceré a mi acreedor el interés moratorio equivalente al veinticinco porcientos del interés corriente sin que se entienda en ningún caso que por el pago de intereses queda prorrogado el plazo de la deuda. 
   </p>

   <p hidden>La mora se producirá sin la necesidad de requerimiento judicial o extrajudicial por la sola llegada del plazo por la ocurrencia de cualquiera de los siguientes eventos; por la falta de pago de cualquiera de las cuotas de amortización al principal, de sus intereses o de las comisiones en sus respectivos vencimientos: si se entablare en contra de él suscito cualquier acción judicial o prejudicial o si dejaré sin satisfacer a su respectivo vencimiento cualquier otra obligación que tenga conjunta o separadamente a favor de mi acreedor, me comprometo a solventar a mi acreedor además los gastos de cobranza judicial o extrajudicial, deferida para su regulación y prueba en el juramento de mi acreedor, o de quien le suceda en sus derechos.</p>

   <p hidden>
   En caso de faltar al pago de una cuota de las expresadas en este PAGARE A LA ORDEN, mi acreedor tendrá el derecho a dar por vencido el plazo original de este título exigiendo el inmediato pago del principal, intereses corrientes y moratorios.  o en su efecto autorizo a Alquimia JRS retirar los bienes dados en garantía, de los cuales soy depositario y se adjudique en el acto de ser requeridos por Alquimia JRS a favor del mismo sin necesidad de requerimiento judicial, extrajudicial, ni de ningún tipo
   </p>

   <p hidden>
   En constancia se firma en la ciudad de: ________________ a los _____ del mes de ____________del año________.
   </p>

   <br>
   
   <p class="text-center" hidden>
    Firma: _________________________________________________
   </p>
   <br>
   <h6 hidden>
   DEUDOR: <?php echo strtoupper($row->customer_name); ?>
   </h6>
    <h6 hidden>
    CEDULA: <?php echo $row->num_identificacion; ?>
    </h6>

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

<div class="row" hidden>
    <div class="col-md-6">
        <h1><strong>_________________</strong>
</h1>
        <p>LUIS SIOMAR  ARAUZ GUIDO </p>
        <p>2812810750020C</p>
    </div>
    <div class="col-md-6">
    <h1><strong>_________________</strong>
</h1>
        <p><?php echo strtoupper($row->customer_name); ?></p>
        <p><?php echo $CedulaSinGuion; ?> </p>
        <p>
        <?php echo strtoupper($row->customer_address); ?>, <?php echo strtoupper($row->municipio ." / ".$row->departamento); ?> </p>
        <p> <?php
        if($row->customer_mobile != '') echo $row->customer_mobile; ?></p>
     </div>
<div>


</div>


  </div>

</body>
</html>
