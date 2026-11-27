<?php
require "config.php";
cekLogin();

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE arsip SET kode_label=?, nama_dokumen=?, nama_peserta=?, no_peserta=?, kategori=?, tanggal_masuk=?, lokasi_rak=?, keterangan=? WHERE id_arsip=?");
    $stmt->bind_param("ssssssssi",
        $_POST['kode_label'], $_POST['nama_dokumen'], $_POST['nama_peserta'], $_POST['no_peserta'],
        $_POST['kategori'], $_POST['tanggal_masuk'], $_POST['lokasi_rak'], $_POST['keterangan'], $id);
    $stmt->execute();
    header("Location: search_arsip.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM arsip WHERE id_arsip = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    die("Data arsip tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Arsip - Sistem Arsip BPJS Ketenagakerjaan</title>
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
        <h2>Edit data arsip</h2>
        <form method="POST">
            <label>Kode label</label>
            <input type="text" name="kode_label" value="<?= htmlspecialchars($row['kode_label']) ?>" required>

            <label>Kategori</label>
            <select name="kategori">
                <?php foreach (["Klaim","Pendaftaran","Kepesertaan","Lainnya"] as $opt): ?>
                <option value="<?= $opt ?>" <?= $row['kategori']==$opt?"selected":"" ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>

            <label>Nama dokumen</label>
            <input type="text" name="nama_dokumen" value="<?= htmlspecialchars($row['nama_dokumen']) ?>" required>

            <label>Nama peserta</label>
            <input type="text" name="nama_peserta" value="<?= htmlspecialchars($row['nama_peserta']) ?>">

            <label>Nomor peserta</label>
            <input type="text" name="no_peserta" value="<?= htmlspecialchars($row['no_peserta']) ?>">

            <label>Tanggal masuk</label>
            <input type="date" name="tanggal_masuk" value="<?= htmlspecialchars($row['tanggal_masuk']) ?>" required>

            <label>Lokasi rak</label>
            <input type="text" name="lokasi_rak" value="<?= htmlspecialchars($row['lokasi_rak']) ?>">

            <label>Keterangan</label>
            <textarea name="keterangan" rows="3"><?= htmlspecialchars($row['keterangan']) ?></textarea>

            <button type="submit">Simpan perubahan</button>
        </form>
    </div>
</body>
</html>
