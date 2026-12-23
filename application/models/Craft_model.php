<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Craft_model extends CI_Model {

    // ========================================================
    // POST TAKVİMİ (craft_posts)
    // ========================================================
    public function get_posts($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('post_date', 'ASC');
        $this->db->where('craft_posts.is_deleted', 0);
        return $this->db->get('craft_posts')->result();
    }

    public function create_post($data) {
        $this->db->insert('craft_posts', $data);
        return $this->db->insert_id();
    }

    public function update_post($id, $user_id, $data) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_posts', $data);
    }

    public function delete_post($id, $user_id) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_posts', ['is_deleted' => 1]);
    }

    // ========================================================
    // MÜŞTERİ GÖRÜŞMELERİ (craft_interactions)
    // ========================================================
    public function get_interactions($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('interaction_date', 'DESC');
        $this->db->where('craft_interactions.is_deleted', 0);
        return $this->db->get('craft_interactions')->result();
    }

    public function create_interaction($data) {
        $this->db->insert('craft_interactions', $data);
        return $this->db->insert_id();
    }

    public function update_interaction($id, $user_id, $data) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_interactions', $data);
    }

    public function delete_interaction($id, $user_id) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_interactions', ['is_deleted' => 1]);
    }

    // ========================================================
    // MALZEMELER (craft_materials)
    // ========================================================
    public function get_materials($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('craft_materials.is_deleted', 0);
        return $this->db->get('craft_materials')->result();
    }

    public function create_material($data) {
        $this->db->insert('craft_materials', $data);
        return $this->db->insert_id();
    }

    public function update_material($id, $user_id, $data) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_materials', $data);
    }

    public function delete_material($id, $user_id) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_materials', ['is_deleted' => 1]);
    }

    // ========================================================
    // ÇANTALAR / ÜRÜNLER (craft_products & materials)
    // ========================================================
    public function get_products($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('craft_products.is_deleted', 0);
        $products = $this->db->get('craft_products')->result();
        
        foreach($products as $p) {
            $p->materials = $this->get_product_materials($p->id);
            // Calculate total cost
            $p->total_cost = 0;
            foreach($p->materials as $m) {
                $p->total_cost += ($m->price * $m->quantity);
            }
            // Calculate dynamic sale_price
            $p->sale_price = $p->total_cost + ($p->total_cost * ($p->profit_margin_percent / 100));
        }
        return $products;
    }

    public function get_product($id, $user_id) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        $this->db->where('craft_products.is_deleted', 0);
        $p = $this->db->get('craft_products')->row();
        if($p) {
            $p->materials = $this->get_product_materials($p->id);
            $p->total_cost = 0;
            foreach($p->materials as $m) {
                $p->total_cost += ($m->price * $m->quantity);
            }
            $p->sale_price = $p->total_cost + ($p->total_cost * ($p->profit_margin_percent / 100));
        }
        return $p;
    }

    public function get_product_materials($product_id) {
        $this->db->select('cpm.*, cm.name, cm.unit, cm.price');
        $this->db->where('cpm.is_deleted', 0);
        $this->db->from('craft_product_materials cpm');
        $this->db->join('craft_materials cm', 'cm.id = cpm.material_id', 'left');
        $this->db->where('cpm.product_id', $product_id);
        return $this->db->get()->result();
    }

    public function create_product($data, $materials = []) {
        $this->db->trans_start();
        $this->db->insert('craft_products', $data);
        $product_id = $this->db->insert_id();

        if (!empty($materials)) {
            foreach ($materials as $mat) {
                $this->db->insert('craft_product_materials', [
                    'product_id'  => $product_id,
                    'material_id' => $mat['material_id'],
                    'quantity'    => $mat['quantity']
                ]);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status() ? $product_id : false;
    }

    public function update_product($id, $user_id, $data, $materials = []) {
        $this->db->trans_start();
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        $this->db->update('craft_products', $data);

        // Re-create materials
        $this->db->where('product_id', $id)->delete('craft_product_materials');
        if (!empty($materials)) {
            foreach ($materials as $mat) {
                $this->db->insert('craft_product_materials', [
                    'product_id'  => $id,
                    'material_id' => $mat['material_id'],
                    'quantity'    => $mat['quantity']
                ]);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete_product($id, $user_id) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_products', ['is_deleted' => 1]);
    }

    // ========================================================
    // SİPARİŞLER VE GÖREVLER (craft_orders & craft_order_tasks)
    // ========================================================
    public function get_orders($user_id) {
        $this->db->select('co.*');
        $this->db->where('co.is_deleted', 0);
        $this->db->from('craft_orders co');
        $this->db->where('co.user_id', $user_id);
        $this->db->order_by('co.deadline', 'ASC');
        $orders = $this->db->get()->result();

        foreach($orders as $o) {
            $o->items = $this->get_order_items($o->id);
            $o->tasks = $this->get_order_tasks($o->id);
            
            $total_hours = 0;
            $completed_hours = 0;
            
            foreach($o->tasks as $t) {
                $total_hours += $t->estimated_hours;
                if($t->is_completed) {
                    $completed_hours += $t->estimated_hours;
                }
            }
            
            $o->total_hours = $total_hours;
            $o->completed_hours = $completed_hours;
            $o->remaining_hours = $total_hours - $completed_hours;
            $o->progress_percent = $total_hours > 0 ? round(($completed_hours / $total_hours) * 100) : 0;
            
            // Time calculations
            $now = time();
            $order_time = strtotime($o->order_date);
            $deadline_time = strtotime($o->deadline);
            
            $total_time = $deadline_time - $order_time;
            $passed_time = $now - $order_time;
            
            if ($total_time > 0) {
                $o->time_passed_percent = round(($passed_time / $total_time) * 100);
                if ($o->time_passed_percent > 100) $o->time_passed_percent = 100;
                if ($o->time_passed_percent < 0) $o->time_passed_percent = 0;
            } else {
                $o->time_passed_percent = 100;
            }
            
            // Algorithmic Warning
            $remaining_seconds = $deadline_time - $now;
            $o->remaining_days = $remaining_seconds > 0 ? ceil($remaining_seconds / (60 * 60 * 24)) : 0;
            
            if ($o->remaining_days > 0 && $o->remaining_hours > 0) {
                $o->required_hours_per_day = round($o->remaining_hours / $o->remaining_days, 1);
            } else {
                $o->required_hours_per_day = 0;
            }
        }
        return $orders;
    }

    public function get_order_items($order_id) {
        $this->db->select('coi.*, cp.name as product_name, cp.photo_url');
        $this->db->where('coi.is_deleted', 0);
        $this->db->from('craft_order_items coi');
        $this->db->join('craft_products cp', 'cp.id = coi.product_id', 'left');
        $this->db->where('coi.order_id', $order_id);
        return $this->db->get()->result();
    }

    public function get_order_tasks($order_id) {
        $this->db->where('order_id', $order_id);
        $this->db->order_by('sort_order', 'ASC');
        $this->db->where('craft_order_tasks.is_deleted', 0);
        return $this->db->get('craft_order_tasks')->result();
    }

    public function create_order($data, $items = [], $tasks = []) {
        $this->db->trans_start();
        $this->db->insert('craft_orders', $data);
        $order_id = $this->db->insert_id();

        if (!empty($items)) {
            foreach ($items as $item) {
                $this->db->insert('craft_order_items', [
                    'order_id'   => $order_id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'cost'       => $item['cost']
                ]);
            }
        }

        if (!empty($tasks)) {
            foreach ($tasks as $idx => $task) {
                $this->db->insert('craft_order_tasks', [
                    'order_id'        => $order_id,
                    'task_name'       => $task['task_name'],
                    'estimated_hours' => $task['estimated_hours'],
                    'sort_order'      => $idx
                ]);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status() ? $order_id : false;
    }

    public function update_order_status($id, $user_id, $status) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('craft_orders', ['status' => $status]);
    }

    public function toggle_task_status($task_id, $order_id, $status) {
        $this->db->where('id', $task_id);
        $this->db->where('order_id', $order_id);
        return $this->db->update('craft_order_tasks', ['is_completed' => $status]);
    }

    // ========================================================
    // DASHBOARD STATS
    // ========================================================
    public function get_dashboard_stats($user_id) {
        $stats = [
            'total_orders' => 0,
            'total_revenue' => 0,
            'total_profit' => 0,
            'low_stock_materials' => []
        ];

        // Orders stats
        $this->db->select('COUNT(id) as count, SUM(price) as revenue, SUM(price - cost) as profit');
        $this->db->where('craft_orders.is_deleted', 0);
        $this->db->from('craft_orders');
        $this->db->where('user_id', $user_id);
        $this->db->where('status !=', 'cancelled');
        $order_stats = $this->db->get()->row();
        
        if ($order_stats) {
            $stats['total_orders'] = $order_stats->count ?: 0;
            $stats['total_revenue'] = $order_stats->revenue ?: 0;
            $stats['total_profit'] = $order_stats->profit ?: 0;
        }

        // Low stock materials
        $this->db->where('user_id', $user_id);
        $this->db->where('stock <= min_stock');
        $this->db->where('craft_materials.is_deleted', 0);
        $stats['low_stock_materials'] = $this->db->get('craft_materials')->result();

        // Best selling products logic (can be expanded later)
        $this->db->select('cp.name, SUM(coi.quantity) as total_sold');
        $this->db->where('coi.is_deleted', 0);
        $this->db->from('craft_order_items coi');
        $this->db->join('craft_orders co', 'co.id = coi.order_id');
        $this->db->join('craft_products cp', 'cp.id = coi.product_id');
        $this->db->where('co.user_id', $user_id);
        $this->db->group_by('coi.product_id');
        $this->db->order_by('total_sold', 'DESC');
        $this->db->limit(3);
        $stats['best_sellers'] = $this->db->get()->result();

        return $stats;
    }

}
