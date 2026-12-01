<?php
// pelanggaran/create.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'pelanggaran';
$base = '../';
$pesan_error = '';

$res_s = pg_query($conn, "SELECT id_sesi, plat_nomor FROM sesi_parkir_gedung ORDER BY waktu_masuk_gedung DESC");
$sesi_list = $res_s ? (pg_fetch_all($res_s) ?: []) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_sesi = trim($_POST['id_sesi'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    $q = pg_query_params(
        $conn,
        "INSERT INTO pelanggaran_hak_zona (id_sesi, keterangan) VALUES ($1, $2)",
        [$id_sesi, $keterangan]
    );
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Pelanggaran berhasil dicatat."));
        exit;
    }
    $pesan_error = "Gagal mencatat pelanggaran: " . pg_last_error($conn);
}

include '../layout/header.php';
?>
<div class="card">
    <h3>Catat Pelanggaran Hak Zona</h3>
    <form method="POST" class="grid">
        <label>Sesi Parkir
            <select name="id_sesi" required>
                <option value="">-- pilih --</option>
                <?php foreach ($sesi_list as $s): ?>
                    <option value="<?= htmlspecialchars($s['id_sesi']) ?>"><?= htmlspecialchars($s['id_sesi']) ?> — <?= htmlspecialchars($s['plat_nomor']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Keterangan Pelanggaran
            <input type="text" name="keterangan" required placeholder="Contoh: Parkir di luar zona peruntukan">
        </label>
        <div class="btns">
            <button class="primary" type="submit">Simpan</button>
            <a class="btn" href="index.php">Kembali</a>
        </div>
    </form>
</div>
<?php include '../layout/footer.php'; ?>