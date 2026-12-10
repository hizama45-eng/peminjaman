<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'peminjam') {
    http_response_code(403);
    exit("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['batalkan'])) {
    $_SESSION['borrower_flash'] = [
        'type' => 'danger',
        'message' => 'Pembatalan harus dilakukan melalui tombol pada daftar peminjaman.'
    ];
    header("Location: riwayat.php");
    exit;
}

$idInput = $_POST['id'] ?? "";
$idPeminjaman = is_scalar($idInput)
    ? filter_var((string) $idInput, FILTER_VALIDATE_INT)
    : false;

if (!$idPeminjaman || $idPeminjaman < 1) {
    $_SESSION['borrower_flash'] = [
        'type' => 'danger',
        'message' => 'Data peminjaman tidak valid.'
    ];
    header("Location: riwayat.php");
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $stmt = mysqli_prepare(
        $conn,
        "UPDATE peminjaman
         SET status = 'dibatalkan'
         WHERE id_peminjaman = ?
           AND id_user = ?
           AND status = 'menunggu'"
    );
    $idUser = (int) $_SESSION['id_user'];
    mysqli_stmt_bind_param($stmt, "ii", $idPeminjaman, $idUser);
    mysqli_stmt_execute($stmt);
    $berhasilDibatalkan = mysqli_stmt_affected_rows($stmt) === 1;
    mysqli_stmt_close($stmt);

    if ($berhasilDibatalkan) {
        $_SESSION['borrower_flash'] = [
            'type' => 'success',
            'message' => 'Pengajuan peminjaman berhasil dibatalkan.'
        ];
    } else {
        $_SESSION['borrower_flash'] = [
            'type' => 'danger',
            'message' => 'Pengajuan tidak ditemukan atau sudah diproses petugas, sehingga tidak dapat dibatalkan.'
        ];
    }
} catch (mysqli_sql_exception $e) {
    error_log("Gagal membatalkan pengajuan peminjaman: " . $e->getMessage());
    $_SESSION['borrower_flash'] = [
        'type' => 'danger',
        'message' => 'Pembatalan gagal disimpan. Silakan coba kembali.'
    ];
}

header("Location: riwayat.php");
exit;
