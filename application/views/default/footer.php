<?php 

/*js*/
//echo script_tag("themes/$theme/plugins/jQuery/jQuery-2.1.4.min.js");

echo script_tag("themes/$theme/bootstrap/js/bootstrap.min.js");
echo script_tag("themes/$theme/plugins/select2/select2.full.min.js");
echo script_tag("themes/$theme/plugins/input-mask/jquery.inputmask.js");
echo script_tag("themes/$theme/plugins/input-mask/jquery.inputmask.date.extensions.js");
echo script_tag("themes/$theme/plugins/input-mask/jquery.inputmask.extensions.js");

echo script_tag("themes/$theme/plugins/moment/moment.js");

echo script_tag("themes/$theme/plugins/daterangepicker/daterangepicker.js");
echo script_tag("themes/$theme/plugins/datepicker/bootstrap-datepicker.js");
echo script_tag("themes/$theme/plugins/colorpicker/bootstrap-colorpicker.min.js");
echo script_tag("themes/$theme/plugins/timepicker/bootstrap-timepicker.min.js");
echo script_tag("themes/$theme/plugins/slimScroll/jquery.slimscroll.min.js");
echo script_tag("themes/$theme/plugins/iCheck/icheck.min.js");
echo script_tag("themes/$theme/plugins/fastclick/fastclick.min.js");
echo script_tag("themes/$theme/js/app.min.js");
echo script_tag("themes/$theme/js/demo.js");
echo script_tag("themes/$theme/js/custom.js");
echo '<script src="' . base_url("themes/$theme/js/neo-export.js?v=20260517e") . '"></script>';
?>
<style id="button-contrast-fix">
  .btn.btn-primary,
  a.btn.btn-primary,
  .btn.btn-success,
  a.btn.btn-success,
  .btn.btn-info,
  a.btn.btn-info,
  .btn.btn-warning,
  a.btn.btn-warning,
  .btn.btn-danger,
  a.btn.btn-danger {
    color: #fff !important;
  }

  .btn.btn-primary *,
  a.btn.btn-primary *,
  .btn.btn-success *,
  a.btn.btn-success *,
  .btn.btn-info *,
  a.btn.btn-info *,
  .btn.btn-warning *,
  a.btn.btn-warning *,
  .btn.btn-danger *,
  a.btn.btn-danger * {
    color: #fff !important;
  }

  .btn.btn-primary,
  a.btn.btn-primary,
  .move_sucu.btn.btn-primary {
    background-color: #42b88f !important;
    border-color: #42b88f !important;
  }

  .btn.btn-primary:hover,
  .btn.btn-primary:focus,
  .btn.btn-primary:active,
  a.btn.btn-primary:hover,
  a.btn.btn-primary:focus,
  a.btn.btn-primary:active,
  .move_sucu.btn.btn-primary:hover,
  .move_sucu.btn.btn-primary:focus,
  .move_sucu.btn.btn-primary:active {
    background-color: #319a78 !important;
    border-color: #319a78 !important;
    color: #fff !important;
  }

  .btn .fa,
  .btn .glyphicon,
  .btn .ion,
  .action_block .btn .fa,
  .table .btn .fa,
  .dataTable .btn .fa {
    color: currentColor !important;
  }

  .btn.btn-default,
  a.btn.btn-default,
  .action_block .btn.btn-default,
  .table .btn.btn-default,
  .dataTable .btn.btn-default,
  .btn.btn-default *,
  a.btn.btn-default *,
  .action_block .btn.btn-default *,
  .table .btn.btn-default *,
  .dataTable .btn.btn-default * {
    color: #263238 !important;
  }
</style>
<?php $default_date_format = $myHelpers->global_lib->get_default_date_format(); ?>
 <script>
   if ('serviceWorker' in navigator) {
     window.addEventListener('load', function () {
       navigator.serviceWorker.register('<?php echo base_url("service-worker.js"); ?>').catch(function () {});
     });
   }

   var deferredInstallPrompt = null;
   window.addEventListener('beforeinstallprompt', function (event) {
     event.preventDefault();
     deferredInstallPrompt = event;
     if ($('.neo-pwa-install').length === 0) {
       $('body').append('<button type="button" class="neo-pwa-install no-print"><i class="fa fa-mobile"></i> Instalar app</button>');
     }
   });

   $(document).on('click', '.neo-pwa-install', function () {
     if (!deferredInstallPrompt) {
       return;
     }

     deferredInstallPrompt.prompt();
     deferredInstallPrompt.userChoice.finally(function () {
       deferredInstallPrompt = null;
       $('.neo-pwa-install').remove();
     });
   });

   $(function () {
   //Initialize Select2 Elements
   $(".select2").select2();
   //Datemask dd/mm/yyyy
   $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
   //Datemask2 mm/dd/yyyy
   $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});

   $('#fe_dia').datepicker({ autoclose: true, format: '<?php echo $default_date_format; ?>', useCurrent: false });

   //Money Euro
   $("[data-mask]").inputmask();

   //Date range picker
   $('#reservation').daterangepicker({format: '<?php echo strtoupper($default_date_format); ?>'});
        $('#reservation2').daterangepicker({format: '<?php echo strtoupper($default_date_format); ?>'});
        //Date range picker with time picker
        $('#reservationtime').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A'});
        //Date range as a button
        $('#daterange-btn').daterangepicker(
            {
              ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
              },
              startDate: moment().subtract(29, 'days'),
              endDate: moment()
            },
        function (start, end) {
          $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
        );

        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
          checkboxClass: 'icheckbox_flat-green',
         radioClass: 'iradio_flat-green'
        });

        //Colorpicker
        $(".my-colorpicker1").colorpicker();
        //color picker with addon
        $(".my-colorpicker2").colorpicker();

        //Timepicker
        $(".timepicker").timepicker({
          showInputs: false
        });

        // Crea un índice rápido en formularios largos que no usan el asistente por pasos.
        var formBoxes = $('.content-wrapper:not(.neo-application-form) .box').has('.box-title');
        if (formBoxes.length >= 4 && $('.neo-form-nav').length === 0) {
          var nav = $('<div class="neo-form-nav no-print"></div>');
          formBoxes.each(function(index) {
            var box = $(this);
            var title = $.trim(box.find('.box-title').first().text());
            if (!title) {
              return;
            }
            var id = box.attr('id') || 'section_' + index;
            box.attr('id', id);
            nav.append('<a href="#' + id + '">' + title + '</a>');
          });
          if (nav.children().length > 1) {
            $('.content-wrapper .content').first().prepend(nav);
          }
        }
      });
    </script>

	 <footer class="main-footer no-print">
        <div class="pull-right hidden-xs">
          <b><?php echo mlx_get_lang('Version'); ?></b> 1.0
        </div>
		&nbsp;&nbsp;&nbsp;&nbsp;
        <!--<strong>Powered by <a href=""> </a>.</strong> All rights reserved.-->
      </footer>
	  
	  
	  <div style="position: fixed; width: 100%; height: 100%; background-color: rgb(51, 51, 51); opacity: 0.7; left: 0px; top: 0px; right: 0px; bottom: 0px; z-index: 2000; display: none;" class="full_sreeen_overlay">
			<span style="
			    line-height: 60px;
				font-size: 32px;
				color: #fff;
				text-align: center;
				width: 100%;
				display: block;
				vertical-align: middle;
				height: 60px;
				position: relative;
				top: 45%;"><?php echo mlx_get_lang('Please Wait ...'); ?></span>
		</div>
