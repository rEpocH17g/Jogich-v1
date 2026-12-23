<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Goal_model extends CI_Model {

    public function get_all($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->order_by('start_date', 'DESC');
        $this->db->where('income_goals.is_deleted', 0);
        return $this->db->get('income_goals')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('income_goals.is_deleted', 0);
        return $this->db->get('income_goals')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('income_goals', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('income_goals', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('income_goals', ['is_deleted' => 1]);
    }

    public function get_all_admin() {
        $this->db->select('income_goals.*, users.email as user_email');
        $this->db->where('income_goals.is_deleted', 0);
        $this->db->from('income_goals');
        $this->db->join('users', 'users.id = income_goals.user_id', 'left');
        return $this->db->get()->result();
    }
}
