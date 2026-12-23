<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Amortization_model extends CI_Model {

    public function get_all($user_id) {
        $this->db->where('user_id', (int)$user_id);
        $this->db->order_by('purchase_date', 'DESC');
        $this->db->where('assets_amortization.is_deleted', 0);
        return $this->db->get('assets_amortization')->result();
    }

    public function get_one($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('assets_amortization.is_deleted', 0);
        return $this->db->get('assets_amortization')->row();
    }

    public function create($data, $user_id) {
        $data['user_id'] = (int)$user_id;
        $this->db->insert('assets_amortization', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('assets_amortization', $data);
    }

    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id);
        $this->db->where('user_id', (int)$user_id);
        $this->db->update('assets_amortization', ['is_deleted' => 1]);
    }

    /**
     * Calculate depreciation schedule for an asset
     * Returns an array of yearly records
     */
    public function calculate_schedule($asset) {
        $schedule  = [];
        $cost      = (float)$asset->purchase_price;
        $salvage   = (float)$asset->salvage_value;
        $life      = (int)$asset->useful_life_years;
        $method    = $asset->depreciation_method;
        $start_year = (int)date('Y', strtotime($asset->purchase_date));

        if ($life <= 0) return $schedule;

        $book_value = $cost;

        for ($y = 1; $y <= $life; $y++) {
            if ($method === 'straight_line') {
                $dep = ($cost - $salvage) / $life;
            } else {
                // declining balance: 2 / life * book value
                $rate = 2 / $life;
                $dep  = $book_value * $rate;
                if ($book_value - $dep < $salvage) {
                    $dep = $book_value - $salvage;
                }
            }
            $dep        = max(0, $dep);
            $book_value = max($salvage, $book_value - $dep);

            $accumulated = $cost - $book_value;

            $schedule[] = [
                'year'        => $start_year + $y - 1,
                'depreciation'=> round($dep, 2),
                'accumulated' => round($accumulated + $dep, 2),
                'book_value'  => round($book_value, 2),
            ];
        }
        return $schedule;
    }

    public function get_all_admin() {
        $this->db->select('assets_amortization.*, users.email as user_email');
        $this->db->where('assets_amortization.is_deleted', 0);
        $this->db->from('assets_amortization');
        $this->db->join('users', 'users.id = assets_amortization.user_id', 'left');
        return $this->db->get()->result();
    }
}
