<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// TAMBAH
if (isset($_POST['tambah'])) {

    $kode = $_POST['kode'];
    $kategori = (int) $_POST['kategori'];
    $nama = $_POST['nama'];
    $kondisi = $_POST['kondisi'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($conn, "
        INSERT INTO alat
        (kode_alat, id_kategori, nama_alat, kondisi, deskripsi)
        VALUES
        ('$kode', $kategori, '$nama', '$kondisi', '$deskripsi')
    ");
}

// HAPUS
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    mysqli_query(
        $conn,
        "DELETE FROM alat WHERE id_alat=$id"
    );
}

// KATEGORI
$kategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori"
);

// DATA ALAT
$data = mysqli_query($conn, "
    SELECT alat.*, kategori.nama_kategori
    FROM alat
    JOIN kategori
    ON alat.id_kategori = kategori.id_kategori
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Alat</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Data Alat Olahraga</h2>
<a class="back-button" href="dashboard.php">← Kembali ke Dashboard</a>

<form method="POST">

    <input type="text" name="kode"
           placeholder="Kode alat">

    <input type="text" name="nama"
           placeholder="Nama alat" required>

    <select name="kategori" required>
        <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
            <option value="<?= $k['id_kategori'] ?>">
                <?= htmlspecialchars($k['nama_kategori']) ?>
            </option>
        <?php } ?>
    </select>

    <select name="kondisi">
        <option value="baik">Baik</option>
        <option value="rusak ringan">Rusak ringan</option>
        <option value="rusak berat">Rusak berat</option>
    </select>

    <textarea name="deskripsi"
              placeholder="Deskripsi alat"></textarea>

    <button name="tambah">Tambah Alat</button>

</form>

<table border="1" cellpadding="8">

<tr>
    <th>Kode</th>
    <th>Nama Alat</th>
    <th>Kategori</th>
    <th>Kondisi</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<tr>
    <td><?= htmlspecialchars($row['kode_alat'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['nama_alat']) ?></td>
    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
    <td><?= htmlspecialchars($row['kondisi']) ?></td>
    <td>
        <a href="?hapus=<?= $row['id_alat'] ?>">
            Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>