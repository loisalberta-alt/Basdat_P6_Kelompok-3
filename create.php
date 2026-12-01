<?php
// gedung/create.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'gedung';
$base = '../';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_gedung = trim($_POST['nama_gedung'] ?? '');
    $fakultas = trim($_POST['fakultas'] ?? '');

    $q = pg_query_params($conn, "INSERT INTO gedung_fakultas (nama_gedung, fakultas) VALUES ($1, $2)", [$nama_gedung, $fakultas]);
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Gedung berhasil ditambahkan."));
        exit;
    }
    $pesan_error = "Gagal menambah gedung: " . pg_last_error($conn);
}

include '../layout/header.php';
?>
<div class="card">
    <h3>Tambah Gedung</h3>
    <form method="POST" class="grid">
        <label>Nama Gedung<input type="text" name="nama_gedung" required></label>
        <label>Fakultas<input type="text" name="fakultas" required></label>
        <div class="btns">
            <button class="primary" type="submit">Simpan</button>
            <a class="btn" href="index.php">Kembali</a>
        </div>
    </form>
</div>
<?php include '../layout/footer.php'; ?>