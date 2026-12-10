<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'petugas') {
    http_response_code(403);
    exit("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['diambil'])) {
    $_SESSION['petugas_flash'] = [
        'type' => 'danger',
        'message' => 'Konfirmasi pengambilan harus dilakukan melalui tombol di daftar peminjaman.'
    ];
    header("Location: peminjaman.php");
    exit;
}

$idInput = $_POST['id'] ?? "";
$idPeminjaman = is_scalar($idInput)
    ? filter_var((string) $idInput, FILTER_VALIDATE_INT)
    : false;

if (!$idPeminjaman || $idPeminjaman < 1) {
    $_SESSION['petugas_flash'] = [
        'type' => 'danger',
        'message' => 'Data peminjaman tidak valid.'
    ];
    header("Location: peminjaman.php");
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$transaksiDimulai = false;

try {
    mysqli_begin_transaction($conn);
    $transaksiDimulai = true;

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE peminjaman
         SET status = 'dipinjam'
         WHERE id_peminjaman = ?
           AND id_petugas = ?
           AND status = 'disetujui'"
    );
    $idPetugas = (int) $_SESSION['id_user'];
    mysqli_stmt_bind_param($stmt, "ii", $idPeminjaman, $idPetugas);
    mysqli_stmt_execute($stmt);
    $berhasilDiubah = mysqli_stmt_affected_rows($stmt) === 1;
    mysqli_stmt_close($stmt);

    if (!$berhasilDiubah) {
        mysqli_rollback($conn);
        $transaksiDimulai = false;
        $_SESSION['petugas_flash'] = [
            'type' => 'danger',
            'message' => 'Peminjaman tidak ditemukan, belum disetujui, atau ditangani petugas lain.'
        ];
    } else {
        mysqli_commit($conn);
        $transaksiDimulai = false;
        $_SESSION['petugas_flash'] = [
            'type' => 'success',
            'message' => 'Pengambilan alat berhasil dikonfirmasi.'
        ];
    }
} catch (mysqli_sql_exception $e) {
    if ($transaksiDimulai) {
        mysqli_rollback($conn);
    }
    error_log("Gagal mengonfirmasi pengambilan alat: " . $e->getMessage());
    $_SESSION['petugas_flash'] = [
        'type' => 'danger',
        'message' => 'Konfirmasi pengambilan gagal disimpan. Silakan coba kembali.'
    ];
}

header("Location: peminjaman.php");
exit;
