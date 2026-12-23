<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashbox_model extends CI_Model {

    public function get_all($user_id) {
        $this->db->group_start();
        $this->db->where('user_id', (int)$user_id);
        $this->db->or_group_start();
        $this->db->where('is_shared', 1);
        $this->db->where('shared_with_user_id', (int)$user_id);
        $this->db->group_end();
        $this->db->group_end();
        $this->db->where('cashboxes.is_deleted', 0);
        return $this->db->get('cashboxes')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->group_start();
        $this->db->where('user_id', (int)$user_id);
        $this->db->or_group_start();
        $this->db->where('is_shared', 1);
        $this->db->where('shared_with_user_id', (int)$user_id);
        $this->db->group_end();
        $this->db->group_end();
        $this->db->where('cashboxes.is_deleted', 0);
        return $this->db->get('cashboxes')->row();
    }

    public function get_all_with_balances($user_id) {
        $cashboxes = $this->get_all($user_id);
        if (empty($cashboxes)) return [];

        $ids = array_map(function($c) { return $c->id; }, $cashboxes);

        // Outgoings & standard incomings
        // İşlem dövizi kasa dövizinden farklıysa ve kasa TL ise TL karşılığı (amount_try) kullanılır
        $native = "(CASE WHEN transactions.currency = cbx.currency THEN transactions.amount
                         WHEN cbx.currency = 'TRY' THEN transactions.amount_try
                         ELSE transactions.amount END)";
        $this->db->select("transactions.cashbox_id, 
                           SUM(CASE WHEN transactions.type='income' THEN $native ELSE 0 END) as income,
                           SUM(CASE WHEN transactions.type='expense' THEN $native ELSE 0 END) as expense,
                           SUM(CASE WHEN transactions.type='transfer' THEN transactions.amount ELSE 0 END) as transfer_out", FALSE);
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('cashboxes cbx', 'cbx.id = transactions.cashbox_id', 'left');
        $this->db->where_in('transactions.cashbox_id', $ids);
        $this->db->group_by('transactions.cashbox_id');
        $out = $this->db->get()->result();
        $cb_out = [];
        foreach ($out as $r) {
            $cb_out[$r->cashbox_id] = $r;
        }

        // Incoming transfers
        $this->db->select("to_cashbox_id, SUM(COALESCE(to_amount, amount)) as transfer_in");
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->where('type', 'transfer');
        $this->db->where_in('to_cashbox_id', $ids);
        $this->db->group_by('to_cashbox_id');
        $in = $this->db->get()->result();
        $cb_in = [];
        foreach ($in as $r) {
            $cb_in[$r->to_cashbox_id] = $r;
        }

        foreach ($cashboxes as &$cb) {
            $inc = $cb_out[$cb->id]->income ?? 0;
            $exp = $cb_out[$cb->id]->expense ?? 0;
            $tout = $cb_out[$cb->id]->transfer_out ?? 0;
            $tin = $cb_in[$cb->id]->transfer_in ?? 0;
            $cb->balance = $inc + $tin - $exp - $tout;
        }
        return $cashboxes;
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('cashboxes', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('cashboxes', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('cashboxes', ['is_deleted' => 1]);
    }

    public function get_all_admin() {
        $this->db->select('cashboxes.*, users.email as user_email');
        $this->db->where('cashboxes.is_deleted', 0);
        $this->db->from('cashboxes');
        $this->db->join('users', 'users.id = cashboxes.user_id', 'left');
        return $this->db->get()->result();
    }
}
