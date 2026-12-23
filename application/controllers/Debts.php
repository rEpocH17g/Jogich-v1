<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Debts extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Debt_model', 'Category_model', 'Cashbox_model',
                            'Message_model', 'User_model', 'Contact_model']);
    }

    private function _view($view, $data = []) {
        $data['theme'] = $this->theme;
        $data['role']  = $this->role;
        $data['email'] = $this->session->userdata('email');
        $partner = $this->User_model->get_partner($this->role);
        $unread_data = $this->Message_model->get_unread_counts($this->user_id);
        $data['unread_count'] = $unread_data['total'];
        $this->load->view('panel/layout', array_merge($data, ['content_view' => $view]));
    }

    public function index() {
        $data['debts']      = $this->Debt_model->get_all($this->user_id);
        $data['totals']     = $this->Debt_model->monthly_totals($this->user_id);
        $data['categories'] = $this->Category_model->get_all($this->user_id);
        $data['cashboxes']  = $this->Cashbox_model->get_all($this->user_id);
        $data['contacts']   = $this->Contact_model->get_all($this->user_id);
        $data['title']      = 'Borç / Alacak';
        $this->_view('panel/debts/index', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $principal = (float)$this->input->post('principal', TRUE);
            $type = $this->input->post('type', TRUE);
            if ($principal <= 0 || !in_array($type, ['debt', 'receivable'], true)) {
                $this->session->set_flashdata('error', 'Geçerli bir tür ve sıfırdan büyük tutar girin.');
                redirect('debts/index');
                return;
            }
            $installment = (float)$this->input->post('monthly_installment', TRUE);
            if ($installment <= 0 || $installment > $principal) $installment = $principal;
            
            $due_date = $this->input->post('due_date', TRUE);
            if (empty($due_date)) {
                $due_date = date('Y-m-d', strtotime('+1 month'));
            }

            $reminder_days = $this->input->post('reminder_days');
            $reminder_days_str = is_array($reminder_days) ? implode(',', $reminder_days) : (is_string($reminder_days) ? $reminder_days : null);

            $insert = [
                'cashbox_id'          => $this->input->post('cashbox_id', TRUE)  ?: null,
                'category_id'         => $this->input->post('category_id', TRUE) ?: null,
                'contact_id'          => $this->input->post('contact_id', TRUE) ?: null,
                'type'                => $this->input->post('type', TRUE),
                'principal'           => $principal,
                'remaining_principal' => $principal,
                'currency'            => $this->input->post('currency', TRUE) ?: 'TRY',
                'exchange_rate'       => ($this->input->post('currency', TRUE) ?: 'TRY') === 'TRY' ? 1 : (float)($this->input->post('exchange_rate', TRUE) ?: 1),
                'interest_rate'       => (float)$this->input->post('interest_rate', TRUE),
                'monthly_installment' => $installment,
                'due_date'            => $due_date,
                'reminder_date'       => $this->input->post('reminder_date', TRUE) ?: null,
                'reminder_days'       => $reminder_days_str,
                'taken_at'            => $this->input->post('taken_at', TRUE) ?: null,
                'description'         => $this->input->post('description', TRUE),
            ];
            $id = $this->Debt_model->create($insert, $this->user_id);
            $this->log('CREATE', 'borclar', $id, null, $insert);
            $this->session->set_flashdata('success', 'Eklendi.');
            redirect('debts/index');
        }
        $data['debt']       = null;
        $data['categories'] = $this->Category_model->get_all($this->user_id);
        $data['cashboxes']  = $this->Cashbox_model->get_all($this->user_id);
        $data['contacts']   = $this->Contact_model->get_all($this->user_id);
        $data['title']      = 'Yeni Borç/Alacak';
        $this->_view('panel/debts/form', $data);
    }

    public function edit($id) {
        $debt = $this->Debt_model->get_one($id, $this->user_id);
        if (!$debt) redirect('debts/index');

        if ($this->input->post()) {
            $principal = (float)$this->input->post('principal', TRUE);
            $type = $this->input->post('type', TRUE);
            if ($principal <= 0 || !in_array($type, ['debt', 'receivable'], true)) {
                $this->session->set_flashdata('error', 'Geçerli bir tür ve sıfırdan büyük tutar girin.');
                redirect('debts/index');
                return;
            }
            $installment = (float)$this->input->post('monthly_installment', TRUE);
            if ($installment <= 0 || $installment > $principal) $installment = $principal;

            // Kalan boş bırakılırsa eski değer korunur; anaparayı aşamaz, eksi olamaz
            $rem_post = $this->input->post('remaining_principal', TRUE);
            $remaining = ($rem_post === '' || $rem_post === null) ? (float)$debt->remaining_principal : (float)$rem_post;
            $remaining = max(0, min($remaining, $principal));
            $is_closed = (int)(bool)$this->input->post('is_closed');
            if ($remaining <= 0) $is_closed = 1;
            $currency = $this->input->post('currency', TRUE) ?: 'TRY';

            $due_date = $this->input->post('due_date', TRUE);
            if (empty($due_date)) {
                $due_date = date('Y-m-d', strtotime('+1 month'));
            }

            $reminder_days = $this->input->post('reminder_days');
            $reminder_days_str = is_array($reminder_days) ? implode(',', $reminder_days) : (is_string($reminder_days) ? $reminder_days : null);

            $update = [
                'cashbox_id'          => $this->input->post('cashbox_id', TRUE)  ?: null,
                'category_id'         => $this->input->post('category_id', TRUE) ?: null,
                'contact_id'          => $this->input->post('contact_id', TRUE) ?: null,
                'type'                => $this->input->post('type', TRUE),
                'principal'           => $principal,
                'remaining_principal' => $remaining,
                'currency'            => $currency,
                'exchange_rate'       => $currency === 'TRY' ? 1 : (float)($this->input->post('exchange_rate', TRUE) ?: 1),
                'interest_rate'       => (float)$this->input->post('interest_rate', TRUE),
                'monthly_installment' => $installment,
                'due_date'            => $due_date,
                'reminder_date'       => $this->input->post('reminder_date', TRUE) ?: null,
                'reminder_days'       => $reminder_days_str,
                'taken_at'            => $this->input->post('taken_at', TRUE) ?: null,
                'is_closed'           => $is_closed,
                'description'         => $this->input->post('description', TRUE),
            ];
            $this->Debt_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'borclar', $id, (array)$debt, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
            redirect('debts/index');
        }
        $data['debt']       = $debt;
        $data['payments']   = $this->Debt_model->get_payments($id, $this->user_id);
        $data['categories'] = $this->Category_model->get_all($this->user_id);
        $data['cashboxes']  = $this->Cashbox_model->get_all($this->user_id);
        $data['contacts']   = $this->Contact_model->get_all($this->user_id);
        $data['title']      = 'Borç/Alacak Düzenle';
        $this->_view('panel/debts/form', $data);
    }

    public function delete($id) {
        $d = $this->Debt_model->get_one($id, $this->user_id);
        if ($d) {
            $this->Debt_model->delete($id, $this->user_id);
            $this->log('DELETE', 'borclar', $id, (array)$d, null);
        }
        $this->session->set_flashdata('success', 'Silindi.');
        redirect('debts/index');
    }

    public function add_payment($debt_id) {
        $debt = $this->Debt_model->get_one($debt_id, $this->user_id);
        if (!$debt) redirect('debts/index');
        $amount = (float)$this->input->post('payment_amount', TRUE);
        if ($amount <= 0) {
            $this->session->set_flashdata('error', 'Ödeme tutarı sıfırdan büyük olmalı.');
            redirect('debts/index');
            return;
        }
        $payment = [
            'debt_id'        => (int)$debt_id,
            'payment_amount' => $amount,
            'payment_date'   => $this->input->post('payment_date', TRUE) ?: date('Y-m-d'),
            'note'           => $this->input->post('note', TRUE),
        ];
        $pid = $this->Debt_model->add_payment($payment, $this->user_id);
        $this->log('CREATE', 'borc_odemeleri', $pid, null, $payment);
        $this->session->set_flashdata('success', 'Ödeme eklendi.');
        redirect('debts/index');
    }

    // --- Contacts ---
    public function contacts() {
        $data['contacts'] = $this->Contact_model->get_all($this->user_id);
        $data['title']    = 'Kişiler / Firmalar';
        $this->_view('panel/debts/contacts', $data);
    }

    public function create_contact() {
        if ($this->input->post()) {
            $insert = [
                'type'    => $this->input->post('type', TRUE) ?: 'person',
                'name'    => $this->input->post('name', TRUE),
                'phone'   => $this->input->post('phone', TRUE),
                'email'   => $this->input->post('email', TRUE),
                'address' => $this->input->post('address', TRUE),
                'tax_id'  => $this->input->post('tax_id', TRUE),
                'iban'    => $this->input->post('iban', TRUE)
            ];
            $id = $this->Contact_model->create($insert, $this->user_id);
            $this->log('CREATE', 'contacts', $id, null, $insert);
            $this->session->set_flashdata('success', 'Kişi/Firma eklendi.');
        }
        redirect('debts/contacts');
    }

    public function edit_contact($id) {
        if ($this->input->post()) {
            $update = [
                'type'    => $this->input->post('type', TRUE) ?: 'person',
                'name'    => $this->input->post('name', TRUE),
                'phone'   => $this->input->post('phone', TRUE),
                'email'   => $this->input->post('email', TRUE),
                'address' => $this->input->post('address', TRUE),
                'tax_id'  => $this->input->post('tax_id', TRUE),
                'iban'    => $this->input->post('iban', TRUE)
            ];
            $this->Contact_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'contacts', $id, null, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
        }
        redirect('debts/contacts');
    }

    public function delete_contact($id) {
        $c = $this->Contact_model->get_one($id, $this->user_id);
        if ($c) {
            $this->Contact_model->delete($id, $this->user_id);
            $this->log('DELETE', 'contacts', $id, (array)$c, null);
        }
        $this->session->set_flashdata('success', 'Kişi/Firma silindi.');
        redirect('debts/contacts');
    }
}
