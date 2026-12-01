<?php
// petugas/edit.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'petugas';
$base = '../';
$pesan_error = '';

$id = (int)($_GET['id'] ?? $_POST['id_petugas'] ?? 0);
$res = pg_query_params($conn, "SELECT * FROM petugas_gedung WHERE id_petugas = $1", [$id]);
$row = $res ? pg_fetch_assoc($res) : null;
if (!$row) {
    header("Location: index.php?err=" . urlencode("Data petugas tidak ditemukan."));
    exit;
}

$res_g = pg_query($conn, "SELECT id_gedung, nama_gedung FROM gedung_fakultas ORDER BY nama_gedung");
$gedung_list = $res_g ? (pg_fetch_all($res_g) ?: []) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_petugas = trim($_POST['nama_petugas'] ?? '');
    $id_gedung = (int)($_POST['id_gedung'] ?? 0);

    $q = pg_query_params($conn, "UPDATE petugas_gedung SET nama_petugas=$1, id_gedung=$2 WHERE id_petugas=$3", [$nama_petugas, $id_gedung, $id]);
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Data petugas diperbarui."));
        exit;
    }
    $pesan_error = "Gagal update petugas: " . pg_last_error($conn);
}

include '../layout/header.php';
?>
<div class="card">
    <h3>Edit Petugas</h3>
    <form method="POST" class="grid">
        <input type="hidden" name="id_petugas" value="<?= htmlspecialchars($row['id_petugas']) ?>">
        <label>Nama Petugas<input type="text" name="nama_petugas" value="<?= htmlspecialchars($row['nama_petugas']) ?>" required></label>
        <label>Bertugas di Gedung
            <select name="id_gedung" required>
                <?php foreach ($gedung_list as $g): ?>
                    <option value="<?= htmlspecialchars($g['id_gedung']) ?>" <?= $row['id_gedung'] == $g['id_gedung'] ? 'selected' : '' ?>><?= htmlspecialchars($g['nama_gedung']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="btns">
            <button class="primary" type="submit">Simpan Perubahan</button>
            <a class="btn" href="index.php">Batal</a>
        </div>
    </form>
</div>
<?php include '../layout/footer.php'; ?>