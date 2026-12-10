<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$user = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

$alat = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM alat")
);

$peminjaman = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM peminjaman")
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<main class="main-content">
    <div class="topbar">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></p>
    </div>

    <div class="dashboard-cards">
        <div class="stat-card">
            <p>Total Pengguna</p>
            <h3><?= $user ?></h3>
        </div>
        <div class="stat-card">
            <p>Total Alat</p>
            <h3><?= $alat ?></h3>
        </div>
        <div class="stat-card">
            <p>Total Peminjaman</p>
            <h3><?= $peminjaman ?></h3>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Menu Administrasi</h3></div>
        <a class="btn btn-primary" href="users.php">Kelola Pengguna</a>
        <a class="btn btn-primary" href="kategori.php">Kelola Kategori</a>
        <a class="btn btn-primary" href="alat.php">Kelola Alat</a>
        <a class="btn btn-danger" href="../auth/logout.php">Logout</a>
    </div>
</main>

</body>
</html>