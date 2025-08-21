<?php
session_start();
require_once "../config/db.php";

// Pastikan hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Pastikan ID user yang akan dihapus ada di URL
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID user tidak ditemukan.";
    header("Location: dashboard.php");
    exit;
}

$id_to_delete = $_GET['id'];

// Proses penghapusan user
try {
    // Ambil data user yang akan dihapus untuk mendapatkan nama avatar
    $stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
    $stmt->execute([$id_to_delete]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Hapus file avatar jika ada
    if ($user && !empty($user['avatar'])) {
        $avatar_path = "../uploads/" . $user['avatar'];
        if (file_exists($avatar_path)) {
            unlink($avatar_path);
        }
    }

    // Hapus data user dari database
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id_to_delete]);

    $_SESSION['success'] = "Data user berhasil dihapus.";
    header("Location: dashboard.php");
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = "Gagal menghapus data user. Error: " . $e->getMessage();
    header("Location: dashboard.php");
    exit;
}
?>