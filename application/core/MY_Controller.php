<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $user_id;
    protected $role;
    protected $theme;

    public function __construct() {
        parent::__construct();
        $this->load->model('Log_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        $this->user_id = $this->session->userdata('user_id');
        $this->role    = $this->session->userdata('role');
        $this->theme   = $this->session->userdata('theme') ?: 'hacker';

        // Sadece sayfa isteklerini logla (AJAX ve asset hariç)
        if (!$this->input->is_ajax_request()) {
            $this->Log_model->record([
                'user_id'  => $this->user_id,
                'action'   => 'PAGE_VISIT',
                'module'   => strtolower(get_class($this)),
                'severity' => 'info',
                'details'  => json_encode([
                    'method' => $_SERVER['REQUEST_METHOD'],
                    'uri'    => $this->uri->uri_string(),
                ]),
            ]);
        }
    }

    protected function _require_admin() {
        if ($this->role !== 'admin') redirect('panel/dashboard');
    }

    protected function _require_user() {
        if ($this->role === 'admin') redirect('admin/dashboard');
    }

    protected function log($action, $module, $record_id = null, $old = null, $new = null, $severity = 'info') {
        $this->Log_model->record([
            'user_id'    => $this->user_id,
            'action'     => $action,
            'module'     => $module,
            'record_id'  => $record_id,
            'old_value'  => $old ? json_encode($old) : null,
            'new_value'  => $new ? json_encode($new) : null,
            'ip_address' => $this->input->ip_address(),
            'severity'   => $severity,
        ]);
    }
}
