<?php
session_start();
// التحقق من أن المستخدم قام بتسجيل الدخول، وإلا سيتم تحويله لصفحة الدخول
if (!isset($_SESSION['user'])) {
    header("Location: ui/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | نظام العيادة الذكي</title>
    <style>
        :root {
            --primary-color: #1a73e8;
            --secondary-color: #34a853;
            --bg-color: #f8f9fa;
            --sidebar-color: #2c3e50;
            --text-color: #333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        /* القائمة الجانبية - Sidebar */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-color);
            height: 100vh;
            color: white;
            position: fixed;
            right: 0;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 30px;
            color: #ecf0f1;
            border-bottom: 1px solid #34495e;
            padding-bottom: 15px;
        }

        .sidebar a {
            display: block;
            color: #bdc3c7;
            padding: 15px 25px;
            text-decoration: none;
            transition: 0.3s;
            font-size: 16px;
        }

        .sidebar a:hover {
            background-color: #34495e;
            color: white;
            padding-right: 35px;
        }

        .sidebar a.active {
            background-color: var(--primary-color);
            color: white;
        }

        /* المحتوى الرئيسي - Main Content */
        .main-content {
            margin-right: 260px; /* نفس عرض السايدبار */
            padding: 40px;
            width: 100%;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .welcome-msg h1 {
            margin: 0;
            font-size: 24px;
            color: var(--primary-color);
        }

        .user-info {
            font-weight: bold;
            color: #666;
        }

        /* الكروت الإحصائية - Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin: 0;
            color: #7f8c8d;
            font-size: 16px;
        }

        .card p {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
            color: var(--sidebar-color);
        }

        .btn-action {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .logout-btn {
            background-color: #e74c3c;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>نظام إدارة العيادة</h2>
        <a href="#" class="active">🏠 لوحة التحكم</a>
        <a href="ui/register_patient.php">👤 تسجيل مريض جديد</a>
        <a href="#">📅 المواعيد</a>
        <a href="#">💊 الأدوية</a>
        <a href="#">📊 التقارير</a>
        <a href="ui/login.php" style="margin-top: 50px; color: #e74c3c;">🚪 تسجيل الخروج</a>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="welcome-msg">
                <h1>أهلاً بك دكتور/ة رزان 👋</h1>
            </div>
            <div class="user-info">
                المستخدم الحالي: <?php echo $_SESSION['user']; ?>
            </div>
        </div>

        <div class="stats-grid">
            <div class="card">
                <h3>إجمالي المرضى</h3>
                <p>124</p>
                <a href="ui/register_patient.php" class="btn-action">إضافة مريض</a>
            </div>

            <div class="card">
                <h3>مواعيد اليوم</h3>
                <p>8</p>
                <a href="#" class="btn-action" style="background: var(--secondary-color);">عرض المواعيد</a>
            </div>

            <div class="card">
                <h3>الرسائل الجديدة</h3>
                <p>3</p>
                <a href="#" class="btn-action" style="background: #f39c12;">قراءة الرسائل</a>
            </div>
        </div>

        <div style="margin-top: 50px; background: white; padding: 30px; border-radius: 15px; border-right: 5px solid var(--primary-color);">
            <h2>ملاحظة سريعة</h2>
            <p>يمكنك الآن استخدام القائمة الجانبية للتنقل بين أقسام النظام. البيانات التي يتم إدخالها في صفحة "تسجيل مريض" تظهر مباشرة في قاعدة البيانات.</p>
        </div>
    </div>

</body>
</html>