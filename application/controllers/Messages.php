<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Messages extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Message_model', 'User_model']);
    }

    private function _view($view, $data = []) {
        $data['theme'] = $this->theme;
        $data['role']  = $this->role;
        $data['email'] = $this->session->userdata('email');
        
        $unread_data = $this->Message_model->get_unread_counts($this->user_id);
        $data['unread_count'] = $unread_data['total'];
        
        $this->load->view('panel/layout', array_merge($data, ['content_view' => $view]));
    }

    public function index($partner_id = null) {
        $this->db->where('id !=', $this->user_id);
        $this->db->where('role !=', 'admin');
        $data['chat_users'] = $this->db->get('users')->result();

        $partner = null;
        if ($partner_id) {
            $partner = $this->User_model->get_by_id((int)$partner_id);
        }

        if ($partner) {
            $conv_id = $this->Message_model->get_conversation_id($this->user_id, $partner->id);
            $this->Message_model->mark_read($conv_id, $this->user_id);
            $data['messages'] = $this->Message_model->get_messages($conv_id);
            $data['conversation_id'] = $conv_id;
        } else {
            $data['messages'] = [];
            $data['conversation_id'] = 0;
        }

        $data['partner']         = $partner;
        $data['current_user_id'] = $this->user_id;
        $data['title']           = 'Mesajlar' . ($partner ? ' — ' . htmlspecialchars($partner->email) : '');
        $this->_view('panel/messages', $data);
    }

    public function send() {
        if (!$this->input->is_ajax_request()) show_404();
        
        $partner_id = (int)$this->input->post('partner_id');
        $body = trim($this->input->post('body', TRUE));
        
        if (!$partner_id || empty($body)) {
            echo json_encode(['ok' => false]);
            return;
        }

        $partner = $this->User_model->get_by_id($partner_id);
        if (!$partner || $partner->role === 'admin') {
            echo json_encode(['ok' => false]);
            return;
        }

        $conv_id = $this->Message_model->get_conversation_id($this->user_id, $partner->id);
        
        $insert_id = $this->Message_model->send([
            'conversation_id' => $conv_id,
            'sender_id'   => $this->user_id,
            'receiver_id' => $partner->id, // keeping it for fallback
            'body'        => $body,
        ]);
        
        $this->log('CREATE', 'mesajlar', $insert_id, null, ['body_preview' => mb_substr($body, 0, 50)]);
        
        echo json_encode([
            'ok' => true,
            'msg' => [
                'id'         => $insert_id,
                'sender_id'  => $this->user_id,
                'sender_role'=> $this->role,
                'body'       => htmlspecialchars($body, ENT_QUOTES),
                'created_at' => date('Y-m-d H:i:s'),
                'is_read'    => 0
            ],
            'csrf_hash' => $this->security->get_csrf_hash(),
        ]);
    }

    public function poll() {
        if (!$this->input->is_ajax_request()) show_404();
        
        $partner_id = (int)$this->input->get('partner_id');
        $last_id = (int)$this->input->get('last_id');
        
        if (!$partner_id) {
            echo json_encode(['msgs' => [], 'unread' => 0]);
            return;
        }

        $partner = $this->User_model->get_by_id($partner_id);
        if (!$partner) {
            echo json_encode(['msgs' => [], 'unread' => 0]);
            return;
        }

        $conv_id = $this->Message_model->get_conversation_id($this->user_id, $partner->id);
        $rows = $this->Message_model->get_since($conv_id, $last_id);

        if (!empty($rows)) {
            $this->Message_model->mark_read($conv_id, $this->user_id);
        }

        $unread_data = $this->Message_model->get_unread_counts($this->user_id);

        $msgs = [];
        foreach ($rows as $r) {
            $msgs[] = [
                'id'         => $r->id,
                'sender_id'  => $r->sender_id,
                'sender_role'=> $r->sender_role,
                'body'       => htmlspecialchars($r->body, ENT_QUOTES),
                'created_at' => $r->created_at,
                'is_read'    => $r->is_read
            ];
        }

        // Check if our own messages were read recently
        $this->db->select_max('id');
        $this->db->where('conversation_id', $conv_id);
        $this->db->where('sender_id', $this->user_id);
        $this->db->where('is_read', 1);
        $last_read_row = $this->db->get('messages')->row();
        $last_read = $last_read_row ? $last_read_row->id : 0;

        echo json_encode([
            'msgs' => $msgs, 
            'unread' => $unread_data['total'],
            'unread_by_conv' => $unread_data['by_conv'],
            'last_read_id' => $last_read
        ]);
    }
}
