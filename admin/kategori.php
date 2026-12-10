<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// TAMBAH
if (isset($_POST['tambah'])) {

    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($conn, "
        INSERT INTO kategori
        (nama_kategori, deskripsi)
        VALUES ('$nama', '$deskripsi')
    ");
}

// HAPUS
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    mysqli_query(
        $conn,
        "DELETE FROM kategori WHERE id_kategori=$id"
    );
}

// TAMPIL
$data = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Data Kategori</h2>
<a class="back-button" href="dashboard.php">← Kembali ke Dashboard</a>

<form method="POST">

    <input type="text" name="nama"
           placeholder="Nama kategori" required>

    <textarea name="deskripsi"
              placeholder="Deskripsi"></textarea>

    <button name="tambah">Tambah</button>

</form>

<table border="1" cellpadding="8">

<tr>
    <th>Nama Kategori</th>
    <th>Deskripsi</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<tr>
    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
    <td><?= htmlspecialchars($row['deskripsi'] ?? '') ?></td>
    <td>
        <a href="?hapus=<?= $row['id_kategori'] ?>">
            Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>