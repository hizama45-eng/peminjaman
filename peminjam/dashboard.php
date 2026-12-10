
<?php
require_once "../config/koneksi.php";

// Cek login dan role
if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'peminjam') {
    die("Akses ditolak!");
}

// ID pengguna yang sedang login
$id_user = (int) $_SESSION['id_user'];

// Total peminjaman
$total = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS jumlah
    FROM peminjaman
    WHERE id_user = $id_user
"))['jumlah'];

// Pengajuan menunggu
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS jumlah
    FROM peminjaman
    WHERE id_user = $id_user
    AND status = 'menunggu'
"))['jumlah'];

// Peminjaman aktif
$aktif = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS jumlah
    FROM peminjaman
    WHERE id_user = $id_user
    AND status IN ('disetujui', 'dipinjam')
"))['jumlah'];

// Riwayat peminjaman
$data = mysqli_query($conn, "
    SELECT peminjaman.*,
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
    WHERE id_user = $id_user
    ORDER BY id_peminjaman DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Dashboard Peminjam</h1>

<p>
    Selamat datang,
    <b><?= htmlspecialchars($_SESSION['nama']) ?></b>
</p>

<hr>

<h3>Ringkasan Peminjaman</h3>

<table border="1" cellpadding="12">
    <tr>
        <th>Total Peminjaman</th>
        <th>Menunggu Persetujuan</th>
        <th>Peminjaman Aktif</th>
    </tr>

    <tr>
        <td><?= $total ?></td>
        <td><?= $menunggu ?></td>
        <td><?= $aktif ?></td>
    </tr>
</table>

<hr>

<h3>Riwayat Peminjaman Terbaru</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>ID Peminjaman</th>
        <th>Nama Barang</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>

    <tr>
        <td><?= $row['id_peminjaman'] ?></td>
        <td><?= htmlspecialchars($row['detail_alat'] ?? 'Detail alat tidak tersedia', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($row['tgl_pinjam'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($row['tgl_kembali_rencana'], ENT_QUOTES, 'UTF-8') ?></td>
        <td>
            <?= htmlspecialchars(ucfirst($row['status']), ENT_QUOTES, 'UTF-8') ?>
            <?php if ($row['status'] === 'ditolak' && !empty($row['alasan_penolakan'])) { ?>
                <small class="loan-note">
                    Alasan penolakan: <?= htmlspecialchars($row['alasan_penolakan'], ENT_QUOTES, 'UTF-8') ?>
                </small>
            <?php } ?>
        </td>
        <td>
            <?php if ($row['status'] === 'menunggu') { ?>
                <form method="POST" action="batalkan.php"
                      onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                    <input type="hidden" name="id" value="<?= (int) $row['id_peminjaman'] ?>">
                    <button class="btn btn-danger cancel-button" type="submit" name="batalkan">
                        Batalkan
                    </button>
                </form>
            <?php } else { ?>
                -
            <?php } ?>
        </td>
    </tr>

    <?php } ?>
</table>

<hr>

<h3>Menu Peminjam</h3>

<ul>
    <li><a href="alat.php">Lihat dan Pinjam Alat</a></li>
    <li><a href="riwayat.php">Riwayat Peminjaman</a></li>
    <li><a href="../auth/logout.php">Logout</a></li>
</ul>

</body>
</html>
