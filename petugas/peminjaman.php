<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'petugas') {
    die("Akses ditolak!");
}

// PROSES PERSETUJUAN
if (isset($_POST['setujui'])) {

    $id = (int) $_POST['id'];

    mysqli_query($conn, "
        UPDATE peminjaman
        SET status='disetujui',
            id_petugas={$_SESSION['id_user']},
            tgl_disetujui=NOW()
        WHERE id_peminjaman=$id
        AND status='menunggu'
    ");
}

// PROSES PENOLAKAN
if (isset($_POST['tolak'])) {

    $id = (int) $_POST['id'];
    $alasan = mysqli_real_escape_string(
        $conn,
        $_POST['alasan']
    );

    mysqli_query($conn, "
        UPDATE peminjaman
        SET status='ditolak',
            id_petugas={$_SESSION['id_user']},
            alasan_penolakan='$alasan'
        WHERE id_peminjaman=$id
        AND status='menunggu'
    ");
}

// DATA PENGAJUAN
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
    ON peminjaman.id_user=users.id_user
    ORDER BY tgl_pengajuan DESC
");

$pesan = $_SESSION['petugas_flash'] ?? null;
unset($_SESSION['petugas_flash']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Peminjaman</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Data Pengajuan Peminjaman</h2>
<a class="back-button" href="../index.php">← Kembali ke Home</a>

<?php if ($pesan) { ?>
    <div class="page-message alert alert-<?= $pesan['type'] === 'success' ? 'success' : 'danger' ?>">
        <?= htmlspecialchars($pesan['message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php } ?>

<table border="1" cellpadding="8">

<tr>
    <th>Peminjam</th>
    <th>Nama Barang</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<tr>

    <td><?= htmlspecialchars($row['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?></td>

    <td><?= htmlspecialchars($row['detail_alat'] ?? 'Detail alat tidak tersedia', ENT_QUOTES, 'UTF-8') ?></td>

    <td><?= htmlspecialchars($row['tgl_pinjam'], ENT_QUOTES, 'UTF-8') ?></td>

    <td><?= htmlspecialchars($row['tgl_kembali_rencana'], ENT_QUOTES, 'UTF-8') ?></td>

    <td>
        <?= htmlspecialchars(ucfirst($row['status']), ENT_QUOTES, 'UTF-8') ?>
        <?php if ($row['status'] === 'ditolak' && !empty($row['alasan_penolakan'])) { ?>
            <small class="loan-note">
                Alasan: <?= htmlspecialchars($row['alasan_penolakan'], ENT_QUOTES, 'UTF-8') ?>
            </small>
        <?php } ?>
    </td>

    <td>

        <?php if ($row['status'] == 'menunggu') { ?>

            <form method="POST">
                <input type="hidden" name="id"
                       value="<?= $row['id_peminjaman'] ?>">

                <button name="setujui">Setujui</button>
            </form>

            <form method="POST">
                <input type="hidden" name="id"
                       value="<?= $row['id_peminjaman'] ?>">

                <input type="text" name="alasan"
                       placeholder="Alasan penolakan" required>

                <button name="tolak">Tolak</button>
            </form>

        <?php } ?>

        <?php if ($row['status'] == 'disetujui') { ?>

            <?php if ((int) $row['id_petugas'] === (int) $_SESSION['id_user']) { ?>
                <form method="POST" action="proses_diambil.php">

                    <input type="hidden" name="id"
                           value="<?= (int) $row['id_peminjaman'] ?>">

                    <button name="diambil">Konfirmasi Diambil</button>

                </form>
            <?php } else { ?>
                <span>Ditangani petugas lain</span>
            <?php } ?>

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

</body>
</html>