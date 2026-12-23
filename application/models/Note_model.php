<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Note_model extends CI_Model {

    public function get_tree($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('is_deleted', 0);
        $this->db->order_by('is_pinned', 'DESC');
        $this->db->order_by('updated_at', 'DESC');
        $this->db->where('notes.is_deleted', 0);
        $all_notes = $this->db->get('notes')->result();
        
        $tree = [];
        $indexed = [];
        
        foreach ($all_notes as $n) {
            $n->children = [];
            $indexed[$n->id] = $n;
        }
        
        foreach ($all_notes as $n) {
            if ($n->parent_id && isset($indexed[$n->parent_id])) {
                $indexed[$n->parent_id]->children[] = $n;
            } else {
                $tree[] = $n;
            }
        }
        
        return $tree;
    }

    public function get_all($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('is_deleted', 0);
        $this->db->order_by('is_pinned', 'DESC');
        $this->db->order_by('updated_at', 'DESC');
        $this->db->where('notes.is_deleted', 0);
        return $this->db->get('notes')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('is_deleted', 0);
        $this->db->where('notes.is_deleted', 0);
        return $this->db->get('notes')->row();
    }

    public function create($data) {
        $this->db->insert('notes', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        return $this->db->update('notes', $data);
    }

    public function soft_delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        return $this->db->update('notes', ['is_deleted' => 1]);
    }

    public function restore($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        return $this->db->update('notes', ['is_deleted' => 0]);
    }
    
    public function delete_permanent($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        return $this->db->update('notes', ['is_deleted' => 1]);
    }

    public function get_trashed($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('is_deleted', 1);
        $this->db->order_by('updated_at', 'DESC');
        $this->db->where('notes.is_deleted', 0);
        return $this->db->get('notes')->result();
    }

    public function toggle_pin($id, $user_id) {
        $note = $this->get_one($id, $user_id);
        if (!$note) return false;
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        return $this->db->update('notes', ['is_pinned' => $note->is_pinned ? 0 : 1]);
    }

    public function save_history($note_id, $user_id, $content) {
        return $this->db->insert('note_history', [
            'note_id' => $note_id,
            'user_id' => $user_id,
            'content' => $content
        ]);
    }

    public function get_history($note_id, $user_id) {
        $this->db->where('note_id', (int)$note_id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->where('note_history.is_deleted', 0);
        return $this->db->get('note_history')->result();
    }

    public function get_all_admin() {
        $this->db->select('notes.*, users.email as user_email');
        $this->db->where('notes.is_deleted', 0);
        $this->db->from('notes');
        $this->db->join('users', 'users.id = notes.user_id', 'left');
        $this->db->order_by('notes.updated_at', 'DESC');
        return $this->db->get()->result();
    }
}
