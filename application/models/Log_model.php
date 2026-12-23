<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_model extends CI_Model {

    public function record($data) {
        $insert = [
            'user_id'    => isset($data['user_id'])    ? $data['user_id']    : null,
            'action'     => isset($data['action'])     ? $data['action']     : null,
            'module'     => isset($data['module'])     ? $data['module']     : null,
            'record_id'  => isset($data['record_id'])  ? $data['record_id']  : null,
            'old_value'  => isset($data['old_value'])  ? $data['old_value']  : null,
            'new_value'  => isset($data['new_value'])  ? $data['new_value']  : null,
            'ip_address' => isset($data['ip_address']) ? $data['ip_address'] : $this->input->ip_address(),
            'severity'   => isset($data['severity'])   ? $data['severity']   : 'info',
            'url'        => isset($data['url'])        ? mb_substr($data['url'], 0, 500)        : mb_substr(current_url(), 0, 500),
            'user_agent' => isset($data['user_agent']) ? mb_substr($data['user_agent'], 0, 500) : mb_substr($this->input->user_agent(), 0, 500),
            'details'    => isset($data['details'])    ? $data['details']    : null,
        ];
        $this->db->insert('logs', $insert);
    }

    public function get_filtered($filters = [], $limit = 50, $offset = 0) {
        $this->_apply_filters($filters);
        $this->db->select('logs.*, users.email as user_email');
        $this->db->order_by('logs.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function get_filtered_count($filters = []) {
        $this->_apply_filters($filters);
        return $this->db->count_all_results();
    }

    private function _apply_filters($filters) {
        $this->db->from('logs');
        $this->db->join('users', 'users.id = logs.user_id', 'left');

        if (!empty($filters['date_from'])) {
            $this->db->where('logs.created_at >=', $filters['date_from'] . ' 00:00:00');
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('logs.created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        if (!empty($filters['user_id'])) {
            $this->db->where('logs.user_id', (int)$filters['user_id']);
        }
        if (!empty($filters['action'])) {
            $this->db->where('logs.action', $filters['action']);
        }
        if (!empty($filters['module'])) {
            $this->db->like('logs.module', $filters['module']);
        }
        if (!empty($filters['severity'])) {
            $this->db->where('logs.severity', $filters['severity']);
        }
    }

    public function get_all() {
        $this->db->select('logs.*, users.email as user_email');
        $this->db->from('logs');
        $this->db->join('users', 'users.id = logs.user_id', 'left');
        $this->db->order_by('logs.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
