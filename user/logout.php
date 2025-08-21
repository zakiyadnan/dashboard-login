<?php
session_start();
require_once "../config/db.php";

// Ubah status user jadi offline
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET status = 'offline' WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

// Hapus semua session
session_unset();
session_destroy();

// Arahkan ke halaman login user
header("Location: login.php");
exit;
