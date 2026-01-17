<?php
session_start();
include_once '../logic/AuthController.php';
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $auth = new AuthController();
    $user = $auth->login($_POST['email'], $_POST['password']);
    if ($user) {
        $_SESSION['user'] = $user['email'];
        header("Location: ../index.php");
        exit();
    } else { $error = "الإيميل أو كلمة المرور غير صحيحة!"; }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 350px; }
        h2 { color: #1a73e8; text-align: center; margin-bottom: 30px; }
        input { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #eee; border-radius: 10px; background: #f8f9fa; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #1a73e8; color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .error-msg { color: #d93025; text-align: center; margin-top: 15px; font-size: 14px; }
        .reg-link { display: block; text-align: center; margin-top: 20px; color: #5f6368; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>تسجيل الدخول</h2>
        <form method="post">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit">دخول</button>
        </form>
        <?php if($error) echo "<p class='error-msg'>$error</p>"; ?>
        <a href="register_patient.php" class="reg-link">ليس لديك حساب؟ سجل هنا</a>
    </div>
</body>
</html>