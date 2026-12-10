<?php
require_once "../config/koneksi.php";

$pesan = "";

if (isset($_POST['daftar'])) {
    $nama = trim($_POST['nama'] ?? "");
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";
    $konfirmasi = $_POST['konfirmasi'] ?? "";
    $telp = trim($_POST['telp'] ?? "");

    if ($nama === "" || $username === "" || $password === "") {
        $pesan = "Nama, username, dan password wajib diisi.";
    } elseif (strlen($username) < 3 || strlen($username) > 50 ||
        !preg_match('/^[A-Za-z0-9_.-]+$/', $username)) {
        $pesan = "Username harus 3-50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok.";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role = "peminjam";

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (nama_lengkap, username, password, role, no_telp)
             VALUES (?, ?, ?, ?, NULLIF(?, ''))"
        );

        if (!$stmt) {
            die("Pendaftaran gagal disiapkan: " . htmlspecialchars(mysqli_error($conn)));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nama,
            $username,
            $passwordHash,
            $role,
            $telp
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: login.php?daftar=berhasil");
            exit;
        }

        if (mysqli_stmt_errno($stmt) == 1062) {
            $pesan = "Username tersebut sudah digunakan. Silakan pilih username lain.";
        } else {
            $pesan = "Pendaftaran gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Peminjam</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">

<div class="login-card">
    <h2>Daftar Akun</h2>
    <p class="subtitle">Buat akun untuk mulai meminjam alat</p>

    <form method="POST">
        <div class="form-group">
            <label for="nama">Nama lengkap</label>
            <input id="nama" type="text" name="nama" maxlength="100"
                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" minlength="3"
                   maxlength="50" pattern="[A-Za-z0-9_.-]+"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="telp">Nomor telepon (opsional)</label>
            <input id="telp" type="tel" name="telp" maxlength="15"
                   value="<?= htmlspecialchars($_POST['telp'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="password">Password (minimal 8 karakter)</label>
            <input id="password" type="password" name="password"
                   minlength="8" required>
        </div>

        <div class="form-group">
            <label for="konfirmasi">Ulangi password</label>
            <input id="konfirmasi" type="password" name="konfirmasi"
                   minlength="8" required>
        </div>

        <?php if ($pesan !== "") { ?>
            <div class="alert alert-danger"><?= $pesan ?></div>
        <?php } ?>

        <button type="submit" name="daftar" style="width: 100%;">
            Buat Akun Peminjam
        </button>
    </form>

    <p class="subtitle">Sudah punya akun? <a href="login.php">Login</a></p>
</div>

</body>
</html>
