<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tracker_model extends CI_Model {

    public function get_all($user_id, $status = null) {
        $this->db->where('user_id', (int)$user_id);
        if ($status) $this->db->where('status', $status);
        $this->db->order_by('expiry_date', 'ASC');
        $this->db->where('trackers.is_deleted', 0);
        return $this->db->get('trackers')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('trackers.is_deleted', 0);
        return $this->db->get('trackers')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('trackers', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('trackers', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('trackers', ['is_deleted' => 1]);
    }

    public function get_expiring_soon($user_id, $days = 7) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('status', 'active');
        $this->db->where('expiry_date <=', date('Y-m-d', strtotime("+{$days} days")));
        $this->db->where('expiry_date >=', date('Y-m-d'));
        $this->db->order_by('expiry_date', 'ASC');
        $this->db->where('trackers.is_deleted', 0);
        return $this->db->get('trackers')->result();
    }

    public function get_all_admin() {
        $this->db->select('trackers.*, users.email as user_email');
        $this->db->where('trackers.is_deleted', 0);
        $this->db->from('trackers');
        $this->db->join('users', 'users.id = trackers.user_id', 'left');
        return $this->db->get()->result();
    }
}
