
<?php

require_once "../config/koneksi.php";

// Periksa login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Periksa role
if ($_SESSION['role'] != 'petugas') {
    header("Location: ../index.php");
    exit;
}

// Masuk dashboard petugas
header("Location: dashboard.php");
exit;
