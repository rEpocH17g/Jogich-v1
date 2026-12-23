<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Works extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Work_model', 'Message_model', 'User_model']);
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

    /** Deadline Dashboard */
    public function index() {
        $all_works = $this->Work_model->get_all($this->user_id);

        // Attach task progress to each work
        $works = [];
        foreach ($all_works as $w) {
            $prog = $this->Work_model->task_progress($w->id, $this->user_id);
            $w->task_total     = $prog['total'];
            $w->task_done      = $prog['completed'];
            $w->task_percent   = $prog['percent'];
            $works[] = $w;
        }

        // Deadline alerts: projects due within 7 days
        $today = time();
        $deadlines = array_filter($works, function($w) use ($today) {
            if (!$w->planned_end_date) return false;
            $end = strtotime($w->planned_end_date);
            return ($end - $today) <= (7 * 86400) && $w->status !== 'completed';
        });

        $filters = array('status' => $this->input->get('status', TRUE));
        if ($filters['status']) {
            $works = array_filter($works, function($w) use ($filters) {
                return $w->status === $filters['status'];
            });
        }

        $data['works']     = array_values($works);
        $data['deadlines'] = array_values($deadlines);
        $data['filters']   = $filters;
        $data['title']     = 'Projeler & Deadline';
        $this->_view('panel/works/index', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $insert = [
                'title'              => $this->input->post('title', TRUE),
                'type'               => $this->input->post('type', TRUE),
                'url'                => $this->input->post('url', TRUE),
                'github_repo'        => $this->input->post('github_repo', TRUE),
                'cost'               => (float)$this->input->post('cost', TRUE),
                'currency'           => $this->input->post('currency', TRUE) ?: 'TRY',
                'exchange_rate_at_time' => (float)($this->input->post('exchange_rate_at_time', TRUE) ?: 1),
                'intermediary'       => $this->input->post('intermediary', TRUE),
                'status'             => $this->input->post('status', TRUE) ?: 'ongoing',
                'start_date'         => $this->input->post('start_date', TRUE) ?: null,
                'end_date'           => $this->input->post('end_date', TRUE) ?: null,
                'planned_end_date'   => $this->input->post('planned_end_date', TRUE) ?: null,
                'description'        => $this->input->post('description', TRUE),
                'is_shared'          => $this->input->post('is_shared') ? 1 : 0,
            ];
            $id = $this->Work_model->create($insert, $this->user_id);
            $this->log('CREATE', 'isler', $id, null, $insert);
            $this->session->set_flashdata('success', 'Proje eklendi.');
            redirect('works/index');
        }
        $data['work']  = null;
        $data['title'] = 'Yeni Proje';
        $this->_view('panel/works/form', $data);
    }

    public function edit($id) {
        $work = $this->Work_model->get_one($id, $this->user_id);
        if (!$work) redirect('works/index');
        if ($this->input->post()) {
            $update = [
                'title'              => $this->input->post('title', TRUE),
                'type'               => $this->input->post('type', TRUE),
                'url'                => $this->input->post('url', TRUE),
                'github_repo'        => $this->input->post('github_repo', TRUE),
                'cost'               => (float)$this->input->post('cost', TRUE),
                'currency'           => $this->input->post('currency', TRUE) ?: 'TRY',
                'exchange_rate_at_time' => (float)($this->input->post('exchange_rate_at_time', TRUE) ?: 1),
                'intermediary'       => $this->input->post('intermediary', TRUE),
                'status'             => $this->input->post('status', TRUE) ?: 'ongoing',
                'start_date'         => $this->input->post('start_date', TRUE) ?: null,
                'end_date'           => $this->input->post('end_date', TRUE) ?: null,
                'planned_end_date'   => $this->input->post('planned_end_date', TRUE) ?: null,
                'description'        => $this->input->post('description', TRUE),
                'is_shared'          => $this->input->post('is_shared') ? 1 : 0,
            ];
            $this->Work_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'isler', $id, (array)$work, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
            redirect('works/index');
        }
        $data['work']     = $work;
        $data['tasks']    = $this->Work_model->get_tasks($id, $this->user_id);
        $data['progress'] = $this->Work_model->task_progress($id, $this->user_id);
        $data['title']    = 'Proje Düzenle';
        $this->_view('panel/works/form', $data);
    }

    /** Dual-panel görev ekranı (Liste + Kanban) */
    public function tasks($work_id) {
        $work = $this->Work_model->get_one($work_id, $this->user_id);
        if (!$work) redirect('works/index');

        // Add task (POST)
        if ($this->input->post('action') === 'add_task') {
            $title = $this->input->post('title', TRUE);
            if ($title) {
                $this->Work_model->add_task([
                    'work_id'  => (int)$work_id,
                    'title'    => $title,
                    'due_date' => $this->input->post('due_date', TRUE) ?: null,
                ], $this->user_id);
            }
            redirect('works/tasks/' . $work_id);
        }

        $tasks    = $this->Work_model->get_tasks($work_id, $this->user_id);
        $progress = $this->Work_model->task_progress($work_id, $this->user_id);

        $data['work']     = $work;
        $data['tasks']    = $tasks;
        $data['progress'] = $progress;
        $data['title']    = htmlspecialchars($work->title) . ' — Görevler';
        $this->_view('panel/works/tasks', $data);
    }

    public function delete($id) {
        $w = $this->Work_model->get_one($id, $this->user_id);
        if ($w) {
            $this->Work_model->delete($id, $this->user_id);
            $this->log('DELETE', 'isler', $id, (array)$w, null);
        }
        $this->session->set_flashdata('success', 'Proje silindi.');
        redirect('works/index');
    }

    public function add_task($work_id) {
        $title = $this->input->post('title', TRUE);
        if ($title) {
            $tid = $this->Work_model->add_task([
                'work_id'  => (int)$work_id,
                'title'    => $title,
                'due_date' => $this->input->post('due_date', TRUE) ?: null,
            ], $this->user_id);
            $this->log('CREATE', 'is_gorevleri', $tid, null, ['title' => $title, 'work_id' => $work_id]);
        }
        redirect('works/tasks/' . $work_id);
    }

    public function toggle_task($task_id) {
        $work_id = $this->input->post('work_id', TRUE) ?: $this->input->get('work_id', TRUE);
        $this->Work_model->toggle_task($task_id, $this->user_id);
        $this->log('UPDATE', 'is_gorevleri', $task_id, null, ['action' => 'toggle']);
        redirect('works/tasks/' . $work_id);
    }

    public function delete_task($task_id) {
        $work_id = $this->input->post('work_id', TRUE) ?: $this->input->get('work_id', TRUE);
        $this->Work_model->delete_task($task_id, $this->user_id);
        $this->log('DELETE', 'is_gorevleri', $task_id, null, null);
        redirect('works/tasks/' . $work_id);
    }

    /** AJAX: Kanban sütun değiştir */
    public function ajax_task_status() {
        $this->output->set_content_type('application/json');
        $task_id   = (int)$this->input->post('task_id');
        $completed = (int)$this->input->post('is_completed');
        $work_id   = (int)$this->input->post('work_id');
        $kanban_st = $this->input->post('kanban_status', TRUE) ?: 'todo';

        // Verify ownership
        $work = $this->Work_model->get_one($work_id, $this->user_id);
        if (!$work) {
            echo json_encode(['ok' => false, 'msg' => 'Unauthorized']);
            return;
        }

        $this->Work_model->set_task_status($task_id, $completed, $kanban_st, $this->user_id);
        $progress = $this->Work_model->task_progress($work_id, $this->user_id);
        echo json_encode(['ok' => true, 'progress' => $progress]);
    }
}
