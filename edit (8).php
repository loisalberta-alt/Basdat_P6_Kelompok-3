<?php
// pelanggaran/edit.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'pelanggaran';
$base = '../';
$pesan_error = '';

$id = (int)($_GET['id'] ?? $_POST['id_pelanggaran'] ?? 0);
$res = pg_query_params($conn, "SELECT * FROM pelanggaran_hak_zona WHERE id_pelanggaran = $1", [$id]);
$row = $res ? pg_fetch_assoc($res) : null;
if (!$row) {
    header("Location: index.php?err=" . urlencode("Data pelanggaran tidak ditemukan."));
    exit;
}

$res_s = pg_query($conn, "SELECT id_sesi, plat_nomor FROM sesi_parkir_gedung ORDER BY waktu_masuk_gedung DESC");
$sesi_list = $res_s ? (pg_fetch_all($res_s) ?: []) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_sesi = trim($_POST['id_sesi'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    $q = pg_query_params(
        $conn,
        "UPDATE pelanggaran_hak_zona SET id_sesi=$1, keterangan=$2 WHERE id_pelanggaran=$3",
        [$id_sesi, $keterangan, $id]
    );
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Data pelanggaran diperbarui."));
        exit;
    }
    $pesan_error = "Gagal update pelanggaran: " . pg_last_error($conn);
}

include '../layout/header.php';
?>
<div class="card">
    <h3>Edit Pelanggaran Hak Zona</h3>
    <form method="POST" class="grid">
        <input type="hidden" name="id_pelanggaran" value="<?= htmlspecialchars($row['id_pelanggaran']) ?>">
        <label>Sesi Parkir
            <select name="id_sesi" required>
                <?php foreach ($sesi_list as $s): ?>
                    <option value="<?= htmlspecialchars($s['id_sesi']) ?>" <?= $row['id_sesi'] == $s['id_sesi'] ? 'selected' : '' ?>><?= htmlspecialchars($s['id_sesi']) ?> — <?= htmlspecialchars($s['plat_nomor']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Keterangan Pelanggaran
            <input type="text" name="keterangan" value="<?= htmlspecialchars($row['keterangan'] ?? $row['jenis_pelanggaran'] ?? '') ?>" required>
        </label>
        <div class="btns">
            <button class="primary" type="submit">Simpan Perubahan</button>
            <a class="btn" href="index.php">Batal</a>
        </div>
    </form>
</div>
<?php include '../layout/footer.php'; ?>