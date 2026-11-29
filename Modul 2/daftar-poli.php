<?php
// 1. Hubungkan ke database
include 'koneksi.php';

// 2. Ambil data ruang poliklinik dari database (diurutkan dari ID terbaru)
$query  = "SELECT * FROM ruang_poliklinik ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ruang Poliklinik - Klinik Sehat</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
</head>

<body>

    <!-- Header & Navigasi -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Klinik Sehat</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda / Form Input</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="daftar-poli.php">Daftar Poliklinik</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama Daftar Ruang Poliklinik -->
    <main class="py-5 bg-light" style="min-height: 80vh;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Daftar Ruang Poliklinik</h1>
                    <p class="text-muted mb-0">Master data ruangan, lokasi gedung, dan inventaris alat medis.</p>
                </div>
                <a href="index.php" class="btn btn-primary">+ Tambah Ruangan Baru</a>
            </div>

            <!-- Tabel Daftar Poliklinik -->
            <div class="table-responsive bg-white p-3 border rounded shadow-sm">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="text-center" style="width: 5%;">No</th>
                            <th scope="col" style="width: 12%;">Kode Ruang</th>
                            <th scope="col" style="width: 18%;">Nama Poli</th>
                            <th scope="col" style="width: 12%;">Gedung</th>
                            <th scope="col" class="text-center" style="width: 8%;">Lantai</th>
                            <th scope="col" class="text-center" style="width: 10%;">No. Ruang</th>
                            <th scope="col" class="text-center" style="width: 12%;">Status</th>
                            <th scope="col" style="width: 23%;">Inventaris Alat Medis</th>
                            <th scope="col" class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($result && mysqli_num_rows($result) > 0) :
                            while ($row = mysqli_fetch_assoc($result)) : 
                                // Penanganan status poli & pewarnaan badge Bootstrap
                                $status = $row['status_poli'] ?? 'Aktif';
                                $badgeClass = 'bg-secondary';
                                
                                if (strtolower($status) == 'aktif') {
                                    $badgeClass = 'bg-success';
                                } elseif (strtolower($status) == 'pemeliharaan') {
                                    $badgeClass = 'bg-warning text-dark';
                                } elseif (strtolower($status) == 'non-aktif') {
                                    $badgeClass = 'bg-danger';
                                }
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['kode_ruang']); ?></td>
                            <td><?= htmlspecialchars($row['nama_poli']); ?></td>
                            <td><?= htmlspecialchars($row['blok_gedung']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['lantai']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['nomor_ruang']); ?></td>
                            <td class="text-center">
                                <span class="badge <?= $badgeClass; ?> px-2 py-1"><?= htmlspecialchars($status); ?></span>
                            </td>
                            <td><?= htmlspecialchars($row['inventaris_alat']); ?></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ruangan ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else : 
                        ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data ruang poliklinik yang tersimpan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p class="mb-0">&copy; 2026 Sistem Informasi Klinik Rawat Jalan - Modul D (Ruang Poliklinik)</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>