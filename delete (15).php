<?php
// petugas/delete.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_petugas'] ?? 0);
    $q = pg_query_params($conn, "DELETE FROM petugas_gedung WHERE id_petugas = $1", [$id]);
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Petugas dihapus."));
        exit;
    }
    header("Location: index.php?err=" . urlencode("Gagal hapus petugas: " . pg_last_error($conn)));
    exit;
}
header("Location: index.php");