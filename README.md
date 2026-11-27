# Sistem Informasi Pencatatan dan Pencarian Arsip Dokumen BPJS Ketenagakerjaan

Aplikasi berbasis web untuk membantu petugas mencatat, mengelola, dan mencari informasi arsip dokumen BPJS Ketenagakerjaan. Proyek ini menggunakan PHP dan MySQL serta dapat dijalankan secara lokal menggunakan XAMPP.

## Daftar Isi
- [Deskripsi Proyek](#deskripsi-proyek)
- [Tujuan](#tujuan)
- [Fitur Sistem](#fitur-sistem)
- [Teknologi](#teknologi)
- [Struktur Folder](#struktur-folder)
- [Database](#database)
- [Penjelasan File](#penjelasan-file)
- [Instalasi](#instalasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Alur Sistem](#alur-sistem)
- [Keamanan](#keamanan)

## Deskripsi Proyek

Sistem Informasi Pencatatan dan Pencarian Arsip Dokumen BPJS Ketenagakerjaan merupakan aplikasi web untuk mendukung pengelolaan informasi arsip secara digital. Database menyimpan akun petugas dan informasi dokumen, seperti kode label, nama dokumen, nama dan nomor peserta, kategori, tanggal masuk, lokasi rak, serta keterangan.

## Tujuan

1. Membantu pencatatan informasi arsip secara digital.
2. Menyimpan data arsip secara terstruktur.
3. Mempermudah petugas menelusuri informasi arsip.
4. Menghubungkan data arsip dengan akun petugas terkait.
5. Mendukung pengelolaan data arsip melalui aplikasi web.

## Fitur Sistem

- Login petugas.
- Dashboard petugas.
- Penambahan data arsip.
- Pengubahan data arsip.
- Pencarian dan penampilan data arsip.
- Penghapusan data arsip.
- Logout petugas.

Detail perilaku setiap tombol, validasi, dan kriteria pencarian mengikuti implementasi source code masing-masing halaman.

## Teknologi

| Teknologi | Kegunaan |
|---|---|
| PHP | Pemrosesan aplikasi di sisi server |
| MySQL | Penyimpanan data |
| MySQLi | Koneksi PHP dengan MySQL |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan |
| JavaScript | Interaksi pada halaman |
| XAMPP | Server lokal Apache dan MySQL |
| phpMyAdmin | Pengelolaan database |

## Struktur Folder

```text
arsip-bpjs/
│
├── admin/                         # Folder halaman administrasi
│   ├── dashboard.php              # Halaman dashboard petugas
│   └── logout.php                 # Proses logout petugas
│
├── css/                            # Folder stylesheet
│   └── style.css                  # CSS utama website
│
├── js/                             # Folder JavaScript
│   └── script.js                  # JavaScript utama website
│
├── images/                         # Folder aset gambar
│   └── (letakkan logo dan gambar di sini)
│
├── includes/                       # Folder konfigurasi
│   └── config.php                 # Koneksi database dan fungsi session/login
│
├── login.php                       # Halaman login petugas
├── index.php                       # Halaman utama aplikasi
├── tambah_arsip.php                # Halaman penambahan data arsip
├── edit_arsip.php                  # Halaman pengubahan data arsip
├── search_arsip.php                # Halaman pencarian/daftar arsip
├── delete_arsip.php                # Proses penghapusan data arsip
│
├── database.sql                    # Struktur dan data awal database
└── README.md                       # Dokumentasi proyek
```

> **Catatan struktur:** Susunan di atas merupakan struktur repository yang disarankan. Jika file masih berada di direktori utama, pindahkan sesuai susunan tersebut dan sesuaikan semua jalur `require`, `include`, serta tautan aset. Dari file di direktori utama, konfigurasi dapat dipanggil dengan `require_once __DIR__ . '/includes/config.php';`. Dari file dalam folder `admin/`, jalurnya dapat menggunakan `require_once __DIR__ . '/../includes/config.php';`.

## Database

Nama database: **`db_arsip_bpjs`**. File `database.sql` membuat dua tabel utama.

### Tabel `users`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id_user` | INT | Primary key, auto increment |
| `username` | VARCHAR(50) | Username unik petugas |
| `password` | VARCHAR(255) | Kolom penyimpanan password |
| `nama_petugas` | VARCHAR(100) | Nama petugas |

### Tabel `arsip`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id_arsip` | INT | Primary key, auto increment |
| `kode_label` | VARCHAR(20) | Kode unik arsip |
| `nama_dokumen` | VARCHAR(150) | Nama dokumen |
| `nama_peserta` | VARCHAR(100) | Nama peserta |
| `no_peserta` | VARCHAR(30) | Nomor peserta |
| `kategori` | VARCHAR(50) | Kategori dokumen |
| `tanggal_masuk` | DATE | Tanggal dokumen masuk |
| `lokasi_rak` | VARCHAR(50) | Lokasi penyimpanan fisik |
| `keterangan` | TEXT | Keterangan tambahan |
| `id_user` | INT | Foreign key ke tabel `users` |

### Relasi Tabel

Kolom `arsip.id_user` merupakan foreign key yang mengacu pada `users.id_user`. Relasi ini menghubungkan data arsip dengan petugas terkait. Satu akun petugas dapat berhubungan dengan beberapa data arsip.

```text
users                         arsip
------------------            ------------------
id_user (PK)       1 ------ * id_user (FK)
username                      id_arsip (PK)
password                      kode_label
nama_petugas                  nama_dokumen
                              nama_peserta
                              no_peserta
                              kategori
                              tanggal_masuk
                              lokasi_rak
                              keterangan
```

## Penjelasan File

### `includes/config.php`

File konfigurasi untuk memulai session, membuat koneksi MySQL, dan menyediakan fungsi pemeriksaan login.

Konfigurasi koneksi pada file yang diberikan:

```php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_arsip_bpjs";

$conn = new mysqli($host, $user, $pass, $dbname);
```

- `session_start()` memulai session PHP.
- Variabel `$host`, `$user`, `$pass`, dan `$dbname` menentukan konfigurasi database.
- `new mysqli()` membuat koneksi ke MySQL.
- Pemeriksaan `connect_error` menghentikan proses apabila koneksi gagal.
- Fungsi `cekLogin()` memeriksa keberadaan `$_SESSION['id_user']`. Jika session tidak tersedia, pengguna diarahkan ke `login.php`.

### `database.sql`

File SQL untuk membuat database `db_arsip_bpjs`, membuat tabel `users` dan `arsip`, menetapkan relasi foreign key, serta memasukkan satu akun petugas contoh.

**Penting:** nilai password pada data akun contoh yang diberikan merupakan placeholder hash (`$2y$10$examplehashreplaceinapp`), bukan hash siap pakai. Ganti dengan hash valid yang dibuat menggunakan `password_hash()` sebelum menguji login.

### `delete_arsip.php`

File untuk menghapus data dari tabel `arsip` berdasarkan `id_arsip`. Urutan proses pada source code:

1. Memanggil `config.php`.
2. Memanggil `cekLogin()` untuk memeriksa session.
3. Mengambil parameter `id` dari URL melalui `$_GET`.
4. Menyiapkan query `DELETE FROM arsip WHERE id_arsip = ?`.
5. Mengikat parameter ID sebagai integer menggunakan `bind_param("i", $id)`.
6. Menjalankan query dengan `execute()`.
7. Mengarahkan pengguna kembali ke `search_arsip.php`.

Prepared statement digunakan untuk parameter query. Untuk keamanan lebih baik, proses penghapusan sebaiknya menggunakan POST, validasi ID, token CSRF, dan konfirmasi penghapusan.

### File halaman dan aset lainnya

| File | Tanggung Jawab |
|---|---|
| `login.php` | Halaman autentikasi petugas |
| `index.php` | Halaman awal aplikasi |
| `admin/dashboard.php` | Halaman dashboard petugas |
| `tambah_arsip.php` | Penambahan data arsip |
| `edit_arsip.php` | Pengubahan data arsip |
| `search_arsip.php` | Pencarian dan penampilan arsip |
| `admin/logout.php` | Mengakhiri session pengguna |
| `css/style.css` | Mengatur tampilan website |
| `js/script.js` | Interaksi pada sisi browser |

Penjelasan rinci mengenai query, validasi, komponen antarmuka, dan perilaku setiap halaman harus mengikuti isi source code masing-masing file.

## Instalasi

### Persyaratan
- XAMPP atau lingkungan lokal yang menyediakan Apache, PHP, dan MySQL.
- Browser web.
- Source code proyek.

### Langkah instalasi

1. Unduh atau clone repository.
2. Letakkan folder proyek di direktori `htdocs`, misalnya:

   ```text
   C:\xampp\htdocs\arsip-bpjs\
   ```

3. Buka XAMPP Control Panel.
4. Jalankan **Apache** dan **MySQL**.
5. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
6. Pilih menu **Import**.
7. Pilih file `database.sql`, kemudian jalankan proses import.
8. Pastikan database `db_arsip_bpjs` dan tabelnya berhasil dibuat.
9. Periksa konfigurasi database pada `includes/config.php`. Sesuaikan host, username, password, dan nama database dengan pengaturan lokal.
10. Pastikan jalur file konfigurasi dan aset sesuai dengan struktur folder.

## Menjalankan Aplikasi

Buka browser dan akses:

```text
http://localhost/arsip-bpjs/
```

Jika halaman awal bukan `index.php`, akses halaman yang sesuai, misalnya:

```text
http://localhost/arsip-bpjs/login.php
```

Pastikan akun petugas memiliki password hash yang valid dan proses login telah dikonfigurasi sesuai source code.

## Alur Sistem

Gambaran umum alur penggunaan aplikasi:

1. Petugas membuka aplikasi melalui browser.
2. Petugas masuk melalui halaman login.
3. Sistem memeriksa autentikasi dan session.
4. Setelah berhasil masuk, petugas menuju dashboard.
5. Petugas mengelola informasi arsip melalui halaman yang tersedia.
6. Data arsip disimpan dan dikelola pada database MySQL.
7. Petugas mengakhiri sesi melalui fitur logout.

Alur rinci dan validasi setiap tahap mengikuti implementasi halaman PHP.

## Keamanan

- Simpan password menggunakan `password_hash()` dan verifikasi dengan `password_verify()`.
- Jangan menyimpan password dalam bentuk teks biasa.
- Jangan menggunakan konfigurasi database tanpa password pada server produksi.
- Validasi input di sisi server.
- Gunakan prepared statement untuk query yang melibatkan input pengguna.
- Lindungi operasi perubahan data dengan token CSRF.
- Gunakan metode POST untuk operasi penghapusan dan perubahan data.
- Batasi akses halaman yang memerlukan autentikasi.
- Jangan mengunggah kredensial database atau data pribadi peserta ke repository publik.
- Gunakan HTTPS dan konfigurasi server yang aman saat aplikasi dipublikasikan.

## Pengembangan Dokumentasi

Dokumentasi dapat dilengkapi dengan screenshot halaman login, dashboard, formulir tambah/edit arsip, dan halaman pencarian. Tambahkan pula penjelasan validasi form serta contoh data uji yang tidak memuat informasi pribadi.

---

**Nama Proyek:** Sistem Informasi Pencatatan dan Pencarian Arsip Dokumen BPJS Ketenagakerjaan  
**Database:** `db_arsip_bpjs`  
**Bahasa pemrograman sisi server:** PHP  
**DBMS:** MySQL
