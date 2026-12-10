
<?php

require_once "config/koneksi.php";

// Jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}

// Arahkan berdasarkan role
if ($_SESSION['role'] == 'admin') {

    header("Location: admin/index.php");

} elseif ($_SESSION['role'] == 'petugas') {

    header("Location: petugas/index.php");

} elseif ($_SESSION['role'] == 'peminjam') {

    header("Location: peminjam/index.php");

} else {

    session_destroy();
    header("Location: auth/login.php");

}

exit;
