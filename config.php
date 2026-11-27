<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_arsip_bpjs";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Fungsi cek login, panggil di setiap halaman yang butuh proteksi
function cekLogin() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit();
    }
}
?>
