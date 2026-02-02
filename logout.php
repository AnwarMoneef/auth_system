<?php
session_start();
session_unset();    // إزالة جميع متغيرات الجلسة
session_destroy();  // تدمير الجلسة تماماً

// العودة لصفحة تسجيل الدخول
header("Location: login.php");
exit();
?>
