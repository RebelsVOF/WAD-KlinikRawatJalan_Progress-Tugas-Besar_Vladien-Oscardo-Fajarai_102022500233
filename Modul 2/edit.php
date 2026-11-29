<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

// Ambil data ruang poliklinik berdasarkan ID
$query  = "SELECT * FROM ruang_poliklinik WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data ruangan tidak ditemukan!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ruang Poliklinik - Klinik Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm p-4">
                    <h3 class="fw-bold mb-3 border-bottom pb-2">Edit Data Ruang Poliklinik</h3>
                    <form action="proses-edit.php" method="POST">
                        <input type="hidden" name="id" value="<?= $data['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Ruang</label>
                            <input type="text" class="form-control" name="kode_ruang" value="<?= htmlspecialchars($data['kode_ruang']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Poli</label>
                            <input type="text" class="form-control" name="nama_poli" value="<?= htmlspecialchars($data['nama_poli']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Blok Gedung</label>
                            <select class="form-select" name="blok_gedung" required>
                                <option value="Gedung A" <?= ($data['blok_gedung'] == 'Gedung A') ? 'selected' : ''; ?>>Gedung A</option>
                                <option value="Gedung B" <?= ($data['blok_gedung'] == 'Gedung B') ? 'selected' : ''; ?>>Gedung B</option>
                                <option value="Gedung C" <?= ($data['blok_gedung'] == 'Gedung C') ? 'selected' : ''; ?>>Gedung C</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Lantai</label>
                                <input type="number" class="form-control" name="lantai" value="<?= htmlspecialchars($data['lantai']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nomor Ruangan</label>
                                <input type="text" class="form-control" name="nomor_ruang" value="<?= htmlspecialchars($data['nomor_ruang']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Operasional Poli</label>
                            <select class="form-select" name="status_poli" required>
                                <option value="Aktif" <?= ($data['status_poli'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Non-Aktif" <?= ($data['status_poli'] == 'Non-Aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                                <option value="Pemeliharaan" <?= ($data['status_poli'] == 'Pemeliharaan') ? 'selected' : ''; ?>>Pemeliharaan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Inventaris Alat Medis</label>
                            <textarea class="form-control" name="inventaris_alat" rows="3" required><?= htmlspecialchars($data['inventaris_alat']); ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between pt-2">
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>