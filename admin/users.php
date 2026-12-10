<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) ||
    $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// TAMBAH DATA
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $telp = $_POST['telp'];

    // CEK DULU, USERNAME UDAH ADA APA BELUM
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username sudah dipakai');</script>";
    } else {
        mysqli_query($conn, "
            INSERT INTO users
            (nama_lengkap, username, password, role, no_telp)
            VALUES
            ('$nama', '$username', '$password', '$role', '$telp')
        ");
    }
}

// HAPUS DATA
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    mysqli_query(
        $conn,
        "DELETE FROM users WHERE id_user=$id"
    );
}

// TAMPIL DATA
$data = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Data Pengguna</h2>
<a class="back-button" href="dashboard.php">← Kembali ke Dashboard</a>

<form method="POST">

    <input type="text" name="nama"
           placeholder="Nama lengkap" required>

    <input type="text" name="username"
           placeholder="Username" required>

    <input type="password" name="password"
           placeholder="Password" required>

    <input type="text" name="telp"
           placeholder="Nomor telepon">

    <select name="role">
        <option value="admin">Admin</option>
        <option value="petugas">Petugas</option>
        <option value="peminjam">Peminjam</option>
    </select>

    <button type="submit" name="tambah">
        Tambah Pengguna
    </button>

</form>

<table border="1" cellpadding="8">

<tr>
    <th>Nama</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<tr>
    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
    <td><?= htmlspecialchars($row['username']) ?></td>
    <td><?= htmlspecialchars($row['role']) ?></td>

    <td>
        <a href="?hapus=<?= $row['id_user'] ?>"
           onclick="return confirm('Hapus pengguna?')">
           Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>