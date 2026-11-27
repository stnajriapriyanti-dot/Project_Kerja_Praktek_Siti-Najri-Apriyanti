# Sistem Informasi Pencatatan dan Pencarian Arsip Dokumen BPJS Ketenagakerjaan

Aplikasi berbasis web untuk membantu pencatatan dan pengelolaan
informasi arsip dokumen BPJS Ketenagakerjaan. Proyek ini menggunakan PHP
dan MySQL serta dirancang untuk dijalankan pada server lokal menggunakan
XAMPP.

> **Catatan dokumentasi:** README ini disusun berdasarkan file yang
> telah tersedia, yaitu `config.php`, `database.sql`, dan
> `delete_arsip.php`. Penjelasan rinci mengenai halaman login,
> dashboard, tambah/edit arsip, pencarian, logout, CSS, dan JavaScript
> perlu disesuaikan setelah source code file-file tersebut tersedia.

## Daftar Isi

-   [Deskripsi Proyek](#deskripsi-proyek)
-   [Tujuan](#tujuan)
-   [Teknologi](#teknologi)
-   [Struktur Database](#struktur-database)
-   [Penjelasan File yang Tersedia](#penjelasan-file-yang-tersedia)
-   [Persiapan dan Instalasi](#persiapan-dan-instalasi)
-   [Cara Menjalankan](#cara-menjalankan)
-   [Alur Sistem](#alur-sistem)
-   [Catatan Keamanan](#catatan-keamanan)
-   [Pengembangan Dokumentasi](#pengembangan-dokumentasi)

## Deskripsi Proyek

Sistem Informasi Pencatatan dan Pencarian Arsip Dokumen BPJS
Ketenagakerjaan merupakan aplikasi web yang ditujukan untuk membantu
petugas mengelola informasi arsip secara terstruktur. Database
menyediakan penyimpanan data pengguna/petugas dan data arsip, termasuk
kode label, nama dokumen, informasi peserta, kategori, tanggal masuk,
lokasi rak, keterangan, serta identitas petugas pencatat.

## Tujuan

1.  Menyediakan penyimpanan data arsip secara terstruktur.
2.  Mendukung pencatatan informasi dokumen dan peserta.
3.  Menghubungkan data arsip dengan petugas yang mencatatnya.
4.  Menyediakan dasar pengelolaan dan pencarian data arsip melalui
    aplikasi web.

## Teknologi

  Teknologi    Penggunaan
  ------------ --------------------------------------------
  PHP          Pemrosesan aplikasi di sisi server
  MySQL        Penyimpanan data aplikasi
  MySQLi       Koneksi PHP ke MySQL
  XAMPP        Lingkungan server lokal (Apache dan MySQL)
  phpMyAdmin   Pengelolaan database melalui antarmuka web

HTML, CSS, dan JavaScript dapat digunakan oleh halaman antarmuka proyek.
Detail penerapannya akan dijelaskan setelah file tampilan tersedia.

## Struktur Database

Nama database: `db_arsip_bpjs`

Database terdiri dari dua tabel utama.

### 1. Tabel `users`

Menyimpan informasi akun petugas.

  Kolom            Tipe Data      Keterangan
  ---------------- -------------- -----------------------------
  `id_user`        INT            Primary key dan ID otomatis
  `username`       VARCHAR(50)    Username unik untuk akun
  `password`       VARCHAR(255)   Kolom penyimpanan password
  `nama_petugas`   VARCHAR(100)   Nama petugas

### 2. Tabel `arsip`

Menyimpan informasi arsip dokumen.

  Kolom             Tipe Data      Keterangan
  ----------------- -------------- -----------------------------
  `id_arsip`        INT            Primary key dan ID otomatis
  `kode_label`      VARCHAR(20)    Kode unik arsip
  `nama_dokumen`    VARCHAR(150)   Nama dokumen
  `nama_peserta`    VARCHAR(100)   Nama peserta
  `no_peserta`      VARCHAR(30)    Nomor peserta
  `kategori`        VARCHAR(50)    Kategori dokumen
  `tanggal_masuk`   DATE           Tanggal dokumen masuk
  `lokasi_rak`      VARCHAR(50)    Lokasi penyimpanan fisik
  `keterangan`      TEXT           Keterangan tambahan
  `id_user`         INT            Relasi ke petugas pencatat

### Relasi Tabel

Kolom `arsip.id_user` merupakan foreign key yang mengacu pada
`users.id_user`. Relasi ini menghubungkan arsip dengan akun petugas yang
terkait.

## Penjelasan File yang Tersedia

### `config.php`

File konfigurasi untuk memulai session, mengatur koneksi MySQL, dan
menyediakan fungsi pemeriksaan login.

Konfigurasi koneksi yang terdapat pada file:

``` php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_arsip_bpjs";
```

Koneksi dibuat menggunakan `new mysqli()`. Jika koneksi gagal, aplikasi
menghentikan proses dan menampilkan pesan kegagalan koneksi.

File ini juga menyediakan fungsi `cekLogin()`. Fungsi tersebut memeriksa
keberadaan `$_SESSION['id_user']`. Jika session tersebut belum tersedia,
pengguna diarahkan ke `login.php`.

### `database.sql`

File SQL untuk membuat database `db_arsip_bpjs`, memilih database
tersebut, membuat tabel `users` dan `arsip`, serta memasukkan satu data
akun contoh.

**Penting:** nilai password pada akun contoh di file SQL adalah hash
contoh/placeholder (`$2y$10$examplehashreplaceinapp`), bukan hash
password yang dapat dianggap siap digunakan. Ganti dengan hash valid
yang dibuat menggunakan mekanisme seperti `password_hash()` sebelum
menguji login.

### `delete_arsip.php`

File untuk menghapus satu baris data dari tabel `arsip` berdasarkan
`id_arsip`.

Urutan proses yang terlihat pada source code:

1.  Memanggil `config.php`.
2.  Menjalankan `cekLogin()` untuk memeriksa session login.
3.  Mengambil nilai `id` dari parameter URL (`$_GET['id']`).
4.  Menyiapkan query `DELETE FROM arsip WHERE id_arsip = ?`.
5.  Mengikat parameter sebagai integer menggunakan
    `bind_param("i", $id)`.
6.  Menjalankan query dengan `execute()`.
7.  Mengarahkan pengguna ke `search_arsip.php`.

File ini menggunakan prepared statement untuk parameter query. Untuk
penggunaan produksi, proses penghapusan sebaiknya diubah menggunakan
metode POST, dilengkapi token CSRF, validasi ID, dan konfirmasi
penghapusan.

## Persiapan dan Instalasi

1.  Pastikan XAMPP sudah terpasang.

2.  Jalankan layanan **Apache** dan **MySQL** dari XAMPP Control Panel.

3.  Salin folder proyek ke direktori `htdocs`, misalnya:

    ``` text
    C:\xampp\htdocs\arsip-bpjs\
    ```

4.  Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.

5.  Pilih menu **Import**.

6.  Pilih file `database.sql`, kemudian jalankan proses import.

7.  Periksa file `config.php`. Sesuaikan host, username, password MySQL,
    dan nama database dengan konfigurasi komputer.

8.  Pastikan file halaman aplikasi lainnya berada pada lokasi yang
    sesuai dengan pemanggilan file di dalam kode.

## Cara Menjalankan

Setelah Apache dan MySQL aktif serta database berhasil diimpor, buka
browser dan akses alamat lokal sesuai nama folder proyek.

Contoh:

``` text
http://localhost/arsip-bpjs/
```

Alamat halaman awal bergantung pada susunan file proyek. Jika halaman
awalnya adalah `login.php`, akses:

``` text
http://localhost/arsip-bpjs/login.php
```

## Alur Sistem

Berdasarkan file yang tersedia, mekanisme yang dapat dipastikan adalah:

1.  `config.php` memulai session dan membuat koneksi ke database.
2.  Halaman yang memanggil `cekLogin()` memeriksa apakah session
    `id_user` tersedia.
3.  `delete_arsip.php` memeriksa login sebelum menjalankan penghapusan
    data.
4.  Penghapusan dilakukan berdasarkan `id_arsip`.
5.  Setelah query dijalankan, pengguna diarahkan ke `search_arsip.php`.

Alur lengkap login, penambahan, pengubahan, dan pencarian arsip perlu
diverifikasi dari source code halaman terkait.

## Catatan Keamanan

-   Jangan menggunakan akun database tanpa password pada server
    produksi.
-   Simpan password pengguna menggunakan `password_hash()` dan
    verifikasi dengan `password_verify()`.
-   Validasi seluruh input dari pengguna di sisi server.
-   Gunakan prepared statement untuk query yang melibatkan input
    pengguna.
-   Lindungi operasi perubahan data dengan token CSRF.
-   Operasi hapus sebaiknya menggunakan POST, bukan GET.
-   Batasi akses halaman yang memerlukan autentikasi.
-   Jangan mengunggah kredensial database atau data peserta yang
    bersifat pribadi ke repository publik.

## Pengembangan Dokumentasi

Untuk melengkapi dokumentasi sesuai implementasi sebenarnya, tambahkan
penjelasan dan tangkapan layar dari file berikut:

-   `login.php`
-   `index.php`
-   `dashboard.php`
-   `tambah_arsip.php`
-   `edit_arsip.php`
-   `search_arsip.php`
-   `logout.php`
-   `style.css`
-   `script.js`

Setelah file-file tersebut tersedia, bagian fitur, alur CRUD, tampilan
antarmuka, dan struktur folder dapat diperinci berdasarkan kode aktual.
