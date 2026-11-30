<?php
session_start();
include 'db.php';

// أتأكد إذا فيه اسم مستخدم محفوظ في الجلسة أو أخليه فاضي
$current_username = "";
if (isset($_SESSION['username'])) {
    $current_username = $_SESSION['username'];
}

include 'tours_data.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الرحلات والخدمات - سَفَر | SAFAR</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-accent: #ba9275;    
            --dark-brown: #b59782;        
            --btn-beige: #a58f70; 
        }

        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('tt.jpeg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            min-height: 100vh;
        }

        header {
            background-color: rgba(242, 233, 220, 0.95);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #d6c4a9;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }

        .logo-text {
            font-size: 22px;
            font-weight: 800;
            color: var(--dark-brown);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        nav a {
            color: var(--dark-brown);
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            padding: 8px 18px;
            border-radius: 20px;
            transition: all 0.3s;
        }

        nav a.btn-nav-auth {
            background-color: var(--btn-beige);
            color: #fff;
        }

        nav a:hover {
            opacity: 0.85;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 {
            text-align: center;
            color: #ffffff;
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .subtitle {
            text-align: center;
            color: #f0e6dc;
            margin-bottom: 30px;
            font-size: 15px;
            font-weight: 600;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }

        .tour-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 18px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border-right: 6px solid var(--primary-accent);
            color: #333;
        }

        .tour-title {
            color: var(--dark-brown);
            font-size: 21px;
            font-weight: 800;
            margin-top: 0;
            margin-bottom: 6px;
        }

        .location {
            font-size: 14px;
            color: var(--primary-accent);
            margin-bottom: 12px;
            font-weight: 700;
        }

        .desc {
            font-size: 14px;
            color: #665548;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .meta-box {
            background: #f7f3ee;
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            color: #665548;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-weight: 600;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e6d7c3;
            padding-top: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .price-tag {
            font-size: 21px;
            font-weight: 800;
            color: var(--primary-accent);
        }

        .actions-group {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-experience {
            background-color: #f7f3ee;
            color: var(--dark-brown);
            border: 1px solid var(--primary-accent);
            padding: 9px 20px;
            border-radius: 25px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Cairo', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-experience:hover {
            background-color: var(--primary-accent);
            color: #fff;
        }

        .btn-book {
            background-color: var(--primary-accent);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
        }

        .btn-book:hover {
            background-color: var(--dark-brown);
            transform: translateY(-2px);
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.98);
            padding: 28px;
            border-radius: 16px;
            width: 90%;
            max-width: 650px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            border-right: 6px solid var(--primary-accent);
            position: relative;
            color: #333;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            left: 20px;
            font-size: 28px;
            font-weight: bold;
            color: var(--dark-brown);
            cursor: pointer;
            transition: 0.3s;
        }

        .close-btn:hover {
            color: var(--primary-accent);
        }

        .video-container {
            position: relative;
            width: 100%;
            margin-top: 15px;
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            background: #000;
        }

        .video-container video {
            width: 100%;
            max-height: 380px;
            border-radius: 12px;
            display: block;
        }

        .btn-gold-modal {
            display: inline-block;
            background-color: var(--primary-accent);
            color: #fff;
            padding: 10px 28px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 700;
            font-family: 'Cairo', sans-serif;
            transition: all 0.3s;
        }

        .btn-gold-modal:hover {
            background-color: var(--dark-brown);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-area">
            <img src="ww.JPEG" alt="شعار سفر" class="logo-img" onerror="this.style.display='none';">
            <div class="logo-text">سَفَر | SAFAR</div>
        </div>
        <nav>
            <a href="index.php">الرئيسية</a>
            <a href="sefer.php">الرحلات والخدمات</a>
            <?php
            // أظهر روابط الحساب إذا كان مسجل دخول، وإلا أظهر الدخول والتسجيل
            if ($current_username) {
                echo '<a href="upload.php">شاركنا رأيك</a>';
                echo '<a href="account.php" class="btn-nav-auth">حسابي</a>';
                echo '<a href="logout.php">تسجيل الخروج</a>';
            } else {
                echo '<a href="register.php">إنشاء حساب</a>';
                echo '<a href="login.php" class="btn-nav-auth">تسجيل الدخول</a>';
            }
            ?>
        </nav>
    </header>

    <div class="container">
        <h1>استكشف وجهات وتجارب سَفَر</h1>
        <div class="subtitle">اختر جولتك السياحية التراثية المفضلة واستعرض التفاصيل الدقيقة لكل رحلة</div>

        <?php
        // ألف على كل رحلة وأعرض بطاقتها لحالها
        foreach ($tours as $tour) {
        ?>
            <div class="tour-card">
                <div class="tour-title"><?php echo $tour['title']; ?></div>
                <div class="location">📍 الموقع: <?php echo $tour['location']; ?></div>
                <div class="desc"><?php echo $tour['desc']; ?></div>
                
                <div class="meta-box">
                    <div>🧭 <strong>المرشد:</strong> <?php echo $tour['guide']; ?> (<?php echo $tour['guide_role']; ?>)</div>
                    <div>⏰ <strong>المدة:</strong> <?php echo $tour['duration']; ?></div>
                </div>
                
                <div class="card-footer">
                    <div class="price-tag"><?php echo $tour['price']; ?> ر.س</div>
                    
                    <div class="actions-group">
                        <?php
                        // أظهر زر الفيديو فقط إذا كانت الرحلة فيها فيديو مضاف
                        if ($tour['video']) {
                        ?>
                            <button class="btn-experience" onclick="openVideoModal('<?php echo $tour['video']; ?>', '<?php echo $tour['title']; ?>', <?php echo $tour['id']; ?>)">
                                <i class="fa-solid fa-play"></i> عيش التجربة
                            </button>
                        <?php
                        }
                        ?>

                        <?php
                        // أوديه لصفحة الحجز إذا مسجل دخول، وإلا أوديه لتسجيل الدخول
                        if ($current_username) {
                        ?>
                            <a href="booking.php?id=<?php echo $tour['id']; ?>" class="btn-book">حجز التجربة</a>
                        <?php
                        } else {
                        ?>
                            <a href="login.php" class="btn-book" onclick="alert('يرجى تسجيل الدخول أولاً لإتمام الحجز.');">حجز التجربة</a>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <!-- نافذة المودل لعرض الفيديوهات -->
    <div id="videoModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <span class="close-btn" onclick="closeVideoModal()">&times;</span>
            <h3 id="modalTitle">عنوان التجربة</h3>
            
            <div class="video-container">
                <video id="localExperienceVideo" controls autoplay>
                    <source src="" type="video/mp4">
                    متصفحك لا يدعم عرض الفيديو.
                </video>
            </div>

            <a id="modalBookingBtn" href="#" class="btn-gold-modal">ابدأ مغامرتك الآن</a>
        </div>
    </div>

    <script>
        const isLoggedIn = <?php echo ($current_username) ? "true" : "false"; ?>;

        function openVideoModal(videoFile, tourTitle, tourId) {
            const videoElement = document.getElementById('localExperienceVideo');
            videoElement.src = videoFile;
            videoElement.load();
            videoElement.play();

            document.getElementById('modalTitle').innerText = tourTitle;
            
            if (isLoggedIn) {
                document.getElementById('modalBookingBtn').href = 'booking.php?id=' + tourId;
            } else {
                document.getElementById('modalBookingBtn').href = 'login.php';
            }

            document.getElementById('videoModal').style.display = 'flex';
        }

        function closeVideoModal() {
            const videoElement = document.getElementById('localExperienceVideo');
            videoElement.pause();
            videoElement.src = '';
            document.getElementById('videoModal').style.display = 'none';
        }
    </script>

</body>
</html>