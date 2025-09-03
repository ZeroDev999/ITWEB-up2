<?php
session_start();

// ตรวจสอบสิทธิ์เฉพาะแอดมินเท่านั้น
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Access denied.');
}

try {
    // เชื่อมต่อฐานข้อมูล it48
    $pdo = new PDO('mysql:host=localhost;dbname=it48', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ดึงผู้ใช้งานที่ออนไลน์ภายใน 5 นาทีล่าสุด
    $stmt = $pdo->prepare("SELECT username FROM users WHERE last_activity >= NOW() - INTERVAL 5 MINUTE");
    $stmt->execute();
    $online_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ผู้ใช้งานออนไลน์</title>
</head>
<body>
    <h1>ผู้ใช้งานที่ออนไลน์อยู่ตอนนี้</h1>
    <ul>
        <?php foreach ($online_users as $user): ?>
            <li><?= htmlspecialchars($user['username']) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
