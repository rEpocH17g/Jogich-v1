<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vault extends MY_Controller {

    public function __construct() { 
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Vault_model', 'Message_model', 'User_model']);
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
        $data['vaults'] = $this->Vault_model->get_all($this->user_id);
        $data['title']  = 'Şifre Kasası';
        $this->_view('panel/vault/index', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $fields = ['site_name','site_url','username','email','phone','password_plain',
                       'is_rotating','verify_method','email_verified','account_opened_at',
                       'account_closed_at','close_requested','description'];
            $insert = [];
            foreach ($fields as $f) {
                $insert[$f] = $this->input->post($f, TRUE);
            }
            $insert['is_rotating']     = (int)(bool)$this->input->post('is_rotating');
            $insert['email_verified']  = (int)(bool)$this->input->post('email_verified');
            $insert['close_requested'] = (int)(bool)$this->input->post('close_requested');

            $id = $this->Vault_model->create($insert, $this->user_id);
            $this->log('CREATE', 'sifre_kasasi', $id, null, ['site_name' => $insert['site_name']]);
            $this->session->set_flashdata('success', 'Kayıt eklendi.');
            redirect('vault/index');
        }
        $data['title'] = 'Yeni Şifre Ekle';
        $this->_view('panel/vault/form', $data);
    }

    public function edit($id) {
        $vault = $this->Vault_model->get_one($id, $this->user_id);
        if (!$vault) { $this->session->set_flashdata('error', 'Kayıt bulunamadı.'); redirect('vault/index'); }

        if ($this->input->post()) {
            $fields = ['site_name','site_url','username','email','phone','password_plain',
                       'is_rotating','verify_method','email_verified','account_opened_at',
                       'account_closed_at','close_requested','description'];
            $update = [];
            foreach ($fields as $f) {
                $update[$f] = $this->input->post($f, TRUE);
            }
            $update['is_rotating']     = (int)(bool)$this->input->post('is_rotating');
            $update['email_verified']  = (int)(bool)$this->input->post('email_verified');
            $update['close_requested'] = (int)(bool)$this->input->post('close_requested');

            $old = (array)$vault;
            $this->Vault_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'sifre_kasasi', $id, $old, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
            redirect('vault/index');
        }
        $data['vault'] = $vault;
        $data['title'] = 'Şifre Düzenle';
        $this->_view('panel/vault/form', $data);
    }

    public function delete($id) {
        $vault = $this->Vault_model->get_one($id, $this->user_id);
        if ($vault) {
            $this->Vault_model->delete($id, $this->user_id);
            $this->log('DELETE', 'sifre_kasasi', $id, (array)$vault, null);
        }
        $this->session->set_flashdata('success', 'Silindi.');
        redirect('vault/index');
    }

    public function show_password($id) {
        $vault = $this->Vault_model->get_one($id, $this->user_id);
        if (!$vault) { echo json_encode(['error' => 'Not found']); exit; }
        header('Content-Type: application/json');
        echo json_encode(['password' => $this->Vault_model->decrypt_password($vault->password_encrypted)]);
        exit;
    }

    public function history($id) {
        $vault   = $this->Vault_model->get_one($id, $this->user_id);
        if (!$vault) redirect('vault/index');
        $history = $this->Vault_model->get_history($id, $this->user_id);
        foreach ($history as &$h) {
            $h->old_password_plain = $this->Vault_model->decrypt_password($h->old_password_encrypted);
        }
        $data['history'] = $history;
        $data['vault']   = $vault;
        $data['title']   = 'Şifre Geçmişi';
        $this->_view('panel/vault/history', $data);
    }
}
