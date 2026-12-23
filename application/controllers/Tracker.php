<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tracker extends MY_Controller {

    public function __construct() { 
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Tracker_model', 'Message_model', 'User_model']);
    }

    private function _view($view, $data = []) {
        $data['theme'] = $this->theme;
        $data['role']  = $this->role;
        $data['email'] = $this->session->userdata('email');
        $partner = $this->User_model->get_partner($this->role);
        $unread_data = $this->Message_model->get_unread_counts($this->user_id);
        $data['unread_count'] = $unread_data['total'];
        $this->load->view('panel/layout', array_merge($data, ['content_view' => $view]));
    }

    public function index() {
        $data['trackers']  = $this->Tracker_model->get_all($this->user_id);
        $data['expiring']  = $this->Tracker_model->get_expiring_soon($this->user_id, 7);
        $data['title']     = 'Takip Listesi';
        $this->_view('panel/tracker/index', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $insert = [
                'title'                => $this->input->post('title', TRUE),
                'type'                 => $this->input->post('type', TRUE),
                'start_date'           => $this->input->post('start_date', TRUE) ?: null,
                'expiry_date'          => $this->input->post('expiry_date', TRUE) ?: null,
                'reminder_days_before' => (int)$this->input->post('reminder_days_before', TRUE) ?: 7,
                'cost'                 => (float)$this->input->post('cost', TRUE),
                'currency'             => $this->input->post('currency', TRUE) ?: 'TRY',
                'status'               => $this->input->post('status', TRUE) ?: 'active',
                'notes'                => $this->input->post('notes', TRUE),
            ];
            $id = $this->Tracker_model->create($insert, $this->user_id);
            $this->log('CREATE', 'takipciler', $id, null, $insert);
            $this->session->set_flashdata('success', 'Eklendi.');
            redirect('tracker/index');
        }
        $data['tracker'] = null;
        $data['title']   = 'Yeni Takip Kaydı';
        $this->_view('panel/tracker/form', $data);
    }

    public function edit($id) {
        $tracker = $this->Tracker_model->get_one($id, $this->user_id);
        if (!$tracker) redirect('tracker/index');
        if ($this->input->post()) {
            $update = [
                'title'                => $this->input->post('title', TRUE),
                'type'                 => $this->input->post('type', TRUE),
                'start_date'           => $this->input->post('start_date', TRUE) ?: null,
                'expiry_date'          => $this->input->post('expiry_date', TRUE) ?: null,
                'reminder_days_before' => (int)$this->input->post('reminder_days_before', TRUE) ?: 7,
                'cost'                 => (float)$this->input->post('cost', TRUE),
                'currency'             => $this->input->post('currency', TRUE) ?: 'TRY',
                'status'               => $this->input->post('status', TRUE) ?: 'active',
                'notes'                => $this->input->post('notes', TRUE),
            ];
            $this->Tracker_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'takipciler', $id, (array)$tracker, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
            redirect('tracker/index');
        }
        $data['tracker'] = $tracker;
        $data['title']   = 'Takip Düzenle';
        $this->_view('panel/tracker/form', $data);
    }

    public function delete($id) {
        $t = $this->Tracker_model->get_one($id, $this->user_id);
        if ($t) {
            $this->Tracker_model->delete($id, $this->user_id);
            $this->log('DELETE', 'takipciler', $id, (array)$t, null);
        }
        $this->session->set_flashdata('success', 'Silindi.');
        redirect('tracker/index');
    }
}
