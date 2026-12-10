
<?php

require_once "../config/koneksi.php";

// Jika sudah login
if (isset($_SESSION['id_user'])) {

    header("Location: ../index.php");
    exit;

}

// Jika belum login
header("Location: login.php");
exit;
