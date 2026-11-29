<?php
session_start();

// --- KONEKSI DATABASE ---
$host     = "127.0.0.1";
$user     = "root";
$pass     = "";           // Sesuaikan jika MySQL kamu memakai password
$db       = "db_poliklinik";
$port     = 3306;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// --- INISIALISASI VARIABEL ---
$kode_ruang = $nama_poli = $blok_gedung = $lantai = $nomor_ruang = $status_poli = $inventaris_alat = ""; 
$kode_ruangErr = $nama_poliErr = $blok_gedungErr = $lantaiErr = $nomor_ruangErr = $status_poliErr = $inventaris_alatErr = "";
$successMsg = $errorMsg = "";

// --- PROSES SUBMIT FORM ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validasi Kode Ruang
    $kode_ruang = trim($_POST["kode_ruang"] ?? "");
    if (empty($kode_ruang)) {
        $kode_ruangErr = "Kode ruang wajib diisi";
    }

    // Validasi Nama Poli
    $nama_poli = trim($_POST["nama_poli"] ?? "");
    if (empty($nama_poli)) {
        $nama_poliErr = "Nama poli wajib diisi";
    }

    // Validasi Blok Gedung
    $blok_gedung = trim($_POST["blok_gedung"] ?? ""); 
    if (empty($blok_gedung)) {
        $blok_gedungErr = "Pilih blok gedung";
    }

    // Validasi Lantai
    $lantai = trim($_POST["lantai"] ?? ""); 
    if (empty($lantai)) {
        $lantaiErr = "Lantai wajib diisi";
    } elseif (!ctype_digit($lantai)) {
        $lantaiErr = "Lantai hanya boleh berupa angka";
    }

    // Validasi Nomor Ruangan
    $nomor_ruang = trim($_POST["nomor_ruang"] ?? "");
    if (empty($nomor_ruang)) {
        $nomor_ruangErr = "Nomor ruangan wajib diisi";
    } elseif (!ctype_digit($nomor_ruang)) {
        $nomor_ruangErr = "Nomor ruangan hanya boleh berupa angka";
    }

    // Validasi Status Poli
    $status_poli = trim($_POST["status_poli"] ?? ""); 
    if (empty($status_poli)) {
        $status_poliErr = "Pilih status operasional poli";
    }

    // Validasi Inventaris Alat Medis
    $inventaris_alat = trim($_POST["inventaris_alat"] ?? "");
    if (empty($inventaris_alat)) {
        $inventaris_alatErr = "Inventaris alat medis wajib diisi";
    }

    // --- SIMPAN KE DATABASE ---
    if (!$kode_ruangErr && !$nama_poliErr && !$blok_gedungErr && !$lantaiErr && !$nomor_ruangErr && !$status_poliErr && !$inventaris_alatErr) {
        
        $sql = "INSERT INTO ruang_poliklinik (kode_ruang, nama_poli, blok_gedung, lantai, nomor_ruang, status_poli, inventaris_alat) 
                VALUES ('$kode_ruang', '$nama_poli', '$blok_gedung', '$lantai', '$nomor_ruang', '$status_poli', '$inventaris_alat')";

        if (mysqli_query($conn, $sql)) {
            $successMsg = "Data Ruang Poliklinik berhasil disimpan!";
            $kode_ruang = $nama_poli = $blok_gedung = $lantai = $nomor_ruang = $status_poli = $inventaris_alat = "";
        } else {
            $errorMsg = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}

// --- FETCH DATA TERBARU ---
$resultData = mysqli_query($conn, "SELECT * FROM ruang_poliklinik ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Sehat - Manajemen Ruang Poliklinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-custom { background-color: #0d6efd; }
        .hero-section { background-color: #f8f9fa; padding: 40px 0; border-bottom: 1px solid #dee2e6; }
        .form-card { background: #ffffff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .error-text { color: #dc3545; font-size: 0.875rem; }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Klinik Sehat Rawat Jalan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Ruang Poliklinik</a></li>
                    <li class="nav-item"><a class="nav-link" href="daftar-poli.php">Daftar Poliklinik</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container text-center text-md-start">
            <h1 class="h2 fw-bold mb-2">Modul Manajemen Ruang Poliklinik</h1>
            <p class="text-muted mb-0">Sistem Pengelolaan Master Ruangan, Lokasi Gedung, dan Inventaris Alat Medis Klinik Rawat Jalan.</p>
        </div>
    </section>

    <!-- FORM INPUT -->
    <section class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="form-card">
                        <h2 class="h4 fw-bold mb-3 border-bottom pb-2">Form Tambah Ruang Poliklinik</h2>

                        <?php if ($successMsg): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $successMsg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($errorMsg): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $errorMsg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">

                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label for="kode_ruang" class="form-label fw-semibold">Kode Ruang</label>
                                    <input type="text" class="form-control" id="kode_ruang" name="kode_ruang" placeholder="Contoh: POL-001" value="<?php echo $kode_ruang; ?>">
                                    <span class="error-text"><?php echo $kode_ruangErr; ?></span>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nama_poli" class="form-label fw-semibold">Nama Poli</label>
                                    <input type="text" class="form-control" id="nama_poli" name="nama_poli" placeholder="Contoh: Poli Gigi" value="<?php echo $nama_poli; ?>">
                                    <span class="error-text"><?php echo $nama_poliErr; ?></span>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4 mb-3">
                                    <label for="blok_gedung" class="form-label fw-semibold">Blok Gedung</label>
                                    <select class="form-select" id="blok_gedung" name="blok_gedung">
                                        <option value="" selected disabled>-- Pilih Gedung --</option>
                                        <option value="Gedung A" <?php echo ($blok_gedung == "Gedung A") ? "selected" : ""; ?>>Gedung A</option>
                                        <option value="Gedung B" <?php echo ($blok_gedung == "Gedung B") ? "selected" : ""; ?>>Gedung B</option>
                                        <option value="Gedung C" <?php echo ($blok_gedung == "Gedung C") ? "selected" : ""; ?>>Gedung C</option>
                                    </select>
                                    <span class="error-text"><?php echo $blok_gedungErr; ?></span>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="lantai" class="form-label fw-semibold">Lantai</label>
                                    <input type="text" class="form-control" id="lantai" name="lantai" placeholder="Contoh: 1" value="<?php echo $lantai; ?>">
                                    <span class="error-text"><?php echo $lantaiErr; ?></span>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="nomor_ruang" class="form-label fw-semibold">Nomor Ruangan</label>
                                    <input type="text" class="form-control" id="nomor_ruang" name="nomor_ruang" placeholder="Contoh: 101" value="<?php echo $nomor_ruang; ?>">
                                    <span class="error-text"><?php echo $nomor_ruangErr; ?></span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="status_poli" class="form-label fw-semibold">Status Operasional Poli</label>
                                <select class="form-select" id="status_poli" name="status_poli">
                                    <option value="" selected disabled>-- Pilih Status --</option>
                                    <option value="Aktif" <?php echo ($status_poli == "Aktif") ? "selected" : ""; ?>>Aktif</option>
                                    <option value="Non-Aktif" <?php echo ($status_poli == "Non-Aktif") ? "selected" : ""; ?>>Non-Aktif</option>
                                    <option value="Pemeliharaan" <?php echo ($status_poli == "Pemeliharaan") ? "selected" : ""; ?>>Pemeliharaan</option>
                                </select>
                                <span class="error-text"><?php echo $status_poliErr; ?></span>
                            </div>

                            <div class="mb-3">
                                <label for="inventaris_alat" class="form-label fw-semibold">Inventaris Alat Medis</label>
                                <textarea class="form-control" id="inventaris_alat" name="inventaris_alat" rows="3" placeholder="Contoh: Dental Chair, Stetoskop, Tensimeter..."><?php echo $inventaris_alat; ?></textarea>
                                <span class="error-text"><?php echo $inventaris_alatErr; ?></span>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Simpan Data Ruangan</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TABEL DATA DARI DATABASE -->
    <section class="pb-5">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h3 class="h5 fw-bold mb-0">Daftar Ruang Poliklinik</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Poli</th>
                                    <th>Gedung</th>
                                    <th>Lantai</th>
                                    <th>No. Ruang</th>
                                    <th>Status</th>
                                    <th>Inventaris Alat Medis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($resultData) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($resultData)): ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo htmlspecialchars($row['kode_ruang']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_poli']); ?></td>
                                            <td><?php echo htmlspecialchars($row['blok_gedung']); ?></td>
                                            <td><?php echo htmlspecialchars($row['lantai']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nomor_ruang']); ?></td>
                                            <td>
                                                <span class="badge <?php echo ($row['status_poli'] == 'Aktif') ? 'bg-success' : (($row['status_poli'] == 'Pemeliharaan') ? 'bg-warning text-dark' : 'bg-danger'); ?>">
                                                    <?php echo htmlspecialchars($row['status_poli']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['inventaris_alat']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-3 text-muted">Belum ada data ruangan di database.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-light text-center py-3 border-top">
        <p class="mb-0 text-muted">&copy; 2026 Sistem Informasi Klinik Rawat Jalan - Modul D</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>