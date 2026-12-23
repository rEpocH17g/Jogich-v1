<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clock extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
    }

    public function index() {
        $data['title']        = 'Saat';
        $data['theme']        = $this->theme;
        $data['role']         = $this->role;
        $data['email']        = $this->session->userdata('email');
        $data['unread_count'] = 0;
        $this->load->view('panel/layout', array_merge($data, ['content_view' => 'clock/index']));
    }
}
