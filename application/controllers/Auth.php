<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Log_model');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            $this->_redirect_by_role($this->session->userdata('role'));
        }

        // Görev 1 & 3: Login sayfasına girer girmez ziyaretçi IP'si loglanır
        $this->Log_model->record([
            'user_id'    => null,
            'action'     => 'LOGIN_PAGE_VISIT',
            'module'     => 'auth',
            'severity'   => 'info',
            'ip_address' => $this->input->ip_address(),
            'details'    => json_encode([
                'user_agent' => $this->input->user_agent(),
                'referer'    => $this->input->server('HTTP_REFERER'),
            ]),
        ]);

        $data['title'] = 'Giriş Yap';
        $this->load->view('auth/login', $data);
    }

    public function do_login() {
        if (!$this->session->userdata('logged_in')) {
            // CSRF is handled by CI3 automatically when enabled
        }

        $identifier = $this->input->post('email', TRUE);
        $password   = $this->input->post('password', TRUE);

        // Görev 2: Giriş yapmaya çalışan kişinin IP'si ile birlikte deneme logu ayrıca kaydedilir
        $this->Log_model->record([
            'user_id'    => null,
            'action'     => 'LOGIN_ATTEMPT',
            'module'     => 'auth',
            'severity'   => 'warning',
            'ip_address' => $this->input->ip_address(),
            'details'    => json_encode([
                'identifier_attempted' => $identifier ?: '(boş)',
                'user_agent'           => $this->input->user_agent(),
                'referer'              => $this->input->server('HTTP_REFERER'),
            ]),
        ]);

        if (empty($identifier) || empty($password)) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['status' => 'error', 'message' => 'E-posta/Nickname ve şifre gereklidir.']);
                return;
            }
            $this->session->set_flashdata('error', 'E-posta/Nickname ve şifre gereklidir.');
            redirect('login');
            return;
        }


        // Email veya nickname ile bul
        $user = $this->User_model->get_by_email($identifier);
        if (!$user) {
            $user = $this->User_model->get_by_nickname($identifier);
        }

        if ($user && $password === $user->password) {
            // Aktif kullanıcı kontrolü
            if (isset($user->is_active) && !$user->is_active) {
                if ($this->input->is_ajax_request()) {
                    echo json_encode(['status' => 'error', 'message' => 'Hesabınız devre dışı bırakılmıştır.']);
                    return;
                }
                $this->session->set_flashdata('error', 'Hesabınız devre dışı bırakılmıştır.');
                redirect('login');
                return;
            }

            $this->session->set_userdata([
                'logged_in' => TRUE,
                'user_id'   => $user->id,
                'email'     => $user->email,
                'nickname'  => $user->nickname,
                'role'      => $user->role,
                'theme'     => ($user->role === 'user_b') ? 'soft' : (($user->role === 'user_c') ? 'modern' : 'hacker'),
            ]);

            // Son giriş zamanını güncelle
            $this->User_model->update_profile($user->id, ['last_login_at' => date('Y-m-d H:i:s')]);

            $this->Log_model->record([
                'user_id'    => $user->id,
                'action'     => 'LOGIN',
                'module'     => 'auth',
                'record_id'  => $user->id,
                'severity'   => 'info',
                'new_value'  => json_encode(['email' => $user->email, 'role' => $user->role]),
                'ip_address' => $this->input->ip_address(),
                'details'    => json_encode(['user_agent' => $this->input->user_agent()]),
            ]);

            if ($this->input->is_ajax_request()) {
                $redirect_url = ($user->role === 'admin') ? site_url('admin/dashboard') : site_url('panel/dashboard');
                echo json_encode(['status' => 'success', 'nickname' => $user->nickname, 'redirect' => $redirect_url]);
                return;
            }

            $this->_redirect_by_role($user->role);
        } else {
            // Hangi alan yanlış: email mi bulunamadı, yoksa şifre mi hatalı?
            $fail_reason = (!$user) ? 'identifier_not_found' : 'wrong_password';

            $this->Log_model->record([
                'user_id'    => null,
                'action'     => 'LOGIN_FAIL',
                'module'     => 'auth',
                'severity'   => 'critical',
                'ip_address' => $this->input->ip_address(),
                'details'    => json_encode([
                    'identifier_attempted' => $identifier,
                    'reason'               => $fail_reason,
                    'password_length'      => mb_strlen($password),
                    'user_agent'           => $this->input->user_agent(),
                    'referer'              => $this->input->server('HTTP_REFERER'),
                ]),
            ]);
            
            if ($this->input->is_ajax_request()) {
                echo json_encode(['status' => 'error', 'message' => 'E-posta veya şifre hatalı.']);
                return;
            }

            $this->session->set_flashdata('error', 'E-posta veya şifre hatalı.');
            redirect('login');
        }
    }

    public function logout() {
        $user_id = $this->session->userdata('user_id');
        if ($user_id) {
            $this->Log_model->record([
                'user_id'    => $user_id,
                'action'     => 'LOGOUT',
                'module'     => 'auth',
                'record_id'  => $user_id,
                'severity'   => 'info',
                'ip_address' => $this->input->ip_address(),
                'details'    => json_encode(['user_agent' => $this->input->user_agent()]),
            ]);
        }
        $this->session->sess_destroy();
        redirect('login');
    }

    private function _redirect_by_role($role) {
        if ($role === 'admin') {
            redirect('admin/dashboard');
        } else {
            redirect('panel/dashboard');
        }
    }
}
