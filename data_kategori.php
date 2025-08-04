<?php
// Koneksi ke database
include('db_connection.php');

// Ambil data dari tabel kategori_karir
$sql = "SELECT * FROM kategori_karir ORDER BY kode ASC";
$result = $conn->query($sql);
$kategori_karir = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori Karir</title>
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
            <li><a href="data_indikator.php">Data Indikator Minat</a></li>
            <li><a href="data_kategori.php" class="active">Data Kategori Karir</a></li>
            <li><a href="pendapat_pakar.php">Pendapat Pakar</a></li>
            <li><a href="history.php">Riwayat</a></li>
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        <div class="container">
            <h1>Data Kategori Karir</h1>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Kategori Karir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Menampilkan data kategori karir
                    foreach ($kategori_karir as $category) {
                        echo "<tr>";
                        echo "<td>" . $category['kode'] . "</td>";
                        echo "<td>" . $category['kategori_karir'] . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
