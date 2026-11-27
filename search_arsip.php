<?php
require "config.php";
cekLogin();

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";

$sql = "SELECT * FROM arsip WHERE 1=1";
$params = [];
$types = "";

if ($keyword !== "") {
    $sql .= " AND (kode_label LIKE ? OR nama_dokumen LIKE ? OR nama_peserta LIKE ?)";
    $like = "%$keyword%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "sss";
}

if ($kategori !== "") {
    $sql .= " AND kategori = ?";
    $params[] = $kategori;
    $types .= "s";
}

$sql .= " ORDER BY tanggal_masuk DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cari Arsip - Sistem Arsip BPJS Ketenagakerjaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <span>Sistem arsip BPJS Ketenagakerjaan</span>
        <div>
            <a href="index.php">Dashboard</a>
            <a href="input_arsip.php">Input arsip</a>
            <a href="logout.php">Keluar</a>
        </div>
    </div>
    <div class="container">
        <h2>Pencarian arsip</h2>
        <form method="GET" class="search-bar">
            <input type="text" name="keyword" placeholder="Cari kode label, nama dokumen, atau peserta" value="<?= htmlspecialchars($keyword) ?>">
            <select name="kategori">
                <option value="">Semua kategori</option>
                <option value="Klaim" <?= $kategori=="Klaim"?"selected":"" ?>>Klaim</option>
                <option value="Pendaftaran" <?= $kategori=="Pendaftaran"?"selected":"" ?>>Pendaftaran</option>
                <option value="Kepesertaan" <?= $kategori=="Kepesertaan"?"selected":"" ?>>Kepesertaan</option>
            </select>
            <button type="submit">Cari</button>
        </form>

        <table>
            <tr>
                <th>Kode label</th>
                <th>Nama dokumen</th>
                <th>Peserta</th>
                <th>Kategori</th>
                <th>Tanggal masuk</th>
                <th>Lokasi rak</th>
                <th>Aksi</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['kode_label']) ?></td>
                    <td><?= htmlspecialchars($row['nama_dokumen']) ?></td>
                    <td><?= htmlspecialchars($row['nama_peserta']) ?></td>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td><?= htmlspecialchars($row['tanggal_masuk']) ?></td>
                    <td><?= htmlspecialchars($row['lokasi_rak']) ?></td>
                    <td>
                        <a class="action-link" href="edit_arsip.php?id=<?= $row['id_arsip'] ?>">Edit</a>
                        <a class="action-link delete" href="delete_arsip.php?id=<?= $row['id_arsip'] ?>" onclick="return confirm('Yakin hapus arsip ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">Data arsip tidak ditemukan.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
