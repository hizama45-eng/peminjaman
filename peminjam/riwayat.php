<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'peminjam') {
    die("Akses ditolak!");
}

$id = (int) $_SESSION['id_user'];

$data = mysqli_query($conn, "
    SELECT
        peminjaman.id_peminjaman,
        peminjaman.tgl_pinjam,
        peminjaman.tgl_kembali_rencana,
        peminjaman.status,
        peminjaman.alasan_penolakan,
        pengembalian.tgl_kembali_aktual,
        pengembalian.kondisi_alat,
        pengembalian.denda,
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
    LEFT JOIN pengembalian
    ON peminjaman.id_peminjaman =
       pengembalian.id_peminjaman
    WHERE peminjaman.id_user=$id
    ORDER BY peminjaman.tgl_pengajuan DESC
");

$pesan = $_SESSION['borrower_flash'] ?? null;
unset($_SESSION['borrower_flash']);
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
<a class="back-button" href="../index.php">← Kembali ke Home</a>

<?php if ($pesan) { ?>
    <div class="page-message alert alert-<?= $pesan['type'] === 'success' ? 'success' : 'danger' ?>">
        <?= htmlspecialchars($pesan['message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php } ?>

<div class="table-container">
<table class="loan-table">

<tr>
    <th>ID</th>
    <th>Detail Alat</th>
    <th>Tanggal Pinjam</th>
    <th>Rencana Kembali</th>
    <th>Status</th>
    <th>Tanggal Dikembalikan</th>
    <th>Kondisi Pengembalian</th>
    <th>Denda</th>
    <th>Aksi</th>
</tr>

<?php if (mysqli_num_rows($data) === 0) { ?>
    <tr>
        <td colspan="9" class="empty-table">Belum ada riwayat peminjaman.</td>
    </tr>
<?php } ?>

<?php while ($row = mysqli_fetch_assoc($data)) {
    $badgeClass = 'badge-secondary';
    if ($row['status'] === 'menunggu') {
        $badgeClass = 'badge-warning';
    } elseif ($row['status'] === 'disetujui' || $row['status'] === 'dipinjam') {
        $badgeClass = 'badge-primary';
    } elseif ($row['status'] === 'dikembalikan') {
        $badgeClass = 'badge-success';
    } elseif ($row['status'] === 'ditolak') {
        $badgeClass = 'badge-danger';
    }
?>
<tr>
    <td>#<?= (int) $row['id_peminjaman'] ?></td>
    <td>
        <strong><?= htmlspecialchars($row['detail_alat'] ?? 'Detail alat tidak tersedia', ENT_QUOTES, 'UTF-8') ?></strong>
    </td>
    <td><?= htmlspecialchars($row['tgl_pinjam'], ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($row['tgl_kembali_rencana'], ENT_QUOTES, 'UTF-8') ?></td>
    <td>
        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars(ucfirst($row['status']), ENT_QUOTES, 'UTF-8') ?></span>
        <?php if ($row['status'] === 'ditolak' && !empty($row['alasan_penolakan'])) { ?>
            <small class="loan-note">
                Alasan penolakan: <?= htmlspecialchars($row['alasan_penolakan'], ENT_QUOTES, 'UTF-8') ?>
            </small>
        <?php } ?>
    </td>
    <td><?= htmlspecialchars($row['tgl_kembali_aktual'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($row['kondisi_alat'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
    <td>Rp<?= number_format((int) ($row['denda'] ?? 0), 0, ',', '.') ?></td>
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
</div>

</body>
</html>