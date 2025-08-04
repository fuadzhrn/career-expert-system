<?php
session_start();
include('db_connection.php');

// Jika tombol hapus ditekan
if (isset($_POST['hapus_history'])) {
    $conn->query("DELETE FROM tes_result");
    header("Location: history.php");
    exit();
}

// Ambil data hasil tes
$sql = "SELECT * FROM tes_result ORDER BY created_at ASC";
$result = $conn->query($sql);

$testResults = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $testResults[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Hasil Tes</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .cards-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: left;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #004aad;
            margin-bottom: 10px;
        }

        .card p {
            margin: 5px 0;
            font-size: 15px;
        }

        .timestamp {
            font-size: 13px;
            color: #666;
        }

        .hapus-form {
            margin-bottom: 20px;
            text-align: right;
        }

        .hapus-form button {
            padding: 10px 20px;
            background-color: #cc0000;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .hapus-form button:hover {
            background-color: #a00000;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <h2>Sistem Pakar Karir</h2>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="data_indikator.php">Data Indikator Minat</a></li>
            <li><a href="data_kategori.php">Data Kategori Karir</a></li>
            <li><a href="pendapat_pakar.php">Pendapat Pakar</a></li>
            <li><a href="history.php">Riwayat</a></li>
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        <div class="container">
            <h1>Riwayat Hasil Tes</h1>

            <?php if (!empty($testResults)): ?>
            <form method="POST" class="hapus-form" onsubmit="return confirm('Apakah kamu yakin ingin menghapus semua riwayat tes?');">
                <button type="submit" name="hapus_history">Hapus Semua Riwayat</button>
            </form>
            <?php endif; ?>

            <?php if (empty($testResults)): ?>
                <p>Belum ada hasil tes yang disimpan.</p>
            <?php else: ?>
                <div class="cards-wrapper">
                    <?php foreach ($testResults as $index => $result): ?>
                        <div class="card">
                            <h3>Hasil Tes #<?= $index + 1; ?></h3>
                            <p><strong>Karir:</strong> <?= htmlspecialchars($result['career']); ?></p>
                            <p><strong>Score:</strong> <?= $result['score']; ?>%</p>
                            <p class="timestamp"><?= date("d M Y, H:i", strtotime($result['created_at'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
