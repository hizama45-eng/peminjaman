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

<h2>Dashboard Admin</h2>

<h3>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?></h3>

<p>Total Pengguna: <?= $user ?></p>

<p>Total Alat: <?= $alat ?></p>

<p>Total Peminjaman: <?= $peminjaman ?></p>

<a href="users.php">Kelola Pengguna</a><br>
<a href="kategori.php">Kelola Kategori</a><br>
<a href="alat.php">Kelola Alat</a><br>
<a href="../auth/logout.php">Logout</a>