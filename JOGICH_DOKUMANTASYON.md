# JOGICH — Sistem Dokümantasyonu

> **Framework:** CodeIgniter 3 (PHP)  
> **Veritabanı:** MySQL — `jogich`  
> **Tema Sistemi:** Hacker (user_a), Soft (user_b)  
> **Şifreleme:** AES-256-CBC (Vault)

---

## 📌 Kullanıcı Rolleri

| Rol | Açıklama | Tema | Dashboard |
|-----|---------|------|-----------|
| `admin` | Tüm verilere erişim | — | `/admin` |
| `user_a` | Kişisel panel kullanıcısı | Hacker | `/panel` |
| `user_b` | Kişisel panel kullanıcısı | Soft | `/panel` |

**Örnek Kullanıcılar** (şifre: `password123`):

| E-posta | Rol |
|---------|-----|
| admin@jogich.local | admin |
| hacker@jogich.local | user_a |
| soft@jogich.local | user_b |

---

## 🗺️ Route Haritası

| URL | Controller | Method | Açıklama |
|-----|-----------|--------|----------|
| `/` | Auth | index | Login sayfası (default) |
| `/login` | Auth | index | Login sayfası |
| `/logout` | Auth | logout | Çıkış |
| `/admin` | Admin | dashboard | Admin paneli |
| `/admin/logs` | Admin | logs | Sistem logları |
| `/admin/transactions` | Admin | transactions | Tüm hareketler |
| `/admin/debts` | Admin | debts | Tüm borçlar |
| `/admin/vault` | Admin | vault | Tüm şifre kasası |
| `/admin/works` | Admin | works | Tüm projeler |
| `/admin/todos` | Admin | todos | Tüm yapılacaklar |
| `/admin/messages` | Admin | messages | Tüm mesajlar |
| `/admin/users` | Admin | users | Kullanıcılar |
| `/panel` | Panel | dashboard | Kullanıcı paneli |
| `/panel/get_deadline_data` | Panel | get_deadline_data | JSON: deadline verisi |
| `/panel/get_notifications` | Panel | get_notifications | JSON: bildirimler |
| `/accounting/index` | Accounting | index | Gelir/Gider listesi |
| `/accounting/create` | Accounting | create | Hareket oluştur |
| `/accounting/edit/:id` | Accounting | edit | Hareket düzenle |
| `/accounting/delete/:id` | Accounting | delete | Hareket sil |
| `/accounting/categories` | Accounting | categories | Kategoriler |
| `/accounting/add_category` | Accounting | add_category | Kategori ekle |
| `/accounting/delete_category/:id` | Accounting | delete_category | Kategori sil |
| `/accounting/cashboxes` | Accounting | cashboxes | Kasalar |
| `/accounting/add_cashbox` | Accounting | add_cashbox | Kasa ekle |
| `/accounting/delete_cashbox/:id` | Accounting | delete_cashbox | Kasa sil |
| `/debts/index` | Debts | index | Borç/Alacak listesi |
| `/debts/create` | Debts | create | Borç oluştur |
| `/debts/edit/:id` | Debts | edit | Borç düzenle |
| `/debts/delete/:id` | Debts | delete | Borç sil |
| `/debts/add_payment/:id` | Debts | add_payment | Ödeme kaydet |
| `/vault/index` | Vault | index | Şifre kasası |
| `/vault/create` | Vault | create | Şifre ekle |
| `/vault/edit/:id` | Vault | edit | Şifre düzenle |
| `/vault/delete/:id` | Vault | delete | Şifre sil |
| `/vault/show_password/:id` | Vault | show_password | JSON: şifre göster |
| `/vault/history/:id` | Vault | history | Şifre geçmişi |
| `/todos/index` | Todos | index | Yapılacaklar |
| `/todos/create` | Todos | create | Todo oluştur |
| `/todos/edit/:id` | Todos | edit | Todo düzenle |
| `/todos/toggle/:id` | Todos | toggle | Tamamla/Geri al |
| `/todos/delete/:id` | Todos | delete | Todo sil |
| `/todos/share/:id` | Todos | share | Paylaş |
| `/todos/share_multiple` | Todos | share_multiple | Toplu paylaş |
| `/works/index` | Works | index | Projeler |
| `/works/create` | Works | create | Proje oluştur |
| `/works/edit/:id` | Works | edit | Proje düzenle |
| `/works/delete/:id` | Works | delete | Proje sil |
| `/works/add_task/:id` | Works | add_task | Görev ekle |
| `/works/toggle_task/:id` | Works | toggle_task | Görevi tamamla |
| `/works/delete_task/:id` | Works | delete_task | Görev sil |
| `/shopping/index` | Shopping | index | Alışveriş listeleri |
| `/shopping/create_list` | Shopping | create_list | Liste oluştur |
| `/shopping/view_list/:id` | Shopping | view_list | Liste görüntüle |
| `/shopping/add_item/:id` | Shopping | add_item | Ürün ekle |
| `/shopping/toggle_item/:id` | Shopping | toggle_item | Satın alındı |
| `/shopping/delete_item/:id` | Shopping | delete_item | Ürün sil |
| `/shopping/delete_list/:id` | Shopping | delete_list | Liste sil |
| `/tracker/index` | Tracker | index | Takip listesi |
| `/tracker/create` | Tracker | create | Takip oluştur |
| `/tracker/edit/:id` | Tracker | edit | Takip düzenle |
| `/tracker/delete/:id` | Tracker | delete | Takip sil |
| `/goals/index` | Goals | index | Hedefler |
| `/goals/create` | Goals | create | Hedef oluştur |
| `/goals/edit/:id` | Goals | edit | Hedef düzenle |
| `/goals/delete/:id` | Goals | delete | Hedef sil |
| `/amortization/index` | Amortization | index | Amortisman |
| `/amortization/create` | Amortization | create | Varlık ekle |
| `/amortization/edit/:id` | Amortization | edit | Varlık düzenle |
| `/amortization/delete/:id` | Amortization | delete | Varlık sil |
| `/messages/index` | Messages | index | Mesajlaşma |
| `/messages/send` | Messages | send | Mesaj gönder |
| `/clock` | Clock | index | Saat/Zamanlayıcı |

---

## 🎛️ Controller → Model → Veritabanı → View Bağlantıları

### 1. Auth (Giriş/Çıkış)

```
Controller:  application/controllers/Auth.php
Extends:     CI_Controller
Models:      User_model, Log_model
DB Tabloları: users, logs
Views:       auth/login.php
Assets:      assets/front extra/Creative Login Form/ (style.css, script.js)
```

| Method | İşlem | Model Metodu | DB Tablosu |
|--------|-------|-------------|------------|
| `index()` | Login formu göster | — | — |
| `do_login()` | Giriş doğrula | `User_model->get_by_email()` | users |
| `do_login()` | Giriş logla | `Log_model->record()` | logs |
| `logout()` | Çıkış logla | `Log_model->record()` | logs |

---

### 2. Admin (Yönetim Paneli)

```
Controller:  application/controllers/Admin.php
Extends:     MY_Controller (admin rolü zorunlu)
Models:      User_model, Transaction_model, Debt_model, Vault_model,
             Category_model, Cashbox_model, Goal_model, Shopping_model,
             Amortization_model, Tracker_model, Work_model, Todo_model,
             Message_model, Log_model
DB Tabloları: TÜM TABLOLAR (admin tüm verilere erişir)
Views:       admin/layout.php + admin/*.php
```

| Method | View | Kullandığı Model Metotları |
|--------|------|---------------------------|
| `dashboard()` | admin/dashboard | `User_model->get_all()`, `Transaction_model->get_all_admin()`, `Debt_model->get_all_admin()` |
| `logs()` | admin/logs | `Log_model->get_filtered()` |
| `transactions()` | admin/transactions | `Transaction_model->get_all_admin()` |
| `debts()` | admin/debts | `Debt_model->get_all_admin()` |
| `vault()` | admin/vault | `Vault_model->get_all_admin()` |
| `works()` | admin/works | `Work_model->get_all_admin()` |
| `todos()` | admin/todos | `Todo_model->get_all_admin()` |
| `messages()` | admin/messages | `Message_model->get_all_admin()` |
| `users()` | admin/users | `User_model->get_all()` |

---

### 3. Panel (Kullanıcı Paneli)

```
Controller:  application/controllers/Panel.php
Extends:     MY_Controller (user rolü zorunlu)
Models:      Work_model, Todo_model, Transaction_model, Debt_model,
             Tracker_model, Message_model, User_model, Log_model
DB Tabloları: works, todos, transactions, debts, trackers, messages,
             users, home_messages, notification_messages
Views:       panel/layout.php + panel/dashboard.php
```

| Method | İşlem | Kullandığı Model Metotları |
|--------|-------|---------------------------|
| `dashboard()` | Ana panel | `Work_model->get_all()`, `Work_model->get_nearest_deadline()`, `Transaction_model->monthly_summary()`, `Debt_model->monthly_totals()`, `Tracker_model->get_expiring_soon()`, `Message_model->unread_count()` |
| `get_deadline_data()` | JSON deadline | `Work_model->get_ongoing_with_deadline()` |
| `get_notifications()` | JSON bildirim | notification_messages tablosundan |

---

### 4. Accounting (Muhasebe)

```
Controller:  application/controllers/Accounting.php
Extends:     MY_Controller
Models:      Transaction_model, Category_model, Cashbox_model,
             Message_model, User_model, Log_model
DB Tabloları: transactions, categories, cashboxes, messages, users, logs
Views:       panel/layout.php + panel/accounting/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/accounting/index | `Transaction_model->get_all()`, `daily_chart()`, `category_chart()`, `monthly_summary()` |
| `create()` | panel/accounting/form | `Transaction_model->create()` |
| `edit($id)` | panel/accounting/form | `Transaction_model->get_one()`, `update()` |
| `delete($id)` | redirect | `Transaction_model->delete()` |
| `categories()` | panel/accounting/categories | `Category_model->get_all()` |
| `add_category()` | redirect | `Category_model->create()` |
| `delete_category($id)` | redirect | `Category_model->delete()` |
| `cashboxes()` | panel/accounting/cashboxes | `Cashbox_model->get_all()` |
| `add_cashbox()` | redirect | `Cashbox_model->create()` |
| `delete_cashbox($id)` | redirect | `Cashbox_model->delete()` |

---

### 5. Debts (Borç/Alacak)

```
Controller:  application/controllers/Debts.php
Extends:     MY_Controller
Models:      Debt_model, Category_model, Cashbox_model,
             Message_model, User_model, Log_model
DB Tabloları: debts, debt_payments, categories, cashboxes
Views:       panel/layout.php + panel/debts/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/debts/index | `Debt_model->get_all()`, `monthly_totals()` |
| `create()` | panel/debts/form | `Debt_model->create()` |
| `edit($id)` | panel/debts/form | `Debt_model->get_one()`, `get_payments()`, `update()` |
| `delete($id)` | redirect | `Debt_model->delete()` |
| `add_payment($debt_id)` | redirect | `Debt_model->add_payment()` (remaining_principal günceller) |

---

### 6. Vault (Şifre Kasası)

```
Controller:  application/controllers/Vault.php
Extends:     MY_Controller
Models:      Vault_model, Message_model, User_model, Log_model
DB Tabloları: password_vault, password_history
Şifreleme:   AES-256-CBC (IV tabanlı, base64 encoded)
Views:       panel/layout.php + panel/vault/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/vault/index | `Vault_model->get_all()` |
| `create()` | panel/vault/form | `Vault_model->create()` (şifreyi encrypt eder) |
| `edit($id)` | panel/vault/form | `Vault_model->update()` (eski şifreyi history'e kaydeder) |
| `delete($id)` | redirect | `Vault_model->delete()` |
| `show_password($id)` | JSON | `Vault_model->decrypt_password()` |
| `history($id)` | panel/vault/history | `Vault_model->get_history()` |

---

### 7. Todos (Yapılacaklar)

```
Controller:  application/controllers/Todos.php
Extends:     MY_Controller
Models:      Todo_model, Work_model, Message_model, User_model, Log_model
DB Tabloları: todos, works
Views:       panel/layout.php + panel/todos/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/todos/index | `Todo_model->get_all()` (kendi + paylaşılan) |
| `create()` | panel/todos/form | `Todo_model->create()` |
| `edit($id)` | panel/todos/form | `Todo_model->get_own()`, `update()` |
| `toggle($id)` | redirect | `Todo_model->toggle_complete()` |
| `delete($id)` | redirect | `Todo_model->delete()` |
| `share($id)` | redirect | `Todo_model->share()` (partner'a paylaş) |
| `share_multiple()` | redirect | `Todo_model->share_multiple()` |

---

### 8. Works (Projeler)

```
Controller:  application/controllers/Works.php
Extends:     MY_Controller
Models:      Work_model, Message_model, User_model, Log_model
DB Tabloları: works, work_tasks
Views:       panel/layout.php + panel/works/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/works/index | `Work_model->get_all()` |
| `create()` | panel/works/form | `Work_model->create()` |
| `edit($id)` | panel/works/form | `Work_model->get_one()`, `get_tasks()`, `task_progress()` |
| `delete($id)` | redirect | `Work_model->delete()` (görevleri cascade siler) |
| `add_task($work_id)` | redirect | `Work_model->add_task()` |
| `toggle_task($task_id)` | redirect | `Work_model->toggle_task()` |
| `delete_task($task_id)` | redirect | `Work_model->delete_task()` |

---

### 9. Shopping (Alışveriş)

```
Controller:  application/controllers/Shopping.php
Extends:     MY_Controller
Models:      Shopping_model, Category_model, Message_model, User_model, Log_model
DB Tabloları: shopping_lists, shopping_items, categories
Views:       panel/layout.php + panel/shopping/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/shopping/index | `Shopping_model->get_lists()` |
| `create_list()` | redirect | `Shopping_model->create_list()` |
| `view_list($id)` | panel/shopping/list | `Shopping_model->get_list()`, `get_items()` |
| `add_item($list_id)` | redirect | `Shopping_model->add_item()` |
| `toggle_item($item_id)` | redirect | `Shopping_model->toggle_purchased()` |
| `delete_item($item_id)` | redirect | `Shopping_model->delete_item()` |
| `delete_list($id)` | redirect | `Shopping_model->delete_list()` |

---

### 10. Tracker (Takip)

```
Controller:  application/controllers/Tracker.php
Extends:     MY_Controller
Models:      Tracker_model, Message_model, User_model, Log_model
DB Tabloları: trackers
Views:       panel/layout.php + panel/tracker/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/tracker/index | `Tracker_model->get_all()` |
| `create()` | panel/tracker/form | `Tracker_model->create()` |
| `edit($id)` | panel/tracker/form | `Tracker_model->get_one()`, `update()` |
| `delete($id)` | redirect | `Tracker_model->delete()` |

---

### 11. Goals (Hedefler)

```
Controller:  application/controllers/Goals.php
Extends:     MY_Controller
Models:      Goal_model, Transaction_model, Message_model, User_model, Log_model
DB Tabloları: income_goals, transactions
Views:       panel/layout.php + panel/goals/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/goals/index | `Goal_model->get_all()`, `Transaction_model->realized_income()` |
| `create()` | panel/goals/form | `Goal_model->create()` |
| `edit($id)` | panel/goals/form | `Goal_model->get_one()`, `update()` |
| `delete($id)` | redirect | `Goal_model->delete()` |

---

### 12. Amortization (Amortisman)

```
Controller:  application/controllers/Amortization.php
Extends:     MY_Controller
Models:      Amortization_model, Message_model, User_model, Log_model
DB Tabloları: assets_amortization
Views:       panel/layout.php + panel/amortization/*.php
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/amortization/index | `Amortization_model->get_all()`, `calculate_schedule()` |
| `create()` | panel/amortization/form | `Amortization_model->create()` |
| `edit($id)` | panel/amortization/form | `Amortization_model->get_one()`, `update()` |
| `delete($id)` | redirect | `Amortization_model->delete()` |

---

### 13. Messages (Mesajlaşma)

```
Controller:  application/controllers/Messages.php
Extends:     MY_Controller
Models:      Message_model, User_model, Log_model
DB Tabloları: messages, users
Views:       panel/layout.php + panel/messages.php
Not:         user_a ↔ user_b arası mesajlaşma
```

| Method | View | DB İşlemleri |
|--------|------|-------------|
| `index()` | panel/messages | `Message_model->get_conversation()`, `mark_read()` |
| `send()` | redirect | `Message_model->send()` |

---

### 14. Clock (Saat)

```
Controller:  application/controllers/Clock.php
Extends:     MY_Controller
Models:      —
DB Tabloları: —
Views:       panel/layout.php + clock/index.php
```

---

## 🗄️ Veritabanı Tabloları (20 Tablo)

### Tablo İlişki Haritası

```
users (1)
  ├── logs (N)
  ├── messages (N) — sender_id, receiver_id
  ├── password_vault (N)
  │     └── password_history (N)
  ├── categories (N)
  ├── cashboxes (N)
  ├── transactions (N) — cashbox_id, category_id
  ├── debts (N) — cashbox_id, category_id
  │     └── debt_payments (N)
  ├── income_goals (N)
  ├── shopping_lists (N) — category_id
  │     └── shopping_items (N)
  ├── assets_amortization (N)
  ├── trackers (N)
  ├── works (N)
  │     └── work_tasks (N)
  ├── todos (N) — work_id, shared_with
  ├── home_messages (N)
  └── notification_messages (N)
```

### Tablo Detayları

| # | Tablo | Sütunlar | Bağlı FK | Kullanan Model |
|---|-------|---------|----------|----------------|
| 1 | `users` | id, email, password, role, created_at, updated_at | — | User_model |
| 2 | `logs` | id, user_id, action, module, record_id, old_value, new_value, ip_address, created_at | users | Log_model |
| 3 | `messages` | id, sender_id, receiver_id, body, is_read, created_at | users×2 | Message_model |
| 4 | `password_vault` | id, user_id, site_name, site_url, username, email, phone, password_encrypted, is_rotating, verify_method, email_verified, account_opened_at, account_closed_at, close_requested, description, created_at, updated_at | users | Vault_model |
| 5 | `password_history` | id, vault_id, old_password_encrypted, changed_at | password_vault | Vault_model |
| 6 | `categories` | id, user_id, name, type, created_at | users | Category_model |
| 7 | `cashboxes` | id, user_id, name, currency, description, created_at | users | Cashbox_model |
| 8 | `transactions` | id, user_id, cashbox_id, category_id, type, amount, currency, exchange_rate, amount_try, transaction_date, transaction_time, description, created_at, updated_at | users, cashboxes, categories | Transaction_model |
| 9 | `debts` | id, user_id, cashbox_id, category_id, type, counterparty, principal, remaining_principal, currency, exchange_rate, interest_rate, monthly_installment, due_date, taken_at, is_closed, description, created_at, updated_at | users, cashboxes, categories | Debt_model |
| 10 | `debt_payments` | id, debt_id, user_id, payment_amount, payment_date, note, created_at | debts, users | Debt_model |
| 11 | `income_goals` | id, user_id, title, target_amount, currency, period, start_date, end_date, description, created_at | users | Goal_model |
| 12 | `shopping_lists` | id, user_id, name, category_id, description, created_at | users, categories | Shopping_model |
| 13 | `shopping_items` | id, list_id, user_id, item_name, quantity, unit, price, currency, is_purchased, purchased_at, created_at | shopping_lists, users | Shopping_model |
| 14 | `assets_amortization` | id, user_id, asset_name, purchase_date, purchase_price, currency, exchange_rate, useful_life_years, salvage_value, depreciation_method, description, created_at | users | Amortization_model |
| 15 | `trackers` | id, user_id, title, type, start_date, expiry_date, reminder_days_before, cost, currency, exchange_rate, status, linked_debt_id, linked_transaction_id, notes, created_at, updated_at | users | Tracker_model |
| 16 | `works` | id, user_id, title, type, url, github_repo, cost, currency, exchange_rate_at_time, intermediary, status, start_date, end_date, planned_end_date, description, created_at, updated_at | users | Work_model |
| 17 | `work_tasks` | id, work_id, user_id, title, is_completed, completed_at, created_at | works, users | Work_model |
| 18 | `todos` | id, user_id, work_id, title, description, due_date, is_completed, completed_at, is_shared, shared_with, created_at, updated_at | users, works | Todo_model |
| 19 | `home_messages` | id, added_by, message, show_from, show_to, is_active, created_at | users | (Panel controller) |
| 20 | `notification_messages` | id, added_by, message, min_interval_seconds, max_interval_seconds, is_active, created_at | users | (Panel controller) |

---

## 📁 View Dosyaları

### Auth
| Dosya | Kullanıldığı Yer |
|-------|-----------------|
| `views/auth/login.php` | Auth::index() |

### Admin Paneli
| Dosya | Kullanıldığı Yer |
|-------|-----------------|
| `views/admin/layout.php` | Tüm admin sayfaları (ana şablon) |
| `views/admin/dashboard.php` | Admin::dashboard() |
| `views/admin/logs.php` | Admin::logs() |
| `views/admin/transactions.php` | Admin::transactions() |
| `views/admin/debts.php` | Admin::debts() |
| `views/admin/vault.php` | Admin::vault() |
| `views/admin/works.php` | Admin::works() |
| `views/admin/todos.php` | Admin::todos() |
| `views/admin/messages.php` | Admin::messages() |
| `views/admin/users.php` | Admin::users() |

### Kullanıcı Paneli
| Dosya | Kullanıldığı Yer |
|-------|-----------------|
| `views/panel/layout.php` | Tüm panel sayfaları (ana şablon) |
| `views/panel/dashboard.php` | Panel::dashboard() |
| `views/panel/messages.php` | Messages::index() |
| `views/panel/accounting/index.php` | Accounting::index() |
| `views/panel/accounting/form.php` | Accounting::create(), edit() |
| `views/panel/accounting/categories.php` | Accounting::categories() |
| `views/panel/accounting/cashboxes.php` | Accounting::cashboxes() |
| `views/panel/debts/index.php` | Debts::index() |
| `views/panel/debts/form.php` | Debts::create(), edit() |
| `views/panel/vault/index.php` | Vault::index() |
| `views/panel/vault/form.php` | Vault::create(), edit() |
| `views/panel/vault/history.php` | Vault::history() |
| `views/panel/todos/index.php` | Todos::index() |
| `views/panel/todos/form.php` | Todos::create(), edit() |
| `views/panel/works/index.php` | Works::index() |
| `views/panel/works/form.php` | Works::create(), edit() |
| `views/panel/shopping/index.php` | Shopping::index() |
| `views/panel/shopping/list.php` | Shopping::view_list() |
| `views/panel/tracker/index.php` | Tracker::index() |
| `views/panel/tracker/form.php` | Tracker::create(), edit() |
| `views/panel/goals/index.php` | Goals::index() |
| `views/panel/goals/form.php` | Goals::create(), edit() |
| `views/panel/amortization/index.php` | Amortization::index() |
| `views/panel/amortization/form.php` | Amortization::create(), edit() |
| `views/clock/index.php` | Clock::index() |

---

## 🔐 Base Controller (MY_Controller)

```
Dosya:  application/core/MY_Controller.php
Extends: CI_Controller
```

**Otomatik işlemler:**
- Giriş kontrolü → giriş yapılmamışsa `/login`'e yönlendir
- Session'dan `user_id`, `role`, `theme` değerlerini yükle
- `Log_model` otomatik yüklenir
- `_require_admin()` → admin değilse panele yönlendir
- `_require_user()` → admin ise admin panele yönlendir
- `log()` → audit log kayıt metodu

---

## 📊 Özet

| Bileşen | Sayı |
|---------|------|
| Controller | 15 |
| Model | 14 |
| View dosyası | ~35 |
| DB tablosu | 20 |
| Route | 70+ |
| CSS dosyası | 3 (admin.css, hacker.css, soft.css) |
