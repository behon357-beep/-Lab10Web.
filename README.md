## Praktikum 12: Integrasi REST API, JSON, dan Fetch

Pada Praktikum 12 ditambahkan endpoint JSON untuk data barang dan halaman demo yang memakai Fetch (AJAX), sehingga data dapat diambil dan dikirim tanpa memuat ulang halaman. Fitur Praktikum 10 dan 11 (CRUD, login, session, role) tidak dihapus.

### Struktur Folder

<img width="358" height="800" alt="Screenshot 2026-12-17 071353" src="https://github.com/user-attachments/assets/37e5947b-b10f-4b65-98e3-5ae6383c17ae" />

| File | Keterangan |
|---|---|
| `api/barang.php` | [BARU] Endpoint REST untuk tabel `data_barang` |
| `assets/js/barang-api.js` | [BARU] Kode Fetch: ambil daftar, kirim form, hapus |
| `modules/user/api-demo.php` | [BARU] Halaman demo pemanggil API |
| `app.php` | [DIUBAH] Menambah route `api-demo` |
| `views/header.php` | [DIUBAH] Menambah menu Demo API |

### Endpoint

Alamat dasar: `http://localhost/praktek%20leb%2010.1/api/barang.php`

| Method | Akses | Keterangan | Status sukses |
|---|---|---|---|
| GET | Publik | Daftar barang | 200 |
| POST | Login | Tambah barang | 201 |
| PUT `?id=5` | Admin | Ubah barang (pengayaan) | 200 |
| DELETE `?id=5` | Admin | Hapus barang (pengayaan) | 200 |

Halaman demo: `http://localhost/praktek%20leb%2010.1/app.php?page=api-demo`

### Format Request dan Response

Request POST (header `Content-Type: application/json` dan `X-CSRF-Token`):

```json
{"nama": "kaca mata", "kategori": "barang", "harga_beli": 12000, "harga_jual": 20000, "stok": 8}
```

Response GET (200):

```json
{
  "success": true,
  "data": [
    {"id_barang": 8, "nama": "HP Samsung Android", "kategori": "Elektronik", "harga_beli": 1900000, "harga_jual": 2000000000, "stok": 10}
  ]
}
```

Response POST berhasil (201):

```json
{"success": true, "message": "Barang berhasil ditambahkan", "id": 9}
```

Response gagal selalu berbentuk `{"success": false, "message": "..."}` dengan status HTTP yang sesuai.

| Status | Arti pada API ini |
|---|---|
| 400 | Input tidak valid (JSON rusak, field kosong, angka salah, ID salah) |
| 401 | Belum login |
| 403 | Bukan admin (PUT/DELETE) atau token CSRF salah |
| 404 | Barang tidak ditemukan (PUT/DELETE) |
| 405 | Method tidak didukung |
| 500 | Kesalahan server (pesan umum, detail hanya di log) |

### Bukti Pengujian

**1. GET endpoint menghasilkan JSON murni (tanpa HTML)**

<img width="1917" height="160" alt="Screenshot 2026-12-17 072229" src="https://github.com/user-attachments/assets/eb67b0c8-8a03-457f-affb-ce35c9f18f61" />

Alamat `api/barang.php` dibuka langsung di browser. Respons berupa JSON dengan `success: true` dan daftar barang di dalam `data`.

**2. Halaman demo: daftar dimuat dengan Fetch dan POST berhasil**

<img width="987" height="577" alt="Screenshot 2026-12-17 072427" src="https://github.com/user-attachments/assets/31d359b4-d5d9-402a-ab7e-096e1e80fc78" />


Setelah form diisi dan dikirim, muncul pesan "Barang berhasil ditambahkan" dan barang baru (kaca mata) langsung tampil pada daftar tanpa memuat ulang halaman.


<!--
Tambahkan bukti berikut setelah screenshot-nya diambil, lalu hapus tanda komentar:

**3. POST tanpa login ditolak (401)**
![POST tanpa login](docs/screenshots/04-post-tanpa-login-401.png)

**4. Data tersimpan di database**
![Data di phpMyAdmin](docs/screenshots/05-phpmyadmin.png)

**5. Request dan response pada tab Network**
![Tab Network](docs/screenshots/06-network-tab.png)

**6. Input tidak valid ditolak (400)**
![Validasi input](docs/screenshots/07-input-tidak-valid-400.png)

**7. Karakter HTML tampil sebagai teks biasa**
![Input HTML](docs/screenshots/08-input-html.png)
-->

### Skenario Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | GET endpoint | Status 200, JSON daftar barang |
| 2 | GET saat tabel kosong | `data` berupa array kosong |
| 3 | POST tanpa nama/kategori | Status 400 dan pesan validasi |
| 4 | POST tanpa login | Status 401 berbentuk JSON |
| 5 | POST valid setelah login | Status 201, data tersimpan |
| 6 | Method tidak didukung (misal PATCH) | Status 405 |
| 7 | Database tidak tersedia | Status 500 dengan pesan umum |
| 8 | Fetch gagal jaringan | Pesan error tampil di halaman |
| 9 | Nama berisi karakter HTML | Tampil sebagai teks biasa |
| 10 | DELETE oleh user biasa | Status 403 |

### Keamanan API

- Operasi tulis wajib login; PUT dan DELETE hanya untuk role `admin`.
- Token CSRF disimpan di session dan harus dikirim lewat header `X-CSRF-Token` pada POST/PUT/DELETE.
- Semua query memakai prepared statement.
- Input divalidasi di server (nama dan kategori maksimal 30 karakter, harga dan stok berupa angka bulat tidak negatif).
- Detail error database tidak dikirim ke client; respons 500 berisi pesan umum.
- Data ditampilkan di halaman dengan `textContent`, sehingga karakter HTML tidak dieksekusi.
- Respons tidak memuat `password_hash` atau data pengguna.

### Cara Menjalankan dan Menguji

1. Jalankan Apache dan MySQL, lalu buka `app.php?page=api-demo`.
2. Buka DevTools (F12), tab Network, muat ulang halaman, dan periksa request `barang.php`.
3. Kirim form saat belum login (harus 401), lalu login dan kirim lagi (harus 201).
4. Periksa data baru di phpMyAdmin.

### Kendala dan Solusi

1. **Tabel pada contoh modul berbeda dengan project.** Modul memakai tabel `artikel` (kolom `judul`, `isi`), sedangkan project memakai `data_barang` (kolom `nama`, `kategori`, `harga_beli`, `harga_jual`, `stok`). Solusi: query dan validasi endpoint disesuaikan dengan kolom `data_barang`.
2. **Properti koneksi `$conn` bersifat `protected`.** Endpoint tidak boleh mengaksesnya langsung. Solusi: memakai method publik `getConnection()` pada class `Database`, sehingga enkapsulasi class tetap terjaga.
3. **Routing project memakai `?page=`, bukan `.htaccess`.** Solusi: halaman demo didaftarkan pada whitelist `app.php` dan alamat endpoint dipanggil dengan path relatif (`api/barang.php`) agar tidak bergantung pada nama folder.
