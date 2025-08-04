<?php
session_start();
include('db_connection.php');

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Jika belum login, arahkan ke halaman login
    exit();
}

// Mengambil data indikator
$sql = "SELECT * FROM indikator_minat ORDER BY kode ASC";
$result = $conn->query($sql);
$indicators = [];
while ($row = $result->fetch_assoc()) {
    $indicators[$row['kode']] = $row['pernyataan'];
}

// Map kategori karir dengan indikator
$categoryMap = [
    'KK001' => ['IM002', 'IM003', 'IM004', 'IM005'],
    'KK002' => ['IM006', 'IM007', 'IM008', 'IM009'],
    'KK003' => ['IM010', 'IM011', 'IM012', 'IM013'],
    'KK004' => ['IM014', 'IM015', 'IM016', 'IM017'],
    'KK005' => ['IM018', 'IM019', 'IM020', 'IM021'],
    'KK006' => ['IM022', 'IM023', 'IM024', 'IM025'],
    'KK007' => ['IM026', 'IM027', 'IM028', 'IM029'],
    'KK008' => ['IM030', 'IM031', 'IM032', 'IM033'],
    'KK009' => ['IM034', 'IM035', 'IM036', 'IM037'],
];

$careerTips = [
    'KK001' => 'Pelajari algoritma dan struktur data secara mendalam. Ikuti kursus coding online dan buat proyek nyata.',
    'KK002' => 'Fokus pada statistik, Python, dan pustaka ML seperti TensorFlow. Bangun model kecil dari dataset umum.',
    'KK003' => 'Pelajari keamanan jaringan dan lakukan simulasi pentesting secara legal. Sertifikasi seperti CEH bisa membantu.',
    'KK004' => 'Kuasai SQL, Python, dan visualisasi data. Mulai dari data cleaning hingga membuat dashboard.',
    'KK005' => 'Pelajari smart contracts dengan Solidity dan teknologi blockchain. Coba buat DApps kecil untuk latihan.',
    'KK006' => 'Fokus pada desain interaktif dan UX research. Gunakan tools seperti Figma, Adobe XD, dan Sketch.',
    'KK007' => 'Tingkatkan kemampuan manajemen waktu dan komunikasi tim. Tools seperti Trello, Asana, dan Scrum sangat berguna.',
    'KK008' => 'Pahami konsep cloud seperti IaaS, PaaS, dan SaaS. Mulailah dari AWS Free Tier untuk latihan.',
    'KK009' => 'Kuasai tools pemasaran seperti Google Analytics dan Meta Ads. Pelajari dasar SEO dan konten marketing.'
];

// Langkah tes
$step = isset($_SESSION['step']) ? $_SESSION['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == 1) {
        $_SESSION['jawaban']['IM001'] = $_POST['jawaban'];
        $_SESSION['step'] = 2;
        header("Location: test.php");
        exit();
    }

    if ($step == 2) {
        if (isset($_POST['kategori'])) {
            $kode = $_POST['kategori'];
            $_SESSION['kategori_terpilih'] = $kode;
            $_SESSION['jawaban'][$categoryMap[$kode][0]] = 'ya';
        }
        $_SESSION['step'] = 3;
        header("Location: test.php");
        exit();
    }    

    if ($step == 3) {
        $kategori = $_SESSION['kategori_terpilih'];
        $indikator = $categoryMap[$kategori];
        for ($i = 1; $i < 4; $i++) {
            $_SESSION['jawaban'][$indikator[$i]] = $_POST['jawaban'][$indikator[$i]];
        }

        $yaCount = 0;
        foreach ($categoryMap[$kategori] as $kode) {
            if (isset($_SESSION['jawaban'][$kode]) && $_SESSION['jawaban'][$kode] === 'ya') {
                $yaCount++;
            }
        }

        $score = ($yaCount / 4) * 100;

        $stmt = $conn->prepare("INSERT INTO tes_result (career, score) VALUES (?, ?)");
        $stmt->bind_param("si", $kategori, $score);
        $stmt->execute();

        $_SESSION['step'] = 4;
        $_SESSION['final_result'] = [
            'career' => $kategori,
            'score' => $score
        ];
        header("Location: test.php");
        exit();
    }
}

// Menampilkan hasil tes pada langkah 4
if ($step == 4) {
    $result = $_SESSION['final_result'];

    $categoryDescriptions = [
        'KK001' => 'Pengembang Perangkat Lunak (Software Developer)',
        'KK002' => 'Kecerdasan Buatan dan Pembelajaran Mesin (AI & Machine Learning Engineer)',
        'KK003' => 'Keamanan Siber (Cybersecurity Specialist)',
        'KK004' => 'Analis Data dan Ilmuwan Data (Data Analyst / Data Scientist)',
        'KK005' => 'Pengembang Blockchain (Blockchain Developer)',
        'KK006' => 'Desainer Pengalaman Pengguna (UX/UI Designer)',
        'KK007' => 'Manajer Proyek IT (IT Project Manager)',
        'KK008' => 'Ahli Teknologi Cloud (Cloud Architect / Engineer)',
        'KK009' => 'Spesialis Pemasaran Digital (Digital Marketing Specialist)',
    ];

    $careerCode = $result['career'];
    $careerDesc = $categoryDescriptions[$careerCode] ?? 'Kategori tidak ditemukan.';
    $tips = $careerTips[$careerCode] ?? 'Tips belum tersedia.';
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Hasil Tes</title>
        <link rel="stylesheet" href="assets/css/style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            .test-result-box {
                background: #ffffff;
                border-radius: 12px;
                padding: 30px;
                max-width: 600px;
                margin: 40px auto;
                box-shadow: 0 4px 16px rgba(0,0,0,0.1);
                text-align: center;
            }
            .test-result-box h2 {
                color: #004aad;
                margin-bottom: 15px;
            }
            .test-result-box p {
                margin: 10px 0;
                font-size: 1.1em;
            }
            .score-badge {
                display: inline-block;
                background: #004aad;
                color: white;
                padding: 8px 16px;
                border-radius: 20px;
                margin: 10px 0;
                font-size: 1.2em;
            }
            .career-box {
                background: #f1f6ff;
                padding: 20px;
                margin-top: 20px;
                border-left: 5px solid #004aad;
                border-radius: 8px;
                text-align: left;
            }
            .btn {
                display: inline-block;
                margin-top: 20px;
                background-color: #004aad;
                color: #fff;
                padding: 10px 20px;
                border: none;
                border-radius: 6px;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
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
    <div class="main-content">
        <div class="container test-result">
            <h2>Hasil Tes Anda</h2>
            <p>Kode Karir: <strong><?= $careerCode ?></strong></p>
            <p>Karir yang cocok: <strong><?= $careerDesc ?></strong></p>
            <p>Skor Kecocokan: <strong class="score"><?= $result['score'] ?>%</strong></p>
            <p>Tips Karir: <em><?= $tips ?></em></p>
            <a href="index.php" class="btn">Kembali ke Dashboard</a>
        </div>
    </div>
    </body>
    </html>
<?php exit(); } ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tes Minat Karir</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .enhanced-box { background: #f9f9ff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .step-title { color: #004aad; margin-bottom: 20px; font-size: 1.4em; }
        .radio-group { display: flex; gap: 20px; margin-top: 10px; }
        .radio-option { display: flex; align-items: center; background: white; border: 1px solid #ccc; padding: 10px 20px; border-radius: 6px; cursor: pointer; transition: all 0.2s ease-in-out; }
        .radio-option:hover { background: #e6f0ff; border-color: #004aad; }
        .radio-option input { margin-right: 10px; }
        .category-card { display: block; margin-bottom: 15px; border: 1px solid #ccc; padding: 15px 20px; border-radius: 6px; background: #fff; transition: 0.3s; cursor: pointer; }
        .category-card:hover { background: #f0f7ff; border-color: #004aad; }
        .subcategory-card { margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2 class="logo">Tes Minat Karir</h2>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="history.php">Riwayat</a></li>
        </ul>
    </div>
    <div class="main-content">
        <div class="content">
            <h1>Tes Minat Karir</h1>
            <form method="POST">
                <?php if ($step == 1): ?>
                    <div class="form-container enhanced-box">
                        <h3 class="step-title">Langkah 1: Pertanyaan Umum</h3>
                        <p class="question"><?= isset($indicators['IM001']) ? htmlspecialchars($indicators['IM001']) : 'Pertanyaan tidak ditemukan.' ?></p>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="jawaban" value="ya" required>
                                <span class="radio-label">Ya</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="jawaban" value="tidak">
                                <span class="radio-label">Tidak</span>
                            </label>
                        </div>
                    </div>
                <?php elseif ($step == 2): ?>
                    <div class="form-container enhanced-box">
                        <h3 class="step-title">Langkah 2: Pilih Minat Awal Anda</h3>
                        <?php foreach ($categoryMap as $kode => $indikators): ?>
                            <label class="category-card">
                                <input type="radio" name="kategori" value="<?= $kode ?>" required>
                                <div class="card-content"><?= htmlspecialchars($indicators[$indikators[0]]) ?></div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php elseif ($step == 3): ?>
                    <div class="form-container enhanced-box">
                        <h3 class="step-title">Langkah 3: Pertanyaan Lanjutan</h3>
                        <?php
                        $kategori = $_SESSION['kategori_terpilih'];
                        $indikator = $categoryMap[$kategori];
                        for ($i = 1; $i < 4; $i++): ?>
                            <div class="subcategory-card">
                                <p class="question"><?= htmlspecialchars($indicators[$indikator[$i]]) ?></p>
                                <div class="radio-group">
                                    <label class="radio-option">
                                        <input type="radio" name="jawaban[<?= $indikator[$i] ?>]" value="ya" required>
                                        <span class="radio-label">Ya</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="jawaban[<?= $indikator[$i] ?>]" value="tidak">
                                        <span class="radio-label">Tidak</span>
                                    </label>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
                <br><button type="submit" class="btn">Lanjut</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
