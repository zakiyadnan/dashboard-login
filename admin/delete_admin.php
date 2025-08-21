<?php
session_start();
require_once "../config/db.php";

// Pastikan hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Pastikan ID admin yang akan dihapus ada di URL
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID admin tidak ditemukan.";
    header("Location: dashboard.php");
    exit;
}

$id_to_delete = $_GET['id'];
$current_admin_id = $_SESSION['admin_id'];

// Cek apakah admin mencoba menghapus akunnya sendiri
if ($id_to_delete == $current_admin_id) {
    $_SESSION['error'] = "Anda tidak bisa menghapus akun Anda sendiri.";
    header("Location: dashboard.php");
    exit;
}

// Proses penghapusan admin
try {
    // Ambil data admin yang akan dihapus untuk mendapatkan nama avatar
    $stmt = $pdo->prepare("SELECT avatar FROM admin WHERE id = ?");
    $stmt->execute([$id_to_delete]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Hapus file avatar jika ada
    if ($admin && !empty($admin['avatar'])) {
        $avatar_path = "../uploads/" . $admin['avatar'];
        if (file_exists($avatar_path)) {
            unlink($avatar_path);
        }
    }

    // Hapus data admin dari database
    $stmt = $pdo->prepare("DELETE FROM admin WHERE id = ?");
    $stmt->execute([$id_to_delete]);

    $_SESSION['success'] = "Data admin berhasil dihapus.";
    header("Location: dashboard.php");
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = "Gagal menghapus data admin. Error: " . $e->getMessage();
    header("Location: dashboard.php");
    exit;
}
?>