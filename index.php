<?php

require_once "config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}

switch ($_SESSION['role']) {
    case 'admin':
        header("Location: admin/dashboard.php");
        break;
    case 'petugas':
        header("Location: petugas/dashboard.php");
        break;
    case 'peminjam':
        header("Location: peminjam/dashboard.php");
        break;
    default:
        session_destroy();
        header("Location: auth/login.php");
        break;
}

exit;
