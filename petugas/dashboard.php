
<?php
require_once "../config/koneksi.php";

// Cek login dan role
if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'petugas') {
    die("Akses ditolak!");
}

// Menghitung jumlah pengajuan
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM peminjaman
    WHERE status = 'menunggu'
"))['total'];

// Menghitung peminjaman disetujui
$disetujui = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM peminjaman
    WHERE status = 'disetujui'
"))['total'];

// Menghitung alat yang sedang dipinjam
$dipinjam = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM peminjaman
    WHERE status = 'dipinjam'
"))['total'];

// Mengambil pengajuan terbaru
$data = mysqli_query($conn, "
    SELECT peminjaman.*,
        users.nama_lengkap,
        (
            SELECT GROUP_CONCAT(
                CONCAT(alat.nama_alat, ' x ', detail_peminjaman.jumlah)
                ORDER BY alat.nama_alat
                SEPARATOR ', '
            )
            FROM detail_peminjaman
            JOIN alat ON alat.id_alat = detail_peminjaman.id_alat
            WHERE detail_peminjaman.id_peminjaman = peminjaman.id_peminjaman
        ) AS detail_alat
    FROM peminjaman
    JOIN users
    ON peminjaman.id_user = users.id_user
    WHERE peminjaman.status = 'menunggu'
    ORDER BY peminjaman.id_peminjaman DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Dashboard Petugas</h1>

<p>
    Selamat datang,
    <b><?= htmlspecialchars($_SESSION['nama']) ?></b>
</p>

<hr>

<h3>Ringkasan Data</h3>

<table border="1" cellpadding="12">
    <tr>
        <th>Menunggu ACC</th>
        <th>Disetujui</th>
        <th>Sedang Dipinjam</th>
    </tr>

    <tr>
        <td><?= $menunggu ?></td>
        <td><?= $disetujui ?></td>
        <td><?= $dipinjam ?></td>
    </tr>
</table>

<hr>

<h3>Pengajuan Terbaru</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>ID Peminjaman</th>
        <th>Nama Peminjam</th>
        <th>Nama Barang</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $row['id_peminjaman'] ?></td>
        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
        <td><?= htmlspecialchars($row['detail_alat'] ?? 'Detail alat tidak tersedia', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($row['tgl_pinjam'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($row['tgl_kembali_rencana'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <?php } ?>
</table>

<hr>

<h3>Menu Petugas</h3>

<ul>
    <li><a href="peminjaman.php">Kelola Peminjaman</a></li>
    <li><a href="pengembalian.php">Proses Pengembalian</a></li>
    <li><a href="../auth/logout.php">Logout</a></li>
</ul>

</body>
</html>
