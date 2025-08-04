<?php
session_start();
include('db_connection.php');

// Pastikan user ID ada di session
if (!isset($_SESSION['user_id'])) {
    header("Location: forgot_password.php"); // Redirect ke forgot_password.php jika tidak ada session
    exit();
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp']);
    $newPassword = trim($_POST['new_password']);
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

    // Cek apakah OTP valid dan email cocok
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND reset_otp = ?");
    $stmt->bind_param("is", $userId, $otp);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();

        // Update password dan hapus OTP
        $stmt = $conn->prepare("UPDATE users SET password = ?, reset_otp = NULL WHERE id = ?");
        $stmt->bind_param("si", $hashedPassword, $userId);
        $stmt->execute();
        $stmt->close();

        unset($_SESSION['user_id']);
        $_SESSION['success'] = "Password berhasil direset. Silakan login.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "OTP tidak valid atau sudah kadaluarsa.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .container h2 {
            color: #004aad;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .container .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: left;
        }

        .container .success {
            color: green;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: left;
        }

        .container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            color: #333;
            box-sizing: border-box;
        }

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

        .forgot-password {
            margin-top: 10px;
        }

        .forgot-password a {
            font-size: 14px;
            color: #004aad;
            text-decoration: none;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Password</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success"><?= $_SESSION['success']; ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="otp" placeholder="Masukkan OTP" required>
            <input type="password" name="new_password" placeholder="Password Baru" required>
            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html>
