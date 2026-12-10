<?php
require_once "../config/koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'peminjam') {
    die("Akses ditolak!");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$pesan = "";
$jenisPesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_alat'])) {
    $idUser = (int) $_SESSION['id_user'];
    $idAlatInput = $_POST['id_alat'] ?? "";
    $jumlahInput = $_POST['jumlah'] ?? "";
    $tglPinjamInput = $_POST['tgl_pinjam'] ?? "";
    $tglKembaliInput = $_POST['tgl_kembali'] ?? "";
    $idAlat = is_scalar($idAlatInput)
        ? filter_var((string) $idAlatInput, FILTER_VALIDATE_INT)
        : false;
    $jumlah = is_scalar($jumlahInput)
        ? filter_var((string) $jumlahInput, FILTER_VALIDATE_INT)
        : false;
    $tglPinjam = is_string($tglPinjamInput) ? trim($tglPinjamInput) : "";
    $tglKembali = is_string($tglKembaliInput) ? trim($tglKembaliInput) : "";
    $tanggalPinjam = DateTime::createFromFormat('!Y-m-d', $tglPinjam);
    $tanggalKembali = DateTime::createFromFormat('!Y-m-d', $tglKembali);
    $hariIni = date('Y-m-d');

    if (!$idAlat || !$jumlah || $jumlah < 1) {
        $pesan = "Pilih alat dan jumlah yang valid.";
    } elseif (!$tanggalPinjam || $tanggalPinjam->format('Y-m-d') !== $tglPinjam ||
        !$tanggalKembali || $tanggalKembali->format('Y-m-d') !== $tglKembali) {
        $pesan = "Tanggal peminjaman tidak valid.";
    } elseif ($tglPinjam < $hariIni || $tglKembali <= $tglPinjam) {
        $pesan = "Tanggal kembali harus setelah tanggal pinjam dan tanggal pinjam tidak boleh di masa lalu.";
    } else {
        $cekAlat = mysqli_prepare(
            $conn,
            "SELECT id_alat FROM alat WHERE id_alat = ? AND kondisi = 'baik'"
        );
        mysqli_stmt_bind_param($cekAlat, "i", $idAlat);
        mysqli_stmt_execute($cekAlat);
        mysqli_stmt_store_result($cekAlat);
        $alatTersedia = mysqli_stmt_num_rows($cekAlat) === 1;
        mysqli_stmt_close($cekAlat);

        if (!$alatTersedia) {
            $pesan = "Alat tersebut tidak tersedia untuk dipinjam.";
        } else {
            $transaksiDimulai = false;

            try {
                mysqli_begin_transaction($conn);
                $transaksiDimulai = true;

                $insertPeminjaman = mysqli_prepare(
                    $conn,
                    "INSERT INTO peminjaman
                        (id_user, tgl_pinjam, tgl_kembali_rencana, status)
                     VALUES (?, ?, ?, 'menunggu')"
                );
                mysqli_stmt_bind_param(
                    $insertPeminjaman,
                    "iss",
                    $idUser,
                    $tglPinjam,
                    $tglKembali
                );
                mysqli_stmt_execute($insertPeminjaman);
                $idPeminjaman = mysqli_insert_id($conn);
                mysqli_stmt_close($insertPeminjaman);

                $insertDetail = mysqli_prepare(
                    $conn,
                    "INSERT INTO detail_peminjaman (id_peminjaman, id_alat, jumlah)
                     VALUES (?, ?, ?)"
                );
                mysqli_stmt_bind_param(
                    $insertDetail,
                    "iii",
                    $idPeminjaman,
                    $idAlat,
                    $jumlah
                );
                mysqli_stmt_execute($insertDetail);
                mysqli_stmt_close($insertDetail);

                mysqli_commit($conn);
                $transaksiDimulai = false;
                $_SESSION['borrower_flash'] = [
                    'type' => 'success',
                    'message' => 'Pengajuan berhasil dikirim dan menunggu persetujuan petugas. Kamu dapat membatalkannya dari riwayat selama belum diproses.'
                ];
                header("Location: riwayat.php");
                exit;
            } catch (mysqli_sql_exception $e) {
                if ($transaksiDimulai) {
                    mysqli_rollback($conn);
                }
                error_log("Gagal menyimpan pengajuan peminjaman: " . $e->getMessage());
                $pesan = "Pengajuan gagal disimpan. Silakan coba kembali.";
            }
        }
    }
}

$hasilAlat = mysqli_query($conn, "
    SELECT
        kategori.id_kategori,
        kategori.nama_kategori,
        kategori.deskripsi AS deskripsi_kategori,
        alat.id_alat,
        alat.kode_alat,
        alat.nama_alat,
        alat.kondisi,
        alat.deskripsi AS deskripsi_alat
    FROM kategori
    INNER JOIN alat ON alat.id_kategori = kategori.id_kategori
    WHERE alat.kondisi = 'baik'
    ORDER BY kategori.nama_kategori, alat.nama_alat
");

$kategoriAlat = [];
while ($row = mysqli_fetch_assoc($hasilAlat)) {
    $idKategori = (int) $row['id_kategori'];
    if (!isset($kategoriAlat[$idKategori])) {
        $kategoriAlat[$idKategori] = [
            'nama' => $row['nama_kategori'],
            'deskripsi' => $row['deskripsi_kategori'],
            'alat' => []
        ];
    }
    $kategoriAlat[$idKategori]['alat'][] = $row;
}

$tanggalHariIni = date('Y-m-d');
$tanggalBesok = date('Y-m-d', strtotime('+1 day'));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Daftar Alat Berdasarkan Kategori</h2>
<a class="back-button" href="../index.php">← Kembali ke Home</a>

<?php if ($pesan !== "") { ?>
    <div class="page-message alert alert-<?= $jenisPesan === "success" ? "success" : "danger" ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php } ?>

<?php if (count($kategoriAlat) === 0) { ?>
    <div class="empty-state">Belum ada alat dengan kondisi baik yang dapat dipinjam.</div>
<?php } ?>

<?php foreach ($kategoriAlat as $kategori) { ?>
    <section class="category-section">
        <div class="category-header">
            <div>
                <p class="eyebrow">Kategori alat</p>
                <h3><?= htmlspecialchars($kategori['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
                <?php if (!empty($kategori['deskripsi'])) { ?>
                    <p class="category-description">
                        <?= htmlspecialchars($kategori['deskripsi'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php } ?>
            </div>
            <span class="category-count"><?= count($kategori['alat']) ?> alat</span>
        </div>

        <div class="equipment-grid">
            <?php foreach ($kategori['alat'] as $alat) { ?>
                <article class="equipment-card">
                    <div class="equipment-card-header">
                        <div>
                            <h4><?= htmlspecialchars($alat['nama_alat'], ENT_QUOTES, 'UTF-8') ?></h4>
                            <p class="equipment-code">
                                Kode: <?= htmlspecialchars($alat['kode_alat'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                        <span class="badge badge-success">Tersedia</span>
                    </div>

                    <?php if (!empty($alat['deskripsi_alat'])) { ?>
                        <p class="equipment-description">
                            <?= htmlspecialchars($alat['deskripsi_alat'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php } ?>

                    <form method="POST" class="borrow-form">
                        <input type="hidden" name="id_alat" value="<?= (int) $alat['id_alat'] ?>">

                        <div class="borrow-fields">
                            <div class="form-group">
                                <label for="tgl-pinjam-<?= (int) $alat['id_alat'] ?>">Tanggal pinjam</label>
                                <input id="tgl-pinjam-<?= (int) $alat['id_alat'] ?>"
                                       type="date" name="tgl_pinjam"
                                       min="<?= $tanggalHariIni ?>"
                                       value="<?= $tanggalHariIni ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="tgl-kembali-<?= (int) $alat['id_alat'] ?>">Rencana kembali</label>
                                <input id="tgl-kembali-<?= (int) $alat['id_alat'] ?>"
                                       type="date" name="tgl_kembali"
                                       min="<?= $tanggalBesok ?>"
                                       value="<?= $tanggalBesok ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="jumlah-<?= (int) $alat['id_alat'] ?>">Jumlah</label>
                                <input id="jumlah-<?= (int) $alat['id_alat'] ?>"
                                       type="number" name="jumlah"
                                       min="1" value="1" required>
                            </div>
                        </div>

                        <button class="btn btn-primary" type="submit" name="pinjam">
                            Ajukan Peminjaman
                        </button>
                    </form>
                </article>
            <?php } ?>
        </div>
    </section>
<?php } ?>

<script>
document.querySelectorAll('.borrow-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!window.confirm('Yakin ingin mengajukan peminjaman alat ini?')) {
            event.preventDefault();
            return;
        }

        var button = form.querySelector('button[type="submit"]');
        if (button.disabled) {
            event.preventDefault();
            return;
        }

        button.disabled = true;
        button.textContent = 'Mengirim...';
    });
});
</script>
</body>
</html>
