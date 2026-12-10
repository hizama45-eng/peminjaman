<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'petugas') {
    die("Akses ditolak!");
}

if (isset($_POST['kembalikan'])) {

    $id = (int) $_POST['id_peminjaman'];

    $tanggal = $_POST['tanggal'];
    $kondisi = $_POST['kondisi'];
    $keterangan = mysqli_real_escape_string(
        $conn,
        $_POST['keterangan']
    );

    // Ambil tanggal rencana pengembalian
    $query = mysqli_query($conn, "
        SELECT tgl_kembali_rencana
        FROM peminjaman
        WHERE id_peminjaman=$id
        AND status='dipinjam'
    ");

    $pinjam = mysqli_fetch_assoc($query);

    if (!$pinjam) {
        die("Data peminjaman tidak ditemukan.");
    }

    // Hitung denda kerusakan
    $denda = 0;

    if ($kondisi == 'rusak ringan') {
        $denda += 10000;
    } elseif ($kondisi == 'rusak berat') {
        $denda += 20000;
    } elseif ($kondisi == 'hilang') {
        $denda += 50000;
    }

    // Hitung denda keterlambatan
    if ($tanggal > $pinjam['tgl_kembali_rencana']) {
        $denda += 5000;
    }

    mysqli_begin_transaction($conn);

    try {

        mysqli_query($conn, "
            INSERT INTO pengembalian
            (id_peminjaman, id_petugas,
             tgl_kembali_aktual, kondisi_alat,
             denda, keterangan)
            VALUES
            ($id, {$_SESSION['id_user']},
             '$tanggal', '$kondisi',
             $denda, '$keterangan')
        ");

        mysqli_query($conn, "
            UPDATE peminjaman
            SET status='dikembalikan'
            WHERE id_peminjaman=$id
        ");

        mysqli_commit($conn);

        echo "Pengembalian berhasil. Denda: Rp" .
             number_format($denda, 0, ',', '.');

    } catch (Throwable $e) {

        mysqli_rollback($conn);

        echo "Pengembalian gagal diproses.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pengembalian</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Proses Pengembalian</h2>
<a class="back-button" href="dashboard.php">← Kembali ke Dashboard</a>

<form method="POST">

    <label>ID Peminjaman</label>
    <input type="number" name="id_peminjaman" required>

    <label>Tanggal Pengembalian</label>
    <input type="date" name="tanggal"
           value="<?= date('Y-m-d') ?>" required>

    <label>Kondisi Alat</label>

    <select name="kondisi" required>
        <option value="baik">Baik</option>
        <option value="rusak ringan">Rusak ringan</option>
        <option value="rusak berat">Rusak berat</option>
        <option value="hilang">Hilang</option>
    </select>

    <label>Keterangan</label>
    <textarea name="keterangan"></textarea>

    <button name="kembalikan">
        Proses Pengembalian
    </button>

</form>

</body>
</html>