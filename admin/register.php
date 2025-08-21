<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
    $avatar     = '';

    // Upload avatar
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
    } else {
        $avatar = 'default_admin.png';
    }

    // Simpan ke tabel admin
    $stmt = $pdo->prepare("INSERT INTO admin (username, email, password, avatar, last_login) VALUES (?, ?, ?, ?, NULL)");
    try {
        $stmt->execute([$username, $email, $password, $avatar]);
        $_SESSION['success'] = "Pendaftaran admin berhasil, silakan login!";
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal daftar admin: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #1e90ff, #00bfff);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .register-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }
        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            animation: bounce 2s infinite;
            border: 3px solid #1e90ff;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input, button {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            outline: none;
        }
        input {
            border: 1px solid #ccc;
        }
        button {
            border: none;
            background: #1e90ff;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #006bb3;
        }
        .login-link {
            margin-top: 15px;
            display: block;
            font-size: 14px;
            color: #1e90ff;
            text-decoration: none;
        }
        .login-link:hover {
            text-decoration: underline;
        }
        .message {
            padding: 8px;
            margin-bottom: 10px;
            border-radius: 6px;
        }
        .error {
            background: #ffdddd;
            color: #a00;
        }
        .success {
            background: #ddffdd;
            color: #060;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="register-box">
        <img src="../uploads/default_admin.png" alt="Avatar" class="avatar">
        <h2>Register Admin</h2>
        <?php
        if (!empty($_SESSION['error'])) {
            echo "<div class='message error'>" . htmlspecialchars($_SESSION['error']) . "</div>";
            unset($_SESSION['error']);
        }
        if (!empty($_SESSION['success'])) {
            echo "<div class='message success'>" . htmlspecialchars($_SESSION['success']) . "</div>";
            unset($_SESSION['success']);
        }
        ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="file" name="avatar" accept="image/*">
            <button type="submit">Daftar</button>
        </form>
        <a href="login.php" class="login-link">Sudah punya akun? Login</a>
    </div>
</body>
</html>
