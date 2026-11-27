<?php
require "config.php";
cekLogin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Sistem Arsip BPJS Ketenagakerjaan</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>
    <div class="navbar-new">
        <div class="navbar-brand">
            <div class="navbar-logo"><i class="ti ti-archive"></i></div>
            <span>Sistem arsip BPJS Ketenagakerjaan</span>
        </div>
        <div class="navbar-links">
            <span class="navbar-greeting">Halo, <?= htmlspecialchars($_SESSION['nama_petugas']) ?></span>
            <a href="input_arsip.php"><i class="ti ti-file-plus"></i>Input arsip</a>
            <a href="search_arsip.php"><i class="ti ti-search"></i>Cari arsip</a>
            <a href="logout.php" class="navbar-logout"><i class="ti ti-logout"></i>Keluar</a>
        </div>
    </div>

    <div class="dashboard-wrap">
        <div class="welcome-card">
            <p class="welcome-title">Selamat datang, <?= htmlspecialchars($_SESSION['nama_petugas']) ?></p>
            <p class="welcome-desc">Kelola pencatatan dan pencarian arsip dokumen dengan cepat lewat menu di bawah.</p>
        </div>

        <div class="menu-grid">
            <a href="input_arsip.php" class="menu-card">
                <div class="menu-icon menu-icon-blue"><i class="ti ti-file-plus"></i></div>
                <div>
                    <p class="menu-card-title">Input arsip baru</p>
                    <p class="menu-card-desc">Catat dokumen yang baru masuk lengkap dengan kode label</p>
                </div>
            </a>
            <a href="search_arsip.php" class="menu-card">
                <div class="menu-icon menu-icon-teal"><i class="ti ti-search"></i></div>
                <div>
                    <p class="menu-card-title">Cari arsip</p>
                    <p class="menu-card-desc">Telusuri dokumen berdasarkan kode label atau kategori</p>
                </div>
            </a>
        </div>
    </div>
</body>
</html>
