<?php
session_start();
require_once "../config/db.php";

// Proses register
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $avatar     = '';

    // Upload avatar jika ada
    if (!empty($_FILES['avatar']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . '_' . basename($_FILES['avatar']['name']);
        $target_file = $target_dir . $file_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
                $avatar = $file_name;
            }
        }
    }

    // Simpan ke database
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, avatar, status, register_date) VALUES (?, ?, ?, ?, 'offline', NOW())");
        $stmt->execute([$username, $email, $password, $avatar]);

        $_SESSION['success'] = "Pendaftaran berhasil, silakan login!";
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal mendaftar. Pastikan email atau username belum terdaftar.";
        header("Location: register.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Dashboard User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff6b6b, #f06595);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0px 15px 30px rgba(0,0,0,0.3);
            width: 400px;
            text-align: center;
            animation: slideIn 0.8s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            transform: scale(0.95);
            transition: transform 0.3s ease-in-out;
        }
        .form-container:hover {
            transform: scale(1);
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        .avatar-upload {
            position: relative;
            max-width: 180px;
            margin: 0 auto 20px;
        }
        .avatar-preview {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 5px solid #ff6b6b;
            box-shadow: 0 0 15px rgba(0,0,0,0.15);
            background-size: cover;
            background-position: center;
            background-image: url('https://via.placeholder.com/180/ffadad?text=Pilih+Foto');
            animation: pulse 2s infinite ease-in-out;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 15px rgba(255, 107, 107, 0.5); }
            50% { box-shadow: 0 0 25px rgba(255, 107, 107, 0.8); }
            100% { box-shadow: 0 0 15px rgba(255, 107, 107, 0.5); }
        }
        .avatar-input {
            display: none;
        }
        .avatar-upload-label {
            cursor: pointer;
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #6bf0ffff;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background 0.3s, transform 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .avatar-upload-label:hover {
            background: #e65a5a;
            transform: scale(1.1) rotate(5deg);
        }
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            transition: color 0.3s;
        }
        .form-group input {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border-radius: 10px;
            border: 2px solid #ddd;
            transition: all 0.3s ease-in-out;
            box-sizing: border-box;
            background: #f9f9f9;
        }
        .form-group input:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 8px rgba(255, 107, 107, 0.5);
            background: #fff;
            outline: none;
        }
        .form-group input:focus + i {
            color: #ff6b6b;
        }
        button {
            width: 100%;
            padding: 15px;
            margin-top: 20px;
            border: none;
            border-radius: 10px;
            background: #ff6b6b;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }
        button:hover {
            background: #e65a5a;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.6);
        }
        p {
            margin-top: 25px;
            color: #555;
        }
        a {
            color: #ff6b6b;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        a:hover {
            color: #e65a5a;
            text-decoration: underline;
        }
        .error, .success {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: bold;
            animation: popIn 0.5s;
        }
        .error {
            background: #ffebeb;
            color: #d9534f;
            border: 1px solid #d9534f;
        }
        .success {
            background: #ebffeb;
            color: #5cb85c;
            border: 1px solid #5cb85c;
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Daftar Akun Baru</h2>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="avatar-upload">
            <div class="avatar-preview" id="avatarPreview"></div>
            <label for="avatarInput" class="avatar-upload-label">
                <i class="fas fa-camera"></i>
            </label>
            <input type="file" name="avatar" id="avatarInput" class="avatar-input" accept="image/*">
        </div>

        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="form-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>
<script>
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('avatarPreview').style.backgroundImage = `url('${event.target.result}')`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>