<?php $this->load->view("default/header-top");?>
<?php $this->load->view("default/sidebar-left");?>

<div class="content-wrapper">
  <section class="content-header">
    <h1><i class="fa fa-exclamation-triangle"></i> Reporte de Préstamos Vencidos (Mora)</h1>
  </section>
  <section class="content">

    <div class="box box-danger">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-warning"></i> Préstamos en Mora</h3>
        <?php if(isset($overdue_loans)): ?>
          <span class="label label-danger pull-right"><?php echo $overdue_loans->num_rows(); ?> préstamos vencidos</span>
        <?php endif; ?>
      </div>
      <div class="box-body table-responsive no-padding">
        <table class="table table-hover table-striped" id="tbl-overdue">
          <thead><tr>
            <th>#</th><th>Cliente</th><th>Gestor</th><th>Teléfono</th><th>Monto Préstamo</th><th>Saldo</th><th>Cuota</th><th>Días Atraso</th><th>Próx. Pago</th>
          </tr></thead>
          <tbody>
          <?php if(isset($overdue_loans) && $overdue_loans->num_rows() > 0): $i=1; foreach($overdue_loans->result() as $loan):
            $dias = intval($loan->dias_atraso);
            $row_class = $dias > 30 ? 'danger' : ($dias > 7 ? 'warning' : '');
          ?>
            <tr class="<?php echo $row_class; ?>">
              <td><?php echo $i++; ?></td>
              <td><strong><?php echo $loan->customer_name; ?></strong></td>
              <td><?php echo isset($loan->gestor_name) ? $loan->gestor_name : '-'; ?></td>
              <td><?php echo $loan->customer_mobile; ?></td>
              <td class="text-right">C$ <?php echo number_format($loan->loan_amount, 2); ?></td>
              <td class="text-right">C$ <?php echo number_format($loan->loan_amount - $loan->paid_amount, 2); ?></td>
              <td class="text-right">C$ <?php echo number_format($loan->emi_amount, 2); ?></td>
              <td class="text-center">
                <?php if($dias > 30): ?>
                  <span class="badge bg-red"><?php echo $dias; ?> días</span>
                <?php elseif($dias > 7): ?>
                  <span class="badge bg-yellow"><?php echo $dias; ?> días</span>
                <?php else: ?>
                  <span class="badge bg-orange"><?php echo $dias; ?> días</span>
                <?php endif; ?>
              </td>
              <td><?php echo date('d/m/Y', $loan->next_payment_date); ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="9" class="text-center text-success"><i class="fa fa-check-circle"></i> No hay préstamos vencidos. ¡Excelente!</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <?php if(isset($overdue_loans) && $overdue_loans->num_rows() > 0): ?>
      <div class="box-footer">
        <div class="row">
          <div class="col-md-4">
            <div class="info-box bg-red">
              <span class="info-box-icon"><i class="fa fa-warning"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Mora Crítica (+30 días)</span>
                <span class="info-box-number">
                  <?php $c=0; foreach($overdue_loans->result() as $l) if(intval($l->dias_atraso)>30) $c++; echo $c; ?>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-box bg-yellow">
              <span class="info-box-icon"><i class="fa fa-clock-o"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Mora Media (8-30 días)</span>
                <span class="info-box-number">
                  <?php $c=0; $overdue_loans->data_seek(0); foreach($overdue_loans->result() as $l) { $d=intval($l->dias_atraso); if($d>7&&$d<=30) $c++; } echo $c; ?>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-box bg-orange">
              <span class="info-box-icon"><i class="fa fa-info-circle"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Mora Leve (1-7 días)</span>
                <span class="info-box-number">
                  <?php $c=0; $overdue_loans->data_seek(0); foreach($overdue_loans->result() as $l) if(intval($l->dias_atraso)<=7) $c++; echo $c; ?>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <div class="row no-print">
      <div class="col-xs-12">
        <a href="#" onclick="window.print();return false;" class="btn btn-primary pull-right"><i class="fa fa-print"></i> Imprimir</a>
      </div>
    </div>

  </section>
</div>
