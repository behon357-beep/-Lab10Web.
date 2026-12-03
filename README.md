# Lab10Web — PHP OOP dan Framework Modular (Toko Barang)

Aplikasi manajemen inventori **Toko Barang** berbasis **PHP OOP (Object-Oriented Programming)** dan arsitektur modular. Proyek ini merupakan pengembangan lanjutan dari praktikum sebelumnya (LAB8 & LAB9) dengan menerapkan class library `Database`, class `Form` dinamis, template terpisah (`header.php` & `footer.php`), helper function, dan front-controller routing melalui `app.php`.

---

## 📋 Daftar Isi
1. [Kebutuhan Perangkat](#1-kebutuhan-perangkat)
2. [Instalasi & Konfigurasi Database](#2-instalasi--konfigurasi-database)
3. [Struktur Direktori](#3-struktur-direktori)
4. [Daftar Route Aplikasi](#4-daftar-route-aplikasi)
5. [Langkah Pengujian](#5-langkah-pengujian)
6. [Screenshot Hasil Praktikum](#6-screenshot-hasil-praktikum)
7. [Kendala dan Solusi](#7-kendala-dan-solusi)

---

## 1. Kebutuhan Perangkat
- **Web Server**: Apache (melalui XAMPP / Laragon)
- **PHP**: Versi 7.4 atau 8.x (ekstensi `mysqli` aktif)
- **Database**: MySQL / MariaDB
- **Browser**: Google Chrome / Microsoft Edge / Firefox
- **Editor**: Visual Studio Code

---

## 2. Instalasi & Konfigurasi Database

1. Salin folder proyek ke dalam direktori `htdocs` (misalnya `C:\xampp\htdocs\lab8_php_database`).
2. Jalankan service **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database bernama `latihan1` dan tabel `data_barang`:
   ```sql
   CREATE DATABASE IF NOT EXISTS latihan1;
   USE latihan1;

   CREATE TABLE IF NOT EXISTS data_barang (
       id_barang INT AUTO_INCREMENT PRIMARY KEY,
       nama VARCHAR(100) NOT NULL,
       kategori VARCHAR(50) NOT NULL,
       harga_jual INT NOT NULL,
       harga_beli INT NOT NULL,
       stok INT NOT NULL DEFAULT 0,
       gambar VARCHAR(255) DEFAULT NULL
   );
   ```
4. Konfigurasi koneksi berada pada file `config/Database.php`:
   ```php
   private function getConfig()
   {
       $this->host     = 'localhost';
       $this->user     = 'root';
       $this->password = '';
       $this->db_name  = 'latihan1';
   }
   ```
5. Buka aplikasi melalui browser:
   - Aplikasi utama: `http://localhost/lab8_php_database/app.php`
   - Login default (opsional): `admin` / `admin123`

---

## 3. Struktur Direktori

```text
lab8_php_database/
├── app.php                      # Front controller & router utama (OOP)
├── index.php                    # Versi lama (LAB8, tetap dipertahankan)
├── README.md                    # Dokumentasi laporan praktikum
├── assets/
│   └── style.css                # Stylesheet tampilan aplikasi
├── config/
│   ├── Database.php             # Class OOP Database (koneksi & CRUD MySQLi)
│   ├── Form.php                 # Class OOP Form dinamis
│   └── koneksi.php              # Koneksi prosedural lama (referensi LAB8)
├── helpers/
│   └── function.php             # Fungsi pembantu (db_count, db_sum, rupiah, flash, pagination)
├── latihan_oop/
│   ├── mobil.php                # Latihan Class & Object (Mobil)
│   └── form_input.php           # Latihan Penggunaan Class Form
├── modules/
│   ├── auth/
│   │   ├── login.php            # Halaman & proses login
│   │   └── logout.php           # Proses logout & hapus session
│   └── user/
│       ├── list.php             # Tampil data barang + pencarian & paginasi
│       ├── tambah_view.php      # Tambah barang menggunakan class Form & Database
│       ├── ubah_view.php        # Ubah barang menggunakan class Form & Database
│       ├── hapus_action.php     # Hapus barang menggunakan class Database
│       ├── tambah.php           # Versi lama (referensi LAB8)
│       ├── ubah.php             # Versi lama (referensi LAB8)
│       └── hapus.php            # Versi lama (referensi LAB8)
├── screenshots/                 # Folder penyimpanan gambar screenshot laporan
└── views/
    ├── header.php               # Template bagian atas & navigasi utama
    ├── footer.php               # Template bagian bawah
    └── dashboard.php            # Halaman statistik dashboard
```

---

## 4. Daftar Route Aplikasi

Semua halaman aplikasi utama diakses melalui `app.php` dengan parameter `?page=`:

| URL / Route | File Target | Keterangan |
|---|---|---|
| `app.php` atau `app.php?page=dashboard` | `views/dashboard.php` | Menampilkan ringkasan total barang, stok, nilai inventori, per kategori, dan stok terendah |
| `app.php?page=list` | `modules/user/list.php` | Menampilkan daftar barang dengan fitur pencarian (`?q=`) dan paginasi (`?p=`) |
| `app.php?page=tambah` | `modules/user/tambah_view.php` | Form tambah barang menggunakan class `Form` dan simpan ke database via `$db->insert()` |
| `app.php?page=ubah&id={id}` | `modules/user/ubah_view.php` | Form ubah barang menggunakan class `Form` (`$db->get()` & `$db->update()`) |
| `app.php?page=hapus&id={id}` | `modules/user/hapus_action.php` | Menghapus data barang via `$db->delete()` dan menampilkan flash message |
| `app.php?page=login` | `modules/auth/login.php` | Halaman login user |
| `app.php?page=logout` | `modules/auth/logout.php` | Mengakhiri session login |
| `app.php?page=404` | Inline 404 pada `app.php` | Halaman error 404 ketika rute tidak ditemukan |

**Halaman Latihan OOP Mandiri:**
- `latihan_oop/mobil.php` — Demonstrasi `class Mobil` dan pembuatan beberapa object independen.
- `latihan_oop/form_input.php` — Demonstrasi `class Form` untuk input `text`, `email`, `password`, `radio`, `select`, `checkbox`, dan `textarea`.

---

## 5. Langkah Pengujian

1. **Pengujian Class Mobil**: Buka `http://localhost/lab8_php_database/latihan_oop/mobil.php`, pastikan data `$mobilA` (sebelum & sesudah `gantiWarna("Merah")`) dan `$mobilB` tampil independen.
2. **Pengujian Class Form**: Buka `http://localhost/lab8_php_database/latihan_oop/form_input.php`, isi semua field termasuk radio, select, dan checkbox, lalu klik **Simpan Data** untuk memastikan data terkirim dan di-escape dengan aman.
3. **Pengujian Koneksi Database & Dashboard**: Buka `http://localhost/lab8_php_database/app.php`, pastikan statistik barang terbaca dari database `latihan1`.
4. **Pengujian Routing & 404**: Uji berpindah menu lewat navbar (`Dashboard`, `Data Barang`, `Tambah Barang`) serta akses `app.php?page=404` untuk memastikan halaman 404 tampil.
5. **Pengujian CRUD**:
   - **Create**: Tambah barang baru pada `?page=tambah`, pastikan data tersimpan dan flash message sukses muncul.
   - **Read & Search**: Cari barang pada `?page=list` menggunakan kotak pencarian.
   - **Update**: Klik **Ubah** pada salah satu barang, ubah stok/harga, lalu simpan.
   - **Delete**: Klik **Hapus**, konfirmasi, dan pastikan barang terhapus dari daftar.

---

## 6. Screenshot Hasil Praktikum

> Simpan semua file screenshot di dalam folder `screenshots/` dengan nama file sesuai di bawah ini agar otomatis tampil di GitHub.

### 6.1 Struktur Direktori
<img width="322" height="511" alt="Screenshot 2026-12-03 092119" src="https://github.com/user-attachments/assets/0e33b214-cf64-4265-bbad-7a92e7e86373" />


### 6.2 Class Mobil (OOP Dasar)
- **Kode `latihan_oop/mobil.php`:**
 <img width="502" height="393" alt="Screenshot 2026-12-03 092152" src="https://github.com/user-attachments/assets/490897f1-ac80-4c3c-9b3f-1a5d5568e8f5" />

- **Output Browser:**
  <img width="873" height="297" alt="image" src="https://github.com/user-attachments/assets/e1ddda65-bbe0-4bf9-8767-81a0324d3ae8" />


### 6.3 Class Form & Penggunaannya
- **Kode `config/Form.php`:**
<img width="687" height="673" alt="Screenshot 2026-12-03 092235" src="https://github.com/user-attachments/assets/727fe6a0-195c-4e90-9073-a457beee98f4" />

- **Kode `latihan_oop/form_input.php`:**
<img width="766" height="512" alt="Screenshot 2026-12-03 092320" src="https://github.com/user-attachments/assets/ad62c83a-e9da-4751-88d3-a42438cb7de1" />

- **Output Form & Hasil Submit di Browser:**
<img width="863" height="782" alt="image" src="https://github.com/user-attachments/assets/c1432623-d8e2-4924-8eba-60f553e5642a" />


### 6.4 Koneksi Database (Class `Database`)
- **Kode `config/Database.php`:**
 <img width="752" height="738" alt="Screenshot 2026-12-03 092409" src="https://github.com/user-attachments/assets/3e17b238-0498-43e5-b427-2e885efd267b" />


### 6.7 Hasil Pengujian CRUD
- **Read / Daftar Barang (`?page=list`):**
<img width="863" height="782" alt="Screenshot 2026-12-03 094340" src="https://github.com/user-attachments/assets/18b64192-0c6e-41ce-af33-27164e4545c9" />

- **Create / Tambah Barang (`?page=tambah`):**
 <img width="890" height="772" alt="image" src="https://github.com/user-attachments/assets/f6170b6a-309e-4d6d-b0fd-bfc00ed8d98d" />

- **Update / Ubah Barang (`?page=ubah&id=...`):**
 <img width="828" height="718" alt="image" src="https://github.com/user-attachments/assets/eb743538-19d2-460c-9335-9564ad4f5672" />

- **Delete / Hapus Barang (`?page=hapus&id=...`):**
  <img width="882" height="703" alt="image" src="https://github.com/user-attachments/assets/42fcc269-df44-46ac-9513-8e0c668216ed" />


---

## 7. Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| **CSS tidak terhubung di halaman modul** | Tag `<link>` memakai `BASE_URL` (`./app.php?`) sehingga path CSS menjadi `./app.php?assets/style.css` | Mengubah pemanggilan CSS di `views/header.php` menjadi path statis langsung `./assets/style.css` |
| **Navbar dan tabel tidak memiliki style** | Nama class di `header.php` & `list.php` (`.navbar`, `.table`) berbeda dengan selector di `assets/style.css` (`.site-header`, `.main-nav`, `.data-table`) | Menyesuaikan class HTML pada `views/header.php`, `views/footer.php`, `views/dashboard.php`, dan `modules/user/list.php` dengan `assets/style.css` |
| **Migrasi koneksi prosedural ke OOP** | Modul CRUD dan helper masih bergantung pada variabel global `$conn` (`mysqli_connect`) | Membuat class `Database` di `config/Database.php`, menginstansiasi `$db = new Database()` di `app.php`, serta memperbarui `helpers/function.php` dan seluruh modul CRUD agar menggunakan method `$db->insert()`, `$db->update()`, `$db->delete()`, `$db->get()`, dan `$db->fetchAll()` |
