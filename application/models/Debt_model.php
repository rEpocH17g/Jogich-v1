<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Debt_model extends CI_Model {

    public function get_all($user_id, $type = null) {
        $this->db->select('debts.*, c.name as category_name, cb.name as cashbox_name, ct.name as contact_name, ct.type as contact_type, ru.email as related_user_email');
        $this->db->where('debts.is_deleted', 0);
        $this->db->from('debts');
        $this->db->join('categories c', 'c.id = debts.category_id', 'left');
        $this->db->join('cashboxes cb', 'cb.id = debts.cashbox_id', 'left');
        $this->db->join('contacts ct', 'ct.id = debts.contact_id', 'left');
        $this->db->join('users ru', 'ru.id = debts.related_user_id', 'left');
        $this->db->where('debts.user_id', (int)$user_id);
        if ($type) $this->db->where('debts.type', $type);
        $this->db->order_by('debts.due_date', 'ASC');
        return $this->db->get()->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('debts.is_deleted', 0);
        return $this->db->get('debts')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        if (!isset($data['remaining_principal'])) {
            $data['remaining_principal'] = $data['principal'];
        }
        $this->db->insert('debts', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('debts', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('debts', ['is_deleted' => 1]);
    }

    public function get_payments($debt_id, $user_id) {
        // Verify ownership
        $debt = $this->get_one($debt_id, $user_id);
        if (!$debt) return [];
        $this->db->where('debt_id', (int)$debt_id);
        $this->db->order_by('payment_date', 'DESC');
        $this->db->where('debt_payments.is_deleted', 0);
        return $this->db->get('debt_payments')->result();
    }

    public function add_payment($data, $user_id) {
        $debt = $this->get_one($data['debt_id'], $user_id);
        if (!$debt) return false;

        $amount = (float)$data['payment_amount'];
        // Kalanın üzerinde ödeme girilirse kalan eksiye düşmesin
        if ($amount > (float)$debt->remaining_principal) {
            $amount = (float)$debt->remaining_principal;
        }
        $data['payment_amount'] = $amount;
        $data['user_id'] = (int)$user_id;
        $this->db->insert('debt_payments', $data);
        $payment_id = $this->db->insert_id();

        $this->_apply_payment($debt->id, $user_id, $amount);

        // Ortak harcamadan doğan senkron kayıtta karşı tarafın kaydını da güncelle
        if (!empty($debt->transaction_id) && !empty($debt->related_user_id)) {
            $counter = $this->db->where('transaction_id', (int)$debt->transaction_id)
                                ->where('user_id', (int)$debt->related_user_id)
                                ->where('related_user_id', (int)$user_id)
                                ->where('is_deleted', 0)
                                ->get('debts')->row();
            if ($counter) {
                $this->_apply_payment($counter->id, $counter->user_id, $amount);
            }
        }
        return $payment_id;
    }

    private function _apply_payment($debt_id, $user_id, $amount) {
        $this->db->where('id', (int)$debt_id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->set('remaining_principal', 'GREATEST(remaining_principal - ' . (float)$amount . ', 0)', FALSE);
        $this->db->update('debts');
        // Kalan sıfırlandıysa otomatik kapat
        $this->db->where('id', (int)$debt_id);
        $this->db->where('remaining_principal <=', 0);
        $this->db->update('debts', ['is_closed' => 1]);
    }

    /** Ortak harcama işlemi silinince ondan doğan borç/alacakları da sil */
    public function delete_by_transaction($transaction_id) {
        $this->db->where('transaction_id', (int)$transaction_id);
        $this->db->update('debts', ['is_deleted' => 1]);
    }

    public function create_synced_debt($creditor_id, $debtor_id, $amount, $currency, $description, $transaction_date, $transaction_id, $exchange_rate = 1) {
        $due_date = date('Y-m-d', strtotime('+1 month', strtotime($transaction_date)));
        
        $common_data = [
            'transaction_id'      => $transaction_id,
            'principal'           => $amount,
            'remaining_principal' => $amount,
            'monthly_installment' => $amount,
            'currency'            => $currency,
            'exchange_rate'       => $exchange_rate ?: 1,
            'description'         => $description,
            'due_date'            => $due_date,
            'taken_at'            => $transaction_date
        ];

        // 1. Create Receivable for Creditor
        $data_creditor = array_merge($common_data, [
            'user_id'         => (int)$creditor_id,
            'related_user_id' => (int)$debtor_id,
            'type'            => 'receivable'
        ]);
        $this->db->insert('debts', $data_creditor);
        $receivable_id = $this->db->insert_id();

        // 2. Create Debt for Debtor
        $data_debtor = array_merge($common_data, [
            'user_id'         => (int)$debtor_id,
            'related_user_id' => (int)$creditor_id,
            'type'            => 'debt'
        ]);
        $this->db->insert('debts', $data_debtor);
        $debt_id = $this->db->insert_id();

        return ['receivable_id' => $receivable_id, 'debt_id' => $debt_id];
    }

    public function monthly_totals($user_id) {
        $year  = date('Y');
        $month = date('m');
        $row = $this->db->query(
            "SELECT
                SUM(CASE WHEN type='debt' AND is_closed=0 THEN (remaining_principal * COALESCE(NULLIF(exchange_rate,0),1)) ELSE 0 END) as total_active_debt,
                SUM(CASE WHEN type='receivable' AND is_closed=0 THEN (remaining_principal * COALESCE(NULLIF(exchange_rate,0),1)) ELSE 0 END) as total_receivable,
                SUM(CASE WHEN type='debt' AND is_closed=0 AND due_date <= LAST_DAY(CURDATE()) THEN (LEAST(monthly_installment, remaining_principal) * COALESCE(NULLIF(exchange_rate,0),1)) ELSE 0 END) as this_month_debt
            FROM debts WHERE user_id=? AND is_deleted=0",
            [(int)$user_id]
        )->row();
        return $row;
    }

    public function get_all_admin() {
        $this->db->select('debts.*, users.email as user_email, ct.name as contact_name');
        $this->db->where('debts.is_deleted', 0);
        $this->db->from('debts');
        $this->db->join('users', 'users.id = debts.user_id', 'left');
        $this->db->join('contacts ct', 'ct.id = debts.contact_id', 'left');
        $this->db->order_by('debts.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
