<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Jika belum login, arahkan ke halaman login
    exit();
}

$userId = $_SESSION['user_id'];

// Ambil data pengguna dari database
$stmt = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($username, $email, $createdAt);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: #f4f7fc;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .profile-container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        .profile-container h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }

        .profile-container p {
            font-size: 16px;
            color: #333;
            margin-bottom: 15px;
        }

        .profile-container p strong {
            font-weight: bold;
        }

        .profile-container .btn {
            display: inline-block;
            background-color: #004aad;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }

        .profile-container .btn:hover {
            background-color: #0066cc;
        }

        /* Profil Gambar */
        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: #004aad;
            color: white;
            font-size: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
        }

        /* Teks Informasi */
        .profile-info {
            text-align: left;
            margin-bottom: 20px;
        }

        .profile-info p {
            font-size: 16px;
            color: #333;
        }

        .profile-info p strong {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <!-- Gambar Profil -->
        <div class="profile-image">
            <?= strtoupper(substr($username, 0, 1)); ?> <!-- Mengambil huruf pertama dari username -->
        </div>

        <!-- Nama dan Informasi Pengguna -->
        <h2>Pengaturan Akun</h2>
        
        <div class="profile-info">
            <p><strong>Username:</strong> <?= htmlspecialchars($username); ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email); ?></p>
            <p><strong>Terdaftar Sejak:</strong> <?= date('d M Y', strtotime($createdAt)); ?></p>
        </div>

        <!-- Tombol Kembali -->
        <a href="index.php" class="btn">Kembali ke Dashboard</a>
    </div>
</body>
</html>
