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
} else {
}

?>
<?php 
$branding = $this->global_lib->get_branding();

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
?>
<body onload="window.print();">
  <div class="container">
    
    <p class="text-left" >
            <img src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>" style="width:100px; height: 80px;">
        </p>
    
    <h5 class="text-center" hidden>Alquimia JRS </h5>
    <h5 class="text-center">CONTRATO DE APERTURA DE CREDITO</h5>
</h4>
    <h6 class="text-center" hidden>CRÉDITO NO. <?php echo $row->customer_ID //No. Prestamo ?></h6>
    <h6 class="text-right subrayado" hidden>Alquimia JRS</h6>
    <p>Pagaré a la Orden: </p>
    <p> Por este pagaré a la orden, Yo : <?php echo strtoupper($row->customer_name); ?>  mayor de edad, estado civil <?php echo strtoupper($row->estado_civil); ?> , profesión <?php echo strtoupper($row->profesion); ?>  del domicilio de: <?php echo strtoupper($row->customer_address); ?>  <?php echo strtoupper($row->municipio ." / ".$row->departamento); ?>,
    portador de la cedula de identidad número N° <?php echo strtoupper($cedula_deudor).' '.$cedulaUltimaLetra;?>, <?php echo $CedulaSinGuion; ?>  actuando en mi propio nombre y representación en calidad de DEUDOR. 
    Por el presente pagaré a la Orden <b>PAGARÉ (Solidariamente)</b> a Alquimia JRS, en cualquiera de sus establecimientos, o a la orden de ella misma, la suma de   
     C$: <?php echo strtoupper($montoEnLetras); ?>  <?php if($parteDecimal > 0) echo ' con '. round($parteDecimal, 2).' / 100'; ?> (C$: <?php echo number_format($montoPrincipal,2); ?>) </p>
   
   <p>
   Por igual valor recibido a mi entera satisfacción y en calidad de mutuo acuerdo el que estaré cancelando en la siguiente forma: 
    Los pagos se realizarán por medio de <?php echo round($row->total_cuotas); ?> cuotas de (C$ <?php echo number_format( $row->casignada,2); ?> ). Durante un periodo de <?php echo $row->time_periods?> meses. 
    Los pagos se realizarán los días <?php echo ($row->dia_pago); ?>, Iniciando la primera cuota el día <?php echo date("d/m/Y",  $row->fecha_primer_cuota); ?>,. 
    Sobre el principal confesando deber o sobre cualquier saldo del mismo, reconoceré un interés del tipo REVISABLE y AJUSTABLE del: <?php echo $row->interest_rate; ?> %. El presente título devengará una comisión por desembolso del 2%. 
   </p>

   <p>
   En caso de faltar al pago en la fecha señalada incurre en mora por el solo hecho de incumplimiento de intimación sin necesidad de requerimiento alguno judicial o extrajudicial y desde esa fecha hasta la solución efectiva de la deuda reconoceré a mi acreedor el interés moratorio equivalente al veinticinco porcientos del interés corriente sin que se entienda en ningún caso que por el pago de intereses queda prorrogado el plazo de la deuda. 
   </p>

   <p>La mora se producirá sin la necesidad de requerimiento judicial o extrajudicial por la sola llegada del plazo por la ocurrencia de cualquiera de los siguientes eventos; por la falta de pago de cualquiera de las cuotas de amortización al principal, de sus intereses o de las comisiones en sus respectivos vencimientos: si se entablare en contra de él suscito cualquier acción judicial o prejudicial o si dejaré sin satisfacer a su respectivo vencimiento cualquier otra obligación que tenga conjunta o separadamente a favor de mi acreedor, me comprometo a solventar a mi acreedor además los gastos de cobranza judicial o extrajudicial, deferida para su regulación y prueba en el juramento de mi acreedor, o de quien le suceda en sus derechos.</p>

   <p>
   En caso de faltar al pago de una cuota de las expresadas en este PAGARE A LA ORDEN, mi acreedor tendrá el derecho a dar por vencido el plazo original de este título exigiendo el inmediato pago del principal, intereses corrientes y moratorios.  o en su efecto autorizo a Alquimia JRS retirar los bienes dados en garantía, de los cuales soy depositario y se adjudique en el acto de ser requeridos por Alquimia JRS a favor del mismo sin necesidad de requerimiento judicial, extrajudicial, ni de ningún tipo
   </p>

   <p>
   En constancia se firma en la ciudad de: ________________ a los _____ del mes de ____________del año________.
   </p>

   <br>
   
   <p class="text-center">
    Firma: _________________________________________________
   </p>
   <br>
   <h6>
   DEUDOR: <?php echo strtoupper($row->customer_name); ?>
   </h6>
    <h6>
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
