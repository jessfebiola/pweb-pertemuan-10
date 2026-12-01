
<?php
session_start();
include("config.php");

// Hanya admin yang boleh mengedit
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit("Akses ditolak. Hanya admin yang dapat mengedit data.");
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: admin/index.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    exit("Data siswa tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Edit Siswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<section class="form-section">
    <div class="form-container">

        <div class="form-heading">
            <h1>Edit Data Siswa</h1>
            <p>Perbarui informasi calon siswa.</p>
        </div>

        <form action="proses-edit.php" method="POST">

            <input type="hidden" name="id"
                value="<?php echo $siswa['id']; ?>">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                    value="<?php echo htmlspecialchars($siswa['nama']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required><?php
                    echo htmlspecialchars($siswa['alamat']);
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>

                <div class="radio-group">
                    <label>
                        <input type="radio" name="jenis_kelamin"
                            value="laki-laki"
                            <?php echo ($siswa['jenis_kelamin'] == 'laki-laki') ? 'checked' : ''; ?>>
                        Laki-laki
                    </label>

                    <label>
                        <input type="radio" name="jenis_kelamin"
                            value="perempuan"
                            <?php echo ($siswa['jenis_kelamin'] == 'perempuan') ? 'checked' : ''; ?>>
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Agama</label>
                <select name="agama" required>
                    <?php
                    $daftar_agama = ['Islam', 'Kristen', 'Hindu', 'Budha', 'Atheis'];

                    foreach ($daftar_agama as $agama):
                    ?>
                        <option value="<?php echo $agama; ?>"
                            <?php echo ($siswa['agama'] == $agama) ? 'selected' : ''; ?>>
                            <?php echo $agama; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Sekolah Asal</label>
                <input type="text" name="sekolah_asal"
                    value="<?php echo htmlspecialchars($siswa['sekolah_asal']); ?>"
                    required>
            </div>

            <div class="form-actions">
                <a href="admin/index.php" class="btn-back">Kembali</a>
                <button type="submit" name="simpan" class="btn-submit">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</section>

</body>
</html>
