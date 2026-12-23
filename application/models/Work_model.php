<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Work_model extends CI_Model {

    public function get_all($user_id, $status = null) {
        $this->db->group_start();
        $this->db->where('user_id', (int)$user_id);
        $this->db->or_where('is_shared', 1);
        $this->db->group_end();
        if ($status) $this->db->where('status', $status);
        $this->db->order_by('planned_end_date', 'ASC');
        $this->db->where('works.is_deleted', 0);
        return $this->db->get('works')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->group_start();
        $this->db->where('user_id', (int)$user_id);
        $this->db->or_where('is_shared', 1);
        $this->db->group_end();
        $this->db->where('works.is_deleted', 0);
        return $this->db->get('works')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('works', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $work = $this->get_one($id, $user_id);
        if (!$work) return;
        $this->db->where('id', (int)$id);
        $this->db->update('works', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('works', ['is_deleted' => 1]);
    }

    public function get_tasks($work_id, $user_id) {
        $work = $this->get_one($work_id, $user_id);
        if (!$work) return [];
        $this->db->where('work_id', (int)$work_id);
        $this->db->order_by('is_completed', 'ASC');
        $this->db->order_by('created_at', 'ASC');
        $this->db->where('work_tasks.is_deleted', 0);
        return $this->db->get('work_tasks')->result();
    }

    public function get_one_task($task_id, $user_id) {
        $this->db->select('work_tasks.*');
        $this->db->where('work_tasks.is_deleted', 0);
        $this->db->from('work_tasks');
        $this->db->join('works', 'works.id = work_tasks.work_id');
        $this->db->where('work_tasks.id', (int)$task_id);
        $this->db->group_start();
        $this->db->where('works.user_id', (int)$user_id);
        $this->db->or_where('works.is_shared', 1);
        $this->db->group_end();
        return $this->db->get()->row();
    }

    public function add_task($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('work_tasks', $data);
        return $this->db->insert_id();
    }

    public function toggle_task($task_id, $user_id) {
        $task = $this->get_one_task($task_id, $user_id);
        if (!$task) return;
        $new_val = $task->is_completed ? 0 : 1;
        $this->db->where('id', (int)$task_id);
        $this->db->update('work_tasks', [
            'is_completed' => $new_val,
            'kanban_status'=> $new_val ? 'done' : 'todo',
            'completed_at' => $new_val ? date('Y-m-d H:i:s') : null,
        ]);
    }

    /** Set task completed status directly (for Kanban AJAX) */
    public function set_task_status($task_id, $is_completed, $kanban_status, $user_id) {
        $task = $this->get_one_task($task_id, $user_id);
        if (!$task) return;
        $val = (int)(bool)$is_completed;
        $this->db->where('id', (int)$task_id);
        $this->db->update('work_tasks', [
            'is_completed' => $val,
            'kanban_status'=> $kanban_status,
            'completed_at' => $val ? date('Y-m-d H:i:s') : null,
        ]);
    }

    public function delete_task($task_id, $user_id) {
        $task = $this->get_one_task($task_id, $user_id);
        if (!$task) return;
        $this->db->where('id', (int)$task_id);
        $this->db->update('work_tasks', ['is_deleted' => 1]);
    }

    public function task_progress($work_id, $user_id) {
        $work = $this->get_one($work_id, $user_id);
        if (!$work) return ['total' => 0, 'completed' => 0, 'percent' => 0];
        $total     = $this->db->where('work_id', (int)$work_id)->where('is_deleted', 0)->count_all_results('work_tasks');
        $completed = $this->db->where('work_id', (int)$work_id)->where('is_deleted', 0)->where('is_completed', 1)->count_all_results('work_tasks');
        $percent   = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
        return compact('total', 'completed', 'percent');
    }

    public function get_nearest_deadline($user_id) {
        $this->db->group_start();
        $this->db->where('user_id', (int)$user_id);
        $this->db->or_where('is_shared', 1);
        $this->db->group_end();
        $this->db->where('status', 'ongoing');
        $this->db->where('planned_end_date IS NOT NULL', null, false);
        $this->db->order_by('planned_end_date', 'ASC');
        $this->db->limit(1);
        $this->db->where('works.is_deleted', 0);
        return $this->db->get('works')->row();
    }

    public function get_ongoing_with_deadline($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('status', 'ongoing');
        $this->db->where('planned_end_date IS NOT NULL', null, false);
        $this->db->order_by('planned_end_date', 'ASC');
        $this->db->where('works.is_deleted', 0);
        return $this->db->get('works')->result();
    }

    public function get_all_admin() {
        $this->db->select('works.*, users.email as user_email');
        $this->db->where('works.is_deleted', 0);
        $this->db->from('works');
        $this->db->join('users', 'users.id = works.user_id', 'left');
        $this->db->order_by('works.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
