<!DOCTYPE html>
<html lang="en">
  <head>
<?php $branding = isset($branding) ? $branding : $this->global_lib->get_branding(); ?>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="author" content="">
	<meta http-equiv="X-UA-Compatible" content="IE=9" />
    <title><?php if(isset($page_title) && !empty($page_title)) echo $page_title.' | ';?><?php echo $branding['company_trade_name']; ?></title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
<?php
/*css*/	
echo link_tag("themes/$theme/bootstrap/css/bootstrap.min.css");
?>
	<!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <!--<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">-->
	
<?php 
echo link_tag("themes/$theme/css/ionicons.min.css");
echo link_tag("themes/$theme/plugins/daterangepicker/daterangepicker-bs3.css");
echo link_tag("themes/$theme/plugins/datepicker/datepicker3.css");
echo link_tag("themes/$theme/plugins/iCheck/all.css");
echo link_tag("themes/$theme/plugins/colorpicker/bootstrap-colorpicker.min.css");
echo link_tag("themes/$theme/plugins/timepicker/bootstrap-timepicker.min.css");
echo link_tag("themes/$theme/plugins/select2/select2.min.css");
echo '<link href="'.$branding['company_favicon_url'].'" rel="shortcut icon" type="image/ico" />';
if($this->site_direction == 'rtl')
{
	echo link_tag("themes/$theme/css/bootstrap-rtl.min.css");
	echo link_tag("themes/$theme/css/AdminLTE.min-rtl.css");
}
else 
{
	echo link_tag("themes/$theme/css/AdminLTE.min.css");
}
echo link_tag("themes/$theme/css/skins/_all-skins.min.css");
echo link_tag("themes/$theme/css/neo.css?v=20260517g");
echo link_tag("themes/$theme/css/custom.css?v=20260517g");
echo script_tag("themes/$theme/plugins/jQuery/jQuery-2.1.4.min.js");
?>
	<link rel="manifest" href="<?php echo site_url(array('pwa', 'manifest')); ?>">
	<meta name="theme-color" content="#0f172a">
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="<?php echo html_escape($branding['app_short_name']); ?>">
	<link rel="apple-touch-icon" href="<?php echo html_escape($branding['company_logo_url']); ?>">
<?php 
function moneyFormatIndia($num){
    $explrestunits = "" ;
    if(strlen($num)>3){
        $lastthree = substr($num, strlen($num)-3, strlen($num));
        $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for($i=0; $i<sizeof($expunit); $i++){
            // creates each of the 2's group and adds a comma to the end
            if($i==0){
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
            }else{
                $explrestunits .= $expunit[$i].",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $num;
    }
    return $thecash; // writes the final format where $currency is the currency symbol.
}
?>
	<!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	<style>
		.modal-dialog {
			align-items: center;
			display: flex;
			margin: 16px auto;
			min-height: calc(100vh - 32px);
			width: auto;
		}
		.modal-content {
			max-width: calc(100vw - 24px);
			width: 600px;
			margin: 0 auto;
		}
		@media (max-width: 767px) {
			.modal-dialog {
				margin: 0 auto;
				min-height: 100vh;
				width: 100%;
			}
			.modal-content {
				border-radius: 0;
				max-width: 100vw;
				width: 100%;
			}
		}
	</style>
	
	<script>
		var base_url = '<?php echo site_url(); ?>';
	$(document).ready(function() {
		$('.delete-record').click(function() {
			var result = confirm("Estas seguro, deseas eliminar?");
			if (!result) {
				return false;
			}
		});
	});
	</script>
  </head>
  <body class="skin-blue sidebar-mini fixed neo-shell">
	<div class="wrapper">
	<?php $this->load->view($content);?>
	<?php $this->load->view("default/footer");?>
	<div class="model_wrapper"></div>
   </div>	


  </body>

</html>

