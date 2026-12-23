<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shopping_model extends CI_Model {

    public function get_lists($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->where('shopping_lists.is_deleted', 0);
        return $this->db->get('shopping_lists')->result();
    }

    public function get_list($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('shopping_lists.is_deleted', 0);
        return $this->db->get('shopping_lists')->row();
    }

    public function create_list($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('shopping_lists', $data);
        return $this->db->insert_id();
    }

    public function delete_list($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('shopping_lists', ['is_deleted' => 1]);
    }

    public function get_items($list_id, $user_id) {
        // Ensure list belongs to user
        $list = $this->get_list($list_id, $user_id);
        if (!$list) return [];
        $this->db->where('list_id', (int)$list_id);
        $this->db->order_by('is_purchased', 'ASC');
        $this->db->order_by('created_at', 'ASC');
        $this->db->where('shopping_items.is_deleted', 0);
        return $this->db->get('shopping_items')->result();
    }

    public function add_item($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('shopping_items', $data);
        return $this->db->insert_id();
    }

    public function toggle_purchased($item_id, $user_id) {
        $item = $this->db->get_where('shopping_items', ['id' => (int)$item_id, 'user_id' => (int)$user_id])->row();
        if (!$item) return;
        $new_val = $item->is_purchased ? 0 : 1;
        $this->db->where('id', (int)$item_id);
        $this->db->update('shopping_items', [
            'is_purchased' => $new_val,
            'purchased_at' => $new_val ? date('Y-m-d H:i:s') : null,
        ]);
    }

    public function delete_item($item_id, $user_id) {
        $this->db->where('id', (int)$item_id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('shopping_items', ['is_deleted' => 1]);
    }

    public function get_all_admin() {
        $this->db->select('shopping_lists.*, users.email as user_email');
        $this->db->where('shopping_lists.is_deleted', 0);
        $this->db->from('shopping_lists');
        $this->db->join('users', 'users.id = shopping_lists.user_id', 'left');
        return $this->db->get()->result();
    }
}
