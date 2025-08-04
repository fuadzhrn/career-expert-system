<?php
// Ambil hasil dari URL
$career = $_GET['career'] ?? 'Tidak ada hasil';
$score = $_GET['score'] ?? '0';

$careerNames = [
    'KK001' => 'Pengembang Perangkat Lunak (Software Developer)',
    'KK002' => 'Kecerdasan Buatan dan Machine Learning Engineer',
    'KK003' => 'Keamanan Siber (Cybersecurity Specialist)',
    'KK004' => 'Analis Data dan Ilmuwan Data',
    'KK005' => 'Pengembang Blockchain',
    'KK006' => 'Desainer Pengalaman Pengguna (UX/UI Designer)',
    'KK007' => 'Manajer Proyek IT',
    'KK008' => 'Ahli Teknologi Cloud',
    'KK009' => 'Spesialis Pemasaran Digital',
];

$careerDescriptions = [
    'KK001' => 'Bertanggung jawab mengembangkan aplikasi dan sistem perangkat lunak yang efisien dan dapat digunakan untuk berbagai keperluan.',
    'KK002' => 'Mengembangkan sistem kecerdasan buatan dan model pembelajaran mesin untuk menyelesaikan masalah kompleks.',
    'KK003' => 'Melindungi sistem dan jaringan dari serangan siber dengan pendekatan keamanan tingkat lanjut.',
    'KK004' => 'Menganalisis dan menafsirkan data besar untuk membantu pengambilan keputusan bisnis yang lebih baik.',
    'KK005' => 'Membangun sistem berbasis blockchain seperti smart contract, serta memahami konsep kriptografi dan teknologi desentralisasi.',
    'KK006' => 'Merancang antarmuka yang ramah pengguna dan memberikan pengalaman terbaik bagi pengguna aplikasi.',
    'KK007' => 'Mengelola dan mengoordinasi jalannya proyek-proyek teknologi informasi agar sesuai dengan waktu dan anggaran.',
    'KK008' => 'Mengelola layanan cloud dan infrastruktur TI berbasis internet, serta menangani masalah skalabilitas dan keamanan.',
    'KK009' => 'Merancang dan menganalisis strategi pemasaran digital untuk meningkatkan jangkauan dan engagement.'
];

$careerName = $careerNames[$career] ?? 'Karir Tidak Ditemukan';
$careerDesc = $careerDescriptions[$career] ?? 'Deskripsi belum tersedia.';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Tes Karir</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <h2>Sistem Pakar Karir</h2>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="data_indikator.php">Data Indikator Minat</a></li>
            <li><a href="data_kategori.php">Data Kategori Karir</a></li>
            <li><a href="pendapat_pakar.php">Pendapat Pakar</a></li>
            <li><a href="history.php">Riwayat</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container test-result">
            <h1>Hasil Tes Karir Anda</h1>
            <p>Karir yang cocok: <strong><?= htmlspecialchars($careerName); ?></strong></p>
            <p>Skor Kecocokan: <span class="score"><?= htmlspecialchars(round($score, 2)); ?>%</span></p>
            <p><?= htmlspecialchars($careerDesc); ?></p>
            <a href="index.php" class="btn">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
