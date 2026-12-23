<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notes extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Note_model', 'Message_model', 'User_model']);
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
        $data['notes'] = $this->Note_model->get_all($this->user_id);
        $data['title'] = 'Notlarım';
        $this->_view('panel/notes/index', $data);
    }

    public function create($parent_id = null) {
        $id = $this->Note_model->create([
            'user_id'   => $this->user_id,
            'parent_id' => $parent_id ? (int)$parent_id : null,
            'title'     => 'Yeni Not',
            'content'   => '',
            'color'     => 'default',
            'icon'      => 'fa-file-alt',
        ]);
        $this->log('CREATE', 'notlar', $id, null, ['title' => 'Yeni Not', 'parent_id' => $parent_id]);
        
        if ($this->input->is_ajax_request()) {
            echo json_encode(['ok' => true, 'id' => $id, 'url' => site_url('notes/edit/' . $id)]);
            return;
        }
        redirect('notes/edit/' . $id);
    }

    public function edit($id) {
        $note = $this->Note_model->get_one($id, $this->user_id);
        if (!$note) {
            $this->session->set_flashdata('error', 'Not bulunamadı.');
            redirect('notes/index');
        }
        $data['note']  = $note;
        $data['title'] = htmlspecialchars($note->title);
        $data['tree']  = $this->Note_model->get_tree($this->user_id);
        $this->_view('panel/notes/editor', $data);
    }

    /** AJAX: auto-save */
    public function save() {
        if (!$this->input->is_ajax_request()) show_404();

        $id      = (int)$this->input->post('id');
        $title   = trim($this->input->post('title', TRUE));
        $content = $this->input->post('content'); // HTML content — sanitized on output
        $color   = $this->input->post('color', TRUE) ?: 'default';
        $icon    = $this->input->post('icon', TRUE) ?: 'fa-file-alt';
        $emoji   = $this->input->post('emoji', TRUE) ?: null;
        $cover   = $this->input->post('cover_image', TRUE) ?: null;

        $note = $this->Note_model->get_one($id, $this->user_id);
        if (!$note) {
            echo json_encode(['ok' => false]);
            return;
        }

        $old = ['title' => $note->title, 'color' => $note->color, 'icon' => $note->icon, 'content' => $note->content];
        $update = [
            'title'       => $title ?: 'Yeni Not',
            'content'     => $content,
            'color'       => $color,
            'icon'        => $icon,
            'emoji'       => $emoji,
            'cover_image' => $cover,
        ];
        $this->Note_model->update($id, $update, $this->user_id);
        
        // Save history if content changed
        if ($old['content'] !== $content) {
            $this->Note_model->save_history($id, $this->user_id, $old['content']);
        }
        
        $this->log('UPDATE', 'notlar', $id, ['title' => $old['title']], ['title' => $update['title']]);

        echo json_encode([
            'ok'        => true,
            'csrf_hash' => $this->security->get_csrf_hash(),
        ]);
    }

    public function pin($id) {
        $note = $this->Note_model->get_one($id, $this->user_id);
        if ($note) {
            $this->Note_model->toggle_pin($id, $this->user_id);
            $this->log('UPDATE', 'notlar', $id, null, ['action' => 'toggle_pin']);
        }
        if ($this->input->is_ajax_request()) {
            echo json_encode(['ok' => true, 'pinned' => !$note->is_pinned]);
            return;
        }
        redirect('notes/index');
    }

    public function delete($id) {
        $note = $this->Note_model->get_one($id, $this->user_id);
        if ($note) {
            $this->Note_model->soft_delete($id, $this->user_id);
            $this->log('DELETE', 'notlar', $id, ['title' => $note->title], ['action' => 'soft_delete']);
        }
        redirect('notes/index');
    }

    public function trash() {
        $data['notes'] = $this->Note_model->get_trashed($this->user_id);
        $data['title'] = 'Çöp Kutusu';
        $this->_view('panel/notes/trash', $data);
    }

    public function restore($id) {
        $this->Note_model->restore($id, $this->user_id);
        $this->log('UPDATE', 'notlar', $id, null, ['action' => 'restore']);
        redirect('notes/trash');
    }

    public function delete_permanent($id) {
        $this->Note_model->delete_permanent($id, $this->user_id);
        $this->log('DELETE', 'notlar', $id, null, ['action' => 'delete_permanent']);
        redirect('notes/trash');
    }

    public function history($id) {
        if (!$this->input->is_ajax_request()) show_404();
        
        $history = $this->Note_model->get_history($id, $this->user_id);
        echo json_encode(['ok' => true, 'history' => $history]);
    }
}
