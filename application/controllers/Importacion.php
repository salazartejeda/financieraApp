<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Importacion extends MY_Controller
{
    public function index()
    {
        $this->cartera();
    }

    public function cartera()
    {
        $this->requireAdmin();

        $CI =& get_instance();
        $theme = $CI->config->item('theme');
        $this->load->library('Portfolio_importer');

        $data = $this->global_lib->uri_check();
        $data['myHelpers'] = $this;
        $data['theme'] = $theme;
        $data['content'] = "$theme/importacion/cartera";
        $data['page_title'] = 'Importar cartera inicial';
        $data['preview'] = $this->session->userdata('portfolio_import_preview');
        $data['columns'] = $this->portfolio_importer->columns();

        $this->load->view("$theme/header", $data);
    }

    public function plantilla_cartera()
    {
        $this->requireAdmin();
        $this->load->library('Portfolio_importer');
        $this->portfolio_importer->downloadTemplate();
    }

    public function previsualizar_cartera()
    {
        $this->requireAdmin();
        $this->load->library('Portfolio_importer');

        if (empty($_FILES['cartera_file']['tmp_name'])) {
            $this->flash('danger', 'Seleccione un archivo para revisar.');
            redirect('/importacion/cartera', 'location');
        }

        try {
            $rows = $this->portfolio_importer->parseUploadedFile(
                $_FILES['cartera_file']['tmp_name'],
                $_FILES['cartera_file']['name']
            );
            $preview = $this->portfolio_importer->validateRows($rows);
            $preview['archivo'] = $_FILES['cartera_file']['name'];
            $this->session->set_userdata('portfolio_import_preview', $preview);

            if (!empty($preview['errors'])) {
                $this->flash('warning', 'La cartera se reviso, pero hay datos que corregir antes de guardar.');
            } else {
                $this->flash('success', 'La cartera esta lista para guardar.');
            }
        } catch (Exception $e) {
            $this->session->unset_userdata('portfolio_import_preview');
            $this->flash('danger', $e->getMessage());
        }

        redirect('/importacion/cartera', 'location');
    }

    public function guardar_cartera()
    {
        $this->requireAdmin();
        $this->load->library('Portfolio_importer');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->flash('danger', 'Use el boton Guardar cartera desde la vista previa.');
            redirect('/importacion/cartera', 'location');
        }

        $preview = $this->session->userdata('portfolio_import_preview');
        if (empty($preview) || empty($preview['rows'])) {
            $this->flash('danger', 'Primero suba un archivo y revise la vista previa.');
            redirect('/importacion/cartera', 'location');
        }

        if (!empty($preview['errors'])) {
            $this->flash('danger', 'Corrija los errores antes de guardar la cartera.');
            redirect('/importacion/cartera', 'location');
        }

        try {
            $summary = $this->portfolio_importer->applyImport($preview['rows'], (int) $this->session->userdata('user_id'));
            $this->session->unset_userdata('portfolio_import_preview');
            $this->flash('success', 'Cartera importada: ' . $summary['clientes'] . ' clientes, ' . $summary['prestamos'] . ' prestamos y ' . $summary['pagos'] . ' pagos iniciales.');
        } catch (Exception $e) {
            $this->flash('danger', 'No se pudo guardar: ' . $e->getMessage());
        }

        redirect('/importacion/cartera', 'location');
    }

    public function limpiar_cartera()
    {
        $this->requireAdmin();
        $this->session->unset_userdata('portfolio_import_preview');
        $this->flash('success', 'Vista previa limpiada.');
        redirect('/importacion/cartera', 'location');
    }

    private function requireAdmin()
    {
        if (!$this->isLogin()) {
            redirect('/logins', 'location');
        }
        if ($this->session->userdata('user_type') !== 'admin') {
            show_error('No tiene permiso para usar esta herramienta.', 403);
        }
    }

    private function flash($type, $message)
    {
        $_SESSION['msg'] = '<div class="alert alert-' . $type . ' alert-dismissable" style="margin-bottom:0px;">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">x</button>' . $message . '</div>';
    }
}
