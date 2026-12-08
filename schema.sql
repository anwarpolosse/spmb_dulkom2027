CREATE DATABASE IF NOT EXISTS spmb_smkmaarif CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE spmb_smkmaarif;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS applicants (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  registration_no VARCHAR(30) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  nisn VARCHAR(20) NOT NULL,
  nik VARCHAR(20) NOT NULL,
  gender ENUM('Laki-laki','Perempuan') NOT NULL,
  birth_place VARCHAR(80) NOT NULL,
  birth_date DATE NOT NULL,
  religion VARCHAR(30) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  email VARCHAR(120) DEFAULT NULL,
  address TEXT NOT NULL,
  origin_school VARCHAR(150) NOT NULL,
  parent_name VARCHAR(120) NOT NULL,
  parent_phone VARCHAR(25) NOT NULL,
  major VARCHAR(80) NOT NULL,
  photo_path VARCHAR(255) DEFAULT NULL,
  kk_path VARCHAR(255) DEFAULT NULL,
  birth_cert_path VARCHAR(255) DEFAULT NULL,
  diploma_path VARCHAR(255) DEFAULT NULL,
  status ENUM('Menunggu','Diverifikasi','Diterima','Tidak Diterima') NOT NULL DEFAULT 'Menunggu',
  admin_note TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_major (major),
  INDEX idx_name (full_name)
);

CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(80) PRIMARY KEY,
  setting_value TEXT NOT NULL
);

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('registration_open','1'),
('whatsapp','6281234567890'),
('instagram','@smkmaarifnu2karanglewas'),
('school_address','Jl. Syekh Maqdum Wali, Pasir Kulon, Kecamatan Karanglewas, Kabupaten Banyumas'),
('announcement','Selamat datang di SPMB SMK Ma’arif NU 2 Karanglewas Tahun Pelajaran 2027/2028.');
