<?php $this->load->view("default/header-top");?>
<?php $this->load->view("default/sidebar-left");?>

<div class="content-wrapper">
  <section class="content-header">
    <h1><i class="fa fa-shield"></i> Bitácora de Auditoría - App Móvil</h1>
  </section>
  <section class="content">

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

    <div class="box box-warning">
      <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-list"></i> Eventos del día</h3>
        <?php if(isset($audit_events)): ?>
          <span class="label label-warning pull-right"><?php echo $audit_events->num_rows(); ?> eventos</span>
        <?php endif; ?>
      </div>
      <div class="box-body table-responsive no-padding">
        <table class="table table-hover table-condensed">
          <thead><tr>
            <th>#</th><th>Gestor</th><th>Acción</th><th>Entidad</th><th>ID</th><th>Detalle</th><th>Hora</th>
          </tr></thead>
          <tbody>
          <?php if(isset($audit_events) && $audit_events->num_rows() > 0): $i=1; foreach($audit_events->result() as $ev): ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><?php echo $ev->user_name; ?></td>
              <td>
                <?php
                  $badges = array('login'=>'bg-green','payment'=>'bg-blue','expense_created'=>'bg-yellow','expense_voided'=>'bg-red','cashbox_open'=>'bg-aqua','cashbox_close'=>'bg-purple');
                  $bg = isset($badges[$ev->action]) ? $badges[$ev->action] : 'bg-gray';
                ?>
                <span class="badge <?php echo $bg; ?>"><?php echo $ev->action; ?></span>
              </td>
              <td><?php echo isset($ev->entity_type) ? $ev->entity_type : '-'; ?></td>
              <td><?php echo isset($ev->entity_id) ? $ev->entity_id : '-'; ?></td>
              <td><small><?php echo isset($ev->reason) ? htmlspecialchars($ev->reason) : (isset($ev->new_value) ? mb_substr(htmlspecialchars($ev->new_value), 0, 80) : '-'); ?></small></td>
              <td><?php echo date('H:i:s', $ev->created_at); ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="7" class="text-center">Sin eventos de auditoría para esta fecha</td></tr>
          <?php endif; ?>
          </tbody>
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
