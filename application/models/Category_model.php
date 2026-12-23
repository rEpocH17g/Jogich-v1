<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function get_all($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->order_by('type', 'ASC');
        $this->db->where('categories.is_deleted', 0);
        return $this->db->get('categories')->result();
    }

    public function get_by_type($user_id, $type) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('type', $type);
        $this->db->where('categories.is_deleted', 0);
        return $this->db->get('categories')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('categories.is_deleted', 0);
        return $this->db->get('categories')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('categories', $data);
        return $this->db->insert_id();
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('categories', ['is_deleted' => 1]);
    }

    public function get_all_admin() {
        $this->db->select('categories.*, users.email as user_email');
        $this->db->where('categories.is_deleted', 0);
        $this->db->from('categories');
        $this->db->join('users', 'users.id = categories.user_id', 'left');
        return $this->db->get()->result();
    }
}
