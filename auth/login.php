<?php
require_once "../config/koneksi.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE username='$username'
         AND status_aktif='aktif'"
    );

    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($data['role'] == 'petugas') {
            header("Location: ../petugas/dashboard.php");
        } else {
            header("Location: ../peminjam/dashboard.php");
        }

        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<h2>Login Peminjaman Alat</h2>

<form method="POST">
    <input type="text" name="username"
           placeholder="Username" required>

    <input type="password" name="password"
           placeholder="Password" required>

    <button type="submit" name="login">
        Login
    </button>
</form>

<?= isset($pesan) ? $pesan : "" ?>