<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact_model extends CI_Model {

    public function get_all($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->order_by('name', 'ASC');
        $this->db->where('contacts.is_deleted', 0);
        return $this->db->get('contacts')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('contacts.is_deleted', 0);
        return $this->db->get('contacts')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('contacts', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        return $this->db->update('contacts', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        return $this->db->update('contacts', ['is_deleted' => 1]);
    }
}
