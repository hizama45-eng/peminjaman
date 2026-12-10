<?php
require_once "../config/koneksi.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE username='$username'
         AND status_aktif='aktif'"
    );

    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($data['role'] == 'petugas') {
            header("Location: ../petugas/dashboard.php");
        } else {
            header("Location: ../peminjam/dashboard.php");
        }

        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peminjaman Alat</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">

<div class="login-card">
    <h2>Login Peminjaman Alat</h2>
    <p class="subtitle">Masuk untuk mengelola peminjaman alat</p>

    <?php if (isset($_GET['daftar']) && $_GET['daftar'] === 'berhasil') { ?>
        <div class="alert alert-success">Akun berhasil dibuat. Silakan login.</div>
    <?php } ?>

    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" type="text" name="username"
                   placeholder="Masukkan username" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                   placeholder="Masukkan password" required>
        </div>

        <?php if (isset($pesan)) { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
        <?php } ?>

        <button type="submit" name="login" style="width: 100%;">
            Login
        </button>
    </form>

    <p class="register-prompt">
        Belum punya akun?
        <a class="register-link" href="daftar.php">Daftar sebagai peminjam</a>
    </p>
</div>

</body>
</html>