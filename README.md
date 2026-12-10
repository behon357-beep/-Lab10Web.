# Toko Barang: Praktikum 11 (Autentikasi dan Manajemen Sesi PHP)

Aplikasi manajemen data barang berbasis PHP OOP dengan struktur modular (lanjutan Praktikum 10). Pada Praktikum 11 ditambahkan fitur **registrasi, login, logout, session, dan pembatasan hak akses (role)**. Login sebelumnya memakai akun tetap (`admin/admin123`), kini diganti dengan login berbasis database dengan password ter-hash.

## Kebutuhan Perangkat

- PHP 8.x dan Apache (XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan Visual Studio Code
- Ekstensi PHP `mysqli` (dengan `mysqlnd`) aktif

## Instalasi

1. Salin folder project ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buat database `latihan1` melalui phpMyAdmin.
4. Buat tabel `users` dan `data_barang` (lihat bagian Skema Database).
5. Buka `http://localhost/NAMA_FOLDER/` di browser (sesuaikan nama folder).

## Konfigurasi Database

Konfigurasi koneksi ada pada method `getConfig()` di `config/Database.php`:

| Pengaturan | Nilai |
|---|---|
| Host | `localhost` |
| Username | `root` |
| Password | (kosong) |
| Nama database | `latihan1` |

Sesuaikan dengan lingkungan lokal. Jangan mengunggah kredensial database produksi ke repository publik.

## Skema Database

Tabel `users`:

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```

| Kolom | Keterangan |
|---|---|
| `id` | Primary key, auto increment |
| `nama` | Nama pengguna |
| `email` | Unik, dipakai untuk login |
| `password_hash` | Hasil `password_hash()`, bukan password asli |
| `role` | `user` (default) atau `admin` |

Untuk menjadikan sebuah akun admin, ubah lewat phpMyAdmin (bukan lewat form registrasi):

```sql
UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
```

## Struktur Folder

<img width="360" height="745" alt="Screenshot 2026-12-10 101950" src="https://github.com/user-attachments/assets/d402f008-c2d3-48b8-80c8-4e4de372831a" />


## Daftar Route

Routing memakai query string `?page=...`. Sesuaikan tabel berikut dengan route yang terdaftar di `app.php`.

| Route | Akses | Keterangan |
|---|---|---|
| `?page=register` | Publik | Registrasi pengguna baru |
| `?page=login` | Publik | Login |
| `?page=logout` | Login | Menghapus session dan cookie |
| `?page=dashboard` | Login | Statistik dan data pengguna |
| `?page=list` | (sesuai desain) | Daftar barang |
| `?page=tambah` | Login | Tambah barang |
| `?page=ubah` | Login | Ubah barang |
| `?page=hapus` | Login | Hapus barang |
| `?page=profil` | Login | Profil dari session |
| (halaman admin) | Admin | Pengelolaan, ditolak 403 untuk role `user` |
| route lain | - | Menampilkan 404 |

## Fitur Keamanan

- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Query yang menerima input pengguna memakai prepared statement.
- `session_regenerate_id(true)` dipanggil setelah login berhasil.
- Session tidak menyimpan password maupun `password_hash`.
- Pesan gagal login bersifat umum agar tidak membocorkan email yang terdaftar.
- Data pengguna yang ditampilkan di HTML dilewatkan `htmlspecialchars()`.
- Pembatasan akses diperiksa di sisi server (`Auth::requireLogin()` dan `Auth::requireRole()`), bukan hanya dengan menyembunyikan menu.
- Role tidak dapat dipilih pada form registrasi publik; selalu `user`.

## Akun Uji

| Email | Role | Password |
|---|---|---|
| `admin@example.com` | admin | Dibuat sendiri saat registrasi, tidak dicantumkan di repository |
| `user@example.com` | user | Dibuat sendiri saat registrasi, tidak dicantumkan di repository |

## Langkah Menjalankan Aplikasi

1. Pastikan Apache dan MySQL aktif.
2. Buka halaman Registrasi dan buat akun.
3. Periksa di phpMyAdmin bahwa kolom `password_hash` berisi hash (diawali `$2y$`).
4. Login dengan akun tersebut, lalu dashboard akan terbuka.
5. (Opsional) Ubah role menjadi `admin` lewat SQL untuk menguji halaman admin.

## Skenario Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka halaman registrasi | Form tampil |
| 2 | Registrasi data kosong / email tidak valid | Ditolak server |
| 3 | Password kurang dari 8 karakter | Ditolak |
| 4 | Email sudah dipakai | Pesan "Email sudah terdaftar." |
| 5 | Registrasi valid | Data tersimpan, password berupa hash |
| 6 | Login password salah | Ditolak dengan pesan umum |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Akses dashboard tanpa login | Dialihkan ke login |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Logout lalu akses dashboard | Ditolak |
| 11 | Akses halaman tidak terdaftar | 404 |
| 12 | Role `user` membuka halaman admin | 403 |
| 13 | CRUD barang setelah login | Tetap berfungsi |

## Kendala dan Solusi

1. **Error saat memuat `Database.php` (method `sum()` ganda dan kurung kurawal berlebih).** Saat menambahkan method baru, method `sum()` tersalin dua kali dan ada `}` penutup berlebih sehingga muncul error *Cannot redeclare Database::sum()* dan *syntax error*. Solusi: menghapus method `sum()` duplikat dan satu kurung kurawal berlebih, lalu memastikan dua method baru berada di dalam class.
2. **Struktur project berbeda dengan contoh modul.** Modul memakai `class/`, `module/`, `template/` dan routing `PATH_INFO`, sedangkan project memakai `config/`, `modules/`, `views/` dan routing `?page=`. Solusi: menyesuaikan padanan folder dan pola redirect (`./?page=login`), serta mempertahankan kunci session lama (`logged_in`, `username`) agar fitur Praktikum 10 tidak rusak.
3. **Login lama memakai akun tetap.** Solusi: mengganti pengecekan `admin/admin123` dengan `findUserByEmail()` dan `password_verify()`.

