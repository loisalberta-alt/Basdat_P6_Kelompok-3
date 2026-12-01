<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config/db.php';

$active = 'dashboard';
$base = '';

$sql_zona = "SELECT z.id_zona, g.nama_gedung, z.nama_zona, z.kapasitas_maksimal,
                    z.kapasitas_maksimal - COUNT(s.id_sesi) FILTER (WHERE s.status = 'Aktif') AS sisa_slot,
                    CASE WHEN z.kapasitas_maksimal - COUNT(s.id_sesi) FILTER (WHERE s.status = 'Aktif') <= 0
                         THEN 'Penuh' ELSE 'Tersedia' END AS status_zona
             FROM zona_parkir_gedung z
             JOIN gedung_fakultas g ON g.id_gedung = z.id_gedung
             LEFT JOIN sesi_parkir_gedung s ON s.id_zona = z.id_zona
             GROUP BY z.id_zona, g.nama_gedung
             ORDER BY z.id_zona";
$res_zona = pg_query($conn, $sql_zona);
$zona_list = $res_zona ? (pg_fetch_all($res_zona) ?: []) : [];

$total_sisa = 0;
foreach ($zona_list as $z) {
    $total_sisa += (int)$z['sisa_slot'];
}

$sql_aktif = "SELECT s.id_sesi, s.plat_nomor, p.nama, g.nama_gedung, z.nama_zona, s.waktu_masuk_gedung
              FROM sesi_parkir_gedung s
              JOIN kendaraan k ON k.plat_nomor = s.plat_nomor
              JOIN pengguna p ON p.id_pengguna = k.id_pengguna
              JOIN zona_parkir_gedung z ON z.id_zona = s.id_zona
              JOIN gedung_fakultas g ON g.id_gedung = z.id_gedung
              WHERE s.status = 'Aktif'
              ORDER BY s.waktu_masuk_gedung DESC";
$res_aktif = pg_query($conn, $sql_aktif);
$aktif_list = $res_aktif ? (pg_fetch_all($res_aktif) ?: []) : [];

$sql_rekap = "SELECT g.nama_gedung, DATE(s.waktu_masuk_gedung) AS tanggal, COUNT(*) AS jumlah
              FROM sesi_parkir_gedung s
              JOIN zona_parkir_gedung z ON z.id_zona = s.id_zona
              JOIN gedung_fakultas g ON g.id_gedung = z.id_gedung
              GROUP BY g.nama_gedung, DATE(s.waktu_masuk_gedung)
              ORDER BY tanggal DESC, g.nama_gedung";
$res_rekap = pg_query($conn, $sql_rekap);
$rekap_list = $res_rekap ? (pg_fetch_all($res_rekap) ?: []) : [];

$res_langgar = pg_query($conn, "SELECT COUNT(*) AS total FROM pelanggaran_hak_zona");
$total_langgar = $res_langgar ? (int)pg_fetch_result($res_langgar, 0, 0) : 0;

$res_kend = pg_query($conn, "SELECT COUNT(*) AS total FROM kendaraan");
$total_kend = $res_kend ? (int)pg_fetch_result($res_kend, 0, 0) : 0;

include 'layout/header.php';
?>

<div class="stats">
    <div class="stat"><b><?= count($aktif_list) ?></b><span>Kendaraan sedang parkir</span></div>
    <div class="stat"><b><?= $total_sisa ?></b><span>Total slot tersisa</span></div>
    <div class="stat"><b><?= $total_langgar ?></b><span>Total pelanggaran</span></div>
    <div class="stat"><b><?= $total_kend ?></b><span>Kendaraan terdaftar</span></div>
</div>

<div class="card">
    <h3>Sisa Slot per Zona</h3>
    <div class="scroll">
        <table>
            <tr>
                <th>Gedung</th>
                <th>Zona</th>
                <th>Kapasitas</th>
                <th>Sisa Slot</th>
                <th>Status</th>
            </tr>
            <?php if (!$zona_list): ?>
                <tr><td colspan="5" class="muted">Belum ada data zona.</td></tr>
            <?php else: foreach ($zona_list as $z): ?>
                <tr>
                    <td><?= htmlspecialchars($z['nama_gedung']) ?></td>
                    <td><?= htmlspecialchars($z['nama_zona']) ?></td>
                    <td><?= htmlspecialchars($z['kapasitas_maksimal']) ?></td>
                    <td><b><?= htmlspecialchars($z['sisa_slot']) ?></b></td>
                    <td>
                        <?php if ($z['status_zona'] === 'Penuh'): ?>
                            <span class="badge r">Penuh</span>
                        <?php else: ?>
                            <span class="badge g">Tersedia</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </table>
    </div>
</div>

<div class="card">
    <h3>Kendaraan yang Sedang Parkir</h3>
    <div class="scroll">
        <table>
            <tr>
                <th>ID Sesi</th>
                <th>Plat</th>
                <th>Pemilik</th>
                <th>Gedung</th>
                <th>Zona</th>
                <th>Masuk</th>
            </tr>
            <?php if (!$aktif_list): ?>
                <tr><td colspan="6" class="muted">Belum ada data.</td></tr>
            <?php else: foreach ($aktif_list as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['id_sesi']) ?></td>
                    <td><?= htmlspecialchars($a['plat_nomor']) ?></td>
                    <td><?= htmlspecialchars($a['nama']) ?></td>
                    <td><?= htmlspecialchars($a['nama_gedung']) ?></td>
                    <td><?= htmlspecialchars($a['nama_zona']) ?></td>
                    <td><?= htmlspecialchars($a['waktu_masuk_gedung']) ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </table>
    </div>
</div>

<div class="card">
    <h3>Rekap Kendaraan Harian per Gedung</h3>
    <div class="scroll">
        <table>
            <tr>
                <th>Gedung</th>
                <th>Tanggal</th>
                <th>Jumlah Kendaraan</th>
            </tr>
            <?php if (!$rekap_list): ?>
                <tr><td colspan="3" class="muted">Belum ada data.</td></tr>
            <?php else: foreach ($rekap_list as $rk): ?>
                <tr>
                    <td><?= htmlspecialchars($rk['nama_gedung']) ?></td>
                    <td><?= htmlspecialchars($rk['tanggal']) ?></td>
                    <td><?= htmlspecialchars($rk['jumlah']) ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </table>
    </div>
</div>

<?php include 'layout/footer.php'; ?>