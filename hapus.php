
<?php
session_start();
include("config.php");

// Hanya admin yang boleh menghapus
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit("Akses ditolak. Hanya admin yang dapat menghapus data.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Metode tidak diizinkan.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID siswa tidak valid.");
}

$stmt = mysqli_prepare($db, "DELETE FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: admin/index.php");
    exit;
}

exit("Gagal menghapus data siswa.");
?>
