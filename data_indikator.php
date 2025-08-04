<?php
// Koneksi ke database
include('db_connection.php');

// Ambil data dari tabel indikator_minat
$sql = "SELECT * FROM indikator_minat ORDER BY kode ASC";
$result = $conn->query($sql);
$indikator_minat = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Indikator Minat</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Sidebar Kiri -->
    <div class="sidebar">
        <div class="logo">
            <h2>Sistem Pakar Karir</h2>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="data_indikator.php" class="active">Data Indikator Minat</a></li>
            <li><a href="data_kategori.php">Data Kategori Karir</a></li>
            <li><a href="pendapat_pakar.php">Pendapat Pakar</a></li>
            <li><a href="history.php">Riwayat</a></li>
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        <div class="container">
            <h1>Data Indikator Minat</h1>
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pernyataan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Menampilkan data indikato minat
                    foreach ($indikator_minat as $data) {
                        echo "<tr>";
                        echo "<td>" . $data['kode'] . "</td>";
                        echo "<td>" . $data['pernyataan'] . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
