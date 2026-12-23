<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_admin();
        $this->load->model([
            'User_model', 'Transaction_model', 'Debt_model', 'Vault_model',
            'Category_model', 'Cashbox_model', 'Goal_model', 'Shopping_model',
            'Amortization_model', 'Tracker_model', 'Work_model', 'Todo_model',
            'Message_model', 'Note_model', 'Log_model',
        ]);
    }

    private function _view($view, $data = []) {
        $data['role']  = $this->role;
        $data['email'] = $this->session->userdata('email');
        $this->load->view('admin/layout', array_merge($data, ['content_view' => $view]));
    }

    public function dashboard() {
        $data['users']             = $this->User_model->get_all();
        $data['total_transactions'] = count($this->Transaction_model->get_all_admin());
        $data['total_debts']       = count($this->Debt_model->get_all_admin());
        $data['total_works']       = count($this->Work_model->get_all_admin());
        $data['total_todos']       = count($this->Todo_model->get_all_admin());
        $this->_view('admin/dashboard', $data);
    }

    public function logs() {
        $filters = [
            'date_from' => $this->input->get('date_from', TRUE),
            'date_to'   => $this->input->get('date_to', TRUE),
            'user_id'   => $this->input->get('user_id', TRUE),
            'action'    => $this->input->get('action', TRUE),
            'module'    => $this->input->get('module', TRUE),
            'severity'  => $this->input->get('severity', TRUE),
        ];

        $limit = 50;
        $offset = 0;

        $data['logs']  = $this->Log_model->get_filtered($filters, $limit, $offset);
        $data['users'] = $this->User_model->get_all();
        $data['filters'] = $filters;
        
        $this->_view('admin/logs', $data);
    }

    public function load_more_logs() {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $filters = [
            'date_from' => $this->input->get('date_from', TRUE),
            'date_to'   => $this->input->get('date_to', TRUE),
            'user_id'   => $this->input->get('user_id', TRUE),
            'action'    => $this->input->get('action', TRUE),
            'module'    => $this->input->get('module', TRUE),
            'severity'  => $this->input->get('severity', TRUE),
        ];

        $limit = (int)$this->input->get('limit') ?: 50;
        $offset = (int)$this->input->get('offset') ?: 0;

        $logs = $this->Log_model->get_filtered($filters, $limit, $offset);
        
        // Format for JSON response
        $response = [];
        foreach ($logs as $log) {
            $sev = $log->severity ?? 'info';
            $sev_class = $sev === 'critical' ? 'admin' : ($sev === 'warning' ? 'warning' : 'user');
            $action_class = $log->action === 'LOGIN_FAIL' ? 'admin' : ($log->action === 'PAGE_VISIT' ? '' : 'user');
            $details_decoded = $log->details ? json_decode($log->details, true) : [];
            
            $details_html = '';
            if (!empty($details_decoded)) {
                $details_html .= '<details><summary style="cursor:pointer;font-size:.75rem;">göster</summary><div style="font-size:.72rem;line-height:1.6;margin-top:.3rem;white-space:pre-wrap;">';
                foreach ($details_decoded as $k => $v) {
                    $details_html .= '<b>' . htmlspecialchars($k) . ':</b> ' . htmlspecialchars((string)$v) . '<br>';
                }
                $details_html .= '</div></details>';
            } elseif (!empty($log->new_value)) {
                $details_html .= '<small>' . htmlspecialchars(mb_substr($log->new_value, 0, 80)) . '</small>';
            } else {
                $details_html .= '-';
            }

            $response[] = [
                'id' => (int)$log->id,
                'created_at' => htmlspecialchars($log->created_at),
                'user_email' => htmlspecialchars($log->user_email ?? '-'),
                'severity_html' => '<span class="badge-role ' . $sev_class . '">' . strtoupper($sev) . '</span>',
                'action_html' => '<span class="badge-role ' . $action_class . '">' . htmlspecialchars($log->action) . '</span>',
                'module' => htmlspecialchars($log->module),
                'url_html' => '<small title="' . htmlspecialchars($log->url ?? '') . '">' . htmlspecialchars(mb_substr($log->url ?? '', 0, 60)) . '</small>',
                'ip_address' => htmlspecialchars($log->ip_address),
                'details_html' => $details_html
            ];
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'success', 'data' => $response]));
    }

    public function transactions() {
        $data['transactions'] = $this->Transaction_model->get_all_admin();
        $this->_view('admin/transactions', $data);
    }

    public function debts() {
        $data['debts'] = $this->Debt_model->get_all_admin();
        $this->_view('admin/debts', $data);
    }

    public function vault() {
        $data['vaults'] = $this->Vault_model->get_all_admin();
        $this->_view('admin/vault', $data);
    }

    public function works() {
        $data['works'] = $this->Work_model->get_all_admin();
        $this->_view('admin/works', $data);
    }

    public function todos() {
        $data['todos'] = $this->Todo_model->get_all_admin();
        $this->_view('admin/todos', $data);
    }

    public function messages($conv_id = null) {
        $data['conversations'] = $this->Message_model->get_all_conversations();
        
        $conv = null;
        if ($conv_id) {
            $conv_id = (int)$conv_id;
            foreach($data['conversations'] as $c) {
                if ($c->id == $conv_id) { $conv = $c; break; }
            }
            if (!$conv) show_404();
        } elseif (!empty($data['conversations'])) {
            $conv = $data['conversations'][0];
            $conv_id = $conv->id;
        }

        if ($conv) {
            $data['messages'] = $this->Message_model->get_messages($conv_id);
            $data['conversation_id'] = $conv_id;
            $data['partner_name'] = $conv->u1_email . ' & ' . $conv->u2_email;
        } else {
            $data['messages'] = [];
            $data['conversation_id'] = 0;
            $data['partner_name'] = '';
        }
        $data['current_user_id'] = $this->user_id;
        $this->_view('admin/messages', $data);
    }

    public function send_message() {
        if (!$this->input->is_ajax_request()) show_404();
        
        $conv_id = (int)$this->input->post('conversation_id');
        $body = trim($this->input->post('body', TRUE));
        
        if (!$conv_id || empty($body)) {
            echo json_encode(['ok' => false]);
            return;
        }

        $insert_id = $this->Message_model->send([
            'conversation_id' => $conv_id,
            'sender_id'   => $this->user_id,
            'receiver_id' => 0, // Admin message to conversation
            'body'        => $body,
        ]);
        
        $this->log('CREATE', 'mesajlar', $insert_id, null, ['body_preview' => mb_substr($body, 0, 50)]);
        
        echo json_encode([
            'ok' => true,
            'msg' => [
                'id'         => $insert_id,
                'sender_id'  => $this->user_id,
                'sender_role'=> 'admin',
                'body'       => htmlspecialchars($body, ENT_QUOTES),
                'created_at' => date('Y-m-d H:i:s'),
                'is_read'    => 0
            ],
            'csrf_hash' => $this->security->get_csrf_hash(),
        ]);
    }

    public function poll_messages() {
        if (!$this->input->is_ajax_request()) show_404();
        
        $conv_id = (int)$this->input->get('conversation_id');
        $last_id = (int)$this->input->get('last_id');
        
        if (!$conv_id) {
            echo json_encode(['msgs' => []]);
            return;
        }

        $rows = $this->Message_model->get_since($conv_id, $last_id);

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
        
        echo json_encode(['msgs' => $msgs]);
    }

    public function notes() {
        $data['notes'] = $this->Note_model->get_all_admin();
        $data['title'] = 'Notlar';
        $this->_view('admin/notes', $data);
    }

    public function users() {
        $data['users'] = $this->User_model->get_all();
        $this->_view('admin/users', $data);
    }

    /**
     * Görev 4: Yeni kullanıcı oluştururken email benzersizliği zorunludur.
     * Aynı email adresi sisteme ikinci kez kayıt edilemez.
     */
    public function create_user() {
        $first_name = $this->input->post('first_name', TRUE);
        $last_name  = $this->input->post('last_name',  TRUE);
        $nickname   = $this->input->post('nickname',   TRUE);
        $email      = $this->input->post('email',      TRUE);
        $password   = $this->input->post('password',   TRUE);
        $role       = $this->input->post('role',       TRUE);

        if (empty($email) || empty($password) || empty($role)) {
            $this->session->set_flashdata('error', 'E-posta, şifre ve rol zorunludur.');
            $this->session->set_flashdata('modal_reopen', TRUE);
            redirect('admin/users');
            return;
        }

        if (!in_array($role, ['admin', 'user_a', 'user_b'], TRUE)) {
            $this->session->set_flashdata('error', 'Geçersiz rol seçildi.');
            $this->session->set_flashdata('modal_reopen', TRUE);
            redirect('admin/users');
            return;
        }

        // Görev 4: Bu email başka bir kullanıcıda var mı? (SELECT 1 LIMIT 1 — optimize)
        if ($this->User_model->email_exists($email)) {
            $this->session->set_flashdata('error', 'Bu e-posta zaten kullanımda. Her e-posta yalnızca bir hesaba ait olabilir.');
            $this->session->set_flashdata('modal_reopen', TRUE);
            redirect('admin/users');
            return;
        }

        $new_id = null;
        $this->db->insert('users', [
            'first_name' => $first_name ?: null,
            'last_name'  => $last_name  ?: null,
            'nickname'   => $nickname   ?: null,
            'email'      => $email,
            'password'   => $password,
            'role'       => $role,
        ]);
        $new_id = $this->db->insert_id();

        $this->Log_model->record([
            'user_id'    => $this->session->userdata('user_id'),
            'action'     => 'CREATE',
            'module'     => 'admin/users',
            'record_id'  => $new_id,
            'severity'   => 'info',
            'new_value'  => json_encode(['email' => $email, 'role' => $role, 'name' => trim("$first_name $last_name")]),
            'ip_address' => $this->input->ip_address(),
        ]);

        $this->session->set_flashdata('success', 'Kullanıcı başarıyla oluşturuldu.');
        redirect('admin/users');
    }

    public function edit_user() {
        $id         = (int)$this->input->post('id', TRUE);
        $first_name = $this->input->post('first_name', TRUE);
        $last_name  = $this->input->post('last_name',  TRUE);
        $nickname   = $this->input->post('nickname',   TRUE);
        $email      = $this->input->post('email',      TRUE);
        $password   = $this->input->post('password',   TRUE);
        $role       = $this->input->post('role',       TRUE);

        if (!$id || empty($email) || empty($role)) {
            $this->session->set_flashdata('error', 'Geçersiz veri.');
            redirect('admin/users');
            return;
        }

        // Email check (eğer email değiştiyse başka bir kullanıcıda var mı?)
        $existing = $this->User_model->get_by_email($email);
        if ($existing && $existing->id != $id) {
            $this->session->set_flashdata('error', 'Bu e-posta başka bir hesap tarafından kullanılıyor.');
            redirect('admin/users');
            return;
        }

        $update = [
            'first_name' => $first_name ?: null,
            'last_name'  => $last_name  ?: null,
            'nickname'   => $nickname   ?: null,
            'email'      => $email,
            'role'       => $role,
        ];
        
        if (!empty($password)) {
            $update['password'] = $password;
        }

        $this->db->where('id', $id)->update('users', $update);

        $this->Log_model->record([
            'user_id'    => $this->session->userdata('user_id'),
            'action'     => 'UPDATE',
            'module'     => 'admin/users',
            'record_id'  => $id,
            'severity'   => 'info',
            'new_value'  => json_encode($update),
            'ip_address' => $this->input->ip_address(),
        ]);

        $this->session->set_flashdata('success', 'Kullanıcı bilgileri güncellendi.');
        redirect('admin/users');
    }

    public function delete_user($id) {
        $id = (int)$id;
        
        if ($id <= 3) {
            $this->session->set_flashdata('error', 'İlk 3 kullanıcı sistemden silinemez.');
            redirect('admin/users');
            return;
        }
        
        $this->db->where('id', $id)->delete('users');
        
        $this->Log_model->record([
            'user_id'    => $this->session->userdata('user_id'),
            'action'     => 'DELETE',
            'module'     => 'admin/users',
            'record_id'  => $id,
            'severity'   => 'warning',
            'ip_address' => $this->input->ip_address(),
        ]);
        
        $this->session->set_flashdata('success', 'Kullanıcı başarıyla silindi.');
        redirect('admin/users');
    }
}
