<?php $this->load->view("default/header-top");?>
<?php $this->load->view("default/sidebar-left");?>

<div class="content-wrapper">
  <section class="content-header">
    <h1><i class="fa fa-trophy"></i> Reporte de Rendimiento de Gestores</h1>
  </section>
  <section class="content">

    <div class="box box-primary">
      <div class="box-header with-border"><h3 class="box-title">Filtrar período</h3></div>
      <div class="box-body">
        <form method="get" class="form-inline">
          <div class="form-group">
            <label>Desde: </label>
            <input type="date" name="from" class="form-control" value="<?php echo $filter_from; ?>">
          </div>
          <div class="form-group" style="margin-left:10px">
            <label>Hasta: </label>
            <input type="date" name="to" class="form-control" value="<?php echo $filter_to; ?>">
          </div>
          <button type="submit" class="btn btn-primary" style="margin-left:10px"><i class="fa fa-search"></i> Buscar</button>
        </form>
      </div>
    </div>

    <div class="box box-success">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-bar-chart"></i> Rendimiento por Gestor</h3>
        <span class="label label-success pull-right">Período: <?php echo $filter_from; ?> al <?php echo $filter_to; ?></span>
      </div>
      <div class="box-body table-responsive no-padding">
        <table class="table table-hover table-striped" id="tbl-performance">
          <thead><tr>
            <th>#</th><th>Gestor</th><th>Clientes</th><th>Préstamos Activos</th><th>Total Cobrado</th><th>Recibos</th><th>Gastos App</th><th>Neto</th>
          </tr></thead>
          <tbody>
          <?php
            $grand_cobrado = 0; $grand_gastos = 0; $grand_recibos = 0;
            if(isset($collectors) && $collectors->num_rows() > 0): $i=1; foreach($collectors->result() as $col):
            $cobrado = floatval($col->total_cobrado);
            $gastos = floatval($col->total_gastos);
            $neto = $cobrado - $gastos;
            $grand_cobrado += $cobrado;
            $grand_gastos += $gastos;
            $grand_recibos += intval($col->num_recibos);
          ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><strong><?php echo $col->first_name . ' ' . $col->last_name; ?></strong> <small class="text-muted">(<?php echo $col->user_name; ?>)</small></td>
              <td class="text-center"><?php echo $col->total_clientes; ?></td>
              <td class="text-center"><span class="badge bg-blue"><?php echo $col->prestamos_activos; ?></span></td>
              <td class="text-right" style="color:#00a65a;font-weight:bold">C$ <?php echo number_format($cobrado, 2); ?></td>
              <td class="text-center"><?php echo $col->num_recibos; ?></td>
              <td class="text-right" style="color:#dd4b39">C$ <?php echo number_format($gastos, 2); ?></td>
              <td class="text-right" style="font-weight:bold;color:<?php echo $neto >= 0 ? '#00a65a' : '#dd4b39'; ?>">C$ <?php echo number_format($neto, 2); ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="8" class="text-center">Sin datos para el período seleccionado</td></tr>
          <?php endif; ?>
          </tbody>
          <?php if(isset($collectors) && $collectors->num_rows() > 0): ?>
          <tfoot>
            <tr style="font-weight:bold;font-size:14px;background:#f5f5f5">
              <td colspan="4" class="text-right">TOTALES:</td>
              <td class="text-right" style="color:#00a65a">C$ <?php echo number_format($grand_cobrado, 2); ?></td>
              <td class="text-center"><?php echo $grand_recibos; ?></td>
              <td class="text-right" style="color:#dd4b39">C$ <?php echo number_format($grand_gastos, 2); ?></td>
              <td class="text-right" style="color:#00a65a">C$ <?php echo number_format($grand_cobrado - $grand_gastos, 2); ?></td>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </div>
    </div>

    <div class="row no-print">
      <div class="col-xs-12">
        <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right"><i class="fa fa-print"></i> Imprimir</a>
      </div>
    </div>

  </section>
</div>
