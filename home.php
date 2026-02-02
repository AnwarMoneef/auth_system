<?php
session_start();

// التحقق من وجود جلسة نشطة، إذا لم توجد يتم التحويل لصفحة الدخول
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الصفحة الرئيسية - لوحة التحكم</title>
    <style>
        body { background: #1a1a2e; color: white; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .dashboard { background: #16213e; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); width: 450px; text-align: center; border-top: 4px solid #00d2ff; }
        h1 { color: #00d2ff; }
        .welcome-msg { font-size: 1.2em; margin: 20px 0; color: #bbb; }
        .user-badge { background: #0f3460; padding: 10px 20px; border-radius: 50px; display: inline-block; color: #2ecc71; font-weight: bold; margin-bottom: 30px; }
        .btn-logout { background: #e94560; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .btn-logout:hover { background: #ff2e63; box-shadow: 0 0 15px rgba(233, 69, 96, 0.4); }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1>لوحة التحكم</h1>
        <p class="welcome-msg">مرحباً بك مجدداً في نظامك المدار على Kali Linux</p>
        <div class="user-badge">المستخدم الحالي: <?php echo htmlspecialchars($username); ?></div>
        <br><br>
        <a href="logout.php" class="btn-logout">تسجيل الخروج</a>
    </div>
</body>
</html>
