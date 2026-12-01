
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online | SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar">
        <div class="container nav-content">
            <div class="logo">SMK <span>CODING.</span></div>

            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="#informasi">Informasi</a></li>
                <li><a href="form-daftar.php">Pendaftaran</a></li>
                <li><a href="list-siswa.php">Data Pendaftar</a></li>
                <li><a href="login.php" class="nav-login">Login Admin</a></li>
            </ul>
        </div>
    </nav>

    <header class="hero">
        <div class="container hero-content">
            <div class="hero-label">
                Penerimaan Peserta Didik Baru
            </div>

            <h1>Mulai Langkah Masa Depanmu Bersama SMK Coding</h1>

            <p>
                Bergabunglah bersama kami untuk mengembangkan
                keterampilan, kreativitas, dan kemampuan teknologi
                dalam mempersiapkan masa depan yang lebih baik.
            </p>

            <a href="form-daftar.php" class="btn btn-primary">
                Daftar Sekarang →
            </a>

            <a href="#informasi" class="btn btn-outline">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </header>

    <?php if(isset($_GET['status'])): ?>
        <div class="container">
            <div class="alert">
                <?php
                    if($_GET['status'] == 'sukses') {
                        echo "Pendaftaran siswa baru berhasil!";
                    } else {
                        echo "Pendaftaran gagal!";
                    }
                ?>
            </div>
        </div>
    <?php endif; ?>

    <section class="section" id="informasi">
        <div class="container">

            <div class="section-title">
                <h2>Informasi Pendaftaran</h2>
                <p>Kenali proses pendaftaran siswa baru di SMK Coding.</p>
            </div>

            <div class="cards">

                <div class="card">
                    <div class="card-icon">📝</div>
                    <h3>Pendaftaran Mudah</h3>
                    <p>
                        Isi formulir pendaftaran secara online
                        dengan data diri yang lengkap dan benar.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">💻</div>
                    <h3>Pembelajaran Teknologi</h3>
                    <p>
                        Kembangkan kemampuan dan keterampilan
                        di bidang teknologi dan informatika.
                    </p>
                </div>

                <div class="card">
                    <div class="card-icon">🎓</div>
                    <h3>Persiapkan Masa Depan</h3>
                    <p>
                        Mulai perjalanan pendidikan dan persiapkan
                        dirimu untuk menghadapi dunia kerja.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2026 SMK Coding. Pendaftaran Siswa Baru.</p>
    </footer>

</body>
</html>
