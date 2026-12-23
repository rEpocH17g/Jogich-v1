<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Craft extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        if ($this->role !== 'user_b' && $this->role !== 'admin') {
            show_error('Bu modüle sadece yetkili kullanıcılar erişebilir.', 403);
        }
        $this->load->model(['Craft_model', 'User_model', 'Message_model']);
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
        $data['title'] = 'El İşi ve Butik Yönetimi';
        $data['stats'] = $this->Craft_model->get_dashboard_stats($this->user_id);
        $this->_view('panel/craft/dashboard', $data);
    }

    // ========================================================
    // POST TAKVİMİ
    // ========================================================
    public function posts() {
        $data['title'] = 'Post Takvimi';
        $data['posts'] = $this->Craft_model->get_posts($this->user_id);
        $this->_view('panel/craft/posts', $data);
    }

    public function post_create() {
        if($this->input->method() === 'post') {
            $data = [
                'user_id' => $this->user_id,
                'title' => $this->input->post('title', TRUE),
                'description' => $this->input->post('description', TRUE),
                'platform' => $this->input->post('platform', TRUE),
                'post_date' => str_replace('T', ' ', $this->input->post('post_date')),
                'status' => $this->input->post('status', TRUE) ?: 'idea'
            ];
            $id = $this->Craft_model->create_post($data);
            $this->log('CREATE', 'craft_posts', $id, null, $data);
            $this->session->set_flashdata('success', 'Post başarıyla eklendi.');
            redirect('craft/posts');
        }
    }

    public function post_update_status() {
        if($this->input->method() === 'post') {
            $id = $this->input->post('id');
            $status = $this->input->post('status');
            $this->Craft_model->update_post($id, $this->user_id, ['status' => $status]);
            $this->log('UPDATE', 'craft_posts', $id, null, ['status' => $status]);
            echo json_encode(['ok' => true]);
            exit;
        }
    }

    public function post_delete($id) {
        $this->Craft_model->delete_post($id, $this->user_id);
        $this->log('DELETE', 'craft_posts', $id, null, null);
        redirect('craft/posts');
    }

    // ========================================================
    // MÜŞTERİ GÖRÜŞMELERİ
    // ========================================================
    public function interactions() {
        $data['title'] = 'Müşteri Görüşmeleri';
        $data['interactions'] = $this->Craft_model->get_interactions($this->user_id);
        $this->_view('panel/craft/interactions', $data);
    }

    public function interaction_create() {
        if($this->input->method() === 'post') {
            $data = [
                'user_id' => $this->user_id,
                'customer_name' => $this->input->post('customer_name', TRUE),
                'channel' => $this->input->post('channel', TRUE),
                'interaction_date' => $this->input->post('interaction_date') ?: date('Y-m-d H:i:s'),
                'notes' => $this->input->post('notes', TRUE),
                'status' => $this->input->post('status', TRUE) ?: 'pending'
            ];
            $id = $this->Craft_model->create_interaction($data);
            $this->log('CREATE', 'craft_interactions', $id, null, $data);
            $this->session->set_flashdata('success', 'Görüşme kaydı eklendi.');
            redirect('craft/interactions');
        }
    }

    public function interaction_delete($id) {
        $this->Craft_model->delete_interaction($id, $this->user_id);
        $this->log('DELETE', 'craft_interactions', $id, null, null);
        redirect('craft/interactions');
    }

    // ========================================================
    // MALZEMELER
    // ========================================================
    public function materials() {
        $data['title'] = 'Envanter ve Malzemeler';
        $data['materials'] = $this->Craft_model->get_materials($this->user_id);
        $this->_view('panel/craft/materials', $data);
    }

    private function _upload_image($field_name) {
        if (!empty($_FILES[$field_name]['name'])) {
            $config['upload_path']   = './uploads/craft/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5MB
            $config['encrypt_name']  = TRUE;
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload($field_name)) {
                $data = $this->upload->data();
                return 'uploads/craft/' . $data['file_name'];
            }
        }
        return NULL;
    }

    public function material_create() {
        if ($this->input->post()) {
            $photo = $this->_upload_image('photo');
            $data = [
                'user_id'         => $this->user_id,
                'name'            => $this->input->post('name', TRUE),
                'photo_url'       => $photo,
                'stock'           => (float)$this->input->post('stock'),
                'unit'            => $this->input->post('unit', TRUE),
                'price'           => (float)$this->input->post('price'),
                'supplier_name'   => $this->input->post('supplier_name', TRUE),
                'supplier_phone'  => $this->input->post('supplier_phone', TRUE),
                'supplier_link'   => $this->input->post('supplier_link', TRUE)
            ];
            $id = $this->Craft_model->create_material($data);
            $this->log('CREATE', 'craft_materials', $id, null, $data);
            $this->session->set_flashdata('success', 'Malzeme eklendi.');
            redirect('craft/materials');
        }
    }

    public function material_update($id) {
        if ($this->input->post()) {
            $data = [
                'name'            => $this->input->post('name', TRUE),
                'stock'           => (float)$this->input->post('stock'),
                'unit'            => $this->input->post('unit', TRUE),
                'price'           => (float)$this->input->post('price'),
                'supplier_name'   => $this->input->post('supplier_name', TRUE),
                'supplier_phone'  => $this->input->post('supplier_phone', TRUE),
                'supplier_link'   => $this->input->post('supplier_link', TRUE)
            ];
            $photo = $this->_upload_image('photo');
            if ($photo) {
                $data['photo_url'] = $photo;
            }
            $this->Craft_model->update_material($id, $this->user_id, $data);
            $this->log('UPDATE', 'craft_materials', $id, null, $data);
            $this->session->set_flashdata('success', 'Malzeme güncellendi.');
            redirect('craft/materials');
        }
    }

    public function material_delete($id) {
        $this->Craft_model->delete_material($id, $this->user_id);
        $this->log('DELETE', 'craft_materials', $id, null, null);
        $this->session->set_flashdata('success', 'Malzeme silindi.');
        redirect('craft/materials');
    }

    // ========================================================
    // ÜRÜNLER (ÇANTALAR)
    // ========================================================
    public function products() {
        $data['title'] = 'Ürün Tanımlamaları';
        $data['products'] = $this->Craft_model->get_products($this->user_id);
        $data['materials'] = $this->Craft_model->get_materials($this->user_id); // for the add form
        $this->_view('panel/craft/products', $data);
    }

    public function product_create() {
        if ($this->input->post()) {
            $photo = $this->_upload_image('photo');
            $data = [
                'user_id' => $this->user_id,
                'name' => $this->input->post('name', TRUE),
                'photo_url' => $photo,
                'profit_margin_percent' => (float)$this->input->post('profit_margin_percent')
            ];
            $mat_ids = $this->input->post('material_ids');
            $mat_qtys = $this->input->post('material_qtys');
            
            $materials = [];
            if(is_array($mat_ids)) {
                for($i = 0; $i < count($mat_ids); $i++) {
                    if(!empty($mat_ids[$i]) && !empty($mat_qtys[$i])) {
                        $materials[] = [
                            'material_id' => $mat_ids[$i],
                            'quantity' => $mat_qtys[$i]
                        ];
                    }
                }
            }
            $id = $this->Craft_model->create_product($data, $materials);
            $this->log('CREATE', 'craft_products', $id, null, $data);
            $this->session->set_flashdata('success', 'Ürün başarıyla eklendi.');
            redirect('craft/products');
        }
    }

    public function product_update($id) {
        if ($this->input->post()) {
            $data = [
                'name' => $this->input->post('name', TRUE),
                'profit_margin_percent' => (float)$this->input->post('profit_margin_percent')
            ];
            $photo = $this->_upload_image('photo');
            if ($photo) {
                $data['photo_url'] = $photo;
            }
            
            $mat_ids = $this->input->post('material_ids');
            $mat_qtys = $this->input->post('material_qtys');
            
            $materials = [];
            if(is_array($mat_ids)) {
                for($i = 0; $i < count($mat_ids); $i++) {
                    if(!empty($mat_ids[$i]) && !empty($mat_qtys[$i])) {
                        $materials[] = [
                            'material_id' => $mat_ids[$i],
                            'quantity' => $mat_qtys[$i]
                        ];
                    }
                }
            }
            $this->Craft_model->update_product($id, $this->user_id, $data, $materials);
            $this->log('UPDATE', 'craft_products', $id, null, $data);
            $this->session->set_flashdata('success', 'Ürün güncellendi.');
            redirect('craft/products');
        }
    }

    public function product_delete($id) {
        $this->Craft_model->delete_product($id, $this->user_id);
        $this->log('DELETE', 'craft_products', $id, null, null);
        $this->session->set_flashdata('success', 'Ürün silindi.');
        redirect('craft/products');
    }

    // ========================================================
    // SİPARİŞLER
    // ========================================================
    public function orders() {
        $data['title'] = 'Sipariş ve Üretim Takibi';
        $data['orders'] = $this->Craft_model->get_orders($this->user_id);
        $data['products'] = $this->Craft_model->get_products($this->user_id);
        $this->_view('panel/craft/orders', $data);
    }

    public function toggle_task() {
        if(!$this->input->is_ajax_request()) show_404();
        $task_id = (int)$this->input->post('task_id');
        $order_id = (int)$this->input->post('order_id');
        $status = (int)$this->input->post('status');
        
        $this->Craft_model->toggle_task_status($task_id, $order_id, $status);
        echo json_encode(['ok' => true]);
    }

    public function order_create() {
        if($this->input->method() === 'post') {
            
            $product_ids = $this->input->post('product_ids');
            $quantities = $this->input->post('quantities');
            
            $items = [];
            $total_price = 0;
            $total_cost = 0;
            
            if(is_array($product_ids)) {
                for($i = 0; $i < count($product_ids); $i++) {
                    if(!empty($product_ids[$i]) && !empty($quantities[$i])) {
                        $product = $this->Craft_model->get_product($product_ids[$i], $this->user_id);
                        if($product) {
                            $qty = (int)$quantities[$i];
                            $items[] = [
                                'product_id' => $product->id,
                                'quantity' => $qty,
                                'price' => $product->sale_price,
                                'cost' => $product->total_cost
                            ];
                            $total_price += ($product->sale_price * $qty);
                            $total_cost += ($product->total_cost * $qty);
                        }
                    }
                }
            }

            $data = [
                'user_id' => $this->user_id,
                'customer_name' => $this->input->post('customer_name', TRUE),
                'order_date' => $this->input->post('order_date') ?: date('Y-m-d H:i:s'),
                'deadline' => $this->input->post('deadline'),
                'price' => $total_price,
                'cost' => $total_cost,
                'status' => 'pending',
                'notes' => $this->input->post('notes', TRUE)
            ];

            $task_names = $this->input->post('task_names');
            $task_hours = $this->input->post('task_hours');
            
            $tasks = [];
            if(is_array($task_names)) {
                for($i = 0; $i < count($task_names); $i++) {
                    if(!empty($task_names[$i])) {
                        $tasks[] = [
                            'task_name' => $task_names[$i],
                            'estimated_hours' => (float)($task_hours[$i] ?? 1)
                        ];
                    }
                }
            }

            $id = $this->Craft_model->create_order($data, $items, $tasks);
            $this->log('CREATE', 'craft_orders', $id, null, $data);
            $this->session->set_flashdata('success', 'Çoklu ürün içeren sipariş planı başarıyla oluşturuldu.');
            redirect('craft/orders');
        }
    }

    public function order_task_add() {
        if(!$this->input->is_ajax_request()) show_404();
        $order_id = (int)$this->input->post('order_id');
        $task_name = $this->input->post('task_name', TRUE);
        $estimated_hours = (float)$this->input->post('estimated_hours');
        
        $task_id = $this->Craft_model->add_order_task($order_id, $task_name, $estimated_hours, $this->user_id);
        if($task_id) {
            echo json_encode(['ok' => true]);
        } else {
            echo json_encode(['ok' => false]);
        }
    }

    public function order_task_delete() {
        if(!$this->input->is_ajax_request()) show_404();
        $task_id = (int)$this->input->post('task_id');
        
        $deleted = $this->Craft_model->delete_order_task($task_id, $this->user_id);
        if($deleted) {
            echo json_encode(['ok' => true]);
        } else {
            echo json_encode(['ok' => false]);
        }
    }
}
