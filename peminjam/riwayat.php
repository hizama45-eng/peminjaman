<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'peminjam') {
    die("Akses ditolak!");
}

$id = $_SESSION['id_user'];

$data = mysqli_query($conn, "
    SELECT
        peminjaman.*,
        pengembalian.tgl_kembali_aktual,
        pengembalian.kondisi_alat,
        pengembalian.denda
    FROM peminjaman
    LEFT JOIN pengembalian
    ON peminjaman.id_peminjaman =
       pengembalian.id_peminjaman
    WHERE peminjaman.id_user=$id
    ORDER BY peminjaman.tgl_pengajuan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Riwayat Peminjaman</h2>
<a class="back-button" href="dashboard.php">← Kembali ke Dashboard</a>

<table border="1" cellpadding="8">

<tr>
    <th>ID</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
    <th>Kondisi Pengembalian</th>
    <th>Denda</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<tr>

    <td><?= $row['id_peminjaman'] ?></td>

    <td><?= $row['tgl_pinjam'] ?></td>

    <td><?= $row['status'] ?></td>

    <td><?= $row['kondisi_alat'] ?? '-' ?></td>

    <td>
        Rp<?= number_format($row['denda'] ?? 0, 0, ',', '.') ?>
    </td>

</tr>

<?php } ?>

</table>

</body>
</html>