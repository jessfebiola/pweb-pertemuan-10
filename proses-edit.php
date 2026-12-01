
<?php
session_start();
include("config.php");

// Hanya admin yang boleh mengubah data
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit("Akses ditolak.");
}

if (!isset($_POST['simpan'])) {
    exit("Akses dilarang.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

if (!$id || $nama === '' || $alamat === '' || $sekolah === '') {
    exit("Data tidak lengkap.");
}

$sql = "UPDATE calon_siswa
        SET nama = ?, alamat = ?, jenis_kelamin = ?,
            agama = ?, sekolah_asal = ?
        WHERE id = ?";

$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "sssssi",
    $nama,
    $alamat,
    $jk,
    $agama,
    $sekolah,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: admin/index.php");
    exit;
}

exit("Gagal menyimpan perubahan.");
?>
