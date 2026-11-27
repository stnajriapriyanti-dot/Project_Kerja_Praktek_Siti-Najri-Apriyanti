<?php
require "config.php";
cekLogin();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_label   = $_POST['kode_label'];
    $nama_dokumen = $_POST['nama_dokumen'];
    $nama_peserta = $_POST['nama_peserta'];
    $no_peserta   = $_POST['no_peserta'];
    $kategori     = $_POST['kategori'];
    $tanggal      = $_POST['tanggal_masuk'];
    $lokasi_rak   = $_POST['lokasi_rak'];
    $keterangan   = $_POST['keterangan'];
    $id_user      = $_SESSION['id_user'];

    $stmt = $conn->prepare("INSERT INTO arsip
        (kode_label, nama_dokumen, nama_peserta, no_peserta, kategori, tanggal_masuk, lokasi_rak, keterangan, id_user)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssi",
        $kode_label, $nama_dokumen, $nama_peserta, $no_peserta,
        $kategori, $tanggal, $lokasi_rak, $keterangan, $id_user);

    if ($stmt->execute()) {
        $pesan = "Data arsip berhasil disimpan.";
    } else {
        $pesan = "Gagal menyimpan data. Kode label mungkin sudah dipakai.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Arsip - Sistem Arsip BPJS Ketenagakerjaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <span>Sistem arsip BPJS Ketenagakerjaan</span>
        <div>
            <a href="index.php">Dashboard</a>
            <a href="search_arsip.php">Cari arsip</a>
            <a href="logout.php">Keluar</a>
        </div>
    </div>
    <div class="container">
        <h2>Input data arsip</h2>
        <?php if ($pesan): ?>
            <div class="alert"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>Kode label</label>
            <input type="text" name="kode_label" placeholder="ARS-2026-001" required>

            <label>Kategori</label>
            <select name="kategori">
                <option value="Klaim">Klaim</option>
                <option value="Pendaftaran">Pendaftaran</option>
                <option value="Kepesertaan">Kepesertaan</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <label>Nama dokumen</label>
            <input type="text" name="nama_dokumen" placeholder="Formulir klaim JHT" required>

            <label>Nama peserta</label>
            <input type="text" name="nama_peserta" placeholder="Nama peserta">

            <label>Nomor peserta</label>
            <input type="text" name="no_peserta" placeholder="00123456789">

            <label>Tanggal masuk</label>
            <input type="date" name="tanggal_masuk" required>

            <label>Lokasi rak</label>
            <input type="text" name="lokasi_rak" placeholder="Rak A-3">

            <label>Keterangan</label>
            <textarea name="keterangan" rows="3"></textarea>

            <button type="submit">Simpan arsip</button>
        </form>
    </div>
</body>
</html>
