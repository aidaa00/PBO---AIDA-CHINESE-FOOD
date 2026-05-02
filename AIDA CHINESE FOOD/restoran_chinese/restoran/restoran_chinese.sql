-- ============================================================
--  Golden Dragon — Database Setup
--  Import via phpMyAdmin atau: mysql -u root -p < restoran_chinese.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS restoran_chinese
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE restoran_chinese;

CREATE TABLE IF NOT EXISTS penjualan (
  id            INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
  nama_pembeli  VARCHAR(120)    NOT NULL,
  nama_makanan  VARCHAR(150)    NOT NULL,
  kategori      VARCHAR(60)     NOT NULL,
  jumlah        SMALLINT        NOT NULL DEFAULT 1,
  harga_satuan  DECIMAL(12,2)   NOT NULL,
  total_harga   DECIMAL(14,2)   NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO penjualan (nama_pembeli, nama_makanan, kategori, jumlah, harga_satuan, total_harga) VALUES
  ('Budi Santoso',     'Dim Sum Udang',          'Dim Sum',     3,  25000,   75000),
  ('Siti Rahayu',      'Mie Goreng Seafood',      'Mie & Bihun', 2,  45000,   90000),
  ('Andi Pratama',     'Nasi Goreng Spesial',     'Nasi',        1,  38000,   38000),
  ('Dewi Lestari',     'Sup Kepala Ikan',         'Sup',         2,  55000,  110000),
  ('Rizky Firmansyah', 'Udang Saus Tiram',        'Seafood',     1,  85000,   85000),
  ('Maya Sari',        'Ayam Goreng Mentega',     'Daging',      2,  42000,   84000),
  ('Hendra Gunawan',   'Teh Tarik',               'Minuman',     4,  15000,   60000),
  ('Linda Kusuma',     'Kue Lapis Legit',         'Dessert',     1,  35000,   35000),
  ('Fajar Nugraha',    'Bihun Goreng Cah Kangkung','Mie & Bihun',2,  32000,   64000),
  ('Rini Wulandari',   'Bakpao Kacang',           'Dim Sum',     5,  12000,   60000);
