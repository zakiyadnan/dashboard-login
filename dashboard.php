<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

// Ambil data user yang sedang login saja
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Data user tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4CAF50;
            --secondary-color: #8BC34A;
            --background-color: #E8F5E9;
            --card-background: #FFFFFF;
            --text-color-dark: #333333;
            --text-color-light: #666666;
            --online-color: #4CAF50;
            --offline-color: #F44336;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-color-dark);
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            background: var(--card-background);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
            margin-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 15px;
        }
        
        .header h2 {
            font-size: 2rem;
            margin: 0;
            font-weight: 700;
            color: var(--primary-color);
        }

        .logout-btn {
            background-color: var(--offline-color);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease-in-out;
        }
        
        .logout-btn:hover {
            background-color: #D32F2F;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(244, 67, 54, 0.4);
        }
        
        .profile-card {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 25px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 12px;
            color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            animation: slideInLeft 0.7s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .profile-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            opacity: 0.2;
            transition: all 0.5s ease-in-out;
        }
        
        .profile-card:hover:before {
            opacity: 0.4;
            transform: rotate(5deg) scale(1.1);
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(255, 255, 255, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }
        
        .profile-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .profile-info p {
            margin: 0;
            font-size: 1rem;
            opacity: 0.9;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            animation: slideInRight 0.7s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .data-table th, .data-table td {
            text-align: left;
            padding: 15px;
            border-bottom: 1px solid #E0E0E0;
            font-size: 0.9rem;
        }
        
        .data-table th {
            background-color: var(--card-background);
            font-weight: 600;
            text-transform: uppercase;
            color: var(--text-color-light);
        }
        
        .data-table tr:hover {
            background-color: #F5F5F5;
            transition: background-color 0.3s;
        }
        
        .data-table td:nth-child(2) {
            font-weight: 600;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            color: white;
            font-size: 0.8rem;
            animation: statusPulse 1.5s infinite;
        }

        @keyframes statusPulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .online {
            background-color: var(--online-color);
        }
        
        .offline {
            background-color: var(--offline-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Dashboard</h2>
            <a href="user/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <div class="profile-card">
            <img src="uploads/<?= htmlspecialchars($user['avatar'] ?: 'default.png'); ?>" class="avatar" alt="Avatar">
            <div class="profile-info">
                <h3>Selamat Datang, <?= htmlspecialchars($user['username']); ?>!</h3>
                <p>Anda telah login ke dashboard pengguna.</p>
            </div>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <img src="uploads/<?= htmlspecialchars($user['avatar'] ?: 'default.png'); ?>" width="50" class="avatar-small" alt="Avatar">
                    </td>
                    <td><?= htmlspecialchars($user['username']); ?></td>
                    <td>
                        <span class="status-badge <?= ($user['status'] === 'online') ? 'online' : 'offline'; ?>">
                            <?= ucfirst($user['status']); ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($user['email']); ?></td>
                    <td><?= htmlspecialchars($user['register_date']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>