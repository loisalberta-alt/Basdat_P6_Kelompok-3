<?php
// pelanggaran/delete.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_pelanggaran'] ?? 0);
    $q = pg_query_params($conn, "DELETE FROM pelanggaran_hak_zona WHERE id_pelanggaran = $1", [$id]);
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Catatan pelanggaran dihapus."));
        exit;
    }
    header("Location: index.php?err=" . urlencode("Gagal hapus pelanggaran: " . pg_last_error($conn)));
    exit;
}
header("Location: index.php");