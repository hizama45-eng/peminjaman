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
    SELECT peminjaman.*, users.nama_lengkap
    FROM peminjaman
    JOIN users
    ON peminjaman.id_user=users.id_user
    ORDER BY tgl_pengajuan DESC
");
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
<a class="back-button" href="dashboard.php">← Kembali ke Dashboard</a>

<table border="1" cellpadding="8">

<tr>
    <th>Peminjam</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<tr>

    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>

    <td><?= $row['tgl_pinjam'] ?></td>

    <td><?= $row['tgl_kembali_rencana'] ?></td>

    <td><?= $row['status'] ?></td>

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

            <form method="POST"
                  action="proses_diambil.php">

                <input type="hidden" name="id"
                       value="<?= $row['id_peminjaman'] ?>">

                <button name="diambil">Konfirmasi Diambil</button>

            </form>

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

</body>
</html>