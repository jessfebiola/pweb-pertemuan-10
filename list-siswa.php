
<?php
include("config.php");

$sql = "SELECT id, nama FROM calon_siswa ORDER BY id DESC";
$query = mysqli_query($db, $sql);
$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar | SMK Coding</title>
<link rel="stylesheet" href="assets/css/style.css?v=2"></head>
<body>

    <nav class="navbar">
        <div class="container nav-content">
            <div class="logo">SMK <span>CODING.</span></div>

            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="index.php#informasi">Informasi</a></li>
                <li><a href="form-daftar.php">Pendaftaran</a></li>
                <li><a href="list-siswa.php">Data Pendaftar</a></li>
                <li><a href="login.php" class="nav-login">Login Admin</a></li>
            </ul>
        </div>
    </nav>

    <section class="public-list-section">
        <div class="container">

            <div class="public-list-heading">
                <span class="form-label">PPDB ONLINE SMK CODING</span>
                <h1>Data Pendaftar</h1>
                <p>Daftar calon siswa yang telah melakukan pendaftaran di SMK Coding.</p>
            </div>

            <div class="public-list-card">

                <div class="public-list-info">
                    <div>
                        <h2>Siswa yang Sudah Mendaftar</h2>
                        <p>Daftar nama calon siswa</p>
                    </div>

                    <span class="public-list-count">
                        <?php echo $total; ?> Pendaftar
                    </span>
                </div>

                <div class="public-table-wrapper">
                    <table class="public-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Lengkap</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if ($total > 0): ?>
                                <?php $no = 1; ?>
                                <?php while ($siswa = mysqli_fetch_assoc($query)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" class="public-empty">
                                        Belum ada siswa yang mendaftar.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="public-list-action">
                <p>Belum mendaftar sebagai calon siswa?</p>
                <a href="form-daftar.php" class="btn btn-primary">
                    Daftar Sekarang →
                </a>
            </div>

        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2026 SMK Coding. Pendaftaran Siswa Baru.</p>
    </footer>

</body>
</html>
