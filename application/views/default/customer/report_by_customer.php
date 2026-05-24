<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo mlx_get_lang('Customer Report'); ?></title>
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
<?php
	/*css*/	
	echo link_tag("themes/$theme/bootstrap/css/bootstrap.min.css");
	echo link_tag("themes/$theme/css/AdminLTE.min.css");
?>
	<!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body onload="window.print();">
    <div class="wrapper">
      <!-- Main content -->
      <section class="invoice">
        <!-- title row -->
        <div class="row">
          <div class="col-xs-12">
            <h2 class="page-header">
              <i class="fa fa-globe"></i> <?php echo mlx_get_lang('PLmanager, Inc.'); ?>
              <small class="pull-right"><?php echo mlx_get_lang('Date:'); ?> <?php echo date('d/m/Y',time()); ?></small>
            </h2>
          </div><!-- /.col -->
        </div>
        <!-- info row -->
		<?php 
		if(isset($customer_detail) && $customer_detail->num_rows() > 0 )
		{
			$cus_row = $customer_detail->row();
			$cus_name = $cus_row->customer_name;
			$cus_add = $cus_row->customer_address;
			$cus_mob = $cus_row->customer_mobile;
			$cus_acc = $cus_row->customer_acc_no;
		}
		?>
        <div class="row invoice-info">
          <div class="col-sm-4 invoice-col">
            <?php echo mlx_get_lang('Customer Details'); ?>
            <address>
              <strong><?php if(isset($cus_name)) echo $cus_name; ?></strong><br>
              <?php if(isset($cus_add)) echo $cus_add; ?><br>
              <?php echo mlx_get_lang('Rajasthan, India 334001'); ?><br>
              <?php echo mlx_get_lang('Phone: (+91)'); ?> <?php if(isset($cus_mob)) echo $cus_mob; ?><br>
              <?php echo mlx_get_lang('Email: info@customer.com'); ?>
            </address>
          </div><!-- /.col -->
          <div class="col-sm-4 invoice-col">
            <?php echo mlx_get_lang('To'); ?>
            <address>
              <strong><?php echo mlx_get_lang('John Doe'); ?></strong><br>
              <?php echo mlx_get_lang('795 Folsom Ave, Suite 600'); ?><br>
              <?php echo mlx_get_lang('San Francisco, CA 94107'); ?><br>
              <?php echo mlx_get_lang('Phone: (555) 539-1037'); ?><br>
              <?php echo mlx_get_lang('Email: john.doe@example.com'); ?>
            </address>
          </div><!-- /.col -->
          <div class="col-sm-4 invoice-col">
            <b><?php echo mlx_get_lang('Invoice #007612'); ?></b><br>
            <br>
            <b><?php echo mlx_get_lang('Total Loan:'); ?></b> <?php echo $total_loan; ?><br>
            <b><?php echo mlx_get_lang('Payment Due:'); ?></b> <?php echo mlx_get_lang('2/22/2014'); ?><br>
            <b><?php echo mlx_get_lang('Account:'); ?></b> <?php if(isset($cus_acc)) echo $cus_acc; ?>
          </div><!-- /.col -->
        </div><!-- /.row -->

        <!-- Table row -->
        <div class="row">
          <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th><?php echo mlx_get_lang('S. No.'); ?></th>
                  <th><?php echo mlx_get_lang('Loan #'); ?></th>
				  <th><?php echo mlx_get_lang('Loan Type'); ?></th>
				  <th><?php echo mlx_get_lang('Loan Date'); ?></th>
				  <th><?php echo mlx_get_lang('EMI'); ?></th>
                  <th><?php echo mlx_get_lang('Subtotal'); ?></th>
                </tr>
              </thead>
              <tbody>
			  <?php 
			  $grand_total = 00;
			  if(isset($p_loan_list) && $p_loan_list->num_rows() > 0) { 
			  $i=0;
			  foreach($p_loan_list->result() as $row ) { $i++;?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $row->loan_no; ?></td>
				  <td><?php echo $row->loan_type; ?></td>
                  <td><?php echo $row->loan_date; ?></td>
				  <td><?php echo $row->emi_amount; ?></td>
				  <td><?php echo $CI->site_currency.' '.$row->principal_amount;  $grand_total +=$row->principal_amount; ?></td>
                </tr>
			  <?php } }
			  else{
				  echo ' <tr><td colspan="7">No data available in table</td></tr>';
			  }?>
              </tbody>
            </table>
          </div><!-- /.col -->
        </div><!-- /.row -->

        <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-6">
            <p class="lead"><?php echo mlx_get_lang('Payment Methods:'); ?></p>
            <img src="../../dist/img/credit/visa.png" alt="Visa">
            <img src="../../dist/img/credit/mastercard.png" alt="Mastercard">
            <img src="../../dist/img/credit/american-express.png" alt="American Express">
            <img src="../../dist/img/credit/paypal2.png" alt="Paypal">
            <p class="text-muted well well-sm no-shadow" style="margin-top: 10px;">
              <?php echo mlx_get_lang('Etsy doostang zoodles disqus groupon greplin oooj voxy zoodles, weebly ning heekya handango imeem plugg dopplr jibjab, movity jajah plickers sifteo edmodo ifttt zimbra.'); ?>
            </p>
          </div><!-- /.col -->
          <div class="col-xs-6">
            <p class="lead"><?php echo mlx_get_lang('Amount Due 2/22/2014'); ?></p>
            <div class="table-responsive">
              <table class="table">
                <tr>
                  <th style="width:50%"><?php echo mlx_get_lang('Subtotal:'); ?></th>
                  <td><?php echo $CI->site_currency; ?> <?php echo $grand_total; ?></td>
                </tr>
                <tr>
                  <th><?php echo mlx_get_lang('Tax (9.3%)'); ?></th>
                  <td><?php echo mlx_get_lang('$10.34'); ?></td>
                </tr>
                <tr>
                  <th><?php echo mlx_get_lang('Shipping:'); ?></th>
                  <td><?php echo mlx_get_lang('$5.80'); ?></td>
                </tr>
                <tr>
                  <th><?php echo mlx_get_lang('Total:'); ?></th>
                  <td><?php echo mlx_get_lang('$265.24'); ?></td>
                </tr>
              </table>
            </div>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </section><!-- /.content -->
    </div><!-- ./wrapper -->

  </body>
</html>
