<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Panel extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model([
            'Work_model', 'Todo_model', 'Transaction_model', 'Debt_model',
            'Tracker_model', 'Message_model', 'User_model',
        ]);
    }

    private function _view($view, $data = []) {
        $data['theme'] = $this->theme;
        $data['role']  = $this->role;
        $data['email'] = $this->session->userdata('email');
        $unread_data = $this->Message_model->get_unread_counts($this->user_id);
        $data['unread_count'] = $unread_data['total'];
        $this->load->view('panel/layout', array_merge($data, ['content_view' => $view]));
    }

    public function dashboard() {
        $data['title'] = 'Dashboard';

        // ── Finans ──
        $summary = $this->Transaction_model->monthly_summary($this->user_id);
        $data['monthly_income']  = $summary ? (float)$summary->total_income  : 0;
        $data['monthly_expense'] = $summary ? (float)$summary->total_expense : 0;
        $data['net']             = $data['monthly_income'] - $data['monthly_expense'];
        $data['total_balance']   = $this->Transaction_model->total_balance($this->user_id);

        // Oranlar
        $data['profit_ratio']  = $data['monthly_income'] > 0
            ? round(($data['net'] / $data['monthly_income']) * 100, 1)
            : 0;
        $data['expense_ratio'] = $data['monthly_income'] > 0
            ? round(($data['monthly_expense'] / $data['monthly_income']) * 100, 1)
            : 0;

        // ── Borç/Alacak ──
        $debt_totals = $this->Debt_model->monthly_totals($this->user_id);
        $data['debt_totals']       = $debt_totals;
        $data['this_month_debt']   = isset($debt_totals->this_month_debt) ? (float)$debt_totals->this_month_debt : 0;
        $data['total_active_debt'] = isset($debt_totals->total_active_debt) ? (float)$debt_totals->total_active_debt : 0;
        $data['total_receivable']  = isset($debt_totals->total_receivable) ? (float)$debt_totals->total_receivable : 0;

        $total_debt_recv = $data['total_active_debt'] + $data['total_receivable'];
        $data['debt_ratio']       = $total_debt_recv > 0 ? round(($data['total_active_debt'] / $total_debt_recv) * 100, 1) : 0;
        $data['receivable_ratio'] = $total_debt_recv > 0 ? round(($data['total_receivable'] / $total_debt_recv) * 100, 1) : 0;

        // ── Projeler & Deadline ──
        $ongoing_works = $this->Work_model->get_ongoing_with_deadline($this->user_id);
        $data['ongoing_works'] = $ongoing_works;

        $nearest = $this->Work_model->get_nearest_deadline($this->user_id);
        $data['nearest_work'] = $nearest;
        $data['progress'] = $nearest ? $this->Work_model->task_progress($nearest->id, $this->user_id) : null;

        // ── Takip (Expiring) ──
        $data['expiring'] = $this->Tracker_model->get_expiring_soon($this->user_id);

        // ── Home messages ──
        $current_time = date('H:i:s');
        $this->db->where('is_active', 1);
        $this->db->where('show_from <=', $current_time);
        $this->db->where('show_to >=', $current_time);
        $data['home_messages'] = $this->db->get('home_messages')->result();

        $this->_view('panel/dashboard', $data);
    }

    public function get_deadline_data() {
        $this->_require_user();
        $works = $this->Work_model->get_ongoing_with_deadline($this->user_id);
        $result = [];
        foreach ($works as $w) {
            $days_left = (int)ceil((strtotime($w->planned_end_date) - time()) / 86400);
            $progress  = $this->Work_model->task_progress($w->id, $this->user_id);
            $result[] = [
                'id'            => (int)$w->id,
                'title'         => $w->title,
                'planned_end'   => $w->planned_end_date,
                'days_left'     => $days_left,
                'percent'       => $progress['percent'],
            ];
        }
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }

    public function get_notifications() {
        $this->_require_user();
        $this->db->where('is_active', 1);
        $this->db->order_by('RAND()');
        $this->db->limit(1);
        $msg = $this->db->get('notification_messages')->row();
        header('Content-Type: application/json');
        echo json_encode($msg ?: (object)[]);
        exit;
    }

    public function profile() {
        $data['title'] = 'Profilim';
        $data['user']  = $this->User_model->get_by_id($this->user_id);
        $this->_view('panel/profile', $data);
    }

    public function update_profile() {
        $current_password = $this->input->post('current_password', TRUE);
        $new_password     = $this->input->post('new_password', TRUE);
        $confirm_password = $this->input->post('confirm_password', TRUE);

        $user = $this->User_model->get_by_id($this->user_id);

        if ($current_password !== $user->password) {
            $this->session->set_flashdata('error', 'Mevcut şifre hatalı.');
            redirect('profile');
            return;
        }

        if (empty($new_password)) {
            $this->session->set_flashdata('error', 'Yeni şifre boş olamaz.');
            redirect('profile');
            return;
        }

        if ($new_password !== $confirm_password) {
            $this->session->set_flashdata('error', 'Yeni şifreler eşleşmiyor.');
            redirect('profile');
            return;
        }

        $this->User_model->update_profile($this->user_id, ['password' => $new_password]);

        $this->log('UPDATE_PASSWORD', 'profile', $this->user_id);

        $this->session->set_flashdata('success', 'Şifreniz başarıyla güncellendi.');
        redirect('profile');
    }
}
