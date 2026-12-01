
<?php
session_start();
include("../config.php");

// Proteksi halaman admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Menghitung total seluruh pendaftar
$total_query = mysqli_query($db, "SELECT COUNT(*) AS total FROM calon_siswa");
$total_siswa = mysqli_fetch_assoc($total_query)['total'];

// Mengambil seluruh data calon siswa
$siswa_query = mysqli_query(
    $db,
    "SELECT * FROM calon_siswa ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB SMK Coding</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-content">
        <div class="logo">SMK <span>CODING.</span></div>

        <ul class="nav-links">
            <li>
                <a href="../logout.php" class="nav-login">Logout</a>
            </li>
        </ul>
    </div>
</nav>

<main class="admin-dashboard">

    <div class="admin-heading">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>
    </div>

    <section class="admin-stats">
        <div class="admin-card">
            <h3>Total Pendaftar</h3>
            <p><?php echo $total_siswa; ?></p>
        </div>
    </section>

    <section class="admin-table-section">
        <h2>Data Seluruh Pendaftar</h2>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Jenis Kelamin</th>
                        <th>Agama</th>
                        <th>Asal Sekolah</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($siswa_query) > 0): ?>
                        <?php $no = 1; ?>

                        <?php while ($siswa = mysqli_fetch_assoc($siswa_query)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                                <td><?php echo htmlspecialchars($siswa['alamat']); ?></td>
                                <td><?php echo htmlspecialchars($siswa['jenis_kelamin']); ?></td>
                                <td><?php echo htmlspecialchars($siswa['agama']); ?></td>
                                <td><?php echo htmlspecialchars($siswa['sekolah_asal']); ?></td>
                                <td><?php echo htmlspecialchars($siswa['created_at']); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a
                                            href="../form-edit.php?id=<?php echo $siswa['id']; ?>"
                                            class="btn-edit"
                                        >Edit</a>

                                        <form
                                            action="../hapus.php"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?');"
                                        >
                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?php echo $siswa['id']; ?>"
                                            >
                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty-data">
                                Belum ada calon siswa yang mendaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>
