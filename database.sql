-- Database Sistem Informasi Pencatatan dan Pencarian Arsip Dokumen
-- BPJS Ketenagakerjaan

CREATE DATABASE IF NOT EXISTS db_arsip_bpjs;
USE db_arsip_bpjs;

-- Tabel petugas/pengguna sistem
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_petugas VARCHAR(100) NOT NULL
);

-- Tabel arsip dokumen
CREATE TABLE arsip (
    id_arsip INT AUTO_INCREMENT PRIMARY KEY,
    kode_label VARCHAR(20) NOT NULL UNIQUE,
    nama_dokumen VARCHAR(150) NOT NULL,
    nama_peserta VARCHAR(100),
    no_peserta VARCHAR(30),
    kategori VARCHAR(50),
    tanggal_masuk DATE NOT NULL,
    lokasi_rak VARCHAR(50),
    keterangan TEXT,
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

-- Akun petugas contoh
-- Password asli: admin123 (di-hash dengan password_hash PHP saat pendaftaran nyata)
INSERT INTO users (username, password, nama_petugas) VALUES
('admin', '$2y$10$examplehashreplaceinapp', 'Petugas Arsip');
