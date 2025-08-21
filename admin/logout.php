<?php
session_start();
require_once "../config/db.php";

if (isset($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("UPDATE admin SET status = 'offline' WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
}

session_unset();
session_destroy();
header("Location: login.php");
exit;
