<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'zona';
$base = '../';
$pesan_error = '';

$res_gedung = pg_query($conn, "SELECT id_gedung, nama_gedung, fakultas FROM gedung_fakultas ORDER BY nama_gedung");
$gedung_list = $res_gedung ? (pg_fetch_all($res_gedung) ?: []) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_gedung = (int)($_POST['id_gedung'] ?? 0);
    $nama_zona = trim($_POST['nama_zona'] ?? '');
    $kapasitas_maksimal = (int)($_POST['kapasitas_maksimal'] ?? 0);

    if ($id_gedung <= 0 || $nama_zona === '' || $kapasitas_maksimal <= 0) {
        $pesan_error = "Lengkapi semua field dan pastikan kapasitas minimal 1.";
    } else {
        $q = pg_query_params(
            $conn,
            "INSERT INTO zona_parkir_gedung (id_gedung, nama_zona, kapasitas_maksimal)
             VALUES ($1, $2, $3)",
            [$id_gedung, $nama_zona, $kapasitas_maksimal]
        );
        if ($q) {
            header("Location: index.php?ok=" . urlencode("Zona parkir berhasil ditambahkan."));
            exit;
        }
        $pesan_error = "Gagal menambah zona: " . pg_last_error($conn);
    }
}

include '../layout/header.php';
?>
<div class="card">
    <h3>Tambah Zona Parkir</h3>
    <form method="POST" class="grid">
        <label>Gedung
            <select name="id_gedung" required>
                <option value="">-- pilih gedung --</option>
                <?php foreach ($gedung_list as $g): ?>
                    <option value="<?= htmlspecialchars($g['id_gedung']) ?>"><?= htmlspecialchars($g['nama_gedung']) ?> (<?= htmlspecialchars($g['fakultas']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Nama Zona
            <input type="text" name="nama_zona" required placeholder="Contoh: Zona A Mahasiswa">
        </label>
        <label>Kapasitas Maksimal
            <input type="number" name="kapasitas_maksimal" min="1" required>
        </label>
        <div class="btns">
            <button class="primary" type="submit">Simpan</button>
            <a class="btn" href="index.php">Kembali</a>
        </div>
    </form>
</div>
<?php include '../layout/footer.php'; ?>