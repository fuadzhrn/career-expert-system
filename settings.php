<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Ambil data pengguna
$stmt = $conn->prepare("SELECT username, email, profile_image FROM users WHERE id = ?");
if (!$stmt) {
    die("Query error: " . $conn->error);
}
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($currentUsername, $currentEmail, $currentProfile);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = trim($_POST['username']);
    $newEmail = trim($_POST['email']);
    $newPassword = trim($_POST['password']);
    $hashedPassword = !empty($newPassword) ? password_hash($newPassword, PASSWORD_BCRYPT) : '';

    // Proses upload gambar
    $profileImage = $currentProfile;
    if (isset($_FILES['profile']) && $_FILES['profile']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
        $filename = 'profile_' . $userId . '.' . $ext;
        $uploadPath = 'uploads/' . $filename;
        move_uploaded_file($_FILES['profile']['tmp_name'], $uploadPath);
        $profileImage = $uploadPath;
    }

    // Query update
    $updateQuery = "UPDATE users SET username = ?, email = ?, profile_image = ?";
    if (!empty($newPassword)) {
        $updateQuery .= ", password = ?";
    }
    $updateQuery .= " WHERE id = ?";

    $stmt = $conn->prepare($updateQuery);

    if (!empty($newPassword)) {
        $stmt->bind_param("ssssi", $newUsername, $newEmail, $profileImage, $hashedPassword, $userId);
    } else {
        $stmt->bind_param("sssi", $newUsername, $newEmail, $profileImage, $userId);
    }

    if ($stmt->execute()) {
        $_SESSION['success'] = "Profil berhasil diperbarui.";
    } else {
        $_SESSION['error'] = "Gagal memperbarui profil.";
    }
    $stmt->close();
    header("Location: settings.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Akun</title>
    <style>
        body {
            background-color: #f4f7fc;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            color: #004aad;
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .profile-preview {
            text-align: center;
            margin-bottom: 15px;
        }

        .profile-preview img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #004aad;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #004aad;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0066cc;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        .back {
            margin-top: 10px;
            text-align: center;
        }

        .back a {
            color: #004aad;
            text-decoration: none;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Pengaturan Akun</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="message success"><?= $_SESSION['success']; ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="message error"><?= $_SESSION['error']; ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="profile-preview">
        <?php if (!empty($currentProfile) && file_exists($currentProfile)): ?>
            <img src="<?= $currentProfile ?>" alt="Foto Profil">
        <?php else: ?>
            <img src="assets/default-profile.png" alt="Default Profil">
        <?php endif; ?>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <label for="username">Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($currentUsername); ?>" required>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($currentEmail); ?>" required>

        <label for="password">Password Baru (Opsional):</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak mengubah">

        <label for="profile">Foto Profil (Opsional):</label>
        <input type="file" name="profile" accept="image/*">

        <button type="submit">Simpan Perubahan</button>
    </form>

    <div class="back">
        <a href="index.php">← Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>
