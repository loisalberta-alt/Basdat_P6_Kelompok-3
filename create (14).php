<?php
// petugas/create.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'petugas';
$base = '../';
$pesan_error = '';

$res_g = pg_query($conn, "SELECT id_gedung, nama_gedung FROM gedung_fakultas ORDER BY nama_gedung");
$gedung_list = $res_g ? (pg_fetch_all($res_g) ?: []) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_petugas = trim($_POST['nama_petugas'] ?? '');
    $id_gedung = (int)($_POST['id_gedung'] ?? 0);

    $q = pg_query_params($conn, "INSERT INTO petugas_gedung (nama_petugas, id_gedung) VALUES ($1, $2)", [$nama_petugas, $id_gedung]);
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Petugas berhasil ditambahkan."));
        exit;
    }
    $pesan_error = "Gagal menambah petugas: " . pg_last_error($conn);
}

include '../layout/header.php';
?>
<div class="card">
    <h3>Tambah Petugas</h3>
    <form method="POST" class="grid">
        <label>Nama Petugas<input type="text" name="nama_petugas" required></label>
        <label>Bertugas di Gedung
            <select name="id_gedung" required>
                <option value="">-- pilih --</option>
                <?php foreach ($gedung_list as $g): ?>
                    <option value="<?= htmlspecialchars($g['id_gedung']) ?>"><?= htmlspecialchars($g['nama_gedung']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="btns">
            <button class="primary" type="submit">Simpan</button>
            <a class="btn" href="index.php">Kembali</a>
        </div>
    </form>
</div>
<?php include '../layout/footer.php'; ?>