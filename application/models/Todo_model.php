<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todo_model extends CI_Model {

    public function get_all($user_id, $filters = []) {
        // Own todos + shared todos
        $this->db->select('todos.*, w.title as work_title, u.email as shared_with_email');
        $this->db->where('todos.is_deleted', 0);
        $this->db->from('todos');
        $this->db->join('works w', 'w.id = todos.work_id', 'left');
        $this->db->join('users u', 'u.id = todos.shared_with', 'left');
        $this->db->group_start();
        $this->db->where('todos.user_id', (int)$user_id);
        $this->db->or_where('todos.shared_with', (int)$user_id);
        $this->db->group_end();

        if (isset($filters['is_completed']) && strlen($filters['is_completed']) > 0) {
            $this->db->where('todos.is_completed', (int)$filters['is_completed']);
        }

        if (!empty($filters['date_from'])) {
            $this->db->where('todos.due_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('todos.due_date <=', $filters['date_to']);
        }
        if (!empty($filters['work_id'])) {
            $this->db->where('todos.work_id', (int)$filters['work_id']);
        }

        $this->db->order_by('todos.is_completed', 'ASC');
        $this->db->order_by('todos.due_date', 'ASC');
        $res = $this->db->get()->result();
        log_message('error', 'Todo_model get_all query: ' . $this->db->last_query());
        return $res;
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->group_start();
        $this->db->where('user_id', (int)$user_id);
        $this->db->or_where('shared_with', (int)$user_id);
        $this->db->group_end();
        $this->db->where('todos.is_deleted', 0);
        return $this->db->get('todos')->row();
    }

    public function get_own($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('todos.is_deleted', 0);
        return $this->db->get('todos')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('todos', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('todos', $data);
    }

    public function toggle_complete($id, $user_id) {
        $todo = $this->get_one($id, $user_id);
        if (!$todo) return;
        $new_val = $todo->is_completed ? 0 : 1;
        $this->db->where('id', (int)$id);
        $this->db->update('todos', [
            'is_completed' => $new_val,
            'completed_at' => $new_val ? date('Y-m-d H:i:s') : null,
        ]);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->group_start();
        $this->db->where('user_id', (int)$user_id);
        $this->db->or_where('shared_with', (int)$user_id);
        $this->db->group_end();
        $this->db->update('todos', ['is_deleted' => 1]);
    }

    public function share($id, $user_id, $partner_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('todos', ['is_shared' => 1, 'shared_with' => (int)$partner_id]);
    }

    public function share_multiple($ids, $user_id, $partner_id) {
        foreach ($ids as $id) {
            $this->share($id, $user_id, $partner_id);
        }
    }

    public function get_all_admin() {
        $this->db->select('todos.*, users.email as user_email, w.title as work_title');
        $this->db->where('todos.is_deleted', 0);
        $this->db->from('todos');
        $this->db->join('users', 'users.id = todos.user_id', 'left');
        $this->db->join('works w', 'w.id = todos.work_id', 'left');
        $this->db->order_by('todos.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
