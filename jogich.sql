-- ============================================================
-- JOGICH SISTEMI — Veritabani Kurulum SQL
-- ============================================================
CREATE DATABASE IF NOT EXISTS `jogich` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jogich`;

-- KULLANICILAR
CREATE TABLE IF NOT EXISTS kullanicilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(191) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  first_name VARCHAR(100) NULL,
  last_name  VARCHAR(100) NULL,
  role ENUM('admin','user_a','user_b','user_c') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- LOGLAR
CREATE TABLE IF NOT EXISTS loglar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  action VARCHAR(100),
  module VARCHAR(100),
  record_id INT,
  old_value TEXT,
  new_value TEXT,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id) ON DELETE SET NULL
);

-- MESAJLAR
CREATE TABLE IF NOT EXISTS mesajlar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sender_id INT NOT NULL,
  receiver_id INT NOT NULL,
  body TEXT NOT NULL,
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sender_id) REFERENCES kullanicilar(id),
  FOREIGN KEY (receiver_id) REFERENCES kullanicilar(id)
);

-- SIFRE YONETICISI
CREATE TABLE IF NOT EXISTS sifre_kasasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  site_name VARCHAR(255),
  site_url VARCHAR(500),
  username VARCHAR(255),
  email VARCHAR(255),
  phone VARCHAR(50),
  password_encrypted TEXT,
  is_rotating TINYINT(1) DEFAULT 0,
  verify_method VARCHAR(100),
  email_verified TINYINT(1) DEFAULT 0,
  account_opened_at DATE,
  account_closed_at DATE,
  close_requested TINYINT(1) DEFAULT 0,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- SIFRE GECMISI
CREATE TABLE IF NOT EXISTS sifre_gecmisi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vault_id INT NOT NULL,
  old_password_encrypted TEXT,
  changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vault_id) REFERENCES sifre_kasasi(id) ON DELETE CASCADE
);

-- KATEGORILER
CREATE TABLE IF NOT EXISTS kategoriler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  type ENUM('income','expense','debt','receivable','other') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- KASALAR
CREATE TABLE IF NOT EXISTS kasalar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  currency VARCHAR(10) DEFAULT 'TRY',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- GELIR / GIDER / HAREKETLER
CREATE TABLE IF NOT EXISTS hareketler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  cashbox_id INT,
  category_id INT,
  type ENUM('income','expense','capital','transfer','other') NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  currency VARCHAR(10) DEFAULT 'TRY',
  exchange_rate DECIMAL(15,6) DEFAULT 1.000000,
  amount_try DECIMAL(15,2),
  transaction_date DATE NOT NULL,
  transaction_time TIME,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id),
  FOREIGN KEY (cashbox_id) REFERENCES kasalar(id) ON DELETE SET NULL,
  FOREIGN KEY (category_id) REFERENCES kategoriler(id) ON DELETE SET NULL
);

-- BORC / ALACAK
CREATE TABLE IF NOT EXISTS borclar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  cashbox_id INT,
  category_id INT,
  type ENUM('debt','receivable') NOT NULL,
  counterparty VARCHAR(255),
  principal DECIMAL(15,2) NOT NULL,
  remaining_principal DECIMAL(15,2),
  currency VARCHAR(10) DEFAULT 'TRY',
  exchange_rate DECIMAL(15,6) DEFAULT 1.000000,
  interest_rate DECIMAL(5,2) DEFAULT 0,
  monthly_installment DECIMAL(15,2),
  due_date DATE,
  taken_at DATE,
  is_closed TINYINT(1) DEFAULT 0,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id),
  FOREIGN KEY (cashbox_id) REFERENCES kasalar(id) ON DELETE SET NULL,
  FOREIGN KEY (category_id) REFERENCES kategoriler(id) ON DELETE SET NULL
);

-- BORC TAKSIT ODEMELERI
CREATE TABLE IF NOT EXISTS borc_odemeleri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  debt_id INT NOT NULL,
  user_id INT NOT NULL,
  payment_amount DECIMAL(15,2),
  payment_date DATE,
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (debt_id) REFERENCES borclar(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- KAZANC HEDEFLERI
CREATE TABLE IF NOT EXISTS gelir_hedefleri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255),
  target_amount DECIMAL(15,2),
  currency VARCHAR(10) DEFAULT 'TRY',
  period ENUM('monthly','yearly','custom') DEFAULT 'monthly',
  start_date DATE,
  end_date DATE,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- ALISVERIS LISTELERI
CREATE TABLE IF NOT EXISTS alisveris_listeleri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  category_id INT,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id),
  FOREIGN KEY (category_id) REFERENCES kategoriler(id) ON DELETE SET NULL
);

-- ALISVERIS LISTESI KALEMLERI
CREATE TABLE IF NOT EXISTS alisveris_kalemleri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  list_id INT NOT NULL,
  user_id INT NOT NULL,
  item_name VARCHAR(255),
  quantity DECIMAL(10,2),
  unit VARCHAR(50),
  price DECIMAL(15,2),
  currency VARCHAR(10) DEFAULT 'TRY',
  is_purchased TINYINT(1) DEFAULT 0,
  purchased_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (list_id) REFERENCES alisveris_listeleri(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- AMORTISATI TAKIP
CREATE TABLE IF NOT EXISTS varlik_amortismani (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  asset_name VARCHAR(255),
  purchase_date DATE,
  purchase_price DECIMAL(15,2),
  currency VARCHAR(10) DEFAULT 'TRY',
  exchange_rate DECIMAL(15,6) DEFAULT 1.000000,
  useful_life_years INT,
  salvage_value DECIMAL(15,2) DEFAULT 0,
  depreciation_method ENUM('straight_line','declining_balance') DEFAULT 'straight_line',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- TAKIP LISTESI
CREATE TABLE IF NOT EXISTS takipciler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  type VARCHAR(100),
  start_date DATE,
  expiry_date DATE,
  reminder_days_before INT DEFAULT 7,
  cost DECIMAL(15,2),
  currency VARCHAR(10) DEFAULT 'TRY',
  exchange_rate DECIMAL(15,6) DEFAULT 1.000000,
  status ENUM('active','expired','cancelled') DEFAULT 'active',
  linked_debt_id INT NULL,
  linked_transaction_id INT NULL,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- YAPILAN ISLER / PROJELER
CREATE TABLE IF NOT EXISTS isler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  type ENUM('github','website','freelance','other') DEFAULT 'other',
  url VARCHAR(500),
  github_repo VARCHAR(500),
  cost DECIMAL(15,2),
  currency VARCHAR(10) DEFAULT 'TRY',
  exchange_rate_at_time DECIMAL(15,6) DEFAULT 1.000000,
  intermediary VARCHAR(255),
  status ENUM('ongoing','completed','cancelled') DEFAULT 'ongoing',
  start_date DATE,
  end_date DATE,
  planned_end_date DATE,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- YAPILAN ISLER — GOREVLER
CREATE TABLE IF NOT EXISTS is_gorevleri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  work_id INT NOT NULL,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  is_completed TINYINT(1) DEFAULT 0,
  completed_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (work_id) REFERENCES isler(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id)
);

-- TODO LISTESI
CREATE TABLE IF NOT EXISTS yapilacaklar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  work_id INT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  due_date DATE,
  is_completed TINYINT(1) DEFAULT 0,
  completed_at TIMESTAMP NULL,
  is_shared TINYINT(1) DEFAULT 0,
  shared_with INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id),
  FOREIGN KEY (work_id) REFERENCES isler(id) ON DELETE SET NULL,
  FOREIGN KEY (shared_with) REFERENCES kullanicilar(id) ON DELETE SET NULL
);

-- ANA SAYFA MESAJLARI
CREATE TABLE IF NOT EXISTS anasayfa_mesajlari (
  id INT AUTO_INCREMENT PRIMARY KEY,
  added_by INT NOT NULL,
  message TEXT NOT NULL,
  show_from TIME,
  show_to TIME,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (added_by) REFERENCES kullanicilar(id)
);

-- BILDIRIM MESAJLARI
CREATE TABLE IF NOT EXISTS bildirim_mesajlari (
  id INT AUTO_INCREMENT PRIMARY KEY,
  added_by INT NOT NULL,
  message TEXT NOT NULL,
  min_interval_seconds INT DEFAULT 300,
  max_interval_seconds INT DEFAULT 900,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (added_by) REFERENCES kullanicilar(id)
);

-- NOTLAR (Notion-tarzı)
CREATE TABLE IF NOT EXISTS notlar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL DEFAULT 'Yeni Not',
  content LONGTEXT,
  color VARCHAR(20) DEFAULT 'default',
  icon VARCHAR(50) DEFAULT 'fa-file-alt',
  is_pinned TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES kullanicilar(id) ON DELETE CASCADE
);

-- ============================================================
-- ORNEK KULLANICILAR (sifre: "password123" bcrypt hash)
-- ============================================================
INSERT IGNORE INTO kullanicilar (email, password, role) VALUES
('admin@jogich.local',  'password123', 'admin'),
('hacker@jogich.local', 'password123', 'user_a'),
('soft@jogich.local',   'password123', 'user_b'),
('modern@jogich.local', 'password123', 'user_c');

-- Ornek bildirim mesajlari
INSERT IGNORE INTO bildirim_mesajlari (added_by, message, min_interval_seconds, max_interval_seconds, is_active) VALUES
(1, 'Hedeflerinize odaklanin!', 300, 600, 1),
(1, 'Guzel is cikariyor!', 400, 800, 1),
(1, 'Verilerinizi guncel tutun.', 500, 900, 1);

-- ============================================================
-- CRAFT MODULE TABLES
-- ============================================================

CREATE TABLE IF NOT EXISTS `craft_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `platform` varchar(50) DEFAULT 'instagram',
  `post_date` datetime DEFAULT NULL,
  `status` enum('idea','preparing','published') DEFAULT 'idea',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `craft_interactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `channel` varchar(100) DEFAULT 'instagram',
  `interaction_date` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','ordered','cancelled') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `craft_suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `craft_materials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `stock` decimal(10,2) DEFAULT 0.00,
  `unit` varchar(50) DEFAULT 'adet',
  `price` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `craft_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `sale_price` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `craft_product_materials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `material_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `craft_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `deadline` datetime DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `cost` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `craft_order_tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `task_name` varchar(255) NOT NULL,
  `estimated_hours` decimal(10,2) DEFAULT 0.00,
  `is_completed` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
