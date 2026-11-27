<?php
require "config.php";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Untuk uji coba tanpa hash, ganti baris di bawah dengan: if ($password === $row['password'])
        if (password_verify($password, $row['password'])) {
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['nama_petugas'] = $row['nama_petugas'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Arsip BPJS Ketenagakerjaan</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body class="login-body">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-panel">
                <div class="login-panel-icon"><i class="ti ti-archive"></i></div>
                <p class="login-panel-title">Sistem Arsip Digital</p>
                <p class="login-panel-desc">BPJS Ketenagakerjaan Cabang Langsa. Catat dan temukan arsip dokumen lebih cepat.</p>
            </div>
            <div class="login-form-side">
                <p class="login-heading">Selamat datang kembali</p>
                <p class="login-subheading">Masuk untuk mengelola arsip dokumen</p>

                <?php if ($error): ?>
                    <div class="login-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <label>Username</label>
                    <div class="input-icon-wrap">
                        <i class="ti ti-user"></i>
                        <input type="text" name="username" placeholder="admin" required>
                    </div>

                    <label>Password</label>
                    <div class="input-icon-wrap">
                        <i class="ti ti-lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="login-btn">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
