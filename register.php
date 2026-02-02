<?php
require_once 'db_connect.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        if ($stmt->execute([$username, $password])) {
            $message = "<p style='color: #2ecc71;'>تم إنشاء الحساب! <a href='login.php' style='color:white'>سجل دخولك</a></p>";
        }
    } catch (PDOException $e) {
        $message = "<p style='color: #e94560;'>خطأ: اسم المستخدم موجود مسبقاً.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
    <style>
        body { background: #1a1a2e; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #16213e; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); width: 320px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: none; border-radius: 5px; background: #0f3460; color: white; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2ecc71; border: none; border-radius: 5px; color: white; cursor: pointer; font-weight: bold; }
        a { color: #00d2ff; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>حساب جديد</h2>
        <?= $message ?>
        <form method="POST">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit">إنشاء الحساب</button>
        </form>
        <p><a href="login.php">لديك حساب؟ سجل دخولك</a></p>
    </div>
</body>
</html>
