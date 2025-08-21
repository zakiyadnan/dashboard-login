<?php
session_start();
require_once "../config/db.php";

// Pastikan hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Periksa apakah ID admin ada di URL
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID admin tidak ditemukan.";
    header("Location: dashboard.php");
    exit;
}

$id_to_edit = $_GET['id'];

// Ambil data admin dari database
$stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->execute([$id_to_edit]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    $_SESSION['error'] = "Admin tidak ditemukan.";
    header("Location: dashboard.php");
    exit;
}

// Proses update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $avatar = $admin['avatar'];

    // Validasi input
    if (empty($username) || empty($email)) {
        $_SESSION['error'] = "Username dan Email tidak boleh kosong.";
        header("Location: edit_admin.php?id=$id_to_edit");
        exit;
    }

    // Update avatar jika ada file baru diunggah
    if (!empty($_FILES['avatar']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Hapus avatar lama jika ada
        if (!empty($admin['avatar'])) {
            $old_avatar_path = $target_dir . $admin['avatar'];
            if (file_exists($old_avatar_path)) {
                unlink($old_avatar_path);
            }
        }

        $file_name = time() . '_' . basename($_FILES['avatar']['name']);
        $target_file = $target_dir . $file_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowed_types) && move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
            $avatar = $file_name;
        }
    }

    // Update password jika diisi
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admin SET username = ?, email = ?, password = ?, avatar = ? WHERE id = ?");
        $stmt->execute([$username, $email, $hashed_password, $avatar, $id_to_edit]);
    } else {
        $stmt = $pdo->prepare("UPDATE admin SET username = ?, email = ?, avatar = ? WHERE id = ?");
        $stmt->execute([$username, $email, $avatar, $id_to_edit]);
    }

    $_SESSION['success'] = "Data admin berhasil diperbarui!";
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 450px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 25px;
        }
        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #ddd;
            object-fit: cover;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            position: relative;
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: all 0.3s ease-in-out;
            box-sizing: border-box;
        }
        .form-group input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        .btn-update {
            width: 100%;
            padding: 15px;
            margin-top: 20px;
            border: none;
            border-radius: 8px;
            background: #3498db;
            color: white;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-update:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .back-link {
            display: block;
            margin-top: 20px;
            color: #7f8c8d;
            text-decoration: none;
            transition: color 0.3s;
        }
        .back-link:hover {
            color: #34495e;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Admin</h2>
        <?php if (isset($_SESSION['error'])): ?>
            <div style="color: red; margin-bottom: 15px;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <img src="../uploads/<?= htmlspecialchars($admin['avatar'] ?: 'default.png'); ?>" class="avatar-preview" id="avatarPreview" alt="Avatar Admin">
        
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="<?= htmlspecialchars($admin['username']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($admin['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password (kosongkan jika tidak ingin diubah)</label>
                <input type="password" name="password" id="password" placeholder="Masukkan password baru">
            </div>
            <div class="form-group">
                <label for="avatar">Ganti Avatar</label>
                <input type="file" name="avatar" id="avatar" accept="image/*">
            </div>
            <button type="submit" class="btn-update"><i class="fas fa-save"></i> Perbarui Data</button>
        </form>
        <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
    <script>
        document.getElementById('avatar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('avatarPreview').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>