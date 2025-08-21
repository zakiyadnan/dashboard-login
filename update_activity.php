<?php
require_once "config/db.php";
session_start();

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET last_activity = NOW() WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}
