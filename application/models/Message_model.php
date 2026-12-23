<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Message_model extends CI_Model {

    // Gets or creates a conversation ID between two users
    public function get_conversation_id($user1_id, $user2_id) {
        $u1 = min($user1_id, $user2_id);
        $u2 = max($user1_id, $user2_id);
        
        $this->db->where('user1_id', (int)$u1);
        $this->db->where('user2_id', (int)$u2);
        $this->db->where('conversations.is_deleted', 0);
        $conv = $this->db->get('conversations')->row();
        
        if ($conv) {
            return $conv->id;
        } else {
            $this->db->insert('conversations', ['user1_id' => $u1, 'user2_id' => $u2]);
            return $this->db->insert_id();
        }
    }

    public function get_messages($conv_id) {
        $this->db->select('messages.*, s.email as sender_email, s.role as sender_role');
        $this->db->where('messages.is_deleted', 0);
        $this->db->from('messages');
        $this->db->join('users s', 's.id = messages.sender_id', 'left');
        $this->db->where('conversation_id', (int)$conv_id);
        $this->db->order_by('messages.created_at', 'ASC');
        return $this->db->get()->result();
    }

    public function get_since($conv_id, $last_id) {
        $this->db->select('messages.*, s.email as sender_email, s.role as sender_role');
        $this->db->where('messages.is_deleted', 0);
        $this->db->from('messages');
        $this->db->join('users s', 's.id = messages.sender_id', 'left');
        $this->db->where('conversation_id', (int)$conv_id);
        $this->db->where('messages.id >', (int)$last_id);
        $this->db->order_by('messages.created_at', 'ASC');
        return $this->db->get()->result();
    }

    public function send($data) {
        $this->db->insert('messages', $data);
        $insert_id = $this->db->insert_id();
        
        // Update conversation timestamp
        $this->db->where('id', $data['conversation_id']);
        $this->db->update('conversations', ['updated_at' => date('Y-m-d H:i:s')]);
        
        return $insert_id;
    }

    public function mark_read($conv_id, $receiver_id) {
        // Only mark read for messages sent BY the other person
        $this->db->where('conversation_id', (int)$conv_id);
        $this->db->where('sender_id !=', (int)$receiver_id);
        $this->db->where('is_read', 0);
        $this->db->update('messages', ['is_read' => 1]);
    }

    public function get_unread_counts($user_id) {
        // Get count of unread messages for this user grouped by conversation_id
        $this->db->select('conversation_id, COUNT(*) as unread');
        $this->db->where('messages.is_deleted', 0);
        $this->db->from('messages');
        $this->db->where('sender_id !=', (int)$user_id);
        $this->db->where('is_read', 0);
        // Only count messages in conversations this user belongs to
        $this->db->join('conversations c', 'c.id = messages.conversation_id');
        $this->db->group_start();
        $this->db->where('c.user1_id', (int)$user_id);
        $this->db->or_where('c.user2_id', (int)$user_id);
        $this->db->group_end();
        $this->db->group_by('conversation_id');
        
        $results = $this->db->get()->result();
        $counts = [];
        $total = 0;
        foreach($results as $r) {
            $counts[$r->conversation_id] = $r->unread;
            $total += $r->unread;
        }
        return ['total' => $total, 'by_conv' => $counts];
    }

    public function get_all_conversations() {
        $this->db->select('c.*, u1.email as u1_email, u2.email as u2_email');
        $this->db->where('c.is_deleted', 0);
        $this->db->from('conversations c');
        $this->db->join('users u1', 'u1.id = c.user1_id', 'left');
        $this->db->join('users u2', 'u2.id = c.user2_id', 'left');
        $this->db->order_by('c.updated_at', 'DESC');
        return $this->db->get()->result();
    }
}
