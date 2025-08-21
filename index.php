<?php
require_once "config/db.php";

// Ambil semua user awal untuk load pertama
$stmt = $pdo->query("SELECT * FROM users ORDER BY register_date DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getStatus($last_activity) {
    $now = new DateTime();
    $last = new DateTime($last_activity);
    $diff = $now->getTimestamp() - $last->getTimestamp();
    return ($diff <= 300);
}

function getAvatar($filename, $userId) {
    $path = "uploads/avatar/";
    $defaultAvatars = ['chelsea.png', 'persib.png', 'madrid.png'];

    // Jika file avatar ada
    if (!empty($filename) && file_exists($path . $filename)) {
        return $path . $filename;
    }

    // Kalau tidak ada, pilih default berdasarkan ID user agar unik
    $index = $userId % count($defaultAvatars);
    return $path . $defaultAvatars[$index];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 6px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: #333;
        }
        thead {
            background: #007BFF;
            color: white;
        }
        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        tbody tr:hover {
            background: #eef5ff;
        }
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #ccc;
        }
        .status-online {
            color: green;
            font-weight: bold;
        }
        .status-offline {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Dashboard User</h2>
    <table>
        <thead>
            <tr>
                <th>Avatar</th>
                <th>Username</th>
                <th>Status</th>
                <th>Email</th>
                <th>Register Date</th>
            </tr>
        </thead>
        <tbody id="userTableBody">
            <?php foreach ($users as $user): ?>
            <tr>
                <td><img src="<?= htmlspecialchars(getAvatar($user['avatar'], $user['id'])) ?>" class="avatar"></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td>
                    <?php if (getStatus($user['last_activity'])): ?>
                        <span class="status-online">Online</span>
                    <?php else: ?>
                        <span class="status-offline">Offline</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['register_date']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
