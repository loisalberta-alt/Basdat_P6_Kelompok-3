<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_sesi = trim($_POST['id_sesi'] ?? '');
    $q = pg_query_params($conn, "DELETE FROM sesi_parkir_gedung WHERE id_sesi = $1", [$id_sesi]);
    if ($q) {
        header("Location: index.php?ok=" . urlencode("Sesi parkir berhasil dihapus."));
        exit;
    }
    header("Location: index.php?err=" . urlencode("Gagal menghapus sesi: " . pg_last_error($conn)));
    exit;
}

header("Location: index.php");