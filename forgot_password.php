<?php
session_start();
include('db_connection.php');

// Tampilkan semua error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Cek apakah email terdaftar dan ambil OTP dari database
    $stmt = $conn->prepare("SELECT id, reset_otp FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userId, $resetOtp);
        $stmt->fetch();
        $stmt->close();

        // Jika reset_otp NULL, generate OTP baru
        if ($resetOtp == NULL) {
            // Generate OTP baru jika NULL
            $otp = rand(100000, 999999); // OTP 6 digit
        } else {
            // Gunakan OTP yang sudah ada
            $otp = $resetOtp;
        }

        // Simpan OTP ke dalam database
        $stmt = $conn->prepare("UPDATE users SET reset_otp = ? WHERE id = ?");
        $stmt->bind_param("si", $otp, $userId);
        $stmt->execute();
        $stmt->close();

        // Simpan OTP di session
        $_SESSION['otp'] = $otp;
        $_SESSION['user_id'] = $userId;

        // Tampilkan pesan sukses dan arahkan ke reset_password.php
        $_SESSION['success'] = "OTP Anda berhasil dibuat."; // Menampilkan OTP

        // Redirect ke halaman reset_password.php
        header("Location: reset_password.php");
        exit();
    } else {
        $_SESSION['error'] = "Email tidak terdaftar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fc; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        
        /* Container untuk form */
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        /* Judul form */
        .container h2 { color: #004aad; margin-bottom: 20px; }

        /* Styling untuk error dan success messages */
        .container .error { color: red; margin-bottom: 15px; }
        .container .success { color: green; margin-bottom: 15px; }

        /* Input field */
        .container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            color: #333;
            box-sizing: border-box; /* Untuk memastikan ukuran tombol dan input konsisten */
        }

        /* Tombol submit */
        .container button {
            width: 100%;
            padding: 12px;
            background-color: #004aad;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
            box-sizing: border-box;
        }

        .container button:hover {
            background-color: #0066cc;
        }

        /* Popup Styling */
        .popup {
            display: none; /* Initially hidden */
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            z-index: 999;
            width: 80%;
            max-width: 400px;
        }

        .popup .otp-message {
            font-size: 18px;
            color: #004aad;
            margin-bottom: 10px;
        }

        .popup button {
            background-color: #004aad;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }

        .popup button:hover {
            background-color: #0066cc;
        }

        /* Overlay untuk popup */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Lupa Password</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success"><?= $_SESSION['success']; ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Masukkan Email Anda" required>
            <button type="submit">Dapatkan OTP</button>
        </form>
    </div>

    <!-- Popup untuk menampilkan OTP -->
    <?php if (isset($_SESSION['otp']) && !empty($_SESSION['otp'])): ?>
        <div class="overlay" id="otp-overlay"></div>
        <div class="popup" id="otp-popup">
            <div class="otp-message">OTP Anda adalah: <?= $_SESSION['otp']; ?></div>
            <button onclick="closePopup()">Tutup</button>
        </div>
        <?php unset($_SESSION['otp']); ?>
    <?php endif; ?>

    <script>
        // Fungsi untuk menutup popup
        function closePopup() {
            document.getElementById("otp-popup").style.display = "none";
            document.getElementById("otp-overlay").style.display = "none";
        }

        // Menampilkan popup jika session 'otp' ada
        <?php if (isset($_SESSION['otp']) && !empty($_SESSION['otp'])): ?>
            document.getElementById("otp-popup").style.display = "block";
            document.getElementById("otp-overlay").style.display = "block";
        <?php endif; ?>
    </script>
</body>
</html>
