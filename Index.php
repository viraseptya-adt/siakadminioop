<?php
session_start();

// Inisialisasi data jika belum ada
if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}

// Fungsi menghitung bobot nilai untuk IPK
function hitungBobot($nilai) {
    if ($nilai >= 85) return 4.0; // A
    if ($nilai >= 75) return 3.0; // B
    if ($nilai >= 65) return 2.0; // C
    if ($nilai >= 50) return 1.0; // D
    return 0.0; // E
}

// Logika Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['data'][$id]);
    $_SESSION['data'] = array_values($_SESSION['data']); // Reset index
    header("Location: index.php");
    exit();
}

// Statistik IPK
$totalSKS = 0;
$totalPoin = 0;
foreach ($_SESSION['data'] as $d) {
    $totalSKS += $d['sks'];
    $totalPoin += (hitungBobot($d['nilai']) * $d['sks']);
}
$ipk = ($totalSKS > 0) ? round($totalPoin / $totalSKS, 2) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD PRO - Dark Elite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg-deep: #0f172a; --card-dark: #1e293b; --accent-gold: #fbbf24; --accent-blue: #38bdf8; --text-main: #f1f5f9; }
        body { background-color: var(--bg-deep); font-family: 'Inter', sans-serif; color: var(--text-main); min-height: 100vh; }
        .navbar-brand-custom { font-weight: 800; color: var(--accent-gold); text-decoration: none; }
        .glass-card { background: var(--card-dark); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 16px; padding: 24px; }
        .form-dark { background: #0f172a !important; border: 1px solid #334155 !important; color: white !important; }
        .btn-gold { background: var(--accent-gold); color: #000; font-weight: 700; border-radius: 8px; }
        .table-dark-custom { background: var(--card-dark); color: var(--text-main); border-radius: 12px; overflow: hidden; }
        .stat-label { font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; }
        .ipk-badge { font-size: 2rem; font-weight: 800; color: var(--accent-blue); }
    </style>
</head>
<body class="py-4">

<div class="container">
    <header class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <a href="index.php" class="navbar-brand-custom h1 m-0">SIAKAD<span class="text-white">PRO</span></a>
            <p class="text-muted small m-0">System Online | Academic Year 2026/2027</p>
        </div>
        <div class="d-flex gap-2">
            <div class="glass-card py-2 px-4 d-flex align-items-center">
                <div class="me-3 text-end">
                    <div class="stat-label">Current IPK</div>
                    <div class="fw-bold text-info"><?= $ipk ?></div>
                </div>
                <div class="ipk-badge">GPA</div>
            </div>
        </div>
    </header>

    <div class="row g-4">
        <div class="col-xl-4">
            <div class="glass-card mb-4">
                <h5 class="fw-bold mb-4" style="color: var(--accent-gold);">Input Data Akademik</h5>
                <form action="proses.php" method="post">
                    <div class="mb-3">
                        <label class="stat-label mb-1">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control form-dark" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="stat-label mb-1">NIM</label>
                        <input type="text" name="nim" class="form-control form-dark" placeholder="20260001" required>
                    </div>
                    <div class="mb-3">
                        <label class="stat-label mb-1">Mata Kuliah</label>
                        <input type="text" name="matkul" class="form-control form-dark" placeholder="Contoh: Pemrograman Web" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="stat-label mb-1">SKS</label>
                            <select name="sks" class="form-control form-dark" required>
                                <option value="1">1 SKS</option>
                                <option value="2">2 SKS</option>
                                <option value="3">3 SKS</option>
                                <option value="4">4 SKS</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="stat-label mb-1">Nilai Angka</label>
                            <input type="number" name="nilai" min="0" max="100" class="form-control form-dark" placeholder="0-100" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 mt-4 py-2">SIMPAN DATA</button>
                </form>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="glass-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Kartu Hasil Studi (KHS)</h5>
                    <div class="d-flex gap-3">
                        <div class="text-end">
                            <div class="stat-label">Total SKS</div>
                            <div class="h5 fw-bold m-0 text-warning"><?= $totalSKS ?></div>
                        </div>
                        <a href="cetak.php" target="_blank" class="btn btn-sm btn-outline-info d-flex align-items-center">🖨 Cetak KHS</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Mata Kuliah</th>
                                <th class="text-center">SKS</th>
                                <th class="text-center">Angka</th>
                                <th class="text-center">Huruf</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($_SESSION['data'])): ?>
                                <?php foreach($_SESSION['data'] as $index => $d): 
                                    $n = $d['nilai'];
                                    $huruf = ($n>=85)?'A':(($n>=75)?'B':(($n>=65)?'C':(($n>=50)?'D':'E')));
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= $d['nama'] ?></div>
                                        <div class="small text-muted"><?= $d['nim'] ?></div>
                                    </td>
                                    <td class="text-info"><?= $d['matkul'] ?></td>
                                    <td class="text-center"><?= $d['sks'] ?></td>
                                    <td class="text-center"><?= $d['nilai'] ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-opacity-10 text-info border border-info px-3"><?= $huruf ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="?hapus=<?= $index ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Belum ada data nilai mahasiswa.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>