
<?php
session_start();
if (!isset($_SESSION['data']) || empty($_SESSION['data'])) {
    die("Tidak ada data untuk dicetak.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak KHS - SIAKAD PRO</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; }
        .print-btn { margin-bottom: 20px; padding: 10px 20px; background: #fbbf24; border: none; cursor: pointer; }
        @print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨 Klik Untuk Cetak / Save PDF</button>
    <div class="header">
        <h2>KARTU HASIL STUDI (KHS)</h2>
        <p>Tahun Akademik 2026/2027</p>
    </div>
    <p>Nama Mahasiswa: <?= $_SESSION['data'][0]['nama'] ?></p>
    <p>NIM: <?= $_SESSION['data'][0]['nim'] ?></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Nilai Angka</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($_SESSION['data'] as $i => $d): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= $d['matkul'] ?></td>
                <td><?= $d['sks'] ?></td>
                <td><?= $d['nilai'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
