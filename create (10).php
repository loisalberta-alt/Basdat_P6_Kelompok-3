<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

$active = 'pengguna';
$base = '../';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nomor_induk = trim($_POST['nomor_induk'] ?? '');
    $fakultas_asal = trim($_POST['fakultas_asal'] ?? '');
    $peran = trim($_POST['peran'] ?? '');

    if ($nama === '' || $nomor_induk === '' || $fakultas_asal === '') {
        $pesan_error = "Semua field wajib diisi.";
    } else {
        $q = pg_query_params(
            $conn,
            "INSERT INTO pengguna (nama, nomor_induk, fakultas_asal, peran) VALUES ($1, $2, $3, $4)",
            [$nama, $nomor_induk, $fakultas_asal, $peran]
        );
        if ($q) {
            header("Location: index.php?ok=" . urlencode("Pengguna berhasil ditambahkan."));
            exit;
        }
        $pesan_error = "Gagal menambah pengguna: " . pg_last_error($conn);
    }
}

include '../layout/header.php';
?>
<div class="card">
    <h3>Tambah Pengguna</h3>
    <form method="POST" class="grid">
        <label>Nama<input type="text" name="nama" required></label>
        <label>NIM / NIP<input type="text" name="nomor_induk" required></label>
        <label>Fakultas<input type="text" name="fakultas_asal" required></label>
        <label>Peran
            <select name="peran">
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Dosen">Dosen</option>
                <option value="Staf">Staf</option>
            </select>
        </label>
        <div class="btns">
            <button class="primary" type="submit">Simpan</button>
            <a class="btn" href="index.php">Kembali</a>
        </div>
    </form>
</div>
<?php include '../layout/footer.php'; ?>