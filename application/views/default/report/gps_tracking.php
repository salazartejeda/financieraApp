<?php $this->load->view("default/header-top");?>
<?php $this->load->view("default/sidebar-left");?>

<div class="content-wrapper">
  <section class="content-header">
    <h1><i class="fa fa-map-marker"></i> Reporte de Ubicación GPS</h1>
  </section>
  <section class="content">

    <!-- Filtro -->
    <div class="box box-primary">
      <div class="box-header with-border"><h3 class="box-title">Filtrar por fecha</h3></div>
      <div class="box-body">
        <form method="get" class="form-inline">
          <div class="form-group">
            <label>Fecha: </label>
            <input type="date" name="date" class="form-control" value="<?php echo $filter_date; ?>">
          </div>
          <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
        </form>
      </div>
    </div>

    <!-- Resumen por gestor -->
    <div class="box box-success">
      <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-users"></i> Resumen por Gestor</h3></div>
      <div class="box-body table-responsive no-padding">
        <table class="table table-hover table-striped">
          <thead><tr>
            <th>#</th><th>Gestor</th><th>Puntos GPS</th>
          </tr></thead>
          <tbody>
          <?php if(isset($gestores) && $gestores->num_rows() > 0): $i=1; foreach($gestores->result() as $g): ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><strong><?php echo $g->first_name . ' ' . $g->last_name; ?></strong> <small>(<?php echo $g->user_name; ?>)</small></td>
              <td><span class="badge bg-green"><?php echo $g->total_puntos; ?></span></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="3" class="text-center">No hay datos GPS para esta fecha</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Detalle de ubicaciones -->
    <div class="box box-info">
      <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-map"></i> Detalle de Ubicaciones</h3></div>
      <div class="box-body table-responsive no-padding">
        <table class="table table-hover table-condensed" id="tbl-gps">
          <thead><tr>
            <th>#</th><th>Gestor</th><th>Latitud</th><th>Longitud</th><th>Tipo</th><th>Hora</th>
          </tr></thead>
          <tbody>
          <?php if(isset($locations) && $locations->num_rows() > 0): $i=1; foreach($locations->result() as $loc): ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><?php echo $loc->user_name; ?></td>
              <td><?php echo $loc->latitude; ?></td>
              <td><?php echo $loc->longitude; ?></td>
              <td><?php echo isset($loc->location_type) ? $loc->location_type : 'tracking'; ?></td>
              <td><?php echo date('H:i:s', $loc->created_at); ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center">Sin registros GPS</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Botones -->
    <div class="row no-print">
      <div class="col-xs-12">
        <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right"><i class="fa fa-print"></i> Imprimir</a>
      </div>
    </div>

  </section>
</div>
