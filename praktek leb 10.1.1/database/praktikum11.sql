-- database/praktikum11.sql
-- Skema tabel users untuk Praktikum 11 (Autentikasi dan Manajemen Sesi PHP)

CREATE DATABASE IF NOT EXISTS `latihan1`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `latihan1`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh promosi akun menjadi admin setelah mendaftar melalui ?page=register
-- Ganti email di bawah dengan email akun yang sudah didaftarkan melalui form registrasi.
UPDATE `users`
SET `role` = 'admin'
WHERE `email` = 'admin@example.com';
