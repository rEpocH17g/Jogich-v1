<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Goals extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Goal_model', 'Transaction_model', 'Message_model', 'User_model']);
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
        $goals = $this->Goal_model->get_all($this->user_id);
        foreach ($goals as &$g) {
            $start = $g->start_date ?: date('Y-m-01');
            $end   = $g->end_date   ?: date('Y-m-t');
            if ($g->period === 'monthly') { $start = date('Y-m-01'); $end = date('Y-m-t'); }
            if ($g->period === 'yearly')  { $start = date('Y-01-01'); $end = date('Y-12-31'); }
            $realized = $this->Transaction_model->realized_income($this->user_id, $start, $end);
            $g->realized = $realized;
            $g->percent  = $g->target_amount > 0 ? min(100, round(($realized / $g->target_amount) * 100, 1)) : 0;
        }
        $data['goals'] = $goals;
        $data['title'] = 'Kazanç Hedefleri';
        $this->_view('panel/goals/index', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $insert = [
                'title'         => $this->input->post('title', TRUE),
                'target_amount' => (float)$this->input->post('target_amount', TRUE),
                'currency'      => $this->input->post('currency', TRUE) ?: 'TRY',
                'period'        => $this->input->post('period', TRUE),
                'start_date'    => $this->input->post('start_date', TRUE) ?: null,
                'end_date'      => $this->input->post('end_date', TRUE) ?: null,
                'description'   => $this->input->post('description', TRUE),
            ];
            $id = $this->Goal_model->create($insert, $this->user_id);
            $this->log('CREATE', 'gelir_hedefleri', $id, null, $insert);
            $this->session->set_flashdata('success', 'Hedef eklendi.');
        }
        redirect('goals/index');
    }

    public function edit($id) {
        $goal = $this->Goal_model->get_one($id, $this->user_id);
        if (!$goal) redirect('goals/index');
        
        if ($this->input->post()) {
            $update = [
                'title'         => $this->input->post('title', TRUE),
                'target_amount' => (float)$this->input->post('target_amount', TRUE),
                'currency'      => $this->input->post('currency', TRUE) ?: 'TRY',
                'period'        => $this->input->post('period', TRUE),
                'start_date'    => $this->input->post('start_date', TRUE) ?: null,
                'end_date'      => $this->input->post('end_date', TRUE) ?: null,
                'description'   => $this->input->post('description', TRUE),
            ];
            $this->Goal_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'gelir_hedefleri', $id, (array)$goal, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
        }
        redirect('goals/index');
    }

    public function delete($id) {
        $g = $this->Goal_model->get_one($id, $this->user_id);
        if ($g) { 
            $this->Goal_model->delete($id, $this->user_id); 
            $this->log('DELETE', 'gelir_hedefleri', $id, (array)$g, null); 
        }
        redirect('goals/index');
    }
}
