<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data admin yang sedang login
$stmt_admin_current = $pdo->prepare("SELECT * FROM admin WHERE id = ? LIMIT 1");
$stmt_admin_current->execute([$_SESSION['admin_id']]);
$current_admin = $stmt_admin_current->fetch(PDO::FETCH_ASSOC);

// Ambil semua user
$stmt_users = $pdo->query("SELECT id, username, email, avatar, status, register_date FROM users ORDER BY register_date DESC");
$users = $stmt_users->fetchAll(PDO::FETCH_ASSOC);

// Ambil semua admin
$stmt_admin = $pdo->query("SELECT id, username, email, avatar, status, last_login FROM admin ORDER BY last_login DESC");
$admins = $stmt_admin->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --background-color: #ecf0f1;
            --card-background: #ffffff;
            --text-color: #333;
            --online-color: #27ae60;
            --offline-color: #e74c3c;
            --edit-color: #f39c12;
            --delete-color: #c0392b;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--background-color);
            margin: 0;
            padding: 30px;
            color: var(--text-color);
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            background: var(--card-background);
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h2 {
            font-size: 2.5em;
            margin: 0;
            color: var(--primary-color);
        }
        .header h2 span {
            font-weight: 400;
            font-size: 0.7em;
            color: var(--accent-color);
        }
        .logout-btn {
            background-color: var(--offline-color);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .logout-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .card {
            background-color: var(--secondary-color);
            color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            animation: slideInLeft 0.7s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .card .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid white;
            object-fit: cover;
            animation: pulse 2s infinite ease-in-out;
        }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(255, 255, 255, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }
        .card h3 {
            margin: 0;
            font-size: 1.8em;
            font-weight: 700;
        }
        .card p {
            margin: 0;
            font-size: 1em;
            opacity: 0.8;
        }
        .content-section h3 {
            font-size: 1.8em;
            color: var(--primary-color);
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 10px;
            margin-top: 40px;
            margin-bottom: 20px;
            animation: slideInRight 0.7s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: var(--card-background);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 0.95em;
        }
        th {
            background: var(--primary-color);
            color: white;
            font-weight: 500;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #f8f9fa;
            transition: background-color 0.3s;
        }
        .avatar-small {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            color: white;
            font-size: 0.8em;
            animation: statusPulse 1.5s infinite;
        }
        @keyframes statusPulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }
        .status-online { background-color: var(--online-color); }
        .status-offline { background-color: var(--offline-color); }

        .action-buttons a {
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 0.9em;
            margin-right: 5px;
            transition: transform 0.2s;
        }
        .action-buttons a:hover {
            transform: scale(1.05);
        }
        .btn-edit {
            background-color: var(--edit-color);
        }
        .btn-delete {
            background-color: var(--delete-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Dashboard Admin | <span><?= htmlspecialchars($current_admin['username']); ?></span></h2>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <div class="card">
            <img src="../uploads/<?= htmlspecialchars($current_admin['avatar'] ?: 'default.png'); ?>" class="avatar" alt="Admin Avatar">
            <div>
                <h3>Hai, Admin!</h3>
                <p>Kelola semua data pengguna dan admin dari sini.</p>
            </div>
        </div>

        <div class="content-section">
            <h3>Daftar Admin</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Avatar</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Terakhir Login</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $row): ?>
                            <tr>
                                <td><img src="../uploads/<?= htmlspecialchars($row['avatar'] ?: 'default.png'); ?>" class="avatar-small"></td>
                                <td><?= htmlspecialchars($row['username']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="status-badge <?= $row['status'] === 'online' ? 'status-online' : 'status-offline'; ?>">
                                        <?= ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['last_login']); ?></td>
                                <td class="action-buttons">
                                    <a href="edit_admin.php?id=<?= $row['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="delete_admin.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus admin ini?');"><i class="fas fa-trash-alt"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="content-section">
            <h3>Daftar User</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Avatar</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $row): ?>
                            <tr>
                                <td><img src="../uploads/<?= htmlspecialchars($row['avatar'] ?: 'default.png'); ?>" class="avatar-small"></td>
                                <td><?= htmlspecialchars($row['username']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="status-badge <?= $row['status'] === 'online' ? 'status-online' : 'status-offline'; ?>">
                                        <?= ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['register_date']); ?></td>
                                <td class="action-buttons">
                                    <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="delete_user.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?');"><i class="fas fa-trash-alt"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>