
<?php
require_once "config/koneksi.php";


if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}


$role = $_SESSION['role'];


if ($role == 'admin') {
    header("Location: admin/dashboard.php");
    exit;

} elseif ($role == 'petugas') {
    header("Location: petugas/dashboard.php");
    exit;

} elseif ($role == 'peminjam') {
    header("Location: peminjam/dashboard.php");
    exit;

} else {

    session_destroy();
    header("Location: auth/login.php");
    exit;
}
?>
