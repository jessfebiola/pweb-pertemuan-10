
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran | SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar">
        <div class="container nav-content">
            <div class="logo">SMK <span>CODING.</span></div>

            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="index.php#informasi">Informasi</a></li>
                <li><a href="form-daftar.php">Pendaftaran</a></li>
            </ul>
        </div>
    </nav>

    <section class="form-section">
        <div class="form-container">

            <div class="form-heading">
                <span class="form-label">PPDB ONLINE SMK CODING</span>
                <h1>Formulir Pendaftaran</h1>
                <p>Lengkapi data diri berikut untuk melakukan pendaftaran siswa baru.</p>
            </div>

            <form action="proses-pendaftaran.php" method="POST">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat lengkap"
                        rows="4"
                        required
                    ></textarea>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>

                    <div class="radio-group">
                        <label>
                            <input type="radio" name="jenis_kelamin" value="laki-laki" required>
                            Laki-laki
                        </label>

                        <label>
                            <input type="radio" name="jenis_kelamin" value="perempuan">
                            Perempuan
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="agama">Agama</label>
                    <select id="agama" name="agama" required>
                        <option value="">-- Pilih Agama --</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Atheis">Atheis</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sekolah_asal">Sekolah Asal</label>
                    <input
                        type="text"
                        id="sekolah_asal"
                        name="sekolah_asal"
                        placeholder="Masukkan nama sekolah asal"
                        required
                    >
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn-back">Kembali</a>
                    <button type="submit" name="daftar" class="btn-submit">
                        Daftar Sekarang →
                    </button>
                </div>

            </form>

        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2026 SMK Coding. Pendaftaran Siswa Baru.</p>
    </footer>

</body>
</html>
