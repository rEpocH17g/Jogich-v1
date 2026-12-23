<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Amortization extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Amortization_model', 'Message_model', 'User_model']);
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
        $assets = $this->Amortization_model->get_all($this->user_id);
        $total_cost = 0; $total_accumulated = 0; $total_net = 0;
        foreach ($assets as &$a) {
            $schedule = $this->Amortization_model->calculate_schedule($a);
            $a->schedule   = $schedule;
            $total_cost   += (float)$a->purchase_price;
            $latest = end($schedule);
            if ($latest) {
                $total_accumulated += $latest['accumulated'];
                $total_net         += $latest['book_value'];
            } else {
                $total_net += (float)$a->purchase_price;
            }
        }
        $data['assets']            = $assets;
        $data['total_cost']        = $total_cost;
        $data['total_accumulated'] = $total_accumulated;
        $data['total_net']         = $total_net;
        $data['title'] = 'Amortisman Takip';
        $this->_view('panel/amortization/index', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $insert = [
                'asset_name'          => $this->input->post('asset_name', TRUE),
                'purchase_date'       => $this->input->post('purchase_date', TRUE),
                'purchase_price'      => (float)$this->input->post('purchase_price', TRUE),
                'currency'            => $this->input->post('currency', TRUE) ?: 'TRY',
                'exchange_rate'       => (float)($this->input->post('exchange_rate', TRUE) ?: 1),
                'useful_life_years'   => (int)$this->input->post('useful_life_years', TRUE),
                'salvage_value'       => (float)$this->input->post('salvage_value', TRUE),
                'depreciation_method' => $this->input->post('depreciation_method', TRUE),
                'description'         => $this->input->post('description', TRUE),
            ];
            $id = $this->Amortization_model->create($insert, $this->user_id);
            $this->log('CREATE', 'varlik_amortismani', $id, null, $insert);
            $this->session->set_flashdata('success', 'Varlık eklendi.');
            redirect('amortization/index');
        }
        $data['title'] = 'Yeni Varlık';
        $this->_view('panel/amortization/form', $data);
    }

    public function edit($id) {
        $asset = $this->Amortization_model->get_one($id, $this->user_id);
        if (!$asset) redirect('amortization/index');
        if ($this->input->post()) {
            $update = [
                'asset_name'          => $this->input->post('asset_name', TRUE),
                'purchase_date'       => $this->input->post('purchase_date', TRUE),
                'purchase_price'      => (float)$this->input->post('purchase_price', TRUE),
                'currency'            => $this->input->post('currency', TRUE) ?: 'TRY',
                'exchange_rate'       => (float)($this->input->post('exchange_rate', TRUE) ?: 1),
                'useful_life_years'   => (int)$this->input->post('useful_life_years', TRUE),
                'salvage_value'       => (float)$this->input->post('salvage_value', TRUE),
                'depreciation_method' => $this->input->post('depreciation_method', TRUE),
                'description'         => $this->input->post('description', TRUE),
            ];
            $this->Amortization_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'varlik_amortismani', $id, (array)$asset, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
            redirect('amortization/index');
        }
        $data['asset'] = $asset;
        $data['title'] = 'Varlık Düzenle';
        $this->_view('panel/amortization/form', $data);
    }

    public function delete($id) {
        $a = $this->Amortization_model->get_one($id, $this->user_id);
        if ($a) {
            $this->Amortization_model->delete($id, $this->user_id);
            $this->log('DELETE', 'varlik_amortismani', $id, (array)$a, null);
        }
        redirect('amortization/index');
    }
}
