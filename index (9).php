<?php
// pelanggaran/index.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'pelanggaran';
$base = '../';
$pesan_sukses = $_GET['ok'] ?? '';
$pesan_error = $_GET['err'] ?? '';

$sql = "SELECT v.*, s.plat_nomor
        FROM pelanggaran_hak_zona v
        JOIN sesi_parkir_gedung s ON s.id_sesi = v.id_sesi
        ORDER BY v.id_pelanggaran DESC";
$res = pg_query($conn, $sql);
$rows = $res ? (pg_fetch_all($res) ?: []) : [];

include '../layout/header.php';
?>
<div class="card">
    <h3>Daftar Pelanggaran Hak Zona</h3>
    <p><a class="btn primary" href="create.php">+ Catat Pelanggaran</a></p>
    <div class="scroll">
        <table>
            <tr><th>ID</th><th>ID Sesi</th><th>Plat</th><th>Keterangan Pelanggaran</th><th>Aksi</th></tr>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="muted">Belum ada data.</td></tr>
            <?php else: foreach ($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['id_pelanggaran']) ?></td>
                    <td><?= htmlspecialchars($r['id_sesi']) ?></td>
                    <td><?= htmlspecialchars($r['plat_nomor']) ?></td>
                    <td><?= htmlspecialchars($r['keterangan'] ?? $r['jenis_pelanggaran'] ?? '-') ?></td>
                    <td class="act">
                        <a class="btn" href="edit.php?id=<?= urlencode($r['id_pelanggaran']) ?>">Edit</a>
                        <form method="POST" action="delete.php" onsubmit="return confirm('Hapus catatan pelanggaran ini?')">
                            <input type="hidden" name="id_pelanggaran" value="<?= htmlspecialchars($r['id_pelanggaran']) ?>">
                            <button class="danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </table>
    </div>
</div>
<?php include '../layout/footer.php'; ?>