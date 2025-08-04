<?php
session_start();
include('db_connection.php');

$sql = "SELECT * FROM pendapat_pakar ORDER BY kode ASC";
$result = $conn->query($sql);
$opinions = $result->num_rows > 0 ? $result->fetch_all(MYSQLI_ASSOC) : [];

$sql_pakar = "SELECT * FROM informasi_pakar LIMIT 1";
$result_pakar = $conn->query($sql_pakar);
$pakar = $result_pakar->num_rows > 0 ? $result_pakar->fetch_assoc() : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendapat Pakar & Informasi Pakar</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background: #004aad;
            height: 100vh;
            position: fixed;
            padding: 30px 20px;
            box-sizing: border-box;
        }
        .sidebar .logo h1 {
            color: #fff;
            font-size: 22px;
            text-align: center;
            margin-bottom: 40px;
        }
        .nav-links {
            list-style: none;
            padding: 0;
        }
        .nav-links li {
            margin-bottom: 20px;
        }
        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            display: block;
            padding: 10px 15px;
            border-radius: 6px;
            transition: background 0.3s;
        }
        .nav-links a.active,
        .nav-links a:hover {
            background: #0066cc;
        }

        .main-content {
            margin-left: 250px;
            padding: 40px;
            width: calc(100% - 250px);
            box-sizing: border-box;
        }
        h1.page-title {
            font-size: 2.5em;
            color: #004aad;
            margin-bottom: 30px;
        }

        /* Informasi Pakar Section */
        .pakar-section {
            display: flex;
            align-items: center;
            background: #004aad;
            padding: 30px;
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            margin-bottom: 50px;
            gap: 40px;
        }
        .pakar-details {
            flex: 1;
        }
        .pakar-details p {
            margin-bottom: 15px;
            font-size: 18px;
            color: #fff;
        }
        .pakar-details strong {
            width: 160px;
            display: inline-block;
            font-weight: bold;
        }
        .pakar-photo {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            overflow: hidden;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .pakar-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 14px;
            border: 1px solid #ccc;
            font-size: 16px;
            text-align: center;
        }
        th {
            background-color: #004aad;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <h1>Sistem Pakar Karir</h1>
    </div>
    <ul class="nav-links">
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="data_indikator.php">Data Indikator Minat</a></li>
        <li><a href="data_kategori.php">Data Kategori Karir</a></li>
        <li><a href="pendapat_pakar.php" class="active">Pendapat Pakar</a></li>
        <li><a href="history.php">Riwayat</a></li>
    </ul>
</div>

<div class="main-content">
    <h1 class="page-title">Informasi Pakar</h1>

    <?php if ($pakar): ?>
        <div class="pakar-section">
            <div class="pakar-details">
                <p><strong>Nama :</strong> <?= htmlspecialchars($pakar['nama']) ?></p>
                <p><strong>Tempat Lahir :</strong> <?= htmlspecialchars($pakar['tempat_lahir']) ?></p>
                <p><strong>Tanggal Lahir :</strong> <?= date('d-m-Y', strtotime($pakar['tanggal_lahir'])) ?></p>
                <p><strong>No HP :</strong> <?= htmlspecialchars($pakar['no_hp']) ?></p>
                <p><strong>Bidang Pekerjaan:</strong> <?= htmlspecialchars($pakar['bidang_pekerjaan']) ?></p>
                <p><strong>Alamat :</strong> <?= nl2br(htmlspecialchars($pakar['alamat'])) ?></p>
            </div>
            <div class="pakar-photo">
                <img src="assets/foto_profil_pakar.jpg" alt="Foto Pakar">
            </div>
        </div>
    <?php else: ?>
        <p style="color:red; text-align:center;">Informasi pakar belum tersedia.</p>
    <?php endif; ?>

    <h1 class="page-title">Pendapat Pakar</h1>

    <table>
        <thead>
            <tr>
                <th>Kode Rule</th>
                <th>IF (Jika)</th>
                <th>Then (Maka)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($opinions as $opinion): ?>
                <tr>
                    <td><?= htmlspecialchars($opinion['kode']) ?></td>
                    <td><?= htmlspecialchars($opinion['if_condition']) ?></td>
                    <td><?= htmlspecialchars($opinion['then_condition']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php $conn->close(); ?>
