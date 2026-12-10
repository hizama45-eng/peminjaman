<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'peminjam') {
    die("Akses ditolak!");
}

if (isset($_POST['pinjam'])) {

    $id_user = $_SESSION['id_user'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $id_alat = (int) $_POST['id_alat'];
    $jumlah = (int) $_POST['jumlah'];

    mysqli_begin_transaction($conn);

    try {

        mysqli_query($conn, "
            INSERT INTO peminjaman
            (id_user, tgl_pinjam, tgl_kembali_rencana, status)
            VALUES
            ($id_user, '$tgl_pinjam', '$tgl_kembali', 'menunggu')
        ");

        $id_peminjaman = mysqli_insert_id($conn);

        mysqli_query($conn, "
            INSERT INTO detail_peminjaman
            (id_peminjaman, id_alat, jumlah)
            VALUES
            ($id_peminjaman, $id_alat, $jumlah)
        ");

        mysqli_commit($conn);

        echo "Pengajuan berhasil dikirim!";

    } catch (Throwable $e) {

        mysqli_rollback($conn);

        echo "Pengajuan gagal diproses.";
    }
}

$data = mysqli_query($conn, "
    SELECT * FROM alat
    WHERE kondisi='baik'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Daftar Alat</h2>
<a class="back-button" href="dashboard.php">← Kembali ke Dashboard</a>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<div>

    <h3><?= htmlspecialchars($row['nama_alat']) ?></h3>

    <p>Kondisi: <?= htmlspecialchars($row['kondisi']) ?></p>

    <form method="POST">

        <input type="hidden" name="id_alat"
               value="<?= $row['id_alat'] ?>">

        <label>Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" required>

        <label>Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah"
               min="1" required>

        <button name="pinjam">Ajukan Peminjaman</button>

    </form>

</div>

<?php } ?>

</body>
</html>