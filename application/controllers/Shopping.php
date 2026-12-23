<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shopping extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Shopping_model', 'Category_model', 'Message_model', 'User_model']);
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
        $data['lists'] = $this->Shopping_model->get_lists($this->user_id);
        $data['title'] = 'Alışveriş Listeleri';
        $this->_view('panel/shopping/index', $data);
    }

    public function create_list() {
        $name = $this->input->post('name', TRUE);
        $cat  = $this->input->post('category_id', TRUE) ?: null;
        $desc = $this->input->post('description', TRUE);
        if ($name) {
            $id = $this->Shopping_model->create_list(['name' => $name, 'category_id' => $cat, 'description' => $desc], $this->user_id);
            $this->log('CREATE', 'alisveris_listeleri', $id, null, ['name' => $name]);
        }
        redirect('shopping/index');
    }

    public function view_list($id) {
        $list = $this->Shopping_model->get_list($id, $this->user_id);
        if (!$list) redirect('shopping/index');
        $data['list']  = $list;
        $data['items'] = $this->Shopping_model->get_items($id, $this->user_id);
        $data['title'] = htmlspecialchars($list->name);
        $this->_view('panel/shopping/list', $data);
    }

    public function add_item($list_id) {
        $list = $this->Shopping_model->get_list($list_id, $this->user_id);
        if (!$list) redirect('shopping/index');
        $item = [
            'list_id'   => (int)$list_id,
            'item_name' => $this->input->post('item_name', TRUE),
            'quantity'  => (float)$this->input->post('quantity', TRUE),
            'unit'      => $this->input->post('unit', TRUE),
            'price'     => (float)$this->input->post('price', TRUE),
            'currency'  => $this->input->post('currency', TRUE) ?: 'TRY',
        ];
        $pid = $this->Shopping_model->add_item($item, $this->user_id);
        $this->log('CREATE', 'alisveris_kalemleri', $pid, null, $item);
        redirect('shopping/view_list/' . $list_id);
    }

    public function toggle_item($item_id) {
        $list_id = $this->input->post('list_id', TRUE);
        $this->Shopping_model->toggle_purchased($item_id, $this->user_id);
        $this->log('UPDATE', 'alisveris_kalemleri', $item_id, null, ['action' => 'toggle_purchased']);
        redirect('shopping/view_list/' . $list_id);
    }

    public function delete_item($item_id) {
        $list_id = $this->input->post('list_id', TRUE);
        $this->Shopping_model->delete_item($item_id, $this->user_id);
        $this->log('DELETE', 'alisveris_kalemleri', $item_id, null, null);
        redirect('shopping/view_list/' . $list_id);
    }

    public function delete_list($id) {
        $l = $this->Shopping_model->get_list($id, $this->user_id);
        if ($l) {
            $this->Shopping_model->delete_list($id, $this->user_id);
            $this->log('DELETE', 'alisveris_listeleri', $id, (array)$l, null);
        }
        redirect('shopping/index');
    }
}
