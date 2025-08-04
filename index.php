<?php
session_start();
include('db_connection.php');

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Jika belum login, arahkan ke halaman login
    exit();
}

// Ambil nama pengguna dari session
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Karir</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Profil Bulat di Sudut Kanan Atas */
        .account-settings {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #004aad;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .profile-icon:hover {
            background-color: #0066cc;
        }

        /* Dropdown Pengaturan Akun dan Logout */
        .account-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 50px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            padding: 10px;
            z-index: 10;
        }

        .account-dropdown a {
            display: block;
            color: #004aad;
            padding: 8px;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .account-dropdown a:hover {
            background-color: #f0f7ff;
        }

        /* Menampilkan dropdown saat profil diklik */
        .profile-icon.active + .account-dropdown {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Sidebar Kiri -->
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
            <!-- Profil dan Halo User di Sudut Kanan Atas -->
            <div class="account-settings">
                <p>Halo, <?= htmlspecialchars($username); ?></p>

                <!-- Profil Bulat (Placeholder) -->
                <div class="profile-icon" onclick="toggleDropdown()">
                    <?= strtoupper(substr($username, 0, 1)); ?> <!-- Mengambil huruf pertama dari username -->
                </div>

                <!-- Dropdown Pengaturan Akun dan Logout -->
                <div class="account-dropdown">
                    <a href="settings.php">Pengaturan Akun</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>

            <h1>Selamat datang di Sistem Pakar Karir</h1>
            <p>Temukan Karir Impian Anda Berdasarkan Minat dan Keterampilan!</p>

            <div class="dashboard-content">
                <div class="dashboard-left">
                    <a href="test.php" class="btn">Mulai Tes Minat Karir</a>
                </div>
                <div class="dashboard-right">
                    <img src="assets/dashboard-image.png" alt="Sistem Pakar Karir" class="dashboard-image">
                </div>
            </div>

        </div>
    </div>

    <script>
        // Fungsi untuk men-toggle dropdown pengaturan akun
        function toggleDropdown() {
            document.querySelector('.profile-icon').classList.toggle('active');
        }

        // Menutup dropdown jika klik di luar dropdown
        window.addEventListener('click', function(event) {
            if (!event.target.closest('.account-settings')) {
                document.querySelector('.profile-icon').classList.remove('active');
            }
        });
    </script>
</body>
</html>
