<?php
include 'db.php';
session_start();
// التحقق من تسجيل الدخول بدون علامة !
$current_username = "";
if (isset($_SESSION['username'])) {
    $current_username = $_SESSION['username'];
}
if ($current_username == "") {
    header("Location: login.php");
    exit();
}
$success_message = "";
$error_message = "";
// جلب بيانات المستخدم الحالية
$sql = "SELECT * FROM users WHERE username='$current_username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_array($result);
$user_id = $user['id'];
if (isset($_POST['update_profile'])) {
    $new_fullname = $_POST['full_name'];
    $new_username = $_POST['username'];
    $new_email    = $_POST['email'];
    $new_phone    = $_POST['phone'];
    $current_pass = $_POST['current_password'];
    $new_pass     = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $can_save = true;
    // 1. التحقق من عدم تكرار اسم المستخدم عند حساب آخر
    if ($can_save == true) {
        $check_user_sql = "SELECT * FROM users WHERE username='$new_username'";
        $check_user_res = mysqli_query($conn, $check_user_sql);
        if (mysqli_num_rows($check_user_res) > 0) {
            $row_user = mysqli_fetch_array($check_user_res);
            if ($row_user['id'] == $user_id) {
                // هذا نفس اسم المستخدم الحالي لصاحب الحساب
            } else {
                $error_message = "اسم المستخدم مستخدم مسبقاً، يرجى اختيار اسم آخر.";
                $can_save = false;}}}
    // 2. التحقق من عدم تكرار البريد الإلكتروني عند حساب آخر
    if ($can_save == true) {
        $check_email_sql = "SELECT * FROM users WHERE email='$new_email'";
        $check_email_res = mysqli_query($conn, $check_email_sql);
        if (mysqli_num_rows($check_email_res) > 0) {
            $row_email = mysqli_fetch_array($check_email_res);
            if ($row_email['id'] == $user_id) {
                // هذا نفس البريد الإلكتروني الحالي لصاحب الحساب
            } else {
                $error_message = "البريد الإلكتروني مستخدم مسبقاً، يرجى اختيار بريد آخر.";
                $can_save = false;
            }
        }
    }
    // 3. التحقق من كلمة المرور وتحديثها كنص واضح في قاعدة البيانات
    $password_sql_part = "";
    if ($can_save == true) {
        $has_pass_input = false;
        if ($current_pass == "") {
            // فاضية
        } else {
            $has_pass_input = true;
        }
        if ($new_pass == "") {
            // فاضية
        } else {
            $has_pass_input = true;
        }
        if ($confirm_pass == "") {
            // فاضية
        } else {
                $has_pass_input = true;}
        if ($has_pass_input == true) {
            if ($current_pass == "") {
                $error_message = "يرجى إدخال كلمة المرور الحالية.";
                $can_save = false;}
            if ($can_save == true) {
                if ($current_pass == $user['password']) {
                    // كلمة المرور الحالية صحيحة
                } else {
                    $error_message = "كلمة المرور الحالية غير صحيحة.";
                    $can_save = false;}}
            if ($can_save == true) {
                if ($new_pass == "") {
                    $error_message = "يرجى إدخال كلمة المرور الجديدة وتأكيدها.";
                    $can_save = false;
                } else {
                    if ($confirm_pass == "") {
                        $error_message = "يرجى إدخال كلمة المرور الجديدة وتأكيدها.";
                        $can_save = false;}}}
            if ($can_save == true) {
                if ($new_pass == $confirm_pass) {
                    $password_sql_part = ", password='$new_pass'";
                } else {
                    $error_message = "كلمة المرور الجديدة وتأكيدها غير متطابقين.";
                    $can_save = false; }}}}
    // 4. حفظ التعديلات في قاعدة البيانات
    if ($can_save == true) {
        $update_sql = "UPDATE users SET full_name='$new_fullname', username='$new_username', email='$new_email', phone='$new_phone'$password_sql_part WHERE id='$user_id'";
        $update_res = mysqli_query($conn, $update_sql);
        if ($update_res) {
            $_SESSION['username'] = $new_username;
            $current_username = $new_username;
            $success_message = "تم تحديث البيانات بنجاح!";
        } else {
            $error_message = "خطأ في التحديث: " . mysqli_error($conn);}}}
// معالجة طلب حذف الحساب
if (isset($_POST['delete_account'])) {
    $delete_sql = "DELETE FROM users WHERE id='$user_id'";
    $delete_res = mysqli_query($conn, $delete_sql);

    if ($delete_res) {
        session_destroy();
        header("Location: register.php");
        exit();
    } else {
        $error_message = "فشل حذف الحساب.";}}
// جلب بيانات المستخدم الحالية لعرضها في الصفحة
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_array($result);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الحساب - منصة سَفَر</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-brown: #3C2A21;
            --accent-gold: #C5A059;
            --gold-hover: #A6823C;
            --cream-bg: #FAF7F2;
        }

        body { 
            font-family: 'Tajawal', sans-serif; 
            background: linear-gradient(rgba(250, 247, 242, 0.9), rgba(245, 239, 230, 0.95)), url('tt.jpeg');
            background-size: cover;
            background-position: center;
            color: var(--primary-brown); 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 40px 0;
        }

        .container { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            max-width: 520px; 
            width: 100%;
            margin: 0 auto; 
            padding: 45px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(60, 42, 33, 0.08); 
            border: 1px solid rgba(197, 160, 89, 0.3);
            box-sizing: border-box;
            text-align: right; 
        }

        h2 { 
            color: var(--primary-brown); 
            text-align: center; 
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 26px;
        }

        .pass-box {
            background-color: #FAF8F5;
            border: 1px solid #E0D6C8;
            border-radius: 14px;
            padding: 16px 18px;
            margin-top: 18px;
        }

        .pass-title {
            font-weight: 700;
            font-size: 14px;
            color: var(--primary-brown);
            margin-bottom: 8px;
        }

        label { 
            display: block; 
            margin-top: 14px; 
            font-weight: 700; 
            color: var(--primary-brown); 
            font-size: 14px;
        }

        .pass-box label:first-of-type {
            margin-top: 4px;
        }

        input { 
            width: 100%; 
            padding: 13px 15px; 
            margin-top: 8px; 
            border: 1px solid #E0D6C8; 
            border-radius: 12px; 
            box-sizing: border-box; 
            font-family: 'Tajawal', sans-serif;
            font-size: 15px;
            background-color: #FAF8F5;
            transition: all 0.3s ease;
        }

        .pass-box input {
            background-color: #fff;
        }

        input:focus {
            border-color: var(--accent-gold);
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(197, 160, 89, 0.25);
            background-color: #fff;
        }

        .pass-field {
            position: relative;
        }

        .pass-field input {
            padding-left: 42px;
        }

        .eye-btn {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(calc(-50% + 4px));
            background: none;
            border: none;
            width: auto;
            padding: 4px;
            margin: 0;
            color: #7a6659;
            cursor: pointer;
            font-size: 16px;
            box-shadow: none;
        }

        .eye-btn:hover {
            color: var(--accent-gold);
            background: none;
            transform: translateY(calc(-50% + 4px));
            box-shadow: none;
        }

        button.main-btn,
        button.delete-btn { 
            background-color: var(--accent-gold); 
            color: white; 
            border: none; 
            padding: 14px; 
            width: 100%; 
            border-radius: 30px; 
            font-size: 16px; 
            font-weight: 700;
            cursor: pointer; 
            margin-top: 22px; 
            font-family: 'Tajawal', sans-serif;
            transition: all 0.3s ease;
        }

        button.main-btn:hover { 
            background-color: var(--gold-hover); 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
        }

        .delete-btn { 
            background-color: #d9534f; 
            margin-top: 10px; 
            border-radius: 30px;
        }
        
        .delete-btn:hover { 
            background-color: #c9302c; 
            box-shadow: 0 5px 15px rgba(217, 83, 79, 0.3);
        }

        .success { 
            color: #2b542c; 
            background: #dff0d8; 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            text-align: center; 
            border: 1px solid #d6e9c6;
            font-size: 14px;
        }

        .error { 
            color: #a94442; 
            background: #f2dede; 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            text-align: center; 
            border: 1px solid #ebccd1;
            font-size: 14px;
        }

        .nav-links { 
            text-align: center; 
            margin-top: 25px; 
        }

        .nav-links a { 
            color: var(--accent-gold); 
            text-decoration: none; 
            margin: 0 10px; 
            font-weight: 500;
            font-size: 15px;
        }

        .nav-links a:hover { 
            color: var(--gold-hover);
            text-decoration: underline; 
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>إدارة الحساب الشخصي</h2>
        <?php
// أطبع رسالة النجاح هنا إذا تمت العملية بنجاح
if ($success_message) {
    echo "<div class='success'>" . $success_message . "</div>";
}

// أطبع رسالة الخطأ هنا إذا صارت مشكلة
if ($error_message) {
    echo "<div class='error'>" . $error_message . "</div>";
}
?>
        
        <form method="POST" action="">
            <label>الاسم الكامل:</label>
            <input type="text" name="full_name" value="<?php if (isset($user['full_name'])) { echo $user['full_name']; } ?>" required>

            <label>اسم المستخدم:</label>
            <input type="text" name="username" value="<?php if (isset($user['username'])) { echo $user['username']; } ?>" required>

            <label>البريد الإلكتروني:</label>
            <input type="email" name="email" value="<?php if (isset($user['email'])) { echo $user['email']; } ?>" required>

            <label>رقم الجوال:</label>
            <input type="text" name="phone" value="<?php if (isset($user['phone'])) { echo $user['phone']; } ?>">

            <div class="pass-box">
                <div class="pass-title">تغيير كلمة المرور</div>

                <label>كلمة المرور الحالية:</label>
                <div class="pass-field">
                    <input type="password" id="current_password" name="current_password" placeholder="أدخلي كلمة المرور الحالية">
                    <button type="button" class="eye-btn" onclick="togglePass('current_password', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                <label>كلمة المرور الجديدة:</label>
                <input type="password" name="new_password" placeholder="أدخلي كلمة المرور الجديدة">

                <label>تأكيد كلمة المرور الجديدة:</label>
                <input type="password" name="confirm_password" placeholder="أعيدي كتابة كلمة المرور الجديدة">
            </div>

            <button type="submit" name="update_profile" class="main-btn">حفظ التعديلات</button>
        </form>

        <form method="POST" action="" onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف الحساب؟');">
            <button type="submit" name="delete_account" class="delete-btn">حذف الحساب</button>
        </form>

        <div class="nav-links">
            <a href="index.php">العودة للرئيسية</a> | 
            <a href="logout.php">تسجيل الخروج</a>
        </div>
    </div>

    <script>
        function togglePass(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');

            if (input.type == "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>

</body>
</html>