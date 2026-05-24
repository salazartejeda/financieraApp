<!DOCTYPE html>
<html>
<head>
  <title>COMPROMISO PAGO</title>
  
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
        <h2 class="text-center">COMPROMISO DE PAGO</h2>
      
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
YO, <u><?php echo strtoupper($row->customer_name)?></u>, CON D.N.I. NO. <u><?php echo $row->num_identificacion;?></u> Y RESIDENTE EN LA CIUDAD DE <?php echo strtoupper($row->departamento); ?>, 
DECLARO QUE ADEUDO A <?php echo strtoupper($branding['company_legal_name']); ?> UN PRÉSTAMO ________ POR LA CANTIDAD DE <?php echo $branding['currency_symbol']; ?>  <u><?php echo number_format($montoPrincipal,2); ?></u> Y EL CUAL SE
 ENCUENTRA ACTUALMENTE EN MORA, OBLIGACIÓN QUE ME COMPROMETO A PAGAR MEDIANTE EL ARREGLO DE PAGO CON EL 
 REPRESENTANTE DEL DEPARTAMENTO DE RECUPERACIÓN DE <?php echo strtoupper($branding['company_legal_name']); ?> EL COMPROMISO DE PAGO QUEDA 
 ESTABLECIDO DE LA SIGUIENTE FORMA:
</p>
<p>
MONTO DE ABONO <?php echo $branding['currency_symbol']; ?> __________ LUGAR DE PAGO ___________________ FECHA ___________ <strong>EN CASO DE INCUMPLIMIENTO DE PAGO 
A LO PACTADO, VOLUNTARIAMENTE 
DEJO EN GARANTIA MIS BIENES PARA QUE <?php echo strtoupper($branding['company_legal_name']); ?>  PUEDA TOMARLOS Y PAGARSE CON LOS MISMOS MIS COMPROMISOS.</strong>
</p>
<p>
DE LA DEUDA YA SEA FORMA PARCIAL O TOTAL EN FE FIRMO PARA EFECTO LEGALES EL PRESENTE COMPROMISO DE PAGO EN LA COMUNIDAD. 
</p>
<p>
DE _____________________________ A LOS ____________DIAS DEL MES __________ DEL AÑO _______
</p>
  
   
  <br><br><br>
   <br>
    
  <p class="text-left">
     _________________________________________________
   </p>
   <p class="text-left" >
    <strong>FIRMA</strong>
          </p>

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
