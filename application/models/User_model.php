<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function get_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    public function get_by_nickname($nickname) {
        return $this->db->get_where('users', ['nickname' => $nickname])->row();
    }

    /**
     * Görev 4: Bir email adresi sadece tek kullanıcıya ait olabilir.
     * $exclude_id: güncelleme sırasında mevcut kullanıcının kendi ID'si hariç tutulur.
     *
     * Optimizasyon: COUNT(*) yerine SELECT 1 ... LIMIT 1 + query()->num_rows() kullanılır.
     * İlk eşleşen satırda sorgu durur; tüm tablo taranmaz.
     * email sütununda UNIQUE INDEX olduğundan zaten tek satır döner, ek yük sıfırdır.
     */
    public function email_exists($email, $exclude_id = null) {
        $this->db->select('1')->from('users')->where('email', $email)->limit(1);
        if ($exclude_id !== null) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        return $this->db->get()->num_rows() > 0;
    }

    public function get_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    public function get_all() {
        $this->db->where('users.is_deleted', 0);
        return $this->db->get('users')->result();
    }

    public function get_partner($role) {
        // user_a partner is user_b and vice versa
        $partner_role = ($role === 'user_a') ? 'user_b' : 'user_a';
        return $this->db->get_where('users', ['role' => $partner_role])->row();
    }

    public function get_chat_users($exclude_id = null) {
        $this->db->where('role !=', 'admin');
        if ($exclude_id !== null) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        $this->db->where('users.is_deleted', 0);
        return $this->db->get('users')->result();
    }

    public function update_profile($id, $data) {
        $this->db->where('id', (int)$id);
        return $this->db->update('users', $data);
    }
}
