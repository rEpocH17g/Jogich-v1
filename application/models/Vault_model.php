<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vault_model extends CI_Model {

    private $enc_key;
    private $enc_method = 'AES-256-CBC';

    public function __construct() {
        parent::__construct();
        $this->enc_key = substr(hash('sha256', config_item('encryption_key')), 0, 32);
    }

    private function encrypt($plain) {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->enc_method));
        $encrypted = openssl_encrypt($plain, $this->enc_method, $this->enc_key, 0, $iv);
        return base64_encode($iv . '::' . $encrypted);
    }

    private function decrypt($enc) {
        $decoded = base64_decode($enc);
        list($iv, $encrypted) = explode('::', $decoded, 2);
        return openssl_decrypt($encrypted, $this->enc_method, $this->enc_key, 0, $iv);
    }

    public function get_all($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->order_by('site_name', 'ASC');
        $this->db->where('password_vault.is_deleted', 0);
        return $this->db->get('password_vault')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('password_vault.is_deleted', 0);
        return $this->db->get('password_vault')->row();
    }

    public function decrypt_password($encrypted) {
        if (empty($encrypted)) return '';
        return $this->decrypt($encrypted);
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        if (!empty($data['password_plain'])) {
            $data['password_encrypted'] = $this->encrypt($data['password_plain']);
        }
        unset($data['password_plain']);
        $this->db->insert('password_vault', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        if (!empty($data['password_plain'])) {
            // Save old password to history
            $old = $this->get_one($id, $user_id);
            if ($old && !empty($old->password_encrypted)) {
                $this->db->insert('password_history', [
                    'vault_id'              => (int)$id,
                    'old_password_encrypted'=> $old->password_encrypted,
                ]);
            }
            $data['password_encrypted'] = $this->encrypt($data['password_plain']);
        }
        unset($data['password_plain']);
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('password_vault', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('password_vault', ['is_deleted' => 1]);
    }

    public function get_history($vault_id, $user_id) {
        // Ensure vault belongs to user first
        $vault = $this->get_one($vault_id, $user_id);
        if (!$vault) return [];
        $this->db->where('vault_id', (int)$vault_id);
        $this->db->order_by('changed_at', 'DESC');
        return $this->db->get('password_history')->result();
    }

    public function get_all_admin() {
        $this->db->select('password_vault.*, users.email as user_email');
        $this->db->where('password_vault.is_deleted', 0);
        $this->db->from('password_vault');
        $this->db->join('users', 'users.id = password_vault.user_id', 'left');
        $this->db->order_by('password_vault.user_id', 'ASC');
        return $this->db->get()->result();
    }
}
