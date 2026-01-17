<?php
include_once '../logic/AuthController.php';
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $auth = new AuthController();
    if($auth->registerPatient($_POST['name'], $_POST['email'], $_POST['password'], $_POST['phone'])) {
        $msg = "<div class='alert success'>تم التسجيل بنجاح! يمكنك الآن الدخول.</div>";
    } else { $msg = "<div class='alert error'>فشل التسجيل، قد يكون الإيميل مستخدماً.</div>"; }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #71b7e6, #9b59b6); height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); width: 400px; }
        h2 { color: #333; text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2ecc71; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #27ae60; }
        .alert { padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 10px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .link { display: block; text-align: center; margin-top: 15px; color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>تسجيل مريض جديد</h2>
        <?php echo $msg; ?>
        <form method="post">
            <input type="text" name="name" placeholder="الاسم الكامل" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="text" name="phone" placeholder="رقم الهاتف" required>
            <button type="submit">إنشاء الحساب</button>
        </form>
        <a href="login.php" class="link">لديك حساب؟ سجل دخولك</a>
    </div>
</body>
</html>