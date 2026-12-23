<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todos extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Todo_model', 'Work_model', 'Message_model', 'User_model']);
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
        $filters = [
            'date_from'    => $this->input->get('date_from', TRUE),
            'date_to'      => $this->input->get('date_to', TRUE),
            'is_completed' => $this->input->get('is_completed', TRUE),
            'work_id'      => $this->input->get('work_id', TRUE),
        ];
        $data['todos']   = $this->Todo_model->get_all($this->user_id, $filters);
        $data['works']   = $this->Work_model->get_all($this->user_id);
        $data['filters'] = $filters;
        $data['title']   = 'Todo Listesi';
        $this->_view('panel/todos/index', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $insert = [
                'title'       => $this->input->post('title', TRUE),
                'description' => $this->input->post('description', TRUE),
                'due_date'    => $this->input->post('due_date', TRUE) ?: null,
                'work_id'     => $this->input->post('work_id', TRUE) ?: null,
            ];
            $id = $this->Todo_model->create($insert, $this->user_id);
            $this->log('CREATE', 'yapilacaklar', $id, null, $insert);
            $this->session->set_flashdata('success', 'Todo eklendi.');
            redirect('todos/index');
        }
        $data['works'] = $this->Work_model->get_all($this->user_id);
        $data['title'] = 'Yeni Todo';
        $this->_view('panel/todos/form', $data);
    }

    public function edit($id) {
        $todo = $this->Todo_model->get_own($id, $this->user_id);
        if (!$todo) redirect('todos/index');
        if ($this->input->post()) {
            $update = [
                'title'       => $this->input->post('title', TRUE),
                'description' => $this->input->post('description', TRUE),
                'due_date'    => $this->input->post('due_date', TRUE) ?: null,
                'work_id'     => $this->input->post('work_id', TRUE) ?: null,
            ];
            $this->Todo_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'yapilacaklar', $id, (array)$todo, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
            redirect('todos/index');
        }
        $data['todo']  = $todo;
        $data['works'] = $this->Work_model->get_all($this->user_id);
        $data['title'] = 'Todo Düzenle';
        $this->_view('panel/todos/form', $data);
    }

    public function toggle($id) {
        $this->Todo_model->toggle_complete($id, $this->user_id);
        $this->log('UPDATE', 'yapilacaklar', $id, null, ['action' => 'toggle_complete']);
        redirect('todos/index');
    }

    public function delete($id) {
        $t = $this->Todo_model->get_one($id, $this->user_id);
        if ($t) {
            $this->Todo_model->delete($id, $this->user_id);
            $this->log('DELETE', 'yapilacaklar', $id, (array)$t, null);
        }
        redirect('todos/index');
    }

    public function share($id) {
        $partner = $this->User_model->get_partner($this->role);
        if ($partner) {
            $this->Todo_model->share($id, $this->user_id, $partner->id);
            $this->log('UPDATE', 'yapilacaklar', $id, null, ['action' => 'share', 'with' => $partner->id]);
            $this->session->set_flashdata('success', 'Todo paylaşıldı.');
        }
        redirect('todos/index');
    }

    public function share_multiple() {
        $ids     = $this->input->post('todo_ids', TRUE);
        $partner = $this->User_model->get_partner($this->role);
        if ($partner && is_array($ids)) {
            $ids = array_map('intval', $ids);
            $this->Todo_model->share_multiple($ids, $this->user_id, $partner->id);
            $this->log('UPDATE', 'yapilacaklar', null, null, ['action' => 'share_multiple', 'count' => count($ids)]);
            $this->session->set_flashdata('success', count($ids) . ' todo paylaşıldı.');
        }
        redirect('todos/index');
    }

    /** AJAX: toggle todo complete */
    public function ajax_toggle($id) {
        $this->output->set_content_type('application/json');
        $this->Todo_model->toggle_complete($id, $this->user_id);
        $todo = $this->Todo_model->get_own($id, $this->user_id);
        echo json_encode(['ok' => true, 'is_completed' => (int)$todo->is_completed]);
    }
}
