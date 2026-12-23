<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accounting extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_user();
        $this->load->model(['Transaction_model', 'Category_model', 'Cashbox_model',
                            'Message_model', 'User_model', 'Work_model']);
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

    /** Gelir/Gider listesi + raporlar */
    public function index() {
        $filters = [
            'type'        => $this->input->get('type', TRUE),
            'cashbox_id'  => $this->input->get('cashbox_id', TRUE),
            'category_id' => $this->input->get('category_id', TRUE),
            'currency'    => $this->input->get('currency', TRUE),
            'date_from'   => $this->input->get('date_from', TRUE),
            'date_to'     => $this->input->get('date_to', TRUE),
        ];

        $data['transactions'] = $this->Transaction_model->get_all($this->user_id, $filters);
        $data['categories']   = $this->Category_model->get_all($this->user_id);
        $data['cashboxes']    = $this->Cashbox_model->get_all($this->user_id);
        $data['works']        = $this->Work_model->get_all($this->user_id);
        $data['filters']      = $filters;

        // Charts data
        $daily   = $this->Transaction_model->daily_chart($this->user_id);
        $cat_exp = $this->Transaction_model->category_chart($this->user_id, 'expense');
        $cat_inc = $this->Transaction_model->category_chart($this->user_id, 'income');
        $data['daily_chart']   = $daily;
        $data['cat_chart']     = $cat_exp;

        $summary = $this->Transaction_model->monthly_summary($this->user_id);
        $data['summary'] = $summary;

        $system_users = $this->User_model->get_all();
        $data['system_users'] = array_filter($system_users, function($u) {
            return $u->id != $this->user_id;
        });
        
        $data['all_cashboxes'] = $this->Cashbox_model->get_all_admin();

        $data['title'] = 'Muhasebe';
        $this->_view('panel/accounting/index', $data);
    }

    /**
     * Formdan gelen işlem verisini doğrular. Hata varsa mesaj döner, yoksa null.
     */
    private function _validate_transaction($type, $amount_try, $amount_foreign) {
        if (!in_array($type, ['income', 'expense', 'transfer'], true)) {
            return 'Geçersiz işlem türü.';
        }
        if ($amount_try <= 0 && $amount_foreign <= 0) {
            return 'Tutar sıfırdan büyük olmalı.';
        }
        $cashbox_id = (int)$this->input->post('cashbox_id', TRUE);
        if ($cashbox_id && !$this->Cashbox_model->get_one($cashbox_id, $this->user_id)) {
            return 'Seçilen kasaya erişim yetkiniz yok.';
        }
        if ($type == 'transfer') {
            $to = (int)$this->input->post('to_cashbox_id', TRUE);
            if (!$cashbox_id || !$to) return 'Transfer için gönderici ve alıcı kasa seçilmeli.';
            if ($to === $cashbox_id) return 'Gönderici ve alıcı kasa aynı olamaz.';
        }
        return null;
    }

    public function create() {
        if ($this->input->post()) {
            $is_shared = $this->input->post('is_shared', TRUE) ? 1 : 0;
            $personal_amount = null;
            $shared_users = $this->input->post('shared_user_id', TRUE);
            $shared_amounts = $this->input->post('shared_amount', TRUE);
            $amount_try = (float)$this->input->post('amount_try', TRUE);
            $amount_foreign = (float)$this->input->post('amount_foreign', TRUE);
            $currency = $this->input->post('currency', TRUE) ?: 'TRY';
            $exchange_rate = (float)($this->input->post('exchange_rate', TRUE) ?: 1);
            if ($currency == 'TRY') { $exchange_rate = 1; $amount_foreign = 0; }
            // Model amount_try'ı amount*kur olarak yeniden hesaplar; paylaşım da aynı değer üzerinden yapılmalı
            if ($amount_foreign > 0) $amount_try = round($amount_foreign * $exchange_rate, 2);

            $type = $this->input->post('type', TRUE);

            if ($err = $this->_validate_transaction($type, $amount_try, $amount_foreign)) {
                $this->session->set_flashdata('error', $err);
                redirect('accounting/index');
                return;
            }
            
            if ($type == 'transfer') {
                $is_shared = 0;
                $personal_amount = null;
            } else if ($is_shared && !empty($shared_users) && is_array($shared_users)) {
                $total_shared = 0;
                foreach ($shared_users as $idx => $su_id) {
                    if (!$su_id || $su_id == $this->user_id) continue;
                    $total_shared += (float)($shared_amounts[$idx] ?? 0);
                }
                if ($total_shared > $amount_try) {
                    $this->session->set_flashdata('error', 'Paylaşılan tutarlar toplamı işlem tutarını geçemez.');
                    redirect('accounting/index');
                    return;
                }
                $personal_amount = $amount_try - $total_shared;
                if ($total_shared <= 0) { $is_shared = 0; $personal_amount = null; }
            } else {
                $is_shared = 0;
            }

            $insert = [
                'cashbox_id'       => $this->input->post('cashbox_id', TRUE) ?: null,
                'to_cashbox_id'    => $this->input->post('to_cashbox_id', TRUE) ?: null,
                'category_id'      => $this->input->post('category_id', TRUE) ?: null,
                'work_id'          => $this->input->post('work_id', TRUE) ?: null,
                'is_shared'        => $is_shared,
                'personal_amount'  => $personal_amount,
                'type'             => $type,
                'amount'           => $amount_foreign > 0 ? $amount_foreign : $amount_try,
                'to_amount'        => ($type == 'transfer' && $this->input->post('to_amount', TRUE)) ? (float)$this->input->post('to_amount', TRUE) : null,
                'currency'         => $currency,
                'exchange_rate'    => $exchange_rate,
                'amount_try'       => $amount_try,
                'transaction_date' => $this->input->post('transaction_date', TRUE),
                'description'      => $this->input->post('description', TRUE),
                'notes'            => $this->input->post('notes', TRUE),
            ];
            $id = $this->Transaction_model->create($insert, $this->user_id);
            
            // Handle synced debts
            if ($is_shared && !empty($shared_users) && is_array($shared_users)) {
                $this->load->model('Debt_model');
                $transaction_date = $this->input->post('transaction_date', TRUE);
                $description = "Ortak Harcama: " . $this->input->post('description', TRUE);

                foreach ($shared_users as $idx => $su_id) {
                    if (!$su_id || $su_id == $this->user_id) continue;
                    $share_amt = (float)($shared_amounts[$idx] ?? 0);
                    if ($share_amt > 0) {
                        // Paylar formda ₺ olarak giriliyor → borç da TL olarak açılır
                        $this->Debt_model->create_synced_debt(
                            $this->user_id, // creditor
                            $su_id,         // debtor
                            $share_amt,
                            'TRY',
                            $description,
                            $transaction_date,
                            $id, // transaction_id
                            1
                        );
                    }
                }
            }
            
            $this->log('CREATE', 'hareketler', $id, null, $insert);
            $this->session->set_flashdata('success', 'İşlem eklendi.');
            redirect('accounting/index');
        }
        $data['transaction']  = null;
        $data['categories']   = $this->Category_model->get_all($this->user_id);
        $data['cashboxes']    = $this->Cashbox_model->get_all($this->user_id);
        $data['all_cashboxes']= $this->Cashbox_model->get_all_admin();
        $data['title']        = 'Yeni İşlem';
        $this->_view('panel/accounting/form', $data);
    }

    public function edit($id) {
        $transaction = $this->Transaction_model->get_one($id, $this->user_id);
        if (!$transaction) redirect('accounting/index');

        if ($this->input->post()) {
            $type = $this->input->post('type', TRUE);
            $amount_try = (float)$this->input->post('amount_try', TRUE);
            $amount_foreign = (float)$this->input->post('amount_foreign', TRUE);
            $currency = $this->input->post('currency', TRUE) ?: 'TRY';
            $exchange_rate = (float)($this->input->post('exchange_rate', TRUE) ?: 1);
            if ($currency == 'TRY') { $exchange_rate = 1; $amount_foreign = 0; }
            if ($amount_foreign > 0) $amount_try = round($amount_foreign * $exchange_rate, 2);

            if ($err = $this->_validate_transaction($type, $amount_try, $amount_foreign)) {
                $this->session->set_flashdata('error', $err);
                redirect('accounting/index');
                return;
            }

            // Ortak harcamada karşı tarafların payı sabit kalır, kişisel pay yeni tutara göre güncellenir
            $is_shared = ($type != 'transfer' && $transaction->is_shared) ? 1 : 0;
            $personal_amount = null;
            if ($is_shared && $transaction->personal_amount !== null) {
                $others_share = (float)$transaction->amount_try - (float)$transaction->personal_amount;
                $personal_amount = max(0, $amount_try - $others_share);
            }

            $update = [
                'cashbox_id'       => $this->input->post('cashbox_id', TRUE) ?: null,
                'to_cashbox_id'    => $type == 'transfer' ? ($this->input->post('to_cashbox_id', TRUE) ?: null) : null,
                'category_id'      => $type == 'transfer' ? null : ($this->input->post('category_id', TRUE) ?: null),
                'work_id'          => $this->input->post('work_id', TRUE) ?: null,
                'is_shared'        => $is_shared,
                'personal_amount'  => $personal_amount,
                'type'             => $type,
                'amount'           => $amount_foreign > 0 ? $amount_foreign : $amount_try,
                'to_amount'        => ($type == 'transfer' && $this->input->post('to_amount', TRUE)) ? (float)$this->input->post('to_amount', TRUE) : null,
                'currency'         => $currency,
                'exchange_rate'    => $exchange_rate,
                'amount_try'       => $amount_try,
                'transaction_date' => $this->input->post('transaction_date', TRUE),
                'description'      => $this->input->post('description', TRUE),
                'notes'            => $this->input->post('notes', TRUE),
            ];
            $this->Transaction_model->update($id, $update, $this->user_id);
            $this->log('UPDATE', 'hareketler', $id, (array)$transaction, $update);
            $this->session->set_flashdata('success', 'Güncellendi.');
            redirect('accounting/index');
        }
        $data['transaction']  = $transaction;
        $data['categories']   = $this->Category_model->get_all($this->user_id);
        $data['cashboxes']    = $this->Cashbox_model->get_all($this->user_id);
        $data['all_cashboxes']= $this->Cashbox_model->get_all_admin();
        $data['title']        = 'İşlemi Düzenle';
        $this->_view('panel/accounting/form', $data);
    }

    public function delete($id) {
        $t = $this->Transaction_model->get_one($id, $this->user_id);
        if ($t) {
            $this->Transaction_model->delete($id, $this->user_id);
            if ($t->is_shared) {
                $this->load->model('Debt_model');
                $this->Debt_model->delete_by_transaction($id);
            }
            $this->log('DELETE', 'hareketler', $id, (array)$t, null);
        }
        $this->session->set_flashdata('success', 'Silindi.');
        redirect('accounting/index');
    }

    // --- Import ---
    public function import_preview() {
        if (empty($_FILES['import_file']['tmp_name'])) {
            $this->session->set_flashdata('error', 'Lütfen bir CSV dosyası seçin.');
            redirect('accounting/index');
        }
        
        $file = $_FILES['import_file']['tmp_name'];
        $handle = fopen($file, "r");
        $data = [];
        $header_skipped = false;
        
        if ($handle !== FALSE) {
            // UTF-8 BOM'u atla, ayracı (TR Excel ';' kullanır) otomatik algıla
            $first = fgets($handle);
            $first = preg_replace('/^\xEF\xBB\xBF/', '', (string)$first);
            $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
            rewind($handle);
            if (fread($handle, 3) !== "\xEF\xBB\xBF") rewind($handle);

            while (($row = fgetcsv($handle, 1000, $delim)) !== FALSE) {
                if (!$header_skipped) {
                    $header_skipped = true;
                    continue; // Skip header row assuming standard CSV
                }
                
                // Beklenen format: Tarih, Açıklama, Tutar, Tür(Gelir/Gider)
                if (count($row) >= 4) {
                    $ts = strtotime(str_replace(['.', '/'], '-', trim($row[0])));
                    if (!$ts) continue;
                    $date = date('Y-m-d', $ts);
                    $desc = trim($row[1]);
                    $raw  = preg_replace('/[^\d,.\-]/', '', $row[2]);
                    // "1.234,56" (TR) ve "1,234.56" (EN) formatlarını destekle
                    if (strpos($raw, ',') !== false && strpos($raw, '.') !== false) {
                        $raw = strrpos($raw, ',') > strrpos($raw, '.')
                            ? str_replace(['.', ','], ['', '.'], $raw)
                            : str_replace(',', '', $raw);
                    } else {
                        $raw = str_replace(',', '.', $raw);
                    }
                    $amt  = abs((float)$raw);
                    $tval = mb_strtolower(trim($row[3]), 'UTF-8');
                    $type = in_array($tval, ['gelir', 'income']) ? 'income' : 'expense';
                    
                    if ($amt > 0) {
                        $data[] = [
                            'transaction_date' => $date,
                            'description'      => $desc,
                            'amount_try'       => $amt,
                            'type'             => $type
                        ];
                    }
                }
            }
            fclose($handle);
        }
        
        // Save to session for preview display and save
        $this->session->set_userdata('import_data', $data);
        
        echo json_encode(['status' => 'success', 'data' => $data]);
        exit;
    }

    public function import_save() {
        $import_data = $this->session->userdata('import_data');
        if (empty($import_data)) {
            $this->session->set_flashdata('error', 'İçe aktarılacak veri bulunamadı veya oturum süresi doldu.');
            redirect('accounting/index');
        }
        
        $inserts = [];
        $cashbox_id = $this->input->post('default_cashbox_id', TRUE) ?: null;
        if ($cashbox_id && !$this->Cashbox_model->get_one($cashbox_id, $this->user_id)) {
            $cashbox_id = null;
        }
        
        foreach ($import_data as $row) {
            $inserts[] = [
                'user_id'          => $this->user_id,
                'cashbox_id'       => $cashbox_id,
                'type'             => $row['type'],
                'amount'           => $row['amount_try'],
                'amount_try'       => $row['amount_try'],
                'currency'         => 'TRY',
                'exchange_rate'    => 1,
                'transaction_date' => $row['transaction_date'],
                'description'      => $row['description'],
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s')
            ];
        }
        
        if (count($inserts) > 0) {
            $this->db->insert_batch('transactions', $inserts);
            $this->log('IMPORT', 'hareketler', null, null, ['count' => count($inserts)]);
            $this->session->set_flashdata('success', count($inserts) . ' işlem başarıyla içe aktarıldı.');
        }
        
        $this->session->unset_userdata('import_data');
        redirect('accounting/index');
    }

    // --- Categories ---
    public function categories() {
        $data['categories'] = $this->Category_model->get_all($this->user_id);
        $data['title']      = 'Kategoriler';
        $this->_view('panel/accounting/categories', $data);
    }

    public function add_category() {
        $name = $this->input->post('name', TRUE);
        $type = $this->input->post('type', TRUE);
        if ($name && in_array($type, ['income', 'expense'], true)) {
            $id = $this->Category_model->create(['name' => $name, 'type' => $type], $this->user_id);
            $this->log('CREATE', 'kategoriler', $id, null, ['name' => $name, 'type' => $type]);
        }
        redirect('accounting/categories');
    }

    public function delete_category($id) {
        $cat = $this->Category_model->get_one($id, $this->user_id);
        if ($cat) {
            $this->Category_model->delete($id, $this->user_id);
            $this->log('DELETE', 'kategoriler', $id, (array)$cat, null);
        }
        redirect('accounting/categories');
    }

    // --- Cashboxes ---
    public function cashboxes() {
        $data['cashboxes'] = $this->Cashbox_model->get_all_with_balances($this->user_id);
        
        $system_users = $this->User_model->get_all();
        $data['system_users'] = array_filter($system_users, function($u) {
            return $u->id != $this->user_id;
        });

        $data['title']     = 'Kasalar';
        $this->_view('panel/accounting/cashboxes', $data);
    }

    public function add_cashbox() {
        $name     = $this->input->post('name', TRUE);
        $currency = $this->input->post('currency', TRUE) ?: 'TRY';
        $desc     = $this->input->post('description', TRUE);
        $is_shared = $this->input->post('is_shared', TRUE) ? 1 : 0;
        $shared_with_user_id = $this->input->post('shared_with_user_id', TRUE) ?: null;

        if ($name) {
            $id = $this->Cashbox_model->create([
                'name' => $name, 
                'currency' => $currency, 
                'description' => $desc,
                'is_shared' => $is_shared,
                'shared_with_user_id' => $is_shared ? $shared_with_user_id : null
            ], $this->user_id);
            $this->log('CREATE', 'kasalar', $id, null, ['name' => $name, 'is_shared' => $is_shared]);
        }
        redirect('accounting/cashboxes');
    }

    public function delete_cashbox($id) {
        $cb = $this->Cashbox_model->get_one($id, $this->user_id);
        if ($cb) {
            $this->Cashbox_model->delete($id, $this->user_id);
            $this->log('DELETE', 'kasalar', $id, (array)$cb, null);
        }
        redirect('accounting/cashboxes');
    }

    public function cashbox_detail($id) {
        $id = (int)$id;
        $cashbox = null;
        $all = $this->Cashbox_model->get_all_with_balances($this->user_id);
        foreach ($all as $c) {
            if ($c->id == $id) {
                $cashbox = $c;
                break;
            }
        }
        
        if (!$cashbox) {
            $this->session->set_flashdata('error', 'Kasa bulunamadı veya erişim yetkiniz yok.');
            redirect('accounting/cashboxes');
            return;
        }

        $data['cashbox'] = $cashbox;
        $data['transactions'] = $this->Transaction_model->get_by_cashbox($this->user_id, $id);
        $data['daily_chart'] = $this->Transaction_model->cashbox_daily_chart($this->user_id, $id);
        $data['title'] = 'Kasa Detayı: ' . $cashbox->name;

        $this->_view('panel/accounting/cashbox_detail', $data);
    }
}
