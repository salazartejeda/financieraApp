<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = "Main";
//$route['default_controller'] = "Welcome";

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ============================================================
// API Movil - Rutas para App de Cobranza
// ============================================================
// Auth
$route['apimovil/login']['post']          = 'ApiMovil/login';
$route['apimovil/refresh']['post']        = 'ApiMovil/refresh_token';

// Config y permisos
$route['apimovil/config']['get']          = 'ApiMovil/config';
$route['apimovil/permissions']['get']     = 'ApiMovil/permissions';

// Cartera y clientes
$route['apimovil/portfolio']['get']       = 'ApiMovil/portfolio';
$route['apimovil/customer/(:num)']['get'] = 'ApiMovil/customer/$1';

// GPS
$route['apimovil/locations']['post']      = 'ApiMovil/locations';

// Gastos
$route['apimovil/expenses']['post']       = 'ApiMovil/expenses';

// Programacion
$route['apimovil/schedules']['post']      = 'ApiMovil/schedules';

// Caja
$route['apimovil/cashbox']['get']         = 'ApiMovil/cashbox';
$route['apimovil/cashbox/close']['post']  = 'ApiMovil/cashbox_close';

// Sincronizacion
$route['apimovil/sync/push']['post']      = 'ApiMovil/sync_push';
$route['apimovil/sync/pull']['get']       = 'ApiMovil/sync_pull';

// Auditoria
$route['apimovil/audit']['post']          = 'ApiMovil/audit_events';

// Ruta de cobro
$route['apimovil/route']['post']          = 'ApiMovil/route_order';
$route['apimovil/route/(:any)']['get']    = 'ApiMovil/route_order/$1';
$route['apimovil/route']['get']           = 'ApiMovil/route_order';

// Sucursales
$route['apimovil/branches']['get']        = 'ApiMovil/branches';

// ============================================================
// FASE 2 - Cobranza Operativa
// ============================================================
// Pagos
$route['apimovil/payments']['post']                  = 'ApiMovil/payments';
$route['apimovil/payments/void/(:num)']['post']      = 'ApiMovil/payment_void/$1';
$route['apimovil/payments/edit/(:num)']['post']       = 'ApiMovil/payment_edit/$1';

// Recibos
$route['apimovil/receipts/today']['get']              = 'ApiMovil/receipts_today';
$route['apimovil/receipts/(:num)']['get']             = 'ApiMovil/receipts/$1';

// Estado de cuenta
$route['apimovil/statement/(:num)']['get']            = 'ApiMovil/statement/$1';

// Detalle de préstamo
$route['apimovil/loan/(:num)']['get']                 = 'ApiMovil/loan_detail/$1';

// ============================================================
// FASE 3 - Sincronización Robusta y Offline
// ============================================================
$route['apimovil/sync/process']['post']               = 'ApiMovil/sync_process';
$route['apimovil/sync/status']['get']                 = 'ApiMovil/sync_status';
$route['apimovil/sync/conflicts']['get']              = 'ApiMovil/sync_conflicts';
$route['apimovil/sync/resolve/(:num)']['post']        = 'ApiMovil/sync_resolve/$1';
$route['apimovil/sync/retry']['post']                 = 'ApiMovil/sync_retry_failed';
$route['apimovil/temp_receipt']['get']                 = 'ApiMovil/temp_receipt';

// ============================================================
// FASE 4 - Gastos, Caja Completa y Reportes
// ============================================================
// Gastos
$route['apimovil/expenses']['get']                     = 'ApiMovil/expenses';
$route['apimovil/expenses/upload/(:num)']['post']      = 'ApiMovil/expense_upload/$1';
$route['apimovil/expenses/delete/(:num)']['post']      = 'ApiMovil/expense_delete/$1';

// Caja completa
$route['apimovil/cashbox/open']['post']                = 'ApiMovil/cashbox_open';
$route['apimovil/cashbox/close_full']['post']           = 'ApiMovil/cashbox_close_full';
$route['apimovil/cashbox/transactions']['get']          = 'ApiMovil/cashbox_transactions';

// Reportes
$route['apimovil/report/daily']['get']                  = 'ApiMovil/report_daily';
$route['apimovil/report/collections']['get']            = 'ApiMovil/report_collections';
$route['apimovil/report/cashbox_history']['get']        = 'ApiMovil/report_cashbox_history';

// ============================================================
// FASE 5 - Programación, GPS, Bitácora y Supervisión
// ============================================================
// Programación
$route['apimovil/schedules/update/(:num)']['post']      = 'ApiMovil/schedule_update/$1';
$route['apimovil/schedules/(:any)']['get']              = 'ApiMovil/schedules/$1';

// Reportes avanzados
$route['apimovil/report/gps']['get']                    = 'ApiMovil/report_gps';
$route['apimovil/report/audit']['get']                  = 'ApiMovil/report_audit';
$route['apimovil/report/overdue']['get']                = 'ApiMovil/report_overdue';
$route['apimovil/report/performance']['get']            = 'ApiMovil/report_performance';

// Supervisión administrativa
$route['apimovil/admin/collectors']['get']              = 'ApiMovil/admin_collectors';
$route['apimovil/admin/collector/(:num)/detail']['get'] = 'ApiMovil/admin_collector_detail/$1';

// ============================================================
// Solicitudes de Clientes Nuevos
// ============================================================
$route['apimovil/client_request']['post']                    = 'ApiMovil/client_request';
$route['apimovil/client_request/upload/(:num)']['post']      = 'ApiMovil/client_request_upload/$1';
$route['apimovil/client_requests']['get']                    = 'ApiMovil/client_requests';

// Estado de Cuenta
$route['apimovil/statement/(:num)']['get']                   = 'ApiMovil/statement/$1';


/* End of file routes.php */
/* Location: ./application/config/routes.php */