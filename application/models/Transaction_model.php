<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_model extends CI_Model {

    public function get_all($user_id, $filters = []) {
        $this->db->select('transactions.*, c.name as category_name, cb.name as cashbox_name, tcb.name as to_cashbox_name, w.title as work_title');
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('categories c', 'c.id = transactions.category_id', 'left');
        $this->db->join('cashboxes cb', 'cb.id = transactions.cashbox_id', 'left');
        $this->db->join('cashboxes tcb', 'tcb.id = transactions.to_cashbox_id', 'left');
        $this->db->join('works w', 'w.id = transactions.work_id', 'left');
        $this->db->group_start();
        $this->db->where('transactions.user_id', (int)$user_id);
        $this->db->or_where("transactions.to_cashbox_id IN (SELECT id FROM cashboxes WHERE user_id = " . (int)$user_id . ")", NULL, FALSE);
        $this->db->group_end();

        if (!empty($filters['type']))       $this->db->where('transactions.type', $filters['type']);
        if (!empty($filters['cashbox_id'])) {
            $this->db->group_start();
            $this->db->where('transactions.cashbox_id', (int)$filters['cashbox_id']);
            $this->db->or_where('transactions.to_cashbox_id', (int)$filters['cashbox_id']);
            $this->db->group_end();
        }
        if (!empty($filters['category_id']))$this->db->where('transactions.category_id', (int)$filters['category_id']);
        if (!empty($filters['currency']))   $this->db->where('transactions.currency', $filters['currency']);
        if (!empty($filters['date_from']))  $this->db->where('transactions.transaction_date >=', $filters['date_from']);
        if (!empty($filters['date_to']))    $this->db->where('transactions.transaction_date <=', $filters['date_to']);

        $this->db->order_by('transactions.transaction_date', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_cashbox($user_id, $cashbox_id) {
        // Kasa yetkisi kontrol ediliyor
        $this->db->where('id', (int)$cashbox_id);
        $this->db->where('cashboxes.is_deleted', 0);
        $cb = $this->db->get('cashboxes')->row();
        if (!$cb) return [];
        if ($cb->user_id != $user_id && !($cb->is_shared && $cb->shared_with_user_id == $user_id)) {
            return [];
        }

        $this->db->select('transactions.*, c.name as category_name, cb.name as cashbox_name, tcb.name as to_cashbox_name, w.title as work_title');
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('categories c', 'c.id = transactions.category_id', 'left');
        $this->db->join('cashboxes cb', 'cb.id = transactions.cashbox_id', 'left');
        $this->db->join('cashboxes tcb', 'tcb.id = transactions.to_cashbox_id', 'left');
        $this->db->join('works w', 'w.id = transactions.work_id', 'left');
        
        $this->db->group_start();
        $this->db->where('transactions.cashbox_id', (int)$cashbox_id);
        $this->db->or_where('transactions.to_cashbox_id', (int)$cashbox_id);
        $this->db->group_end();
        
        $this->db->order_by('transactions.transaction_date', 'DESC');
        return $this->db->get()->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('transactions.is_deleted', 0);
        return $this->db->get('transactions')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        if (!empty($data['amount']) && !empty($data['exchange_rate'])) {
            $data['amount_try'] = round($data['amount'] * $data['exchange_rate'], 2);
        }
        $this->db->insert('transactions', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        if (!empty($data['amount']) && !empty($data['exchange_rate'])) {
            $data['amount_try'] = round($data['amount'] * $data['exchange_rate'], 2);
        }
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('transactions', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('transactions', ['is_deleted' => 1]);
    }

    public function monthly_summary($user_id, $year = null, $month = null) {
        $year  = $year  ?: date('Y');
        $month = $month ?: date('m');
        $this->db->select("SUM(CASE 
                WHEN type='income' AND transactions.user_id = ".(int)$user_id." THEN COALESCE(personal_amount, amount_try) 
                WHEN type='transfer' AND cb_to.user_id = ".(int)$user_id." AND (cb_from.user_id != ".(int)$user_id." OR cb_from.user_id IS NULL) THEN amount_try
                ELSE 0 END) as total_income,
            SUM(CASE 
                WHEN type='expense' AND transactions.user_id = ".(int)$user_id." THEN COALESCE(personal_amount, amount_try) 
                WHEN type='transfer' AND cb_from.user_id = ".(int)$user_id." AND (cb_to.user_id != ".(int)$user_id." OR cb_to.user_id IS NULL) THEN amount_try
                ELSE 0 END) as total_expense");
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('cashboxes cb_to', 'transactions.to_cashbox_id = cb_to.id', 'left');
        $this->db->join('cashboxes cb_from', 'transactions.cashbox_id = cb_from.id', 'left');
        
        $this->db->group_start();
        $this->db->where('transactions.user_id', (int)$user_id);
        $this->db->or_where('cb_to.user_id', (int)$user_id);
        $this->db->group_end();
        
        $this->db->where('YEAR(transaction_date)', $year);
        $this->db->where('MONTH(transaction_date)', $month);
        return $this->db->get()->row();
    }

    /**
     * Kullanıcının kasalarında fiilen duran toplam para (TL karşılığı).
     * Ortak harcamalarda kasadan çıkan TAM tutar düşülür (karşı tarafın payı alacak olarak Borç/Alacak'ta durur).
     */
    public function total_balance($user_id) {
        $this->db->select("SUM(CASE 
                WHEN type='income' AND transactions.user_id = ".(int)$user_id." THEN amount_try 
                WHEN type='transfer' AND cb_to.user_id = ".(int)$user_id." AND (cb_from.user_id != ".(int)$user_id." OR cb_from.user_id IS NULL) THEN amount_try
                ELSE 0 END) as total_income,
            SUM(CASE 
                WHEN type='expense' AND transactions.user_id = ".(int)$user_id." THEN amount_try 
                WHEN type='transfer' AND cb_from.user_id = ".(int)$user_id." AND (cb_to.user_id != ".(int)$user_id." OR cb_to.user_id IS NULL) THEN amount_try
                ELSE 0 END) as total_expense");
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('cashboxes cb_to', 'transactions.to_cashbox_id = cb_to.id', 'left');
        $this->db->join('cashboxes cb_from', 'transactions.cashbox_id = cb_from.id', 'left');
        
        $this->db->group_start();
        $this->db->where('transactions.user_id', (int)$user_id);
        $this->db->or_where('cb_to.user_id', (int)$user_id);
        $this->db->group_end();
        
        $row = $this->db->get()->row();
        if ($row) {
            return (float)$row->total_income - (float)$row->total_expense;
        }
        return 0;
    }


    public function daily_chart($user_id, $year = null, $month = null) {
        $year  = $year  ?: date('Y');
        $month = $month ?: date('m');
        $this->db->select("DAY(transaction_date) as day,
            SUM(CASE 
                WHEN type='income' AND transactions.user_id = ".(int)$user_id." THEN COALESCE(personal_amount, amount_try) 
                WHEN type='transfer' AND cb_to.user_id = ".(int)$user_id." AND (cb_from.user_id != ".(int)$user_id." OR cb_from.user_id IS NULL) THEN amount_try
                ELSE 0 END) as income,
            SUM(CASE 
                WHEN type='expense' AND transactions.user_id = ".(int)$user_id." THEN COALESCE(personal_amount, amount_try) 
                WHEN type='transfer' AND cb_from.user_id = ".(int)$user_id." AND (cb_to.user_id != ".(int)$user_id." OR cb_to.user_id IS NULL) THEN amount_try
                ELSE 0 END) as expense");
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('cashboxes cb_to', 'transactions.to_cashbox_id = cb_to.id', 'left');
        $this->db->join('cashboxes cb_from', 'transactions.cashbox_id = cb_from.id', 'left');
        
        $this->db->group_start();
        $this->db->where('transactions.user_id', (int)$user_id);
        $this->db->or_where('cb_to.user_id', (int)$user_id);
        $this->db->group_end();
        
        $this->db->where('YEAR(transaction_date)', $year);
        $this->db->where('MONTH(transaction_date)', $month);
        $this->db->group_by('DAY(transaction_date)');
        $this->db->order_by('day', 'ASC');
        return $this->db->get()->result();
    }

    public function cashbox_daily_chart($user_id, $cashbox_id, $year = null, $month = null) {
        $year  = $year  ?: date('Y');
        $month = $month ?: date('m');
        $cashbox_id = (int)$cashbox_id;
        
        // Kasa grafiği kasanın kendi para biriminde (bakiye hesabıyla tutarlı) çizilir
        $cb_row = $this->db->select('currency')->where('id', $cashbox_id)->get('cashboxes')->row();
        $cb_cur = $this->db->escape($cb_row ? $cb_row->currency : 'TRY');
        $native = "(CASE WHEN currency = $cb_cur THEN amount WHEN $cb_cur = 'TRY' THEN amount_try ELSE amount END)";

        $this->db->select("DAY(transaction_date) as day,
            SUM(CASE 
                WHEN type='income' AND cashbox_id = $cashbox_id THEN $native 
                WHEN type='transfer' AND to_cashbox_id = $cashbox_id THEN COALESCE(to_amount, amount)
                ELSE 0 END) as income,
            SUM(CASE 
                WHEN type='expense' AND cashbox_id = $cashbox_id THEN $native 
                WHEN type='transfer' AND cashbox_id = $cashbox_id THEN amount
                ELSE 0 END) as expense", FALSE);
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        
        $this->db->group_start();
        $this->db->where('cashbox_id', $cashbox_id);
        $this->db->or_where('to_cashbox_id', $cashbox_id);
        $this->db->group_end();
        
        $this->db->where('YEAR(transaction_date)', $year);
        $this->db->where('MONTH(transaction_date)', $month);
        $this->db->group_by('DAY(transaction_date)');
        $this->db->order_by('day', 'ASC');
        return $this->db->get()->result();
    }

    public function category_chart($user_id, $type = 'expense', $year = null, $month = null) {
        $year  = $year  ?: date('Y');
        $month = $month ?: date('m');
        $this->db->select('categories.name, SUM(COALESCE(transactions.personal_amount, transactions.amount_try)) as total');
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('categories', 'categories.id = transactions.category_id', 'left');
        $this->db->where('transactions.user_id', (int)$user_id);
        $this->db->where('transactions.type', $type);
        $this->db->where('YEAR(transaction_date)', $year);
        $this->db->where('MONTH(transaction_date)', $month);
        $this->db->group_by('transactions.category_id');
        return $this->db->get()->result();
    }

    public function realized_income($user_id, $start_date, $end_date) {
        $this->db->select('SUM(COALESCE(personal_amount, amount_try)) as total');
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('type', 'income');
        $this->db->where('transaction_date >=', $start_date);
        $this->db->where('transaction_date <=', $end_date);
        $row = $this->db->get()->row();
        return $row ? (float)$row->total : 0;
    }

    public function get_all_admin($filters = []) {
        $this->db->select('transactions.*, users.email as user_email, c.name as category_name, cb.name as cashbox_name, w.title as work_title');
        $this->db->where('transactions.is_deleted', 0);
        $this->db->from('transactions');
        $this->db->join('users', 'users.id = transactions.user_id', 'left');
        $this->db->join('categories c', 'c.id = transactions.category_id', 'left');
        $this->db->join('cashboxes cb', 'cb.id = transactions.cashbox_id', 'left');
        $this->db->join('works w', 'w.id = transactions.work_id', 'left');
        $this->db->order_by('transactions.transaction_date', 'DESC');
        return $this->db->get()->result();
    }
}
