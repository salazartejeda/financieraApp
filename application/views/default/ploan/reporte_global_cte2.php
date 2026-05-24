<!DOCTYPE html>
<html>
<head>
  <title>R. PAGARE CTE.</title>
  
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
$nacionalidadCliente = isset($row->nacionalidad) ? trim($row->nacionalidad) : '';
$nacionalidadCliente = $nacionalidadCliente !== '' ? $nacionalidadCliente : 'nacionalidad no registrada';
?>
<?php $branding = $this->global_lib->get_branding(); ?>
<body onload="window.print();">
  <div class="container">
    
    <p class="text-left" >
            <img src="<?php echo $branding['document_logo_url']; ?>" alt="<?php echo $branding['company_trade_name']; ?>" style="width:100px; height: 80px;">
        </p>
    
    <div class="row">
      <div class="col-md-12">
        <h3 class="text-center">PAGARE POR <?php echo $branding['currency_symbol']; ?> <?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->principal_amount); ?></h3>
      
      </div>
      
    </div>
    <!-- Nuevos datos -->
    <?php 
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

<br><br>
<p>
Yo, <?php echo strtoupper($row->customer_name)?>, mayor de edad, <?php echo html_escape($nacionalidadCliente); ?>, <?php echo $row->oficio;?>, portador del
documento nacional de identificación número <?php echo $row->num_identificacion;?> y con domicilio en <?php echo $row->customer_address;?>
 negocio de <?php echo ($row->act_economica); ?>, departamento de <?php echo $row->departamento ?>; por
medio del presente PAGARE declaro: que soy en deberle INCONDICIONALMENTE a <?php echo $branding['company_representative']; ?>, en su condición de <?php echo $branding['company_representative_title']; ?> de la empresa <?php echo $branding['company_legal_name']; ?>; la cantidad de <?php echo $branding['currency_symbol']; ?> <?php echo number_format($montoPrincipal,2); ?> ,
por concepto de préstamo, los que pagaré con cuotas <?php echo $frec; ?> de <?php echo $branding['currency_symbol']; ?> <?php echo $myHelpers->global_lib->moneyFormaterWithoutSymbol($row->casignada); ?>, iniciando en fecha
<?php echo $myHelpers->global_lib->get_default_date('',$row->fecha_primer_cuota);?> finalizando en fecha <?php echo $myHelpers->global_lib->get_default_date('',$row->fecha_vencimiento);?> y en caso de incumplimiento del pago de dos cuotas dará
lugar a exigir el pago total de lo adeudado, sometiendo el presente a la vía legal correspondiente.
</p>

<p>
Y para seguridad de <?php echo $branding['company_representative']; ?>, en su condición de <?php echo $branding['company_representative_title']; ?> de la empresa <?php echo $branding['company_legal_name']; ?>, le firmo el presente PAGARÉ en
la ciudad de <?php echo $branding['company_city']; ?> a los <?php echo $fechaSeparada['dia']; ?> días del mes de <?php echo mesEnLetras($fechaSeparada['mes']); ?> del año <?php echo $fechaSeparada['ano']; ?>.
</p>
  
   
  <br><br><br>
   <br>
    
  <p class="text-left">
     _________________________________________________
   </p>
   <p class="text-left" >
    D.N.I No.: <?php echo $row->num_identificacion; ?>
          </p>

    <!-- Fin nuevos datos -->
    

   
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
